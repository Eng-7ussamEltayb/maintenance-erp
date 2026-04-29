@extends('layouts.app')

@section('content')
<style>
    .contact-page { width: 100%; max-width: none; margin: 0; padding: 6px 2px 20px; }
    .contact-hero {
        border-radius: 18px; padding: 22px; margin-bottom: 14px; border: 1px solid #1e293b;
        background: radial-gradient(circle at 15% 15%, rgba(59, 130, 246, .18), transparent 34%), radial-gradient(circle at 85% 85%, rgba(239, 68, 68, .18), transparent 34%), linear-gradient(140deg, #0f172a, #1e293b);
        color: #fff; box-shadow: 0 16px 34px rgba(15, 23, 42, .2);
    }
    .contact-hero-title { margin: 0 0 6px; font-size: 30px; font-weight: 900; }
    .contact-hero-subtitle { margin: 0; color: #cbd5e1; font-size: 14px; line-height: 1.9; font-weight: 700; max-width: 940px; }
    .contact-layout { display: grid; grid-template-columns: .95fr 1.4fr; gap: 14px; align-items: start; }
    .contact-panel { border: 1px solid #e2e8f0; border-radius: 14px; background: #fff; box-shadow: 0 4px 12px rgba(15, 23, 42, .06); overflow: hidden; }
    .panel-head { border-bottom: 1px solid #e2e8f0; background: #f8fafc; padding: 13px 14px; }
    .panel-title { margin: 0; color: #0f172a; font-size: 16px; font-weight: 900; }
    .panel-body { padding: 14px; }
    .status-alert { border-radius: 10px; padding: 10px 12px; margin-bottom: 12px; font-size: 13px; font-weight: 800; }
    .status-alert.success { background: #ecfdf5; border: 1px solid #86efac; color: #166534; }
    .status-alert.error { background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; }
    .status-alert.warn { background: #fffbeb; border: 1px solid #fde68a; color: #92400e; }
    .contact-items { display: flex; flex-direction: column; gap: 9px; margin-bottom: 12px; }
    .contact-item { border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px; display: flex; gap: 10px; align-items: flex-start; background: #f8fafc; }
    .contact-item-icon { width: 34px; height: 34px; border-radius: 10px; background: #dbeafe; color: #1d4ed8; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 14px; }
    .contact-item-label { margin: 0 0 2px; color: #64748b; font-size: 11px; font-weight: 800; }
    .contact-item-value { margin: 0; color: #0f172a; font-size: 13px; font-weight: 900; line-height: 1.7; word-break: break-word; }
    .contact-item-value a { color: #1d4ed8; text-decoration: none; }
    .social-row { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px; }
    .social-btn { border: 1px solid #dbeafe; background: #eff6ff; color: #1d4ed8; border-radius: 8px; padding: 7px 10px; font-size: 12px; font-weight: 800; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
    .social-btn:hover { background: #dbeafe; }
    .contact-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .form-group { display: flex; flex-direction: column; gap: 5px; }
    .form-group.full { grid-column: 1 / -1; }
    .form-label { color: #334155; font-size: 12px; font-weight: 800; }
    .form-input, .form-textarea { border: 1px solid #cbd5e1; border-radius: 10px; background: #fff; color: #0f172a; font-size: 13px; font-weight: 700; padding: 10px 11px; outline: none; transition: border-color .18s, box-shadow .18s; }
    .form-input:focus, .form-textarea:focus { border-color: #60a5fa; box-shadow: 0 0 0 3px rgba(96, 165, 250, .18); }
    .form-textarea { min-height: 165px; resize: vertical; line-height: 1.9; }
    .field-error { color: #b91c1c; font-size: 11px; font-weight: 800; }
    .form-actions { margin-top: 12px; display: flex; justify-content: flex-start; align-items: center; gap: 10px; }
    .send-btn { border: 1px solid #1d4ed8; background: linear-gradient(135deg, #1d4ed8, #1e40af); color: #fff; border-radius: 10px; padding: 10px 16px; font-size: 13px; font-weight: 900; cursor: pointer; box-shadow: 0 6px 16px rgba(37, 99, 235, .24); }
    .send-btn:hover { opacity: .92; }
    .recipient-note { color: #475569; font-size: 12px; font-weight: 700; }
    .messages-table-card { margin-top:14px; border:1px solid #e2e8f0; border-radius:14px; background:#fff; box-shadow:0 4px 12px rgba(15,23,42,.06); overflow:hidden; }
    .messages-table-head { border-bottom:1px solid #e2e8f0; background:#f8fafc; padding:13px 14px; font-size:16px; font-weight:900; color:#0f172a; }
    .messages-table { width:100%; border-collapse:collapse; }
    .messages-table th, .messages-table td { padding:12px 14px; border-bottom:1px solid #f1f5f9; text-align:right; font-size:13px; }
    .messages-table th { color:#64748b; font-weight:900; }
    .badge-status { display:inline-flex; align-items:center; border-radius:999px; padding:5px 10px; font-size:11px; font-weight:900; background:#ecfdf5; color:#166534; }
    @media (max-width: 1080px) { .contact-layout { grid-template-columns: 1fr; } }
    @media (max-width: 700px) { .contact-form-grid { grid-template-columns: 1fr; } .contact-hero-title { font-size: 24px; } }
</style>

@php
    $hasSocial = $owner->website || $owner->facebook || $owner->twitter || $owner->instagram || $owner->linkedin;
@endphp

<div class="contact-page">
    <section class="contact-hero">
        <h1 class="contact-hero-title">تواصل معنا</h1>

    </section>

    @if(session('success'))
        <div class="status-alert success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="status-alert error">{{ session('error') }}</div>
    @endif

    <div class="contact-layout">
        <section class="contact-panel">
            <div class="panel-head">
                <h2 class="panel-title">بيانات التواصل</h2>
            </div>
            <div class="panel-body">
                <div class="contact-items">
                    <div class="contact-item"><div class="contact-item-icon"><i class="fa-solid fa-building"></i></div><div><p class="contact-item-label">اسم الجهة</p><p class="contact-item-value">{{ $owner->name ?: 'لم يتم تحديد اسم الجهة بعد' }}</p></div></div>
                    <div class="contact-item"><div class="contact-item-icon"><i class="fa-solid fa-envelope"></i></div><div><p class="contact-item-label">البريد الإلكتروني</p><p class="contact-item-value">@if($owner->email)<a href="mailto:{{ $owner->email }}">{{ $owner->email }}</a>@else غير متوفر @endif</p></div></div>
                    <div class="contact-item"><div class="contact-item-icon"><i class="fa-solid fa-phone"></i></div><div><p class="contact-item-label">الهاتف</p><p class="contact-item-value">@if($owner->phone)<a href="tel:{{ $owner->phone }}">{{ $owner->phone }}</a>@else غير متوفر @endif</p></div></div>
                    <div class="contact-item"><div class="contact-item-icon"><i class="fa-solid fa-comments"></i></div><div><p class="contact-item-label">واتساب</p><p class="contact-item-value">@if($owner->whatsapp)<a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $owner->whatsapp) }}" target="_blank">{{ $owner->whatsapp }}</a>@else غير متوفر @endif</p></div></div>
                    <div class="contact-item"><div class="contact-item-icon"><i class="fa-solid fa-location-dot"></i></div><div><p class="contact-item-label">العنوان</p><p class="contact-item-value">{{ $owner->address ?: 'غير متوفر' }}</p></div></div>
                    <div class="contact-item"><div class="contact-item-icon"><i class="fa-regular fa-clock"></i></div><div><p class="contact-item-label">ساعات العمل</p><p class="contact-item-value">{{ $owner->working_hours ?: 'غير متوفر' }}</p></div></div>
                </div>

                @if($hasSocial)
                    <div class="social-row">
                        @if($owner->website)<a class="social-btn" target="_blank" href="{{ $owner->website }}"><i class="fa-solid fa-globe"></i> الموقع</a>@endif
                        @if($owner->facebook)<a class="social-btn" target="_blank" href="{{ $owner->facebook }}"><i class="fa-brands fa-facebook-f"></i> فيسبوك</a>@endif
                        @if($owner->twitter)<a class="social-btn" target="_blank" href="{{ $owner->twitter }}"><i class="fa-brands fa-x-twitter"></i> X</a>@endif
                        @if($owner->instagram)<a class="social-btn" target="_blank" href="{{ $owner->instagram }}"><i class="fa-brands fa-instagram"></i> انستغرام</a>@endif
                        @if($owner->linkedin)<a class="social-btn" target="_blank" href="{{ $owner->linkedin }}"><i class="fa-brands fa-linkedin-in"></i> لينكدإن</a>@endif
                    </div>
                @endif
            </div>
        </section>

        <section class="contact-panel">
            <div class="panel-head">
                <h2 class="panel-title">حفظ رسالة تواصل</h2>
            </div>
            <div class="panel-body">
                <form action="{{ route('contact.send') }}" method="POST" novalidate>
                    @csrf
                    <div class="contact-form-grid">
                        <div class="form-group">
                            <label class="form-label">الاسم</label>
                            <input class="form-input" type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" placeholder="اكتب اسمك">
                            @error('name') <div class="field-error">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">البريد الإلكتروني</label>
                            <input class="form-input" type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" placeholder="name@example.com">
                            @error('email') <div class="field-error">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">رقم الجوال (اختياري)</label>
                            <input class="form-input" type="text" name="phone" value="{{ old('phone') }}" placeholder="+9665xxxxxxx">
                            @error('phone') <div class="field-error">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">عنوان الرسالة</label>
                            <input class="form-input" type="text" name="subject" value="{{ old('subject') }}" placeholder="موضوع الرسالة">
                            @error('subject') <div class="field-error">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group full">
                            <label class="form-label">محتوى الرسالة</label>
                            <textarea class="form-textarea" name="message" placeholder="اكتب تفاصيل رسالتك هنا...">{{ old('message') }}</textarea>
                            @error('message') <div class="field-error">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="form-actions">
                        <button class="send-btn" type="submit">حفظ الرسالة</button>

                    </div>
                </form>
            </div>
        </section>
    </div>

    <div class="messages-table-card">
        <div class="messages-table-head">آخر الرسائل المحفوظة</div>
        <div style="overflow:auto;">
            <table class="messages-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>العنوان</th>
                        <th>الرسالة</th>
                        <th>الحالة</th>
                        <th>التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $msg)
                        <tr>
                            <td>{{ $msg->id }}</td>
                            <td>{{ $msg->name }}</td>
                            <td>{{ $msg->subject }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($msg->message, 120) }}</td>
                            <td><span class="badge-status">{{ $msg->status === 'new' ? 'جديدة' : $msg->status }}</span></td>
                            <td>{{ $msg->created_at?->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; color:#64748b; font-weight:800;">لا توجد رسائل محفوظة حالياً.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

