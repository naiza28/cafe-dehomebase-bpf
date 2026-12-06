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
        <h2>🍹 Daftar Menu Café De'Homebase</h2>

        @if (auth()->user()->role === 'admin')
            <a href="{{ route('produk.create') }}" class="btn btn-tambah">+ Tambah Menu Baru</a>
        @endif

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Kategori</th>
                    <th>Nama Menu</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($produks as $i => $p)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            @if ($p->gambar)
                                <img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama_produk }}"
                                    style="width: 55px; height: 55px; object-fit: cover; border-radius: 8px;">
                            @else
                                <span
                                    style="display:inline-block; width:55px; height:55px; background:#eee; border-radius:8px; text-align:center; line-height:55px; font-size:20px;">☕</span>
                            @endif
                        </td>
                        <td>{{ $p->kategori->nama_kategori ?? '-' }}</td>
                        <td>
                            <strong>{{ $p->nama_produk }}</strong><br>
                            <small style="color:#666;">{{ $p->deskripsi }}</small>
                        </td>
                        <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td>
                            @if ($p->stok == 0)
                                <span
                                    style="background:#d94343; color:white; padding:3px 8px; border-radius:6px; font-size:12px;">HABIS
                                    (0)</span>
                            @else
                                {{ $p->stok }}
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('produk.edit', $p->id) }}" class="btn btn-edit">
                                {{ auth()->user()->role === 'admin' ? 'Edit' : 'Update Stok' }}
                            </a>
                            @if (auth()->user()->role === 'admin')
                                <form action="{{ route('produk.destroy', $p->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-hapus"
                                        onclick="return confirm('Hapus menu ini?')">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
