<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApplicationPackage;
use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\ScholarshipApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScholarshipApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $applications = ScholarshipApplication::query()
            ->with('scholarship:id,slug,title')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q')->toString().'%';
                $query->where(function ($inner) use ($term) {
                    $inner->where('name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('phone', 'like', $term)
                        ->orWhere('scholarship_title', 'like', $term);
                });
            })
            ->when(
                $request->filled('status') && ApplicationStatus::tryFrom($request->string('status')->toString()),
                fn ($query) => $query->where('status', $request->string('status')->toString())
            )
            ->when(
                $request->filled('package') && ApplicationPackage::tryFrom($request->string('package')->toString()),
                fn ($query) => $query->where('package', $request->string('package')->toString())
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.applications.index', [
            'applications' => $applications,
            'statuses' => ApplicationStatus::cases(),
            'packages' => ApplicationPackage::cases(),
        ]);
    }

    public function show(ScholarshipApplication $application): View
    {
        $application->load('scholarship:id,slug,title,country,organization');

        return view('admin.applications.show', [
            'application' => $application,
            'statuses' => ApplicationStatus::cases(),
        ]);
    }

    public function update(Request $request, ScholarshipApplication $application): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(ApplicationStatus::class)],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'status.required' => 'حالة الطلب مطلوبة.',
            'status.enum' => 'حالة الطلب غير صحيحة.',
        ]);

        $application->update($data);

        return back()->with('success', 'تم تحديث حالة الطلب.');
    }
}
