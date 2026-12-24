<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0b1f1b">
    <title>@yield('title', 'لوحة التحكم') | منحة</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>
    <div class="admin-shell">
        <div class="admin-top">
            <a class="brand" href="{{ route('admin.dashboard') }}">
                <span class="brand-mark" aria-hidden="true">م</span>
                <span class="brand-text">
                    <span>منحة</span>
                    <span class="brand-sub">لوحة الإدارة</span>
                </span>
            </a>
            <button class="menu-btn" type="button" data-admin-menu aria-expanded="false" aria-controls="adminSidebar" aria-label="فتح القائمة">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/></svg>
            </button>
        </div>

        <aside class="sidebar" id="adminSidebar" data-admin-sidebar>
            <a class="brand sidebar-brand" href="{{ route('admin.dashboard') }}">
                <span class="brand-mark" aria-hidden="true">م</span>
                <span class="brand-text">
                    <span>منحة</span>
                    <span class="brand-sub">لوحة الإدارة</span>
                </span>
            </a>

            <nav aria-label="قائمة لوحة التحكم">
                <span class="sidebar-section-label">الإدارة</span>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                    لوحة التحكم
                </a>
                <a href="{{ route('admin.scholarships.index') }}" class="{{ request()->routeIs('admin.scholarships.index', 'admin.scholarships.edit') ? 'active' : '' }}">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                    إدارة المنح
                </a>
                <a href="{{ route('admin.scholarships.create') }}" class="{{ request()->routeIs('admin.scholarships.create') ? 'active' : '' }}">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v8"/><path d="M8 12h8"/></svg>
                    إضافة منحة جديدة
                </a>
                <a href="{{ route('admin.jobs.index') }}" class="{{ request()->routeIs('admin.jobs.index', 'admin.jobs.edit') ? 'active' : '' }}">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                    وظائف لينكدإن
                </a>
                <a href="{{ route('admin.jobs.create') }}" class="{{ request()->routeIs('admin.jobs.create') ? 'active' : '' }}">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v8"/><path d="M8 12h8"/></svg>
                    إضافة وظيفة
                </a>

                <span class="sidebar-section-label">الموقع العام</span>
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

    <script src="{{ asset('js/admin.js') }}?v={{ filemtime(public_path('js/admin.js')) }}"></script>
</body>
</html>
