<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // الاستدعاء في الأعلى صحيح



class Customer extends Model
{
    // 1. تفعيل الحذف المرن داخل الكلاس
    use HasFactory, SoftDeletes; 

    protected $fillable = [
        'name', 'customer_type', 'unified_number', 'phone', 'email', 'city', 'district', 'street', 'system_type'
    ];

    // 2. ربط العميل بالمواقع التابعة له (علاقة 1 إلى متعدد)
    public function sites()
    {
        return $this->hasMany(Site::class);
    }

    
}

