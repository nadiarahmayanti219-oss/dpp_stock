<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailCheckout extends Model
{
    protected $table = 'detail_checkout';

    protected $fillable = [
        'checkout_id',
        'produk_id',
        'jumlah',
        'harga_satuan',
        'subtotal',
    ];

    public function checkout()
    {
        return $this->belongsTo(Checkout::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}