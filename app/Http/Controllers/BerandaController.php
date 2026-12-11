<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\BahanBaku;
use App\Models\PembelianBahan;
use App\Models\Produksi;
use App\Models\Penjualan;
use App\Models\DetailPembelian;
use App\Models\PemakaianBahan;

class BerandaController extends Controller
{
    public function index()
    {
        $jumlah_produk = Produk::count();
        $jumlah_bahan = BahanBaku::count();
        $jumlah_pembelian = PembelianBahan::count();
        $jumlah_produksi = Produksi::count();
        $jumlah_penjualan = Penjualan::count();

        // total uang dari semua penjualan
        $omzet = Penjualan::sum('total_harga');

        // cari bahan yang stoknya menipis
        $menipis = [];
        $bahan = BahanBaku::all();

        foreach ($bahan as $b) {
            $beli = DetailPembelian::where('bahan_baku_id', $b->id)->sum('jumlah');
            $pakai = PemakaianBahan::where('bahan_baku_id', $b->id)->sum('jumlah_dipakai');
            $stok = $beli - $pakai;

            if ($stok <= $b->stok_minimum) {
                $b->stok = $stok;
                $menipis[] = $b;
            }
        }

        return view('beranda.index', compact(
            'jumlah_produk',
            'jumlah_bahan',
            'jumlah_pembelian',
            'jumlah_produksi',
            'jumlah_penjualan',
            'omzet',
            'menipis'
        ));
    }
}