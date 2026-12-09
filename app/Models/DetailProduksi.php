<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailProduksi extends Model
{
    protected $table = 'detail_produksi';

    protected $fillable = ['produksi_id', 'produk_id', 'jumlah_hasil'];

    public function produksi()
    {
        return $this->belongsTo(Produksi::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}