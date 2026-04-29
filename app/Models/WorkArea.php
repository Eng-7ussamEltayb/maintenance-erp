<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;



class WorkArea extends Model
{
    use HasFactory;

    // (قد يكون لديك أكواد أخرى هنا مثل fillable، اتركها كما هي)

    // ===> أضف هذا الكود هنا <===
    protected $fillable = ['name', 'description'];
    public function sites() {
    return $this->hasMany(Site::class, 'work_area_id', 'id');
}

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_work_areas', 'work_area_id', 'user_id')
            ->withTimestamps();
    }

    
}