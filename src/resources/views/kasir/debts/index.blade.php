@extends('layouts.kasir')

@section('content')
<div class="mb-3">
    <h4 class="fw-bold">Pembayaran Piutang</h4>
    <p class="text-muted mb-0">Daftar pelanggan yang masih memiliki sisa piutang.</p>
</div>

@if($debts->isEmpty())
    <div class="alert alert-success">
        Tidak ada piutang yang belum lunas.
    </div>
@endif

<div class="row g-3">
    @foreach($debts as $debt)
        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-1">
                        {{ $debt->customer?->name ?? 'Tanpa Nama' }}
                    </h5>

                    <p class="text-muted mb-2">
                        Invoice: {{ $debt->sale?->invoice_number ?? '-' }}
                    </p>

                    <div class="mb-2">
                        <small>Total Piutang</small>
                        <div class="fw-bold">
                            Rp {{ number_format($debt->total_debt, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="mb-2">
                        <small>Sudah Dibayar</small>
                        <div class="fw-bold text-success">
                            Rp {{ number_format($debt->paid_debt, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small>Sisa Piutang</small>
                        <div class="fw-bold text-danger">
                            Rp {{ number_format($debt->remaining_debt, 0, ',', '.') }}
                        </div>
                    </div>

                    <form method="POST" action="{{ route('kasir.debts.pay', $debt) }}">
                        @csrf

                        <div class="mb-2">
                            <label class="form-label">Nominal Bayar</label>
                            <input 
                                type="number" 
                                name="amount" 
                                class="form-control" 
                                min="1" 
                                max="{{ $debt->remaining_debt }}" 
                                required
                            >
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Metode Pembayaran</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="cash">Cash</option>
                                <option value="transfer">Transfer</option>
                                <option value="qris">QRIS</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan</label>
                            <textarea name="note" class="form-control" rows="2"></textarea>
                        </div>

                        <button class="btn btn-success w-100">
                            Simpan Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection