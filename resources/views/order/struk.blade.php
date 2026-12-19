<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk Pesanan #{{ $order->id }} - Café De'Homebase</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            background: #120c09;
            padding: 28px 16px;
        }

        .struk-box {
            max-width: 340px;
            margin: 0 auto;
            background: #ffffff;
            color: #1a120d;
            padding: 22px 20px;
            border: 1px dashed #333;
            border-radius: 6px;
        }

        .center {
            text-align: center;
        }

        .badge {
            background: #1a120d;
            color: #faf3eb;
            padding: 6px 12px;
            font-weight: bold;
            font-size: 15px;
            display: inline-block;
            margin: 10px 0 4px;
            letter-spacing: 0.5px;
        }

        hr {
            border: none;
            border-top: 1px dashed #333;
            margin: 12px 0;
        }

        table {
            width: 100%;
            font-size: 14px;
            border-collapse: collapse;
        }

        .item-row td {
            padding-bottom: 8px;
        }

        .item-row:last-child td {
            padding-bottom: 0;
        }

        .total-table td {
            padding: 2px 0;
        }

        .no-print {
            text-align: center;
            margin-top: 22px;
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-family: sans-serif;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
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
                border-radius: 0;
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
                    DI TEMPAT — {{ strtoupper($order->meja->nomor_meja ?? '-') }}
                @else
                    BAWA PULANG — {{ $order->nomor_antrean }}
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
            @foreach ($order->items as $item)
                <tr class="item-row">
                    <td>
                        <strong>{{ $item->produk->nama_produk ?? '-' }}</strong><br>
                        {{ $item->jumlah }} x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                    </td>
                    <td style="text-align:right; vertical-align:bottom; white-space:nowrap;">
                        <strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                    </td>
                </tr>
            @endforeach
        </table>

        @if ($order->catatan)
            <hr>
            <div><strong>Catatan Dapur/Bar:</strong><br>{{ $order->catatan }}</div>
        @endif

        <hr>
        <table class="total-table">
            <tr>
                <td><strong>TOTAL BAYAR (LUNAS)</strong></td>
                <td style="text-align:right; white-space:nowrap;">
                    <strong>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong>
                </td>
            </tr>

            @if (($order->metode_pembayaran ?? 'tunai') === 'tunai')
                <tr>
                    <td>Tunai (Cash)</td>
                    <td style="text-align:right; white-space:nowrap;">
                        Rp {{ number_format($order->uang_dibayar ?? $order->total_harga, 0, ',', '.') }}
                    </td>
                </tr>
                <tr>
                    <td>Kembalian</td>
                    <td style="text-align:right; white-space:nowrap;">
                        Rp {{ number_format($order->kembalian ?? 0, 0, ',', '.') }}
                    </td>
                </tr>
            @else
                <tr>
                    <td>Metode Pembayaran</td>
                    <td style="text-align:right; white-space:nowrap;">QRIS (Uang Pas)</td>
                </tr>
            @endif
        </table>
        <hr>
        <div class="center">
            <small>Terima kasih sudah mampir ke<br>Café De'Homebase!</small>
        </div>
    </div>

    <div class="no-print">
        <button onclick="window.print()" class="btn" style="background:#d4a359; color:#120c09;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 6 2 18 2 18 9" />
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                <rect x="6" y="14" width="12" height="8" />
            </svg>
            Cetak Struk
        </button>
        <a href="{{ route('order.index') }}" class="btn"
            style="background:rgba(250,243,235,0.12); color:#faf3eb; border:1px solid rgba(250,243,235,0.2);">
            Kembali ke Daftar Pesanan
        </a>
    </div>
</body>

</html>
