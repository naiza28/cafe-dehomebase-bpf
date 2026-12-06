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

    <div class="card">
        <h2>🧾 Daftar Transaksi & Antrean Pesanan</h2>
        <a href="{{ route('order.create') }}" class="btn btn-tambah">+ Catat Pesanan Baru (Pay-First)</a>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pemesan</th>
                    <th>Tipe & Meja/Antrean</th>
                    <th>Menu & Catatan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $i => $o)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><strong>{{ $o->nama_pemesan }}</strong></td>
                        <td>
                            @if ($o->tipe_pesanan === 'dine-in')
                                <span
                                    style="background:#6f4e37; color:white; padding:3px 8px; border-radius:6px; font-size:12px;">
                                    DINE-IN ({{ $o->meja->nomor_meja ?? '-' }})
                                </span>
                            @else
                                <span
                                    style="background:#2b7a78; color:white; padding:3px 8px; border-radius:6px; font-size:12px;">
                                    TAKEAWAY ({{ $o->nomor_antrean }})
                                </span>
                            @endif
                        </td>
                        <td>
                            {{ $o->produk->nama_produk ?? '-' }} <strong>(x{{ $o->jumlah }})</strong>
                            @if ($o->catatan)
                                <br><small style="color:#b0413e;">Catatan: {{ $o->catatan }}</small>
                            @endif
                        </td>
                        <td>Rp {{ number_format($o->total_harga, 0, ',', '.') }}</td>
                        <td><strong>{{ strtoupper($o->status) }}</strong></td>
                        <td>
                            <a href="{{ route('order.struk', $o->id) }}" class="btn"
                                style="background:#3a7ca5; color:white; padding:6px 10px; font-size:12px;">🖨️ Struk</a>
                            <a href="{{ route('order.edit', $o->id) }}" class="btn btn-edit"
                                style="font-size:12px;">Status</a>
                            @if (auth()->user()->role === 'admin')
                                <form action="{{ route('order.destroy', $o->id) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-hapus" style="font-size:12px;"
                                        onclick="return confirm('Hapus transaksi ini?')">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
