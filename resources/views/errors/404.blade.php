@extends('layouts.app')

@section('title', 'الصفحة غير موجودة | '.$siteName)
@section('meta_description', 'الصفحة المطلوبة غير موجودة على منصة '.$siteName.'.')
@section('robots', 'noindex,follow')

@section('content')
    <section class="container page">
        <div class="empty">
            <span class="empty-code" aria-hidden="true">404</span>
            <h1>الصفحة غير موجودة</h1>
            <p>الرابط الذي طلبته غير متاح أو ربما تم نقله. يمكنك العودة إلى الرئيسية أو تصفح المنح الدراسية ووظائف لينكدإن.</p>
            <div class="empty-actions">
                <a class="btn btn-primary btn-small" href="{{ route('home') }}">العودة للرئيسية</a>
                <a class="btn btn-ghost btn-small" href="{{ route('scholarships.index') }}">كل المنح</a>
                <a class="btn btn-ghost btn-small" href="{{ route('jobs.index') }}">وظائف لينكدإن</a>
            </div>
        </div>
    </section>
@endsection
