@extends('layouts.app')

@section('content')
    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <h2>📁 Daftar Kategori & Katalog Menu</h2>
        <a href="{{ route('kategori.create') }}" class="btn btn-tambah">+ Tambah Kategori</a>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Daftar Menu di Dalamnya</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kategoris as $i => $k)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            <strong>{{ $k->nama_kategori }}</strong><br>
                            <small style="color:#6f4e37; font-weight:600;">{{ $k->produks->count() }} Item Menu</small>
                        </td>
                        <td>{{ $k->deskripsi ?? '-' }}</td>
                        <td>
                            @if($k->produks->count() > 0)
                                <div style="display:flex; flex-wrap:wrap; gap:5px; max-width:320px;">
                                    @foreach($k->produks->take(4) as $p)
                                        <span style="background:#f3ece4; color:#4a3525; padding:3px 8px; border-radius:6px; font-size:12px;">
                                            {{ $p->nama_produk }}
                                        </span>
                                    @endforeach
                                    @if($k->produks->count() > 4)
                                        <span style="background:#6f4e37; color:white; padding:3px 8px; border-radius:6px; font-size:12px;">
                                            +{{ $k->produks->count() - 4 }} lainnya
                                        </span>
                                    @endif
                                </div>
                            @else
                                <small style="color:#888;">Belum ada menu</small>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('kategori.show', $k->id) }}" class="btn" style="background:#3a7ca5; color:white; padding:6px 10px; font-size:12px;">📋 Lihat Menu</a>
                            <a href="{{ route('kategori.edit', $k->id) }}" class="btn btn-edit" style="font-size:12px;">Edit</a>
                            <form action="{{ route('kategori.destroy', $k->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-hapus" style="font-size:12px;" onclick="return confirm('Hapus kategori beserta seluruh menu di dalamnya?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
