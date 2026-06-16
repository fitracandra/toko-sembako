<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Debt;
use App\Models\Product;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\SaleItem;
use App\Models\SalePayment;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MobileController extends Controller
{
    public function dashboard()
    {
        $today = now()->toDateString();

        $todaySales = Sale::whereDate('sale_date', $today)->get();

        $totalSalesToday = $todaySales->sum('grand_total');
        $totalTransactionsToday = $todaySales->count();

        $totalDebt = Debt::where('status', '!=', 'paid')->sum('remaining_debt');

        $lowStockProducts = Product::whereColumn('current_stock', '<=', 'minimum_stock')
            ->where('is_active', true)
            ->count();

        return response()->json([
            'date' => $today,
            'summary' => [
                'total_sales_today' => $totalSalesToday,
                'total_transactions_today' => $totalTransactionsToday,
                'total_unpaid_debt' => $totalDebt,
                'low_stock_products' => $lowStockProducts,
            ],
        ]);
    }

    public function products(Request $request)
    {
        $query = Product::with('category')
            ->where('is_active', true)
            ->orderBy('name');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('product_code', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        $products = $query->get()->map(function ($product) {
            return [
                'id' => $product->id,
                'product_code' => $product->product_code,
                'barcode' => $product->barcode,
                'name' => $product->name,
                'category' => $product->category?->name,
                'unit' => $product->unit,
                'purchase_price' => (float) $product->purchase_price,
                'selling_price' => (float) $product->selling_price,
                'current_stock' => (int) $product->current_stock,
                'minimum_stock' => (int) $product->minimum_stock,
                'is_low_stock' => $product->current_stock <= $product->minimum_stock,
            ];
        });

        return response()->json([
            'products' => $products,
        ]);
    }

    public function customers(Request $request)
    {
        $query = Customer::orderBy('name');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $customers = $query->get()->map(function ($customer) {
            return [
                'id' => $customer->id,
                'name' => $customer->name,
                'phone' => $customer->phone,
                'address' => $customer->address,
                'debt_limit' => (float) $customer->debt_limit,
            ];
        });

        return response()->json([
            'customers' => $customers,
        ]);
    }

    public function storeSale(Request $request)
{
    $request->validate([
        'items' => 'required|array|min:1',
        'items.*.product_id' => 'required|exists:products,id',
        'items.*.quantity' => 'required|integer|min:1',

        'payments' => 'required|array|min:1',
        'payments.*.payment_method' => 'required|in:cash,transfer,qris',
        'payments.*.amount' => 'required|numeric|min:0',

        'discount' => 'nullable|numeric|min:0',

        'customer_id' => 'nullable|exists:customers,id',

        'new_customer.name' => 'nullable|string|max:255',
        'new_customer.phone' => 'nullable|string|max:30',
        'new_customer.address' => 'nullable|string',
    ]);

    try {
        $sale = DB::transaction(function () use ($request) {
            $subtotal = 0;
            $items = [];

            foreach ($request->items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                $quantity = (int) $item['quantity'];

                if ($quantity > $product->current_stock) {
                    throw ValidationException::withMessages([
                        'stock' => "Stok {$product->name} tidak cukup. Stok tersedia: {$product->current_stock}.",
                    ]);
                }

                $itemSubtotal = (float) $product->selling_price * $quantity;
                $subtotal += $itemSubtotal;

                $items[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'selling_price' => (float) $product->selling_price,
                    'subtotal' => $itemSubtotal,
                ];
            }

            $discount = (float) ($request->discount ?? 0);
            $grandTotal = max($subtotal - $discount, 0);

            $totalPaid = collect($request->payments)->sum(function ($payment) {
                return (float) $payment['amount'];
            });

            $remainingDebt = max($grandTotal - $totalPaid, 0);
            $changeAmount = max($totalPaid - $grandTotal, 0);

            $customerId = $request->customer_id ?: null;

            if (! $customerId && $request->filled('new_customer.name')) {
                $name = trim($request->input('new_customer.name'));

                $phone = $request->filled('new_customer.phone')
                    ? trim($request->input('new_customer.phone'))
                    : null;

                $address = $request->filled('new_customer.address')
                    ? trim($request->input('new_customer.address'))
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

            $firstPayment = collect($request->payments)->firstWhere('amount', '>', 0);

            $mainPaymentMethod = $firstPayment['payment_method'] ?? 'cash';

            if ($remainingDebt > 0 && $totalPaid <= 0) {
                $mainPaymentMethod = 'piutang';
            }

            $sale = Sale::create([
                'user_id' => $request->user()->id,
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

            foreach ($request->payments as $index => $payment) {
                $amount = (float) $payment['amount'];

                if ($amount <= 0) {
                    continue;
                }

                SalePayment::create([
                    'sale_id' => $sale->id,
                    'user_id' => $request->user()->id,
                    'payment_method' => $payment['payment_method'],
                    'amount' => $amount,
                    'paid_at' => now(),
                    'note' => 'Pembayaran mobile ke-' . ($index + 1),
                ]);
            }

            foreach ($items as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'selling_price' => $item['selling_price'],
                    'subtotal' => $item['subtotal'],
                ]);

                $item['product']->decrement('current_stock', $item['quantity']);

                StockMovement::create([
                    'product_id' => $item['product']->id,
                    'user_id' => $request->user()->id,
                    'type' => 'out',
                    'quantity' => $item['quantity'],
                    'source' => 'mobile_sale',
                    'description' => 'Penjualan mobile invoice ' . $sale->invoice_number,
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

            return $sale;
        });

        $sale->load([
            'user',
            'customer',
            'items.product',
            'payments',
            'debt',
        ]);

        return response()->json([
            'message' => 'Transaksi berhasil disimpan.',
            'sale' => [
                'id' => $sale->id,
                'invoice_number' => $sale->invoice_number,
                'sale_date' => $sale->sale_date,
                'customer' => $sale->customer?->name ?? 'Umum',
                'cashier' => $sale->user?->name,
                'subtotal' => (float) $sale->subtotal,
                'discount' => (float) $sale->discount,
                'grand_total' => (float) $sale->grand_total,
                'paid_amount' => (float) $sale->paid_amount,
                'change_amount' => (float) $sale->change_amount,
                'payment_status' => $sale->payment_status,
                'debt' => $sale->debt ? [
                    'remaining_debt' => (float) $sale->debt->remaining_debt,
                    'status' => $sale->debt->status,
                    'due_date' => $sale->debt->due_date,
                ] : null,
            ],
        ], 201);
    } catch (ValidationException $e) {
        throw $e;
    } catch (\Throwable $e) {
        report($e);

        return response()->json([
            'message' => 'Transaksi gagal disimpan.',
            'error' => $e->getMessage(),
        ], 500);
    }
}

    public function sales(Request $request)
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

        $sales = $query->paginate(10);

        return response()->json([
            'sales' => $sales->getCollection()->map(function ($sale) {
                return [
                    'id' => $sale->id,
                    'invoice_number' => $sale->invoice_number,
                    'sale_date' => $sale->sale_date
                        ? Carbon::parse($sale->sale_date)->format('Y-m-d H:i:s')
                        : null,
                    'customer' => $sale->customer?->name ?? 'Umum',
                    'cashier' => $sale->user?->name,
                    'subtotal' => (float) $sale->subtotal,
                    'discount' => (float) $sale->discount,
                    'grand_total' => (float) $sale->grand_total,
                    'paid_amount' => (float) $sale->paid_amount,
                    'change_amount' => (float) $sale->change_amount,
                    'payment_method' => $sale->payment_method,
                    'payment_status' => $sale->payment_status,
                ];
            }),
            'pagination' => [
                'current_page' => $sales->currentPage(),
                'last_page' => $sales->lastPage(),
                'per_page' => $sales->perPage(),
                'total' => $sales->total(),
            ],
        ]);
    }

    public function saleDetail(Sale $sale)
    {
        $sale->load([
            'user',
            'customer',
            'items.product',
            'payments',
            'debt',
        ]);

        return response()->json([
            'sale' => [
                'id' => $sale->id,
                'invoice_number' => $sale->invoice_number,
                'sale_date' => $sale->sale_date
                    ? Carbon::parse($sale->sale_date)->format('Y-m-d H:i:s')
                    : null,
                'cashier' => [
                    'id' => $sale->user?->id,
                    'name' => $sale->user?->name,
                ],
                'customer' => $sale->customer ? [
                    'id' => $sale->customer->id,
                    'name' => $sale->customer->name,
                    'phone' => $sale->customer->phone,
                    'address' => $sale->customer->address,
                ] : null,
                'items' => $sale->items->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'product_id' => $item->product_id,
                        'product_name' => $item->product?->name,
                        'quantity' => (int) $item->quantity,
                        'selling_price' => (float) $item->selling_price,
                        'subtotal' => (float) $item->subtotal,
                    ];
                }),
                'payments' => $sale->payments->map(function ($payment) {
                    return [
                        'id' => $payment->id,
                        'payment_method' => $payment->payment_method,
                        'amount' => (float) $payment->amount,
                        'paid_at' => $payment->paid_at
                            ? Carbon::parse($payment->paid_at)->format('Y-m-d H:i:s')
                            : null,
                        'note' => $payment->note,
                    ];
                }),
                'debt' => $sale->debt ? [
                    'id' => $sale->debt->id,
                    'total_debt' => (float) $sale->debt->total_debt,
                    'paid_debt' => (float) $sale->debt->paid_debt,
                    'remaining_debt' => (float) $sale->debt->remaining_debt,
                    'status' => $sale->debt->status,
                    'due_date' => $sale->debt->due_date,
                ] : null,
                'summary' => [
                    'subtotal' => (float) $sale->subtotal,
                    'discount' => (float) $sale->discount,
                    'grand_total' => (float) $sale->grand_total,
                    'paid_amount' => (float) $sale->paid_amount,
                    'change_amount' => (float) $sale->change_amount,
                    'payment_method' => $sale->payment_method,
                    'payment_status' => $sale->payment_status,
                ],
            ],
        ]);
    }

    public function debts(Request $request)
    {
        $query = Debt::with(['customer', 'sale'])
            ->where('status', '!=', 'paid')
            ->orderByDesc('created_at');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('customer', function ($customerQuery) use ($search) {
                $customerQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $debts = $query->get()->map(function ($debt) {
            return [
                'id' => $debt->id,
                'invoice_number' => $debt->sale?->invoice_number,
                'customer' => [
                    'id' => $debt->customer?->id,
                    'name' => $debt->customer?->name,
                    'phone' => $debt->customer?->phone,
                ],
                'total_debt' => (float) $debt->total_debt,
                'paid_debt' => (float) $debt->paid_debt,
                'remaining_debt' => (float) $debt->remaining_debt,
                'due_date' => $debt->due_date,
                'status' => $debt->status,
            ];
        });

        return response()->json([
            'debts' => $debts,
        ]);
    }
}