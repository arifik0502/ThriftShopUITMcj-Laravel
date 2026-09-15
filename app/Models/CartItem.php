<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    // Original schema names the table `cart` (singular); kept as-is
    // rather than renaming to the Laravel-conventional `carts` so the
    // migration matches the source database 1:1.
    protected $table = 'cart';

    public $timestamps = false;

    protected $fillable = ['user_id', 'product_id', 'quantity'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function subtotal(): float
    {
        return (float) $this->quantity * (float) $this->product->price;
    }
}
