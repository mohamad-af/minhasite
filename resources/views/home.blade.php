@extends('layouts.app')

@section('title', $siteName.' | منح دراسية ووظائف لينكدإن')
@section('meta_description', 'اعثر على المنح الدراسية ووظائف لينكدإن في مكان واحد، وقدّم على المنح عبر باقات تجهيز الملف من فريق '.$siteName.'.')
@section('canonical', route('home'))
@include('partials.website-schema')

@section('content')
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-copy">
                <span class="hero-eyebrow">
                    <span class="eyebrow-pulse" aria-hidden="true"></span>
                    منح دراسية ووظائف محدثة باستمرار
                </span>
                <h1>بوابتك الأذكى إلى <span class="text-accent">المنح الدراسية</span> ووظائف المستقبل</h1>
                <p class="hero-lead">استكشف أفضل المنح الدراسية حول العالم وفرص العمل المختارة على لينكدإن، ثم قدّم عبر {{ $siteName }} مع باقات تجهيز الملف والشهادات.</p>

                <div class="search-shell">
                    <div class="search-tabs" role="tablist" aria-label="اختر نوع البحث">
                        <button
                            class="search-tab active"
                            type="button"
                            role="tab"
                            aria-selected="true"
                            data-search-mode
                            data-action="{{ route('scholarships.index') }}"
                            data-placeholder="ابحث باسم المنحة أو الدولة أو الجهة المانحة..."
                            data-btn="ابحث عن منحة"
                        >
                            <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                            المنح الدراسية
                        </button>
                        <button
                            class="search-tab"
                            type="button"
                            role="tab"
                            aria-selected="false"
                            data-search-mode
                            data-action="{{ route('jobs.index') }}"
                            data-placeholder="ابحث بالمسمى الوظيفي أو الشركة أو الموقع..."
                            data-btn="ابحث عن وظيفة"
                        >
                            <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                            وظائف لينكدإن
                        </button>
                    </div>

                    <form class="search-bar" action="{{ route('scholarships.index') }}" method="get" role="search" data-hero-search-form>
                        <div class="search-field">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                            <input type="search" name="q" placeholder="ابحث باسم المنحة أو الدولة أو الجهة المانحة..." aria-label="كلمة البحث" data-hero-search-input>
                        </div>
                        <button class="btn btn-primary" type="submit" data-hero-search-btn>
                            <span>ابحث عن منحة</span>
                            <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
                        </button>
                    </form>
                </div>

                <div class="quick-tags">
                    <span class="quick-tags-label">اختصارات سريعة:</span>
                    <a class="quick-tag" href="{{ route('scholarships.index', ['funding_type' => 'full']) }}">ممولة بالكامل</a>
                    <a class="quick-tag" href="{{ route('scholarships.index', ['degree_level' => 'master']) }}">ماجستير</a>
                    <a class="quick-tag" href="{{ route('scholarships.index', ['degree_level' => 'bachelor']) }}">بكالوريوس</a>
                    <a class="quick-tag" href="{{ route('scholarships.index', ['open_only' => 1]) }}">مفتوحة الآن</a>
                    <a class="quick-tag" href="{{ route('jobs.index', ['workplace_type' => 'remote']) }}">عمل عن بُعد</a>
                </div>
            </div>

            <aside class="hero-bento" aria-label="ملخص الفرص المتاحة">
                <a class="bento-tile bento-primary" href="{{ route('scholarships.index', ['open_only' => 1]) }}">
                    <div class="bento-primary-top">
                        <span class="bento-pill">
                            <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                            متاحة للتقديم الآن
                        </span>
                        <span class="bento-big-num">{{ $stats['open'] }}</span>
                    </div>
                    <div>
                        <h2>منحة مفتوحة في {{ $stats['countries'] }} دولة</h2>
                        <p>من أصل {{ $stats['total'] }} منحة منشورة بتفاصيل كاملة وروابط تسجيل رسمية.</p>
                    </div>
                    <div class="bento-primary-footer">
                        <span>
                            <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                            شروط واضحة
                        </span>
                        <span>
                            <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                            تقديم عبر فريق {{ $siteName }}
                        </span>
                    </div>
                </a>

                <a class="bento-tile" href="{{ route('scholarships.index', ['funding_type' => 'full']) }}">
                    <span class="bento-icon">
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2z"/></svg>
                    </span>
                    <div>
                        <strong class="bento-num">{{ $stats['full'] }}</strong>
                        <span class="bento-label">ممولة بالكامل</span>
                    </div>
                </a>

                <a class="bento-tile" href="{{ route('scholarships.index') }}">
                    <span class="bento-icon">
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a14 14 0 0 1 0 18"/><path d="M12 3a14 14 0 0 0 0 18"/></svg>
                    </span>
                    <div>
                        <strong class="bento-num">{{ $stats['countries'] }}</strong>
                        <span class="bento-label">دولة ووجهة دراسية</span>
                    </div>
                </a>

                <a class="bento-tile bento-stat-link linkedin" href="{{ route('jobs.index') }}">
                    <span class="bento-icon linkedin">
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                    </span>
                    <div>
                        <strong class="bento-num">{{ $stats['jobs'] ?? 0 }}</strong>
                        <span class="bento-label">وظيفة متاحة عبر لينكدإن</span>
                    </div>
                    <span class="bento-arrow" aria-hidden="true">
                        <svg class="icon icon-sm" viewBox="0 0 24 24"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
                    </span>
                </a>
            </aside>
        </div>
    </section>

    @if ($countries->isNotEmpty())
        <section class="container section">
            <div class="section-head">
                <div>
                    <span class="section-kicker">وجهات دراسية</span>
                    <h2>تصفح المنح حسب الدولة</h2>
                    <p>اختر وجهتك المفضلة للوصول السريع إلى جميع المنح المتاحة فيها.</p>
                </div>
                <a class="btn btn-ghost btn-small" href="{{ route('scholarships.index') }}">
                    كل الدول
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
                </a>
            </div>
            <div class="country-grid">
                @foreach ($countries as $row)
                    <a class="country-chip" href="{{ route('scholarships.index', ['country' => $row->country]) }}">
                        <span class="country-chip-main">
                            <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span>{{ $row->country }}</span>
                        </span>
                        <span class="country-count">{{ $row->total }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="section section-band">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="section-kicker">طريقة الاستخدام</span>
                    <h2>ثلاث خطوات نحو فرصتك القادمة</h2>
                    <p>كل ما تحتاجه مرتب بوضوح من لحظة البحث حتى اختيار الباقة والتواصل معنا.</p>
                </div>
            </div>
            <div class="steps-grid">
                <article class="step-card">
                    <div class="step-top">
                        <span class="step-icon">
                            <svg class="icon icon-lg" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                        </span>
                        <span class="step-num">01</span>
                    </div>
                    <h3>ابحث وصفِّ بذكاء</h3>
                    <p>صفِّ النتائج حسب الدولة والمرحلة والتمويل للمنح، أو نظام العمل والخبرة للوظائف.</p>
                </article>
                <article class="step-card">
                    <div class="step-top">
                        <span class="step-icon">
                            <svg class="icon icon-lg" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                        </span>
                        <span class="step-num">02</span>
                    </div>
                    <h3>راجع الشروط والمواعيد</h3>
                    <p>اطلع على المتطلبات المرقّمة والمزايا المالية وتاريخ الإغلاق قبل التقديم.</p>
                </article>
                <article class="step-card">
                    <div class="step-top">
                        <span class="step-icon">
                            <svg class="icon icon-lg" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14 21 3"/></svg>
                        </span>
                        <span class="step-num">03</span>
                    </div>
                    <h3>قدّم عبر فريقنا</h3>
                    <p>للمنح اختر باقة التجهيز وراسلنا، وللوظائف انتقل إلى صفحة لينكدإن بأمان.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="container section" id="packages">
        <div class="section-head">
            <div>
                <span class="section-kicker">باقات التقديم</span>
                <h2>ثلاث باقات لتجهيز ملف المنحة</h2>
                <p>التقديم على المنح يتم عبر فريق {{ $siteName }}. اختر الباقة ثم تواصل معنا عبر واتساب أو نموذج البيانات.</p>
            </div>
            <a class="btn btn-ghost btn-small" href="{{ route('scholarships.index', ['open_only' => 1]) }}">
                اختر منحة وابدأ
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
            </a>
        </div>
        @include('partials.package-cards')
    </section>

    <section class="container section">
        <div class="section-head">
            <div>
                <span class="section-kicker">اختيارات المنصة</span>
                <h2>منح دراسية مميزة</h2>
                <p>أبرز الفرص المتاحة والموصى بالتقديم عليها حالياً.</p>
            </div>
            <a class="btn btn-ghost btn-small" href="{{ route('scholarships.index') }}">
                عرض كل المنح
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
            </a>
        </div>
        <div class="grid">
            @forelse ($featured as $scholarship)
                @include('scholarships._card', ['scholarship' => $scholarship])
            @empty
                <div class="empty">
                    <div class="empty-icon">
                        <svg class="icon icon-lg" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2z"/></svg>
                    </div>
                    <h3>لا توجد منح مميزة حالياً</h3>
                    <p>يمكنك تصفح كل المنح المفتوحة لاستكشاف أحدث الفرص المتاحة.</p>
                    <a class="btn btn-primary btn-small" href="{{ route('scholarships.index') }}">تصفح كل المنح</a>
                </div>
            @endforelse
        </div>
    </section>

    @if ($latest->isNotEmpty())
        <section class="container section section-tight-top">
            <div class="section-head">
                <div>
                    <span class="section-kicker">مضافة مؤخراً</span>
                    <h2>فرص دراسية أخرى</h2>
                    <p>استكشف المزيد من المنح الدراسية المفتوحة في مختلف الدول.</p>
                </div>
            </div>
            <div class="grid">
                @foreach ($latest as $scholarship)
                    @include('scholarships._card', ['scholarship' => $scholarship])
                @endforeach
            </div>
        </section>
    @endif

    @if ($featuredJobs->isNotEmpty())
        <section class="section section-band">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="section-kicker linkedin">فرص عمل</span>
                        <h2>وظائف لينكدإن مختارة</h2>
                        <p>أحدث الوظائف المنشورة مع المتطلبات ورابط التقديم المباشر.</p>
                    </div>
                    <a class="btn btn-ghost btn-small" href="{{ route('jobs.index') }}">
                        عرض كل الوظائف
                        <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
                    </a>
                </div>
                <div class="grid">
                    @foreach ($featuredJobs as $job)
                        @include('jobs._card', ['job' => $job])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="container section">
        <div class="cta-banner">
            <div>
                <h2>جاهز للتقديم على منحتك؟</h2>
                <p>اختر المنحة المناسبة، ثم حدّد الباقة وسيتولى فريق {{ $siteName }} تجهيز الملف ومتابعة طلبك.</p>
            </div>
            <div class="cta-actions">
                <a class="btn btn-accent" href="{{ route('scholarships.index') }}">
                    تصفح جميع المنح
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
                </a>
                <a class="btn btn-outline-light" href="{{ route('jobs.index') }}">استكشف وظائف لينكدإن</a>
            </div>
        </div>
    </section>
@endsection
