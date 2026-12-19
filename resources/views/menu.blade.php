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
                <span class="brand-title">Cafe De’Homebase</span>
                <span class="brand-tagline">NIKMATI SETIAP MOMEN</span>
            </a>
            <nav class="navbar">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('menu.publik') }}" style="color: var(--accent-gold);">Menu</a>
                <a href="{{ route('home') }}#info-kafe">Meja & Lokasi</a>
            </nav>

            <div class="user-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-tambah" style="margin-bottom:0;">Masuk Staf →</a>
                @else
                    <a href="{{ route('login') }}" class="user-badge">Masuk Staf</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="container" style="padding-top: 36px; padding-bottom: 60px;">
        <div style="margin-bottom: 32px;">
            <span class="hero-eyebrow">KATALOG MENU KAMI</span>
            <h2 style="font-size: 36px; margin: 6px 0 8px; color: #faf3eb;">
                Menu Cafe De’Homebase
            </h2>
            <p style="font-size: 14px; color: rgba(250, 243, 235, 0.65); margin: 0;">
                Lakukan pemesanan langsung di kasir
            </p>
        </div>

        @foreach ($kategoris as $kategori)
            @php
                $daftarProduk = $kategori->produks ?? ($kategori->produk ?? collect());
            @endphp
            @if ($daftarProduk->count() > 0)
                <div id="kategori-{{ $kategori->id }}" style="margin-bottom: 34px; scroll-margin-top: 24px;">
                    <h3
                        style="font-size: 22px; color: #faf3eb !important; margin-bottom: 16px; padding-bottom: 8px; border-bottom: 1px solid var(--border-latte);">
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
                                    {{ $produk->deskripsi ?? 'Menu andalan Cafe De’Homebase' }}</p>

                                <div class="menu-showcase-footer">
                                    <span class="menu-price">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                                    <span style="font-size: 11.5px; color: var(--text-latte);">Di Tempat / Bawa
                                        Pulang</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </main>

    @include('partials.footer')

</body>

</html>
