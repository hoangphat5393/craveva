<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class Wave4VueTest extends TestCase
{
    public function test_wave_4_routes_exist(): void
    {
        $this->assertTrue(Route::has('warehouse.index'));
        $this->assertTrue(Route::has('orders.index'));
        $this->assertTrue(Route::has('invoices.index'));
    }

    public function test_wave_4_vue_flags_default_to_false_and_toggle_cleanly(): void
    {
        foreach (['warehouse', 'orders', 'invoices'] as $module) {
            $this->assertFalse(config("ui.vue_modules.{$module}"));

            config()->set("ui.vue_modules.{$module}", true);
            $this->assertTrue(config("ui.vue_modules.{$module}"));

            config()->set("ui.vue_modules.{$module}", false);
            $this->assertFalse(config("ui.vue_modules.{$module}"));
        }
    }

    public function test_wave_4_endpoints_require_authentication(): void
    {
        $this->get('/account/warehouse')->assertRedirect();
        $this->get('/account/orders')->assertRedirect();
        $this->get('/account/invoices')->assertRedirect();
    }
}
