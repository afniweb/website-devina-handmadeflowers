<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'size',
        'size_price_delta',
        'ribbon_color',
        'greeting_card_note',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getUnitPriceAttribute(): int
    {
        $base = $this->product ? (int) $this->product->price : 0;
        return $base + (int) $this->size_price_delta;
    }

    public function getSubtotalAttribute(): int
    {
        return $this->unit_price * (int) $this->quantity;
    }
}
