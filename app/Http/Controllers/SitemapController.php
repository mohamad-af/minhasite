<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use App\Models\Scholarship;
use App\Support\SiteCache;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $xml = Cache::remember(SiteCache::SITEMAP, now()->addHour(), function () {
            $urls = [
                ['loc' => route('home'), 'changefreq' => 'daily', 'priority' => '1.0'],
                ['loc' => route('scholarships.index'), 'changefreq' => 'daily', 'priority' => '0.9'],
                ['loc' => route('jobs.index'), 'changefreq' => 'daily', 'priority' => '0.9'],
                ['loc' => route('about'), 'changefreq' => 'monthly', 'priority' => '0.5'],
                ['loc' => route('contact'), 'changefreq' => 'monthly', 'priority' => '0.5'],
            ];

            foreach (Scholarship::query()->published()->latest('updated_at')->get(['slug', 'updated_at']) as $scholarship) {
                $urls[] = [
                    'loc' => route('scholarships.show', $scholarship),
                    'lastmod' => optional($scholarship->updated_at)->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }

            foreach (JobListing::query()->published()->latest('updated_at')->get(['slug', 'updated_at']) as $job) {
                $urls[] = [
                    'loc' => route('jobs.show', $job),
                    'lastmod' => optional($job->updated_at)->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }

            return view('sitemap', compact('urls'))->render();
        });

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
