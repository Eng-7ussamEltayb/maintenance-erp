<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // 1. استدعاء مكتبة الحذف المرن

class Site extends Model
{
    // 2. تفعيل الخاصية داخل الكلاس
    use HasFactory, SoftDeletes; 

    protected $fillable = [
        'customer_id', 
        'site_name', 
        'manager_phone', // تمت إعادته لضمان حفظ رقم المسؤول
        'google_maps_link', 
        'work_type',
        'contract_start', 
        'contract_end', 
        'routine_visits', 
        'emergency_visits',
        'work_description', 
        'work_start', 
        'work_area_id',
        'expected_end'
    ];

    // علاقة الموقع بالعميل (كل موقع ينتمي لعميل واحد)
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function visits()
    {
        return $this->hasMany(Visit::class);
    }

    public function workArea() {
    return $this->belongsTo(WorkArea::class, 'work_area_id', 'id');
}

public function tasks() {
    return $this->hasMany(Task::class, 'site_id', 'id');
}

}