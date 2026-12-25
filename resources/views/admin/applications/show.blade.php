@extends('layouts.admin')

@section('title', 'متابعة طلب التقديم')

@section('content')
    <div class="topbar">
        <div>
            <h1>{{ $application->name }}</h1>
            <p>
                {{ $application->scholarship_title }} · {{ $application->package->label() }}
                @if ($application->formattedPackagePrice())
                    · {{ $application->formattedPackagePrice() }}
                @endif
            </p>
        </div>
        <div class="topbar-actions">
            <a class="btn btn-ghost" href="{{ route('admin.applications.index') }}">كل الطلبات</a>
            @if ($application->scholarship)
                <a class="btn btn-ghost" href="{{ route('scholarships.show', $application->scholarship) }}" target="_blank" rel="noopener noreferrer">عرض المنحة</a>
            @endif
        </div>
    </div>

    <div class="detail-layout">
        <section class="panel">
            <h2 class="form-section-title">
                <span class="section-icon">
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                </span>
                بيانات المتقدم والباقة
            </h2>

            <div class="info-list">
                <div class="info-row">
                    <span class="info-row-label">الباقة المطلوبة</span>
                    <div class="info-row-inline">
                        <span class="info-row-value">{{ $application->package->label() }}</span>
                        @if ($application->formattedPackagePrice())
                            <span class="badge badge-brand">{{ $application->formattedPackagePrice() }}</span>
                        @endif
                    </div>
                </div>

                <div class="info-row">
                    <span class="info-row-label">طريقة التواصل</span>
                    <span class="info-row-value">{{ $application->contact_method->label() }}</span>
                </div>

                <div class="info-row">
                    <span class="info-row-label">البريد الإلكتروني</span>
                    @if ($application->email)
                        <a class="info-row-value" href="mailto:{{ $application->email }}" dir="ltr">{{ $application->email }}</a>
                    @else
                        <span class="info-row-value">غير متوفر</span>
                    @endif
                </div>

                <div class="info-row">
                    <span class="info-row-label">رقم الهاتف</span>
                    @if ($application->phone)
                        <div class="info-row-inline">
                            <a class="info-row-value" href="tel:{{ $application->phone }}" dir="ltr">{{ $application->phone }}</a>
                            @if ($application->applicantWhatsappUrl())
                                <a class="btn btn-whatsapp btn-small" href="{{ $application->applicantWhatsappUrl() }}" target="_blank" rel="noopener noreferrer">مراسلة واتساب</a>
                            @endif
                        </div>
                    @else
                        <span class="info-row-value">غير متوفر</span>
                    @endif
                </div>

                <div class="info-row">
                    <span class="info-row-label">تاريخ الطلب</span>
                    <span class="info-row-value date-cell">{{ $application->created_at?->format('Y-m-d H:i') }}</span>
                </div>
            </div>
        </section>

        <section class="panel">
            <h2 class="form-section-title">
                <span class="section-icon">
                    <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                </span>
                تحديث حالة المتابعة
            </h2>

            <form method="post" action="{{ route('admin.applications.update', $application) }}">
                @csrf
                @method('PUT')
                <div class="field field-spaced">
                    <label for="status">حالة المتابعة</label>
                    <select id="status" name="status" class="@error('status') is-invalid @enderror">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(old('status', $application->status->value) === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                    @error('status') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="admin_notes">ملاحظات المتابعة</label>
                    <textarea id="admin_notes" name="admin_notes" class="@error('admin_notes') is-invalid @enderror" placeholder="اكتب ما تم إنجازه أو الخطوة التالية...">{{ old('admin_notes', $application->admin_notes) }}</textarea>
                    @error('admin_notes') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit">حفظ المتابعة</button>
                    <a class="btn btn-ghost" href="{{ route('admin.applications.index') }}">رجوع</a>
                </div>
            </form>
        </section>
    </div>
@endsection
