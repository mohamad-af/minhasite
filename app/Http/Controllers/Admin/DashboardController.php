<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\JobListing;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total' => Scholarship::query()->count(),
            'published' => Scholarship::query()->where('is_published', true)->count(),
            'featured' => Scholarship::query()->where('is_featured', true)->count(),
            'open' => Scholarship::query()->open()->count(),
            'draft' => Scholarship::query()->where('is_published', false)->count(),
            'jobs' => JobListing::query()->count(),
            'jobs_published' => JobListing::query()->where('is_published', true)->count(),
            'jobs_open' => JobListing::query()->open()->count(),
            'applications' => ScholarshipApplication::query()->count(),
            'applications_new' => ScholarshipApplication::query()->where('status', ApplicationStatus::New)->count(),
        ];

        $latest = Scholarship::query()->latest()->take(6)->get();
        $latestJobs = JobListing::query()->latest()->take(6)->get();
        $latestApplications = ScholarshipApplication::query()->latest()->take(6)->get();

        return view('admin.dashboard', compact('stats', 'latest', 'latestJobs', 'latestApplications'));
    }
}
