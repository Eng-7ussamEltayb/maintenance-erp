<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\WorkArea; // لا تنسى استدعاء المودل في الأعلى

class UserController extends Controller
{
public function index()
{
    $users = User::with(['workArea', 'workAreas'])->latest()->get(); // جلب المستخدمين مع مناطق العمل
    $workAreas = WorkArea::all(); // 🟢 جلب جميع المناطق

    // إرسال المتغير $workAreas للواجهة
return view('manager.users', compact('users', 'workAreas'));}



public function create()
{
    $workAreas = WorkArea::all(); // جلب جميع مناطق العمل
    return view('manager.users.create', compact('workAreas'));
}
    // حفظ مستخدم جديد
public function store(Request $request)
{
    $workAreaIds = array_values(array_filter((array) $request->input('work_area_ids', []), function ($value) {
        return $value !== 'later' && $value !== null && $value !== '';
    }));

    if (!empty($workAreaIds)) {
        $request->merge(['work_area_ids' => $workAreaIds]);
    }

    // 1. التحقق من البيانات (Validation)
    $request->validate([
        'name'         => 'required|string|max:255',
        'email'        => 'required|string|email|max:255|unique:users',
        'phone'        => ['required', 'string', 'max:20', 'regex:/^[0-9]+$/'],
        'role'         => 'required|in:admin,engineer',
        'work_area_ids' => 'nullable|array',
        'work_area_ids.*' => 'exists:work_areas,id',
        'password'     => 'required|string|min:8',
    ], [
        'name.required' => 'يرجى إدخال الاسم الكامل.',
        'email.required' => 'يرجى إدخال البريد الإلكتروني.',
        'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
        'email.unique' => 'هذا البريد الإلكتروني مستخدم بالفعل.',
        'phone.required' => 'يرجى إدخال رقم الهاتف.',
        'phone.regex' => 'رقم الهاتف يجب أن يحتوي على أرقام فقط.',
        'role.required' => 'يرجى اختيار الصلاحية.',
        'role.in' => 'الصلاحية المختارة غير صحيحة.',
        'work_area_ids.*.exists' => 'منطقة عمل مختارة غير موجودة.',
        'password.required' => 'يرجى إدخال كلمة المرور.',
        'password.min' => 'كلمة المرور يجب ألا تقل عن 8 أحرف.',
    ]);

    // 💡 إذا كان المستخدم مهندساً نحفظ أول منطقة كقيمة رئيسية للتوافق مع الكود القديم
    $workAreaId = ($request->role === 'engineer' && !empty($workAreaIds)) ? $workAreaIds[0] : null;

    // 2. الحفظ 
    $user = \App\Models\User::create([
        'name'         => $request->name,
        'email'        => $request->email,
        'phone'        => $request->phone,
        'role'         => $request->role,
        'work_area_id' => $workAreaId,
        'password'     => \Illuminate\Support\Facades\Hash::make($request->password),
    ]);

    if ($request->role === 'engineer') {
        $user->workAreas()->sync($workAreaIds);
    }

    // 3. العودة مع رسالة نجاح
    return redirect()->route('users.index')->with('success', 'تم إضافة المستخدم بنجاح وتعيين منطقته!');
}
    // حذف مستخدم
   // في UserController.php

// 1. دالة لعرض صفحة تعديل المستخدم
public function edit($id)
{
    $user = User::findOrFail($id);
    
    // تأكد أن هذا المسار يطابق مكان الملف في مجلد views
    return view('manager.users.edit', compact('user')); 
}

// 2. دالة لحفظ التعديلات (Update)
public function update(Request $request, $id)
{
    // 1. جلب بيانات المستخدم من قاعدة البيانات
    $user = User::findOrFail($id);

    // 2. التحقق من صحة البيانات (Validation)
    $request->validate([
        'name'  => 'required|string|max:255',
        // التأكد من أن الإيميل فريد، مع استثناء الإيميل الحالي لهذا المستخدم
        'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
        'role'  => 'required|in:admin,engineer',
        // كلمة المرور اختيارية، إذا كتبت يجب أن تكون 8 أحرف على الأقل
        'password' => 'nullable|min:8|confirmed', 
    ], [
        'name.required' => 'يرجى إدخال الاسم الكامل.',
        'email.required' => 'يرجى إدخال البريد الإلكتروني.',
        'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
        'email.unique' => 'هذا البريد الإلكتروني مسجل لمستخدم آخر بالفعل.',
        'role.in'      => 'الرتبة المختارة غير صحيحة.',
        'role.required'=> 'يرجى اختيار الصلاحية.',
        'password.min' => 'كلمة المرور يجب ألا تقل عن 8 أحرف.',
        'password.confirmed' => 'تأكيد كلمة المرور غير مطابق.',
    ]);

    // 3. تحديث البيانات الأساسية
    $user->name = $request->name;
    $user->email = $request->email;
    $user->role = $request->role;

    // 4. تحديث كلمة المرور فقط "إذا" قام المدير بكتابة كلمة مرور جديدة
    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    // 5. حفظ التغييرات
    $user->save();

    // 6. العودة لصفحة المستخدمين مع رسالة نجاح
    return redirect()->route('users.index')->with('success', 'تم تحديث بيانات المستخدم بنجاح.');
}

// 3. دالة "الحذف الفعلي" (Destroy)
public function destroy($id)
{
    $user = \App\Models\User::findOrFail($id);
    $user->delete(); // هذا هو الحذف الفعلي من قاعدة البيانات

    return redirect()->route('users.index')->with('success', 'تم حذف المستخدم بنجاح ✔');
}

public function assignWorkArea(Request $request, User $user)
{
    if ($user->role !== 'engineer') {
        return redirect()->route('users.index')->with('error', 'لا يمكن تخصيص منطقة عمل إلا للمهندس.');
    }

    $validated = $request->validate([
        'work_area_ids' => 'required|array|min:1',
        'work_area_ids.*' => 'exists:work_areas,id',
    ], [
        'work_area_ids.required' => 'يرجى اختيار منطقة عمل واحدة على الأقل.',
        'work_area_ids.min' => 'يرجى اختيار منطقة عمل واحدة على الأقل.',
        'work_area_ids.*.exists' => 'منطقة عمل مختارة غير صحيحة.',
    ]);

    $ids = array_values(array_unique($validated['work_area_ids']));
    $user->workAreas()->sync($ids);
    $user->work_area_id = $ids[0] ?? null;
    $user->save();

    return redirect()->route('users.index')->with('success', 'تم تخصيص مناطق العمل للمهندس بنجاح.');
}



    
}