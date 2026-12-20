<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>دخول الإدارة</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f1f5f9; color: #0f172a; font-family: system-ui, sans-serif; }
        .page { display: flex; min-height: 100vh; align-items: center; justify-content: center; padding: 48px 16px; }
        .card { width: 100%; max-width: 420px; padding: 32px; border-radius: 16px; background: #fff; box-shadow: 0 10px 25px #0f172a12; }
        .intro { margin-bottom: 32px; text-align: center; }
        h1 { margin: 0; font-size: 24px; }
        .muted { margin: 8px 0 0; color: #64748b; font-size: 14px; }
        .error { margin-bottom: 20px; padding: 12px 16px; border-radius: 8px; background: #fef2f2; color: #b91c1c; font-size: 14px; }
        .form { display: grid; gap: 20px; }
        .field label { display: block; margin-bottom: 8px; font-size: 14px; font-weight: 600; }
        .field input[type="email"], .field input[type="password"] { width: 100%; padding: 12px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font: inherit; }
        .field input:focus { border-color: #4f46e5; outline: 2px solid #c7d2fe; }
        .remember { display: flex; align-items: center; gap: 8px; color: #475569; font-size: 14px; }
        button { width: 100%; padding: 12px 16px; border: 0; border-radius: 8px; background: #4f46e5; color: white; font: inherit; font-weight: 600; cursor: pointer; }
        button:hover { background: #4338ca; }
    </style>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <main class="page">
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
                        required
                    >
                </div>

                <label class="remember">
                    <input type="checkbox" name="remember" value="1">
                    تذكرني
                </label>

                <button type="submit">
                    تسجيل الدخول
                </button>
            </form>
        </section>
    </main>
</body>
</html>
