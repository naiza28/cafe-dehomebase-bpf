<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProdukController;
use App\Models\Meja;
use App\Models\Produk;
use Illuminate\Support\Facades\Route;

// Autentikasi Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman yang wajib login (Owner & Kasir)
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        $totalMeja     = Meja::count();
        $mejaTersedia  = Meja::where('status', 'tersedia')->count();
        $totalProduk   = Produk::count();
        $produkMenipis = Produk::where('stok', '>', 0)->where('stok', '<=', 5)->count();
        $produkHabis   = Produk::where('stok', 0)->count();

        return view('dashboard', compact('totalMeja', 'mejaTersedia', 'totalProduk', 'produkMenipis', 'produkHabis'));
    })->name('dashboard');

    Route::get('/lokasi', function () {
        return view('lokasi');
    })->name('lokasi');

    // Manajemen Kapasitas Meja
    Route::get('/meja', [MejaController::class, 'index'])->name('meja.index');
    Route::post('/meja', [MejaController::class, 'store'])->name('meja.store');
    Route::put('/meja/{id}/status', [MejaController::class, 'updateStatus'])->name('meja.updateStatus');
    Route::delete('/meja/{id}', [MejaController::class, 'destroy'])->name('meja.destroy');

    // CRUD Kategori, Produk, Order, & Cetak Struk
    Route::resource('kategori', KategoriController::class);
    Route::resource('produk', ProdukController::class);
    Route::get('/order/{id}/struk', [OrderController::class, 'struk'])->name('order.struk');
    Route::resource('order', OrderController::class);

    // Laporan Penjualan (Khusus Owner)
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});
