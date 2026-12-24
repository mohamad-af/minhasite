@extends('layouts.admin')

@section('title', 'لوحة التحكم')

@section('content')
    <div class="topbar">
        <div>
            <h1>مرحباً، {{ auth()->user()?->name ?: 'المدير' }}</h1>
            <p>نظرة سريعة على المنح الدراسية ووظائف لينكدإن المنشورة في المنصة.</p>
        </div>
        <div class="topbar-actions">
            <a class="btn btn-ghost" href="{{ route('home') }}" target="_blank" rel="noopener noreferrer">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14 21 3"/></svg>
                معاينة الموقع
            </a>
            <a class="btn btn-ghost" href="{{ route('admin.jobs.create') }}">إضافة وظيفة</a>
            <a class="btn btn-primary" href="{{ route('admin.scholarships.create') }}">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                إضافة منحة جديدة
            </a>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat-icon">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </div>
            <div>
                <strong>{{ $stats['total'] }}</strong>
                <span>إجمالي المنح</span>
            </div>
        </div>

        <div class="stat">
            <div class="stat-icon ok">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <div>
                <strong>{{ $stats['published'] }}</strong>
                <span>منح منشورة</span>
            </div>
        </div>

        <div class="stat">
            <div class="stat-icon coral">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2z"/></svg>
            </div>
            <div>
                <strong>{{ $stats['featured'] }}</strong>
                <span>منح مميزة</span>
            </div>
        </div>

        <div class="stat">
            <div class="stat-icon warn">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            </div>
            <div>
                <strong>{{ $stats['open'] }}</strong>
                <span>منح مفتوحة</span>
            </div>
        </div>
    </div>

    <div class="stats stats-3">
        <div class="stat">
            <div class="stat-icon">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
            </div>
            <div>
                <strong>{{ $stats['jobs'] }}</strong>
                <span>إجمالي الوظائف</span>
            </div>
        </div>

        <div class="stat">
            <div class="stat-icon ok">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <div>
                <strong>{{ $stats['jobs_published'] }}</strong>
                <span>وظائف منشورة</span>
            </div>
        </div>

        <div class="stat">
            <div class="stat-icon warn">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            </div>
            <div>
                <strong>{{ $stats['jobs_open'] }}</strong>
                <span>وظائف متاحة</span>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h2>
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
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
                                        <span class="badge badge-coral">مميزة</span>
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
                                        <span class="badge badge-coral">مميزة</span>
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
