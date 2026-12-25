<?php

namespace App\Support;

use App\Enums\ApplicationPackage;
use App\Enums\ContactMethod;
use App\Models\ContactLink;
use App\Models\Package;
use App\Models\Scholarship;
use Illuminate\Support\Facades\Schema;

class Site
{
    public static function name(): string
    {
        return (string) config('site.name', 'minhaty');
    }

    public static function nameAr(): string
    {
        return (string) config('site.name_ar', 'منحتي');
    }

    public static function tagline(): string
    {
        return (string) config('site.tagline', '');
    }

    public static function whatsappNumber(): ?string
    {
        return self::storedWhatsappNumber() ?? self::configuredWhatsappNumber();
    }

    public static function storedWhatsappNumber(): ?string
    {
        if (! Schema::hasTable('contact_links')) {
            return null;
        }

        $url = ContactLink::whatsapp()?->url;

        return self::digits($url);
    }

    public static function contactWhatsappUrl(): ?string
    {
        $number = self::whatsappNumber();

        return $number === null ? null : 'https://wa.me/'.$number;
    }

    public static function normalizeWhatsappUrl(?string $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        if (preg_match('#^https://(wa\.me|api\.whatsapp\.com)/#i', $value) === 1) {
            $digits = self::digits($value);

            return $digits === null ? null : 'https://wa.me/'.$digits;
        }

        if (preg_match('/[a-z]/i', $value) === 1) {
            return null;
        }

        $digits = self::digits($value);

        if ($digits === null || strlen($digits) < 8 || strlen($digits) > 15) {
            return null;
        }

        return 'https://wa.me/'.$digits;
    }

    public static function whatsappUrl(string $message): ?string
    {
        $number = self::whatsappNumber();

        if ($number === null) {
            return null;
        }

        return 'https://wa.me/'.$number.'?text='.rawurlencode($message);
    }

    private static function configuredWhatsappNumber(): ?string
    {
        return self::digits(config('site.whatsapp'));
    }

    private static function digits(mixed $value): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $value) ?: '';

        return $digits !== '' ? $digits : null;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public static function packages(): array
    {
        if (Schema::hasTable('packages')) {
            $packages = Package::query()->ordered()->get();

            if ($packages->isNotEmpty()) {
                return $packages
                    ->mapWithKeys(fn (Package $package) => [$package->key => $package->toSiteArray()])
                    ->all();
            }
        }

        return self::packagesFromConfig();
    }

    /**
     * @return array<string, mixed>
     */
    public static function package(string $key): array
    {
        return self::packages()[$key] ?? [];
    }

    public static function applicationMessage(
        Scholarship $scholarship,
        ApplicationPackage $package,
        ContactMethod $method,
        ?string $name = null,
        ?string $phone = null,
    ): string {
        $details = $package->details();
        $lines = [
            'مرحباً '.self::name().'، أرغب بالتقديم عبر باقاتكم.',
            'المنحة: '.$scholarship->title,
            'الباقة: '.$package->label(),
            'طريقة التواصل: '.$method->label(),
        ];

        if (($details['price'] ?? 0) > 0) {
            $lines[] = 'السعر: '.($details['price_display'] ?? $details['price_label'] ?? '');
        }

        if (filled($name)) {
            $lines[] = 'الاسم: '.$name;
        }

        if (filled($phone)) {
            $lines[] = 'الهاتف: '.$phone;
        }

        $lines[] = 'رابط المنحة: '.route('scholarships.show', $scholarship);

        return implode("\n", $lines);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private static function packagesFromConfig(): array
    {
        $packages = [];

        foreach (config('site.packages', []) as $key => $package) {
            $price = (float) ($package['price'] ?? 0);
            $currency = (string) ($package['currency'] ?? 'USD');
            $priceLabel = Package::formatPrice($price, $currency);

            $packages[$key] = [
                ...$package,
                'price' => $price,
                'currency' => $currency,
                'price_label' => $priceLabel,
                'price_display' => $price > 0 ? $priceLabel : 'يُحدد عند التواصل',
            ];
        }

        return $packages;
    }
}
