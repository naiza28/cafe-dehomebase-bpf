@extends('layouts.app')

@section('content')

    {{-- 1. HERO BANNER DENGAN BACKGROUND KOPI --}}
    <section class="hero-banner">
        <span class="hero-eyebrow">PREMIUM COFFEE EXPERIENCE • CAFÉ DE'HOMEBASE</span>
        <h1 class="hero-title">Sweet Moments Start Here.</h1>
        <p class="hero-desc">
            Setiap cangkir menyimpan cerita. Kelola pesanan pelanggan, ketersediaan meja, dan katalog menu Café De'Homebase dalam satu sistem terpadu.
        </p>
        <div class="hero-cta-group">
            <a href="{{ route('order.create') }}" class="btn-hero-primary">+ Buat Pesanan Baru →</a>
            <a href="{{ route('produk.index') }}" class="btn-hero-outline">Jelajahi Katalog Menu</a>
        </div>
    </section>

    {{-- 2. STRIP KREM 4 KEUNGGULAN --}}
    <section class="cream-strip">
        <div class="strip-item">
            <div class="strip-icon">☕</div>
            <div>
                <h4>Quality Beans</h4>
                <p>Biji kopi pilihan terbaik Nusantara</p>
            </div>
        </div>
        <div class="strip-item">
            <div class="strip-icon">🌿</div>
            <div>
                <h4>Daily Fresh</h4>
                <p>Diracik segar setiap hari saat dipesan</p>
            </div>
        </div>
        <div class="strip-item">
            <div class="strip-icon">👨‍🍳</div>
            <div>
                <h4>Expert Baristas</h4>
                <p>Disajikan penuh ketelitian & cita rasa</p>
            </div>
        </div>
        <div class="strip-item">
            <div class="strip-icon">🤎</div>
            <div>
                <h4>Made with Love</h4>
                <p>Suasana hangat serasa di rumah sendiri</p>
            </div>
        </div>
    </section>

    {{-- 3. OUR SIGNATURE MENU (4 KARTU PRODUK) --}}
    <section>
        <div class="section-header-row">
            <div>
                <span class="hero-eyebrow" style="margin-bottom:6px;">OUR SIGNATURE MENU</span>
                <h2 style="margin-bottom:0;">Deliciously Crafted For You</h2>
            </div>
            <a href="{{ route('produk.index') }}" class="btn-hero-outline">Lihat Semua Menu →</a>
        </div>

        <div class="signature-grid">
            @php
                $fallbackPhotos = [
                    'https://images.unsplash.com/photo-1572442388796-11668a67e53d?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=600&q=80',
                ];
            @endphp

            @foreach ($signatureMenus as $index => $menu)
                <div class="menu-showcase-card">
                    <img
                        src="{{ $menu->gambar ? asset('storage/' . $menu->gambar) : $fallbackPhotos[$index % 4] }}"
                        alt="{{ $menu->nama_produk }}"
                        class="menu-showcase-img">
                    <h3 class="menu-showcase-title">{{ $menu->nama_produk }}</h3>
                    <p class="menu-showcase-desc">{{ \Illuminate\Support\Str::limit($menu->deskripsi ?? 'Racikan spesial Café De\'Homebase.', 55) }}</p>
                    <div class="menu-showcase-footer">
                        <span class="menu-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                        <a href="{{ route('order.create') }}" class="btn-circle-plus" title="Pesan Menu Ini">+</a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 4. OUR PHILOSOPHY + RINGKASAN OPERASIONAL REAL-TIME --}}
    <section class="philosophy-section">
        <div>
            <span class="hero-eyebrow">OUR PHILOSOPHY & LIVE STATUS</span>
            <h2 style="font-size:32px; line-height:1.2;">More Than Coffee, It’s a Feeling.</h2>
            <p style="margin-bottom:18px;">
                Kami percaya kopi menyatukan cerita. Pantau kesiapan operasional Café De'Homebase secara langsung dari ringkasan di bawah ini.
            </p>

            <div class="stat-mini-grid">
                <div class="stat-mini-box">
                    <span>Meja Tersedia</span>
                    <strong>{{ $mejaTersedia }} / {{ $totalMeja }} Meja</strong>
                </div>
                <div class="stat-mini-box">
                    <span>Total Katalog Menu</span>
                    <strong>{{ $totalProduk }} Item</strong>
                </div>
                <div class="stat-mini-box">
                    <span>Menu Siap Saji</span>
                    <strong>{{ $produkTersedia }} Tersedia</strong>
                </div>
                <div class="stat-mini-box">
                    <span>Menu Kosong / Habis</span>
                    <strong>{{ $produkHabis }} Habis</strong>
                </div>
            </div>
        </div>

        <div>
            <img
                src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=900&q=80"
                alt="Café De'Homebase Philosophy"
                class="philosophy-photo">
        </div>
    </section>

@endsection
