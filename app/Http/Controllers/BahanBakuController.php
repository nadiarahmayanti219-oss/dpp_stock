<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use Illuminate\Http\Request;
use App\Models\DetailPembelian;
use App\Models\PemakaianBahan;

class BahanBakuController extends Controller
{
    // menampilkan semua bahan baku
    public function index()
    {
        $bahan = BahanBaku::all();
        return view('bahan_baku.index', compact('bahan'));
    }

    // menampilkan form tambah
    public function create()
    {
        return view('bahan_baku.create');
    }

    // menyimpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_bahan'   => 'required|max:100',
            'satuan'       => 'required|max:20',
            'stok_minimum' => 'required|numeric|min:0',
        ]);

        BahanBaku::create([
            'nama_bahan'   => $request->nama_bahan,
            'satuan'       => $request->satuan,
            'stok_minimum' => $request->stok_minimum,
        ]);

        return redirect('/bahan-baku')->with('sukses', 'Bahan baku berhasil ditambah');
    }

    // menampilkan form ubah
    public function edit($id)
    {
        $bahan = BahanBaku::findOrFail($id);
        return view('bahan_baku.edit', compact('bahan'));
    }

    // menyimpan perubahan
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_bahan'   => 'required|max:100',
            'satuan'       => 'required|max:20',
            'stok_minimum' => 'required|numeric|min:0',
        ]);

        $bahan = BahanBaku::findOrFail($id);
        $bahan->update([
            'nama_bahan'   => $request->nama_bahan,
            'satuan'       => $request->satuan,
            'stok_minimum' => $request->stok_minimum,
        ]);

        return redirect('/bahan-baku')->with('sukses', 'Bahan baku berhasil diubah');
    }

    // menghapus data
       public function destroy($id)
    {
        // cek apakah bahan sudah pernah dibeli atau dipakai
        $dibeli = DetailPembelian::where('bahan_baku_id', $id)->count();
        $dipakai = PemakaianBahan::where('bahan_baku_id', $id)->count();

        if ($dibeli > 0 || $dipakai > 0) {
            return redirect('/bahan-baku')->with('sukses', 'Bahan tidak bisa dihapus karena sudah ada riwayat pembelian atau pemakaian');
        }

        $bahan = BahanBaku::findOrFail($id);
        $bahan->delete();

        return redirect('/bahan-baku')->with('sukses', 'Bahan baku berhasil dihapus');
    }
}