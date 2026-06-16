<style>
    .history-detail {
        font-family: Arial, sans-serif;
        color: #111827;
    }

    .history-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }

    .history-card {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 14px 16px;
        background: #ffffff;
    }

    .history-label {
        font-size: 13px;
        color: #6b7280;
        margin-bottom: 5px;
    }

    .history-value {
        font-size: 16px;
        font-weight: 700;
        color: #111827;
    }

    .history-section {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 18px;
        background: #ffffff;
    }

    .history-section-header {
        padding: 14px 16px;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        font-weight: 700;
        font-size: 16px;
    }

    .history-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .history-table th {
        background: #f3f4f6;
        color: #374151;
        text-align: left;
        padding: 12px 14px;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
        font-weight: 700;
    }

    .history-table td {
        padding: 12px 14px;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: top;
    }

    .history-table tr:last-child td {
        border-bottom: none;
    }

    .text-right {
        text-align: right;
        white-space: nowrap;
    }

    .badge-in {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 8px;
        background: #dcfce7;
        color: #15803d;
        font-weight: 700;
        font-size: 12px;
    }

    .badge-out {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 8px;
        background: #fee2e2;
        color: #b91c1c;
        font-weight: 700;
        font-size: 12px;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .summary-card {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 14px 16px;
        background: #ffffff;
    }

    .summary-value {
        font-size: 18px;
        font-weight: 800;
        margin-top: 4px;
    }

    @media (max-width: 768px) {
        .history-grid,
        .summary-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="history-detail">
    <div class="history-grid">
        <div class="history-card">
            <div class="history-label">Invoice</div>
            <div class="history-value">
                {{ $invoice }}
            </div>
        </div>

        <div class="history-card">
            <div class="history-label">Tanggal</div>
            <div class="history-value">
                {{ $record->created_at?->format('d M Y H:i') ?? '-' }}
            </div>
        </div>

        <div class="history-card">
            <div class="history-label">Sumber</div>
            <div class="history-value">
                @if($record->source === 'restock')
                    Restock Barang
                @elseif(in_array($record->source, ['sale', 'mobile_sale']))
                    Penjualan
                @else
                    {{ ucfirst($record->source ?? '-') }}
                @endif
            </div>
        </div>

        <div class="history-card">
            <div class="history-label">Keterangan</div>
            <div class="history-value">
                {{ $sourceName }}
            </div>
        </div>

        <div class="history-card">
            <div class="history-label">Petugas</div>
            <div class="history-value">
                {{ $record->user?->name ?? '-' }}
            </div>
        </div>

        <div class="history-card">
            <div class="history-label">Jenis Pergerakan</div>
            <div class="history-value">
                @if($record->type === 'in')
                    <span class="badge-in">Masuk</span>
                @elseif($record->type === 'out')
                    <span class="badge-out">Keluar</span>
                @else
                    {{ ucfirst($record->type ?? '-') }}
                @endif
            </div>
        </div>
    </div>

    <div class="history-section">
        <div class="history-section-header">
            Daftar Barang
        </div>

        <div class="history-table-wrapper">
            <table class="history-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Barang</th>
                        <th class="text-right">Jumlah</th>
                        <th>Jenis</th>
                        <th>Sumber</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($movements as $movement)
                        <tr>
                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                <strong>{{ $movement->product?->name ?? '-' }}</strong>
                                <div style="font-size: 12px; color: #6b7280; margin-top: 3px;">
                                    Satuan dasar: {{ $movement->product?->unit ?? '-' }}
                                </div>
                            </td>

                            <td class="text-right">
                                {{ number_format($movement->quantity, 0, ',', '.') }}
                                {{ $movement->product?->unit ?? '' }}
                            </td>

                            <td>
                                @if($movement->type === 'in')
                                    <span class="badge-in">Masuk</span>
                                @elseif($movement->type === 'out')
                                    <span class="badge-out">Keluar</span>
                                @else
                                    {{ ucfirst($movement->type ?? '-') }}
                                @endif
                            </td>

                            <td>
                                @if($movement->source === 'restock')
                                    Restock
                                @elseif(in_array($movement->source, ['sale', 'mobile_sale']))
                                    Penjualan
                                @else
                                    {{ ucfirst($movement->source ?? '-') }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="summary-grid">
        <div class="summary-card">
            <div class="history-label">Total Jenis Barang</div>
            <div class="summary-value">
                {{ $movements->count() }} Barang
            </div>
        </div>

        <div class="summary-card">
            <div class="history-label">Catatan</div>
            <div class="summary-value" style="font-size: 14px; font-weight: 600;">
                @if($record->source === 'restock')
                    Barang masuk dari {{ $sourceName }}.
                @elseif(in_array($record->source, ['sale', 'mobile_sale']))
                    Barang keluar dari penjualan kasir.
                @else
                    -
                @endif
            </div>
        </div>
    </div>
</div>