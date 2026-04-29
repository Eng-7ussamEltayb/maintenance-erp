@extends('layouts.app')

@section('content')
<style>
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
    .page-title { font-size: 22px; font-weight: 900; color: #0f172a; margin: 0; }
    .page-subtitle { font-size: 13px; color: #64748b; font-weight: 700; margin-top: 4px; }
    
    .requests-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px; }
    .stat-card { background: #fff; border-radius: 12px; padding: 16px; border: 1px solid #e2e8f0; display: flex; align-items: center; gap: 16px; }
    .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .stat-icon.pending { background: #fef9c3; color: #eab308; }
    .stat-icon.reviewed { background: #dbeafe; color: #3b82f6; }
    .stat-icon.closed { background: #dcfce7; color: #10b981; }
    .stat-info { flex: 1; }
    .stat-title { font-size: 12px; color: #64748b; font-weight: 800; margin: 0 0 4px 0; }
    .stat-value { font-size: 24px; font-weight: 900; color: #0f172a; margin: 0; line-height: 1; }

    .req-accordion { background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
    .accordion-item { border: none !important; border-bottom: 1px solid #e2e8f0 !important; }
    .accordion-item:last-child { border-bottom: none !important; }
    
    .accordion-button { padding: 16px !important; background-color: #f8fafc !important; color: #0f172a !important; font-weight: 900 !important; font-size: 15px !important; gap: 10px; display: flex; align-items: center; box-shadow: none !important; transition: 0.3s; }
    .accordion-button:not(.collapsed) { background-color: #f1f5f9 !important; color: #1e293b !important; }
    .accordion-button::after { transform: scale(0.8); }

    .req-title-wrap { flex: 1; display: flex; align-items: center; gap: 8px; overflow: hidden; }
    .req-main-title { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 60%; }
    
    .badge { padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 900; white-space: nowrap; }
    .badge-pending { background: #fef9c3; color: #854d0e; }
    .badge-reviewed { background: #dbeafe; color: #1e40af; }
    .badge-closed { background: #dcfce7; color: #166534; }

    .accordion-body { padding: 20px !important; background: #fff; }
    .req-meta { display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 16px; }
    .meta-item { display: flex; align-items: center; gap: 6px; font-size: 12px; color: #475569; font-weight: 700; background: #f1f5f9; padding: 8px 12px; border-radius: 8px; }
    .meta-item i { color: #94a3b8; }
    
    .req-desc { font-size: 13px; color: #334155; line-height: 1.6; font-weight: 700; background: #fff; border: 1px solid #e2e8f0; padding: 16px; border-radius: 12px; margin-bottom: 16px; }
    
    .req-actions-bar { padding-top: 16px; border-top: 1px dashed #e2e8f0; display: flex; justify-content: space-between; align-items: center; }
    
    .no-data { text-align: center; padding: 40px 20px; background: #fff; border-radius: 12px; border: 1px dashed #cbd5e1; }
    .no-data i { font-size: 48px; color: #94a3b8; margin-bottom: 16px; }
    .no-data p { font-size: 15px; color: #475569; font-weight: 800; margin: 0; }

    .admin-response-box { background: #f8fafc; border-radius: 10px; padding: 16px; border: 1px solid #c7d2fe; margin-top: 16px; }
    .admin-response-title { font-size: 13px; font-weight: 900; color: #b32025; margin-bottom: 8px; display: flex; align-items: center; gap: 6px; }
    .admin-response-text { font-size: 13px; color: #1e293b; margin: 0; font-weight: 800; line-height: 1.6; }

    @media (max-width: 768px) {
        .requests-stats { grid-template-columns: 1fr; }
        .req-meta { flex-direction: column; gap: 8px; }
        .meta-item { width: 100%; }
        .req-main-title { max-width: 100%; white-space: normal; }
        .req-title-wrap { flex-direction: column; align-items: flex-start; gap: 4px; }
        .req-actions-bar { flex-direction: column; gap: 12px; align-items: stretch; }
        .req-actions-bar button, .req-actions-bar a { width: 100%; justify-content: center; }
    }
</style>

<div class="page-header">
    <div>
        <h1 class="page-title">طلبات المهندسين</h1>
        <p class="page-subtitle">إدارة ومتابعة الطلبات المرفوعة من المهندسين</p>
    </div>
</div>

@php
    $pendingCount = $requests->where('status', 'pending')->count();
    $reviewedCount = $requests->where('status', 'reviewed')->count();
    $closedCount = $requests->where('status', 'closed')->count();
@endphp

<div class="requests-stats">
    <div class="stat-card">
        <div class="stat-icon pending"><i class="fa-solid fa-clock"></i></div>
        <div class="stat-info">
            <h4 class="stat-title">قيد الانتظار</h4>
            <p class="stat-value">{{ $pendingCount }}</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon reviewed"><i class="fa-solid fa-eye"></i></div>
        <div class="stat-info">
            <h4 class="stat-title">تمت المراجعة</h4>
            <p class="stat-value">{{ $reviewedCount }}</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon closed"><i class="fa-solid fa-check-circle"></i></div>
        <div class="stat-info">
            <h4 class="stat-title">مغلقة</h4>
            <p class="stat-value">{{ $closedCount }}</p>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success fw-bold" style="border-radius:10px;">{{ session('success') }}</div>
@endif

<div class="requests-list">
    @if($requests->count() > 0)
        <div class="req-accordion accordion" id="requestsAccordion">
            @foreach($requests as $req)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading{{ $req->id }}">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $req->id }}" aria-expanded="false" aria-controls="collapse{{ $req->id }}">
                            <div class="req-title-wrap">
                                <i class="fa-solid fa-envelope-open-text text-secondary me-2"></i>
                                <span class="req-main-title">{{ $req->title }}</span>
                                @if($req->status === 'pending')
                                    <span class="badge badge-pending ms-2">قيد الانتظار</span>
                                @elseif($req->status === 'reviewed')
                                    <span class="badge badge-reviewed ms-2">تمت المراجعة</span>
                                @else
                                    <span class="badge badge-closed ms-2">مغلق</span>
                                @endif
                                <span class="ms-auto" style="font-size:11px; font-weight:800; color:#64748b;">{{ $req->created_at->diffForHumans() }}</span>
                            </div>
                        </button>
                    </h2>
                    <div id="collapse{{ $req->id }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $req->id }}" data-bs-parent="#requestsAccordion">
                        <div class="accordion-body">
                            <div class="req-meta">
                                <div class="meta-item" title="المهندس">
                                    <i class="fa-solid fa-hard-hat"></i>
                                    {{ $req->engineer->name ?? 'غير محدد' }}
                                </div>
                                <div class="meta-item" title="العميل والموقع">
                                    <i class="fa-solid fa-building"></i>
                                    {{ $req->customer->name ?? 'عام' }} 
                                    @if($req->site) - {{ $req->site->site_name }} @endif
                                </div>
                                <div class="meta-item" title="نطاق الطلب">
                                    <i class="fa-solid fa-layer-group"></i>
                                    {{ $req->request_scope === 'system' ? 'النظام كاملاً' : ($req->request_scope === 'customer' ? 'عميل محدد' : 'موقع محدد') }}
                                </div>
                                <div class="meta-item" title="تاريخ الطلب">
                                    <i class="fa-regular fa-calendar-alt"></i>
                                    {{ $req->created_at->translatedFormat('d F Y - h:i A') }}
                                </div>
                            </div>

                            <div class="req-desc">
                                {{ $req->description }}
                            </div>

                            @if($req->image_path)
                                <div style="margin-bottom: 16px;">
                                    <a href="{{ asset('storage/' . $req->image_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary" style="font-size: 12px; font-weight: 800; border-radius: 8px;">
                                        <i class="fa-solid fa-image me-1"></i> عرض المرفق
                                    </a>
                                </div>
                            @endif

                            @if($req->admin_response)
                                <div class="admin-response-box shadow-sm">
                                    <div class="admin-response-title">
                                        <i class="fa-solid fa-reply"></i> الرد الإداري:
                                    </div>
                                    <p class="admin-response-text">{{ $req->admin_response }}</p>
                                </div>
                            @endif

                            <div class="req-actions-bar mt-4">
                                <span style="font-size: 11px; color: #94a3b8; font-weight: 800;">رقم المرجع: #{{ $req->id }}</span>
                                <button type="button" class="btn btn-primary shadow-sm" style="border-radius: 8px; font-size: 13px; font-weight:800;" data-bs-toggle="modal" data-bs-target="#replyModal{{ $req->id }}">
                                    <i class="fa-solid fa-reply-all me-1"></i> الإجراء والرد
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal للرد والإجراء -->
                <div class="modal fade" id="replyModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="border-radius: 16px; border: none;">
                            <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; background: #f8fafc; border-radius: 16px 16px 0 0;">
                                <h5 class="modal-title" style="font-size: 15px; font-weight: 900; color: #0f172a;">الإجراء على طلب: {{ $req->title }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ route('manager.requests.update', $req->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-body" style="padding: 20px;">
                                    <div class="mb-3">
                                        <label class="form-label text-dark fw-bold" style="font-size: 13px;">تغيير حالة الطلب</label>
                                        <select name="status" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; box-shadow: none; border: 1px solid #cbd5e1;">
                                            <option value="pending" {{ $req->status === 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                                            <option value="reviewed" {{ $req->status === 'reviewed' ? 'selected' : '' }}>تمت المراجعة</option>
                                            <option value="closed" {{ $req->status === 'closed' ? 'selected' : '' }}>مغلق</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label text-dark fw-bold" style="font-size: 13px;">الرد الإداري (اختياري)</label>
                                        <textarea name="admin_response" class="form-control" rows="5" placeholder="اكتب ردك هنا ليرى المهندس..." style="font-size: 13px; font-weight: 700; border-radius: 8px; resize: none; box-shadow: none; border: 1px solid #cbd5e1;">{{ $req->admin_response }}</textarea>
                                        <div class="form-text mt-2 text-danger fw-bold" style="font-size: 11px;"><i class="fa-solid fa-circle-info"></i> هذا الرد سيظهر في لوحة المهندس مباشرة.</div>
                                    </div>
                                </div>
                                <div class="modal-footer" style="border-top: 1px solid #f1f5f9; background: #f8fafc; border-radius: 0 0 16px 16px;">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="font-size: 13px; font-weight: 800; border-radius: 8px;">إلغاء</button>
                                    <button type="submit" class="btn btn-primary shadow-sm" style="font-size: 13px; font-weight: 800; border-radius: 8px;"><i class="fa-solid fa-save me-1"></i> حفظ التغييرات وإرسال الرد</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="no-data shadow-sm">
            <i class="fa-regular fa-folder-open"></i>
            <p>لا توجد طلبات مرفوعة من المهندسين حالياً.</p>
        </div>
    @endif

    <div class="mt-4">
        {{ $requests->links('pagination::bootstrap-5') }}
    </div>
</div>
    <script src="{{ asset('libs/bootstrap/bootstrap.bundle.min.js') }}"></script>
@endsection
