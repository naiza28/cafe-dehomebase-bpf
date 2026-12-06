@extends('layouts.app')

@section('content')
    <div class="card" style="max-width: 550px; margin: 0 auto;">
        <h2>➕ Tambah Kategori Menu</h2>
        <form action="{{ route('kategori.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-tambah">Simpan Kategori</button>
            <a href="{{ route('kategori.index') }}" class="btn" style="background:#ccc; color:#222;">Batal</a>
        </form>
    </div>
@endsection
