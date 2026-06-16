<style>
    .restock-detail {
        font-family: Arial, sans-serif;
        color: #111827;
    }

    .restock-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }

    .restock-card {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 14px 16px;
        background: #ffffff;
    }

    .restock-label {
        font-size: 13px;
        color: #6b7280;
        margin-bottom: 5px;
    }

    .restock-value {
        font-size: 16px;
        font-weight: 700;
        color: #111827;
    }

    .restock-section {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 18px;
        background: #ffffff;
    }

    .restock-section-header {
        padding: 14px 16px;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        font-weight: 700;
        font-size: 16px;
    }

    .restock-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .restock-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .restock-table th {
        background: #f3f4f6;
        color: #374151;
        text-align: left;
        padding: 12px 14px;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
        font-weight: 700;
    }

    .restock-table td {
        padding: 12px 14px;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: top;
    }

    .restock-table tr:last-child td {
        border-bottom: none;
    }

    .text-right {
        text-align: right;
        white-space: nowrap;
    }

    .product-name {
        font-weight: 700;
        color: #111827;
        margin-bottom: 4px;
    }

    .product-unit {
        font-size: 12px;
        color: #6b7280;
    }

    .price-green {
        color: #16a34a;
        font-weight: 700;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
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

    .empty-box {
        padding: 18px;
        color: #6b7280;
        font-size: 14px;
    }

    @media (max-width: 768px) {
        .restock-grid,
        .summary-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="restock-detail">
    <div class="restock-grid">
        <div class="restock-card">
            <div class="restock-label">No Invoice</div>
            <div class="restock-value">
                {{ $purchase->invoice_number ?? '-' }}
            </div>
        </div>

        <div class="restock-card">
            <div class="restock-label">Tanggal Restock</div>
            <div class="restock-value">
                {{ $purchase->purchase_date?->format('d M Y') ?? '-' }}
            </div>
        </div>

        <div class="restock-card">
            <div class="restock-label">Nama PT / Tempat Beli</div>
            <div class="restock-value">
                {{ $purchase->supplier_name ?: '-' }}
            </div>
        </div>

        <div class="restock-card">
            <div class="restock-label">Admin</div>
            <div class="restock-value">
                {{ $purchase->user?->name ?? '-' }}
            </div>
        </div>
    </div>

    <div class="restock-section">
        <div class="restock-section-header">
            Daftar Barang Restock
        </div>

        @if($purchase->items->isEmpty())
            <div class="empty-box">
                Belum ada data barang pada restock ini.
            </div>
        @else
            <div class="restock-table-wrapper">
                <table class="restock-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Barang</th>
                            <th class="text-right">Jumlah</th>
                            <th class="text-right">Harga Beli</th>
                            <th class="text-right">Keuntungan</th>
                            <th class="text-right">Harga Jual Baru</th>
                            <th class="text-right">Subtotal Modal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($purchase->items as $item)
                            <tr>
                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <div class="product-name">
                                        {{ $item->product?->name ?? '-' }}
                                    </div>
                                    <div class="product-unit">
                                        Satuan dasar: {{ $item->product?->unit ?? '-' }}
                                    </div>
                                </td>

                                <td class="text-right">
                                    {{ number_format($item->quantity, 0, ',', '.') }}
                                    {{ $item->product?->unit ?? '' }}
                                </td>

                                <td class="text-right">
                                    Rp {{ number_format($item->purchase_price, 0, ',', '.') }}
                                </td>

                                <td class="text-right">
                                    Rp {{ number_format($item->profit_margin, 0, ',', '.') }}
                                </td>

                                <td class="text-right price-green">
                                    Rp {{ number_format($item->selling_price, 0, ',', '.') }}
                                </td>

                                <td class="text-right">
                                    <strong>
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </strong>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="summary-grid">
        <div class="summary-card">
            <div class="restock-label">Total Jenis Barang</div>
            <div class="summary-value">
                {{ $purchase->items->count() }} Barang
            </div>
        </div>

        <div class="summary-card">
            <div class="restock-label">Total Modal</div>
            <div class="summary-value price-green">
                Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}
            </div>
        </div>

        <div class="summary-card">
            <div class="restock-label">Catatan</div>
            <div class="summary-value" style="font-size: 14px; font-weight: 600;">
                {{ $purchase->notes ?: '-' }}
            </div>
        </div>
    </div>
</div>