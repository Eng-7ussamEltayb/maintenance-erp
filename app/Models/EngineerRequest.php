<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EngineerRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'engineer_id',
        'request_scope',
        'customer_id',
        'site_id',
        'title',
        'description',
        'image_path',
        'status',
        'admin_response',
    ];

    public function engineer()
    {
        return $this->belongsTo(User::class, 'engineer_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function site()
    {
        return $this->belongsTo(Site::class, 'site_id');
    }
}

