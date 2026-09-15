<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    const TYPES = ['scam', 'fraud', 'bug', 'product', 'user', 'order', 'other'];

    protected $fillable = [
        'reporter_id', 'report_type', 'reported_item_id', 'reason',
        'description', 'status', 'admin_notes', 'handled_by',
    ];

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
