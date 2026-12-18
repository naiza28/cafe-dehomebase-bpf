@extends('layouts.app')

@section('content')
    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if (auth()->check() && auth()->user()->role === 'admin')
        <div class="card">
            <h2 style="margin-bottom: 16px;">➕ Tambah Meja Baru (Khusus Owner)</h2>
            <form action="{{ route('meja.store') }}" method="POST"
                style="display: grid; grid-template-columns: 2fr 1fr auto; gap: 14px; align-items: end;">
                @csrf
                <div>
                    <label style="display:block; font-size:13px; color:var(--text-latte); margin-bottom:6px;">Nomor / Nama
                        Meja</label>
                    <input type="text" name="nomor_meja" placeholder="Contoh: Meja 07" required>
                </div>
                <div>
                    <label style="display:block; font-size:13px; color:var(--text-latte); margin-bottom:6px;">Kapasitas
                        (Orang)</label>
                    <input type="number" name="kapasitas" value="4" min="1" required>
                </div>
                <button type="submit" class="btn btn-tambah" style="margin-bottom: 0; height: 42px;">Simpan Meja</button>
            </form>
        </div>
    @endif

    <div class="card">
        <h2 style="margin-bottom: 6px;">🪑 Monitoring & Status Kapasitas Meja</h2>
        <p style="margin-bottom: 22px; font-size: 13.5px;">Kasir & Pelayan dapat memperbarui status meja secara langsung
            agar sinkron dengan antrean pelanggan.</p>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 18px;">
            @foreach ($mejas as $m)
                @php
                    if ($m->status === 'tersedia') {
                        $borderColor = '#5cb85c';
                        $badgeBg = 'rgba(92, 184, 92, 0.2)';
                        $badgeText = '#8ce99a';
                        $label = 'TERSEDIA';
                    } elseif ($m->status === 'terisi') {
                        $borderColor = '#e05252';
                        $badgeBg = 'rgba(224, 82, 82, 0.2)';
                        $badgeText = '#ff9494';
                        $label = 'TERISI';
                    } else {
                        $borderColor = '#d4a359';
                        $badgeBg = 'rgba(212, 163, 89, 0.2)';
                        $badgeText = '#f3c97a';
                        $label = 'PERLU DIBERSIHKAN';
                    }
                @endphp

                <div
                    style="background: var(--bg-card-soft); border: 1px solid var(--border-latte); border-top: 4px solid {{ $borderColor }}; border-radius: 14px; padding: 18px; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 8px;">
                            <h3 style="font-size: 20px; margin: 0;">{{ $m->nomor_meja }}</h3>
                            <span
                                style="background: {{ $badgeBg }}; color: {{ $badgeText }}; border: 1px solid {{ $borderColor }}; font-size: 10px; font-weight: 700; padding: 4px 10px; border-radius: 999px; letter-spacing: 0.5px;">
                                {{ $label }}
                            </span>
                        </div>
                        <p style="font-size: 13px; margin-bottom: 16px;">Kapasitas: <strong>{{ $m->kapasitas }}
                                Kursi</strong></p>
                    </div>

                    <div>
                        <form action="{{ route('meja.updateStatus', $m->id) }}" method="POST"
                            style="display: flex; gap: 8px;">
                            @csrf
                            @method('PUT')
                            <select name="status" style="padding: 8px 10px; font-size: 13px;">
                                <option value="tersedia" {{ $m->status === 'tersedia' ? 'selected' : '' }}>Tersedia
                                </option>
                                <option value="terisi" {{ $m->status === 'terisi' ? 'selected' : '' }}>Terisi</option>
                                <option value="perlu_dibersihkan"
                                    {{ $m->status === 'perlu_dibersihkan' ? 'selected' : '' }}>Perlu Dibersihkan</option>
                            </select>
                            <button type="submit" class="btn btn-edit"
                                style="padding: 8px 14px; font-size: 12.5px; flex-shrink: 0;">Update</button>
                        </form>

                        @if (auth()->check() && auth()->user()->role === 'admin')
                            <form action="{{ route('meja.destroy', $m->id) }}" method="POST"
                                onsubmit="return confirm('Hapus meja ini?')" style="margin-top: 10px; text-align: right;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    style="background: none; border: none; color: #ff8c8c; font-size: 12px; cursor: pointer; text-decoration: underline;">Hapus
                                    Meja</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
