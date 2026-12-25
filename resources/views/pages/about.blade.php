@extends('layouts.app')

@section('title', 'من نحن | '.$siteName)
@section('meta_description', 'تعرّف على '.$siteName.'، المنصة العربية للمنح الدراسية ووظائف لينكدإن وباقات تجهيز ملف التقديم.')
@section('canonical', route('about'))

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav class="breadcrumb" aria-label="مسار التنقل">
                <a href="{{ route('home') }}">الرئيسية</a>
                <span class="sep">/</span>
                <span class="current">من نحن</span>
            </nav>
            <h1>من نحن</h1>
            <p>{{ $siteName }} منصة عربية تجمع المنح الدراسية ووظائف لينكدإن، وتتولى تجهيز ملف التقديم معك خطوة بخطوة.</p>
        </div>
    </section>

    <section class="container page">
        <div class="about-split">
            <div class="about-intro">
                <span class="section-kicker">{{ $siteNameAr }}</span>
                <h2>نرافقك من اختيار الفرصة حتى اكتمال الملف</h2>
                <p>نختار المنح والوظائف ونعرضها بوضوح، ثم نقدّم ثلاث باقات لتجهيز الملف والشهادات. بعد اختيار الباقة تتواصل معنا عبر واتساب أو ترسل بياناتك من النموذج، ويتابع فريقنا طلبك حتى يصبح جاهزاً للإرسال دون تعقيد.</p>
            </div>

            <aside class="about-highlights" aria-label="أبرز ما يميزنا">
                <div class="about-highlight-item">
                    <span class="about-highlight-icon" aria-hidden="true">
                        <svg class="icon icon-sm" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                    </span>
                    <div>
                        <strong>شروط ومواعيد واضحة</strong>
                        <span>عرض منظم للمتطلبات والتمويل وآخر موعد لكل منحة.</span>
                    </div>
                </div>
                <div class="about-highlight-item">
                    <span class="about-highlight-icon" aria-hidden="true">
                        <svg class="icon icon-sm" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10"/><path d="M7 12h10"/></svg>
                    </span>
                    <div>
                        <strong>ثلاث باقات مرنة</strong>
                        <span>اختر مستوى التجهيز والشهادات الذي يناسب احتياجك.</span>
                    </div>
                </div>
                <div class="about-highlight-item">
                    <span class="about-highlight-icon" aria-hidden="true">
                        <svg class="icon icon-sm" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                    </span>
                    <div>
                        <strong>متابعة مباشرة مع الفريق</strong>
                        <span>تواصل سريع عبر واتساب أو نموذج التقديم حتى إرسال طلبك.</span>
                    </div>
                </div>
            </aside>
        </div>

        <div class="about-section-head">
            <h2>ماذا نقدّم في {{ $siteName }}؟</h2>
            <p>خدمات متكاملة تساعدك على الوصول للفرصة المناسبة وتجهيز ملف قوي.</p>
        </div>

        <div class="about-grid">
            <article class="about-card">
                <span class="about-card-icon" aria-hidden="true">
                    <svg class="icon" viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                </span>
                <h3>منح دراسية واضحة</h3>
                <p>نجمع المنح حسب الدولة والمرحلة ونوع التمويل، مع تفاصيل الموعد والشروط حتى تختار الفرصة المناسبة بسرعة.</p>
            </article>

            <article class="about-card">
                <span class="about-card-icon" aria-hidden="true">
                    <svg class="icon" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                </span>
                <h3>وظائف لينكدإن</h3>
                <p>نعرض فرص عمل مختارة من لينكدإن إلى جانب المنح، حتى تتابع فرص الدراسة والعمل من مكان واحد.</p>
            </article>

            <article class="about-card">
                <span class="about-card-icon" aria-hidden="true">
                    <svg class="icon" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                </span>
                <h3>تقديم عبر فريقنا</h3>
                <p>التقديم على المنح يتم عبر {{ $siteName }}. تختار الباقة، ثم نجهّز الملف ونتابع معك حتى يكتمل الطلب.</p>
            </article>
        </div>

        <div class="about-steps-wrap">
            <div class="about-section-head">
                <h2>كيف تعمل المنصة؟</h2>
                <p>ثلاث خطوات بسيطة للانتقال من التصفح إلى التقديم.</p>
            </div>
            <div class="steps-grid">
                <article class="step-card">
                    <div class="step-top">
                        <span class="step-icon" aria-hidden="true">
                            <svg class="icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                        </span>
                        <span class="step-num">01</span>
                    </div>
                    <h3>اختر الفرصة</h3>
                    <p>تصفّح المنح الدراسية المفتوحة أو وظائف لينكدإن باستخدام أدوات التصفية.</p>
                </article>
                <article class="step-card">
                    <div class="step-top">
                        <span class="step-icon" aria-hidden="true">
                            <svg class="icon" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10"/><path d="M7 12h10"/></svg>
                        </span>
                        <span class="step-num">02</span>
                    </div>
                    <h3>حدّد باقتك</h3>
                    <p>اختر الباقة المناسبة لك من صفحة المنحة وأرسل بياناتك أو راسلنا مباشرة.</p>
                </article>
                <article class="step-card">
                    <div class="step-top">
                        <span class="step-icon" aria-hidden="true">
                            <svg class="icon" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        </span>
                        <span class="step-num">03</span>
                    </div>
                    <h3>نجهّز ملفك ونتابع</h3>
                    <p>يتواصل معك فريق {{ $siteName }} لتجهيز الملف ومتابعة الطلب حتى يكتمل.</p>
                </article>
            </div>
        </div>

        <div class="cta-banner">
            <div>
                <h2>جاهز للبدء؟</h2>
                <p>تصفّح المنح المفتوحة الآن أو تواصل معنا مباشرة عبر واتساب ومجموعاتنا.</p>
            </div>
            <div class="cta-actions">
                <a class="btn btn-accent" href="{{ route('scholarships.index', ['open_only' => 1]) }}">المنح المفتوحة</a>
                <a class="btn btn-outline-light" href="{{ route('contact') }}">تواصل معنا</a>
            </div>
        </div>
    </section>
@endsection
