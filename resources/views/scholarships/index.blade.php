@extends('layouts.app')

@php
    $hasFilters = collect(request()->query())->except('page')->filter(fn ($value) => filled($value))->isNotEmpty();
    $pageNumber = (int) request('page', 1);
    $listTitle = 'كل المنح الدراسية'.($pageNumber > 1 ? ' - صفحة '.$pageNumber : '').' | '.$siteName;
@endphp

@section('title', $listTitle)
@section('meta_description', 'تصفح المنح الدراسية حسب الدولة والمرحلة الدراسية ونوع التمويل، ثم قدّم عبر باقات تجهيز الملف.')
@section('robots', $hasFilters ? 'noindex,follow' : 'index,follow')
@section('canonical', $hasFilters ? route('scholarships.index') : request()->fullUrl())

@section('content')
    @php
        $activeFilters = collect([
            request()->filled('q') ? ['key' => 'q', 'label' => 'بحث: '.request('q')] : null,
            request()->filled('country') ? ['key' => 'country', 'label' => 'الدولة: '.request('country')] : null,
            request()->filled('degree_level') ? ['key' => 'degree_level', 'label' => 'المرحلة: '.($degreeLevels[request('degree_level')] ?? request('degree_level'))] : null,
            request()->filled('funding_type') ? ['key' => 'funding_type', 'label' => 'التمويل: '.($fundingTypes[request('funding_type')] ?? request('funding_type'))] : null,
            request()->boolean('open_only') ? ['key' => 'open_only', 'label' => 'المفتوحة فقط'] : null,
        ])->filter()->values();
    @endphp

    <section class="page-hero">
        <div class="container">
            <nav class="breadcrumb" aria-label="مسار التنقل">
                <a href="{{ route('home') }}">الرئيسية</a>
                <span class="sep">/</span>
                <span class="current">كل المنح الدراسية</span>
            </nav>
            <h1>كل المنح الدراسية</h1>
            <p>استخدم أدوات التصفية للعثور بسرعة على المنحة التي تناسب دولتك ومرحلتك الدراسية ونوع التمويل المطلوب.</p>
        </div>
    </section>

    <section class="container page">
        <div class="results-bar">
            <div class="results-count">
                عرض <strong>{{ $scholarships->count() }}</strong> من أصل <strong>{{ $scholarships->total() }}</strong> منحة
            </div>
            <button class="btn btn-ghost btn-small filter-toggle" type="button" data-filter-toggle data-filter-open-label="تصفية المنح" data-filter-close-label="إخفاء التصفية" aria-expanded="{{ $activeFilters->isNotEmpty() ? 'true' : 'false' }}">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 3H2l8 9.46V19l4 2v-8.54L22 3z"/></svg>
                <span>{{ $activeFilters->isNotEmpty() ? 'إخفاء التصفية' : 'تصفية المنح' }}</span>
                @if ($activeFilters->isNotEmpty())
                    <span class="filter-count">{{ $activeFilters->count() }}</span>
                @endif
            </button>
        </div>

        @if ($activeFilters->isNotEmpty())
            <div class="active-filters" aria-label="الفلاتر المطبقة">
                @foreach ($activeFilters as $filter)
                    <a class="filter-tag" href="{{ route('scholarships.index', request()->except([$filter['key'], 'page'])) }}" title="إزالة هذا الفلتر">
                        <span>{{ $filter['label'] }}</span>
                        <span aria-hidden="true">×</span>
                    </a>
                @endforeach
                <a class="filter-clear" href="{{ route('scholarships.index') }}">مسح الكل</a>
            </div>
        @endif

        <div class="layout-with-filters">
            <aside class="filter-box {{ $activeFilters->isNotEmpty() ? 'open' : '' }}" data-filters>
                <div class="filter-head">
                    <h2>
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 3H2l8 9.46V19l4 2v-8.54L22 3z"/></svg>
                        تصفية المنح
                    </h2>
                    @if ($activeFilters->isNotEmpty())
                        <a class="filter-clear" href="{{ route('scholarships.index') }}">إعادة ضبط</a>
                    @endif
                </div>

                <form method="get" action="{{ route('scholarships.index') }}">
                    <div class="field">
                        <label for="q">كلمة البحث</label>
                        <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="اسم المنحة أو الدولة أو الجهة">
                    </div>

                    <div class="field">
                        <label for="country">الدولة</label>
                        <select id="country" name="country">
                            <option value="">كل الدول</option>
                            @foreach ($countries as $country)
                                <option value="{{ $country }}" @selected(request('country') === $country)>{{ $country }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="degree_level">المرحلة الدراسية</label>
                        <select id="degree_level" name="degree_level">
                            <option value="">كل المراحل</option>
                            @foreach ($degreeLevels as $value => $label)
                                <option value="{{ $value }}" @selected(request('degree_level') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="funding_type">نوع التمويل</label>
                        <select id="funding_type" name="funding_type">
                            <option value="">كل أنواع التمويل</option>
                            @foreach ($fundingTypes as $value => $label)
                                <option value="{{ $value }}" @selected(request('funding_type') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <label class="check-card">
                        <input type="checkbox" name="open_only" value="1" @checked(request()->boolean('open_only'))>
                        <span>عرض المنح المفتوحة فقط</span>
                    </label>

                    <div class="filter-actions">
                        <button class="btn btn-primary btn-block" type="submit">تطبيق التصفية</button>
                        @if ($activeFilters->isNotEmpty())
                            <a class="btn btn-ghost btn-block btn-small" href="{{ route('scholarships.index') }}">عرض كل المنح</a>
                        @endif
                    </div>
                </form>
            </aside>

            <div>
                <div class="grid">
                    @forelse ($scholarships as $scholarship)
                        @include('scholarships._card', ['scholarship' => $scholarship])
                    @empty
                        <div class="empty">
                            <div class="empty-icon">
                                <svg class="icon icon-lg" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                            </div>
                            <h3>لا توجد منح مطابقة لبحثك</h3>
                            <p>جرّب تعديل كلمات البحث أو إزالة بعض خيارات التصفية لعرض نتائج أكثر.</p>
                            <a class="btn btn-primary btn-small" href="{{ route('scholarships.index') }}">إعادة ضبط التصفية</a>
                        </div>
                    @endforelse
                </div>
                {{ $scholarships->links() }}
            </div>
        </div>
    </section>
@endsection
