<?php

namespace Tests\Feature;

use App\Enums\ApplicationPackage;
use App\Enums\ApplicationStatus;
use App\Enums\ContactMethod;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ScholarshipApplicationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_apply_page_shows_packages_for_published_scholarship(): void
    {
        $scholarship = Scholarship::factory()->create([
            'title' => 'منحة الاختبار',
        ]);

        $response = $this->get(route('scholarships.apply', $scholarship));

        $response->assertOk();
        $response->assertSee('منحة الاختبار', false);
        $response->assertSee('الباقة الأساسية', false);
        $response->assertSee('تجهيز الملف كامل وعدد محدود من الشهادات', false);
    }

    public function test_unpublished_scholarship_apply_page_returns_not_found(): void
    {
        $scholarship = Scholarship::factory()->create([
            'is_published' => false,
        ]);

        $this->get(route('scholarships.apply', $scholarship))->assertNotFound();
    }

    public function test_valid_form_creates_application_and_redirects_to_thanks(): void
    {
        $scholarship = Scholarship::factory()->create([
            'title' => 'منحة تشيفنينغ',
        ]);

        $response = $this->post(route('scholarships.apply.store', $scholarship), [
            'package' => ApplicationPackage::Premium->value,
            'contact_method' => ContactMethod::Form->value,
            'name' => 'سارة أحمد',
            'email' => 'sara@example.com',
            'phone' => '0599123456',
        ]);

        $response->assertRedirect(route('applications.thanks'));
        $this->assertDatabaseHas('scholarship_applications', [
            'scholarship_id' => $scholarship->id,
            'scholarship_title' => 'منحة تشيفنينغ',
            'package' => ApplicationPackage::Premium->value,
            'name' => 'سارة أحمد',
            'email' => 'sara@example.com',
            'phone' => '0599123456',
            'contact_method' => ContactMethod::Form->value,
            'status' => ApplicationStatus::New->value,
        ]);
    }

    public function test_form_requires_name_email_and_phone(): void
    {
        $scholarship = Scholarship::factory()->create();

        $response = $this->from(route('scholarships.apply', $scholarship))
            ->post(route('scholarships.apply.store', $scholarship), [
                'package' => ApplicationPackage::Basic->value,
                'contact_method' => ContactMethod::Form->value,
            ]);

        $response->assertRedirect(route('scholarships.apply', $scholarship));
        $response->assertSessionHasErrors([
            'name' => 'الاسم مطلوب.',
            'email' => 'البريد الإلكتروني مطلوب.',
            'phone' => 'رقم الهاتف مطلوب.',
        ]);
        $this->assertSame(0, ScholarshipApplication::query()->count());
    }

    public function test_invalid_email_is_rejected_with_arabic_message(): void
    {
        $scholarship = Scholarship::factory()->create();

        $response = $this->from(route('scholarships.apply', $scholarship))
            ->post(route('scholarships.apply.store', $scholarship), [
                'package' => ApplicationPackage::Basic->value,
                'contact_method' => ContactMethod::Form->value,
                'name' => 'سارة أحمد',
                'email' => 'not-an-email',
                'phone' => '0599123456',
            ]);

        $response->assertSessionHasErrors(['email' => 'صيغة البريد الإلكتروني غير صحيحة.']);
        $this->assertSame(0, ScholarshipApplication::query()->count());
    }

    public function test_whatsapp_request_is_saved_and_redirects_to_whatsapp(): void
    {
        config(['site.whatsapp' => '970599000111']);
        $scholarship = Scholarship::factory()->create([
            'title' => 'منحة داد',
        ]);

        $response = $this->post(route('scholarships.apply.store', $scholarship), [
            'package' => ApplicationPackage::Standard->value,
            'contact_method' => ContactMethod::Whatsapp->value,
            'name' => 'ليان',
            'phone' => '0599000111',
        ]);

        $response->assertRedirect();
        $this->assertStringStartsWith('https://wa.me/970599000111', (string) $response->headers->get('Location'));
        $this->assertDatabaseHas('scholarship_applications', [
            'scholarship_id' => $scholarship->id,
            'name' => 'ليان',
            'contact_method' => ContactMethod::Whatsapp->value,
            'package' => ApplicationPackage::Standard->value,
        ]);
    }

    public function test_whatsapp_request_fails_when_platform_number_is_missing(): void
    {
        config(['site.whatsapp' => null]);
        $scholarship = Scholarship::factory()->create();

        $response = $this->from(route('scholarships.apply', $scholarship))
            ->post(route('scholarships.apply.store', $scholarship), [
                'package' => ApplicationPackage::Basic->value,
                'contact_method' => ContactMethod::Whatsapp->value,
            ]);

        $response->assertSessionHasErrors('contact_method');
        $this->assertSame(0, ScholarshipApplication::query()->count());
    }

    public function test_application_name_is_escaped_on_admin_page(): void
    {
        $admin = User::factory()->admin()->create();
        $application = ScholarshipApplication::factory()->create([
            'name' => '<script>alert(1)</script>',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.applications.show', $application));

        $response->assertOk();
        $response->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
        $response->assertDontSee('<script>alert(1)</script>', false);
    }
}
