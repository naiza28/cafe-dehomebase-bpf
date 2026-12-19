<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Menu — Café De'Homebase</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
</head>

<body style="background-color:#120c09; color:#faf3eb;">

    {{-- Header Publik --}}
    <header class="site-header">
        <div class="header-inner">
            <a href="{{ route('home') }}" class="brand-logo">
                <span class="brand-title">Café De’Homebase</span>
                <span class="brand-tagline">TASTE THE MOMENT</span>
            </a>
            <nav class="navbar">
                <a href="{{ route('home') }}">Dashboard</a>
                <a href="{{ route('menu.publik') }}" style="color: var(--accent-gold);">Daftar Menu</a>
                <a href="{{ route('home') }}#info-kafe">Ketersediaan & Lokasi</a>
            </nav>

            <div class="user-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-tambah" style="margin-bottom:0;">Lanjut Login →</a>
                @else
                    <a href="{{ route('login') }}" class="user-badge">Staff Login</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="container" style="padding-top: 36px; padding-bottom: 60px;">
        <div class="section-header-row" style="margin-bottom: 28px;">
            <div>
                <span class="hero-eyebrow">OUR MENU CATALOG</span>
                <h1 style="font-size: 34px; margin-top: 4px;">Daftar Menu Café De’Homebase</h1>
            </div>
            <span style="font-size: 13px; color: var(--text-latte);">*Silakan sebutkan pesananmu di meja kasir</span>
        </div>

        @foreach ($kategoris as $kategori)
            @php
                $daftarProduk = $kategori->produks ?? ($kategori->produk ?? collect());
            @endphp
            @if ($daftarProduk->count() > 0)
                <div id="kategori-{{ $kategori->id }}" style="margin-bottom: 34px; scroll-margin-top: 24px;">
                    <h3
                        style="font-size: 22px; color: var(--accent-gold) !important; margin-bottom: 16px; padding-bottom: 8px; border-bottom: 1px solid var(--border-latte);">
                        {{ $kategori->nama_kategori }}
                    </h3>

                    <div class="signature-grid">
                        @foreach ($daftarProduk as $produk)
                            <div class="menu-showcase-card" style="opacity: {{ $produk->stok <= 0 ? '0.6' : '1' }};">
                                @if ($produk->gambar)
                                    <img src="{{ asset('storage/' . $produk->gambar) }}"
                                        alt="{{ $produk->nama_produk }}" class="menu-showcase-img">
                                @else
                                    <img src="https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=600&q=80"
                                        alt="{{ $produk->nama_produk }}" class="menu-showcase-img">
                                @endif

                                <div
                                    style="display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 4px;">
                                    <h4 class="menu-showcase-title">{{ $produk->nama_produk }}</h4>
                                    @if ($produk->stok > 0)
                                        <span
                                            style="background: rgba(92, 184, 92, 0.2); color: #8ce99a; border: 1px solid #5cb85c; font-size: 10px; font-weight: 700; padding: 3px 8px; border-radius: 999px;">TERSEDIA</span>
                                    @else
                                        <span
                                            style="background: rgba(224, 82, 82, 0.2); color: #ff9494; border: 1px solid #e05252; font-size: 10px; font-weight: 700; padding: 3px 8px; border-radius: 999px;">HABIS</span>
                                    @endif
                                </div>

                                <p class="menu-showcase-desc">
                                    {{ $produk->deskripsi ?? 'Menu spesial Café De’Homebase' }}</p>

                                <div class="menu-showcase-footer">
                                    <span class="menu-price">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                                    <span style="font-size: 11.5px; color: var(--text-latte);">Dine-In / Takeaway</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </main>

    <footer class="footer">
        <div class="footer-brand">Café De’Homebase</div>
        <p>© 2026 Café De'Homebase — Jl. Asrama Tribrata, Duri, Riau</p>
    </footer>

</body>

</html>
