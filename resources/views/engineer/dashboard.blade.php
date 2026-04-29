@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('libs/fontawesome-6/css/all.min.css') }}">

<style>
    @import url('{{ asset("libs/fonts/tajawal/tajawal.css") }}');

    i.fas, i.fa-solid, i.fa, i.far, i.fab { font-family: "Font Awesome 6 Free" !important; font-weight: 900 !important; }
    body { background-color: #f0f4f8; font-family: 'Tajawal', sans-serif; -webkit-tap-highlight-color: transparent; }
    .sidebar { display: none !important; }
    .main-content { margin: 0 !important; width: 100% !important; padding: 0 !important; }

    .app-wrapper { width: 100%; max-width: 100%; margin: 0; min-height: 100vh; background: #f4f7fb; padding: 14px 14px 90px; position: relative; overflow-x: hidden; }
    .sticky-header-stack {
        position: fixed;
        top: 0;
        right: 0;
        left: 0;
        z-index: 1200;
        background: #f4f7fb;
        padding: 8px 14px 8px;
        box-shadow: 0 6px 22px rgba(15, 23, 42, 0.12);
    }
    .sticky-header-spacer {
        width: 100%;
        height: 0;
    }

    .header-premium {
        background: linear-gradient(135deg, #8a1418 0%, #b32025 100%);
        padding: 35px 25px 70px;
        border-bottom-left-radius: 40px; border-bottom-right-radius: 40px;
        color: white; box-shadow: 0 10px 30px rgba(179, 32, 37, 0.2);
    }

    .top-tabs-container {
        background: #fff;
        border-radius: 26px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
        margin: -38px 20px 14px;
        padding: 5px;
        display: flex;
        gap: 4px;
        position: relative;
        z-index: 10;
    }
    .top-tab-btn {
        border: 0;
        background: transparent;
        color: #64748b;
        border-radius: 18px;
        padding: 9px 5px;
        font-weight: 900;
        flex: 1 1 0;
        width: auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 4px;
        transition: .2s;
    }
    .top-tab-btn i { font-size: 13px; }
    .top-tab-btn span { font-size: 11px; line-height: 1.15; }
    .top-tab-btn.active-tab {
        background: #1e293b;
        color: #fff;
        box-shadow: 0 10px 20px rgba(15, 23, 42, 0.2);
    }

    .stats-container {
        display: none;
        justify-content: space-between;
        gap: 12px;
        padding: 0 20px;
        position: relative;
        z-index: 9;
        margin-bottom: 14px;
        flex-wrap: wrap;
    }
    .stats-container.active { display: flex; }
    .stat-card {
        background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);
        flex: 1; border-radius: 20px; padding: 15px 5px; text-align: center;
        box-shadow: 0 8px 25px rgba(0,0,0,0.06); border: 2px solid transparent;
        transition: all 0.3s; cursor: pointer;
    }
    .stat-card.static { cursor: default; }
    .stat-card.active-filter { border-color: #b32025; transform: translateY(-5px); box-shadow: 0 12px 30px rgba(179, 32, 37, 0.15); }
    .site-stat-card {
        cursor: pointer;
        border-width: 0 4px 0 0;
        border-style: solid;
        border-color: transparent;
        position: relative;
    }
    .site-stat-card i {
        display: none;
        font-size: 1.45rem;
        margin-bottom: 5px;
        color: #cbd5e1;
    }
    .stats-container[data-tab="sites"] .site-stat-card,
    .stats-container[data-tab="requests"] .stat-card {
        border-radius: 14px;
        padding: 10px 8px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
    }
    .stats-container[data-tab="sites"],
    .stats-container[data-tab="requests"] {
        gap: 8px;
        margin-bottom: 10px;
    }
    .stats-container[data-tab="sites"] .site-stat-card .stat-num,
    .stats-container[data-tab="requests"] .stat-card .stat-num {
        font-size: 1.45rem;
        margin-bottom: 2px;
    }
    .stats-container[data-tab="sites"] .site-stat-card .stat-label,
    .stats-container[data-tab="requests"] .stat-card .stat-label {
        font-size: 0.68rem;
        line-height: 1.35;
    }
    .stats-container[data-tab="requests"] {
        flex-wrap: nowrap;
        gap: 6px;
    }
    .stats-container[data-tab="requests"] .stat-card {
        flex: 1 1 0;
        min-width: 0;
        padding: 10px 4px;
    }
    .site-stat-card[data-filter="all"] { border-right-color: #64748b; }
    .site-stat-card[data-filter="new"] { border-right-color: #10b981; }
    .site-stat-card[data-filter="active"] { border-right-color: #38bdf8; }
    .site-stat-card[data-filter="expiring"] { border-right-color: #eab308; }
    .site-stat-card[data-filter="expired"] { border-right-color: #ef4444; }
    .site-stat-card.active-filter {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.14);
    }
    .site-stat-card.active-filter[data-filter="all"] { border-color: #64748b; }
    .site-stat-card.active-filter[data-filter="new"] { border-color: #10b981; }
    .site-stat-card.active-filter[data-filter="active"] { border-color: #38bdf8; }
    .site-stat-card.active-filter[data-filter="expiring"] { border-color: #eab308; }
    .site-stat-card.active-filter[data-filter="expired"] { border-color: #ef4444; }
    .site-stat-card.active-filter .stat-label,
    .site-stat-card.active-filter .stat-num {
        color: #0f172a !important;
    }
    .stats-container[data-tab="sites"] .stat-card { flex: 1 1 calc(20% - 10px); min-width: 130px; }
    .stats-container[data-tab="visits"] .stat-card {
        flex: 1 1 calc(50% - 6px);
        min-width: 130px;
        color: inherit;
    }
    .visit-scope-btn {
        border: 2px solid transparent;
        background: #fff;
    }
    .visit-primary-btn {
        cursor: pointer;
    }
    .visit-scope-btn.active-filter {
        border-color: #1e293b;
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.16);
    }
    .visit-exclude-btn .stat-label {
        font-size: 0.62rem;
        line-height: 1.25;
    }
    .visit-exclude-btn {
        flex: 1 1 100% !important;
        min-width: 100%;
        border: 2px solid #ef4444;
        padding: 10px 12px;
    }
    .visit-exclude-btn.active-filter {
        border-color: #dc2626;
        box-shadow: 0 10px 20px rgba(220, 38, 38, 0.16);
    }
    .visit-exclude-body {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
    }
    .visit-exclude-text {
        flex: 1;
        text-align: center;
    }
    .visit-exclude-switch {
        width: 46px;
        height: 24px;
        border-radius: 999px;
        background: #e2e8f0;
        border: 1px solid #cbd5e1;
        position: relative;
        flex-shrink: 0;
        transition: .2s ease;
    }
    .visit-exclude-switch .knob {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #fff;
        position: absolute;
        top: 2px;
        right: 2px;
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.22);
        transition: .2s ease;
    }
    .visit-exclude-btn.active-filter .visit-exclude-switch {
        background: #dc2626;
        border-color: #dc2626;
    }
    .visit-exclude-btn.active-filter .visit-exclude-switch .knob {
        right: 24px;
    }
    .stats-container[data-tab="visits"] .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.12);
    }
    .request-stat-card {
        cursor: pointer;
    }
    .request-stat-card.active-filter {
        border-color: #1e293b;
        transform: translateY(-4px);
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.14);
    }
    .request-action-card {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #fff;
        border-color: #0f172a;
    }
    .request-action-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.18);
    }
    .request-action-card i {
        display: block;
        font-size: 1rem;
        margin-bottom: 3px;
        color: #fff;
    }
    .request-action-card .stat-label {
        color: #fff;
        font-size: 0.66rem;
    }
    .stat-num { font-size: 1.6rem; font-weight: 900; line-height: 1; margin-bottom: 4px; }
    .stat-label { font-size: 0.7rem; font-weight: 800; color: #64748b; }

    .premium-card {
        background: white; border-radius: 24px; padding: 20px; margin: 0 20px 15px;
        border: 1px solid rgba(0,0,0,0.03); box-shadow: 0 6px 20px rgba(0,0,0,0.03); transition: 0.3s;
    }
    .status-badge { padding: 6px 12px; border-radius: 12px; font-size: 0.75rem; font-weight: 900; }
    .bg-soft-success { background: #dcfce7; color: #166534; }
    .bg-soft-warning { background: #fef9c3; color: #854d0e; }
    .bg-soft-danger { background: #fee2e2; color: #991b1b; }
    .bg-soft-primary { background: #dbeafe; color: #1d4ed8; }
    .bg-soft-slate { background: #e2e8f0; color: #334155; }

    .btn-action-main {
        background: #1e293b; color: white; border-radius: 14px; padding: 14px;
        font-weight: 800; border: none; width: 100%; display: flex; justify-content: center; align-items: center; gap: 8px;
    }
    .btn-circle {
        width: 48px; height: 48px; border-radius: 14px; display: flex; justify-content: center; align-items: center;
        background: #f8fafc; border: 1px solid #e2e8f0; color: #b32025; text-decoration: none;
    }
    .site-search-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 8px 10px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.03);
    }
    .site-search-input {
        flex: 1;
        border: none;
        outline: none;
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        background: transparent;
    }
    .site-search-input::placeholder {
        color: #94a3b8;
        font-weight: 700;
    }
    .site-search-clear {
        border: 0;
        background: #eef2ff;
        color: #1d4ed8;
        border-radius: 999px;
        padding: 4px 10px;
        font-size: 11px;
        font-weight: 900;
        display: none;
    }
    .site-search-meta {
        margin-top: 8px;
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
    }
    .site-actions-wrap {
        display: flex;
        gap: 6px;
        align-items: center;
    }
    .site-activity-btn {
        background: #eff6ff;
        color: #1d4ed8;
        border-color: #bfdbfe;
    }
    .site-activity-form-wrap .mini-field input,
    .site-activity-form-wrap .mini-field select,
    .site-activity-form-wrap .mini-field textarea {
        width: 100%;
        border: 1px solid #dbe2ea;
        border-radius: 12px;
        background: #f8fafc;
        padding: 10px 11px;
        font-size: 12px;
        font-weight: 700;
        color: #0f172a;
    }
    .site-activity-form-wrap .mini-field textarea {
        min-height: 88px;
        resize: vertical;
    }
    .site-search-empty {
        display: none;
        text-align: center;
        font-size: 12px;
        font-weight: 800;
        color: #64748b;
        margin-top: 16px;
    }
    .request-board-card {
        background: #fff;
    }
    .request-list-wrap {
        display: grid;
        gap: 8px;
    }
    .request-list-empty {
        display: none;
        text-align: center;
        font-size: 12px;
        font-weight: 800;
        color: #64748b;
        padding: 16px 6px;
    }
    .request-row-card {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 9px 10px;
        background: #ffffff;
    }
    .request-row-main {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto auto;
        grid-template-areas:
            "title actions status"
            "sub date status";
        align-items: center;
        column-gap: 8px;
        row-gap: 4px;
        min-width: 0;
        width: 100%;
    }
    .request-row-title-wrap {
        grid-area: title;
        min-width: 0;
    }
    .request-row-title {
        font-size: 0.86rem;
        font-weight: 900;
        color: #0f172a;
        margin: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .request-row-sub {
        grid-area: sub;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .request-row-meta {
        grid-area: status;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        white-space: nowrap;
    }
    .request-row-meta .status-badge {
        padding: 4px 9px;
        font-size: 0.66rem;
        border-radius: 999px;
    }
    .request-row-date {
        grid-area: date;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
        direction: ltr;
        text-align: left;
    }
    .request-row-actions {
        grid-area: actions;
        display: flex;
        gap: 5px;
        align-items: center;
        justify-content: flex-end;
    }
    .request-icon-btn {
        border: 1px solid #dbe2ea;
        background: #fff;
        color: #0f172a;
        border-radius: 10px;
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: .2s;
    }
    .request-icon-btn.view-btn {
        border-color: #bfdbfe;
        background: #eff6ff;
        color: #1d4ed8;
    }
    .request-icon-btn.edit-btn {
        border-color: #fde68a;
        background: #fffbeb;
        color: #a16207;
    }
    .request-processing-note {
        color: #059669;
        font-size: 11px;
        font-weight: 900;
        white-space: nowrap;
        display: none;
    }
    .request-modal-sheet {
        max-width: 520px;
    }
    .request-form-modal-sheet textarea {
        min-height: 94px;
        resize: vertical;
    }
    .request-admin-reply-box {
        margin-top: 10px;
        border: 1px solid #c7d2fe;
        border-radius: 12px;
        background: #eef2ff;
        padding: 10px 12px;
    }
    .request-admin-reply-box .k {
        font-size: 11px;
        color: #1e3a8a;
        font-weight: 900;
        margin-bottom: 4px;
    }
    .request-admin-reply-box .v {
        font-size: 12px;
        color: #1e293b;
        font-weight: 700;
        line-height: 1.8;
        white-space: pre-line;
    }

    .tracking-toggle-wrap {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255,255,255,.18);
        border: 1px solid rgba(255,255,255,.24);
        border-radius: 999px;
        padding: 6px 10px;
        color: #fff;
        font-size: 11px;
        font-weight: 900;
    }
    .tracking-toggle {
        appearance: none;
        width: 40px;
        height: 22px;
        border-radius: 999px;
        background: rgba(255,255,255,.35);
        border: 1px solid rgba(255,255,255,.45);
        position: relative;
        cursor: pointer;
        transition: .2s;
    }
    .tracking-toggle::after {
        content: '';
        position: absolute;
        top: 1px;
        right: 1px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #fff;
        transition: .2s;
    }
    .tracking-toggle:checked { background: #16a34a; border-color: #16a34a; }
    .tracking-toggle:checked::after { right: 19px; }

    .engineer-areas-line {
        margin-top: 4px;
        font-size: 0.7rem;
        font-weight: 800;
        opacity: 0.78;
        line-height: 1.5;
    }
    .engineer-areas-line i {
        font-size: 0.65rem;
    }

    .view-section { display: none; animation: fadeIn 0.4s ease-out forwards; }
    .view-section.active { display: block; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

    .smart-tabs {
        background: white; border-radius: 30px; padding: 6px; margin: 25px 20px;
        display: flex; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid #e2e8f0;
        flex-wrap: wrap;
    }

    .priority-pill, .mini-chip {
        display:inline-flex; align-items:center; gap:5px; border-radius:999px; padding:4px 10px; font-size:11px; font-weight:900;
    }
    .task-meta-row { display:flex; gap:8px; flex-wrap:wrap; margin:8px 0 12px; }
    .task-mini-grid { display:grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap:8px; margin-top:10px; }
    .task-mini-box { background:#f8fafc; border:1px solid #e2e8f0; border-radius:14px; padding:10px; }
    .task-mini-box .k { font-size:11px; color:#64748b; font-weight:800; margin-bottom:4px; }
    .task-mini-box .v { font-size:12px; color:#0f172a; font-weight:900; line-height:1.7; }
    .task-accordion { padding: 0; overflow: hidden; }
    .task-summary {
        list-style: none;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 14px 16px;
        background: #ffffff;
    }
    .task-summary::-webkit-details-marker { display: none; }
    .task-summary-main { min-width: 0; }
    .task-summary-site {
        font-size: 1rem;
        font-weight: 900;
        color: #1f2937;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin: 6px 0 3px;
    }
    .task-summary-customer {
        font-size: 12px;
        font-weight: 700;
        color: #6b7280;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .task-summary-meta { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 8px; }
    .task-summary-toggle {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        border: 1px solid #dbe2ea;
        background: #f8fafc;
        color: #334155;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .task-summary-toggle i { transition: transform .2s ease; }
    .task-accordion[open] .task-summary-toggle i { transform: rotate(180deg); }
    .task-accordion-body {
        padding: 12px 16px 16px;
        border-top: 1px solid #eef2f7;
        background: #fcfdff;
    }
    .inline-alert { border-radius:14px; padding:10px 12px; font-size:12px; font-weight:900; margin-top:10px; }
    .inline-alert.warn { background:#fff7ed; color:#c2410c; border:1px solid #fed7aa; }
    .inline-alert.info { background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; }
    .timeline-wrap { display:flex; flex-wrap:wrap; gap:6px; margin:10px 0 12px; }
    .timeline-step { background:#f8fafc; border:1px solid #e2e8f0; color:#475569; border-radius:999px; padding:5px 9px; font-size:10px; font-weight:900; }
    .timeline-step.active { background:#dbeafe; color:#1d4ed8; border-color:#93c5fd; }
    .focus-panel { border-right:6px solid #b32025; background:linear-gradient(135deg,#fff 0%, #fff8f8 100%); }
    .header-priority-alert {
        margin-top: 16px;
        background: rgba(255,255,255,0.14);
        border: 1px solid rgba(255,255,255,0.22);
        border-radius: 18px;
        padding: 10px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .header-priority-alert .label {
        font-size: 12px;
        font-weight: 900;
        color: #fff7ed;
        margin-bottom: 2px;
    }
    .header-priority-alert .title {
        font-size: 13px;
        font-weight: 900;
        color: #fff;
        line-height: 1.5;
    }
    .priority-jump-btn {
        border: 0;
        background: #fff;
        color: #8a1418;
        border-radius: 999px;
        padding: 8px 12px;
        font-size: 11px;
        font-weight: 900;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.14);
    }
    .task-focus-flash {
        box-shadow: 0 0 0 3px rgba(179, 32, 37, 0.18), 0 12px 30px rgba(179, 32, 37, 0.18) !important;
        border-color: #b32025 !important;
    }
    .followup-item { border-right:6px solid #f59e0b; }
    .followup-item.critical { border-right-color:#ef4444; background:#fff8f8; }
    .doc-box { margin-top:12px; border:1.5px dashed #cbd5e1; border-radius:16px; padding:12px; background:#f8fafc; }
    .doc-submit { width:100%; border:0; border-radius:12px; padding:11px; background:#2563eb; color:#fff; font-size:13px; font-weight:900; }
    .doc-link { display:inline-flex; align-items:center; gap:6px; text-decoration:none; border-radius:12px; padding:9px 12px; background:#ecfdf5; color:#047857; border:1px solid #a7f3d0; font-size:12px; font-weight:900; }
    .mini-form-grid { display:grid; grid-template-columns: 1fr 1fr; gap:10px; }
    .mini-field label { display:block; margin-bottom:6px; font-size:11px; font-weight:800; color:#64748b; }
    .mini-field input, .mini-field select, .mini-field textarea {
        width:100%; border:1px solid #dbe2ea; border-radius:12px; background:#f8fafc; padding:10px 11px; font-size:12px; font-weight:700; color:#0f172a;
    }
    .mini-field textarea { min-height:92px; resize:vertical; }
    .visit-filter-empty {
        display: none;
        text-align: center;
        border: 1px dashed #cbd5e1;
        border-radius: 16px;
        background: #f8fafc;
        color: #64748b;
        font-size: 12px;
        font-weight: 900;
        padding: 20px 12px;
        margin: 0 20px 12px;
    }

    .visit-month-card {
        background: #fff; border-radius: 20px; padding: 16px; margin: 0 20px 14px;
        border: 2px solid #e2e8f0; box-shadow: 0 4px 12px rgba(0,0,0,0.04); transition: 0.3s;
    }
    .visit-month-card.overdue-visit {
        border-color: #ef4444; background: linear-gradient(135deg, #fff5f5 0%, #fee2e2 100%);
        box-shadow: 0 4px 14px rgba(239,68,68,0.15);
    }
    .overdue-pill {
        display: inline-flex; align-items: center; gap: 4px;
        background: #dc2626; color: #fff; font-size: 11px; font-weight: 900;
        border-radius: 999px; padding: 3px 10px; margin-bottom: 6px;
    }
    .visit-status-btn {
        width: 100%; border-radius: 14px; padding: 10px; font-size: 13px;
        font-weight: 900; border: none; cursor: pointer; display: flex;
        justify-content: center; align-items: center; gap: 6px; transition: 0.2s;
    }
    .visit-status-btn.completed { background: #dcfce7; color: #166534; border: 1.5px solid #4ade80; }
    .visit-status-btn.upcoming  { background: #fef9c3; color: #ca8a04; border: 1.5px solid #fde047; }
    .visit-doc-btn {
        width: 100%; border-radius: 14px; padding: 8px; font-size: 12px;
        font-weight: 900; border: 1.5px solid #93c5fd; background: #eff6ff;
        color: #1d4ed8; cursor: pointer; margin-top: 8px;
    }
    .visit-doc-actions { display: flex; gap: 6px; margin-top: 8px; }
    .visit-doc-link {
        flex:1; display:inline-flex; align-items:center; justify-content:center;
        text-decoration:none; border-radius:14px; padding:8px 10px;
        font-size:12px; font-weight:900; border:1.5px solid #a7f3d0;
        background:#ecfdf5; color:#047857;
    }
    .visit-doc-upload-box {
        margin-top:8px; border:1.5px dashed #cbd5e1; border-radius:14px;
        padding:10px; background:#f8fafc; display:none;
    }
    .visit-doc-submit { width:100%; border:0; border-radius:10px; padding:9px; background:#2563eb; color:#fff; font-size:12px; font-weight:900; }

    .contracts-modal-overlay {
        position:fixed; top:0; left:0; width:100%; height:100%;
        background:rgba(15,23,42,0.55); backdrop-filter:blur(4px);
        z-index:3000; display:none; justify-content:center; align-items:flex-end;
    }
    .contracts-modal-sheet {
        background:#fff; border-radius:24px 24px 0 0; width:100%; max-width:480px;
        padding:20px; max-height:80vh; overflow-y:auto; animation: slideUp 0.3s ease;
    }
    @keyframes slideUp { from { transform: translateY(100%); } to { transform: translateY(0); } }
    .contract-item {
        display:flex; justify-content:space-between; align-items:center;
        padding:12px 0; border-bottom:1px solid #f1f5f9;
    }

    @media (min-width: 769px) {
        .sticky-header-stack { padding-right: 24px; padding-left: 24px; }
        .header-premium { border-radius: 28px; }
        .top-tabs-container { margin: -34px 24px 14px; }
        .stats-container { padding: 0 24px; }
        .stats-container[data-tab="visits"] .stat-card { flex: 1 1 calc(20% - 8px); min-width: 0; }
        .premium-card { margin: 0 24px 16px; }
        .visit-month-card { margin: 0 24px 14px; }
        .visit-filter-empty { margin: 0 24px 12px; }
        #tasks-content .px-4,
        #sites-content .px-4,
        #visits-content .px-3 { padding-right: 24px !important; padding-left: 24px !important; }
        #requests-content .premium-card.mx-3 { margin-right: 24px !important; margin-left: 24px !important; }
    }

    @media (max-width: 768px) {
        .sticky-header-stack { padding-right: 10px; padding-left: 10px; }
        .header-premium { padding: 25px 15px 50px; }
        .top-tabs-container { margin: -32px 10px 12px; border-radius: 20px; }
        .stats-container { padding: 0 10px; }
        .stats-container[data-tab="sites"] .stat-card { flex: 1 1 calc(50% - 6px); min-width: 0; }
        .stats-container[data-tab="requests"] .stat-card { flex: 1 1 0; min-width: 0; }
        .stat-card { padding: 12px 3px; }
        .stat-num { font-size: 1.4rem; }
        .stat-label { font-size: 0.65rem; }
        .premium-card { padding: 15px; margin: 0 10px 12px; border-radius: 16px; }
        .btn-action-main { padding: 10px; font-size: 13px; }
        .btn-circle { width: 40px; height: 40px; }
        .mini-form-grid, .task-mini-grid { grid-template-columns:1fr; }
        .request-row-main {
            grid-template-columns: minmax(0, 1fr) auto;
            grid-template-areas:
                "title actions"
                "sub actions"
                "status date";
            row-gap: 5px;
        }
        .request-row-title,
        .request-row-sub {
            max-width: 100%;
        }
        .request-row-meta { justify-content: flex-start; }
        .request-row-date { text-align: right; }
        .request-row-actions { align-self: start; }
    }

    @media (max-width: 480px) {
        .sticky-header-stack { padding-right: 8px; padding-left: 8px; }
        .app-wrapper { max-width: 100%; padding-bottom: 70px; }
        .header-premium { padding: 20px 12px 45px; border-bottom-left-radius: 20px; border-bottom-right-radius: 20px; }
        .header-premium h3 { font-size: 1rem !important; }
        .header-premium p { font-size: 0.65rem !important; }
        .top-tabs-container { margin: -28px 8px 10px; padding: 4px; border-radius: 18px; }
        .top-tab-btn { border-radius: 14px; padding: 8px 4px; }
        .top-tab-btn i { font-size: 12px; }
        .top-tab-btn span { font-size: 10px; }
        .stats-container { padding: 0 8px; gap: 10px; }
        .stats-container[data-tab="sites"] .stat-card { flex: 1 1 calc(50% - 6px); }
        .stats-container[data-tab="requests"] .stat-card { flex: 1 1 0; }
        .stat-card { padding: 10px 2px; border-radius: 15px; }
        .stat-num { font-size: 1.2rem; }
        .stat-label { font-size: 0.6rem; }
        .premium-card { padding: 12px; margin: 0 8px 10px; border-radius: 12px; }
        .btn-action-main { padding: 8px; font-size: 12px; }
        .btn-circle { width: 35px; height: 35px; font-size: 0.8rem; }
        .request-row-card { padding: 8px; }
        .request-row-title { font-size: 0.8rem; }
        .request-row-sub,
        .request-row-date,
        .request-processing-note { font-size: 10px; }
        .request-icon-btn { width: 31px; height: 31px; }
        .header-priority-alert {
            padding: 9px 10px;
            align-items: flex-start;
        }
        .header-priority-alert .title { font-size: 12px; }
        .priority-jump-btn {
            padding: 7px 10px;
            font-size: 10px;
        }
    }
</style>

@php
    $activeTab = $activeTab ?? 'tasks';
    $trackingEnabled = $trackingEnabled ?? false;
    $engineerAreaNames = ($engineerAreas ?? collect())->pluck('name')->filter()->values();
    $statusTextMap = [
        'progress' => 'قيد التنفيذ',
        'pending' => 'متأخر / متوقف',
        'done' => 'مكتملة',
        'canceled' => 'ملغاة',
    ];
@endphp

<div class="app-wrapper" dir="rtl">
    <div class="sticky-header-stack">
    <header class="header-premium">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="badge bg-white text-danger fw-bold rounded-pill px-3 py-2"><i class="fas fa-shield-alt me-1"></i> صيانة معتمدة</span>
            <div class="d-flex align-items-center gap-2">
                @if($trackingEnabled)
                    <div class="tracking-toggle-wrap">
                        <span id="trackingSwitchLabel"></span>
                        <input type="checkbox" id="trackingSwitch" class="tracking-toggle" title="تفعيل / إيقاف تتبع الموقع">
                    </div>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf <button type="submit" class="btn text-white p-0"><i class="fas fa-power-off fa-lg"></i></button>
                </form>
            </div>
        </div>
        <div class="d-flex align-items-center gap-3 mt-3">
            <div class="bg-white rounded-circle d-flex justify-content-center align-items-center shadow" style="width: 55px; height: 55px; color: #b32025;">
                <i class="fas fa-user-tie fa-2x"></i>
            </div>
            <div>
                <h3 class="fw-900 mb-0" style="font-size: 1.4rem;">م. {{ Auth::user()->name }}</h3>
                <p class="mb-0 fw-bold opacity-75 small"><i class="fas fa-phone-alt me-1"></i> {{ Auth::user()->phone ?? '05XXXXXXXX' }}</p>
                @if($engineerAreaNames->isNotEmpty())
                    <div class="engineer-areas-line">
                        <i class="fas fa-map-marker-alt me-1"></i>
                        {{ $engineerAreaNames->implode(' - ') }}
                    </div>
                @endif
            </div>
        </div>
        @if($todayFocusTask)
            <div class="header-priority-alert">
                <div>
                    <div class="label"><i class="fas fa-bolt me-1"></i> أولوية اليوم</div>
                    <div class="title">{{ $todayFocusTask->site->site_name ?? 'مهمة عامة' }}</div>
                </div>
                <button type="button" class="priority-jump-btn" onclick="focusTodayTask({{ $todayFocusTask->id }})">
                    <i class="fas fa-location-arrow"></i>
                    توجيه للمهمة
                </button>
            </div>
        @endif
    </header>

    <div class="top-tabs-container">
        <button id="btn-tasks" class="top-tab-btn {{ $activeTab == 'tasks' ? 'active-tab' : '' }}" onclick="switchTab('tasks')">
            <i class="fas fa-clipboard-list"></i>
            <span>مهامي</span>
        </button>

        <button id="btn-sites" class="top-tab-btn {{ $activeTab == 'sites' ? 'active-tab' : '' }}" onclick="switchTab('sites')">
            <i class="fas fa-map-marker-alt"></i>
            <span>مواقعي</span>
        </button>

        <button id="btn-requests" class="top-tab-btn {{ $activeTab == 'requests' ? 'active-tab' : '' }}" onclick="switchTab('requests')">
            <i class="fas fa-bag-shopping"></i>
            <span>الطلبات</span>
        </button>

        <button id="btn-visits" class="top-tab-btn {{ $activeTab == 'visits' ? 'active-tab' : '' }}" onclick="switchTab('visits')">
            <i class="fas fa-calendar-check"></i>
            <span>الزيارات</span>
        </button>
    </div>
    </div>
    <div id="stickyHeaderSpacer" class="sticky-header-spacer"></div>

    <div id="stats-tasks" class="stats-container {{ $activeTab == 'tasks' ? 'active' : '' }}" data-tab="tasks">
        <div class="stat-card task-stat-card active-filter" id="filter-progress" onclick="filterTasks('progress', this)">
            <div class="stat-num text-warning">{{ $stats['upcoming'] }}</div>
            <div class="stat-label">قادم</div>
        </div>
        <div class="stat-card task-stat-card" id="filter-pending" onclick="filterTasks('pending', this)">
            <div class="stat-num text-danger">{{ $stats['overdue'] }}</div>
            <div class="stat-label">متأخر</div>
        </div>
        <div class="stat-card task-stat-card" id="filter-done" onclick="filterTasks('done', this)">
            <div class="stat-num text-success">{{ $stats['done'] }}</div>
            <div class="stat-label">مكتمل</div>
        </div>
    </div>

    <div id="stats-sites" class="stats-container {{ $activeTab == 'sites' ? 'active' : '' }}" data-tab="sites">
        <div class="stat-card site-stat-card active-filter" id="site-filter-all" data-filter="all" onclick="setSiteContractFilter('all', this)">
            <i class="fas fa-list"></i>
            <div class="stat-num text-dark">{{ $stats['contracts_total'] ?? 0 }}</div>
            <div class="stat-label">الكل</div>
        </div>
        <div class="stat-card site-stat-card" id="site-filter-new" data-filter="new" onclick="setSiteContractFilter('new', this)">
            <i class="fas fa-square-plus"></i>
            <div class="stat-num text-success">{{ $stats['contracts_new'] ?? 0 }}</div>
            <div class="stat-label">عقد جديد</div>
        </div>
        <div class="stat-card site-stat-card" id="site-filter-active" data-filter="active" onclick="setSiteContractFilter('active', this)">
            <i class="fas fa-square-check"></i>
            <div class="stat-num text-info">{{ $stats['contracts_active'] ?? 0 }}</div>
            <div class="stat-label">ساري</div>
        </div>
        <div class="stat-card site-stat-card" id="site-filter-expiring" data-filter="expiring" onclick="setSiteContractFilter('expiring', this)">
            <i class="fas fa-hourglass-half"></i>
            <div class="stat-num text-warning">{{ $stats['contracts_expiring'] ?? 0 }}</div>
            <div class="stat-label">على وشك الانتهاء</div>
        </div>
        <div class="stat-card site-stat-card" id="site-filter-expired" data-filter="expired" onclick="setSiteContractFilter('expired', this)">
            <i class="fas fa-circle-xmark"></i>
            <div class="stat-num text-danger">{{ $stats['contracts_expired'] ?? 0 }}</div>
            <div class="stat-label">منتهي</div>
        </div>
    </div>

    <div id="stats-requests" class="stats-container {{ $activeTab == 'requests' ? 'active' : '' }}" data-tab="requests">
        <div id="req-filter-all" class="stat-card request-stat-card active-filter" data-req-filter-control data-filter="all" onclick="setEngineerRequestFilter('all', this)">
            <div id="req-stat-total" class="stat-num text-dark">{{ $stats['requests_total'] ?? 0 }}</div>
            <div class="stat-label">إجمالي الطلبات</div>
        </div>
        <div id="req-filter-processed" class="stat-card request-stat-card" data-req-filter-control data-filter="processed" onclick="setEngineerRequestFilter('processed', this)">
            <div id="req-stat-processed" class="stat-num text-success">{{ ($stats['requests_reviewed'] ?? 0) + ($stats['requests_closed'] ?? 0) }}</div>
            <div class="stat-label">معالج</div>
        </div>
        <div id="req-filter-pending" class="stat-card request-stat-card" data-req-filter-control data-filter="pending" onclick="setEngineerRequestFilter('pending', this)">
            <div id="req-stat-pending" class="stat-num text-warning">{{ $stats['requests_pending'] ?? 0 }}</div>
            <div class="stat-label">معلقة</div>
        </div>
        <button type="button" class="stat-card request-stat-card request-action-card" onclick="openEngineerRequestFormModal()" aria-label="طلب جديد">
            <i class="fas fa-circle-plus"></i>
            <div class="stat-label">طلب جديد</div>
        </button>
    </div>

    <div id="stats-visits" class="stats-container {{ $activeTab == 'visits' ? 'active' : '' }}" data-tab="visits">
        <button id="visitScopeMonthBtn" type="button" class="stat-card visit-scope-btn visit-primary-btn active-filter" data-visit-primary-btn data-filter="month" onclick="setVisitPrimaryMode('month', this)">
            <div class="stat-num text-warning">{{ $stats['visits_month'] ?? 0 }}</div>
            <div class="stat-label">زيارات الشهر الحالي</div>
        </button>
        <button id="visitScopeAllBtn" type="button" class="stat-card visit-scope-btn visit-primary-btn" data-visit-primary-btn data-filter="all" onclick="setVisitPrimaryMode('all', this)">
            <div class="stat-num text-success">{{ $stats['visits_total'] ?? 0 }}</div>
            <div class="stat-label">إجمالي الزيارات</div>
        </button>
        <button id="visitCompletedBtn" type="button" class="stat-card visit-scope-btn visit-primary-btn" data-visit-primary-btn data-filter="completed" onclick="setVisitPrimaryMode('completed', this)">
            <div class="stat-num text-success">{{ $stats['visits_completed'] ?? 0 }}</div>
            <div class="stat-label">المكتملة</div>
        </button>
        <button id="visitRemainingBtn" type="button" class="stat-card visit-scope-btn visit-primary-btn" data-visit-primary-btn data-filter="remaining" onclick="setVisitPrimaryMode('remaining', this)">
            <div class="stat-num text-primary">{{ $stats['visits_upcoming'] ?? 0 }}</div>
            <div class="stat-label">المتبقية</div>
        </button>
        <button id="visitExcludeExpiredBtn" type="button" class="stat-card visit-scope-btn visit-exclude-btn" data-visit-exclude-btn onclick="toggleVisitExcludeExpired(this)" aria-pressed="false">
            <div class="visit-exclude-body">
                <div class="visit-exclude-switch" aria-hidden="true"><span class="knob"></span></div>
                <div class="visit-exclude-text">
                    <div class="stat-num text-danger">{{ $contractsExpired->count() }}</div>
                    <div class="stat-label">استبعاد العقود المنتهية</div>
                </div>
            </div>
        </button>
    </div>

    <div id="tab-content">
        <div id="tasks-content" class="view-section {{ $activeTab == 'tasks' ? 'active' : '' }}">
            <div class="px-4 mb-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-900 text-dark mb-0" id="task-view-title">مهام قيد التنفيذ ({{ $stats['upcoming'] }})</h6>
            </div>

            <div id="tasks-container">
                @forelse($tasks as $task)
                    @php
                        $taskAttachment = $task->attachments->sortByDesc('id')->first();
                        $taskStatusText = $statusTextMap[$task->status] ?? 'غير معروف';
                        $taskEngineerName = optional($task->engineer)->name ?? (Auth::user()->name ?? 'غير محدد');
                        $taskTypeLabel = $task->task_type === 'visit'
                            ? 'زيارة دورية'
                            : ($task->task_type === 'emergency'
                                ? 'صيانة طوارئ'
                                : ($task->task_type === 'general' ? 'مهمة عامة' : 'زيارة إضافية'));
                        $emergencyVisitLabel = null;
                        if ($task->task_type === 'emergency') {
                            $kind = $task->emergency_visit_kind === 'contract' ? 'زيارة تعاقدية' : 'زيارة مستقلة';
                            $num = $task->emergency_visit_number ? (' - رقم ' . $task->emergency_visit_number) : '';
                            $emergencyVisitLabel = $kind . $num;
                        }
                    @endphp
                    <details
                        class="premium-card task-item task-accordion"
                        id="task-{{ $task->id }}"
                        data-task-id="{{ $task->id }}"
                        data-status="{{ $task->status }}"
                        data-doc-required="{{ $task->requires_documentation ? '1' : '0' }}"
                        data-has-doc="{{ $taskAttachment ? '1' : '0' }}"
                        style="display: {{ $task->status === 'progress' ? 'block' : 'none' }}; {{ $task->is_overdue ? 'border:2px solid #fecaca;background:#fffafa;' : '' }}"
                    >
                        <summary class="task-summary">
                            <div class="task-summary-main">
                                <span class="status-badge task-status-badge {{ $task->status == 'done' ? 'bg-soft-success' : ($task->status == 'progress' ? 'bg-soft-warning' : 'bg-soft-danger') }}">
                                    @if($task->status == 'done') <i class="fas fa-check-circle me-1"></i> مكتملة
                                    @elseif($task->status == 'progress') <i class="fas fa-person-digging me-1"></i> قيد التنفيذ
                                    @else <i class="fas fa-pause-circle me-1"></i> متوقف / متأخر @endif
                                </span>
                                <div class="task-summary-site">{{ optional($task->site)->site_name ?? 'موقع غير محدد' }}</div>
                                <div class="task-summary-customer">العميل: {{ optional(optional($task->site)->customer)->name ?? ($task->customer->name ?? 'عميل غير مسجل') }}</div>
                                <div class="task-summary-meta">
                                    <span class="status-badge bg-soft-primary">{{ $taskTypeLabel }}</span>
                                    @if($emergencyVisitLabel)
                                        <span class="status-badge bg-soft-slate">{{ $emergencyVisitLabel }}</span>
                                    @endif
                                    <span class="priority-pill" style="background: {{ $task->priority_color }}15; color: {{ $task->priority_color }};">{{ $task->priority_label }}</span>
                                    <span class="status-badge task-doc-badge {{ $task->documentation_completed ? 'bg-soft-success' : 'bg-soft-warning' }}">{{ $task->documentation_completed ? 'توثيق مكتمل' : 'توثيق مطلوب' }}</span>
                                </div>
                            </div>
                            <div class="d-flex flex-column align-items-center gap-2">
                                <span class="fw-800 text-muted" style="font-size: 0.75rem;"><i class="far fa-calendar-alt me-1"></i> {{ $task->created_at->format('Y-m-d') }}</span>
                                <span class="task-summary-toggle"><i class="fas fa-chevron-down"></i></span>
                            </div>
                        </summary>
                        <div class="task-accordion-body">

                        <div class="task-mini-grid">
                            <div class="task-mini-box"><div class="k">الحالة</div><div class="v task-status-detail">{{ $taskStatusText }}</div></div>
                            <div class="task-mini-box"><div class="k">نوع المهمة</div><div class="v">{{ $taskTypeLabel }}</div></div>
                            <div class="task-mini-box"><div class="k">العميل</div><div class="v">{{ optional(optional($task->site)->customer)->name ?? ($task->customer->name ?? 'غير محدد') }}</div></div>
                            <div class="task-mini-box"><div class="k">الموقع</div><div class="v">{{ optional($task->site)->site_name ?? 'غير محدد' }}</div></div>
                            <div class="task-mini-box"><div class="k">المهندس</div><div class="v">{{ $taskEngineerName }}</div></div>
                            <div class="task-mini-box"><div class="k">تفاصيل الطوارئ</div><div class="v">{{ $emergencyVisitLabel ?: 'غير متاح' }}</div></div>
                            <div class="task-mini-box" style="grid-column:1/-1;">
                                <div class="k">وصف المهمة</div>
                                <div class="v">{{ filled($task->description) ? $task->description : 'لا يوجد وصف للمهمة.' }}</div>
                            </div>
                        </div>

                        <form action="{{ route('engineer.tasks.update', $task->id) }}" method="POST" class="mt-3 eng-task-update-form" data-task-id="{{ $task->id }}">
                            @csrf @method('PUT')
                            <div class="mini-form-grid">
                                <div class="mini-field">
                                    <label>الحالة</label>
                                    <select name="status" required>
                                        <option value="progress" {{ $task->status == 'progress' ? 'selected' : '' }}>جاري العمل</option>
                                        <option value="done" {{ $task->status == 'done' ? 'selected' : '' }}>تم الإنجاز</option>
                                        <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>متأخرة / متوقفة</option>
                                    </select>
                                </div>
                                <div class="mini-field" style="grid-column:1/-1;">
                                    <label>التقرير الفني</label>
                                    <textarea name="report" required>{{ $task->engineer_report }}</textarea>
                                </div>
                            </div>
                            <div class="d-flex gap-2 mt-3">
                                @if(optional(optional($task->site)->customer)->phone)
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', optional(optional($task->site)->customer)->phone) }}" class="btn-circle bg-soft-success text-success border-0"><i class="fas fa-phone-alt"></i></a>
                                @endif
                                @if($task->site && !empty($task->site->latitude) && !empty($task->site->longitude))
                                    <a href="https://www.google.com/maps?q={{ $task->site->latitude }},{{ $task->site->longitude }}" target="_blank" class="btn-circle"><i class="fas fa-directions"></i></a>
                                @endif
                                <button class="btn-action-main flex-grow-1" type="submit">حفظ التحديث <i class="fas fa-angle-left ms-1 opacity-50"></i></button>
                            </div>
                        </form>

                        <div class="doc-box" id="task-doc-box-{{ $task->id }}">
                            @if($task->requires_documentation)
                                @if($taskAttachment)
                                    <div id="task-doc-state-{{ $task->id }}" class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                        <div class="small fw-900 text-success">تم رفع التوثيق المطلوب</div>
                                        <a id="task-doc-view-{{ $task->id }}" href="{{ route('engineer.tasks.document.view', $taskAttachment->id) }}" target="_blank" class="doc-link"><i class="fas fa-eye"></i> عرض التوثيق</a>
                                    </div>
                                @else
                                    <div id="task-doc-state-{{ $task->id }}" class="inline-alert info">هذه المهمة تتطلب توثيقًا قبل الإغلاق النهائي.</div>
                                @endif
                                <form action="{{ route('engineer.tasks.document', $task->id) }}" method="POST" enctype="multipart/form-data" class="eng-task-doc-upload-form" data-task-id="{{ $task->id }}">
                                    @csrf
                                    <input type="file" name="file" accept="application/pdf,image/*" required class="form-control form-control-sm mb-2">
                                    <input type="text" name="notes" class="form-control form-control-sm mb-2" placeholder="ملاحظة على التوثيق">
                                    <button type="submit" class="doc-submit">رفع / استبدال التوثيق</button>
                                </form>
                            @else
                                <div class="small fw-900 text-muted">لا يلزم توثيق لهذه المهمة.</div>
                            @endif
                        </div>
                    </div>
                    </details>
                @empty
                @endforelse
            </div>

            <div id="empty-tasks-msg" class="text-center py-5" style="display: {{ $stats['upcoming'] == 0 ? 'block' : 'none' }};">
                <div class="bg-white rounded-circle d-inline-flex justify-content-center align-items-center shadow-sm mb-3" style="width: 80px; height: 80px; color: #cbd5e1;">
                    <i class="fas fa-clipboard-check fa-2x"></i>
                </div>
                <h5 class="fw-900 text-dark">لا توجد مهام في هذا التصنيف</h5>
                <p class="text-muted fw-bold small">اختر من المواقع للبدء</p>
            </div>
        </div>

        <div id="requests-content" class="view-section {{ $activeTab == 'requests' ? 'active' : '' }}">
            <div class="premium-card mx-3 request-board-card" style="border-right: 6px solid #1e293b;">
     

                
                <div id="engineerRequestsList" class="request-list-wrap"></div>
                <p id="engineerRequestsEmpty" class="request-list-empty">لا توجد طلبات في هذا التصنيف حالياً.</p>
            </div>
        </div>

        <div id="requestViewModalOverlay" class="contracts-modal-overlay" onclick="closeEngineerRequestViewModal(event)">
            <div class="contracts-modal-sheet request-modal-sheet">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-3">
                    <h6 id="requestViewModalTitle" class="fw-900 mb-0 text-dark">تفاصيل الطلب</h6>
                    <button type="button" onclick="closeEngineerRequestViewModal()" class="btn btn-sm bg-light fw-bold">✕</button>
                </div>
                <div id="requestViewModalBody"></div>
            </div>
        </div>

        <div id="requestFormModalOverlay" class="contracts-modal-overlay" onclick="closeEngineerRequestFormModal(event)">
            <div class="contracts-modal-sheet request-modal-sheet request-form-modal-sheet">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-3">
                    <h6 id="requestFormModalTitle" class="fw-900 mb-0 text-dark">طلب جديد</h6>
                    <button type="button" onclick="closeEngineerRequestFormModal()" class="btn btn-sm bg-light fw-bold">✕</button>
                </div>
                <form id="engineerInlineRequestForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="requestFormMode" value="create">
                    <input type="hidden" id="requestFormRequestId" value="">

                    <div class="mini-field mb-2">
                        <label for="engRequestScope">نوع الطلب</label>
                        <select id="engRequestScope" name="request_scope" required>
                            <option value="general">طلب عام</option>
                            <option value="customer">مرتبط بعميل</option>
                            <option value="site">مرتبط بموقع</option>
                        </select>
                    </div>

                    <div id="engRequestCustomerWrap" class="mini-field mb-2" style="display:none;">
                        <label for="engRequestCustomerId">العميل</label>
                        <select id="engRequestCustomerId" name="customer_id">
                            <option value="">اختر العميل</option>
                            @foreach(($requestCustomers ?? collect()) as $requestCustomer)
                                <option value="{{ $requestCustomer->id }}">{{ $requestCustomer->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="engRequestSiteWrap" class="mini-field mb-2" style="display:none;">
                        <label for="engRequestSiteId">الموقع</label>
                        <select id="engRequestSiteId" name="site_id">
                            <option value="">اختر الموقع</option>
                            @foreach(($requestSites ?? collect()) as $requestSite)
                                <option value="{{ $requestSite->id }}" data-customer-id="{{ $requestSite->customer_id }}">
                                    {{ $requestSite->site_name }} — {{ optional($requestSite->customer)->name ?? 'غير محدد' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mini-field mb-2">
                        <label for="engRequestTitle">عنوان الطلب</label>
                        <input type="text" id="engRequestTitle" name="title" maxlength="160" placeholder="عنوان مختصر للطلب" required>
                    </div>

                    <div class="mini-field mb-2">
                        <label for="engRequestDescription">تفاصيل الطلب</label>
                        <textarea id="engRequestDescription" name="description" maxlength="5000" placeholder="اكتب تفاصيل الطلب بشكل واضح" required></textarea>
                    </div>

                    <div class="mini-field mb-3">
                        <label for="engRequestImage">صورة مرفقة (اختياري)</label>
                        <input type="file" id="engRequestImage" name="image" accept="image/png,image/jpeg,image/jpg,image/webp">
                    </div>

                    <div id="engRequestFormError" class="inline-alert warn" style="display:none;"></div>
                    <button type="submit" id="engRequestSubmitBtn" class="btn-action-main">
                        <i class="fas fa-paper-plane"></i>
                        <span>إرسال الطلب</span>
                    </button>
                </form>
            </div>
        </div>

        <div id="sites-content" class="view-section {{ $activeTab == 'sites' ? 'active' : '' }}">
            <div class="px-4 mb-2"><h6 class="fw-900 text-dark mb-0">المواقع المتاحة في منطقتك</h6></div>
            <div class="px-4 mb-3">
                <div class="site-search-wrap">
                    <i class="fas fa-search text-muted"></i>
                    <input type="text" id="sitesSearchInput" class="site-search-input" placeholder="ابحث باسم الموقع أو العميل...">
                    <button type="button" id="sitesSearchClearBtn" class="site-search-clear">مسح</button>
                </div>
                <div id="sitesSearchMeta" class="site-search-meta"></div>
            </div>

            <div id="sitesCardsWrap">
                @forelse($sites as $site)
                    @php
                        $isCompleted = in_array($site->id, $doneSiteIds);
                        $isPending = in_array($site->id, $pendingSiteIds);
                        $siteCustomerName = optional($site->customer)->name ?? 'غير محدد';
                        $siteMapLink = trim((string) ($site->google_maps_link ?? ''));
                        $hasCoordinates = !is_null($site->latitude) && !is_null($site->longitude) && $site->latitude !== '' && $site->longitude !== '';
                        $mapTargetUrl = $hasCoordinates
                            ? ('https://www.google.com/maps?q=' . $site->latitude . ',' . $site->longitude)
                            : ($siteMapLink !== '' ? $siteMapLink : null);
                        $hasStoredLocation = !is_null($mapTargetUrl);
                        $engineerContractStatus = (string) ($site->engineer_contract_status ?? 'none');
                        if (!in_array($engineerContractStatus, ['new', 'active', 'expiring', 'expired'], true)) {
                            $engineerContractStatus = 'none';
                        }
                    @endphp

                    @if($isCompleted)
                        <div
                            class="premium-card d-flex align-items-center justify-content-between py-3 mx-3 site-card"
                            style="border-right: 6px solid #10b981;"
                            data-site-card
                            data-site-name="{{ $site->site_name }}"
                            data-customer-name="{{ $siteCustomerName }}"
                            data-site-status="تمت زيارته"
                            data-contract-status="{{ $engineerContractStatus }}"
                        >
                            <div>
                                <h6 class="fw-900 text-success mb-1" style="font-size: 1.05rem;">{{ $site->site_name }} <i class="fas fa-check-circle ms-1"></i></h6>
                                <span class="small fw-800 text-muted">العميل: {{ $siteCustomerName }}</span>
                            </div>
                            <div class="site-actions-wrap">
                                @if($hasStoredLocation)
                                    <a href="{{ $mapTargetUrl }}" target="_blank" class="btn-circle border-0" style="width: 40px; height: 40px; background:#ecfdf5; color:#15803d; border:1px solid #bbf7d0;" title="فتح الموقع في Google Maps">
                                        <i class="fas fa-map-location-dot"></i>
                                    </a>
                                @endif
                                <button
                                    type="button"
                                    class="btn-circle border-0 site-activity-btn"
                                    style="width: 40px; height: 40px;"
                                    title="تسجيل نشاط"
                                    onclick="openSiteActivityModal(this)"
                                    data-activity-action="{{ route('engineer.sites.activity.store', $site->id) }}"
                                    data-site-name="{{ $site->site_name }}"
                                    data-customer-name="{{ $siteCustomerName }}"
                                >
                                    <i class="fas fa-square-plus"></i>
                                </button>
                                <span class="badge bg-soft-success">تمت زيارته</span>
                            </div>
                        </div>
                    @elseif($isPending)
                        <div
                            class="premium-card d-flex align-items-center justify-content-between py-3 mx-3 site-card"
                            style="border-right: 6px solid #eab308; background-color: #fefce8;"
                            data-site-card
                            data-site-name="{{ $site->site_name }}"
                            data-customer-name="{{ $siteCustomerName }}"
                            data-site-status="متأخر"
                            data-contract-status="{{ $engineerContractStatus }}"
                        >
                            <div>
                                <h6 class="fw-900 mb-1" style="color: #ca8a04; font-size: 1.05rem;">{{ $site->site_name }} <i class="fas fa-pause-circle ms-1"></i></h6>
                                <span class="small fw-800 text-muted">العميل: {{ $siteCustomerName }}</span>
                            </div>
                            <div class="site-actions-wrap">
                                @if($hasStoredLocation)
                                    <a href="{{ $mapTargetUrl }}" target="_blank" class="btn-circle border-0" style="width: 40px; height: 40px; background:#ecfdf5; color:#15803d; border:1px solid #bbf7d0;" title="فتح الموقع في Google Maps">
                                        <i class="fas fa-map-location-dot"></i>
                                    </a>
                                @endif
                                <button
                                    type="button"
                                    class="btn-circle border-0 site-activity-btn"
                                    style="width: 40px; height: 40px;"
                                    title="تسجيل نشاط"
                                    onclick="openSiteActivityModal(this)"
                                    data-activity-action="{{ route('engineer.sites.activity.store', $site->id) }}"
                                    data-site-name="{{ $site->site_name }}"
                                    data-customer-name="{{ $siteCustomerName }}"
                                >
                                    <i class="fas fa-square-plus"></i>
                                </button>
                                <span class="badge bg-warning text-dark">متأخر</span>
                            </div>
                        </div>
                    @else
                        <div
                            class="premium-card d-flex align-items-center justify-content-between py-3 mx-3 site-card"
                            style="border-right: 6px solid #b32025;"
                            data-site-card
                            data-site-name="{{ $site->site_name }}"
                            data-customer-name="{{ $siteCustomerName }}"
                            data-site-status="جاهز"
                            data-contract-status="{{ $engineerContractStatus }}"
                        >
                            <div>
                                <h6 class="fw-900 text-dark mb-1" style="font-size: 1.05rem;">{{ $site->site_name }}</h6>
                                <span class="small fw-800 text-muted">العميل: {{ $siteCustomerName }}</span>
                            </div>
                            <div class="site-actions-wrap">
                                @if($hasStoredLocation)
                                    <a href="{{ $mapTargetUrl }}" target="_blank" class="btn-circle border-0" style="width: 40px; height: 40px; background:#ecfdf5; color:#15803d; border:1px solid #bbf7d0;" title="فتح الموقع في Google Maps">
                                        <i class="fas fa-map-location-dot"></i>
                                    </a>
                                @endif
                                <button
                                    type="button"
                                    class="btn-circle border-0 site-activity-btn"
                                    style="width: 40px; height: 40px;"
                                    title="تسجيل نشاط"
                                    onclick="openSiteActivityModal(this)"
                                    data-activity-action="{{ route('engineer.sites.activity.store', $site->id) }}"
                                    data-site-name="{{ $site->site_name }}"
                                    data-customer-name="{{ $siteCustomerName }}"
                                >
                                    <i class="fas fa-square-plus"></i>
                                </button>
                            </div>
                        </div>
                    @endif
                @empty
                    <p class="text-center small fw-bold text-muted mt-5">لا توجد مواقع مسجلة.</p>
                @endforelse
            </div>
            <p id="sitesSearchEmptyMsg" class="site-search-empty">لا توجد نتائج مطابقة للبحث.</p>
        </div>

        <div id="siteActivityModalOverlay" class="contracts-modal-overlay" onclick="closeSiteActivityModal(event)">
            <div class="contracts-modal-sheet site-activity-form-wrap">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-3">
                    <h6 id="siteActivityModalTitle" class="fw-900 mb-0 text-dark">تسجيل نشاط موقع</h6>
                    <button type="button" onclick="closeSiteActivityModal()" class="btn btn-sm bg-light fw-bold">✕</button>
                </div>

                <div class="mb-3">
                    <div id="siteActivitySiteName" class="fw-900 text-dark"></div>
                    <div id="siteActivityCustomerName" class="small fw-bold text-muted"></div>
                </div>

                <form id="siteActivityForm" method="POST">
                    @csrf
                    <div class="mini-field mb-2">
                        <label for="siteActivityType">نوع النشاط</label>
                        <select id="siteActivityType" name="activity_type" required>
                            <option value="routine">زيارة دورية</option>
                            <option value="emergency">طوارئ</option>
                            <option value="other">أخرى</option>
                        </select>
                    </div>
                    <div id="siteActivityOtherWrap" class="mini-field mb-2" style="display:none;">
                        <label for="siteActivityOtherName">اسم النشاط</label>
                        <input type="text" id="siteActivityOtherName" name="other_activity_name" maxlength="120" placeholder="اكتب اسم النشاط">
                    </div>
                    <div class="mini-field mb-3">
                        <label for="siteActivityNote">ملاحظات النشاط (اختياري)</label>
                        <textarea id="siteActivityNote" name="activity_note" maxlength="2000" placeholder="أي تفاصيل مهمة للمهمة..."></textarea>
                    </div>
                    <button type="submit" class="btn-action-main">
                        <i class="fas fa-check"></i>
                        تسجيل النشاط وتحويله إلى مهمة
                    </button>
                </form>
            </div>
        </div>

<div id="visits-content" class="view-section {{ $activeTab == 'visits' ? 'active' : '' }}">
    <div class="px-3 mb-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-900 text-dark mb-0" id="visitListTitle">
            <i class="fas fa-calendar-alt text-danger me-1"></i>
            <span id="visitListTitleText">زيارات {{ \Carbon\Carbon::now()->locale('ar')->isoFormat('MMMM YYYY') }}</span>
            <span id="visitListCountBadge" class="badge bg-danger ms-1">{{ $currentMonthVisits->count() }}</span>
        </h6>
    </div>

    @php $allVisitsCollection = $allVisits ?? collect(); @endphp
    @forelse($allVisitsCollection as $item)
        @php
            $visit = $item->visit;
            $visitDate = \Carbon\Carbon::parse($visit->scheduled_date);
            $isOverdue = $visitDate->lt(\Carbon\Carbon::today()) && !$visit->is_completed;
            $latestAtt = $visit->attachments->sortByDesc('id')->first();
            $visitContractStatus = $item->contract_status ?? 'active';
            $visitScope = !empty($item->is_current_month) ? 'month' : 'all';
        @endphp
        <div id="eng-visit-card-{{ $visit->id }}"
             class="visit-month-card {{ $isOverdue ? 'overdue-visit' : '' }}"
             data-visit-card="1"
             data-visit-contract="{{ $visitContractStatus }}"
             data-visit-completed="{{ $visit->is_completed ? 1 : 0 }}"
             data-visit-scope="{{ $visitScope }}">
            @if($isOverdue)
                <div id="eng-overdue-note-{{ $visit->id }}" class="overdue-pill">
                    <i class="fas fa-exclamation-circle" style="font-size:10px;"></i> تاريخ مضى
                </div>
            @else
                <div id="eng-overdue-note-{{ $visit->id }}" class="overdue-pill" style="display:none;">
                    <i class="fas fa-exclamation-circle" style="font-size:10px;"></i> تاريخ مضى
                </div>
            @endif
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <div class="fw-900 eng-visit-site-name" style="font-size:14px; color: {{ $isOverdue ? '#dc2626' : '#1e293b' }};">{{ $item->site_name }}</div>
                    <div class="small fw-bold text-muted">{{ optional($item->customer)->name ?? 'غير محدد' }}</div>
                </div>
                <div id="eng-visit-date-{{ $visit->id }}" class="fw-900 text-end" style="font-size:13px; color: {{ $isOverdue ? '#dc2626' : '#64748b' }};" dir="ltr">{{ $visitDate->format('Y-m-d') }}</div>
            </div>

            <form class="eng-visit-toggle-form" data-visit-id="{{ $visit->id }}" action="{{ route('visits.toggle', $visit->id) }}" method="POST">
                @csrf
                @if($visit->is_completed)
                    <button id="eng-status-btn-{{ $visit->id }}" type="submit" class="visit-status-btn completed"><i class="fas fa-check-circle"></i> مكتملة</button>
                @else
                    <button id="eng-status-btn-{{ $visit->id }}" type="submit" class="visit-status-btn upcoming"><i class="fas fa-calendar-alt"></i> تغيير الحالة</button>
                @endif
            </form>

            <div id="eng-doc-section-{{ $visit->id }}" style="{{ $visit->is_completed ? '' : 'display:none;' }}">
                <div id="eng-doc-actions-{{ $visit->id }}" class="visit-doc-actions" style="{{ $latestAtt ? '' : 'display:none;' }}">
                    <a id="eng-doc-view-{{ $visit->id }}" href="{{ $latestAtt ? route('visits.document.view', $latestAtt->id) : '#' }}" target="_blank" class="visit-doc-link" style="{{ $latestAtt ? '' : 'display:none;' }}"><i class="fas fa-eye me-1"></i> عرض المرفق</a>
                    <button type="button" class="visit-doc-btn" style="margin-top:0;" onclick="engToggleDocUpload({{ $visit->id }})"><i class="fas fa-sync me-1"></i> استبدال</button>
                </div>
                <button id="eng-doc-primary-btn-{{ $visit->id }}" type="button" class="visit-doc-btn" style="{{ $latestAtt ? 'display:none;' : '' }}" onclick="engToggleDocUpload({{ $visit->id }})"><i class="fas fa-paperclip me-1"></i> توثيق الزيارة</button>

                <div id="eng-doc-upload-{{ $visit->id }}" class="visit-doc-upload-box">
                    <form class="eng-doc-upload-form" data-visit-id="{{ $visit->id }}" action="{{ route('visits.document', $visit->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="file" accept="application/pdf,image/*" required class="form-control form-control-sm mb-2">
                        <input type="text" name="notes" class="form-control form-control-sm mb-2" placeholder="ملاحظة (اختياري)">
                        <button type="submit" class="visit-doc-submit">رفع التوثيق</button>
                    </form>
                    <small class="text-muted fw-bold">PDF أو صورة | أقصى حجم: 5MB</small>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-5">
            <i class="fas fa-calendar-times fa-2x text-muted mb-3"></i>
            <div class="fw-900 text-dark">لا توجد زيارات مجدولة</div>
            <div class="small text-muted fw-bold">في منطقة عملك</div>
        </div>
    @endforelse

    <div id="visitsFilterEmptyState" class="visit-filter-empty">
        لا توجد زيارات مطابقة للفلاتر الحالية.
    </div>
</div>

<div id="contractsModalOverlay" class="contracts-modal-overlay" onclick="closeContractsModal(event)">
    <div class="contracts-modal-sheet">
        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-3">
            <h6 id="contracts-modal-title" class="fw-900 mb-0 text-dark"></h6>
            <button onclick="closeContractsModal()" class="btn btn-sm bg-light fw-bold">✕</button>
        </div>
        <div id="contracts-modal-body"></div>
    </div>
</div>
    </div>
</div>

@php
$contractGroups = [
    'active'   => ['label'=>'العقود السارية','items'=>$contractsActive],
    'expiring' => ['label'=>'العقود التي تنتهي قريباً','items'=>$contractsExpiringSoon],
    'expired'  => ['label'=>'العقود المنتهية','items'=>$contractsExpired],
    'upcoming' => ['label'=>'العقود القادمة','items'=>$contractsUpcoming],
];
$contractJson = [];
foreach ($contractGroups as $key => $group) {
    $contractJson[$key] = [
        'label' => $group['label'],
        'items' => $group['items']->map(fn($s) => [
            'site'     => $s->site_name,
            'customer' => optional($s->customer)->name ?? 'غير محدد',
            'start'    => $s->contract_start,
            'end'      => $s->contract_end,
        ])->values()->toArray(),
    ];
}

$engineerRequestsJson = ($engineerRequests ?? collect())->map(function ($requestItem) {
    $adminResponse = trim((string) (
        $requestItem->admin_response
        ?? $requestItem->response_note
        ?? $requestItem->manager_reply
        ?? $requestItem->manager_note
        ?? ''
    ));

    return [
        'id' => (int) $requestItem->id,
        'request_scope' => (string) ($requestItem->request_scope ?? 'general'),
        'title' => (string) ($requestItem->title ?? ''),
        'description' => (string) ($requestItem->description ?? ''),
        'status' => (string) ($requestItem->status ?? 'pending'),
        'customer_id' => $requestItem->customer_id ? (int) $requestItem->customer_id : null,
        'site_id' => $requestItem->site_id ? (int) $requestItem->site_id : null,
        'customer_name' => (string) (optional($requestItem->customer)->name ?? ''),
        'site_name' => (string) (optional($requestItem->site)->site_name ?? ''),
        'created_at' => (string) optional($requestItem->created_at)->format('Y-m-d H:i'),
        'image_url' => $requestItem->image_path ? \Illuminate\Support\Facades\Storage::url($requestItem->image_path) : null,
        'admin_response' => $adminResponse,
    ];
})->values()->toArray();
@endphp
<script>
    window.contractData = @json($contractJson);
    window.engineerRequestsData = @json($engineerRequestsJson);
    window.engineerRequestStoreUrl = @json(route('engineer.requests.store'));
    window.engineerRequestUpdateUrlTemplate = @json(route('engineer.requests.update', ['engineerRequest' => '__ID__']));
</script>

<script src="{{ asset('libs/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('libs/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script>
    function updateStatsPanel(tabId) {
        document.querySelectorAll('.stats-container').forEach(panel => panel.classList.remove('active'));
        const targetStats = document.getElementById('stats-' + tabId);
        if (targetStats) targetStats.classList.add('active');
    }

    function syncStickyHeaderSpacer() {
        const stack = document.querySelector('.sticky-header-stack');
        const spacer = document.getElementById('stickyHeaderSpacer');
        if (!stack || !spacer) return;
        const height = Math.ceil(stack.getBoundingClientRect().height);
        spacer.style.height = height + 'px';
    }

    function switchTab(tabId) {
        document.querySelectorAll('.view-section').forEach(section => section.classList.remove('active'));
        const targetContent = document.getElementById(tabId + '-content');
        if (targetContent) targetContent.classList.add('active');

        const tabs = ['tasks', 'sites', 'requests', 'visits'];
        tabs.forEach(t => {
            const btn = document.getElementById('btn-' + t);
            if (!btn) return;
            if (t === tabId) {
                btn.classList.add('active-tab');
            } else {
                btn.classList.remove('active-tab');
            }
        });
        updateStatsPanel(tabId);
        if (tabId === 'sites' && typeof window.applySitesFilters === 'function') {
            window.applySitesFilters();
        }
        if (tabId === 'requests' && typeof renderEngineerRequestsList === 'function') {
            renderEngineerRequestsList();
        }
        if (tabId === 'visits' && typeof window.applyVisitsFilters === 'function') {
            window.applyVisitsFilters();
        }
    }

    function focusTodayTask(taskId) {
        switchTab('tasks');
        const progressCard = document.getElementById('filter-progress');
        if (progressCard) {
            filterTasks('progress', progressCard);
        }
        const taskCard = document.getElementById('task-' + taskId);
        if (!taskCard) return;

        taskCard.setAttribute('open', 'open');
        taskCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
        taskCard.classList.add('task-focus-flash');
        setTimeout(() => taskCard.classList.remove('task-focus-flash'), 2200);
    }

    function filterTasks(status, card) {
        document.querySelectorAll('.task-stat-card').forEach(c => c.classList.remove('active-filter'));
        if (card) card.classList.add('active-filter');

        switchTab('tasks');
        const tasks = document.querySelectorAll('.task-item');
        const title = document.getElementById('task-view-title');
        let visibleCount = 0;

        tasks.forEach(task => {
            const taskStatus = task.getAttribute('data-status');
            let matched = false;

            if (status === 'pending') {
                matched = (taskStatus === 'pending' || taskStatus === 'canceled');
            } else {
                matched = (taskStatus === status);
            }

            task.removeAttribute('open');

            if (matched) {
                task.style.display = 'block';
                visibleCount++;
            } else {
                task.style.display = 'none';
            }
        });

        if (title) {
            if (status === 'done') title.innerText = 'المهام المكتملة (' + visibleCount + ')';
            else if (status === 'progress') title.innerText = 'مهام قيد التنفيذ (' + visibleCount + ')';
            else if (status === 'pending') title.innerText = 'مهام متأخرة / متوقفة (' + visibleCount + ')';
        }

        const emptyMsg = document.getElementById('empty-tasks-msg');
        if (emptyMsg) emptyMsg.style.display = visibleCount === 0 ? 'block' : 'none';
    }

    function showEngToast(message, type = 'success') {
        let wrap = document.getElementById('app-toast-wrap');
        if (!wrap) {
            wrap = document.createElement('div');
            wrap.id = 'app-toast-wrap';
            wrap.style.cssText = 'position:fixed;top:20px;right:20px;z-index:4000;display:flex;flex-direction:column;gap:8px;max-width:300px;';
            document.body.appendChild(wrap);
        }
        const toast = document.createElement('div');
        const bg = type === 'success' ? '#16a34a' : '#dc2626';
        toast.style.cssText = `background:${bg};color:#fff;border-radius:10px;padding:10px 14px;font-size:13px;font-weight:900;box-shadow:0 6px 18px rgba(0,0,0,.2);`;
        toast.textContent = message;
        wrap.appendChild(toast);
        setTimeout(() => { toast.style.transition = 'opacity .2s'; toast.style.opacity = '0'; setTimeout(() => toast.remove(), 220); }, 2600);
    }

    function normalizeApiMessage(message, fallback = '') {
        if (typeof message !== 'string') return fallback;
        const text = message.trim();
        if (!text) return fallback;

        // Detect common mojibake patterns and fallback to a clean local Arabic message.
        const looksCorrupted = /(?:Ã|Â|Ø|Ù|â€|â„|Ð|Ñ)/.test(text) && !(/[ء-ي]/.test(text));
        return looksCorrupted ? fallback : text;
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    let visitPrimaryMode = 'month';
    let visitExcludeExpired = false;
    function syncVisitPrimaryButtons() {
        document.querySelectorAll('[data-visit-primary-btn]').forEach((btn) => {
            const key = (btn.getAttribute('data-filter') || '').toLowerCase();
            btn.classList.toggle('active-filter', key === visitPrimaryMode);
        });
    }

    function syncVisitExcludeButton() {
        const btn = document.querySelector('[data-visit-exclude-btn]');
        if (!btn) return;
        btn.classList.toggle('active-filter', visitExcludeExpired);
        btn.setAttribute('aria-pressed', visitExcludeExpired ? 'true' : 'false');
    }

    function setVisitPrimaryMode(mode, button = null) {
        const key = (mode || '').toString().toLowerCase();
        if (!['month', 'all', 'completed', 'remaining'].includes(key)) return;
        visitPrimaryMode = key;
        syncVisitPrimaryButtons();

        if (typeof window.applyVisitsFilters === 'function') {
            window.applyVisitsFilters();
        }
    }

    function toggleVisitExcludeExpired(button = null) {
        visitExcludeExpired = !visitExcludeExpired;
        syncVisitExcludeButton();

        if (typeof window.applyVisitsFilters === 'function') {
            window.applyVisitsFilters();
        }
    }

    function applyVisitsFilters() {
        const cards = Array.from(document.querySelectorAll('[data-visit-card="1"]'));
        const titleTextEl = document.getElementById('visitListTitleText');
        const countBadgeEl = document.getElementById('visitListCountBadge');
        const emptyEl = document.getElementById('visitsFilterEmptyState');

        let visibleCount = 0;
        cards.forEach((card) => {
            const cardScope = (card.getAttribute('data-visit-scope') || 'all').toLowerCase();
            const cardContract = (card.getAttribute('data-visit-contract') || '').toLowerCase();
            const isCompleted = (card.getAttribute('data-visit-completed') || '0') === '1';

            let primaryMatch = true;
            if (visitPrimaryMode === 'month') {
                primaryMatch = cardScope === 'month';
            } else if (visitPrimaryMode === 'completed') {
                primaryMatch = isCompleted;
            } else if (visitPrimaryMode === 'remaining') {
                primaryMatch = !isCompleted;
            }

            const excludeExpiredMatch = visitExcludeExpired ? cardContract !== 'expired' : true;
            const visible = primaryMatch && excludeExpiredMatch;

            card.style.display = visible ? '' : 'none';
            if (visible) visibleCount++;
        });

        if (countBadgeEl) {
            countBadgeEl.textContent = String(visibleCount);
        }

        if (titleTextEl) {
            if (visitPrimaryMode === 'month') {
                titleTextEl.textContent = 'زيارات {{ \Carbon\Carbon::now()->locale("ar")->isoFormat("MMMM YYYY") }}';
            } else if (visitPrimaryMode === 'completed') {
                titleTextEl.textContent = 'الزيارات المكتملة';
            } else if (visitPrimaryMode === 'remaining') {
                titleTextEl.textContent = 'الزيارات المتبقية';
            } else {
                titleTextEl.textContent = 'جميع الزيارات';
            }
        }

        if (emptyEl) {
            emptyEl.style.display = cards.length > 0 && visibleCount === 0 ? 'block' : 'none';
        }
    }
    window.setVisitPrimaryMode = setVisitPrimaryMode;
    window.toggleVisitExcludeExpired = toggleVisitExcludeExpired;
    window.applyVisitsFilters = applyVisitsFilters;

    window.openContractsModal = function (type) {
        const overlay = document.getElementById('contractsModalOverlay');
        const title = document.getElementById('contracts-modal-title');
        const body = document.getElementById('contracts-modal-body');
        const group = window.contractData?.[type];
        if (!overlay || !title || !body || !group) return;

        title.textContent = group.label || 'تفاصيل العقود';

        if (!Array.isArray(group.items) || group.items.length === 0) {
            body.innerHTML = '<div class="text-center py-4 small fw-bold text-muted">لا توجد عناصر في هذا التصنيف حالياً.</div>';
        } else {
            body.innerHTML = group.items.map((item) => `
                <div class="contract-item">
                    <div>
                        <div class="fw-900 text-dark">${escapeHtml(item.site)}</div>
                        <div class="small fw-bold text-muted">${escapeHtml(item.customer)}</div>
                    </div>
                    <div class="text-start" dir="ltr">
                        <div class="small fw-bold text-muted">${escapeHtml(item.start)}</div>
                        <div class="small fw-bold text-muted">${escapeHtml(item.end)}</div>
                    </div>
                </div>
            `).join('');
        }

        overlay.style.display = 'flex';
    };

    window.closeContractsModal = function (event) {
        const overlay = document.getElementById('contractsModalOverlay');
        if (!overlay) return;
        if (event && event.target && event.target !== overlay) return;
        overlay.style.display = 'none';
    };

    function openSiteActivityModal(triggerButton) {
        const overlay = document.getElementById('siteActivityModalOverlay');
        const form = document.getElementById('siteActivityForm');
        const title = document.getElementById('siteActivityModalTitle');
        const siteNameEl = document.getElementById('siteActivitySiteName');
        const customerNameEl = document.getElementById('siteActivityCustomerName');
        const typeSelect = document.getElementById('siteActivityType');
        const otherWrap = document.getElementById('siteActivityOtherWrap');
        const otherInput = document.getElementById('siteActivityOtherName');

        if (!overlay || !form || !triggerButton) return;

        const action = triggerButton.getAttribute('data-activity-action') || '';
        const siteName = triggerButton.getAttribute('data-site-name') || 'الموقع';
        const customerName = triggerButton.getAttribute('data-customer-name') || 'غير محدد';

        form.reset();
        form.action = action;
        if (title) title.textContent = 'تسجيل نشاط موقع';
        if (siteNameEl) siteNameEl.textContent = siteName;
        if (customerNameEl) customerNameEl.textContent = 'العميل: ' + customerName;

        if (typeSelect) typeSelect.value = 'routine';
        if (otherWrap) otherWrap.style.display = 'none';
        if (otherInput) {
            otherInput.required = false;
            otherInput.value = '';
        }

        overlay.style.display = 'flex';
    }

    function closeSiteActivityModal(event) {
        const overlay = document.getElementById('siteActivityModalOverlay');
        if (!overlay) return;

        if (event && event.target && event.target !== overlay) return;
        overlay.style.display = 'none';
    }

    let activeSiteContractFilter = 'all';
    function setSiteContractFilter(filterKey, card = null) {
        activeSiteContractFilter = (filterKey || 'all').toString();
        document.querySelectorAll('.site-stat-card').forEach(c => c.classList.remove('active-filter'));
        const targetCard = card || document.querySelector(`.site-stat-card[data-filter="${activeSiteContractFilter}"]`);
        if (targetCard) targetCard.classList.add('active-filter');
        if (typeof window.applySitesFilters === 'function') {
            window.applySitesFilters();
        }
    }

    function toggleOtherActivityInput() {
        const typeSelect = document.getElementById('siteActivityType');
        const otherWrap = document.getElementById('siteActivityOtherWrap');
        const otherInput = document.getElementById('siteActivityOtherName');
        if (!typeSelect || !otherWrap || !otherInput) return;

        const shouldShow = typeSelect.value === 'other';
        otherWrap.style.display = shouldShow ? 'block' : 'none';
        otherInput.required = shouldShow;
        if (!shouldShow) otherInput.value = '';
    }

    function initSitesLiveSearch() {
        const searchInput = document.getElementById('sitesSearchInput');
        const clearBtn = document.getElementById('sitesSearchClearBtn');
        const metaEl = document.getElementById('sitesSearchMeta');
        const emptyEl = document.getElementById('sitesSearchEmptyMsg');
        const cards = Array.from(document.querySelectorAll('[data-site-card]'));

        if (!searchInput) return;

        const normalize = (value) => (value || '').toString().trim().toLowerCase();
        const total = cards.length;

        const applyFilter = () => {
            const query = normalize(searchInput.value);
            let visible = 0;

            const contractLabelMap = {
                all: 'الكل',
                new: 'عقد جديد',
                active: 'ساري',
                expiring: 'على وشك الانتهاء',
                expired: 'منتهي',
            };

            cards.forEach((card) => {
                const siteName = normalize(card.getAttribute('data-site-name'));
                const customerName = normalize(card.getAttribute('data-customer-name'));
                const siteStatus = normalize(card.getAttribute('data-site-status'));
                const contractStatus = normalize(card.getAttribute('data-contract-status'));
                const matchesContract = activeSiteContractFilter === 'all' || contractStatus === activeSiteContractFilter;
                const matchesSearch = query === '' || siteName.includes(query) || customerName.includes(query) || siteStatus.includes(query);
                const matched = matchesContract && matchesSearch;
                card.style.setProperty('display', matched ? 'flex' : 'none', 'important');
                if (matched) visible++;
            });

            if (clearBtn) clearBtn.style.display = query === '' ? 'none' : 'inline-flex';
            if (metaEl) {
                const label = contractLabelMap[activeSiteContractFilter] || contractLabelMap.all;
                metaEl.textContent = query === ''
                    ? ('الفلتر: ' + label + ' | النتائج: ' + visible + ' من ' + total)
                    : ('الفلتر: ' + label + ' | النتائج: ' + visible + ' من ' + total);
            }
            if (emptyEl) {
                const shouldShowEmpty = total > 0 && visible === 0;
                emptyEl.style.display = shouldShowEmpty ? 'block' : 'none';
            }
        };
        window.applySitesFilters = applyFilter;

        searchInput.addEventListener('input', applyFilter);
        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                searchInput.value = '';
                applyFilter();
                searchInput.focus();
            });
        }

        setSiteContractFilter(activeSiteContractFilter);
    }

    let activeEngineerRequestFilter = 'all';

    function getEngineerRequestStatusMeta(status) {
        if (status === 'closed') {
            return { label: 'مكتملة', cls: 'bg-soft-success' };
        }
        if (status === 'reviewed') {
            return { label: 'قيد التنفيذ', cls: 'bg-soft-primary' };
        }
        return { label: 'معلقة', cls: 'bg-soft-warning' };
    }

    function getEngineerRequestScopeLabel(scope) {
        if (scope === 'site') return 'مرتبط بموقع';
        if (scope === 'customer') return 'مرتبط بعميل';
        return 'طلب عام';
    }

    function getEngineerRequestContextText(item) {
        if (item.request_scope === 'site') {
            const siteName = item.site_name || 'غير محدد';
            const customerName = item.customer_name || 'غير محدد';
            return 'الموقع: ' + siteName + ' — العميل: ' + customerName;
        }
        if (item.request_scope === 'customer') {
            return 'العميل: ' + (item.customer_name || 'غير محدد');
        }
        return 'طلب عام غير مرتبط بعميل أو موقع';
    }

    function getEngineerRequestUpdateUrl(requestId) {
        return (window.engineerRequestUpdateUrlTemplate || '').replace('__ID__', String(requestId));
    }

    function refreshEngineerRequestCounters() {
        const items = Array.isArray(window.engineerRequestsData) ? window.engineerRequestsData : [];
        const counts = {
            all: items.length,
            pending: items.filter(item => item.status === 'pending').length,
            processed: items.filter(item => item.status === 'reviewed' || item.status === 'closed').length,
        };

        const statTotalEl = document.getElementById('req-stat-total');
        const statPendingEl = document.getElementById('req-stat-pending');
        const statProcessedEl = document.getElementById('req-stat-processed');
        if (statTotalEl) statTotalEl.textContent = String(counts.all);
        if (statPendingEl) statPendingEl.textContent = String(counts.pending);
        if (statProcessedEl) statProcessedEl.textContent = String(counts.processed);
    }

    function renderEngineerRequestsList() {
        const listWrap = document.getElementById('engineerRequestsList');
        const emptyEl = document.getElementById('engineerRequestsEmpty');
        if (!listWrap || !emptyEl) return;

        const items = Array.isArray(window.engineerRequestsData) ? window.engineerRequestsData : [];
        const filtered = items.filter((item) => {
            if (activeEngineerRequestFilter === 'all') return true;
            if (activeEngineerRequestFilter === 'processed') {
                return item.status === 'reviewed' || item.status === 'closed';
            }
            return (item.status || 'pending') === activeEngineerRequestFilter;
        });

        if (filtered.length === 0) {
            listWrap.innerHTML = '';
            emptyEl.style.display = 'block';
            return;
        }

        emptyEl.style.display = 'none';
        listWrap.innerHTML = filtered.map((item) => {
            const statusMeta = getEngineerRequestStatusMeta(item.status);
            const contextText = getEngineerRequestContextText(item);
            const createdAt = item.created_at || '-';
            const canEdit = item.status === 'pending';

            return `
                <div class="request-row-card">
                    <div class="request-row-main">
                        <div class="request-row-title-wrap">
                            <h6 class="request-row-title">${escapeHtml(item.title || '')}</h6>
                            <div class="request-row-sub">${escapeHtml(contextText)}</div>
                        </div>
                        <div class="request-row-meta">
                            <span class="status-badge ${statusMeta.cls}">${escapeHtml(statusMeta.label)}</span>
                        </div>
                        <div class="request-row-date" dir="ltr">${escapeHtml(createdAt)}</div>
                        <div class="request-row-actions">
                            <button type="button" class="request-icon-btn view-btn" onclick="openEngineerRequestViewModal(${Number(item.id)})" title="عرض الطلب">
                                <i class="fas fa-eye"></i>
                            </button>
                            ${canEdit ? `
                                <button type="button" class="request-icon-btn edit-btn" onclick="openEngineerRequestFormModal(${Number(item.id)})" title="تعديل الطلب">
                                    <i class="fas fa-pen"></i>
                                </button>
                            ` : ''}
                        </div>
                        ${(item.status === 'closed' || item.status === 'reviewed') ? '<span class="request-processing-note">تمت المعالجة</span>' : ''}
                    </div>
                </div>
            `;
        }).join('');
    }

    function setEngineerRequestFilter(filterKey, card = null) {
        activeEngineerRequestFilter = (filterKey || 'all').toString();
        document.querySelectorAll('[data-req-filter-control]').forEach(btn => btn.classList.remove('active-filter'));
        const targetBtn = card || document.querySelector(`[data-req-filter-control][data-filter="${activeEngineerRequestFilter}"]`);
        if (targetBtn) targetBtn.classList.add('active-filter');
        renderEngineerRequestsList();
    }

    function openEngineerRequestViewModal(requestId) {
        const overlay = document.getElementById('requestViewModalOverlay');
        const titleEl = document.getElementById('requestViewModalTitle');
        const bodyEl = document.getElementById('requestViewModalBody');
        if (!overlay || !titleEl || !bodyEl) return;

        const items = Array.isArray(window.engineerRequestsData) ? window.engineerRequestsData : [];
        const item = items.find(r => Number(r.id) === Number(requestId));
        if (!item) return;

        const statusMeta = getEngineerRequestStatusMeta(item.status);
        const scopeLabel = getEngineerRequestScopeLabel(item.request_scope);
        const contextText = getEngineerRequestContextText(item);
        const adminResponse = (item.admin_response || '').trim();
        const imageLink = item.image_url
            ? `<a href="${escapeHtml(item.image_url)}" target="_blank" class="doc-link mt-2"><i class="fas fa-image"></i> عرض الصورة المرفقة</a>`
            : '<div class="small fw-bold text-muted mt-2">لا توجد صورة مرفقة.</div>';

        titleEl.textContent = item.title || 'تفاصيل الطلب';
        bodyEl.innerHTML = `
            <div class="d-flex gap-2 flex-wrap mb-2">
                <span class="status-badge bg-soft-slate">${escapeHtml(scopeLabel)}</span>
                <span class="status-badge ${statusMeta.cls}">${escapeHtml(statusMeta.label)}</span>
                <span class="status-badge bg-soft-slate" dir="ltr">${escapeHtml(item.created_at || '-')}</span>
            </div>
            <div class="small fw-800 text-muted mb-2">${escapeHtml(contextText)}</div>
            <div class="small fw-bold text-dark" style="line-height:1.9; white-space:pre-line;">${escapeHtml(item.description || '')}</div>
            <div class="request-admin-reply-box">
                <div class="k">رد الإدارة</div>
                <div class="v">${escapeHtml(adminResponse || 'لا يوجد رد من الإدارة حتى الآن.')}</div>
            </div>
            ${imageLink}
        `;

        overlay.style.display = 'flex';
    }

    function closeEngineerRequestViewModal(event) {
        const overlay = document.getElementById('requestViewModalOverlay');
        if (!overlay) return;
        if (event && event.target && event.target !== overlay) return;
        overlay.style.display = 'none';
    }

    function syncEngineerRequestScopeFields() {
        const scopeSelect = document.getElementById('engRequestScope');
        const customerWrap = document.getElementById('engRequestCustomerWrap');
        const siteWrap = document.getElementById('engRequestSiteWrap');
        const customerSelect = document.getElementById('engRequestCustomerId');
        const siteSelect = document.getElementById('engRequestSiteId');
        if (!scopeSelect || !customerWrap || !siteWrap || !customerSelect || !siteSelect) return;

        const scope = (scopeSelect.value || 'general').trim();
        customerWrap.style.display = scope === 'customer' ? 'block' : 'none';
        siteWrap.style.display = scope === 'site' ? 'block' : 'none';

        if (scope === 'general') {
            customerSelect.value = '';
            siteSelect.value = '';
        } else if (scope === 'customer') {
            siteSelect.value = '';
        }
    }

    function openEngineerRequestFormModal(requestId = null) {
        const overlay = document.getElementById('requestFormModalOverlay');
        const titleEl = document.getElementById('requestFormModalTitle');
        const form = document.getElementById('engineerInlineRequestForm');
        const modeInput = document.getElementById('requestFormMode');
        const requestIdInput = document.getElementById('requestFormRequestId');
        const scopeInput = document.getElementById('engRequestScope');
        const customerInput = document.getElementById('engRequestCustomerId');
        const siteInput = document.getElementById('engRequestSiteId');
        const titleInput = document.getElementById('engRequestTitle');
        const descInput = document.getElementById('engRequestDescription');
        const imageInput = document.getElementById('engRequestImage');
        const submitBtn = document.getElementById('engRequestSubmitBtn');
        const errorBox = document.getElementById('engRequestFormError');
        if (!overlay || !titleEl || !form || !modeInput || !requestIdInput || !scopeInput || !customerInput || !siteInput || !titleInput || !descInput || !imageInput || !submitBtn) return;

        form.reset();
        if (errorBox) {
            errorBox.style.display = 'none';
            errorBox.textContent = '';
        }
        imageInput.value = '';

        const isEditing = requestId !== null && requestId !== undefined;
        if (isEditing) {
            const items = Array.isArray(window.engineerRequestsData) ? window.engineerRequestsData : [];
            const item = items.find(r => Number(r.id) === Number(requestId));
            if (!item) return;
            if (item.status !== 'pending') {
                showEngToast('يمكن تعديل الطلبات المعلقة فقط.', 'error');
                return;
            }

            modeInput.value = 'edit';
            requestIdInput.value = String(item.id);
            titleEl.textContent = 'تعديل الطلب المعلق';
            submitBtn.querySelector('span').textContent = 'حفظ التعديل';

            scopeInput.value = item.request_scope || 'general';
            customerInput.value = item.customer_id ? String(item.customer_id) : '';
            siteInput.value = item.site_id ? String(item.site_id) : '';
            titleInput.value = item.title || '';
            descInput.value = item.description || '';
        } else {
            modeInput.value = 'create';
            requestIdInput.value = '';
            titleEl.textContent = 'طلب جديد';
            submitBtn.querySelector('span').textContent = 'إرسال الطلب';
            scopeInput.value = 'general';
        }

        syncEngineerRequestScopeFields();
        overlay.style.display = 'flex';
    }

    function closeEngineerRequestFormModal(event) {
        const overlay = document.getElementById('requestFormModalOverlay');
        if (!overlay) return;
        if (event && event.target && event.target !== overlay) return;
        overlay.style.display = 'none';
    }

    function upsertEngineerRequestInMemory(requestItem) {
        if (!requestItem || !requestItem.id) return;
        const items = Array.isArray(window.engineerRequestsData) ? window.engineerRequestsData : [];
        const index = items.findIndex(item => Number(item.id) === Number(requestItem.id));
        if (index >= 0) {
            items[index] = requestItem;
        } else {
            items.unshift(requestItem);
        }
        window.engineerRequestsData = items;
    }

    function extractRequestValidationMessage(errorsObj) {
        if (!errorsObj || typeof errorsObj !== 'object') return '';
        for (const key of Object.keys(errorsObj)) {
            const value = errorsObj[key];
            if (Array.isArray(value) && value.length > 0) {
                return String(value[0] || '');
            }
            if (typeof value === 'string' && value.trim() !== '') {
                return value.trim();
            }
        }
        return '';
    }

    function initEngineerRequestsBoard() {
        const form = document.getElementById('engineerInlineRequestForm');
        const scopeInput = document.getElementById('engRequestScope');
        const siteInput = document.getElementById('engRequestSiteId');
        const customerInput = document.getElementById('engRequestCustomerId');
        const submitBtn = document.getElementById('engRequestSubmitBtn');
        const errorBox = document.getElementById('engRequestFormError');
        const modeInput = document.getElementById('requestFormMode');
        const requestIdInput = document.getElementById('requestFormRequestId');

        refreshEngineerRequestCounters();
        setEngineerRequestFilter(activeEngineerRequestFilter);

        if (scopeInput) {
            scopeInput.addEventListener('change', syncEngineerRequestScopeFields);
        }

        if (siteInput && customerInput) {
            siteInput.addEventListener('change', function () {
                const selected = this.options[this.selectedIndex];
                const customerId = selected?.dataset?.customerId || '';
                if (customerId) customerInput.value = String(customerId);
            });
        }

        if (!form || !submitBtn || !modeInput || !requestIdInput) return;
        if (form.dataset.ajaxBound === '1') return;
        form.dataset.ajaxBound = '1';

        form.addEventListener('submit', async function (event) {
            event.preventDefault();

            if (errorBox) {
                errorBox.style.display = 'none';
                errorBox.textContent = '';
            }

            const mode = (modeInput.value || 'create').trim();
            const requestId = requestIdInput.value ? Number(requestIdInput.value) : null;
            const endpoint = mode === 'edit' && requestId
                ? getEngineerRequestUpdateUrl(requestId)
                : (window.engineerRequestStoreUrl || '');

            if (!endpoint) return;

            const originalBtnHtml = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>جارٍ الحفظ...</span>';

            try {
                const formData = new FormData(form);
                if (mode === 'edit') {
                    formData.append('_method', 'PUT');
                }

                const res = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                let data = null;
                try { data = await res.json(); } catch (_) {}

                if (!res.ok) {
                    const validationMessage = extractRequestValidationMessage(data?.errors);
                    const msg = validationMessage || normalizeApiMessage(data?.message, 'تعذر حفظ الطلب. تأكد من البيانات ثم حاول مرة أخرى.');
                    if (errorBox) {
                        errorBox.textContent = msg;
                        errorBox.style.display = 'block';
                    }
                    throw new Error(msg);
                }

                if (data?.request_item) {
                    upsertEngineerRequestInMemory(data.request_item);
                    refreshEngineerRequestCounters();
                    renderEngineerRequestsList();
                }

                closeEngineerRequestFormModal();
                showEngToast(normalizeApiMessage(data?.message, mode === 'edit' ? 'تم تعديل الطلب بنجاح.' : 'تم إرسال الطلب بنجاح.'));
            } catch (error) {
                showEngToast(error.message || 'تعذر حفظ الطلب.', 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
            }
        });
    }

    function engToggleDocUpload(visitId) {
        const box = document.getElementById('eng-doc-upload-' + visitId);
        if (!box) return;
        box.style.display = (box.style.display === 'none' || !box.style.display) ? 'block' : 'none';
    }

    function getTaskStatusMeta(status) {
        if (status === 'done') {
            return { text: 'مكتملة', cls: 'bg-soft-success', icon: 'fa-check-circle' };
        }
        if (status === 'pending' || status === 'canceled') {
            return { text: 'متوقف / متأخر', cls: 'bg-soft-danger', icon: 'fa-pause-circle' };
        }
        return { text: 'قيد التنفيذ', cls: 'bg-soft-warning', icon: 'fa-person-digging' };
    }

    function refreshTaskCardsCounters() {
        const cards = Array.from(document.querySelectorAll('.task-item'));
        const progress = cards.filter(card => card.getAttribute('data-status') === 'progress').length;
        const done = cards.filter(card => card.getAttribute('data-status') === 'done').length;
        const pending = cards.filter(card => {
            const s = card.getAttribute('data-status');
            return s === 'pending' || s === 'canceled';
        }).length;

        const progressNum = document.querySelector('#filter-progress .stat-num');
        const doneNum = document.querySelector('#filter-done .stat-num');
        const pendingNum = document.querySelector('#filter-pending .stat-num');
        if (progressNum) progressNum.textContent = String(progress);
        if (doneNum) doneNum.textContent = String(done);
        if (pendingNum) pendingNum.textContent = String(pending);
    }

    function refreshCurrentTaskFilter() {
        const activeCard = document.querySelector('.task-stat-card.active-filter');
        if (activeCard) {
            if (activeCard.id === 'filter-progress') {
                filterTasks('progress', activeCard);
                return;
            }
            if (activeCard.id === 'filter-done') {
                filterTasks('done', activeCard);
                return;
            }
            if (activeCard.id === 'filter-pending') {
                filterTasks('pending', activeCard);
                return;
            }
        }

        const progressCard = document.getElementById('filter-progress');
        if (progressCard) {
            filterTasks('progress', progressCard);
        }
    }

    function initEngineerTaskUpdateForms() {
        document.querySelectorAll('form.eng-task-update-form').forEach(form => {
            if (form.dataset.ajaxBound === '1') return;
            form.dataset.ajaxBound = '1';

            form.addEventListener('submit', async function (event) {
                event.preventDefault();
                const taskId = this.getAttribute('data-task-id');
                const card = document.getElementById('task-' + taskId);
                const submitBtn = this.querySelector('button[type="submit"]');
                const statusSelect = this.querySelector('select[name="status"]');
                const reportField = this.querySelector('textarea[name="report"]');
                if (!card || !statusSelect || !reportField || !submitBtn) return;

                const selectedStatus = (statusSelect.value || '').trim();
                const reportText = (reportField.value || '').trim();
                const requiresDoc = card.getAttribute('data-doc-required') === '1';
                const hasDoc = card.getAttribute('data-has-doc') === '1';

                if (reportText === '') {
                    showEngToast('يجب كتابة التقرير الفني قبل الحفظ.', 'error');
                    reportField.focus();
                    return;
                }

                if (selectedStatus === 'done' && requiresDoc && !hasDoc) {
                    showEngToast('هذه المهمة تتطلب توثيقًا قبل تحويلها إلى منجزة.', 'error');
                    const docBox = document.getElementById('task-doc-box-' + taskId);
                    if (docBox) {
                        docBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    return;
                }

                const originalBtnHtml = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '...';

                try {
                    const res = await fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        body: new FormData(this),
                    });

                    let data = null;
                    try { data = await res.json(); } catch (_) {}
                    if (!res.ok) {
                        const errorMsg = normalizeApiMessage(
                            data?.message,
                            data?.code === 'documentation_required'
                                ? 'لا يمكن اعتماد المهمة كمكتملة قبل رفع التوثيق المطلوب.'
                                : 'تعذر حفظ تحديث المهمة.'
                        );
                        throw new Error(errorMsg);
                    }

                    if (data?.task?.status) {
                        card.setAttribute('data-status', data.task.status);
                        const meta = getTaskStatusMeta(data.task.status);
                        const statusBadge = card.querySelector('.task-status-badge');
                        const statusDetail = card.querySelector('.task-status-detail');
                        if (statusBadge) {
                            statusBadge.classList.remove('bg-soft-success', 'bg-soft-warning', 'bg-soft-danger');
                            statusBadge.classList.add(meta.cls);
                            statusBadge.innerHTML = `<i class=\"fas ${meta.icon} me-1\"></i> ${meta.text}`;
                        }
                        if (statusDetail) {
                            statusDetail.textContent = meta.text;
                        }
                    }

                    if (data?.task?.documentation_completed) {
                        card.setAttribute('data-has-doc', '1');
                        const docBadge = card.querySelector('.task-doc-badge');
                        if (docBadge) {
                            docBadge.classList.remove('bg-soft-warning');
                            docBadge.classList.add('bg-soft-success');
                            docBadge.textContent = 'توثيق مكتمل';
                        }
                    }

                    const successMsg = normalizeApiMessage(
                        data?.message,
                        selectedStatus === 'done'
                            ? 'تم اعتماد إنجاز المهمة بنجاح.'
                            : (selectedStatus === 'pending'
                                ? 'تم تحديث المهمة إلى حالة المتابعة.'
                                : 'تم تحديث حالة المهمة بنجاح.')
                    );
                    showEngToast(successMsg);

                    if (data?.next_location_url) {
                        showEngToast('تم تحديد موقع المهمة التالية على الخريطة', 'success');
                    }

                    refreshTaskCardsCounters();
                    refreshCurrentTaskFilter();
                } catch (error) {
                    showEngToast(error.message || 'تعذر حفظ التحديث.', 'error');
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnHtml;
                }
            });
        });
    }

    function initEngineerTaskDocUploadForms() {
        document.querySelectorAll('form.eng-task-doc-upload-form').forEach(form => {
            if (form.dataset.ajaxBound === '1') return;
            form.dataset.ajaxBound = '1';

            form.addEventListener('submit', async function (event) {
                event.preventDefault();
                const taskId = this.getAttribute('data-task-id');
                const submitBtn = this.querySelector('button[type="submit"]');
                if (!taskId || !submitBtn) return;

                const originalBtnHtml = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '...';

                try {
                    const res = await fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        body: new FormData(this),
                    });

                    let data = null;
                    try { data = await res.json(); } catch (_) {}
                    if (!res.ok) {
                        const errorMsg = normalizeApiMessage(data?.message, 'تعذر رفع التوثيق.');
                        throw new Error(errorMsg);
                    }

                    const card = document.getElementById('task-' + taskId);
                    if (card) {
                        card.setAttribute('data-has-doc', '1');
                        const docBadge = card.querySelector('.task-doc-badge');
                        if (docBadge) {
                            docBadge.classList.remove('bg-soft-warning');
                            docBadge.classList.add('bg-soft-success');
                            docBadge.textContent = 'توثيق مكتمل';
                        }
                    }

                    const stateEl = document.getElementById('task-doc-state-' + taskId);
                    if (stateEl) {
                        stateEl.className = 'd-flex justify-content-between align-items-center flex-wrap gap-2 mb-2';
                        const viewLink = data?.attachment_url
                            ? `<a id=\"task-doc-view-${taskId}\" href=\"${data.attachment_url}\" target=\"_blank\" class=\"doc-link\"><i class=\"fas fa-eye\"></i> عرض التوثيق</a>`
                            : '';
                        stateEl.innerHTML = `<div class=\"small fw-900 text-success\">تم رفع التوثيق المطلوب</div>${viewLink}`;
                    }

                    this.reset();
                    const successMsg = normalizeApiMessage(data?.message, 'تم رفع التوثيق بنجاح');
                    showEngToast(successMsg);
                } catch (error) {
                    showEngToast(error.message || 'تعذر رفع التوثيق.', 'error');
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnHtml;
                }
            });
        });
    }

    document.querySelectorAll('.eng-visit-toggle-form').forEach(form => {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            const visitId = this.getAttribute('data-visit-id');
            const btn = document.getElementById('eng-status-btn-' + visitId);
            if (!btn) return;
            const orig = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '...';
            try {
                const res = await fetch(this.action, { method:'POST', headers:{ 'X-Requested-With':'XMLHttpRequest', 'Accept':'application/json' }, body: new FormData(this) });
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'فشل');

                const isCompleted = !!data.is_completed;
                const isOverdue = !!data.is_overdue;
                btn.classList.toggle('completed', isCompleted);
                btn.classList.toggle('upcoming', !isCompleted);
                btn.innerHTML = isCompleted ? '<i class="fas fa-check-circle"></i> مكتملة' : '<i class="fas fa-calendar-alt"></i> تغيير الحالة';

                const docSection = document.getElementById('eng-doc-section-' + visitId);
                if (docSection) {
                    docSection.style.display = isCompleted ? 'block' : 'none';
                }
                if (!isCompleted) {
                    const uploadBox = document.getElementById('eng-doc-upload-' + visitId);
                    if (uploadBox) uploadBox.style.display = 'none';
                }

                const card = document.getElementById('eng-visit-card-' + visitId);
                const dateEl = document.getElementById('eng-visit-date-' + visitId);
                const overdueNoteEl = document.getElementById('eng-overdue-note-' + visitId);
                const siteNameEl = card ? card.querySelector('.eng-visit-site-name') : null;
                if (card) {
                    card.classList.toggle('overdue-visit', isOverdue);
                    card.setAttribute('data-visit-completed', isCompleted ? '1' : '0');
                }
                if (dateEl) dateEl.style.color = isOverdue ? '#dc2626' : '#64748b';
                if (siteNameEl) siteNameEl.style.color = isOverdue ? '#dc2626' : '#1e293b';
                if (overdueNoteEl) overdueNoteEl.style.display = isOverdue ? 'inline-flex' : 'none';

                if (typeof window.applyVisitsFilters === 'function') {
                    window.applyVisitsFilters();
                }
                showEngToast('تم تحديث الحالة بنجاح');
            } catch (error) {
                btn.innerHTML = orig;
                showEngToast(error.message || 'تعذر تحديث الحالة', 'error');
            } finally {
                btn.disabled = false;
            }
        });
    });

    document.querySelectorAll('form.eng-doc-upload-form').forEach(form => {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            const visitId = this.getAttribute('data-visit-id');
            const btn = this.querySelector('button[type=submit]');
            if (!btn) return;
            const originalText = btn.textContent;
            btn.disabled = true;
            btn.innerHTML = '...';
            try {
                const res = await fetch(this.action, { method:'POST', headers:{ 'X-Requested-With':'XMLHttpRequest', 'Accept':'application/json' }, body: new FormData(this) });
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'فشل');
                const uploadBox = document.getElementById('eng-doc-upload-' + visitId);
                const primaryBtn = document.getElementById('eng-doc-primary-btn-' + visitId);
                const viewLink = document.getElementById('eng-doc-view-' + visitId);
                if (uploadBox) uploadBox.style.display = 'none';
                if (primaryBtn) primaryBtn.style.display = 'none';
                const actionsDiv = document.getElementById('eng-doc-actions-' + visitId);
                if (actionsDiv) {
                    actionsDiv.style.display = 'flex';
                }
                if (viewLink && (data.attachment_view_url || data.attachment_url)) {
                    viewLink.href = data.attachment_view_url || data.attachment_url;
                    viewLink.style.display = 'inline-flex';
                }
                this.reset();
                showEngToast('تم رفع الملف بنجاح');
            } catch (error) {
                showEngToast(error.message || 'تعذر رفع الملف', 'error');
            } finally {
                btn.disabled = false;
                btn.textContent = originalText || 'رفع التوثيق';
            }
        });
    });

    @if($trackingEnabled)
    (function () {
        const statusUrl = "{{ route('engineer.location.status') }}";
        const updateUrl = "{{ route('engineer.location.update') }}";
        const trackingSwitch = document.getElementById('trackingSwitch');
        const trackingSwitchLabel = document.getElementById('trackingSwitchLabel');
        const trackingPrefKey = 'engineer.tracking.switch.enabled';
        const trackingPrefDateKey = 'engineer.tracking.switch.date';
        const trackingPrefSetAtKey = 'engineer.tracking.switch.set_at';
        const trackingScheduleNotifyTokenKey = 'engineer.tracking.schedule.notify.token';
        const trackingSyncIntervalMs = 5000;
        let watcherId = null;
        let lastTemporaryAlertAt = 0;
        let consentGranted = false;
        let trackingSyncInProgress = false;
        let previousScheduleAutoRunState = null;

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

        async function sendTrackingStatus(payload) {
            try {
                const fd = new FormData();
                Object.keys(payload).forEach(k => fd.append(k, payload[k]));
                fd.append('_token', csrfToken);
                const res = await fetch(updateUrl, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    body: fd,
                });
                let json = null;
                try {
                    json = await res.json();
                } catch (_) {}
                if (json && (json.consent_granted || json.onboarding_completed)) {
                    consentGranted = true;
                }
                return json;
            } catch (_) {}
            return null;
        }

        function setSwitchState(isOn) {
            if (!trackingSwitch) return;
            trackingSwitch.checked = !!isOn;
            if (trackingSwitchLabel) trackingSwitchLabel.textContent = isOn ? 'الدوام' : 'خارج الدوام';
        }

        function getTodayKey() {
            const now = new Date();
            const y = now.getFullYear();
            const m = String(now.getMonth() + 1).padStart(2, '0');
            const d = String(now.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        }

        function clearTrackingPreference() {
            try {
                localStorage.removeItem(trackingPrefKey);
                localStorage.removeItem(trackingPrefDateKey);
                localStorage.removeItem(trackingPrefSetAtKey);
            } catch (_) {}
        }

        function setTrackingPreference(isOn) {
            try {
                localStorage.setItem(trackingPrefKey, isOn ? '1' : '0');
                localStorage.setItem(trackingPrefDateKey, getTodayKey());
                localStorage.setItem(trackingPrefSetAtKey, String(Date.now()));
            } catch (_) {}
        }

        function getTrackingPreference() {
            try {
                const prefDate = localStorage.getItem(trackingPrefDateKey);
                if (prefDate !== getTodayKey()) {
                    clearTrackingPreference();
                    return null;
                }

                const pref = localStorage.getItem(trackingPrefKey);
                if (pref === '1') return true;
                if (pref === '0') return false;
                return null;
            } catch (_) {
                return null;
            }
        }

        function getTrackingPreferenceSetAt() {
            try {
                const prefDate = localStorage.getItem(trackingPrefDateKey);
                if (prefDate !== getTodayKey()) return null;
                const raw = localStorage.getItem(trackingPrefSetAtKey);
                if (!raw) return null;
                const parsed = Number(raw);
                return Number.isFinite(parsed) ? parsed : null;
            } catch (_) {
                return null;
            }
        }

        function wasManualOffAfterScheduleStart(scheduleStart) {
            if (!scheduleStart || typeof scheduleStart !== 'string') return false;

            const prefSetAt = getTrackingPreferenceSetAt();
            if (!prefSetAt) return false;

            const parts = scheduleStart.split(':').map(v => Number(v));
            if (parts.length < 2 || parts.some(v => Number.isNaN(v))) return false;

            const now = new Date();
            const startAt = new Date(
                now.getFullYear(),
                now.getMonth(),
                now.getDate(),
                parts[0] || 0,
                parts[1] || 0,
                parts[2] || 0,
                0
            ).getTime();

            return prefSetAt >= startAt;
        }

        function canUseWebNotifications() {
            return typeof window !== 'undefined' && 'Notification' in window;
        }

        async function requestWebNotificationPermissionFromUserAction() {
            if (!canUseWebNotifications()) return;
            if (Notification.permission !== 'default') return;
            try {
                await Notification.requestPermission();
            } catch (_) {}
        }

        function getScheduleNotifyToken(json) {
            if (!json || !json.schedule_start || !json.schedule_end) return null;
            const dayOfWeek = typeof json.schedule_day_of_week === 'number' ? json.schedule_day_of_week : '';
            return `${getTodayKey()}|${dayOfWeek}|${json.schedule_start}|${json.schedule_end}`;
        }

        function wasScheduleNotificationSent(token) {
            if (!token) return false;
            try {
                return localStorage.getItem(trackingScheduleNotifyTokenKey) === token;
            } catch (_) {
                return false;
            }
        }

        function markScheduleNotificationSent(token) {
            if (!token) return;
            try {
                localStorage.setItem(trackingScheduleNotifyTokenKey, token);
            } catch (_) {}
        }

        function maybeSendScheduleStartNotification(json, shouldAutoRun) {
            const justActivated = previousScheduleAutoRunState === false && shouldAutoRun === true;
            previousScheduleAutoRunState = !!shouldAutoRun;

            if (!justActivated) return;
            if (!consentGranted) return;
            if (!canUseWebNotifications()) return;
            if (Notification.permission !== 'granted') return;

            const token = getScheduleNotifyToken(json);
            if (wasScheduleNotificationSent(token)) return;

            try {
                const notice = new Notification('تنبيه بدء الدوام', {
                    body: 'حان وقت تشغيل الدوام. افتح التطبيق الآن لتحديث الموقع وتأكيد التفعيل.',
                    tag: `schedule-start-${token || 'default'}`,
                    renotify: false,
                });
                notice.onclick = () => {
                    try {
                        window.focus();
                    } catch (_) {}
                    try {
                        notice.close();
                    } catch (_) {}
                };
                markScheduleNotificationSent(token);
            } catch (_) {}
        }

        function stopTracking() {
            if (watcherId !== null && navigator.geolocation) {
                navigator.geolocation.clearWatch(watcherId);
                watcherId = null;
            }
            setSwitchState(false);
        }

        function startTrackingWatcher() {
            if (!navigator.geolocation) {
                sendTrackingStatus({ status: 'unavailable' });
                setSwitchState(false);
                return;
            }

            // تثبيت واجهة المفتاح على "مفعل" مباشرة عند بدء المشاهدة
            setSwitchState(true);

            if (watcherId !== null) {
                navigator.geolocation.clearWatch(watcherId);
            }

            watcherId = navigator.geolocation.watchPosition(async (position) => {
                setSwitchState(true);
                if (
                    typeof position.coords.latitude === 'number' &&
                    typeof position.coords.longitude === 'number' &&
                    !isNaN(position.coords.latitude) &&
                    !isNaN(position.coords.longitude)
                ) {
                    await sendTrackingStatus({
                        status: 'active',
                        latitude: position.coords.latitude,
                        longitude: position.coords.longitude,
                        accuracy: position.coords.accuracy || 0,
                    });
                } else {
                    await sendTrackingStatus({ status: 'unavailable' });
                }
            }, async (error) => {
                const code = Number(error?.code || 0);

                // 1 = PERMISSION_DENIED → نوقف التتبع فعليًا
                if (code === 1) {
                    await sendTrackingStatus({ status: 'denied' });
                    setTrackingPreference(false);
                    stopTracking();

                    return;
                }

                // أخطاء مؤقتة (timeout / unavailable) لا تُغلق المفتاح تلقائيًا
                await sendTrackingStatus({ status: 'unavailable' });

                const now = Date.now();
                // تم إلغاء التنبيه ليعمل كل شيء في الخلفية بدون رسائل
                lastTemporaryAlertAt = now;
                // Swal.fire({
                //     icon: 'info',
                //     title: 'إشارة الموقع ضعيفة',
                //     text: 'تعذّر تحديد الموقع الآن. سيتم إعادة المحاولة تلقائيًا بدون إيقاف المفتاح.',
                //     confirmButtonColor: '#b32025'
                // });
                // لا تظهر أي رسالة للمستخدم
            }, {
                enableHighAccuracy: false,
                timeout: 25000,
                maximumAge: 30000,
            });
        }

        async function requestConsentAndStart() {
            // تشغيل مباشر وترك نافذة الإذن للنظام
            setTrackingPreference(true);
            if (!consentGranted) {
                await sendTrackingStatus({ status: 'consent_given' });
            }
            startTrackingWatcher();
        }

        async function initTrackingConsent() {
            if (trackingSyncInProgress) return;
            trackingSyncInProgress = true;
            try {
                const res = await fetch(statusUrl, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                });
                const json = await res.json();
                if (!res.ok || !json.success) return;

                if (!json.tracking_enabled) {
                    stopTracking();
                    return;
                }

                consentGranted = !!(json.consent_granted || json.onboarding_completed);
                const shouldAutoRun = consentGranted && !!json.schedule_auto_enabled;
                maybeSendScheduleStartNotification(json, shouldAutoRun);

                const prefEnabled = getTrackingPreference();
                if (prefEnabled === true) {
                    setSwitchState(true);
                    if (consentGranted) {
                        if (watcherId === null) startTrackingWatcher();
                    } else {
                        clearTrackingPreference();
                        setSwitchState(false);
                    }
                    return;
                }

                if (prefEnabled === false) {
                    if (shouldAutoRun && !wasManualOffAfterScheduleStart(json.schedule_start)) {
                        clearTrackingPreference();
                    } else {
                        stopTracking();
                        return;
                    }
                }

                const refreshedPref = getTrackingPreference();
                if (refreshedPref === false) {
                    stopTracking();
                    return;
                }

                setSwitchState(shouldAutoRun);

                if (shouldAutoRun) {
                    if (watcherId === null) startTrackingWatcher();
                } else if (watcherId !== null) {
                    stopTracking();
                    await sendTrackingStatus({ status: 'disabled' });
                }
            } catch (_) {
            } finally {
                trackingSyncInProgress = false;
            }
        }

        if (trackingSwitch) {
            trackingSwitch.addEventListener('change', async function () {
                if (this.checked) {
                    await requestWebNotificationPermissionFromUserAction();
                    if (consentGranted) {
                        setTrackingPreference(true);
                        startTrackingWatcher();
                    } else {
                        await requestConsentAndStart();
                    }
                } else {
                    stopTracking();
                    setTrackingPreference(false);
                    await sendTrackingStatus({ status: 'disabled' });
                }
            });
        }

        initTrackingConsent();
        setInterval(initTrackingConsent, trackingSyncIntervalMs);
        document.addEventListener('visibilitychange', function () {
            if (!document.hidden) initTrackingConsent();
        });
    })();
    @endif

        document.addEventListener('DOMContentLoaded', () => {
            const initialTab = '{{ $activeTab }}';
            if (initialTab) switchTab(initialTab);

        const activityTypeSelect = document.getElementById('siteActivityType');
        if (activityTypeSelect) {
            activityTypeSelect.addEventListener('change', toggleOtherActivityInput);
            toggleOtherActivityInput();
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeSiteActivityModal();
                closeEngineerRequestViewModal();
                closeEngineerRequestFormModal();
            }
        });

        initSitesLiveSearch();
        initEngineerRequestsBoard();
        initEngineerTaskUpdateForms();
        initEngineerTaskDocUploadForms();
        syncVisitPrimaryButtons();
        syncVisitExcludeButton();
        applyVisitsFilters();

        syncStickyHeaderSpacer();
        window.addEventListener('resize', syncStickyHeaderSpacer);
        window.addEventListener('load', syncStickyHeaderSpacer);
        setTimeout(syncStickyHeaderSpacer, 120);
    });
</script>
@endsection
