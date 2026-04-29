@extends('layouts.app')

@section('content')
<style>
    @import url('{{ asset("libs/fonts/cairo/cairo.css") }}');
    .lucide-container, .lucide-container * { font-family: 'Cairo', sans-serif !important; }
    
    .fw-500 { font-weight: 500 !important; } .fw-600 { font-weight: 600 !important; } .fw-700 { font-weight: 700 !important; } .fw-800 { font-weight: 800 !important; } .fw-900 { font-weight: 900 !important; }

    /* تنسيقات النموذج */
    .custom-label { display: block; margin-bottom: 8px; color: #475569; font-weight: 700; font-size: 14px; text-align: right; }
    .custom-input, .custom-select, .custom-textarea { width: 100%; padding: 12px 15px; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 14px; font-weight: 600; color: #1e293b; transition: all 0.3s ease; margin-bottom: 20px; outline: none; cursor: pointer;}
    .custom-input:focus, .custom-select:focus, .custom-textarea:focus { border-color: #ef4444; background-color: #ffffff; box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1); }
    
    .dynamic-section { display: none; background-color: #ffffff; margin-bottom: 10px; }

    /* تنسيقات الجدول والحالة */
    .table-hover tbody tr { transition: all 0.2s ease; }
    .table-hover tbody tr:hover { background-color: #f8fafc !important; }
    
    .status-badge { padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; letter-spacing: 0.3px; }
    .status-done { background: #dcfce7; color: #059669; border: 1px solid #a7f3d0; }
    .status-progress { background: #fef9c3; color: #d97706; border: 1px solid #fde047; }
    .status-canceled { background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; }

    /* أزرار الإجراءات */
    .action-group { display: flex; align-items: center; justify-content: center; gap: 10px; }
    
    .btn-action-base { 
        width: 36px; height: 36px; border-radius: 10px; border: none; cursor: pointer; 
        transition: all 0.2s ease; display: flex; align-items: center; justify-content: center; 
    }
    
    .btn-delete-unified { color: #ef4444; background: #fef2f2; border: 1px solid #fee2e2; }
    .btn-delete-unified:hover { background: #ef4444; color: white; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(239, 68, 68, 0.2); }
    
    .btn-edit-unified { color: #3b82f6; background: #eff6ff; border: 1px solid #dbeafe; text-decoration: none; }
    .btn-edit-unified:hover { background: #3b82f6; color: white; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(59, 130, 246, 0.2); }

    .btn-view-unified { color: #7c3aed; background: #f5f3ff; border: 1px solid #ddd6fe; }
    .btn-view-unified:hover { background: #7c3aed; color: white; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(124, 58, 237, 0.2); }

    .btn-status-unified { color: #0f766e; background: #ecfeff; border: 1px solid #cffafe; }
    .btn-status-unified:hover { background: #0f766e; color: white; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(15, 118, 110, 0.2); }

    /* كبسولة الحذف (داخل نفس السطر) */
    .delete-capsule {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        border: 1.8px solid #fecaca;
        border-radius: 999px;
        padding: 4px 8px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
    }
    .delete-capsule-btn {
        width: 34px;
        height: 34px;
        border: none;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all .18s ease;
        font-size: 18px;
        font-weight: 900;
        line-height: 1;
    }
    .delete-capsule-cancel {
        background: #f1f5f9;
        color: #64748b;
    }
    .delete-capsule-cancel:hover {
        background: #e2e8f0;
        color: #334155;
        transform: translateY(-1px);
    }

    .inline-hidden { display: none !important; }

    /* نيشو */
    .nisho-overlay {
        position: fixed;
        inset: 0;
        z-index: 3000;
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
    }
    .nisho-overlay.active { display: flex; }
    .nisho-box {
        width: min(430px, 92vw);
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 18px 40px rgba(2, 6, 23, .25);
        padding: 18px;
        text-align: right;
    }
    .nisho-title { color: #0f172a; font-size: 16px !important; margin-bottom: 8px; font-weight: 900; }
    .nisho-sub { color: #64748b; font-size: 13px !important; margin-bottom: 12px; }
    .nisho-track {
        width: 100%;
        height: 8px;
        background: #eef2f7;
        border-radius: 999px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }
    .nisho-bar {
        width: 0;
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #ef4444 0%, #b91c1c 100%);
        transition: width .15s linear;
    }
    .delete-capsule-confirm {
        background: #ecfdf5;
        color: #16a34a;
    }
    .delete-capsule-confirm:hover {
        background: #bbf7d0;
        color: #15803d;
        transform: translateY(-1px);
    }
    
    .hover-jump { transition: transform 0.3s ease, box-shadow 0.3s ease; }
    .hover-jump:hover { transform: translateY(-4px); box-shadow: 0 10px 20px -5px rgba(0,0,0,0.08); }

    /* 🔴 تنسيقات البطاقات الاحترافية الجديدة 🔴 */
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

    .filters-bar {
        display: grid;
        grid-template-columns: repeat(2, minmax(220px, 1fr));
        gap: 12px;
        margin-bottom: 18px;
    }
    .filter-box {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
    }
    .filter-box label {
        display:block;
        color:#64748b;
        font-size:12px;
        font-weight:800;
        margin-bottom:8px;
    }
    .filter-box select {
        width:100%;
        border:1px solid #cbd5e1;
        border-radius:10px;
        padding:10px 12px;
        background:#f8fafc;
        font-size:13px;
        font-weight:700;
        color:#0f172a;
        outline:none;
    }

    .task-modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 2500;
        background: rgba(15, 23, 42, .45);
        backdrop-filter: blur(3px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
    }
    .task-modal-overlay.active { display:flex; }
    .task-modal {
        width:min(760px, 96vw);
        background:#fff;
        border:1px solid #e2e8f0;
        border-radius:20px;
        overflow:hidden;
        box-shadow:0 18px 40px rgba(2,6,23,.18);
    }
    .task-modal-head {
        background:#0f172a;
        color:#fff;
        padding:18px;
        display:flex;
        align-items:center;
        justify-content:space-between;
    }
    .task-modal-grid {
        display:grid;
        grid-template-columns:repeat(2, minmax(0,1fr));
        gap:12px;
        padding:18px;
    }
    .task-modal-card {
        border:1px solid #e2e8f0;
        border-radius:14px;
        background:#f8fafc;
        padding:14px;
    }
    .task-modal-card.full { grid-column:1/-1; }
    .task-modal-label { color:#64748b; font-size:12px; font-weight:800; margin-bottom:6px; }
    .task-modal-value { color:#0f172a; font-size:15px; font-weight:800; white-space:pre-line; line-height:1.9; }
    .task-modal-attachment-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border-radius: 10px;
        padding: 10px 14px;
        border: 1px solid #c7d2fe;
        background: #eef2ff;
        color: #4338ca;
        font-size: 13px;
        font-weight: 900;
        text-decoration: none;
    }
    .task-modal-attachment-btn:hover { background:#e0e7ff; color:#3730a3; }

    .archive-board {
        margin-top: 18px;
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }
    .archive-board-header {
        background: linear-gradient(135deg, #0b1630 0%, #111827 55%, #0f203f 100%);
        color: #fff;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        min-height: 58px;
        border-bottom: 1px solid rgba(255,255,255,0.08);
    }
    .header-main-title {
        font-size: 1.18rem;
        font-weight: 900;
        color: #fff;
        letter-spacing: .2px;
        margin: 0;
        line-height: 1.25;
    }
    .header-subtitle-chip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 12px;
        border-radius: 999px;
        background: rgba(255,255,255,0.12);
        border: 1px solid rgba(255,255,255,0.26);
        color: #e2e8f0;
        font-size: 11px;
        font-weight: 900;
        white-space: nowrap;
    }
    .archive-section { padding: 14px 16px; border-top: 1px solid #eef2f7; }
    .archive-section:first-of-type { border-top: none; }
    .archive-title { display:flex; align-items:center; justify-content:space-between; margin-bottom: 10px; }
    .archive-count {
        border-radius: 999px;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 900;
    }
    .archive-count.done { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
    .archive-count.stop { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
    .archive-accordion-item {
        border: 1px solid #dbe4ef;
        border-radius: 12px;
        margin-bottom: 8px;
        background: #f8fafc;
        overflow: hidden;
    }
    .archive-accordion-item:last-child { margin-bottom: 0; }
    .archive-accordion-item summary::-webkit-details-marker { display: none; }
    .archive-summary {
        list-style: none;
        padding: 11px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        cursor: pointer;
        user-select: none;
    }
    .archive-summary-right {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .archive-toggle {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        border: 1px solid #dbe4ef;
        background: #fff;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: transform .2s ease;
    }
    .archive-accordion-item[open] .archive-toggle { transform: rotate(180deg); }
    .archive-body {
        border-top: 1px solid #e2e8f0;
        padding: 12px;
        background: #fff;
    }
    .archive-body-meta {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        margin-bottom: 10px;
        line-height: 1.9;
    }
    .archive-body-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .archive-delete-form { margin: 0; }
    .archive-main { min-width: 0; }
    .archive-main .site { font-size: 14px; font-weight: 900; color: #0f172a; }
    .archive-main .meta { font-size: 12px; font-weight: 700; color: #64748b; margin-top: 4px; }
    .archive-actions { display:flex; align-items:center; gap:6px; flex-wrap:wrap; }
    .archive-single-row {
        border: 1px solid #dbe4ef;
        border-radius: 12px;
        padding: 11px 12px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .archive-view-btn {
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #0f172a;
        border-radius: 999px;
        padding: 7px 14px;
        font-size: 12px;
        font-weight: 900;
        transition: all .2s ease;
    }
    .archive-view-btn:hover:not(:disabled) {
        background: #111827;
        border-color: #111827;
        color: #fff;
    }
    .archive-view-btn:disabled {
        opacity: .55;
        cursor: not-allowed;
    }
    .archive-single-title {
        font-size: 15px;
        font-weight: 900;
        color: #0f172a;
        margin: 0;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) {
        .row { margin-right: -8px; margin-left: -8px; }
        .col-md-3 { flex: 0 0 50%; max-width: 50%; }
        h2 { font-size: 1.4rem !important; }
    }

    @media (max-width: 768px) {
        .col-md-3 { flex: 0 0 100%; max-width: 100%; margin-bottom: 12px !important; }
        h2 { font-size: 1.2rem !important; }
        .d-flex { flex-direction: column; gap: 15px; }
        .btn { padding: 0.5rem 1rem !important; font-size: 0.85rem !important; width: 100%; }
        .stat-card-premium { padding: 15px 20px; }
        .stat-icon-light svg { width: 28px; height: 28px; }
        h3 { font-size: 1.4rem !important; }
        p { font-size: 0.75rem !important; }
        .filters-bar { grid-template-columns: 1fr; }
        .task-modal-grid { grid-template-columns:1fr; }
        .archive-board-header {
            flex-direction: column;
            align-items: flex-start;
            min-height: auto;
            padding: 12px 14px;
        }
        .header-main-title {
            font-size: 1.02rem !important;
        }
    }

    @media (max-width: 480px) {
        h2 { font-size: 1rem !important; }
        .stat-card-premium { padding: 12px 15px; }
        .stat-icon-light svg { width: 22px; height: 22px; }
        h3 { font-size: 1.2rem !important; }
        .custom-input, .custom-select, .custom-textarea { padding: 8px 10px; font-size: 12px; margin-bottom: 12px; }
        .custom-label { font-size: 12px; margin-bottom: 4px; }
        .status-badge { padding: 4px 10px; font-size: 10px !important; }
        .action-group { gap: 6px; }
        .btn-action-base { width: 30px; height: 30px; }
    }
</style>

<div class="container-fluid py-4 min-vh-100 lucide-container" style="background-color: #f1f5f9;" dir="rtl">
    
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2">
        <div class="d-flex align-items-center gap-3">
            <h2 class="fw-900 mb-0" style="color: #0f172a; font-size: 1.8rem; letter-spacing: -0.5px;">إدارة المهام</h2>
            <div style="width: 2px; height: 28px; background-color: #cbd5e1; border-radius: 2px;"></div>
            <p class="mb-0 fw-700" style="color: #64748b; font-size: 1rem;">إنشاء ومتابعة مهام الزيارات والصيانة بكفاءة</p>
        </div>
        
        <a href="{{ route('tasks.create') }}" class="btn text-white px-4 py-2 rounded-3 shadow-sm d-flex align-items-center gap-2 hover-jump fw-700 transition-all" style="background-color: #ef4444; text-decoration: none;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span>إضافة مهمة جديدة</span>
        </a>
    </div>

    <div class="row mb-4">
        
        <div class="col-md-3 mb-3">
            <div id="stat-all" class="stat-card-premium" onclick="filterAdminTasks('all', this, 'قائمة المهام المسندة (الكل)')" style="border-right: 5px solid #ef4444;">
                <div class="w-100 d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 fw-700" style="color: #64748b; font-size: 0.85rem;">إجمالي المهام</p>
                        <h3 class="fw-900 mb-0" style="color: #0f172a; font-size: 1.8rem;">{{ $tasks->count() }}</h3>
                    </div>
                    <div class="stat-icon-light" style="color: #ef4444;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div id="stat-progress" class="stat-card-premium active-filter-card" onclick="filterAdminTasks('progress', this, 'قائمة المهام المسندة (تحت الإجراء)')" style="border-right: 5px solid #f97316;">
                <div class="w-100 d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 fw-700" style="color: #64748b; font-size: 0.85rem;">تحت الإجراء</p>
                        <h3 class="fw-900 mb-0" style="color: #0f172a; font-size: 1.8rem;">{{ $tasks->where('status', 'progress')->count() }}</h3>
                    </div>
                    <div class="stat-icon-light" style="color: #f97316;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div id="stat-done" class="stat-card-premium" onclick="filterAdminTasks('done', this, 'قائمة المهام المسندة (المكتملة)')" style="border-right: 5px solid #10b981;">
                <div class="w-100 d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 fw-700" style="color: #64748b; font-size: 0.85rem;">مهام مكتملة</p>
                        <h3 class="fw-900 mb-0" style="color: #0f172a; font-size: 1.8rem;">{{ $tasks->where('status', 'done')->count() }}</h3>
                    </div>
                    <div class="stat-icon-light" style="color: #10b981;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div id="stat-pending" class="stat-card-premium" onclick="filterAdminTasks('pending_canceled', this, 'قائمة المهام المسندة (المتأخرة / المتوقفة)')" style="border-right: 5px solid #eab308;">
                <div class="w-100 d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 fw-700" style="color: #64748b; font-size: 0.85rem;">متأخرة / متوقفة</p>
                        <h3 class="fw-900 mb-0" style="color: #0f172a; font-size: 1.8rem;">{{ $tasks->whereIn('status', ['pending', 'canceled'])->count() }}</h3>
                    </div>
                    <div class="stat-icon-light" style="color: #eab308;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </div>
                </div>
            </div>
        </div>

    </div>

    @php
        $customerOptions = $tasks->filter(fn($task) => !empty(optional($task->customer)->name))->pluck('customer.name')->unique()->sort()->values();
        $engineerOptions = $tasks->filter(fn($task) => !empty(optional($task->engineer)->name))->pluck('engineer.name')->unique()->sort()->values();
    @endphp

    <div class="filters-bar">
        <div class="filter-box">
            <label for="customerFilter">فلتر حسب العميل</label>
            <select id="customerFilter" onchange="applyTaskFilters()">
                <option value="">كل العملاء</option>
                @foreach($customerOptions as $customerName)
                    <option value="{{ $customerName }}">{{ $customerName }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-box">
            <label for="engineerFilter">فلتر حسب المهندس</label>
            <select id="engineerFilter" onchange="applyTaskFilters()">
                <option value="">كل المهندسين</option>
                @foreach($engineerOptions as $engineerName)
                    <option value="{{ $engineerName }}">{{ $engineerName }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="archive-board" style="margin-bottom: 18px;">
        <div class="archive-board-header">
            <h5 class="header-main-title">أرشيف المهام المنتهية</h5>
            <div class="header-subtitle-chip">المكتملة + المتوقفة</div>
        </div>

        <div class="archive-section">
            <div class="archive-single-row">
                <div class="archive-main">
                    <h6 class="archive-single-title" style="color:#166534;">المهام المكتملة</h6>
                </div>
                <div class="archive-summary-right">
                    <span class="archive-count done">{{ ($archivedDoneTasks ?? collect())->count() }}</span>
                    <button type="button" class="archive-view-btn" onclick="showArchiveInMainList('done')" {{ ($archivedDoneTasks ?? collect())->count() === 0 ? 'disabled' : '' }}>
                        مشاهدة
                    </button>
                </div>
            </div>
        </div>

        <div class="archive-section">
            <div class="archive-single-row">
                <div class="archive-main">
                    <h6 class="archive-single-title" style="color:#92400e;">المهام المتأخرة / المتوقفة</h6>
                </div>
                <div class="archive-summary-right">
                    <span class="archive-count stop">{{ ($archivedStoppedTasks ?? collect())->count() }}</span>
                    <button type="button" class="archive-view-btn" onclick="showArchiveInMainList('pending_canceled')" {{ ($archivedStoppedTasks ?? collect())->count() === 0 ? 'disabled' : '' }}>
                        مشاهدة
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="mainTasksBoard" class="card border-0 bg-white" style="border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);">
        
        <div class="archive-board-header">
            <h5 id="tableHeaderTitle" class="header-main-title">قائمة المهام المسندة (تحت الإجراء)</h5>
            <div class="header-subtitle-chip" id="tableHeaderSub">عرض حسب التصنيف</div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle text-center mb-0" style="min-width: 900px;">
                <thead style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <tr>
                        <th class="py-3 text-slate-500 fw-700 border-0" style="color: #64748b;">#</th>
                        <th class="py-3 text-slate-500 fw-700 border-0" style="color: #64748b;">نوع المهمة</th>
                        <th class="py-3 text-slate-500 fw-700 border-0 text-start" style="color: #64748b;">اسم العميل والموقع</th>
                        <th class="py-3 text-slate-500 fw-700 border-0" style="color: #64748b;">المهندس المكلف</th>
                        <th class="py-3 text-slate-500 fw-700 border-0" style="color: #64748b;">الحالة</th>
                        <th class="py-3 text-slate-500 fw-700 border-0" style="color: #64748b;">إجراءات</th>
                    </tr>
                </thead>
                <tbody id="tasksTableBody">
                    @forelse($tasks as $task)
                    @php
                        $taskAttachment = $task->attachments->sortByDesc('id')->first();
                        $taskAttachmentUrl = $taskAttachment ? route('attachments.show', $taskAttachment->id) : '';
                        $taskAttachmentTitle = $taskAttachment
                            ? (trim((string) $taskAttachment->notes) !== '' ? $taskAttachment->notes : ('مرفق المهمة #' . $task->id))
                            : '';
                    @endphp
                    <tr class="admin-task-row" data-status="{{ $task->status }}" data-customer="{{ $task->customer->name ?? '' }}" data-engineer="{{ $task->engineer->name ?? '' }}" style="border-bottom: 1px solid #f1f5f9;">
                        <td class="fw-800 py-3 text-dark">{{ $loop->iteration }}</td>
                        
                        <td class="fw-700 py-3" style="color:#2563eb;">
                            @if($task->task_type == 'visit') تسجيل زيارة (دورية)
                            @elseif($task->task_type == 'emergency') صيانة طوارئ
                            @elseif($task->task_type == 'general') مهمة عامة
                            @else زيارة إضافية @endif
                        </td>

                        <td class="py-3 text-start">
                            @if($task->customer)
                                <div class="fw-800" style="color: #b32025; font-size: 15px;">{{ $task->customer->name }}</div>
                                @if($task->site)
                                    <div class="fw-600 mt-1" style="color:#64748b; font-size: 13px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                        {{ $task->site->site_name }}
                                    </div>
                                @endif
                            @else
                                <span class="fw-700 text-muted">{{ $task->emergency_details ?: '---' }}</span>
                            @endif
                        </td>

                        <td class="fw-700 py-3 text-dark">
                            <div class="d-inline-flex align-items-center gap-2 bg-light px-3 py-1 rounded-pill border">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                {{ $task->engineer->name ?? '---' }}
                            </div>
                        </td>
                        
                        <td class="py-3">
                            <span class="status-badge {{ $task->status == 'done' ? 'status-done' : ($task->status == 'canceled' ? 'status-canceled' : ($task->status == 'pending' ? 'status-canceled' : 'status-progress')) }}">
                                @if($task->status == 'done') مكتمل
                                @elseif($task->status == 'canceled' || $task->status == 'pending') متوقف / متأخر
                                @else تحت الإجراء @endif
                            </span>
                        </td>

                        <td class="py-3">
                            <div class="action-group" id="actionGroup{{ $task->id }}">
                                <button type="button" class="btn-action-base btn-view-unified" title="عرض المهمة"
                                    onclick="openTaskView(this)"
                                    data-type="@if($task->task_type == 'visit') تسجيل زيارة (دورية) @elseif($task->task_type == 'emergency') صيانة طوارئ @elseif($task->task_type == 'general') مهمة عامة @else زيارة إضافية @endif"
                                    data-customer="{{ $task->customer->name ?? 'غير محدد' }}"
                                    data-site="{{ $task->site->site_name ?? 'غير محدد' }}"
                                    data-engineer="{{ $task->engineer->name ?? 'غير محدد' }}"
                                    data-status="{{ $task->status }}"
                                    data-description="{{ e($task->description) }}"
                                    data-emergency-kind="{{ $task->emergency_visit_kind ?? '' }}"
                                    data-emergency-number="{{ $task->emergency_visit_number ?? '' }}"
                                    data-attachment-url="{{ $taskAttachmentUrl }}"
                                    data-attachment-title="{{ e($taskAttachmentTitle) }}"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>

                                <a href="{{ route('tasks.edit', $task->id) }}" class="btn-action-base btn-edit-unified" title="تعديل المهمة">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </a>

                                <form action="{{ route('tasks.status', $task->id) }}" method="POST" class="m-0 task-status-form" data-task-id="{{ $task->id }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $task->status }}">
                                    <button type="button" class="btn-action-base btn-status-unified" title="تغيير الحالة" onclick="changeTaskStatus(event, this)">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 12a9 9 0 1 1-3.51-7.09"/>
                                            <polyline points="22 3 12 13.01 9 10.01"/>
                                        </svg>
                                    </button>
                                </form>

                                <button type="button" class="btn-action-base btn-delete-unified" title="حذف المهمة" onclick="showDeleteCapsule({{ $task->id }})">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                    </svg>
                                </button>
                            </div>

                            <div class="action-group inline-hidden" id="deleteCapsule{{ $task->id }}">
                                <div class="delete-capsule">
                                    <button type="button" class="delete-capsule-btn delete-capsule-cancel" onclick="hideDeleteCapsule({{ $task->id }})" title="إلغاء">✕</button>
                                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="m-0" id="deleteForm{{ $task->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="delete-capsule-btn delete-capsule-confirm" onclick="submitDeleteTask({{ $task->id }})" title="تأكيد">✓</button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    @endforelse
                    
                    <tr id="empty-tasks-row" style="display: {{ $tasks->where('status', 'progress')->count() > 0 ? 'none' : '' }};">
                        <td colspan="6" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center justify-content-center opacity-50">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="mb-3"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><line x1="9" y1="16" x2="15" y2="16"/></svg>
                                <span id="empty-msg-text" style="color: #475569; font-weight: 700; font-size: 1.1rem;">لا توجد مهام مسجلة حالياً.</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

<div class="nisho-overlay" id="nishoOverlayTasks">
    <div class="nisho-box">
        <h4 class="nisho-title" id="nishoTitleTasks">جاري تحديث المهمة...</h4>
        <p class="nisho-sub" id="nishoSubTasks">يرجى الانتظار حتى اكتمال التحديث</p>
        <div class="nisho-track"><div class="nisho-bar" id="nishoBarTasks"></div></div>
    </div>
</div>

<div class="task-modal-overlay" id="taskViewModal">
    <div class="task-modal">
        <div class="task-modal-head">
            <h3 class="fw-900 mb-0" style="font-size:18px;">عرض المهمة</h3>
            <button type="button" class="btn-close btn-close-white shadow-none" onclick="closeTaskView()"></button>
        </div>
        <div class="task-modal-grid">
            <div class="task-modal-card"><div class="task-modal-label">نوع المهمة</div><div class="task-modal-value" id="taskViewType">-</div></div>
            <div class="task-modal-card"><div class="task-modal-label">الحالة</div><div class="task-modal-value" id="taskViewStatus">-</div></div>
            <div class="task-modal-card"><div class="task-modal-label">العميل</div><div class="task-modal-value" id="taskViewCustomer">-</div></div>
            <div class="task-modal-card"><div class="task-modal-label">الموقع</div><div class="task-modal-value" id="taskViewSite">-</div></div>
            <div class="task-modal-card"><div class="task-modal-label">المهندس</div><div class="task-modal-value" id="taskViewEngineer">-</div></div>
            <div class="task-modal-card"><div class="task-modal-label">تفاصيل الطوارئ</div><div class="task-modal-value" id="taskViewEmergency">-</div></div>
            <div class="task-modal-card full"><div class="task-modal-label">وصف المهمة</div><div class="task-modal-value" id="taskViewDescription">-</div></div>
            <div class="task-modal-card full">
                <div class="task-modal-label">المرفق</div>
                <div class="task-modal-value" id="taskViewAttachment">لا يوجد مرفق.</div>
            </div>
        </div>
    </div>
</div>

<script>
    let nishoTasksTimer = null;

    function runNishoOnTaskUpdate() {
        const overlay = document.getElementById('nishoOverlayTasks');
        const bar = document.getElementById('nishoBarTasks');
        if (!overlay || !bar) return;

        overlay.classList.add('active');
        let progress = 8;
        bar.style.width = progress + '%';

        nishoTasksTimer = setInterval(() => {
            progress = Math.min(progress + Math.floor(Math.random() * 10) + 6, 94);
            bar.style.width = progress + '%';
        }, 220);
    }

    function filterAdminTasks(status, cardElement, titleText) {
        document.querySelectorAll('.stat-card-premium').forEach(card => {
            card.classList.remove('active-filter-card');
        });
        if (cardElement) {
            cardElement.classList.add('active-filter-card');
        }

        document.getElementById('tableHeaderTitle').innerText = titleText;
        const headerSub = document.getElementById('tableHeaderSub');
        if (headerSub) {
            const subtitleMap = {
                all: 'عرض كل المهام',
                progress: 'مهام تحت الإجراء الآن',
                done: 'مهام مكتملة',
                pending_canceled: 'مهام متأخرة / متوقفة',
            };
            headerSub.innerText = subtitleMap[status] || 'عرض حسب التصنيف';
        }

        let rows = document.querySelectorAll('.admin-task-row');
        let visibleCount = 0;

        rows.forEach(row => {
            let rowStatus = row.getAttribute('data-status');
            let shouldShow = false;

            if (status === 'all') {
                shouldShow = true;
            } else if (status === 'pending_canceled') {
                shouldShow = (rowStatus === 'pending' || rowStatus === 'canceled');
            } else {
                shouldShow = (rowStatus === status);
            }

            const customerFilter = document.getElementById('customerFilter')?.value || '';
            const engineerFilter = document.getElementById('engineerFilter')?.value || '';
            const matchesCustomer = !customerFilter || row.getAttribute('data-customer') === customerFilter;
            const matchesEngineer = !engineerFilter || row.getAttribute('data-engineer') === engineerFilter;

            if (shouldShow && matchesCustomer && matchesEngineer) {
                row.style.display = ''; 
                visibleCount++;
            } else {
                row.style.display = 'none'; 
            }
        });

        let emptyRow = document.getElementById('empty-tasks-row');
        let emptyMsg = document.getElementById('empty-msg-text');
        
        if (visibleCount === 0) {
            emptyRow.style.display = '';
            emptyMsg.innerText = 'لا توجد مهام مطابقة لهذا التصنيف.';
        } else {
            emptyRow.style.display = 'none';
        }
    }

    function applyTaskFilters() {
        const activeCard = document.querySelector('.stat-card-premium.active-filter-card');
        if (activeCard) {
            activeCard.click();
            return;
        }
        const progressCard = document.getElementById('stat-progress');
        filterAdminTasks('progress', progressCard, 'قائمة المهام المسندة (تحت الإجراء)');
    }

    function showArchiveInMainList(status) {
        const customerFilter = document.getElementById('customerFilter');
        const engineerFilter = document.getElementById('engineerFilter');
        if (customerFilter) customerFilter.value = '';
        if (engineerFilter) engineerFilter.value = '';

        const map = {
            done: { cardId: 'stat-done', title: 'قائمة المهام المسندة (المكتملة)' },
            pending_canceled: { cardId: 'stat-pending', title: 'قائمة المهام المسندة (المتأخرة / المتوقفة)' },
        };

        const target = map[status];
        if (!target) return;

        const card = document.getElementById(target.cardId);
        filterAdminTasks(status, card, target.title);

        const board = document.getElementById('mainTasksBoard');
        if (board) {
            board.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    function openTaskView(button) {
        const statusMap = {
            progress: 'تحت الإجراء',
            done: 'مكتملة',
            pending: 'متأخرة',
            canceled: 'ملغاة'
        };

        document.getElementById('taskViewType').textContent = (button.dataset.type || '-').trim();
        document.getElementById('taskViewStatus').textContent = statusMap[button.dataset.status] || button.dataset.status || '-';
        document.getElementById('taskViewCustomer').textContent = button.dataset.customer || '-';
        document.getElementById('taskViewSite').textContent = button.dataset.site || '-';
        document.getElementById('taskViewEngineer').textContent = button.dataset.engineer || '-';
        document.getElementById('taskViewDescription').textContent = button.dataset.description || '-';

        const emergencyKind = button.dataset.emergencyKind || '';
        const emergencyNumber = button.dataset.emergencyNumber || '';
        let emergencyText = 'غير متاح';
        if (emergencyKind) {
            emergencyText = emergencyKind === 'contract' ? 'زيارة تعاقدية' : 'زيارة بفاتورة مستقلة';
            if (emergencyNumber) {
                emergencyText += ' — رقم ' + emergencyNumber;
            }
        }
        document.getElementById('taskViewEmergency').textContent = emergencyText;

        const attachmentUrl = (button.dataset.attachmentUrl || '').trim();
        const attachmentTitle = (button.dataset.attachmentTitle || '').trim();
        const attachmentBox = document.getElementById('taskViewAttachment');
        if (attachmentBox) {
            attachmentBox.innerHTML = '';
            if (attachmentUrl !== '') {
                const link = document.createElement('a');
                link.href = attachmentUrl;
                link.target = '_blank';
                link.className = 'task-modal-attachment-btn';
                link.innerHTML = '<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2.5\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4\"/><polyline points=\"7 10 12 15 17 10\"/><line x1=\"12\" y1=\"15\" x2=\"12\" y2=\"3\"/></svg>' + (attachmentTitle !== '' ? ('فتح المرفق: ' + attachmentTitle) : 'فتح مرفق المهمة');
                attachmentBox.appendChild(link);
            } else {
                attachmentBox.textContent = 'لا يوجد مرفق لهذه المهمة.';
            }
        }

        document.getElementById('taskViewModal').classList.add('active');
    }

    function closeTaskView() {
        document.getElementById('taskViewModal').classList.remove('active');
    }

    document.getElementById('taskViewModal')?.addEventListener('click', function (event) {
        if (event.target.id === 'taskViewModal') {
            closeTaskView();
        }
    });

    function showDeleteCapsule(taskId) {
        document.querySelectorAll('[id^="deleteCapsule"]').forEach(el => el.classList.add('inline-hidden'));
        document.querySelectorAll('[id^="actionGroup"]').forEach(el => el.classList.remove('inline-hidden'));

        const capsule = document.getElementById('deleteCapsule' + taskId);
        const actionGroup = document.getElementById('actionGroup' + taskId);
        if (capsule && actionGroup) {
            actionGroup.classList.add('inline-hidden');
            capsule.classList.remove('inline-hidden');
        }
    }

    function hideDeleteCapsule(taskId) {
        const capsule = document.getElementById('deleteCapsule' + taskId);
        const actionGroup = document.getElementById('actionGroup' + taskId);
        if (capsule && actionGroup) {
            capsule.classList.add('inline-hidden');
            actionGroup.classList.remove('inline-hidden');
        }
    }

    function submitDeleteTask(taskId) {
        const form = document.getElementById('deleteForm' + taskId);
        if (form) {
            runNishoOnTaskUpdate();
            form.submit();
        }
    }

    function confirmArchiveDelete(event, form) {
        event.preventDefault();
        if (!form) return false;

        Swal.fire({
            title: 'تأكيد حذف المهمة',
            text: 'سيتم حذف المهمة نهائياً من الأرشيف.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'نعم، احذف',
            cancelButtonText: 'إلغاء',
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b'
        }).then((result) => {
            if (result.isConfirmed) {
                runNishoOnTaskUpdate();
                form.submit();
            }
        });

        return false;
    }

    function changeTaskStatus(e, button) {
        e.preventDefault();
        const form = button.closest('form');
        const hiddenInput = form.querySelector('input[name="status"]');

        Swal.fire({
            title: 'تغيير حالة المهمة',
            input: 'select',
            inputOptions: {
                progress: 'تحت الإجراء',
                done: 'مكتملة',
                pending: 'متأخرة',
                canceled: 'ملغاة'
            },
            inputValue: hiddenInput.value || 'progress',
            showCancelButton: true,
            confirmButtonText: 'حفظ الحالة',
            cancelButtonText: 'إلغاء',
            confirmButtonColor: '#0f766e',
            cancelButtonColor: '#64748b'
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                hiddenInput.value = result.value;
                runNishoOnTaskUpdate();
                form.submit();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        const progressCard = document.getElementById('stat-progress');
        filterAdminTasks('progress', progressCard, 'قائمة المهام المسندة (تحت الإجراء)');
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
@if(session('warning'))
<script>
    Swal.fire({ toast: true, position: "top-end", showConfirmButton: false, timer: 5000, icon: "warning", title: "{{ session('warning') }}" });
</script>
@endif
@endsection
