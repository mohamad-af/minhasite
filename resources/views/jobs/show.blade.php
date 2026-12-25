@extends('layouts.app')

@section('title', $job->title.' | وظائف لينكدإن | '.$siteName)
@section('meta_description', $job->seoDescription())
@section('canonical', route('jobs.show', $job))
@section('og_image', $job->coverUrl(1200))
@section('og_type', 'article')

@php
    $jobSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'JobPosting',
        'title' => $job->title,
        'description' => $job->description,
        'datePosted' => optional($job->created_at)->toDateString(),
        'employmentType' => $job->schemaEmploymentType(),
        'hiringOrganization' => [
            '@type' => 'Organization',
            'name' => $job->company,
        ],
        'jobLocation' => [
            '@type' => 'Place',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => $job->location,
            ],
        ],
        'directApply' => false,
        'url' => route('jobs.show', $job),
        'identifier' => [
            '@type' => 'PropertyValue',
            'name' => $siteName,
            'value' => $job->slug,
        ],
    ];

    if ($job->deadline) {
        $jobSchema['validThrough'] = $job->deadline->endOfDay()->toAtomString();
    }

    if ($job->workplace_type === 'remote') {
        $jobSchema['jobLocationType'] = 'TELECOMMUTE';
    }

    $jobBreadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'الرئيسية', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'وظائف لينكدإن', 'item' => route('jobs.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $job->title, 'item' => route('jobs.show', $job)],
        ],
    ];
@endphp

