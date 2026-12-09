<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemakaianBahan extends Model
{
    protected $table = 'pemakaian_bahan';

    protected $fillable = ['produksi_id', 'bahan_baku_id', 'jumlah_dipakai'];

    // satu pemakaian milik satu produksi
    public function produksi()
    {
        return $this->belongsTo(Produksi::class);
    }

    // satu pemakaian memakai satu bahan baku
    public function bahanBaku()
    {
        return $this->belongsTo(BahanBaku::class);
    }
}