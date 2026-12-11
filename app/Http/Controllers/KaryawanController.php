<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\DetailProduksi;
use App\Models\DetailCheckout;
use App\Models\DetailPenjualan;
use Illuminate\Support\Facades\Auth;

class KaryawanController extends Controller
{
    public function index()
    {
        $produk = Produk::where('status', 1)->get();

        foreach ($produk as $p) {
            // stok dapur = total produksi - total checkout semua karyawan
            $produksi = DetailProduksi::where('produk_id', $p->id)->sum('jumlah_hasil');
            $diambil = DetailCheckout::where('produk_id', $p->id)->sum('jumlah');
            $p->stok_dapur = $produksi - $diambil;

            // stok saya = checkout saya - penjualan saya
            $p->stok_saya = $this->stokSaya($p->id);
        }

        return view('karyawan.index', compact('produk'));
    }

    // stok milik karyawan yang login untuk satu produk
    public function stokSaya($produk_id)
    {
        $diambil = DetailCheckout::where('produk_id', $produk_id)
            ->whereHas('checkout', function ($q) {
                $q->where('user_id', Auth::id());
            })->sum('jumlah');

        $terjual = DetailPenjualan::where('produk_id', $produk_id)
            ->whereHas('penjualan', function ($q) {
                $q->where('user_id', Auth::id());
            })->sum('jumlah');

        return $diambil - $terjual;
    }
}