<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Café De'Homebase — Premium Coffee Experience</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
</head>

<body style="background-color:#120c09; color:#faf3eb;">

    <header class="site-header">
        <div class="header-inner">
            <a href="{{ route('dashboard') }}" class="brand-logo">
                <span class="brand-title">Café De’Homebase</span>
                <span class="brand-tagline">TASTE THE MOMENT</span>
            </a>

            <nav class="navbar">
                <a href="{{ route('dashboard') }}"
                    class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('meja.index') }}" class="{{ request()->routeIs('meja.*') ? 'active' : '' }}">Kapasitas
                    Meja</a>
                <a href="{{ route('order.index') }}" class="{{ request()->routeIs('order.*') ? 'active' : '' }}">Kasir &
                    Order</a>
                <a href="{{ route('produk.index') }}"
                    class="{{ request()->routeIs('produk.*') || request()->routeIs('kategori.*') ? 'active' : '' }}">Menu
                    Produk</a>
                @if (auth()->check() && auth()->user()->role === 'admin')
                    <a href="{{ route('laporan.index') }}"
                        class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">Laporan</a>
                @endif
                <a href="{{ route('lokasi') }}" class="{{ request()->routeIs('lokasi') ? 'active' : '' }}">Lokasi</a>
            </nav>

            @auth
                <div class="user-actions">
                    <span class="user-badge">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-logout">Logout</button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="footer-brand">Café De’Homebase</div>
        <p>© 2026 Café De'Homebase — Jl. Asrama Tribrata, Duri, Riau • Crafted with Passion & Care</p>
    </footer>

</body>

</html>
