@extends('layouts.app')

@php
    $hasFilters = collect(request()->query())->except('page')->filter(fn ($value) => filled($value))->isNotEmpty();
    $pageNumber = (int) request('page', 1);
    $listTitle = 'وظائف لينكدإن'.($pageNumber > 1 ? ' - صفحة '.$pageNumber : '').' | '.$siteName;
@endphp

@section('title', $listTitle)
@section('meta_description', 'تصفح وظائف لينكدإن حسب الموقع ونظام العمل والخبرة، ثم قدّم مباشرة عبر رابط الوظيفة.')
@section('robots', $hasFilters ? 'noindex,follow' : 'index,follow')
@section('canonical', $hasFilters ? route('jobs.index') : request()->fullUrl())

@section('content')
    @php
        $activeFilters = collect([
            request()->filled('q') ? ['key' => 'q', 'label' => 'بحث: '.request('q')] : null,
            request()->filled('location') ? ['key' => 'location', 'label' => 'الموقع: '.request('location')] : null,
            request()->filled('workplace_type') ? ['key' => 'workplace_type', 'label' => 'نظام العمل: '.($workplaceTypes[request('workplace_type')] ?? request('workplace_type'))] : null,
            request()->filled('employment_type') ? ['key' => 'employment_type', 'label' => 'نوع الدوام: '.($employmentTypes[request('employment_type')] ?? request('employment_type'))] : null,
            request()->filled('experience_level') ? ['key' => 'experience_level', 'label' => 'الخبرة: '.($experienceLevels[request('experience_level')] ?? request('experience_level'))] : null,
            request()->boolean('open_only') ? ['key' => 'open_only', 'label' => 'المتاحة فقط'] : null,
        ])->filter()->values();
    @endphp

    <section class="page-hero jobs-hero">
        <div class="container">
            <nav class="breadcrumb" aria-label="مسار التنقل">
                <a href="{{ route('home') }}">الرئيسية</a>
                <span class="sep">/</span>
                <span class="current">وظائف لينكدإن</span>
            </nav>
            <h1>وظائف لينكدإن</h1>
            <p>تصفح الوظائف المنشورة، راجع المتطلبات، ثم انتقل مباشرة إلى صفحة التقديم على لينكدإن.</p>
        </div>
    </section>

    <section class="container page">
        <div class="results-bar">
            <div class="results-count">
                عرض <strong>{{ $jobs->count() }}</strong> من أصل <strong>{{ $jobs->total() }}</strong> وظيفة
            </div>
            <button class="btn btn-ghost btn-small filter-toggle" type="button" data-filter-toggle data-filter-open-label="تصفية الوظائف" data-filter-close-label="إخفاء التصفية" aria-expanded="{{ $activeFilters->isNotEmpty() ? 'true' : 'false' }}">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 3H2l8 9.46V19l4 2v-8.54L22 3z"/></svg>
                <span>{{ $activeFilters->isNotEmpty() ? 'إخفاء التصفية' : 'تصفية الوظائف' }}</span>
                @if ($activeFilters->isNotEmpty())
                    <span class="filter-count">{{ $activeFilters->count() }}</span>
                @endif
            </button>
        </div>

        @if ($activeFilters->isNotEmpty())
            <div class="active-filters" aria-label="الفلاتر المطبقة">
                @foreach ($activeFilters as $filter)
                    <a class="filter-tag" href="{{ route('jobs.index', request()->except([$filter['key'], 'page'])) }}" title="إزالة هذا الفلتر">
                        <span>{{ $filter['label'] }}</span>
                        <span aria-hidden="true">×</span>
                    </a>
                @endforeach
                <a class="filter-clear" href="{{ route('jobs.index') }}">مسح الكل</a>
            </div>
        @endif

        <div class="layout-with-filters">
            <aside class="filter-box {{ $activeFilters->isNotEmpty() ? 'open' : '' }}" data-filters>
                <div class="filter-head">
                    <h2>
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 3H2l8 9.46V19l4 2v-8.54L22 3z"/></svg>
                        تصفية الوظائف
                    </h2>
                    @if ($activeFilters->isNotEmpty())
                        <a class="filter-clear" href="{{ route('jobs.index') }}">إعادة ضبط</a>
                    @endif
                </div>

                <form method="get" action="{{ route('jobs.index') }}">
                    <div class="field">
                        <label for="q">كلمة البحث</label>
                        <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="المسمى أو الشركة أو الموقع">
                    </div>

                    <div class="field">
                        <label for="location">الموقع</label>
                        <select id="location" name="location">
                            <option value="">كل المواقع</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location }}" @selected(request('location') === $location)>{{ $location }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="workplace_type">نظام العمل</label>
                        <select id="workplace_type" name="workplace_type">
                            <option value="">الكل</option>
                            @foreach ($workplaceTypes as $value => $label)
                                <option value="{{ $value }}" @selected(request('workplace_type') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="employment_type">نوع الدوام</label>
                        <select id="employment_type" name="employment_type">
                            <option value="">الكل</option>
                            @foreach ($employmentTypes as $value => $label)
                                <option value="{{ $value }}" @selected(request('employment_type') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="experience_level">مستوى الخبرة</label>
                        <select id="experience_level" name="experience_level">
                            <option value="">الكل</option>
                            @foreach ($experienceLevels as $value => $label)
                                <option value="{{ $value }}" @selected(request('experience_level') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <label class="check-card">
                        <input type="checkbox" name="open_only" value="1" @checked(request()->boolean('open_only'))>
                        <span>عرض الوظائف المتاحة فقط</span>
                    </label>

                    <div class="filter-actions">
                        <button class="btn btn-primary btn-block" type="submit">تطبيق التصفية</button>
                        @if ($activeFilters->isNotEmpty())
                            <a class="btn btn-ghost btn-block btn-small" href="{{ route('jobs.index') }}">عرض كل الوظائف</a>
                        @endif
                    </div>
                </form>
            </aside>

            <div>
                <div class="grid">
                    @forelse ($jobs as $job)
                        @include('jobs._card', ['job' => $job])
                    @empty
                        <div class="empty">
                            <div class="empty-icon">
                                <svg class="icon icon-lg" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                            </div>
                            <h3>لا توجد وظائف مطابقة لبحثك</h3>
                            <p>جرّب تعديل كلمات البحث أو إزالة بعض خيارات التصفية.</p>
                            <a class="btn btn-primary btn-small" href="{{ route('jobs.index') }}">إعادة ضبط التصفية</a>
                        </div>
                    @endforelse
                </div>
                {{ $jobs->links() }}
            </div>
        </div>
    </section>
@endsection
