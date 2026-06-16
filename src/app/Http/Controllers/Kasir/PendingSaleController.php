<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\PendingSale;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PendingSaleController extends Controller
{
    public function index()
    {
        $query = PendingSale::with(['user', 'customer'])
            ->where('status', 'pending')
            ->latest();

        if (Auth::user()->role !== 'admin') {
            $query->where('user_id', Auth::id());
        }

        $pendingSales = $query->paginate(10);

        return view('kasir.pending-sales.index', compact('pendingSales'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pending_sale_id' => 'nullable|exists:pending_sales,id',

            'product_id' => 'required|array|min:1',
            'product_id.*' => 'required|exists:products,id',

            'base_quantity' => 'required|array|min:1',
            'base_quantity.*' => 'required|integer|min:1',

            'customer_id' => 'nullable|exists:customers,id',

            'new_customer_name' => 'nullable|string|max:255',
            'new_customer_phone' => 'nullable|string|max:30',
            'new_customer_address' => 'nullable|string',

            'discount' => 'nullable|numeric|min:0',

            'payment_method_1' => 'nullable|in:cash,transfer,qris',
            'paid_amount_1' => 'nullable|numeric|min:0',
            'payment_method_2' => 'nullable|in:cash,transfer,qris',
            'paid_amount_2' => 'nullable|numeric|min:0',
        ]);

        if (count($request->product_id) !== count($request->base_quantity)) {
            return back()
                ->withErrors([
                    'items' => 'Data barang dan jumlah tidak sesuai.',
                ])
                ->withInput();
        }

        $items = [];
        $subtotal = 0;

        foreach ($request->product_id as $index => $productId) {
            $product = Product::with([
                    'units' => fn ($query) => $query
                        ->where('is_active', true)
                        ->orderByDesc('conversion_qty'),
                ])
                ->where('is_active', true)
                ->findOrFail($productId);

            $baseQuantity = (int) $request->base_quantity[$index];

            if ($baseQuantity <= 0) {
                continue;
            }

            $subtotal += $this->calculateSubtotal($product, $baseQuantity);

            $items[] = [
                'product_id' => $product->id,
                'base_quantity' => $baseQuantity,
            ];
        }

        if (empty($items)) {
            throw ValidationException::withMessages([
                'items' => 'Minimal harus ada 1 barang untuk disimpan sementara.',
            ]);
        }

        $discount = (float) ($request->discount ?? 0);
        $estimatedTotal = max($subtotal - $discount, 0);

        $data = [
            'user_id' => Auth::id(),
            'customer_id' => $request->customer_id ?: null,
            'new_customer_name' => $request->new_customer_name,
            'new_customer_phone' => $request->new_customer_phone,
            'new_customer_address' => $request->new_customer_address,
            'items' => $items,
            'payment_data' => [
                'payment_method_1' => $request->payment_method_1 ?: 'cash',
                'paid_amount_1' => (float) ($request->paid_amount_1 ?? 0),
                'payment_method_2' => $request->payment_method_2,
                'paid_amount_2' => (float) ($request->paid_amount_2 ?? 0),
            ],
            'discount' => $discount,
            'estimated_total' => $estimatedTotal,
            'status' => 'pending',
        ];

        if ($request->filled('pending_sale_id')) {
            $pendingSale = PendingSale::findOrFail($request->pending_sale_id);

            if (! $this->canAccess($pendingSale)) {
                abort(403);
            }

            $pendingSale->update($data);
        } else {
            $data['code'] = 'PND-' . now()->format('YmdHis') . '-' . rand(100, 999);

            PendingSale::create($data);
        }

        return redirect()
            ->route('kasir.pending-sales.index')
            ->with('success', 'Transaksi berhasil disimpan sementara.');
    }

    public function resume(PendingSale $pendingSale)
    {
        if (! $this->canAccess($pendingSale)) {
            abort(403);
        }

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

        $pendingData = [
            'pending_sale_id' => $pendingSale->id,
            'items' => $pendingSale->items ?? [],
            'customer_id' => $pendingSale->customer_id,
            'new_customer_name' => $pendingSale->new_customer_name,
            'new_customer_phone' => $pendingSale->new_customer_phone,
            'new_customer_address' => $pendingSale->new_customer_address,
            'discount' => $pendingSale->discount,
            'payment_data' => $pendingSale->payment_data ?? [],
        ];

        return view('kasir.sales.create', compact(
            'products',
            'customers',
            'pendingSale',
            'pendingData'
        ));
    }

    public function destroy(PendingSale $pendingSale)
    {
        if (! $this->canAccess($pendingSale)) {
            abort(403);
        }

        $pendingSale->delete();

        return redirect()
            ->route('kasir.pending-sales.index')
            ->with('success', 'Transaksi pending berhasil dibatalkan.');
    }

    private function calculateSubtotal(Product $product, int $baseQuantity): float
    {
        $remaining = $baseQuantity;
        $subtotal = 0;

        $units = $product->units
            ->where('is_active', true)
            ->sortByDesc('conversion_qty')
            ->values();

        if ($units->isEmpty()) {
            throw ValidationException::withMessages([
                'unit' => "Satuan jual untuk {$product->name} belum tersedia.",
            ]);
        }

        foreach ($units as $unit) {
            $conversionQty = (int) $unit->conversion_qty;

            if ($conversionQty <= 0) {
                continue;
            }

            $quantity = intdiv($remaining, $conversionQty);

            if ($quantity <= 0) {
                continue;
            }

            $subtotal += $quantity * (float) $unit->selling_price;
            $remaining -= $quantity * $conversionQty;
        }

        if ($remaining > 0) {
            throw ValidationException::withMessages([
                'unit' => "Satuan jual {$product->name} belum lengkap. Tambahkan satuan dasar seperti pcs isi 1.",
            ]);
        }

        return $subtotal;
    }

    private function canAccess(PendingSale $pendingSale): bool
    {
        return Auth::user()->role === 'admin' || $pendingSale->user_id === Auth::id();
    }
}