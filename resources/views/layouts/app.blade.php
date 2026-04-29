@php
    $activeTab = $activeTab ?? 'tasks';
    $settings = \App\Models\Setting::first();
    $faviconUrl = $settings?->logo_url ?: asset('favicon.ico');
    $faviconType = $settings?->logo_url ? 'image/png' : 'image/x-icon';
@endphp

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <link rel="preload" href="{{ asset('libs/fonts/tajawal/tajawal-4.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('libs/fonts/tajawal/tajawal-6.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('libs/fontawesome-6/css/all.min.css') }}" as="style">
    <link rel="preload" href="{{ asset('libs/fontawesome-6/webfonts/fa-solid-900.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('libs/fontawesome-6/webfonts/fa-regular-400.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('libs/fontawesome-6/webfonts/fa-brands-400.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('libs/bootstrap/bootstrap.rtl.min.css') }}">
    <link rel="stylesheet" href="{{ asset('libs/fontawesome-6/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('libs/fonts/tajawal/tajawal.css') }}">
    <script src="{{ asset('libs/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام الصيانة - MAINTENANCE-ERP</title>
    <link rel="icon" type="{{ $faviconType }}" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" href="{{ $faviconUrl }}">
    
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

    <style>
        :root {
            --brand: #e62b2b;
            --dark-bg: #232a35;
            --light-bg: #f3f4f6;
            --text-dark: #111827;
            --text-light: #e5e7eb;
            --border-light: #e5e7eb;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Tajawal', Arial, Helvetica, sans-serif !important;
            font-weight: bold !important;
        }
        i.fas, i.fa-solid, i.fa, i.far, i.fa-regular {
            font-family: "Font Awesome 6 Free" !important;
            font-weight: 900 !important;
        }
        i.far, i.fa-regular {
            font-weight: 400 !important;
        }
        i.fab, i.fa-brands {
            font-family: "Font Awesome 6 Brands" !important;
            font-weight: 400 !important;
        }

        html {
            height: 100%;
            overflow: hidden;
            -webkit-text-size-adjust: 100%;
            -moz-text-size-adjust: 100%;
            text-size-adjust: 100%;
        }
        
        body {
            display: flex;
            background-color: var(--light-bg);
            color: #374151;
            min-height: 100vh;
            height: 100vh;
            overflow-x: hidden;
            overflow-y: hidden;
            -webkit-text-size-adjust: 100%;
            -moz-text-size-adjust: 100%;
            text-size-adjust: 100%;
        }

        /* ==================== SIDEBAR ==================== */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #1f2937 0%, #232a35 100%);
            min-height: 100vh;
            position: fixed;
            top: 0;
            right: 0;
            display: flex;
            flex-direction: column;
            box-shadow: -8px 0 24px rgba(0,0,0,0.18);
            border-left: 1px solid rgba(255, 255, 255, 0.06);
            z-index: 999;
            transition: all 0.3s ease;
        }

        .mobile-topbar,
        .sidebar-overlay {
            display: none;
        }

        .sidebar-header {
            padding: 15px 24px 5px 24px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .sidebar-header h2 {
            color: #ef4444;
            font-size: 18px;
            margin-bottom: 4px;
        }

        .sidebar-header p {
            color: var(--text-light);
            font-size: 10px;
            letter-spacing: 2px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 12px 10px 24px 10px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            overflow-y: auto;
            direction: rtl;
            scrollbar-gutter: stable;
            scrollbar-width: thin;
            scrollbar-color: #4b5563 transparent;
        }

        .sidebar-nav::-webkit-scrollbar { width: 5px; }
        .sidebar-nav::-webkit-scrollbar-track { background: transparent; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: #4b5563; border-radius: 10px; }
        .sidebar-nav::-webkit-scrollbar-thumb:hover { background: #6b7280; }

        .nav-item {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-direction: row-reverse;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 13px;
            color: var(--text-light);
            text-decoration: none;
            transition: all 0.3s ease;
            white-space: nowrap;
            border: 1px solid transparent;
        }

        .nav-item span { flex-shrink: 1; overflow: hidden; text-overflow: ellipsis; text-align: right; }
        .nav-item svg { width: 16px; height: 16px; flex-shrink: 0; }
        .nav-item:hover:not(.active) {
            background-color: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.08);
            transform: translateX(-2px);
        }
        .nav-item.active {
            background-color: var(--brand);
            color: white;
            box-shadow: 0 4px 15px rgba(220, 38, 38, 0.4);
        }

        .sidebar-footer { padding: 16px 10px; }
        .logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 8px;
            background-color: var(--brand);
            color: white;
            border: none;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
            overflow: hidden;
        }
        .logout-btn:hover { opacity: 0.9; transform: translateY(-2px); }
        .logout-btn svg { width: 16px; height: 16px; }

        /* ==================== MAIN CONTENT ==================== */
        .main-content {
            margin-right: 260px;
            width: calc(100% - 260px);
            min-height: 100vh;
            height: 100vh;
            overflow-y: auto;
            padding: 24px;
            background-color: var(--light-bg);
        }

        .main-content::-webkit-scrollbar { width: 8px; }
        .main-content::-webkit-scrollbar-track { background: #f1f5f9; }
        .main-content::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .main-content::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        .content-wrapper {
            width: 100%;
            margin: 0 auto;
            max-width: none;
        }

        .main-content .container,
        .main-content .container-fluid {
            max-width: 100% !important;
            width: 100% !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        /* ==================== TYPOGRAPHY ==================== */
        .page-title { font-size: 28px !important; color: var(--text-dark); margin-bottom: 8px; font-weight: 900; }
        .page-subtitle { color: #6b7280; font-size: 14px !important; margin-bottom: 20px; }
        label { font-size: 13px !important; font-weight: 700; }
        input, select, textarea {
            font-size: 13px !important;
            max-width: 100%;
        }

        /* ==================== CARDS ==================== */
        .card {
            background: #ffffff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid #f3f4f6;
            margin-bottom: 20px;
        }

        .card h3 { font-size: 18px !important; margin-bottom: 10px; }

        /* ==================== BUTTONS ==================== */
        .btn-primary {
            background: var(--brand);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 13px !important;
            cursor: pointer;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-primary:hover { opacity: 0.9; transform: translateY(-2px); box-shadow: 0 4px 15px rgba(220, 38, 38, 0.4); }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #ffffff;
            color: #374151;
            border: 1px solid var(--border-light);
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px !important;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .btn-back:hover { border-color: var(--brand); color: var(--brand); background: #fffafa; transform: translateX(-3px); }

        /* ==================== RESPONSIVE DESIGN ==================== */
        @media (max-width: 1024px) {
            .sidebar { width: 200px; }
            .main-content { margin-right: 200px; width: calc(100% - 200px); padding: 16px; }
            .nav-item { font-size: 12px; padding: 7px 10px; gap: 6px; }
            .page-title { font-size: 22px !important; }
            .card { padding: 16px; }
            label { font-size: 12px !important; }
        }

        @media (max-width: 768px) {
            html { overflow: auto; }
            body {
                height: auto;
                overflow-y: auto;
            }

            .mobile-topbar {
                position: fixed;
                top: 0;
                right: 0;
                left: 0;
                height: 56px;
                background: linear-gradient(180deg, #1f2937 0%, #232a35 100%);
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 0 12px;
                z-index: 1002;
            }

            .mobile-menu-btn {
                border: none;
                background: transparent;
                color: #e5e7eb;
                width: 40px;
                height: 40px;
                border-radius: 8px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
            }

            .mobile-menu-btn:hover { background: rgba(255, 255, 255, 0.08); }

            .mobile-brand {
                color: #ef4444;
                font-size: 14px;
                font-weight: 900;
                letter-spacing: 1px;
            }

            .sidebar {
                width: 260px;
                max-width: 86vw;
                height: 100vh;
                min-height: 100vh;
                top: 0;
                right: 0;
                transform: translateX(100%);
                z-index: 1003;
            }

            .sidebar.open { transform: translateX(0); }

            .sidebar-nav {
                flex-direction: column;
                flex-wrap: nowrap;
                overflow-x: hidden;
                overflow-y: auto;
                padding: 10px;
                gap: 6px;
            }

            .nav-item {
                font-size: 12px;
                padding: 9px 11px;
                width: 100%;
            }

            .sidebar-footer { display: block; }

            .sidebar-overlay {
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.45);
                z-index: 1001;
            }

            .sidebar-overlay.open { display: block; }

            .main-content {
                margin-right: 0;
                width: 100%;
                height: auto;
                min-height: 100vh;
                padding: 68px 12px 12px;
            }

            .content-wrapper { max-width: 100%; }
            .page-title { font-size: 20px !important; }
            .page-subtitle { font-size: 13px !important; margin-bottom: 16px; }
            .card { padding: 14px; }
            .btn-primary, .btn-back { padding: 8px 12px; font-size: 12px !important; }
            label { font-size: 11px !important; }
            input, select, textarea { font-size: 12px !important; }
        }

        @media (max-width: 480px) {
            .sidebar {
                width: 290px;
                max-width: 92vw;
            }

            .nav-item {
                font-size: 11px;
                padding: 8px 10px;
            }

            .nav-item svg { width: 15px; height: 15px; }
            .main-content { padding: 64px 8px 8px; }
            .page-title { font-size: 18px !important; }
            .card { padding: 12px; }
            .btn-primary, .btn-back { padding: 6px 10px; font-size: 11px !important; }
            label { font-size: 10px !important; }
            input, select, textarea { font-size: 11px !important; }
        }

        /* Table Responsive */
        .table-responsive table { font-size: 12px; }
        .table-responsive table th, .table-responsive table td { padding: 8px 4px; }

        @media (max-width: 768px) {
            .table-responsive { overflow-x: auto; }
            .table-responsive table { font-size: 11px; }
            .table-responsive table th, .table-responsive table td { padding: 6px 2px; }
        }

        @media (max-width: 480px) {
            .table-responsive table { font-size: 10px; }
            .table-responsive table th, .table-responsive table td { padding: 4px 2px; }
        }

        /* Grid Responsive */
        .row { display: flex; flex-wrap: wrap; gap: 16px; }
        .col-md-6 { flex: 1; min-width: 300px; }
        .col-md-4 { flex: 1; min-width: 250px; }
        .col-md-3 { flex: 1; min-width: 200px; }

        @media (max-width: 768px) {
            .row { gap: 12px; }
            .col-md-6, .col-md-4, .col-md-3 { min-width: 100%; flex: 1 1 100%; }
        }
    </style>
</head>
<body>

    @php $isEngineerRoute = request()->routeIs('engineer.*'); @endphp

    @if(!$isEngineerRoute)
    <div class="mobile-topbar">
        <button type="button" class="mobile-menu-btn" onclick="toggleSidebar()" aria-label="فتح القائمة">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
        <div class="mobile-brand">نظام الصيانة</div>
    </div>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>
    @endif

    <aside class="sidebar" id="appSidebar">
        <div class="text-center mb-1 pt-2">
@if($settings && $settings->logo_url)
            <div style="margin-bottom: 10px;">
                <img src="{{ $settings->logo_url }}" alt="Logo" style="max-height: 60px; max-width: 90%; border-radius: 6px;">
            </div>
            @endif
            
            <h4 class="fw-bolder mb-1" style="color: #ef4444; font-family: 'Cairo', sans-serif;">نظام الصيانة</h4>
            
            <div style="color: #ef4444; font-size: 13px; font-weight: 900; letter-spacing: 2px; opacity: 0.9;">
                MAINT-ERP
            </div>
        </div>
        
        <nav class="sidebar-nav">
            
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span>الرئيسية</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            </a>

            <a href="{{ route('engineers.map') }}" class="nav-item {{ request()->routeIs('engineers.map') ? 'active' : '' }}">
                <span>خريطة المهندس</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6l6-3 6 3 6-3v15l-6 3-6-3-6 3V6z"/><path d="M9 3v15"/><path d="M15 6v15"/></svg>
            </a>

            <a href="{{ route('customers.index') }}" class="nav-item {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <span>العملاء</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </a>

            <a href="{{ route('sites.index') }}" class="nav-item {{ request()->routeIs('sites.*') ? 'active' : '' }}">
                <span>المواقع</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            </a>

            <a href="{{ route('contracts.index') }}" class="nav-item {{ request()->routeIs('contracts.*') ? 'active' : '' }}">
                <span>العقود</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
            </a>

            <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <span>المستخدمين</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </a>

            <a href="{{ route('visits.index') }}" class="nav-item {{ request()->routeIs('visits.*') ? 'active' : '' }}">
                <span>الزيارات</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </a>
            
            <a href="{{ route('work_areas.index') }}" class="nav-item {{ request()->routeIs('work_areas.*') ? 'active' : '' }}">
                <span class="fw-bold" style="font-family: 'Cairo', sans-serif; font-size: 15px;">مناطق العمل</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/>
                    <path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/>
                    <path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/>
                </svg>
            </a>

            <a href="{{ route('attachments.index') }}" class="nav-item {{ request()->routeIs('attachments.*') ? 'active' : '' }}">
                <span>المرفقات</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
            </a>

            <a href="{{ route('tasks.index') }}" class="nav-item {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                <span>إدارة المهام</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            </a>

            <a href="{{ route('manager.requests.index') }}" class="nav-item {{ request()->routeIs('manager.requests.*') ? 'active' : '' }}">
                <span>طلبات المهندسين</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><line x1="12" y1="9" x2="12" y2="9"/><line x1="8" y1="9" x2="8" y2="9"/><line x1="16" y1="9" x2="16" y2="9"/></svg>
            </a>

            @if((bool) ($settings->learn_bot_enabled ?? false))
            <a href="{{ route('learn.bot') }}" class="nav-item {{ request()->routeIs('learn.bot') ? 'active' : '' }}">
                <span>البوت التعليمي</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="3" ry="3"/><circle cx="9" cy="10" r="1"/><circle cx="15" cy="10" r="1"/><path d="M8 15h8"/></svg>
            </a>
            @endif

            <a href="{{ route('email.assistant') }}" class="nav-item {{ request()->routeIs('email.assistant') ? 'active' : '' }}">
                <span>مساعد الإيميل</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </a>

            <a href="{{ route('settings.index') }}" class="nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <span>الإعدادات</span>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
            </a>

            <a href="{{ route('contact') }}" class="nav-item {{ request()->routeIs('contact') ? 'active' : '' }}">
                <span>تواصل معنا</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </a>

            <a href="{{ route('upgrade') }}" class="nav-item {{ request()->routeIs('upgrade') ? 'active' : '' }}">
                <span>ترقية</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 7h-4v7H9v-7H5l7-7z"/><path d="M5 21h14"/></svg>
            </a>
            
        </nav>
            
        <div class="sidebar-footer">
    <form action="{{ route('logout') }}" method="POST" id="logout-form">
        @csrf
        <button type="submit" class="logout-btn">
            <span>تسجيل الخروج</span>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                <polyline points="16 17 21 12 16 7"/>
                <line x1="21" x2="9" y1="12" y2="12"/>
            </svg>
        </button>
    </form>
</div>
    </aside>

    <div class="main-content">
        <div class="content-wrapper">
            @yield('content')
        </div>
    </div>

    @if(!$isEngineerRoute)
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('appSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (!sidebar || !overlay) return;
            sidebar.classList.toggle('open');
            overlay.classList.toggle('open');
        }

        function closeSidebar() {
            const sidebar = document.getElementById('appSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (!sidebar || !overlay) return;
            sidebar.classList.remove('open');
            overlay.classList.remove('open');
        }

        window.addEventListener('resize', function () {
            if (window.innerWidth > 768) closeSidebar();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeSidebar();
        });
    </script>
    @endif

</body>
</html>


