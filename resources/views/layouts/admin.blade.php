<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#111d2e">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'لوحة التحكم') | {{ $siteName }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @include('partials.fonts')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ $assetVersion ?? '1' }}">
</head>
<body>
    <div class="admin-shell">
        <div class="admin-top">
            <a class="brand" href="{{ route('admin.dashboard') }}">
                <x-site-logo variant="admin" />
            </a>
            <button class="menu-btn" type="button" data-admin-menu aria-expanded="false" aria-controls="adminSidebar" aria-label="فتح القائمة">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/></svg>
            </button>
        </div>

        <aside class="sidebar" id="adminSidebar" data-admin-sidebar>
            <a class="brand sidebar-brand" href="{{ route('admin.dashboard') }}">
                <x-site-logo variant="admin" />
            </a>

            <nav aria-label="قائمة لوحة التحكم">
                <span class="sidebar-section-label">نظرة عامة</span>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                    لوحة التحكم
                </a>

                <span class="sidebar-section-label">المحتوى</span>
                <a href="{{ route('admin.scholarships.index') }}" class="{{ request()->routeIs('admin.scholarships.*') ? 'active' : '' }}">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                    المنح الدراسية
                </a>
                <a href="{{ route('admin.jobs.index') }}" class="{{ request()->routeIs('admin.jobs.*') ? 'active' : '' }}">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                    وظائف لينكدإن
                </a>

                <span class="sidebar-section-label">الطلبات والباقات</span>
                <a href="{{ route('admin.applications.index') }}" class="{{ request()->routeIs('admin.applications.*') ? 'active' : '' }}">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    طلبات التقديم
                </a>
                <a href="{{ route('admin.packages.index') }}" class="{{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10"/><path d="M7 12h10"/><path d="M7 16h6"/></svg>
                    إدارة الباقات
                </a>

                <span class="sidebar-section-label">الموقع العام</span>
                <a href="{{ route('admin.contact.edit') }}" class="{{ request()->routeIs('admin.contact.*') ? 'active' : '' }}">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    روابط التواصل
                </a>
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14 21 3"/></svg>
                    عرض الموقع
                </a>
            </nav>

            <div class="sidebar-footer">
                @auth
                    <div class="admin-user">
                        <span class="admin-avatar" aria-hidden="true">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                        <div class="admin-user-meta">
                            <strong>{{ auth()->user()->name }}</strong>
                            <span>{{ auth()->user()->email }}</span>
                        </div>
                    </div>
                @endauth
                <form class="logout" method="post" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit">
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        تسجيل الخروج
                    </button>
                </form>
            </div>
        </aside>

        <main class="admin-main">
            @if (session('success'))
                <div class="alert alert-success" data-alert role="status">
                    <div class="alert-content">
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button class="alert-close" type="button" data-alert-close aria-label="إغلاق">
                        <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error" data-alert role="alert">
                    <div class="alert-content">
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                    <button class="alert-close" type="button" data-alert-close aria-label="إغلاق">
                        <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <div class="modal-backdrop" id="deleteModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
        <div class="modal-card">
            <div class="modal-icon">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
            </div>
            <h3 id="deleteModalTitle">تأكيد الحذف</h3>
            <p id="deleteModalMessage">هل أنت متأكد من الحذف؟ لا يمكن التراجع عن هذا الإجراء.</p>
            <div class="modal-actions">
                <button class="btn btn-ghost" type="button" data-modal-cancel>إلغاء</button>
                <button class="btn btn-danger-solid" type="button" data-modal-confirm>نعم، حذف</button>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/admin.js') }}?v={{ $assetVersion ?? '1' }}" defer></script>
</body>
</html>
