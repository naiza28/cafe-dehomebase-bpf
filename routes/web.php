<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProdukController;
use App\Models\Meja;
use App\Models\Order;
use App\Models\Produk;
use Illuminate\Support\Facades\Route;
use App\Models\Kategori;

// Halaman Katalog Publik untuk Pelanggan (Tanpa Login)
Route::get('/', function () {
    $kategoris = Kategori::with(['produks' => function ($q) {
        $q->whereNotNull('gambar')->take(1);
    }])->withCount('produks')->get();
    $mejaTersedia = \App\Models\Meja::where('status', 'tersedia')->count();
    $totalMeja = \App\Models\Meja::count();

    return view('welcome', compact('kategoris', 'mejaTersedia', 'totalMeja'));
})->name('home');

// Halaman Khusus Daftar Menu Publik (Tanpa Hero Banner)
Route::get('/menu', function () {
    $kategoris = Kategori::with('produks')->get();
    return view('menu', compact('kategoris'));
})->name('menu.publik');

// Autentikasi Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman yang wajib login (Owner & Kasir)
Route::get('/dashboard', function () {
        $totalMeja       = Meja::count();
        $mejaTersedia    = Meja::where('status', 'tersedia')->count();
        $totalProduk     = Produk::count();
        $produkTersedia  = Produk::where('stok', '>', 0)->count();
        $produkHabis     = Produk::where('stok', 0)->count();
        $signatureMenus  = Produk::where('stok', '>', 0)->take(4)->get();

        // Data Order Live (otomatis berkurang saat status berubah jadi 'selesai' / 'batal')
        $orderBaru       = Order::where('status', 'baru')->count();
        $orderDiproses   = Order::where('status', 'diproses')->count();
        $orderAktif      = Order::whereIn('status', ['baru', 'diproses'])->count();

        return view('dashboard', compact(
            'totalMeja',
            'mejaTersedia',
            'totalProduk',
            'produkTersedia',
            'produkHabis',
            'signatureMenus',
            'orderBaru',
            'orderDiproses',
            'orderAktif'
        ));
    })->name('dashboard');

    // Modul Meja
    Route::get('/meja', [MejaController::class, 'index'])->name('meja.index');
    Route::post('/meja', [MejaController::class, 'store'])->name('meja.store');
    Route::put('/meja/{id}', [MejaController::class, 'update'])->name('meja.update');
    Route::put('/meja/{id}/status', [MejaController::class, 'updateStatus'])->name('meja.updateStatus');
    Route::delete('/meja/{id}', [MejaController::class, 'destroy'])->name('meja.destroy');

    // Modul Kategori & Produk
    Route::resource('kategori', KategoriController::class);
    Route::resource('produk', ProdukController::class);

    // Modul Order / Kasir
    Route::resource('order', OrderController::class);
    Route::get('/order/{id}/struk', [OrderController::class, 'struk'])->name('order.struk');

    // Modul Laporan Penjualan (Owner)
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

    // Modul Lokasi Kafe
    Route::get('/lokasi', function () {
        return view('lokasi');
    })->name('lokasi');

