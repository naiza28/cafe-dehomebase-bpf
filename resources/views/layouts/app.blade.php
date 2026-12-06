<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Café De'Homebase</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <div class="header-top">
        ☕ Café De'Homebase
    </div>

    <div class="navbar">
        <a href="{{ route('dashboard') }}">🏠 Dashboard</a>
        <a href="{{ route('meja.index') }}">🪑 Kapasitas Meja</a>
        <a href="{{ route('order.index') }}">🧾 Kasir & Order</a>
        <a href="{{ route('produk.index') }}">🍹 Menu Produk</a>
        @if (auth()->check() && auth()->user()->role === 'admin')
            <a href="{{ route('kategori.index') }}">📁 Kategori</a>
            <a href="{{ route('laporan.index') }}">📊 Laporan Penjualan</a>
        @endif
        <a href="{{ route('lokasi') }}">📍 Lokasi</a>
        @auth
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit"
                    style="background:#d94343; color:white; border:none; padding:5px 12px; border-radius:6px; cursor:pointer; font-weight:600; margin-left:10px;">
                    Logout ({{ auth()->user()->name }})
                </button>
            </form>
        @endauth
    </div>

    <div class="container">
        @yield('content')
    </div>

    <div class="footer">
        © 2026 Café De'Homebase — Jl. Asrama Tribrata, Duri, Riau
    </div>

</body>

</html>
