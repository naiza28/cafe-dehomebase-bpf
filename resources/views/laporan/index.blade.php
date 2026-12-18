@extends('layouts.app')

@section('content')
    @extends('layouts.app')

@section('content')
    @php
        $totalOmzet = $totalOmzet ?? ($orders->sum('total_harga') ?? 0);
        $totalTransaksi = $totalTransaksi ?? ($orders->count() ?? 0);
        $omzetDineIn = $omzetDineIn ?? ($dineInOmzet ?? $orders->where('tipe_order', 'dine_in')->sum('total_harga'));
        $transaksiDineIn = $transaksiDineIn ?? ($dineInCount ?? $orders->where('tipe_order', 'dine_in')->count());
        $omzetTakeaway =
            $omzetTakeaway ?? ($takeawayOmzet ?? $orders->where('tipe_order', 'takeaway')->sum('total_harga'));
        $transaksiTakeaway =
            $transaksiTakeaway ?? ($takeawayCount ?? $orders->where('tipe_order', 'takeaway')->count());
    @endphp

    <div class="card">
        <div class="card">
            {{-- Header & Tombol Cetak --}}
            <div
                style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; padding-bottom: 18px; border-bottom: 1px solid var(--border-latte);">
                <div>
                    <span
                        style="font-size: 11px; letter-spacing: 2px; color: var(--accent-gold); font-weight: 700; text-transform: uppercase; display: block; margin-bottom: 4px;">
                        OWNER ANALYTICS & INSIGHTS
                    </span>
                    <h2 style="font-size: 28px; margin: 0;">📊 Laporan Penjualan & Evaluasi Operasional</h2>
                </div>

                <button type="button" onclick="window.print()" class="btn"
                    style="background: rgba(212, 163, 89, 0.16); color: var(--accent-gold); border: 1px solid rgba(212, 163, 89, 0.4);">
                    🖨️ Cetak / Simpan PDF
                </button>
            </div>

            {{-- Filter Tanggal dalam Box Gelap Elegan --}}
            <form action="{{ route('laporan.index') }}" method="GET"
                style="background: var(--bg-card-soft); border: 1px solid var(--border-latte); border-radius: 14px; padding: 16px 20px; display: grid; grid-template-columns: 1fr 1fr auto; gap: 14px; align-items: end; margin-bottom: 26px;">
                <div>
                    <label
                        style="display: block; font-size: 12px; color: var(--text-latte); margin-bottom: 6px; font-weight: 600;">Dari
                        Tanggal</label>
                    <input type="date" name="dari" value="{{ request('dari', $dari ?? date('Y-m-01')) }}">
                </div>
                <div>
                    <label
                        style="display: block; font-size: 12px; color: var(--text-latte); margin-bottom: 6px; font-weight: 600;">Sampai
                        Tanggal</label>
                    <input type="date" name="sampai" value="{{ request('sampai', $sampai ?? date('Y-m-d')) }}">
                </div>
                <button type="submit" class="btn btn-tambah" style="margin-bottom: 0; height: 42px; padding: 0 24px;">
                    🔍 Tampilkan Data
                </button>
            </form>

            {{-- 3 Kartu KPI Sejajar Horizontal (Grid) --}}
            <div
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-bottom: 32px;">
                {{-- Card 1: Total Omzet --}}
                <div
                    style="background: linear-gradient(145deg, #261a14 0%, #1c120e 100%); border: 1px solid rgba(212, 163, 89, 0.35); border-left: 4px solid var(--accent-gold); border-radius: 16px; padding: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <span style="font-size: 13px; color: var(--text-latte); font-weight: 600;">Total Omzet</span>
                        <span
                            style="width: 34px; height: 34px; border-radius: 10px; background: rgba(212, 163, 89, 0.15); display: inline-flex; align-items: center; justify-content: center; font-size: 16px;">💰</span>
                    </div>
                    <div
                        style="font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: var(--accent-gold); margin-bottom: 4px;">
                        Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                    </div>
                    <small style="font-size: 12px; color: var(--text-latte);">{{ $totalTransaksi }} Transaksi
                        Berhasil</small>
                </div>

                {{-- Card 2: Penjualan Dine-In --}}
                <div
                    style="background: var(--bg-card-soft); border: 1px solid var(--border-latte); border-left: 4px solid #5cb85c; border-radius: 16px; padding: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <span style="font-size: 13px; color: var(--text-latte); font-weight: 600;">Penjualan Dine-In</span>
                        <span
                            style="width: 34px; height: 34px; border-radius: 10px; background: rgba(92, 184, 92, 0.15); display: inline-flex; align-items: center; justify-content: center; font-size: 16px;">🪑</span>
                    </div>
                    <div
                        style="font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: var(--text-cream); margin-bottom: 4px;">
                        Rp {{ number_format($omzetDineIn, 0, ',', '.') }}
                    </div>
                    <small style="font-size: 12px; color: var(--text-latte);">{{ $transaksiDineIn }} Transaksi
                        Dine-In</small>
                </div>

                {{-- Card 3: Penjualan Takeaway --}}
                <div
                    style="background: var(--bg-card-soft); border: 1px solid var(--border-latte); border-left: 4px solid #6ba4e8; border-radius: 16px; padding: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <span style="font-size: 13px; color: var(--text-latte); font-weight: 600;">Penjualan Takeaway</span>
                        <span
                            style="width: 34px; height: 34px; border-radius: 10px; background: rgba(107, 164, 232, 0.15); display: inline-flex; align-items: center; justify-content: center; font-size: 16px;">🛍️</span>
                    </div>
                    <div
                        style="font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: var(--text-cream); margin-bottom: 4px;">
                        Rp {{ number_format($omzetTakeaway, 0, ',', '.') }}
                    </div>
                    <small style="font-size: 12px; color: var(--text-latte);">{{ $transaksiTakeaway }} Transaksi
                        Takeaway</small>
                </div>
            </div>

            {{-- Section 5 Menu Terlaris dengan Visual Bar --}}
            <div style="margin-bottom: 34px;">
                <h3 style="font-size: 20px; margin-bottom: 14px; display: flex; align-items: center; gap: 8px;">
                    🏆 5 Menu Terlaris
                </h3>

                @php
                    $maxTerjual = $menuTerlaris->max('total_qty') ?: 1;
                @endphp

                <table>
                    <thead>
                        <tr>
                            <th style="width: 90px;">Peringkat</th>
                            <th>Nama Menu</th>
                            <th style="width: 240px;">Performa Penjualan</th>
                            <th style="text-align: right;">Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($menuTerlaris as $index => $item)
                            @php
                                $persen = round(($item->total_qty / $maxTerjual) * 100);
                                $rankBadge =
                                    $index === 0
                                        ? 'background: rgba(212,163,89,0.22); color: #f3c97a; border: 1px solid #d4a359;'
                                        : 'background: rgba(255,255,255,0.06); color: var(--text-latte); border: 1px solid var(--border-latte);';
                            @endphp
                            <tr>
                                <td>
                                    <span
                                        style="{{ $rankBadge }} padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700;">
                                        #{{ $index + 1 }}
                                    </span>
                                </td>
                                <td style="font-weight: 600;">{{ $item->produk->nama_produk ?? '-' }}</td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div
                                            style="flex: 1; height: 7px; background: rgba(255,255,255,0.08); border-radius: 999px; overflow: hidden;">
                                            <div
                                                style="width: {{ $persen }}%; height: 100%; background: var(--accent-gold); border-radius: 999px;">
                                            </div>
                                        </div>
                                        <span
                                            style="font-size: 12.5px; color: var(--text-latte); min-width: 75px;">{{ $item->total_qty }}
                                            porsi/cup</span>
                                    </div>
                                </td>
                                <td style="text-align: right; font-weight: 700; color: var(--accent-gold);">
                                    Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 24px; color: var(--text-latte);">
                                    Belum ada data transaksi pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Section Rincian Transaksi --}}
            <div>
                <h3 style="font-size: 20px; margin-bottom: 14px; display: flex; align-items: center; gap: 8px;">
                    🧾 Rincian Transaksi
                </h3>

                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Pemesan</th>
                            <th>Tipe</th>
                            <th>Menu</th>
                            <th style="text-align: center;">Jumlah</th>
                            <th style="text-align: right;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td style="color: var(--text-latte); font-size: 13px;">
                                    {{ $order->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td style="font-weight: 600;">{{ $order->nama_pemesan }}</td>
                                <td>
                                    @if ($order->tipe_order === 'dine_in')
                                        <span
                                            style="background: rgba(92, 184, 92, 0.18); color: #8ce99a; border: 1px solid rgba(92, 184, 92, 0.4); padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 700;">
                                            DINE-IN
                                        </span>
                                    @else
                                        <span
                                            style="background: rgba(107, 164, 232, 0.18); color: #9ac5f4; border: 1px solid rgba(107, 164, 232, 0.4); padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 700;">
                                            TAKEAWAY
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $order->produk->nama_produk ?? '-' }}</td>
                                <td style="text-align: center;">{{ $order->jumlah }}</td>
                                <td style="text-align: right; font-weight: 700; color: var(--accent-gold);">
                                    Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 24px; color: var(--text-latte);">
                                    Tidak ada transaksi pada rentang tanggal yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endsection
