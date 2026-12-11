<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class SiteBrandTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_has_icon_only_branding_and_an_accessible_name(): void
    {
        $this->get(route('home'))->assertOk()
            ->assertSee('data-brand-style="mark"', false)
            ->assertSee('aria-label="Dinh dưỡng Việt"', false)
            ->assertSee('images/brand/dinh-duong-viet.svg')
            ->assertDontSee('class="site-brand-name"', false);
    }

    public function test_catalog_uses_only_the_logo_in_navigation(): void
    {
        $response = $this->get(route('dishes.index'))->assertOk();
        $navigation = str($response->getContent())->after('<nav ')->before('</nav>')->toString();

        self::assertStringContainsString('data-brand-style="mark"', $navigation);
        self::assertStringContainsString('aria-label="Dinh dưỡng Việt"', $navigation);
        self::assertStringNotContainsString('class="site-brand-name"', $navigation);
    }

    public function test_sign_in_keeps_the_name_alongside_the_icon(): void
    {
        $this->get(route('login'))->assertOk()
            ->assertSee('data-brand-style="lockup"', false)
            ->assertSee('class="site-brand-name"', false)
            ->assertSee('images/brand/dinh-duong-viet.svg');
    }

    public function test_enlarged_navigation_style_is_only_applied_on_home(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('site-nav--home', false);
        $this->get(route('dishes.index'))->assertOk()->assertDontSee('site-nav--home', false);
    }
}
