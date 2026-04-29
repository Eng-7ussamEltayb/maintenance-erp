<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkAreaController;
use App\Http\Controllers\EngineerController;
use App\Http\Controllers\EngineerVisitController;
use App\Http\Controllers\EngineerRequestController;
use App\Http\Controllers\PublicStorageController;
use App\Http\Controllers\LearnBotController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\UpgradeController;
use App\Http\Controllers\ActivationController;
use App\Http\Controllers\ManagerRequestController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

// ==========================================
// 1. المسارات العامة للزوار
// ==========================================

// مسار الصفحة الرئيسية (تحويل لتسجيل الدخول)
Route::get('/storage/{path}', [PublicStorageController::class, 'show'])
    ->where('path', '.*')
    ->name('public.storage');

Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role == 'engineer') {
            return redirect()->route('engineer.dashboard');
        }
        return redirect('/manager/dashboard');
    }
    return redirect('/login');
});

// مسارات تسجيل الدخول (للزوار فقط)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// ==========================================
// مسارات التفعيل (بدون حماية - متاحة للجميع)
// ==========================================
Route::get('/activation', [ActivationController::class, 'show'])->name('activation.show');
Route::post('/activation', [ActivationController::class, 'activate'])->name('activation.activate');
Route::get('/activation/check', [ActivationController::class, 'check'])->name('activation.check');

