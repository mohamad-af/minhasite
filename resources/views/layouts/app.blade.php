<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0b1f1b">
    <meta name="description" content="منصة منحة العربية لاستكشاف المنح الدراسية ووظائف لينكدإن مع الشروط وروابط التقديم الرسمية.">
    <title>@yield('title', 'منحة') | منح دراسية ووظائف</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="منحة - الصفحة الرئيسية">
                <span class="brand-mark" aria-hidden="true">م</span>
                <span class="brand-text">
                    <span>منحة</span>
                    <span class="brand-sub">منح دراسية ووظائف</span>
                </span>
            </a>

            <button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="siteNav" aria-label="فتح القائمة">
                <span></span>
            </button>

            <nav class="nav" id="siteNav" data-nav aria-label="التنقل الرئيسي">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">الرئيسية</a>
                <a href="{{ route('scholarships.index') }}" class="{{ request()->routeIs('scholarships.*') && ! request('funding_type') ? 'active' : '' }}">كل المنح</a>
                <a href="{{ route('jobs.index') }}" class="{{ request()->routeIs('jobs.*') ? 'active' : '' }}">وظائف لينكدإن</a>
                <a href="{{ route('scholarships.index', ['funding_type' => 'full']) }}" class="{{ request('funding_type') === 'full' ? 'active' : '' }}">ممولة بالكامل</a>
                <a class="btn btn-gold nav-cta" href="{{ route('scholarships.index', ['open_only' => 1]) }}">
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    تصفح المفتوحة
                </a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a class="brand" href="{{ route('home') }}">
                        <span class="brand-mark" aria-hidden="true">م</span>
                        <span>منحة</span>
                    </a>
                    <p>منصة عربية تجمع المنح الدراسية ووظائف لينكدإن مع الشروط وروابط التقديم الرسمية مباشرة.</p>
                </div>

                <div class="footer-col">
                    <h3>تصفح حسب المرحلة</h3>
                    <div class="footer-links">
                        <a href="{{ route('scholarships.index', ['degree_level' => 'bachelor']) }}">منح البكالوريوس</a>
                        <a href="{{ route('scholarships.index', ['degree_level' => 'master']) }}">منح الماجستير</a>
                        <a href="{{ route('scholarships.index', ['degree_level' => 'phd']) }}">منح الدكتوراه</a>
                    </div>
                </div>

                <div class="footer-col">
                    <h3>روابط سريعة</h3>
                    <div class="footer-links">
                        <a href="{{ route('home') }}">الرئيسية</a>
                        <a href="{{ route('scholarships.index') }}">كل المنح الدراسية</a>
                        <a href="{{ route('jobs.index') }}">وظائف لينكدإن</a>
                        <a href="{{ route('scholarships.index', ['open_only' => 1]) }}">المنح المفتوحة حالياً</a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <span>© {{ date('Y') }} منصة منحة. جميع الحقوق محفوظة.</span>
                <span>يتم التقديم مباشرة عبر الروابط الرسمية للجهات المانحة.</span>
            </div>
        </div>
    </footer>

    <div class="toast" id="toast" role="status" aria-live="polite"></div>
    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
</body>
</html>
