<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk Pesanan #{{ $order->id }} - Café De'Homebase</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            background: #f4f4f4;
            padding: 20px;
        }

        .struk-box {
            max-width: 340px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border: 1px dashed #333;
        }

        .center {
            text-align: center;
        }

        .badge {
            background: #222;
            color: white;
            padding: 6px 10px;
            font-weight: bold;
            font-size: 16px;
            display: inline-block;
            margin: 8px 0;
        }

        hr {
            border: none;
            border-top: 1px dashed #333;
            margin: 12px 0;
        }

        table {
            width: 100%;
            font-size: 14px;
        }

        .no-print {
            text-align: center;
            margin-top: 20px;
        }

        .btn {
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                background: white;
                padding: 0;
            }

            .struk-box {
                border: none;
            }
        }
    </style>
</head>

<body>
    <div class="struk-box">
        <div class="center">
            <h3 style="margin:0;">CAFÉ DE'HOMEBASE</h3>
            <small>Jl. Asrama Tribrata, Duri, Riau</small><br>
            <div class="badge">
                @if ($order->tipe_pesanan === 'dine-in')
                    [DINE-IN — {{ strtoupper($order->meja->nomor_meja ?? '-') }}]
                @else
                    [TAKEAWAY — {{ $order->nomor_antrean }}]
                @endif
            </div>
        </div>

        <hr>
        <table>
            <tr>
                <td>No. Nota</td>
                <td>: #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>: {{ $order->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td>Pemesan</td>
                <td>: {{ $order->nama_pemesan }}</td>
            </tr>
            <tr>
                <td>Kasir</td>
                <td>: {{ $order->user->name ?? 'Kasir' }}</td>
            </tr>
        </table>
        <hr>

        <table>
            <tr>
                <td><strong>{{ $order->produk->nama_produk ?? '-' }}</strong><br>
                    {{ $order->jumlah }} x Rp {{ number_format($order->produk->harga ?? 0, 0, ',', '.') }}
                </td>
                <td style="text-align:right; vertical-align:bottom;">
                    <strong>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong>
                </td>
            </tr>
        </table>

        @if ($order->catatan)
            <hr>
            <div><strong>Catatan Dapur/Bar:</strong><br>{{ $order->catatan }}</div>
        @endif

        <hr>
        <table>
            <tr>
                <td><strong>TOTAL BAYAR (LUNAS)</strong></td>
                <td style="text-align:right;"><strong>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong>
                </td>
            </tr>
        </table>
        <hr>
        <div class="center">
            <small>Terima kasih telah berkunjung ke<br>Café De'Homebase!</small>
        </div>
    </div>

    <div class="no-print">
        <button onclick="window.print()" class="btn" style="background:#6f4e37; color:white;">🖨️ Cetak
            Struk</button>
        <a href="{{ route('order.index') }}" class="btn" style="background:#ccc; color:#222;">Kembali ke Daftar
            Order</a>
    </div>
</body>

</html>
