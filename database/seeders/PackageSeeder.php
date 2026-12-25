<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = config('site.packages', []);
        $order = 1;

        foreach ($packages as $key => $package) {
            Package::query()->updateOrCreate(
                ['key' => $key],
                [
                    'name' => $package['name'],
                    'kicker' => $package['kicker'] ?? null,
                    'summary' => $package['summary'],
                    'certificates' => $package['certificates'],
                    'features' => implode("\n", $package['features'] ?? []),
                    'price' => $package['price'] ?? 0,
                    'currency' => $package['currency'] ?? 'USD',
                    'is_featured' => (bool) ($package['featured'] ?? false),
                    'sort_order' => $order,
                ]
            );

            $order++;
        }
    }
}
