<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\EngineerRequest;
use App\Models\EngineerTrackingSchedule;
use App\Models\Setting;
use App\Models\Site;
use App\Models\Task;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class EngineerController extends Controller
{
    public function dashboard(Request $request)
    {
        $engineer = auth()->user();
        $engineer->load('workAreas');

        $settings = Setting::first();
        $trackingEnabled = (bool) ($settings->engineer_tracking_enabled ?? false);

        $tasks = Task::with(['customer', 'site.customer', 'site.workArea', 'engineer', 'attachments'])
            ->where('engineer_id', $engineer->id)
            ->latest()
            ->get();

        $engineerAreas = $engineer->workAreas()->withCount('sites')->get();

        if ($engineerAreas->isEmpty()) {
            $taskWithArea = $tasks->first(fn ($task) => $task->site && $task->site->workArea);
            if ($taskWithArea && $taskWithArea->site->workArea) {
                $engineerAreas = collect([$taskWithArea->site->workArea->loadCount('sites')]);
            }
        }

        $areaIds = $engineerAreas->pluck('id')->filter()->values();

        $sites = $areaIds->isNotEmpty()
            ? Site::with(['customer', 'workArea'])->whereIn('work_area_id', $areaIds)->get()
            : collect();

        $sitesByArea = $sites->groupBy('work_area_id');

        $openTasks = $tasks->filter(fn (Task $task) => $task->status === 'progress')
            ->sort(function (Task $a, Task $b) {
                $aOverdue = $a->is_overdue ? 1 : 0;
                $bOverdue = $b->is_overdue ? 1 : 0;
                if ($aOverdue !== $bOverdue) {
                    return $bOverdue <=> $aOverdue;
                }

                $priorityCompare = $this->priorityRank($b->priority_level) <=> $this->priorityRank($a->priority_level);
                if ($priorityCompare !== 0) {
                    return $priorityCompare;
                }

                return ($a->created_at?->timestamp ?? 0) <=> ($b->created_at?->timestamp ?? 0);
            })
            ->values();

        $todayFocusTask = $openTasks->first();
        $nextTask = $openTasks->skip(1)->first() ?: $todayFocusTask;

        $followUpTasks = $tasks->filter(function (Task $task) {
            if ($task->status !== 'progress') {
                return false;
            }

            $reportMissing = blank(trim((string) $task->engineer_report));
            $docsMissing = $task->requires_documentation && !$task->documentation_completed;

            return $task->is_overdue
                || $docsMissing
                || $reportMissing
                || ($task->execution_stage === 'blocked');
        })->sortByDesc(function (Task $task) {
            return ($task->is_overdue ? 100 : 0)
                + ($task->requires_documentation && !$task->documentation_completed ? 25 : 0)
                + $this->priorityRank($task->priority_level);
        })->values();

        $doneSiteIds = $tasks->where('status', 'done')->pluck('site_id')->filter()->unique()->values()->toArray();
        $pendingSiteIds = $tasks->where('status', 'pending')->pluck('site_id')->filter()->unique()->values()->toArray();

        $now = Carbon::now();
        $currentMonthStr = Carbon::now()->format('Y-m');
        $newContractDays = max((int) ($settings->new_contract_days ?? 30), 0);
        $expiringContractDays = max((int) ($settings->expiring_contract_days ?? 30), 0);

        $maintenanceSites = $areaIds->isNotEmpty()
            ? Site::with(['customer', 'visits.attachments'])
                ->whereIn('work_area_id', $areaIds)
                ->where('work_type', 'maintenance')
                ->whereNotNull('contract_start')
                ->whereNotNull('contract_end')
                ->where('routine_visits', '>', 0)
                ->get()
            : collect();

        $generatedAnyVisits = false;
        foreach ($maintenanceSites as $mSite) {
            if ($mSite->visits->count() > 0) {
                continue;
            }

            $visitsCount = (int) ($mSite->routine_visits ?? 0);
            if ($visitsCount <= 0) {
                continue;
            }

            $start = Carbon::parse($mSite->contract_start);
            $end = Carbon::parse($mSite->contract_end);

            $firstVisit = $start->copy()->addDays(15);
            $lastVisit = $end->copy()->subMonth();
            if ($firstVisit->greaterThanOrEqualTo($lastVisit)) {
                $lastVisit = $end->copy()->subDays(5);
            }

            if ($visitsCount <= 1) {
                $middleDate = $start->copy()->addDays((int) round($start->diffInDays($end) / 2));
                Visit::create([
                    'site_id' => $mSite->id,
                    'visit_number' => 1,
                    'scheduled_date' => $middleDate->format('Y-m-d'),
                ]);
                $generatedAnyVisits = true;
                continue;
            }

            $totalDays = max(1, $firstVisit->diffInDays($lastVisit));
            $interval = $totalDays / ($visitsCount - 1);

            for ($i = 0; $i < $visitsCount; $i++) {
                $visitDate = $firstVisit->copy()->addDays((int) round($interval * $i));
                Visit::create([
                    'site_id' => $mSite->id,
                    'visit_number' => $i + 1,
                    'scheduled_date' => $visitDate->format('Y-m-d'),
                    'is_completed' => false,
                ]);
            }
            $generatedAnyVisits = true;
        }

        if ($generatedAnyVisits) {
            $maintenanceSites = Site::with(['customer', 'visits.attachments'])
                ->whereIn('id', $maintenanceSites->pluck('id'))
                ->get();
        }

        $emergencySites = $areaIds->isNotEmpty()
            ? Site::whereIn('work_area_id', $areaIds)
                ->where('work_type', 'maintenance')
                ->whereNotNull('contract_start')
                ->whereNotNull('contract_end')
                ->where('emergency_visits', '>', 0)
                ->get()
            : collect();

        $allVisits = collect();
        $currentMonthVisits = collect();
        $contractStatusBySiteId = [];

        foreach ($maintenanceSites as $mSite) {
            $contractStatus = $this->classifyContractStatusLikeManager(
                $mSite->contract_start,
                $mSite->contract_end,
                $now,
                $newContractDays,
                $expiringContractDays
            ) ?? 'active';
            $contractStatusBySiteId[$mSite->id] = $contractStatus;
            $visitContractStatus = $contractStatus === 'new' ? 'active' : $contractStatus;

            $visitLimit = max((int) ($mSite->routine_visits ?? 0), 0);
            $siteVisits = $mSite->visits
                ->where('visit_number', '<=', $visitLimit)
                ->sortBy('scheduled_date')
                ->values();

            foreach ($siteVisits as $visit) {
                $isCurrentMonth = Carbon::parse($visit->scheduled_date)->format('Y-m') === $currentMonthStr;
                $entry = (object) [
                    'visit' => $visit,
                    'site_name' => $mSite->site_name,
                    'customer' => $mSite->customer,
                    'scheduled_date' => $visit->scheduled_date,
                    'contract_status' => $visitContractStatus,
                    'is_current_month' => $isCurrentMonth,
                ];

                $allVisits->push($entry);
                if ($isCurrentMonth) {
                    $currentMonthVisits->push($entry);
                }
            }
        }

        $allVisits = $allVisits->sortBy('scheduled_date')->values();
        $currentMonthVisits = $currentMonthVisits->sortBy('scheduled_date')->values();

        $contractSites = $maintenanceSites;
        $contractBuckets = [
            'active' => collect(),
            'new' => collect(),
            'expiring' => collect(),
            'expired' => collect(),
        ];
        foreach ($contractSites as $contractSite) {
            $status = $contractStatusBySiteId[$contractSite->id]
                ?? $this->classifyContractStatusLikeManager(
                    $contractSite->contract_start,
                    $contractSite->contract_end,
                    $now,
                    $newContractDays,
                    $expiringContractDays
                );

            if ($status && array_key_exists($status, $contractBuckets)) {
                $contractBuckets[$status]->push($contractSite);
            }
        }
        $contractsActive = $contractBuckets['active']
            ->merge($contractBuckets['new'])
            ->unique('id')
            ->values();
        $contractsExpiringSoon = $contractBuckets['expiring'];
        $contractsExpired = $contractBuckets['expired'];
        $contractsUpcoming = collect();
        $siteContractCounts = [
            'active' => 0,
            'new' => 0,
            'expiring' => 0,
            'expired' => 0,
        ];
        $sites->each(function (Site $site) use (&$siteContractCounts, $now, $newContractDays, $expiringContractDays) {
            $status = $this->classifyContractStatusLikeManager(
                $site->contract_start,
                $site->contract_end,
                $now,
                $newContractDays,
                $expiringContractDays
            );

            $site->setAttribute('engineer_contract_status', $status ?? 'none');
            if ($status && array_key_exists($status, $siteContractCounts)) {
                $siteContractCounts[$status]++;
            }
        });
        $engineerRequests = EngineerRequest::with(['customer', 'site'])
            ->where('engineer_id', $engineer->id)
            ->latest()
            ->get();
        $requestSites = $sites->sortBy('site_name')->values();
        $requestCustomers = $requestSites->map(function (Site $site) {
            return $site->customer;
        })->filter()->unique('id')->sortBy('name')->values();

        $allVisitsTotal = $allVisits->count();
        $completedVisitsTotal = $allVisits->filter(function ($entry) {
            return (bool) ($entry->visit->is_completed ?? false);
        })->count();
        $currentMonthVisitsTotal = $currentMonthVisits->count();
        $upcomingVisitsTotal = max($allVisitsTotal - $completedVisitsTotal, 0);
        $emergencyVisitsTotal = $emergencySites->sum(function (Site $site) {
            return max((int) ($site->emergency_visits ?? 0), 0);
        });

        $stats = [
            'total' => $sites->count(),
            'done' => $tasks->where('status', 'done')->count(),
            'overdue' => $tasks->whereIn('status', ['pending', 'canceled'])->count(),
            'upcoming' => $tasks->where('status', 'progress')->count(),
            'sites_total' => $sites->count(),
            'open_tasks' => $tasks->whereIn('status', ['progress', 'pending'])->count(),
            'completed_tasks' => $tasks->where('status', 'done')->count(),
            'pending_tasks' => $tasks->whereIn('status', ['pending', 'canceled'])->count(),
            'overdue_tasks' => $tasks->filter(fn (Task $task) => $task->is_overdue)->count(),
            'urgent_tasks' => $tasks->filter(fn (Task $task) => in_array($task->priority_level, ['urgent', 'high']) && in_array($task->status, ['progress', 'pending']))->count(),
            'docs_pending' => $tasks->filter(fn (Task $task) => $task->requires_documentation && !$task->documentation_completed)->count(),
            'reports_pending' => $tasks->filter(fn (Task $task) => blank(trim((string) $task->engineer_report)))->count(),
            'follow_up' => $followUpTasks->count(),
            'contracts_total' => $sites->count(),
            'contracts_active' => $siteContractCounts['active'],
            'contracts_new' => $siteContractCounts['new'],
            'contracts_expiring' => $siteContractCounts['expiring'],
            'contracts_expired' => $siteContractCounts['expired'],
            'requests_total' => $engineerRequests->count(),
            'requests_pending' => $engineerRequests->where('status', 'pending')->count(),
            'requests_reviewed' => $engineerRequests->where('status', 'reviewed')->count(),
            'requests_closed' => $engineerRequests->where('status', 'closed')->count(),
            'visits_total' => $allVisitsTotal,
            'visits_month' => $currentMonthVisitsTotal,
            'visits_completed' => $completedVisitsTotal,
            'visits_upcoming' => $upcomingVisitsTotal,
            'visits_emergency' => $emergencyVisitsTotal,
        ];

        $activeTab = session('engineer_tab', $request->input('tab', 'tasks'));
        if ($activeTab === 'area') {
            $activeTab = 'sites';
        }
        if (!in_array($activeTab, ['tasks', 'sites', 'requests', 'visits'], true)) {
            $activeTab = 'tasks';
        }

        return view('engineer.dashboard', [
            'engineer' => $engineer,
            'tasks' => $tasks,
            'openTasks' => $openTasks,
            'followUpTasks' => $followUpTasks,
            'todayFocusTask' => $todayFocusTask,
            'nextTask' => $nextTask,
            'sites' => $sites,
            'sitesByArea' => $sitesByArea,
            'engineerAreas' => $engineerAreas,
            'doneSiteIds' => $doneSiteIds,
            'pendingSiteIds' => $pendingSiteIds,
            'allVisits' => $allVisits,
            'currentMonthVisits' => $currentMonthVisits,
            'contractsActive' => $contractsActive,
            'contractsExpiringSoon' => $contractsExpiringSoon,
            'contractsExpired' => $contractsExpired,
            'contractsUpcoming' => $contractsUpcoming,
            'engineerRequests' => $engineerRequests,
            'latestRequests' => $engineerRequests->take(6),
            'requestSites' => $requestSites,
            'requestCustomers' => $requestCustomers,
            'stats' => $stats,
            'blockedReasonOptions' => $this->blockedReasonOptions(),
            'executionStageOptions' => $this->executionStageOptions(),
            'activeTab' => $activeTab,
            'trackingEnabled' => $trackingEnabled,
        ]);
    }

    public function trackingStatus(Request $request): JsonResponse
    {
        $engineer = $request->user();
        if (!$engineer || $engineer->role !== 'engineer') {
            abort(403);
        }

        $settings = Setting::first();
        $trackingEnabled = (bool) ($settings->engineer_tracking_enabled ?? false);
        $scheduleState = $this->resolveTrackingScheduleState();

        return response()->json([
            'success' => true,
            'tracking_enabled' => $trackingEnabled,
            'onboarding_completed' => !is_null($engineer->location_onboarding_completed_at),
            'consent_granted' => !is_null($engineer->location_onboarding_completed_at),
            'last_status' => $engineer->last_location_status ?? 'unknown',
            'schedule_auto_enabled' => $trackingEnabled && $scheduleState['is_active_now'],
            'schedule_configured' => $scheduleState['is_configured'],
            'schedule_day_of_week' => $scheduleState['day_of_week'],
            'schedule_start' => $scheduleState['start_time'],
            'schedule_end' => $scheduleState['end_time'],
            'schedule_is_day_off' => !$scheduleState['is_day_enabled'],
            'server_time' => $scheduleState['current_time'],
        ]);
    }

    public function updateLocation(Request $request): JsonResponse
    {
        $engineer = $request->user();
        if (!$engineer || $engineer->role !== 'engineer') {
            abort(403);
        }

        $settings = Setting::first();
        $trackingEnabled = (bool) ($settings->engineer_tracking_enabled ?? false);
        if (!$trackingEnabled) {
            return response()->json([
                'success' => true,
                'tracking_enabled' => false,
                'message' => 'Ã™â€¦Ã™Å Ã˜Â²Ã˜Â© Ã˜Â§Ã™â€žÃ˜ÂªÃ˜ÂªÃ˜Â¨Ã˜Â¹ Ã˜ÂºÃ™Å Ã˜Â± Ã™â€¦Ã™ÂÃ˜Â¹Ã™â€žÃ˜Â© Ã˜Â­Ã˜Â§Ã™â€žÃ™Å Ã˜Â§Ã™â€¹.',
            ]);
        }

        $validated = $request->validate([
            'status' => 'required|in:active,denied,disabled,unavailable,error,consent_given',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'accuracy' => 'nullable|numeric|min:0|max:10000',
        ]);

        $status = $validated['status'];

        if ($status === 'active' && (!array_key_exists('latitude', $validated) || !array_key_exists('longitude', $validated) || is_null($validated['latitude']) || is_null($validated['longitude']))) {
            return response()->json([
                'success' => false,
                'message' => 'Ã˜Â¥Ã˜Â­Ã˜Â¯Ã˜Â§Ã˜Â«Ã™Å Ã˜Â§Ã˜Âª Ã˜Â§Ã™â€žÃ™â€¦Ã™Ë†Ã™â€šÃ˜Â¹ Ã™â€¦Ã˜Â·Ã™â€žÃ™Ë†Ã˜Â¨Ã˜Â© Ã˜Â¹Ã™â€ Ã˜Â¯ Ã˜Â§Ã™â€žÃ˜Â­Ã˜Â§Ã™â€žÃ˜Â© Ã˜Â§Ã™â€žÃ™â€ Ã˜Â´Ã˜Â·Ã˜Â©.',
            ], 422);
        }

        if (in_array($status, ['consent_given', 'active'], true) && is_null($engineer->location_onboarding_completed_at)) {
            $engineer->location_onboarding_completed_at = now();
        }

        if ($status === 'consent_given') {
            $engineer->save();
            return response()->json([
                'success' => true,
                'tracking_enabled' => true,
                'message' => 'Ã˜ÂªÃ™â€¦ Ã˜ÂªÃ˜Â³Ã˜Â¬Ã™Å Ã™â€ž Ã™â€¦Ã™Ë†Ã˜Â§Ã™ÂÃ™â€šÃ˜Â© Ã˜Â§Ã™â€žÃ™â€¦Ã™â€¡Ã™â€ Ã˜Â¯Ã˜Â³.',
                'onboarding_completed' => true,
                'consent_granted' => true,
            ]);
        }

        $engineer->last_location_status = $status;

        if ($status === 'active') {
            $engineer->last_latitude = (float) $validated['latitude'];
            $engineer->last_longitude = (float) $validated['longitude'];
            $engineer->last_location_at = now();
        }

        $engineer->save();

        return response()->json([
            'success' => true,
            'tracking_enabled' => true,
            'message' => 'Ã˜ÂªÃ™â€¦ Ã˜ÂªÃ˜Â­Ã˜Â¯Ã™Å Ã˜Â« Ã˜Â­Ã˜Â§Ã™â€žÃ˜Â© Ã˜Â§Ã™â€žÃ™â€¦Ã™Ë†Ã™â€šÃ˜Â¹.',
            'status' => $engineer->last_location_status,
            'onboarding_completed' => !is_null($engineer->location_onboarding_completed_at),
            'consent_granted' => !is_null($engineer->location_onboarding_completed_at),
        ]);
    }

    public function updateTask(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:progress,done,pending',
            'execution_stage' => 'nullable|in:assigned,acknowledged,on_route,arrived,in_progress,waiting_customer,blocked,completed',
            'blocked_reason_code' => 'nullable|in:site_closed,no_access,customer_no_response,missing_parts,bigger_fault,customer_requested_delay,safety_risk,missing_information',
            'blocked_reason_note' => 'nullable|string|max:1000',
            'report' => 'required|string|max:5000',
        ]);

        $task = Task::with('attachments')->where('id', $id)->where('engineer_id', auth()->id())->firstOrFail();

        $status = (string) $request->input('status');
        $stage = (string) ($request->input('execution_stage') ?: ($task->execution_stage ?: 'assigned'));
        $isAjax = $request->expectsJson() || $request->ajax();

        if ($status === 'done') {
            $stage = 'completed';
            if ($task->requires_documentation && !$task->attachments->count()) {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Ù„Ø§ ÙŠÙ…ÙƒÙ† Ø§Ø¹ØªÙ…Ø§Ø¯ Ø§Ù„Ù…Ù‡Ù…Ø© ÙƒÙ…ÙƒØªÙ…Ù„Ø© Ù‚Ø¨Ù„ Ø±ÙØ¹ Ø§Ù„ØªÙˆØ«ÙŠÙ‚ Ø§Ù„Ù…Ø·Ù„ÙˆØ¨.',
                        'code' => 'documentation_required',
                    ], 422);
                }
                return redirect()->back()
                    ->with('engineer_tab', 'tasks')
                    ->with('error', 'Ù„Ø§ ÙŠÙ…ÙƒÙ† Ø§Ø¹ØªÙ…Ø§Ø¯ Ø§Ù„Ù…Ù‡Ù…Ø© ÙƒÙ…ÙƒØªÙ…Ù„Ø© Ù‚Ø¨Ù„ Ø±ÙØ¹ Ø§Ù„ØªÙˆØ«ÙŠÙ‚ Ø§Ù„Ù…Ø·Ù„ÙˆØ¨.');
            }
        }

        if ($status === 'pending' && !in_array($stage, ['blocked', 'waiting_customer'], true)) {
            $stage = 'blocked';
        }

        $now = now();
        $task->status = $status;
        $task->engineer_report = $request->input('report');
        $task->blocked_reason_code = $request->filled('blocked_reason_code') ? $request->input('blocked_reason_code') : null;
        $task->blocked_reason_note = $request->filled('blocked_reason_note') ? $request->input('blocked_reason_note') : null;
        $task->last_progress_at = $now;

        if ($status !== 'done') {
            $task->completed_at = null;
        }

        $this->applyExecutionStage($task, $stage, $now);
        $task->save();
        $task->refresh()->load(['attachments', 'site.customer', 'customer', 'engineer']);

        $latestAttachment = $task->attachments->sortByDesc('id')->first();
        $attachmentUrl = $latestAttachment ? route('engineer.tasks.document.view', $latestAttachment->id) : null;
        $statusText = [
            'progress' => 'Ø¬Ø§Ø±ÙŠ Ø§Ù„Ø¹Ù…Ù„',
            'done' => 'ØªÙ… Ø§Ù„Ø¥Ù†Ø¬Ø§Ø²',
            'pending' => 'Ù…ØªØ£Ø®Ø±Ø© / Ù…ØªÙˆÙ‚ÙØ©',
        ][$status] ?? $status;

        if ($status === 'done') {
            $nextTask = Task::with('site')
                ->where('engineer_id', auth()->id())
                ->where('id', '!=', $task->id)
                ->whereIn('status', ['progress', 'pending'])
                ->orderBy('created_at', 'asc')
                ->first();

            $nextUrl = null;
            if ($nextTask && $nextTask->site && !empty($nextTask->site->latitude) && !empty($nextTask->site->longitude)) {
                $nextUrl = 'https://www.google.com/maps?q=' . $nextTask->site->latitude . ',' . $nextTask->site->longitude;
            }

            if ($isAjax) {
                return response()->json([
                    'success' => true,
                    'message' => 'ØªÙ… Ø§Ø¹ØªÙ…Ø§Ø¯ Ø¥Ù†Ø¬Ø§Ø² Ø§Ù„Ù…Ù‡Ù…Ø© Ø¨Ù†Ø¬Ø§Ø­.',
                    'task' => [
                        'id' => $task->id,
                        'status' => $task->status,
                        'status_text' => $statusText,
                        'documentation_completed' => $task->documentation_completed,
                        'requires_documentation' => (bool) $task->requires_documentation,
                        'attachment_url' => $attachmentUrl,
                    ],
                    'next_location_url' => $nextUrl,
                ]);
            }

            if ($nextUrl) {
                return redirect()->back()->with([
                    'success' => 'ØªÙ… Ø§Ø¹ØªÙ…Ø§Ø¯ Ø¥Ù†Ø¬Ø§Ø² Ø§Ù„Ù…Ù‡Ù…Ø© Ø¨Ù†Ø¬Ø§Ø­.',
                    'next_location_url' => $nextUrl,
                    'engineer_tab' => 'tasks',
                ]);
            }

            return redirect()->back()->with('success', 'ØªÙ… Ø§Ø¹ØªÙ…Ø§Ø¯ Ø¥Ù†Ø¬Ø§Ø² Ø§Ù„Ù…Ù‡Ù…Ø© Ø¨Ù†Ø¬Ø§Ø­.')->with('engineer_tab', 'tasks');
        }

        if ($isAjax) {
            return response()->json([
                'success' => true,
                'message' => $status === 'pending'
                    ? 'ØªÙ… ØªØ­Ø¯ÙŠØ« Ø§Ù„Ù…Ù‡Ù…Ø© Ø¥Ù„Ù‰ Ø­Ø§Ù„Ø© Ø§Ù„Ù…ØªØ§Ø¨Ø¹Ø©.'
                    : 'ØªÙ… ØªØ­Ø¯ÙŠØ« Ø­Ø§Ù„Ø© Ø§Ù„Ù…Ù‡Ù…Ø© Ø¨Ù†Ø¬Ø§Ø­.',
                'task' => [
                    'id' => $task->id,
                    'status' => $task->status,
                    'status_text' => $statusText,
                    'documentation_completed' => $task->documentation_completed,
                    'requires_documentation' => (bool) $task->requires_documentation,
                    'attachment_url' => $attachmentUrl,
                ],
            ]);
        }

        if ($status === 'pending') {
            return redirect()->back()->with('success', 'ØªÙ… ØªØ­Ø¯ÙŠØ« Ø§Ù„Ù…Ù‡Ù…Ø© Ø¥Ù„Ù‰ Ø­Ø§Ù„Ø© Ø§Ù„Ù…ØªØ§Ø¨Ø¹Ø©.')->with('engineer_tab', 'tasks');
        }

        return redirect()->back()->with('success', 'ØªÙ… ØªØ­Ø¯ÙŠØ« Ø­Ø§Ù„Ø© Ø§Ù„Ù…Ù‡Ù…Ø© Ø¨Ù†Ø¬Ø§Ø­.')->with('engineer_tab', 'tasks');
    }

    public function uploadTaskDocumentation(Request $request, $id)
    {
        $task = Task::where('id', $id)->where('engineer_id', auth()->id())->firstOrFail();
        $isAjax = $request->expectsJson() || $request->ajax();

        $request->validate([
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
            'notes' => 'nullable|string|max:500',
        ]);

        $oldAttachments = Attachment::where('attachment_type', 'task')
            ->where('entity_id', $task->id)
            ->get();

        foreach ($oldAttachments as $oldAttachment) {
            if (!empty($oldAttachment->file_path) && Storage::disk('public')->exists($oldAttachment->file_path)) {
                Storage::disk('public')->delete($oldAttachment->file_path);
            }
            $oldAttachment->delete();
        }

        $path = $request->file('file')->store('task-documents', 'public');

        Attachment::create([
            'file_path' => $path,
            'attachment_type' => 'task',
            'entity_id' => $task->id,
            'notes' => $request->input('notes'),
        ]);

        $task->refresh()->load('attachments');
        $latestAttachment = $task->attachments->sortByDesc('id')->first();
        $attachmentUrl = $latestAttachment ? route('engineer.tasks.document.view', $latestAttachment->id) : null;

        if ($isAjax) {
            return response()->json([
                'success' => true,
                'message' => 'ØªÙ… Ø±ÙØ¹ ØªÙˆØ«ÙŠÙ‚ Ø§Ù„Ù…Ù‡Ù…Ø© Ø¨Ù†Ø¬Ø§Ø­.',
                'task_id' => $task->id,
                'attachment_url' => $attachmentUrl,
            ]);
        }

        return redirect()->back()
            ->with('success', 'تم رفع توثيق المهمة بنجاح.')
            ->with('engineer_tab', 'tasks');
    }

    public function viewTaskDocumentation($attachmentId)
    {
        $attachment = Attachment::where('id', $attachmentId)
            ->where('attachment_type', 'task')
            ->firstOrFail();

        if (empty($attachment->file_path) || !Storage::disk('public')->exists($attachment->file_path)) {
            abort(404, 'Ã˜Â§Ã™â€žÃ™â€¦Ã™â€žÃ™Â Ã˜ÂºÃ™Å Ã˜Â± Ã™â€¦Ã™Ë†Ã˜Â¬Ã™Ë†Ã˜Â¯.');
        }

        return response()->file(Storage::disk('public')->path($attachment->file_path));
    }

    public function storeSiteActivityTask(Request $request, $site_id)
    {
        $engineer = $request->user();
        if (!$engineer || $engineer->role !== 'engineer') {
            abort(403);
        }

        $validated = $request->validate([
            'activity_type' => 'required|in:routine,emergency,other',
            'other_activity_name' => 'nullable|required_if:activity_type,other|string|max:120',
            'activity_note' => 'nullable|string|max:2000',
        ], [
            'activity_type.required' => 'Ã™Å Ã˜Â±Ã˜Â¬Ã™â€° Ã˜Â§Ã˜Â®Ã˜ÂªÃ™Å Ã˜Â§Ã˜Â± Ã™â€ Ã™Ë†Ã˜Â¹ Ã˜Â§Ã™â€žÃ™â€ Ã˜Â´Ã˜Â§Ã˜Â·.',
            'activity_type.in' => 'Ã™â€ Ã™Ë†Ã˜Â¹ Ã˜Â§Ã™â€žÃ™â€ Ã˜Â´Ã˜Â§Ã˜Â· Ã˜ÂºÃ™Å Ã˜Â± Ã˜ÂµÃ˜Â§Ã™â€žÃ˜Â­.',
            'other_activity_name.required_if' => 'Ã™Å Ã˜Â±Ã˜Â¬Ã™â€° Ã˜Â¥Ã˜Â¯Ã˜Â®Ã˜Â§Ã™â€ž Ã˜Â§Ã˜Â³Ã™â€¦ Ã˜Â§Ã™â€žÃ™â€ Ã˜Â´Ã˜Â§Ã˜Â· Ã˜Â¹Ã™â€ Ã˜Â¯ Ã˜Â§Ã˜Â®Ã˜ÂªÃ™Å Ã˜Â§Ã˜Â± "Ã˜Â£Ã˜Â®Ã˜Â±Ã™â€°".',
        ]);

        $site = Site::with('customer')->findOrFail($site_id);

        $areaIds = $engineer->workAreas()
            ->pluck('work_areas.id')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->values();

        if ($areaIds->isEmpty() && !empty($engineer->work_area_id)) {
            $areaIds = collect([(int) $engineer->work_area_id]);
        }

        if ($areaIds->isEmpty()) {
            $areaIds = Task::query()
                ->where('engineer_id', $engineer->id)
                ->whereNotNull('site_id')
                ->with('site:id,work_area_id')
                ->get()
                ->pluck('site.work_area_id')
                ->filter()
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values();
        }

        if ($areaIds->isEmpty()) {
            return redirect()->back()
                ->with('error', 'Ã™â€žÃ˜Â§ Ã˜ÂªÃ™Ë†Ã˜Â¬Ã˜Â¯ Ã™â€¦Ã™â€ Ã˜Â·Ã™â€šÃ˜Â© Ã˜Â¹Ã™â€¦Ã™â€ž Ã™â€¦Ã˜Â³Ã™â€ Ã˜Â¯Ã˜Â© Ã™â€žÃ™Æ’ Ã˜Â­Ã˜Â§Ã™â€žÃ™Å Ã˜Â§Ã™â€¹.')
                ->with('engineer_tab', 'sites');
        }

        if (!$areaIds->contains((int) $site->work_area_id)) {
            return redirect()->back()
                ->with('error', 'Ã™â€žÃ˜Â§ Ã™Å Ã™â€¦Ã™Æ’Ã™â€ Ã™Æ’ Ã˜ÂªÃ˜Â³Ã˜Â¬Ã™Å Ã™â€ž Ã™â€ Ã˜Â´Ã˜Â§Ã˜Â· Ã™â€žÃ™â€¡Ã˜Â°Ã˜Â§ Ã˜Â§Ã™â€žÃ™â€¦Ã™Ë†Ã™â€šÃ˜Â¹ Ã™â€žÃ˜Â£Ã™â€ Ã™â€¡ Ã˜Â®Ã˜Â§Ã˜Â±Ã˜Â¬ Ã™â€ Ã˜Â·Ã˜Â§Ã™â€š Ã™â€¦Ã™Ë†Ã˜Â§Ã™â€šÃ˜Â¹Ã™Æ’ Ã˜Â§Ã™â€žÃ™â€¦Ã˜Â³Ã™â€ Ã˜Â¯Ã˜Â©.')
                ->with('engineer_tab', 'sites');
        }

        $activityType = (string) ($validated['activity_type'] ?? 'routine');
        $otherActivityName = trim((string) ($validated['other_activity_name'] ?? ''));
        $activityNote = trim((string) ($validated['activity_note'] ?? ''));

        $taskType = 'visit';
        $priorityLevel = 'medium';
        $activityLabel = 'Ã˜Â²Ã™Å Ã˜Â§Ã˜Â±Ã˜Â© Ã˜Â¯Ã™Ë†Ã˜Â±Ã™Å Ã˜Â©';
        $emergencyVisitKind = null;
        $emergencyVisitNumber = null;
        $emergencyDetails = null;

        if ($activityType === 'emergency') {
            $taskType = 'emergency';
            $priorityLevel = 'urgent';
            $activityLabel = 'Ã˜Â·Ã™Ë†Ã˜Â§Ã˜Â±Ã˜Â¦';
            $emergencyVisitKind = 'independent';
            $emergencyVisitNumber = (int) Task::query()
                ->where('customer_id', $site->customer_id)
                ->where('site_id', $site->id)
                ->where('task_type', 'emergency')
                ->where('emergency_visit_kind', 'independent')
                ->count() + 1;
            $emergencyDetails = $activityNote !== ''
                ? $activityNote
                : 'Ã˜Â¨Ã™â€žÃ˜Â§Ã˜Âº Ã˜Â·Ã™Ë†Ã˜Â§Ã˜Â±Ã˜Â¦ Ã™â€¦Ã™Å Ã˜Â¯Ã˜Â§Ã™â€ Ã™Å  Ã™â€¦Ã˜Â³Ã˜Â¬Ã™â€ž Ã˜Â¨Ã™Ë†Ã˜Â§Ã˜Â³Ã˜Â·Ã˜Â© Ã˜Â§Ã™â€žÃ™â€¦Ã™â€¡Ã™â€ Ã˜Â¯Ã˜Â³.';
        } elseif ($activityType === 'other') {
            $taskType = 'general';
            $priorityLevel = 'medium';
            $activityLabel = $otherActivityName;
        }

        $description = 'Ã˜ÂªÃ˜Â³Ã˜Â¬Ã™Å Ã™â€ž Ã™â€ Ã˜Â´Ã˜Â§Ã˜Â· Ã™â€¦Ã™Ë†Ã™â€šÃ˜Â¹ Ã˜Â¨Ã™Ë†Ã˜Â§Ã˜Â³Ã˜Â·Ã˜Â© Ã˜Â§Ã™â€žÃ™â€¦Ã™â€¡Ã™â€ Ã˜Â¯Ã˜Â³: ' . $activityLabel;
        if ($activityNote !== '') {
            $description .= PHP_EOL . 'Ã™â€¦Ã™â€žÃ˜Â§Ã˜Â­Ã˜Â¸Ã˜Â§Ã˜Âª: ' . $activityNote;
        }

        $payload = [
            'task_scope' => 'customer',
            'task_type' => $taskType,
            'priority_level' => $priorityLevel,
            'customer_id' => $site->customer_id,
            'site_id' => $site->id,
            'engineer_id' => $engineer->id,
            'engineer_ids' => json_encode([(int) $engineer->id]),
            'description' => $description,
            'scheduled_date' => now()->toDateString(),
            'requires_documentation' => true,
            'status' => 'progress',
            'execution_stage' => 'assigned',
            'last_progress_at' => now(),
        ];

        if ($taskType === 'emergency') {
            $payload['emergency_visit_kind'] = $emergencyVisitKind;
            $payload['emergency_visit_number'] = $emergencyVisitNumber;
            $payload['emergency_details'] = $emergencyDetails;
        }

        Task::create($payload);

        return redirect()->back()
            ->with('success', 'Ã˜ÂªÃ™â€¦ Ã˜ÂªÃ˜Â³Ã˜Â¬Ã™Å Ã™â€ž Ã˜Â§Ã™â€žÃ™â€ Ã˜Â´Ã˜Â§Ã˜Â· "' . $activityLabel . '" Ã™Ë†Ã˜ÂªÃ˜Â­Ã™Ë†Ã™Å Ã™â€žÃ™â€¡ Ã˜Â¥Ã™â€žÃ™â€° Ã™â€¦Ã™â€¡Ã™â€¦Ã˜Â© Ã˜Â¨Ã™â€ Ã˜Â¬Ã˜Â§Ã˜Â­.')
            ->with('engineer_tab', 'sites');
    }

    public function startManualTask($site_id)
    {
        $site = Site::findOrFail($site_id);

        $pendingTask = Task::where('engineer_id', auth()->id())
            ->where('site_id', $site_id)
            ->where('status', 'pending')
            ->first();

        if ($pendingTask) {
            $pendingTask->update([
                'status' => 'progress',
                'execution_stage' => 'in_progress',
                'started_at' => $pendingTask->started_at ?: now(),
                'last_progress_at' => now(),
            ]);

            return redirect()->back()->with('success', 'Ã˜ÂªÃ™â€¦ Ã˜Â§Ã˜Â³Ã˜ÂªÃ˜Â¦Ã™â€ Ã˜Â§Ã™Â Ã˜Â§Ã™â€žÃ˜Â¹Ã™â€¦Ã™â€ž! Ã˜Â§Ã™â€žÃ™â€¦Ã™â€¡Ã™â€¦Ã˜Â© Ã˜Â§Ã™â€žÃ˜Â¢Ã™â€  Ã˜Â¶Ã™â€¦Ã™â€  Ã™â€šÃ˜Â§Ã˜Â¦Ã™â€¦Ã˜Â© Ã˜Â§Ã™â€žÃ˜ÂªÃ™â€ Ã™ÂÃ™Å Ã˜Â°.')->with('engineer_tab', 'sites');
        }

        $existingTask = Task::where('engineer_id', auth()->id())
            ->where('site_id', $site_id)
            ->where('status', 'progress')
            ->first();

        if ($existingTask) {
            return redirect()->back()->with('error', 'Ã™Å Ã™Ë†Ã˜Â¬Ã˜Â¯ Ã™â€žÃ˜Â¯Ã™Å Ã™Æ’ Ã™â€¦Ã™â€¡Ã™â€¦Ã˜Â© Ã™â€šÃ™Å Ã˜Â¯ Ã˜Â§Ã™â€žÃ˜ÂªÃ™â€ Ã™ÂÃ™Å Ã˜Â° Ã™ÂÃ™Å  Ã™â€¡Ã˜Â°Ã˜Â§ Ã˜Â§Ã™â€žÃ™â€¦Ã™Ë†Ã™â€šÃ˜Â¹ Ã˜Â¨Ã˜Â§Ã™â€žÃ™ÂÃ˜Â¹Ã™â€ž.')->with('engineer_tab', 'sites');
        }

        Task::create([
            'task_scope' => 'customer',
            'engineer_id' => auth()->id(),
            'engineer_ids' => json_encode([auth()->id()]),
            'site_id' => $site->id,
            'customer_id' => $site->customer_id,
            'task_type' => 'visit',
            'priority_level' => 'medium',
            'requires_documentation' => true,
            'status' => 'progress',
            'execution_stage' => 'assigned',
            'description' => 'Ã˜Â²Ã™Å Ã˜Â§Ã˜Â±Ã˜Â© Ã˜ÂµÃ™Å Ã˜Â§Ã™â€ Ã˜Â© (Ã˜ÂªÃ™â€¦ Ã˜Â§Ã˜Â®Ã˜ÂªÃ™Å Ã˜Â§Ã˜Â± Ã˜Â§Ã™â€žÃ™â€¦Ã™Ë†Ã™â€šÃ˜Â¹ Ã™Å Ã˜Â¯Ã™Ë†Ã™Å Ã™â€¹Ã˜Â§ Ã™â€¦Ã™â€  Ã™â€šÃ˜Â¨Ã™â€ž Ã˜Â§Ã™â€žÃ™â€¦Ã™â€¡Ã™â€ Ã˜Â¯Ã˜Â³).',
        ]);

        return redirect()->back()->with('success', 'Ã˜ÂªÃ™â€¦ Ã˜ÂªÃ˜Â³Ã˜Â¬Ã™Å Ã™â€ž Ã™Ë†Ã˜Â¬Ã™â€¡Ã˜ÂªÃ™Æ’ Ã˜Â¨Ã™â€ Ã˜Â¬Ã˜Â§Ã˜Â­Ã˜Å’ Ã™Ë†Ã˜ÂªÃ™â€¦ Ã˜Â¥Ã™â€ Ã˜Â´Ã˜Â§Ã˜Â¡ Ã™â€¦Ã™â€¡Ã™â€¦Ã˜Â© Ã˜ÂªÃ™â€ Ã™ÂÃ™Å Ã˜Â° Ã˜Â¬Ã˜Â¯Ã™Å Ã˜Â¯Ã˜Â© Ã™â€žÃ™Æ’.')->with('engineer_tab', 'sites');
    }

    private function resolveTrackingScheduleState(): array
    {
        $now = now(config('app.timezone'));
        $currentTime = $now->format('H:i:s');
        $dayOfWeek = (int) $now->dayOfWeek;

        $base = [
            'is_configured' => false,
            'is_active_now' => false,
            'is_day_enabled' => false,
            'day_of_week' => $dayOfWeek,
            'start_time' => null,
            'end_time' => null,
            'current_time' => $currentTime,
        ];

        if (!Schema::hasTable('engineer_tracking_schedules')) {
            return $base;
        }

        $schedule = EngineerTrackingSchedule::query()
            ->where('day_of_week', $dayOfWeek)
            ->first();

        if (!$schedule) {
            return $base;
        }

        $start = $schedule->start_time ? substr((string) $schedule->start_time, 0, 8) : null;
        $end = $schedule->end_time ? substr((string) $schedule->end_time, 0, 8) : null;
        $isDayEnabled = (bool) $schedule->is_enabled;

        $isActiveNow = false;
        if ($isDayEnabled && $start && $end) {
            $isActiveNow = $this->isWithinScheduleWindow($currentTime, $start, $end);
        }

        return [
            'is_configured' => true,
            'is_active_now' => $isActiveNow,
            'is_day_enabled' => $isDayEnabled,
            'day_of_week' => $dayOfWeek,
            'start_time' => $start,
            'end_time' => $end,
            'current_time' => $currentTime,
        ];
    }

    private function isWithinScheduleWindow(string $currentTime, string $startTime, string $endTime): bool
    {
        if ($startTime === $endTime) {
            return true;
        }

        if (strcmp($startTime, $endTime) < 0) {
            return strcmp($currentTime, $startTime) >= 0 && strcmp($currentTime, $endTime) <= 0;
        }

        return strcmp($currentTime, $startTime) >= 0 || strcmp($currentTime, $endTime) <= 0;
    }

    private function priorityRank(?string $priority): int
    {
        return match ($priority) {
            'urgent' => 4,
            'high' => 3,
            'medium' => 2,
            'low' => 1,
            default => 0,
        };
    }

    private function classifyContractStatusLikeManager(
        $contractStart,
        $contractEnd,
        Carbon $now,
        int $newDays,
        int $expiringDays
    ): ?string {
        if (blank($contractStart) || blank($contractEnd)) {
            return null;
        }

        try {
            $start = Carbon::parse($contractStart);
            $end = Carbon::parse($contractEnd);
        } catch (\Throwable $exception) {
            return null;
        }

        if ($end->isPast()) {
            return 'expired';
        }

        if ($end->isFuture() && $now->diffInDays($end) <= $expiringDays) {
            return 'expiring';
        }

        if ($start->isPast() && $start->diffInDays($now) <= $newDays) {
            return 'new';
        }

        return 'active';
    }

    private function blockedReasonOptions(): array
    {
        return [
            'site_closed' => 'Ã˜Â§Ã™â€žÃ™â€¦Ã™Ë†Ã™â€šÃ˜Â¹ Ã™â€¦Ã˜ÂºÃ™â€žÃ™â€š',
            'no_access' => 'Ã™â€žÃ˜Â§ Ã™Å Ã™Ë†Ã˜Â¬Ã˜Â¯ Ã˜ÂªÃ˜ÂµÃ˜Â±Ã™Å Ã˜Â­ Ã˜Â¯Ã˜Â®Ã™Ë†Ã™â€ž',
            'customer_no_response' => 'Ã˜Â§Ã™â€žÃ˜Â¹Ã™â€¦Ã™Å Ã™â€ž Ã™â€žÃ˜Â§ Ã™Å Ã˜Â±Ã˜Â¯',
            'missing_parts' => 'Ã™â€šÃ˜Â·Ã˜Â¹Ã˜Â© Ã˜ÂºÃ™Å Ã˜Â± Ã™â€¦Ã˜ÂªÃ™Ë†Ã™ÂÃ˜Â±Ã˜Â©',
            'bigger_fault' => 'Ã˜Â§Ã™â€žÃ˜Â¹Ã˜Â·Ã™â€ž Ã˜Â£Ã™Æ’Ã˜Â¨Ã˜Â± Ã™â€¦Ã™â€  Ã˜Â§Ã™â€žÃ™â€¦Ã˜ÂªÃ™Ë†Ã™â€šÃ˜Â¹',
            'customer_requested_delay' => 'Ã˜ÂªÃ˜Â£Ã˜Â¬Ã™Å Ã™â€ž Ã˜Â¨Ã˜Â·Ã™â€žÃ˜Â¨ Ã˜Â§Ã™â€žÃ˜Â¹Ã™â€¦Ã™Å Ã™â€ž',
            'safety_risk' => 'Ã˜Â®Ã˜Â·Ã˜Â± Ã˜Â³Ã™â€žÃ˜Â§Ã™â€¦Ã˜Â©',
            'missing_information' => 'Ã˜Â¨Ã™Å Ã˜Â§Ã™â€ Ã˜Â§Ã˜Âª Ã˜Â§Ã™â€žÃ™â€¦Ã™Ë†Ã™â€šÃ˜Â¹ Ã˜ÂºÃ™Å Ã˜Â± Ã™â€¦Ã™Æ’Ã˜ÂªÃ™â€¦Ã™â€žÃ˜Â©',
        ];
    }

    private function executionStageOptions(): array
    {
        return [
            'assigned' => 'Ã™â€¦Ã™ÂÃ˜Â³Ã™â€ Ã˜Â¯Ã˜Â©',
            'acknowledged' => 'Ã˜ÂªÃ™â€¦ Ã˜Â§Ã™â€žÃ˜Â§Ã˜Â³Ã˜ÂªÃ™â€žÃ˜Â§Ã™â€¦',
            'on_route' => 'Ã™ÂÃ™Å  Ã˜Â§Ã™â€žÃ˜Â·Ã˜Â±Ã™Å Ã™â€š',
            'arrived' => 'Ã™Ë†Ã˜ÂµÃ™â€žÃ˜Âª Ã™â€žÃ™â€žÃ™â€¦Ã™Ë†Ã™â€šÃ˜Â¹',
            'in_progress' => 'Ã˜Â¬Ã˜Â§Ã˜Â±Ã™Â Ã˜Â§Ã™â€žÃ˜ÂªÃ™â€ Ã™ÂÃ™Å Ã˜Â°',
            'waiting_customer' => 'Ã˜Â¨Ã˜Â§Ã™â€ Ã˜ÂªÃ˜Â¸Ã˜Â§Ã˜Â± Ã˜Â§Ã™â€žÃ˜Â¹Ã™â€¦Ã™Å Ã™â€ž',
            'blocked' => 'Ã™â€¦Ã˜ÂªÃ™Ë†Ã™â€šÃ™Â Ã˜Â¨Ã˜Â³Ã˜Â¨Ã˜Â¨ Ã˜Â¹Ã˜Â§Ã˜Â¦Ã™â€š',
            'completed' => 'Ã˜ÂªÃ™â€¦ Ã˜Â§Ã™â€žÃ˜Â¥Ã™â€ Ã˜Â¬Ã˜Â§Ã˜Â²',
        ];
    }

    private function applyExecutionStage(Task $task, string $stage, Carbon $now): void
    {
        $task->execution_stage = $stage;

        if ($stage === 'acknowledged') {
            $task->acknowledged_at = $task->acknowledged_at ?: $now;
        }

        if ($stage === 'on_route') {
            $task->acknowledged_at = $task->acknowledged_at ?: $now;
            $task->on_route_at = $task->on_route_at ?: $now;
        }

        if ($stage === 'arrived') {
            $task->acknowledged_at = $task->acknowledged_at ?: $now;
            $task->on_route_at = $task->on_route_at ?: $now;
            $task->arrived_at = $task->arrived_at ?: $now;
        }

        if (in_array($stage, ['in_progress', 'waiting_customer', 'blocked', 'completed'])) {
            $task->acknowledged_at = $task->acknowledged_at ?: $now;
            $task->on_route_at = $task->on_route_at ?: $now;
            $task->arrived_at = $task->arrived_at ?: $now;
            $task->started_at = $task->started_at ?: $now;
        }

        if ($stage === 'blocked') {
            $task->paused_at = $now;
        }

        if ($stage === 'completed') {
            $task->status = 'done';
            $task->completed_at = $task->completed_at ?: $now;
        }
    }
}

