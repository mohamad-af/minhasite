@php
    $websiteSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebSite',
                'name' => $siteName,
                'url' => route('home'),
                'inLanguage' => 'ar',
                'description' => 'منصة عربية للمنح الدراسية ووظائف لينكدإن مع باقات تجهيز الملف والتقديم عبر فريق '.$siteName.'.',
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => route('scholarships.index').'?q={search_term_string}',
                    'query-input' => 'required name=search_term_string',
                ],
            ],
            [
                '@type' => 'Organization',
                'name' => $siteName,
                'alternateName' => $siteNameAr,
                'url' => route('home'),
                'logo' => asset('favicon.svg'),
            ],
        ],
    ];
@endphp

@push('schema')
<script type="application/ld+json">
{!! json_encode($websiteSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush
