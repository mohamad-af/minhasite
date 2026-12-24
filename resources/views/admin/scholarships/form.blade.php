@extends('layouts.admin')

@section('title', $scholarship->exists ? 'تعديل منحة' : 'إضافة منحة جديدة')

@section('content')
    <div class="topbar">
        <div>
            <h1>{{ $scholarship->exists ? 'تعديل منحة' : 'إضافة منحة جديدة' }}</h1>
            <p>{{ $scholarship->exists ? $scholarship->title : 'أدخل بيانات المنحة وشروطها ورابط التسجيل الرسمي.' }}</p>
        </div>
        <div class="topbar-actions">
            @if ($scholarship->exists && $scholarship->is_published)
                <a class="btn btn-ghost" href="{{ route('scholarships.show', $scholarship) }}" target="_blank" rel="noopener noreferrer">
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14 21 3"/></svg>
                    عرض في الموقع
                </a>
            @endif
            <a class="btn btn-ghost" href="{{ route('admin.scholarships.index') }}">العودة للقائمة</a>
        </div>
    </div>

    <form class="form-stack" method="post" action="{{ $scholarship->exists ? route('admin.scholarships.update', $scholarship) : route('admin.scholarships.store') }}">
        @csrf
        @if ($scholarship->exists)
            @method('PUT')
        @endif

        <section class="panel">
            <h2 class="form-section-title">
                <span class="section-icon">
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
                </span>
                المعلومات الأساسية
            </h2>
            <div class="form-grid">
                <div class="field full">
                    <label for="title">اسم المنحة <span class="req">*</span></label>
                    <input id="title" name="title" value="{{ old('title', $scholarship->title) }}" class="@error('title') is-invalid @enderror" placeholder="مثال: منحة الحكومة التركية Türkiye Bursları" required>
                    @error('title')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="field full">
                    <label for="excerpt">وصف مختصر</label>
                    <input id="excerpt" name="excerpt" value="{{ old('excerpt', $scholarship->excerpt) }}" class="@error('excerpt') is-invalid @enderror" placeholder="سطر مختصر يظهر في بطاقة المنحة">
                    @error('excerpt')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                    <label for="country">الدولة <span class="req">*</span></label>
                    <input id="country" name="country" value="{{ old('country', $scholarship->country) }}" class="@error('country') is-invalid @enderror" placeholder="مثال: تركيا" required>
                    @error('country')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                    <label for="organization">الجهة المانحة <span class="req">*</span></label>
                    <input id="organization" name="organization" value="{{ old('organization', $scholarship->organization) }}" class="@error('organization') is-invalid @enderror" placeholder="مثال: وزارة التعليم العالي" required>
                    @error('organization')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>
        </section>

        <section class="panel">
            <h2 class="form-section-title">
                <span class="section-icon coral">
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                </span>
                تفاصيل الدراسة والتمويل
            </h2>
            <div class="form-grid">
                <div class="field">
                    <label for="degree_level">المرحلة الدراسية <span class="req">*</span></label>
                    <select id="degree_level" name="degree_level" class="@error('degree_level') is-invalid @enderror" required>
                        @foreach ($degreeLevels as $value => $label)
                            <option value="{{ $value }}" @selected(old('degree_level', $scholarship->degree_level) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('degree_level')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                    <label for="funding_type">نوع التمويل <span class="req">*</span></label>
                    <select id="funding_type" name="funding_type" class="@error('funding_type') is-invalid @enderror" required>
                        @foreach ($fundingTypes as $value => $label)
                            <option value="{{ $value }}" @selected(old('funding_type', $scholarship->funding_type) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('funding_type')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                    <label for="language">لغة الدراسة</label>
                    <input id="language" name="language" value="{{ old('language', $scholarship->language) }}" class="@error('language') is-invalid @enderror" placeholder="مثال: الإنجليزية / التركية">
                    @error('language')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                    <label for="deadline">آخر موعد للتقديم</label>
                    <input id="deadline" type="date" name="deadline" value="{{ old('deadline', optional($scholarship->deadline)->format('Y-m-d')) }}" class="@error('deadline') is-invalid @enderror">
                    <span class="hint">اتركه فارغاً إذا كان التقديم مفتوحاً طوال العام.</span>
                    @error('deadline')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>
        </section>

        <section class="panel">
            <h2 class="form-section-title">
                <span class="section-icon">
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                </span>
                الروابط وصورة الغلاف
            </h2>
            <div class="form-grid">
                <div class="field full">
                    <label for="registration_url">رابط التسجيل الرسمي <span class="req">*</span></label>
                    <input id="registration_url" type="url" name="registration_url" value="{{ old('registration_url', $scholarship->registration_url) }}" class="@error('registration_url') is-invalid @enderror" placeholder="https://example.com/apply" dir="ltr" required>
                    @error('registration_url')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="field full">
                    <label for="image_url">رابط صورة الغلاف</label>
                    <input id="image_url" type="url" name="image_url" value="{{ old('image_url', $scholarship->image_url) }}" class="@error('image_url') is-invalid @enderror" placeholder="https://images.unsplash.com/..." dir="ltr" data-image-input>
                    <span class="hint">اختياري. ستظهر معاينة للصورة أدناه فور إدخال الرابط.</span>
                    @error('image_url')<span class="field-error">{{ $message }}</span>@enderror
                    <div class="image-preview-wrap" data-image-preview>
                        @if (old('image_url', $scholarship->image_url))
                            <img src="{{ old('image_url', $scholarship->image_url) }}" alt="معاينة صورة المنحة">
                        @else
                            <span>لا توجد صورة محددة (ستُستخدم الصورة الافتراضية)</span>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <section class="panel">
            <h2 class="form-section-title">
                <span class="section-icon coral">
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                </span>
                التفاصيل والشروط والمزايا
            </h2>
            <div class="form-grid">
                <div class="field full">
                    <label for="description">تفاصيل المنحة <span class="req">*</span></label>
                    <textarea id="description" name="description" class="@error('description') is-invalid @enderror" placeholder="اكتب وصفاً واضحاً عن المنحة وأهدافها والتخصصات المتاحة..." required>{{ old('description', $scholarship->description) }}</textarea>
                    @error('description')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="field full">
                    <label for="conditions">شروط التقديم <span class="req">*</span></label>
                    <textarea id="conditions" name="conditions" class="@error('conditions') is-invalid @enderror" placeholder="اكتب كل شرط في سطر مستقل..." required>{{ old('conditions', $scholarship->conditions) }}</textarea>
                    <span class="hint">اكتب كل شرط في سطر مستقل ليظهر كقائمة مرقمة منظمة.</span>
                    @error('conditions')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="field full">
                    <label for="benefits">المزايا والتغطية المالية</label>
                    <textarea id="benefits" name="benefits" class="@error('benefits') is-invalid @enderror" placeholder="رسوم دراسية كاملة&#10;راتب شهري&#10;تأمين صحي...">{{ old('benefits', $scholarship->benefits) }}</textarea>
                    <span class="hint">اكتب كل ميزة في سطر مستقل لتظهر بعلامة صح واضحة.</span>
                    @error('benefits')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>
        </section>

        <section class="panel">
            <h2 class="form-section-title">
                <span class="section-icon">
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.77 1.02 1.41 1.1H21a2 2 0 1 1 0 4h-.09c-.64.08-1.15.5-1.41 1.1z"/></svg>
                </span>
                إعدادات النشر
            </h2>
            <div class="toggle-cards">
                <label class="toggle-card">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $scholarship->is_published))>
                    <div>
                        <strong>نشر المنحة على الموقع</strong>
                        <span>عند التفعيل ستظهر المنحة فوراً للزوار في صفحات الموقع.</span>
                    </div>
                </label>

                <label class="toggle-card">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $scholarship->is_featured))>
                    <div>
                        <strong>عرضها كمنحة مميزة</strong>
                        <span>تظهر في قسم المنح المميزة بالصفحة الرئيسية وتحمل شارة مميزة.</span>
                    </div>
                </label>
            </div>
        </section>

        <div class="form-submit-bar">
            <a class="btn btn-ghost" href="{{ route('admin.scholarships.index') }}">إلغاء</a>
            <button class="btn btn-primary" type="submit">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                {{ $scholarship->exists ? 'حفظ التعديلات' : 'إضافة المنحة' }}
            </button>
        </div>
    </form>
@endsection
