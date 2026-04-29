<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivationLicense extends Model
{
    protected $fillable = [
        'code_id',
        'activated_at',
        'expires_at',
        'is_active',
    ];

    protected $casts = [
        'activated_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function code()
    {
        return $this->belongsTo(ActivationCode::class, 'code_id');
    }

    public function isExpired()
    {
        return now()->greaterThan($this->expires_at);
    }

    public function daysRemaining()
    {
        if ($this->isExpired()) {
            return 0;
        }
        return now()->diffInDays($this->expires_at);
    }
}
