@extends('layouts.app')

@section('title', $scholarship->title.' | '.$siteName)
@section('meta_description', $scholarship->seoDescription())
@section('canonical', route('scholarships.show', $scholarship))
@section('og_image', $scholarship->coverUrl(1200))
@section('og_type', 'article')

@php
    $scholarshipSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'EducationalOccupationalProgram',
                'name' => $scholarship->title,
                'description' => $scholarship->seoDescription(),
                'url' => route('scholarships.show', $scholarship),
                'provider' => [
                    '@type' => 'Organization',
                    'name' => $scholarship->organization,
                ],
                'occupationalCategory' => $scholarship->degreeLabel(),
                'offers' => [
                    '@type' => 'Offer',
                    'category' => $scholarship->fundingLabel(),
                    'url' => $scholarship->registration_url,
                    'availability' => $scholarship->isOpen() ? 'https://schema.org/InStock' : 'https://schema.org/SoldOut',
                ],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'الرئيسية', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'كل المنح', 'item' => route('scholarships.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $scholarship->title, 'item' => route('scholarships.show', $scholarship)],
                ],
            ],
        ],
    ];
@endphp

@push('schema')
<script type="application/ld+json">
{!! json_encode($scholarshipSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush

@section('content')
    <section class="container page page-detail">
        <nav class="breadcrumb" aria-label="مسار التنقل">
            <a href="{{ route('home') }}">الرئيسية</a>
            <span class="sep">/</span>
            <a href="{{ route('scholarships.index') }}">كل المنح</a>
            <span class="sep">/</span>
            <span class="current">{{ \Illuminate\Support\Str::limit($scholarship->title, 48) }}</span>
        </nav>

        <div class="detail-hero">
            <div class="detail-cover-wrap">
                @include('partials.cover-image', [
                    'model' => $scholarship,
                    'class' => 'detail-cover',
                    'alt' => $scholarship->title,
                    'sizes' => '(max-width: 900px) 100vw, 560px',
                    'width' => 1200,
                    'height' => 750,
                    'loading' => 'eager',
                    'priority' => true,
                ])
                <div class="detail-cover-badges">
                    <span class="pill {{ $scholarship->isOpen() ? 'pill-open-solid' : 'pill-closed-solid' }}">
                        {{ $scholarship->isOpen() ? 'التقديم مفتوح' : 'التقديم مغلق' }}
                    </span>
                    @if ($scholarship->is_featured)
                        <span class="pill pill-coral">منحة مميزة</span>
                    @endif
                </div>
            </div>

            <div class="detail-card detail-header-card">
                <div class="card-meta-row">
                    <a class="pill pill-neutral" href="{{ route('scholarships.index', ['country' => $scholarship->country]) }}">{{ $scholarship->country }}</a>
                    <a class="pill pill-neutral" href="{{ route('scholarships.index', ['degree_level' => $scholarship->degree_level]) }}">{{ $scholarship->degreeLabel() }}</a>
                    <span class="pill pill-indigo">{{ $scholarship->fundingLabel() }}</span>
                </div>

                <h1>{{ $scholarship->title }}</h1>

                @if ($scholarship->excerpt)
                    <p class="detail-excerpt">{{ $scholarship->excerpt }}</p>
                @endif

                <div class="facts">
                    <div class="fact">
                        <span class="fact-icon">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 21v-4h6v4"/></svg>
                        </span>
                        <div>
                            <span>الجهة المانحة</span>
                            <strong>{{ $scholarship->organization }}</strong>
                        </div>
                    </div>

                    <div class="fact">
                        <span class="fact-icon">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a14 14 0 0 1 0 18"/><path d="M12 3a14 14 0 0 0 0 18"/></svg>
                        </span>
                        <div>
                            <span>لغة الدراسة</span>
                            <strong>{{ $scholarship->language ?: 'غير محدد' }}</strong>
                        </div>
                    </div>

                    <div class="fact">
                        <span class="fact-icon">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/></svg>
                        </span>
                        <div>
                            <span>آخر موعد للتقديم</span>
                            <strong>{{ $scholarship->deadline?->translatedFormat('d F Y') ?: 'مفتوح باستمرار' }}</strong>
                            @if ($scholarship->deadline)
                                <small class="detail-deadline-note">{{ $scholarship->deadlineStatusLabel() }}</small>
                            @endif
                        </div>
                    </div>

                    <div class="fact">
                        <span class="fact-icon">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                        </span>
                        <div>
                            <span>المرحلة والتمويل</span>
                            <strong>{{ $scholarship->degreeLabel() }} · {{ $scholarship->fundingLabel() }}</strong>
                        </div>
                    </div>
                </div>

                <a class="btn btn-primary btn-block" href="{{ route('scholarships.apply', $scholarship) }}">
                    <span>{{ $scholarship->isOpen() ? 'قدّم عبر '.$siteName : 'اطلب تجهيز الملف عبر '.$siteName }}</span>
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
                </a>
            </div>
        </div>

        <div class="content-grid">
            <div class="stack">
                <article class="detail-card prose">
                    <h2 class="section-card-title">
                        <span class="title-icon">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
                        </span>
                        عن المنحة
                    </h2>
                    <p>{!! nl2br(e($scholarship->description)) !!}</p>
                </article>

                <article class="detail-card">
                    <h2 class="section-card-title">
                        <span class="title-icon coral">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                        </span>
                        شروط التقديم
                    </h2>
                    <ul class="feature-list">
                        @foreach ($scholarship->conditionsList() as $index => $condition)
                            <li>
                                <span class="list-marker">{{ $index + 1 }}</span>
                                <span>{{ $condition }}</span>
                            </li>
                        @endforeach
                    </ul>
                </article>

                @if (count($scholarship->benefitsList()))
                    <article class="detail-card">
                        <h2 class="section-card-title">
                            <span class="title-icon ok">
                                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                            </span>
                            المزايا والتغطية المالية
                        </h2>
                        <ul class="feature-list">
                            @foreach ($scholarship->benefitsList() as $benefit)
                                <li>
                                    <span class="list-marker check" aria-hidden="true">
                                        <svg class="icon icon-sm" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                                    </span>
                                    <span>{{ $benefit }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endif
            </div>

            <aside class="detail-card apply-box">
                <h2>التقديم عبر {{ $siteName }}</h2>
                <p>اختر إحدى الباقات الثلاث، ثم راسلنا على واتساب أو أرسل اسمك وبريدك ورقم هاتفك لنتابع طلبك.</p>

                <div class="apply-summary">
                    <div class="apply-summary-row">
                        <span>الحالة</span>
                        <strong class="pill {{ $scholarship->isOpen() ? 'pill-open' : 'pill-closed' }}">
                            {{ $scholarship->isOpen() ? 'مفتوحة الآن' : 'مغلقة' }}
                        </strong>
                    </div>
                    <div class="apply-summary-row">
                        <span>الدولة</span>
                        <strong>{{ $scholarship->country }}</strong>
                    </div>
                    <div class="apply-summary-row">
                        <span>التمويل</span>
                        <strong>{{ $scholarship->fundingLabel() }}</strong>
                    </div>
                    <div class="apply-summary-row">
                        <span>آخر موعد</span>
                        <strong>{{ $scholarship->deadline?->format('Y-m-d') ?: 'مفتوح' }}</strong>
                    </div>
                </div>

                <div class="apply-actions">
                    <a class="btn btn-primary btn-block" href="{{ route('scholarships.apply', $scholarship) }}">
                        {{ $scholarship->isOpen() ? 'اختر الباقة وقدّم الآن' : 'اطلب تجهيز الملف' }}
                    </a>
                    <a class="btn btn-subtle btn-block" href="{{ $scholarship->registration_url }}" target="_blank" rel="noopener noreferrer">
                        المصدر الرسمي للمنحة
                    </a>
                    <button class="btn btn-subtle btn-block" type="button" data-copy-link="{{ url()->current() }}">
                        <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                        نسخ رابط المنحة
                    </button>
                    <a class="btn btn-ghost btn-block btn-small" href="{{ route('scholarships.index') }}">العودة إلى كل المنح</a>
                </div>
            </aside>
        </div>

        @if ($related->isNotEmpty())
            <section class="section related-section">
                <div class="section-head">
                    <div>
                        <span class="section-kicker">قد تهمك أيضاً</span>
                        <h2>منح مشابهة</h2>
                    </div>
                    <a class="btn btn-ghost btn-small" href="{{ route('scholarships.index') }}">
                        عرض الكل
                        <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
                    </a>
                </div>
                <div class="grid">
                    @foreach ($related as $item)
                        @include('scholarships._card', ['scholarship' => $item])
                    @endforeach
                </div>
            </section>
        @endif
    </section>

    <div class="mobile-apply">
        <div class="mobile-apply-meta">
            <span>{{ $scholarship->isOpen() ? $scholarship->deadlineStatusLabel() : 'انتهى التقديم' }}</span>
            <strong>{{ $scholarship->fundingLabel() }} · {{ $scholarship->country }}</strong>
        </div>
        <a class="btn btn-primary btn-small" href="{{ route('scholarships.apply', $scholarship) }}">
            {{ $scholarship->isOpen() ? 'قدّم عبرنا' : 'جهّز ملفك' }}
        </a>
    </div>
@endsection
