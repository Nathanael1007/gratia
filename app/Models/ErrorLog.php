<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ErrorLog extends Model
{
    protected $fillable = [
        'level',
        'exception_class',
        'message',
        'file',
        'line',
        'url',
        'method',
        'ip_address',
        'user_id',
        'trace',
        'context',
        'reported_at',
    ];

    protected $casts = [
        'line' => 'integer',
        'context' => 'array',
        'reported_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function triggerLog(): HasOne
    {
        return $this->hasOne(DatabaseLog::class, 'record_id', 'id')
            ->where('table_name', 'error_logs');
    }
}
