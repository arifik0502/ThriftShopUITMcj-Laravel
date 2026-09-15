<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'ticket_type', 'from_location', 'to_location',
        'onward_date', 'return_date', 'passengers', 'price',
        'status', 'booking_reference',
    ];

    protected function casts(): array
    {
        return [
            'onward_date' => 'date',
            'return_date' => 'date',
            'price' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
