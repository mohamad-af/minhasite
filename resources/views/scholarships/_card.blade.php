<article class="card">
    <a class="card-media" href="{{ route('scholarships.show', $scholarship) }}" aria-label="{{ $scholarship->title }}">
        @include('partials.cover-image', [
            'model' => $scholarship,
            'class' => 'card-cover',
            'alt' => $scholarship->title,
            'sizes' => '(max-width: 640px) 100vw, (max-width: 1100px) 50vw, 380px',
            'width' => 800,
            'height' => 500,
        ])
        <div class="card-badges">
            <span class="pill {{ $scholarship->isOpen() ? 'pill-open-solid' : 'pill-closed-solid' }}">
                {{ $scholarship->isOpen() ? 'مفتوحة' : 'مغلقة' }}
            </span>
            <span class="pill pill-glass">{{ $scholarship->fundingLabel() }}</span>
        </div>
        <span class="card-location">
            <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            {{ $scholarship->country }}
        </span>
    </a>

    <div class="card-body">
        <div class="card-meta-row">
            <span class="pill pill-neutral">{{ $scholarship->degreeLabel() }}</span>
            @if ($scholarship->is_featured)
                <span class="pill pill-coral">مميزة</span>
            @endif
        </div>

        <h3><a href="{{ route('scholarships.show', $scholarship) }}">{{ $scholarship->title }}</a></h3>

        <p class="card-excerpt">{{ $scholarship->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($scholarship->description), 120) }}</p>

        <div class="card-info">
            <div class="card-info-item">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 21v-4h6v4"/></svg>
                <span>{{ $scholarship->organization }}</span>
            </div>
            @php($daysLeft = $scholarship->daysRemaining())
            <div class="card-info-item {{ $daysLeft !== null && $daysLeft >= 0 && $daysLeft <= 14 ? 'urgent' : '' }}">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/></svg>
                <span>
                    {{ $scholarship->deadline?->translatedFormat('d F Y') ?: 'التقديم مفتوح' }}
                    @if ($daysLeft !== null && $daysLeft >= 0 && $daysLeft <= 30)
                        · {{ $scholarship->deadlineStatusLabel() }}
                    @endif
                </span>
            </div>
        </div>

        <div class="card-footer">
            <a class="card-link" href="{{ route('scholarships.show', $scholarship) }}">
                <span>التفاصيل وشروط التقديم</span>
                <span class="card-link-arrow" aria-hidden="true">
                    <svg class="icon icon-sm" viewBox="0 0 24 24"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
                </span>
            </a>
        </div>
    </div>
</article>
