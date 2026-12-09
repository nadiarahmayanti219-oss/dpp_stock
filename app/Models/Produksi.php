<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produksi extends Model
{
    protected $table = 'produksi';

    protected $fillable = ['produk_id', 'jumlah', 'tanggal_produksi'];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function detailProduksi()
    {
        return $this->hasMany(DetailProduksi::class);
    }

    public function pemakaianBahan()
    {
        return $this->hasMany(PemakaianBahan::class);
    }
}