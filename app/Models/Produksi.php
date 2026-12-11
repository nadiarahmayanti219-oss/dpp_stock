<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produksi extends Model
{
    protected $table = 'produksi';

    protected $fillable = ['user_id', 'tanggal_produksi', 'catatan'];

    public function detailProduksi()
    {
        return $this->hasMany(DetailProduksi::class);
    }

    public function pemakaianBahan()
    {
        return $this->hasMany(PemakaianBahan::class);
    }
}