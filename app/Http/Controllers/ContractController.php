<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Site;
use App\Models\Setting; // <-- تمت إضافة هذا السطر لجلب الإعدادات
use Carbon\Carbon;

class ContractController extends Controller
{
    public function index()
    {
        // 1. جلب العقود من قاعدة البيانات
        $contracts = Site::with([
                'customer',
                'visits' => function ($query) {
                    $query->orderBy('scheduled_date');
                }
            ])
            ->where('work_type', 'maintenance')
            ->whereNotNull('contract_start')
            ->whereNotNull('contract_end')
            ->latest()
            ->get();

        $now = Carbon::now();

        // 2. جلب معادلات الزمن من الإعدادات (السر هنا 🌟)
        // إذا لم يقم المستخدم بحفظ إعدادات بعد، سيعتبر النظام القيمة الافتراضية 30 يوماً
        $settings = Setting::first();
        $newDays = $settings ? $settings->new_contract_days : 30;
        $expiringDays = $settings ? $settings->expiring_contract_days : 30;

        // 3. مصفوفة لحفظ أعداد كل حالة لعرضها في البطاقات العلوية
        $counts = [
            'new' => 0,
            'active' => 0,
            'expiring' => 0,
            'expired' => 0,
        ];

        // 4. المرور على العقود وتصنيفها بناءً على المعادلات الديناميكية
        foreach ($contracts as $contract) {
            $start = Carbon::parse($contract->contract_start);
            $end = Carbon::parse($contract->contract_end);

            $routineLimit = (int) ($contract->routine_visits ?? 0);
            $contractVisits = $contract->visits
                ->where('visit_number', '<=', $routineLimit)
                ->sortBy('scheduled_date')
                ->values();

            // نسخة عرض مفلترة لتجنب إظهار زيارات زائدة قديمة
            $contract->display_visits = $contractVisits;

            $contract->visits_preview = $contractVisits->map(function ($visit) {
                return [
                    'visit_number' => $visit->visit_number,
                    'scheduled_date' => $visit->scheduled_date,
                    'status' => $visit->status ?? ($visit->is_completed ? 'completed' : 'pending'),
                    'is_completed' => (bool) $visit->is_completed,
                ];
            })->values();

            // الحالة الأولى: منتهي
            if ($end->isPast()) {
                $contract->status_label = 'منتهي';
                $contract->status_color = '#fee2e2'; 
                $contract->text_color = '#ef4444'; 
                $contract->border_color = '#fca5a5';
                $counts['expired']++;
            }
            // الحالة الثانية: على وشك الانتهاء (تستخدم المتغير القادم من الإعدادات)
            elseif ($end->isFuture() && $now->diffInDays($end) <= $expiringDays) {
                $contract->status_label = 'على وشك الانتهاء';
                $contract->status_color = '#fef9c3'; 
                $contract->text_color = '#eab308'; 
                $contract->border_color = '#fde047';
                $counts['expiring']++;
            }
            // الحالة الثالثة: عقد جديد (تستخدم المتغير القادم من الإعدادات)
            elseif ($start->isPast() && $start->diffInDays($now) <= $newDays) {
                $contract->status_label = 'عقد جديد';
                $contract->status_color = '#d1fae5'; 
                $contract->text_color = '#10b981'; 
                $contract->border_color = '#6ee7b7';
                $counts['new']++;
            }
            // الحالة الرابعة: ساري (الوضع الطبيعي)
            else {
                $contract->status_label = 'ساري';
                $contract->status_color = '#e0f2fe';
                $contract->text_color = '#0284c7';
                $contract->border_color = '#7dd3fc';
                $counts['active']++;
            }
        }

        // 5. إرسال البيانات إلى واجهة المستخدم
        return view('manager.contracts', compact('contracts', 'counts'));
    }
}