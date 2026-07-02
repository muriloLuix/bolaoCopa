<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuthLoginEvent extends Model
{
    public $timestamps = false;

    protected $table = 'auth_login_events';

    protected $fillable = [
        'user_id',
        'email_attempted',
        'ip_address',
        'country_code',
        'user_agent_hash',
        'success',
        'failure_reason',
        'suspicious',
        'suspicious_reason',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'success' => 'boolean',
            'suspicious' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
