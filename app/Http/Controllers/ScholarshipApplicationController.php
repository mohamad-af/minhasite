<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationPackage;
use App\Enums\ApplicationStatus;
use App\Enums\ContactMethod;
use App\Http\Requests\StoreScholarshipApplicationRequest;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Support\Site;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ScholarshipApplicationController extends Controller
{
    public function create(Scholarship $scholarship): View
    {
        abort_unless($scholarship->is_published, 404);

        return view('scholarships.apply', [
            'scholarship' => $scholarship,
            'packages' => Site::packages(),
            'selectedPackage' => request('package', ApplicationPackage::Standard->value),
            'whatsappReady' => Site::whatsappNumber() !== null,
        ]);
    }

    public function store(StoreScholarshipApplicationRequest $request, Scholarship $scholarship): RedirectResponse
    {
        abort_unless($scholarship->is_published, 404);

        $data = $request->validated();
        $package = ApplicationPackage::from($data['package']);
        $method = ContactMethod::from($data['contact_method']);

        $packageDetails = $package->details();

        $application = ScholarshipApplication::query()->create([
            'scholarship_id' => $scholarship->id,
            'scholarship_title' => $scholarship->title,
            'package' => $package,
            'package_price' => $packageDetails['price'] ?? null,
            'package_currency' => $packageDetails['currency'] ?? null,
            'name' => filled($data['name'] ?? null) ? $data['name'] : 'زائر واتساب',
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'contact_method' => $method,
            'status' => ApplicationStatus::New,
        ]);

        if ($method === ContactMethod::Whatsapp) {
            $url = Site::whatsappUrl(Site::applicationMessage(
                $scholarship,
                $package,
                $method,
                $application->name !== 'زائر واتساب' ? $application->name : null,
                $application->phone,
            ));

            if ($url !== null) {
                return redirect()->away($url);
            }
        }

        return redirect()
            ->route('applications.thanks')
            ->with('application_id', $application->id);
    }

    public function thanks(): View
    {
        return view('scholarships.thanks');
    }
}
