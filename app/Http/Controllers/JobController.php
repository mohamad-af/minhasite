<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobController extends Controller
{
    public function index(Request $request): View
    {
        $jobs = JobListing::query()
            ->published()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q')->toString().'%';
                $query->where(function ($inner) use ($term) {
                    $inner->where('title', 'like', $term)
                        ->orWhere('company', 'like', $term)
                        ->orWhere('location', 'like', $term)
                        ->orWhere('excerpt', 'like', $term);
                });
            })
            ->when($request->filled('location'), fn ($query) => $query->where('location', $request->string('location')))
            ->when($request->filled('workplace_type'), fn ($query) => $query->where('workplace_type', $request->string('workplace_type')))
            ->when($request->filled('employment_type'), fn ($query) => $query->where('employment_type', $request->string('employment_type')))
            ->when($request->filled('experience_level'), fn ($query) => $query->where('experience_level', $request->string('experience_level')))
            ->when($request->boolean('open_only'), fn ($query) => $query->open())
            ->latest()
            ->paginate(9, JobListing::CARD_COLUMNS)
            ->withQueryString();

        $locations = JobListing::query()
            ->published()
            ->select('location')
            ->distinct()
            ->orderBy('location')
            ->pluck('location');

        return view('jobs.index', [
            'jobs' => $jobs,
            'locations' => $locations,
            'workplaceTypes' => JobListing::WORKPLACE_TYPES,
            'employmentTypes' => JobListing::EMPLOYMENT_TYPES,
            'experienceLevels' => JobListing::EXPERIENCE_LEVELS,
        ]);
    }

    public function show(JobListing $job): View
    {
        abort_unless($job->is_published, 404);

        $related = JobListing::query()
            ->published()
            ->where('id', '!=', $job->id)
            ->where(function ($query) use ($job) {
                $query->where('location', $job->location)
                    ->orWhere('employment_type', $job->employment_type);
            })
            ->latest()
            ->take(3)
            ->get(JobListing::CARD_COLUMNS);

        return view('jobs.show', compact('job', 'related'));
    }
}
