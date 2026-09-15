<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// NOTE: plain product reviews table — present in the original schema but
// never read or written by any of the original 24 PHP files. Kept for
// schema parity; no controller currently uses it (see SellerReview for
// the review feature that IS implemented, on item.php).
class Review extends Model
{
    public $timestamps = false;

    protected $fillable = ['product_id', 'user_id', 'rating', 'comment'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
