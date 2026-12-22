<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ClientVueTest extends TestCase
{
    public function test_client_routes_exist(): void
    {
        $this->assertTrue(Route::has('clients.index'));
        $this->assertTrue(Route::has('clients.show'));
    }

    public function test_client_vue_flag_can_be_toggled_for_rollback(): void
    {
        $this->assertFalse(config('ui.vue_modules.client'));

        config()->set('ui.vue_modules.client', true);
        $this->assertTrue(config('ui.vue_modules.client'));

        config()->set('ui.vue_modules.client', false);
        $this->assertFalse(config('ui.vue_modules.client'));
    }

    public function test_client_index_requires_authentication(): void
    {
        $response = $this->get('/account/clients');

        $response->assertRedirect();
    }
}
