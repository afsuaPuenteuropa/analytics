<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExceptionLog extends Model
{
    /**
     * Exception logs are append-only, we only keep created_at.
     */
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'type',
        'message',
        'file',
        'line',
        'code',
        'trace',
        'url',
        'method',
        'ip_address',
        'user_agent',
        'context',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'context' => 'array',
            'created_at' => 'datetime',
            'line' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
