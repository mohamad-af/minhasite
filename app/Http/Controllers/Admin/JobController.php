<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobListing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobController extends Controller
{
    public function index(Request $request): View
    {
        $jobs = JobListing::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q')->toString().'%';
                $query->where(function ($inner) use ($term) {
                    $inner->where('title', 'like', $term)
                        ->orWhere('company', 'like', $term)
                        ->orWhere('location', 'like', $term);
                });
            })
            ->when($request->string('status')->toString() === 'published', fn ($query) => $query->where('is_published', true))
            ->when($request->string('status')->toString() === 'draft', fn ($query) => $query->where('is_published', false))
            ->when($request->string('status')->toString() === 'featured', fn ($query) => $query->where('is_featured', true))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.jobs.index', compact('jobs'));
    }

    public function create(): View
    {
        return view('admin.jobs.form', [
            'job' => new JobListing([
                'is_published' => true,
                'workplace_type' => 'hybrid',
                'employment_type' => 'full_time',
                'experience_level' => 'mid',
            ]),
            'workplaceTypes' => JobListing::WORKPLACE_TYPES,
            'employmentTypes' => JobListing::EMPLOYMENT_TYPES,
            'experienceLevels' => JobListing::EXPERIENCE_LEVELS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = JobListing::uniqueSlug($data['title']);

        JobListing::query()->create($data);

        return redirect()
            ->route('admin.jobs.index')
            ->with('success', 'تمت إضافة الوظيفة بنجاح.');
    }

    public function edit(JobListing $job): View
    {
        return view('admin.jobs.form', [
            'job' => $job,
            'workplaceTypes' => JobListing::WORKPLACE_TYPES,
            'employmentTypes' => JobListing::EMPLOYMENT_TYPES,
            'experienceLevels' => JobListing::EXPERIENCE_LEVELS,
        ]);
    }

    public function update(Request $request, JobListing $job): RedirectResponse
    {
        $data = $this->validated($request);

        if ($data['title'] !== $job->title) {
            $data['slug'] = JobListing::uniqueSlug($data['title'], $job->id);
        }

        $job->update($data);

        return redirect()
            ->route('admin.jobs.index')
            ->with('success', 'تم تحديث الوظيفة بنجاح.');
    }

    public function destroy(JobListing $job): RedirectResponse
    {
        $job->delete();

        return redirect()
            ->route('admin.jobs.index')
            ->with('success', 'تم حذف الوظيفة.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'requirements' => ['required', 'string'],
            'company' => ['required', 'string', 'max:180'],
            'location' => ['required', 'string', 'max:120'],
            'workplace_type' => ['required', 'in:'.implode(',', array_keys(JobListing::WORKPLACE_TYPES))],
            'employment_type' => ['required', 'in:'.implode(',', array_keys(JobListing::EMPLOYMENT_TYPES))],
            'experience_level' => ['required', 'in:'.implode(',', array_keys(JobListing::EXPERIENCE_LEVELS))],
            'salary' => ['nullable', 'string', 'max:120'],
            'deadline' => ['nullable', 'date'],
            'linkedin_url' => ['required', 'url', 'max:500', 'regex:/linkedin\.com/i'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'is_featured' => ['sometimes', 'boolean'],
            'is_published' => ['sometimes', 'boolean'],
        ], [
            'title.required' => 'المسمى الوظيفي مطلوب.',
            'description.required' => 'وصف الوظيفة مطلوب.',
            'requirements.required' => 'متطلبات الوظيفة مطلوبة.',
            'company.required' => 'اسم الشركة مطلوب.',
            'location.required' => 'الموقع مطلوب.',
            'linkedin_url.required' => 'رابط لينكدإن مطلوب.',
            'linkedin_url.url' => 'رابط لينكدإن يجب أن يكون رابطاً صحيحاً.',
            'linkedin_url.regex' => 'يجب أن يكون الرابط من موقع لينكدإن.',
            'image_url.url' => 'رابط الصورة يجب أن يكون رابطاً صحيحاً.',
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
