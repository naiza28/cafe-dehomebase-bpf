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

    @if (auth()->user()->role === 'admin')
        <div
            style="display:flex; justify-content:flex-end; align-items:center; gap:10px; margin-bottom:16px; flex-wrap:wrap;">
            <a href="{{ route('kategori.create') }}" class="btn" style="background:#6f4e37; color:white; margin-bottom:0;">+
                Tambah Kategori</a>
            <a href="{{ route('produk.create') }}" class="btn btn-tambah" style="margin-bottom:0;">+ Tambah Menu</a>
        </div>
    @endif

    @foreach ($kategoris as $k)
        <div class="card">
            <div
                style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px; padding-bottom:14px; margin-bottom:16px; border-bottom:1px solid rgba(212,163,89,0.18);">
                <div>
                    <h3
                        style="font-size:20px; color:#faf3eb; margin-bottom:4px; display:flex; align-items:center; gap:8px;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#d4a359"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z" />
                        </svg>
                        {{ $k->nama_kategori }}
                        <span
                            style="background:rgba(212,163,89,0.16); color:#f3c97a; font-size:12px; padding:3px 9px; border-radius:12px; margin-left:4px; font-weight:600;">
                            {{ $k->produks->count() }} Menu
                        </span>
                    </h3>
                    <p style="color:#c4b5a5; font-size:14px;">{{ $k->deskripsi ?? 'Belum ada deskripsi kategori.' }}</p>
                </div>

                @if (auth()->user()->role === 'admin')
                    <div style="display:flex; gap:6px;">
                        <a href="{{ route('kategori.edit', $k->id) }}" class="btn btn-edit" style="font-size:12px;">Edit
                            Kategori</a>
                        <form action="{{ route('kategori.destroy', $k->id) }}" method="POST"
                            style="display:inline; margin:0;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-hapus" style="font-size:12px;"
                                onclick="return confirm('Hapus kategori {{ $k->nama_kategori }} beserta seluruh menu di dalamnya?')">Hapus
                                Kategori</button>
                        </form>
                    </div>
                @endif
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width:45px;">No</th>
                        <th style="width:75px;">Foto</th>
                        <th>Nama Menu & Deskripsi</th>
                        <th style="width:130px;">Harga</th>
                        <th style="width:135px;">Status</th>
                        <th style="width:185px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($k->produks as $i => $p)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>
                                @if ($p->gambar)
                                    <img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama_produk }}"
                                        style="width:55px; height:55px; object-fit:cover; border-radius:8px; display:block;">
                                @else
                                    <div
                                        style="width:55px; height:55px; border-radius:8px; background:rgba(250,243,235,0.06); border:1px dashed rgba(212,163,89,0.25); display:flex; align-items:center; justify-content:center; text-align:center; font-size:10px; color:#c4b5a5; line-height:1.2;">
                                        Tanpa<br>Foto
                                    </div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $p->nama_produk }}</strong><br>
                                <small style="color:#c4b5a5;">{{ $p->deskripsi }}</small>
                            </td>
                            <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                            <td>
                                @if ($p->stok > 0)
                                    <span
                                        style="background:rgba(92,184,92,0.16); color:#8ce99a; border:1px solid #5cb85c; padding:4px 10px; border-radius:20px; font-size:12px; font-weight:600; display:inline-flex; align-items:center; gap:5px; white-space:nowrap;">
                                        <span
                                            style="width:6px; height:6px; border-radius:50%; background:#8ce99a; display:inline-block;"></span>
                                        Tersedia
                                    </span>
                                @else
                                    <span
                                        style="background:rgba(224,82,82,0.16); color:#ff9494; border:1px solid #e05252; padding:4px 10px; border-radius:20px; font-size:12px; font-weight:600; display:inline-flex; align-items:center; gap:5px; white-space:nowrap;">
                                        <span
                                            style="width:6px; height:6px; border-radius:50%; background:#ff9494; display:inline-block;"></span>
                                        Habis
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div style="display:inline-flex; align-items:center; gap:6px; white-space:nowrap;">
                                    <a href="{{ route('produk.edit', $p->id) }}" class="btn btn-edit"
                                        style="font-size:12px;">
                                        {{ auth()->user()->role === 'admin' ? 'Edit' : 'Ubah Status' }}
                                    </a>
                                    @if (auth()->user()->role === 'admin')
                                        <form action="{{ route('produk.destroy', $p->id) }}" method="POST"
                                            style="display:inline; margin:0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-hapus" style="font-size:12px;"
                                                onclick="return confirm('Hapus menu {{ $p->nama_produk }}?')">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; color:#c4b5a5; padding:18px;">
                                Belum ada menu di kategori ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endforeach
@endsection
