<?php

namespace Tests\Feature;

use App\Enums\ApplicationPackage;
use App\Enums\ContactChannel;
use App\Enums\ContactMethod;
use App\Models\ContactLink;
use App\Models\Scholarship;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_about_page_renders(): void
    {
        $response = $this->get(route('about'));

        $response->assertOk();
        $response->assertSee('من نحن', false);
        $response->assertSee('نرافقك من اختيار الفرصة حتى اكتمال الملف', false);
    }

    public function test_contact_page_renders_empty_state_when_no_links_exist(): void
    {
        config(['site.whatsapp' => null]);

        $response = $this->get(route('contact'));

        $response->assertOk();
        $response->assertSee('تواصل معنا', false);
        $response->assertSee('روابط التواصل قيد التجهيز', false);
    }

    public function test_homepage_links_to_about_and_contact_pages(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee(route('about'), false);
        $response->assertSee(route('contact'), false);
        $response->assertSee('من نحن', false);
        $response->assertSee('تواصل معنا', false);
    }

    public function test_guest_is_redirected_from_contact_settings(): void
    {
        $this->get(route('admin.contact.edit'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_cannot_view_contact_settings(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.contact.edit'))
            ->assertForbidden();
    }

    public function test_admin_can_view_contact_settings(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.contact.edit'))
            ->assertOk()
            ->assertSee('روابط التواصل', false)
            ->assertSee('مجموعات تيليجرام', false)
            ->assertSee('مجموعات واتساب', false);
    }

    public function test_admin_can_save_whatsapp_and_group_links(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->put(route('admin.contact.update'), [
            'whatsapp' => '970599123456',
            'telegram' => [
                ['title' => 'منح يومية', 'url' => 'https://t.me/minhaty_daily'],
            ],
            'whatsapp_groups' => [
                ['title' => 'مجموعة التقديم', 'url' => 'https://chat.whatsapp.com/InviteCode123'],
            ],
        ]);

        $response->assertRedirect(route('admin.contact.edit'));
        $this->assertDatabaseHas('contact_links', [
            'channel' => ContactChannel::Whatsapp->value,
            'url' => 'https://wa.me/970599123456',
        ]);
        $this->assertDatabaseHas('contact_links', [
            'channel' => ContactChannel::Telegram->value,
            'title' => 'منح يومية',
            'url' => 'https://t.me/minhaty_daily',
        ]);
        $this->assertDatabaseHas('contact_links', [
            'channel' => ContactChannel::WhatsappGroup->value,
            'title' => 'مجموعة التقديم',
            'url' => 'https://chat.whatsapp.com/InviteCode123',
        ]);

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('https://wa.me/970599123456', false)
            ->assertSee('منح يومية', false)
            ->assertSee('https://t.me/minhaty_daily', false)
            ->assertSee('مجموعة التقديم', false)
            ->assertSee('https://chat.whatsapp.com/InviteCode123', false);
    }

    public function test_contact_page_escapes_group_titles(): void
    {
        ContactLink::factory()->create([
            'title' => '<script>alert("xss")</script>',
            'url' => 'https://t.me/safe_group',
        ]);

        $content = $this->get(route('contact'))->assertOk()->getContent();

        $this->assertStringContainsString('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', $content);
        $this->assertStringNotContainsString('<script>alert("xss")</script>', $content);
    }

    public function test_javascript_group_url_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->from(route('admin.contact.edit'))
            ->put(route('admin.contact.update'), [
                'telegram' => [
                    ['title' => 'مجموعة خطرة', 'url' => 'javascript:alert(1)'],
                ],
            ]);

        $response->assertRedirect(route('admin.contact.edit'));
        $response->assertSessionHasErrors(['telegram.0.url' => 'رابط مجموعة تيليجرام غير صحيح.']);
        $this->assertSame(0, ContactLink::query()->count());
    }

    public function test_http_group_url_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->from(route('admin.contact.edit'))
            ->put(route('admin.contact.update'), [
                'whatsapp_groups' => [
                    ['title' => 'مجموعة', 'url' => 'http://chat.whatsapp.com/InviteCode123'],
                ],
            ]);

        $response->assertRedirect(route('admin.contact.edit'));
        $response->assertSessionHasErrors(['whatsapp_groups.0.url' => 'رابط مجموعة واتساب يجب أن يبدأ بـ https://']);
        $this->assertSame(0, ContactLink::query()->count());
    }

    public function test_invalid_whatsapp_value_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->from(route('admin.contact.edit'))
            ->put(route('admin.contact.update'), [
                'whatsapp' => 'not-a-number',
            ]);

        $response->assertRedirect(route('admin.contact.edit'));
        $response->assertSessionHasErrors(['whatsapp' => 'أدخل رقم واتساب مع رمز الدولة أو رابط https://wa.me/.']);
        $this->assertSame(0, ContactLink::query()->count());
    }

    public function test_group_title_is_required_when_url_is_present(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->from(route('admin.contact.edit'))
            ->put(route('admin.contact.update'), [
                'telegram' => [
                    ['title' => '', 'url' => 'https://t.me/minhaty_daily'],
                ],
            ]);

        $response->assertRedirect(route('admin.contact.edit'));
        $response->assertSessionHasErrors(['telegram.0.title' => 'اسم مجموعة تيليجرام مطلوب.']);
        $this->assertSame(0, ContactLink::query()->count());
    }

    public function test_saved_whatsapp_number_is_used_for_application_redirect(): void
    {
        config(['site.whatsapp' => '970599000111']);
        ContactLink::factory()->whatsapp('970599888777')->create();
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
        $this->assertStringStartsWith('https://wa.me/970599888777', (string) $response->headers->get('Location'));
    }

    public function test_sitemap_includes_about_and_contact_pages(): void
    {
        $response = $this->get(route('sitemap'));

        $response->assertOk();
        $response->assertSee(route('about'), false);
        $response->assertSee(route('contact'), false);
    }
}
