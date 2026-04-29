<?php

namespace App\Http\Controllers; // تأكد من الـ namespace حسب مجلدك

use Illuminate\Http\Request;
use App\Models\WorkArea; // استدعاء موديل مناطق العمل
use App\Models\Site;     // استدعاء موديل المواقع

class WorkAreaController extends Controller
{
    // 1. دالة عرض صفحة مناطق العمل
    public function index()
    {
        // سحب المناطق مع المواقع التابعة لها (مع العميل الخاص بكل موقع)
        $areas = WorkArea::with('sites.customer')->get();
        
        // سحب جميع المواقع لعرضها في النافذة المنبثقة
        $allSites = Site::with('customer')->get(); 
        
        // تأكد أن اسم الـ view يطابق اسم المجلد والملف عندك
        return view('manager.work_areas', compact('areas', 'allSites'));
    }

    // 2. دالة حفظ إسناد المواقع للمنطقة
  

    public function store(Request $request)
{
    // التحقق من صحة البيانات
    $request->validate([
        'name' => 'required|string|max:255|unique:work_areas,name',
    ]);

    // حفظ المنطقة 
    WorkArea::create([
        'name' => $request->name,
    ]);

    return back()->with('success', 'تمت إضافة المنطقة بنجاح');
}

// دالة فتح صفحة الإسناد
    public function assign($id)
    {
        $area = \App\Models\WorkArea::findOrFail($id);
        $allSites = \App\Models\Site::with(['customer', 'workArea'])->get(); 
        
        // لاحظ هنا: قمنا بتوجيهه للملف الجديد الذي أنشأناه في الخطوة 1
        return view('manager.assign_sites', compact('area', 'allSites')); 
    }

    // دالة حفظ التعديلات 
public function assignSites(\Illuminate\Http\Request $request)
    {
        try {
            $areaId = $request->work_area_id;

            if (!$areaId) {
                return redirect()->back()->with('error', 'رقم المنطقة مفقود!');
            }

            // 1. فك ارتباط المواقع الحالية من المنطقة
            \Illuminate\Support\Facades\DB::table('sites')
                ->where('work_area_id', $areaId)
                ->update(['work_area_id' => null]); 

            // 2. ربط المواقع الجديدة المختارة
            if ($request->has('site_ids') && is_array($request->site_ids)) {
                \Illuminate\Support\Facades\DB::table('sites')
                    ->whereIn('id', $request->site_ids)
                    ->update(['work_area_id' => $areaId]);
            }

            return redirect()->route('work_areas.index')->with('success', 'تم حفظ التعديلات الإجبارية بنجاح!');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء حفظ الإسناد: ' . $e->getMessage());
        }
    }

    // تعديل اسم المنطقة
    public function update($id, Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:work_areas,name,' . $id,
        ]);

        $area = WorkArea::findOrFail($id);
        $area->update(['name' => $request->name]);

        return response()->json(['success' => true, 'name' => $area->name]);
    }

    // حذف ذكي: يفك ارتباط المواقع ثم يحذف المنطقة
    public function destroy($id)
    {
        $area = WorkArea::findOrFail($id);

        // فك ارتباط المواقع المسندة لهذه المنطقة
        \Illuminate\Support\Facades\DB::table('sites')
            ->where('work_area_id', $id)
            ->update(['work_area_id' => null]);

        $area->delete();

        return response()->json(['success' => true]);
    }

}