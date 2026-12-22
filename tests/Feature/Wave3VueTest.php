<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class Wave3VueTest extends TestCase
{
    public function test_wave_3_routes_exist(): void
    {
        $this->assertTrue(Route::has('purchase-order.index'));
        $this->assertTrue(Route::has('production.orders.index'));
    }

    public function test_wave_3_vue_flags_default_to_false_and_toggle_cleanly(): void
    {
        foreach (['purchase', 'production'] as $module) {
            $this->assertFalse(config("ui.vue_modules.{$module}"));

            config()->set("ui.vue_modules.{$module}", true);
            $this->assertTrue(config("ui.vue_modules.{$module}"));

            config()->set("ui.vue_modules.{$module}", false);
            $this->assertFalse(config("ui.vue_modules.{$module}"));
        }
    }

    public function test_wave_3_endpoints_require_authentication(): void
    {
        if (! Schema::hasTable('purchase_settings')) {
            Schema::create('purchase_settings', function ($table): void {
                $table->increments('id');
                $table->unsignedInteger('company_id')->nullable();
                $table->timestamps();
            });
        }

        $this->get('/account/purchase-order')->assertRedirect();
        $this->get('/account/production/orders')->assertRedirect();
    }
}
