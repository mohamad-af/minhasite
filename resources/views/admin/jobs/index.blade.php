@extends('layouts.admin')

@section('title', 'إدارة وظائف لينكدإن')

@section('content')
    <div class="topbar">
        <div>
            <h1>إدارة وظائف لينكدإن</h1>
            <p>إجمالي النتائج: <strong>{{ $jobs->total() }}</strong> وظيفة</p>
        </div>
        <div class="topbar-actions">
            <a class="btn btn-primary" href="{{ route('admin.jobs.create') }}">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                إضافة وظيفة
            </a>
        </div>
    </div>

    <div class="toolbar-card">
        <form class="toolbar" method="get" action="{{ route('admin.jobs.index') }}">
            @if (request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="search-input-wrap">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="ابحث بالمسمى أو الشركة أو الموقع...">
            </div>
            <div class="toolbar-btns">
                <button class="btn btn-primary btn-small" type="submit">بحث</button>
                @if (request()->hasAny(['q', 'status']))
                    <a class="btn btn-ghost btn-small" href="{{ route('admin.jobs.index') }}">إعادة ضبط</a>
                @endif
            </div>
        </form>

        <div class="status-tabs" role="tablist" aria-label="تصفية حسب الحالة">
            <a class="status-tab {{ ! request('status') ? 'active' : '' }}" href="{{ route('admin.jobs.index', request()->except(['status', 'page'])) }}">الكل</a>
            <a class="status-tab {{ request('status') === 'published' ? 'active' : '' }}" href="{{ route('admin.jobs.index', array_merge(request()->except('page'), ['status' => 'published'])) }}">منشورة</a>
            <a class="status-tab {{ request('status') === 'draft' ? 'active' : '' }}" href="{{ route('admin.jobs.index', array_merge(request()->except('page'), ['status' => 'draft'])) }}">مسودة</a>
            <a class="status-tab {{ request('status') === 'featured' ? 'active' : '' }}" href="{{ route('admin.jobs.index', array_merge(request()->except('page'), ['status' => 'featured'])) }}">مميزة</a>
        </div>
    </div>

    <div class="panel">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>الوظيفة</th>
                        <th>الموقع</th>
                        <th>الدوام</th>
                        <th>الموعد</th>
                        <th>الحالة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jobs as $job)
                        <tr>
                            <td data-label="الوظيفة">
                                <div class="item-cell">
                                    <img class="thumb" src="{{ $job->coverUrl() }}" alt="" loading="lazy" data-img-fallback>
                                    <div>
                                        <span class="item-title">{{ $job->title }}</span>
                                        <span class="item-sub">{{ $job->company }} · {{ $job->workplaceLabel() }}</span>
                                    </div>
                                </div>
                            </td>
                            <td data-label="الموقع">{{ $job->location }}</td>
                            <td data-label="الدوام">{{ $job->employmentLabel() }}</td>
                            <td data-label="الموعد" class="date-cell {{ ! $job->isOpen() ? 'closed' : '' }}">
                                {{ $job->deadline?->format('Y-m-d') ?: 'مفتوح' }}
                            </td>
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
                                <form method="post" action="{{ route('admin.jobs.destroy', $job) }}" data-confirm-delete data-item-name="{{ $job->title }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-small" type="submit">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-cell">لا توجد وظائف مطابقة. أضف وظيفة جديدة أو جرّب البحث بكلمات أخرى.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $jobs->links() }}
    </div>
@endsection
