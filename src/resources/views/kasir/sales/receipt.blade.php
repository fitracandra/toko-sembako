<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Nota {{ $sale->invoice_number }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            background: #f5f5f5;
            margin: 0;
            padding: 20px;
        }

        .receipt {
            width: 320px;
            background: #fff;
            margin: 0 auto;
            padding: 16px;
            border: 1px solid #ddd;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .fw-bold {
            font-weight: bold;
        }

        .mb-0 {
            margin-bottom: 0;
        }

        hr {
            border: none;
            border-top: 1px dashed #333;
            margin: 10px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 3px 0;
            vertical-align: top;
        }

        .actions {
            text-align: center;
            margin-top: 16px;
        }

        .btn {
            display: inline-block;
            padding: 8px 12px;
            border: none;
            text-decoration: none;
            color: white;
            background: #198754;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-secondary {
            background: #6c757d;
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .receipt {
                width: 100%;
                border: none;
                margin: 0;
                padding: 0;
            }

            .actions {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="receipt">
    <div class="text-center">
        <h3 class="mb-0">TOKO SEMBAKO</h3>
        <div>Jl. Contoh Alamat Toko</div>
        <div>Telp: 0812-0000-0000</div>
    </div>

    <hr>

    <table>
        <tr>
            <td>No Nota</td>
            <td class="text-right">{{ $sale->invoice_number }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td class="text-right">{{ $sale->sale_date?->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td class="text-right">{{ $sale->user?->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>Pelanggan</td>
            <td class="text-right">{{ $sale->customer?->name ?? 'Umum' }}</td>
        </tr>
    </table>

    <hr>

    <table>
        @foreach($sale->items as $item)
            <tr>
                <td colspan="2" class="fw-bold">
                    {{ $item->product?->name ?? '-' }}
                </td>
            </tr>
            <tr>
                <td>
                    {{ $item->quantity }} x Rp {{ number_format($item->selling_price, 0, ',', '.') }}
                </td>
                <td class="text-right">
                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                </td>
            </tr>
        @endforeach
    </table>

    <hr>

    <table>
        <tr>
            <td>Subtotal</td>
            <td class="text-right">
                Rp {{ number_format($sale->subtotal, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td>Diskon</td>
            <td class="text-right">
                Rp {{ number_format($sale->discount, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td class="fw-bold">Total</td>
            <td class="text-right fw-bold">
                Rp {{ number_format($sale->grand_total, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td>Dibayar</td>
            <td class="text-right">
                Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td>Kembalian</td>
            <td class="text-right">
                Rp {{ number_format($sale->change_amount, 0, ',', '.') }}
            </td>
        </tr>

        @if($sale->debt)
            <tr>
                <td>Sisa Piutang</td>
                <td class="text-right">
                    Rp {{ number_format($sale->debt->remaining_debt, 0, ',', '.') }}
                </td>
            </tr>
        @endif
    </table>

    @if($sale->payments->isNotEmpty())
        <hr>

        <div class="fw-bold">Detail Pembayaran:</div>

        <table>
            @foreach($sale->payments as $payment)
                <tr>
                    <td>{{ strtoupper($payment->payment_method) }}</td>
                    <td class="text-right">
                        Rp {{ number_format($payment->amount, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </table>
    @endif

    <hr>

    <div class="text-center">
        <p class="mb-0">Terima kasih sudah berbelanja</p>
        <p>Barang yang sudah dibeli tidak dapat dikembalikan</p>
    </div>
</div>

<div class="actions">
    <button onclick="window.print()" class="btn">
        Cetak Nota
    </button>

    <a href="{{ route('kasir.sales.create') }}" class="btn btn-secondary">
        Transaksi Baru
    </a>
</div>

</body>
</html>