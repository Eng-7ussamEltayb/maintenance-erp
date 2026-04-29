@php
    $settings = \App\Models\Setting::first();
    $faviconUrl = $settings?->logo_url ?: asset('favicon.ico');
    $faviconType = $settings?->logo_url ? 'image/png' : 'image/x-icon';
    $backgroundUrl = $settings?->background_url ?: asset('images/bg.png');
@endphp

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول | Maintenance ERP</title>
    <link rel="icon" type="{{ $faviconType }}" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" href="{{ $faviconUrl }}">
    <link rel="preload" href="{{ asset('libs/fonts/cairo/cairo-0.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('libs/fonts/cairo/cairo-2.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link href="{{ asset('libs/fonts/cairo/cairo.css') }}" rel="stylesheet">

    <style>
        :root {
            --panel-bg: #f1f2f4;
            --ink: #1f2937;
            --input-border: #d8dee9;
            --brand: #ec2028;
            --brand-strong: #b9151d;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Cairo", Arial, sans-serif;
        }

        html {
            -webkit-text-size-adjust: 100%;
            -moz-text-size-adjust: 100%;
            text-size-adjust: 100%;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background:
                linear-gradient(160deg, rgba(14, 25, 44, 0.85), rgba(10, 19, 36, 0.90)),
                url('{{ $backgroundUrl }}') center/cover no-repeat;
            overflow-x: hidden;
            -webkit-text-size-adjust: 100%;
            -moz-text-size-adjust: 100%;
            text-size-adjust: 100%;
        }

        /* === الحاوية الخارجية (المسؤولة عن الإطار المضيء) === */
        .animated-border-wrapper {
            position: relative;
            width: 100%;
            max-width: 400px;
            padding: 3px;
            border-radius: 20px;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            box-shadow: 0 20px 40px rgba(2, 6, 23, 0.5);
            overflow: hidden;
            animation: rise 0.6s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
            opacity: 0;
            transform: translateY(15px) scale(0.98);
        }

        /* الشعاع الأول */
        .animated-border-wrapper::before {
            content: '';
            position: absolute;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: conic-gradient(transparent, transparent, transparent, var(--brand));
            animation: spinBorder 4s linear infinite;
            z-index: 0;
        }

        /* الشعاع الثاني (للتوازن) */
        .animated-border-wrapper::after {
            content: '';
            position: absolute;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: conic-gradient(transparent, transparent, transparent, var(--brand));
            animation: spinBorder 4s linear infinite;
            animation-delay: -2s;
            z-index: 0;
        }

        /* === الصندوق الداخلي (الفورم) === */
        .login-shell {
            flex: 1;
            z-index: 1;
            background: var(--panel-bg);
            border-radius: 17px;
            padding: 35px 30px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            direction: rtl;
            text-align: right;
        }

        .logo-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .logo-row img {
            width: 32px;
            height: 32px;
            object-fit: contain;
            border-radius: 6px;
        }

        .logo-row .logo-badge {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            background: #fff;
            display: grid;
            place-items: center;
        }

        .logo-row .logo-badge svg {
            width: 18px;
            height: 18px;
            color: var(--brand);
            animation: spinGear 12s linear infinite;
        }

        .brand-title {
            font-size: 22px;
            font-weight: 900;
            color: #111827;
        }

        .form-intro {
            text-align: center;
            color: #7b8798;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .error-box {
            margin-bottom: 12px;
            border: 1px solid #fecaca;
            background: #fee2e2;
            color: #991b1b;
            border-radius: 10px;
            padding: 10px;
            font-size: 13px;
            font-weight: 700;
        }

        .field { margin-bottom: 14px; }
        .field label {
            display: block;
            margin-bottom: 6px;
            color: #334155;
            font-size: 13px;
            font-weight: 800;
        }

        .input-wrap { position: relative; }
        .input-wrap input {
            width: 100%;
            height: 46px;
            border-radius: 10px;
            border: 1px solid var(--input-border);
            background: #fff;
            color: var(--ink);
            outline: none;
            padding: 0 38px;
            font-size: 13px;
            font-weight: 700;
            transition: .3s ease;
            text-align: right;
            direction: ltr;
        }

        .input-wrap input::placeholder {
            color: #9aa5b5;
            text-align: right;
        }

        .input-wrap input:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(236, 32, 40, 0.15);
        }

        .field-icon {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #94a3b8;
            pointer-events: none;
            transition: color 0.3s;
        }

        .input-wrap input:focus ~ .field-icon.right { color: var(--brand); }

        .field-icon.right { right: 12px; }
        
        .show-password {
            position: absolute;
            top: 50%;
            left: 10px;
            transform: translateY(-50%);
            width: 24px;
            height: 24px;
            display: grid;
            place-items: center;
            border: 0;
            background: transparent;
            color: #94a3b8;
            cursor: pointer;
            transition: color 0.3s;
        }
        .show-password:hover { color: var(--brand); }
        .show-password svg { width: 16px; height: 16px; }

        .remember-line {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            margin: 4px 0 16px;
            color: #374151;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
        }

        .remember-line input[type="checkbox"] {
            accent-color: var(--brand);
            width: 14px;
            height: 14px;
            cursor: pointer;
        }

        .login-btn {
            width: 100%;
            height: 48px;
            border: 0;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--brand), #f13d44);
            color: #fff;
            font-size: 16px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 6px 15px rgba(236, 32, 40, 0.25);
            transition: all .3s ease;
            position: relative;
            overflow: hidden;
            margin-bottom: 10px;
        }

        .login-btn::after {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 50%; height: 100%;
            background: linear-gradient(to right, transparent, rgba(255,255,255,0.2), transparent);
            transform: skewX(-20deg);
            transition: all 0.5s ease;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(236, 32, 40, 0.35);
        }

        .login-btn:hover::after { left: 150%; }

        /* === الرسوم المتحركة === */
        @keyframes rise {
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        @keyframes spinBorder {
            100% { transform: rotate(360deg); }
        }

        @keyframes spinGear {
            100% { transform: rotate(360deg); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .anim-item { opacity: 0; animation: fadeInUp 0.5s ease forwards; }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        .delay-4 { animation-delay: 0.4s; }
        .delay-5 { animation-delay: 0.5s; }
    </style>
</head>
<body>

    <div class="animated-border-wrapper">
        <main class="login-shell">
            <div class="logo-row anim-item delay-1">
                @if($settings && $settings->logo_url)
                    <img src="{{ $settings->logo_url }}" alt="Logo">
                @else
                    <span class="logo-badge">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M8 15c2-1.5 6-1.5 8 0"></path>
                            <path d="M9 10h.01"></path>
                            <path d="M15 10h.01"></path>
                            <path d="M12 5v3"></path>
                            <path d="M4 12h3"></path>
                            <path d="M17 12h3"></path>
                        </svg>
                    </span>
                @endif

                <h1 class="brand-title">Maintenance ERP</h1>
            </div>

            <p class="form-intro anim-item delay-1">تسجيل الدخول للوصول إلى لوحة التحكم.</p>

            @if ($errors->any())
                <div class="error-box anim-item delay-1">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" novalidate>
                @csrf

                <div class="field anim-item delay-2">
                    <label for="email">البريد الإلكتروني</label>
                    <div class="input-wrap">
                        <svg class="field-icon right" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="name@company.com" required autofocus>
                    </div>
                </div>

                <div class="field anim-item delay-3">
                    <label for="password">كلمة المرور</label>
                    <div class="input-wrap">
                        <svg class="field-icon right" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="18" height="11" x="3" y="11" rx="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        <input type="password" id="password" name="password" placeholder="••••••••" required>
                        <button type="button" class="show-password" id="togglePassword" aria-label="إظهار أو إخفاء كلمة المرور">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <label class="remember-line anim-item delay-4" for="remember">
                    <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    تذكرني
                </label>

                <button type="submit" class="login-btn anim-item delay-5">دخول إلى النظام</button>
            </form>
        </main>
    </div>

    <script>
        const togglePasswordBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        if (togglePasswordBtn && passwordInput) {
            togglePasswordBtn.addEventListener('click', function () {
                const isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';

                togglePasswordBtn.innerHTML = isHidden
                    ? `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path><line x1="2" x2="22" y1="2" y2="22"></line></svg>`
                    : `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>`;
            });
        }
    </script>
</body>
</html>