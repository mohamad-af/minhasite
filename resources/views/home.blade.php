@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-copy">
                <span class="eyebrow">
                    <span class="eyebrow-dot" aria-hidden="true"></span>
                    منصة المنح الدراسية العربية
                </span>
                <h1>اعثر على <span>منحتك القادمة</span> واطّلع على شروطها وقدّم مباشرة</h1>
                <p>نجمع لك أبرز المنح الدراسية حول العالم في مكان واحد، مع ملخص واضح، شروط القبول، المواعيد النهائية، ورابط التسجيل الرسمي لكل منحة.</p>

                <form class="search-bar" action="{{ route('scholarships.index') }}" method="get" role="search">
                    <div class="search-field">
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                        <input type="search" name="q" placeholder="ابحث باسم المنحة أو الدولة أو الجهة المانحة..." aria-label="البحث عن منحة">
                    </div>
                    <button class="btn btn-primary" type="submit">
                        بحث الآن
                        <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
                    </button>
                </form>

                <div class="quick-tags">
                    <span>عمليات شائعة:</span>
                    <a class="quick-tag" href="{{ route('scholarships.index', ['funding_type' => 'full']) }}">ممولة بالكامل</a>
                    <a class="quick-tag" href="{{ route('scholarships.index', ['degree_level' => 'master']) }}">ماجستير</a>
                    <a class="quick-tag" href="{{ route('scholarships.index', ['degree_level' => 'bachelor']) }}">بكالوريوس</a>
                    <a class="quick-tag" href="{{ route('scholarships.index', ['open_only' => 1]) }}">مفتوحة الآن</a>
                    <a class="quick-tag" href="{{ route('jobs.index') }}">وظائف لينكدإن</a>
                </div>
            </div>

            <aside class="hero-showcase" aria-label="عن منصة منحة">
                <span class="hero-badge">
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2z"/></svg>
                    روابط رسمية موثوقة
                </span>

                <div class="hero-showcase-body">
                    <h2>خطوتك الأولى للدراسة في الخارج</h2>
                    <p>راجع المتطلبات الأساسية والتغطية المالية وتواريخ الإغلاق ثم انتقل مباشرة لبوابة الجهة المانحة بدون وسطاء.</p>
                    <div class="hero-trust">
                        <span>
                            <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                            شروط واضحة ومرتبة
                        </span>
                        <span>
                            <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                            تحديث مستمر للمواعيد
                        </span>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <section class="container stats-wrap" aria-label="إحصائيات المنصة">
        <div class="stats">
            <div class="stat">
                <div class="stat-icon">
                    <svg class="icon icon-lg" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                </div>
                <div>
                    <strong>{{ $stats['total'] }}</strong>
                    <span>منحة منشورة</span>
                </div>
            </div>

            <div class="stat">
                <div class="stat-icon gold">
                    <svg class="icon icon-lg" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                </div>
                <div>
                    <strong>{{ $stats['open'] }}</strong>
                    <span>متاحة للتقديم</span>
                </div>
            </div>

            <div class="stat">
                <div class="stat-icon">
                    <svg class="icon icon-lg" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a14 14 0 0 1 0 18"/><path d="M12 3a14 14 0 0 0 0 18"/></svg>
                </div>
                <div>
                    <strong>{{ $stats['countries'] }}</strong>
                    <span>دولة ووجهة دراسية</span>
                </div>
            </div>

            <div class="stat">
                <div class="stat-icon gold">
                    <svg class="icon icon-lg" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2z"/></svg>
                </div>
                <div>
                    <strong>{{ $stats['full'] }}</strong>
                    <span>ممولة بالكامل</span>
                </div>
            </div>
        </div>
    </section>

    @if ($countries->isNotEmpty())
        <section class="container section">
            <div class="section-head">
                <div>
                    <span class="section-kicker">وجهات دراسية</span>
                    <h2>تصفح حسب الدولة</h2>
                    <p>اختر وجهتك الدراسية المفضلة للوصول السريع إلى المنح المتاحة فيها.</p>
                </div>
                <a class="btn btn-ghost btn-small" href="{{ route('scholarships.index') }}">
                    كل الدول
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
                </a>
            </div>
            <div class="country-row">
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
                    <span class="section-kicker">خطوات بسيطة</span>
                    <h2>كيف تستخدم منحة؟</h2>
                    <p>ثلاث خطوات واضحة من البحث حتى إرسال طلبك الرسمي.</p>
                </div>
            </div>
            <div class="steps">
                <article class="step">
                    <div class="step-top">
                        <span class="step-icon">
                            <svg class="icon icon-lg" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                        </span>
                        <span class="step-num">01</span>
                    </div>
                    <h3>ابحث وصفِّ النتائج</h3>
                    <p>استخدم البحث السريع أو التصفية حسب الدولة والمرحلة الدراسية ونوع التمويل للوصول للمنحة الأنسب.</p>
                </article>
                <article class="step">
                    <div class="step-top">
                        <span class="step-icon">
                            <svg class="icon icon-lg" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                        </span>
                        <span class="step-num">02</span>
                    </div>
                    <h3>راجع الشروط والموعد</h3>
                    <p>تأكد من استيفاء المتطلبات الأساسية واطلع على التغطية المالية وآخر موعد متاح للتقديم.</p>
                </article>
                <article class="step">
                    <div class="step-top">
                        <span class="step-icon">
                            <svg class="icon icon-lg" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14 21 3"/></svg>
                        </span>
                        <span class="step-num">03</span>
                    </div>
                    <h3>قدّم عبر الرابط الرسمي</h3>
                    <p>انتقل مباشرة إلى موقع الجهة المانحة وأرسل أوراقك بأمان دون أي رسوم أو وسطاء.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="container section">
        <div class="section-head">
            <div>
                <span class="section-kicker">اختيارات المنصة</span>
                <h2>منح مميزة</h2>
                <p>أبرز الفرص المتاحة والموصى بها للتقديم حالياً.</p>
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
                    <h2>فرص أخرى متاحة</h2>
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
        <section class="container section">
            <div class="section-head">
                <div>
                    <span class="section-kicker">فرص عمل</span>
                    <h2>وظائف لينكدإن</h2>
                    <p>وظائف مختارة مع المتطلبات ورابط التقديم المباشر على لينكدإن.</p>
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
        </section>
    @endif

    <section class="container section">
        <div class="cta-banner">
            <div>
                <h2>لم تجد المنحة المناسبة لك بعد؟</h2>
                <p>استخدم صفحة البحث المتقدم لتصفية جميع المنح حسب الدولة والمرحلة الدراسية ونوع التمويل والموعد النهائي.</p>
            </div>
            <div class="cta-actions">
                <a class="btn btn-gold" href="{{ route('scholarships.index') }}">
                    تصفح جميع المنح
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
                </a>
                <a class="btn btn-outline-light" href="{{ route('scholarships.index', ['funding_type' => 'full']) }}">المنح الممولة بالكامل</a>
            </div>
        </div>
    </section>
@endsection
