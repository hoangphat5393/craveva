<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ProjectRoadmapVueTest extends TestCase
{
    public function test_projectroadmap_routes_exist(): void
    {
        $this->assertTrue(Route::has('projectroadmap.index'));
        $this->assertTrue(Route::has('projectroadmap.show'));
    }

    public function test_projectroadmap_vue_flag_can_be_toggled_for_rollback(): void
    {
        $this->assertFalse(config('ui.vue_modules.projectroadmap'));

        config()->set('ui.vue_modules.projectroadmap', true);
        $this->assertTrue(config('ui.vue_modules.projectroadmap'));

        config()->set('ui.vue_modules.projectroadmap', false);
        $this->assertFalse(config('ui.vue_modules.projectroadmap'));
    }

    public function test_projectroadmap_index_requires_authentication(): void
    {
        $response = $this->get('/account/projectroadmap');

        $response->assertRedirect();
    }
}
