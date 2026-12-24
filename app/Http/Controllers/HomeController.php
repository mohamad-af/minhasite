<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use App\Models\Scholarship;
use App\Support\SiteCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $payload = Cache::remember(SiteCache::HOME, now()->addMinutes(10), function () {
            $featuredIds = Scholarship::query()
                ->published()
                ->featured()
                ->open()
                ->latest()
                ->take(6)
                ->pluck('id')
                ->all();

            $latestIds = Scholarship::query()
                ->published()
                ->open()
                ->when($featuredIds !== [], fn ($query) => $query->whereNotIn('id', $featuredIds))
                ->latest()
                ->take(6)
                ->pluck('id')
                ->all();

            $featuredJobIds = JobListing::query()
                ->published()
                ->featured()
                ->open()
                ->latest()
                ->take(4)
                ->pluck('id')
                ->all();

            $today = now()->toDateString();

            $scholarshipStats = Scholarship::query()
                ->published()
                ->selectRaw('count(*) as total')
                ->selectRaw('sum(case when deadline is null or deadline >= ? then 1 else 0 end) as open_count', [$today])
                ->selectRaw('count(distinct country) as countries')
                ->selectRaw("sum(case when funding_type = 'full' then 1 else 0 end) as full_count")
                ->first();

            return [
                'featured_ids' => $featuredIds,
                'latest_ids' => $latestIds,
                'featured_job_ids' => $featuredJobIds,
                'stats' => [
                    'total' => (int) ($scholarshipStats->total ?? 0),
                    'open' => (int) ($scholarshipStats->open_count ?? 0),
                    'countries' => (int) ($scholarshipStats->countries ?? 0),
                    'full' => (int) ($scholarshipStats->full_count ?? 0),
                    'jobs' => JobListing::query()->published()->open()->count(),
                ],
                'countries' => Scholarship::query()
                    ->published()
                    ->selectRaw('country, count(*) as total')
                    ->groupBy('country')
                    ->orderByDesc('total')
                    ->orderBy('country')
                    ->get()
                    ->map(fn ($row) => [
                        'country' => $row->country,
                        'total' => (int) $row->total,
                    ])
                    ->all(),
            ];
        });

        return view('home', [
            'featured' => $this->loadByIds(Scholarship::class, $payload['featured_ids'], Scholarship::CARD_COLUMNS),
            'latest' => $this->loadByIds(Scholarship::class, $payload['latest_ids'], Scholarship::CARD_COLUMNS),
            'featuredJobs' => $this->loadByIds(JobListing::class, $payload['featured_job_ids'], JobListing::CARD_COLUMNS),
            'stats' => $payload['stats'],
            'countries' => collect($payload['countries'])->map(fn (array $row) => (object) $row),
        ]);
    }

    /**
     * @param  class-string<Model>  $model
     * @param  list<int>  $ids
     * @param  list<string>  $columns
     */
    private function loadByIds(string $model, array $ids, array $columns): Collection
    {
        if ($ids === []) {
            return collect();
        }

        $items = $model::query()->whereIn('id', $ids)->get($columns)->keyBy('id');

        return collect($ids)
            ->map(fn ($id) => $items->get($id))
            ->filter()
            ->values();
    }
}
