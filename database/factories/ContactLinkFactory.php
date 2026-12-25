<?php

namespace Database\Factories;

use App\Enums\ContactChannel;
use App\Models\ContactLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactLink>
 */
class ContactLinkFactory extends Factory
{
    public function definition(): array
    {
        return [
            'channel' => ContactChannel::Telegram,
            'title' => 'مجموعة '.fake()->word(),
            'url' => 'https://t.me/'.fake()->slug(1),
            'sort_order' => 1,
        ];
    }

    public function whatsapp(?string $number = null): static
    {
        $digits = $number ?? '970599000111';

        return $this->state(fn (array $attributes) => [
            'channel' => ContactChannel::Whatsapp,
            'title' => 'واتساب',
            'url' => 'https://wa.me/'.$digits,
        ]);
    }

    public function whatsappGroup(): static
    {
        return $this->state(fn (array $attributes) => [
            'channel' => ContactChannel::WhatsappGroup,
            'url' => 'https://chat.whatsapp.com/'.fake()->bothify('????????'),
        ]);
    }
}
