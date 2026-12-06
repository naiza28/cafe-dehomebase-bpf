@extends('layouts.app')

@section('content')
    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <h2>📁 Daftar Kategori Menu</h2>
        <a href="{{ route('kategori.create') }}" class="btn btn-tambah">+ Tambah Kategori</a>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kategoris as $i => $k)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><strong>{{ $k->nama_kategori }}</strong></td>
                        <td>{{ $k->deskripsi }}</td>
                        <td>
                            <a href="{{ route('kategori.edit', $k->id) }}" class="btn btn-edit">Edit</a>
                            <form action="{{ route('kategori.destroy', $k->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-hapus" onclick="return confirm('Hapus kategori ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
