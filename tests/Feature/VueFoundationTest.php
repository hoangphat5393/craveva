<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Http\Middleware\Authenticate;
use App\Http\Middleware\EmailVerified;
use App\Http\Middleware\MultiCompanySelect;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class VueFoundationTest extends TestCase
{
    public function test_vue_feature_flags_default_to_false(): void
    {
        $flags = config('ui.vue_modules');

        $this->assertIsArray($flags);
        $this->assertFalse($flags['projectroadmap']);
        $this->assertFalse($flags['purchase']);
        $this->assertFalse($flags['production']);
    }

    public function test_vue_healthcheck_requires_authentication(): void
    {
        $response = $this->get('/account/vue-healthcheck');

        $response->assertRedirect();
    }

    public function test_authenticated_user_can_view_vue_healthcheck_inertia_page(): void
    {
        $response = $this->withoutMiddleware([
            Authenticate::class,
            MultiCompanySelect::class,
            EmailVerified::class,
        ])->get('/account/vue-healthcheck');

        $response->assertSuccessful();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('HealthCheck')
            ->has('appName')
            ->has('laravelVersion')
            ->has('vueModules')
        );
    }
}
