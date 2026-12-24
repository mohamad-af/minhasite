@extends('layouts.admin')

@section('title', $job->exists ? 'تعديل وظيفة' : 'إضافة وظيفة لينكدإن')

@section('content')
    <div class="topbar">
        <div>
            <h1>{{ $job->exists ? 'تعديل وظيفة' : 'إضافة وظيفة لينكدإن' }}</h1>
            <p>{{ $job->exists ? $job->title : 'أدخل بيانات الوظيفة والمتطلبات ورابط التقديم على لينكدإن.' }}</p>
        </div>
        <div class="topbar-actions">
            @if ($job->exists && $job->is_published)
                <a class="btn btn-ghost" href="{{ route('jobs.show', $job) }}" target="_blank" rel="noopener noreferrer">
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14 21 3"/></svg>
                    عرض في الموقع
                </a>
            @endif
            <a class="btn btn-ghost" href="{{ route('admin.jobs.index') }}">العودة للقائمة</a>
        </div>
    </div>

    <form class="form-stack" method="post" action="{{ $job->exists ? route('admin.jobs.update', $job) : route('admin.jobs.store') }}">
        @csrf
        @if ($job->exists)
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
                    <label for="title">المسمى الوظيفي <span class="req">*</span></label>
                    <input id="title" name="title" value="{{ old('title', $job->title) }}" class="@error('title') is-invalid @enderror" required>
                    @error('title')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field full">
                    <label for="excerpt">وصف مختصر</label>
                    <input id="excerpt" name="excerpt" value="{{ old('excerpt', $job->excerpt) }}" class="@error('excerpt') is-invalid @enderror">
                    @error('excerpt')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="company">الشركة <span class="req">*</span></label>
                    <input id="company" name="company" value="{{ old('company', $job->company) }}" class="@error('company') is-invalid @enderror" required>
                    @error('company')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="location">الموقع <span class="req">*</span></label>
                    <input id="location" name="location" value="{{ old('location', $job->location) }}" class="@error('location') is-invalid @enderror" placeholder="مثال: الإمارات أو عن بُعد" required>
                    @error('location')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>
        </section>

        <section class="panel">
            <h2 class="form-section-title">
                <span class="section-icon coral">
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                </span>
                تفاصيل العمل
            </h2>
            <div class="form-grid">
                <div class="field">
                    <label for="workplace_type">نظام العمل <span class="req">*</span></label>
                    <select id="workplace_type" name="workplace_type" required>
                        @foreach ($workplaceTypes as $value => $label)
                            <option value="{{ $value }}" @selected(old('workplace_type', $job->workplace_type) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="employment_type">نوع الدوام <span class="req">*</span></label>
                    <select id="employment_type" name="employment_type" required>
                        @foreach ($employmentTypes as $value => $label)
                            <option value="{{ $value }}" @selected(old('employment_type', $job->employment_type) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="experience_level">مستوى الخبرة <span class="req">*</span></label>
                    <select id="experience_level" name="experience_level" required>
                        @foreach ($experienceLevels as $value => $label)
                            <option value="{{ $value }}" @selected(old('experience_level', $job->experience_level) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="salary">الراتب</label>
                    <input id="salary" name="salary" value="{{ old('salary', $job->salary) }}" placeholder="اختياري">
                </div>
                <div class="field">
                    <label for="deadline">آخر موعد للتقديم</label>
                    <input id="deadline" type="date" name="deadline" value="{{ old('deadline', optional($job->deadline)->format('Y-m-d')) }}">
                </div>
            </div>
        </section>

        <section class="panel">
            <h2 class="form-section-title">
                <span class="section-icon">
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                </span>
                روابط لينكدإن والصورة
            </h2>
            <div class="form-grid">
                <div class="field full">
                    <label for="linkedin_url">رابط الوظيفة على لينكدإن <span class="req">*</span></label>
                    <input id="linkedin_url" type="url" name="linkedin_url" value="{{ old('linkedin_url', $job->linkedin_url) }}" class="@error('linkedin_url') is-invalid @enderror" placeholder="https://www.linkedin.com/jobs/view/..." dir="ltr" required>
                    <span class="hint">الصق رابط الوظيفة أو رابط البحث من لينكدإن.</span>
                    @error('linkedin_url')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field full">
                    <label for="image_url">رابط صورة الغلاف</label>
                    <input id="image_url" type="url" name="image_url" value="{{ old('image_url', $job->image_url) }}" class="@error('image_url') is-invalid @enderror" placeholder="https://images.unsplash.com/..." dir="ltr" data-image-input>
                    <span class="hint">اختياري. ستظهر معاينة للصورة أدناه فور إدخال الرابط.</span>
                    @error('image_url')<span class="field-error">{{ $message }}</span>@enderror
                    <div class="image-preview-wrap" data-image-preview>
                        @if (old('image_url', $job->image_url))
                            <img src="{{ old('image_url', $job->image_url) }}" alt="معاينة صورة الوظيفة">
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
                الوصف والمتطلبات
            </h2>
            <div class="form-grid">
                <div class="field full">
                    <label for="description">وصف الوظيفة <span class="req">*</span></label>
                    <textarea id="description" name="description" class="@error('description') is-invalid @enderror" required>{{ old('description', $job->description) }}</textarea>
                    @error('description')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field full">
                    <label for="requirements">المتطلبات <span class="req">*</span></label>
                    <textarea id="requirements" name="requirements" class="@error('requirements') is-invalid @enderror" required>{{ old('requirements', $job->requirements) }}</textarea>
                    <span class="hint">اكتب كل متطلب في سطر مستقل.</span>
                    @error('requirements')<span class="field-error">{{ $message }}</span>@enderror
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
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $job->is_published))>
                    <div>
                        <strong>نشر الوظيفة على الموقع</strong>
                        <span>ستظهر الوظيفة للزوار في قسم وظائف لينكدإن.</span>
                    </div>
                </label>
                <label class="toggle-card">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $job->is_featured))>
                    <div>
                        <strong>عرضها كوظيفة مميزة</strong>
                        <span>تظهر في الصفحة الرئيسية ضمن الوظائف المميزة.</span>
                    </div>
                </label>
            </div>
        </section>

        <div class="form-submit-bar">
            <a class="btn btn-ghost" href="{{ route('admin.jobs.index') }}">إلغاء</a>
            <button class="btn btn-primary" type="submit">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                {{ $job->exists ? 'حفظ التعديلات' : 'إضافة الوظيفة' }}
            </button>
        </div>
    </form>
@endsection
