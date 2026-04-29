@extends('layouts.app')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap');
    .email-page, .email-page * { font-family: 'Cairo', sans-serif !important; }
    :root {
        --red-main: #e62b2b;
        --blue-main: #2563eb;
        --green-main: #16a34a;
        --orange-main: #ea580c;
        --border-color: #e2e8f0;
    }
    .email-page {
        width: 100%; max-width: 100%;
        margin: 0; padding: 18px 12px 28px;
        color: #0f172a;
    }

    /* ─── Hero ─── */
    .hero-card {
        border-radius: 16px; padding: 20px;
        background: radial-gradient(circle at 12% 10%, rgba(37,99,235,.16), transparent 34%),
                    radial-gradient(circle at 88% 84%, rgba(225,29,72,.14), transparent 32%),
                    linear-gradient(140deg, #0f172a 0%, #1e293b 100%);
        border: 1px solid #1e293b;
        box-shadow: 0 16px 32px rgba(2,6,23,.24);
        margin-bottom: 18px;
        display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;
    }
    .hero-text-wrap { flex: 1 1 220px; }
    .hero-title {
        font-size: 20px; font-weight: 900; color: #f1f5f9; margin: 0 0 4px;
        display: flex; align-items: center; gap: 8px;
    }
    .hero-title svg { color: #60a5fa; flex-shrink: 0; }
    .hero-sub { font-size: 12px; font-weight: 700; color: #94a3b8; margin: 0; }
    .hero-badge {
        background: rgba(37,99,235,.22); border: 1px solid rgba(96,165,250,.35);
        border-radius: 8px; padding: 6px 12px;
        font-size: 11px; font-weight: 900; color: #93c5fd;
    }

    /* ─── Stats ─── */
    .stat-grid {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
        gap: 10px; margin-bottom: 18px;
    }
    .stat-card {
        background: #fff; border: 1px solid var(--border-color); border-radius: 12px;
        padding: 14px; display: flex; align-items: center; gap: 10px;
        box-shadow: 0 2px 6px rgba(0,0,0,.04);
    }
    .stat-icon-wrap {
        width: 38px; height: 38px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .stat-info .stat-val { font-size: 17px; font-weight: 900; color: #0f172a; display: block; }
    .stat-info .stat-lbl { font-size: 10px; font-weight: 700; color: #64748b; display: block; }

    /* ─── Alert ─── */
    .alert-box {
        border-radius: 10px; padding: 12px 14px; margin-bottom: 16px;
        font-size: 12px; font-weight: 800; display: flex; align-items: center; gap: 8px;
    }
    .alert-box.danger { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; }
    .alert-box.warning { background: #fffbeb; border: 1px solid #fde68a; color: #d97706; }
    .alert-box.info    { background: #eff6ff; border: 1px solid #bfdbfe; color: #2563eb; }
    .alert-box.success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; }
    .alert-box svg { flex-shrink: 0; }

    /* ─── Main Grid ─── */
    .main-grid {
        display: grid; grid-template-columns: 1fr 1fr; gap: 14px;
    }
    @media (max-width: 800px) { .main-grid { grid-template-columns: 1fr; } }

    /* ─── Panel ─── */
    .panel {
        background: #fff; border: 1px solid var(--border-color); border-radius: 14px;
        box-shadow: 0 2px 8px rgba(0,0,0,.05); overflow: hidden;
    }
    .panel-head {
        display: flex; align-items: center; gap: 8px;
        padding: 13px 16px; border-bottom: 1px solid var(--border-color);
        background: #f8fafc;
    }
    .panel-head svg { color: var(--blue-main); }
    .panel-head h3 { margin: 0; font-size: 13px; font-weight: 900; color: #0f172a; }
    .panel-head .badge-count {
        margin-right: auto; background: var(--blue-main); color: #fff;
        border-radius: 6px; padding: 2px 8px; font-size: 10px; font-weight: 900;
    }
    .panel-body { padding: 16px; }

    /* ─── Form ─── */
    .field-group { margin-bottom: 13px; }
    .field-group label {
        display: block; font-size: 11px; font-weight: 900; color: #374151; margin-bottom: 5px;
    }
    .field-group input,
    .field-group textarea,
    .field-group select {
        width: 100%; border: 1.5px solid var(--border-color); border-radius: 8px;
        padding: 9px 11px; font-size: 12px; font-weight: 700; color: #0f172a;
        background: #fff; transition: border-color .2s; outline: none;
        font-family: 'Cairo', sans-serif !important;
        box-sizing: border-box;
    }
    .field-group input:focus,
    .field-group textarea:focus,
    .field-group select:focus { border-color: var(--blue-main); box-shadow: 0 0 0 3px rgba(37,99,235,.08); }
    .field-group textarea { resize: vertical; min-height: 90px; }
    .field-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    @media (max-width: 500px) { .field-grid-2 { grid-template-columns: 1fr; } }

    /* ─── Buttons ─── */
    .btn-primary {
        width: 100%; padding: 11px; border: none; border-radius: 8px; cursor: pointer;
        font-size: 13px; font-weight: 900; color: #fff;
        background: linear-gradient(135deg, #1d4ed8, #2563eb);
        box-shadow: 0 4px 12px rgba(37,99,235,.3); transition: transform .15s, box-shadow .15s;
        display: flex; align-items: center; justify-content: center; gap: 7px;
        font-family: 'Cairo', sans-serif !important;
    }
    .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(37,99,235,.4); }
    .btn-primary:active { transform: translateY(0); }
    .btn-primary:disabled { background: #94a3b8; box-shadow: none; cursor: not-allowed; transform: none; }

    .btn-success {
        width: 100%; padding: 11px; border: none; border-radius: 8px; cursor: pointer;
        font-size: 13px; font-weight: 900; color: #fff;
        background: linear-gradient(135deg, #15803d, #16a34a);
        box-shadow: 0 4px 12px rgba(22,163,74,.3); transition: transform .15s, box-shadow .15s;
        display: flex; align-items: center; justify-content: center; gap: 7px;
        font-family: 'Cairo', sans-serif !important;
    }
    .btn-success:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(22,163,74,.4); }
    .btn-success:disabled { background: #94a3b8; box-shadow: none; cursor: not-allowed; transform: none; }

    .btn-secondary {
        padding: 8px 16px; border: 1.5px solid var(--border-color); border-radius: 8px; cursor: pointer;
        font-size: 11px; font-weight: 900; color: #374151; background: #f8fafc;
        display: inline-flex; align-items: center; gap: 5px;
        font-family: 'Cairo', sans-serif !important; transition: background .15s;
    }
    .btn-secondary:hover { background: #f1f5f9; }

    /* ─── Result ─── */
    .result-area {
        background: #f8fafc; border: 1.5px solid var(--border-color); border-radius: 10px;
        padding: 14px; min-height: 180px; font-size: 13px; font-weight: 700; line-height: 1.9;
        color: #1e293b; white-space: pre-wrap; word-break: break-word;
        position: relative;
    }
    .result-area.loading { opacity: .5; pointer-events: none; }
    .result-placeholder { color: #94a3b8; font-size: 12px; font-weight: 700; }
    .result-toolbar {
        display: flex; gap: 8px; align-items: center; margin-top: 10px; flex-wrap: wrap;
    }

    /* ─── Spinner ─── */
    .spinner {
        display: inline-block; width: 16px; height: 16px; border-radius: 50%;
        border: 2px solid rgba(255,255,255,.4); border-top-color: #fff;
        animation: spin .7s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* ─── Waiting (Neesho) ─── */
    .waiting-wrap {
        display: flex; flex-direction: column; gap: 10px;
    }
    .waiting-line {
        height: 11px; border-radius: 999px;
        background: linear-gradient(90deg, #e2e8f0 20%, #f8fafc 50%, #e2e8f0 80%);
        background-size: 220% 100%;
        animation: shimmer 1.4s infinite linear;
    }
    .waiting-line.w1 { width: 92%; }
    .waiting-line.w2 { width: 74%; }
    .waiting-line.w3 { width: 84%; }
    .waiting-dots { display:flex; gap:6px; align-items:center; color:#64748b; font-size:12px; font-weight:800; }
    .waiting-dots span.dot {
        width: 7px; height: 7px; border-radius: 50%; background: #3b82f6;
        animation: bounce 1s infinite ease-in-out;
    }
    .waiting-dots span.dot:nth-child(2) { animation-delay: .15s; }
    .waiting-dots span.dot:nth-child(3) { animation-delay: .3s; }
    @keyframes shimmer { 0%{background-position: 200% 0;} 100%{background-position: -20% 0;} }
    @keyframes bounce { 0%,80%,100%{transform:scale(.8);opacity:.45;} 40%{transform:scale(1);opacity:1;} }

    /* ─── History ─── */
    .history-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 6px; }
    .history-item {
        border: 1px solid var(--border-color); border-radius: 10px; padding: 10px 12px;
        transition: background .15s; font-size: 11px; font-weight: 700;
        color: #374151; background:#fff;
    }
    .history-item:hover { background: #f8fafc; border-color: #bfdbfe; }
    .history-title { font-size: 12px; font-weight: 900; color:#0f172a; margin-bottom: 4px; }
    .history-preview { font-size: 11px; color:#475569; margin-bottom: 6px; }
    .history-meta { display:flex; align-items:center; justify-content:space-between; gap:8px; flex-wrap:wrap; }
    .history-item .hist-time { font-size: 10px; color: #94a3b8; }
    .history-empty { text-align: center; color: #94a3b8; font-size: 11px; font-weight: 700; padding: 20px 0; }

    .capsule-btn {
        border: 1px solid #cbd5e1;
        background: #fff;
        border-radius: 999px;
        padding: 4px 10px;
        font-size: 10px;
        font-weight: 900;
        cursor: pointer;
        color: #334155;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .capsule-btn:hover { background:#f8fafc; }
    .capsule-view { border-color:#bfdbfe; color:#1d4ed8; background:#eff6ff; }
    .capsule-delete { border-color:#fecaca; color:#b91c1c; background:#fef2f2; }
    .capsule-delete:hover { background:#fee2e2; }

    .history-actions-wrap { display:flex; align-items:center; min-height: 32px; }
    .history-actions-default, .history-actions-confirm { display:flex; align-items:center; gap:8px; }
    .history-actions-confirm {
        display:none;
        background:#fff1f2;
        border:1px solid #fecdd3;
        border-radius:999px;
        padding:4px 9px;
    }
    .hist-btn-action {
        width: 30px; height: 30px; border-radius: 8px; border: none; cursor: pointer;
        transition: all .2s ease; display:flex; align-items:center; justify-content:center;
    }
    .hist-btn-view { color:#2563eb; background:#eff6ff; border:1px solid #dbeafe; }
    .hist-btn-view:hover { background:#2563eb; color:#fff; transform: translateY(-1px); }
    .hist-btn-delete { color:#ef4444; background:#fef2f2; border:1px solid #fee2e2; }
    .hist-btn-delete:hover { background:#ef4444; color:#fff; transform: translateY(-1px); }
    .hist-btn-act {
        width: 26px; height: 26px; border:none; background:transparent; border-radius:8px;
        display:inline-flex; align-items:center; justify-content:center; cursor:pointer; transition:.2s;
    }
    .hist-btn-act.confirm-yes { color:#16a34a; }
    .hist-btn-act.confirm-yes:hover { background:#dcfce7; }
    .hist-btn-act.confirm-no { color:#64748b; }
    .hist-btn-act.confirm-no:hover { background:#f1f5f9; }

    /* ─── Char counter ─── */
    .char-row { display: flex; justify-content: flex-end; margin-top: 3px; }
    .char-count { font-size: 10px; font-weight: 700; color: #94a3b8; }
    .char-count.warn { color: #d97706; }

    /* ─── Divider ─── */
    .section-divider {
        height: 1px; background: var(--border-color); margin: 14px 0;
    }

    /* ─── Nisho Overlay (site style) ─── */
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
    .nisho-title { color: #0f172a; font-size: 16px !important; margin-bottom: 8px; font-weight: 900; }
    .nisho-sub { color: #64748b; font-size: 13px !important; margin-bottom: 12px; font-weight: 700; }
    .nisho-track {
        width: 100%; height: 8px; background: #eef2f7;
        border-radius: 999px; overflow: hidden; border: 1px solid #e2e8f0;
    }
    .nisho-bar {
        width: 0; height: 100%; border-radius: 999px;
        background: linear-gradient(90deg, #ef4444 0%, #b91c1c 100%);
        transition: width .15s linear;
    }
    .nisho-note { margin-top: 8px; color: #475569; font-size: 12px !important; font-weight: 800; }
    @keyframes nishoIn {
        from { opacity: 0; transform: translateY(6px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
</style>

<div class="email-page">

    {{-- ─── Hero ─── --}}
    <div class="hero-card">
        <div class="hero-text-wrap">
            <div class="hero-title">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                مساعد الإيميل الذكي
            </div>
            <p class="hero-sub">أنشئ رسائل إيميل احترافية وأرسلها مباشرة بمساعدة N8N والذكاء الاصطناعي</p>
        </div>
        @if($settings->company_name)
            <div class="hero-badge">🏢 {{ $settings->company_name }}</div>
        @endif
    </div>

    {{-- ─── Status Alerts ─── --}}
    @if(!$settings->email_assistant_enabled)
        <div class="alert-box warning">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            مساعد الإيميل غير مفعّل — يرجى تفعيله من <a href="{{ route('settings.index') }}" style="font-weight:900; color:inherit;">صفحة الإعدادات</a>
        </div>
    @endif
    @if(!$settings->n8n_webhook_url)
        <div class="alert-box danger">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            رابط N8N Webhook غير مُعيَّن — لن يعمل المساعد حتى يُحدَّد من <a href="{{ route('settings.index') }}" style="font-weight:900; color:inherit;">الإعدادات</a>
        </div>
    @endif
    @if(($settings->email_assistant_generate_used ?? 0) >= ($settings->email_assistant_generate_limit ?? 100))
        <div class="alert-box danger">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            تم استهلاك سعة رسائل التوليد بالكامل ({{ $settings->email_assistant_generate_limit ?? 100 }} / {{ $settings->email_assistant_generate_limit ?? 100 }})
        </div>
    @endif

    {{-- ─── Stats ─── --}}
    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-icon-wrap" style="background:#eff6ff;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </div>
            <div class="stat-info">
                <span class="stat-val" id="statCount">0</span>
                <span class="stat-lbl">رسائل مُولَّدة</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap" style="background:#f0fdf4;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2"><polyline points="22 2 15 22 11 13 2 9 22 2"/></svg>
            </div>
            <div class="stat-info">
                <span class="stat-val" id="statSent">0</span>
                <span class="stat-lbl">رسائل مُرسَلة</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap" style="background:#eef2ff;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4f46e5" stroke-width="2"><path d="M3 12h18"/><path d="M12 3v18"/><circle cx="12" cy="12" r="9"/></svg>
            </div>
            <div class="stat-info">
                <span class="stat-val" id="statPlanUsed">0/0</span>
                <span class="stat-lbl">المستخدم من السعة</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap" style="background:#ecfdf5;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
            </div>
            <div class="stat-info">
                <span class="stat-val" id="statPlanRemaining">0</span>
                <span class="stat-lbl">المتبقي من السعة</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap" style="background:#fefce8;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ca8a04" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="stat-info">
                <span class="stat-val" id="statTime">--</span>
                <span class="stat-lbl">آخر استخدام</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap" style="background:{{ $settings->email_assistant_enabled && $settings->n8n_webhook_url ? '#f0fdf4' : '#fef2f2' }};">
                @if($settings->email_assistant_enabled && $settings->n8n_webhook_url)
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                @else
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                @endif
            </div>
            <div class="stat-info">
                <span class="stat-val" style="font-size:13px;">{{ $settings->email_assistant_enabled && $settings->n8n_webhook_url ? 'جاهز' : 'غير جاهز' }}</span>
                <span class="stat-lbl">حالة N8N</span>
            </div>
        </div>
    </div>

    {{-- ─── Main ─── --}}
    <div class="main-grid">

        {{-- ─── Form Panel ─── --}}
        <div class="panel">
            <div class="panel-head">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                <h3>إنشاء رسالة جديدة</h3>
            </div>
            <div class="panel-body">
                <form id="emailForm" autocomplete="off">
                    <div class="field-group">
                        <label>📌 موضوع الرسالة <span style="color:#dc2626">*</span></label>
                        <input type="text" id="fSubject" placeholder="مثال: متابعة طلب الصيانة #1042" maxlength="150" required>
                        <div class="char-row"><span class="char-count" id="subjectCount">0/150</span></div>
                    </div>

                    <div class="field-group">
                        <label>💬 نص مساعد / السياق <span style="color:#dc2626">*</span></label>
                        <textarea id="fContext" placeholder="اكتب ملخص الموقف أو أي معلومات تريد تضمينها في الرسالة..." maxlength="800" required></textarea>
                        <div class="char-row"><span class="char-count" id="contextCount">0/800</span></div>
                    </div>

                    <div class="field-grid-2">
                        <div class="field-group">
                            <label>🌐 لغة الرسالة</label>
                            <select id="fLang">
                                <option value="ar">العربية</option>
                                <option value="en">الإنجليزية</option>
                                <option value="ar_en">ثنائي (عربي + إنجليزي)</option>
                            </select>
                        </div>
                        <div class="field-group">
                            <label>📋 نوع الرسالة</label>
                            <select id="fType">
                                <option value="new">رسالة جديدة</option>
                                <option value="reply">رد على رسالة</option>
                                <option value="followup">متابعة</option>
                                <option value="apology">اعتذار / تصحيح</option>
                                <option value="offer">عرض خدمات</option>
                            </select>
                        </div>
                    </div>

                    <div class="field-grid-2">
                        <div class="field-group">
                            <label>🎨 أسلوب الرسالة</label>
                            <select id="fTone">
                                <option value="formal">رسمي</option>
                                <option value="friendly">ودي ومهني</option>
                                <option value="neutral">محايد</option>
                                <option value="urgent">عاجل</option>
                            </select>
                        </div>
                        <div class="field-group">
                            <label>👤 اسم المستلم (اختياري)</label>
                            <input type="text" id="fRecipientName" placeholder="مثال: م. أحمد السعيد">
                        </div>
                    </div>

                    <div class="section-divider"></div>

                    <div class="field-group">
                        <label>📧 بريد المستلم (للإرسال المباشر)</label>
                        <input type="email" id="fRecipientEmail" placeholder="example@company.com" dir="ltr">
                    </div>

                    <button type="submit" class="btn-primary" id="generateBtn" {{ !$settings->email_assistant_enabled || !$settings->n8n_webhook_url || (($settings->email_assistant_generate_used ?? 0) >= ($settings->email_assistant_generate_limit ?? 100)) ? 'disabled' : '' }}>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                        توليد الرسالة بالذكاء الاصطناعي
                    </button>
                </form>
            </div>
        </div>

        {{-- ─── Result Panel ─── --}}
        <div class="panel">
            <div class="panel-head">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                <h3>الرسالة المقترحة</h3>
                <span class="badge-count" id="genBadge" style="display:none;">جديد</span>
            </div>
            <div class="panel-body">

                <div id="resultStatusArea"></div>

                <div class="result-area" id="resultArea">
                    <span class="result-placeholder" id="resultPlaceholder">
                        ستظهر الرسالة المُولَّدة هنا بعد الضغط على "توليد الرسالة"...
                    </span>
                </div>

                <div class="result-toolbar" id="resultToolbar" style="display:none;">
                    <button class="btn-secondary" id="copyBtn">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>
                        نسخ الرسالة
                    </button>
                    <button class="btn-secondary" id="editBtn">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        تعديل
                    </button>
                    <button class="btn-secondary" id="regenerateBtn">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/></svg>
                        إعادة توليد
                    </button>
                </div>

                <div id="sendSection" style="display:none; margin-top:14px;">
                    <div class="section-divider"></div>
                    <div class="field-group">
                        <label>✉️ بريد المستلم للإرسال</label>
                        <input type="email" id="sendEmail" placeholder="example@company.com" dir="ltr">
                    </div>
                    <div class="field-group">
                        <label>📌 موضوع الإيميل</label>
                        <input type="text" id="sendSubject" placeholder="موضوع الرسالة">
                    </div>
                    <button class="btn-success" id="sendBtn">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        إرسال مباشر
                    </button>
                    <div id="sendStatusArea" style="margin-top:10px;"></div>
                </div>
            </div>
        </div>

    </div>

    {{-- ─── History Panel ─── --}}
    <div class="panel" style="margin-top:14px;">
        <div class="panel-head">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <h3>سجل الرسائل المُولَّدة</h3>
            <div class="history-actions-wrap" style="margin-right:auto;">
                <div class="history-actions-default" id="clearHistoryDefault">
                    <button type="button" class="capsule-btn capsule-delete" id="clearHistoryToggleBtn" onclick="toggleClearHistoryConfirm(true)">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a1 1 0 011-1h4a1 1 0 011 1v2"/></svg>
                        مسح السجل
                    </button>
                </div>
                <div class="history-actions-confirm" id="clearHistoryConfirm">
                    <button type="button" class="hist-btn-act confirm-no" title="إلغاء" onclick="toggleClearHistoryConfirm(false)">
                        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                    <button type="button" class="hist-btn-act confirm-yes" title="تأكيد الحذف" onclick="clearHistoryNow()">
                        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                    </button>
                </div>
            </div>
        </div>
        <div class="panel-body">
            <ul class="history-list" id="historyList">
                <li class="history-empty" id="historyEmpty">لا يوجد سجل حتى الآن</li>
            </ul>
        </div>
    </div>

</div>

<div class="nisho-overlay" id="nishoOverlay">
    <div class="nisho-box">
        <h4 class="nisho-title" id="nishoTitle">جاري تنفيذ الطلب...</h4>
        <p class="nisho-sub" id="nishoSub">🌟 المرجو الانتظار... توليد الرسائل يأخذ بعض الوقت</p>
        <div class="nisho-track"><div class="nisho-bar" id="nishoBar"></div></div>
        <p class="nisho-note" id="nishoPercent">0%</p>
    </div>
</div>

<script>
const PROXY_URL    = @json(route('email.assistant.proxy'));
const CSRF_TOKEN   = @json(csrf_token());
const COMPANY_NAME = @json($settings->company_name ?? 'الشركة');
const IS_ENABLED   = @json($settings->email_assistant_enabled ?? false);
const HAS_WEBHOOK  = @json(!empty($settings->n8n_webhook_url));
const PLAN_LIMIT_DB = @json((int)($settings->email_assistant_generate_limit ?? 100));
const PLAN_USED_DB  = @json((int)($settings->email_assistant_generate_used ?? 0));

let generatedText  = '';
let generateCount  = PLAN_USED_DB;
let sentCount      = parseInt(localStorage.getItem('ea_sent')  || '0');
let history        = JSON.parse(localStorage.getItem('ea_history') || '[]');
history = Array.isArray(history) ? history : [];
let planLimit      = PLAN_LIMIT_DB;
let planUsed       = PLAN_USED_DB;
let nishoTimer = null;

// ── Stats init ──────────────────────────────────────────
document.getElementById('statCount').textContent = generateCount;
document.getElementById('statSent').textContent  = sentCount;
syncPlanStats();
const lastTime = localStorage.getItem('ea_last');
if (lastTime) document.getElementById('statTime').textContent = lastTime;
renderHistory();

// ── Char counters ────────────────────────────────────────
const fSubject = document.getElementById('fSubject');
const fContext = document.getElementById('fContext');
fSubject.addEventListener('input', () => {
    const el = document.getElementById('subjectCount');
    el.textContent = fSubject.value.length + '/150';
    el.className = 'char-count' + (fSubject.value.length > 120 ? ' warn' : '');
});
fContext.addEventListener('input', () => {
    const el = document.getElementById('contextCount');
    el.textContent = fContext.value.length + '/800';
    el.className = 'char-count' + (fContext.value.length > 700 ? ' warn' : '');
});

// ── Generate ─────────────────────────────────────────────
document.getElementById('emailForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!IS_ENABLED) return showStatus('resultStatusArea', 'danger', 'المساعد غير مفعّل من الإعدادات.');
    if (planUsed >= planLimit) return showStatus('resultStatusArea', 'danger', 'تم استهلاك سعة التوليد بالكامل. لا يمكن توليد رسائل إضافية.');

    const subject       = fSubject.value.trim();
    const context       = fContext.value.trim();
    const lang          = document.getElementById('fLang').value;
    const type          = document.getElementById('fType').value;
    const tone          = document.getElementById('fTone').value;
    const recipientName = document.getElementById('fRecipientName').value.trim();
    const recipientEmail= document.getElementById('fRecipientEmail').value.trim();

    if (!subject || !context) return showStatus('resultStatusArea', 'warning', 'يرجى ملء الموضوع والنص المساعد.');

    setGenerating(true);
    document.getElementById('resultPlaceholder')?.remove();
    document.getElementById('resultArea').textContent = '';
    document.getElementById('resultToolbar').style.display = 'none';
    document.getElementById('sendSection').style.display   = 'none';
    document.getElementById('genBadge').style.display      = 'none';
    document.getElementById('resultStatusArea').innerHTML  = '';

    const payload = {
        action: 'generate_email',
        company_name: COMPANY_NAME,
        subject, context, lang, type, tone,
        recipient_name:  recipientName  || null,
        recipient_email: recipientEmail || null,
    };

    try {
        nishoStart(
            'جاري توليد الرسالة...',
            '🌟 المرجو الانتظار... توليد الرسائل يأخذ بعض الوقت',
            {
                mode: 'responsiveLoop',
                cycleDurationMs: 15000,
                maxBeforeDone: 96,
                tickMs: 110,
            }
        );
        const resp = await fetch(PROXY_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
            },
            body: JSON.stringify(payload),
        });

        const data = await resp.json().catch(() => ({}));
        if (!resp.ok) throw new Error(data.message || ('HTTP ' + resp.status));

        generatedText = data.email_body || data.generated_text || data.body || data.result || data.text || '';
        if (!generatedText) throw new Error('لم يُعِد N8N نصاً للرسالة. تحقق من workflow.');

        document.getElementById('resultArea').textContent = generatedText;
        document.getElementById('resultToolbar').style.display = 'flex';
        document.getElementById('sendSection').style.display   = 'block';
        document.getElementById('genBadge').style.display      = 'inline-block';
        document.getElementById('sendEmail').value   = recipientEmail;
        document.getElementById('sendSubject').value = subject;

        if (typeof data.plan_limit !== 'undefined') planLimit = Number(data.plan_limit) || planLimit;
        if (typeof data.plan_used !== 'undefined') planUsed = Number(data.plan_used) || planUsed;
        else planUsed++;
        generateCount = planUsed;
        document.getElementById('statCount').textContent = generateCount;
        syncPlanStats();

        const now = new Date().toLocaleTimeString('ar-SA', {hour:'2-digit', minute:'2-digit'});
        localStorage.setItem('ea_last', now);
        document.getElementById('statTime').textContent = now;

        addHistory({
            subject,
            text: generatedText,
            recipient_email: recipientEmail || '',
        });

    } catch (err) {
        showStatus('resultStatusArea', 'danger', '⚠️ خطأ: ' + err.message);
    } finally {
        nishoStop();
        setGenerating(false);
    }
});

// ── Send ─────────────────────────────────────────────────
document.getElementById('sendBtn').addEventListener('click', async () => {
    const email   = document.getElementById('sendEmail').value.trim();
    const subject = document.getElementById('sendSubject').value.trim();
    if (!email)   return showStatus('sendStatusArea', 'warning', 'يرجى إدخال بريد المستلم.');
    if (!subject) return showStatus('sendStatusArea', 'warning', 'يرجى إدخال الموضوع.');

    document.getElementById('sendBtn').disabled = true;
    document.getElementById('sendBtn').innerHTML = '<span class="spinner"></span> جارٍ الإرسال...';

    const payload = {
        action: 'send_email',
        company_name: COMPANY_NAME,
        to:      email,
        subject: subject,
        body:    generatedText,
    };

    try {
        nishoStart('جاري إرسال الرسالة...', 'نيشو: يتم الإرسال عبر إعدادات SMTP المحفوظة');
        const resp = await fetch(PROXY_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
            },
            body: JSON.stringify(payload),
        });
        const data = await resp.json().catch(() => ({}));
        if (!resp.ok) throw new Error(data.message || ('HTTP ' + resp.status));

        showStatus('sendStatusArea', 'success', '✅ تم إرسال الرسالة بنجاح إلى ' + email);
        showStatus('resultStatusArea', 'success', '✅ تم إرسال الرسالة بنجاح إلى ' + email);
        sentCount++;
        localStorage.setItem('ea_sent', sentCount);
        document.getElementById('statSent').textContent = sentCount;

    } catch (err) {
        showStatus('sendStatusArea', 'danger', '⚠️ فشل الإرسال: ' + err.message);
    } finally {
        nishoStop();
        document.getElementById('sendBtn').disabled = false;
        document.getElementById('sendBtn').innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 2 15 22 11 13 2 9 22 2"/></svg> إرسال مباشر عبر N8N';
    }
});

// ── Copy ──────────────────────────────────────────────────
document.getElementById('copyBtn').addEventListener('click', () => {
    if (!generatedText) return;
    navigator.clipboard.writeText(generatedText).then(() => {
        const btn = document.getElementById('copyBtn');
        btn.innerHTML = '✓ تم النسخ';
        setTimeout(() => { btn.innerHTML = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg> نسخ الرسالة'; }, 2000);
    });
});

// ── Edit toggle ───────────────────────────────────────────
document.getElementById('editBtn').addEventListener('click', () => {
    const area = document.getElementById('resultArea');
    if (area.contentEditable === 'true') {
        area.contentEditable = 'false';
        generatedText = area.textContent;
        document.getElementById('editBtn').innerHTML = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> تعديل';
    } else {
        area.contentEditable = 'true';
        area.focus();
        document.getElementById('editBtn').innerHTML = '✓ حفظ التعديل';
    }
});

// ── Regenerate ────────────────────────────────────────────
document.getElementById('regenerateBtn').addEventListener('click', () => {
    document.getElementById('emailForm').dispatchEvent(new Event('submit'));
});

// ── Clear history (capsule confirm) ─────────────────────
window.toggleClearHistoryConfirm = function(show) {
    const def = document.getElementById('clearHistoryDefault');
    const conf = document.getElementById('clearHistoryConfirm');
    if (!def || !conf) return;
    def.style.display = show ? 'none' : 'flex';
    conf.style.display = show ? 'flex' : 'none';
};

window.clearHistoryNow = function() {
    nishoStart('جاري مسح السجل...', 'نيشو: يتم حذف جميع عناصر السجل');
    history = [];
    localStorage.removeItem('ea_history');
    renderHistory();
    toggleClearHistoryConfirm(false);
    setTimeout(() => nishoStop(), 260);
};

// ── Helpers ───────────────────────────────────────────────
function setGenerating(on) {
    const btn = document.getElementById('generateBtn');
    const area = document.getElementById('resultArea');
    btn.disabled = on;
    btn.innerHTML = on
        ? '<span class="spinner"></span> جارٍ التوليد...'
        : '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg> توليد الرسالة بالذكاء الاصطناعي';
    area.classList.toggle('loading', on);
    if (on) {
        area.innerHTML = `
            <div class="waiting-wrap">
                <div class="waiting-line w1"></div>
                <div class="waiting-line w2"></div>
                <div class="waiting-line w3"></div>
                <div class="waiting-dots">
                    <span class="dot"></span><span class="dot"></span><span class="dot"></span>
                    <span style="margin-right:6px;">نِيشو جاري توليد الرسالة...</span>
                </div>
            </div>
        `;
    }
}

function showStatus(containerId, type, msg) {
    document.getElementById(containerId).innerHTML =
        `<div class="alert-box ${type}" style="margin-bottom:10px;">${msg}</div>`;
}

function addHistory(item) {
    const time = new Date().toLocaleString('ar-SA', {day:'2-digit', month:'2-digit', hour:'2-digit', minute:'2-digit'});
    const subject = (item?.subject || 'بدون موضوع').toString().trim();
    const text = (item?.text || '').toString();
    const recipient_email = (item?.recipient_email || '').toString();
    history.unshift({ subject, text, recipient_email, preview: text.substring(0, 120), time });
    if (history.length > 100) history = history.slice(0, 100);
    localStorage.setItem('ea_history', JSON.stringify(history));
    renderHistory();
}

function renderHistory() {
    const list = document.getElementById('historyList');
    if (!history.length) {
        list.innerHTML = '<li class="history-empty" id="historyEmpty">لا يوجد سجل حتى الآن</li>';
        return;
    }
    list.innerHTML = history.map((h, i) => {
        const subject = escapeHtml(h.subject || 'بدون موضوع');
        const text = (h.text || h.preview || '').toString();
        const preview = escapeHtml((text.length > 120 ? text.substring(0, 120) + '...' : text) || '—');
        const time = escapeHtml(h.time || '');
        return `<li class="history-item">
            <div class="history-title">📌 ${subject}</div>
            <div class="history-preview">${preview}</div>
            <div class="history-meta">
                <span class="hist-time">${time}</span>
                <div class="history-actions-wrap">
                    <div class="history-actions-default" id="hist-actions-default-${i}">
                        <button type="button" class="hist-btn-action hist-btn-view" title="عرض" onclick="viewHistory(${i})">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                        <button type="button" class="hist-btn-action hist-btn-delete" title="حذف" onclick="toggleHistoryConfirm(${i}, true)">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                        </button>
                    </div>
                    <div class="history-actions-confirm" id="hist-actions-confirm-${i}">
                        <button type="button" class="hist-btn-act confirm-no" title="إلغاء" onclick="toggleHistoryConfirm(${i}, false)">
                            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        </button>
                        <button type="button" class="hist-btn-act confirm-yes" title="تأكيد الحذف" onclick="deleteHistoryItem(${i})">
                            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </li>`
    }).join('');
}

window.viewHistory = function(i) {
    if (!history[i]) return;
    const entry = history[i];
    generatedText = (entry.text || entry.preview || '').toString();
    document.getElementById('resultArea').textContent = generatedText;
    document.getElementById('resultToolbar').style.display = 'flex';
    document.getElementById('sendSection').style.display   = 'block';
    document.getElementById('genBadge').style.display      = 'inline-block';
    document.getElementById('sendSubject').value = entry.subject || '';
    if (entry.recipient_email) document.getElementById('sendEmail').value = entry.recipient_email;
};

window.deleteHistoryItem = function(i) {
    if (!history[i]) return;
    nishoStart('جاري حذف العنصر...', 'نيشو: يتم حذف الرسالة من السجل المحلي');
    history.splice(i, 1);
    localStorage.setItem('ea_history', JSON.stringify(history));
    renderHistory();
    setTimeout(() => nishoStop(), 220);
};

window.toggleHistoryConfirm = function(i, show) {
    const def = document.getElementById(`hist-actions-default-${i}`);
    const conf = document.getElementById(`hist-actions-confirm-${i}`);
    if (!def || !conf) return;
    def.style.display = show ? 'none' : 'flex';
    conf.style.display = show ? 'flex' : 'none';
};

function escapeHtml(str) {
    return String(str)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#39;');
};

function nishoStart(title, sub, options = {}) {
    const overlay = document.getElementById('nishoOverlay');
    const bar = document.getElementById('nishoBar');
    const percent = document.getElementById('nishoPercent');
    const ttl = document.getElementById('nishoTitle');
    const sb = document.getElementById('nishoSub');
    if (!overlay || !bar || !percent || !ttl || !sb) return;

    const cfg = {
        mode: options.mode || 'stepped',
        tickMs: Number(options.tickMs || 80),
        step: Number(options.step || 8),
        maxBeforeDone: Number(options.maxBeforeDone || 92),
        linearDurationMs: Number(options.linearDurationMs || 30000),
        cycleDurationMs: Number(options.cycleDurationMs || 15000),
    };

    ttl.textContent = title || 'جاري تنفيذ الطلب...';
    sb.textContent = sub || 'نيشو: الرجاء الانتظار';
    bar.style.width = '0%';
    percent.textContent = '0%';
    overlay.classList.add('active');

    clearInterval(nishoTimer);
    let p = 0;

    if (cfg.mode === 'responsiveLoop') {
        const startedAt = Date.now();
        let cycleIndex = 0;

        nishoTimer = setInterval(() => {
            const elapsed = Date.now() - startedAt;
            const currentCycle = Math.floor(elapsed / Math.max(1, cfg.cycleDurationMs));
            const inCycle = elapsed % Math.max(1, cfg.cycleDurationMs);

            if (currentCycle !== cycleIndex) {
                cycleIndex = currentCycle;

                // إعادة ناعمة إلى 0% إذا انتهت الدورة ولم يكتمل التوليد بعد
                bar.style.transition = 'none';
                bar.style.width = '0%';
                percent.textContent = '0%';
                void bar.offsetWidth;
                bar.style.transition = 'width .15s linear';

                if (cycleIndex > 0) {
                    sb.textContent = `🌟 المرجو الانتظار... توليد الرسائل يأخذ بعض الوقت (محاولة ${cycleIndex + 1})`;
                }
            }

            const ratio = inCycle / Math.max(1, cfg.cycleDurationMs);
            p = Math.floor(ratio * cfg.maxBeforeDone);
            if (p < 1) p = 1;
            if (p > cfg.maxBeforeDone) p = cfg.maxBeforeDone;

            bar.style.width = p + '%';
            percent.textContent = p + '%';
        }, Math.max(70, cfg.tickMs));

        return;
    }

    if (cfg.mode === 'linear') {
        const startedAt = Date.now();
        nishoTimer = setInterval(() => {
            const elapsed = Date.now() - startedAt;
            const ratio = Math.min(1, elapsed / Math.max(1, cfg.linearDurationMs));
            p = Math.floor(ratio * cfg.maxBeforeDone);
            if (p > cfg.maxBeforeDone) p = cfg.maxBeforeDone;
            bar.style.width = p + '%';
            percent.textContent = p + '%';
        }, Math.max(60, cfg.tickMs));
        return;
    }

    nishoTimer = setInterval(() => {
        p += cfg.step;
        if (p > cfg.maxBeforeDone) p = cfg.maxBeforeDone;
        bar.style.width = p + '%';
        percent.textContent = p + '%';
    }, Math.max(40, cfg.tickMs));
}

function nishoStop() {
    const overlay = document.getElementById('nishoOverlay');
    const bar = document.getElementById('nishoBar');
    const percent = document.getElementById('nishoPercent');
    const sb = document.getElementById('nishoSub');
    if (!overlay || !bar || !percent) return;

    clearInterval(nishoTimer);
    if (sb) sb.textContent = '✅ اكتمل التوليد... جاري عرض النتيجة';

    bar.style.transition = 'width .08s linear';
    bar.style.width = '100%';
    percent.textContent = '100%';
    setTimeout(() => {
        overlay.classList.remove('active');
        bar.style.transition = 'width .15s linear';
    }, 140);
}

function syncPlanStats() {
    const usedEl = document.getElementById('statPlanUsed');
    const remEl = document.getElementById('statPlanRemaining');
    const genBtn = document.getElementById('generateBtn');
    const remaining = Math.max(0, planLimit - planUsed);

    if (usedEl) usedEl.textContent = `${planUsed}/${planLimit}`;
    if (remEl) remEl.textContent = `${remaining}`;

    if (genBtn) {
        const shouldDisable = !IS_ENABLED || !HAS_WEBHOOK || remaining <= 0;
        genBtn.disabled = shouldDisable;
        genBtn.title = remaining <= 0 ? 'تم استهلاك السعة بالكامل' : '';
    }
}
</script>
@endsection
