<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    // 1. عرض قائمة العملاء مع ميزة البحث
    public function index(Request $request)
    {
        $query = Customer::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('unified_number', 'like', "%{$search}%");
        }

        $customers = $query->latest()->get();
        return view('manager.customers', compact('customers'));
    }

    // دالة البحث الحي (Autocomplete)
    // دالة لجلب الاقتراحات أثناء الكتابة
public function autocomplete(Request $request)
{
    $search = $request->get('query');
    $result = Customer::where('name', 'LIKE', '%'. $search. '%')
                      ->orWhere('phone', 'LIKE', '%'. $search. '%')
                      ->orWhere('unified_number', 'LIKE', '%'. $search. '%')
                      ->limit(5)->get();
    return response()->json($result);
}

    // 2. فتح صفحة إضافة عميل جديد
    public function create()
    {
        return view('manager.create_customer');
    }

    // 3. حفظ بيانات العميل الجديد
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'customer_type' => 'required|string|max:100',
            'unified_number' => ['required', 'regex:/^[0-9]+$/', 'unique:customers,unified_number'],
            'phone' => ['required', 'regex:/^[0-9]+$/'],
            'city' => 'required|string|max:120',
        ], [
            'name.required' => 'اسم العميل حقل إجباري.',
            'customer_type.required' => 'نوع العميل حقل إجباري.',
            'unified_number.required' => 'الرقم الموحد حقل إجباري.',
            'unified_number.regex' => 'الرقم الموحد يجب أن يحتوي على أرقام فقط.',
            'unified_number.unique' => 'هذا الرقم الموحد مسجل مسبقاً لعميل آخر.',
            'phone.required' => 'رقم الهاتف حقل إجباري.',
            'phone.regex' => 'رقم الهاتف يجب أن يحتوي على أرقام فقط.',
            'city.required' => 'المدينة حقل إجباري.',
        ]);

        Customer::create($request->all());

        return redirect()->route('customers.index')->with('success', 'تم تسجيل بيانات العميل بنجاح ✔');
    }

    // 4. عرض صفحة التعديل
    public function edit(Customer $customer)
    {
        return view('manager.edit_customer', compact('customer'));
    }

    // 5. معالجة تحديث البيانات
    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'customer_type' => 'required|string|max:100',
            'unified_number' => ['required', 'regex:/^[0-9]+$/', 'unique:customers,unified_number,' . $customer->id],
            'phone' => ['required', 'regex:/^[0-9]+$/'],
            'city' => 'required|string|max:120',
        ]);

        $customer->update($request->all());

        return redirect()->route('customers.index')->with('success', 'تم تحديث بيانات العميل بنجاح 📝');
    }

    // 6. حذف العميل نهائياً
    public function destroy(Request $request, Customer $customer)
    {
        $this->hardDeleteCustomerWithRelations($customer);
        return redirect()->route('customers.index')->with('success', 'تم حذف العميل وكل البيانات والملفات المرتبطة به نهائياً 🗑️');
    }

    private function hardDeleteCustomerWithRelations(Customer $customer): void
    {
        DB::transaction(function () use ($customer) {
            $siteIds = \App\Models\Site::withTrashed()
                ->where('customer_id', $customer->id)
                ->pluck('id');

            $visitIds = $siteIds->isNotEmpty()
                ? \App\Models\Visit::whereIn('site_id', $siteIds)->pluck('id')
                : collect();

            $taskIds = \App\Models\Task::where('customer_id', $customer->id)
                ->orWhereIn('site_id', $siteIds)
                ->orWhereIn('visit_id', $visitIds)
                ->pluck('id');

            $attachments = \App\Models\Attachment::where(function ($q) use ($customer) {
                    $q->where('attachment_type', 'customer')
                      ->where('entity_id', $customer->id);
                })
                ->orWhere(function ($q) use ($siteIds) {
                    $q->where('attachment_type', 'site')
                      ->whereIn('entity_id', $siteIds);
                })
                ->orWhere(function ($q) use ($visitIds) {
                    $q->where('attachment_type', 'visit')
                      ->whereIn('entity_id', $visitIds);
                })
                ->orWhere(function ($q) use ($taskIds) {
                    $q->where('attachment_type', 'task')
                      ->whereIn('entity_id', $taskIds);
                })
                ->get();

            foreach ($attachments as $attachment) {
                if (!empty($attachment->file_path) && Storage::disk('public')->exists($attachment->file_path)) {
                    Storage::disk('public')->delete($attachment->file_path);
                }
                $attachment->delete();
            }

            if ($taskIds->isNotEmpty()) {
                \App\Models\Task::whereIn('id', $taskIds)->delete();
            }

            if ($visitIds->isNotEmpty()) {
                \App\Models\Visit::whereIn('id', $visitIds)->delete();
            }

            if ($siteIds->isNotEmpty()) {
                \App\Models\Site::withTrashed()->whereIn('id', $siteIds)->forceDelete();
            }

            $customer->forceDelete();
        });
    }

    public function smartSearch(\Illuminate\Http\Request $request)
    {
        $query = $request->get('query');
        $results = [];

        if (!$query) return response()->json([]);

        $customers = \App\Models\Customer::where('name', 'LIKE', "%{$query}%")
            ->orWhere('phone', 'LIKE', "%{$query}%")
            ->orWhere('unified_number', 'LIKE', "%{$query}%")
            ->take(5)->get();

        foreach ($customers as $c) {
            $results[] = [
                'type' => 'customer',
                'name' => $c->name,
                'phone' => $c->phone,
                'unified' => $c->unified_number,
                'url' => route('customers.index')
            ];
        }

        $sites = \App\Models\Site::with('customer')
            ->where(function ($q) use ($query) {
                $q->where('site_name', 'LIKE', "%{$query}%")
                  ->orWhere('manager_phone', 'LIKE', "%{$query}%")
                  ->orWhereHas('customer', function ($cq) use ($query) {
                      $cq->where('name', 'LIKE', "%{$query}%")
                         ->orWhere('phone', 'LIKE', "%{$query}%")
                         ->orWhere('unified_number', 'LIKE', "%{$query}%");
                  });
            })
            ->take(5)
            ->get();

        foreach ($sites as $s) {
            $results[] = [
                'type' => 'site',
                'name' => $s->site_name,
                'phone' => $s->manager_phone ?? ($s->customer ? $s->customer->phone : null),
                'unified' => $s->customer ? $s->customer->unified_number : null,
                'url' => route('sites.index')
            ];
        }

        return response()->json($results);
    }
}
