@extends('layouts.kasir')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-1">Riwayat Transaksi</h4>
        <p class="text-muted mb-0">Daftar transaksi penjualan yang sudah tersimpan.</p>
    </div>

    <a href="{{ route('kasir.sales.create') }}" class="btn btn-bright-green">
        + Transaksi Baru
    </a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('kasir.sales.history') }}" class="row g-2">
            <div class="col-12 col-md-5">
                <input 
                    type="text" 
                    name="search" 
                    class="form-control" 
                    placeholder="Cari no invoice / nama pelanggan"
                    value="{{ request('search') }}"
                >
            </div>

            <div class="col-12 col-md-4">
                <input 
                    type="date" 
                    name="date" 
                    class="form-control"
                    value="{{ request('date') }}"
                >
            </div>

            <div class="col-12 col-md-3 d-flex gap-2">
                <button class="btn btn-bright-blue w-100">Cari</button>
                <a href="{{ route('kasir.sales.history') }}" class="btn btn-bright-orange">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        @if($sales->isEmpty())
            <div class="alert alert-warning mb-0">
                Belum ada transaksi.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No Invoice</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Kasir</th>
                            <th>Total</th>
                            <th>Dibayar</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($sales as $index => $sale)
                            <tr>
                                <td>{{ $sales->firstItem() + $index }}</td>

                                <td class="fw-bold">
                                    {{ $sale->invoice_number }}
                                </td>

                                <td>
                                    {{ $sale->sale_date?->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    {{ $sale->customer?->name ?? 'Umum' }}
                                </td>

                                <td>
                                    {{ $sale->user?->name ?? '-' }}
                                </td>

                                <td>
                                    Rp {{ number_format($sale->grand_total, 0, ',', '.') }}
                                </td>

                                <td>
                                    Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if($sale->payment_status === 'paid')
                                        <span class="badge bg-success">Lunas</span>
                                    @elseif($sale->payment_status === 'partial')
                                        <span class="badge bg-warning text-dark">Sebagian</span>
                                    @else
                                        <span class="badge bg-danger">Piutang</span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <a 
                                    href="{{ route('kasir.sales.receipt', $sale) }}" 
                                    class="btn btn-sm btn-bright-purple"
                                >
                                    Lihat Nota
                                </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $sales->links() }}
            </div>
        @endif
    </div>
</div>
@endsection