<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MapLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'icon',
        'latitude',
        'longitude',
        'maps_link',
        'created_by',
    ];
}
