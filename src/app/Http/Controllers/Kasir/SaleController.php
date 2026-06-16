<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Debt;
use App\Models\PendingSale;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SalePayment;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function create()
    {
        $products = Product::with([
                'units' => fn ($query) => $query
                    ->where('is_active', true)
                    ->orderByDesc('conversion_qty')
                    ->orderByDesc('is_default')
                    ->orderBy('name'),
            ])
            ->where('is_active', true)
            ->where('current_stock', '>', 0)
            ->orderBy('name')
            ->get();

        $customers = Customer::orderBy('name')->get();

        return view('kasir.sales.create', compact('products', 'customers'));
    }

    public function history(Request $request)
    {
        $query = Sale::with(['user', 'customer'])
            ->orderByDesc('sale_date');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('date')) {
            $query->whereDate('sale_date', $request->date);
        }

        $sales = $query->paginate(10)->withQueryString();

        return view('kasir.sales.history', compact('sales'));
    }

    public function receipt(Sale $sale)
    {
        $sale->load([
            'user',
            'customer',
            'items.product',
            'items.productUnit',
            'payments',
            'debt',
        ]);

        return view('kasir.sales.receipt', compact('sale'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pending_sale_id' => 'nullable|exists:pending_sales,id',

            'product_id' => 'required|array|min:1',
            'product_id.*' => 'required|exists:products,id',

            'base_quantity' => 'required|array|min:1',
            'base_quantity.*' => 'required|integer|min:1',

            'payment_method_1' => 'required|in:cash,transfer,qris',
            'paid_amount_1' => 'required|numeric|min:0',

            'payment_method_2' => 'nullable|in:cash,transfer,qris',
            'paid_amount_2' => 'nullable|numeric|min:0',

            'discount' => 'nullable|numeric|min:0',

            'customer_id' => 'nullable|exists:customers,id',

            'new_customer_name' => 'nullable|string|max:255',
            'new_customer_phone' => 'nullable|string|max:30',
            'new_customer_address' => 'nullable|string',
        ]);

        if (count($request->product_id) !== count($request->base_quantity)) {
            return back()
                ->withErrors([
                    'items' => 'Data barang dan jumlah tidak sesuai.',
                ])
                ->withInput();
        }

        try {
            $sale = DB::transaction(function () use ($request) {
                $subtotal = 0;
                $items = [];
                $stockUsage = [];

                foreach ($request->product_id as $index => $productId) {
                    $product = Product::with([
                            'units' => fn ($query) => $query
                                ->where('is_active', true)
                                ->orderByDesc('conversion_qty')
                                ->orderByDesc('is_default')
                                ->orderBy('name'),
                        ])
                        ->lockForUpdate()
                        ->findOrFail($productId);

                    $baseQuantityRequested = (int) $request->base_quantity[$index];

                    if ($baseQuantityRequested <= 0) {
                        throw ValidationException::withMessages([
                            'items' => 'Jumlah barang harus lebih dari 0.',
                        ]);
                    }

                    $stockUsage[$product->id] = ($stockUsage[$product->id] ?? 0) + $baseQuantityRequested;

                    if ($stockUsage[$product->id] > $product->current_stock) {
                        throw ValidationException::withMessages([
                            'stock' => "Stok {$product->name} tidak cukup. Stok tersedia: {$product->current_stock} {$product->unit}.",
                        ]);
                    }

                    $breakdown = $this->calculateUnitBreakdown($product, $baseQuantityRequested);

                    foreach ($breakdown as $line) {
                        $subtotal += $line['subtotal'];

                        $items[] = [
                            'product' => $product,
                            'unit' => $line['unit'],
                            'quantity' => $line['quantity'],
                            'unit_name' => $line['unit_name'],
                            'conversion_qty' => $line['conversion_qty'],
                            'base_quantity' => $line['base_quantity'],
                            'selling_price' => $line['selling_price'],
                            'subtotal' => $line['subtotal'],
                        ];
                    }
                }

                $discount = (float) ($request->discount ?? 0);
                $grandTotal = max($subtotal - $discount, 0);

                $paidAmount1 = (float) ($request->paid_amount_1 ?? 0);
                $paidAmount2 = (float) ($request->paid_amount_2 ?? 0);

                if ($paidAmount2 > 0 && ! $request->payment_method_2) {
                    throw ValidationException::withMessages([
                        'payment_method_2' => 'Metode pembayaran kedua wajib dipilih jika nominal pembayaran kedua diisi.',
                    ]);
                }

                $totalPaid = $paidAmount1 + $paidAmount2;
                $remainingDebt = max($grandTotal - $totalPaid, 0);
                $changeAmount = max($totalPaid - $grandTotal, 0);

                $customerId = $request->customer_id ?: null;

                if (! $customerId && $request->filled('new_customer_name')) {
                    $name = trim($request->new_customer_name);

                    $phone = $request->filled('new_customer_phone')
                        ? trim($request->new_customer_phone)
                        : null;

                    $address = $request->filled('new_customer_address')
                        ? trim($request->new_customer_address)
                        : null;

                    $customer = Customer::firstOrCreate(
                        [
                            'name' => $name,
                            'phone' => $phone,
                        ],
                        [
                            'address' => $address,
                            'debt_limit' => 0,
                        ]
                    );

                    $customerId = $customer->id;
                }

                if ($remainingDebt > 0 && ! $customerId) {
                    throw ValidationException::withMessages([
                        'customer_id' => 'Pembayaran kurang dari total. Pelanggan wajib dipilih atau isi pelanggan baru agar sisa masuk piutang.',
                    ]);
                }

                $paymentStatus = 'paid';

                if ($remainingDebt > 0) {
                    $paymentStatus = $totalPaid > 0 ? 'partial' : 'debt';
                }

                $mainPaymentMethod = $request->payment_method_1;

                if ($remainingDebt > 0 && $totalPaid <= 0) {
                    $mainPaymentMethod = 'piutang';
                }

                $sale = Sale::create([
                    'user_id' => Auth::id(),
                    'customer_id' => $customerId,
                    'invoice_number' => 'INV-' . now()->format('YmdHis') . '-' . rand(100, 999),
                    'sale_date' => now(),
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'grand_total' => $grandTotal,
                    'paid_amount' => min($totalPaid, $grandTotal),
                    'change_amount' => $changeAmount,
                    'payment_method' => $mainPaymentMethod,
                    'payment_status' => $paymentStatus,
                ]);

                if ($paidAmount1 > 0) {
                    SalePayment::create([
                        'sale_id' => $sale->id,
                        'user_id' => Auth::id(),
                        'payment_method' => $request->payment_method_1,
                        'amount' => $paidAmount1,
                        'paid_at' => now(),
                        'note' => 'Pembayaran pertama',
                    ]);
                }

                if ($paidAmount2 > 0) {
                    SalePayment::create([
                        'sale_id' => $sale->id,
                        'user_id' => Auth::id(),
                        'payment_method' => $request->payment_method_2,
                        'amount' => $paidAmount2,
                        'paid_at' => now(),
                        'note' => 'Pembayaran kedua',
                    ]);
                }

                foreach ($items as $item) {
                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $item['product']->id,
                        'product_unit_id' => $item['unit']->id,
                        'quantity' => $item['quantity'],
                        'unit_name' => $item['unit_name'],
                        'conversion_qty' => $item['conversion_qty'],
                        'base_quantity' => $item['base_quantity'],
                        'selling_price' => $item['selling_price'],
                        'subtotal' => $item['subtotal'],
                    ]);
                }

                foreach ($stockUsage as $productId => $totalBaseQuantity) {
                    $product = Product::find($productId);

                    if (! $product) {
                        continue;
                    }

                    $product->decrement('current_stock', $totalBaseQuantity);

                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => Auth::id(),
                        'type' => 'out',
                        'quantity' => $totalBaseQuantity,
                        'source' => 'sale',
                        'invoice_number' => $sale->invoice_number,
                        'source_name' => 'Penjualan Kasir',
                        'description' => 'Penjualan barang',
                    ]);
                }

                if ($remainingDebt > 0) {
                    Debt::create([
                        'sale_id' => $sale->id,
                        'customer_id' => $customerId,
                        'total_debt' => $grandTotal,
                        'paid_debt' => min($totalPaid, $grandTotal),
                        'remaining_debt' => $remainingDebt,
                        'due_date' => now()->addDays(30)->toDateString(),
                        'status' => $totalPaid > 0 ? 'partial' : 'unpaid',
                    ]);
                }

                if ($request->filled('pending_sale_id')) {
                    $pendingQuery = PendingSale::where('id', $request->pending_sale_id);

                    if (Auth::user()->role !== 'admin') {
                        $pendingQuery->where('user_id', Auth::id());
                    }

                    $pendingQuery->delete();
                }

                return $sale;
            });

            return redirect()
                ->route('kasir.sales.receipt', $sale)
                ->with('success', 'Transaksi berhasil disimpan.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withErrors([
                    'error' => 'Transaksi gagal disimpan. Cek kembali data barang, stok, satuan, dan pembayaran.',
                ])
                ->withInput();
        }
    }

    private function calculateUnitBreakdown(Product $product, int $baseQuantity): array
    {
        $units = $product->units
            ->where('is_active', true)
            ->sortByDesc('conversion_qty')
            ->values();

        if ($units->isEmpty()) {
            throw ValidationException::withMessages([
                'unit' => "Satuan jual untuk {$product->name} belum tersedia. Tambahkan satuan jual di admin.",
            ]);
        }

        $remaining = $baseQuantity;
        $breakdown = [];

        foreach ($units as $unit) {
            $conversionQty = (int) $unit->conversion_qty;

            if ($conversionQty <= 0) {
                continue;
            }

            $quantity = intdiv($remaining, $conversionQty);

            if ($quantity <= 0) {
                continue;
            }

            $sellingPrice = (float) $unit->selling_price;
            $lineSubtotal = $quantity * $sellingPrice;

            $breakdown[] = [
                'unit' => $unit,
                'quantity' => $quantity,
                'unit_name' => $unit->name,
                'conversion_qty' => $conversionQty,
                'base_quantity' => $quantity * $conversionQty,
                'selling_price' => $sellingPrice,
                'subtotal' => $lineSubtotal,
            ];

            $remaining -= $quantity * $conversionQty;
        }

        if ($remaining > 0) {
            throw ValidationException::withMessages([
                'unit' => "Satuan jual {$product->name} belum lengkap. Tambahkan satuan dasar seperti pcs dengan isi per satuan 1.",
            ]);
        }

        return $breakdown;
    }
}