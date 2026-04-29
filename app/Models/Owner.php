<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Owner extends Model
{
    protected $table = 'owner';

    protected $fillable = [
        'name',
        'phone',
        'whatsapp',
        'email',
        'address',
        'working_hours',
        'website',
        'facebook',
        'twitter',
        'instagram',
        'linkedin',
        'upgrade_price',
        'upgrade_features',
        'upgrade_plans_json',
        'upgrade_request_count',
        'last_upgrade_request_json',
        'upgrade_requests_log',
    ];
}
