@extends('layouts.app')

@section('content')
<style>
    @import url('{{ asset("libs/fonts/cairo/cairo.css") }}');
    .edit-user-wrap, .edit-user-wrap * { font-family: 'Cairo', sans-serif !important; }

    .custom-label { display: block; margin-bottom: 6px; color: #475569; font-weight: 800; font-size: 13px; text-align: right; }
    .custom-input, .custom-select {
        width: 100%;
        height: 42px;
        padding: 8px 12px;
        border-radius: 10px;
        border: 1px solid #dbe3ee;
        background: #f8fafc;
        color: #0f172a;
        font-size: 14px;
        font-weight: 700;
        outline: none;
        transition: all .2s ease;
    }
    .custom-input:focus, .custom-select:focus {
        border-color: #dc2626;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(220,38,38,.12);
    }

    .header-chip {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        color: #fff;
        box-shadow: 0 10px 20px rgba(185,28,28,.25);
    }

    .soft-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px;
    }

    .toggle-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border: 1px solid #e2e8f0;
        background: #fff;
        border-radius: 12px;
        padding: 10px 12px;
    }

    .switch {
        position: relative;
        width: 48px;
        height: 28px;
        display: inline-block;
    }
    .switch input { display: none; }
    .slider {
        position: absolute;
        inset: 0;
        border-radius: 999px;
        background: #cbd5e1;
        transition: .2s;
        cursor: pointer;
    }
    .slider::before {
        content: '';
        position: absolute;
        width: 22px;
        height: 22px;
        left: 3px;
        top: 3px;
        border-radius: 50%;
        background: #fff;
        transition: .2s;
        box-shadow: 0 2px 6px rgba(0,0,0,.2);
    }
    .switch input:checked + .slider { background: #dc2626; }
    .switch input:checked + .slider::before { transform: translateX(20px); }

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
    }
    .nisho-title { color: #0f172a; font-size: 16px !important; margin-bottom: 8px; }
    .nisho-sub { color: #64748b; font-size: 13px !important; margin-bottom: 12px; }
    .nisho-track { width: 100%; height: 8px; background: #eef2f7; border-radius: 999px; overflow: hidden; border: 1px solid #e2e8f0; }
    .nisho-bar { width: 0; height: 100%; border-radius: 999px; background: linear-gradient(90deg, #ef4444 0%, #b91c1c 100%); transition: width .15s linear; }
    .nisho-note { margin-top: 8px; color: #475569; font-size: 12px !important; }
</style>

<div class="container-fluid py-4 min-vh-100 edit-user-wrap" style="background:#f1f5f9;" dir="rtl">
    <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
        <div class="d-flex align-items-center gap-3">
            <div class="header-chip">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
            </div>
            <div>
                <h4 class="fw-900 mb-1" style="color:#0f172a;">تعديل بيانات المستخدم</h4>
                <p class="mb-0 fw-700" style="color:#64748b; font-size:13px;">{{ $user->name }}</p>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-3 fw-700" style="background:#fee2e2; color:#991b1b;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card border-0 shadow-sm" style="border-radius:14px;">
        <div class="card-body p-4">
            <form id="editUserForm" action="{{ route('users.update', $user->id) }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="custom-label">الاسم الكامل</label>
                        <input type="text" name="name" class="custom-input" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="custom-label">البريد الإلكتروني</label>
                        <input type="email" name="email" class="custom-input" value="{{ old('email', $user->email) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="custom-label">الصلاحية</label>
                        <select name="role" class="custom-select" required>
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>مدير (Admin)</option>
                            <option value="engineer" {{ old('role', $user->role) == 'engineer' ? 'selected' : '' }}>مهندس (Engineer)</option>
                        </select>
                    </div>
                </div>

                <hr class="my-4" style="border-color:#e2e8f0;">

                <div class="soft-box mb-3">
                    <div class="toggle-row">
                        <div>
                            <div class="fw-800" style="color:#0f172a; font-size:14px;">تغيير كلمة المرور</div>
                            <div class="fw-700" style="color:#64748b; font-size:12px;">فعّل الزر إذا أردت تحديث كلمة المرور</div>
                        </div>
                        <label class="switch mb-0">
                            <input id="changePasswordToggle" type="checkbox" {{ old('password') ? 'checked' : '' }}>
                            <span class="slider"></span>
                        </label>
                    </div>

                    <div id="passwordSection" class="row g-3 mt-1" style="display: none;">
                        <div class="col-md-6">
                            <label class="custom-label">كلمة المرور الجديدة</label>
                            <input id="passwordField" type="password" name="password" class="custom-input" autocomplete="new-password">
                        </div>
                        <div class="col-md-6">
                            <label class="custom-label">تأكيد كلمة المرور</label>
                            <input id="passwordConfirmField" type="password" name="password_confirmation" class="custom-input" autocomplete="new-password">
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 justify-content-end mt-3">
                    <a href="{{ route('users.index') }}" class="btn btn-light px-4 fw-800 rounded-3">إلغاء</a>
                    <button id="saveEditUserBtn" type="submit" class="btn btn-danger px-5 fw-800 rounded-3">حفظ التغييرات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="nisho-overlay" id="nishoOverlay">
    <div class="nisho-box">
        <h4 class="nisho-title fw-800">جاري حفظ التعديلات...</h4>
        <p class="nisho-sub fw-600">يرجى الانتظار</p>
        <div class="nisho-track"><div class="nisho-bar" id="nishoBar"></div></div>
        <p class="nisho-note fw-700" id="nishoPercent">0%</p>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('editUserForm');
        const saveBtn = document.getElementById('saveEditUserBtn');
        const toggle = document.getElementById('changePasswordToggle');
        const passwordSection = document.getElementById('passwordSection');
        const passwordField = document.getElementById('passwordField');
        const passwordConfirmField = document.getElementById('passwordConfirmField');

        if (!form) return;

        function togglePasswordSection() {
            const enabled = !!toggle.checked;
            passwordSection.style.display = enabled ? 'flex' : 'none';
            passwordField.required = enabled;
            passwordConfirmField.required = enabled;
            if (!enabled) {
                passwordField.value = '';
                passwordConfirmField.value = '';
            }
        }

        toggle.addEventListener('change', togglePasswordSection);
        togglePasswordSection();

        const messages = {
            name: 'يرجى إدخال الاسم الكامل.',
            email: 'يرجى إدخال بريد إلكتروني صحيح.',
            role: 'يرجى اختيار الصلاحية.',
            password: 'يرجى إدخال كلمة مرور لا تقل عن 8 أحرف.',
            password_confirmation: 'يرجى تأكيد كلمة المرور.',
        };

        form.querySelectorAll('input, select').forEach((field) => {
            field.addEventListener('invalid', function () {
                field.setCustomValidity(messages[field.name] || 'يرجى تعبئة هذا الحقل بشكل صحيح.');
            });
            field.addEventListener('input', function () { field.setCustomValidity(''); });
            field.addEventListener('change', function () { field.setCustomValidity(''); });
        });

        form.addEventListener('submit', function (event) {
            if (form.dataset.nishoDone === '1') return;

            if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
                return;
            }

            event.preventDefault();
            form.dataset.nishoDone = '1';
            if (saveBtn) saveBtn.disabled = true;

            const overlay = document.getElementById('nishoOverlay');
            const bar = document.getElementById('nishoBar');
            const percent = document.getElementById('nishoPercent');

            overlay.classList.add('active');
            let p = 0;
            const timer = setInterval(() => {
                p = Math.min(p + 8, 96);
                bar.style.width = p + '%';
                percent.textContent = p + '%';
            }, 55);

            setTimeout(() => {
                clearInterval(timer);
                bar.style.width = '100%';
                percent.textContent = '100%';
                form.submit();
            }, 850);
        });
    });
</script>
@endsection