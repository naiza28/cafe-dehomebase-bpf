@extends('layouts.app')

@section('content')
    <div class="card">
        <h2>📊 Laporan Penjualan & Evaluasi Operasional (Owner)</h2>
        <form method="GET" action="{{ route('laporan.index') }}"
            style="display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end; margin-bottom:20px;">
            <div class="form-group" style="margin-bottom:0;">
                <label>Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label>Sampai Tanggal</label>
                <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai }}">
            </div>
            <button type="submit" class="btn btn-tambah" style="margin-bottom:0;">Filter Laporan</button>
            <button type="button" onclick="window.print()" class="btn" style="background:#3a7ca5; color:white;">🖨️
                Cetak Laporan</button>
        </form>

        <div class="stats-grid" style="margin-bottom: 25px;">
            <div class="stat-card" style="border-left: 5px solid #6f4e37;">
                <p>💰 Total Omzet</p>
                <h1 style="font-size:24px;">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</h1>
                <small>{{ $totalTransaksi }} Transaksi Berhasil</small>
            </div>
            <div class="stat-card" style="border-left: 5px solid #5ea353;">
                <p>🪑 Penjualan Dine-In</p>
                <h1 style="font-size:24px;">Rp {{ number_format($dineInOmzet, 0, ',', '.') }}</h1>
                <small>{{ $dineInCount }} Transaksi Dine-In</small>
            </div>
            <div class="stat-card" style="border-left: 5px solid #2b7a78;">
                <p>🛍️ Penjualan Takeaway</p>
                <h1 style="font-size:24px;">Rp {{ number_format($takeawayOmzet, 0, ',', '.') }}</h1>
                <small>{{ $takeawayCount }} Transaksi Takeaway</small>
            </div>
        </div>

        <h3 style="margin-bottom:10px;">🏆 5 Menu Terlaris</h3>
        <table style="margin-bottom: 25px;">
            <thead>
                <tr>
                    <th>Peringkat</th>
                    <th>Nama Menu</th>
                    <th>Total Terjual</th>
                    <th>Total Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($menuTerlaris as $idx => $item)
                    <tr>
                        <td>#{{ $idx + 1 }}</td>
                        <td>{{ $item->produk->nama_produk ?? '-' }}</td>
                        <td>{{ $item->total_terjual }} porsi/cup</td>
                        <td>Rp {{ number_format($item->pendapatan, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;">Belum ada data transaksi pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <h3 style="margin-bottom:10px;">📑 Rincian Transaksi</h3>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Pemesan</th>
                    <th>Tipe</th>
                    <th>Menu</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $o)
                    <tr>
                        <td>{{ $o->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $o->nama_pemesan }}</td>
                        <td>{{ strtoupper($o->tipe_pesanan) }}</td>
                        <td>{{ $o->produk->nama_produk ?? '-' }}</td>
                        <td>{{ $o->jumlah }}</td>
                        <td>Rp {{ number_format($o->total_harga, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;">Tidak ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
