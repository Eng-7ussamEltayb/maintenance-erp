<?php

namespace App\Http\Controllers;

use App\Models\ActivationLicense;
use App\Models\EngineerTrackingSchedule;
use App\Models\Setting;
use App\Services\StorageQuotaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $defaults = [
            'new_contract_days' => 30,
            'expiring_contract_days' => 30,
            'visit_reminder_days' => 7,
            'mail_enabled' => false,
            'mail_mailer' => 'smtp',
            'mail_host' => '',
            'mail_port' => 587,
            'mail_username' => '',
            'mail_password' => '',
            'mail_encryption' => 'tls',
            'mail_from_address' => '',
            'mail_from_name' => 'Maintenance ERP',
            'email_assistant_mail_port' => 587,
            'email_assistant_mail_encryption' => 'tls',
            'email_assistant_mail_from_name' => 'Maintenance ERP',
            'email_assistant_generate_limit' => 100,
            'email_assistant_generate_used' => 0,
        ];

        $hasLearnBotColumn = Schema::hasColumn('settings', 'learn_bot_enabled');
        if ($hasLearnBotColumn) {
            $defaults['learn_bot_enabled'] = false;
        }

        if (Schema::hasColumn('settings', 'engineer_tracking_enabled')) {
            $defaults['engineer_tracking_enabled'] = false;
        }

        $settings = Setting::firstOrCreate([], $defaults);

        $trackingScheduleStart = '08:00';
        $trackingScheduleEnd = '17:00';
        $trackingFridayOff = true;

        if (Schema::hasTable('engineer_tracking_schedules')) {
            $schedules = EngineerTrackingSchedule::query()
                ->orderBy('day_of_week')
                ->get();

            $workDaySchedule = $schedules->first(function (EngineerTrackingSchedule $row) {
                return (int) $row->day_of_week !== 5 && !empty($row->start_time) && !empty($row->end_time);
            });

            $fridaySchedule = $schedules->first(function (EngineerTrackingSchedule $row) {
                return (int) $row->day_of_week === 5;
            });

            if ($workDaySchedule) {
                $trackingScheduleStart = substr((string) $workDaySchedule->start_time, 0, 5);
                $trackingScheduleEnd = substr((string) $workDaySchedule->end_time, 0, 5);
            }

            if ($fridaySchedule) {
                $trackingFridayOff = !$fridaySchedule->is_enabled;
            }
        }

        $activeLicense = ActivationLicense::query()
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->with('code')
            ->latest('expires_at')
            ->first();

        $remainingDays = 0;
        $remainingHours = 0;
        if ($activeLicense) {
            $remainingHoursTotal = now()->diffInHours($activeLicense->expires_at);
            $remainingDays = intdiv($remainingHoursTotal, 24);
            $remainingHours = $remainingHoursTotal % 24;
        }

        $quotaStats = app(StorageQuotaService::class)->getStats();

        return view('manager.settings', compact(
            'settings',
            'quotaStats',
            'activeLicense',
            'remainingDays',
            'remainingHours',
            'hasLearnBotColumn',
            'trackingScheduleStart',
            'trackingScheduleEnd',
            'trackingFridayOff'
        ));
    }

    public function update(Request $request)
    {
        $section = $request->input('section', 'all');

        $defaults = [
            'new_contract_days' => 30,
            'expiring_contract_days' => 30,
            'visit_reminder_days' => 7,
            'mail_enabled' => false,
            'mail_mailer' => 'smtp',
            'mail_host' => '',
            'mail_port' => 587,
            'mail_username' => '',
            'mail_password' => '',
            'mail_encryption' => 'tls',
            'mail_from_address' => '',
            'mail_from_name' => 'Maintenance ERP',
            'email_assistant_mail_port' => 587,
            'email_assistant_mail_encryption' => 'tls',
            'email_assistant_mail_from_name' => 'Maintenance ERP',
            'email_assistant_generate_limit' => 100,
            'email_assistant_generate_used' => 0,
        ];

        $hasLearnBotColumn = Schema::hasColumn('settings', 'learn_bot_enabled');
        if ($hasLearnBotColumn) {
            $defaults['learn_bot_enabled'] = false;
        }

        $hasTrackingColumn = Schema::hasColumn('settings', 'engineer_tracking_enabled');
        $hasTrackingScheduleTable = Schema::hasTable('engineer_tracking_schedules');
        if ($hasTrackingColumn) {
            $defaults['engineer_tracking_enabled'] = false;
        }

        $settings = Setting::firstOrCreate([], $defaults);

        $payload = [];
        $message = 'تم تحديث الإعدادات بنجاح ✓';

        if ($section === 'system_rules') {
            $validated = $request->validate([
                'new_contract_days' => 'required|integer|min:1|max:3650',
                'expiring_contract_days' => 'required|integer|min:1|max:3650',
                'visit_reminder_days' => 'required|integer|min:1|max:3650',
            ]);

            $payload = [
                'new_contract_days' => $validated['new_contract_days'],
                'expiring_contract_days' => $validated['expiring_contract_days'],
                'visit_reminder_days' => $validated['visit_reminder_days'],
            ];

            $message = 'تم حفظ إعدادات التشغيل الزمنية بنجاح ✓';
        } elseif ($section === 'account_profile') {
            $validated = $request->validate([
                'company_name' => 'required|string|max:255',
            ]);

            $payload = [
                'company_name' => trim((string) $validated['company_name']),
            ];

            $message = 'تم تحديث اسم الشركة بنجاح ✓';
        } elseif ($section === 'mail_settings') {
            $validated = $request->validate([
                'mail_enabled' => 'nullable|boolean',
                'mail_mailer' => 'nullable|string|max:50',
                'mail_host' => 'nullable|string|max:255',
                'mail_port' => 'nullable|integer|min:1|max:65535',
                'mail_username' => 'nullable|string|max:255',
                'mail_password' => 'nullable|string|max:255',
                'mail_encryption' => 'nullable|in:tls,ssl,null,none',
                'mail_from_address' => 'nullable|email|max:255',
                'mail_from_name' => 'nullable|string|max:255',
            ]);

            $payload = [
                'mail_enabled' => $request->boolean('mail_enabled'),
                'mail_mailer' => $validated['mail_mailer'] ?? 'smtp',
                'mail_host' => $validated['mail_host'] ?? null,
                'mail_port' => $validated['mail_port'] ?? 587,
                'mail_username' => $validated['mail_username'] ?? null,
                'mail_password' => $validated['mail_password'] ?? null,
                'mail_encryption' => ($validated['mail_encryption'] ?? 'tls') === 'none' ? null : ($validated['mail_encryption'] ?? 'tls'),
                'mail_from_address' => $validated['mail_from_address'] ?? null,
                'mail_from_name' => $validated['mail_from_name'] ?? 'Maintenance ERP',
            ];

            $message = 'تم حفظ إعدادات البريد بنجاح ✓';
        } elseif ($section === 'tracking_settings') {
            if (!$hasTrackingColumn || !$hasTrackingScheduleTable) {
                $migrationMsg = 'ميزة تتبع المهندسين تحتاج تحديث قاعدة البيانات أولاً. نفّذ: php artisan migrate';

                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $migrationMsg,
                    ], 422);
                }

                return back()->with('error', $migrationMsg);
            }

            $validated = $request->validate([
                'engineer_tracking_enabled' => 'nullable|boolean',
                'tracking_schedule_start' => 'required|date_format:H:i',
                'tracking_schedule_end' => 'required|date_format:H:i',
                'tracking_friday_off' => 'nullable|boolean',
            ]);

            $payload = [
                'engineer_tracking_enabled' => (bool) ($validated['engineer_tracking_enabled'] ?? $request->boolean('engineer_tracking_enabled')),
            ];

            $startTime = ($validated['tracking_schedule_start'] ?? '08:00') . ':00';
            $endTime = ($validated['tracking_schedule_end'] ?? '17:00') . ':00';
            $fridayOff = (bool) ($validated['tracking_friday_off'] ?? $request->boolean('tracking_friday_off'));

            for ($day = 0; $day <= 6; $day++) {
                EngineerTrackingSchedule::query()->updateOrCreate(
                    ['day_of_week' => $day],
                    [
                        'start_time' => $startTime,
                        'end_time' => $endTime,
                        'is_enabled' => $day === 5 ? !$fridayOff : true,
                    ]
                );
            }

            $message = 'تم حفظ إعدادات تتبع المهندسين بنجاح ✓';
        } elseif ($section === 'feature_privileges') {
            if (!$hasLearnBotColumn) {
                $migrationMsg = 'قسم تفعيل الامتيازات يحتاج تحديث قاعدة البيانات أولاً. نفّذ: php artisan migrate';

                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $migrationMsg,
                    ], 422);
                }

                return back()->with('error', $migrationMsg);
            }

            $validated = $request->validate([
                'learn_bot_enabled' => 'nullable|boolean',
            ]);

            $payload = [
                'learn_bot_enabled' => (bool) ($validated['learn_bot_enabled'] ?? $request->boolean('learn_bot_enabled')),
            ];

            $message = 'تم حفظ إعدادات الامتيازات بنجاح ✓';
        } elseif ($section === 'email_assistant') {
            $validated = $request->validate([
                'company_name' => 'nullable|string|max:255',
                'email_assistant_enabled' => 'nullable|boolean',
                'email_assistant_mail_host' => 'nullable|string|max:255',
                'email_assistant_mail_port' => 'nullable|integer|min:1|max:65535',
                'email_assistant_mail_username' => 'nullable|string|max:255',
                'email_assistant_mail_password' => 'nullable|string|max:255',
                'email_assistant_mail_encryption' => 'nullable|in:tls,ssl,null,none',
                'email_assistant_mail_from_address' => 'nullable|email|max:255',
                'email_assistant_mail_from_name' => 'nullable|string|max:255',
                'email_assistant_generate_limit' => 'nullable|integer|min:1|max:100000',
            ]);

            $payload = [
                'company_name' => $validated['company_name'] ?? null,
                'email_assistant_enabled' => $request->boolean('email_assistant_enabled'),
                'n8n_webhook_url' => $request->filled('n8n_webhook_url')
                    ? $request->input('n8n_webhook_url')
                    : $settings->n8n_webhook_url,
                'email_assistant_mail_host' => $validated['email_assistant_mail_host'] ?? null,
                'email_assistant_mail_port' => $validated['email_assistant_mail_port'] ?? 587,
                'email_assistant_mail_username' => $validated['email_assistant_mail_username'] ?? null,
                'email_assistant_mail_password' => $validated['email_assistant_mail_password'] ?? null,
                'email_assistant_mail_encryption' => ($validated['email_assistant_mail_encryption'] ?? 'tls') === 'none'
                    ? null
                    : ($validated['email_assistant_mail_encryption'] ?? 'tls'),
                'email_assistant_mail_from_address' => $validated['email_assistant_mail_from_address'] ?? null,
                'email_assistant_mail_from_name' => $validated['email_assistant_mail_from_name'] ?? 'Maintenance ERP',
                'email_assistant_generate_limit' => $validated['email_assistant_generate_limit'] ?? ($settings->email_assistant_generate_limit ?? 100),
                'email_assistant_generate_used' => $settings->email_assistant_generate_used ?? 0,
            ];

            $message = 'تم حفظ إعدادات مساعد الإيميل بنجاح ✓';
            $settings->update($payload);
        } elseif ($section === 'images_settings') {
            $hasBackgroundColumns = Schema::hasColumns('settings', ['background_image', 'background_path']);

            $request->validate([
                'logo_file' => 'nullable|image|mimes:jpeg,png,gif,webp|max:2048',
                'background_file' => 'nullable|image|mimes:jpeg,png,gif,webp|max:4096',
                'delete_background' => 'nullable|boolean',
            ]);

            $payload = [];
            $message = 'تم حفظ إعدادات الصور بنجاح ✓';

            if ($request->hasFile('logo_file')) {
                $file = $request->file('logo_file');

                $oldLogoPath = $settings->resolved_logo_path;
                if ($oldLogoPath && Storage::disk('public')->exists($oldLogoPath)) {
                    Storage::disk('public')->delete($oldLogoPath);
                }

                $filename = 'logo-' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('logos', $filename, 'public');

                $payload['logo_image'] = $filename;
                $payload['logo_path'] = $path;
            }

            $backgroundActionRequested = $request->boolean('delete_background') || $request->hasFile('background_file');
            if ($backgroundActionRequested && !$hasBackgroundColumns) {
                if (!empty($payload)) {
                    $settings->update($payload);
                }

                $migrationMsg = 'تم حفظ الشعار، لكن ميزة خلفية تسجيل الدخول تحتاج تحديث قاعدة البيانات. نفّذ: php artisan migrate';

                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => $migrationMsg,
                    ]);
                }

                return back()->with('success', $migrationMsg);
            }

            if ($request->boolean('delete_background') && $hasBackgroundColumns) {
                $oldBackgroundPath = $settings->resolved_background_path;
                if ($oldBackgroundPath && Storage::disk('public')->exists($oldBackgroundPath)) {
                    Storage::disk('public')->delete($oldBackgroundPath);
                }

                $payload['background_image'] = null;
                $payload['background_path'] = null;
                $message = 'تم حذف صورة الخلفية بنجاح ✓';
            }

            if ($request->hasFile('background_file') && $hasBackgroundColumns) {
                $file = $request->file('background_file');

                $oldBackgroundPath = $settings->resolved_background_path;
                if ($oldBackgroundPath && Storage::disk('public')->exists($oldBackgroundPath)) {
                    Storage::disk('public')->delete($oldBackgroundPath);
                }

                $filename = 'background-' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('backgrounds', $filename, 'public');

                $payload['background_image'] = $filename;
                $payload['background_path'] = $path;
                $message = 'تم تحديث صورة الخلفية بنجاح ✓';
            }

            if (!empty($payload)) {
                $settings->update($payload);
            }
        } else {
            $validated = $request->validate([
                'new_contract_days' => 'required|integer|min:1|max:3650',
                'expiring_contract_days' => 'required|integer|min:1|max:3650',
                'visit_reminder_days' => 'required|integer|min:1|max:3650',
                'mail_enabled' => 'nullable|boolean',
                'mail_mailer' => 'nullable|string|max:50',
                'mail_host' => 'nullable|string|max:255',
                'mail_port' => 'nullable|integer|min:1|max:65535',
                'mail_username' => 'nullable|string|max:255',
                'mail_password' => 'nullable|string|max:255',
                'mail_encryption' => 'nullable|in:tls,ssl,null,none',
                'mail_from_address' => 'nullable|email|max:255',
                'mail_from_name' => 'nullable|string|max:255',
            ]);

            $payload = [
                'new_contract_days' => $validated['new_contract_days'],
                'expiring_contract_days' => $validated['expiring_contract_days'],
                'visit_reminder_days' => $validated['visit_reminder_days'],
                'mail_enabled' => $request->boolean('mail_enabled'),
                'mail_mailer' => $validated['mail_mailer'] ?? 'smtp',
                'mail_host' => $validated['mail_host'] ?? null,
                'mail_port' => $validated['mail_port'] ?? 587,
                'mail_username' => $validated['mail_username'] ?? null,
                'mail_password' => $validated['mail_password'] ?? null,
                'mail_encryption' => ($validated['mail_encryption'] ?? 'tls') === 'none' ? null : ($validated['mail_encryption'] ?? 'tls'),
                'mail_from_address' => $validated['mail_from_address'] ?? null,
                'mail_from_name' => $validated['mail_from_name'] ?? 'Maintenance ERP',
            ];
        }

        $settings->update($payload);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
