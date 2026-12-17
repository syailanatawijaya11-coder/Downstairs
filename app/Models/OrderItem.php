<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'seller_id',
        'product_name',
        'price',
        'quantity',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    // RELASI KE PESANAN
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // RELASI KE PRODUK
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // RELASI KE RESELLER
    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    // RELASI KE KOMISI
    public function commission(): HasOne
    {
        return $this->hasOne(Commission::class);
    }
}