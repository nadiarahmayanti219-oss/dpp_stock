<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembelianBahan extends Model
{
    protected $table = 'pembelian_bahan';

    protected $fillable = [
        'user_id',
        'tanggal_pembelian',
        'nama_supplier',
        'total_harga',
        'catatan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detailPembelian()
    {
        return $this->hasMany(DetailPembelian::class);
    }
}