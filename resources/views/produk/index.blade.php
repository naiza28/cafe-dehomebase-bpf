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

    <div class="card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div>
            <h2 style="margin-bottom:4px;">🍹 Katalog Kategori & Menu Café De'Homebase</h2>
            <p style="color:#666; font-size:14px;">Kelola kategori, daftar menu, dan status ketersediaan menu.</p>
        </div>
        @if (auth()->user()->role === 'admin')
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <a href="{{ route('kategori.create') }}" class="btn" style="background:#6f4e37; color:white;">+ Tambah
                    Kategori</a>
                <a href="{{ route('produk.create') }}" class="btn btn-tambah" style="margin-bottom:0;">+ Tambah Menu</a>
            </div>
        @endif
    </div>

    @foreach ($kategoris as $k)
        <div class="card">
            <div
                style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px; padding-bottom:14px; margin-bottom:16px; border-bottom:2px solid #f0e6dc;">
                <div>
                    <h3 style="font-size:20px; color:#4a3525; margin-bottom:4px;">
                        📂 {{ $k->nama_kategori }}
                        <span
                            style="background:#f3ece4; color:#6f4e37; font-size:12px; padding:3px 9px; border-radius:12px; margin-left:6px;">
                            {{ $k->produks->count() }} Menu
                        </span>
                    </h3>
                    <p style="color:#666; font-size:14px;">{{ $k->deskripsi ?? 'Tidak ada deskripsi kategori.' }}</p>
                </div>

                @if (auth()->user()->role === 'admin')
                    <div style="display:flex; gap:6px;">
                        <a href="{{ route('kategori.edit', $k->id) }}" class="btn btn-edit" style="font-size:12px;">Edit
                            Kategori</a>
                        <form action="{{ route('kategori.destroy', $k->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-hapus" style="font-size:12px;"
                                onclick="return confirm('Hapus kategori {{ $k->nama_kategori }} beserta seluruh menu di dalamnya?')">Hapus
                                Kategori</button>
                        </form>
                    </div>
                @endif
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width:45px;">No</th>
                        <th style="width:75px;">Foto</th>
                        <th>Nama Menu & Deskripsi</th>
                        <th style="width:130px;">Harga</th>
                        <th style="width:135px;">Status</th>
                        <th style="width:165px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($k->produks as $i => $p)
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
                            <td>
                                @if ($p->stok > 0)
                                    <span
                                        style="background:#d1e7dd; color:#0f5132; padding:4px 10px; border-radius:20px; font-size:12px; font-weight:bold;">
                                        ✅ Tersedia
                                    </span>
                                @else
                                    <span
                                        style="background:#f8d7da; color:#842029; padding:4px 10px; border-radius:20px; font-size:12px; font-weight:bold;">
                                        ❌ Habis
                                    </span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('produk.edit', $p->id) }}" class="btn btn-edit" style="font-size:12px;">
                                    {{ auth()->user()->role === 'admin' ? 'Edit' : 'Ubah Status' }}
                                </a>
                                @if (auth()->user()->role === 'admin')
                                    <form action="{{ route('produk.destroy', $p->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-hapus" style="font-size:12px;"
                                            onclick="return confirm('Hapus menu {{ $p->nama_produk }}?')">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; color:#888; padding:18px;">
                                Belum ada menu di kategori ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endforeach
@endsection
