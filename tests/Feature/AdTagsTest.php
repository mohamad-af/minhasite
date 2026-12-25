<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdTagsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_homepage_includes_public_ad_tags(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('12569664', false);
        $response->assertSee('https://n6wxm.com/vignette.min.js', false);
        $response->assertSee('12569663', false);
        $response->assertSee('https://nap5k.com/tag.min.js', false);
        $response->assertSee('https://5gvci.com/act/files/tag.min.js?z=12569662', false);
        $response->assertSee('12569661', false);
        $response->assertSee('https://al5sm.com/tag.min.js', false);
        $response->assertDontSee('https://uplcm.com/4/12569665', false);
    }

    public function test_admin_login_does_not_include_ad_tags(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertOk();
        $response->assertDontSee('12569664', false);
        $response->assertDontSee('12569663', false);
        $response->assertDontSee('12569662', false);
        $response->assertDontSee('12569661', false);
    }

    public function test_service_worker_file_is_available_for_push_ads(): void
    {
        $this->assertFileExists(public_path('sw.js'));
        $this->assertStringContainsString('12569662', (string) file_get_contents(public_path('sw.js')));
        $this->assertStringContainsString('3nbf4.com', (string) file_get_contents(public_path('sw.js')));
    }
}
