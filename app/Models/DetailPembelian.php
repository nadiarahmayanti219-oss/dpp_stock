<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPembelian extends Model
{
    protected $table = 'detail_pembelian';

    protected $fillable = [
        'pembelian_bahan_id',
        'bahan_baku_id',
        'jumlah',
        'harga_satuan',
        'subtotal',
    ];

    public function pembelianBahan()
    {
        return $this->belongsTo(PembelianBahan::class);
    }

    public function bahanBaku()
    {
        return $this->belongsTo(BahanBaku::class);
    }
}