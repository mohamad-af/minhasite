<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePackagesRequest;
use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(): View
    {
        Package::ensureDefaults();

        $packages = Package::query()->ordered()->get();

        return view('admin.packages.index', [
            'packages' => $packages,
            'currencies' => Package::CURRENCIES,
            'featuredKey' => $packages->firstWhere('is_featured', true)?->key
                ?? $packages->first()?->key,
        ]);
    }

    public function update(UpdatePackagesRequest $request): RedirectResponse
    {
        Package::ensureDefaults();

        $data = $request->validated();

        DB::transaction(function () use ($data): void {
            foreach ($data['packages'] as $key => $packageData) {
                Package::query()->where('key', $key)->firstOrFail()->update([
                    'name' => $packageData['name'],
                    'kicker' => $packageData['kicker'] ?? null,
                    'summary' => $packageData['summary'],
                    'certificates' => $packageData['certificates'],
                    'features' => $packageData['features'],
                    'price' => $packageData['price'],
                    'currency' => $packageData['currency'],
                    'is_featured' => $key === $data['featured_key'],
                ]);
            }
        });

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'تم تحديث الباقات بنجاح.');
    }
}
