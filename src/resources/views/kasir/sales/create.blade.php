@extends('layouts.kasir')

@section('content')
@php
    $pendingData = $pendingData ?? [];
    $pendingSale = $pendingSale ?? null;

    $pendingSaleId = old('pending_sale_id', $pendingData['pending_sale_id'] ?? null);

    $oldProductIds = old('product_id');
    $oldBaseQuantities = old('base_quantity');

    if (is_array($oldProductIds) && count($oldProductIds) > 0) {
        $saleRows = [];

        foreach ($oldProductIds as $index => $productId) {
            $saleRows[] = [
                'product_id' => $productId,
                'base_quantity' => $oldBaseQuantities[$index] ?? 1,
            ];
        }
    } elseif (! empty($pendingData['items'])) {
        $saleRows = collect($pendingData['items'])->map(function ($item) {
            return [
                'product_id' => $item['product_id'] ?? '',
                'base_quantity' => $item['base_quantity'] ?? 1,
            ];
        })->toArray();
    } else {
        $saleRows = [
            [
                'product_id' => '',
                'base_quantity' => 1,
            ],
        ];
    }

    $selectedCustomerId = old('customer_id', $pendingData['customer_id'] ?? '');
    $newCustomerName = old('new_customer_name', $pendingData['new_customer_name'] ?? '');
    $newCustomerPhone = old('new_customer_phone', $pendingData['new_customer_phone'] ?? '');
    $newCustomerAddress = old('new_customer_address', $pendingData['new_customer_address'] ?? '');

    $discount = old('discount', $pendingData['discount'] ?? 0);

    $paymentData = $pendingData['payment_data'] ?? [];

    $paymentMethod1 = old('payment_method_1', $paymentData['payment_method_1'] ?? 'cash');
    $paidAmount1 = old('paid_amount_1', $paymentData['paid_amount_1'] ?? 0);

    $paymentMethod2 = old('payment_method_2', $paymentData['payment_method_2'] ?? '');
    $paidAmount2 = old('paid_amount_2', $paymentData['paid_amount_2'] ?? 0);
@endphp

<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h4 class="fw-bold mb-1">Transaksi Penjualan</h4>
        <p class="text-muted mb-0">
            Input barang yang dibeli pelanggan. Jumlah diisi berdasarkan satuan dasar stok, misalnya pcs.
        </p>
    </div>

    <a href="{{ route('kasir.pending-sales.index') }}" class="btn btn-outline-warning">
        Transaksi Pending
    </a>
</div>

