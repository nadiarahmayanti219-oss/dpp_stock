<?php

namespace App\Http\Controllers;

use App\Models\Produksi;
use App\Models\DetailProduksi;
use App\Models\PemakaianBahan;
use App\Models\Produk;
use App\Models\BahanBaku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProduksiController extends Controller
{
    public function index()
    {
        $produksi = Produksi::latest()->get();
        return view('produksi.index', compact('produksi'));
    }

    public function create()
    {
        $produk = Produk::all();
        $bahan = BahanBaku::all();
        return view('produksi.create', compact('produk', 'bahan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_produksi' => 'required',
        ]);

        // simpan data produksi
        $produksi = Produksi::create([
            'user_id' => Auth::id(),
            'tanggal_produksi' => $request->tanggal_produksi,
            'catatan' => $request->catatan,
        ]);

        // simpan produk yang dihasilkan
        foreach ($request->produk_id as $i => $id) {
            if ($id != '' && $request->jumlah_hasil[$i] != '') {
                DetailProduksi::create([
                    'produksi_id' => $produksi->id,
                    'produk_id' => $id,
                    'jumlah_hasil' => $request->jumlah_hasil[$i],
                ]);
            }
        }

        // simpan bahan yang dipakai
        foreach ($request->bahan_baku_id as $i => $id) {
            if ($id != '' && $request->jumlah_dipakai[$i] != '') {
                PemakaianBahan::create([
                    'produksi_id' => $produksi->id,
                    'bahan_baku_id' => $id,
                    'jumlah_dipakai' => $request->jumlah_dipakai[$i],
                ]);
            }
        }

        return redirect('/produksi')->with('sukses', 'Produksi berhasil dicatat');
    }

    public function show($id)
    {
        $produksi = Produksi::findOrFail($id);
        return view('produksi.show', compact('produksi'));
    }

    public function destroy($id)
    {
        Produksi::findOrFail($id)->delete();
        return redirect('/produksi')->with('sukses', 'Produksi berhasil dihapus');
    }
}