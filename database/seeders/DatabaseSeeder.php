<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use App\Models\Site;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. إضافة أو تحديث حساب الأدمن (حسام)
        User::updateOrCreate(
            ['email' => 'admin@waleed.com'], // يبحث عن هذا الإيميل أولاً
            [
                'name'     => 'waleed eltayb',
                'password' => Hash::make('12345678'),
                'phone'    => '0543997108',
                'role'     => 'admin',
            ]
        );

        // 3. إضافة أو تحديث شركة شلفا
        $customer = Customer::updateOrCreate(
            ['unified_number' => '7000000000'], // يبحث بالرقم الموحد للعميل
            [
                'name'  => 'شركة شلفا لإدارة المرافق',
                'phone' => '920000000',
            ]
        );

        // 4. إضافة أو تحديث الموقع مع "نوع العمل"
        Site::updateOrCreate(
            [
                'customer_id' => $customer->id, 
                'site_name'   => 'موقع الرياض الرئيسي'
            ], // يبحث عن الموقع التابع لهذا العميل
            [
                'work_type' => 'صيانة أنظمة حريق',
            ]
        );
    }
}