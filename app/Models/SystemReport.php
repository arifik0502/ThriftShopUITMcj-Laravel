<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemReport extends Model
{
    public $timestamps = false;

    protected $fillable = ['report_name', 'report_type', 'date_from', 'date_to', 'report_data', 'generated_by'];

    protected function casts(): array
    {
        return [
            'date_from' => 'date',
            'date_to' => 'date',
            'report_data' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function generator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
