<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'email',
        'password',
        'phone',
        'bio',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'verification_code',
    ];

    protected function casts(): array
    {
        return [
            'seller_since' => 'date',
            'rating' => 'decimal:1',
            'email_notifications' => 'boolean',
            'chat_notifications' => 'boolean',
            'push_notifications' => 'boolean',
            'email_verified' => 'boolean',
            'verification_expires' => 'datetime',
            'locked_until' => 'datetime',
            'last_login' => 'datetime',
            'is_admin' => 'boolean',
            'password' => 'hashed',
        ];
    }

    // ---- Relationships ----

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class, 'user_id');
    }

    public function ordersAsBuyer(): HasMany
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    public function ordersAsSeller(): HasMany
    {
        return $this->hasMany(Order::class, 'seller_id');
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function sellerReviewsReceived(): HasMany
    {
        return $this->hasMany(SellerReview::class, 'seller_id');
    }

    public function sellerReviewsGiven(): HasMany
    {
        return $this->hasMany(SellerReview::class, 'reviewer_id');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function reportsFiled(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function wishlist(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    // ---- Helpers (replace the free functions from the original config.php) ----

    /**
     * Original: isAdminEmail() in admin-functions.php.
     */
    public function hasAdminEmailDomain(): bool
    {
        return str_contains($this->email, config('thriftshop.admin_email_domain'));
    }

    /**
     * Original: getUserAvatar() in config.php.
     */
    public function avatarUrl(): string
    {
        if (empty($this->avatar) || $this->avatar === 'default-avatar.jpg') {
            return asset('storage/avatars/default-avatar.jpg');
        }

        return asset('storage/avatars/'.$this->avatar);
    }

    public function isCurrentlyLockedOut(): bool
    {
        return $this->locked_until !== null && $this->locked_until->isFuture();
    }
}
