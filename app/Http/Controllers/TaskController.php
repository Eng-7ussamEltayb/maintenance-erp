<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;
use App\Models\Customer;
use App\Models\Site;
use App\Models\Visit;
use App\Models\Setting;
use Illuminate\Validation\Rule;
use App\Mail\TaskAssignedNotification;
use App\Mail\TaskLifecycleNotification;
use Illuminate\Mail\MailManager;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class TaskController extends Controller
{
    public function index()
    {
        // جلب المهام مع تحميل بيانات العميل والمهندس والموقع فوراً
        $tasks = Task::with(['customer', 'engineer', 'site.customer', 'attachments'])
            ->latest()
            ->get();

        $activeTasks = $tasks->where('status', 'progress')->values();
        $archivedDoneTasks = $tasks->where('status', 'done')->values();
        $archivedStoppedTasks = $tasks->whereIn('status', ['pending', 'canceled'])->values();

        return view('manager.tasks', compact('tasks', 'activeTasks', 'archivedDoneTasks', 'archivedStoppedTasks'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $engineers = User::where('role', 'engineer')->orderBy('name')->get();

        return view('manager.tasks_create', compact('customers', 'engineers'));
    }

    public function edit(Task $task)
    {
        $customers = Customer::orderBy('name')->get();
        $engineers = User::where('role', 'engineer')->orderBy('name')->get();

        return view('manager.tasks_create', compact('customers', 'engineers', 'task'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'task_scope'    => 'required|in:customer,general',
            'task_type'     => 'required|in:visit,emergency,extra_visit,general',
            'engineer_ids'  => 'required|array|min:1',
            'engineer_ids.*'=> 'exists:users,id',
            'description'   => 'required|string|max:3000',
            'priority_level'=> 'nullable|in:low,medium,high,urgent',
            'requires_documentation' => 'nullable|boolean',
        ]);

        $scope      = $request->input('task_scope');
        $type       = $request->input('task_type');
        $engineerIds = array_map('intval', $request->input('engineer_ids', []));
        $primaryEngineerId = $engineerIds[0] ?? null;

        $payload = [
            'task_scope'   => $scope,
            'task_type'    => $type,
            'priority_level' => $request->input('priority_level', 'medium'),
            'engineer_id'  => $primaryEngineerId,
            'engineer_ids' => json_encode($engineerIds),
            'description'  => $request->input('description'),
            'requires_documentation' => $request->boolean('requires_documentation', true),
            'status'       => 'progress',
            'execution_stage' => 'assigned',
        ];

        // مهمة لعميل
        if ($scope === 'customer') {
            if ($type === 'visit') {
                $request->validate([
                    'customer_id' => 'required|exists:customers,id',
                    'site_id'     => 'required|exists:sites,id',
                ]);
                $payload['customer_id'] = $request->input('customer_id');
                $payload['site_id']     = $request->input('site_id');
                $payload['visit_id' ]   = $request->input('visit_id') ?: null;

            } elseif ($type === 'extra_visit') {
                $request->validate(['customer_id' => 'required|exists:customers,id']);
                $payload['customer_id'] = $request->input('customer_id');

            } elseif ($type === 'emergency') {
                $request->validate([
                    'customer_id' => 'required|exists:customers,id',
                    'site_id' => 'required|exists:sites,id',
                    'emergency_visit_kind' => ['required', Rule::in(['contract', 'independent'])],
                    'emergency_visit_number' => 'nullable|integer|min:1',
                ]);

                $customerId = (int) $request->input('customer_id');
                $siteId = (int) $request->input('site_id');
                $kind = (string) $request->input('emergency_visit_kind');
                $number = (int) ($request->input('emergency_visit_number') ?: 0);

                $site = Site::where('id', $siteId)
                    ->where('customer_id', $customerId)
                    ->first();

                if (!$site) {
                    return back()
                        ->withErrors(['site_id' => 'الموقع المختار غير مرتبط بالعميل المحدد.'])
                        ->withInput();
                }

                $contractLimit = (int) ($site->emergency_visits ?? 0);

                if ($kind === 'contract') {
                    if ($number < 1 || $number > max(0, $contractLimit)) {
                        return back()
                            ->withErrors(['emergency_visit_number' => 'رقم زيارة الطوارئ غير صالح ضمن الحد التعاقدي.'])
                            ->withInput();
                    }

                    $alreadyUsed = Task::where('customer_id', $customerId)
                        ->where('site_id', $siteId)
                        ->where('task_type', 'emergency')
                        ->where('emergency_visit_kind', 'contract')
                        ->where('emergency_visit_number', $number)
                        ->whereIn('status', ['progress', 'pending', 'done'])
                        ->exists();

                    if ($alreadyUsed) {
                        return back()
                            ->withErrors(['emergency_visit_number' => 'هذه الزيارة مستخدمة بالفعل أو مكتملة. اختر زيارة أخرى.'])
                            ->withInput();
                    }
                }

                if ($kind === 'independent' && $number < 1) {
                    $number = (int) Task::where('customer_id', $customerId)
                        ->where('site_id', $siteId)
                        ->where('task_type', 'emergency')
                        ->where('emergency_visit_kind', 'independent')
                        ->count() + 1;
                }

                $payload['customer_id'] = $customerId;
                $payload['site_id'] = $siteId;
                $payload['emergency_visit_kind'] = $kind;
                $payload['emergency_visit_number'] = $number ?: null;
                $payload['emergency_details'] = $request->input('emergency_details', '');
            }
        }

        $task = Task::create($payload);

        $task->load(['customer', 'site', 'engineer']);
        $mailResult = $this->sendTaskAssignmentEmails($task, $engineerIds);

        $sentCount = (int) ($mailResult['sent'] ?? 0);
        $attemptedCount = (int) ($mailResult['attempted'] ?? 0);
        $failedCount = (int) ($mailResult['failed'] ?? 0);
        $sentRecipients = $mailResult['recipients_sent'] ?? [];
        $sentRecipientsText = !empty($sentRecipients) ? (' إلى: ' . implode('، ', $sentRecipients)) : '';

        if ($attemptedCount === 0 || $sentCount === 0) {
            $errorText = !empty($mailResult['errors']) ? (' — ' . implode(' | ', $mailResult['errors'])) : '';
            return redirect()->route('tasks.index')->with('warning', 'تم حفظ المهمة لكن لم يتم إرسال أي بريد بنجاح' . $errorText);
        }

        if ($failedCount > 0 || $sentCount < $attemptedCount) {
            $errorText = !empty($mailResult['errors']) ? (' — ' . implode(' | ', $mailResult['errors'])) : '';
            return redirect()->route('tasks.index')->with(
                'warning',
                'تم حفظ المهمة وإرسال البريد جزئيًا (' . $sentCount . '/' . $attemptedCount . ')' . $sentRecipientsText . $errorText
            );
        }

        return redirect()->route('tasks.index')->with('success', 'تم حفظ المهمة وتم تمرير إشعار البريد إلى خادم الإرسال بنجاح' . $sentRecipientsText . ' ✔️');
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'task_scope'    => 'required|in:customer,general',
            'task_type'     => 'required|in:visit,emergency,extra_visit,general',
            'engineer_ids'  => 'required|array|min:1',
            'engineer_ids.*'=> 'exists:users,id',
            'description'   => 'required|string|max:3000',
            'priority_level'=> 'nullable|in:low,medium,high,urgent',
            'requires_documentation' => 'nullable|boolean',
        ]);

        $scope       = $request->input('task_scope');
        $type        = $request->input('task_type');
        $engineerIds = array_map('intval', $request->input('engineer_ids', []));
        $primaryEngineerId = $engineerIds[0] ?? null;

        $payload = [
            'task_scope'   => $scope,
            'task_type'    => $type,
            'priority_level' => $request->input('priority_level', $task->priority_level ?: 'medium'),
            'engineer_id'  => $primaryEngineerId,
            'engineer_ids' => json_encode($engineerIds),
            'description'  => $request->input('description'),
            'requires_documentation' => $request->boolean('requires_documentation', (bool) $task->requires_documentation),
        ];

        // تصفير الحقول المتخصصة قبل إعادة الضبط
        $payload['customer_id'] = null;
        $payload['site_id'] = null;
        $payload['visit_id'] = null;
        $payload['emergency_details'] = null;
        $payload['emergency_visit_kind'] = null;
        $payload['emergency_visit_number'] = null;

        if ($scope === 'customer') {
            if ($type === 'visit') {
                $request->validate([
                    'customer_id' => 'required|exists:customers,id',
                    'site_id'     => 'required|exists:sites,id',
                ]);
                $payload['customer_id'] = $request->input('customer_id');
                $payload['site_id']     = $request->input('site_id');
                $payload['visit_id' ]   = $request->input('visit_id') ?: null;
            } elseif ($type === 'extra_visit') {
                $request->validate(['customer_id' => 'required|exists:customers,id']);
                $payload['customer_id'] = $request->input('customer_id');
            } elseif ($type === 'emergency') {
                $request->validate([
                    'customer_id' => 'required|exists:customers,id',
                    'site_id' => 'required|exists:sites,id',
                    'emergency_visit_kind' => ['nullable', Rule::in(['contract', 'independent'])],
                    'emergency_visit_number' => 'nullable|integer|min:1',
                ]);

                $customerId = (int) $request->input('customer_id');
                $siteId = (int) $request->input('site_id');
                $kind = (string) ($request->input('emergency_visit_kind') ?: ($task->emergency_visit_kind ?: ''));
                $number = (int) ($request->input('emergency_visit_number') ?: ($task->emergency_visit_number ?: 0));

                $site = Site::where('id', $siteId)
                    ->where('customer_id', $customerId)
                    ->first();

                if (!$site) {
                    return back()->withErrors(['site_id' => 'الموقع المختار غير مرتبط بالعميل المحدد.'])->withInput();
                }

                $contractLimit = (int) ($site->emergency_visits ?? 0);

                if ($kind === '') {
                    // لا نرفض التحديث عند غياب الحقول المخفية إن كانت المهمة تحتوي بيانات قديمة
                    // وفي حال عدم وجود بيانات قديمة أيضًا نجعلها زيارة مستقلة تلقائيًا
                    $kind = 'independent';
                }

                if ($kind === 'contract') {
                    if ($number < 1 || $number > max(0, $contractLimit)) {
                        return back()->withErrors(['emergency_visit_number' => 'رقم زيارة الطوارئ غير صالح ضمن الحد التعاقدي.'])->withInput();
                    }

                    $alreadyUsed = Task::where('customer_id', $customerId)
                        ->where('site_id', $siteId)
                        ->where('task_type', 'emergency')
                        ->where('emergency_visit_kind', 'contract')
                        ->where('emergency_visit_number', $number)
                        ->whereIn('status', ['progress', 'pending', 'done'])
                        ->where('id', '!=', $task->id)
                        ->exists();

                    if ($alreadyUsed) {
                        return back()->withErrors(['emergency_visit_number' => 'هذه الزيارة مستخدمة بالفعل أو مكتملة. اختر زيارة أخرى.'])->withInput();
                    }
                }

                if ($kind === 'independent' && $number < 1) {
                    $number = (int) Task::where('customer_id', $customerId)
                        ->where('site_id', $siteId)
                        ->where('task_type', 'emergency')
                        ->where('emergency_visit_kind', 'independent')
                        ->where('id', '!=', $task->id)
                        ->count() + 1;
                }

                $payload['customer_id'] = $customerId;
                $payload['site_id'] = $siteId;
                $payload['emergency_visit_kind'] = $kind;
                $payload['emergency_visit_number'] = $number ?: null;
                $payload['emergency_details'] = $request->input('emergency_details', '');
            }
        }

        $task->update($payload);
        $task->refresh()->load(['customer', 'site', 'engineer']);

        return redirect()->route('tasks.index')->with('success', 'تم تعديل المهمة بنجاح ✔️');
    }

    public function updateStatus(Request $request, Task $task)
    {
        $request->validate([
            'status' => 'required|in:progress,done,pending,canceled',
        ]);

        $task->status = $request->input('status');
        $task->save();
        $task->refresh()->load(['customer', 'site', 'engineer']);

        $statusText = [
            'progress' => 'تحت الإجراء',
            'done' => 'مكتملة',
            'pending' => 'متأخرة',
            'canceled' => 'ملغاة',
        ][$task->status] ?? $task->status;

        return back()->with('success', 'تم تحديث حالة المهمة إلى: ' . $statusText . ' ✔️');
    }

    // جلب مواقع العميل المختار
public function getSites($customerId)
{
    $sites = Site::where('customer_id', $customerId)->get(['id', 'site_name']);
    return response()->json($sites);
}

// جلب زيارات الموقع (المكتملة وغير المكتملة) لإظهار العدد الفعلي حسب الموقع
public function getIncompleteVisits($siteId)
{
    $site = Site::find($siteId);
    if (!$site) {
        return response()->json([]);
    }

    $routineLimit = (int) ($site->routine_visits ?? 0);
    $now    = now();
    $visits = Visit::where('site_id', $siteId)
                ->where('visit_number', '<=', $routineLimit)
                ->orderBy('scheduled_date')
                ->get(['id', 'visit_number', 'scheduled_date', 'is_completed'])
                ->map(function ($v) use ($now) {
                    $date = \Carbon\Carbon::parse($v->scheduled_date);
                    if ($date->isSameMonth($now)) {
                        $era = 'current';
                    } elseif ($date->lt($now)) {
                        $era = 'past';
                    } else {
                        $era = 'future';
                    }
                    return [
                        'id'             => $v->id,
                        'visit_number'   => $v->visit_number,
                        'scheduled_date' => $v->scheduled_date,
                        'era'            => $era,
                        'is_completed'   => (bool) $v->is_completed,
                        'state'          => $v->is_completed ? 'completed' : 'available',
                    ];
                });
    return response()->json($visits);
}

// جلب صناديق زيارات الطوارئ حسب الموقع
public function getEmergencyVisits($siteId)
{
    $siteId = (int) $siteId;
    $site = Site::find($siteId);

    if (!$site) {
        return response()->json([
            'contract_limit' => 0,
            'slots' => [],
            'all_contract_completed' => false,
            'show_independent_box' => false,
            'next_independent_number' => 1,
        ]);
    }

    $contractLimit = (int) ($site->emergency_visits ?? 0);

    $emergencyTasks = Task::where('site_id', $siteId)
        ->where('task_type', 'emergency')
        ->where('emergency_visit_kind', 'contract')
        ->whereNotNull('emergency_visit_number')
        ->get(['emergency_visit_number', 'status']);

    $doneNumbers = $emergencyTasks->where('status', 'done')
        ->pluck('emergency_visit_number')
        ->map(fn ($n) => (int) $n)
        ->unique()
        ->values();

    $activeNumbers = $emergencyTasks->whereIn('status', ['progress', 'pending'])
        ->pluck('emergency_visit_number')
        ->map(fn ($n) => (int) $n)
        ->unique()
        ->values();

    $slots = [];
    for ($i = 1; $i <= max(0, $contractLimit); $i++) {
        $state = 'available';
        if ($doneNumbers->contains($i)) {
            $state = 'completed';
        } elseif ($activeNumbers->contains($i)) {
            $state = 'in_progress';
        }

        $slots[] = [
            'kind' => 'contract',
            'number' => $i,
            'state' => $state,
        ];
    }

    // المطلوب: إظهار المكتمل في الأخير
    usort($slots, function ($a, $b) {
        $rank = ['available' => 1, 'in_progress' => 2, 'completed' => 3];
        return ($rank[$a['state']] ?? 9) <=> ($rank[$b['state']] ?? 9);
    });

    $allContractCompleted = $contractLimit > 0
        ? ($doneNumbers->count() >= $contractLimit)
        : true;

    $nextIndependentNumber = (int) Task::where('site_id', $siteId)
        ->where('task_type', 'emergency')
        ->where('emergency_visit_kind', 'independent')
        ->count() + 1;

    return response()->json([
        'contract_limit' => $contractLimit,
        'slots' => $slots,
        'all_contract_completed' => $allContractCompleted,
        'show_independent_box' => $allContractCompleted,
        'next_independent_number' => $nextIndependentNumber,
    ]);
}

public function destroy(Task $task)
{
    $task->load(['customer', 'site', 'engineer']);

    $task->delete();
    return back()->with('success', 'تم حذف المهمة بنجاح 🗑️');
}

private function sendTaskAssignmentEmails(Task $task, array $engineerIds): array
{
    Log::info('[MAIL] sendTaskAssignmentEmails called', [
        'task_id'      => $task->id,
        'engineer_ids' => $engineerIds,
    ]);

    $result = [
        'attempted' => 0,
        'sent' => 0,
        'failed' => 0,
        'skipped' => 0,
        'recipients_sent' => [],
        'recipients_failed' => [],
        'errors' => [],
    ];

    try {
        $settings = Setting::first();
        Log::info('[MAIL] mail_enabled = ' . ($settings?->mail_enabled ? 'true' : 'false'));

        $mailer = $this->prepareConfiguredMailer($settings, 'task-assignment');
        if (!$mailer) {
            Log::warning('[MAIL] prepareConfiguredMailer returned null — aborting assignment emails');
            $result['errors'][] = 'MAIL_DISABLED_OR_INVALID_SETTINGS';
            return $result;
        }

        Log::info('[MAIL] Mailer ready: ' . $mailer);

        foreach (array_unique(array_map('intval', $engineerIds)) as $engId) {
            $eng = User::find($engId);

            if (!$eng) {
                Log::warning('[MAIL] Engineer not found', ['engineer_id' => $engId]);
                $result['skipped']++;
                continue;
            }

            $recipient = trim((string) $eng->email);
            $engineerName = trim((string) $eng->name);

            if ($recipient === '') {
                Log::warning('[MAIL] Engineer has no email', [
                    'engineer_id'   => $eng->id,
                    'engineer_name' => $eng->name,
                ]);
                $result['errors'][] = 'MISSING_EMAIL_FOR_ENGINEER_' . $eng->id;
                $result['skipped']++;
                continue;
            }

            if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
                Log::warning('[MAIL] Engineer email format is invalid', [
                    'engineer_id'   => $eng->id,
                    'engineer_name' => $eng->name,
                    'email'         => $recipient,
                ]);
                $result['errors'][] = 'INVALID_EMAIL_FOR_ENGINEER_' . $eng->id;
                $result['skipped']++;
                continue;
            }

            Log::info('[MAIL] Sending assignment email', [
                'to'   => $recipient,
                'name' => $eng->name,
            ]);

            $result['attempted']++;

            try {
                Mail::mailer($mailer)->to($recipient)->send(new TaskAssignedNotification($task));

                Log::info('[MAIL] Assignment email sent successfully to ' . $recipient);
                $result['sent']++;
                $result['recipients_sent'][] = $engineerName !== '' ? $engineerName : ('المهندس #' . $eng->id);
            } catch (\Throwable $mailException) {
                Log::error('[MAIL] Assignment email failed for recipient', [
                    'task_id'      => $task->id,
                    'engineer_id'  => $eng->id,
                    'recipient'    => $recipient,
                    'error'        => $mailException->getMessage(),
                ]);

                $result['failed']++;
                $result['recipients_failed'][] = $engineerName !== '' ? $engineerName : ('المهندس #' . $eng->id);
                $result['errors'][] = 'SEND_FAILED_' . $eng->id . ': ' . $mailException->getMessage();
            }
        }
    } catch (\Throwable $e) {
        Log::error('[MAIL] sendTaskAssignmentEmails EXCEPTION', [
            'task_id'      => $task->id,
            'engineer_ids' => $engineerIds,
            'error'        => $e->getMessage(),
            'trace'        => $e->getTraceAsString(),
        ]);

        $result['errors'][] = $e->getMessage();
    }

    return $result;
}

