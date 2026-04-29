<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Owner;

class OwnerSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'الباقة الأساسية',
                'price' => '299 ريال / شهر',
                'strength' => 60,
                'tag' => 'الأكثر طلباً',
                'highlight' => true,
                'features' => [
                    'دومين خاص باسم الشركة مجاناً.',
                    'إيميلات احترافية للشركة.',
                    'شهادة حماية SSL مجانية.',
                    'تكامل مع أجهزة الحضور والانصراف.',
                    'إدارة العملاء والمواقع والعقود والزيارات.',
                    'إدارة المهام للمهندسين مع تتبع الحالة.',
                    'منصة خاصة للمهندس لإدارة مهامه وزياراته.',
                    'إدارة المرفقات الأساسية.',
                    'دعم فني مميز.',
                ],
            ],
            [
                'name' => 'الباقة المتقدمة',
                'price' => '499 ريال / شهر',
                'strength' => 95,
                'tag' => 'الأكثر تطوراً',
                'highlight' => false,
                'features' => [
                    'كل مزايا الباقة الأساسية.',
                    'متابعة دفعات العميل وربطها مع المالية.',
                    'منصة خاصة للعميل لمتابعة العقود والدفعات والفواتير.',
                    'تكاملات متقدمة مع الأنظمة المالية.',
                    'تقارير تشغيل وKPI أوسع وتحليلات متقدمة.',
                    'أتمتة متقدمة للعمليات وتحليلات تنبؤية.',
                    'دعم فني أولوية عالية.',
                ],
            ],
        ];

        $features = implode(PHP_EOL, [
            'المحفظة المالية للعميل: مستحقات، دفعات، فواتير، ربط الزيارات الإضافية/الطوارئ بفواتير مستقلة.',
            'الاستيراد والتصدير Excel/CSV: تعبئة العملاء والمواقع والزيارات دفعة واحدة.',
            'بوابة عميل خارجية: العميل يرى زياراته، المرفقات، حالة العقود، والفواتير.',
            'قنوات إشعارات متعددة: WhatsApp + Telegram + SMS + Email (بدل الاعتماد على البريد فقط).',
            'بوت محادثة ذكي للصيانة: يجيب من بيانات النظام (عقود، زيارات، مهام، مرفقات) وليس مجرد نص ثابت.',
            'نظام مرفقات احترافي: نسخ احتياطي تلقائي (Cloud), Versioning, صلاحيات مشاهدة دقيقة.',
            'SLA وتصعيد تلقائي: إذا تأخرت مهمة/زيارة يتم تصعيدها تلقائيًا للمدير مع تنبيه.',
            'تطبيق ميداني أقوى للمهندس: Check-in GPS، توثيق صور قبل/بعد، توقيع العميل، عمل أوفلاين.',
            'إدارة قطع الغيار والمخزون: ربط كل مهمة بالمواد المستهلكة والتكلفة.',
            'لوحة ذكاء أعمال متقدمة: KPI تنفيذ المهندسين، ربحية العقود، عبء العمل، وتوقع التأخير.',
            'صلاحيات وتدقيق (Audit Trail): تتبع من غيّر ماذا ومتى + صلاحيات دقيقة أكثر من Admin/Engineer.',
            'اختبارات وأتمتة تشغيل: رفع الاعتمادية (اختبارات فعلية + Jobs/Scheduler للمهام الثقيلة).',
        ]);

        $owner = Owner::query()->first();

        if (!$owner) {
            Owner::create([
                'name'             => 'شركة عبور للصيانة',
                'phone'            => '+966 5XX XXX XXX',
                'whatsapp'         => '+966 5XX XXX XXX',
                'email'            => 'support@obour.com',
                'address'          => 'المملكة العربية السعودية، الرياض',
                'working_hours'    => 'من الأحد إلى الخميس | 8:00 صباحاً - 5:00 مساءً',
                'website'          => null,
                'facebook'         => null,
                'twitter'          => null,
                'instagram'        => null,
                'linkedin'         => null,
                'upgrade_price'    => '299 ريال / شهر',
                'upgrade_features' => $features,
                'upgrade_plans_json' => json_encode($plans, JSON_UNESCAPED_UNICODE),
            ]);

            return;
        }

        if (empty($owner->upgrade_price) || empty($owner->upgrade_features)) {
            $owner->update([
                'upgrade_price' => $owner->upgrade_price ?: '299 ريال / شهر',
                'upgrade_features' => $owner->upgrade_features ?: $features,
            ]);
        }

        if (empty($owner->upgrade_plans_json)) {
            $owner->update([
                'upgrade_plans_json' => json_encode($plans, JSON_UNESCAPED_UNICODE),
            ]);
        }
    }
}
