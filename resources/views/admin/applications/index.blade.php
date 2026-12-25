@extends('layouts.admin')

@section('title', 'طلبات التقديم')

@section('content')
    <div class="topbar">
        <div>
            <h1>طلبات التقديم</h1>
            <p>إجمالي النتائج: <strong>{{ $applications->total() }}</strong> طلب</p>
        </div>
    </div>

    <div class="toolbar-card">
        <form class="toolbar" method="get" action="{{ route('admin.applications.index') }}">
            @if (request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            @if (request('package'))
                <input type="hidden" name="package" value="{{ request('package') }}">
            @endif
            <div class="search-input-wrap">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="ابحث بالاسم أو الهاتف أو البريد أو المنحة...">
            </div>
            <div class="toolbar-btns">
                <button class="btn btn-primary btn-small" type="submit">بحث</button>
                @if (request()->hasAny(['q', 'status', 'package']))
                    <a class="btn btn-ghost btn-small" href="{{ route('admin.applications.index') }}">إعادة ضبط</a>
                @endif
            </div>
        </form>

        <div class="status-tabs" role="tablist" aria-label="تصفية حسب الحالة">
            <a class="status-tab {{ ! request('status') ? 'active' : '' }}" href="{{ route('admin.applications.index', request()->except(['status', 'page'])) }}">الكل</a>
            @foreach ($statuses as $status)
                <a class="status-tab {{ request('status') === $status->value ? 'active' : '' }}" href="{{ route('admin.applications.index', array_merge(request()->except('page'), ['status' => $status->value])) }}">{{ $status->label() }}</a>
            @endforeach
        </div>
    </div>

    <div class="panel">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>المتقدم</th>
                        <th>المنحة</th>
                        <th>الباقة</th>
                        <th>التواصل</th>
                        <th>الحالة</th>
                        <th>التاريخ</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($applications as $application)
                        <tr>
                            <td data-label="المتقدم">
                                <span class="item-title">{{ $application->name }}</span>
                                <span class="item-sub">{{ $application->email ?: 'بدون بريد' }} · {{ $application->phone ?: 'بدون هاتف' }}</span>
                            </td>
                            <td data-label="المنحة">{{ $application->scholarship_title }}</td>
                            <td data-label="الباقة">{{ $application->package->label() }}</td>
                            <td data-label="التواصل">{{ $application->contact_method->label() }}</td>
                            <td data-label="الحالة">
                                <span class="badge {{ $application->status->badgeClass() }}">{{ $application->status->label() }}</span>
                            </td>
                            <td data-label="التاريخ" class="date-cell">{{ $application->created_at?->format('Y-m-d H:i') }}</td>
                            <td class="actions" data-label="إجراءات">
                                <a class="btn btn-primary btn-small" href="{{ route('admin.applications.show', $application) }}">متابعة</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-cell">لا توجد طلبات مطابقة.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $applications->links() }}
    </div>
@endsection
