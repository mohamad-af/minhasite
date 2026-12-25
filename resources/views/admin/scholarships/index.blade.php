@extends('layouts.admin')

@section('title', 'إدارة المنح')

@section('content')
    <div class="topbar">
        <div>
            <h1>إدارة المنح</h1>
            <p>إجمالي النتائج: <strong>{{ $scholarships->total() }}</strong> منحة</p>
        </div>
        <div class="topbar-actions">
            <a class="btn btn-primary" href="{{ route('admin.scholarships.create') }}">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                إضافة منحة
            </a>
        </div>
    </div>

    <div class="toolbar-card">
        <form class="toolbar" method="get" action="{{ route('admin.scholarships.index') }}">
            @if (request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="search-input-wrap">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="ابحث باسم المنحة أو الجهة المانحة أو الدولة...">
            </div>
            <div class="toolbar-btns">
                <button class="btn btn-primary btn-small" type="submit">بحث</button>
                @if (request()->hasAny(['q', 'status']))
                    <a class="btn btn-ghost btn-small" href="{{ route('admin.scholarships.index') }}">إعادة ضبط</a>
                @endif
            </div>
        </form>

        <div class="status-tabs" role="tablist" aria-label="تصفية حسب الحالة">
            <a class="status-tab {{ ! request('status') ? 'active' : '' }}" href="{{ route('admin.scholarships.index', request()->except(['status', 'page'])) }}">الكل</a>
            <a class="status-tab {{ request('status') === 'published' ? 'active' : '' }}" href="{{ route('admin.scholarships.index', array_merge(request()->except('page'), ['status' => 'published'])) }}">منشورة</a>
            <a class="status-tab {{ request('status') === 'draft' ? 'active' : '' }}" href="{{ route('admin.scholarships.index', array_merge(request()->except('page'), ['status' => 'draft'])) }}">مسودة</a>
            <a class="status-tab {{ request('status') === 'featured' ? 'active' : '' }}" href="{{ route('admin.scholarships.index', array_merge(request()->except('page'), ['status' => 'featured'])) }}">مميزة</a>
        </div>
    </div>

    <div class="panel">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>المنحة</th>
                        <th>الدولة</th>
                        <th>المرحلة</th>
                        <th>الموعد</th>
                        <th>الحالة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($scholarships as $scholarship)
                        <tr>
                            <td data-label="المنحة">
                                <div class="item-cell">
                                    <img class="thumb" src="{{ $scholarship->coverUrl() }}" alt="" loading="lazy" data-img-fallback>
                                    <div>
                                        <span class="item-title">{{ $scholarship->title }}</span>
                                        <span class="item-sub">{{ $scholarship->organization }} · {{ $scholarship->fundingLabel() }}</span>
                                    </div>
                                </div>
                            </td>
                            <td data-label="الدولة">{{ $scholarship->country }}</td>
                            <td data-label="المرحلة">{{ $scholarship->degreeLabel() }}</td>
                            <td data-label="الموعد" class="date-cell {{ ! $scholarship->isOpen() ? 'closed' : '' }}">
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
                                <form method="post" action="{{ route('admin.scholarships.destroy', $scholarship) }}" data-confirm-delete data-item-name="{{ $scholarship->title }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-small" type="submit">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-cell">لا توجد منح مطابقة. أضف منحة جديدة أو جرّب البحث بكلمات أخرى.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $scholarships->links() }}
    </div>
@endsection
