<?php

namespace Database\Factories;

use App\Models\Package;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Package>
 */
class PackageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'key' => fake()->unique()->slug(1),
            'name' => 'باقة '.fake()->word(),
            'kicker' => fake()->sentence(2),
            'summary' => fake()->sentence(8),
            'certificates' => 'حتى 3 شهادات داعمة',
            'features' => "تجهيز ملف التقديم كاملاً\nمتابعة حتى اكتمال الملف",
            'price' => 100,
            'currency' => 'USD',
            'is_featured' => false,
            'sort_order' => 1,
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