private function notifyTaskEngineers(Task $task, string $subject, string $title, string $message, bool $includeCustomer = false): void
{
    Log::info('[MAIL] notifyTaskEngineers called', [
        'task_id'          => $task->id,
        'subject'          => $subject,
        'include_customer' => $includeCustomer,
    ]);

    try {
        $settings = Setting::first();
        Log::info('[MAIL] mail_enabled = ' . ($settings?->mail_enabled ? 'true' : 'false'));

        $mailer = $this->prepareConfiguredMailer($settings, 'task-lifecycle');
        if (!$mailer) {
            Log::warning('[MAIL] prepareConfiguredMailer returned null — aborting lifecycle emails');
            return;
        }

        Log::info('[MAIL] Mailer ready: ' . $mailer);

        $ids = [];
        if (!empty($task->engineer_ids)) {
            $decoded = json_decode($task->engineer_ids, true);
            if (is_array($decoded)) {
                $ids = array_map('intval', $decoded);
            }
        }
        if (empty($ids) && !empty($task->engineer_id)) {
            $ids = [(int) $task->engineer_id];
        }

        Log::info('[MAIL] Resolved engineer IDs', ['ids' => $ids]);

        foreach (array_unique($ids) as $engId) {
            $eng = User::find($engId);
            if (!$eng) {
                Log::warning('[MAIL] Engineer not found', ['engineer_id' => $engId]);
                continue;
            }

            $recipient = trim((string) $eng->email);

            if ($recipient === '') {
                Log::warning('[MAIL] Engineer has no email', [
                    'engineer_id'   => $eng->id,
                    'engineer_name' => $eng->name,
                ]);
                continue;
            }

            if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
                Log::warning('[MAIL] Engineer email format is invalid', [
                    'engineer_id'   => $eng->id,
                    'engineer_name' => $eng->name,
                    'email'         => $recipient,
                ]);
                continue;
            }

            Log::info('[MAIL] Sending lifecycle email', [
                'to'      => $recipient,
                'name'    => $eng->name,
                'subject' => $subject,
            ]);

            try {
                Mail::mailer($mailer)->to($recipient)->send(new TaskLifecycleNotification($task, $subject, $title, $message));
                Log::info('[MAIL] Lifecycle email sent successfully to ' . $recipient);
            } catch (\Throwable $mailException) {
                Log::error('[MAIL] Lifecycle email failed for recipient', [
                    'task_id'      => $task->id,
                    'engineer_id'  => $eng->id,
                    'recipient'    => $recipient,
                    'subject'      => $subject,
                    'error'        => $mailException->getMessage(),
                ]);
            }
        }

        if ($includeCustomer) {
            $task->loadMissing('customer');
            if ($task->customer && !empty($task->customer->email)) {
                Log::info('[MAIL] Sending lifecycle email to customer', ['to' => $task->customer->email]);
                Mail::mailer($mailer)->to($task->customer->email)->send(new TaskLifecycleNotification($task, $subject, $title, $message));
                Log::info('[MAIL] Lifecycle email sent to customer ' . $task->customer->email);
            } else {
                Log::info('[MAIL] Customer has no email — skipped customer copy');
            }
        }
    } catch (\Throwable $e) {
        Log::error('[MAIL] notifyTaskEngineers EXCEPTION', [
            'task_id' => $task->id ?? null,
            'error'   => $e->getMessage(),
            'trace'   => $e->getTraceAsString(),
        ]);
    }
}

