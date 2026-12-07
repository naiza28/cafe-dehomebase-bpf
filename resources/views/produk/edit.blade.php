@extends('layouts.app')

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h2>✏️ Edit Menu Produk</h2>

        @if ($errors->any())
            <div style="background:#f8d7da; color:#842029; padding:12px; border-radius:8px; margin-bottom:15px;">
                <ul style="margin-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            @if (auth()->user()->role === 'admin')
                <div class="form-group">
                    <label>Kategori Menu</label>
                    <select name="kategori_id" required>
                        @foreach ($kategoris as $k)
                            <option value="{{ $k->id }}" {{ $produk->kategori_id == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Nama Menu</label>
                    <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}" required>
                </div>

                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" value="{{ $produk->harga }}" min="0" required>
                </div>
            @else
                <p style="margin-bottom:15px; color:#666;">
                    Menu: <strong>{{ $produk->nama_produk }}</strong> (Kasir hanya diperbolehkan memperbarui jumlah stok).
                </p>
            @endif

            <div class="form-group">
                <label>Status Ketersediaan Menu</label>
                <select name="stok" required>
                    <option value="1" {{ $produk->stok > 0 ? 'selected' : '' }}>✅ Tersedia (Bisa Dipesan)</option>
                    <option value="0" {{ $produk->stok == 0 ? 'selected' : '' }}>❌ Tidak Tersedia / Bahan Habis
                    </option>
                </select>
            </div>

            @if (auth()->user()->role === 'admin')
                <div class="form-group">
                    <label>Deskripsi Menu</label>
                    <textarea name="deskripsi" rows="3">{{ $produk->deskripsi }}</textarea>
                </div>

                <div class="form-group">
                    <label>Foto Menu (Kosongkan jika tidak ingin mengubah foto)</label>
                    @if ($produk->gambar)
                        <div style="margin-bottom:8px;">
                            <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}"
                                style="width:90px; height:90px; object-fit:cover; border-radius:8px;">
                        </div>
                    @endif
                    <input type="file" name="gambar" accept="image/*">
                </div>
            @endif

            <button type="submit" class="btn btn-tambah">Simpan Perubahan</button>
            <a href="{{ route('produk.index') }}" class="btn" style="background:#ccc; color:#222;">Batal</a>
        </form>
    </div>
@endsection
