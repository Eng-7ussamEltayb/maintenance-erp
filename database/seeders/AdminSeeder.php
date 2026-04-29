<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // استخدام updateOrCreate لكي لا يتكرر الحساب إذا كان موجوداً
        User::updateOrCreate(
            ['email' => 'admin@shirayan.com'], // النظام سيبحث عن هذا الإيميل
            [
                'name' => 'المدير العام',
                'phone' => '0545155289', // رقمك كما في التصميم
                'password' => Hash::make('12345678'), // تشفير إجباري لكي يعمل تسجيل الدخول
                'role' => 'admin', // الصلاحية كمدير
            ]
        );
    }
}