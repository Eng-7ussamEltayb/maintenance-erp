@extends('layouts.app')

@section('content')
    <style>
        @import url('{{ asset("libs/fonts/cairo/cairo.css") }}');
        
        .lucide-container, .lucide-container * { font-family: 'Cairo', sans-serif !important; }

        /* الحاوية التي تمنع قفزة السايد بار وتوحد العرض مع باقي الصفحات */
        .lucide-container {
            width: 100%; 
            margin: 0 auto;
            padding-top: 20px;
        }

        .fw-600 { font-weight: 600 !important; }
        .fw-700 { font-weight: 700 !important; }
        .fw-800 { font-weight: 800 !important; }
        .fw-900 { font-weight: 900 !important; }

        /* تنسيق البطاقات */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }
        .stat-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 25px 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.08); }
        .stat-card.active-filter { background: #f8fafc; border-bottom: 4px solid currentColor; }

        /* ألوان البطاقات */
        .stat-card.all { border-right: 6px solid #64748b; color: #64748b; }
        .stat-card.new { border-right: 6px solid #10b981; color: #10b981; }
        .stat-card.active { border-right: 6px solid #38bdf8; color: #38bdf8; }
        .stat-card.warning { border-right: 6px solid #eab308; color: #eab308; }
        .stat-card.danger { border-right: 6px solid #ef4444; color: #ef4444; }

        .stat-card .info h2 { font-size: 32px; color: #1e293b; margin: 0; }
        .stat-card .icon { color: #cbd5e1; }
        .stat-card .icon svg { width: 45px; height: 45px; }

        /* تنسيق الجدول */
        .table-container {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .contracts-table { width: 100%; border-collapse: collapse; text-align: right; }
        .contracts-table thead { background-color: #f1f5f9; }
        .contracts-table th { padding: 18px 15px; font-size: 15px; color: #1e293b; font-weight: 800; }
        .contracts-table td { padding: 16px 15px; border-bottom: 1px solid #f1f5f9; color: #475569; font-size: 15px; }
        
        .badge { padding: 6px 15px; border-radius: 25px; font-size: 13px; font-weight: bold; display: inline-block; }

        .btn-view-contract {
            border: 1px solid #bae6fd;
            background: #f0f9ff;
            color: #0284c7;
            width: 34px;
            height: 34px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-view-contract:hover { background: #e0f2fe; transform: translateY(-1px); }

        .contract-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(2px);
            z-index: 999999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 12px;
        }
        .contract-modal-overlay.active { display: flex; }
        .contract-modal {
            width: min(96vw, 900px);
            max-height: 88vh;
            overflow: auto;
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 25px 50px rgba(15, 23, 42, 0.3);
        }
        .contract-modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
        }
        .contract-summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            padding: 14px 16px;
            border-bottom: 1px solid #eef2f7;
        }
        .summary-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px;
        }
        .summary-label { color: #64748b; font-size: 12px; }
        .summary-value { color: #0f172a; font-size: 14px; margin-top: 4px; }
        .visits-wrap { padding: 12px 16px 16px; }
        .visits-title { color: #0f172a; margin-bottom: 8px; font-size: 15px; }
        .visits-table { width: 100%; border-collapse: collapse; }
        .visits-table th, .visits-table td {
            border-bottom: 1px solid #e2e8f0;
            padding: 10px;
            font-size: 13px;
            text-align: right;
            color: #334155;
        }
        .visits-table th { background: #f8fafc; color: #0f172a; }

        @media (max-width: 900px) {
            .contract-summary { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 560px) {
            .contract-summary { grid-template-columns: 1fr; }
        }

        @media (max-width: 1280px) {
            .stats-grid { grid-template-columns: repeat(3, 1fr); }
        }

        @media (max-width: 768px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 480px) {
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>

    <div class="lucide-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 35px;">
            <div>
                <h1 style="font-size: 32px; color: #1e293b; margin-bottom: 8px; font-weight: 900;">إدارة العقود</h1>
                <p class="fw-600" style="font-size: 16px; color: #64748b;">نظرة عامة على جميع العقود المسجلة وحالاتها.</p>
            </div>
            <a href="{{ route('sites.create') }}" style="background: #e62b2b; color: white; padding: 12px 30px; border-radius: 8px; text-decoration: none; font-size: 17px; font-weight: 800; transition: 0.3s; box-shadow: 0 4px 15px rgba(230, 43, 43, 0.3); display: flex; align-items: center; gap: 8px;">
                <span>إضافة عقد جديد</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            </a>
        </div>

        <div class="stats-grid">
            <div class="stat-card all" onclick="filterTable('ALL', this)">
                <div class="info"><h4>الكل</h4><h2 class="fw-900">{{ $contracts->count() }}</h2></div>
                <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="8" y1="9" x2="16" y2="9"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/></svg></div>
            </div>
            <div class="stat-card new" onclick="filterTable('عقد جديد', this)">
                <div class="info"><h4>عقد جديد</h4><h2 class="fw-900">{{ $counts['new'] }}</h2></div>
                <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/></svg></div>
            </div>
            <div class="stat-card active" onclick="filterTable('ساري', this)">
                <div class="info"><h4>ساري</h4><h2 class="fw-900">{{ $counts['active'] }}</h2></div>
                <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><polyline points="9 15 11 17 15 12"/></svg></div>
            </div>
            <div class="stat-card warning" onclick="filterTable('على وشك الانتهاء', this)">
                <div class="info"><h4>على وشك الانتهاء</h4><h2 class="fw-900">{{ $counts['expiring'] }}</h2></div>
                <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="12" x2="12" y2="16"/><line x1="12" y1="20" x2="12.01" y2="20"/></svg></div>
            </div>
            <div class="stat-card danger" onclick="filterTable('منتهي', this)">
                <div class="info"><h4>منتهي</h4><h2 class="fw-900">{{ $counts['expired'] }}</h2></div>
                <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="9" y1="15" x2="15" y2="21"/><line x1="15" y1="15" x2="9" y2="21"/></svg></div>
            </div>
        </div>

        <div class="table-container">
            <table class="contracts-table" id="contractsTable">
                <thead>
                    <tr>
                        <th style="width: 5%; text-align: center;">#</th>
                        <th>اسم العقد</th>
                        <th>العميل</th>
                        <th>الموقع</th>
                        <th>تاريخ البدء</th>
                        <th>تاريخ الانتهاء</th>
                        <th style="text-align: center;">الحالة</th>
                        <th style="text-align: center;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contracts as $contract)
                    <tr data-status="{{ trim($contract->status_label) }}">
                        <td style="text-align: center;">{{ $loop->iteration }}</td>
                        <td class="fw-700" style="color: #1e293b;">عقد صيانة دورية</td>
                        <td class="fw-700">{{ $contract->customer->name ?? 'غير محدد' }}</td>
                        <td>{{ $contract->site_name }}</td>
                        <td dir="ltr">{{ $contract->contract_start }}</td>
                        <td dir="ltr">{{ $contract->contract_end }}</td>
                        <td style="text-align: center;">
                            <span class="badge" style="background-color: {{ $contract->status_color }}; color: {{ $contract->text_color }}; border: 1px solid {{ $contract->border_color }};">
                                {{ $contract->status_label }}
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <button type="button" class="btn-view-contract" title="عرض العقد"
                                onclick="openContractDetails(this)"
                                data-customer="{{ $contract->customer->name ?? 'غير محدد' }}"
                                data-site="{{ $contract->site_name }}"
                                data-start="{{ $contract->contract_start }}"
                                data-end="{{ $contract->contract_end }}"
                                data-status="{{ $contract->status_label }}"
                                data-routine="{{ $contract->routine_visits ?? 0 }}"
                                data-emergency="{{ $contract->emergency_visits ?? 0 }}"
                                data-visits='@json($contract->visits_preview)'>
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" style="text-align: center; padding: 30px; color: #94a3b8;">لا توجد عقود مسجلة حالياً.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="contract-modal-overlay" id="contractModalOverlay">
        <div class="contract-modal" role="dialog" aria-modal="true" aria-label="تفاصيل العقد">
            <div class="contract-modal-head">
                <h3 class="fw-900" style="margin:0; color:#0f172a; font-size:18px;">تفاصيل العقد والزيارات</h3>
                <button type="button" class="btn-close shadow-none" onclick="closeContractDetails()"></button>
            </div>

            <div class="contract-summary">
                <div class="summary-item"><div class="summary-label">اسم العقد</div><div class="summary-value fw-800">عقد صيانة دورية</div></div>
                <div class="summary-item"><div class="summary-label">العميل</div><div class="summary-value fw-800" id="modalCustomer">-</div></div>
                <div class="summary-item"><div class="summary-label">الموقع</div><div class="summary-value fw-800" id="modalSite">-</div></div>
                <div class="summary-item"><div class="summary-label">تاريخ البدء</div><div class="summary-value fw-800" id="modalStart">-</div></div>
                <div class="summary-item"><div class="summary-label">تاريخ الانتهاء</div><div class="summary-value fw-800" id="modalEnd">-</div></div>
                <div class="summary-item"><div class="summary-label">الحالة</div><div class="summary-value fw-800" id="modalStatus">-</div></div>
                <div class="summary-item"><div class="summary-label">الزيارات الدورية (الحد)</div><div class="summary-value fw-800" id="modalRoutine">0</div></div>
                <div class="summary-item"><div class="summary-label">زيارات الطوارئ (الحد)</div><div class="summary-value fw-800" id="modalEmergency">0</div></div>
                <div class="summary-item"><div class="summary-label">إجمالي الزيارات المسجلة</div><div class="summary-value fw-800" id="modalVisitsCount">0</div></div>
            </div>

            <div class="visits-wrap">
                <h4 class="visits-title fw-800">قائمة الزيارات المرتبطة بالعقد</h4>
                <div class="table-responsive">
                    <table class="visits-table">
                        <thead>
                            <tr>
                                <th style="width: 80px;">#</th>
                                <th>تاريخ الزيارة</th>
                                <th>الحالة</th>
                            </tr>
                        </thead>
                        <tbody id="contractVisitsBody">
                            <tr><td colspan="3" style="text-align:center; color:#64748b;">لا توجد زيارات</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentFilter = null;
        function filterTable(status, cardElement) {
            const rows = document.querySelectorAll('#contractsTable tbody tr');
            const allCards = document.querySelectorAll('.stat-card');
            const targetStatus = status.trim();

            if (targetStatus === 'ALL') {
                rows.forEach(row => row.style.display = '');
                allCards.forEach(card => card.classList.remove('active-filter'));
                cardElement.classList.add('active-filter');
                currentFilter = 'ALL';
                return;
            }

            if (currentFilter === targetStatus) {
                rows.forEach(row => row.style.display = '');
                cardElement.classList.remove('active-filter');
                currentFilter = null;
                return;
            }

            allCards.forEach(card => card.classList.remove('active-filter'));
            cardElement.classList.add('active-filter');
            currentFilter = targetStatus;

            rows.forEach(row => {
                const rowStatus = row.getAttribute('data-status');
                row.style.display = (rowStatus === targetStatus) ? '' : 'none';
            });
        }

        function openContractDetails(button) {
            const overlay = document.getElementById('contractModalOverlay');
            const visitsBody = document.getElementById('contractVisitsBody');

            document.getElementById('modalCustomer').textContent = button.dataset.customer || '-';
            document.getElementById('modalSite').textContent = button.dataset.site || '-';
            document.getElementById('modalStart').textContent = button.dataset.start || '-';
            document.getElementById('modalEnd').textContent = button.dataset.end || '-';
            document.getElementById('modalStatus').textContent = button.dataset.status || '-';
            document.getElementById('modalRoutine').textContent = button.dataset.routine || '0';
            document.getElementById('modalEmergency').textContent = button.dataset.emergency || '0';

            let visits = [];
            try {
                visits = JSON.parse(button.dataset.visits || '[]');
            } catch (error) {
                visits = [];
            }

            document.getElementById('modalVisitsCount').textContent = visits.length;

            if (!visits.length) {
                visitsBody.innerHTML = '<tr><td colspan="3" style="text-align:center; color:#64748b;">لا توجد زيارات مرتبطة بهذا العقد.</td></tr>';
            } else {
                visitsBody.innerHTML = visits.map((visit, index) => {
                    const statusText = visit.is_completed
                        ? 'مكتملة'
                        : (visit.status === 'completed' ? 'مكتملة' : (visit.status === 'pending' ? 'مجدولة' : (visit.status || 'مجدولة')));

                    return `<tr>
                        <td>${visit.visit_number ?? (index + 1)}</td>
                        <td dir="ltr">${visit.scheduled_date ?? '-'}</td>
                        <td>${statusText}</td>
                    </tr>`;
                }).join('');
            }

            overlay.classList.add('active');
        }

        function closeContractDetails() {
            document.getElementById('contractModalOverlay').classList.remove('active');
        }

        document.getElementById('contractModalOverlay')?.addEventListener('click', function (event) {
            if (event.target.id === 'contractModalOverlay') {
                closeContractDetails();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeContractDetails();
            }
        });
    </script>
@endsection