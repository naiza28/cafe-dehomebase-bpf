@extends('layouts.app')

@section('content')
    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <h2>Selamat Datang, {{ auth()->user()->name ?? 'Staf' }} 👋</h2>
        <p>Sistem Informasi Layanan Kasir, Kapasitas Meja, dan Antrean <strong>Café De'Homebase</strong>.</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card" style="border-left: 5px solid #5ea353;">
            <p>🪑 Meja Dine-In Tersedia</p>
            <h1>{{ $mejaTersedia }} / {{ $totalMeja }}</h1>
        </div>
        <div class="stat-card">
            <p>🍹 Total Menu</p>
            <h1>{{ $totalProduk }}</h1>
        </div>
        <div class="stat-card">
            <p>⚠️ Stok Menu Menipis</p>
            <h1>{{ $produkMenipis }}</h1>
        </div>
        <div class="stat-card">
            <p>❌ Menu Habis</p>
            <h1>{{ $produkHabis }}</h1>
        </div>
    </div>
@endsection
