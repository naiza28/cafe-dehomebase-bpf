@extends('layouts.app')

@section('content')
    <div class="card">
        <div
            style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:15px;">
            <div>
                <h2 style="margin-bottom:5px;">📂 Kategori: {{ $kategori->nama_kategori }}</h2>
                <p style="color:#666; font-size:14px;">{{ $kategori->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
            </div>
            <div>
                <a href="{{ route('produk.create') }}" class="btn btn-tambah" style="margin-bottom:0;">+ Tambah Menu Baru</a>
                <a href="{{ route('kategori.index') }}" class="btn" style="background:#ccc; color:#222;">← Kembali ke
                    Kategori</a>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Menu</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategori->produks as $i => $p)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            @if ($p->gambar)
                                <img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama_produk }}"
                                    style="width:55px; height:55px; object-fit:cover; border-radius:8px;">
                            @else
                                <span style="color:#999; font-size:12px;">No Foto</span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $p->nama_produk }}</strong><br>
                            <small style="color:#666;">{{ $p->deskripsi }}</small>
                        </td>
                        <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td>{{ $p->stok }}</td>
                        <td>
                            <a href="{{ route('produk.edit', $p->id) }}" class="btn btn-edit" style="font-size:12px;">Edit
                                Menu</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; color:#888; padding:20px;">
                            Belum ada menu di dalam kategori <strong>{{ $kategori->nama_kategori }}</strong>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
