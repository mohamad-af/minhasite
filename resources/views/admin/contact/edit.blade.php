@extends('layouts.admin')

@section('title', 'روابط التواصل')

@php
    $telegramRows = old('telegram');
    if (! is_array($telegramRows) || $telegramRows === []) {
        $telegramRows = collect($telegramGroups)->map(fn ($group) => [
            'title' => $group->title,
            'url' => $group->url,
        ])->all();
    }
    if ($telegramRows === []) {
        $telegramRows = [['title' => '', 'url' => '']];
    }

    $whatsappGroupRows = old('whatsapp_groups');
    if (! is_array($whatsappGroupRows) || $whatsappGroupRows === []) {
        $whatsappGroupRows = collect($whatsappGroups)->map(fn ($group) => [
            'title' => $group->title,
            'url' => $group->url,
        ])->all();
    }
    if ($whatsappGroupRows === []) {
        $whatsappGroupRows = [['title' => '', 'url' => '']];
    }
@endphp

@section('content')
    <div class="topbar">
        <div>
            <h1>روابط التواصل</h1>
            <p>أضف رقم واتساب للتواصل، ومجموعات تيليجرام وواتساب التي تظهر في صفحة تواصل معنا.</p>
        </div>
        <div class="topbar-actions">
            <a class="btn btn-ghost" href="{{ route('contact') }}" target="_blank" rel="noopener noreferrer">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14 21 3"/></svg>
                معاينة الصفحة
            </a>
        </div>
    </div>

    <form class="form-stack" method="post" action="{{ route('admin.contact.update') }}">
        @csrf
        @method('PUT')

        <section class="panel">
            <h2 class="form-section-title">
                <span class="section-icon">
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                </span>
                واتساب للتواصل
            </h2>
            <p class="panel-note">هذا الرقم يظهر في صفحة تواصل معنا، ويُستخدم أيضاً عند اختيار المراسلة عبر واتساب أثناء التقديم.</p>
            <div class="field">
                <label for="whatsapp">رقم واتساب أو رابط wa.me</label>
                <input
                    id="whatsapp"
                    name="whatsapp"
                    dir="ltr"
                    value="{{ old('whatsapp', $whatsapp) }}"
                    class="@error('whatsapp') is-invalid @enderror"
                    placeholder="970599000111 أو https://wa.me/970599000111"
                >
                <span class="hint">أدخل الرقم مع رمز الدولة بدون إشارة +، أو الصق رابط https://wa.me/</span>
                @if ($fallbackWhatsapp)
                    <span class="hint">الرقم المستخدم حالياً من إعدادات الموقع: {{ $fallbackWhatsapp }}</span>
                @endif
                @error('whatsapp') <span class="field-error">{{ $message }}</span> @enderror
            </div>
        </section>

        <section class="panel" data-link-list="telegram">
            <h2 class="form-section-title">
                <span class="section-icon">
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                </span>
                مجموعات تيليجرام
            </h2>
            <p class="panel-note">أضف اسم كل مجموعة ورابطها. الروابط يجب أن تبدأ بـ https://</p>
            <div class="link-rows" data-link-rows>
                @foreach ($telegramRows as $index => $row)
                    <div class="link-row" data-link-row>
                        <div class="field">
                            <label for="telegram-{{ $index }}-title">اسم المجموعة</label>
                            <input
                                id="telegram-{{ $index }}-title"
                                name="telegram[{{ $index }}][title]"
                                value="{{ $row['title'] ?? '' }}"
                                class="@error('telegram.'.$index.'.title') is-invalid @enderror"
                                maxlength="80"
                            >
                            @error('telegram.'.$index.'.title') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="field">
                            <label for="telegram-{{ $index }}-url">رابط المجموعة</label>
                            <input
                                id="telegram-{{ $index }}-url"
                                name="telegram[{{ $index }}][url]"
                                dir="ltr"
                                value="{{ $row['url'] ?? '' }}"
                                class="@error('telegram.'.$index.'.url') is-invalid @enderror"
                                placeholder="https://t.me/example"
                            >
                            @error('telegram.'.$index.'.url') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <button class="btn btn-danger btn-small" type="button" data-remove-link>حذف</button>
                    </div>
                @endforeach
            </div>
            <button class="btn btn-ghost" type="button" data-add-link>إضافة مجموعة تيليجرام</button>
            <template data-link-template>
                <div class="link-row" data-link-row>
                    <div class="field">
                        <label>اسم المجموعة</label>
                        <input name="telegram[__INDEX__][title]" maxlength="80">
                    </div>
                    <div class="field">
                        <label>رابط المجموعة</label>
                        <input name="telegram[__INDEX__][url]" dir="ltr" placeholder="https://t.me/example">
                    </div>
                    <button class="btn btn-danger btn-small" type="button" data-remove-link>حذف</button>
                </div>
            </template>
        </section>

        <section class="panel" data-link-list="whatsapp_groups">
            <h2 class="form-section-title">
                <span class="section-icon">
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </span>
                مجموعات واتساب
            </h2>
            <p class="panel-note">أضف اسم كل مجموعة ورابط الدعوة. الروابط يجب أن تبدأ بـ https://</p>
            <div class="link-rows" data-link-rows>
                @foreach ($whatsappGroupRows as $index => $row)
                    <div class="link-row" data-link-row>
                        <div class="field">
                            <label for="whatsapp-group-{{ $index }}-title">اسم المجموعة</label>
                            <input
                                id="whatsapp-group-{{ $index }}-title"
                                name="whatsapp_groups[{{ $index }}][title]"
                                value="{{ $row['title'] ?? '' }}"
                                class="@error('whatsapp_groups.'.$index.'.title') is-invalid @enderror"
                                maxlength="80"
                            >
                            @error('whatsapp_groups.'.$index.'.title') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="field">
                            <label for="whatsapp-group-{{ $index }}-url">رابط المجموعة</label>
                            <input
                                id="whatsapp-group-{{ $index }}-url"
                                name="whatsapp_groups[{{ $index }}][url]"
                                dir="ltr"
                                value="{{ $row['url'] ?? '' }}"
                                class="@error('whatsapp_groups.'.$index.'.url') is-invalid @enderror"
                                placeholder="https://chat.whatsapp.com/example"
                            >
                            @error('whatsapp_groups.'.$index.'.url') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <button class="btn btn-danger btn-small" type="button" data-remove-link>حذف</button>
                    </div>
                @endforeach
            </div>
            <button class="btn btn-ghost" type="button" data-add-link>إضافة مجموعة واتساب</button>
            <template data-link-template>
                <div class="link-row" data-link-row>
                    <div class="field">
                        <label>اسم المجموعة</label>
                        <input name="whatsapp_groups[__INDEX__][title]" maxlength="80">
                    </div>
                    <div class="field">
                        <label>رابط المجموعة</label>
                        <input name="whatsapp_groups[__INDEX__][url]" dir="ltr" placeholder="https://chat.whatsapp.com/example">
                    </div>
                    <button class="btn btn-danger btn-small" type="button" data-remove-link>حذف</button>
                </div>
            </template>
        </section>

        <div class="form-submit-bar">
            <a class="btn btn-ghost" href="{{ route('admin.dashboard') }}">العودة للوحة</a>
            <button class="btn btn-primary" type="submit">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                حفظ الروابط
            </button>
        </div>
    </form>
@endsection
