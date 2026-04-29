<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Site;
use App\Models\Customer;
use Illuminate\Support\Facades\Validator;

class SiteController extends Controller
{
    // 1. عرض قائمة المواقع
    public function index(Request $request)
    {
        // نجلب المواقع مع بيانات العملاء المرتبطة بها لتسريع الاستعلام
        $query = Site::with('customer');

        // إذا كان هناك عملية بحث
        if ($request->filled('search')) {
            $search = $request->search;
            
            // البحث في اسم الموقع، أو البحث داخل بيانات العميل المرتبط
            $query->where('site_name', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('unified_number', 'like', "%{$search}%");
                  });
        }

        $sites = $query->latest()->get();
        return view('manager.sites', compact('sites'));
    }

    // دالة البحث الحي للقائمة المنسدلة (Autocomplete)
    public function autocomplete(Request $request)
    {
        $search = $request->get('query');
        
        // جلب أول 6 نتائج مطابقة مع اسم العميل
        $sites = Site::with('customer')
            ->where('site_name', 'like', "%{$search}%")
            ->orWhereHas('customer', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('unified_number', 'like', "%{$search}%");
            })
            ->limit(6)
            ->get();

        return response()->json($sites);
    }

    // 2. فتح صفحة إضافة موقع جديد
    public function create()
    {
        $customers = Customer::latest()->get(); 
        return view('manager.create_site', compact('customers'));
    }

    // 3. حفظ الموقع الجديد 
    public function store(Request $request)
    {
        $validated = $this->validateSiteData($request);

        Site::create($this->prepareSitePayload($validated));

        // رسالة نجاح موحدة تظهر في SweetAlert
        return redirect()->route('sites.index')->with('success', 'تم إضافة موقع العمل الجديد بنجاح ✔');
    }

    // 4. فتح صفحة تعديل بيانات الموقع
    public function edit(Site $site)
    {
        $customers = Customer::latest()->get();
        return view('manager.edit_site', compact('site', 'customers'));
    }

    // 5. تحديث بيانات الموقع 
    public function update(Request $request, Site $site)
    {
        $validated = $this->validateSiteData($request);

        $site->update($this->prepareSitePayload($validated));

        // رسالة نجاح موحدة عند التعديل
        return redirect()->route('sites.index')->with('success', 'تم تحديث بيانات الموقع بنجاح 📝');
    }

    // 6. حذف الموقع
    public function destroy(Site $site)
    {
        $site->delete();
        
        // رسالة نجاح موحدة عند الحذف
        return redirect()->route('sites.index')->with('success', 'تم إزالة الموقع من النظام بنجاح 🗑️');
    }

    private function validateSiteData(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'customer_id' => ['required', 'exists:customers,id'],
            'site_name' => ['required', 'string', 'max:255'],
            'manager_phone' => ['required', 'regex:/^[0-9]+$/', 'min:9', 'max:15'],
            'google_maps_link' => ['nullable', 'string', 'max:1000'],
            'work_type' => ['required', 'in:maintenance,additional'],
            'contract_start' => ['required_if:work_type,maintenance', 'nullable', 'date_format:d/m/Y'],
            'contract_end' => ['required_if:work_type,maintenance', 'nullable', 'date_format:d/m/Y'],
            'routine_visits' => ['required_if:work_type,maintenance', 'nullable', 'integer', 'min:0'],
            'emergency_visits' => ['required_if:work_type,maintenance', 'nullable', 'integer', 'min:0'],
            'work_description' => ['required_if:work_type,additional', 'nullable', 'string'],
            'work_start' => ['required_if:work_type,additional', 'nullable', 'date_format:d/m/Y'],
            'expected_end' => ['required_if:work_type,additional', 'nullable', 'date_format:d/m/Y'],
        ], [
            'customer_id.required' => 'يرجى اختيار العميل.',
            'customer_id.exists' => 'العميل المحدد غير موجود.',
            'site_name.required' => 'يرجى إدخال اسم الموقع أو المشروع.',
            'manager_phone.required' => 'يرجى إدخال رقم تواصل مسؤول الموقع.',
            'manager_phone.regex' => 'رقم التواصل يجب أن يحتوي على أرقام فقط.',
            'manager_phone.min' => 'رقم التواصل قصير جداً.',
            'manager_phone.max' => 'رقم التواصل أطول من المسموح.',
            'work_type.required' => 'يرجى اختيار نوع العقد أو العمل.',
            'work_type.in' => 'نوع العقد المحدد غير صالح.',
            'contract_start.required_if' => 'يرجى تحديد تاريخ بداية العقد.',
            'contract_start.date_format' => 'صيغة تاريخ بداية العقد يجب أن تكون يوم/شهر/سنة.',
            'contract_end.required_if' => 'يرجى تحديد تاريخ نهاية العقد.',
            'contract_end.date_format' => 'صيغة تاريخ نهاية العقد يجب أن تكون يوم/شهر/سنة.',
            'routine_visits.required_if' => 'يرجى إدخال عدد الزيارات الدورية.',
            'routine_visits.integer' => 'عدد الزيارات الدورية يجب أن يكون رقمًا صحيحًا.',
            'routine_visits.min' => 'عدد الزيارات الدورية لا يمكن أن يكون أقل من صفر.',
            'emergency_visits.required_if' => 'يرجى إدخال عدد زيارات الطوارئ.',
            'emergency_visits.integer' => 'عدد زيارات الطوارئ يجب أن يكون رقمًا صحيحًا.',
            'emergency_visits.min' => 'عدد زيارات الطوارئ لا يمكن أن يكون أقل من صفر.',
            'work_description.required_if' => 'يرجى كتابة وصف العمل الإضافي.',
            'work_start.required_if' => 'يرجى تحديد تاريخ بدء العمل الإضافي.',
            'work_start.date_format' => 'صيغة تاريخ بدء العمل يجب أن تكون يوم/شهر/سنة.',
            'expected_end.required_if' => 'يرجى تحديد التاريخ المتوقع للإنهاء.',
            'expected_end.date_format' => 'صيغة التاريخ المتوقع للإنهاء يجب أن تكون يوم/شهر/سنة.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $workType = $request->input('work_type');

            if ($workType === 'maintenance') {
                $contractStart = $this->parseDateForValidation($request->input('contract_start'));
                $contractEnd = $this->parseDateForValidation($request->input('contract_end'));

                if ($contractStart && $contractEnd && $contractEnd->lt($contractStart)) {
                    $validator->errors()->add('contract_end', 'تاريخ نهاية العقد يجب أن يكون بعد أو مساويًا لتاريخ البداية.');
                }
            }

            if ($workType === 'additional') {
                $workStart = $this->parseDateForValidation($request->input('work_start'));
                $expectedEnd = $this->parseDateForValidation($request->input('expected_end'));

                if ($workStart && $expectedEnd && $expectedEnd->lt($workStart)) {
                    $validator->errors()->add('expected_end', 'التاريخ المتوقع للإنهاء يجب أن يكون بعد أو مساويًا لتاريخ البدء.');
                }
            }
        });

        return $validator->validate();
    }

    private function prepareSitePayload(array $validated): array
    {
        $validated['site_name'] = trim($validated['site_name']);
        $validated['manager_phone'] = preg_replace('/\D+/', '', $validated['manager_phone']);
        $validated['google_maps_link'] = isset($validated['google_maps_link']) && trim($validated['google_maps_link']) !== ''
            ? trim($validated['google_maps_link'])
            : null;

        $validated['contract_start'] = $this->normalizeDateForStorage($validated['contract_start'] ?? null);
        $validated['contract_end'] = $this->normalizeDateForStorage($validated['contract_end'] ?? null);
        $validated['work_start'] = $this->normalizeDateForStorage($validated['work_start'] ?? null);
        $validated['expected_end'] = $this->normalizeDateForStorage($validated['expected_end'] ?? null);

        if ($validated['work_type'] === 'maintenance') {
            $validated['work_description'] = null;
            $validated['work_start'] = null;
            $validated['expected_end'] = null;
        }

        if ($validated['work_type'] === 'additional') {
            $validated['contract_start'] = null;
            $validated['contract_end'] = null;
            $validated['routine_visits'] = null;
            $validated['emergency_visits'] = null;
        }

        return $validated;
    }

    private function parseDateForValidation(?string $date): ?Carbon
    {
        if (!$date) {
            return null;
        }

        try {
            return Carbon::createFromFormat('d/m/Y', $date);
        } catch (\Throwable $exception) {
            return null;
        }
    }

    private function normalizeDateForStorage(?string $date): ?string
    {
        $parsedDate = $this->parseDateForValidation($date);

        return $parsedDate ? $parsedDate->format('Y-m-d') : null;
    }
}