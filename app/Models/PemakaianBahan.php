<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemakaianBahan extends Model
{
    protected $table = 'pemakaian_bahan';

    protected $fillable = ['produksi_id', 'bahan_baku_id', 'jumlah_dipakai'];

    public function bahanBaku()
    {
        return $this->belongsTo(BahanBaku::class);
    }
}