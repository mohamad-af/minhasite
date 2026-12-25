@extends('layouts.admin')

@section('title', 'لوحة التحكم')

@section('content')
    <div class="topbar">
        <div>
            <h1>مرحباً، {{ auth()->user()?->name ?: 'المدير' }}</h1>
            <p>ملخص سريع للمنح والوظائف وطلبات التقديم والباقات في منصة {{ $siteName }}.</p>
        </div>
        <div class="topbar-actions">
            <a class="btn btn-ghost" href="{{ route('home') }}" target="_blank" rel="noopener noreferrer">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14 21 3"/></svg>
                معاينة الموقع
            </a>
            <a class="btn btn-primary" href="{{ route('admin.scholarships.create') }}">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                إضافة منحة
            </a>
        </div>
    </div>

    <div class="stats" aria-label="الإحصائيات الرئيسية">
        <a class="stat" href="{{ route('admin.applications.index', ['status' => 'new']) }}">
            <div class="stat-top">
                <div class="stat-icon warn">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                </div>
                <span class="badge badge-warn">جديد</span>
            </div>
            <div>
                <strong>{{ $stats['applications_new'] }}</strong>
                <span>طلبات جديدة</span>
                <small>من أصل {{ $stats['applications'] }} طلب</small>
            </div>
        </a>

        <a class="stat" href="{{ route('admin.scholarships.index') }}">
            <div class="stat-top">
                <div class="stat-icon">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                </div>
                <span class="badge badge-brand">{{ $stats['featured'] }} مميزة</span>
            </div>
            <div>
                <strong>{{ $stats['open'] }}</strong>
                <span>منح مفتوحة</span>
                <small>{{ $stats['published'] }} منشورة من {{ $stats['total'] }}</small>
            </div>
        </a>

        <a class="stat" href="{{ route('admin.jobs.index') }}">
            <div class="stat-top">
                <div class="stat-icon ok">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                </div>
                <span class="badge badge-ok">لينكدإن</span>
            </div>
            <div>
                <strong>{{ $stats['jobs_open'] }}</strong>
                <span>وظائف متاحة</span>
                <small>{{ $stats['jobs_published'] }} منشورة من {{ $stats['jobs'] }}</small>
            </div>
        </a>

        <a class="stat" href="{{ route('admin.applications.index') }}">
            <div class="stat-top">
                <div class="stat-icon">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
            </div>
            <div>
                <strong>{{ $stats['applications'] }}</strong>
                <span>إجمالي الطلبات</span>
                <small>{{ $stats['draft'] }} منحة مسودة</small>
            </div>
        </a>
    </div>

    <div class="quick-grid" aria-label="إجراءات سريعة">
        <a class="quick-card" href="{{ route('admin.scholarships.create') }}">
            <span class="quick-card-icon">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
            </span>
            <div>
                <strong>إضافة منحة</strong>
                <span>نشر منحة جديدة</span>
            </div>
        </a>
        <a class="quick-card" href="{{ route('admin.jobs.create') }}">
            <span class="quick-card-icon">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
            </span>
            <div>
                <strong>إضافة وظيفة</strong>
                <span>فرصة عبر لينكدإن</span>
            </div>
        </a>
        <a class="quick-card" href="{{ route('admin.applications.index') }}">
            <span class="quick-card-icon">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
            </span>
            <div>
                <strong>متابعة الطلبات</strong>
                <span>{{ $stats['applications_new'] }} بانتظار الرد</span>
            </div>
        </a>
        <a class="quick-card" href="{{ route('admin.packages.index') }}">
            <span class="quick-card-icon">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10"/><path d="M7 12h10"/><path d="M7 16h6"/></svg>
            </span>
            <div>
                <strong>تعديل الباقات</strong>
                <span>الأسعار والمميزات</span>
            </div>
        </a>
        <a class="quick-card" href="{{ route('admin.contact.edit') }}">
            <span class="quick-card-icon">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </span>
            <div>
                <strong>روابط التواصل</strong>
                <span>واتساب والمجموعات</span>
            </div>
        </a>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h2>
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                آخر طلبات التقديم
            </h2>
            <a class="btn btn-ghost btn-small" href="{{ route('admin.applications.index') }}">عرض الكل</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>المتقدم</th>
                        <th>المنحة</th>
                        <th>الباقة</th>
                        <th>الحالة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestApplications as $application)
                        <tr>
                            <td data-label="المتقدم">
                                <span class="item-title">{{ $application->name }}</span>
                                <span class="item-sub">{{ $application->phone ?: $application->email ?: $application->contact_method->label() }}</span>
                            </td>
                            <td data-label="المنحة">{{ $application->scholarship_title }}</td>
                            <td data-label="الباقة">{{ $application->package->label() }}</td>
                            <td data-label="الحالة">
                                <span class="badge {{ $application->status->badgeClass() }}">{{ $application->status->label() }}</span>
                            </td>
                            <td class="actions" data-label="إجراءات">
                                <a class="btn btn-primary btn-small" href="{{ route('admin.applications.show', $application) }}">متابعة</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-cell">لا توجد طلبات تقديم بعد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel panel-spaced">
        <div class="panel-head">
            <h2>
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                آخر المنح المضافة
            </h2>
            <a class="btn btn-ghost btn-small" href="{{ route('admin.scholarships.index') }}">عرض الكل</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>المنحة</th>
                        <th>الدولة</th>
                        <th>الموعد النهائي</th>
                        <th>الحالة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latest as $scholarship)
                        <tr>
                            <td data-label="المنحة">
                                <div class="item-cell">
                                    <img class="thumb" src="{{ $scholarship->coverUrl() }}" alt="" loading="lazy" data-img-fallback>
                                    <div>
                                        <span class="item-title">{{ $scholarship->title }}</span>
                                        <span class="item-sub">{{ $scholarship->organization }}</span>
                                    </div>
                                </div>
                            </td>
                            <td data-label="الدولة">{{ $scholarship->country }}</td>
                            <td data-label="الموعد النهائي" class="date-cell {{ ! $scholarship->isOpen() ? 'closed' : '' }}">
                                {{ $scholarship->deadline?->format('Y-m-d') ?: 'مفتوح' }}
                            </td>
                            <td data-label="الحالة">
                                <div class="badge-group">
                                    <span class="badge {{ $scholarship->is_published ? 'badge-ok' : 'badge-off' }}">
                                        {{ $scholarship->is_published ? 'منشورة' : 'مسودة' }}
                                    </span>
                                    @if ($scholarship->is_featured)
                                        <span class="badge badge-brand">مميزة</span>
                                    @endif
                                </div>
                            </td>
                            <td class="actions" data-label="إجراءات">
                                @if ($scholarship->is_published)
                                    <a class="btn btn-ghost btn-small" href="{{ route('scholarships.show', $scholarship) }}" target="_blank" rel="noopener noreferrer">عرض</a>
                                @endif
                                <a class="btn btn-primary btn-small" href="{{ route('admin.scholarships.edit', $scholarship) }}">تعديل</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-cell">لا توجد منح مضافة بعد. ابدأ بإضافة أول منحة الآن.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel panel-spaced">
        <div class="panel-head">
            <h2>
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                آخر وظائف لينكدإن
            </h2>
            <a class="btn btn-ghost btn-small" href="{{ route('admin.jobs.index') }}">عرض الكل</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>الوظيفة</th>
                        <th>الموقع</th>
                        <th>الحالة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestJobs as $job)
                        <tr>
                            <td data-label="الوظيفة">
                                <div class="item-cell">
                                    <img class="thumb" src="{{ $job->coverUrl() }}" alt="" loading="lazy" data-img-fallback>
                                    <div>
                                        <span class="item-title">{{ $job->title }}</span>
                                        <span class="item-sub">{{ $job->company }}</span>
                                    </div>
                                </div>
                            </td>
                            <td data-label="الموقع">{{ $job->location }}</td>
                            <td data-label="الحالة">
                                <div class="badge-group">
                                    <span class="badge {{ $job->is_published ? 'badge-ok' : 'badge-off' }}">
                                        {{ $job->is_published ? 'منشورة' : 'مسودة' }}
                                    </span>
                                    @if ($job->is_featured)
                                        <span class="badge badge-brand">مميزة</span>
                                    @endif
                                </div>
                            </td>
                            <td class="actions" data-label="إجراءات">
                                @if ($job->is_published)
                                    <a class="btn btn-ghost btn-small" href="{{ route('jobs.show', $job) }}" target="_blank" rel="noopener noreferrer">عرض</a>
                                @endif
                                <a class="btn btn-primary btn-small" href="{{ route('admin.jobs.edit', $job) }}">تعديل</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-cell">لا توجد وظائف مضافة بعد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
