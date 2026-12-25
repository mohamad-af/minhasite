<?php

namespace App\Models;

use Database\Factories\PackageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'key',
    'name',
    'kicker',
    'summary',
    'certificates',
    'features',
    'price',
    'currency',
    'is_featured',
    'sort_order',
])]
class Package extends Model
{
    /** @use HasFactory<PackageFactory> */
    use HasFactory;

    public const CURRENCIES = [
        'USD' => 'دولار أمريكي',
        'EUR' => 'يورو',
        'ILS' => 'شيكل',
        'JOD' => 'دينار أردني',
        'SAR' => 'ريال سعودي',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public static function ensureDefaults(): void
    {
        $order = 1;

        foreach (config('site.packages', []) as $key => $package) {
            static::query()->firstOrCreate(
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

    /**
     * @return list<string>
     */
    public function featuresList(): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $this->features) ?: [])
            ->map(fn (string $line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    public static function formatPrice(float $price, string $currency): string
    {
        $amount = number_format($price, fmod($price, 1.0) === 0.0 ? 0 : 2);
        $label = self::CURRENCIES[$currency] ?? $currency;

        return $amount.' '.$label;
    }

    public function formattedPrice(): string
    {
        return self::formatPrice((float) $this->price, (string) $this->currency);
    }

    public function priceDisplay(): string
    {
        return (float) $this->price > 0
            ? $this->formattedPrice()
            : 'يُحدد عند التواصل';
    }

    /**
     * @return array<string, mixed>
     */
    public function toSiteArray(): array
    {
        return [
            'name' => $this->name,
            'kicker' => $this->kicker,
            'summary' => $this->summary,
            'certificates' => $this->certificates,
            'featured' => $this->is_featured,
            'features' => $this->featuresList(),
            'price' => (float) $this->price,
            'currency' => $this->currency,
            'price_label' => $this->formattedPrice(),
            'price_display' => $this->priceDisplay(),
        ];
    }
}
