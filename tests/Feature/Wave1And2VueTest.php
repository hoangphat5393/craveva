<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class Wave1And2VueTest extends TestCase
{
    public function test_wave_1_and_2_routes_exist(): void
    {
        $this->assertTrue(Route::has('qrcode.index'));
        $this->assertTrue(Route::has('products.index'));
        $this->assertTrue(Route::has('pricing.tiers.index'));
    }

    public function test_wave_1_and_2_vue_flags_default_to_false_and_toggle_cleanly(): void
    {
        foreach (['projectroadmap', 'qrcode', 'client', 'product', 'pricing'] as $module) {
            $this->assertFalse(config("ui.vue_modules.{$module}"));

            config()->set("ui.vue_modules.{$module}", true);
            $this->assertTrue(config("ui.vue_modules.{$module}"));

            config()->set("ui.vue_modules.{$module}", false);
            $this->assertFalse(config("ui.vue_modules.{$module}"));
        }
    }

    public function test_wave_1_and_2_endpoints_require_authentication(): void
    {
        $this->get('/account/qrcode')->assertRedirect();
        $this->get('/account/products')->assertRedirect();
        $this->get('/account/pricing/tiers')->assertRedirect();
    }
}
