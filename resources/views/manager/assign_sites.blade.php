@extends('layouts.app')

@section('content')
<style>
    @import url('{{ asset("libs/fonts/cairo/cairo.css") }}');
    .lucide-container, .lucide-container * { font-family: 'Cairo', sans-serif !important; }

    .fw-600 { font-weight: 600 !important; }
    .fw-700 { font-weight: 700 !important; }
    .fw-800 { font-weight: 800 !important; }
    .fw-900 { font-weight: 900 !important; }

    .hero-wrap {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 18px;
        padding: 22px;
        color: #fff;
        box-shadow: 0 15px 30px rgba(2, 6, 23, 0.20);
    }
    .hero-sub { color: #cbd5e1; font-size: 14px; font-weight: 700; }
    .main-card {
        border-radius: 16px;
        overflow: hidden;
        border: none;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
    }
    .main-head {
        background: #fff;
        border-bottom: 1px solid #e2e8f0;
        padding: 18px;
    }
    .head-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }
    .filters-customer-row {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }
    .filter-stack {
        display: flex;
        flex-direction: column;
        gap: 8px;
        flex: 1 1 520px;
    }
    .customer-inline {
        display: flex;
        align-items: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        min-width: 320px;
    }

    .customer-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .customer-field-label {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        margin: 0;
    }
    .customer-picker-wrap {
        position: relative;
        width: min(100%, 420px);
    }
    .customer-input-shell {
        position: relative;
    }
    .customer-input-icon {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        pointer-events: none;
    }
    .customer-search-input {
        width: 100%;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 800;
        padding: 13px 42px 13px 16px;
        border: 1px solid #d5dde8;
        background: #fff;
        color: #0f172a;
        outline: none;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
    }
    .customer-search-input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.18);
    }
    .customer-results {
        position: absolute;
        right: 0;
        left: 0;
        top: calc(100% + 6px);
        z-index: 20;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 12px 28px rgba(2, 6, 23, 0.12);
        max-height: 220px;
        overflow: auto;
        display: none;
    }
    .customer-option {
        padding: 10px 12px;
        font-size: 13px;
        font-weight: 800;
        color: #334155;
        cursor: pointer;
        border-bottom: 1px solid #f1f5f9;
    }
    .customer-option:last-child { border-bottom: 0; }
    .customer-option:hover { background: #f8fafc; }
    .customer-option.empty {
        cursor: default;
        color: #94a3b8;
        text-align: center;
    }
    .customer-clear-btn {
        border-radius: 12px;
        font-size: 13px;
        font-weight: 800;
        padding: 12px 14px;
        border: 1px solid #fecaca;
        background: #fff1f2;
        color: #be123c;
        display: none;
        align-items: center;
        gap: 6px;
    }
    .selected-customer-badge {
        display: none;
        align-items: center;
        gap: 6px;
        border-radius: 999px;
        padding: 6px 12px;
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        font-size: 12px;
        font-weight: 800;
    }

    .select-all-wrap {
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        padding: 10px 12px;
        display: grid;
        grid-template-columns: auto 1fr auto;
        align-items: center;
        gap: 8px;
        background: #f8fafc;
        margin-top: 10px;
        width: 100%;
    }
    .master-checkbox { width: 18px; height: 18px; accent-color: #0f172a; cursor: pointer; }
    .select-all-label {
        font-size: 13px;
        font-weight: 800;
        color: #334155;
        margin: 0;
        cursor: pointer;
        text-align: center;
        justify-self: center;
        line-height: 1.5;
    }
    .selected-count-inline {
        font-size: 12px;
        font-weight: 800;
        color: #0f172a;
        white-space: nowrap;
        text-align: left;
    }

    .custom-checkbox { width: 22px; height: 22px; cursor: pointer; accent-color: #10b981; flex-shrink: 0; }

    .filter-bar { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px; }
    .filter-btn {
        border: 1px solid #dbe3ef;
        background: #ffffff;
        color: #334155;
        border-radius: 999px;
        padding: 8px 16px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: all .2s ease;
        box-shadow: 0 1px 0 rgba(15, 23, 42, 0.03);
    }
    .filter-btn.active,
    .filter-btn:hover {
        background: #0f172a;
        color: #fff;
        border-color: #0f172a;
    }
    .filter-btn.exclude-expired.active,
    .filter-btn.exclude-expired:hover {
        background: #7c2d12;
        border-color: #7c2d12;
        color: #fff;
    }
    .filter-btn.exclude-externals.active,
    .filter-btn.exclude-externals:hover {
        background: #7c3aed;
        border-color: #7c3aed;
        color: #fff;
    }

    .section-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
    }
    .section-pill {
        border-radius: 999px;
        padding: 5px 10px;
        font-size: 11px;
        font-weight: 800;
    }
    .section-pill.maintenance { background: #ecfeff; color: #0e7490; border: 1px solid #a5f3fc; }
    .section-pill.additional { background: #fff7ed; color: #c2410c; border: 1px solid #fed7aa; }

    .site-selectable-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
        background: #ffffff;
    }
    .site-selectable-card:hover { border-color: #cbd5e1; background-color: #f8fafc; transform: translateY(-2px); }
    .site-selectable-card.selected { border-color: #10b981; background: #f0fdf4; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.12); }
    .site-selectable-card.assigned-elsewhere {
        border-color: #f5d0fe;
        background: #fdf4ff;
        box-shadow: 0 4px 12px rgba(168, 85, 247, 0.08);
    }
    .site-selectable-card.assigned-elsewhere:hover { border-color: #e9d5ff; background: #faf5ff; }
    .site-selectable-card.assigned-elsewhere.selected {
        border-color: #7c3aed;
        background: #f5f3ff;
        box-shadow: 0 4px 14px rgba(124, 58, 237, 0.15);
    }
    .site-meta { font-size: 12px; color: #64748b; font-weight: 700; }
    .site-assigned-note {
        margin-top: 6px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border-radius: 999px;
        padding: 3px 9px;
        font-size: 11px;
        font-weight: 800;
        color: #6d28d9;
        background: #f3e8ff;
        border: 1px solid #ddd6fe;
    }
    .type-tag {
        display: inline-flex;
        align-items: center;
        border-radius: 999px;
        padding: 3px 10px;
        font-size: 11px;
        font-weight: 800;
        margin-top: 5px;
    }
    .type-tag.maintenance { background: #ecfeff; color: #0e7490; border: 1px solid #a5f3fc; }
    .type-tag.additional { background: #fff7ed; color: #c2410c; border: 1px solid #fed7aa; }

    .actions-wrap {
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: flex-end;
    }
    .btn-save-pro {
        background: #10b981;
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 12px 18px;
        font-size: 14px;
        font-weight: 900;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-cancel-pro {
        background: #fff;
        color: #334155;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 12px 18px;
        font-size: 14px;
        font-weight: 800;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .hover-jump { transition: transform 0.25s ease, box-shadow 0.25s ease; }
    .hover-jump:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(2, 6, 23, 0.12); }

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
    .nisho-bar { width: 0; height: 100%; border-radius: 999px; background: linear-gradient(90deg, #10b981 0%, #047857 100%); transition: width .15s linear; }
    .nisho-note { margin-top: 8px; color: #475569; font-size: 12px !important; }
    @keyframes nishoIn { from { opacity: 0; transform: translateY(6px) scale(0.98);} to { opacity: 1; transform: translateY(0) scale(1);} }

    @media (max-width: 992px) {
        .select-all-wrap { width: 100%; }
        .customer-picker-wrap { width: 100%; }
        .customer-inline { width: 100%; }
        .filter-stack { flex: 1 1 100%; }
    }
</style>

<div class="container-fluid py-4 min-vh-100 lucide-container" style="background-color: #f1f5f9;" dir="rtl">

    @php
        $maintenanceSites = $allSites->where('work_type', 'maintenance');
        $additionalSites = $allSites->where('work_type', 'additional');
        $selectedCount = $allSites->where('work_area_id', $area->id)->count();
        $customersForFilter = $allSites
            ->filter(fn($site) => !empty($site->customer_id))
            ->map(fn($site) => ['id' => $site->customer_id, 'name' => $site->customer->name ?? 'غير محدد'])
            ->unique('id')
            ->values();
    @endphp

    <div class="hero-wrap mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h2 class="fw-900 mb-1" style="font-size: 1.65rem;">إسناد عقود الصيانة والأعمال للمنطقة</h2>
                <p class="hero-sub mb-0">إدارة توزيع المواقع على المنطقة: <span class="text-warning">{{ $area->name }}</span></p>
            </div>
        </div>
    </div>

    <div class="card main-card bg-white">
        <div class="main-head">
            <div class="head-top">
                <div>
                    <h5 class="fw-900 mb-1" style="color:#0f172a;">قائمة عقود الصيانة + قائمة الأعمال مع العملاء</h5>
                    <p class="mb-0" style="color:#64748b; font-size:13px; font-weight:700;">استخدم الفلاتر بالأعلى ثم اختر المواقع المطلوبة للمنطقة.</p>
                </div>
            </div>

            <div class="filters-customer-row">
                <div class="filter-stack">
                    <div class="filter-bar">
                        <button type="button" class="filter-btn active" data-filter="all" onclick="setTypeFilter(this)">الكل</button>
                        <button type="button" class="filter-btn" data-filter="maintenance" onclick="setTypeFilter(this)">عقود الصيانة</button>
                        <button type="button" class="filter-btn" data-filter="additional" onclick="setTypeFilter(this)">الأعمال مع العملاء</button>
                        <button type="button" id="excludeExpiredBtn" class="filter-btn exclude-expired" onclick="toggleExcludeExpired(this)">استبعاد العقود المنتهية</button>
                        <button type="button" id="excludeExternalAssignedBtn" class="filter-btn exclude-externals" onclick="toggleExcludeExternalAssigned(this)">استبعاد المسندة لمناطق أخرى</button>
                    </div>

                    <div class="select-all-wrap">
                        <input type="checkbox" id="masterVisibleCheckbox" class="master-checkbox" onchange="toggleSelectAllVisible(this)">
                        <label for="masterVisibleCheckbox" class="select-all-label">تحديد كل العناصر الظاهرة بالأسفل</label>
                        <span class="selected-count-inline">المحدد: <span id="selectedCountTop">{{ $selectedCount }}</span></span>
                    </div>
                </div>

                <div class="customer-inline">
                    <div class="customer-field">
                        <p class="customer-field-label">فلترة حسب العميل</p>
                        <div class="customer-picker-wrap">
                            <div class="customer-input-shell">
                                <span class="customer-input-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                                </span>
                                <input type="text" id="customerSearchInput" class="customer-search-input" placeholder="اكتب اسم العميل ثم اختر من القائمة..." autocomplete="off">
                            </div>
                            <div id="customerResults" class="customer-results"></div>
                        </div>
                    </div>
                    <button type="button" id="clearCustomerFilterBtn" class="customer-clear-btn" onclick="clearCustomerFilter()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        إلغاء فلتر العميل
                    </button>
                    <span id="selectedCustomerBadge" class="selected-customer-badge"></span>
                </div>
            </div>
        </div>

        <div class="card-body p-4 p-md-5">
            <form action="{{ route('work_areas.assign_sites') }}" method="POST" id="assignSitesForm">
                @csrf
                <input type="hidden" name="work_area_id" value="{{ $area->id }}">

                <div id="sectionMaintenance" class="mb-4 filter-section" data-section-type="maintenance">
                    <div class="section-title">
                        <h6 class="fw-900 mb-0" style="color:#0f172a;">قائمة عقود الصيانة</h6>
                        <span class="section-pill maintenance">{{ $maintenanceSites->count() }} موقع</span>
                    </div>
                    <div class="row">
                        @forelse($maintenanceSites as $site)
                            @php
                                $isAssigned = ($site->work_area_id == $area->id);
                                $isAssignedElsewhere = !is_null($site->work_area_id) && $site->work_area_id != $area->id;
                                $assignedAreaName = optional($site->workArea)->name;
                            @endphp
                            <div class="col-lg-6 site-card-item" data-type="maintenance" data-assigned-elsewhere="{{ $isAssignedElsewhere ? '1' : '0' }}" data-contract-end="{{ $site->contract_end ? \Carbon\Carbon::parse($site->contract_end)->format('Y-m-d') : '' }}" data-customer-id="{{ $site->customer_id }}" data-customer-name="{{ strtolower($site->customer->name ?? '') }}" data-name="{{ strtolower(($site->site_name ?? '') . ' ' . ($site->customer->name ?? '')) }}">
                                <label class="site-selectable-card {{ $isAssigned ? 'selected' : '' }} {{ $isAssignedElsewhere ? 'assigned-elsewhere' : '' }}" for="site_{{ $site->id }}">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width:44px; height:44px;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                                        </div>
                                        <div>
                                            <h6 class="fw-900 mb-1 text-dark" style="font-size:15px;">{{ $site->site_name }}</h6>
                                            <div class="site-meta">العميل: {{ $site->customer->name ?? 'غير محدد' }}</div>
                                            <span class="type-tag maintenance">عقد صيانة</span>
                                            @if($isAssignedElsewhere)
                                                <div><span class="site-assigned-note">مسند حالياً إلى: {{ $assignedAreaName ?? 'منطقة أخرى' }}</span></div>
                                            @endif
                                        </div>
                                    </div>
                                    <input type="checkbox" name="site_ids[]" value="{{ $site->id }}" id="site_{{ $site->id }}" class="custom-checkbox site-check" {{ $isAssigned ? 'checked' : '' }} onchange="toggleSiteCardEffect(this)">
                                </label>
                            </div>
                        @empty
                            <div class="col-12"><div class="text-center py-3 text-muted fw-700">لا توجد عقود صيانة.</div></div>
                        @endforelse
                    </div>
                </div>

                <div id="sectionAdditional" class="mb-2 filter-section" data-section-type="additional">
                    <div class="section-title">
                        <h6 class="fw-900 mb-0" style="color:#0f172a;">قائمة الأعمال مع العملاء</h6>
                        <span class="section-pill additional">{{ $additionalSites->count() }} موقع</span>
                    </div>
                    <div class="row">
                        @forelse($additionalSites as $site)
                            @php
                                $isAssigned = ($site->work_area_id == $area->id);
                                $isAssignedElsewhere = !is_null($site->work_area_id) && $site->work_area_id != $area->id;
                                $assignedAreaName = optional($site->workArea)->name;
                            @endphp
                            <div class="col-lg-6 site-card-item" data-type="additional" data-assigned-elsewhere="{{ $isAssignedElsewhere ? '1' : '0' }}" data-customer-id="{{ $site->customer_id }}" data-customer-name="{{ strtolower($site->customer->name ?? '') }}" data-name="{{ strtolower(($site->site_name ?? '') . ' ' . ($site->customer->name ?? '')) }}">
                                <label class="site-selectable-card {{ $isAssigned ? 'selected' : '' }} {{ $isAssignedElsewhere ? 'assigned-elsewhere' : '' }}" for="site_{{ $site->id }}">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width:44px; height:44px;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                                        </div>
                                        <div>
                                            <h6 class="fw-900 mb-1 text-dark" style="font-size:15px;">{{ $site->site_name }}</h6>
                                            <div class="site-meta">العميل: {{ $site->customer->name ?? 'غير محدد' }}</div>
                                            <span class="type-tag additional">عمل إضافي</span>
                                            @if($isAssignedElsewhere)
                                                <div><span class="site-assigned-note">مسند حالياً إلى: {{ $assignedAreaName ?? 'منطقة أخرى' }}</span></div>
                                            @endif
                                        </div>
                                    </div>
                                    <input type="checkbox" name="site_ids[]" value="{{ $site->id }}" id="site_{{ $site->id }}" class="custom-checkbox site-check" {{ $isAssigned ? 'checked' : '' }} onchange="toggleSiteCardEffect(this)">
                                </label>
                            </div>
                        @empty
                            <div class="col-12"><div class="text-center py-3 text-muted fw-700">لا توجد أعمال إضافية.</div></div>
                        @endforelse
                    </div>
                </div>

                <div id="noResults" class="text-center py-4 fw-800" style="display:none; color:#64748b;">لا توجد نتائج مطابقة للفلاتر الحالية.</div>

                <div class="actions-wrap">
                    <button type="submit" class="btn-save-pro hover-jump" id="saveAssignBtn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                        حفظ التعديلات
                    </button>
                    <a href="{{ route('work_areas.index') }}" class="btn-cancel-pro hover-jump">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        إلغاء
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="nisho-overlay" id="nishoOverlay">
    <div class="nisho-box">
        <h4 class="nisho-title fw-800" id="nishoTitle">جاري حفظ التعديلات...</h4>
        <p class="nisho-sub fw-600" id="nishoSub">يتم تحديث إسناد المواقع للمنطقة</p>
        <div class="nisho-track"><div class="nisho-bar" id="nishoBar"></div></div>
        <p class="nisho-note fw-700" id="nishoPercent">0%</p>
    </div>
</div>

<script>
    let activeTypeFilter = 'all';
    let activeCustomerId = null;
    let excludeExpiredContracts = false;
    let excludeExternalAssigned = false;
    const customersForFilter = @json($customersForFilter);

    function toggleSiteCardEffect(checkbox) {
        if (checkbox.checked) {
            checkbox.closest('.site-selectable-card').classList.add('selected');
        } else {
            checkbox.closest('.site-selectable-card').classList.remove('selected');
        }
        updateSelectedCount();
        syncMasterCheckboxState();
    }

    function setTypeFilter(button) {
        document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
        activeTypeFilter = button.getAttribute('data-filter') || 'all';
        const excludeBtn = document.getElementById('excludeExpiredBtn');
        if (excludeBtn && excludeExpiredContracts) {
            excludeBtn.classList.add('active');
        }
        const excludeExternalBtn = document.getElementById('excludeExternalAssignedBtn');
        if (excludeExternalBtn && excludeExternalAssigned) {
            excludeExternalBtn.classList.add('active');
        }
        applyFilters();
    }

    function toggleExcludeExpired(button) {
        excludeExpiredContracts = !excludeExpiredContracts;
        button.classList.toggle('active', excludeExpiredContracts);
        applyFilters();
    }

    function toggleExcludeExternalAssigned(button) {
        excludeExternalAssigned = !excludeExternalAssigned;
        button.classList.toggle('active', excludeExternalAssigned);
        applyFilters();
    }

    function applyFilters() {
        const items = document.querySelectorAll('.site-card-item');
        let visibleCount = 0;

        items.forEach(item => {
            const type = item.getAttribute('data-type');
            const typeMatch = activeTypeFilter === 'all' || type === activeTypeFilter;
            const customerId = item.getAttribute('data-customer-id');
            const customerMatch = !activeCustomerId || String(customerId) === String(activeCustomerId);
            const isAssignedElsewhere = item.getAttribute('data-assigned-elsewhere') === '1';
            const externalAssignedMatch = !excludeExternalAssigned || !isAssignedElsewhere;
            const contractEnd = item.getAttribute('data-contract-end');
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            let expiredContractMatch = true;
            if (excludeExpiredContracts && type === 'maintenance' && contractEnd) {
                const endDate = new Date(contractEnd + 'T00:00:00');
                expiredContractMatch = endDate >= today;
            }

            if (typeMatch && customerMatch && expiredContractMatch && externalAssignedMatch) {
                item.style.display = '';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        toggleSectionVisibility('sectionMaintenance');
        toggleSectionVisibility('sectionAdditional');
        document.getElementById('noResults').style.display = visibleCount === 0 ? '' : 'none';
        syncMasterCheckboxState();
    }

    function toggleSectionVisibility(sectionId) {
        const section = document.getElementById(sectionId);
        if (!section) return;
        const visibleItems = section.querySelectorAll('.site-card-item[style=""]').length;
        const hasAutoVisible = Array.from(section.querySelectorAll('.site-card-item')).some(el => el.style.display !== 'none');
        section.style.display = (visibleItems > 0 || hasAutoVisible) ? '' : 'none';
    }

    function updateSelectedCount() {
        const checked = document.querySelectorAll('.site-check:checked').length;
        const topCount = document.getElementById('selectedCountTop');
        if (topCount) topCount.textContent = checked;
    }

    function getVisibleCheckboxes() {
        return Array.from(document.querySelectorAll('.site-card-item'))
            .filter(item => item.style.display !== 'none')
            .map(item => item.querySelector('.site-check'))
            .filter(Boolean);
    }

    function toggleSelectAllVisible(masterCheckbox) {
        const visibleChecks = getVisibleCheckboxes();
        visibleChecks.forEach(check => {
            check.checked = masterCheckbox.checked;
            const card = check.closest('.site-selectable-card');
            if (card) card.classList.toggle('selected', masterCheckbox.checked);
        });
        updateSelectedCount();
        syncMasterCheckboxState();
    }

    function syncMasterCheckboxState() {
        const master = document.getElementById('masterVisibleCheckbox');
        if (!master) return;
        const visibleChecks = getVisibleCheckboxes();
        const total = visibleChecks.length;
        const checked = visibleChecks.filter(c => c.checked).length;

        master.indeterminate = total > 0 && checked > 0 && checked < total;
        master.checked = total > 0 && checked === total;
    }

    function renderCustomerResults(keyword = '') {
        const box = document.getElementById('customerResults');
        if (!box) return;

        const q = (keyword || '').trim().toLowerCase();
        const rows = customersForFilter.filter(c => (c.name || '').toLowerCase().includes(q));

        if (rows.length === 0) {
            box.innerHTML = '<div class="customer-option empty">لا يوجد عميل مطابق</div>';
            box.style.display = 'block';
            return;
        }

        box.innerHTML = rows.map(c => `<div class="customer-option" data-id="${c.id}" data-name="${c.name}">${c.name}</div>`).join('');
        box.style.display = 'block';

        box.querySelectorAll('.customer-option').forEach(option => {
            option.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                selectCustomerInline(id, name);
            });
        });
    }

    function selectCustomerInline(id, name) {
        activeCustomerId = id;
        const badge = document.getElementById('selectedCustomerBadge');
        const clearBtn = document.getElementById('clearCustomerFilterBtn');
        const input = document.getElementById('customerSearchInput');
        const box = document.getElementById('customerResults');

        if (badge) {
            badge.textContent = 'العميل المحدد: ' + (name || 'غير محدد');
            badge.style.display = 'inline-flex';
        }
        if (clearBtn) clearBtn.style.display = 'inline-flex';
        if (input) input.value = name || '';
        if (box) box.style.display = 'none';

        applyFilters();
    }

    function clearCustomerFilter() {
        activeCustomerId = null;
        const badge = document.getElementById('selectedCustomerBadge');
        const clearBtn = document.getElementById('clearCustomerFilterBtn');
        const input = document.getElementById('customerSearchInput');
        const box = document.getElementById('customerResults');
        if (badge) {
            badge.textContent = '';
            badge.style.display = 'none';
        }
        if (clearBtn) clearBtn.style.display = 'none';
        if (input) input.value = '';
        if (box) box.style.display = 'none';
        applyFilters();
    }

    function runNishoAndSubmit(form) {
        const overlay = document.getElementById('nishoOverlay');
        const bar = document.getElementById('nishoBar');
        const percent = document.getElementById('nishoPercent');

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

    document.addEventListener('DOMContentLoaded', function () {
        applyFilters();
        updateSelectedCount();

        const form = document.getElementById('assignSitesForm');
        const saveBtn = document.getElementById('saveAssignBtn');
        const customerInput = document.getElementById('customerSearchInput');
        const customerBox = document.getElementById('customerResults');
        if (!form) return;

        if (customerInput) {
            customerInput.addEventListener('focus', function () {
                renderCustomerResults(customerInput.value || '');
            });

            customerInput.addEventListener('input', function () {
                renderCustomerResults(customerInput.value || '');
            });
        }

        document.addEventListener('click', function (event) {
            if (!customerInput || !customerBox) return;
            const inside = customerInput.contains(event.target) || customerBox.contains(event.target);
            if (!inside) customerBox.style.display = 'none';
        });

        document.querySelectorAll('.site-check').forEach(check => {
            check.addEventListener('change', syncMasterCheckboxState);
        });

        form.addEventListener('submit', function (event) {
            if (form.dataset.nishoDone === '1') return;
            event.preventDefault();
            form.dataset.nishoDone = '1';
            if (saveBtn) saveBtn.disabled = true;
            runNishoAndSubmit(form);
        });
    });
</script>
@endsection