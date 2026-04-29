@php
    $settings = \App\Models\Setting::first();
    $faviconUrl = $settings?->logo_url ?: asset('favicon.ico');
    $faviconType = $settings?->logo_url ? 'image/png' : 'image/x-icon';
@endphp

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - Maintenance ERP</title>
    <link rel="icon" type="{{ $faviconType }}" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" href="{{ $faviconUrl }}">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Cairo', 'Arial', sans-serif;
            direction: rtl;
            text-align: right;
        }

        body {
            min-height: 100vh;
            display: flex;
            background: #f5f5f5;
            position: relative;
            overflow-x: hidden;
        }

        /* Background Elements */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(100, 100, 100, 0.05), rgba(50, 50, 50, 0.05));
            z-index: -1;
            pointer-events: none;
        }

        /* Scroll Animation Background */
        .scroll-bg {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: -2;
            overflow: hidden;
            opacity: 0.03;
        }

        .scroll-container {
            display: flex;
            flex-direction: column;
            gap: 30px;
            animation: scrollAnim 25s linear infinite;
            padding: 40px;
        }

        .scroll-item {
            font-size: 18px;
            font-weight: 700;
            white-space: nowrap;
            color: #dc2626;
        }

        @keyframes scrollAnim {
            0% { transform: translateY(-100px); }
            100% { transform: translateY(calc(100vh + 100px)); }
        }


        /* Main Container */
        .login-container {
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
        }

        /* Left Panel - Form */
        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: #ffffff;
            animation: slideInLeft 0.8s ease-out;
        }

        /* Right Panel - Hero */
        .hero-panel {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 40px;
            position: relative;
            overflow: hidden;
            animation: slideInRight 0.8s ease-out;
        }

        .hero-panel::before {
            content: "";
            position: absolute;
            inset: 0;
            background: 
                radial-gradient(circle at 20% 30%, rgba(255, 255, 255, 0.15), transparent 30%),
                radial-gradient(circle at 80% 80%, rgba(0, 0, 0, 0.1), transparent 35%);
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            text-align: center;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 50px;
            padding: 10px 20px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 30px;
            animation: fadeInDown 0.8s ease-out 0.2s both;
        }

        .hero-title {
            font-size: 42px;
            font-weight: 900;
            line-height: 1.2;
            margin-bottom: 15px;
            animation: fadeInDown 0.8s ease-out 0.3s both;
        }

        .hero-subtitle {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 20px;
            animation: fadeInDown 0.8s ease-out 0.4s both;
        }

        .hero-description {
            font-size: 15px;
            line-height: 1.8;
            max-width: 350px;
            margin-bottom: 40px;
            opacity: 0.95;
            animation: fadeInUp 0.8s ease-out 0.5s both;
        }

        .hero-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 40px;
            animation: fadeInUp 0.8s ease-out 0.6s both;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 20px;
            border-radius: 12px;
            backdrop-filter: blur(10px);
        }

        .stat-value {
            font-size: 28px;
            font-weight: 900;
            margin-bottom: 8px;
        }

        .stat-label {
            font-size: 12px;
            opacity: 0.9;
            font-weight: 600;
        }

        .hero-footer {
            font-size: 12px;
            opacity: 0.8;
            animation: fadeInUp 0.8s ease-out 0.7s both;
        }


        /* Form Content */
        .form-content {
            width: 100%;
            max-width: 380px;
            animation: slideInUp 0.8s ease-out 0.2s both;
        }

        .form-header {
            text-align: center;
            margin-bottom: 40px;
        }


        .logo-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 20px;
            animation: zoomIn 0.8s ease-out;
        }

        .logo-img {
            width: 45px;
            height: 45px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0f0f0;
        }

        .logo-img img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 8px;
        }

        .logo-text {
            font-size: 24px;
            font-weight: 800;
            color: #111827;
        }

        .form-title {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
        }

        .form-desc {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 30px;
        }

        /* Error Message */
        .error-box {
            background: rgba(220, 38, 38, 0.1);
            border: 1px solid rgba(220, 38, 38, 0.3);
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 20px;
            color: #b91c1c;
            font-size: 13px;
            text-align: center;
            animation: slideInDown 0.5s ease-out;
        }

        /* Form Fields */
        .form-group {
            margin-bottom: 18px;
            animation: slideInUp 0.6s ease-out backwards;
        }

        .form-group:nth-child(1) { animation-delay: 0.3s; }
        .form-group:nth-child(2) { animation-delay: 0.4s; }
        .form-group:nth-child(3) { animation-delay: 0.5s; }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper svg.icon-main {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            width: 1rem;
            height: 1rem;
            color: #6b7280;
            transition: all 0.3s ease;
        }

        .input-wrapper input {
            width: 100%;
            height: 45px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 0 16px 0 40px;
            font-size: 14px;
            color: #111827;
            background: #f9fafb;
            outline: none;
            transition: all 0.3s ease;
            text-align: right;
        }

        .input-wrapper input:focus {
            border-color: #dc2626;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }

        .input-wrapper input::placeholder {
            color: #9ca3af;
            text-align: right;
        }

        .input-icon {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            width: 18px;
            height: 18px;
            pointer-events: none;
        }

        .toggle-eye {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            padding: 0;
        }

        .toggle-eye:hover {
            color: #dc2626;
            transform: translateY(-50%) scale(1.15);
        }

        .toggle-eye svg {
            width: 18px;
            height: 18px;
        }

        /* Options Row */
        .options-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            gap: 12px;
            animation: slideInUp 0.6s ease-out 0.6s both;
            flex-direction: row-reverse;
        }

        .remember-check {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .remember-check input {
            cursor: pointer;
            accent-color: #dc2626;
        }

        .remember-check label {
            font-size: 13px;
            color: #6b7280;
            cursor: pointer;
            font-weight: 500;
            margin: 0;
        }

        .forgot-link {
            font-size: 13px;
            color: #dc2626;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .forgot-link:hover {
            text-decoration: underline;
            opacity: 0.8;
        }

        /* Submit Button */
        .btn-login {
            width: 100%;
            height: 48px;
            background: linear-gradient(90deg, #dc2626, #ef4444);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.3s ease;
            animation: slideInUp 0.6s ease-out 0.7s both;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(220, 38, 38, 0.4);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Footer */
        .form-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #6b7280;
            animation: slideInUp 0.6s ease-out 0.8s both;
        }

        .form-footer a {
            color: #dc2626;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .form-footer a:hover {
            text-decoration: underline;
            opacity: 0.8;
        }

        /* Animations */
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }


        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .login-container {
                grid-template-columns: 1fr;
            }

            .hero-panel {
                display: none;
            }

            .form-panel {
                min-height: 100vh;
            }
        }

        @media (max-width: 640px) {
            .form-panel {
                padding: 24px;
            }

            .form-content {
                max-width: 100%;
            }

            .hero-title {
                font-size: 28px;
            }

            .logo-text {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <!-- Scroll Background Animation -->
    <div class="scroll-bg">
        <div class="scroll-container">
            <div class="scroll-item">إدارة الأصول الذكية</div>
            <div class="scroll-item">صيانة وقائية آلية</div>
            <div class="scroll-item">تتبع الأعطال الفوري</div>
            <div class="scroll-item">تقارير تحليلية شاملة</div>
            <div class="scroll-item">تكامل سلس مع الأنظمة</div>
            <div class="scroll-item">دعم فني 24/7</div>
            <div class="scroll-item">إدارة الأصول الذكية</div>
            <div class="scroll-item">صيانة وقائية آلية</div>
            <div class="scroll-item">تتبع الأعطال الفوري</div>
        </div>
    </div>

    <div class="login-container">
        <!-- Left Panel - Form -->
        <div class="form-panel">
            <div class="form-content">
                <div class="form-header">
                    <div class="logo-wrapper">
                        <div class="logo-img">
                            @if($settings && $settings->logo_url)
                                <img src="{{ $settings->logo_url }}" alt="Logo">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 2l1.6 3.24 3.58.52-2.59 2.52.61 3.56L12 10.1l-3.2 1.74.61-3.56L6.82 5.76l3.58-.52L12 2z"></path>
                                    <circle cx="12" cy="12" r="3.2"></circle>
                                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33"></path>
                                </svg>
                            @endif
                        </div>
                        <span class="logo-text">Maintenance ERP</span>
                    </div>
                    <h1 class="form-title">تسجيل الدخول</h1>
                    <p class="form-desc">أدخل بيانات حسابك للوصول إلى النظام</p>
                </div>

                @if ($errors->any())
                    <div class="error-box">{{ $errors->first() }}</div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" novalidate>
                    @csrf
                    
                    <div class="form-group">
                        <label for="email">البريد الإلكتروني</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="name@company.com" required autofocus>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">كلمة المرور</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="11" x="3" y="11" rx="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                            <input type="password" id="password" name="password" placeholder="••••••••" required>
                            <button type="button" class="toggle-eye" id="toggleEye">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="options-row">
                        <div class="remember-check">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">تذكرني</label>
                        </div>
                        <a href="#" class="forgot-link" id="forgotLink">نسيت كلمة المرور؟</a>
                    </div>

                    <button type="submit" class="btn-login">دخول</button>
                </form>

                <div class="form-footer">
                    هل تواجه مشكلة؟ <a href="#" id="contactAdminLink">تواصل معنا</a>
                </div>
            </div>
        </div>

        <!-- Right Panel - Hero -->
        <div class="hero-panel">
            <div class="hero-content">
                <div class="hero-badge">نظام إدارة الصيانة الذكي</div>
                <h2 class="hero-title">مرحباً بك في منصة</h2>
                <h3 class="hero-subtitle">Maintenance ERP</h3>
                <p class="hero-description">إدارة شاملة للمشاريع والمواقع والصيانات والصرفقات مع متابعة مباشرة لحالة العقود وأداء فريق الهندسة</p>
                
                <div class="hero-stats">
                    <div class="stat-card">
                        <div class="stat-value">24/7</div>
                        <div class="stat-label">منصة مستمرة</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">ERP</div>
                        <div class="stat-label">حكم مركزي</div>
                    </div>
                </div>

                <div class="hero-footer">© Maintenance ERP 2026</div>
            </div>
        </div>
    </div>

    <script>
        // Toggle Password Visibility
        const toggleEye = document.getElementById('toggleEye');
        const passwordInput = document.getElementById('password');

        if (toggleEye && passwordInput) {
            toggleEye.addEventListener('click', function(e) {
                e.preventDefault();
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    toggleEye.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>`;
                } else {
                    passwordInput.type = 'password';
                    toggleEye.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>`;
                }
            });
        }

        // Remember Me Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const emailInput = document.getElementById('email');
            const rememberCheckbox = document.getElementById('remember');
            const loginForm = document.querySelector('form');

            // Load saved email on page load
            const savedEmail = localStorage.getItem('login_email');
            const rememberMe = localStorage.getItem('remember_me') === 'true';

            if (savedEmail && rememberMe) {
                emailInput.value = savedEmail;
                rememberCheckbox.checked = true;
            }

            // Save email when form is submitted
            if (loginForm) {
                loginForm.addEventListener('submit', function() {
                    if (rememberCheckbox.checked) {
                        localStorage.setItem('login_email', emailInput.value);
                        localStorage.setItem('remember_me', 'true');
                    } else {
                        localStorage.removeItem('login_email');
                        localStorage.removeItem('remember_me');
                    }
                });
            }

            // Clear storage when checkbox is unchecked
            rememberCheckbox.addEventListener('change', function() {
                if (!this.checked) {
                    localStorage.removeItem('login_email');
                    localStorage.removeItem('remember_me');
                }
            });
        });

        // Contact Admin Link
        const contactAdminLink = document.getElementById('contactAdminLink');
        if (contactAdminLink) {
            contactAdminLink.addEventListener('click', function(e) {
                e.preventDefault();
                let contactEmail = '{{ $settings?->admin_email ?? '' }}';
                
                if (contactEmail) {
                    const subject = encodeURIComponent('استفسار من صفحة تسجيل الدخول - Maintenance ERP');
                    const body = encodeURIComponent('مرحباً،\n\nأنا أواجه مشكلة في تسجيل الدخول وأحتاج إلى المساعدة.');
                    window.open(`mailto:${contactEmail}?subject=${subject}&body=${body}`, '_blank');
                } else {
                    alert('عذراً، بيانات التواصل غير متوفرة حالياً. يرجى المحاولة لاحقاً.');
                }
            });
        }

        // Forgot Password Link
        const forgotLink = document.getElementById('forgotLink');
        if (forgotLink) {
            forgotLink.addEventListener('click', function(e) {
                e.preventDefault();
                alert('لا توجد خدمة استرجاع كلمة المرور حالياً.\nيرجى التواصل مع مسؤول النظام.');
            });
        }
    </script>
</body>
</html>