<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenjualan extends Model
{
    protected $table = 'detail_penjualan';

    protected $fillable = [
        'penjualan_id',
        'produk_id',
        'jumlah',
        'harga_satuan',
        'subtotal',
    ];

    // satu detail milik satu penjualan
    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class);
    }

    // satu detail berisi satu produk
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}