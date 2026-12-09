<?php

namespace App\Http\Controllers;

use App\Models\PembelianBahan;
use App\Models\DetailPembelian;
use App\Models\BahanBaku;
use Illuminate\Http\Request;

class PembelianBahanController extends Controller
{
    // menampilkan semua pembelian
    public function index()
    {
        $pembelian = PembelianBahan::orderBy('tanggal_pembelian', 'desc')->get();
        return view('pembelian_bahan.index', compact('pembelian'));
    }

    // menampilkan form tambah
    public function create()
    {
        $bahan = BahanBaku::all();
        return view('pembelian_bahan.create', compact('bahan'));
    }

    // menyimpan pembelian baru
    public function store(Request $request)
    {
        $request->validate([
            'tanggal_pembelian'   => 'required|date',
            'nama_supplier'       => 'nullable|max:100',
            'bahan_baku_id.0'     => 'required',
            'jumlah.0'            => 'required|numeric|min:0.01',
            'harga_satuan.0'      => 'required|numeric|min:0',
        ], [
            'bahan_baku_id.0.required' => 'Baris 1: bahan wajib dipilih',
            'jumlah.0.required'        => 'Baris 1: jumlah wajib diisi',
            'jumlah.0.numeric'         => 'Baris 1: jumlah harus angka',
            'harga_satuan.0.required'  => 'Baris 1: harga wajib diisi',
            'harga_satuan.0.numeric'   => 'Baris 1: harga harus angka',
        ]);

        // simpan data utama pembelian
        $pembelian = PembelianBahan::create([
            'user_id'           => auth()->id(),
            'tanggal_pembelian' => $request->tanggal_pembelian,
            'nama_supplier'     => $request->nama_supplier,
            'total_harga'       => 0,
            'catatan'           => $request->catatan,
        ]);

        // simpan rincian bahan baris demi baris
        $total = 0;

        foreach ($request->bahan_baku_id as $i => $bahan_id) {
            $jumlah = $request->jumlah[$i];
            $harga  = $request->harga_satuan[$i];

            // baris kosong dilewati
            if ($bahan_id == '' || $jumlah == '' || $harga == '') {
                continue;
            }

            $subtotal = $jumlah * $harga;

            DetailPembelian::create([
                'pembelian_bahan_id' => $pembelian->id,
                'bahan_baku_id'      => $bahan_id,
                'jumlah'             => $jumlah,
                'harga_satuan'       => $harga,
                'subtotal'           => $subtotal,
            ]);

            $total = $total + $subtotal;
        }

        // simpan total harga
        $pembelian->update(['total_harga' => $total]);

        return redirect('/pembelian-bahan')->with('sukses', 'Pembelian bahan berhasil disimpan');
    }

    // menampilkan rincian satu pembelian
    public function show($id)
    {
        $pembelian = PembelianBahan::with('detailPembelian.bahanBaku')->findOrFail($id);
        return view('pembelian_bahan.show', compact('pembelian'));
    }

    // menghapus pembelian (rinciannya ikut terhapus)
    public function destroy($id)
    {
        $pembelian = PembelianBahan::findOrFail($id);
        $pembelian->delete();

        return redirect('/pembelian-bahan')->with('sukses', 'Pembelian bahan berhasil dihapus');
    }
}