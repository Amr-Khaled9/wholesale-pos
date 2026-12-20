<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>دخول الإدارة</title>
    <style>
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; background: radial-gradient(circle at 15% 15%, #dfe9ff 0, transparent 32%), linear-gradient(145deg, #f8faff, #edf2fb); color: #172033; font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
        .page { display: grid; min-height: 100vh; place-items: center; padding: 36px 18px; }
        .auth-shell { width: 100%; max-width: 430px; }
        .brand { display: flex; align-items: center; justify-content: center; gap: 11px; margin-bottom: 20px; color: #14213d; font-size: 15px; font-weight: 750; }
        .brand-mark { display: grid; width: 40px; height: 40px; place-items: center; border-radius: 13px; background: linear-gradient(145deg, #38bdf8, #6366f1); color: #fff; font-size: 17px; box-shadow: 0 6px 15px #4f46e538; }
        .card { padding: 36px; border: 1px solid #e4e9f2; border-radius: 20px; background: #fff; box-shadow: 0 24px 60px #25365a18; }
        .intro { margin-bottom: 28px; text-align: center; }
        h1 { margin: 0; color: #172033; font-size: 25px; letter-spacing: -.02em; }
        .muted { margin: 9px 0 0; color: #748097; font-size: 14px; line-height: 1.7; }
        .error { margin-bottom: 20px; padding: 12px 14px; border: 1px solid #f4d0d5; border-radius: 10px; background: #fff5f6; color: #a92c46; font-size: 14px; }
        .form { display: grid; gap: 19px; }
        .field label { display: block; margin-bottom: 8px; color: #34425c; font-size: 14px; font-weight: 700; }
        .field input[type="email"], .field input[type="password"] { width: 100%; min-height: 48px; padding: 11px 14px; border: 1px solid #d9e0ed; border-radius: 10px; background: #fcfdff; color: #172033; font: inherit; transition: border-color .16s ease, box-shadow .16s ease; }
        .field input:focus { border-color: #6366f1; outline: none; box-shadow: 0 0 0 4px #6366f11a; }
        .field input[dir="ltr"] { text-align: left; }
        .remember { display: flex; align-items: center; gap: 9px; color: #66738a; font-size: 14px; }
        .remember input { width: 16px; height: 16px; accent-color: #4f46e5; }
        button { width: 100%; min-height: 48px; padding: 12px 16px; border: 0; border-radius: 10px; background: linear-gradient(120deg, #4f46e5, #3949ab); color: white; font: inherit; font-weight: 700; cursor: pointer; box-shadow: 0 7px 16px #4f46e52e; transition: transform .16s ease, box-shadow .16s ease; }
        button:hover { transform: translateY(-1px); box-shadow: 0 10px 20px #4f46e53b; }
        .footer { margin: 19px 0 0; color: #9aa4b6; font-size: 12px; text-align: center; }
        @media (max-width: 460px) { .card { padding: 28px 22px; } }
    </style>
</head>
<body>
    <main class="page">
        <div class="auth-shell">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark" aria-hidden="true">W</span>
                <span>Wholesale POS</span>
            </a>
            <section class="card">
                <div class="intro">
                    <h1>دخول الإدارة</h1>
                    <p class="muted">سجّل الدخول للمتابعة إلى لوحة الإدارة</p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="form">
                    @csrf

                    <div class="field">
                        <label for="email">البريد الإلكتروني</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            autocomplete="username"
                            dir="ltr"
                            required
                            autofocus
                        >
                    </div>

                    <div class="field">
                        <label for="password">كلمة المرور</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="current-password"
                            dir="ltr"
                            required
                        >
                    </div>

                    <label class="remember">
                        <input type="checkbox" name="remember" value="1">
                        تذكرني
                    </label>

                    <button type="submit">تسجيل الدخول</button>
                </form>
            </section>
            <p class="footer">Wholesale POS · Admin portal</p>
        </div>
    </main>
</body>
</html>
