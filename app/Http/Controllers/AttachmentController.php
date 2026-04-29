<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attachment;
use App\Models\Customer;
use App\Models\Site;
use App\Models\Task;
use App\Models\Visit;
use App\Services\StorageQuotaService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    // Build attachment listing details with readable related-entity context.
    public function index()
    {
        $quotaStats = app(StorageQuotaService::class)->getStats();
        $attachments = Attachment::latest()->get();

        $customerIds = $attachments->where('attachment_type', 'customer')->pluck('entity_id')->unique()->values();
        $siteIds = $attachments->where('attachment_type', 'site')->pluck('entity_id')->unique()->values();
        $visitIds = $attachments->where('attachment_type', 'visit')->pluck('entity_id')->unique()->values();
        $taskIds = $attachments->where('attachment_type', 'task')->pluck('entity_id')->unique()->values();

        $customersMap = Customer::whereIn('id', $customerIds)->get()->keyBy('id');
        $sitesMap = Site::with('customer')->whereIn('id', $siteIds)->get()->keyBy('id');
        $visitsMap = Visit::with(['site.customer'])->whereIn('id', $visitIds)->get()->keyBy('id');
        $tasksMap = Task::with(['customer', 'site.customer', 'engineer'])->whereIn('id', $taskIds)->get()->keyBy('id');

        $attachments->transform(function ($attachment) use ($customersMap, $sitesMap, $visitsMap, $tasksMap) {
            $attachment->entity_name = 'Unknown';
            $attachment->entity_sub = '-';
            $attachment->entity_context = '';
            $attachment->display_notes = trim((string) $attachment->notes);
            if ($attachment->display_notes === '') {
                $attachment->display_notes = null;
            }

            if ($attachment->attachment_type === 'customer') {
                $customer = $customersMap->get($attachment->entity_id);
                if ($customer) {
                    $attachment->entity_name = $customer->name;
                    $attachment->entity_sub = $customer->unified_number ?: ($customer->phone ?: '-');
                }
                if (!$attachment->display_notes) {
                    $attachment->display_notes = 'Customer attachment record.';
                }
            } elseif ($attachment->attachment_type === 'site') {
                $site = $sitesMap->get($attachment->entity_id);
                if ($site) {
                    $attachment->entity_name = $site->site_name;
                    $attachment->entity_sub = $site->customer->name ?? '-';
                }
                if (!$attachment->display_notes) {
                    $attachment->display_notes = 'Site attachment record.';
                }
            } elseif ($attachment->attachment_type === 'visit') {
                $visit = $visitsMap->get($attachment->entity_id);
                if ($visit) {
                    $attachment->entity_name = ($visit->site->site_name ?? 'Unnamed site') . ' - Visit #' . $visit->visit_number;
                    $attachment->entity_sub = ($visit->site->customer->name ?? '-') . ' | ' . $visit->scheduled_date;
                }
                if (!$attachment->display_notes) {
                    $attachment->display_notes = 'Field visit documentation.';
                }
            } elseif ($attachment->attachment_type === 'task') {
                $task = $tasksMap->get($attachment->entity_id);
                if ($task) {
                    $taskTypeLabel = match ($task->task_type) {
                        'visit' => 'Routine visit',
                        'emergency' => 'Emergency',
                        'general' => 'General task',
                        default => 'Extra visit',
                    };

                    $taskStatusLabel = match ($task->status) {
                        'done' => 'Completed',
                        'pending' => 'Pending / Stopped',
                        'canceled' => 'Canceled',
                        default => 'In progress',
                    };

                    $siteName = optional($task->site)->site_name ?: ('Task #' . $task->id);
                    $customerName = optional(optional($task->site)->customer)->name
                        ?: (optional($task->customer)->name ?: 'Unknown customer');
                    $engineerName = optional($task->engineer)->name ?: 'Unknown engineer';

                    $attachment->entity_name = $siteName;
                    $attachment->entity_sub = 'Task #' . $task->id . ' | ' . $customerName;
                    $attachment->entity_context = $taskTypeLabel . ' | ' . $taskStatusLabel . ' | Engineer: ' . $engineerName;

                    if (!$attachment->display_notes) {
                        $description = trim((string) $task->description);
                        $attachment->display_notes = $description !== ''
                            ? Str::limit(preg_replace('/\s+/', ' ', $description), 140)
                            : ('Task documentation: ' . $taskTypeLabel . '.');
                    }
                } else {
                    $attachment->entity_name = 'Deleted task';
                    $attachment->entity_sub = 'Task ID: ' . $attachment->entity_id;
                    if (!$attachment->display_notes) {
                        $attachment->display_notes = 'Task attachment with missing task reference.';
                    }
                }
            } elseif (!$attachment->display_notes) {
                $attachment->display_notes = 'No description provided for this attachment.';
            }

            return $attachment;
        });

        $counts = [
            'total' => $attachments->count(),
            'customer' => $attachments->where('attachment_type', 'customer')->count(),
            'site' => $attachments->where('attachment_type', 'site')->count(),
            'visit' => $attachments->where('attachment_type', 'visit')->count(),
            'task' => $attachments->where('attachment_type', 'task')->count(),
        ];

        return view('manager.attachments', compact('attachments', 'counts', 'quotaStats'));
    }

    public function create()
    {
        $quotaStats = app(StorageQuotaService::class)->getStats();
        $customers = Customer::orderBy('name')->get();
        $sites = Site::with('customer')->orderBy('site_name')->get();
        $visits = Visit::where('is_completed', true)
            ->with('site.customer')
            ->orderByDesc('scheduled_date')
            ->get();

        return view('manager.create_attachment', compact('customers', 'sites', 'visits', 'quotaStats'));
    }

    // Ø­ÙØ¸ Ø§Ù„Ù…Ù„Ù
    public function store(Request $request)
    {
        $quotaService = app(StorageQuotaService::class);
        $returnTo = $request->input('return_to');

        $request->validate([
            'attachment_type' => 'required|in:customer,site,visit',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $type = $request->attachment_type;
        $entityId = $request->input('entity_id_' . $type);

        if (!$entityId) {
            return back()->with('error', 'ÙŠØ±Ø¬Ù‰ ØªØ­Ø¯ÙŠØ¯ Ø§Ù„Ø¹Ù…ÙŠÙ„ Ø£Ùˆ Ø§Ù„Ù…ÙˆÙ‚Ø¹ Ø£Ùˆ Ø§Ù„Ø²ÙŠØ§Ø±Ø©.');
        }

        $incomingBytes = (int) optional($request->file('file'))->getSize();
        if (!$quotaService->ensureCapacity($incomingBytes)) {
            return back()->with('error', 'Ù„Ø§ ÙŠÙ…ÙƒÙ† Ø±ÙØ¹ Ø§Ù„Ù…Ù„Ù Ù„Ø£Ù† Ø³Ø¹Ø© Ø§Ù„ØªØ®Ø²ÙŠÙ† Ù…Ù…ØªÙ„Ø¦Ø© Ø£Ùˆ Ù„Ø§ ØªÙƒÙÙŠ Ù„Ù‡Ø°Ø§ Ø§Ù„Ù…Ù„Ù.');
        }

        $path = $request->file('file')->store('attachments', 'public');

        Attachment::create([
            'file_path' => $path,
            'attachment_type' => $type,
            'entity_id' => $entityId,
            'notes' => $request->notes,
        ]);

        if ($returnTo === 'visit_attachments') {
            return redirect()->route('attachments.visits')->with('success', 'ØªÙ… Ø±ÙØ¹ Ø§Ù„Ù…Ù„Ù ÙˆØ£Ø±Ø´ÙØªÙ‡ Ø¨Ù†Ø¬Ø§Ø­ âœ”');
        }

        return redirect()->route('attachments.index')->with('success', 'ØªÙ… Ø±ÙØ¹ Ø§Ù„Ù…Ù„Ù ÙˆØ£Ø±Ø´ÙØªÙ‡ Ø¨Ù†Ø¬Ø§Ø­ âœ”');
    }

    // ÙØªØ­ ØµÙØ­Ø© Ø¹Ø±Ø¶ Ø§Ù„Ù…Ù„Ù Ø¯Ø§Ø®Ù„ Ø§Ù„Ù†Ø¸Ø§Ù…
    public function show(Attachment $attachment)
    {
        if (empty($attachment->file_path) || !Storage::disk('public')->exists($attachment->file_path)) {
            abort(404, 'Ø§Ù„Ù…Ù„Ù ØºÙŠØ± Ù…ÙˆØ¬ÙˆØ¯.');
        }

        return response()->file(Storage::disk('public')->path($attachment->file_path));
    }

    // ÙØªØ­ ØµÙØ­Ø© Ø§Ù„ØªØ¹Ø¯ÙŠÙ„
    public function edit(Attachment $attachment)
    {
        $customers = Customer::all();
        $sites = Site::where('work_type', '!=', 'maintenance')->get();
        $visits = Visit::where('is_completed', true)->with('site.customer')->get();

        return view('manager.edit_attachment', compact('attachment', 'customers', 'sites', 'visits'));
    }

    // Ø­ÙØ¸ Ø§Ù„ØªØ¹Ø¯ÙŠÙ„Ø§Øª
    public function update(Request $request, Attachment $attachment)
    {
        $request->validate([
            'attachment_type' => 'required|in:customer,site,visit',
        ]);

        $type = $request->attachment_type;
        $entityId = $request->input('entity_id_' . $type);

        if (!$entityId) {
            return back()->with('error', 'ÙŠØ±Ø¬Ù‰ ØªØ­Ø¯ÙŠØ¯ Ø§Ù„Ø§Ø±ØªØ¨Ø§Ø· Ø§Ù„ØµØ­ÙŠØ­.');
        }

        $attachment->update([
            'attachment_type' => $type,
            'entity_id' => $entityId,
            'notes' => $request->notes,
        ]);

        return redirect()->route('attachments.index')->with('success', 'ØªÙ… ØªØ¹Ø¯ÙŠÙ„ Ø¨ÙŠØ§Ù†Ø§Øª Ø§Ù„Ù…Ø±ÙÙ‚ Ø¨Ù†Ø¬Ø§Ø­');
    }

    // Ø¯Ø§Ù„Ø© Ø­Ø°Ù Ø§Ù„Ù…Ø±ÙÙ‚
    public function destroy(Request $request, Attachment $attachment)
    {
        $returnTo = $request->input('return_to');

        // Ø­Ø°Ù Ø§Ù„Ù…Ù„Ù Ø§Ù„ÙØ¹Ù„ÙŠ Ù…Ù† Ù…Ø¬Ù„Ø¯ Ø§Ù„ØªØ®Ø²ÙŠÙ†
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($attachment->file_path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($attachment->file_path);
        }

        // Ø­Ø°Ù Ø§Ù„Ø³Ø¬Ù„ Ù…Ù† Ù‚Ø§Ø¹Ø¯Ø© Ø§Ù„Ø¨ÙŠØ§Ù†Ø§Øª
        $attachment->delete();

        if ($returnTo === 'visit_attachments') {
            return redirect()->route('attachments.visits')->with('success', 'ØªÙ… Ø­Ø°Ù Ø§Ù„Ù…Ø±ÙÙ‚ Ø¨Ù†Ø¬Ø§Ø­.');
        }

        return redirect()->route('attachments.index')->with('success', 'ØªÙ… Ø­Ø°Ù Ø§Ù„Ù…Ø±ÙÙ‚ Ø¨Ù†Ø¬Ø§Ø­.');
    }

   public function visitAttachments()
    {
        $quotaStats = app(StorageQuotaService::class)->getStats();

        // Ø¬Ù„Ø¨ Ø¬Ù…ÙŠØ¹ Ø§Ù„Ù…ÙˆØ§Ù‚Ø¹ Ø§Ù„ØªÙŠ ØªÙ…ØªÙ„Ùƒ Ø²ÙŠØ§Ø±Ø§Øª Ù…ÙƒØªÙ…Ù„Ø©
        $sites = Site::with(['customer', 'visits' => function($query) {
            $query->where('is_completed', true) // Ø§Ù„Ø§Ø¹ØªÙ…Ø§Ø¯ Ø¹Ù„Ù‰ Ø¹Ù…ÙˆØ¯ is_completed
                  ->with('attachments'); // Ø¬Ù„Ø¨ Ø§Ù„Ù…Ø±ÙÙ‚Ø§Øª Ø§Ù„Ø®Ø§ØµØ© Ø¨ÙƒÙ„ Ø²ÙŠØ§Ø±Ø©
        }])
        ->whereHas('visits', function($query) {
            $query->where('is_completed', true); // Ø¥Ø¸Ù‡Ø§Ø± Ø§Ù„Ù…ÙˆØ§Ù‚Ø¹ Ø§Ù„ØªÙŠ Ø¨Ù‡Ø§ Ø²ÙŠØ§Ø±Ø§Øª Ù…ÙƒØªÙ…Ù„Ø© ÙÙ‚Ø·
        })
        ->get();

        return view('manager.visit_attachments', compact('sites', 'quotaStats'));
    }

}
