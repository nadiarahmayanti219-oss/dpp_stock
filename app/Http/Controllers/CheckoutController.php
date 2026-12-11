<?php

namespace App\Http\Controllers;

use App\Models\Checkout;
use App\Models\DetailCheckout;
use App\Models\DetailProduksi;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    // riwayat checkout milik sendiri
    public function index()
    {
        $checkout = Checkout::where('user_id', Auth::id())->latest()->get();
        return view('checkout.index', compact('checkout'));
    }

    public function create()
    {
        $produk = Produk::where('status', 1)->get();
        return view('checkout.create', compact('produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_checkout' => 'required',
        ]);

        // cek stok dapur dulu sebelum menyimpan apa pun
        foreach ($request->produk_id as $i => $id) {
            if ($id != '' && $request->jumlah[$i] != '') {
                $produksi = DetailProduksi::where('produk_id', $id)->sum('jumlah_hasil');
                $diambil = DetailCheckout::where('produk_id', $id)->sum('jumlah');
                $stok = $produksi - $diambil;

                if ($request->jumlah[$i] > $stok) {
                    $nama = Produk::find($id)->nama_produk;
                    return back()->withErrors("Stok dapur $nama tidak cukup (sisa $stok)")->withInput();
                }
            }
        }

        // simpan checkout
        $checkout = Checkout::create([
            'user_id' => Auth::id(),
            'tanggal_checkout' => $request->tanggal_checkout,
            'catatan' => $request->catatan,
        ]);

        // simpan rincian
        foreach ($request->produk_id as $i => $id) {
            if ($id != '' && $request->jumlah[$i] != '') {
                $harga = Produk::find($id)->harga;
                DetailCheckout::create([
                    'checkout_id' => $checkout->id,
                    'produk_id' => $id,
                    'jumlah' => $request->jumlah[$i],
                    'harga_satuan' => $harga,
                    'subtotal' => $harga * $request->jumlah[$i],
                ]);
            }
        }

        return redirect('/checkout')->with('sukses', 'Checkout berhasil');
    }

    public function show($id)
    {
        $checkout = Checkout::where('user_id', Auth::id())->findOrFail($id);
        return view('checkout.show', compact('checkout'));
    }
}