@if($pendingSale)
    <div class="alert alert-info">
        Sedang melanjutkan transaksi pending:
        <strong>{{ $pendingSale->code }}</strong>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('kasir.sales.store') }}" id="saleForm">
    @csrf

    <input type="hidden" name="pending_sale_id" value="{{ $pendingSaleId }}">

    <div id="items">
        @foreach($saleRows as $row)
            <div class="card border-0 shadow-sm mb-3 item-row">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Barang</label>
                        <select name="product_id[]" class="form-select product-select" required>
                            <option value="">Pilih Barang</option>

                            @foreach($products as $product)
                                <option 
                                    value="{{ $product->id }}"
                                    @selected((string) $row['product_id'] === (string) $product->id)
                                >
                                    {{ $product->name }}
                                    - Stok: {{ $product->current_stock }} {{ $product->unit }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah Dibeli</label>
                        <input 
                            type="number" 
                            name="base_quantity[]" 
                            class="form-control base-quantity-input" 
                            min="1" 
                            value="{{ $row['base_quantity'] ?? 1 }}" 
                            required
                        >

                        <small class="text-muted quantity-help">
                            Jumlah mengikuti satuan dasar stok. Contoh: 8 pcs.
                        </small>
                    </div>

                    <div class="alert alert-info mb-3 breakdown-preview">
                        Pilih barang untuk melihat pecahan satuan.
                    </div>

                    <button type="button" class="btn btn-outline-danger btn-sm remove-item">
                        Hapus
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    <button type="button" id="addItem" class="btn btn-outline-success w-100 mb-3">
        + Tambah Barang
    </button>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <h6 class="fw-bold mb-3">Ringkasan Belanja</h6>

            <div class="row g-2">
                <div class="col-12 col-md-3">
                    <div class="border rounded p-3 bg-light">
                        <small class="text-muted">Total Barang</small>
                        <div class="fw-bold fs-5" id="summaryTotalItems">0 item</div>
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <div class="border rounded p-3 bg-light">
                        <small class="text-muted">Total Belanja</small>
                        <div class="fw-bold fs-5 text-success" id="summarySubtotal">Rp 0</div>
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <div class="border rounded p-3 bg-light">
                        <small class="text-muted">Total Bayar</small>
                        <div class="fw-bold fs-5 text-primary" id="summaryPaid">Rp 0</div>
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <div class="border rounded p-3 bg-light">
                        <small class="text-muted">Kembalian / Piutang</small>
                        <div class="fw-bold fs-5" id="summaryChange">Rp 0</div>
                    </div>
                </div>
            </div>

            <small class="text-muted d-block mt-2">
                Perhitungan ini hanya preview. Sistem tetap menghitung ulang saat transaksi disimpan.
            </small>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Pilih Pelanggan Lama</label>
                <select name="customer_id" class="form-select">
                    <option value="">Umum / Pelanggan Baru</option>

                    @foreach($customers as $customer)
                        <option 
                            value="{{ $customer->id }}"
                            @selected((string) $selectedCustomerId === (string) $customer->id)
                        >
                            {{ $customer->name }} {{ $customer->phone ? '- ' . $customer->phone : '' }}
                        </option>
                    @endforeach
                </select>

                <small class="text-muted">
                    Kalau pelanggan belum ada, isi data pelanggan baru di bawah.
                </small>
            </div>
            
            <div class="border rounded p-3 mb-3 bg-light">
                <h6 class="fw-bold mb-3">Data Pelanggan Baru</h6>
            
                <div class="mb-2">
                    <label class="form-label">Nama Pelanggan Baru</label>
                    <input 
                        type="text" 
                        name="new_customer_name" 
                        class="form-control" 
                        value="{{ $newCustomerName }}"
                        placeholder="Contoh: Ibu Siti"
                    >
                </div>
            
                <div class="mb-2">
                    <label class="form-label">No HP</label>
                    <input 
                        type="text" 
                        name="new_customer_phone" 
                        class="form-control" 
                        value="{{ $newCustomerPhone }}"
                        placeholder="Opsional"
                    >
                </div>
            
                <div class="mb-2">
                    <label class="form-label">Alamat</label>
                    <textarea 
                        name="new_customer_address" 
                        class="form-control" 
                        rows="2" 
                        placeholder="Opsional"
                    >{{ $newCustomerAddress }}</textarea>
                </div>
            
                <small class="text-muted">
                    Data ini akan otomatis masuk ke menu Pelanggan di admin.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Diskon</label>
                <input 
                    type="number" 
                    name="discount" 
                    id="discountInput" 
                    class="form-control" 
                    value="{{ $discount }}" 
                    min="0"
                >
            </div>

            <div class="border rounded p-3 mb-3">
                <h6 class="fw-bold mb-3">Pembayaran</h6>
            
                <div class="row g-2">
                    <div class="col-12 col-md-6">
                        <label class="form-label">Metode Pembayaran 1</label>
                        <select name="payment_method_1" class="form-select" required>
                            <option value="cash" @selected($paymentMethod1 === 'cash')>Cash</option>
                            <option value="transfer" @selected($paymentMethod1 === 'transfer')>Transfer</option>
                            <option value="qris" @selected($paymentMethod1 === 'qris')>QRIS</option>
                        </select>
                    </div>
            
                    <div class="col-12 col-md-6">
                        <label class="form-label">Nominal Pembayaran 1</label>
                        <input 
                            type="number" 
                            name="paid_amount_1" 
                            id="paidAmount1" 
                            class="form-control payment-input" 
                            value="{{ $paidAmount1 }}" 
                            min="0" 
                            required
                        >
                    </div>
            
                    <div class="col-12 col-md-6">
                        <label class="form-label">Metode Pembayaran 2</label>
                        <select name="payment_method_2" class="form-select">
                            <option value="" @selected($paymentMethod2 === '')>Tidak Ada</option>
                            <option value="cash" @selected($paymentMethod2 === 'cash')>Cash</option>
                            <option value="transfer" @selected($paymentMethod2 === 'transfer')>Transfer</option>
                            <option value="qris" @selected($paymentMethod2 === 'qris')>QRIS</option>
                        </select>

                        <small class="text-muted">
                            Isi jika pelanggan ingin melunasi sisa dengan metode lain.
                        </small>
                    </div>
            
                    <div class="col-12 col-md-6">
                        <label class="form-label">Nominal Pembayaran 2</label>
                        <input 
                            type="number" 
                            name="paid_amount_2" 
                            id="paidAmount2" 
                            class="form-control payment-input" 
                            value="{{ $paidAmount2 }}" 
                            min="0"
                        >
                    </div>
                </div>
            
                <small class="text-muted d-block mt-2">
                    Jika total pembayaran masih kurang dari total belanja, sisa otomatis masuk piutang.
                </small>
            </div>

            <div class="row g-2">
                <div class="col-12 col-md-6">
                    <button 
                        type="submit"
                        class="btn btn-warning btn-lg w-100"
                        formaction="{{ route('kasir.pending-sales.store') }}"
                        id="pendingBtn"
                    >
                        Simpan Sementara
                    </button>
                </div>

                <div class="col-12 col-md-6">
                    <button 
                        type="submit"
                        class="btn btn-success btn-lg w-100"
                        id="submitBtn"
                    >
                        Simpan Transaksi
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('scripts')
@php
    $productsData = $products->mapWithKeys(function ($product) {
        return [
            $product->id => [
                'id' => $product->id,
                'name' => $product->name,
                'base_unit' => $product->unit,
                'current_stock' => (int) $product->current_stock,
                'units' => $product->units
                    ->sortByDesc('conversion_qty')
                    ->map(function ($unit) {
                        return [
                            'id' => $unit->id,
                            'name' => $unit->name,
                            'conversion_qty' => (int) $unit->conversion_qty,
                            'selling_price' => (float) $unit->selling_price,
                        ];
                    })
                    ->values(),
            ],
        ];
    });
@endphp

<script>
    const items = document.getElementById('items');
    const addItem = document.getElementById('addItem');

    const productsData = {!! json_encode($productsData) !!};

    function formatRupiah(value) {
        return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
    }

    function calculateBreakdown(productId, baseQuantity) {
        const product = productsData[productId];

        if (!product || !baseQuantity || baseQuantity <= 0) {
            return {
                breakdown: [],
                subtotal: 0,
                totalBaseQuantity: 0,
                remaining: 0,
                baseUnit: product ? product.base_unit : '',
            };
        }

        let remaining = Number(baseQuantity);
        let subtotal = 0;
        const breakdown = [];

        const units = product.units || [];

        units.forEach((unit) => {
            const conversionQty = Number(unit.conversion_qty);

            if (conversionQty <= 0) {
                return;
            }

            const qty = Math.floor(remaining / conversionQty);

            if (qty > 0) {
                const lineSubtotal = qty * Number(unit.selling_price);

                breakdown.push({
                    unit_name: unit.name,
                    qty: qty,
                    conversion_qty: conversionQty,
                    selling_price: Number(unit.selling_price),
                    subtotal: lineSubtotal,
                });

                subtotal += lineSubtotal;
                remaining -= qty * conversionQty;
            }
        });

        return {
            breakdown: breakdown,
            subtotal: subtotal,
            totalBaseQuantity: Number(baseQuantity) - remaining,
            remaining: remaining,
            baseUnit: product.base_unit,
        };
    }

    function refreshRow(row) {
        const productSelect = row.querySelector('.product-select');
        const quantityInput = row.querySelector('.base-quantity-input');
        const preview = row.querySelector('.breakdown-preview');
        const quantityHelp = row.querySelector('.quantity-help');

        const productId = productSelect.value;
        const baseQuantity = Number(quantityInput.value || 0);
        const product = productsData[productId];

        if (!productId || !product) {
            preview.className = 'alert alert-info mb-3 breakdown-preview';
            preview.innerHTML = 'Pilih barang untuk melihat pecahan satuan.';
            quantityHelp.innerText = 'Jumlah mengikuti satuan dasar stok.';
            return;
        }

        quantityHelp.innerText = 'Stok tersedia: ' + product.current_stock + ' ' + product.base_unit;

        if (baseQuantity > product.current_stock) {
            preview.className = 'alert alert-danger mb-3 breakdown-preview';
            preview.innerHTML = 'Stok tidak cukup. Stok tersedia hanya ' + product.current_stock + ' ' + product.base_unit + '.';
            return;
        }

        const result = calculateBreakdown(productId, baseQuantity);

        if (result.breakdown.length === 0 || result.remaining > 0) {
            preview.className = 'alert alert-warning mb-3 breakdown-preview';
            preview.innerHTML = 'Satuan jual belum lengkap. Pastikan ada satuan dasar seperti pcs dengan isi 1.';
            return;
        }

        const breakdownText = result.breakdown.map((item) => {
            return item.qty + ' ' + item.unit_name + ' x ' + formatRupiah(item.selling_price);
        }).join('<br>');

        preview.className = 'alert alert-success mb-3 breakdown-preview';
        preview.innerHTML = `
            <strong>Rincian:</strong><br>
            ${breakdownText}
            <hr class="my-2">
            <strong>Subtotal: ${formatRupiah(result.subtotal)}</strong>
        `;
    }

    function calculateTotals() {
        const rows = document.querySelectorAll('.item-row');

        let subtotal = 0;
        let totalItems = 0;

        rows.forEach((row) => {
            const productId = row.querySelector('.product-select').value;
            const baseQuantity = Number(row.querySelector('.base-quantity-input').value || 0);

            const result = calculateBreakdown(productId, baseQuantity);

            subtotal += result.subtotal;
            totalItems += baseQuantity;
        });

        const discount = Number(document.getElementById('discountInput').value || 0);
        const grandTotal = Math.max(subtotal - discount, 0);

        const paidAmount1 = Number(document.getElementById('paidAmount1').value || 0);
        const paidAmount2 = Number(document.getElementById('paidAmount2').value || 0);
        const totalPaid = paidAmount1 + paidAmount2;

        const change = Math.max(totalPaid - grandTotal, 0);
        const debt = Math.max(grandTotal - totalPaid, 0);

        document.getElementById('summaryTotalItems').innerText = totalItems + ' item';
        document.getElementById('summarySubtotal').innerText = formatRupiah(grandTotal);
        document.getElementById('summaryPaid').innerText = formatRupiah(totalPaid);

        const summaryChange = document.getElementById('summaryChange');

        if (debt > 0) {
            summaryChange.className = 'fw-bold fs-5 text-danger';
            summaryChange.innerText = 'Piutang ' + formatRupiah(debt);
        } else {
            summaryChange.className = 'fw-bold fs-5 text-success';
            summaryChange.innerText = formatRupiah(change);
        }
    }

    function refreshAll() {
        document.querySelectorAll('.item-row').forEach((row) => {
            refreshRow(row);
        });

        calculateTotals();
    }

    addItem.addEventListener('click', function () {
        const firstItem = document.querySelector('.item-row');
        const clone = firstItem.cloneNode(true);

        clone.querySelector('.product-select').value = '';
        clone.querySelector('.base-quantity-input').value = 1;
        clone.querySelector('.breakdown-preview').className = 'alert alert-info mb-3 breakdown-preview';
        clone.querySelector('.breakdown-preview').innerHTML = 'Pilih barang untuk melihat pecahan satuan.';
        clone.querySelector('.quantity-help').innerText = 'Jumlah mengikuti satuan dasar stok.';

        items.appendChild(clone);

        refreshAll();
    });

    document.addEventListener('change', function (e) {
        if (
            e.target.classList.contains('product-select') ||
            e.target.classList.contains('payment-input') ||
            e.target.id === 'discountInput'
        ) {
            refreshAll();
        }
    });

    document.addEventListener('input', function (e) {
        if (
            e.target.classList.contains('base-quantity-input') ||
            e.target.classList.contains('payment-input') ||
            e.target.id === 'discountInput'
        ) {
            refreshAll();
        }
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-item')) {
            const rows = document.querySelectorAll('.item-row');

            if (rows.length > 1) {
                e.target.closest('.item-row').remove();
                refreshAll();
            }
        }
    });

    const saleForm = document.getElementById('saleForm');

    saleForm.addEventListener('submit', function (e) {
        const clickedButton = e.submitter;

        document.querySelectorAll('button[type="submit"]').forEach((button) => {
            button.disabled = true;
        });

        if (clickedButton) {
            clickedButton.innerText = clickedButton.id === 'pendingBtn'
                ? 'Menyimpan Sementara...'
                : 'Menyimpan Transaksi...';
        }
    });

    refreshAll();
</script>
@endsection