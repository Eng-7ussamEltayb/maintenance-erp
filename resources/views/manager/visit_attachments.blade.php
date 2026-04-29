@extends('layouts.app')

@section('content')
<style>

    @import url('{{ asset("libs/fonts/cairo/cairo.css") }}');
    .lucide-container, .lucide-container * { font-family: 'Cairo', sans-serif !important; }
    .lucide-container { width: 100%; margin: 0 auto; padding-top: 20px; }
    .fw-600 { font-weight: 600 !important; } .fw-700 { font-weight: 700 !important; } .fw-800 { font-weight: 800 !important; } .fw-900 { font-weight: 900 !important; }

    .pg-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; }
    .table-card { background: white; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); overflow: hidden; margin-bottom: 30px; }

    .btn-cancel-top {
        background: white; border: 2px solid #e2e8f0; color: #1e293b; padding: 10px 20px; border-radius: 10px;
        text-decoration: none; font-weight: 800; display: inline-flex; align-items: center; gap: 8px; transition: 0.25s;
    }
    .btn-cancel-top:hover { background:#f8fafc; border-color:#cbd5e1; color:#0f172a; }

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
    .storage-mini-card { background: rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.12); border-radius:14px; padding:14px; }
    .storage-mini-card .label { color: rgba(255,255,255,.72); font-size:12px; font-weight:700; margin-bottom:5px; }
    .storage-mini-card .value { color:#fff; font-size:20px; font-weight:900; }
    .storage-full-alert {
        margin-top: 14px; background: rgba(239, 68, 68, .16); border:1px solid rgba(254, 202, 202, .45);
        color:#fff; padding:12px 14px; border-radius:14px; font-size:13px; font-weight:800;
    }
    
    .lucide-table { width: 100%; border-collapse: collapse; text-align: center; }
    .lucide-table th { background: #f8fafc; padding: 18px 25px; color: #64748b; border-bottom: 1px solid #e2e8f0; font-size: 16px; }
    .lucide-table td { padding: 16px 25px; border-bottom: 1px solid #e2e8f0; vertical-align: middle; color: #1e293b; font-size: 15px; }
    .lucide-table tr:hover td { background-color: #f8fafc; }

    .status-badge { display: inline-flex; align-items: center; gap: 5px; padding: 6px 15px; border-radius: 20px; font-size: 13px; font-weight: 800; }
    .has-file { background: #d1fae5; color: #10b981; border: 1px solid #6ee7b7; }
    .no-file { background: #fee2e2; color: #ef4444; border: 1px solid #fca5a5; }

    .btn-action { padding: 8px 15px; border-radius: 6px; font-weight: 800; display: inline-flex; align-items: center; justify-content: center; gap: 6px; transition: 0.3s; border: none; cursor: pointer; font-size: 14px; text-decoration: none; min-width: 120px; }
    .btn-add { background: #eff6ff; color: #3b82f6; border: 1px solid #bfdbfe; }
    .btn-add:hover { background: #3b82f6; color: white; }
    .btn-del { background: #fee2e2; color: #ef4444; border: 1px solid #fca5a5; }
    .btn-del:hover { background: #ef4444; color: white; }
    .btn-view { background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0; margin-right: 5px; min-width: auto; }
    .btn-view:hover { background: #e2e8f0; color: #0f172a; }
    .actions-wrapper { display: flex; align-items: center; justify-content: center; min-height: 40px; }
    .actions-default, .actions-confirm { display: flex; align-items: center; gap: 8px; transition: all .25s ease; }
    .actions-confirm {
        display: none;
        padding: 4px;
        border: 1.5px solid #fca5a5;
        background: #fff1f2;
        border-radius: 999px;
    }
    .btn-act {
        width: 34px; height: 30px; border: 0; border-radius: 999px; background: transparent;
        display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: .2s;
    }
    .btn-act.confirm-yes { color: #16a34a; }
    .btn-act.confirm-yes:hover { background: #dcfce7; }
    .btn-act.confirm-no { color: #64748b; }
    .btn-act.confirm-no:hover { background: #ffffff; }

    .nisho-overlay {
        position: fixed; inset: 0; z-index: 3000; background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(4px); display: none; align-items: center; justify-content: center;
    }
    .nisho-overlay.active { display: flex; }
    .nisho-box {
        width: min(420px, 92vw); background: #fff; border-radius: 16px; border: 1px solid #e2e8f0;
        box-shadow: 0 18px 40px rgba(2, 6, 23, .25); padding: 18px; text-align: right; animation: nishoIn .22s ease;
    }
    .nisho-title { color: #0f172a; font-size: 16px !important; margin-bottom: 8px; }
    .nisho-sub { color: #64748b; font-size: 13px !important; margin-bottom: 12px; }
    .nisho-track { width: 100%; height: 8px; background: #eef2f7; border-radius: 999px; overflow: hidden; border: 1px solid #e2e8f0; }
    .nisho-bar { width: 0; height: 100%; border-radius: 999px; background: linear-gradient(90deg, #ef4444 0%, #b91c1c 100%); transition: width .15s linear; }
    .nisho-note { margin-top: 8px; color: #475569; font-size: 12px !important; }
    @keyframes nishoIn { from { opacity: 0; transform: translateY(6px) scale(0.98);} to { opacity: 1; transform: translateY(0) scale(1);} }

    /* Modal Styling */
    .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); display: none; justify-content: center; align-items: center; z-index: 1000; }
    .modal-content { background: white; padding: 30px; border-radius: 12px; width: 450px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
    .file-input-wrapper { border: 2px dashed #cbd5e1; padding: 30px 20px; text-align: center; border-radius: 8px; background: #f8fafc; margin: 20px 0; cursor: pointer; transition: 0.3s; }
    .file-input-wrapper:hover { border-color: #3b82f6; background: #eff6ff; }
</style>

<div class="lucide-container">
    <div class="pg-header">
        <div>
            <h1 class="fw-900" style="font-size: 32px; color: #1e293b; margin-bottom: 8px;">مرفقات الزيارات المكتملة</h1>
            <p class="fw-600" style="font-size: 16px; color: #64748b;">هنا تظهر الزيارات التي تم تغيير حالتها إلى "مكتملة" في جدول الصيانة.</p>
        </div>
        <a href="{{ route('attachments.index') }}" class="btn-cancel-top">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            إلغاء
        </a>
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

    @if($errors->any())
        <div style="background: #fee2e2; color: #ef4444; padding: 15px; border-radius: 8px; margin-bottom: 20px;" class="fw-800">تأكد من اختيار ملف بصيغة صحيحة (صورة أو PDF) وألا يتجاوز حجمه 5MB.</div>
    @endif

    <div class="table-card">
        <table class="lucide-table">
            <thead>
                <tr>
                    <th style="width: 5%; text-align: center;">#</th>
                    <th style="width: 35%; text-align: right;">العميل / الموقع</th>
                    <th style="width: 15%;">تاريخ الزيارة</th>
                    <th style="width: 20%;">حالة المرفق</th>
                    <th style="width: 25%;">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @php $globalIndex = 1; @endphp
                @forelse($sites as $site)
                    @foreach($site->visits as $visit)
                        @php 
                            $attachment = $visit->attachments->first(); 
                        @endphp
                        <tr>
                            <td>{{ $globalIndex++ }}</td>
                            <td style="text-align: right;" class="fw-800">
                                {{ $site->customer->name ?? 'غير محدد' }}
                                <br><small style="color: #64748b; font-weight: 600;">{{ $site->site_name }}</small>
                            </td>
                            <td dir="ltr" class="fw-700">{{ \Carbon\Carbon::parse($visit->scheduled_date)->format('Y-m-d') }}</td>
                            
                            <td>
                                @if($attachment)
                                    <span class="status-badge has-file">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        يوجد مرفق
                                    </span>
                                @else
                                    <span class="status-badge no-file">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                        لا يوجد مرفق
                                    </span>
                                @endif
                            </td>

                            <td style="border-bottom: none;">
                                @if($attachment)
                                    <div class="actions-wrapper">
                                        <div class="actions-default" id="actions-default-{{ $attachment->id }}">
                                            <a href="{{ route('attachments.show', $attachment->id) }}" target="_blank" class="btn-action btn-view" title="مشاهدة المرفق">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                                مشاهدة
                                            </a>
                                            <button type="button" class="btn-action btn-del" onclick="toggleConfirm({{ $attachment->id }}, true)">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                                حذف
                                            </button>
                                        </div>
                                        <div class="actions-confirm" id="actions-confirm-{{ $attachment->id }}">
                                            <form action="{{ route('attachments.destroy', $attachment->id) }}" method="POST" class="m-0 nisho-delete-form">
                                                @csrf @method('DELETE')
                                                <input type="hidden" name="return_to" value="visit_attachments">
                                                <button type="submit" class="btn-act confirm-yes" title="تأكيد الحذف">
                                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                                                </button>
                                            </form>
                                            <button type="button" class="btn-act confirm-no" title="إلغاء" onclick="toggleConfirm({{ $attachment->id }}, false)">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                            </button>
                                        </div>
                                    </div>
                                @else
                                    <button onclick="openUploadModal({{ $visit->id }}, {{ $site->id }}, '{{ addslashes($site->site_name) }}', '{{ $visit->visit_number }}')" class="btn-action btn-add" {{ ($quotaStats['is_full'] ?? false) ? 'disabled style=opacity:.6;cursor:not-allowed;' : '' }}>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path></svg>
                                        رفع مرفق
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @empty
                <tr><td colspan="5" style="padding: 30px;">لا توجد زيارات مكتملة مسجلة حالياً. قم بتحويل حالة الزيارات من جدول إدارة الزيارات أولاً.</td></tr>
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
        <div class="nisho-note fw-700">NISHO • secure action</div>
    </div>
</div>

<div class="modal-overlay" id="quickUploadModal">
    <div class="modal-content">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 15px; margin-bottom: 15px;">
            <h3 class="fw-900" style="margin: 0; color: #1e293b;">إرفاق تقرير الزيارة</h3>
            <button type="button" onclick="closeUploadModal()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #64748b;">&times;</button>
        </div>
        
        <p class="fw-800" style="color: #3b82f6; margin-bottom: 5px;">الموقع: <span id="modalSiteName" style="color: #0f172a;"></span></p>
        
        <p class="fw-800" style="color: #3b82f6; margin-bottom: 15px;">الزيارة: <span id="modalVisitNumber" style="color: #0f172a;"></span></p>

        @if(($quotaStats['is_full'] ?? false) === true)
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:12px;border-radius:10px;font-size:13px;font-weight:800; margin-bottom:15px;">السعة ممتلئة بالكامل، لا يمكن رفع مرفق جديد حالياً.</div>
        @endif

        <form action="{{ route('attachments.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="attachment_type" value="visit">
            <input type="hidden" name="entity_id_visit" id="modalVisitId" value="">
            <input type="hidden" name="return_to" value="visit_attachments">
            
            <div class="file-input-wrapper" onclick="{{ ($quotaStats['is_full'] ?? false) ? 'return false;' : "document.getElementById('modalFileInput').click()" }}" style="{{ ($quotaStats['is_full'] ?? false) ? 'opacity:.6;cursor:not-allowed;' : '' }}">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2" style="margin-bottom: 10px;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                <p class="fw-800" style="color: #1e293b; margin: 0 0 5px 0;">اضغط لاختيار التقرير (صورة أو PDF)</p>
                <small style="color: #ef4444; font-weight: bold;">أقصى حجم مسموح: 5MB</small>
                
                <input type="file" name="file" id="modalFileInput" required accept=".pdf, .jpg, .jpeg, .png" style="display: none;" onchange="showSelectedFile(this)" {{ ($quotaStats['is_full'] ?? false) ? 'disabled' : '' }}>
                <div id="modalFileName" class="fw-800" style="margin-top: 15px; color: #10b981; display: none;"></div>
            </div>

            <div style="margin-bottom: 14px;">
                <label class="fw-800" style="display:block; margin-bottom:8px; color:#1e293b;">وصف المرفق (اختياري)</label>
                <textarea name="notes" rows="3" class="form-control" placeholder="مثال: صورة قبل الصيانة / تقرير الإنجاز / ملاحظة فنية..." style="border-radius:10px; font-size:14px; font-weight:700; background:#f8fafc; border:1px solid #e2e8f0;"></textarea>
            </div>

            <button type="submit" class="btn-action" style="width: 100%; justify-content: center; background: #3b82f6; color: white; padding: 12px; font-size: 16px; {{ ($quotaStats['is_full'] ?? false) ? 'opacity:.6;cursor:not-allowed;' : '' }}" {{ ($quotaStats['is_full'] ?? false) ? 'disabled' : '' }}>
                رفع وحفظ المرفق
            </button>
        </form>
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

    function openUploadModal(visitId, siteId, siteName, visitNum) {
        @if(($quotaStats['is_full'] ?? false) === true)
            return;
        @endif
        document.getElementById('modalVisitId').value = visitId;
        document.getElementById('modalSiteName').innerText = siteName;
        document.getElementById('modalVisitNumber').innerText = 'زيارة ' + visitNum;
        document.getElementById('quickUploadModal').style.display = 'flex';
    }

    function closeUploadModal() {
        document.getElementById('quickUploadModal').style.display = 'none';
        document.getElementById('modalFileInput').value = '';
        document.getElementById('modalFileName').style.display = 'none';
    }

    function showSelectedFile(input) {
        if (input.files && input.files[0]) {
            let fileName = input.files[0].name;
            let fileSize = input.files[0].size / 1024 / 1024; // الحجم بالميجا

            if (fileSize > 5) {
                Swal.fire('خطأ!', 'حجم الملف أكبر من 5 ميجابايت. يرجى اختيار ملف أصغر.', 'error');
                input.value = '';
                document.getElementById('modalFileName').style.display = 'none';
                return;
            }

            document.getElementById('modalFileName').innerText = '✓ ' + fileName;
            document.getElementById('modalFileName').style.display = 'block';
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.nisho-delete-form').forEach((form) => {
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