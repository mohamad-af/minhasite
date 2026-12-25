<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    @php
        $pageTitle = trim($__env->yieldContent('title', $siteName.' | منح دراسية ووظائف لينكدإن'));
        $pageDescription = trim($__env->yieldContent('meta_description', 'منصة '.$siteName.' العربية لاستكشاف المنح الدراسية ووظائف لينكدإن مع باقات تجهيز الملف والتقديم عبر فريقنا.'));
        $pageCanonical = trim($__env->yieldContent('canonical', url()->current()));
        $pageRobots = trim($__env->yieldContent('robots', 'index,follow'));
        $pageImage = trim($__env->yieldContent('og_image', asset('images/og.jpg')));
        $pageType = trim($__env->yieldContent('og_type', 'website'));
        $assetVersion = $assetVersion ?? '1';
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#ffffff">
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="robots" content="{{ $pageRobots }}">
    <meta name="author" content="{{ $siteName }}">
    <meta name="format-detection" content="telephone=no">
    <title>{{ $pageTitle }}</title>
    <link rel="canonical" href="{{ $pageCanonical }}">
    <link rel="alternate" hreflang="ar" href="{{ $pageCanonical }}">
    <link rel="alternate" hreflang="x-default" href="{{ $pageCanonical }}">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">
    <meta property="og:locale" content="ar_AR">
    <meta property="og:type" content="{{ $pageType }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $pageCanonical }}">
    <meta property="og:image" content="{{ $pageImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $pageImage }}">
    <link rel="preconnect" href="https://images.unsplash.com" crossorigin>
    <link rel="dns-prefetch" href="https://images.unsplash.com">
    @include('partials.fonts')
    <link rel="preload" href="{{ asset('css/app.css') }}?v={{ $assetVersion }}" as="style">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ $assetVersion }}">
    @stack('schema')
</head>
<body>
    <a class="skip-link" href="#content">تخطي إلى المحتوى</a>

    <header class="site-header" data-site-header>
        <div class="container header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="{{ $siteName }} - الصفحة الرئيسية">
                <x-site-logo />
            </a>

            <button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="siteNav" aria-label="فتح القائمة">
                <span></span>
            </button>

            <nav class="nav" id="siteNav" data-nav aria-label="التنقل الرئيسي">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">الرئيسية</a>
                <a href="{{ route('scholarships.index') }}" class="{{ request()->routeIs('scholarships.*') && ! request('funding_type') ? 'active' : '' }}">المنح الدراسية</a>
                <a href="{{ route('jobs.index') }}" class="{{ request()->routeIs('jobs.*') ? 'active' : '' }}">وظائف لينكدإن</a>
                <a href="{{ route('scholarships.index', ['funding_type' => 'full']) }}" class="{{ request('funding_type') === 'full' ? 'active' : '' }}">ممولة بالكامل</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">من نحن</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">تواصل معنا</a>
                <a class="btn nav-cta" href="{{ route('scholarships.index', ['open_only' => 1]) }}">
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                    قدّم عبرنا
                </a>
            </nav>
        </div>
    </header>

    <main id="content">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a class="brand" href="{{ route('home') }}" aria-label="{{ $siteName }}">
                        <x-site-logo variant="footer" />
                    </a>
                    <p>منصة {{ $siteName }} تجمع المنح الدراسية ووظائف لينكدإن، وتتولى تجهيز ملف التقديم عبر ثلاث باقات واضحة ومتابعة مباشرة مع فريقنا.</p>
                </div>

                <div class="footer-col">
                    <h3>تصفح حسب المرحلة</h3>
                    <div class="footer-links">
                        <a href="{{ route('scholarships.index', ['degree_level' => 'bachelor']) }}">منح البكالوريوس</a>
                        <a href="{{ route('scholarships.index', ['degree_level' => 'master']) }}">منح الماجستير</a>
                        <a href="{{ route('scholarships.index', ['degree_level' => 'phd']) }}">منح الدكتوراه</a>
                        <a href="{{ route('scholarships.index', ['funding_type' => 'full']) }}">منح ممولة بالكامل</a>
                    </div>
                </div>

                <div class="footer-col">
                    <h3>روابط سريعة</h3>
                    <div class="footer-links">
                        <a href="{{ route('home') }}">الرئيسية</a>
                        <a href="{{ route('scholarships.index') }}">كل المنح الدراسية</a>
                        <a href="{{ route('jobs.index') }}">وظائف لينكدإن</a>
                        <a href="{{ route('scholarships.index', ['open_only' => 1]) }}">المنح المفتوحة حالياً</a>
                        <a href="{{ route('about') }}">من نحن</a>
                        <a href="{{ route('contact') }}">تواصل معنا</a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <span>© {{ date('Y') }} {{ $siteName }}. جميع الحقوق محفوظة.</span>
                <span>التقديم على المنح يتم عبر فريق {{ $siteName }} بعد اختيار الباقة المناسبة.</span>
            </div>
        </div>
    </footer>

    <div class="toast" id="toast" role="status" aria-live="polite"></div>
    <script src="{{ asset('js/app.js') }}?v={{ $assetVersion }}" defer></script>
    @include('partials.ads')
</body>
</html>
