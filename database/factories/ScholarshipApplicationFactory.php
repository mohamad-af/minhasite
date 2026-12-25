<?php

namespace Database\Factories;

use App\Enums\ApplicationPackage;
use App\Enums\ApplicationStatus;
use App\Enums\ContactMethod;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ScholarshipApplication>
 */
class ScholarshipApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'scholarship_id' => Scholarship::factory(),
            'scholarship_title' => fake()->sentence(4),
            'package' => ApplicationPackage::Standard,
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '0599'.fake()->numerify('######'),
            'contact_method' => ContactMethod::Form,
            'status' => ApplicationStatus::New,
            'admin_notes' => null,
        ];
    }

    public function whatsapp(): static
    {
        return $this->state(fn (array $attributes) => [
            'contact_method' => ContactMethod::Whatsapp,
        ]);
    }

    public function contacted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ApplicationStatus::Contacted,
        ]);
    }
}
