@extends('layouts.app')

@section('title', 'تم استلام طلبك | '.$siteName)
@section('meta_description', 'وصل طلب التقديم إلى فريق '.$siteName.' وسنتواصل معك قريباً.')
@section('robots', 'noindex,follow')

@section('content')
    <section class="container page">
        <div class="empty thanks-card">
            <span class="section-kicker">تم الاستلام</span>
            <h1>وصلنا طلبك بنجاح</h1>
            <p>حفظنا بياناتك في لوحة المتابعة، وسيتواصل معك فريق {{ $siteName }} لتجهيز الملف حسب الباقة التي اخترتها.</p>
            <div class="empty-actions">
                <a class="btn btn-primary btn-small" href="{{ route('scholarships.index') }}">تصفح منح أخرى</a>
                <a class="btn btn-ghost btn-small" href="{{ route('home') }}">العودة للرئيسية</a>
            </div>
        </div>
    </section>
@endsection
