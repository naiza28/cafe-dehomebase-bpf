<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Order;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['produk', 'meja', 'user'])->latest()->get();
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
            'nama_pemesan' => 'required|string|max:100',
            'tipe_pesanan' => 'required|in:dine-in,takeaway',
            'meja_id'      => 'required_if:tipe_pesanan,dine-in|nullable|exists:mejas,id',
            'produk_id'    => 'required|exists:produks,id',
            'jumlah'       => 'required|integer|min:1',
            'catatan'      => 'nullable|string',
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        if ($produk->stok < $request->jumlah) {
            return back()->with('error', 'Stok ' . $produk->nama_produk . ' tidak mencukupi (Sisa: ' . $produk->stok . ').');
        }

        $total_harga = $produk->harga * $request->jumlah;

        $nomorAntrean = null;
        if ($request->tipe_pesanan === 'takeaway') {
            $countToday = Order::where('tipe_pesanan', 'takeaway')->whereDate('created_at', today())->count() + 1;
            $nomorAntrean = 'TA-' . str_pad($countToday, 3, '0', STR_PAD_LEFT);
        }

        $order = Order::create([
            'user_id'       => Auth::id(),
            'produk_id'     => $request->produk_id,
            'nama_pemesan'  => $request->nama_pemesan,
            'tipe_pesanan'  => $request->tipe_pesanan,
            'meja_id'       => $request->tipe_pesanan === 'dine-in' ? $request->meja_id : null,
            'nomor_antrean' => $nomorAntrean,
            'jumlah'        => $request->jumlah,
            'total_harga'   => $total_harga,
            'catatan'       => $request->catatan,
            'status'        => 'pending',
        ]);

        $produk->decrement('stok', $request->jumlah);

        if ($request->tipe_pesanan === 'dine-in' && $request->meja_id) {
            Meja::where('id', $request->meja_id)->update(['status' => 'terisi']);
        }

        return redirect()->route('order.struk', $order->id)->with('success', 'Pesanan berhasil dibuat!');
    }

    public function edit($id)
    {
        $order = Order::with(['produk', 'meja'])->findOrFail($id);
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
        $order = Order::with(['produk', 'meja', 'user'])->findOrFail($id);
        return view('order.struk', compact('order'));
    }
}
