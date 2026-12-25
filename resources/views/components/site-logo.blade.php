<span {{ $attributes->class(['site-logo', 'site-logo-'.$variant]) }}>
    <span class="site-logo-word" dir="ltr">{{ \App\Support\Site::name() }}</span>
    @if ($showArabic)
        <span class="site-logo-ar">{{ \App\Support\Site::nameAr() }}</span>
    @endif
</span>
