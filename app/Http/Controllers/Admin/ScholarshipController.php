<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScholarshipController extends Controller
{
    public function index(Request $request): View
    {
        $scholarships = Scholarship::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q')->toString().'%';
                $query->where(function ($inner) use ($term) {
                    $inner->where('title', 'like', $term)
                        ->orWhere('organization', 'like', $term)
                        ->orWhere('country', 'like', $term);
                });
            })
            ->when($request->string('status')->toString() === 'published', fn ($query) => $query->where('is_published', true))
            ->when($request->string('status')->toString() === 'draft', fn ($query) => $query->where('is_published', false))
            ->when($request->string('status')->toString() === 'featured', fn ($query) => $query->where('is_featured', true))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.scholarships.index', compact('scholarships'));
    }

    public function create(): View
    {
        return view('admin.scholarships.form', [
            'scholarship' => new Scholarship([
                'is_published' => true,
                'degree_level' => 'any',
                'funding_type' => 'full',
            ]),
            'degreeLevels' => Scholarship::DEGREE_LEVELS,
            'fundingTypes' => Scholarship::FUNDING_TYPES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = Scholarship::uniqueSlug($data['title']);

        Scholarship::query()->create($data);

        return redirect()
            ->route('admin.scholarships.index')
            ->with('success', 'تمت إضافة المنحة بنجاح.');
    }

    public function edit(Scholarship $scholarship): View
    {
        return view('admin.scholarships.form', [
            'scholarship' => $scholarship,
            'degreeLevels' => Scholarship::DEGREE_LEVELS,
            'fundingTypes' => Scholarship::FUNDING_TYPES,
        ]);
    }

    public function update(Request $request, Scholarship $scholarship): RedirectResponse
    {
        $data = $this->validated($request);

        if ($data['title'] !== $scholarship->title) {
            $data['slug'] = Scholarship::uniqueSlug($data['title'], $scholarship->id);
        }

        $scholarship->update($data);

        return redirect()
            ->route('admin.scholarships.index')
            ->with('success', 'تم تحديث المنحة بنجاح.');
    }

    public function destroy(Scholarship $scholarship): RedirectResponse
    {
        $scholarship->delete();

        return redirect()
            ->route('admin.scholarships.index')
            ->with('success', 'تم حذف المنحة.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'conditions' => ['required', 'string'],
            'benefits' => ['nullable', 'string'],
            'country' => ['required', 'string', 'max:120'],
            'organization' => ['required', 'string', 'max:180'],
            'degree_level' => ['required', 'in:'.implode(',', array_keys(Scholarship::DEGREE_LEVELS))],
            'funding_type' => ['required', 'in:'.implode(',', array_keys(Scholarship::FUNDING_TYPES))],
            'language' => ['nullable', 'string', 'max:80'],
            'deadline' => ['nullable', 'date'],
            'registration_url' => ['required', 'url', 'max:500'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'is_featured' => ['sometimes', 'boolean'],
            'is_published' => ['sometimes', 'boolean'],
        ], [
            'title.required' => 'اسم المنحة مطلوب.',
            'description.required' => 'وصف المنحة مطلوب.',
            'conditions.required' => 'شروط المنحة مطلوبة.',
            'country.required' => 'الدولة مطلوبة.',
            'organization.required' => 'الجهة المانحة مطلوبة.',
            'registration_url.required' => 'رابط التسجيل مطلوب.',
            'registration_url.url' => 'رابط التسجيل يجب أن يكون رابطاً صحيحاً.',
            'image_url.url' => 'رابط الصورة يجب أن يكون رابطاً صحيحاً.',
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
