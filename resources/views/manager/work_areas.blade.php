@extends('layouts.app')

@section('content')
<style>
    @import url('{{ asset("libs/fonts/cairo/cairo.css") }}');
    .lucide-container, .lucide-container * { font-family: 'Cairo', sans-serif !important; }
    
    .fw-600 { font-weight: 600 !important; } .fw-700 { font-weight: 700 !important; } .fw-800 { font-weight: 800 !important; } .fw-900 { font-weight: 900 !important; }

    /* تصميم البطاقات الأساسي */
    .area-card { border-radius: 16px; border: 1px solid #e2e8f0; background: #ffffff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); transition: transform 0.3s ease, box-shadow 0.3s ease; display: flex; flex-direction: column; height: 100%; }
    .area-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px -5px rgba(225, 29, 72, 0.08); }
    .area-header { background-color: #fff1f2; padding: 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ffe4e6; border-top-right-radius: 16px; border-top-left-radius: 16px; }
    .area-icon-wrap { background-color: #ffe4e6; color: #e11d48; width: 40px; height: 40px; border-radius: 10px; display: flex; justify-content: center; align-items: center; }
    .site-count-badge { background-color: #1e293b; color: #ffffff; padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 800; }
    .area-body { padding: 20px; flex-grow: 1; display: flex; flex-direction: column; }
    .site-item { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 15px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; transition: 0.2s; }
    .site-item:hover { border-color: #cbd5e1; background-color: #f1f5f9; }
    .site-preview-note { background: #eff6ff; border: 1px dashed #bfdbfe; color: #1d4ed8; border-radius: 10px; padding: 10px 12px; font-size: 12px; font-weight: 800; text-align: center; }

    /* زر إسناد المواقع (دبوس الخريطة) */
    .btn-assign-outline { width: 100%; background-color: transparent; color: #e11d48; border: 1px solid #fda4af; padding: 12px; border-radius: 8px; font-size: 14px; font-weight: 800; display: flex; justify-content: center; align-items: center; gap: 8px; transition: 0.3s; margin-top: auto; text-decoration: none; }
    .btn-assign-outline:hover { background-color: #fff1f2; border-color: #e11d48; color: #e11d48; }

    /* حقول فورم الإضافة */
    .custom-label { display: block; margin-bottom: 8px; color: #334155; font-weight: 700; font-size: 14px; text-align: right; }
    .custom-input { width: 100%; padding: 12px 15px; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 15px; font-weight: 600; color: #1e293b; transition: all 0.3s ease; outline: none; }
    .custom-input:focus { border-color: #ef4444; background-color: #ffffff; box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1); }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) {
        h2 { font-size: 24px !important; }
        .area-card { margin-bottom: 15px; }
    }

    @media (max-width: 768px) {
        h2 { font-size: 20px !important; }
        p { font-size: 12px !important; }
        .d-flex { flex-direction: column; gap: 15px; }
        .btn { width: 100% !important; }
        .area-header { padding: 15px; }
        .area-body { padding: 15px; }
        .site-item { padding: 12px; margin-bottom: 10px; }
        .btn-assign-outline { font-size: 13px; padding: 10px; }
        .custom-input { padding: 10px 12px; font-size: 13px; }
        .custom-label { font-size: 12px; margin-bottom: 6px; }
        .card { margin-bottom: 20px; }
    }

    @media (max-width: 480px) {
        h2 { font-size: 16px !important; }
        p { font-size: 11px !important; }
        .area-header { padding: 12px; }
        .area-body { padding: 12px; }
        .area-icon-wrap { width: 35px; height: 35px; }
        .site-count-badge { padding: 4px 10px; font-size: 11px; }
        .site-item { padding: 10px; margin-bottom: 8px; }
        .btn-assign-outline { font-size: 12px; padding: 8px; margin-top: auto; }
        .custom-input { padding: 8px 10px; font-size: 12px; }
        .custom-label { font-size: 11px; }
    }
</style>

<div class="container-fluid py-4 min-vh-100 lucide-container" style="background-color: #f8fafc;" dir="rtl">
    
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2">
        <div>
            <h2 class="fw-900 text-dark mb-1" style="font-size: 28px;">مناطق العمل</h2>
            <p class="mb-0 fw-600 text-muted" style="font-size: 14px;">إدارة مناطق العمل وإسناد مواقع العملاء</p>
        </div>
        <button onclick="toggleAddAreaForm()" id="mainToggleBtn" class="btn text-white px-4 py-2 rounded-3 shadow-sm d-flex align-items-center gap-2 fw-800 transition-all" style="background-color: #ef4444; border: none;">
            <i class="fas fa-plus" id="mainBtnIcon"></i> 
            <span id="mainBtnText">إضافة منطقة</span>
        </button>
    </div>

    <div id="addAreaFormSection" style="display: none; animation: fadeIn 0.4s;">
        <div class="card border-0 shadow-sm bg-white mb-5" style="border-radius: 16px;">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex align-items-center gap-2 mb-4">
                    <i class="fas fa-map-marked-alt" style="color: #ef4444; font-size: 1.2rem;"></i>
                    <h5 class="fw-900 mb-0 text-dark">إضافة منطقة عمل جديدة</h5>
                </div>
                <hr class="mb-4" style="border-color: #e2e8f0;">

                <form action="{{ route('work_areas.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="custom-label">اسم المنطقة <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="custom-input" required placeholder="أدرج إسم المنطقة...">
                    </div>
                    <button type="submit" class="btn text-white fw-bolder w-100 py-3 rounded-3 mt-2" style="background-color: #ef4444; font-size: 1.1rem;">
                        حفظ المنطقة الجديدة
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="row g-4">
        @forelse($areas as $area)
        <div class="col-md-4 area-col" id="area-col-{{ $area->id }}">
            <div class="area-card">
                <div class="area-header">
                    <div class="d-flex align-items-center gap-3 flex-grow-1">
                        {{-- View mode --}}
                        <h4 class="fw-900 mb-0 text-dark area-name-display" id="name-display-{{ $area->id }}" style="font-size: 20px;">{{ $area->name }}</h4>
                        {{-- Edit mode (hidden by default) --}}
                        <input type="text" class="custom-input area-name-input d-none" id="name-input-{{ $area->id }}" value="{{ $area->name }}" style="font-size:16px;padding:5px 10px;max-width:180px;" />
                        <div class="area-icon-wrap">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M12 6h.01"/><path d="M12 10h.01"/><path d="M12 14h.01"/><path d="M16 10h.01"/><path d="M16 14h.01"/><path d="M8 10h.01"/><path d="M8 14h.01"/></svg>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 mt-2 area-actions">
                        <span class="site-count-badge">{{ $area->sites->count() }} مواقع</span>
                        {{-- Edit pencil button --}}
                        <button class="btn-area-action edit-btn" id="edit-btn-{{ $area->id }}" onclick="startEdit({{ $area->id }})" title="تعديل الاسم">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        </button>
                        {{-- Save button (hidden by default) --}}
                        <button class="btn-area-action save-btn d-none" id="save-btn-{{ $area->id }}" onclick="saveEdit({{ $area->id }}, '{{ route('work_areas.update', $area->id) }}')" title="حفظ">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        </button>
                        {{-- Cancel edit button (hidden by default) --}}
                        <button class="btn-area-action cancel-btn d-none" id="cancel-btn-{{ $area->id }}" onclick="cancelEdit({{ $area->id }}, '{{ $area->name }}')" title="إلغاء">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        </button>
                        {{-- Delete capsule pill --}}
                        <button class="btn-delete-capsule" id="delete-btn-{{ $area->id }}" onclick="showDeleteConfirm({{ $area->id }})" title="حذف المنطقة">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                            حذف
                        </button>
                        {{-- Inline delete confirm (hidden by default) --}}
                        <span class="delete-confirm-inline d-none" id="delete-confirm-{{ $area->id }}">
                            <button class="btn-confirm-action cancel-confirm" onclick="hideDeleteConfirm({{ $area->id }})" title="إلغاء">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            </button>
                            <button class="btn-confirm-action confirm-yes" onclick="executeDelete({{ $area->id }})" title="تأكيد الحذف">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </button>
                        </span>
                    </div>
                </div>

                <div class="area-body">
                    @if($area->sites->count() > 0)
                        @php
                            $previewSites = $area->sites->take(3);
                            $remainingSites = max($area->sites->count() - $previewSites->count(), 0);
                        @endphp
                        <div class="sites-container mb-4">
                            @foreach($previewSites as $site)
                                <div class="site-item">
                                    <div>
                                        <h6 class="fw-900 mb-1 text-dark" style="font-size: 14px;">{{ $site->site_name }}</h6>
                                        <p class="mb-0 text-muted fw-700" style="font-size: 12px;">{{ $site->customer->name ?? 'عميل غير مسجل' }}</p>
                                    </div>
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                </div>
                            @endforeach

                            @if($remainingSites > 0)
                                <div class="site-preview-note">
                                    + {{ $remainingSites }} موقع إضافي غير معروض هنا لتسهيل التصفح
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="text-center py-5 mb-4">
                            <svg width="45" height="45" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="mb-3"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                            <p class="fw-700 text-muted mb-0" style="font-size: 14px;">لا توجد مواقع مسندة</p>
                        </div>
                    @endif

                    <a href="{{ route('work_areas.assign', $area->id) }}" class="btn-assign-outline mt-auto">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        إسناد مواقع لهذه المنطقة
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 d-flex flex-column align-items-center justify-content-center py-5 mt-5">
            <svg width="70" height="70" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="mb-3">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
            </svg>
            <h4 class="fw-900 mb-2" style="color: #334155;">لا توجد مناطق عمل مضافة حالياً</h4>
            <p class="text-muted fw-600" style="font-size: 15px;">قم بإضافة منطقة جديدة للبدء في إسناد المواقع.</p>
        </div>
        @endforelse
    </div>
</div>

<script src="{{ asset('libs/sweetalert2/sweetalert2.all.min.js') }}"></script>

<script>
    function toggleAddAreaForm() {
        const formSection = document.getElementById('addAreaFormSection');
        const mainBtnText = document.getElementById('mainBtnText');
        const mainBtnIcon = document.getElementById('mainBtnIcon');
        const mainBtn = document.getElementById('mainToggleBtn');

        if (formSection.style.display === 'none' || formSection.style.display === '') {
            formSection.style.display = 'block';
            mainBtnText.innerText = 'إغلاق النموذج';
            mainBtnIcon.className = 'fas fa-times';
            mainBtn.style.backgroundColor = '#64748b'; 
        } else {
            formSection.style.display = 'none';
            mainBtnText.innerText = 'إضافة منطقة';
            mainBtnIcon.className = 'fas fa-plus';
            mainBtn.style.backgroundColor = '#ef4444'; 
        }
    }

    /* ─── Edit area name ─── */
    function startEdit(id) {
        document.getElementById('name-display-' + id).classList.add('d-none');
        document.getElementById('name-input-' + id).classList.remove('d-none');
        document.getElementById('edit-btn-' + id).classList.add('d-none');
        document.getElementById('save-btn-' + id).classList.remove('d-none');
        document.getElementById('cancel-btn-' + id).classList.remove('d-none');
        document.getElementById('name-input-' + id).focus();
    }

    function cancelEdit(id, originalName) {
        document.getElementById('name-input-' + id).value = originalName;
        document.getElementById('name-display-' + id).classList.remove('d-none');
        document.getElementById('name-input-' + id).classList.add('d-none');
        document.getElementById('edit-btn-' + id).classList.remove('d-none');
        document.getElementById('save-btn-' + id).classList.add('d-none');
        document.getElementById('cancel-btn-' + id).classList.add('d-none');
    }

    function saveEdit(id, url) {
        const input = document.getElementById('name-input-' + id);
        const newName = input.value.trim();
        if (!newName) { input.focus(); return; }

        fetch(url, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ name: newName })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const display = document.getElementById('name-display-' + id);
                display.textContent = data.name;
                display.classList.remove('d-none');
                input.classList.add('d-none');
                document.getElementById('edit-btn-' + id).classList.remove('d-none');
                document.getElementById('save-btn-' + id).classList.add('d-none');
                document.getElementById('cancel-btn-' + id).classList.add('d-none');
                showToast('تم تعديل اسم المنطقة بنجاح', 'success');
            } else {
                showToast(data.message || 'حدث خطأ أثناء الحفظ', 'error');
            }
        })
        .catch(() => showToast('تعذّر الاتصال بالخادم', 'error'));
    }

    /* ─── Inline delete confirm ─── */
    function showDeleteConfirm(id) {
        document.getElementById('delete-btn-' + id).classList.add('d-none');
        document.getElementById('delete-confirm-' + id).classList.remove('d-none');
    }

    function hideDeleteConfirm(id) {
        document.getElementById('delete-confirm-' + id).classList.add('d-none');
        document.getElementById('delete-btn-' + id).classList.remove('d-none');
    }

    function executeDelete(id) {
        fetch(`/manager/work-areas/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const col = document.getElementById('area-col-' + id);
                col.classList.add('nishi-delete');
                setTimeout(() => col.remove(), 460);
                showToast('تم حذف المنطقة بنجاح', 'success');
            } else {
                showToast('حدث خطأ أثناء الحذف', 'error');
            }
        })
        .catch(() => showToast('تعذّر الاتصال بالخادم', 'error'));
    }

    function showToast(title, icon) {
        Swal.fire({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, icon, title });
    }
</script>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes nishiOut {
        0%   { opacity: 1; transform: scale(1) translateY(0); }
        30%  { opacity: 1; transform: scale(1.03) translateY(-4px); }
        100% { opacity: 0; transform: scale(0.7) translateY(30px); }
    }
    .nishi-delete {
        animation: nishiOut 0.45s cubic-bezier(.4,0,.2,1) forwards;
        pointer-events: none;
    }
    .btn-area-action {
        display: inline-flex; align-items: center; justify-content: center;
        width: 28px; height: 28px; border-radius: 8px; border: none;
        background: #f1f5f9; color: #64748b; cursor: pointer;
        transition: background .2s, color .2s;
        flex-shrink: 0;
    }
    .btn-area-action:hover { background: #e2e8f0; color: #1e293b; }
    .btn-area-action.save-btn:hover { background: #dcfce7; color: #16a34a; }
    .btn-area-action.cancel-btn:hover { background: #fee2e2; color: #dc2626; }
    .btn-delete-capsule {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 4px 12px; border-radius: 999px; border: 1.5px solid #fca5a5;
        background: #fff5f5; color: #ef4444; font-size: 12px; font-weight: 700;
        cursor: pointer; transition: all .2s; flex-shrink: 0;
    }
    .btn-delete-capsule:hover { background: #ef4444; color: #fff; border-color: #ef4444; }
    .area-actions { flex-wrap: wrap; }
    .delete-confirm-inline { display: inline-flex; align-items: center; gap: 4px; background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 999px; padding: 2px 6px; }
    .btn-confirm-action { display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; border-radius: 50%; border: none; cursor: pointer; transition: background .15s, color .15s; }
    .btn-confirm-action.cancel-confirm { background: #fee2e2; color: #ef4444; }
    .btn-confirm-action.cancel-confirm:hover { background: #ef4444; color: #fff; }
    .btn-confirm-action.confirm-yes { background: #dcfce7; color: #16a34a; }
    .btn-confirm-action.confirm-yes:hover { background: #16a34a; color: #fff; }
</style>

@if(session('success'))
<script>
    Swal.fire({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 3000,
        icon: "success",
        title: "{{ session('success') }}"
    });
</script>
@endif
@endsection