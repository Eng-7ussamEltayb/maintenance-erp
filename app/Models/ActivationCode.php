<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivationCode extends Model
{
    protected $fillable = [
        'code',
        'days_valid',
        'is_used',
        'description',
    ];

    protected $casts = [
        'is_used' => 'boolean',
    ];

    public function license()
    {
        return $this->hasOne(ActivationLicense::class, 'code_id');
    }

    public function activeLicense()
    {
        return $this->hasOne(ActivationLicense::class, 'code_id')
            ->where('is_active', true)
            ->where('expires_at', '>', now());
    }
}
