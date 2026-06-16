@extends('layouts.kasir')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold">Dashboard Kasir</h4>
    <p class="text-muted mb-0">Ringkasan transaksi toko hari ini.</p>
</div>

<div class="row g-3">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <small class="text-muted">Penjualan Hari Ini</small>
                <h5 class="fw-bold mt-2">
                    Rp {{ number_format($todaySales, 0, ',', '.') }}
                </h5>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <small class="text-muted">Jumlah Barang</small>
                <h5 class="fw-bold mt-2">{{ $productCount }}</h5>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <small class="text-muted">Stok Menipis</small>
                <h5 class="fw-bold mt-2">{{ $lowStockCount }}</h5>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <small class="text-muted">Total Piutang</small>
                <h5 class="fw-bold mt-2">
                    Rp {{ number_format($debtTotal, 0, ',', '.') }}
                </h5>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('kasir.sales.create') }}" class="btn btn-success btn-lg w-100">
        Mulai Transaksi
    </a>
</div>
@endsection