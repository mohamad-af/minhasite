@extends('layouts.admin')

@section('title', 'إدارة الباقات')

@section('content')
    <div class="topbar">
        <div>
            <h1>إدارة الباقات</h1>
            <p>عدّل أسماء الباقات وأسعارها ومميزاتها، وحدّد الباقة المميزة التي تظهر للمستخدمين.</p>
        </div>
        <div class="topbar-actions">
            <a class="btn btn-ghost" href="{{ route('home') }}#packages" target="_blank" rel="noopener noreferrer">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14 21 3"/></svg>
                معاينة الباقات
            </a>
        </div>
    </div>

    <form class="form-stack" method="post" action="{{ route('admin.packages.update') }}">
        @csrf
        @method('PUT')

        <section class="panel">
            <h2 class="form-section-title">
                <span class="section-icon">
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2z"/></svg>
                </span>
                الباقة المميزة (الأكثر اختياراً)
            </h2>
            <p class="panel-note">اختر باقة واحدة لإبرازها في الصفحة الرئيسية وصفحة التقديم بشارة «الأكثر اختياراً».</p>
            <div class="featured-selector">
                @foreach ($packages as $package)
                    <label class="featured-option {{ old('featured_key', $featuredKey) === $package->key ? 'is-selected' : '' }}">
                        <input
                            type="radio"
                            name="featured_key"
                            value="{{ $package->key }}"
                            @checked(old('featured_key', $featuredKey) === $package->key)
                            required
                        >
                        <div>
                            <strong>{{ old('packages.'.$package->key.'.name', $package->name) }}</strong>
                            <span>{{ $package->priceDisplay() }}</span>
                        </div>
                    </label>
                @endforeach
            </div>
            @error('featured_key') <span class="field-error">{{ $message }}</span> @enderror
        </section>

        @foreach ($packages as $package)
            <section class="panel">
                <div class="package-editor-head">
                    <h2 class="package-editor-title">
                        <span class="section-icon">
                            <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10"/><path d="M7 12h10"/><path d="M7 16h6"/></svg>
                        </span>
                        <span>{{ $package->name }}</span>
                        @if ($package->is_featured)
                            <span class="badge badge-brand">مميزة</span>
                        @endif
                    </h2>
                    <span class="package-price-pill">{{ $package->priceDisplay() }}</span>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="package-{{ $package->key }}-name">اسم الباقة <span class="req">*</span></label>
                        <input
                            id="package-{{ $package->key }}-name"
                            name="packages[{{ $package->key }}][name]"
                            value="{{ old('packages.'.$package->key.'.name', $package->name) }}"
                            class="@error('packages.'.$package->key.'.name') is-invalid @enderror"
                            required
                        >
                        @error('packages.'.$package->key.'.name') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label for="package-{{ $package->key }}-kicker">سطر تعريفي</label>
                        <input
                            id="package-{{ $package->key }}-kicker"
                            name="packages[{{ $package->key }}][kicker]"
                            value="{{ old('packages.'.$package->key.'.kicker', $package->kicker) }}"
                            class="@error('packages.'.$package->key.'.kicker') is-invalid @enderror"
                            placeholder="مثال: الباقة الأساسية"
                        >
                        @error('packages.'.$package->key.'.kicker') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label for="package-{{ $package->key }}-price">السعر <span class="req">*</span></label>
                        <input
                            id="package-{{ $package->key }}-price"
                            name="packages[{{ $package->key }}][price]"
                            type="number"
                            min="0"
                            step="0.01"
                            dir="ltr"
                            value="{{ old('packages.'.$package->key.'.price', $package->price) }}"
                            class="@error('packages.'.$package->key.'.price') is-invalid @enderror"
                            required
                        >
                        @error('packages.'.$package->key.'.price') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label for="package-{{ $package->key }}-currency">العملة <span class="req">*</span></label>
                        <select
                            id="package-{{ $package->key }}-currency"
                            name="packages[{{ $package->key }}][currency]"
                            class="@error('packages.'.$package->key.'.currency') is-invalid @enderror"
                            required
                        >
                            @foreach ($currencies as $code => $label)
                                <option value="{{ $code }}" @selected(old('packages.'.$package->key.'.currency', $package->currency) === $code)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('packages.'.$package->key.'.currency') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="field full">
                        <label for="package-{{ $package->key }}-summary">الوصف المختصر <span class="req">*</span></label>
                        <input
                            id="package-{{ $package->key }}-summary"
                            name="packages[{{ $package->key }}][summary]"
                            value="{{ old('packages.'.$package->key.'.summary', $package->summary) }}"
                            class="@error('packages.'.$package->key.'.summary') is-invalid @enderror"
                            required
                        >
                        @error('packages.'.$package->key.'.summary') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="field full">
                        <label for="package-{{ $package->key }}-certificates">الشهادات <span class="req">*</span></label>
                        <input
                            id="package-{{ $package->key }}-certificates"
                            name="packages[{{ $package->key }}][certificates]"
                            value="{{ old('packages.'.$package->key.'.certificates', $package->certificates) }}"
                            class="@error('packages.'.$package->key.'.certificates') is-invalid @enderror"
                            required
                        >
                        @error('packages.'.$package->key.'.certificates') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="field full">
                        <label for="package-{{ $package->key }}-features">المميزات <span class="req">*</span></label>
                        <textarea
                            id="package-{{ $package->key }}-features"
                            name="packages[{{ $package->key }}][features]"
                            class="@error('packages.'.$package->key.'.features') is-invalid @enderror"
                            required
                        >{{ old('packages.'.$package->key.'.features', $package->features) }}</textarea>
                        <span class="hint">اكتب كل ميزة في سطر مستقل لتظهر بعلامة صح واضحة.</span>
                        @error('packages.'.$package->key.'.features') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>
            </section>
        @endforeach

        <div class="form-submit-bar">
            <a class="btn btn-ghost" href="{{ route('admin.dashboard') }}">العودة للوحة</a>
            <button class="btn btn-primary" type="submit">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                حفظ التعديلات
            </button>
        </div>
    </form>
@endsection
