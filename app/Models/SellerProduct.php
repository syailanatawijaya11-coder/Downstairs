<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SellerProduct extends Model
{
    protected $fillable = [
        'seller_id',
        'product_id',
        'selling_price',
        'discount_percent',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'selling_price' => 'decimal:2',
            'discount_percent' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    // Relasi ke akun reseller
    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    // Relasi ke produk
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Menghitung harga setelah diskon
    public function getFinalPriceAttribute(): float
    {
        $price = (float) $this->selling_price;
        $discount = (float) ($this->discount_percent ?? 0);

        return round($price - ($price * $discount / 100), 2);
    }

    // Komisi Downstairs 10%
    public function getDownstairsCommissionAttribute(): float
    {
        return round($this->final_price * 0.10, 2);
    }

    // Pendapatan reseller 90%
    public function getSellerRevenueAttribute(): float
    {
        return round($this->final_price - $this->downstairs_commission, 2);
    }
}
