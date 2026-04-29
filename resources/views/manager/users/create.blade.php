@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 min-vh-100" style="background-color: #f0f2f5;" dir="rtl">
    
    <div class="d-flex align-items-center gap-3 mb-4 pb-2">
        <div class="d-flex align-items-center justify-content-center shadow-sm rounded-3" style="width: 56px; height: 56px; background-color: #b32025; color: white;">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
        </div>
        <div>
            <h2 class="fw-bolder mb-1" style="font-family: 'Tajawal', sans-serif; color: #b32025;">إضافة مستخدم جديد</h2>
            <p class="mb-0 fw-semibold" style="color: #64748b; font-size: 1rem;">قم بإدخال بيانات المستخدم وتحديد صلاحياته في النظام</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm bg-white rounded-3 overflow-hidden">
        <div class="card-body p-4 p-md-5">
            @if ($errors->any())
    <div class="alert alert-danger rounded-3 shadow-sm mb-4 border-0">
        <ul class="mb-0 fw-bold">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
            <form action="/manager/users" method="POST">
                @csrf
                
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bolder text-dark mb-2" style="font-size: 1.05rem;">اسم المستخدم <span class="text-danger">*</span></label>
                        <div class="input-group border-0 bg-light rounded-3 shadow-sm align-items-center px-2" style="background-color: #f8fafc !important;">
                            <span class="input-group-text bg-transparent border-0" style="color: #94a3b8;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </span>
                            <input type="text" name="name" class="form-control bg-transparent border-0 py-3 shadow-none fw-semibold" placeholder="أدخل الاسم الرباعي" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bolder text-dark mb-2" style="font-size: 1.05rem;">البريد الإلكتروني <span class="text-danger">*</span></label>
                        <div class="input-group border-0 bg-light rounded-3 shadow-sm align-items-center px-2" style="background-color: #f8fafc !important;">
                            <span class="input-group-text bg-transparent border-0" style="color: #94a3b8;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            </span>
                            <input type="email" name="email" class="form-control bg-transparent border-0 py-3 shadow-none fw-semibold text-start" placeholder="example@domain.com" dir="ltr" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bolder text-dark mb-2" style="font-size: 1.05rem;">رقم الهاتف <span class="text-danger">*</span></label>
                        <div class="input-group border-0 bg-light rounded-3 shadow-sm align-items-center px-2" style="background-color: #f8fafc !important;">
                            <span class="input-group-text bg-transparent border-0" style="color: #94a3b8;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </span>
                            <input type="text" name="phone" class="form-control bg-transparent border-0 py-3 shadow-none fw-semibold text-start" placeholder="05XXXXXXXX" dir="ltr" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bolder text-dark mb-2" style="font-size: 1.05rem;">نوع الصلاحية <span class="text-danger">*</span></label>
                        <div class="input-group border-0 bg-light rounded-3 shadow-sm align-items-center px-2" style="background-color: #f8fafc !important;">
                            <span class="input-group-text bg-transparent border-0" style="color: #94a3b8;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/></svg>
                            </span>
                            <select name="role" class="form-select bg-transparent border-0 py-3 shadow-none fw-semibold text-dark cursor-pointer" required>
                                <option value="" selected disabled>اختر صلاحية المستخدم...</option>
                                <option value="admin">إدارة عليا / مشرف (Admin)</option>
                                <option value="engineer">مهندس صيانة (Engineer)</option>
                            </select>
                        </div>
                    </div>
<div class="col-md-6">
    <label class="form-label fw-bolder text-dark mb-2" style="font-size: 1.05rem;">منطقة العمل المسندة <span class="text-muted small">(اختياري)</span></label>
    <div class="input-group border-0 bg-light rounded-3 shadow-sm align-items-center px-2" style="background-color: #f8fafc !important;">
        <span class="input-group-text bg-transparent border-0" style="color: #94a3b8;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
        </span>
        <select name="work_area_id" class="form-select bg-transparent border-0 py-3 shadow-none fw-semibold text-dark cursor-pointer">
            <option value="" selected>بدون منطقة محددة</option>
            @foreach($workAreas as $area)
                <option value="{{ $area->id }}">{{ $area->name }}</option>
            @endforeach
        </select>
    </div>
</div>
                    <div class="col-md-6">
                        <label class="form-label fw-bolder text-dark mb-2" style="font-size: 1.05rem;">كلمة المرور <span class="text-danger">*</span></label>
                        <div class="input-group border-0 bg-light rounded-3 shadow-sm align-items-center px-2" style="background-color: #f8fafc !important;">
                            <span class="input-group-text bg-transparent border-0" style="color: #94a3b8;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            </span>
                            <input type="password" name="password" class="form-control bg-transparent border-0 py-3 shadow-none fw-semibold" placeholder="أدخل كلمة مرور قوية" required>
                        </div>
                    </div>
                </div>

                <hr class="mt-5 mb-4" style="border-color: #e2e8f0;">

                <div class="d-flex justify-content-end gap-3">
                    <a href="{{ route('users.index') }}" class="btn bg-light text-muted fw-bolder px-5 py-3 rounded-3 hover-jump" style="font-size: 1.05rem;">
                        إلغاء
                    </a>
                    <button type="submit" class="btn text-white fw-bolder px-5 py-3 rounded-3 d-flex align-items-center gap-2 hover-jump shadow-sm" style="background-color: #b32025; font-size: 1.05rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        حفظ البيانات
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<style>
    /* تغيير لون الحقل عند التركيز (Focus) ليعطي لمسة العنابي */
    .form-control:focus, .form-select:focus {
        box-shadow: none !important;
        background-color: transparent !important;
    }
    .input-group:focus-within {
        border: 1px solid #b32025 !important;
        box-shadow: 0 0 0 0.2rem rgba(179, 32, 37, 0.1) !important;
        background-color: #ffffff !important;
    }
    
    /* تغيير لون الأيقونة عند التركيز */
    .input-group:focus-within .input-group-text svg {
        stroke: #b32025;
    }

    /* تأثير القفز للأزرار */
    .hover-jump {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-jump:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
    }

    .cursor-pointer {
        cursor: pointer;
    }
</style>
@endsection