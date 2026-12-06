@extends('layouts.app')

@section('content')
    <div class="card" style="max-width: 500px; margin: 0 auto;">
        <h2>🔄 Ubah Status Pesanan ({{ $order->nama_pemesan }})</h2>
        <form action="{{ route('order.update', $order->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Status Pengerjaan Bar / Dapur</label>
                <select name="status">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending (Masuk Antrean)
                    </option>
                    <option value="diproses" {{ $order->status == 'diproses' ? 'selected' : '' }}>Diproses (Diracik /
                        Dimasak)</option>
                    <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai (Diantar / Siap
                        Diambil)</option>
                    <option value="batal" {{ $order->status == 'batal' ? 'selected' : '' }}>Batal</option>
                </select>
            </div>
            <button type="submit" class="btn btn-tambah">Update Status</button>
            <a href="{{ route('order.index') }}" class="btn" style="background:#ccc; color:#222;">Batal</a>
        </form>
    </div>
@endsection
