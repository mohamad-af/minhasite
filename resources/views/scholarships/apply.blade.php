@extends('layouts.app')

@section('title', 'التقديم على '.$scholarship->title.' | '.$siteName)
@section('meta_description', 'اختر باقة تجهيز الملف وقدّم على '.$scholarship->title.' عبر فريق '.$siteName.'.')
@section('canonical', route('scholarships.apply', $scholarship))
@section('robots', 'noindex,follow')

@section('content')
    <section class="container page page-apply">
        <nav class="breadcrumb" aria-label="مسار التنقل">
            <a href="{{ route('home') }}">الرئيسية</a>
            <span class="sep">/</span>
            <a href="{{ route('scholarships.show', $scholarship) }}">{{ \Illuminate\Support\Str::limit($scholarship->title, 42) }}</a>
            <span class="sep">/</span>
            <span class="current">التقديم عبر {{ $siteName }}</span>
        </nav>

        <div class="apply-hero">
            <span class="section-kicker">تقديم المنح عبر فريقنا</span>
            <h1>اختر باقتك ثم تواصل معنا</h1>
            <p>نتولى تجهيز ملف التقديم على <strong>{{ $scholarship->title }}</strong>، ثم تتابع الطلب معنا عبر واتساب أو نموذج البيانات.</p>
        </div>

        @if ($errors->any())
            <div class="form-alert" role="alert">{{ $errors->first() }}</div>
        @endif

        <form class="apply-form" method="post" action="{{ route('scholarships.apply.store', $scholarship) }}" data-apply-form>
            @csrf
            <input type="hidden" name="contact_method" value="{{ old('contact_method', 'form') }}" data-contact-method>

            <div class="package-grid" role="radiogroup" aria-label="باقات التقديم">
                @foreach ($packages as $key => $package)
                    <label class="package-card {{ ! empty($package['featured']) ? 'is-featured' : '' }} {{ old('package', $selectedPackage) === $key ? 'is-selected' : '' }}">
                        <input
                            type="radio"
                            name="package"
                            value="{{ $key }}"
                            @checked(old('package', $selectedPackage) === $key)
                            required
                        >

                        <div class="package-head">
                            <span class="package-kicker">{{ $package['kicker'] ?: 'باقة التقديم' }}</span>
                            <div class="package-head-meta">
                                @if (! empty($package['featured']))
                                    <span class="package-badge">الأكثر اختياراً</span>
                                @endif
                                <span class="package-radio-indicator" aria-hidden="true"></span>
                            </div>
                        </div>

                        <strong class="package-name">{{ $package['name'] }}</strong>
                        <p class="package-summary">{{ $package['summary'] }}</p>

                        <div class="package-price-box">
                            <span class="package-price">{{ $package['price_display'] ?? 'يُحدد عند التواصل' }}</span>
                            <span class="package-certs">{{ $package['certificates'] }}</span>
                        </div>

                        <ul class="package-features">
                            @foreach ($package['features'] as $feature)
                                <li>
                                    <span class="package-check" aria-hidden="true">
                                        <svg class="icon icon-sm" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                                    </span>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </label>
                @endforeach
            </div>

            <div class="apply-contact-card">
                <h2>بيانات التواصل</h2>
                <p>أدخل اسمك وبريدك ورقم هاتفك، أو راسلنا مباشرة على واتساب بعد اختيار الباقة.</p>

                <div class="apply-fields">
                    <div class="field">
                        <label for="name">الاسم</label>
                        <input id="name" name="name" value="{{ old('name') }}" class="@error('name') is-invalid @enderror" autocomplete="name" maxlength="120" placeholder="الاسم الكامل">
                        @error('name') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label for="email">البريد الإلكتروني</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" class="@error('email') is-invalid @enderror" autocomplete="email" dir="ltr" maxlength="180" placeholder="name@example.com">
                        @error('email') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label for="phone">رقم الهاتف</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" class="@error('phone') is-invalid @enderror" autocomplete="tel" dir="ltr" maxlength="30" placeholder="+970...">
                        @error('phone') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="apply-submit-row">
                    <button class="btn btn-primary" type="submit" data-submit-form>
                        إرسال الطلب ومتابعته
                    </button>
                    @if ($whatsappReady)
                        <button class="btn btn-whatsapp" type="submit" data-submit-whatsapp>
                            مراسلة واتساب
                        </button>
                    @endif
                </div>
                @unless ($whatsappReady)
                    <p class="apply-note">زر واتساب يظهر بعد إضافة رقم المنصة. يمكنك إرسال النموذج الآن وسنصلك على اللوحة للمتابعة.</p>
                @endunless
            </div>
        </form>
    </section>
@endsection
