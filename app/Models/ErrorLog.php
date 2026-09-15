<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// NOTE: original admin-functions.php scraped the plain-text error.log
// file with regex on every dashboard load and re-inserted "new" looking
// lines here — fragile and slow. Laravel's structured logging (see
// config/logging.php `errorlog_compat` channel) makes that scrape
// unnecessary; this table is kept for the admin error-review UI, but
// nothing parses a log file anymore.
class ErrorLog extends Model
{
    protected $table = 'error_logs';

    const UPDATED_AT = null;

    protected $fillable = [
        'error_type', 'error_message', 'file_path', 'line_number',
        'severity', 'solution', 'ai_solution', 'status', 'resolved_by',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}
