<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SiteBrandTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_homepage_shows_minhaty_brand_and_packages(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('minhaty', false);
        $response->assertSee('منحتي', false);
        $response->assertSee('الباقة الأساسية', false);
        $response->assertSee('الباقة المتوسطة', false);
        $response->assertSee('الباقة الشاملة', false);
        $response->assertSee('يُحدد عند التواصل', false);
        $response->assertDontSee('منصة منحة', false);
    }
}
