@extends('layouts.app')

@section('content')
    {{-- 1. HERO BANNER DENGAN BACKGROUND KOPI --}}
    <section class="hero-banner" style="padding: 46px 48px;">
        <span class="hero-eyebrow">CAFE DE'HOMEBASE</span>
        <h1 class="hero-title">Momen Manis Dimulai di Sini.</h1>
        <p class="hero-desc" style="margin-bottom: 0;">
            Setiap cangkir punya cerita. Kelola pesanan pelanggan, ketersediaan meja, dan katalog menu Café De’Homebase
            dalam satu sistem terintegrasi.
        </p>
    </section>

    {{-- 2. Strip Info Operasional Real-Time --}}
    <div class="cream-strip">
        <div class="strip-item">
            <div class="strip-icon"
                style="background: rgba(26, 18, 13, 0.08); display: flex; align-items: center; justify-content: center;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1a120d" stroke-width="1.6"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                    <rect x="9" y="3" width="6" height="4" rx="1" />
                    <line x1="9" y1="12" x2="15" y2="12" />
                    <line x1="9" y1="16" x2="13" y2="16" />
                </svg>
            </div>
            <div>
                <h4>{{ $totalOrdersToday ?? 0 }} Pesanan Hari Ini</h4>
                <p>Otomatis mulai ulang tiap hari</p>
            </div>
        </div>

        <div class="strip-item">
            <div class="strip-icon"
                style="background: rgba(26, 18, 13, 0.08); display: flex; align-items: center; justify-content: center;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1a120d" stroke-width="1.6"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 8h1a4 4 0 1 1 0 8h-1" />
                    <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z" />
                    <line x1="6" y1="2" x2="6" y2="4" />
                    <line x1="10" y1="2" x2="10" y2="4" />
                    <line x1="14" y1="2" x2="14" y2="4" />
                </svg>
            </div>
            <div>
                <h4>{{ $diproses ?? 0 }} Sedang Dibuat</h4>
                <p>Sedang diracik oleh barista</p>
            </div>
        </div>

        <div class="strip-item">
            <div class="strip-icon"
                style="background: rgba(26, 18, 13, 0.08); display: flex; align-items: center; justify-content: center;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1a120d" stroke-width="1.6"
                    stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9" />
                    <polyline points="12 7 12 12 15 15" />
                </svg>
            </div>
            <div>
                <h4>{{ $orderAktif ?? 0 }} Pesanan Berjalan</h4>
                <p>Otomatis berkurang saat selesai</p>
            </div>
        </div>
    </div>

    {{-- 3. MENU ANDALAN KAMI (4 KARTU PRODUK) --}}
    <section>
        <div class="section-header-row">
            <div>
                <span class="hero-eyebrow" style="margin-bottom:10px;">MENU DE'HOMEBASE</span>
            </div>
            <a href="{{ route('produk.index') }}" class="btn-hero-outline"
                style="border-color: var(--accent-gold); background: transparent; color: var(--text-cream);">
                Lihat Semua Menu &rarr;
            </a>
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
                    <img src="{{ $menu->gambar ? asset('storage/' . $menu->gambar) : $fallbackPhotos[$index % 4] }}"
                        alt="{{ $menu->nama_produk }}" class="menu-showcase-img">
                    <h3 class="menu-showcase-title">{{ $menu->nama_produk }}</h3>
                    <p class="menu-showcase-desc">
                        {{ \Illuminate\Support\Str::limit($menu->deskripsi ?? 'Racikan spesial Café De\'Homebase.', 55) }}
                    </p>
                    <div class="menu-showcase-footer">
                        <span class="menu-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                        <a href="{{ route('order.create') }}" class="btn-circle-plus" title="Pesan Menu Ini">+</a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 4. FILOSOFI KAMI + RINGKASAN OPERASIONAL REAL-TIME --}}
    <section class="philosophy-section">
        <div>
            <span class="hero-eyebrow">FILOSOFI KAMI & STATUS LANGSUNG</span>
            <p style="margin-bottom:18px;">
                Kami percaya kopi menyatukan cerita. Pantau kesiapan operasional Café De'Homebase secara langsung dari
                ringkasan di bawah ini.
            </p>

            <div class="stat-mini-grid">
                <div class="stat-mini-box">
                    <span>Meja Kosong</span>
                    <strong style="color: #faf3eb;">{{ $mejaTersedia }} / {{ $totalMeja }} Meja</strong>
                </div>
                <div class="stat-mini-box">
                    <span>Total Katalog Menu</span>
                    <strong style="color: #faf3eb;">{{ $totalProduk }} Item</strong>
                </div>
                <div class="stat-mini-box">
                    <span>Menu Siap Saji</span>
                    <strong style="color: #faf3eb;">{{ $produkTersedia }} Tersedia</strong>
                </div>
                <div class="stat-mini-box">
                    <span>Menu Habis</span>
                    <strong style="color: #faf3eb;">{{ $produkHabis }} Habis</strong>
                </div>
            </div>
        </div>

        <div>
            <img src="{{ asset('images/hero-coffee.jpg') }}" alt="Filosofi Café De'Homebase" class="philosophy-photo">
        </div>
    </section>
@endsection
