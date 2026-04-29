@extends('layouts.app')

@section('content')
<style>
    @import url('{{ asset("libs/fonts/cairo/cairo.css") }}');
    .lucide-container, .lucide-container * { font-family: 'Cairo', sans-serif !important; }
    .lucide-container { width: 100%; margin: 0 auto; padding-top: 20px; }

    .fw-600 { font-weight: 600 !important; } .fw-700 { font-weight: 700 !important; }
    .fw-800 { font-weight: 800 !important; } .fw-900 { font-weight: 900 !important; }

    .pg-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; }
    
    .btn-add-new { background: #3b82f6; color: white; padding: 12px 25px; border-radius: 8px; font-size: 18px !important; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; border: none; transition: 0.2s; cursor: pointer; box-shadow: 0 4px 6px rgba(59, 130, 246, 0.2); }
    .btn-add-new:hover { background: #2563eb; transform: translateY(-2px); color: white; }

    .stats-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 20px; margin-bottom: 30px; }
    .stat-card { background: white; border-radius: 12px; padding: 25px 20px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; border-right: 5px solid #3b82f6; }
    .stat-card .info h4 { font-size: 15px; color: #64748b; margin-bottom: 5px; font-weight: 800; }
    .stat-card .info h2 { font-size: 28px; color: #1e293b; margin: 0; }
    .stat-card .icon svg { width: 35px; height: 35px; color: #cbd5e1; }

    .storage-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
        border-radius: 18px;
        padding: 22px;
        color: #fff;
        margin-bottom: 24px;
        box-shadow: 0 16px 30px rgba(15, 23, 42, 0.18);
    }
    .storage-hero-top { display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap; margin-bottom:14px; }
    .storage-hero-title { font-size: 22px; margin:0 0 6px; }
    .storage-hero-sub { color: rgba(255,255,255,.8); margin:0; font-size:14px; }
    .storage-cap-pill {
        display:inline-flex; align-items:center; gap:8px; padding:10px 14px; border-radius:999px;
        background: rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.18); font-weight:900; font-size:13px;
    }
    .storage-progress-wrap { width:100%; height:16px; background: rgba(255,255,255,.16); border-radius:999px; overflow:hidden; border:1px solid rgba(255,255,255,.12); }
    .storage-progress-bar {
        height:100%; border-radius:999px; transition: width .3s ease;
        background: linear-gradient(90deg, #22c55e 0%, #eab308 55%, #ef4444 100%);
    }
    .storage-stats { display:grid; grid-template-columns: repeat(3, 1fr); gap:12px; margin-top:14px; }
    .storage-mini-card {
        background: rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.12); border-radius:14px; padding:14px;
    }
    .storage-mini-card .label { color: rgba(255,255,255,.72); font-size:12px; font-weight:700; margin-bottom:5px; }
    .storage-mini-card .value { color:#fff; font-size:20px; font-weight:900; }
    .storage-full-alert {
        margin-top: 14px; background: rgba(239, 68, 68, .16); border:1px solid rgba(254, 202, 202, .45);
        color:#fff; padding:12px 14px; border-radius:14px; font-size:13px; font-weight:800;
    }

    .table-card { background: white; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); overflow: hidden; }
    .lucide-table { width: 100%; border-collapse: collapse; text-align: center; }
    .lucide-table th { background: #f8fafc; padding: 18px 25px; font-size: 16px !important; color: #64748b; border-bottom: 1px solid #e2e8f0; }
    .lucide-table td { padding: 16px 25px; border-bottom: 1px solid #e2e8f0; font-size: 16px !important; color: #0f172a; vertical-align: middle; }
    .lucide-table tr:hover td { background-color: #f8fafc; }

    .entity-main { font-size: 15px !important; color: #0f172a; }
    .entity-sub { font-size: 12px !important; color: #64748b; margin-top: 4px; }
    .type-chip { display:inline-flex; align-items:center; gap:6px; border-radius:999px; padding:5px 12px; font-size:12px !important; font-weight:900; border:1px solid transparent; }
    .chip-customer { background:#eff6ff; color:#1d4ed8; border-color:#bfdbfe; }
    .chip-site { background:#fef9c3; color:#a16207; border-color:#fde047; }
    .chip-visit { background:#dcfce7; color:#166534; border-color:#86efac; }
    .chip-task { background:#ede9fe; color:#6d28d9; border-color:#c4b5fd; }
    .action-btn { border: none; border-radius: 10px; padding: 8px 12px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: .2s; }
    .action-btn.view { color:#3b82f6; background:#eff6ff; }
    .action-btn.view:hover { background:#dbeafe; }
    .action-btn.delete { color:#ef4444; background:#fee2e2; }
    .action-btn.delete:hover { background:#fecaca; }
    .actions-wrapper { display: flex; align-items: center; justify-content: center; min-height: 36px; }
    .actions-default, .actions-confirm { display: flex; align-items: center; gap: 8px; transition: all .25s ease; }
    .actions-confirm {
        display: none;
        padding: 4px;
        border: 1.5px solid #fca5a5;
        background: #fff1f2;
        border-radius: 999px;
    }
    .btn-act {
        width: 34px;
        height: 30px;
        border: 0;
        border-radius: 999px;
        background: transparent;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: .2s;
    }
    .btn-act.confirm-yes { color: #16a34a; }
    .btn-act.confirm-yes:hover { background: #dcfce7; }
    .btn-act.confirm-no { color: #64748b; }
    .btn-act.confirm-no:hover { background: #ffffff; }

    .nisho-overlay {
        position: fixed; inset: 0; z-index: 3000;
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(4px);
        display: none; align-items: center; justify-content: center;
    }
    .nisho-overlay.active { display: flex; }
    .nisho-box {
        width: min(420px, 92vw);
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 18px 40px rgba(2, 6, 23, .25);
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


    .file-badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; border-radius: 6px; font-size: 13px; font-weight: 800; }
    .pdf-badge { background: #fee2e2; color: #ef4444; }
    .img-badge { background: #eff6ff; color: #3b82f6; }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 15px; }
        h1 { font-size: 24px !important; }
    }

    @media (max-width: 768px) {
        .pg-header { flex-direction: column; gap: 15px; }
        .pg-header > div { width: 100%; }
        .pg-header > div > h1 { font-size: 18px !important; }
        .pg-header > div > p { font-size: 13px !important; }
        .pg-header > div { display: flex; flex-direction: column; width: 100%; gap: 10px; }
        .btn-add-new { width: 100%; justify-content: center; font-size: 15px !important; padding: 10px 20px !important; }
        .stats-grid { grid-template-columns: 1fr; gap: 12px; }
        .stat-card { padding: 15px; }
        .stat-card .info h4 { font-size: 12px; }
        .stat-card .info h2 { font-size: 22px; }
        .stat-card .icon svg { width: 28px; height: 28px; }
        .lucide-table th { padding: 10px 12px; font-size: 12px !important; }
        .lucide-table td { padding: 10px 12px; font-size: 12px !important; }
        .file-badge { font-size: 11px; padding: 3px 8px; }
    }

    @media (max-width: 480px) {
        .pg-header { gap: 10px; }
        h1 { font-size: 16px !important; }
        p { font-size: 12px !important; }
        .stats-grid { gap: 10px; margin-bottom: 20px; }
        .stat-card { padding: 12px; }
        .stat-card .info h4 { font-size: 11px; }
        .stat-card .info h2 { font-size: 18px; }
        .stat-card .icon svg { width: 22px; height: 22px; }
        .btn-add-new { font-size: 13px !important; padding: 8px 15px !important; }
        .lucide-table th { padding: 8px 6px; font-size: 10px !important; }
        .lucide-table td { padding: 8px 6px; font-size: 9px !important; }
        .file-badge { font-size: 9px; padding: 2px 6px; }
    }

</style>

<div class="pg-header">
    <div>
        <h1 class="fw-900" style="font-size: 32px; color: #1e293b; margin-bottom: 8px;">الأرشيف والمرفقات</h1>
        <p class="fw-600" style="font-size: 16px; color: #64748b;">إدارة الملفات المرفقة (عقود، تقارير، صور زيارات).</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('attachments.visits') }}" class="btn-add-new fw-800" style="background: #10b981; box-shadow: 0 4px 6px rgba(16, 185, 129, 0.2);">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            مرفق الزيارات
        </a>
    </div>
</div>

    <div class="storage-hero">
        <div class="storage-hero-top">
            <div>
                <h2 class="storage-hero-title fw-900">سعة التخزين العامة للمرفقات</h2>
                <p class="storage-hero-sub fw-600">متابعة مباشرة للمساحة المحجوزة والمتبقية من أصل {{ $quotaStats['total_human'] ?? '50 GB' }}.</p>
            </div>
            <div class="storage-cap-pill">
                <span>نسبة الاستخدام</span>
                <strong>{{ $quotaStats['usage_percentage'] ?? 0 }}%</strong>
            </div>
        </div>

        <div class="storage-progress-wrap">
            <div class="storage-progress-bar" style="width: {{ $quotaStats['usage_percentage'] ?? 0 }}%;"></div>
        </div>

        <div class="storage-stats">
            <div class="storage-mini-card">
                <div class="label">المحجوز</div>
                <div class="value">{{ $quotaStats['used_human'] ?? '0 B' }}</div>
            </div>
            <div class="storage-mini-card">
                <div class="label">المتبقي</div>
                <div class="value">{{ $quotaStats['remaining_human'] ?? '50 GB' }}</div>
            </div>
            <div class="storage-mini-card">
                <div class="label">السعة الكلية</div>
                <div class="value">{{ $quotaStats['total_human'] ?? '50 GB' }}</div>
            </div>
        </div>

        @if(($quotaStats['is_full'] ?? false) === true)
            <div class="storage-full-alert">تم الوصول إلى السعة القصوى. لن يمكن رفع أي مرفق جديد حتى زيادة السعة أو حذف بعض الملفات.</div>
        @endif
    </div>

    <div class="stats-grid">
        <div class="stat-card" style="border-color: #64748b;">
            <div class="info"><h4>إجمالي المرفقات</h4><h2 class="fw-900">{{ $counts['total'] ?? 0 }}</h2></div>
            <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
        </div>
        <div class="stat-card" style="border-color: #3b82f6;">
            <div class="info"><h4>مرفقات العملاء</h4><h2 class="fw-900">{{ $counts['customer'] ?? 0 }}</h2></div>
            <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div>
        </div>
        <div class="stat-card" style="border-color: #eab308;">
            <div class="info"><h4>مرفقات المواقع</h4><h2 class="fw-900">{{ $counts['site'] ?? 0 }}</h2></div>
            <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
        </div>
        <div class="stat-card" style="border-color: #10b981;">
            <div class="info"><h4>مرفقات الزيارات</h4><h2 class="fw-900">{{ $counts['visit'] ?? 0 }}</h2></div>
            <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div>
        </div>
        <div class="stat-card" style="border-color: #7c3aed;">
            <div class="info"><h4>مرفقات المهام</h4><h2 class="fw-900">{{ $counts['task'] ?? 0 }}</h2></div>
            <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11h6"/><path d="M9 15h6"/><path d="M10 3h4"/><path d="M12 3v2"/><rect x="5" y="5" width="14" height="16" rx="2"/></svg></div>
        </div>
    </div>

    <div class="table-card">
        <table class="lucide-table">
            <thead>
                <tr>
                    <th style="width: 8%;">#</th>
                    <th style="text-align: right; width: 24%;">وصف المرفق</th>
                    <th style="text-align: right; width: 24%;">مرتبط بـ</th>
                    <th style="width: 14%;">نوع الارتباط</th>
                    <th style="width: 10%;">الصيغة</th>
                    <th style="width: 12%;">تاريخ الرفع</th>
                    <th style="width: 8%; text-align: center;">إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attachments as $attachment)
                <tr>
                    <td class="fw-800">{{ $loop->iteration }}</td>
                    <td style="text-align: right;" class="fw-800">
                        <div class="entity-main">{{ $attachment->display_notes ?? (trim((string) $attachment->notes) !== '' ? $attachment->notes : 'لا يوجد وصف') }}</div>
                    </td>

                    <td style="text-align:right;">
                        <div class="entity-main fw-800">{{ $attachment->entity_name ?? 'غير معروف' }}</div>
                        <div class="entity-sub">{{ $attachment->entity_sub ?? '-' }}</div>
                        @if(!empty($attachment->entity_context))
                            <div class="entity-sub">{{ $attachment->entity_context }}</div>
                        @endif
                    </td>
                    
                    <td class="fw-700">
                        @if($attachment->attachment_type == 'customer')
                            <span class="type-chip chip-customer">عميل</span>
                        @elseif($attachment->attachment_type == 'site')
                            <span class="type-chip chip-site">موقع</span>
                        @elseif($attachment->attachment_type == 'visit')
                            <span class="type-chip chip-visit">زيارة ميدانية</span>
                        @elseif($attachment->attachment_type == 'task')
                            <span class="type-chip chip-task">مهمة</span>
                        @else
                            <span class="type-chip" style="background:#f1f5f9;color:#64748b;border-color:#cbd5e1;">غير معروف</span>
                        @endif
                    </td>

                    <td>
                        @if(Str::endsWith($attachment->file_path, '.pdf'))
                            <span class="file-badge pdf-badge">PDF</span>
                        @else
                            <span class="file-badge img-badge">صورة</span>
                        @endif
                    </td>

                    <td dir="ltr" class="fw-600" style="color: #64748b;">{{ $attachment->created_at->format('Y-m-d') }}</td>
                    
                    <td style="border-bottom: none;">
                        <div class="actions-wrapper">
                            <div class="actions-default" id="actions-default-{{ $attachment->id }}">
                                <a href="{{ route('attachments.show', $attachment->id) }}" target="_blank" class="action-btn view" title="عرض الملف في صفحة جديدة">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                </a>

                                <button type="button" class="action-btn delete" title="حذف" onclick="toggleConfirm({{ $attachment->id }}, true)">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                </button>
                            </div>

                            <div class="actions-confirm" id="actions-confirm-{{ $attachment->id }}">
                                <form action="{{ route('attachments.destroy', $attachment->id) }}" method="POST" class="m-0 nisho-delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-act confirm-yes" title="تأكيد الحذف">
                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                                    </button>
                                </form>
                                <button type="button" class="btn-act confirm-no" title="إلغاء" onclick="toggleConfirm({{ $attachment->id }}, false)">
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                </button>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="padding: 40px; color:#64748b; font-size:16px;">لا توجد أي مرفقات في النظام بعد.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="nisho-overlay" id="nishoOverlay">
    <div class="nisho-box">
        <h4 class="nisho-title fw-800" id="nishoTitle">جاري تنفيذ العملية...</h4>
        <p class="nisho-sub fw-600" id="nishoSub">يرجى الانتظار</p>
        <div class="nisho-track"><div class="nisho-bar" id="nishoBar"></div></div>
        <div class="nisho-note fw-700" id="nishoNote">NISHO • secure action</div>
    </div>
</div>

<script src="{{ asset('libs/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script>
    let nishoInProgress = false;

    function toggleConfirm(id, show) {
        const defaultActions = document.getElementById('actions-default-' + id);
        const confirmActions = document.getElementById('actions-confirm-' + id);
        if (!defaultActions || !confirmActions) return;

        if (show) {
            document.querySelectorAll('.actions-default').forEach(el => el.style.display = 'flex');
            document.querySelectorAll('.actions-confirm').forEach(el => el.style.display = 'none');
            defaultActions.style.display = 'none';
            confirmActions.style.display = 'flex';
        } else {
            defaultActions.style.display = 'flex';
            confirmActions.style.display = 'none';
        }
    }

    function runNishoAndSubmit(form, title = 'جاري حذف المرفق...', sub = 'يتم حذف الملف من النظام') {
        const overlay = document.getElementById('nishoOverlay');
        const bar = document.getElementById('nishoBar');
        const t = document.getElementById('nishoTitle');
        const s = document.getElementById('nishoSub');

        if (!overlay || !bar || !t || !s) {
            form.submit();
            return;
        }

        t.textContent = title;
        s.textContent = sub;
        bar.style.width = '0%';
        overlay.classList.add('active');

        let p = 0;
        const timer = setInterval(() => {
            p += 10;
            bar.style.width = Math.min(p, 96) + '%';
        }, 60);

        setTimeout(() => {
            clearInterval(timer);
            bar.style.width = '100%';
            form.submit();
        }, 620);
    }

    document.addEventListener('DOMContentLoaded', () => {
        const deleteForms = document.querySelectorAll('.nisho-delete-form');

        deleteForms.forEach((form) => {
            form.addEventListener('submit', function (event) {
                if (form.dataset.nishoDone === '1') return;
                event.preventDefault();

                if (nishoInProgress) return;
                nishoInProgress = true;
                form.dataset.nishoDone = '1';
                runNishoAndSubmit(form, 'جاري حذف المرفق...', 'يتم حذف الملف من النظام');
            });
        });
    });

    @if(session('success'))
        Swal.fire({ toast: true, position: "top-end", showConfirmButton: false, timer: 2800, icon: "success", title: "{{ session('success') }}" });
    @endif
    @if(session('error'))
        Swal.fire({ toast: true, position: "top-end", showConfirmButton: false, timer: 3200, icon: "error", title: "{{ session('error') }}" });
    @endif
</script>

@endsection
