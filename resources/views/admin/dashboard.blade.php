<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>لوحة الإدارة</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f1f5f9; color: #0f172a; font-family: system-ui, sans-serif; }
        header { background: white; box-shadow: 0 1px 3px #0f172a12; }
        .bar, main { width: 100%; max-width: 1152px; margin: 0 auto; padding: 16px; }
        .bar { display: flex; align-items: center; justify-content: space-between; }
        h1 { margin: 0; font-size: 20px; }
        .card { margin-top: 24px; padding: 32px; border-radius: 16px; background: white; box-shadow: 0 1px 3px #0f172a12; }
        h2 { margin: 0; font-size: 18px; }
        p { color: #475569; }
        button { padding: 9px 16px; border: 1px solid #cbd5e1; border-radius: 8px; background: white; color: #0f172a; font: inherit; cursor: pointer; }
        button:hover { background: #f8fafc; }
    </style>
</head>
<body>
    <header>
        <div class="bar">
            <h1>لوحة الإدارة</h1>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit">تسجيل الخروج</button>
            </form>
        </div>
    </header>

    <main>
        <section class="card">
            <h2>مرحبًا، {{ auth()->user()->name }}</h2>
            <p>تم تسجيل الدخول بنجاح.</p>
        </section>
    </main>
</body>
</html>
