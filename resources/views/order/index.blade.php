@extends('layouts.app')

@section('content')
    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div style="background:#f8d7da; color:#842029; padding:12px; border-radius:8px; margin-bottom:15px;">
            {{ session('error') }}
        </div>
    @endif

    <style>
        .order-table {
            width: 100%;
            border-collapse: collapse;
        }

        .order-table th,
        .order-table td {
            padding: 16px 14px;
            vertical-align: top;
            border-bottom: 1px solid rgba(212, 163, 89, 0.12);
        }

        .order-table th {
            font-size: 11.5px;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            color: #d4a359;
            font-weight: 700;
            white-space: nowrap;
        }

        .order-table td.text-center,
        .order-table th.text-center {
            text-align: center;
        }

        .order-table td.text-right,
        .order-table th.text-right {
            text-align: right;
        }

        .aksi-group {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            flex-wrap: nowrap;
        }

        .aksi-btn {
            height: 32px;
            padding: 0 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            text-decoration: none;
            cursor: pointer;
            box-sizing: border-box;
            white-space: nowrap;
            line-height: 1;
        }

        .aksi-struk {
            background: rgba(212, 163, 89, 0.14);
            color: #f3c97a;
            border: 1px solid rgba(212, 163, 89, 0.45);
        }

        .aksi-status {
            background: rgba(250, 243, 235, 0.08);
            color: #faf3eb;
            border: 1px solid rgba(250, 243, 235, 0.2);
        }

        .aksi-hapus {
            background: rgba(224, 82, 82, 0.14);
            color: #ff9494;
            border: 1px solid rgba(224, 82, 82, 0.4);
        }

        .badge-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 26px;
            padding: 0 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.4px;
            white-space: nowrap;
        }
    </style>

    <div class="card">
        <div
            style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px;">
            <h2 style="margin:0; display:flex; align-items:center; gap:8px;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                    <path d="M8 7h8" />
                    <path d="M8 11h8" />
                    <path d="M8 15h5" />
                </svg>
                Daftar Pesanan
            </h2>
            <a href="{{ route('order.create') }}" class="btn btn-tambah" style="margin-bottom:0;">+ Tambah Pesanan</a>
        </div>

        <div style="overflow-x:auto;">
            <table class="order-table">
                <thead>
                    <tr>
                        <th class="text-center" style="width:48px;">No</th>
                        <th style="width:160px;">Pemesan</th>
                        <th style="width:190px;">Tipe & Meja/Antrean</th>
                        <th>Menu & Catatan</th>
                        <th class="text-right" style="width:130px;">Total</th>
                        <th class="text-center" style="width:110px;">Status</th>
                        <th class="text-right" style="width:230px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $i => $o)
                        @php
                            $statusStyle = match ($o->status) {
                                'selesai'
                                    => 'background:rgba(92,184,92,0.16); color:#8ce99a; border:1px solid #5cb85c;',
                                'batal' => 'background:rgba(224,82,82,0.16); color:#ff9494; border:1px solid #e05252;',
                                default
                                    => 'background:rgba(212,163,89,0.16); color:#f3c97a; border:1px solid #d4a359;',
                            };
                        @endphp
                        <tr>
                            <td class="text-center" style="color:var(--text-latte, #c4b5a5);">{{ $i + 1 }}</td>
                            <td>
                                <strong style="display:block; margin-bottom:3px;">{{ $o->nama_pemesan }}</strong>
                                <small style="color:var(--text-latte, #c4b5a5); font-size:11.5px; white-space:nowrap;">
                                    {{ $o->created_at->format('d/m/Y H:i') }}
                                </small>
                            </td>
                            <td>
                                @if ($o->tipe_pesanan === 'dine-in')
                                    <span class="badge-pill" style="background:#6f4e37; color:#faf3eb;">
                                        DI TEMPAT ({{ $o->meja->nomor_meja ?? '-' }})
                                    </span>
                                @else
                                    <span class="badge-pill" style="background:#2b5c5b; color:#e6f4f3;">
                                        BAWA PULANG ({{ $o->nomor_antrean }})
                                    </span>
                                @endif
                            </td>
                            <td>

                                <div style="display:flex; flex-direction:column; gap:4px;">
                                    @foreach ($o->items as $item)
                                        <div
                                            style="display:flex; justify-content:space-between; align-items:center; gap:12px; line-height:1.4;">
                                            <span>{{ $item->produk->nama_produk ?? '-' }}</span>
                                            <strong style="color:#d4a359; white-space:nowrap;">x{{ $item->jumlah }}</strong>
                                        </div>
                                    @endforeach

                                    @if ($o->catatan)
                                        <div
                                            style="margin-top:6px; padding-top:6px; border-top:1px dashed rgba(212,163,89,0.22); color:#faf3eb; font-size:12.5px; line-height:1.4;">
                                            Catatan: {{ $o->catatan }}
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="text-right" style="white-space:nowrap;">
                                <strong style="display:block; margin-bottom:3px;">
                                    Rp {{ number_format($o->total_harga, 0, ',', '.') }}
                                </strong>
                                <small style="color:#d4a359; font-weight:600; font-size:11px; letter-spacing:0.4px;">
                                    {{ strtoupper($o->metode_pembayaran ?? 'TUNAI') }}
                                </small>
                            </td>
                            <td class="text-center">
                                <span class="badge-pill" style="{{ $statusStyle }}">
                                    {{ strtoupper($o->status) }}
                                </span>
                            </td>
                            <td class="text-right">
                                <div class="aksi-group">
                                    <a href="{{ route('order.struk', $o->id) }}" class="aksi-btn aksi-struk">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <polyline points="6 9 6 2 18 2 18 9" />
                                            <path
                                                d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                            <rect x="6" y="14" width="12" height="8" />
                                        </svg>
                                        Struk
                                    </a>
                                    <a href="{{ route('order.edit', $o->id) }}" class="aksi-btn aksi-status">Status</a>
                                    @if (auth()->user()->role === 'admin')
                                        <form action="{{ route('order.destroy', $o->id) }}" method="POST"
                                            style="display:inline; margin:0;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="aksi-btn aksi-hapus"
                                                onclick="return confirm('Hapus transaksi ini?')">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center" style="padding:32px; color:var(--text-latte, #c4b5a5);">
                                Belum ada pesanan yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
