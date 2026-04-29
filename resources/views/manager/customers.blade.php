@extends('layouts.app')

@section('content')

<style>
    @import url('{{ asset("libs/fonts/cairo/cairo.css") }}');

    .lucide-container, .lucide-container * { font-family: 'Cairo', sans-serif !important; }

    .lucide-container {
        --bg-main: #f3f4f6; --text-dark: #0f172a; --text-muted: #64748b;
        --red-main: #e62b2b; --red-light: #fef2f2; --blue-main: #3b82f6; --blue-light: #eff6ff;
        --green-main: #22c55e; --green-light: #f0fdf4; --gov-main: #ea580c; --gov-light: #fff7ed;
        --border-color: #e2e8f0;
        /* تم التعديل إلى 90% */
        width: 100%; 
        max-width: none; margin: 0 auto;
    }

    .fw-600 { font-weight: 600 !important; } .fw-700 { font-weight: 700 !important; }
    .fw-800 { font-weight: 800 !important; } .fw-900 { font-weight: 900 !important; }

    .pg-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; }
    .pg-title-box { text-align: right; }
    .pg-title-box h1 { font-size: 38px !important; color: var(--text-dark); margin: 0 0 8px 0; }
    .pg-title-box p { font-size: 18px !important; color: var(--text-muted); margin: 0; }
    .btn-add-new { background: var(--red-main); color: white; padding: 12px 25px; border-radius: 8px; font-size: 18px !important; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; border: none; transition: 0.2s; box-shadow: 0 4px 6px rgba(230, 43, 43, 0.2); cursor: pointer; }
    .btn-add-new:hover { background: #dc2626; transform: translateY(-2px); }

    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 30px; }
    .stat-card { background: white; border-radius: 12px; padding: 25px 20px; border: 1px solid var(--border-color); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; }
    .stat-info { text-align: right; }
    .stat-info h2 { font-size: 32px !important; color: var(--text-dark); margin: 0 0 4px 0; line-height: 1; }
    .stat-info p { font-size: 15px !important; color: var(--text-muted); margin: 0; }
    .stat-icon-box { padding: 12px; border-radius: 12px; display: flex; align-items: center; justify-content: center; }
    .stat-icon-box svg { width: 26px; height: 26px; }
    
    .stat-red { background: var(--red-light); color: var(--red-main); }
    .stat-blue { background: var(--blue-light); color: var(--blue-main); }
    .stat-green { background: var(--green-light); color: var(--green-main); }
    .stat-gov { background: var(--gov-light); color: var(--gov-main); }

    .table-card { background: white; border-radius: 12px; border: 1px solid var(--border-color); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); overflow: hidden; }
    .table-card-header { padding: 25px 30px; border-bottom: 1px solid var(--border-color); text-align: right; }
    .table-card-header h3 { font-size: 22px !important; color: var(--text-dark); margin: 0; }
    
    .lucide-table { width: 100%; border-collapse: collapse; text-align: center; }
    .lucide-table th { background: #f8fafc; padding: 18px 25px; font-size: 16px !important; color: var(--text-muted); border-bottom: 1px solid var(--border-color); }
    .lucide-table th:first-child { text-align: right; }
    .lucide-table td { padding: 20px 25px; border-bottom: 1px solid var(--border-color); font-size: 17px !important; color: var(--text-dark); vertical-align: middle; }
    .lucide-table tr:hover td { background-color: #f8fafc; }
    .lucide-table tr:last-child td { border-bottom: none; }
    
    .td-name { text-align: right; color: var(--red-main) !important; }

    .type-badge { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 6px 16px; border-radius: 9999px; font-size: 14px !important; }
    .type-badge svg { width: 16px; height: 16px; }
    .badge-ind { background: var(--blue-light); color: var(--blue-main); }
    .badge-comp { background: var(--green-light); color: var(--green-main); }
    .badge-gov { background: var(--gov-light); color: var(--gov-main); }

    .contact-cell { display: flex; align-items: center; justify-content: center; gap: 10px; color: var(--text-muted); }
    .contact-cell svg { width: 18px; height: 18px; }

    .actions-wrapper { position: relative; display: flex; align-items: center; justify-content: center; height: 35px; }
    .actions-default, .actions-confirm { display: flex; align-items: center; gap: 20px; transition: all 0.3s ease; }
    .actions-confirm { display: none; background: #fff1f2; padding: 6px 16px; border-radius: 20px; border: 1px solid #ffe4e6; }
    .btn-act { background: none; border: none; cursor: pointer; transition: 0.2s; display: inline-flex; padding: 8px; border-radius: 6px; }
    .btn-act svg { width: 22px; height: 22px; }
    .btn-act.edit { color: var(--blue-main); } .btn-act.edit:hover { background: var(--blue-light); }
    .btn-act.view { color: #0ea5e9; } .btn-act.view:hover { background: #e0f2fe; }
    .btn-act.delete { color: var(--red-main); } .btn-act.delete:hover { background: var(--red-light); }
    .btn-act.confirm-yes { color: var(--green-main); } .btn-act.confirm-yes:hover { background: var(--green-light); transform: scale(1.1); }
    .btn-act.confirm-no { color: var(--text-muted); } .btn-act.confirm-no:hover { background: #f1f5f9; transform: scale(1.1); }

    /* Nisho Delete Animation */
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

    .nisho-note { margin-top: 8px; color: #475569; font-size: 12px !important; }

    @keyframes nishoIn {
        from { opacity: 0; transform: translateY(6px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .preview-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(3px);
        z-index: 999998;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 14px;
    }
    .preview-overlay.active { display: flex; }
    .preview-card {
        width: min(92vw, 560px);
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 20px 40px rgba(2, 6, 23, 0.22);
        overflow: hidden;
    }
    .preview-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px;
        border-bottom: 1px solid #eef2f7;
        background: #f8fafc;
    }
    .preview-grid {
        padding: 14px 16px;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }
    .preview-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px;
        text-align: right;
    }
    .preview-label { color: #64748b; font-size: 12px !important; }
    .preview-value { color: #0f172a; font-size: 14px !important; margin-top: 4px; word-break: break-word; }
    @media (max-width: 640px) {
        .preview-grid { grid-template-columns: 1fr; }
    }

    /* المودال: تم التعديل إلى 90% */
    .custom-modal-overlay { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(4px); display: none; justify-content: center; align-items: center; z-index: 999999 !important; }
    .custom-modal-box { background: #ffffff; width: 100%; max-width: 1200px; max-height: 90vh; border-radius: 12px; display: flex; flex-direction: column; overflow: hidden; }
    .form-section { padding-top: 30px; margin-top: 30px; border-top: 1px dotted #cbd5e1; text-align: right; }
    .form-section:first-child { padding-top: 0; margin-top: 0; border-top: none; }
    .form-input, .form-select { width: 100%; padding: 14px 20px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 16px !important; outline: none; }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .pg-title-box h1 { font-size: 28px !important; }
        .custom-modal-box { max-width: 85vw; }
    }

    @media (max-width: 768px) {
        .pg-header { flex-direction: column; gap: 20px; }
        .btn-add-new { width: 100%; justify-content: center; }
        .stats-grid { grid-template-columns: 1fr; gap: 12px; }
        .stat-card { padding: 15px; }
        .stat-info h2 { font-size: 24px !important; }
        .stat-info p { font-size: 12px !important; }
        .pg-title-box h1 { font-size: 20px !important; }
        .pg-title-box p { font-size: 14px !important; }
        .lucide-table { font-size: 13px !important; }
        .lucide-table th { padding: 10px 12px; font-size: 12px !important; }
        .lucide-table td { padding: 12px 10px; font-size: 12px !important; }
        .custom-modal-box { max-width: 95vw; max-height: 90vh; }
    }

    @media (max-width: 480px) {
        .pg-title-box h1 { font-size: 18px !important; }
        .stats-grid { margin-bottom: 20px; }
        .stat-icon-box { padding: 8px; }
        .stat-icon-box svg { width: 20px; height: 20px; }
        .btn-add-new { padding: 10px 15px; font-size: 14px !important; }
        .table-card-header { padding: 15px 20px; }
        .table-card-header h3 { font-size: 16px !important; }
        .lucide-table th { padding: 8px 6px; font-size: 11px !important; }
        .lucide-table td { padding: 8px 6px; font-size: 10px !important; }
        .type-badge { padding: 4px 10px; font-size: 10px !important; }
        .custom-modal-box { max-width: 98vw; }
    }
</style>

<div class="lucide-container">

    <div class="pg-header">
        <div class="pg-title-box">
            <h1 class="fw-900">إدارة العملاء</h1>
            <p class="fw-600">إدارة ومتابعة بيانات العملاء المسجلين</p>
        </div>

        <a href="{{ route('customers.create') }}" class="btn-add-new fw-700">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14"/><path d="M12 5v14"/>
            </svg>
            إضافة عميل جديد
        </a>


    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-info"><h2 class="fw-900">{{ $customers->count() }}</h2><p class="fw-600">إجمالي العملاء</p></div>
            <div class="stat-icon-box stat-red"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
        </div>
        <div class="stat-card">
            <div class="stat-info"><h2 class="fw-900">{{ $customers->where('customer_type', 'فرد')->count() }}</h2><p class="fw-600">أفراد</p></div>
            <div class="stat-icon-box stat-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
        </div>
        <div class="stat-card">
            <div class="stat-info"><h2 class="fw-900">{{ $customers->whereIn('customer_type', ['شركة', 'مؤسسة'])->count() }}</h2><p class="fw-600">شركات / مؤسسات</p></div>
            <div class="stat-icon-box stat-green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/></svg></div>
        </div>
        <div class="stat-card">
            <div class="stat-info"><h2 class="fw-900">{{ $customers->where('customer_type', 'جهة حكومية')->count() }}</h2><p class="fw-600">جهات حكومية</p></div>
            <div class="stat-icon-box stat-gov"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18"/><path d="M3 7v1a3 3 0 0 0 6 0V7m6 0v1a3 3 0 1 0 6 0V7"/><path d="M9 7h6"/><path d="M10 7V4a2 2 0 0 1 2-2h0a2 2 0 0 1 2 2v3"/><path d="M9 21v-5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v5"/></svg></div>
        </div>
    </div>

    <div style="position: relative; margin-bottom: 30px; width: 100%;">
        <div style="position: relative; background: white; border-radius: 10px; border: 1px solid var(--border-color); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
            <svg style="position: absolute; right: 18px; top: 50%; transform: translateY(-50%); color: #94a3b8; width: 22px; height: 22px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="text" id="globalSmartSearch" autocomplete="off" placeholder="ابحث باسم الموقع، أو اسم العميل، أو الهاتف..." style="width: 100%; padding: 18px 55px 18px 20px; border: none; background: transparent; outline: none; font-size: 16px; color: #0f172a; font-family: 'Cairo', sans-serif; font-weight: 600;">
        </div>
        <div id="smartSearchResults" style="display: none; position: absolute; top: 100%; left: 0; right: 0; background: white; border-radius: 10px; border: 1px solid #e2e8f0; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); z-index: 99999; margin-top: 8px; max-height: 400px; overflow-y: auto;"></div>
    </div>

    <div class="table-card">
        <div class="table-card-header"><h3 class="fw-800">قائمة العملاء المسجلين</h3></div>
        <table class="lucide-table">
            <thead>
                <tr>
                    <th class="fw-700">اسم العميل</th>
                    <th class="fw-700">النوع</th>
                    <th class="fw-700">الهاتف</th>
                    <th class="fw-700">الرقم الموحد</th>
                    <th class="fw-700">إجراءات</th>
                </tr>
            </thead>
            <tbody id="lucideTableBody">
                @forelse($customers as $customer)
                <tr>
                    <td class="td-name fw-800">{{ $customer->name }}</td>
                    
                    <td>
                        @php
                            $badgeStyle = 'badge-ind';
                            $icon = '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>';
                            if(in_array($customer->customer_type, ['شركة', 'مؤسسة'])) {
                                $badgeStyle = 'badge-comp';
                                $icon = '<path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/>';
                            } elseif($customer->customer_type == 'جهة حكومية') {
                                $badgeStyle = 'badge-gov';
                                $icon = '<path d="M3 21h18"/><path d="M3 7v1a3 3 0 0 0 6 0V7m6 0v1a3 3 0 1 0 6 0V7"/><path d="M9 7h6"/><path d="M10 7V4a2 2 0 0 1 2-2h0a2 2 0 0 1 2 2v3"/><path d="M9 21v-5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v5"/>';
                            }
                        @endphp
                        <span class="type-badge {{ $badgeStyle }} fw-700">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">{!! $icon !!}</svg>
                            {{ $customer->customer_type }}
                        </span>
                    </td>

                    <td>
                        <div class="contact-cell fw-600">
                            <span dir="ltr">{{ $customer->phone }}</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        </div>
                    </td>

                    <td>
                        <div class="contact-cell fw-600">
                            <span dir="ltr">{{ $customer->unified_number ?? '-' }}</span>
                        </div>
                    </td>

                    <td>
                        <div class="actions-wrapper">
                            <div class="actions-default" id="actions-default-{{ $customer->id }}">
                                <button type="button" class="btn-act view" onclick="openCustomerPreview(this)"
                                    data-name="{{ $customer->name }}"
                                    data-type="{{ $customer->customer_type }}"
                                    data-phone="{{ $customer->phone }}"
                                    data-unified="{{ $customer->unified_number ?? '-' }}"
                                    data-city="{{ $customer->city ?? '-' }}"
                                    data-district="{{ $customer->district ?? '-' }}"
                                    data-street="{{ $customer->street ?? '-' }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                                <a href="{{ route('customers.edit', $customer->id) }}" class="btn-act edit"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg></a>
                                <button type="button" class="btn-act delete" onclick="toggleConfirm({{ $customer->id }}, true)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg></button>
                            </div>
                            <div class="actions-confirm" id="actions-confirm-{{ $customer->id }}">
                                <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" style="margin: 0;">
                                    @csrf @method('DELETE')
                                    <input type="hidden" name="sites_action" value="delete">
                                    <button type="submit" class="btn-act confirm-yes"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></button>
                                </form>
                                <button type="button" class="btn-act confirm-no" onclick="toggleConfirm({{ $customer->id }}, false)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding: 28px 16px; text-align: center; color: #64748b; font-size: 15px;">
                        لا يوجد عملاء حالياً. يمكنك إضافة عميل جديد من زر "إضافة عميل جديد".
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="nisho-overlay" id="nishoOverlay">
    <div class="nisho-box">
        <h4 class="nisho-title fw-800">جاري تنفيذ الحذف النهائي...</h4>
        <p class="nisho-sub fw-600">نيشو: يتم حذف العميل وكل البيانات المرتبطة به</p>
        <div class="nisho-track"><div class="nisho-bar" id="nishoBar"></div></div>
        <p class="nisho-note fw-700" id="nishoPercent">0%</p>
    </div>
</div>

<div class="preview-overlay" id="customerPreviewOverlay">
    <div class="preview-card">
        <div class="preview-head">
            <h5 class="fw-900 mb-0" style="font-size: 15px; color:#0f172a;">عرض بيانات العميل</h5>
            <button type="button" class="btn-close shadow-none" onclick="closeCustomerPreview()"></button>
        </div>
        <div class="preview-grid">
            <div class="preview-item"><div class="preview-label fw-700">الاسم</div><div id="pvCustomerName" class="preview-value fw-800">-</div></div>
            <div class="preview-item"><div class="preview-label fw-700">النوع</div><div id="pvCustomerType" class="preview-value fw-800">-</div></div>
            <div class="preview-item"><div class="preview-label fw-700">الهاتف</div><div id="pvCustomerPhone" class="preview-value fw-800" dir="ltr">-</div></div>
            <div class="preview-item"><div class="preview-label fw-700">الرقم الموحد</div><div id="pvCustomerUnified" class="preview-value fw-800" dir="ltr">-</div></div>
            <div class="preview-item"><div class="preview-label fw-700">المدينة</div><div id="pvCustomerCity" class="preview-value fw-800">-</div></div>
            <div class="preview-item"><div class="preview-label fw-700">الحي</div><div id="pvCustomerDistrict" class="preview-value fw-800">-</div></div>
            <div class="preview-item" style="grid-column: 1 / -1;"><div class="preview-label fw-700">الشارع</div><div id="pvCustomerStreet" class="preview-value fw-800">-</div></div>
        </div>
    </div>
</div>



<script>
    function openCustomerPreview(button) {
        const data = button.dataset;
        document.getElementById('pvCustomerName').textContent = data.name || '-';
        document.getElementById('pvCustomerType').textContent = data.type || '-';
        document.getElementById('pvCustomerPhone').textContent = data.phone || '-';
        document.getElementById('pvCustomerUnified').textContent = data.unified || '-';
        document.getElementById('pvCustomerCity').textContent = data.city || '-';
        document.getElementById('pvCustomerDistrict').textContent = data.district || '-';
        document.getElementById('pvCustomerStreet').textContent = data.street || '-';
        document.getElementById('customerPreviewOverlay').classList.add('active');
    }

    function closeCustomerPreview() {
        document.getElementById('customerPreviewOverlay').classList.remove('active');
    }

    document.getElementById('customerPreviewOverlay')?.addEventListener('click', function (event) {
        if (event.target.id === 'customerPreviewOverlay') {
            closeCustomerPreview();
        }
    });

    function toggleConfirm(id, show) { document.getElementById('actions-default-'+id).style.display = show ? 'none' : 'flex'; document.getElementById('actions-confirm-'+id).style.display = show ? 'flex' : 'none'; }

    function runNishoAnimation(form) {
        const overlay = document.getElementById('nishoOverlay');
        const bar = document.getElementById('nishoBar');
        const percent = document.getElementById('nishoPercent');
        if (!overlay || !bar || !percent) {
            form.submit();
            return;
        }

        overlay.classList.add('active');
        let p = 0;
        const timer = setInterval(() => {
            p += 10;
            if (p > 95) {
                p = 95;
                clearInterval(timer);
            }
            bar.style.width = p + '%';
            percent.textContent = p + '%';
        }, 50);

        setTimeout(() => {
            bar.style.width = '100%';
            percent.textContent = '100%';
            form.submit();
        }, 520);
    }

    document.querySelectorAll('#lucideTableBody form[action*="/manager/customers/"]').forEach((form) => {
        form.addEventListener('submit', function (e) {
            if (this.dataset.nishoDone === '1') return;
            e.preventDefault();
            this.dataset.nishoDone = '1';
            runNishoAnimation(this);
        });
    });

    const searchInput = document.getElementById('globalSmartSearch');
    const dropdown = document.getElementById('smartSearchResults');

    if(searchInput && dropdown) {
        searchInput.addEventListener('keyup', function() {
            let query = this.value.trim();
            let rows = document.querySelectorAll('#lucideTableBody tr');
            rows.forEach(row => { row.style.display = row.innerText.toLowerCase().includes(query.toLowerCase()) ? '' : 'none'; });

            if (query.length < 2) { dropdown.style.display = 'none'; return; }

            fetch(`{{ url('/manager/smart-search') }}?query=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    dropdown.innerHTML = '';
                    if (data.length > 0) {
                        data.forEach(item => {
                            const div = document.createElement('div');
                            div.style.padding = '15px 20px'; div.style.borderBottom = '1px solid #f1f5f9'; div.style.cursor = 'pointer'; div.dir = 'rtl';
                            let badge = item.type === 'customer' ? '<span style="background:#eff6ff; color:#3b82f6; font-size:12px; padding:4px 10px; border-radius:20px; font-weight:700;">عميل</span>' : '<span style="background:#fef2f2; color:#ef4444; font-size:12px; padding:4px 10px; border-radius:20px; font-weight:700;">موقع</span>';
                            div.innerHTML = `<div style="display:flex; justify-content:space-between; align-items:center;"><div><div style="display:flex; align-items:center; gap:10px;"><strong style="color:#0f172a; font-size:15px;">${item.name}</strong>${badge}</div><div style="color:#64748b; font-size:13px; margin-top:6px;"><span>الهاتف: <span dir="ltr">${item.phone || '-'}</span></span><span style="margin:0 8px;">|</span><span>الموحد: <span dir="ltr">${item.unified || '-'}</span></span></div></div><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" style="transform: rotate(180deg);"><path d="m9 18 6-6-6-6"/></svg></div>`;
                            div.onclick = () => { window.location.href = item.url; }; div.onmouseover = () => div.style.background = '#f8fafc'; div.onmouseout = () => div.style.background = 'white'; dropdown.appendChild(div);
                        });
                        dropdown.style.display = 'block';
                    } else {
                        dropdown.innerHTML = '<div style="padding:20px; text-align:center; color:#64748b; font-weight:600;">لا توجد نتائج مسجلة في النظام...</div>'; dropdown.style.display = 'block';
                    }
                }).catch(error => { console.log('Search Route not ready yet.'); });
        });
        document.addEventListener('click', function(e) { if (!searchInput.contains(e.target) && !dropdown.contains(e.target)) dropdown.style.display = 'none'; });
    }
</script>

@endsection