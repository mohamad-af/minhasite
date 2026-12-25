@extends('layouts.app')

@section('title', 'تواصل معنا | '.$siteName)
@section('meta_description', 'تواصل مع فريق '.$siteName.' عبر واتساب، وانضم إلى مجموعاتنا على تيليجرام وواتساب.')
@section('canonical', route('contact'))

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav class="breadcrumb" aria-label="مسار التنقل">
                <a href="{{ route('home') }}">الرئيسية</a>
                <span class="sep">/</span>
                <span class="current">تواصل معنا</span>
            </nav>
            <h1>تواصل معنا</h1>
            <p>راسل فريق {{ $siteName }} على واتساب، أو انضم إلى مجموعاتنا لمتابعة المنح والوظائف أولاً بأول.</p>
        </div>
    </section>

    <section class="container page">
        @if ($whatsappUrl || $telegramGroups !== [] || $whatsappGroups !== [])
            <div class="contact-grid">
                <article class="contact-card {{ $whatsappUrl ? 'contact-card-whatsapp' : '' }}">
                    <div class="contact-card-head">
                        <span class="contact-card-icon" aria-hidden="true">
                            <svg class="icon" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        </span>
                        <span class="contact-count-pill">تواصل مباشر</span>
                    </div>
                    <h2>واتساب</h2>
                    @if ($whatsappUrl)
                        <p>للاستفسار عن المنح والباقات وتجهيز ملف التقديم، راسل فريقنا مباشرة على واتساب.</p>
                        <div class="contact-card-cta">
                            <a class="btn btn-accent btn-block" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">
                                مراسلة واتساب الآن
                                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14 21 3"/></svg>
                            </a>
                        </div>
                    @else
                        <div class="contact-empty-inline">رابط واتساب سيظهر هنا بعد إضافته من لوحة التحكم.</div>
                    @endif
                </article>

                <article class="contact-card">
                    <div class="contact-card-head">
                        <span class="contact-card-icon" aria-hidden="true">
                            <svg class="icon" viewBox="0 0 24 24"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                        </span>
                        <span class="contact-count-pill">{{ count($telegramGroups) }} مجموعة</span>
                    </div>
                    <h2>مجموعات تيليجرام</h2>
                    <p>انضم لمتابعة أحدث إعلانات المنح الدراسية وفرص العمل فور نشرها.</p>
                    @if ($telegramGroups !== [])
                        <ul class="contact-group-list">
                            @foreach ($telegramGroups as $group)
                                <li>
                                    <a href="{{ $group->url }}" target="_blank" rel="noopener noreferrer">
                                        <span class="contact-group-meta">
                                            <strong>{{ $group->title }}</strong>
                                            <span>انضم إلى المجموعة</span>
                                        </span>
                                        <span class="contact-group-arrow" aria-hidden="true">
                                            <svg class="icon icon-sm" viewBox="0 0 24 24"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="contact-empty-inline">ستظهر مجموعات تيليجرام هنا بعد إضافتها من لوحة التحكم.</div>
                    @endif
                </article>

                <article class="contact-card">
                    <div class="contact-card-head">
                        <span class="contact-card-icon is-whatsapp" aria-hidden="true">
                            <svg class="icon" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        </span>
                        <span class="contact-count-pill">{{ count($whatsappGroups) }} مجموعة</span>
                    </div>
                    <h2>مجموعات واتساب</h2>
                    <p>تابع التحديثات اليومية للمنح المفتوحة وروابط التقديم عبر مجموعاتنا.</p>
                    @if ($whatsappGroups !== [])
                        <ul class="contact-group-list">
                            @foreach ($whatsappGroups as $group)
                                <li>
                                    <a href="{{ $group->url }}" target="_blank" rel="noopener noreferrer">
                                        <span class="contact-group-meta">
                                            <strong>{{ $group->title }}</strong>
                                            <span>انضم إلى المجموعة</span>
                                        </span>
                                        <span class="contact-group-arrow" aria-hidden="true">
                                            <svg class="icon icon-sm" viewBox="0 0 24 24"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="contact-empty-inline">ستظهر مجموعات واتساب هنا بعد إضافتها من لوحة التحكم.</div>
                    @endif
                </article>
            </div>

            <div class="contact-help-strip">
                <div>
                    <h2>تبحث عن منحة أو باقة تجهيز؟</h2>
                    <p>تصفّح المنح المفتوحة الآن أو تعرّف على تفاصيل الباقات وآلية العمل في صفحة من نحن.</p>
                </div>
                <div class="contact-help-actions">
                    <a class="btn btn-primary btn-small" href="{{ route('scholarships.index', ['open_only' => 1]) }}">المنح المفتوحة</a>
                    <a class="btn btn-ghost btn-small" href="{{ route('about') }}">من نحن</a>
                </div>
            </div>
        @else
            <div class="empty">
                <div class="empty-icon" aria-hidden="true">
                    <svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                </div>
                <h1>روابط التواصل قيد التجهيز</h1>
                <p>سنضيف رقم واتساب ومجموعات تيليجرام وواتساب قريباً. يمكنك في هذه الأثناء تصفح المنح المفتوحة أو التعرف علينا.</p>
                <div class="empty-actions">
                    <a class="btn btn-primary btn-small" href="{{ route('scholarships.index', ['open_only' => 1]) }}">تصفح المنح</a>
                    <a class="btn btn-ghost btn-small" href="{{ route('about') }}">من نحن</a>
                </div>
            </div>
        @endif
    </section>
@endsection
