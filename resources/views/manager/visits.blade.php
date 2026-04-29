@extends('layouts.app')

@section('content')
    <style>
        .page-header { text-align: right; margin-bottom: 35px; }
        .page-header h1 { font-size: 28px; color: #1e293b; margin-bottom: 8px; font-weight: bold; }
        .page-header p { font-size: 16px; color: #64748b; margin: 0; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card {
            background: #ffffff; border-radius: 12px; padding: 25px 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            display: flex; justify-content: space-between; align-items: center;
        }
        .stat-card .info h4 { font-size: 14px; color: #64748b; margin-bottom: 8px; font-weight: normal !important; }
        .stat-card .info h2 { font-size: 32px; color: #1e293b; }
        .stat-card .icon svg { width: 45px; height: 45px; color: #cbd5e1; }
        
        .stat-card.sites { border-right: 6px solid #ef4444; } 
        .stat-card.total { border-right: 6px solid #f97316; } 
        .stat-card.completed { border-right: 6px solid #10b981; } 
        .stat-card.upcoming { border-right: 6px solid #eab308; } 

        .table-container { background: #ffffff; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); overflow: hidden; }
        .visits-table { width: 100%; border-collapse: collapse; text-align: right; }
        .visits-table thead { background-color: #1e293b !important; }
        .visits-table thead tr th,
        .visits-table > thead > tr > th {
            padding: 18px 15px !important;
            font-size: 15px !important;
            font-weight: 700 !important;
            text-align: center !important;
            color: #ffffff !important;
            letter-spacing: 0.3px;
            background-color: #1e293b !important;
        }
        .visits-table td { padding: 16px 15px; border-bottom: 1px solid #f1f5f9; color: #475569; font-size: 15px; text-align: center; }

        .contract-filter-bar { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:12px; }
        .contract-filter-btn {
            border:1px solid #dbe3ef; background:#fff; color:#334155; border-radius:999px;
            padding:7px 14px; font-size:12px; font-weight:900; cursor:pointer; transition:.2s;
        }
        .contract-filter-btn:hover, .contract-filter-btn.active { background:#0f172a; color:#fff; border-color:#0f172a; }

        .contract-row { transition: background-color .2s ease; }
        .contract-row.contract-active { background: #f8fff9; }
        .contract-row.contract-expired { background: #fff7f7; }
        .contract-row.contract-upcoming { background: #f7fbff; }

        .contract-chip {
            display:inline-flex; align-items:center; gap:4px; border-radius:999px; padding:4px 10px;
            font-size:11px; font-weight:900; border:1px solid transparent;
        }
        .contract-chip.active { background:#ecfdf5; color:#047857; border-color:#a7f3d0; }
        .contract-chip.expired { background:#fef2f2; color:#b91c1c; border-color:#fecaca; }
        .contract-chip.upcoming { background:#eff6ff; color:#1d4ed8; border-color:#bfdbfe; }
        
        .badge-green { background: #dcfce7; color: #166534; padding: 6px 15px; border-radius: 20px; font-weight: bold; font-size: 13px; border: 1px solid #86efac; display: inline-block; }
        .badge-yellow { background: #fef9c3; color: #ca8a04; padding: 6px 15px; border-radius: 20px; font-weight: bold; font-size: 13px; border: 1px solid #fde047; display: inline-block; }

        /* أزرار العرض والإخفاء */
        .btn-view {
            background: #e62b2b; color: white; border: none; padding: 8px 20px; border-radius: 20px; 
            font-size: 13px; font-weight: bold; display: inline-flex; align-items: center; gap: 5px; 
            cursor: pointer; transition: 0.3s;
        }
        .btn-view:hover { background: #dc2626; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(220, 38, 38, 0.3); }
        .btn-view svg { width: 16px; height: 16px; }

        /* بطاقات الزيارات الصغيرة */
        .visit-card {
            background: #ffffff; border: 2px solid #e2e8f0; border-radius: 12px; padding: 20px; 
            text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.04); transition: 0.3s;
        }
        .visit-card:hover { transform: translateY(-3px); box-shadow: 0 6px 16px rgba(0,0,0,0.07); border-color: #94a3b8; }

        /* بطاقة الزيارة المنتهية بشكل واضح جداً بالأحمر */
        .visit-card.overdue {
            border: 2px solid #ef4444;
            background: linear-gradient(135deg, #fff5f5 0%, #fee2e2 100%);
            box-shadow: 0 4px 14px rgba(239, 68, 68, 0.18);
        }
        .visit-card.overdue:hover {
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.28);
            border-color: #dc2626;
        }
        .visit-card.overdue .visit-number-label { color: #dc2626 !important; }
        .visit-date.overdue {
            color: #dc2626 !important;
            font-weight: 900;
            font-size: 15px !important;
        }
        .overdue-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #dc2626;
            color: #fff;
            font-size: 11px;
            font-weight: 900;
            border-radius: 999px;
            padding: 3px 10px;
            margin-bottom: 8px;
        }
        
        /* أزرار الحالة داخل البطاقة */
        .status-btn {
            padding: 6px 15px; border-radius: 20px; font-size: 13px; font-weight: bold; cursor: pointer; 
            width: 100%; display: flex; justify-content: center; align-items: center; gap: 5px; transition: 0.2s;
        }
        .status-btn.upcoming { background: #fef9c3; color: #ca8a04; border: 1px solid #fde047; }
        .status-btn.upcoming:hover { background: #fef08a; }
        .status-btn.completed { background: #dcfce7; color: #166534; border: 1px solid #4ade80; }
        .status-btn.completed:hover { background: #bbf7d0; }

        .doc-btn {
            margin-top: 8px;
            width: 100%;
            border-radius: 20px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 900;
            border: 1px solid #93c5fd;
            background: #eff6ff;
            color: #1d4ed8;
            cursor: pointer;
        }
        .doc-btn:hover { background:#dbeafe; }
        .doc-actions { display:flex; gap:6px; margin-top:8px; }
        .doc-link-btn {
            flex:1;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            text-decoration:none;
            border-radius:20px;
            padding:6px 12px;
            font-size:12px;
            font-weight:900;
            border: 1px solid #a7f3d0;
            background:#ecfdf5;
            color:#047857;
        }
        .doc-link-btn:hover { background:#d1fae5; }
        .doc-replace-btn { margin-top:0; }
        .doc-upload-box {
            margin-top: 8px;
            border: 1px dashed #cbd5e1;
            border-radius: 10px;
            padding: 8px;
            background: #f8fafc;
        }
        .doc-file-input {
            width: 100%;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .doc-submit-btn {
            width: 100%;
            border: 0;
            border-radius: 8px;
            padding: 7px;
            background: #2563eb;
            color: #fff;
            font-size: 12px;
            font-weight: 900;
        }
        .doc-meta { font-size:11px; margin-top:6px; color:#0f766e; font-weight:800; }

        .app-toast-wrap {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 4000;
            display: flex;
            flex-direction: column;
            gap: 8px;
            max-width: 320px;
        }
        .app-toast {
            border-radius: 10px;
            padding: 10px 12px;
            color: #fff;
            font-size: 13px;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(15, 23, 42, .2);
            animation: toastIn .2s ease;
        }
        .app-toast.success { background: #16a34a; }
        .app-toast.error { background: #dc2626; }
        .app-toast.info { background: #2563eb; }
        @keyframes toastIn {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* 🔴 الأكواد الجديدة الخاصة بنافذة وزر زيارات الشهر 🔴 */
        .header-actions { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .header-actions h3 { font-size: 18px; color: #1e293b; font-weight: bold; margin: 0; }
        
        .btn-current-month { background: #3b82f6; color: white; border: none; padding: 10px 20px; border-radius: 10px; font-size: 14px; font-weight: bold; display: inline-flex; align-items: center; gap: 8px; cursor: pointer; transition: 0.3s; }
        .btn-current-month:hover { background: #2563eb; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); }
        .btn-current-month .count-badge { background: #ffffff; color: #3b82f6; padding: 2px 8px; border-radius: 12px; font-size: 12px; }

        .glass-modal { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(5px); z-index: 2000; display: none; justify-content: center; align-items: center; }
        .glass-modal-content { background: #ffffff; padding: 25px; border-radius: 16px; width: 100%; max-width: 850px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); animation: modalIn 0.3s ease; max-height: 85vh; overflow-y: auto; direction: rtl; text-align: right; }
        @keyframes modalIn { from { opacity: 0; transform: translateY(-15px); } to { opacity: 1; transform: translateY(0); } }
        
        .modal-header-custom { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 15px; margin-bottom: 20px; }
        .modal-header-custom h2 { margin: 0; font-size: 20px; color: #0f172a; font-weight: bold; display: flex; align-items: center; gap: 10px; }
        .btn-close-modal { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; padding: 8px 20px; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.2s; }
        .btn-close-modal:hover { background: #e2e8f0; color: #0f172a; }
        
        .month-table { width: 100%; border-collapse: collapse; text-align: right; }
        .month-table th { background: #f8fafc; color: #475569; padding: 12px; border-bottom: 2px solid #e2e8f0; font-size: 14px; font-weight: bold; }
        .month-table td { padding: 12px; border-bottom: 1px solid #e2e8f0; color: #1e293b; font-size: 14px; vertical-align: middle; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 15px; }
            .glass-modal-content { max-width: 80vw; }
        }

        @media (max-width: 768px) {
            .page-header h1 { font-size: 20px; }
            .page-header p { font-size: 14px; }
            .stats-grid { grid-template-columns: 1fr; gap: 12px; margin-bottom: 25px; }
            .stat-card { padding: 15px 12px; }
            .stat-card .info h4 { font-size: 12px; }
            .stat-card .info h2 { font-size: 24px; }
            .stat-card .icon svg { width: 35px; height: 35px; }
            .visits-table th { padding: 10px 8px; font-size: 12px; color: #f1f5f9; font-weight: 700 !important; }
            .visits-table td { padding: 10px 8px; font-size: 12px; }
            .badge-green, .badge-yellow { padding: 4px 10px; font-size: 11px; }
            .btn-view { padding: 6px 15px; font-size: 12px; }
            .glass-modal-content { max-width: 95vw; padding: 15px; }
            .modal-header-custom h2 { font-size: 16px; }
            .month-table th { padding: 8px; font-size: 12px; }
            .month-table td { padding: 8px; font-size: 12px; }
        }

        @media (max-width: 480px) {
            .page-header h1 { font-size: 16px; }
            .page-header p { font-size: 12px; }
            .stat-card { padding: 12px 10px; }
            .stat-card .info h2 { font-size: 20px; }
            .stat-card .icon svg { width: 28px; height: 28px; }
            .header-actions { flex-direction: column; gap: 10px; }
            .visits-table { font-size: 10px; }
            .visits-table th { padding: 6px 4px; font-size: 10px; color: #f1f5f9; font-weight: 700 !important; }
            .visits-table td { padding: 6px 4px; font-size: 9px; }
            .btn-view { padding: 5px 10px; font-size: 11px; }
            .glass-modal-content { max-width: 98vw; }
        }
    </style>

    <div class="page-header">
        <h1>إدارة الزيارات</h1>
        <p>جدول الزيارات الدورية لمواقع العملاء حسب عقود الصيانة.</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card sites">
            <div class="info"><h4>إجمالي المواقع</h4><h2>{{ $stats['total_sites'] ?? 0 }}</h2></div>
            <div class="icon"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
        </div>
        <div class="stat-card total">
            <div class="info"><h4>إجمالي الزيارات</h4><h2>{{ $stats['total_visits'] ?? 0 }}</h2></div>
            <div class="icon"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div>
        </div>
        <div class="stat-card completed">
            <div class="info"><h4>زيارات مكتملة</h4><h2>{{ $stats['completed'] ?? 0 }}</h2></div>
            <div class="icon"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg></div>
        </div>
        <div class="stat-card upcoming">
            <div class="info"><h4>زيارات قادمة</h4><h2>{{ $stats['upcoming'] ?? 0 }}</h2></div>
            <div class="icon"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2zM10 14h.01M10 18h.01M14 14h.01M14 18h.01"/></svg></div>
        </div>
    </div>

    <div class="header-actions">
        <h3>قائمة المواقع والعقود</h3>
        <button type="button" onclick="openCurrentMonthVisits()" class="btn-current-month">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            زيارات الشهر الجاري
            <span class="count-badge">{{ isset($currentMonthVisitsList) ? $currentMonthVisitsList->count() : 0 }}</span>
        </button>
    </div>

    <div class="contract-filter-bar">
        <button type="button" class="contract-filter-btn active" onclick="filterContracts('all', this)">كل العقود</button>
        <button type="button" class="contract-filter-btn" onclick="filterContracts('active', this)">العقود السارية</button>
        <button type="button" class="contract-filter-btn" onclick="filterContracts('expired', this)">العقود المنتهية</button>
        <button type="button" class="contract-filter-btn" onclick="filterContracts('upcoming', this)">العقود القادمة</button>
    </div>

    <div class="table-container">
        <table class="visits-table">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 15%;">العميل</th>
                    <th style="width: 15%;">الموقع</th>
                    <th style="width: 15%;">بداية العقد</th>
                    <th style="width: 15%;">نهاية العقد</th>
                    <th style="width: 10%;">حالة العقد</th>
                    <th style="width: 10%;">عدد الزيارات</th>
                    <th style="width: 10%;">مكتملة</th>
                    <th style="width: 10%;">التفاصيل</th>
                </tr>
            </thead>
            <tbody>
                @php $today = \Carbon\Carbon::today(); @endphp
                @forelse($sites as $site)
                @php
                    $startDate = \Carbon\Carbon::parse($site->contract_start);
                    $endDate = \Carbon\Carbon::parse($site->contract_end);
                    if ($endDate->lt($today)) {
                        $contractStatus = 'expired';
                    } elseif ($startDate->gt($today)) {
                        $contractStatus = 'upcoming';
                    } else {
                        $contractStatus = 'active';
                    }
                @endphp
                <tr class="contract-row contract-{{ $contractStatus }}" data-contract-status="{{ $contractStatus }}" data-site-row="1" data-site-id="{{ $site->id }}">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $site->customer->name ?? 'غير محدد' }}</td>
                    <td>{{ $site->site_name }}</td>
                    <td dir="ltr">{{ $site->contract_start }}</td>
                    <td dir="ltr">{{ $site->contract_end }}</td>

                    <td>
                        @if($contractStatus === 'expired')
                            <span class="contract-chip expired">منتهي</span>
                        @elseif($contractStatus === 'upcoming')
                            <span class="contract-chip upcoming">قادم</span>
                        @else
                            <span class="contract-chip active">ساري</span>
                        @endif
                    </td>
                    <td style="font-weight: bold; color: #1e293b;">{{ $site->total_v }}</td>
                    
                    <td>
                        @if($site->total_v > 0 && $site->completed_v == $site->total_v)
                            <span class="badge-green">{{ $site->completed_v }} / {{ $site->total_v }}</span>
                        @else
                            <span class="badge-yellow">{{ $site->completed_v }} / {{ $site->total_v }}</span>
                        @endif
                    </td>
                    
                    <td>
                        <button type="button" class="btn-view" id="btn-{{ $site->id }}" onclick="toggleDetails({{ $site->id }})">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <span>عرض</span>
                        </button>
                    </td>
                </tr>

                <tr id="details-row-{{ $site->id }}" class="contract-row details-row contract-{{ $contractStatus }}" data-contract-status="{{ $contractStatus }}" data-details-row="1" data-site-id="{{ $site->id }}" style="display: none; border-bottom: 2px solid #e2e8f0;">
                    <td colspan="9" style="padding: 25px;">
                        <h4 style="text-align: right; margin-bottom: 20px; color: #1e293b; font-size: 16px; font-weight: bold;">
                            جدول الزيارات - {{ $site->customer->name ?? 'غير محدد' }} ({{ $site->site_name }})
                        </h4>
                        
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px;">
                            @foreach(($site->display_visits ?? $site->visits)->sortBy('scheduled_date') as $visit)
                                @php
                                    $visitDateObj = \Carbon\Carbon::parse($visit->scheduled_date);
                                    $isPastDate = $visitDateObj->lt($today);
                                    $isOverdueVisit = $isPastDate && !$visit->is_completed;
                                    $latestAttachment = $visit->attachments->sortByDesc('id')->first();
                                @endphp
                                <div id="visit-card-{{ $visit->id }}" class="visit-card {{ $isOverdueVisit ? 'overdue' : '' }}">
                                    @if($isOverdueVisit)
                                        <div id="overdue-note-{{ $visit->id }}" class="overdue-badge">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                            تاريخ مضى
                                        </div>
                                    @else
                                        <div id="overdue-note-{{ $visit->id }}" class="overdue-badge" style="display:none;">تاريخ مضى</div>
                                    @endif
                                    <div class="visit-number-label" style="font-weight: 900; color: {{ $isOverdueVisit ? '#dc2626' : '#1e293b' }}; font-size: 15px; margin-bottom: 8px;">زيارة {{ $visit->visit_number }}</div>
                                    <div id="visit-date-{{ $visit->id }}" class="visit-date {{ $isOverdueVisit ? 'overdue' : '' }}" style="font-size: 14px; margin-bottom: 10px;" dir="ltr">{{ $visitDateObj->format('Y-m-d') }}</div>
                                    
                                    <form class="visit-toggle-form" data-visit-id="{{ $visit->id }}" action="{{ route('visits.toggle', $visit->id) }}" method="POST">
                                        @csrf
                                        @if($visit->is_completed)
                                            <button id="status-btn-{{ $visit->id }}" type="submit" class="status-btn completed">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                                                مكتملة
                                            </button>
                                        @else
                                            <button id="status-btn-{{ $visit->id }}" type="submit" class="status-btn upcoming">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                                تغير الحالة
                                            </button>
                                        @endif
                                    </form>

                                    <div id="doc-section-{{ $visit->id }}" style="{{ $visit->is_completed ? '' : 'display:none;' }}">
                                        <button id="doc-primary-btn-{{ $visit->id }}" type="button" class="doc-btn" style="{{ $latestAttachment ? 'display:none;' : '' }}" onclick="toggleDocUpload({{ $visit->id }})">توثيق الزيارة</button>

                                        <div id="doc-actions-{{ $visit->id }}" class="doc-actions" style="{{ $latestAttachment ? '' : 'display:none;' }}">
                                            <a id="doc-view-link-{{ $visit->id }}" href="{{ $latestAttachment ? route('visits.document.view', $latestAttachment->id) : '#' }}" target="_blank" class="doc-link-btn">عرض المرفق</a>
                                            <button type="button" class="doc-btn doc-replace-btn" onclick="toggleDocUpload({{ $visit->id }})">استبدال المرفق</button>
                                        </div>

                                        <div id="doc-upload-{{ $visit->id }}" class="doc-upload-box" style="display:none;">
                                            <form class="doc-upload-form" data-visit-id="{{ $visit->id }}" action="{{ route('visits.document', $visit->id) }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                <input class="doc-file-input" type="file" name="file" accept="application/pdf,image/*" required>
                                                <input type="text" name="notes" class="form-control form-control-sm mb-2" placeholder="ملاحظة اختيارية..." style="font-size:12px;">
                                                <button type="submit" class="doc-submit-btn">{{ $latestAttachment ? 'استبدال المرفق' : 'رفع التوثيق' }}</button>
                                            </form>
                                            <div class="doc-meta">الملفات المسموحة: PDF أو صورة | الحد الأقصى: 5MB</div>
                                            <div id="doc-count-{{ $visit->id }}" class="doc-meta" style="{{ $latestAttachment ? '' : 'display:none;' }}">يوجد مرفق مرفوع لهذه الزيارة</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="padding: 30px; color: #94a3b8; font-size: 16px;">لا توجد مواقع تحتوي على عقود صيانة وزيارات مسجلة حالياً.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="currentMonthVisitsModal" class="glass-modal">
        <div class="glass-modal-content">
            <div class="modal-header-custom">
                <h2>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    زيارات الشهر الجاري
                </h2>
                <button type="button" class="btn-close-modal" onclick="closeCurrentMonthVisits()">إغلاق ✕</button>
            </div>

            <div style="border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden;">
                <table class="month-table">
                    <thead>
                        <tr>
                            <th style="text-align: center; width: 5%;">#</th>
                            <th style="width: 40%;">العميل / الموقع</th>
                            <th style="text-align: center; width: 20%;">الزيارة</th>
                            <th style="text-align: center; width: 20%;">التاريخ</th>
                            <th style="text-align: center; width: 15%;">الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($currentMonthVisitsList ?? [] as $index => $visit)
                        @php
                            $monthVisitDate = \Carbon\Carbon::parse($visit->scheduled_date);
                            $isPastMonthVisit = $monthVisitDate->lt($today) && !$visit->is_completed;
                        @endphp
                        <tr>
                            <td style="text-align: center; font-weight: bold;">{{ $index + 1 }}</td>
                            <td>
                                <div style="font-weight: bold; color: #0f172a;">{{ $visit->site_name }}</div>
                                <div style="font-size: 12px; color: #64748b;">{{ $visit->customer_name }}</div>
                            </td>
                            <td style="text-align: center; font-weight: bold; color: #3b82f6;">
                                رقم ({{ $visit->visit_number }})
                            </td>
                            <td style="text-align: center; font-weight: bold; {{ $isPastMonthVisit ? 'color:#b91c1c;' : '' }}" dir="ltr">
                                {{ $monthVisitDate->format('Y-m-d') }}
                            </td>
                            <td style="text-align: center;">
                                @if($visit->is_completed)
                                    <span class="badge-green" style="font-size: 11px; padding: 4px 10px;">مكتملة</span>
                                @else
                                    <span class="badge-yellow" style="font-size: 11px; padding: 4px 10px;">{{ $isPastMonthVisit ? 'تاريخ مضى' : 'منتظرة' }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 40px; color: #94a3b8; font-weight: bold;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="opacity: 0.5; margin-bottom: 10px;"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg><br>
                                لا توجد زيارات مجدولة لهذا الشهر.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function showToast(message, type = 'success') {
            let wrap = document.getElementById('app-toast-wrap');
            if (!wrap) {
                wrap = document.createElement('div');
                wrap.id = 'app-toast-wrap';
                wrap.className = 'app-toast-wrap';
                document.body.appendChild(wrap);
            }

            const toast = document.createElement('div');
            toast.className = 'app-toast ' + (type || 'info');
            toast.textContent = message;
            wrap.appendChild(toast);

            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(-8px)';
                toast.style.transition = 'all .2s ease';
                setTimeout(() => toast.remove(), 220);
            }, 2600);
        }

        @if(session('success'))
            showToast("{{ session('success') }}", 'success');
        @endif
        @if(session('error'))
            showToast("{{ session('error') }}", 'error');
        @endif

        // دالة عرض وإخفاء تفاصيل الزيارات
        function toggleDetails(id) {
            const row = document.getElementById('details-row-' + id);
            const btn = document.getElementById('btn-' + id);
            
            if (row.style.display === 'none' || row.style.display === '') {
                // إظهار التفاصيل
                row.style.display = 'table-row';
                row.dataset.expanded = '1';
                btn.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                    <span>إخفاء</span>
                `;
            } else {
                // إخفاء التفاصيل
                row.style.display = 'none';
                row.dataset.expanded = '0';
                btn.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span>عرض</span>
                `;
            }
        }

        function filterContracts(status, btn) {
            document.querySelectorAll('.contract-filter-btn').forEach(b => b.classList.remove('active'));
            if (btn) btn.classList.add('active');

            const rows = document.querySelectorAll('tr[data-site-row="1"]');
            rows.forEach(row => {
                const rowStatus = row.getAttribute('data-contract-status');
                const siteId = row.getAttribute('data-site-id');
                const detailsRow = document.querySelector('tr[data-details-row="1"][data-site-id="' + siteId + '"]');
                const btnView = document.getElementById('btn-' + siteId);
                const isVisible = status === 'all' || rowStatus === status;

                row.style.display = isVisible ? '' : 'none';

                if (detailsRow) {
                    detailsRow.style.display = 'none';
                    detailsRow.dataset.expanded = '0';
                }

                if (btnView) {
                    btnView.innerHTML = `
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span>عرض</span>
                    `;
                }
            });
        }

        function toggleDocUpload(visitId) {
            const box = document.getElementById('doc-upload-' + visitId);
            if (!box) return;
            box.style.display = (box.style.display === 'none' || box.style.display === '') ? 'block' : 'none';
        }

        function statusButtonHtml(isCompleted) {
            if (isCompleted) {
                return `
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                    مكتملة
                `;
            }

            return `
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                تغير الحالة
            `;
        }

        document.querySelectorAll('.visit-toggle-form').forEach(form => {
            form.addEventListener('submit', async function (e) {
                e.preventDefault();

                const visitId = this.getAttribute('data-visit-id');
                const btn = document.getElementById('status-btn-' + visitId);
                if (!btn) return;

                btn.disabled = true;
                const originalHtml = btn.innerHTML;
                btn.innerHTML = '...جاري التحديث';

                try {
                    const response = await fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        body: new FormData(this)
                    });

                    const data = await response.json();
                    if (!response.ok) throw new Error(data.message || 'فشل تحديث الحالة');

                    const isCompleted = !!data.is_completed;
                    btn.classList.remove('completed', 'upcoming');
                    btn.classList.add(isCompleted ? 'completed' : 'upcoming');
                    btn.innerHTML = statusButtonHtml(isCompleted);

                    const docSection = document.getElementById('doc-section-' + visitId);
                    const docUpload = document.getElementById('doc-upload-' + visitId);
                    if (docSection) {
                        docSection.style.display = isCompleted ? '' : 'none';
                    }
                    if (!isCompleted && docUpload) {
                        docUpload.style.display = 'none';
                    }

                    const visitCard = document.getElementById('visit-card-' + visitId);
                    const visitDate = document.getElementById('visit-date-' + visitId);
                    const overdueNote = document.getElementById('overdue-note-' + visitId);
                    const visitNumLabel = visitCard ? visitCard.querySelector('.visit-number-label') : null;
                    const isOverdue = !!data.is_overdue;
                    if (visitCard) visitCard.classList.toggle('overdue', isOverdue);
                    if (visitDate) visitDate.classList.toggle('overdue', isOverdue);
                    if (overdueNote) overdueNote.style.display = isOverdue ? '' : 'none';
                    if (visitNumLabel) visitNumLabel.style.color = isOverdue ? '#dc2626' : '#1e293b';

                    showToast(data.message || 'تم تحديث الحالة', 'success');
                } catch (error) {
                    btn.innerHTML = originalHtml;
                    showToast(error.message || 'تعذر تحديث الحالة', 'error');
                } finally {
                    btn.disabled = false;
                }
            });
        });

        document.querySelectorAll('.doc-upload-form').forEach(form => {
            form.addEventListener('submit', async function (e) {
                e.preventDefault();

                const visitId = this.getAttribute('data-visit-id');
                const submitBtn = this.querySelector('.doc-submit-btn');
                if (!submitBtn) return;

                submitBtn.disabled = true;
                const oldText = submitBtn.textContent;
                submitBtn.textContent = '...جاري الرفع';
                let uploadDone = false;

                try {
                    const response = await fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        body: new FormData(this)
                    });

                    const data = await response.json();
                    if (!response.ok) {
                        const firstError = data.errors ? Object.values(data.errors)[0][0] : null;
                        throw new Error(firstError || data.message || 'فشل رفع التوثيق');
                    }

                    this.reset();

                    const primaryBtn = document.getElementById('doc-primary-btn-' + visitId);
                    const actionsWrap = document.getElementById('doc-actions-' + visitId);
                    const viewLink = document.getElementById('doc-view-link-' + visitId);
                    const uploadBox = document.getElementById('doc-upload-' + visitId);

                    if (primaryBtn) primaryBtn.style.display = 'none';
                    if (actionsWrap) actionsWrap.style.display = 'flex';
                    if (viewLink && (data.attachment_view_url || data.attachment_url)) {
                        viewLink.setAttribute('href', data.attachment_view_url || data.attachment_url);
                    }

                    const countEl = document.getElementById('doc-count-' + visitId);
                    if (countEl && typeof data.attachments_count !== 'undefined') {
                        countEl.style.display = '';
                        countEl.textContent = 'يوجد مرفق مرفوع لهذه الزيارة';
                    }

                    if (uploadBox) {
                        uploadBox.style.display = 'none';
                    }

                    submitBtn.textContent = 'استبدال المرفق';
                    uploadDone = true;
                    showToast(data.message || 'تم رفع التوثيق بنجاح', 'success');
                } catch (error) {
                    showToast(error.message || 'تعذر رفع التوثيق', 'error');
                } finally {
                    submitBtn.disabled = false;
                    if (!uploadDone) {
                        submitBtn.textContent = oldText;
                    }
                }
            });
        });

        // 🔴 دوال فتح وإغلاق نافذة زيارات الشهر 🔴
        function openCurrentMonthVisits() {
            document.getElementById('currentMonthVisitsModal').style.display = 'flex';
        }
        function closeCurrentMonthVisits() {
            document.getElementById('currentMonthVisitsModal').style.display = 'none';
        }
        
        // إغلاق النافذة عند الضغط خارجها
        window.onclick = function(event) {
            let modal = document.getElementById('currentMonthVisitsModal');
            if (event.target == modal) { closeCurrentMonthVisits(); }
        }
    </script>
@endsection