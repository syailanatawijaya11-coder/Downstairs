<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'seller_product_id',
        'quantity',
    ];

    // Relasi ke pelanggan
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke produk katalog
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Relasi ke penawaran produk reseller
    public function sellerProduct(): BelongsTo
    {
        return $this->belongsTo(SellerProduct::class);
    }
}
