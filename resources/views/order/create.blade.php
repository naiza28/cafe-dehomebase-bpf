@extends('layouts.app')

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h2>🧾 Catat Pesanan Kasir (Pay-First)</h2>

        @if (session('error'))
            <div style="background:#f8d7da; color:#842029; padding:12px; border-radius:8px; margin-bottom:15px;">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('order.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Pelanggan</label>
                <input type="text" name="nama_pemesan" placeholder="Contoh: Heru" required>
            </div>

            <div class="form-group">
                <label>Tipe Layanan</label>
                <select name="tipe_pesanan" id="tipe_pesanan" onchange="toggleMeja()" required>
                    <option value="dine-in" {{ $mejas->count() == 0 ? 'disabled' : '' }}>
                        DINE-IN (Makan di Tempat) {{ $mejas->count() == 0 ? '- MEJA PENUH' : '' }}
                    </option>
                    <option value="takeaway" {{ $mejas->count() == 0 ? 'selected' : '' }}>
                        TAKEAWAY (Bawa Pulang)
                    </option>
                </select>
            </div>

            <div class="form-group" id="grup_meja" style="{{ $mejas->count() == 0 ? 'display:none;' : '' }}">
                <label>Pilih Nomor Meja Tersedia</label>
                <select name="meja_id">
                    <option value="">-- Pilih Meja --</option>
                    @foreach ($mejas as $m)
                        <option value="{{ $m->id }}">{{ $m->nomor_meja }} (Kapasitas {{ $m->kapasitas }} org)</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Pilih Menu (Hanya Menu Tersedia)</label>
                <select name="produk_id" required>
                    @foreach ($produks as $p)
                        <option value="{{ $p->id }}">
                            {{ $p->nama_produk }} — Rp {{ number_format($p->harga, 0, ',', '.') }} (Stok: {{ $p->stok }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Jumlah Pesan</label>
                <input type="number" name="jumlah" min="1" value="1" required>
            </div>

            <div class="form-group">
                <label>Catatan Kustomisasi (Barista / Koki)</label>
                <input type="text" name="catatan" placeholder="Contoh: Less sugar, es sedikit, level pedas sedang">
            </div>

            <button type="submit" class="btn btn-tambah">Proses Bayar & Cetak Struk</button>
            <a href="{{ route('order.index') }}" class="btn" style="background:#ccc; color:#222;">Batal</a>
        </form>
    </div>

    <script>
        function toggleMeja() {
            var tipe = document.getElementById('tipe_pesanan').value;
            document.getElementById('grup_meja').style.display = (tipe === 'dine-in') ? 'block' : 'none';
        }
    </script>
@endsection
