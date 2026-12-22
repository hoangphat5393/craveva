<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Contracts\PricingResolverContract;
use App\Services\DefaultPricingResolver;
use Mockery;
use Modules\Pricing\Services\ModulePricingResolver;
use Modules\Pricing\Services\PricingService;
use Tests\TestCase;

class PricingResolverDecouplingTest extends TestCase
{
    public function test_default_pricing_resolver_returns_fallback_price_and_empty_summary(): void
    {
        $resolver = new DefaultPricingResolver;

        $this->assertFalse($resolver->isEnabledForCurrentTenant());
        $this->assertSame(125.5, $resolver->resolveUnitPrice(1, 2, 3, 125.5));

        $summary = $resolver->getClientPricingSummary(2, 1, 5, true, '2026-12-22');
        $this->assertNull($summary['pricingTier']);
        $this->assertCount(0, $summary['contractPricingRows']);
        $this->assertSame(0, $summary['contractPricingTotal']);
        $this->assertSame(0, $summary['contractPricingActiveTotal']);
    }

    public function test_module_pricing_resolver_falls_back_when_tenant_lacks_pricing_module(): void
    {
        $pricingService = Mockery::mock(PricingService::class);
        $pricingService->shouldNotReceive('calculate');

        $resolver = new class($pricingService) extends ModulePricingResolver
        {
            public function isEnabledForCurrentTenant(): bool
            {
                return false;
            }
        };

        $this->assertSame(99.0, $resolver->resolveUnitPrice(10, 20, 5, 99.0));
    }

    public function test_module_pricing_resolver_delegates_to_pricing_service_when_enabled(): void
    {
        $pricingService = Mockery::mock(PricingService::class);
        $pricingService->shouldReceive('calculate')
            ->once()
            ->with(10, 20, 5)
            ->andReturn(['price' => 400.0, 'unit_price' => 80.0]);

        $resolver = new class($pricingService) extends ModulePricingResolver
        {
            public function isEnabledForCurrentTenant(): bool
            {
                return true;
            }
        };

        $this->assertSame(80.0, $resolver->resolveUnitPrice(10, 20, 5.0, 100.0));
    }

    public function test_container_resolves_pricing_resolver_contract(): void
    {
        $resolved = app(PricingResolverContract::class);

        $this->assertInstanceOf(PricingResolverContract::class, $resolved);
    }
}
