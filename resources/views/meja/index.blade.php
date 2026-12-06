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

    @if(auth()->user()->role === 'admin')
    <div class="card">
        <h2>➕ Tambah Meja Baru (Khusus Owner)</h2>
        <form action="{{ route('meja.store') }}" method="POST" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
            @csrf
            <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 180px;">
                <label>Nomor / Nama Meja</label>
                <input type="text" name="nomor_meja" placeholder="Contoh: Meja 07" required>
            </div>
            <div class="form-group" style="margin-bottom: 0; width: 150px;">
                <label>Kapasitas (Orang)</label>
                <input type="number" name="kapasitas" value="4" min="1" required>
            </div>
            <button type="submit" class="btn btn-tambah" style="margin-bottom: 0;">Simpan Meja</button>
        </form>
    </div>
    @endif

    <div class="card">
        <h2>🪑 Monitoring & Status Kapasitas Meja</h2>
        <p style="color: #666; font-size: 14px; margin-bottom: 18px;">
            Kasir & Pelayan dapat memperbarui status meja secara langsung agar sinkron dengan antrean pelanggan.
        </p>

        <div class="stats-grid">
            @foreach ($mejas as $m)
                @php
                    $warna = '#5ea353'; // tersedia
                    $label = 'TERSEDIA';
                    if ($m->status === 'terisi') {
                        $warna = '#d94343';
                        $label = 'TERISI';
                    } elseif ($m->status === 'perlu_dibersihkan') {
                        $warna = '#f4c842';
                        $label = 'PERLU DIBERSIHKAN';
                    }
                @endphp
                <div class="stat-card" style="border-top: 6px solid {{ $warna }};">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                        <h3 style="margin:0;">{{ $m->nomor_meja }}</h3>
                        <span style="background:{{ $warna }}; color:{{ $m->status === 'perlu_dibersihkan' ? '#222' : 'white' }}; padding:3px 10px; border-radius:12px; font-size:11px; font-weight:bold;">
                            {{ $label }}
                        </span>
                    </div>
                    <p style="margin-bottom: 14px;">Kapasitas: {{ $m->kapasitas }} Kursi</p>

                    <form action="{{ route('meja.updateStatus', $m->id) }}" method="POST" style="display:flex; gap:6px;">
                        @csrf @method('PUT')
                        <select name="status" style="padding: 6px; border-radius: 6px; border: 1px solid #ccc; font-size: 13px; flex: 1;">
                            <option value="tersedia" {{ $m->status === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="terisi" {{ $m->status === 'terisi' ? 'selected' : '' }}>Terisi</option>
                            <option value="perlu_dibersihkan" {{ $m->status === 'perlu_dibersihkan' ? 'selected' : '' }}>Perlu Dibersihkan</option>
                        </select>
                        <button type="submit" class="btn btn-edit" style="padding: 6px 10px; font-size: 12px;">Update</button>
                    </form>

                    @if(auth()->user()->role === 'admin')
                        <form action="{{ route('meja.destroy', $m->id) }}" method="POST" style="margin-top: 8px; text-align:right;">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus meja ini?')" style="background:none; border:none; color:#d94343; font-size:12px; cursor:pointer; text-decoration:underline;">
                                Hapus Meja
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endsection
