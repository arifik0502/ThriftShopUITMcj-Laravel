<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'title', 'description', 'price',
        'image', 'stock', 'is_featured', 'is_trending', 'is_on_sale',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'rating' => 'decimal:1',
            'is_featured' => 'boolean',
            'is_trending' => 'boolean',
            'is_on_sale' => 'boolean',
        ];
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function sellerReviews(): HasMany
    {
        return $this->hasMany(SellerReview::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Original: getProductImage() in config.php.
     */
    public function imageUrl(): string
    {
        if (empty($this->image)) {
            return asset('storage/products/default-product.jpg');
        }

        return asset('storage/products/'.$this->image);
    }

    public function formattedPrice(): string
    {
        return 'RM '.number_format((float) $this->price, 2);
    }
}
