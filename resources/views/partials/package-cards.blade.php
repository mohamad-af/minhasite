<div class="package-grid package-grid-static">
    @foreach (\App\Support\Site::packages() as $package)
        <article class="package-card {{ ! empty($package['featured']) ? 'is-featured' : '' }}">
            <div class="package-head">
                <span class="package-kicker">{{ $package['kicker'] ?: 'باقة التقديم' }}</span>
                @if (! empty($package['featured']))
                    <span class="package-badge">الأكثر اختياراً</span>
                @endif
            </div>

            <h3 class="package-name">{{ $package['name'] }}</h3>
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

            <a class="btn {{ ! empty($package['featured']) ? 'btn-primary' : 'btn-ghost' }} btn-block package-cta" href="{{ route('scholarships.index', ['open_only' => 1]) }}">
                اختر منحة وابدأ
            </a>
        </article>
    @endforeach
</div>
