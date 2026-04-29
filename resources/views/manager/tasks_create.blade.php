@extends('layouts.app')

@section('content')
{{-- Select2 CSS --}}
<link href="{{ asset('libs/select2/css/select2.min.css') }}" rel="stylesheet"/>

<style>
    @import url('{{ asset("libs/fonts/cairo/cairo.css") }}');

    .task-create-page, .task-create-page * { font-family: 'Cairo', sans-serif !important; }
    .task-create-page { width:100%; max-width:100%; margin:0; padding:20px 10px 28px; }

    .top-head { display:flex; justify-content:flex-start; align-items:center; gap:10px; margin-bottom:16px; flex-wrap:wrap; }
    .title { margin:0; color:#0f172a; font-size:30px; font-weight:900; }
    .subtitle { margin:4px 0 0; color:#64748b; font-size:14px; font-weight:700; }

    .card-main { background:#fff; border:1px solid #e2e8f0; border-radius:14px; box-shadow:0 6px 16px rgba(0,0,0,.05); overflow:hidden; }
    .card-head { padding:14px 16px; border-bottom:1px solid #e2e8f0; background:#f8fafc; display:flex; align-items:center; gap:10px; }
    .card-head h2 { margin:0; font-size:18px; color:#0f172a; font-weight:900; }
    .card-body { padding:16px; }

    /* ─── Scope Toggle ─── */
    .scope-label { display:block; margin-bottom:9px; color:#334155; font-size:13px; font-weight:800; }
    .scope-group { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:16px; }
    .scope-btn {
        flex:1; min-width:140px; border:2px solid #e2e8f0; background:#f8fafc;
        color:#64748b; border-radius:12px; padding:12px 8px; font-size:14px;
        font-weight:800; cursor:pointer; display:flex; align-items:center;
        justify-content:center; gap:8px; transition:.18s;
    }
    .scope-btn:hover { border-color:#3b82f6; color:#1d4ed8; background:#eff6ff; }
    .scope-btn.active { border-color:#1d4ed8; background:#1d4ed8; color:#fff; }
    .scope-btn .scope-icon { font-size:20px; }

    /* ─── Form Sections ─── */
    .form-section { border:1px solid #e2e8f0; border-radius:12px; padding:14px; background:#fafbfc; margin-bottom:14px; }
    .form-section-title { font-size:13px; font-weight:900; color:#475569; margin-bottom:12px; display:flex; align-items:center; gap:6px; }

    .site-skip-wrap {
        display:flex; align-items:flex-start; gap:10px; cursor:pointer;
        background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:10px 12px;
    }
    .site-skip-wrap input[type="checkbox"] { width:18px; height:18px; margin-top:2px; accent-color:#1d4ed8; }
    .site-skip-title { font-size:13px; font-weight:900; color:#0f172a; margin-bottom:2px; }
    .site-skip-sub { font-size:12px; font-weight:700; color:#64748b; }

    /* ─── Labels / Inputs ─── */
    .custom-label { display:block; margin-bottom:7px; color:#334155; font-size:13px; font-weight:800; }
    .field-wrap { margin-bottom:14px; }
    .custom-input, .custom-select, .custom-textarea {
        width:100%; border:1px solid #cbd5e1; border-radius:10px; padding:11px 12px;
        background:#f8fafc; color:#0f172a; font-size:14px; font-weight:700; outline:none; transition:.2s;
    }
    .custom-input:focus, .custom-select:focus, .custom-textarea:focus {
        border-color:#3b82f6; background:#fff; box-shadow:0 0 0 3px rgba(59,130,246,.12);
    }

    /* ─── Select2 Overrides ─── */
    .select2-container--default .select2-selection--single,
    .select2-container--default .select2-selection--multiple {
        border:1px solid #cbd5e1 !important; border-radius:10px !important;
        background:#f8fafc !important; min-height:44px !important; font-family:'Cairo',sans-serif !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height:44px !important; padding-right:12px !important; padding-left:28px !important;
        font-size:14px !important; font-weight:700 !important; color:#0f172a !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__rendered { padding:4px 8px !important; }
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background:#1d4ed8 !important; border:none !important; color:#fff !important;
        border-radius:6px !important; padding:2px 8px !important; font-size:12px !important; font-weight:700 !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove { color:#bfdbfe !important; margin-left:4px !important; }
    .select2-container--focus .select2-selection--single,
    .select2-container--focus .select2-selection--multiple {
        border-color:#3b82f6 !important; box-shadow:0 0 0 3px rgba(59,130,246,.12) !important;
    }
    .select2-dropdown { border:1px solid #e2e8f0 !important; border-radius:10px !important; font-family:'Cairo',sans-serif !important; }
    .select2-results__option { font-size:13px !important; font-weight:700 !important; padding:8px 12px !important; }
    .select2-results__option--highlighted { background:#1d4ed8 !important; }
    .select2-search--dropdown input { border-radius:8px !important; border:1px solid #cbd5e1 !important; font-family:'Cairo',sans-serif !important; }

    /* ─── Visit Cards ─── */
    .visits-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:10px; margin-top:6px; }
    .visit-card {
        border:2px solid #e2e8f0; border-radius:12px; padding:12px 14px;
        cursor:pointer; transition:.18s; user-select:none; position:relative;
    }
    .visit-card:hover { transform:translateY(-2px); box-shadow:0 4px 12px rgba(0,0,0,.1); }
    .visit-card.past    { background:#fff7ed; border-color:#f97316; }
    .visit-card.current { background:#f0fdf4; border-color:#16a34a; }
    .visit-card.future  { background:#eff6ff; border-color:#3b82f6; }
    .visit-card.completed { background:#f1f5f9; border-color:#94a3b8; cursor:not-allowed; opacity:.95; }
    .visit-card.selected { box-shadow:0 0 0 3px rgba(29,78,216,.4); }
    .visit-card.past.selected    { border-color:#ea580c; box-shadow:0 0 0 3px rgba(249,115,22,.35); }
    .visit-card.current.selected { border-color:#15803d; box-shadow:0 0 0 3px rgba(22,163,74,.35);  }
    .visit-card.future.selected  { border-color:#1d4ed8; box-shadow:0 0 0 3px rgba(59,130,246,.35); }
    .visit-card-badge { display:inline-block; font-size:11px; font-weight:900; padding:2px 8px; border-radius:6px; margin-bottom:6px; }
    .past    .visit-card-badge { background:#f97316; color:#fff; }
    .current .visit-card-badge { background:#16a34a; color:#fff; }
    .future  .visit-card-badge { background:#3b82f6; color:#fff; }
    .visit-card-num  { font-size:15px; font-weight:900; color:#0f172a; margin-bottom:2px; }
    .visit-card-date { font-size:12px; font-weight:700; color:#64748b; }
    .visit-card-check {
        position:absolute; top:8px; left:8px; width:20px; height:20px;
        border-radius:50%; display:flex; align-items:center; justify-content:center;
        background:#fff; border:2px solid #e2e8f0; font-size:12px; transition:.18s;
    }
    .visit-card.selected .visit-card-check { background:#1d4ed8; border-color:#1d4ed8; color:#fff; }
    .visit-none { color:#94a3b8; font-size:13px; font-weight:700; padding:8px 0; }

    /* ─── Emergency Visit Cards ─── */
    .emergency-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(210px,1fr)); gap:10px; }
    .emergency-card {
        border:2px solid #e2e8f0; border-radius:12px; padding:12px 14px; transition:.18s;
        position:relative; cursor:pointer; background:#fff;
    }
    .emergency-card:hover { transform:translateY(-2px); box-shadow:0 4px 12px rgba(0,0,0,.09); }
    .emergency-card .em-title { font-size:14px; font-weight:900; color:#0f172a; margin-bottom:4px; }
    .emergency-card .em-sub { font-size:12px; font-weight:700; color:#64748b; }
    .emergency-card .em-badge {
        position:absolute; top:8px; left:8px; font-size:10px; font-weight:900;
        border-radius:999px; padding:3px 8px;
    }
    .emergency-card.available { background:#eff6ff; border-color:#3b82f6; }
    .emergency-card.available .em-badge { background:#3b82f6; color:#fff; }
    .emergency-card.in-progress { background:#fff7ed; border-color:#f97316; cursor:not-allowed; }
    .emergency-card.in-progress .em-badge { background:#f97316; color:#fff; }
    .emergency-card.completed { background:#f1f5f9; border-color:#94a3b8; cursor:not-allowed; opacity:.9; }
    .emergency-card.completed .em-badge { background:#334155; color:#fff; }
    .emergency-card.independent { background:#ecfdf5; border-color:#10b981; }
    .emergency-card.independent .em-badge { background:#10b981; color:#fff; }
    .emergency-card.selected {
        border-color:#1d4ed8 !important;
        box-shadow:0 0 0 3px rgba(29,78,216,.35);
    }

    /* ─── Description ─── */
    .desc-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:7px; }
    .btn-auto-desc {
        border:1px solid #3b82f6; background:#eff6ff; color:#1d4ed8; border-radius:8px;
        padding:5px 10px; font-size:12px; font-weight:800; cursor:pointer;
        display:inline-flex; align-items:center; gap:5px; transition:.15s;
    }
    .btn-auto-desc:hover { background:#1d4ed8; color:#fff; }

    /* ─── Actions ─── */
    .action-bar {
        margin-top:14px; padding-top:12px; border-top:1px dashed #e2e8f0;
        display:flex; justify-content:flex-end; gap:8px; flex-wrap:wrap;
    }
    .btn-save {
        border:none; background:#0f172a; color:#fff; border-radius:10px;
        padding:10px 20px; font-size:13px; font-weight:900; cursor:pointer;
        display:inline-flex; align-items:center; gap:8px;
    }
    .btn-cancel {
        border:1px solid #cbd5e1; background:#fff; color:#334155; border-radius:10px;
        padding:10px 16px; font-size:13px; font-weight:900; text-decoration:none;
        display:inline-flex; align-items:center; gap:8px;
    }
    .error-box {
        background:#fef2f2; color:#991b1b; border:1px solid #fecaca;
        border-radius:10px; padding:10px 12px; margin-bottom:12px; font-size:12px; font-weight:800;
    }

    /* ─── Nisho ─── */
    .nisho-overlay {
        position:fixed; inset:0; z-index:3000; background:rgba(15,23,42,.45);
        backdrop-filter:blur(4px); display:none; align-items:center; justify-content:center;
    }
    .nisho-overlay.active { display:flex; }
    .nisho-box {
        width:min(430px,92vw); background:#fff; border-radius:16px;
        border:1px solid #e2e8f0; box-shadow:0 18px 40px rgba(2,6,23,.25);
        padding:18px; text-align:right; animation:nishoIn .22s ease;
    }
    .nisho-title { color:#0f172a; font-size:16px !important; margin-bottom:8px; }
    .nisho-sub   { color:#64748b; font-size:13px !important; margin-bottom:12px; }
    .nisho-track { width:100%; height:8px; background:#eef2f7; border-radius:999px; overflow:hidden; border:1px solid #e2e8f0; }
    .nisho-bar   { width:0; height:100%; border-radius:999px; background:linear-gradient(90deg,#ef4444,#b91c1c); transition:width .15s linear; }
    .nisho-note  { margin-top:8px; color:#475569; font-size:12px !important; }
    @keyframes nishoIn {
        from { opacity:0; transform:translateY(6px) scale(.98); }
        to   { opacity:1; transform:translateY(0)  scale(1);    }
    }

    @media (max-width:768px) {
        .title { font-size:24px; }
        .action-bar { justify-content:stretch; }
        .action-bar .btn-save, .action-bar .btn-cancel { width:100%; justify-content:center; }
    }
</style>

<div class="task-create-page" dir="rtl">
    @php
        $customersList = $customers ?? collect();
        $engineersList = $engineers ?? collect();
        $taskModel = $task ?? null;
        $isEdit = (bool) $taskModel;

        $selectedScope = old('task_scope', optional($taskModel)->task_scope ?? 'customer');
        $selectedType = old('task_type', optional($taskModel)->task_type ?? '');
        $selectedCustomer = old('customer_id', optional($taskModel)->customer_id ?? '');
        $selectedSite = old('site_id', optional($taskModel)->site_id ?? '');
        $selectedVisit = old('visit_id', optional($taskModel)->visit_id ?? '');
        $selectedDescription = old('description', optional($taskModel)->description ?? '');
        $selectedEmergencyKind = old('emergency_visit_kind', optional($taskModel)->emergency_visit_kind ?? '');
        $selectedEmergencyNumber = old('emergency_visit_number', optional($taskModel)->emergency_visit_number ?? '');
        $selectedSkipSite = old('skip_site_selection', '0');
        $selectedEngineerIds = old('engineer_ids', $taskModel ? (json_decode($taskModel->engineer_ids ?? '[]', true) ?: [$taskModel->engineer_id]) : []);
        $selectedPriority = old('priority_level', optional($taskModel)->priority_level ?? 'medium');
        $selectedRequiresDocumentation = old('requires_documentation', optional($taskModel)->requires_documentation ?? '1');
    @endphp

    <div class="top-head">
        <div>
            <h1 class="title">{{ $isEdit ? 'تعديل المهمة' : 'إضافة مهمة جديدة' }}</h1>
            <p class="subtitle">{{ $isEdit ? 'نفس نموذج الإضافة مع تحديث البيانات وإرسال إشعار.' : 'حدد النطاق ونوع المهمة ثم أسندها للمهندسين المناسبين.' }}</p>
        </div>
    </div>

    <div class="card-main">
        <div class="card-head">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <h2>بيانات المهمة</h2>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="error-box">
                    @foreach ($errors->all() as $error)<div>• {{ $error }}</div>@endforeach
                </div>
            @endif

            <form action="{{ $isEdit ? route('tasks.update', $taskModel->id) : route('tasks.store') }}" method="POST" id="taskForm">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif
                <input type="hidden" name="task_scope" id="taskScopeInput" value="{{ $selectedScope }}">
                <input type="hidden" name="visit_id"   id="visitIdHidden"  value="{{ $selectedVisit }}">
                <input type="hidden" name="emergency_visit_kind" id="emergencyVisitKind" value="{{ $selectedEmergencyKind }}">
                <input type="hidden" name="emergency_visit_number" id="emergencyVisitNumber" value="{{ $selectedEmergencyNumber }}">
                <input type="hidden" name="skip_site_selection" id="skipSiteHidden" value="{{ $selectedSkipSite }}">

                {{-- ══ 1. نطاق المهمة ══ --}}
                <span class="scope-label">📋 نطاق المهمة</span>
                <div class="scope-group">
                    <button type="button" class="scope-btn {{ $selectedScope === 'customer' ? 'active' : '' }}" data-scope="customer" id="scopeBtnCustomer">
                        <span class="scope-icon">👤</span> لعميل مسجل
                    </button>
                    <button type="button" class="scope-btn {{ $selectedScope === 'general' ? 'active' : '' }}" data-scope="general" id="scopeBtnGeneral">
                        <span class="scope-icon">🌐</span> مهمة عامة
                    </button>
                </div>

                {{-- ══ 2. اختيار العميل ══ --}}
                <div id="customerSection" class="form-section" style="{{ $selectedScope === 'general' ? 'display:none' : '' }}">
                    <div class="form-section-title">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        بيانات العميل
                    </div>
                    <div class="field-wrap" style="margin-bottom:0">
                        <label class="custom-label" for="customerSelect">العميل</label>
                        <select name="customer_id" id="customerSelect" style="width:100%">
                            <option value=""></option>
                            @foreach($customersList as $c)
                                <option value="{{ $c->id }}" data-name="{{ $c->name }}" {{ (string)$selectedCustomer === (string)$c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- ══ 3. نوع المهمة ══ --}}
                <div class="field-wrap" id="taskTypeSection" style="{{ $selectedScope === 'general' ? 'display:none' : '' }}">
                    <label class="custom-label" for="taskType">نوع المهمة</label>
                    <select name="task_type" id="taskType" class="custom-select" required>
                        <option value="" disabled {{ $selectedType ? '' : 'selected' }}>-- اختر نوع المهمة --</option>
                        <option class="opt-customer" value="visit"       {{ $selectedType==='visit'       ?'selected':'' }} {{ $selectedScope==='general'?'style=display:none':'' }}>📅 زيارة دورية</option>
                        <option class="opt-customer" value="extra_visit" {{ $selectedType==='extra_visit' ?'selected':'' }} {{ $selectedScope==='general'?'style=display:none':'' }}>➕ زيارة إضافية لعميل</option>
                        <option class="opt-customer" value="emergency"   {{ $selectedType==='emergency'   ?'selected':'' }} {{ $selectedScope==='general'?'style=display:none':'' }}>🚨 طوارئ لعميل</option>
                        <option class="opt-general"  value="general"     {{ $selectedType==='general'     ?'selected':'' }} style="{{ $selectedScope==='general'?'':'display:none' }}">🔧 مهمة عامة</option>
                    </select>
                </div>

                {{-- ══ 4A. مفتاح تجاوز الموقع (للزيارة الإضافية) ══ --}}
                <div id="siteSkipSection" class="form-section" style="display:none">
                    <div class="form-section-title">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        خيار الموقع للزيارة الإضافية
                    </div>
                    <label class="site-skip-wrap" for="skipSiteToggle">
                        <input type="checkbox" id="skipSiteToggle" {{ $selectedSkipSite === '1' ? 'checked' : '' }}>
                        <span>
                            <div class="site-skip-title">ليس لديه مواقع / يوجد موقع جديد غير مضاف</div>
                            <div class="site-skip-sub">عند التفعيل سيتم إنشاء الزيارة الإضافية بدون اختيار موقع.</div>
                        </span>
                    </label>
                </div>

                {{-- ══ 4. الموقع ══ --}}
                <div id="siteSection" class="form-section" style="display:none">
                    <div class="form-section-title">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        الموقع الجغرافي
                    </div>
                    <div class="field-wrap" style="margin-bottom:0">
                        <label class="custom-label" for="siteSelect">الموقع</label>
                        <select name="site_id" id="siteSelect" class="custom-select" data-old-site="{{ $selectedSite }}">
                            <option value="">-- يرجى اختيار العميل أولاً --</option>
                        </select>
                    </div>
                </div>

                {{-- ══ 5. بطاقات الزيارات ══ --}}
                <div id="visitsSection" class="form-section" style="display:none">
                    <div class="form-section-title">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        الزيارات غير المكتملة
                        <span style="font-size:11px;color:#94a3b8;font-weight:700;margin-right:4px;">(تظهر كل الزيارات؛ المكتملة للعرض فقط)</span>
                    </div>
                    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:10px;font-size:12px;font-weight:700;color:#475569;">
                        <span style="display:flex;align-items:center;gap:5px;"><span style="width:10px;height:10px;border-radius:50%;background:#16a34a;display:inline-block"></span>هذا الشهر</span>
                        <span style="display:flex;align-items:center;gap:5px;"><span style="width:10px;height:10px;border-radius:50%;background:#f97316;display:inline-block"></span>ماضية</span>
                        <span style="display:flex;align-items:center;gap:5px;"><span style="width:10px;height:10px;border-radius:50%;background:#3b82f6;display:inline-block"></span>قادمة</span>
                        <span style="display:flex;align-items:center;gap:5px;"><span style="width:10px;height:10px;border-radius:50%;background:#64748b;display:inline-block"></span>مكتملة</span>
                    </div>
                    <div id="visitCards" class="visits-grid">
                        <div class="visit-none">اختر الموقع لعرض الزيارات.</div>
                    </div>
                </div>

                {{-- ══ 6. زيارات الطوارئ ══ --}}
                <div id="emergencySection" class="form-section" style="display:none">
                    <div class="form-section-title">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        اختيار زيارة الطوارئ
                    </div>
                    <div style="font-size:12px;font-weight:700;color:#64748b;margin-bottom:8px;">
                        عند اكتمال الزيارة تظهر كبوكس مكتمل في آخر القائمة. وعند اكتمال كل الزيارات يظهر صندوق زيارة بفاتورة مستقلة.
                    </div>
                    <div id="emergencyCards" class="emergency-grid">
                        <div class="visit-none">اختر الموقع أولاً لعرض زيارات الطوارئ.</div>
                    </div>
                </div>

                {{-- ══ 7. المهندسون (multi-select) ══ --}}
                <div class="form-section">
                    <div class="form-section-title">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        المهندسون المسؤولون
                    </div>
                    <div class="field-wrap" style="margin-bottom:0">
                        <label class="custom-label" for="engineerSelect">اختر مهندسًا أو أكثر</label>
                        <select name="engineer_ids[]" id="engineerSelect" multiple style="width:100%">
                            @foreach($engineersList as $eng)
                                <option value="{{ $eng->id }}" data-name="{{ $eng->name }}"
                                    {{ in_array($eng->id, (array) $selectedEngineerIds) ? 'selected' : '' }}>
                                    {{ $eng->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-4"/></svg>
                        إعدادات التنفيذ الميداني
                    </div>
                    <div class="field-wrap">
                        <label class="custom-label" for="priorityLevel">أولوية المهمة</label>
                        <select name="priority_level" id="priorityLevel" class="custom-select">
                            <option value="low" {{ $selectedPriority === 'low' ? 'selected' : '' }}>منخفضة</option>
                            <option value="medium" {{ $selectedPriority === 'medium' ? 'selected' : '' }}>متوسطة</option>
                            <option value="high" {{ $selectedPriority === 'high' ? 'selected' : '' }}>مرتفعة</option>
                            <option value="urgent" {{ $selectedPriority === 'urgent' ? 'selected' : '' }}>عاجلة</option>
                        </select>
                    </div>
                    <div class="field-wrap" style="margin-bottom:0">
                        <label class="site-skip-wrap" for="requiresDocumentationToggle">
                            <input type="hidden" name="requires_documentation" value="0">
                            <input type="checkbox" id="requiresDocumentationToggle" name="requires_documentation" value="1" {{ (string)$selectedRequiresDocumentation === '1' ? 'checked' : '' }}>
                            <span>
                                <div class="site-skip-title">التوثيق مطلوب قبل إغلاق المهمة</div>
                                <div class="site-skip-sub">فعّل هذا الخيار إذا كان يجب على المهندس رفع مرفق أو إثبات تنفيذ قبل الاعتماد النهائي.</div>
                            </span>
                        </label>
                    </div>
                </div>

                {{-- ══ 8. وصف المهمة ══ --}}
                <div class="field-wrap">
                    <div class="desc-header">
                        <label class="custom-label" for="descriptionField" style="margin-bottom:0">وصف المهمة</label>
                        <button type="button" class="btn-auto-desc" id="btnAutoDesc">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            توليد تلقائي
                        </button>
                    </div>
                    <textarea name="description" id="descriptionField" class="custom-textarea" rows="4"
                        placeholder="اكتب وصف المهمة أو اضغط «توليد تلقائي»...">{{ $selectedDescription }}</textarea>
                </div>

                {{-- ══ Actions ══ --}}
                <div class="action-bar">
                    <a href="{{ route('tasks.index') }}" class="btn-cancel">إلغاء</a>
                    <button type="submit" class="btn-save" id="taskCreateSubmitBtn">
                        {{ $isEdit ? 'تحديث المهمة' : 'حفظ المهمة' }}
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Nisho Overlay --}}
<div class="nisho-overlay" id="nishoOverlay">
    <div class="nisho-box">
        <h4 class="nisho-title">{{ $isEdit ? 'جاري تحديث المهمة...' : 'جاري إكمال إضافة المهمة...' }}</h4>
        <p class="nisho-sub">{{ $isEdit ? 'يتم الآن حفظ التحديث وإرسال الإشعار البريدي' : 'يتم الآن الحفظ وإرسال الإشعار البريدي حسب الإعدادات' }}</p>
        <div class="nisho-track"><div class="nisho-bar" id="nishoBar"></div></div>
        <div class="nisho-note">NISHO • secure action</div>
    </div>
</div>

<script src="{{ asset('libs/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('libs/select2/js/select2.min.js') }}"></script>

<script>
/* ══ STATE ══ */
var currentScope       = '{{ $selectedScope }}';
var currentType        = '{{ $selectedType }}';
var currentCustomerId  = '{{ $selectedCustomer }}';
var currentCustomerName = '';
var currentSiteId      = null;
var currentSiteName    = '';
var selectedVisitId    = null;
var selectedVisitNum   = '';
var selectedVisitDate  = '';
var skipSiteSelection  = '{{ $selectedSkipSite }}' === '1';
var selectedEmergencyKind = '{{ $selectedEmergencyKind }}';
var selectedEmergencyNumber = '{{ $selectedEmergencyNumber }}';
var nishoTimer         = null;

/* ══ INIT ══ */
$(function () {

    /* --- Select2: Customer --- */
    $('#customerSelect').select2({
        dir: 'rtl',
        placeholder: '🔍 ابحث عن عميل...',
        allowClear: true,
        width: '100%',
        language: { noResults: function() { return 'لا توجد نتائج'; } }
    }).on('change', function () {
        currentCustomerId   = this.value || null;
        currentCustomerName = $(this).find('option:selected').data('name') || '';
        resetSiteAndVisit();
        resetEmergencySelection();
        if (shouldShowSiteSection()) {
            showSiteSection();
            loadSites(currentCustomerId);
        } else {
            $('#siteSection').hide();
        }
        autoGenerateDescription();
    });

    /* --- Select2: Engineers --- */
    $('#engineerSelect').select2({
        dir: 'rtl',
        placeholder: '👷 ابحث عن مهندس...',
        allowClear: true,
        width: '100%',
        language: { noResults: function() { return 'لا يوجد مهندس بهذا الاسم'; } }
    }).on('change', function () {
        autoGenerateDescription();
    });

    /* --- Task Type --- */
    $('#taskType').on('change', function () {
        currentType = this.value;
        handleTypeChange();
        autoGenerateDescription();
    });

    /* --- Skip site for extra visit --- */
    $('#skipSiteToggle').on('change', function () {
        skipSiteSelection = $(this).is(':checked');
        $('#skipSiteHidden').val(skipSiteSelection ? '1' : '0');

        if (skipSiteSelection) {
            resetSiteAndVisit();
            $('#siteSection').hide();
            $('#visitsSection').hide();
            $('#emergencySection').hide();
        } else if (shouldShowSiteSection()) {
            showSiteSection();
            loadSites(currentCustomerId);
        }

        autoGenerateDescription();
    });

    /* --- Scope Buttons --- */
    $('.scope-btn').on('click', function () {
        $('.scope-btn').removeClass('active');
        $(this).addClass('active');
        currentScope = $(this).data('scope');
        $('#taskScopeInput').val(currentScope);

        if (currentScope === 'customer') {
            $('.opt-customer').show();
            $('.opt-general').hide();
            $('#customerSection').show();
            $('#taskTypeSection').show();

            if (currentType === 'general') {
                currentType = '';
                $('#taskType').val('');
            }
        } else {
            $('.opt-customer').hide();
            $('.opt-general').show();
            $('#customerSection').hide();
            $('#taskTypeSection').hide();
            $('#siteSection').hide();
            $('#visitsSection').hide();
            $('#emergencySection').hide();
            resetEmergencySelection();

            currentType = 'general';
            $('#taskType').val('general');
        }

        handleTypeChange();
        autoGenerateDescription();
    });

    /* --- Auto-desc button --- */
    $('#btnAutoDesc').on('click', autoGenerateDescription);

    /* --- Nisho on submit --- */
    $('#taskForm').on('submit', function () {
        runNishoOnTaskCreate();
    });

    /* --- Restore state on old() values --- */
    if (currentCustomerId) {
        currentCustomerName = $('#customerSelect option[value="' + currentCustomerId + '"]').data('name') || '';
    }
    if (currentType) {
        handleTypeChange();
    }
    // Set correct scope options visibility
    if (currentScope === 'general') {
        $('.opt-customer').hide();
        $('.opt-general').show();
        $('#customerSection').hide();
        $('#taskTypeSection').hide();
        currentType = 'general';
        $('#taskType').val('general');
    } else {
        $('#taskTypeSection').show();
    }
});

/* ══ TYPE CHANGE HANDLER ══ */
function handleTypeChange() {
    var showSkipForExtra = (currentScope === 'customer' && currentType === 'extra_visit');
    $('#siteSkipSection').toggle(showSkipForExtra);

    if (!showSkipForExtra) {
        skipSiteSelection = false;
        $('#skipSiteToggle').prop('checked', false);
        $('#skipSiteHidden').val('0');
    }

    if (shouldShowSiteSection()) {
        showSiteSection();
        loadSites(currentCustomerId);
    } else {
        $('#siteSection').hide();
        $('#visitsSection').hide();
    }
    if (currentType !== 'visit') {
        $('#visitsSection').hide();
        selectedVisitId = null;
        $('#visitIdHidden').val('');
    }

    if (currentScope === 'customer' && currentType === 'emergency' && currentSiteId) {
        $('#emergencySection').show();
        loadEmergencyVisits(currentSiteId);
    } else {
        $('#emergencySection').hide();
        resetEmergencySelection();
    }
}

function showSiteSection() {
    $('#siteSection').show();
}

function shouldShowSiteSection() {
    if (currentScope !== 'customer' || !currentCustomerId) {
        return false;
    }

    if (currentType === 'visit' || currentType === 'emergency') {
        return true;
    }

    if (currentType === 'extra_visit') {
        return !skipSiteSelection;
    }

    return false;
}

function resetSiteAndVisit() {
    currentSiteId  = null;
    currentSiteName = '';
    selectedVisitId = null;
    $('#siteSelect').html('<option value="">-- يرجى اختيار العميل أولاً --</option>');
    $('#visitCards').html('<div class="visit-none">اختر الموقع لعرض الزيارات.</div>');
    $('#visitIdHidden').val('');
    $('#visitsSection').hide();
}

function resetEmergencySelection() {
    selectedEmergencyKind = '';
    selectedEmergencyNumber = '';
    $('#emergencyVisitKind').val('');
    $('#emergencyVisitNumber').val('');
    $('#emergencyCards').html('<div class="visit-none">اختر الموقع أولاً لعرض زيارات الطوارئ.</div>');
}

/* ══ LOAD SITES ══ */
function loadSites(customerId) {
    $('#siteSelect').html('<option value="">⏳ جاري التحميل...</option>');

    $.getJSON('/manager/get-sites/' + customerId, function (data) {
        if (!data.length) {
            $('#siteSelect').html('<option value="">⚠️ لا توجد مواقع لهذا العميل</option>');

            if (currentType === 'extra_visit') {
                skipSiteSelection = true;
                $('#skipSiteToggle').prop('checked', true);
                $('#skipSiteHidden').val('1');
                $('#siteSection').hide();
            }

            return;
        }
        var html = '<option value="">-- اختر الموقع --</option>';
        var oldSite = $('#siteSelect').data('old-site') || '';
        $.each(data, function (i, site) {
            var selected = String(oldSite) === String(site.id) ? ' selected' : '';
            html += '<option value="' + site.id + '" data-name="' + site.site_name + '"' + selected + '>' + site.site_name + '</option>';
        });
        $('#siteSelect').html(html);

        $('#siteSelect').off('change').on('change', function () {
            currentSiteId   = this.value || null;
            currentSiteName = $(this).find('option:selected').data('name') || '';
            selectedVisitId = null;
            $('#visitIdHidden').val('');
            resetEmergencySelection();

            if (currentSiteId && currentType === 'visit') {
                $('#visitsSection').show();
                loadVisits(currentSiteId);
            } else {
                $('#visitsSection').hide();
                $('#visitCards').html('<div class="visit-none">اختر الموقع لعرض الزيارات.</div>');
            }

            if (currentSiteId && currentType === 'emergency') {
                $('#emergencySection').show();
                loadEmergencyVisits(currentSiteId);
            } else {
                $('#emergencySection').hide();
            }

            autoGenerateDescription();
        });

        if (oldSite) {
            $('#siteSelect').trigger('change');
            $('#siteSelect').removeAttr('data-old-site');
        }
    });
}

/* ══ LOAD VISITS (color-coded cards) ══ */
function loadVisits(siteId) {
    $('#visitCards').html('<div class="visit-none">⏳ جاري التحميل...</div>');
    var oldVisitId = $('#visitIdHidden').val() || '';

    $.getJSON('/manager/get-incomplete-visits/' + siteId, function (data) {
        if (!data.length) {
            $('#visitCards').html('<div class="visit-none">لا توجد زيارات مسجلة لهذا الموقع.</div>');
            return;
        }
        var eraLabels = { past: 'ماضية', current: 'هذا الشهر', future: 'قادمة' };
        var html = '';
        $.each(data, function (i, visit) {
            var label = eraLabels[visit.era] || '';
            var isCompleted = !!visit.is_completed;
            var classes = 'visit-card ' + (isCompleted ? 'completed' : visit.era);
            var badgeText = isCompleted ? 'مكتملة' : label;
            var subText = isCompleted ? '✅ مكتملة' : ('📅 ' + visit.scheduled_date);

            html += '<div class="' + classes + '" data-id="' + visit.id + '" data-num="' + visit.visit_number + '" data-date="' + visit.scheduled_date + '" data-completed="' + (isCompleted ? '1' : '0') + '">' +
                        '<div class="visit-card-check">✓</div>' +
                        '<div class="visit-card-badge">' + badgeText + '</div>' +
                        '<div class="visit-card-num">زيارة رقم ' + visit.visit_number + '</div>' +
                        '<div class="visit-card-date">' + subText + '</div>' +
                    '</div>';
        });
        $('#visitCards').html(html);

        if (oldVisitId) {
            var oldCard = $('#visitCards .visit-card[data-id="' + oldVisitId + '"]');
            if (oldCard.length && oldCard.data('completed') != 1) {
                oldCard.addClass('selected');
                selectedVisitId = oldCard.data('id');
                selectedVisitNum = oldCard.data('num');
                selectedVisitDate = oldCard.data('date');
            }
        }

        // Card click handler
        $('#visitCards').on('click', '.visit-card', function () {
            if ($(this).data('completed') == 1) {
                return;
            }
            var clickedId = $(this).data('id');
            if (selectedVisitId == clickedId) {
                // Toggle off
                $(this).removeClass('selected');
                selectedVisitId  = null;
                selectedVisitNum  = '';
                selectedVisitDate = '';
                $('#visitIdHidden').val('');
            } else {
                $('.visit-card').removeClass('selected');
                $(this).addClass('selected');
                selectedVisitId   = clickedId;
                selectedVisitNum  = $(this).data('num');
                selectedVisitDate = $(this).data('date');
                $('#visitIdHidden').val(clickedId);
            }
            autoGenerateDescription();
        });
    });
}

/* ══ LOAD EMERGENCY VISITS (contract + independent) ══ */
function loadEmergencyVisits(siteId) {
    $('#emergencyCards').html('<div class="visit-none">⏳ جاري تحميل زيارات الطوارئ...</div>');

    $.getJSON('/manager/get-emergency-visits/' + siteId, function (res) {
        var html = '';

        if (!res || !Array.isArray(res.slots) || !res.slots.length) {
            html += '<div class="visit-none">لا توجد زيارات طوارئ تعاقدية لهذا العميل حالياً.</div>';
        } else {
            $.each(res.slots, function (_, slot) {
                var css = slot.state === 'in_progress' ? 'in-progress' : slot.state;
                var badge = slot.state === 'available' ? 'متاحة' : (slot.state === 'completed' ? 'مكتملة' : 'قيد التنفيذ');
                html += '<div class="emergency-card ' + css + '" data-kind="contract" data-number="' + slot.number + '" data-state="' + slot.state + '">' +
                            '<span class="em-badge">' + badge + '</span>' +
                            '<div class="em-title">زيارة طوارئ رقم ' + slot.number + '</div>' +
                            '<div class="em-sub">' + (slot.state === 'completed' ? 'هذه الزيارة مكتملة' : (slot.state === 'in_progress' ? 'يوجد لها مهمة قائمة' : 'جاهزة للإسناد الآن')) + '</div>' +
                        '</div>';
            });
        }

        if (res && res.show_independent_box) {
            html += '<div class="emergency-card independent" data-kind="independent" data-number="' + res.next_independent_number + '" data-state="available">' +
                        '<span class="em-badge">مفتوح</span>' +
                        '<div class="em-title">زيارة بفاتورة مستقلة</div>' +
                        '<div class="em-sub">زيارة مستقلة رقم ' + res.next_independent_number + ' (لا نهائي)</div>' +
                    '</div>';
        }

        if (!html) {
            html = '<div class="visit-none">لا توجد خيارات متاحة حالياً.</div>';
        }

        $('#emergencyCards').html(html);

        if (selectedEmergencyKind && selectedEmergencyNumber) {
            var selector = '.emergency-card[data-kind="' + selectedEmergencyKind + '"][data-number="' + selectedEmergencyNumber + '"]';
            var oldCard = $(selector);
            if (oldCard.length && oldCard.data('state') === 'available') {
                oldCard.addClass('selected');
                $('#emergencyVisitKind').val(selectedEmergencyKind);
                $('#emergencyVisitNumber').val(selectedEmergencyNumber);
            }
        }
    });
}

$(document).on('click', '#emergencyCards .emergency-card', function () {
    var state = $(this).data('state');
    if (state !== 'available') {
        return;
    }

    $('#emergencyCards .emergency-card').removeClass('selected');
    $(this).addClass('selected');

    selectedEmergencyKind = $(this).data('kind');
    selectedEmergencyNumber = $(this).data('number');

    $('#emergencyVisitKind').val(selectedEmergencyKind);
    $('#emergencyVisitNumber').val(selectedEmergencyNumber);

    autoGenerateDescription();
});

/* ══ AUTO DESCRIPTION ══ */
function autoGenerateDescription() {
    var typeLabels = {
        visit:       'زيارة دورية',
        extra_visit: 'زيارة إضافية',
        emergency:   'صيانة طوارئ',
        general:     'مهمة عامة'
    };

    var engineerNames = [];
    $('#engineerSelect option:selected').each(function () {
        engineerNames.push($(this).data('name') || $(this).text().trim());
    });

    var parts = [];

    if (currentScope === 'general') {
        parts.push('مهمة عامة غير مرتبطة بعميل محدد.');
    } else {
        if (typeLabels[currentType])  parts.push('نوع المهمة: ' + typeLabels[currentType] + '.');
        if (currentCustomerName)      parts.push('العميل: ' + currentCustomerName + '.');
        if (currentType === 'extra_visit' && skipSiteSelection) {
            parts.push('تم اختيار إنشاء الزيارة الإضافية بدون موقع (لا توجد مواقع / موقع جديد غير مضاف).');
        }
        if (currentSiteName)          parts.push('الموقع: ' + currentSiteName + '.');
        if (selectedVisitId)          parts.push('الزيارة رقم ' + selectedVisitNum + ' المجدولة بتاريخ ' + selectedVisitDate + '.');
        if (currentType === 'emergency' && selectedEmergencyKind && selectedEmergencyNumber) {
            if (selectedEmergencyKind === 'contract') {
                parts.push('تم اختيار زيارة طوارئ تعاقدية رقم ' + selectedEmergencyNumber + '.');
            } else {
                parts.push('تم اختيار زيارة بفاتورة مستقلة رقم ' + selectedEmergencyNumber + '.');
            }
        }
    }

    if (engineerNames.length) {
        parts.push('المهندس/المهندسون المسؤولون: ' + engineerNames.join('، ') + '.');
    }

    $('#descriptionField').val(parts.join('\n'));
}

/* ══ NISHO ══ */
function runNishoOnTaskCreate() {
    var overlay   = document.getElementById('nishoOverlay');
    var bar       = document.getElementById('nishoBar');
    var submitBtn = document.getElementById('taskCreateSubmitBtn');
    if (!overlay || !bar) return;
    overlay.classList.add('active');
    var progress = 8;
    bar.style.width = progress + '%';
    if (submitBtn) { submitBtn.disabled = true; submitBtn.style.opacity = '.75'; submitBtn.style.cursor = 'wait'; }
    nishoTimer = setInterval(function () {
        progress = Math.min(progress + Math.floor(Math.random() * 10) + 6, 94);
        bar.style.width = progress + '%';
    }, 220);
}
</script>
@endsection
