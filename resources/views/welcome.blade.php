<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Café De'Homebase — Menu & Informasi</title>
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
                <a href="#katalog">Daftar Menu</a>
                <a href="#info-kafe">Ketersediaan & Lokasi</a>
            </nav>

            <div class="user-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-tambah" style="margin-bottom:0;">Ke Dashboard →</a>
                @else
                    <a href="{{ route('login') }}" class="user-badge">Staff Login</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="container">
        {{-- Hero Banner Pelanggan --}}
        <section class="hero-banner">
            <span class="hero-eyebrow">WELCOME TO CAFÉ DE'HOMEBASE</span>
            <h1 class="hero-title">Sweet Moments Start Here.</h1>
            <p class="hero-desc">
                Nikmati racikan kopi pilihan Nusantara dan sajian spesial kami. Cek ketersediaan menu dan meja secara
                langsung sebelum memesan di kasir.
            </p>
            <div class="hero-cta-group">
                <a href="#katalog" class="btn-hero-primary">Lihat Daftar Menu ↓</a>
                <a href="#info-kafe" class="btn-hero-outline">Cek Meja & Lokasi</a>
            </div>
        </section>

        {{-- Strip Info Live --}}
        <section class="cream-strip">
            <div class="strip-item">
                <div class="strip-icon">🪑</div>
                <div>
                    <h4>{{ $mejaTersedia }} / {{ $totalMeja }} Meja Kosong</h4>
                    <p>Status kapasitas meja real-time</p>
                </div>
            </div>
            <div class="strip-item">
                <div class="strip-icon">☕</div>
                <div>
                    <h4>Freshly Brewed</h4>
                    <p>Diracik segar saat kamu memesan</p>
                </div>
            </div>
            <div class="strip-item">
                <div class="strip-icon">📍</div>
                <div>
                    <h4>Jl. Asrama Tribrata</h4>
                    <p>Duri, Kec. Mandau, Riau</p>
                </div>
            </div>
        </section>

        {{-- Katalog Menu per Kategori --}}
        <section id="katalog" style="margin-bottom: 44px;">
            <div class="section-header-row">
                <div>
                    <span class="hero-eyebrow">OUR MENU CATALOG</span>
                    <h2 style="font-size: 32px;">Pilihan Menu Café De’Homebase</h2>
                </div>
                <span style="font-size: 13px; color: var(--text-latte);">*Silakan sebutkan pesananmu di meja
                    kasir</span>
            </div>

            @foreach ($kategoris as $kategori)
                @php
                    $daftarProduk = $kategori->produks ?? ($kategori->produk ?? collect());
                @endphp
                @if ($daftarProduk->count() > 0)
                    <div style="margin-bottom: 34px;">
                        <h3
                            style="font-size: 22px; color: var(--accent-gold) !important; margin-bottom: 16px; padding-bottom: 8px; border-bottom: 1px solid var(--border-latte);">
                            {{ $kategori->nama_kategori }}
                        </h3>

                        <div class="signature-grid">
                            @foreach ($daftarProduk as $produk)
                                <div class="menu-showcase-card"
                                    style="opacity: {{ $produk->stok <= 0 ? '0.6' : '1' }};">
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
                                        <span class="menu-price">Rp
                                            {{ number_format($produk->harga, 0, ',', '.') }}</span>
                                        <span style="font-size: 11.5px; color: var(--text-latte);">Dine-In /
                                            Takeaway</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </section>

        {{-- Info Lokasi & Jam Operasional --}}
        <section id="info-kafe" class="card"
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; align-items: center;">
            <div>
                <span class="hero-eyebrow">VISIT US</span>
                <h2 style="font-size: 26px; margin-bottom: 10px;">Kunjungi Café De’Homebase</h2>
                <p style="margin-bottom: 14px;">Alamat: <strong>Jl. Asrama Tribrata, Duri, Kec. Mandau, Kabupaten
                        Bengkalis, Riau</strong></p>
                <p style="margin-bottom: 18px;">Jam Buka: <strong>Setiap Hari, 10.00 – 23.00 WIB</strong></p>
                <a href="https://maps.google.com/?q=Jl.+Asrama+Tribrata+Duri+Riau" target="_blank"
                    class="btn btn-tambah">📍 Buka di Google Maps</a>
            </div>
            <div
                style="background: var(--bg-card-soft); border: 1px solid var(--border-latte); border-radius: 16px; padding: 20px;">
                <h4 style="font-size: 16px; color: var(--accent-gold) !important; margin-bottom: 8px;">Cara Memesan
                    (Pay-First)</h4>
                <ol style="padding-left: 18px; color: var(--text-latte); font-size: 13.5px; line-height: 1.8;">
                    <li>Pilih menu favoritmu dari katalog di atas (pastikan berstatus <strong>Tersedia</strong>).</li>
                    <li>Datang ke meja kasir, sebutkan pesanan, dan lakukan pembayaran.</li>
                    <li>Duduk di meja yang tersedia dan pesananmu akan segera diantar!</li>
                </ol>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-brand">Café De’Homebase</div>
        <p>© 2026 Café De'Homebase — Jl. Asrama Tribrata, Duri, Riau • Crafted with Passion & Care</p>
    </footer>

</body>

</html>
