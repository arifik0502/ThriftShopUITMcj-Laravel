<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'product_id', 'seller_id', 'quantity',
        'total_amount', 'status', 'payment_method', 'shipping_address',
    ];

    protected function casts(): array
    {
        return ['total_amount' => 'decimal:2'];
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Original: getOrderTimeline() free function in track.php. Statuses
     * there ('pending','paid','shipped','delivered','rated') were never
     * actually written anywhere else in the app (the orders table only
     * ever used pending/completed/cancelled) — reproduced here against
     * the real `status` enum instead so the timeline reflects what the
     * app can actually set.
     */
    public function timeline(): array
    {
        $steps = [
            ['title' => 'Order Placed', 'completed' => true, 'date' => $this->created_at],
            ['title' => 'Payment Confirmed', 'completed' => $this->status !== 'pending', 'date' => $this->status !== 'pending' ? $this->updated_at : null],
            ['title' => 'Order Completed', 'completed' => $this->status === 'completed', 'date' => $this->status === 'completed' ? $this->updated_at : null],
        ];

        if ($this->status === 'cancelled') {
            $steps[] = ['title' => 'Order Cancelled', 'completed' => true, 'date' => $this->updated_at];
        }

        return $steps;
    }
}
