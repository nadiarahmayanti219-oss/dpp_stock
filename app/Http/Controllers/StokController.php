<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\DetailPembelian;
use App\Models\PemakaianBahan;

class StokController extends Controller
{
    public function index()
    {
        $bahan = BahanBaku::all();

        foreach ($bahan as $b) {
            // total yang pernah dibeli
            $b->total_beli = DetailPembelian::where('bahan_baku_id', $b->id)->sum('jumlah');

            // total yang sudah dipakai produksi
            $b->total_pakai = PemakaianBahan::where('bahan_baku_id', $b->id)->sum('jumlah_dipakai');

            // stok sekarang
            $b->stok = $b->total_beli - $b->total_pakai;
        }

        return view('stok.index', compact('bahan'));
    }
}