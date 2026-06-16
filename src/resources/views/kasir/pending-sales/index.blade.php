@extends('layouts.kasir')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-1">Transaksi Pending</h4>
        <p class="text-muted mb-0">Daftar transaksi yang disimpan sementara.</p>
    </div>

    <a href="{{ route('kasir.sales.create') }}" class="btn btn-success">
        + Transaksi Baru
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body">
        @if($pendingSales->isEmpty())
            <div class="alert alert-warning mb-0">
                Belum ada transaksi pending.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pelanggan</th>
                            <th>Kasir</th>
                            <th>Jumlah Item</th>
                            <th>Total Sementara</th>
                            <th>Disimpan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingSales as $pendingSale)
                            <tr>
                                <td class="fw-bold">
                                    {{ $pendingSale->code }}
                                </td>

                                <td>
                                    {{ $pendingSale->customer?->name 
                                        ?? $pendingSale->new_customer_name 
                                        ?? 'Umum' }}
                                </td>

                                <td>
                                    {{ $pendingSale->user?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ count($pendingSale->items ?? []) }} item
                                </td>

                                <td>
                                    Rp {{ number_format($pendingSale->estimated_total, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $pendingSale->created_at?->format('d/m/Y H:i') }}
                                </td>

                                <td class="text-end">
                                    <a 
                                        href="{{ route('kasir.pending-sales.resume', $pendingSale) }}" 
                                        class="btn btn-sm btn-primary"
                                    >
                                        Lanjutkan
                                    </a>

                                    <form 
                                        action="{{ route('kasir.pending-sales.destroy', $pendingSale) }}" 
                                        method="POST" 
                                        class="d-inline"
                                        onsubmit="return confirm('Batalkan transaksi pending ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-outline-danger">
                                            Batalkan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $pendingSales->links() }}
            </div>
        @endif
    </div>
</div>
@endsection