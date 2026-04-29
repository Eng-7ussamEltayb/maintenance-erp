<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ActivationCode;
use App\Models\ActivationLicense;

class ActivationCodesSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ كود 1: نشط - 30 يوم
        $code1 = ActivationCode::create([
            'code' => 'DEMO2025ABC123',
            'days_valid' => 30,
            'is_used' => true,
            'description' => 'كود تجريبي - نشط حالياً',
        ]);

        ActivationLicense::create([
            'code_id' => $code1->id,
            'activated_at' => now()->subDays(5),
            'expires_at' => now()->addDays(25),
            'is_active' => true,
        ]);

        // ✅ كود 2: نشط - سنة كاملة
        $code2 = ActivationCode::create([
            'code' => 'PREMIUM2025XYZ',
            'days_valid' => 365,
            'is_used' => true,
            'description' => 'اشتراك سنوي - نشط',
        ]);

        ActivationLicense::create([
            'code_id' => $code2->id,
            'activated_at' => now()->subDays(10),
            'expires_at' => now()->addDays(355),
            'is_active' => true,
        ]);

        // ⏳ كود 3: متاح لم يتم استخدامه بعد
        ActivationCode::create([
            'code' => 'TRIAL7DAYS456',
            'days_valid' => 7,
            'is_used' => false,
            'description' => 'فترة تجريبية 7 أيام - لم يتم تفعيله',
        ]);

        // ⏳ كود 4: متاح
        ActivationCode::create([
            'code' => 'ENTERPRISE90DAYS',
            'days_valid' => 90,
            'is_used' => false,
            'description' => 'حزمة الشركات - متاح',
        ]);

        // ✅ كود 5: منتهي الصلاحية
        $code5 = ActivationCode::create([
            'code' => 'OLDCODE2024EXPIRED',
            'days_valid' => 30,
            'is_used' => true,
            'description' => 'كود قديم - منتهي الصلاحية',
        ]);

        ActivationLicense::create([
            'code_id' => $code5->id,
            'activated_at' => now()->subDays(60),
            'expires_at' => now()->subDays(30),
            'is_active' => false,
        ]);

        // ⏳ كود 6: متاح - حزمة وسيطة
        ActivationCode::create([
            'code' => 'STANDARD60DAYS789',
            'days_valid' => 60,
            'is_used' => false,
            'description' => 'الحزمة القياسية - 60 يوم',
        ]);

        // ⏳ كود 7: متاح - للاختبار السريع
        ActivationCode::create([
            'code' => 'QUICK3DAYS',
            'days_valid' => 3,
            'is_used' => false,
            'description' => 'اختبار سريع - 3 أيام فقط',
        ]);

        $this->command->info('✅ تم إضافة 7 أكواد تجريبية بنجاح!');
        $this->command->info('');
        $this->command->info('📌 الأكواد المتاحة للاختبار:');
        $this->command->info('');
        $this->command->info('🟢 أكواد نشطة حالياً:');
        $this->command->info('  • DEMO2025ABC123 - نشط لمدة 25 يوم متبقي');
        $this->command->info('  • PREMIUM2025XYZ - نشط لمدة 355 يوم متبقي');
        $this->command->info('');
        $this->command->info('🟡 أكواد متاحة للاستخدام:');
        $this->command->info('  • TRIAL7DAYS456 - فترة تجريبية 7 أيام');
        $this->command->info('  • ENTERPRISE90DAYS - حزمة الشركات 90 يوم');
        $this->command->info('  • STANDARD60DAYS789 - الحزمة القياسية 60 يوم');
        $this->command->info('  • QUICK3DAYS - اختبار سريع 3 أيام');
        $this->command->info('');
        $this->command->info('🔴 أكواد منتهية الصلاحية:');
        $this->command->info('  • OLDCODE2024EXPIRED - كود قديم - منتهي');
    }
}
