<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MejaController extends Controller
{
    public function index()
    {
        $mejas = Meja::orderBy('nomor_meja')->get();
        return view('meja.index', compact('mejas'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return back()->with('error', 'Hanya Owner yang dapat menambah meja baru.');
        }

        $request->validate([
            'nomor_meja' => 'required|unique:mejas,nomor_meja',
            'kapasitas'  => 'required|integer|min:1',
        ]);

        Meja::create([
            'nomor_meja' => $request->nomor_meja,
            'kapasitas'  => $request->kapasitas,
            'status'     => 'tersedia',
        ]);

        return redirect()->route('meja.index')->with('success', 'Meja berhasil ditambahkan.');
    }

    public function updateStatus(Request $request, $id)
    {
        $meja = Meja::findOrFail($id);
        $meja->update(['status' => $request->status]);

        return redirect()->route('meja.index')->with('success', 'Status ' . $meja->nomor_meja . ' diperbarui menjadi ' . strtoupper(str_replace('_', ' ', $request->status)));
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            return back()->with('error', 'Hanya Owner yang dapat menghapus meja.');
        }

        Meja::destroy($id);
        return redirect()->route('meja.index')->with('success', 'Meja berhasil dihapus.');
    }
}
