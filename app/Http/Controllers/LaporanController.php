<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak: Halaman Laporan Penjualan hanya untuk Owner.');
        }

        $tanggalMulai = $request->input('tanggal_mulai', date('Y-m-01'));
        $tanggalSelesai = $request->input('tanggal_selesai', date('Y-m-d'));

        $query = Order::with(['produk', 'meja'])
            ->where('status', '!=', 'batal')
            ->whereDate('created_at', '>=', $tanggalMulai)
            ->whereDate('created_at', '<=', $tanggalSelesai);

        $orders = (clone $query)->latest()->get();
        $totalOmzet = (clone $query)->sum('total_harga');
        $totalTransaksi = (clone $query)->count();

        $dineInCount = (clone $query)->where('tipe_pesanan', 'dine-in')->count();
        $dineInOmzet = (clone $query)->where('tipe_pesanan', 'dine-in')->sum('total_harga');

        $takeawayCount = (clone $query)->where('tipe_pesanan', 'takeaway')->count();
        $takeawayOmzet = (clone $query)->where('tipe_pesanan', 'takeaway')->sum('total_harga');

        $menuTerlaris = Order::select('produk_id', DB::raw('SUM(jumlah) as total_terjual'), DB::raw('SUM(total_harga) as pendapatan'))
            ->with('produk')
            ->where('status', '!=', 'batal')
            ->whereDate('created_at', '>=', $tanggalMulai)
            ->whereDate('created_at', '<=', $tanggalSelesai)
            ->groupBy('produk_id')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        return view('laporan.index', compact(
            'orders',
            'tanggalMulai',
            'tanggalSelesai',
            'totalOmzet',
            'totalTransaksi',
            'dineInCount',
            'dineInOmzet',
            'takeawayCount',
            'takeawayOmzet',
            'menuTerlaris'
        ));
    }
}
