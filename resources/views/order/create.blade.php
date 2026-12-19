@extends('layouts.app')

@section('content')
    <div class="card" style="max-width: 680px; margin: 0 auto;">
        <h2 style="display:flex; align-items:center; gap:8px; margin-bottom:16px;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                <path d="M8 7h8" />
                <path d="M8 11h8" />
                <path d="M8 15h5" />
            </svg>
            Tambah Pesanan
        </h2>

        @if (session('error'))
            <div style="background:#f8d7da; color:#842029; padding:12px; border-radius:8px; margin-bottom:15px;">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="background:#f8d7da; color:#842029; padding:12px; border-radius:8px; margin-bottom:15px;">
                <ul style="margin-left:18px; margin-bottom:0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('order.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Pelanggan</label>
                <input type="text" name="nama_pemesan" value="{{ old('nama_pemesan') }}" placeholder="Contoh: Heru"
                    required>
            </div>

            <div class="form-group">
                <label>Tipe Layanan</label>
                <select name="tipe_pesanan" id="tipe_pesanan" onchange="toggleMeja()" required>
                    <option value="dine-in" {{ $mejas->count() == 0 ? 'disabled' : '' }}>
                        Di Tempat {{ $mejas->count() == 0 ? '— Meja Penuh' : '' }}
                    </option>
                    <option value="takeaway" {{ $mejas->count() == 0 ? 'selected' : '' }}>
                        Bawa Pulang
                    </option>
                </select>
            </div>

            <div class="form-group" id="grup_meja" style="{{ $mejas->count() == 0 ? 'display:none;' : '' }}">
                <label>Pilih Meja Tersedia</label>
                <select name="meja_id">
                    <option value="">-- Pilih Meja --</option>
                    @foreach ($mejas as $m)
                        <option value="{{ $m->id }}" {{ old('meja_id') == $m->id ? 'selected' : '' }}>
                            {{ $m->nomor_meja }} (Kapasitas {{ $m->kapasitas }} orang)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Daftar Menu Pesanan</label>
                <div id="item-list">
                    <div class="item-row" style="display:flex; gap:10px; align-items:center; margin-bottom:10px;">
                        <select name="produk_id[]" class="select-produk" onchange="hitungTotal()" required
                            style="flex:3; margin-bottom:0;">
                            <option value="" data-harga="0">-- Pilih Menu --</option>
                            @foreach ($produks as $p)
                                <option value="{{ $p->id }}" data-harga="{{ $p->harga }}">
                                    {{ $p->nama_produk }} — Rp {{ number_format($p->harga, 0, ',', '.') }} (Stok:
                                    {{ $p->stok }})
                                </option>
                            @endforeach
                        </select>
                        <input type="number" name="jumlah[]" class="input-jumlah" min="1" value="1"
                            oninput="hitungTotal()" required style="flex:1; margin-bottom:0;" placeholder="Qty">
                        <button type="button" onclick="hapusBaris(this)" class="btn btn-hapus"
                            style="padding:10px 14px; margin-bottom:0;">Hapus</button>
                    </div>
                </div>

                <button type="button" onclick="tambahBaris()" class="btn"
                    style="background:#6f4e37; color:white; margin-top:4px; font-size:13px;">
                    + Tambah Menu
                </button>
            </div>

            <div
                style="background:#f3ece4; color:#4a3525; padding:12px 16px; border-radius:8px; margin-bottom:16px; display:flex; justify-content:space-between; align-items:center;">
                <span style="font-size:14px; font-weight:600;">Estimasi Total</span>
                <strong id="estimasi-total" style="font-size:18px;">Rp 0</strong>
            </div>

            <div class="form-group">
                <label>Metode Pembayaran</label>
                <select name="metode_pembayaran" id="metode_pembayaran" onchange="togglePembayaran()" required>
                    <option value="tunai" {{ old('metode_pembayaran') === 'tunai' ? 'selected' : '' }}>
                        Tunai (Cash)
                    </option>
                    <option value="qris" {{ old('metode_pembayaran') === 'qris' ? 'selected' : '' }}>
                        QRIS (Uang Pas)
                    </option>
                </select>
            </div>

            <div class="form-group" id="grup_tunai"
                style="{{ old('metode_pembayaran') === 'qris' ? 'display:none;' : '' }}">
                <label>Uang Diterima (Rp)</label>
                <input type="number" name="uang_dibayar" id="uang_dibayar" min="0"
                    value="{{ old('uang_dibayar') }}" oninput="hitungKembalian()" placeholder="Contoh: 100000">
                <div style="margin-top:8px; font-size:14px; display:flex; justify-content:space-between;">
                    <span>Kembalian:</span>
                    <strong id="teks-kembalian" style="color:#d4a359;">Rp 0</strong>
                </div>
            </div>

            <div class="form-group">
                <label>Catatan (Opsional)</label>
                <input type="text" name="catatan" value="{{ old('catatan') }}"
                    placeholder="Contoh: Kurangi gula, es sedikit, sedang">
            </div>

            <button type="submit" class="btn btn-tambah">Simpan & Cetak Struk</button>
            <a href="{{ route('order.index') }}" class="btn" style="background:#ccc; color:#222;">Batal</a>
        </form>
    </div>

    <script>
        let totalSaatIni = 0;

        function toggleMeja() {
            var tipe = document.getElementById('tipe_pesanan').value;
            document.getElementById('grup_meja').style.display = (tipe === 'dine-in') ? 'block' : 'none';
        }

        function tambahBaris() {
            const container = document.getElementById('item-list');
            const clone = container.firstElementChild.cloneNode(true);
            clone.querySelector('.select-produk').value = '';
            clone.querySelector('.input-jumlah').value = 1;
            container.appendChild(clone);
            hitungTotal();
        }

        function hapusBaris(btn) {
            const container = document.getElementById('item-list');
            if (container.children.length > 1) {
                btn.parentElement.remove();
                hitungTotal();
            }
        }

        function hitungTotal() {
            let total = 0;
            document.querySelectorAll('.item-row').forEach(function(row) {
                const select = row.querySelector('.select-produk');
                const harga = parseInt(select.options[select.selectedIndex].getAttribute('data-harga')) || 0;
                const qty = parseInt(row.querySelector('.input-jumlah').value) || 0;
                total += harga * qty;
            });
            totalSaatIni = total;
            document.getElementById('estimasi-total').innerText = 'Rp ' + total.toLocaleString('id-ID');
            hitungKembalian();
        }

        function togglePembayaran() {
            const metode = document.getElementById('metode_pembayaran').value;
            const grupTunai = document.getElementById('grup_tunai');
            const inputUang = document.getElementById('uang_dibayar');

            if (metode === 'qris') {
                grupTunai.style.display = 'none';
                inputUang.required = false;
            } else {
                grupTunai.style.display = 'block';
                inputUang.required = true;
            }
            hitungKembalian();
        }

        function hitungKembalian() {
            const inputUang = parseInt(document.getElementById('uang_dibayar').value) || 0;
            const teks = document.getElementById('teks-kembalian');
            const selisih = inputUang - totalSaatIni;

            if (selisih >= 0) {
                teks.innerText = 'Rp ' + selisih.toLocaleString('id-ID');
                teks.style.color = '#1b5e20';
            } else {
                teks.innerText = 'Kurang Rp ' + Math.abs(selisih).toLocaleString('id-ID');
                teks.style.color = '#c62828';
            }
        }

        // Jalankan saat halaman pertama dimuat
        togglePembayaran();
    </script>
@endsection
