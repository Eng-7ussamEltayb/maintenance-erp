<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفعيل النظام</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        html {
            -webkit-text-size-adjust: 100%;
            -moz-text-size-adjust: 100%;
            text-size-adjust: 100%;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%);
            color: #0f172a;
            -webkit-text-size-adjust: 100%;
            -moz-text-size-adjust: 100%;
            text-size-adjust: 100%;
        }

        .card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            padding: 28px 24px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.08);
            text-align: center;
        }

        .alert {
            margin-bottom: 12px;
            padding: 12px 14px;
            border-radius: 14px;
            font-size: 13px;
            line-height: 1.7;
            text-align: right;
        }

        .alert.error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
        }

        .alert.success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .field {
            margin-bottom: 16px;
        }

        .field input {
            width: 100%;
            height: 52px;
            border: 1px solid #dbe2ea;
            border-radius: 14px;
            padding: 0 16px;
            text-align: center;
            font-size: 15px;
            font-weight: 700;
            background: #f8fafc;
        }

        .field input::placeholder {
            color: #64748b;
            font-weight: 600;
            letter-spacing: 0;
            text-transform: none;
        }

        .field input:focus {
            outline: none;
            border-color: #6366f1;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .submit {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 14px;
            background: #111827;
            color: #fff;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s ease;
        }

        .submit:hover {
            background: #0f172a;
            transform: translateY(-1px);
        }

    </style>
</head>
<body>
    <div class="card">
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="alert error">{{ $error }}</div>
            @endforeach
        @endif

        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('activation.activate') }}" method="POST">
            @csrf
            <div class="field">
                <input
                    type="text"
                    id="code"
                    name="code"
                    value="{{ old('code') }}"
                    placeholder="ادخل كود التفعيل"
                    autocomplete="off"
                    autofocus
                    required
                >
            </div>

            <button type="submit" class="submit">تفعيل</button>
        </form>
    </div>

    <script>
        const codeInput = document.getElementById('code');

        if (codeInput) {
            codeInput.addEventListener('input', function () {
                this.value = this.value.toUpperCase().replace(/\s+/g, '');
            });
        }
    </script>
</body>
</html>