@push('schema')
<script type="application/ld+json">
{!! json_encode($jobSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
<script type="application/ld+json">
{!! json_encode($jobBreadcrumbSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush

@section('content')
    <section class="container page page-detail">
        <nav class="breadcrumb" aria-label="مسار التنقل">
            <a href="{{ route('home') }}">الرئيسية</a>
            <span class="sep">/</span>
            <a href="{{ route('jobs.index') }}">وظائف لينكدإن</a>
            <span class="sep">/</span>
            <span class="current">{{ \Illuminate\Support\Str::limit($job->title, 48) }}</span>
        </nav>

        <div class="detail-hero">
            <div class="detail-cover-wrap">
                @include('partials.cover-image', [
                    'model' => $job,
                    'class' => 'detail-cover',
                    'alt' => $job->title,
                    'sizes' => '(max-width: 900px) 100vw, 560px',
                    'width' => 1200,
                    'height' => 750,
                    'loading' => 'eager',
                    'priority' => true,
                ])
                <div class="detail-cover-badges">
                    <span class="pill {{ $job->isOpen() ? 'pill-open-solid' : 'pill-closed-solid' }}">
                        {{ $job->isOpen() ? 'التقديم متاح' : 'التقديم مغلق' }}
                    </span>
                    <span class="pill pill-linkedin">عبر لينكدإن</span>
                </div>
            </div>

            <div class="detail-card detail-header-card">
                <div class="card-meta-row">
                    <a class="pill pill-neutral" href="{{ route('jobs.index', ['location' => $job->location]) }}">{{ $job->location }}</a>
                    <span class="pill pill-neutral">{{ $job->workplaceLabel() }}</span>
                    <span class="pill pill-indigo">{{ $job->employmentLabel() }}</span>
                </div>

                <h1>{{ $job->title }}</h1>

                @if ($job->excerpt)
                    <p class="detail-excerpt">{{ $job->excerpt }}</p>
                @endif

                <div class="facts">
                    <div class="fact">
                        <span class="fact-icon">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 21v-4h6v4"/></svg>
                        </span>
                        <div>
                            <span>الشركة</span>
                            <strong>{{ $job->company }}</strong>
                        </div>
                    </div>
                    <div class="fact">
                        <span class="fact-icon">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                        </span>
                        <div>
                            <span>مستوى الخبرة</span>
                            <strong>{{ $job->experienceLabel() }}</strong>
                        </div>
                    </div>
                    <div class="fact">
                        <span class="fact-icon">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/></svg>
                        </span>
                        <div>
                            <span>آخر موعد</span>
                            <strong>{{ $job->deadline?->translatedFormat('d F Y') ?: 'مفتوح' }}</strong>
                        </div>
                    </div>
                    <div class="fact">
                        <span class="fact-icon">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                        </span>
                        <div>
                            <span>الراتب</span>
                            <strong>{{ $job->salary ?: 'غير محدد' }}</strong>
                        </div>
                    </div>
                </div>

                <a class="btn btn-linkedin btn-block" href="{{ $job->linkedin_url }}" target="_blank" rel="noopener noreferrer">
                    <span>التقديم عبر لينكدإن</span>
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14 21 3"/></svg>
                </a>
            </div>
        </div>

        <div class="content-grid">
            <div class="stack">
                <article class="detail-card prose">
                    <h2 class="section-card-title">
                        <span class="title-icon">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
                        </span>
                        عن الوظيفة
                    </h2>
                    <p>{!! nl2br(e($job->description)) !!}</p>
                </article>

                <article class="detail-card">
                    <h2 class="section-card-title">
                        <span class="title-icon coral">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                        </span>
                        المتطلبات
                    </h2>
                    <ul class="feature-list">
                        @foreach ($job->requirementsList() as $index => $requirement)
                            <li>
                                <span class="list-marker">{{ $index + 1 }}</span>
                                <span>{{ $requirement }}</span>
                            </li>
                        @endforeach
                    </ul>
                </article>
            </div>

            <aside class="detail-card apply-box">
                <h2>ملخص التقديم</h2>
                <p>قدّم مباشرة عبر رابط لينكدإن بعد مراجعة المتطلبات.</p>

                <div class="apply-summary">
                    <div class="apply-summary-row">
                        <span>الحالة</span>
                        <strong class="pill {{ $job->isOpen() ? 'pill-open' : 'pill-closed' }}">
                            {{ $job->isOpen() ? 'متاحة الآن' : 'مغلقة' }}
                        </strong>
                    </div>
                    <div class="apply-summary-row">
                        <span>الموقع</span>
                        <strong>{{ $job->location }}</strong>
                    </div>
                    <div class="apply-summary-row">
                        <span>نظام العمل</span>
                        <strong>{{ $job->workplaceLabel() }}</strong>
                    </div>
                    <div class="apply-summary-row">
                        <span>المصدر</span>
                        <strong>لينكدإن</strong>
                    </div>
                </div>

                <div class="apply-actions">
                    <a class="btn btn-linkedin btn-block" href="{{ $job->linkedin_url }}" target="_blank" rel="noopener noreferrer">
                        فتح الوظيفة على لينكدإن
                    </a>
                    <button class="btn btn-subtle btn-block" type="button" data-copy-link="{{ url()->current() }}">
                        <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                        نسخ رابط الوظيفة
                    </button>
                    <a class="btn btn-ghost btn-block btn-small" href="{{ route('jobs.index') }}">العودة إلى كل الوظائف</a>
                </div>
            </aside>
        </div>

        @if ($related->isNotEmpty())
            <section class="section related-section">
                <div class="section-head">
                    <div>
                        <span class="section-kicker">قد تهمك أيضاً</span>
                        <h2>وظائف مشابهة</h2>
                    </div>
                    <a class="btn btn-ghost btn-small" href="{{ route('jobs.index') }}">عرض الكل</a>
                </div>
                <div class="grid">
                    @foreach ($related as $item)
                        @include('jobs._card', ['job' => $item])
                    @endforeach
                </div>
            </section>
        @endif
    </section>

    <div class="mobile-apply">
        <div class="mobile-apply-meta">
            <span>{{ $job->employmentLabel() }} · {{ $job->location }}</span>
            <strong>{{ $job->company }}</strong>
        </div>
        <a class="btn btn-linkedin btn-small" href="{{ $job->linkedin_url }}" target="_blank" rel="noopener noreferrer">
            قدّم على لينكدإن
        </a>
    </div>
@endsection
