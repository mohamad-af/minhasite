<article class="card job-card">
    <a class="card-media" href="{{ route('jobs.show', $job) }}" aria-label="{{ $job->title }}">
        @include('partials.cover-image', [
            'model' => $job,
            'class' => 'card-cover',
            'alt' => $job->title,
            'sizes' => '(max-width: 640px) 100vw, (max-width: 1100px) 50vw, 380px',
            'width' => 800,
            'height' => 500,
        ])
        <div class="card-badges">
            <span class="pill {{ $job->isOpen() ? 'pill-open-solid' : 'pill-closed-solid' }}">
                {{ $job->isOpen() ? 'متاحة' : 'مغلقة' }}
            </span>
            <span class="pill pill-linkedin">لينكدإن</span>
        </div>
        <span class="card-location">
            <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            {{ $job->location }}
        </span>
    </a>

    <div class="card-body">
        <div class="card-meta-row">
            <span class="pill pill-neutral">{{ $job->employmentLabel() }}</span>
            <span class="pill pill-neutral">{{ $job->workplaceLabel() }}</span>
            @if ($job->is_featured)
                <span class="pill pill-coral">مميزة</span>
            @endif
        </div>

        <h3><a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a></h3>
        <p class="card-excerpt">{{ $job->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($job->description), 120) }}</p>

        <div class="card-info">
            <div class="card-info-item">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 21v-4h6v4"/></svg>
                <span>{{ $job->company }}</span>
            </div>
            <div class="card-info-item">
                <svg class="icon icon-sm" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                <span>{{ $job->experienceLabel() }}{{ $job->salary ? ' · '.$job->salary : '' }}</span>
            </div>
        </div>

        <div class="card-footer">
            <a class="card-link" href="{{ route('jobs.show', $job) }}">
                <span>تفاصيل الوظيفة</span>
                <span class="card-link-arrow" aria-hidden="true">
                    <svg class="icon icon-sm" viewBox="0 0 24 24"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
                </span>
            </a>
        </div>
    </div>
</article>
