@extends('layouts.app')

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h2>➕ Tambah Menu Baru</h2>
        <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Kategori Menu</label>
                <select name="kategori_id" required>
                    @foreach ($kategoris as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Nama Menu</label>
                <input type="text" name="nama_produk" required>
            </div>

            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" required>
            </div>

            <div class="form-group">
                <label>Stok Tersedia</label>
                <input type="number" name="stok" value="20" required>
            </div>

            <div class="form-group">
                <label>Foto Menu (JPG/PNG)</label>
                <input type="file" name="gambar" accept="image/*">
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-tambah">Simpan Menu</button>
            <a href="{{ route('produk.index') }}" class="btn" style="background:#ccc; color:#222;">Batal</a>
        </form>
    </div>
@endsection
