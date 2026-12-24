<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use App\Models\Scholarship;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featured = Scholarship::query()
            ->published()
            ->featured()
            ->open()
            ->latest()
            ->take(6)
            ->get();

        $featuredIds = $featured->pluck('id');

        $latest = Scholarship::query()
            ->published()
            ->open()
            ->when($featuredIds->isNotEmpty(), function ($query) use ($featuredIds) {
                $othersExist = Scholarship::query()
                    ->published()
                    ->open()
                    ->whereNotIn('id', $featuredIds)
                    ->exists();

                if ($othersExist) {
                    $query->whereNotIn('id', $featuredIds);
                }
            })
            ->latest()
            ->take(6)
            ->get();

        $featuredJobs = JobListing::query()
            ->published()
            ->featured()
            ->open()
            ->latest()
            ->take(4)
            ->get();

        $stats = [
            'total' => Scholarship::query()->published()->count(),
            'open' => Scholarship::query()->published()->open()->count(),
            'countries' => Scholarship::query()->published()->distinct('country')->count('country'),
            'full' => Scholarship::query()->published()->where('funding_type', 'full')->count(),
            'jobs' => JobListing::query()->published()->open()->count(),
        ];

        $countries = Scholarship::query()
            ->published()
            ->selectRaw('country, count(*) as total')
            ->groupBy('country')
            ->orderByDesc('total')
            ->orderBy('country')
            ->get();

        return view('home', compact('featured', 'latest', 'featuredJobs', 'stats', 'countries'));
    }
}
