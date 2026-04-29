<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Site;
use App\Models\Visit;
use App\Models\Attachment;
use App\Services\StorageQuotaService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class VisitController extends Controller
{
   public function index()
    {
        // 1. جلب جميع عقود الصيانة التي ينطبق عليها إنشاء زيارات
        $baseSites = \App\Models\Site::with(['customer', 'visits'])
            ->where('work_type', 'maintenance')
            ->whereNotNull('contract_start')
            ->whereNotNull('contract_end')
            ->where('routine_visits', '>', 0)
            ->latest()
            ->get();

        // 2. خوارزمية التوليد الذكية (إنشاء الزيارات للمواقع التي لا تملك زيارات)
        foreach ($baseSites as $site) {
            
            if ($site->visits->count() == 0) {
                $visitsCount = $site->routine_visits;
                $start = \Carbon\Carbon::parse($site->contract_start);
                $end = \Carbon\Carbon::parse($site->contract_end);

                $firstVisit = $start->copy()->addDays(15);
                $lastVisit = $end->copy()->subMonth();

                if ($firstVisit->greaterThanOrEqualTo($lastVisit)) {
                    $lastVisit = $end->copy()->subDays(5);
                }

                if ($visitsCount == 1) {
                    $middleDate = $start->copy()->addDays($start->diffInDays($end) / 2);
                    \App\Models\Visit::create([
                        'site_id' => $site->id, 
                        'visit_number' => 1, 
                        'scheduled_date' => $middleDate->format('Y-m-d')
                    ]);
                } else {
                    $totalDays = $firstVisit->diffInDays($lastVisit);
                    $interval = $totalDays / ($visitsCount - 1);

                    for ($i = 0; $i < $visitsCount; $i++) {
                        $visitDate = $firstVisit->copy()->addDays(round($interval * $i));
                        \App\Models\Visit::create([
                            'site_id' => $site->id,
                            'visit_number' => $i + 1,
                            'scheduled_date' => $visitDate->format('Y-m-d'),
                            'is_completed' => false
                        ]);
                    }
                }
            }
        }

        // 3. إعادة تحميل المواقع بعد التوليد مع المرفقات
        $sites = \App\Models\Site::with(['customer', 'visits.attachments'])
            ->whereIn('id', $baseSites->pluck('id'))
            ->latest()
            ->get();

        $stats = [
            'total_sites' => $sites->count(),
            'total_visits' => 0,
            'completed' => 0,
            'upcoming' => 0,
        ];

        // 🔴 مصفوفة لتخزين زيارات الشهر الجاري فقط
        $currentMonthStr = \Carbon\Carbon::now()->format('Y-m');
        $currentMonthVisitsList = collect();

        // 4. حساب الإحصائيات وتجهيز زيارات الشهر الجاري
        foreach ($sites as $site) {
            // توحيد العرض: الالتزام بعدد الزيارات التعاقدية فقط (routine_visits)
            $limit = (int) ($site->routine_visits ?? 0);
            $filteredVisits = $site->visits
                ->where('visit_number', '<=', $limit)
                ->sortBy('scheduled_date')
                ->values();

            // حفظ نسخة العرض المفلترة (تلتزم بالحد التعاقدي)
            $site->display_visits = $filteredVisits;

            // حساب الإحصائيات
            $site->total_v = $filteredVisits->count();
            $site->completed_v = $filteredVisits->where('is_completed', true)->count();

            $stats['total_visits'] += $site->total_v;
            $stats['completed'] += $site->completed_v;
            $stats['upcoming'] += ($site->total_v - $site->completed_v);

            // 🔴 فلترة وسحب تفاصيل زيارات هذا الشهر لهذا الموقع 🔴
            $siteCurrentMonthVisits = $filteredVisits->filter(function ($visit) use ($currentMonthStr) {
                return \Carbon\Carbon::parse($visit->scheduled_date)->format('Y-m') === $currentMonthStr;
            });

            foreach($siteCurrentMonthVisits as $v) {
                $currentMonthVisitsList->push((object)[
                    'site_name' => $site->site_name,
                    'customer_name' => $site->customer->name ?? 'غير محدد',
                    'visit_number' => $v->visit_number,
                    'scheduled_date' => $v->scheduled_date,
                    'is_completed' => $v->is_completed,
                    'attachments_count' => $v->attachments->count(),
                    'id' => $v->id
                ]);
            }
        }

        // ترتيب زيارات الشهر تصاعدياً حسب التاريخ الأقرب
        $currentMonthVisitsList = $currentMonthVisitsList->sortBy('scheduled_date');

        // تمرير المتغير الجديد للـ View
        return view('manager.visits', compact('sites', 'stats', 'currentMonthVisitsList'));
    }

    // دالة لتغيير حالة الزيارة (مكتملة / غير مكتملة)
    public function toggleComplete($id)
    {
        $visit = Visit::findOrFail($id);
        $visit->is_completed = !$visit->is_completed;
        $visit->save();

        if (request()->expectsJson() || request()->ajax()) {
            $isOverdue = Carbon::parse($visit->scheduled_date)->lt(Carbon::today()) && !$visit->is_completed;
            return response()->json([
                'message' => 'تم تحديث حالة الزيارة بنجاح ✔',
                'is_completed' => (bool) $visit->is_completed,
                'is_overdue' => $isOverdue,
            ]);
        }

        return redirect()->back()->with('success', 'تم تحديث حالة الزيارة بنجاح ✔');
    }

    public function uploadDocumentation(Request $request, $id)
    {
        $quotaService = app(StorageQuotaService::class);
        $visit = Visit::findOrFail($id);

        if (!$visit->is_completed) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'لا يمكن توثيق زيارة غير مكتملة.',
                ], 422);
            }
            return redirect()->back()->with('error', 'لا يمكن توثيق زيارة غير مكتملة.');
        }

        $request->validate([
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
            'notes' => 'nullable|string|max:500',
        ], [
            'file.required' => 'يرجى اختيار ملف للتوثيق.',
            'file.mimes' => 'الملف يجب أن يكون PDF أو صورة.',
            'file.max' => 'حجم الملف يجب ألا يتجاوز 5 ميجابايت.',
        ]);

        $incomingBytes = (int) optional($request->file('file'))->getSize();
        if (!$quotaService->ensureCapacity($incomingBytes)) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'لا يمكن رفع التوثيق لأن سعة التخزين ممتلئة أو لا تكفي لهذا الملف.',
                ], 422);
            }

            return redirect()->back()->with('error', 'لا يمكن رفع التوثيق لأن سعة التخزين ممتلئة أو لا تكفي لهذا الملف.');
        }

        // استبدال المرفق: حذف كل المرفقات القديمة الخاصة بهذه الزيارة مع الملف من التخزين
        $oldAttachments = Attachment::where('attachment_type', 'visit')
            ->where('entity_id', $visit->id)
            ->get();

        foreach ($oldAttachments as $oldAttachment) {
            if (!empty($oldAttachment->file_path) && Storage::disk('public')->exists($oldAttachment->file_path)) {
                Storage::disk('public')->delete($oldAttachment->file_path);
            }
            $oldAttachment->delete();
        }

        $path = $request->file('file')->store('visit-documents', 'public');

        $newAttachment = Attachment::create([
            'file_path' => $path,
            'attachment_type' => 'visit',
            'entity_id' => $visit->id,
            'notes' => $request->input('notes'),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'تم رفع ملف التوثيق بنجاح.',
                'attachments_count' => $visit->attachments()->count(),
                'attachment_id' => $newAttachment->id,
                'attachment_url' => Storage::url($newAttachment->file_path),
                'attachment_view_url' => route('visits.document.view', $newAttachment->id),
            ]);
        }

        return redirect()->back()->with('success', 'تم رفع ملف التوثيق بنجاح.');
    }

    public function viewDocumentation($attachmentId)
    {
        $attachment = Attachment::where('id', $attachmentId)
            ->where('attachment_type', 'visit')
            ->firstOrFail();

        if (empty($attachment->file_path) || !Storage::disk('public')->exists($attachment->file_path)) {
            abort(404, 'الملف غير موجود.');
        }

        return response()->file(Storage::disk('public')->path($attachment->file_path));
    }
}