<!DOCTYPE html>
<html lang="id" style="scroll-behavior: smooth;">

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
                <span class="brand-title">Cafe De’Homebase</span>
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
                <a href="{{ route('menu.publik') }}" class="btn-hero-primary">Lihat Daftar Menu →</a>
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
                <div class="strip-icon">✨</div>
                <div>
                    <h4>Quality Beans</h4>
                    <p>Biji kopi pilihan terbaik Nusantara</p>
                </div>
            </div>
        </section>

        {{-- Bagian Kategori Menu --}}
        <section id="katalog" style="margin-bottom: 44px;">
            <div class="section-header-row"
                style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
                <div>
                    <span class="hero-eyebrow">OUR MENU</span>
                    <h2 style="font-size: 32px;">Menu Kami</h2>
                </div>
                <a href="{{ route('menu.publik') }}" class="btn-hero-outline"
                    style="padding: 10px 20px; font-size: 13px;">Lihat Semua Menu →</a>
            </div>

            <div
                style="
    display: flex;
    gap: 20px;
    overflow-x: auto;
    padding-bottom: 16px;
    scroll-snap-type: x mandatory;
    scrollbar-width: thin;
    scrollbar-color: #d4a359 #1a120e;
">
                @foreach ($kategoris as $kategori)
                    @php
                        $fotoKategori = $kategori->produks->first()?->gambar;
                    @endphp
                    <a href="{{ route('menu.publik') }}#kategori-{{ $kategori->id }}" class="menu-showcase-card"
                        style="
                flex: 0 0 260px;
                scroll-snap-align: start;
                text-decoration: none;
                color: inherit;
                display: block;
                overflow: hidden;
                border: 1px solid var(--border-latte);
                transition: transform 0.2s, border-color 0.2s;
            ">
                        @if ($fotoKategori)
                            <img src="{{ asset('storage/' . $fotoKategori) }}" alt="{{ $kategori->nama_kategori }}"
                                class="menu-showcase-img">
                        @else
                            <img src="https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=600&q=80"
                                alt="{{ $kategori->nama_kategori }}" class="menu-showcase-img">
                        @endif

                        <div style="padding: 14px 4px 4px;">
                            <h3 style="font-size: 20px; color: #faf3eb; margin-bottom: 4px;">
                                {{ $kategori->nama_kategori }}
                            </h3>
                            <p style="font-size: 13px; color: var(--text-latte);">
                                {{ $kategori->produks_count }} pilihan menu
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Info Lokasi & Jam Operasional (Aesthetic Version) --}}
        <section id="info-kafe" style="margin-top: 56px; margin-bottom: 48px;">
            <div
                style="
                background: linear-gradient(135deg, #1b120e 0%, #140d0a 100%);
                border: 1px solid rgba(212, 163, 89, 0.22);
                border-radius: 24px;
                padding: 40px 44px;
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 40px;
                align-items: center;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35);
            ">
                {{-- Kolom Kiri: Lokasi & Jam Buka --}}
                <div>
                    <span class="hero-eyebrow" style="letter-spacing: 2px;">VISIT US</span>
                    <h2 style="font-size: 32px; margin: 6px 0 18px; color: #faf3eb; line-height: 1.2;">
                        Kunjungi Café De’Homebase
                    </h2>

                    <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 26px;">
                        <div style="display: flex; align-items: flex-start; gap: 12px;">
                            <span style="color: #d4a359; font-size: 16px; margin-top: 2px;">◈</span>
                            <p
                                style="margin: 0; color: rgba(250, 243, 235, 0.85); font-size: 14.5px; line-height: 1.6;">
                                Jl. Asrama Tribrata, Duri, Kec. Mandau,<br>
                                Kabupaten Bengkalis, Riau
                            </p>
                        </div>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <span style="color: #d4a359; font-size: 16px;">◷</span>
                            <p style="margin: 0; color: rgba(250, 243, 235, 0.85); font-size: 14.5px;">
                                Setiap Hari • <strong style="color: #faf3eb;">10.00 – 23.00 WIB</strong>
                            </p>
                        </div>
                    </div>

                    <a href="https://maps.app.goo.gl/FfqcumsNHu6Vp7qC6" target="_blank" rel="noopener noreferrer"
                        style="
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                        padding: 12px 24px;
                        background: #d4a359;
                        color: #120c09;
                        font-weight: 700;
                        font-size: 13.5px;
                        border-radius: 999px;
                        text-decoration: none;
                        transition: transform 0.15s, background 0.2s;
                    "
                        onmouseover="this.style.background='#e2b974'" onmouseout="this.style.background='#d4a359'">
                        Buka di Google Maps →
                    </a>
                </div>

                {{-- Kolom Kanan: Cara Memesan (Modern Steps) --}}
                <div
                    style="
                    background: rgba(250, 243, 235, 0.03);
                    border: 1px solid rgba(212, 163, 89, 0.16);
                    border-radius: 20px;
                    padding: 28px 30px;
                ">
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid rgba(212, 163, 89, 0.14);">
                        <h4 style="margin: 0; font-size: 16px; color: #d4a359 !important; letter-spacing: 0.5px;">
                            Cara Memesan
                        </h4>
                        <span
                            style="font-size: 11px; color: #d4a359; border: 1px solid rgba(212, 163, 89, 0.35); padding: 3px 10px; border-radius: 999px; font-weight: 600;">
                            PAY-FIRST
                        </span>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 18px;">
                        <div style="display: flex; align-items: flex-start; gap: 14px;">
                            <span
                                style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: rgba(212, 163, 89, 0.65); line-height: 1;">01</span>
                            <div>
                                <div style="font-size: 14px; font-weight: 600; color: #faf3eb; margin-bottom: 2px;">
                                    Pilih Menu Favorit</div>
                                <div style="font-size: 13px; color: rgba(250, 243, 235, 0.65);">Cek katalog dan pastikan
                                    menu berstatus <em>Tersedia</em>.</div>
                            </div>
                        </div>

                        <div style="display: flex; align-items: flex-start; gap: 14px;">
                            <span
                                style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: rgba(212, 163, 89, 0.65); line-height: 1;">02</span>
                            <div>
                                <div style="font-size: 14px; font-weight: 600; color: #faf3eb; margin-bottom: 2px;">
                                    Pesan & Bayar di Kasir</div>
                                <div style="font-size: 13px; color: rgba(250, 243, 235, 0.65);">Sebutkan pesananmu di
                                    meja kasir dan selesaikan pembayaran.</div>
                            </div>
                        </div>

                        <div style="display: flex; align-items: flex-start; gap: 14px;">
                            <span
                                style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: rgba(212, 163, 89, 0.65); line-height: 1;">03</span>
                            <div>
                                <div style="font-size: 14px; font-weight: 600; color: #faf3eb; margin-bottom: 2px;">
                                    Duduk & Nikmati</div>
                                <div style="font-size: 13px; color: rgba(250, 243, 235, 0.65);">Pilih meja yang kosong,
                                    pesananmu segera kami antar.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-brand">Café De’Homebase</div>
        <p>© 2026 Café De'Homebase — Jl. Asrama Tribrata, Duri, Riau • Crafted with Passion & Care</p>
    </footer>

</body>

</html>