private function prepareConfiguredMailer(?Setting $settings, string $context): ?string
{
    Log::info('[MAIL] prepareConfiguredMailer called', ['context' => $context]);

    if (!$settings) {
        Log::warning('[MAIL] No settings row found in DB');
        return null;
    }

    if (!$settings->mail_enabled) {
        Log::warning('[MAIL] mail_enabled is false — emails disabled');
        return null;
    }

    $mailer = $settings->mail_mailer ?: 'smtp';
    $transportConfig = $this->resolveSmtpTransportConfig($settings->mail_encryption);
    $fromAddress = $settings->mail_from_address ?: config('mail.from.address');
    $fromName    = $settings->mail_from_name    ?: config('mail.from.name');
    $ehloDomain  = $this->resolveEhloDomain($fromAddress, $settings->mail_host);

    Log::info('[MAIL] SMTP config', [
        'host'        => $settings->mail_host,
        'port'        => $settings->mail_port,
        'username'    => $settings->mail_username,
        'encryption'  => $settings->mail_encryption,
        'scheme'      => $transportConfig['scheme'],
        'auto_tls'    => $transportConfig['auto_tls'],
        'from'        => $fromAddress,
        'from_name'   => $fromName,
    ]);

    if ($mailer === 'smtp') {
        $missing = [];
        if (empty($settings->mail_host))    { $missing[] = 'mail_host'; }
        if (empty($settings->mail_port))    { $missing[] = 'mail_port'; }
        if (empty($fromAddress))            { $missing[] = 'mail_from_address'; }

        if (!empty($missing)) {
            Log::warning('[MAIL] SMTP settings incomplete', [
                'context' => $context,
                'missing' => $missing,
            ]);
            return null;
        }
    }

    config([
        'mail.default'                    => $mailer,
        'mail.from.address'               => $fromAddress,
        'mail.from.name'                  => $fromName,
        'mail.mailers.smtp.transport'     => 'smtp',
        'mail.mailers.smtp.host'          => $settings->mail_host,
        'mail.mailers.smtp.port'          => (int) $settings->mail_port,
        'mail.mailers.smtp.username'      => $settings->mail_username,
        'mail.mailers.smtp.password'      => $settings->mail_password,
        'mail.mailers.smtp.scheme'        => $transportConfig['scheme'],
        'mail.mailers.smtp.auto_tls'      => $transportConfig['auto_tls'],
        'mail.mailers.smtp.timeout'       => 30,
        'mail.mailers.smtp.local_domain'  => $ehloDomain,
    ]);

    app(MailManager::class)->purge($mailer);
    Log::info('[MAIL] Mailer purged and re-configured: ' . $mailer);

    return $mailer;
}

private function resolveSmtpTransportConfig(?string $encryption): array
{
    return match ($encryption) {
        'ssl' => ['scheme' => 'smtps', 'auto_tls' => false],
        'tls' => ['scheme' => 'smtp', 'auto_tls' => true],
        default => ['scheme' => 'smtp', 'auto_tls' => false],
    };
}

private function resolveEhloDomain(?string $fromAddress, ?string $mailHost): string
{
    if (!empty($fromAddress) && str_contains($fromAddress, '@')) {
        $domain = trim((string) substr(strrchr($fromAddress, '@'), 1));
        if (!empty($domain)) {
            return $domain;
        }
    }

    if (!empty($mailHost)) {
        return (string) $mailHost;
    }

    return 'localhost';
}

}
