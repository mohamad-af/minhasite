<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0b1f1b">
    <title>دخول لوحة التحكم | منحة</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body class="login-page">
    <div class="login-shell">
        <form class="login-card" method="post" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="login-brand">
                <span class="brand-mark" aria-hidden="true">م</span>
                <div>
                    <h1>لوحة تحكم منحة</h1>
                    <span class="hint">إدارة المنح الدراسية والشروط</span>
                </div>
            </div>
            <p>سجّل الدخول بحساب المدير لإضافة المنح وتحديثها وإدارتها.</p>

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <div class="alert-content">
                        <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                </div>
            @endif

            <div class="field">
                <label for="email">البريد الإلكتروني</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="admin@minha.test" autocomplete="email" dir="ltr" required autofocus>
            </div>

            <div class="field">
                <label for="password">كلمة المرور</label>
                <div class="password-wrap">
                    <input id="password" type="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
                    <button class="password-toggle" type="button" data-toggle-password="password" aria-label="إظهار كلمة المرور">
                        <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>

            <label class="login-check">
                <input type="checkbox" name="remember" value="1">
                <span>تذكرني على هذا الجهاز</span>
            </label>

            <button class="btn btn-primary" type="submit">
                تسجيل الدخول
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
            </button>
        </form>

        <a class="login-back" href="{{ route('home') }}">
            <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
            العودة إلى الموقع الرئيسي
        </a>
    </div>

    <script src="{{ asset('js/admin.js') }}?v={{ filemtime(public_path('js/admin.js')) }}"></script>
</body>
</html>
