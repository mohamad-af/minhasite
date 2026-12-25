<?php

namespace Tests\Feature;

use App\Enums\ApplicationPackage;
use App\Enums\ContactMethod;
use App\Models\Package;
use App\Models\Scholarship;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminPackageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_from_packages_page(): void
    {
        $this->get(route('admin.packages.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_cannot_view_packages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.packages.index'))
            ->assertForbidden();
    }

    public function test_admin_can_view_packages_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.packages.index'))
            ->assertOk()
            ->assertSee('إدارة الباقات', false)
            ->assertSee('الباقة الأساسية', false)
            ->assertSee('الباقة المتوسطة', false)
            ->assertSee('الباقة الشاملة', false);
    }

    public function test_admin_can_update_package_details_prices_and_featured_package(): void
    {
        $admin = User::factory()->admin()->create();
        Package::ensureDefaults();

        $payload = $this->packagePayload([
            'basic' => [
                'name' => 'باقة البداية',
                'price' => 150,
                'currency' => 'USD',
            ],
            'standard' => [
                'name' => 'باقة التوازن',
                'price' => 250.5,
                'currency' => 'ILS',
            ],
            'premium' => [
                'name' => 'باقة التميز',
                'price' => 400,
                'currency' => 'EUR',
            ],
        ], 'premium');

        $response = $this->actingAs($admin)->put(route('admin.packages.update'), $payload);

        $response->assertRedirect(route('admin.packages.index'));
        $this->assertDatabaseHas('packages', [
            'key' => 'basic',
            'name' => 'باقة البداية',
            'price' => 150,
            'currency' => 'USD',
            'is_featured' => false,
        ]);
        $this->assertDatabaseHas('packages', [
            'key' => 'standard',
            'name' => 'باقة التوازن',
            'price' => 250.5,
            'currency' => 'ILS',
            'is_featured' => false,
        ]);
        $this->assertDatabaseHas('packages', [
            'key' => 'premium',
            'name' => 'باقة التميز',
            'price' => 400,
            'currency' => 'EUR',
            'is_featured' => true,
        ]);
        $this->assertSame(1, Package::query()->where('is_featured', true)->count());

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('باقة البداية', false)
            ->assertSee('باقة التميز', false)
            ->assertSee('150 دولار أمريكي', false)
            ->assertSee('400 يورو', false)
            ->assertDontSee('الباقة الأساسية', false);
    }

    public function test_package_name_is_escaped_on_homepage(): void
    {
        $admin = User::factory()->admin()->create();
        Package::ensureDefaults();

        $payload = $this->packagePayload([
            'basic' => [
                'name' => '<script>alert(1)</script>',
            ],
        ]);

        $this->actingAs($admin)
            ->put(route('admin.packages.update'), $payload)
            ->assertRedirect(route('admin.packages.index'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_missing_package_name_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        Package::ensureDefaults();

        $payload = $this->packagePayload([
            'basic' => [
                'name' => '',
            ],
        ]);

        $response = $this->actingAs($admin)
            ->from(route('admin.packages.index'))
            ->put(route('admin.packages.update'), $payload);

        $response->assertRedirect(route('admin.packages.index'));
        $response->assertSessionHasErrors([
            'packages.basic.name' => 'اسم الباقة مطلوب.',
        ]);
        $this->assertDatabaseHas('packages', [
            'key' => 'basic',
            'name' => 'الباقة الأساسية',
        ]);
    }

    public function test_negative_package_price_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        Package::ensureDefaults();

        $payload = $this->packagePayload([
            'basic' => [
                'price' => -10,
            ],
        ]);

        $response = $this->actingAs($admin)
            ->from(route('admin.packages.index'))
            ->put(route('admin.packages.update'), $payload);

        $response->assertRedirect(route('admin.packages.index'));
        $response->assertSessionHasErrors([
            'packages.basic.price' => 'سعر الباقة لا يمكن أن يكون سالباً.',
        ]);
        $this->assertDatabaseHas('packages', [
            'key' => 'basic',
            'price' => 0,
        ]);
    }

    public function test_missing_featured_package_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        Package::ensureDefaults();

        $payload = $this->packagePayload();
        unset($payload['featured_key']);

        $response = $this->actingAs($admin)
            ->from(route('admin.packages.index'))
            ->put(route('admin.packages.update'), $payload);

        $response->assertRedirect(route('admin.packages.index'));
        $response->assertSessionHasErrors([
            'featured_key' => 'يرجى اختيار الباقة المميزة.',
        ]);
    }

    public function test_application_stores_package_price_snapshot(): void
    {
        Package::ensureDefaults();
        Package::query()->where('key', ApplicationPackage::Premium->value)->update([
            'price' => 320,
            'currency' => 'USD',
        ]);
        $scholarship = Scholarship::factory()->create();

        $this->post(route('scholarships.apply.store', $scholarship), [
            'package' => ApplicationPackage::Premium->value,
            'contact_method' => ContactMethod::Form->value,
            'name' => 'سارة أحمد',
            'email' => 'sara@example.com',
            'phone' => '0599123456',
        ])->assertRedirect(route('applications.thanks'));

        $this->assertDatabaseHas('scholarship_applications', [
            'scholarship_id' => $scholarship->id,
            'package' => ApplicationPackage::Premium->value,
            'package_price' => 320,
            'package_currency' => 'USD',
        ]);
    }

    /**
     * @param  array<string, array<string, mixed>>  $overrides
     * @return array<string, mixed>
     */
    private function packagePayload(array $overrides = [], string $featuredKey = 'standard'): array
    {
        $packages = [];

        foreach (Package::query()->ordered()->get() as $package) {
            $packages[$package->key] = [
                'name' => $package->name,
                'kicker' => $package->kicker,
                'summary' => $package->summary,
                'certificates' => $package->certificates,
                'features' => $package->features,
                'price' => $package->price,
                'currency' => $package->currency,
                ...($overrides[$package->key] ?? []),
            ];
        }

        return [
            'featured_key' => $featuredKey,
            'packages' => $packages,
        ];
    }
}
