<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Order;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['items.produk', 'meja', 'user'])->latest()->get();
        return view('order.index', compact('orders'));
    }

    public function create()
    {
        $produks = Produk::where('stok', '>', 0)->orderBy('kategori_id')->get();
        $mejas = Meja::where('status', 'tersedia')->orderBy('nomor_meja')->get();
        return view('order.create', compact('produks', 'mejas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pemesan'      => 'required|string|max:100',
            'tipe_pesanan'      => 'required|in:dine-in,takeaway',
            'meja_id'           => 'required_if:tipe_pesanan,dine-in|nullable|exists:mejas,id',
            'produk_id'         => 'required|array|min:1',
            'produk_id.*'       => 'required|exists:produks,id',
            'jumlah'            => 'required|array|min:1',
            'jumlah.*'          => 'required|integer|min:1',
            'metode_pembayaran' => 'required|in:tunai,qris',
            'uang_dibayar'      => 'required_if:metode_pembayaran,tunai|nullable|integer|min:0',
            'catatan'           => 'nullable|string',
        ]);

        // Validasi stok untuk semua item yang dipilih
        $itemsData = [];
        $totalHarga = 0;

        foreach ($request->produk_id as $index => $produkId) {
            $produk = Produk::findOrFail($produkId);
            $qty = (int) $request->jumlah[$index];

            if ($produk->stok < $qty) {
                return back()
                    ->withInput()
                    ->with('error', 'Stok ' . $produk->nama_produk . ' tidak mencukupi (Sisa: ' . $produk->stok . ').');
            }

            $subtotal = $produk->harga * $qty;
            $totalHarga += $subtotal;

            $itemsData[] = [
                'produk'       => $produk,
                'produk_id'    => $produk->id,
                'jumlah'       => $qty,
                'harga_satuan' => $produk->harga,
                'subtotal'     => $subtotal,
            ];
        }

        // Validasi dan hitung pembayaran (Tunai vs QRIS)
        if ($request->metode_pembayaran === 'qris') {
            $uangDibayar = $totalHarga;
            $kembalian = 0;
        } else {
            $uangDibayar = (int) $request->uang_dibayar;

            if ($uangDibayar < $totalHarga) {
                return back()
                    ->withInput()
                    ->with('error', 'Uang tunai kurang! Total: Rp ' . number_format($totalHarga, 0, ',', '.'));
            }

            $kembalian = $uangDibayar - $totalHarga;
        }

        // Gunakan DB::transaction agar aman jika terjadi error di tengah proses
        $order = DB::transaction(function () use ($request, $itemsData, $totalHarga, $uangDibayar, $kembalian) {
            $nomorAntrean = null;
            if ($request->tipe_pesanan === 'takeaway') {
                $countToday = Order::where('tipe_pesanan', 'takeaway')->whereDate('created_at', today())->count() + 1;
                $nomorAntrean = 'TA-' . str_pad($countToday, 3, '0', STR_PAD_LEFT);
            }

            $order = Order::create([
                'user_id'           => Auth::id(),
                'nama_pemesan'      => $request->nama_pemesan,
                'tipe_pesanan'      => $request->tipe_pesanan,
                'meja_id'           => $request->tipe_pesanan === 'dine-in' ? $request->meja_id : null,
                'nomor_antrean'     => $nomorAntrean,
                'total_harga'       => $totalHarga,
                'metode_pembayaran' => $request->metode_pembayaran,
                'uang_dibayar'      => $uangDibayar,
                'kembalian'         => $kembalian,
                'catatan'           => $request->catatan,
                'status'            => 'pending',
            ]);

            foreach ($itemsData as $item) {
                $order->items()->create([
                    'produk_id'    => $item['produk_id'],
                    'jumlah'       => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal'     => $item['subtotal'],
                ]);

                $item['produk']->decrement('stok', $item['jumlah']);
            }

            if ($request->tipe_pesanan === 'dine-in' && $request->meja_id) {
                Meja::where('id', $request->meja_id)->update(['status' => 'terisi']);
            }

            return $order;
        });

        return redirect()->route('order.struk', $order->id)->with('success', 'Pesanan berhasil dibuat!');
    }

    public function edit($id)
    {
        $order = Order::with(['items.produk', 'meja'])->findOrFail($id);
        return view('order.edit', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        if (in_array($request->status, ['selesai', 'batal']) && $order->meja_id) {
            Meja::where('id', $order->meja_id)->update(['status' => 'perlu_dibersihkan']);
        }

        return redirect()->route('order.index')->with('success', 'Status pesanan diperbarui.');
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            return back()->with('error', 'Hanya Owner yang dapat menghapus riwayat transaksi.');
        }

        Order::destroy($id);
        return redirect()->route('order.index')->with('success', 'Pesanan dihapus.');
    }

    public function struk($id)
    {
        $order = Order::with(['items.produk', 'meja', 'user'])->findOrFail($id);
        return view('order.struk', compact('order'));
    }
}
