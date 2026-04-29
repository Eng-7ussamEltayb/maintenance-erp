<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StorageQuota extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'total_bytes',
        'is_active',
    ];

    protected $casts = [
        'total_bytes' => 'integer',
        'is_active' => 'boolean',
    ];
}
