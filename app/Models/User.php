<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
protected $fillable = [
    'name',
    'email',
    'password',
    'phone',         // 👈 أضف هذا السطر
    'role',          // 👈 أضف هذا السطر
    'work_area_id',  // 👈 أضف هذا السطر
    'last_latitude',
    'last_longitude',
    'last_location_at',
    'last_location_status',
    'location_onboarding_completed_at',
];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_location_at' => 'datetime',
            'location_onboarding_completed_at' => 'datetime',
        ];
    }

public function workArea()
{
    // العلاقة: المستخدم ينتمي لمنطقة عمل واحدة
    
    return $this->belongsTo(WorkArea::class, 'work_area_id');
}

public function workAreas()
{
    return $this->belongsToMany(WorkArea::class, 'user_work_areas', 'user_id', 'work_area_id')
        ->withTimestamps();
}








public function tasks()
{
    return $this->hasMany(\App\Models\Task::class, 'engineer_id');
}
}