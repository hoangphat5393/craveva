<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class Wave5VueTest extends TestCase
{
    public function test_wave_5_routes_exist(): void
    {
        $this->assertTrue(Route::has('deals.index'));
        $this->assertTrue(Route::has('estimates.index'));
        $this->assertTrue(Route::has('projects.index'));
        $this->assertTrue(Route::has('tasks.index'));
    }

    public function test_wave_5_vue_flags_default_to_false_and_toggle_cleanly(): void
    {
        foreach (['deals', 'estimates', 'projects', 'tasks'] as $module) {
            $this->assertFalse(config("ui.vue_modules.{$module}"));

            config()->set("ui.vue_modules.{$module}", true);
            $this->assertTrue(config("ui.vue_modules.{$module}"));

            config()->set("ui.vue_modules.{$module}", false);
            $this->assertFalse(config("ui.vue_modules.{$module}"));
        }
    }

    public function test_wave_5_endpoints_require_authentication(): void
    {
        $this->get('/account/deals')->assertRedirect();
        $this->get('/account/estimates')->assertRedirect();
        $this->get('/account/projects')->assertRedirect();
        $this->get('/account/tasks')->assertRedirect();
    }
}
