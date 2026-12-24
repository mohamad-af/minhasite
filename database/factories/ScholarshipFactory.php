<?php

namespace Database\Factories;

use App\Models\Scholarship;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Scholarship>
 */
class ScholarshipFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'title' => $title,
            'slug' => Scholarship::uniqueSlug($title),
            'excerpt' => fake()->sentence(12),
            'description' => fake()->paragraphs(3, true),
            'conditions' => "شهادة جامعية\nمعدل لا يقل عن 75%\nإجادة اللغة الإنجليزية",
            'benefits' => "رسوم دراسية كاملة\nراتب شهري\nتأمين صحي",
            'country' => fake()->country(),
            'organization' => fake()->company(),
            'degree_level' => fake()->randomElement(array_keys(Scholarship::DEGREE_LEVELS)),
            'funding_type' => fake()->randomElement(array_keys(Scholarship::FUNDING_TYPES)),
            'language' => 'الإنجليزية',
            'deadline' => now()->addMonths(3),
            'registration_url' => 'https://example.com/apply',
            'image_url' => null,
            'is_featured' => false,
            'is_published' => true,
        ];
    }
}
