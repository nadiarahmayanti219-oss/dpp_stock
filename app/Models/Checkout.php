<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Checkout extends Model
{
    protected $table = 'checkout';

    protected $fillable = ['user_id', 'nama_pelanggan', 'total_harga', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detailCheckout()
    {
        return $this->hasMany(DetailCheckout::class);
    }
}