<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Models\DetailPenjualan;
use App\Models\DetailProduksi;

class ProdukController extends Controller
{
    // menampilkan semua produk
  public function index()
{
    $produk = Produk::with('kategori')->get();
    return view('produk.index', compact('produk'));
}

    // menampilkan form tambah
    public function create()
    {
        $kategori = Kategori::all();
        return view('produk.create', compact('kategori'));
    }

    // menyimpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required',
            'nama_produk' => 'required|max:100',
            'harga'       => 'required|numeric|min:0',
            'satuan'      => 'required|max:20',
            'status'      => 'required',
        ]);

        Produk::create([
            'kategori_id' => $request->kategori_id,
            'nama_produk' => $request->nama_produk,
            'deskripsi'   => $request->deskripsi,
            'harga'       => $request->harga,
            'satuan'      => $request->satuan,
            'status'      => $request->status,
        ]);

        return redirect('/produk')->with('sukses', 'Produk berhasil ditambah');
    }

    // menampilkan form ubah
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        $kategori = Kategori::all();
        return view('produk.edit', compact('produk', 'kategori'));
    }

    // menyimpan perubahan
    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori_id' => 'required',
            'nama_produk' => 'required|max:100',
            'harga'       => 'required|numeric|min:0',
            'satuan'      => 'required|max:20',
            'status'      => 'required',
        ]);

        $produk = Produk::findOrFail($id);
        $produk->update([
            'kategori_id' => $request->kategori_id,
            'nama_produk' => $request->nama_produk,
            'deskripsi'   => $request->deskripsi,
            'harga'       => $request->harga,
            'satuan'      => $request->satuan,
            'status'      => $request->status,
        ]);

        return redirect('/produk')->with('sukses', 'Produk berhasil diubah');
    }

    // menghapus data
      public function destroy($id)
    {
        // cek apakah produk sudah pernah dijual atau diproduksi
        $dijual = DetailPenjualan::where('produk_id', $id)->count();
        $diproduksi = DetailProduksi::where('produk_id', $id)->count();

        if ($dijual > 0 || $diproduksi > 0) {
            return redirect('/produk')->with('sukses', 'Produk tidak bisa dihapus karena sudah ada riwayatnya. Ubah statusnya jadi Nonaktif');
        }

        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect('/produk')->with('sukses', 'Produk berhasil dihapus');
    }
}