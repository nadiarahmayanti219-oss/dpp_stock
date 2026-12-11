<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\DetailCheckout;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenjualanController extends Controller
{
    // riwayat penjualan milik sendiri
    public function index()
    {
        $penjualan = Penjualan::where('user_id', Auth::id())->latest()->get();
        return view('penjualan.index', compact('penjualan'));
    }

    public function create()
    {
        $produk = Produk::where('status', 1)->get();
        return view('penjualan.create', compact('produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_penjualan' => 'required',
        ]);

        // cek stok saya dulu sebelum menyimpan
        foreach ($request->produk_id as $i => $id) {
            if ($id != '' && $request->jumlah[$i] != '') {
                $diambil = DetailCheckout::where('produk_id', $id)
                    ->whereHas('checkout', function ($q) {
                        $q->where('user_id', Auth::id());
                    })->sum('jumlah');

                $terjual = DetailPenjualan::where('produk_id', $id)
                    ->whereHas('penjualan', function ($q) {
                        $q->where('user_id', Auth::id());
                    })->sum('jumlah');

                $stok = $diambil - $terjual;

                if ($request->jumlah[$i] > $stok) {
                    $nama = Produk::find($id)->nama_produk;
                    return back()->withErrors("Stok $nama tidak cukup (sisa $stok)")->withInput();
                }
            }
        }

        // simpan penjualan
        $penjualan = Penjualan::create([
            'user_id' => Auth::id(),
            'tanggal_penjualan' => $request->tanggal_penjualan,
            'total_harga' => 0,
            'catatan' => $request->catatan,
        ]);

        // simpan rincian dan hitung total
        $total = 0;
        foreach ($request->produk_id as $i => $id) {
            if ($id != '' && $request->jumlah[$i] != '') {
                $harga = Produk::find($id)->harga;
                $subtotal = $harga * $request->jumlah[$i];

                DetailPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'produk_id' => $id,
                    'jumlah' => $request->jumlah[$i],
                    'harga_satuan' => $harga,
                    'subtotal' => $subtotal,
                ]);

                $total = $total + $subtotal;
            }
        }

        $penjualan->update(['total_harga' => $total]);

        return redirect('/penjualan')->with('sukses', 'Penjualan berhasil dicatat');
    }

    public function show($id)
    {
        $penjualan = Penjualan::where('user_id', Auth::id())->findOrFail($id);
        return view('penjualan.show', compact('penjualan'));
    }
}