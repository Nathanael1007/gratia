<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DatabaseLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'table_name',
        'action',
        'level',
        'record_id',
        'old_data',
        'new_data',
        'message',
        'logged_at',
    ];

    protected $casts = [
        'record_id' => 'integer',
        'old_data' => 'array',
        'new_data' => 'array',
        'logged_at' => 'datetime',
    ];
}
