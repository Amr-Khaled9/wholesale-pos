<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'لوحة الإدارة') - Wholesale POS</title>
    <style>
        :root {
            color-scheme: light;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #172033;
            background: #f5f7fb;
        }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; background: linear-gradient(145deg, #f8faff 0%, #f1f5fb 100%); }
        a { color: inherit; text-decoration: none; }
        button, input { font: inherit; }
        button, a { -webkit-tap-highlight-color: transparent; }
        .topbar { background: #14213d; color: #e8eefb; box-shadow: 0 8px 24px #14213d1c; }
        .topbar-inner { display: flex; align-items: center; gap: 28px; width: min(1180px, 100%); min-height: 76px; margin: auto; padding: 12px 24px; }
        .brand { display: inline-flex; align-items: center; gap: 11px; color: #fff; font-size: 15px; font-weight: 750; white-space: nowrap; }
        .brand-mark { display: grid; width: 40px; height: 40px; place-items: center; border-radius: 13px; background: linear-gradient(145deg, #38bdf8, #6366f1); color: #fff; font-size: 17px; box-shadow: 0 5px 14px #38bdf844; }
        .main-nav { display: flex; flex: 1; align-items: center; gap: 7px; }
        .nav-link { padding: 10px 14px; border-radius: 10px; color: #b9c5dc; font-size: 14px; transition: background .18s ease, color .18s ease; }
        .nav-link:hover, .nav-link.active { background: #ffffff14; color: #fff; text-decoration: none; }
        .nav-link.active { box-shadow: inset 0 -2px #38bdf8; }
        .logout-form { margin: 0; }
        .logout-button { padding: 9px 13px; border: 1px solid #ffffff30; border-radius: 10px; background: transparent; color: #e8eefb; cursor: pointer; transition: background .18s ease; }
        .logout-button:hover { background: #ffffff12; }
        .page-container { width: min(1120px, 100%); margin: 0 auto; padding: 38px 24px 56px; }
        .page-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; margin-bottom: 24px; }
        .eyebrow { display: block; margin-bottom: 8px; color: #6366f1; font-size: 12px; font-weight: 750; letter-spacing: .04em; }
        h1, h2, p { margin-top: 0; }
        h1 { margin-bottom: 8px; color: #172033; font-size: clamp(24px, 4vw, 30px); letter-spacing: -.025em; }
        h2 { margin-bottom: 8px; font-size: 19px; }
        .muted { margin-bottom: 0; color: #69758b; line-height: 1.7; }
        .card { overflow: hidden; border: 1px solid #e6eaf2; border-radius: 17px; background: #fff; box-shadow: 0 12px 32px #25365a0a; }
        .card-body { padding: 26px; }
        .button, button { display: inline-flex; min-height: 42px; align-items: center; justify-content: center; gap: 8px; padding: 9px 15px; border: 1px solid #d9e0ed; border-radius: 10px; background: #fff; color: #34425c; font-weight: 650; cursor: pointer; transition: transform .16s ease, background .16s ease, box-shadow .16s ease; }
        .button:hover, button:hover { transform: translateY(-1px); background: #f8faff; text-decoration: none; }
        .button-primary, button.button-primary { border-color: #4f46e5; background: #4f46e5; color: #fff; box-shadow: 0 5px 13px #4f46e52b; }
        .button-primary:hover, button.button-primary:hover { background: #4338ca; box-shadow: 0 7px 17px #4f46e540; }
        .button svg, button svg { width: 17px; height: 17px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: right; }
        th, td { padding: 15px 20px; border-bottom: 1px solid #edf0f5; }
        th { background: #f8faff; color: #738098; font-size: 12px; font-weight: 750; white-space: nowrap; }
        td { color: #35425a; font-size: 14px; }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:hover { background: #fafbff; }
        .category-name { display: inline-flex; align-items: center; gap: 10px; color: #172033; font-weight: 700; }
        .category-dot { width: 9px; height: 9px; border-radius: 50%; background: #6366f1; box-shadow: 0 0 0 4px #eef2ff; }
        .date-label { color: #78849a; font-variant-numeric: tabular-nums; }
        .edit-link { display: inline-flex; align-items: center; gap: 6px; padding: 7px 10px; border-radius: 8px; color: #4f46e5; font-size: 13px; font-weight: 700; }
        .edit-link:hover { background: #f0f1ff; text-decoration: none; }
        .empty-state { padding: 56px 20px; color: #78849a; text-align: center; }
        .empty-icon { display: grid; width: 48px; height: 48px; place-items: center; margin: 0 auto 13px; border-radius: 15px; background: #f0f2ff; color: #6366f1; font-size: 22px; }
        .empty-state strong { display: block; margin-bottom: 5px; color: #34425c; }
        .field { margin-bottom: 22px; }
        .field label { display: block; margin-bottom: 9px; color: #34425c; font-size: 14px; font-weight: 750; }
        .required-mark { color: #dc4c64; }
        .field input { width: 100%; max-width: 620px; min-height: 48px; padding: 11px 14px; border: 1px solid #d9e0ed; border-radius: 10px; background: #fcfdff; color: #172033; outline: none; transition: border-color .16s ease, box-shadow .16s ease, background .16s ease; }
        .field input:hover { border-color: #aeb9ce; }
        .field input:focus { border-color: #6366f1; background: #fff; box-shadow: 0 0 0 4px #6366f11a; }
        .field input[aria-invalid="true"] { border-color: #dc4c64; }
        .field-hint, .error-text { margin: 8px 0 0; font-size: 13px; line-height: 1.6; }
        .field-hint { color: #8792a6; }
        .error-text { color: #bd334d; }
        .form-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-top: 26px; padding-top: 20px; border-top: 1px solid #edf0f5; }
        .alert { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 20px; padding: 14px 16px; border: 1px solid transparent; border-radius: 11px; font-size: 14px; line-height: 1.6; }
        .alert-success { border-color: #cbeed8; background: #f0fbf4; color: #187044; }
        .alert-error { border-color: #f4d0d5; background: #fff5f6; color: #a92c46; }
        .pagination { padding: 18px 20px; border-top: 1px solid #edf0f5; }
        .pagination nav { display: flex; align-items: center; justify-content: space-between; gap: 14px; color: #69758b; font-size: 13px; }
        .pagination nav a, .pagination nav span { display: inline-flex; min-height: 34px; align-items: center; justify-content: center; margin: 2px; padding: 6px 10px; border: 1px solid #e1e6ef; border-radius: 8px; background: #fff; color: #4b5870; }
        .pagination nav a:hover { border-color: #c7c9f8; background: #f5f5ff; color: #4f46e5; text-decoration: none; }
        .pagination nav span[aria-current="page"] span { border-color: #4f46e5; background: #4f46e5; color: #fff; }
        .dashboard-hero { position: relative; overflow: hidden; padding: clamp(28px, 6vw, 54px); border: 1px solid #e4e9f4; border-radius: 22px; background: linear-gradient(120deg, #fff 0%, #f3f5ff 100%); box-shadow: 0 16px 38px #25365a0d; }
        .dashboard-hero::after { position: absolute; top: -90px; left: -60px; width: 280px; height: 280px; border: 1px solid #6366f11a; border-radius: 50%; box-shadow: 0 0 0 35px #6366f108, 0 0 0 70px #6366f106; content: ""; pointer-events: none; }
        .dashboard-hero-content { position: relative; z-index: 1; max-width: 640px; }
        .dashboard-hero .button { margin-top: 22px; }
        @media (max-width: 700px) {
            .topbar-inner { flex-wrap: wrap; gap: 10px 16px; padding: 12px 16px; }
            .main-nav { order: 3; flex-basis: 100%; }
            .nav-link { padding: 9px 11px; }
            .logout-form { margin-right: auto; }
            .page-container { padding: 26px 16px 40px; }
            .page-heading { align-items: flex-start; flex-direction: column; }
            .card-body { padding: 19px; }
            th, td { padding: 13px 15px; }
        }
        @media (max-width: 420px) {
            .brand { font-size: 13px; }
            .brand-mark { width: 36px; height: 36px; }
            .logout-button { padding: 8px 10px; font-size: 13px; }
            .form-actions > * { flex: 1; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ route('admin.dashboard') }}">
                <span class="brand-mark" aria-hidden="true">W</span>
                <span>Wholesale POS</span>
            </a>
            <nav class="main-nav" aria-label="التنقل الرئيسي">
                <a
                    class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                    href="{{ route('admin.dashboard') }}"
                    @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif
                >لوحة الإدارة</a>
                <a
                    class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
                    href="{{ route('admin.categories.index') }}"
                    @if (request()->routeIs('admin.categories.*')) aria-current="page" @endif
                >الفئات</a>
            </nav>
            <form class="logout-form" method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="logout-button" type="submit">تسجيل الخروج</button>
            </form>
        </div>
    </header>

    <main class="page-container">
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error" role="alert">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
