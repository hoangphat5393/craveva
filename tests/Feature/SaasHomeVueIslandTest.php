<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SaasHomeVueIslandTest extends TestCase
{
    public function test_wave_s1_public_saas_spa_routes_and_components_exist(): void
    {
        $this->assertTrue(Route::has('front.home'));
        $this->assertTrue(Route::has('front.feature'));
        $this->assertTrue(Route::has('front.pricing'));
        $this->assertTrue(Route::has('front.contact'));

        $this->assertFileExists(resource_path('views/layouts/saas-vue.blade.php'));
        $this->assertFileExists(resource_path('js/vue/Layouts/SaasLayout.vue'));
        $this->assertFileExists(resource_path('js/vue/Pages/Saas/Home.vue'));
        $this->assertFileExists(resource_path('js/vue/Pages/Saas/Features.vue'));
        $this->assertFileExists(resource_path('js/vue/Pages/Saas/Pricing.vue'));
        $this->assertFileExists(resource_path('js/vue/Pages/Saas/Contact.vue'));
        $this->assertFileExists(resource_path('js/vue/Pages/Saas/FooterPage.vue'));
    }
}
