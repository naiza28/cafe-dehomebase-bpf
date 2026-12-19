@extends('layouts.app')

@section('content')
    <div class="card" style="max-width:680px; margin:0 auto;">
        <div style="padding-bottom:14px; margin-bottom:20px; border-bottom:1px solid rgba(212,163,89,0.18);">
            <h2 style="font-size:20px; color:#faf3eb; margin-bottom:4px; display:flex; align-items:center; gap:8px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d4a359" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                Tambah Menu Baru
            </h2>
            <p style="color:#c4b5a5; font-size:14px;">Tambahkan detail, harga, status ketersediaan, dan foto menu baru.</p>
        </div>

        @if ($errors->any())
            <div
                style="background:rgba(224,82,82,0.16); color:#ff9494; border:1px solid #e05252; padding:12px 16px; border-radius:8px; margin-bottom:18px; font-size:14px;">
                <ul style="margin:0; padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="margin-bottom:16px;">
                <label style="display:block; margin-bottom:6px; color:#f3c97a; font-size:14px; font-weight:600;">Kategori
                    Menu</label>
                <select name="kategori_id" required
                    style="width:100%; padding:10px 12px; border-radius:8px; border:1px solid rgba(212,163,89,0.3); background:#1c1410; color:#faf3eb; font-size:14px;">
                    @foreach ($kategoris as $k)
                        <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom:16px;">
                <label style="display:block; margin-bottom:6px; color:#f3c97a; font-size:14px; font-weight:600;">Nama
                    Menu</label>
                <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" required
                    style="width:100%; padding:10px 12px; border-radius:8px; border:1px solid rgba(212,163,89,0.3); background:#1c1410; color:#faf3eb; font-size:14px;">
            </div>

            <div style="margin-bottom:16px;">
                <label style="display:block; margin-bottom:6px; color:#f3c97a; font-size:14px; font-weight:600;">Deskripsi
                    Menu</label>
                <textarea name="deskripsi" rows="3"
                    style="width:100%; padding:10px 12px; border-radius:8px; border:1px solid rgba(212,163,89,0.3); background:#1c1410; color:#faf3eb; font-size:14px;">{{ old('deskripsi') }}</textarea>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:16px;">
                <div>
                    <label style="display:block; margin-bottom:6px; color:#f3c97a; font-size:14px; font-weight:600;">Harga
                        (Rp)</label>
                    <input type="number" name="harga" value="{{ old('harga') }}" min="0" required
                        style="width:100%; padding:10px 12px; border-radius:8px; border:1px solid rgba(212,163,89,0.3); background:#1c1410; color:#faf3eb; font-size:14px;">
                </div>
                <div>
                    <label style="display:block; margin-bottom:6px; color:#f3c97a; font-size:14px; font-weight:600;">Status
                        Ketersediaan</label>
                    <select name="stok" required
                        style="width:100%; padding:10px 12px; border-radius:8px; border:1px solid rgba(212,163,89,0.3); background:#1c1410; color:#faf3eb; font-size:14px;">
                        <option value="99" {{ old('stok', 99) > 0 ? 'selected' : '' }}>Tersedia</option>
                        <option value="0" {{ old('stok', 99) <= 0 ? 'selected' : '' }}>Habis</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom:22px;">
                <label style="display:block; margin-bottom:6px; color:#f3c97a; font-size:14px; font-weight:600;">Foto Menu
                    (JPG/PNG)</label>
                <input type="file" name="gambar" accept="image/*"
                    style="width:100%; padding:8px 10px; border-radius:8px; border:1px dashed rgba(212,163,89,0.35); background:#1c1410; color:#c4b5a5; font-size:13px;">
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <a href="{{ route('produk.index') }}" class="btn btn-edit">Batal</a>
                <button type="submit" class="btn btn-tambah" style="margin-bottom:0;">Simpan Menu</button>
            </div>
        </form>
    </div>
@endsection
