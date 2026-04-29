@extends('layouts.app')

@section('content')
<style>
    @import url('{{ asset("libs/fonts/cairo/cairo.css") }}');

    .settings-page, .settings-page * { font-family: 'Cairo', sans-serif !important; }
    .settings-page {
        width: 100%;
        max-width: 100%;
        margin: 0;
        padding: 18px 10px 28px;
    }

    .page-title { font-size: 32px; color: #0f172a; margin-bottom: 5px; font-weight: 900; }
    .page-subtitle { color: #64748b; font-size: 15px; font-weight: 700; margin-bottom: 18px; }

    .settings-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        align-items: start;
    }
    .settings-col { display: flex; flex-direction: column; gap: 16px; }
    .settings-col .section-card { margin-bottom: 0; }

    .section-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0,0,0,.04);
        margin-bottom: 0;
    }

    .section-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 14px 16px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .section-title-wrap { display: flex; align-items: center; gap: 10px; }
    .section-title { margin: 0; color: #0f172a; font-size: 18px; font-weight: 900; }
    .section-icon { color: #2563eb; }

    .collapse-btn {
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #334155;
        border-radius: 10px;
        padding: 8px 11px;
        font-size: 12px;
        font-weight: 900;
        cursor: pointer;
    }

    .section-body { display: none; padding: 16px; }
    .section-card.is-open .section-body { display: block; }
    .section-card.is-open .collapse-btn { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }

    .section-help { color: #64748b; font-size: 13px; font-weight: 700; margin-bottom: 14px; }

    .input-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .input-group { margin-bottom: 10px; }
    .input-group label { display: block; margin-bottom: 6px; color: #334155; font-size: 13px; font-weight: 800; }
    .input-group input, .input-group select {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 10px 12px;
        background: #f8fafc;
        color: #0f172a;
        font-size: 14px;
        font-weight: 700;
        transition: .2s;
    }
    .input-group input:focus, .input-group select:focus {
        border-color: #3b82f6;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(59,130,246,.12);
        outline: none;
    }

    .input-group input:disabled,
    .input-group select:disabled {
        opacity: .7;
        cursor: not-allowed;
        background: #f1f5f9;
    }

    .toolbar {
        margin-top: 8px;
        padding-top: 12px;
        border-top: 1px dashed #e2e8f0;
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }

    .btn {
        border: none;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13px;
        font-weight: 900;
        cursor: pointer;
        transition: .2s;
    }
    .btn-edit { background: #0f172a; color: #fff; }
    .btn-edit:hover { background: #1e293b; }
    .btn-save { background: #2563eb; color: #fff; }
    .btn-save:hover { background: #1d4ed8; }
    .btn-save:disabled { opacity: .6; cursor: not-allowed; }
    .btn-view { background: #e2e8f0; color: #0f172a; text-decoration: none, display: inline-flex; align-items: center; }
    .btn-view:hover { background: #cbd5e1; }
    .btn-danger { background: #dc2626; color: #fff; }
    .btn-danger:hover { background: #b91c1c; }

    .image-table-wrap {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        margin: 8px 0 14px;
    }
    .image-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .image-table thead th {
        background: #f8fafc;
        color: #334155;
        font-weight: 900;
        border-bottom: 1px solid #e2e8f0;
        padding: 10px;
        text-align: right;
    }
    .image-table td {
        border-bottom: 1px solid #e2e8f0;
        padding: 10px;
        vertical-align: middle;
        color: #0f172a;
        font-weight: 700;
    }
    .image-table tbody tr:last-child td { border-bottom: 0; }
    .image-thumb {
        width: 72px;
        height: 48px;
        border-radius: 8px;
        object-fit: cover;
        border: 1px solid #cbd5e1;
        background: #fff;
    }
    .image-actions { display: flex; gap: 8px; flex-wrap: wrap; }

    .mail-note {
        background: #fffbeb;
        border: 1px solid #fde68a;
        color: #92400e;
        border-radius: 10px;
        padding: 10px 12px;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .toggle-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        border-radius: 10px;
        padding: 10px 12px;
        margin-bottom: 10px;
    }

    .storage-box {
        background: linear-gradient(135deg, #0f172a, #1e3a8a);
        color: #fff;
        border-radius: 12px;
        padding: 14px;
    }
    .storage-head { display:flex; justify-content:space-between; align-items:center; gap:10px; margin-bottom:10px; }
    .storage-pill { background: rgba(255,255,255,.14); border: 1px solid rgba(255,255,255,.2); padding: 6px 10px; border-radius: 999px; font-weight: 900; font-size: 12px; }
    .storage-track { width:100%; height:13px; border-radius:999px; background: rgba(255,255,255,.14); overflow:hidden; border: 1px solid rgba(255,255,255,.18); }
    .storage-bar { height:100%; background: linear-gradient(90deg, #22c55e, #eab308, #ef4444); }
    .storage-grid { display:grid; grid-template-columns: repeat(3, 1fr); gap:8px; margin-top:10px; }
    .storage-mini { background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.16); border-radius:10px; padding:8px; }
    .storage-mini .k { font-size: 11px; color: rgba(255,255,255,.75); font-weight: 700; }
    .storage-mini .v { font-size: 17px; font-weight: 900; }

    .inline-msg {
        margin-top: 10px;
        border-radius: 10px;
        padding: 9px 11px;
        font-size: 12px;
        font-weight: 900;
        display: none;
    }
    .inline-msg.ok { display:block; background:#dcfce7; color:#166534; border:1px solid #bbf7d0; }
    .inline-msg.err { display:block; background:#fef2f2; color:#991b1b; border:1px solid #fecaca; }

    .account-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .account-item {
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        border-radius: 10px;
        padding: 10px 12px;
    }
    .account-item.full { grid-column: 1 / -1; }
    .account-k {
        color: #64748b;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 6px;
    }
    .account-v {
        color: #0f172a;
        font-size: 14px;
        font-weight: 900;
        word-break: break-word;
    }
    .account-v.muted { color: #94a3b8; }
    .status-pill {
        display: inline-flex;
        align-items: center;
        border-radius: 999px;
        padding: 5px 10px;
        font-size: 11px;
        font-weight: 900;
    }
    .status-pill.ok { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
    .status-pill.err { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

    .global-toast {
        position: fixed;
        top: 18px;
        left: 18px;
        z-index: 9999;
        min-width: 240px;
        max-width: 360px;
        border-radius: 10px;
        padding: 10px 12px;
        font-size: 13px;
        font-weight: 900;
        box-shadow: 0 12px 24px rgba(2,6,23,.18);
        display: none;
    }
    .global-toast.ok { display:block; background:#dcfce7; color:#166534; border:1px solid #bbf7d0; }
    .global-toast.err { display:block; background:#fef2f2; color:#991b1b; border:1px solid #fecaca; }

    @media (max-width: 1100px) {
        .settings-grid { grid-template-columns: 1fr; }
        .settings-col { gap: 14px; }
    }
    @media (max-width: 700px) {
        .input-grid { grid-template-columns: 1fr; }
        .storage-grid { grid-template-columns: 1fr; }
        .account-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="settings-page" dir="rtl">
    <div class="global-toast" id="globalToast"></div>

    <h1 class="page-title">إعدادات النظام</h1>
    <p class="page-subtitle">كل قسم مطوي افتراضيًا. افتح القسم، اضغط فك التعديل، ثم احفظ بدون تحميل الصفحة.</p>

    <div class="settings-grid">
        <div class="settings-col">
        <div class="section-card" data-card>
            <div class="section-head">
                <div class="section-title-wrap">
                    <svg class="section-icon" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4Z"/></svg>
                    <h2 class="section-title">إعدادات التشغيل الزمنية</h2>
                </div>
                <button type="button" class="collapse-btn" data-collapse>فتح القسم</button>
            </div>

            <div class="section-body">
                <form action="{{ route('settings.update') }}" method="POST" class="ajax-section-form" data-section-form>
                    @csrf
                    <input type="hidden" name="section" value="system_rules">

                    <div class="section-help">يحدد آلية تصنيف العقود وتذكير الزيارات.</div>

                    <div class="input-grid">
                        <div class="input-group">
                            <label>العقد جديد خلال أول (أيام)</label>
                            <input type="number" name="new_contract_days" value="{{ $settings->new_contract_days }}" required dir="ltr" disabled>
                        </div>
                        <div class="input-group">
                            <label>قبل الانتهاء بـ (أيام) يصبح على وشك الانتهاء</label>
                            <input type="number" name="expiring_contract_days" value="{{ $settings->expiring_contract_days }}" required dir="ltr" disabled>
                        </div>
                        <div class="input-group">
                            <label>تنبيه الزيارة الدورية قبل (أيام)</label>
                            <input type="number" name="visit_reminder_days" value="{{ $settings->visit_reminder_days }}" required dir="ltr" disabled>
                        </div>
                    </div>


                    <div class="toolbar">
                        <button type="button" class="btn btn-edit" data-edit-toggle>فك التعديل</button>
                        <button type="submit" class="btn btn-save" data-save-btn disabled>حفظ هذا القسم</button>
                    </div>

                    <div class="inline-msg" data-inline-msg></div>
                </form>
            </div>
        </div>

        <div class="section-card" data-card>
            <div class="section-head">
                <div class="section-title-wrap">
                    <svg class="section-icon" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                    <h2 class="section-title">إعدادات البريد</h2>
                </div>
                <button type="button" class="collapse-btn" data-collapse>فتح القسم</button>
            </div>

            <div class="section-body">
                <form action="{{ route('settings.update') }}" method="POST" class="ajax-section-form" data-section-form>
                    @csrf
                    <input type="hidden" name="section" value="mail_settings">

                    <div class="mail-note">تجهيز الإرسال البريدي للمهام مستقبلًا عبر SMTP.</div>

                    <div class="toggle-row">
                        <div>
                            <div style="font-size:13px; font-weight:900; color:#0f172a;">تفعيل البريد</div>
                            <div style="font-size:11px; font-weight:700; color:#64748b;">لن يتم إرسال أي بريد إذا كان هذا الخيار مغلقًا.</div>
                        </div>
                        <input type="checkbox" name="mail_enabled" value="1" {{ $settings->mail_enabled ? 'checked' : '' }} style="width:20px; height:20px; accent-color:#2563eb;" disabled>
                    </div>

                    <div class="input-grid">
                        <div class="input-group">
                            <label>MAIL_MAILER</label>
                            <select name="mail_mailer" disabled>
                                <option value="smtp" {{ $settings->mail_mailer === 'smtp' ? 'selected' : '' }}>smtp</option>
                                <option value="sendmail" {{ $settings->mail_mailer === 'sendmail' ? 'selected' : '' }}>sendmail</option>
                                <option value="mailgun" {{ $settings->mail_mailer === 'mailgun' ? 'selected' : '' }}>mailgun</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label>MAIL_HOST</label>
                            <input type="text" name="mail_host" value="{{ $settings->mail_host }}" placeholder="smtp.example.com" dir="ltr" disabled>
                        </div>
                        <div class="input-group">
                            <label>MAIL_PORT</label>
                            <input type="number" name="mail_port" value="{{ $settings->mail_port }}" dir="ltr" disabled>
                        </div>
                        <div class="input-group">
                            <label>MAIL_ENCRYPTION</label>
                            <select name="mail_encryption" disabled>
                                <option value="tls" {{ $settings->mail_encryption === 'tls' ? 'selected' : '' }}>tls</option>
                                <option value="ssl" {{ $settings->mail_encryption === 'ssl' ? 'selected' : '' }}>ssl</option>
                                <option value="none" {{ is_null($settings->mail_encryption) ? 'selected' : '' }}>none</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label>MAIL_USERNAME</label>
                            <input type="text" name="mail_username" value="{{ $settings->mail_username }}" dir="ltr" disabled>
                        </div>
                        <div class="input-group">
                            <label>MAIL_PASSWORD</label>
                            <input type="text" name="mail_password" value="{{ $settings->mail_password }}" dir="ltr" disabled>
                        </div>
                        <div class="input-group">
                            <label>MAIL_FROM_ADDRESS</label>
                            <input type="email" name="mail_from_address" value="{{ $settings->mail_from_address }}" dir="ltr" disabled>
                        </div>
                        <div class="input-group">
                            <label>MAIL_FROM_NAME</label>
                            <input type="text" name="mail_from_name" value="{{ $settings->mail_from_name }}" disabled>
                        </div>
                    </div>

                    <div class="toolbar">
                        <button type="button" class="btn btn-edit" data-edit-toggle>فك التعديل</button>
                        <button type="submit" class="btn btn-save" data-save-btn disabled>حفظ هذا القسم</button>
                    </div>

                    <div class="inline-msg" data-inline-msg></div>
                </form>
            </div>
        </div>
        {{-- قسم تتبع المهندسين --}}
        <div class="section-card" data-card>
            <div class="section-head">
                <div class="section-title-wrap">
                    <svg class="section-icon" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 1 1 18 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                    <h2 class="section-title">برنامج تتبع المهندس</h2>
                </div>
                <button type="button" class="collapse-btn" data-collapse>فتح القسم</button>
            </div>

            <div class="section-body">
                <form action="{{ route('settings.update') }}" method="POST" class="ajax-section-form" data-section-form>
                    @csrf
                    <input type="hidden" name="section" value="tracking_settings">

                    <div class="section-help">عند التفعيل: يظهر موقع كل مهندس على خريطة الإدارة ويُطلب تشغيل الموقع للمهندس عند أول دخول.</div>

                    <div class="toggle-row" style="margin-top:4px;">
                        <div>
                            <div style="font-size:13px; font-weight:900; color:#0f172a;">تفعيل تتبع المهندسين</div>
                            <div style="font-size:11px; font-weight:700; color:#64748b;">إيقاف هذا الخيار يعطل التتبع والخريطة بالكامل.</div>
                        </div>
                        <input type="checkbox" name="engineer_tracking_enabled" value="1" {{ $settings->engineer_tracking_enabled ? 'checked' : '' }} style="width:20px; height:20px; accent-color:#2563eb;" disabled>
                    </div>

                    <div class="section-help" style="margin-top: 10px;">
                        التفعيل التلقائي يعتمد على الجدول اليومي. يوم الجمعة يُعامل كإجازة عند تفعيل الخيار أدناه.
                    </div>

                    <div class="input-grid">
                        <div class="input-group">
                            <label>وقت بداية تتبع المهندسين (يوميًا)</label>
                            <input type="time" name="tracking_schedule_start" value="{{ $trackingScheduleStart ?? '08:00' }}" required dir="ltr" disabled>
                        </div>
                        <div class="input-group">
                            <label>وقت نهاية تتبع المهندسين (يوميًا)</label>
                            <input type="time" name="tracking_schedule_end" value="{{ $trackingScheduleEnd ?? '17:00' }}" required dir="ltr" disabled>
                        </div>
                    </div>

                    <div class="toggle-row">
                        <div>
                            <div style="font-size:13px; font-weight:900; color:#0f172a;">استثناء يوم الجمعة</div>
                            <div style="font-size:11px; font-weight:700; color:#64748b;">عند التفعيل: يتم إيقاف التتبع التلقائي يوم الجمعة بالكامل.</div>
                        </div>
                        <input type="checkbox" name="tracking_friday_off" value="1" {{ ($trackingFridayOff ?? true) ? 'checked' : '' }} style="width:20px; height:20px; accent-color:#2563eb;" disabled>
                    </div>

                    <div class="toolbar">
                        <button type="button" class="btn btn-edit" data-edit-toggle>فك التعديل</button>
                        <button type="submit" class="btn btn-save" data-save-btn disabled>حفظ هذا القسم</button>
                    </div>

                    <div class="inline-msg" data-inline-msg></div>
                </form>
            </div>
        </div>

        </div>{{-- end left col --}}

        <div class="settings-col">
        <div class="section-card" data-card>
            <div class="section-head">
                <div class="section-title-wrap">
                    <svg class="section-icon" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c1.5-4 5-6 8-6s6.5 2 8 6"/></svg>
                    <h2 class="section-title">حسابي</h2>
                </div>
                <button type="button" class="collapse-btn" data-collapse>فتح القسم</button>
            </div>

            <div class="section-body">
                <form action="{{ route('settings.update') }}" method="POST" class="ajax-section-form" data-section-form>
                    @csrf
                    <input type="hidden" name="section" value="account_profile">

                    <div class="section-help">يمكنك تعديل اسم الشركة من هنا، بينما بيانات التفعيل للعرض فقط.</div>

                    <div class="input-grid" style="margin-bottom: 10px;">
                        <div class="input-group" style="grid-column: 1 / -1; margin-bottom: 0;">
                            <label>اسم الشركة</label>
                            <input type="text" name="company_name" value="{{ $settings->company_name }}" placeholder="اكتب اسم الشركة" maxlength="255" disabled>
                        </div>
                    </div>

                    @php
                        $generateLimit = (int) ($settings->email_assistant_generate_limit ?? 100);
                        $generateUsed = (int) ($settings->email_assistant_generate_used ?? 0);
                        $generateRemaining = max(0, $generateLimit - $generateUsed);
                    @endphp

                    <div class="account-grid">
                        <div class="account-item">
                            <div class="account-k">عدد رسائل التوليد المتاحة</div>
                            <div class="account-v" dir="ltr">{{ $generateLimit }}</div>
                        </div>

                        <div class="account-item">
                            <div class="account-k">المتبقي من رسائل التوليد</div>
                            <div class="account-v" dir="ltr">{{ $generateRemaining }}</div>
                        </div>

                        <div class="account-item">
                            <div class="account-k">حالة التفعيل</div>
                            @if($activeLicense)
                                <span class="status-pill ok">نشط</span>
                            @else
                                <span class="status-pill err">غير نشط</span>
                            @endif
                        </div>

                        <div class="account-item">
                            <div class="account-k">كود التفعيل الحالي</div>
                            <div class="account-v" dir="ltr">{{ $activeLicense?->code?->code ?: 'لا يوجد كود نشط' }}</div>
                        </div>

                        <div class="account-item">
                            <div class="account-k">المتبقي</div>
                            <div class="account-v">{{ $activeLicense ? ($remainingDays . ' يوم / ' . $remainingHours . ' ساعة') : '0 يوم / 0 ساعة' }}</div>
                        </div>

                        <div class="account-item">
                            <div class="account-k">تاريخ انتهاء الترخيص</div>
                            <div class="account-v" dir="ltr">{{ $activeLicense?->expires_at?->format('Y-m-d H:i') ?: 'غير متاح' }}</div>
                        </div>
                    </div>

                    <div class="toolbar">
                        <button type="button" class="btn btn-edit" data-edit-toggle>فك التعديل</button>
                        <button type="submit" class="btn btn-save" data-save-btn disabled>حفظ هذا القسم</button>
                    </div>

                    <div class="inline-msg" data-inline-msg></div>
                </form>
            </div>
        </div>

        <div class="section-card" data-card>
            <div class="section-head">
                <div class="section-title-wrap">
                    <svg class="section-icon" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 7h-9"/><path d="M14 17H5"/><circle cx="17" cy="17" r="3"/><circle cx="7" cy="7" r="3"/></svg>
                    <h2 class="section-title">تفعيل الامتيازات</h2>
                </div>
                <button type="button" class="collapse-btn" data-collapse>فتح القسم</button>
            </div>

            <div class="section-body">
                <form action="{{ route('settings.update') }}" method="POST" class="ajax-section-form" data-section-form>
                    @csrf
                    <input type="hidden" name="section" value="feature_privileges">

                    <div class="section-help">تحكم بظهور المزايا المتقدمة داخل النظام.</div>

                    @if(!$hasLearnBotColumn)
                        <div class="mail-note" style="background:#fef2f2;border-color:#fecaca;color:#991b1b;">ميزة امتيازات النظام تحتاج تحديث قاعدة البيانات أولاً. نفّذ: php artisan migrate</div>
                    @endif

                    <div class="toggle-row" style="margin-top:4px;">
                        <div>
                            <div style="font-size:13px; font-weight:900; color:#0f172a;">تفعيل البوت التعليمي</div>
                            <div style="font-size:11px; font-weight:700; color:#64748b;">عند الإيقاف: يختفي رابط البوت من القائمة ويُمنع فتح الصفحة مباشرة.</div>
                        </div>
                        <input type="checkbox" name="learn_bot_enabled" value="1" {{ $settings->learn_bot_enabled ? 'checked' : '' }} style="width:20px; height:20px; accent-color:#2563eb;" disabled>
                    </div>

                    <div class="toolbar">
                        <button type="button" class="btn btn-edit" data-edit-toggle>فك التعديل</button>
                        <button type="submit" class="btn btn-save" data-save-btn disabled>حفظ هذا القسم</button>
                    </div>

                    <div class="inline-msg" data-inline-msg></div>
                </form>
            </div>
        </div>

        <div class="section-card" data-card>
            <div class="section-head">
                <div class="section-title-wrap">
                    <svg class="section-icon" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                    <h2 class="section-title">قسم الصور</h2>
                </div>
                <button type="button" class="collapse-btn" data-collapse>فتح القسم</button>
            </div>

            <div class="section-body">
                <form action="{{ route('settings.update') }}" method="POST" class="ajax-section-form" data-section-form enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="section" value="images_settings">

                    <div class="section-help">تحميل شعار أو صورة تظهر في جميع صفحات التطبيق (حد أقصى 2MB).</div>

                    @if($settings->logo_url)
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px; margin-bottom: 12px;">
                        <div style="font-size: 12px; color: #64748b; font-weight: 700; margin-bottom: 8px;">الصورة الحالية:</div>
                        <img src="{{ $settings->logo_url }}" alt="Logo" style="max-height: 100px; max-width: 100%; border-radius: 6px;">
                    </div>
                    @endif

                    <div class="input-group">
                        <label>تحميل صورة جديدة</label>
                        <input type="file" name="logo_file" accept="image/jpeg,image/png,image/gif,image/webp" disabled>
                    </div>

                    <hr style="border: 0; border-top: 1px dashed #e2e8f0; margin: 12px 0 14px;">

                    <div class="section-help">صورة الخلفية (يمكن استبدال الحالية أو حذفها).</div>

                    <div class="input-group">
                        <label>تحميل خلفية جديدة</label>
                        <input type="file" name="background_file" accept="image/jpeg,image/png,image/gif,image/webp" disabled>
                    </div>

                    @php
                        $hasCustomBackground = !empty($settings->background_url);
                        $currentBackgroundUrl = $settings->background_url ?: asset('images/bg.png');
                    @endphp

                    <div class="image-table-wrap">
                        <table class="image-table">
                            <thead>
                                <tr>
                                    <th style="width: 90px;">المعاينة</th>
                                    <th>الملف الحالي</th>
                                    <th style="width: 210px;">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <img class="image-thumb" src="{{ $currentBackgroundUrl }}" alt="Background">
                                    </td>
                                    <td>
                                        @if($hasCustomBackground)
                                            {{ $settings->background_image ?? basename($settings->resolved_background_path ?? '') }}
                                        @else
                                            الصورة الافتراضية (images/bg.png)
                                        @endif
                                    </td>
                                    <td>
                                        <div class="image-actions">
                                            <a class="btn btn-view" href="{{ $currentBackgroundUrl }}" target="_blank" rel="noopener">مشاهدة</a>
                                            @if($hasCustomBackground)
                                                <button type="button" class="btn btn-danger" data-delete-background disabled>حذف الصورة</button>
                                            @else
                                                <span style="font-size:12px; color:#94a3b8; font-weight:800;">لا يمكن حذف الافتراضية</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <input type="hidden" name="delete_background" value="0" data-delete-background-input>

                    <div class="toolbar">
                        <button type="button" class="btn btn-edit" data-edit-toggle>فك التعديل</button>
                        <button type="submit" class="btn btn-save" data-save-btn disabled>حفظ هذا القسم</button>
                    </div>

                    <div class="inline-msg" data-inline-msg></div>
                </form>
            </div>
        </div>

        <div class="section-card" data-card>
            <div class="section-head">
                <div class="section-title-wrap">
                    <svg class="section-icon" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
                    <h2 class="section-title">تقسيم المساحة</h2>
                </div>
                <button type="button" class="collapse-btn" data-collapse>فتح القسم</button>
            </div>

            <div class="section-body">
                <div class="storage-box">
                    <div class="storage-head">
                        <div style="font-size: 13px; font-weight: 800; color: rgba(255,255,255,.88);">المحجوز والمتبقي من إجمالي {{ $quotaStats['total_human'] ?? '50 GB' }}</div>
                        <div class="storage-pill">{{ $quotaStats['usage_percentage'] ?? 0 }}%</div>
                    </div>

                    <div class="storage-track">
                        <div class="storage-bar" style="width: {{ $quotaStats['usage_percentage'] ?? 0 }}%;"></div>
                    </div>

                    <div class="storage-grid">
                        <div class="storage-mini">
                            <div class="k">المحجوز</div>
                            <div class="v">{{ $quotaStats['used_human'] ?? '0 B' }}</div>
                        </div>
                        <div class="storage-mini">
                            <div class="k">المتبقي</div>
                            <div class="v">{{ $quotaStats['remaining_human'] ?? '50 GB' }}</div>
                        </div>
                        <div class="storage-mini">
                            <div class="k">الإجمالي</div>
                            <div class="v">{{ $quotaStats['total_human'] ?? '50 GB' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>{{-- end right col --}}
    </div>{{-- end settings-grid --}}
</div>{{-- end settings-page --}}

<script>
    (function () {
        const cards = document.querySelectorAll('[data-card]');
        const toast = document.getElementById('globalToast');

        function showToast(type, msg) {
            toast.className = 'global-toast ' + type;
            toast.textContent = msg;
            clearTimeout(window.settingsToastTimer);
            window.settingsToastTimer = setTimeout(() => {
                toast.className = 'global-toast';
                toast.textContent = '';
            }, 2800);
        }

        function setFormEditing(form, editable) {
            const controls = form.querySelectorAll('input, select, textarea');
            controls.forEach(el => {
                if (el.name === '_token' || el.name === 'section') return;
                if (el.dataset.deleteBackgroundInput !== undefined) return;
                el.disabled = !editable;
            });

            const saveBtn = form.querySelector('[data-save-btn]');
            const editBtn = form.querySelector('[data-edit-toggle]');
            const deleteBgBtn = form.querySelector('[data-delete-background]');

            if (saveBtn) saveBtn.disabled = !editable;
            if (editBtn) editBtn.textContent = editable ? 'إلغاء التعديل' : 'فك التعديل';
            if (deleteBgBtn) deleteBgBtn.disabled = !editable;
            form.dataset.editing = editable ? '1' : '0';
        }

        function showInline(form, type, msg) {
            const box = form.querySelector('[data-inline-msg]');
            if (!box) return;
            box.className = 'inline-msg ' + type;
            box.innerHTML = msg;
        }

        cards.forEach(card => {
            const collapseBtn = card.querySelector('[data-collapse]');
            const form = card.querySelector('[data-section-form]');

            if (collapseBtn) {
                collapseBtn.addEventListener('click', function () {
                    card.classList.toggle('is-open');
                    this.textContent = card.classList.contains('is-open') ? 'طي القسم' : 'فتح القسم';
                });
            }

            if (!form) return;

            setFormEditing(form, false);

            const deleteBgBtn = form.querySelector('[data-delete-background]');
            const deleteBgInput = form.querySelector('[data-delete-background-input]');

            if (deleteBgBtn && deleteBgInput) {
                deleteBgBtn.addEventListener('click', function () {
                    if (form.dataset.editing !== '1') {
                        showInline(form, 'err', 'يجب الضغط على "فك التعديل" أولًا.');
                        return;
                    }

                    deleteBgInput.value = '1';
                    showInline(form, 'ok', 'سيتم حذف صورة الخلفية عند الضغط على حفظ هذا القسم.');
                });
            }

            const editBtn = form.querySelector('[data-edit-toggle]');
            if (editBtn) {
                editBtn.addEventListener('click', function () {
                    const editing = form.dataset.editing === '1';
                    setFormEditing(form, !editing);
                    if (deleteBgInput) deleteBgInput.value = '0';
                    showInline(form, '', '');
                });
            }

            form.addEventListener('submit', async function (e) {
                e.preventDefault();

                if (form.dataset.editing !== '1') {
                    showInline(form, 'err', 'يجب الضغط على "فك التعديل" أولًا.');
                    return;
                }

                const saveBtn = form.querySelector('[data-save-btn]');
                if (saveBtn) {
                    saveBtn.disabled = true;
                    saveBtn.textContent = 'جارٍ الحفظ...';
                }

                const data = new FormData(form);

                if (data.get('section') === 'mail_settings' && !form.querySelector('input[name="mail_enabled"]').checked) {
                    data.set('mail_enabled', '0');
                }

                if (data.get('section') === 'tracking_settings' && !form.querySelector('input[name="engineer_tracking_enabled"]').checked) {
                    data.set('engineer_tracking_enabled', '0');
                }

                if (data.get('section') === 'tracking_settings') {
                    const fridayOffInput = form.querySelector('input[name="tracking_friday_off"]');
                    if (fridayOffInput && !fridayOffInput.checked) {
                        data.set('tracking_friday_off', '0');
                    }
                }

                if (data.get('section') === 'feature_privileges' && !form.querySelector('input[name="learn_bot_enabled"]').checked) {
                    data.set('learn_bot_enabled', '0');
                }

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        body: data
                    });

                    const json = await response.json();

                    if (!response.ok) {
                        if (json.errors) {
                            const lines = Object.values(json.errors).flat().map(v => '• ' + v).join('<br>');
                            showInline(form, 'err', lines);
                            showToast('err', 'فشل حفظ القسم');
                        } else {
                            showInline(form, 'err', json.message || 'حدث خطأ أثناء الحفظ.');
                            showToast('err', 'فشل حفظ القسم');
                        }
                        return;
                    }

                    showInline(form, 'ok', json.message || 'تم الحفظ بنجاح ✓');
                    showToast('ok', json.message || 'تم الحفظ بنجاح ✓');
                    setFormEditing(form, false);
                    if (deleteBgInput) deleteBgInput.value = '0';
                } catch (error) {
                    showInline(form, 'err', 'تعذر الاتصال بالخادم. حاول مرة أخرى.');
                    showToast('err', 'تعذر الاتصال بالخادم');
                } finally {
                    if (saveBtn) {
                        saveBtn.textContent = 'حفظ هذا القسم';
                        saveBtn.disabled = form.dataset.editing !== '1';
                    }
                }
            });
        });
    })();
</script>
@endsection
