@extends('layouts.app')

@section('content')
<style>
    @import url('{{ asset("libs/fonts/cairo/cairo.css") }}');
    .lucide-container, .lucide-container * { font-family: 'Cairo', sans-serif !important; }
    
    .fw-500 { font-weight: 500 !important; } .fw-600 { font-weight: 600 !important; } .fw-700 { font-weight: 700 !important; } .fw-800 { font-weight: 800 !important; } .fw-900 { font-weight: 900 !important; }

    /* تنسيقات النموذج */
    .custom-label { display: block; margin-bottom: 6px; color: #475569; font-weight: 700; font-size: 13px; text-align: right; }
    .custom-input, .custom-select { width: 100%; padding: 10px 15px; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; font-weight: 600; color: #1e293b; transition: all 0.3s ease; margin-bottom: 15px; outline: none; cursor: pointer;}
    .custom-input:focus, .custom-select:focus { border-color: #ef4444; background-color: #ffffff; box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1); }
    
    /* تنسيقات الجدول والحالة */
    .table-hover tbody tr { transition: all 0.2s ease; }
    .table-hover tbody tr:hover { background-color: #f8fafc !important; }
    
    .status-badge { padding: 5px 14px; border-radius: 20px; font-size: 11px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; letter-spacing: 0.3px; }
    .role-admin { background: #dcfce7; color: #059669; border: 1px solid #a7f3d0; }
    .role-engineer { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }

    /* أزرار الإجراءات */
    .action-group { display: flex; align-items: center; justify-content: center; gap: 8px; }
    
    .btn-action-base { 
        width: 32px; height: 32px; border-radius: 8px; border: none; cursor: pointer; 
        transition: all 0.2s ease; display: flex; align-items: center; justify-content: center; 
    }
    
    .btn-delete-unified { color: #ef4444; background: #fef2f2; border: 1px solid #fee2e2; }
    .btn-delete-unified:hover { background: #ef4444; color: white; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(239, 68, 68, 0.2); }
    
    .btn-edit-unified { color: #3b82f6; background: #eff6ff; border: 1px solid #dbeafe; text-decoration: none; }
    .btn-edit-unified:hover { background: #3b82f6; color: white; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(59, 130, 246, 0.2); }

    .btn-assign-unified { color: #0891b2; background: #ecfeff; border: 1px solid #bae6fd; text-decoration: none; }
    .btn-assign-unified:hover { background: #0891b2; color: white; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(8, 145, 178, 0.2); }

    .actions-wrapper { display: flex; align-items: center; justify-content: center; min-height: 36px; }
    .actions-default, .actions-confirm { display: flex; align-items: center; gap: 8px; transition: all .25s ease; }
    .actions-confirm {
        display: none;
        background: #fff1f2;
        border: 1px solid #fecdd3;
        border-radius: 999px;
        padding: 5px 10px;
    }
    .btn-act {
        width: 28px;
        height: 28px;
        border: none;
        background: transparent;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: .2s;
    }
    .btn-act.confirm-yes { color: #16a34a; }
    .btn-act.confirm-yes:hover { background: #dcfce7; }
    .btn-act.confirm-no { color: #64748b; }
    .btn-act.confirm-no:hover { background: #f1f5f9; }

    .work-area-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        border-radius: 999px;
        padding: 3px 9px;
        font-size: 11px;
        font-weight: 800;
        margin-top: 6px;
    }
    .work-area-chip.assigned { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
    .work-area-chip.unassigned { background: #fff7ed; color: #c2410c; border: 1px solid #fed7aa; }
    .work-areas-group { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 6px; }

    .work-area-multi-box {
        max-height: 170px;
        overflow: auto;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
        padding: 8px;
    }
    .work-area-check-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 7px 8px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        cursor: pointer;
    }
    .work-area-check-item:hover { background: #eef2ff; }
    .work-area-check-item input[type="checkbox"] { accent-color: #ef4444; }
    
    .hover-jump { transition: transform 0.3s ease, box-shadow 0.3s ease; }
    .hover-jump:hover { transform: translateY(-3px); box-shadow: 0 8px 15px -4px rgba(0,0,0,0.08); }

    .nisho-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(2px);
        z-index: 999999;
        display: none;
        align-items: center;
        justify-content: center;
    }
    .nisho-overlay.active { display: flex; }
    .nisho-box {
        width: min(92vw, 420px);
        background: #fff;
        border-radius: 14px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 20px 40px rgba(2, 6, 23, 0.2);
        padding: 18px;
        text-align: right;
        animation: nishoIn .22s ease;
    }
    .nisho-title { color: #0f172a; font-size: 16px !important; margin-bottom: 8px; }
    .nisho-sub { color: #64748b; font-size: 13px !important; margin-bottom: 12px; }
    .nisho-track { width: 100%; height: 8px; background: #eef2f7; border-radius: 999px; overflow: hidden; border: 1px solid #e2e8f0; }
    .nisho-bar { width: 0; height: 100%; border-radius: 999px; background: linear-gradient(90deg, #ef4444 0%, #b91c1c 100%); transition: width .15s linear; }
    .nisho-note { margin-top: 8px; color: #475569; font-size: 12px !important; }
    @keyframes nishoIn { from { opacity: 0; transform: translateY(6px) scale(0.98);} to { opacity: 1; transform: translateY(0) scale(1);} }

    /* 🔴 تنسيقات البطاقات الاحترافية مع الفلترة 🔴 */
    .stat-card-premium {
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        align-items: center;
        padding: 20px 25px;
        cursor: pointer;
    }
    .stat-card-premium:hover { box-shadow: 0 10px 25px rgba(0,0,0,0.08); transform: translateY(-3px); }
    .stat-icon-light { color: #cbd5e1; transition: 0.3s; }
    
    .active-filter-card { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); background-color: #f8fafc; }
    .active-filter-card .stat-icon-light { color: inherit; opacity: 0.8; }

    /* تنسيق حقل البحث */
    .search-input-dark::placeholder { color: #94a3b8; }
    .search-input-dark:focus { box-shadow: none; border-color: #cbd5e1; }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) {
        .col-md-4 { flex: 0 0 50%; max-width: 50%; }
        h2 { font-size: 1.3rem !important; }
        .d-flex { gap: 15px; }
    }

    @media (max-width: 768px) {
        .col-md-4 { flex: 0 0 100%; max-width: 100%; margin-bottom: 10px !important; }
        h2 { font-size: 1.1rem !important; }
        p { font-size: 0.85rem !important; }
        .d-flex { flex-direction: column; }
        .btn { width: 100%; font-size: 0.85rem !important; padding: 0.5rem 1rem !important; }
        .stat-card-premium { padding: 15px 18px; }
        .stat-icon-light svg { width: 30px; height: 30px; }
        h3 { font-size: 1.3rem !important; }
        .custom-label { font-size: 12px; margin-bottom: 4px; }
        .custom-input, .custom-select { padding: 8px 10px; font-size: 12px; margin-bottom: 10px; }
        .status-badge { padding: 4px 10px; font-size: 10px; }
        .action-group { gap: 6px; }
        .btn-action-base { width: 28px; height: 28px; }
        .table-hover { font-size: 12px; }
    }

    @media (max-width: 480px) {
        h2 { font-size: 0.95rem !important; }
        .d-flex { gap: 10px; }
        .stat-card-premium { padding: 12px 15px; }
        .stat-icon-light svg { width: 24px; height: 24px; }
        h3 { font-size: 1.1rem !important; }
        .custom-label { font-size: 11px; }
        .custom-input, .custom-select { padding: 6px 8px; font-size: 11px; }
        .btn { padding: 0.4rem 0.8rem !important; font-size: 0.75rem !important; }
        .status-badge { padding: 3px 8px; font-size: 9px; }
        .action-group { gap: 4px; }
        .btn-action-base { width: 24px; height: 24px; }
    }
</style>

<div class="container-fluid py-4 min-vh-100 lucide-container" style="background-color: #f1f5f9;" dir="rtl">
    
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2">
        <div class="d-flex align-items-center gap-3">
            <h2 class="fw-900 mb-0" style="color: #0f172a; font-size: 1.6rem; letter-spacing: -0.5px;">إدارة المستخدمين</h2>
            <div style="width: 2px; height: 24px; background-color: #cbd5e1; border-radius: 2px;"></div>
            <p class="mb-0 fw-700" style="color: #64748b; font-size: 0.95rem;">إضافة وإدارة حسابات المهندسين والمشرفين</p>
        </div>
        
        <button onclick="toggleUserForm()" id="mainToggleBtn" class="btn text-white px-4 py-2 rounded-3 shadow-sm d-flex align-items-center gap-2 hover-jump fw-700 transition-all" style="background-color: #ef4444; font-size: 0.95rem;">
            <svg id="mainBtnIcon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span id="mainBtnText">إضافة مستخدم جديد</span>
        </button>
    </div>

    <div class="row mb-4">
        
        <div class="col-md-4 mb-3">
            <div class="stat-card-premium active-filter-card" onclick="filterUsers('all', this, 'جميع المستخدمين')" style="border-right: 5px solid #ef4444;">
                <div class="w-100 d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 fw-700" style="color: #64748b; font-size: 0.85rem;">إجمالي المستخدمين</p>
                        <h3 class="fw-900 mb-0" style="color: #0f172a; font-size: 1.6rem;">{{ $users->count() ?? 0 }}</h3>
                    </div>
                    <div class="stat-icon-light" style="color: #ef4444;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="stat-card-premium" onclick="filterUsers('engineer', this, 'المهندسين')" style="border-right: 5px solid #3b82f6;">
                <div class="w-100 d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 fw-700" style="color: #64748b; font-size: 0.85rem;">إجمالي المهندسين</p>
                        <h3 class="fw-900 mb-0" style="color: #0f172a; font-size: 1.6rem;">{{ $users->where('role', 'engineer')->count() ?? 0 }}</h3>
                    </div>
                    <div class="stat-icon-light" style="color: #3b82f6;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="stat-card-premium" onclick="filterUsers('admin', this, 'المشرفين')" style="border-right: 5px solid #10b981;">
                <div class="w-100 d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 fw-700" style="color: #64748b; font-size: 0.85rem;">إجمالي المشرفين</p>
                        <h3 class="fw-900 mb-0" style="color: #0f172a; font-size: 1.6rem;">{{ $users->where('role', 'admin')->count() ?? 0 }}</h3>
                    </div>
                    <div class="stat-icon-light" style="color: #10b981;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div id="addUserFormSection" style="display: none; animation: fadeIn 0.4s;">
        <div class="card border-0 shadow-sm bg-white mb-4" style="border-radius: 12px;">
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger rounded-3 border-0 fw-700" style="background:#fee2e2; color:#991b1b;">
                        {{ $errors->first() }}
                    </div>
                @endif
                <div class="d-flex align-items-center gap-2 mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
                    <h5 class="fw-900 mb-0 text-dark" style="font-size: 1.1rem;">إضافة حساب مستخدم</h5>
                </div>
                <hr class="mb-4" style="border-color: #f1f5f9;">

                <form id="createUserForm" action="{{ url('/manager/users') }}" method="POST" novalidate>
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6">
                            <label class="custom-label">الاسم الكامل</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="custom-input" required>
                        </div>
                        <div class="col-md-6">
                            <label class="custom-label">رقم الهاتف</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="custom-input" inputmode="numeric" pattern="[0-9]*" oninput="this.value = this.value.replace(/\D/g, '')" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <label class="custom-label">البريد الإلكتروني</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="custom-input" required>
                        </div>
                        <div class="col-md-6">
                            <label class="custom-label">كلمة المرور</label>
                            <input type="password" name="password" class="custom-input" required>
                        </div>
                    </div>

                    <label class="custom-label">الصلاحية (الدور)</label>
                    <select name="role" id="roleSelect" class="custom-select" onchange="toggleWorkArea()" required>
                        <option value="" selected disabled>-- اختر الصلاحية الممنوحة --</option>
                        <option value="engineer" {{ old('role') === 'engineer' ? 'selected' : '' }}>مهندس صيانة (ميداني)</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>مشرف / مدير نظام (إداري)</option>
                    </select>

                    <div class="mb-3" id="workAreaDiv" style="display: none;">
                        <label class="form-label text-danger fw-bold mt-2">المناطق المخصصة للمهندس (يمكن اختيار أكثر من منطقة)</label>
                        <div class="work-area-multi-box">
                            @if(isset($workAreas) && $workAreas->count())
                                @foreach($workAreas as $area)
                                    <label class="work-area-check-item">
                                        <input type="checkbox" name="work_area_ids[]" value="{{ $area->id }}" {{ in_array((string) $area->id, collect(old('work_area_ids', []))->map(fn($v) => (string) $v)->toArray(), true) ? 'checked' : '' }}>
                                        <span>{{ $area->name }}</span>
                                    </label>
                                @endforeach
                            @else
                                <div class="text-muted fw-700 p-2">لا توجد مناطق عمل متاحة حالياً.</div>
                            @endif
                        </div>
                        <small class="text-muted d-block mt-1 fw-700">عند عدم اختيار أي منطقة سيتم حفظ المهندس بدون تخصيص.</small>
                    </div>

                    <button id="saveUserBtn" type="submit" class="btn text-white fw-bold w-100 py-2 rounded-3 d-flex align-items-center justify-content-center gap-2 hover-jump mt-2" style="background-color: #ef4444; font-size: 1rem;">
                        حفظ البيانات
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="card border-0 bg-white" style="border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);">
        
        <div class="card-header p-3 px-4 d-flex justify-content-between align-items-center" style="background-color: #0f172a; border-bottom: none; border-top-left-radius: 16px; border-top-right-radius: 16px;">
            <div class="d-flex align-items-center gap-2">
                <div class="d-flex align-items-center justify-content-center rounded-2" style="width: 32px; height: 32px; background-color: rgba(255,255,255,0.1);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                </div>
                <h6 id="tableHeaderTitle" class="fw-900 mb-0 text-white" style="letter-spacing: 0.5px; font-size: 1.1rem;">قائمة حسابات المستخدمين</h6>
            </div>

            <div class="position-relative">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="position-absolute" style="top: 50%; right: 12px; transform: translateY(-50%);"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <input type="text" id="searchUserInput" onkeyup="searchUsers()" class="form-control form-control-sm border-0 search-input-dark bg-white" style="padding-right: 35px; border-radius: 8px; width: 260px; font-weight: 600; font-size: 13px;">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle text-center mb-0" style="min-width: 900px;">
                <thead style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <tr>
                        <th class="py-3 text-slate-500 fw-700 border-0" style="color: #64748b; font-size: 13px;">#</th>
                        <th class="py-3 text-slate-500 fw-700 border-0 text-start" style="color: #64748b; font-size: 13px;">الاسم الكامل</th>
                        <th class="py-3 text-slate-500 fw-700 border-0" style="color: #64748b; font-size: 13px;">بيانات التواصل</th>
                        <th class="py-3 text-slate-500 fw-700 border-0" style="color: #64748b; font-size: 13px;">الصلاحية</th>
                        <th class="py-3 text-slate-500 fw-700 border-0" style="color: #64748b; font-size: 13px;">إجراءات</th>
                    </tr>
                </thead>
                <tbody id="usersTableBody">
                    @forelse(($users ?? collect()) as $user)
                    <tr class="admin-user-row" data-role="{{ $user->role }}" style="border-bottom: 1px solid #f1f5f9;">
                        <td class="fw-800 py-3 text-dark" style="font-size: 14px;">{{ $loop->iteration }}</td>
                        
                        <td class="py-3 text-start user-search-data">
                            <div class="d-flex align-items-center gap-3">
                                <div class="d-flex align-items-center justify-content-center rounded-circle" style="width: 38px; height: 38px; background-color: {{ $user->role == 'admin' ? '#dcfce7' : '#eff6ff' }}; color: {{ $user->role == 'admin' ? '#059669' : '#2563eb' }}; font-weight: 900;">
                                    {{ mb_substr($user->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="fw-800 text-dark" style="font-size: 14px;">{{ $user->name }}</div>
                                    <div class="fw-600 mt-1" style="color:#64748b; font-size: 12px;">مُسجل منذ: {{ $user->created_at->format('Y-m-d') }}</div>
                                </div>
                            </div>
                        </td>

                        <td class="py-3 user-search-data">
                            <div class="fw-700 text-dark mb-1" style="font-size: 13px;" dir="ltr">{{ $user->phone ?? '---' }}</div>
                            <div class="fw-600" style="color:#64748b; font-size: 12px;">{{ $user->email }}</div>
                        </td>

                        <td class="py-3">
                            <span class="status-badge {{ $user->role == 'admin' ? 'role-admin' : 'role-engineer' }}" style="padding: 6px 14px; font-size: 12px; gap: 4px;">
                                @if($user->role == 'admin') 
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="me-1">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                    </svg>
                                    مشرف إداري
                                @else 
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="me-1">
                                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                                    </svg>
                                    مهندس صيانة 
                                @endif
                            </span>

                            @if($user->role === 'engineer')
                                @php $userAreas = $user->workAreas ?? collect(); @endphp
                                @if($userAreas->count() > 0)
                                    <div class="work-areas-group">
                                        @foreach($userAreas as $ua)
                                            <span class="work-area-chip assigned">{{ $ua->name }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    <div><span class="work-area-chip unassigned">⚠ غير مخصص لمنطقة عمل</span></div>
                                @endif
                            @endif
                        </td>
                        <td class="py-3">
                            <div class="actions-wrapper">
                                <div class="actions-default" id="actions-default-{{ $user->id }}">
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn-action-base btn-edit-unified" title="تعديل بيانات المستخدم">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                    </a>

                                    @if($user->role === 'engineer')
                                        <button
                                            type="button"
                                            class="btn-action-base btn-assign-unified quick-assign-btn"
                                            title="تخصيص منطقة عمل"
                                            data-user-id="{{ $user->id }}"
                                            data-user-name="{{ e($user->name) }}"
                                            data-selected-ids='@json(($user->workAreas ?? collect())->pluck("id")->values())'>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                        </button>
                                    @endif

                                    @if($user->id != auth()->id())
                                        <button type="button" class="btn-action-base btn-delete-unified" title="حذف المستخدم" onclick="toggleConfirm({{ $user->id }}, true)">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            </svg>
                                        </button>
                                    @endif
                                </div>

                                <div class="actions-confirm" id="actions-confirm-{{ $user->id }}">
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="m-0 nisho-delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-act confirm-yes" title="تأكيد الحذف">
                                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                                        </button>
                                    </form>
                                    <button type="button" class="btn-act confirm-no" title="إلغاء" onclick="toggleConfirm({{ $user->id }}, false)">
                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    @endforelse
                    
                    <tr id="empty-users-row" style="display: {{ ($users ?? collect())->count() > 0 ? 'none' : '' }};">
                        <td colspan="5" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center justify-content-center opacity-50">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="mb-3"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><line x1="19" y1="8" x2="19" y2="14"></line><line x1="22" y1="11" x2="16" y2="11"></line></svg>
                                <span id="empty-msg-text" style="color: #475569; font-weight: 700; font-size: 1rem;">لا يوجد مستخدمين حالياً.</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<form id="quickAssignWorkAreaForm" method="POST" style="display:none;" data-action-base="{{ url('/manager/users') }}">
    @csrf
    @method('PATCH')
    <div id="quickAssignWorkAreaInputs"></div>
</form>

<div id="assignAreaPopup" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,.45); z-index:999998; align-items:center; justify-content:center;">
    <div style="width:min(92vw,520px); background:#fff; border-radius:14px; border:1px solid #e2e8f0; box-shadow:0 20px 40px rgba(2,6,23,.2); overflow:hidden;" dir="rtl">
        <div style="padding:14px 16px; border-bottom:1px solid #e2e8f0; display:flex; align-items:center; justify-content:space-between;">
            <h5 style="margin:0; font-weight:900; color:#0f172a; font-size:16px;">تخصيص مناطق العمل</h5>
            <button type="button" onclick="closeAssignAreaPopup()" style="border:0; background:transparent; color:#64748b; font-size:20px; line-height:1;">×</button>
        </div>
        <div style="padding:14px 16px;">
            <p id="assignAreaPopupUser" style="margin:0 0 10px; color:#475569; font-weight:700; font-size:13px;"></p>
            <input id="assignAreaPopupSearch" type="text" placeholder="ابحث باسم المنطقة..." style="width:100%; border:1px solid #cbd5e1; border-radius:10px; padding:10px 12px; font-weight:700; margin-bottom:10px;">
            <div id="assignAreaPopupList" style="max-height:250px; overflow:auto; border:1px solid #e2e8f0; border-radius:10px;"></div>
            <div style="display:flex; gap:8px; justify-content:flex-end; margin-top:12px;">
                <button type="button" onclick="closeAssignAreaPopup()" style="border:1px solid #cbd5e1; background:#fff; color:#334155; border-radius:10px; padding:9px 14px; font-weight:800;">إلغاء</button>
                <button type="button" onclick="confirmAssignAreaPopup()" style="border:0; background:#0ea5e9; color:#fff; border-radius:10px; padding:9px 14px; font-weight:900;">تأكيد التخصيص</button>
            </div>
        </div>
    </div>
</div>

<div class="nisho-overlay" id="nishoOverlay">
    <div class="nisho-box">
        <h4 class="nisho-title fw-800" id="nishoTitle">جاري تنفيذ العملية...</h4>
        <p class="nisho-sub fw-600" id="nishoSub">يرجى الانتظار</p>
        <div class="nisho-track"><div class="nisho-bar" id="nishoBar"></div></div>
        <p class="nisho-note fw-700" id="nishoPercent">0%</p>
    </div>
</div>

<script src="{{ asset('libs/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script>
    let nishoInProgress = false;
    const quickAssignAreas = @json(($workAreas ?? collect())->map(fn($area) => ['id' => $area->id, 'name' => $area->name])->values());
    let assignPopupUserId = null;
    let assignPopupSelectedIds = new Set();

    function attachArabicValidation(form) {
        if (!form) return;

        const messages = {
            name: 'يرجى إدخال الاسم الكامل.',
            phone: 'يرجى إدخال رقم الهاتف.',
            email: 'يرجى إدخال بريد إلكتروني صحيح.',
            password: 'يرجى إدخال كلمة مرور (8 أحرف على الأقل).',
            role: 'يرجى اختيار الصلاحية.',
        };

        form.querySelectorAll('input, select, textarea').forEach((field) => {
            field.addEventListener('invalid', function () {
                field.setCustomValidity(messages[field.name] || 'يرجى تعبئة هذا الحقل بشكل صحيح.');

                if (field.name === 'phone' && field.value && !/^\d+$/.test(field.value)) {
                    field.setCustomValidity('رقم الهاتف يجب أن يحتوي على أرقام فقط.');
                }
            });

            field.addEventListener('input', function () {
                field.setCustomValidity('');
            });

            field.addEventListener('change', function () {
                field.setCustomValidity('');
            });
        });
    }

    function runNishoAndSubmit(form, titleText, subText) {
        const overlay = document.getElementById('nishoOverlay');
        const bar = document.getElementById('nishoBar');
        const percent = document.getElementById('nishoPercent');
        const title = document.getElementById('nishoTitle');
        const sub = document.getElementById('nishoSub');

        if (!overlay || !bar || !percent || !title || !sub) {
            form.submit();
            return;
        }

        title.textContent = titleText || 'جاري تنفيذ العملية...';
        sub.textContent = subText || 'يرجى الانتظار';
        overlay.classList.add('active');

        let progress = 0;
        const timer = setInterval(() => {
            progress = Math.min(progress + 8, 96);
            bar.style.width = progress + '%';
            percent.textContent = progress + '%';
        }, 55);

        setTimeout(() => {
            clearInterval(timer);
            bar.style.width = '100%';
            percent.textContent = '100%';
            form.submit();
        }, 850);
    }

    function enforceNumericPhone() {
        document.querySelectorAll('input[name="phone"]').forEach((input) => {
            input.addEventListener('input', function () {
                this.value = this.value.replace(/\D/g, '');
            });
        });
    }

    // إظهار/إخفاء نموذج الإضافة
    function toggleUserForm() {
        const formSection = document.getElementById('addUserFormSection');
        const mainBtnText = document.getElementById('mainBtnText');
        const mainBtnIcon = document.getElementById('mainBtnIcon');
        const mainBtn = document.getElementById('mainToggleBtn');

        if (formSection.style.display === 'none' || formSection.style.display === '') {
            formSection.style.display = 'block';
            mainBtnText.innerText = 'إغلاق النموذج';
            mainBtnIcon.innerHTML = '<line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line>';
            mainBtn.style.backgroundColor = '#64748b'; 
        } else {
            formSection.style.display = 'none';
            mainBtnText.innerText = 'إضافة مستخدم جديد';
            mainBtnIcon.innerHTML = '<line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line>';
            mainBtn.style.backgroundColor = '#ef4444'; 
        }
    }

    // إظهار حقل المنطقة للمهندس فقط 🟢
    function toggleWorkArea() {
        var role = document.getElementById('roleSelect').value;
        var workAreaDiv = document.getElementById('workAreaDiv');
        
        if(role === 'engineer') {
            workAreaDiv.style.display = 'block';
        } else {
            workAreaDiv.style.display = 'none';
            workAreaDiv.querySelectorAll('input[type="checkbox"]').forEach((cb) => cb.checked = false);
        }
    }

    // فلترة عن طريق البطاقات
    function filterUsers(role, cardElement, titleText) {
        document.querySelectorAll('.stat-card-premium').forEach(card => card.classList.remove('active-filter-card'));
        cardElement.classList.add('active-filter-card');
        document.getElementById('tableHeaderTitle').innerText = titleText;

        let rows = document.querySelectorAll('.admin-user-row');
        let visibleCount = 0;

        rows.forEach(row => {
            let rowRole = row.getAttribute('data-role');
            if (role === 'all' || rowRole === role) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        checkEmptyState(visibleCount, 'لا يوجد مستخدمين يطابقون هذا التصنيف.');
    }

    // فلترة عن طريق شريط البحث
    function searchUsers() {
        let input = document.getElementById('searchUserInput').value.toLowerCase();
        let rows = document.querySelectorAll('.admin-user-row');
        let visibleCount = 0;

        document.querySelectorAll('.stat-card-premium').forEach(card => card.classList.remove('active-filter-card'));
        document.querySelector('.stat-card-premium').classList.add('active-filter-card');
        document.getElementById('tableHeaderTitle').innerText = 'نتائج البحث...';

        rows.forEach(row => {
            let textContent = row.innerText.toLowerCase();
            if (textContent.includes(input)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        checkEmptyState(visibleCount, 'لا يوجد نتائج مطابقة للبحث.');
    }

    function checkEmptyState(count, msg) {
        let emptyRow = document.getElementById('empty-users-row');
        let emptyMsg = document.getElementById('empty-msg-text');
        if (count === 0) {
            emptyRow.style.display = '';
            emptyMsg.innerText = msg;
        } else {
            emptyRow.style.display = 'none';
        }
    }

    function toggleConfirm(id, show) {
        const defaultActions = document.getElementById('actions-default-' + id);
        const confirmActions = document.getElementById('actions-confirm-' + id);
        if (!defaultActions || !confirmActions) return;
        defaultActions.style.display = show ? 'none' : 'flex';
        confirmActions.style.display = show ? 'flex' : 'none';
    }

    function openAssignWorkAreaModal(userId, userName, preselectedIds = []) {
        if (typeof Swal === 'undefined') {
            openAssignAreaPopup(userId, userName, preselectedIds);
            return;
        }

        if (!quickAssignAreas || quickAssignAreas.length === 0) {
            Swal.fire({
                icon: 'info',
                title: 'لا توجد مناطق عمل',
                text: 'يرجى إضافة منطقة عمل أولاً ثم إعادة التخصيص.',
                confirmButtonText: 'حسناً'
            });
            return;
        }

        const selectedIds = new Set((preselectedIds || []).map(id => String(id)));

        Swal.fire({
            title: 'تخصيص منطقة عمل',
            html: `
                <div style="text-align:right;">
                    <p style="margin:0 0 10px; color:#475569; font-weight:700; font-size:13px;">المهندس: <span style="color:#0f172a; font-weight:900;">${userName}</span></p>
                    <input id="waSearchInput" class="swal2-input" placeholder="ابحث باسم المنطقة..." style="margin:0 0 10px; width:100%;">
                    <div id="waResultsBox" style="max-height:220px; overflow:auto; border:1px solid #e2e8f0; border-radius:10px;"></div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'تأكيد التخصيص',
            cancelButtonText: 'إلغاء',
            confirmButtonColor: '#0ea5e9',
            cancelButtonColor: '#64748b',
            didOpen: () => {
                const searchInput = document.getElementById('waSearchInput');
                const resultsBox = document.getElementById('waResultsBox');

                const render = (keyword = '') => {
                    const q = String(keyword || '').toLowerCase().trim();
                    const rows = quickAssignAreas.filter(area => String(area.name || '').toLowerCase().includes(q));

                    if (!rows.length) {
                        resultsBox.innerHTML = '<div style="padding:12px; text-align:center; color:#94a3b8; font-weight:700;">لا توجد منطقة مطابقة</div>';
                        return;
                    }

                    resultsBox.innerHTML = rows.map(area => `
                        <label style="display:flex; align-items:center; gap:8px; width:100%; border-bottom:1px solid #f1f5f9; background:#fff; text-align:right; padding:10px 12px; font-weight:800; color:#0f172a; cursor:pointer;">
                            <input type="checkbox" data-area-id="${area.id}" ${selectedIds.has(String(area.id)) ? 'checked' : ''} style="accent-color:#0ea5e9; width:16px; height:16px;">
                            <span>${area.name}</span>
                        </label>
                    `).join('');

                    resultsBox.querySelectorAll('input[data-area-id]').forEach(chk => {
                        chk.addEventListener('change', () => {
                            const id = String(chk.getAttribute('data-area-id'));
                            if (chk.checked) selectedIds.add(id);
                            else selectedIds.delete(id);
                        });
                    });
                };

                searchInput.addEventListener('input', () => render(searchInput.value));
                render('');
            },
            preConfirm: () => {
                if (selectedIds.size === 0) {
                    Swal.showValidationMessage('يرجى اختيار منطقة عمل واحدة على الأقل.');
                    return false;
                }
                return Array.from(selectedIds);
            }
        }).then((result) => {
            if (!result.isConfirmed) return;
            submitQuickAssignWorkArea(userId, result.value);
        });
    }

    function openAssignAreaPopup(userId, userName, preselectedIds = []) {
        assignPopupUserId = userId;
        assignPopupSelectedIds = new Set((preselectedIds || []).map(id => String(id)));

        const popup = document.getElementById('assignAreaPopup');
        const userText = document.getElementById('assignAreaPopupUser');
        const search = document.getElementById('assignAreaPopupSearch');
        if (userText) userText.textContent = 'المهندس: ' + (userName || '---');
        if (search) search.value = '';

        renderAssignAreaPopupList('');
        if (popup) popup.style.display = 'flex';
    }

    function closeAssignAreaPopup() {
        const popup = document.getElementById('assignAreaPopup');
        if (popup) popup.style.display = 'none';
    }

    function renderAssignAreaPopupList(keyword = '') {
        const list = document.getElementById('assignAreaPopupList');
        if (!list) return;

        const q = String(keyword || '').toLowerCase().trim();
        const rows = (quickAssignAreas || []).filter(a => String(a.name || '').toLowerCase().includes(q));

        if (!rows.length) {
            list.innerHTML = '<div style="padding:12px; text-align:center; color:#94a3b8; font-weight:700;">لا توجد منطقة مطابقة</div>';
            return;
        }

        list.innerHTML = rows.map(area => `
            <label style="display:flex; align-items:center; gap:8px; width:100%; border-bottom:1px solid #f1f5f9; background:#fff; text-align:right; padding:10px 12px; font-weight:800; color:#0f172a; cursor:pointer;">
                <input type="checkbox" data-popup-area-id="${area.id}" ${assignPopupSelectedIds.has(String(area.id)) ? 'checked' : ''} style="accent-color:#0ea5e9; width:16px; height:16px;">
                <span>${area.name}</span>
            </label>
        `).join('');

        list.querySelectorAll('input[data-popup-area-id]').forEach(chk => {
            chk.addEventListener('change', () => {
                const id = String(chk.getAttribute('data-popup-area-id'));
                if (chk.checked) assignPopupSelectedIds.add(id);
                else assignPopupSelectedIds.delete(id);
            });
        });
    }

    function confirmAssignAreaPopup() {
        if (!assignPopupUserId) return;
        if (assignPopupSelectedIds.size === 0) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'warning', title: 'تنبيه', text: 'يرجى اختيار منطقة واحدة على الأقل.' });
            }
            return;
        }

        closeAssignAreaPopup();
        submitQuickAssignWorkArea(assignPopupUserId, Array.from(assignPopupSelectedIds));
    }

    function submitQuickAssignWorkArea(userId, areaIds) {
        const form = document.getElementById('quickAssignWorkAreaForm');
        const inputsWrap = document.getElementById('quickAssignWorkAreaInputs');
        if (!form || !inputsWrap) return;

        const base = form.dataset.actionBase || '';
        form.action = `${base}/${userId}/assign-work-area`;
        inputsWrap.innerHTML = '';
        (areaIds || []).forEach((id) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'work_area_ids[]';
            input.value = id;
            inputsWrap.appendChild(input);
        });

        if (form.dataset.nishoDone === '1') return;
        form.dataset.nishoDone = '1';
        runNishoAndSubmit(form, 'جاري تخصيص المناطق...', 'يتم ربط المهندس بمناطق العمل المختارة');
    }

    // تشغيل الدالة عند تحميل الصفحة
    document.addEventListener("DOMContentLoaded", function() {
        toggleWorkArea();
        enforceNumericPhone();

        const assignPopupSearch = document.getElementById('assignAreaPopupSearch');
        if (assignPopupSearch) {
            assignPopupSearch.addEventListener('input', function () {
                renderAssignAreaPopupList(assignPopupSearch.value || '');
            });
        }

        @if($errors->any() || old('name') || old('email') || old('phone'))
            const formSection = document.getElementById('addUserFormSection');
            const mainBtnText = document.getElementById('mainBtnText');
            const mainBtnIcon = document.getElementById('mainBtnIcon');
            const mainBtn = document.getElementById('mainToggleBtn');
            if (formSection) formSection.style.display = 'block';
            if (mainBtnText) mainBtnText.innerText = 'إغلاق النموذج';
            if (mainBtnIcon) mainBtnIcon.innerHTML = '<line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line>';
            if (mainBtn) mainBtn.style.backgroundColor = '#64748b';
        @endif

        const createForm = document.getElementById('createUserForm');
        const saveBtn = document.getElementById('saveUserBtn');
        const quickAssignButtons = document.querySelectorAll('.quick-assign-btn');

        if (createForm) {
            attachArabicValidation(createForm);

            createForm.addEventListener('submit', function (event) {
                if (createForm.dataset.nishoDone === '1') return;

                if (!createForm.checkValidity()) {
                    event.preventDefault();
                    createForm.reportValidity();
                    return;
                }

                event.preventDefault();
                createForm.dataset.nishoDone = '1';
                if (saveBtn) saveBtn.disabled = true;
                nishoInProgress = true;
                runNishoAndSubmit(createForm, 'جاري حفظ المستخدم...', 'يتم تجهيز البيانات للحفظ');
            });
        }

        document.querySelectorAll('.nisho-delete-form').forEach((form) => {
            form.addEventListener('submit', function (event) {
                if (form.dataset.nishoDone === '1') return;
                event.preventDefault();
                form.dataset.nishoDone = '1';
                nishoInProgress = true;
                runNishoAndSubmit(form, 'جاري حذف المستخدم...', 'يتم حذف الحساب من النظام');
            });
        });

        quickAssignButtons.forEach((btn) => {
            btn.addEventListener('click', function () {
                const userId = this.dataset.userId;
                const userName = this.dataset.userName || '';
                let selectedIds = [];
                try {
                    selectedIds = JSON.parse(this.dataset.selectedIds || '[]');
                } catch (e) {
                    selectedIds = [];
                }
                openAssignWorkAreaModal(userId, userName, selectedIds);
            });
        });
    });
</script>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

@if(session('success'))
<script>
    Swal.fire({ toast: true, position: "top-end", showConfirmButton: false, timer: 3000, icon: "success", title: "{{ session('success') }}" });
</script>
@endif
@endsection