// ==========================================
// 2. 🛡️ منطقة الحماية الشاملة 🛡️
// (تمنع الزوار + تمنع الدخول من متصفح آخر + فحص التفعيل)
// ==========================================
Route::middleware(['auth', \Illuminate\Session\Middleware\AuthenticateSession::class, 'panel.access', 'check.activation.license'])->group(function () {
    // مسار فحص الرتبة بعد الدخول مباشرة
    Route::get('/home', function () {
        if (Auth::user()->role == 'engineer') {
            return redirect()->route('engineer.dashboard');
        }
        return redirect('/manager/dashboard');
    });

    // ================= إدارة المستخدمين (المهندسين والإدارة) =================
    Route::get('/manager/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/manager/users', [UserController::class, 'store'])->name('users.store');
    Route::delete('/manager/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::patch('/manager/users/{user}/assign-work-area', [UserController::class, 'assignWorkArea'])->name('users.assign_work_area');

    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');

    // ================= إدارة المهام (Tasks) =================
    Route::get('/manager/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/manager/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::get('/manager/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::post('/manager/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::put('/manager/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::patch('/manager/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.status');
    Route::delete('/manager/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    Route::get('/manager/get-sites/{customerId}', [TaskController::class, 'getSites']);
    Route::get('/manager/get-incomplete-visits/{siteId}', [TaskController::class, 'getIncompleteVisits']);
    Route::get('/manager/get-emergency-visits/{siteId}', [TaskController::class, 'getEmergencyVisits']);

    // ================= طلبات المهندسين (Manager Requests) =================
    Route::get('/manager/requests', [ManagerRequestController::class, 'index'])->name('manager.requests.index');
    Route::put('/manager/requests/{engineerRequest}', [ManagerRequestController::class, 'update'])->name('manager.requests.update');


    // مسارات لوحة المهندس
    // ==========================================
    // مسارات المهندس (محمية بتسجيل الدخول)
    // ==========================================

    // مسار اختيار المهندس لموقعه التالي يدوياً
    Route::post('/engineer/task/start-manual/{site_id}', [App\Http\Controllers\EngineerController::class, 'startManualTask'])
        ->name('engineer.tasks.start_manual');
    Route::post('/engineer/sites/{site_id}/activity', [App\Http\Controllers\EngineerController::class, 'storeSiteActivityTask'])
        ->name('engineer.sites.activity.store');
        
    // 1. مسار لوحة تحكم المهندس
    Route::get('/engineer/dashboard', [App\Http\Controllers\EngineerController::class, 'dashboard'])
        ->name('engineer.dashboard');
    Route::post('/engineer/requests', [EngineerRequestController::class, 'store'])
        ->name('engineer.requests.store');
    Route::put('/engineer/requests/{engineerRequest}', [EngineerRequestController::class, 'update'])
        ->name('engineer.requests.update');

    Route::get('/engineer/location/status', [EngineerController::class, 'trackingStatus'])
        ->name('engineer.location.status');
    Route::post('/engineer/location/update', [EngineerController::class, 'updateLocation'])
        ->name('engineer.location.update');

    // 2. مسار تحديث حالة المهمة ورفع الإفادة
    Route::put('/engineer/task/update/{id}', [App\Http\Controllers\EngineerController::class, 'updateTask'])
        ->name('engineer.tasks.update');
    Route::post('/engineer/task/{id}/document', [App\Http\Controllers\EngineerController::class, 'uploadTaskDocumentation'])
        ->name('engineer.tasks.document');
    Route::get('/engineer/task/document/{attachmentId}/view', [App\Http\Controllers\EngineerController::class, 'viewTaskDocumentation'])
        ->name('engineer.tasks.document.view');

    Route::get('/manager/learn-bot', [LearnBotController::class, 'index'])->name('learn.bot');

    Route::get('/manager/email-assistant', function () {
        $settings = \App\Models\Setting::first() ?? new \App\Models\Setting();
        return view('manager.email_assistant', compact('settings'));
    })->name('email.assistant');

    Route::post('/manager/email-assistant/proxy', function (Request $request) {
        $settings = \App\Models\Setting::first();

        if (!$settings || !$settings->email_assistant_enabled) {
            return response()->json([
                'success' => false,
                'message' => 'مساعد الإيميل غير مفعل.'
            ], 422);
        }

        $validated = $request->validate([
            'action' => 'required|string|in:generate_email,send_email',
            'company_name' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:255',
            'context' => 'nullable|string|max:5000',
            'lang' => 'nullable|string|max:20',
            'type' => 'nullable|string|max:40',
            'tone' => 'nullable|string|max:40',
            'recipient_name' => 'nullable|string|max:255',
            'recipient_email' => 'nullable|email|max:255',
            'to' => 'nullable|email|max:255',
            'body' => 'nullable|string|max:10000',
        ]);

        $planLimit = max(1, (int) ($settings->email_assistant_generate_limit ?? 100));
        $planUsed = (int) ($settings->email_assistant_generate_used ?? 0);

        if ($validated['action'] === 'send_email') {
            $to = $validated['to'] ?? $validated['recipient_email'] ?? null;
            $subject = $validated['subject'] ?? '';
            $body = $validated['body'] ?? '';

            if (!$to || !$subject || !$body) {
                return response()->json([
                    'success' => false,
                    'message' => 'بيانات الإرسال غير مكتملة (to/subject/body).'
                ], 422);
            }

            if (
                empty($settings->email_assistant_mail_host)
                || empty($settings->email_assistant_mail_port)
                || empty($settings->email_assistant_mail_username)
                || empty($settings->email_assistant_mail_password)
                || empty($settings->email_assistant_mail_from_address)
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'إعدادات SMTP الخاصة بمساعد الإيميل غير مكتملة في صفحة الإعدادات.'
                ], 422);
            }

            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.transport' => 'smtp',
                'mail.mailers.smtp.host' => $settings->email_assistant_mail_host,
                'mail.mailers.smtp.port' => (int) $settings->email_assistant_mail_port,
                'mail.mailers.smtp.encryption' => $settings->email_assistant_mail_encryption,
                'mail.mailers.smtp.username' => $settings->email_assistant_mail_username,
                'mail.mailers.smtp.password' => $settings->email_assistant_mail_password,
                'mail.from.address' => $settings->email_assistant_mail_from_address,
                'mail.from.name' => $settings->email_assistant_mail_from_name ?: ($settings->company_name ?: 'Maintenance ERP'),
            ]);

            try {
                Mail::raw($body, function ($message) use ($to, $subject, $settings) {
                    $message->to($to)
                        ->subject($subject)
                        ->from(
                            $settings->email_assistant_mail_from_address,
                            $settings->email_assistant_mail_from_name ?: ($settings->company_name ?: 'Maintenance ERP')
                        );
                });

                return response()->json([
                    'success' => true,
                    'message' => 'Email sent successfully',
                    'plan_limit' => $planLimit,
                    'plan_used' => $planUsed,
                    'plan_remaining' => max(0, $planLimit - $planUsed),
                ]);
            } catch (\Throwable $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'فشل إرسال البريد عبر SMTP.',
                    'error' => $e->getMessage(),
                    'plan_limit' => $planLimit,
                    'plan_used' => $planUsed,
                    'plan_remaining' => max(0, $planLimit - $planUsed),
                ], 502);
            }
        }

        if ($planUsed >= $planLimit) {
            return response()->json([
                'success' => false,
                'message' => 'تم استهلاك سعة خطة التوليد بالكامل. يرجى ترقية الخطة أو إعادة الضبط من الإعدادات.',
                'plan_limit' => $planLimit,
                'plan_used' => $planUsed,
                'plan_remaining' => 0,
            ], 422);
        }

        if (empty($settings->n8n_webhook_url)) {
            return response()->json([
                'success' => false,
                'message' => 'رابط N8N غير مُعيَّن .'
            ], 422);
        }

        try {
            $response = Http::timeout(60)
                ->acceptJson()
                ->post($settings->n8n_webhook_url, $validated);

            $status = $response->status();
            $data = $response->json();

            if (!is_array($data)) {
                $data = ['raw' => $response->body()];
            }

            $generatedText = trim((string) (
                $data['generated_text']
                ?? $data['email_body']
                ?? $data['body']
                ?? $data['result']
                ?? $data['text']
                ?? ''
            ));

            if ($response->successful() && $generatedText !== '') {
                $settings->increment('email_assistant_generate_used');
                $settings->refresh();
                $planUsed = (int) ($settings->email_assistant_generate_used ?? ($planUsed + 1));
            }

            $data['plan_limit'] = $planLimit;
            $data['plan_used'] = $planUsed;
            $data['plan_remaining'] = max(0, $planLimit - $planUsed);

            return response()->json($data, $status);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'تعذّر الاتصال بخدمة N8N',
                'error' => $e->getMessage(),
                'plan_limit' => $planLimit,
                'plan_used' => $planUsed,
                'plan_remaining' => max(0, $planLimit - $planUsed),
            ], 502);
        }
    })->name('email.assistant.proxy');

    Route::get('/manager/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/manager/settings', [SettingController::class, 'update'])->name('settings.update');

    // ================= المرفقات =================
    Route::get('/manager/attachments', [AttachmentController::class, 'index'])->name('attachments.index');
    Route::get('/manager/attachments/create', [AttachmentController::class, 'create'])->name('attachments.create');
    Route::post('/manager/attachments', [AttachmentController::class, 'store'])->name('attachments.store');
    Route::get('/manager/attachments/{attachment}', [AttachmentController::class, 'show'])->name('attachments.show');
    Route::get('/manager/attachments/{attachment}/edit', [AttachmentController::class, 'edit'])->name('attachments.edit');
    Route::put('/manager/attachments/{attachment}', [AttachmentController::class, 'update'])->name('attachments.update');
    Route::delete('/manager/attachments/{attachment}', [AttachmentController::class, 'destroy'])->name('attachments.destroy');
    Route::get('/manager/visit-attachments', [AttachmentController::class, 'visitAttachments'])->name('attachments.visits');

    // ================= مناطق العمل =================
    Route::get('/manager/work-areas', [WorkAreaController::class, 'index'])->name('work_areas.index');
    Route::post('/manager/work-areas/assign-sites', [WorkAreaController::class, 'assignSites'])->name('work_areas.assign_sites');
    Route::get('/manager/work-areas/{id}/assign', [WorkAreaController::class, 'assign'])->name('work_areas.assign');
    Route::post('/manager/work-areas/store', [WorkAreaController::class, 'store'])->name('work_areas.store');
    Route::put('/manager/work-areas/{id}', [WorkAreaController::class, 'update'])->name('work_areas.update');
    Route::delete('/manager/work-areas/{id}', [WorkAreaController::class, 'destroy'])->name('work_areas.destroy');

    // ==========================================
    // الداشبورد (تم التعديل لربطه بالمتحكم)
    // ==========================================
    Route::get('/manager/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/manager/engineers-map', [DashboardController::class, 'engineersMap'])->name('engineers.map');
    Route::get('/manager/engineers/locations', [DashboardController::class, 'engineerLocations'])->name('dashboard.engineers.locations');
    Route::post('/manager/engineers-map/locations', [DashboardController::class, 'storeMapLocation'])->name('engineers.map.locations.store');
    Route::delete('/manager/engineers-map/locations/{location}', [DashboardController::class, 'destroyMapLocation'])->name('engineers.map.locations.destroy');

    // صفحة تواصل معنا
    Route::get('/manager/contact', [ContactController::class, 'index'])->name('contact');
    Route::post('/manager/contact/send', [ContactController::class, 'send'])->name('contact.send');

    Route::get('/manager/upgrade', [UpgradeController::class, 'index'])->name('upgrade');
    Route::post('/manager/upgrade/request', [UpgradeController::class, 'requestUpgrade'])->name('upgrade.request');

    // ==========================================
    // مسارات العملاء
    // ==========================================

    // ⚠️ مسار البحث الحي (يجب أن يكون دائماً قبل مسارات المتغيرات {customer})
    Route::get('/manager/customers/autocomplete', [CustomerController::class, 'autocomplete'])->name('customers.autocomplete');
        
    // المسارات الأساسية للعملاء
    Route::get('/manager/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/manager/customers/create', [CustomerController::class, 'create'])->name('customers.create');
    Route::post('/manager/customers', [CustomerController::class, 'store'])->name('customers.store');

    Route::get('/manager/smart-search', [CustomerController::class, 'smartSearch']);
        
    // مسارات تعديل وحذف العميل
    Route::get('/manager/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::put('/manager/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/manager/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
        

    // ==========================================
    // مسارات العقود
    // ==========================================
    Route::get('/contracts', [ContractController::class, 'index'])->name('contracts.index'); 

    // ==========================================
    // مسارات المواقع
    // ==========================================
    Route::get('/manager/sites', [SiteController::class, 'index'])->name('sites.index');
    Route::get('/manager/sites/create', [SiteController::class, 'create'])->name('sites.create');
    Route::post('/manager/sites', [SiteController::class, 'store'])->name('sites.store');
        
    // مسار البحث الحي للمواقع
    Route::get('/sites-autocomplete', [SiteController::class, 'autocomplete'])->name('sites.autocomplete');
        
    // مسارات تعديل وحذف الموقع
    Route::get('/manager/sites/{site}/edit', [SiteController::class, 'edit'])->name('sites.edit');
    Route::put('/manager/sites/{site}', [SiteController::class, 'update'])->name('sites.update');
    Route::delete('/manager/sites/{site}', [SiteController::class, 'destroy'])->name('sites.destroy');

    // ==========================================
    // مسارات الزيارات
    // ==========================================
    Route::get('/visits', [VisitController::class, 'index'])->name('visits.index');
    Route::post('/visits/{id}/toggle', [VisitController::class, 'toggleComplete'])->name('visits.toggle');
    Route::post('/visits/{id}/document', [VisitController::class, 'uploadDocumentation'])->name('visits.document');
    Route::get('/visits/document/{attachmentId}/view', [VisitController::class, 'viewDocumentation'])->name('visits.document.view');

    // ==========================================
    // تسجيل الخروج
    // ==========================================
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

}); // 🟢 نهاية منطقة الحماية الشاملة 🟢
