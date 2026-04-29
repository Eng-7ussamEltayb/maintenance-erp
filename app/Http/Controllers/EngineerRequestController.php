<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\EngineerRequest;
use App\Models\Site;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;

class EngineerRequestController extends Controller
{
    public function store(Request $request)
    {
        $engineer = $request->user();
        if (!$engineer || $engineer->role !== 'engineer') {
            abort(403);
        }

        [$sites, $customers] = $this->resolveEngineerSitesAndCustomers($engineer);

        $validated = $request->validate([
            'request_scope' => 'required|in:customer,site,general',
            'customer_id' => 'nullable|integer|exists:customers,id',
            'site_id' => 'nullable|integer|exists:sites,id',
            'title' => 'required|string|max:160',
            'description' => 'required|string|max:5000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'request_scope.required' => 'يرجى تحديد نوع الطلب.',
            'title.required' => 'يرجى كتابة عنوان الطلب.',
            'description.required' => 'يرجى كتابة تفاصيل الطلب.',
            'image.image' => 'الملف المرفق يجب أن يكون صورة.',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 5MB.',
        ]);

        $scope = (string) $validated['request_scope'];
        $customerId = isset($validated['customer_id']) ? (int) $validated['customer_id'] : null;
        $siteId = isset($validated['site_id']) ? (int) $validated['site_id'] : null;

        if ($scope === 'customer' && !$customerId) {
            throw ValidationException::withMessages([
                'customer_id' => 'يرجى اختيار العميل المرتبط بالطلب.',
            ]);
        }

        if ($scope === 'site' && !$siteId) {
            throw ValidationException::withMessages([
                'site_id' => 'يرجى اختيار الموقع المرتبط بالطلب.',
            ]);
        }

        if ($customerId && !$customers->pluck('id')->contains($customerId)) {
            throw ValidationException::withMessages([
                'customer_id' => 'العميل المحدد ليس ضمن مواقعك المسندة.',
            ]);
        }

        $selectedSite = null;
        if ($siteId) {
            $selectedSite = $sites->firstWhere('id', $siteId);
            if (!$selectedSite) {
                throw ValidationException::withMessages([
                    'site_id' => 'الموقع المحدد ليس ضمن نطاق عملك.',
                ]);
            }
        }

        if ($scope === 'general') {
            $customerId = null;
            $siteId = null;
        } elseif ($scope === 'customer') {
            $siteId = null;
        } elseif ($scope === 'site' && $selectedSite) {
            $customerId = (int) $selectedSite->customer_id;
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('engineer-requests', 'public');
        }

        $createdRequest = EngineerRequest::create([
            'engineer_id' => $engineer->id,
            'request_scope' => $scope,
            'customer_id' => $customerId,
            'site_id' => $siteId,
            'title' => trim((string) $validated['title']),
            'description' => trim((string) $validated['description']),
            'image_path' => $imagePath,
            'status' => 'pending',
        ]);
        $createdRequest->load(['customer', 'site']);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'request_item' => $this->toRequestPayload($createdRequest),
                'message' => 'تم إرسال الطلب بنجاح.',
            ]);
        }

        return redirect()
            ->route('engineer.dashboard')
            ->with('success', 'تم إرسال الطلب بنجاح.');
    }

    public function update(Request $request, EngineerRequest $engineerRequest)
    {
        $engineer = $request->user();
        if (!$engineer || $engineer->role !== 'engineer') {
            abort(403);
        }

        if ((int) $engineerRequest->engineer_id !== (int) $engineer->id) {
            abort(403);
        }

        if ((string) $engineerRequest->status !== 'pending') {
            $message = 'لا يمكن تعديل الطلب بعد بدء معالجته من الإدارة.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()->back()->with('error', $message);
        }

        [$sites, $customers] = $this->resolveEngineerSitesAndCustomers($engineer);

        $validated = $request->validate([
            'request_scope' => 'required|in:customer,site,general',
            'customer_id' => 'nullable|integer|exists:customers,id',
            'site_id' => 'nullable|integer|exists:sites,id',
            'title' => 'required|string|max:160',
            'description' => 'required|string|max:5000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'request_scope.required' => 'يرجى تحديد نوع الطلب.',
            'title.required' => 'يرجى كتابة عنوان الطلب.',
            'description.required' => 'يرجى كتابة تفاصيل الطلب.',
            'image.image' => 'الملف المرفق يجب أن يكون صورة.',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 5MB.',
        ]);

        $scope = (string) $validated['request_scope'];
        $customerId = isset($validated['customer_id']) ? (int) $validated['customer_id'] : null;
        $siteId = isset($validated['site_id']) ? (int) $validated['site_id'] : null;

        if ($scope === 'customer' && !$customerId) {
            throw ValidationException::withMessages([
                'customer_id' => 'يرجى اختيار العميل المرتبط بالطلب.',
            ]);
        }

        if ($scope === 'site' && !$siteId) {
            throw ValidationException::withMessages([
                'site_id' => 'يرجى اختيار الموقع المرتبط بالطلب.',
            ]);
        }

        if ($customerId && !$customers->pluck('id')->contains($customerId)) {
            throw ValidationException::withMessages([
                'customer_id' => 'العميل المحدد ليس ضمن مواقعك المسندة.',
            ]);
        }

        $selectedSite = null;
        if ($siteId) {
            $selectedSite = $sites->firstWhere('id', $siteId);
            if (!$selectedSite) {
                throw ValidationException::withMessages([
                    'site_id' => 'الموقع المحدد ليس ضمن نطاق عملك.',
                ]);
            }
        }

        if ($scope === 'general') {
            $customerId = null;
            $siteId = null;
        } elseif ($scope === 'customer') {
            $siteId = null;
        } elseif ($scope === 'site' && $selectedSite) {
            $customerId = (int) $selectedSite->customer_id;
        }

        if ($request->hasFile('image')) {
            if (!empty($engineerRequest->image_path) && Storage::disk('public')->exists($engineerRequest->image_path)) {
                Storage::disk('public')->delete($engineerRequest->image_path);
            }
            $engineerRequest->image_path = $request->file('image')->store('engineer-requests', 'public');
        }

        $engineerRequest->request_scope = $scope;
        $engineerRequest->customer_id = $customerId;
        $engineerRequest->site_id = $siteId;
        $engineerRequest->title = trim((string) $validated['title']);
        $engineerRequest->description = trim((string) $validated['description']);
        $engineerRequest->save();
        $engineerRequest->refresh()->load(['customer', 'site']);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'request_item' => $this->toRequestPayload($engineerRequest),
                'message' => 'تم تعديل الطلب بنجاح.',
            ]);
        }

        return redirect()
            ->route('engineer.dashboard')
            ->with('success', 'تم تعديل الطلب بنجاح.');
    }

    private function toRequestPayload(EngineerRequest $requestItem): array
    {
        $adminResponse = trim((string) (
            $requestItem->admin_response
            ?? $requestItem->response_note
            ?? $requestItem->manager_reply
            ?? $requestItem->manager_note
            ?? ''
        ));

        return [
            'id' => (int) $requestItem->id,
            'request_scope' => (string) ($requestItem->request_scope ?? 'general'),
            'title' => (string) ($requestItem->title ?? ''),
            'description' => (string) ($requestItem->description ?? ''),
            'status' => (string) ($requestItem->status ?? 'pending'),
            'customer_id' => $requestItem->customer_id ? (int) $requestItem->customer_id : null,
            'site_id' => $requestItem->site_id ? (int) $requestItem->site_id : null,
            'customer_name' => (string) (optional($requestItem->customer)->name ?? ''),
            'site_name' => (string) (optional($requestItem->site)->site_name ?? ''),
            'created_at' => (string) optional($requestItem->created_at)->format('Y-m-d H:i'),
            'image_url' => $requestItem->image_path ? Storage::url($requestItem->image_path) : null,
            'admin_response' => $adminResponse,
        ];
    }

    private function resolveEngineerSitesAndCustomers(User $engineer): array
    {
        $areaIds = $engineer->workAreas()
            ->pluck('work_areas.id')
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->unique()
            ->values();

        if ($areaIds->isEmpty() && !empty($engineer->work_area_id)) {
            $areaIds = collect([(int) $engineer->work_area_id]);
        }

        $sites = collect();
        if ($areaIds->isNotEmpty()) {
            $sites = Site::with('customer')
                ->whereIn('work_area_id', $areaIds->all())
                ->orderBy('site_name')
                ->get();
        }

        if ($sites->isEmpty()) {
            $taskSiteIds = Task::query()
                ->where('engineer_id', $engineer->id)
                ->whereNotNull('site_id')
                ->pluck('site_id')
                ->map(fn ($id) => (int) $id)
                ->filter()
                ->unique()
                ->values();

            if ($taskSiteIds->isNotEmpty()) {
                $sites = Site::with('customer')
                    ->whereIn('id', $taskSiteIds->all())
                    ->orderBy('site_name')
                    ->get();
            }
        }

        $customerIds = $sites->pluck('customer_id')
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->unique()
            ->values();

        $customers = $customerIds->isNotEmpty()
            ? Customer::whereIn('id', $customerIds->all())->orderBy('name')->get()
            : collect();

        return [$sites, $customers];
    }
}
