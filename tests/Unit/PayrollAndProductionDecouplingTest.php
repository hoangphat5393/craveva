<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Contracts\PayrollEmployeeContract;
use App\Contracts\ProductionIntegrationContract;
use App\Services\DefaultPayrollEmployeeService;
use App\Services\DefaultProductionIntegration;
use App\Services\Estimates\EstimateProductionBomCopier;
use Tests\TestCase;

class PayrollAndProductionDecouplingTest extends TestCase
{
    public function test_default_payroll_service_returns_empty_increments_and_fallback_currency(): void
    {
        $service = new DefaultPayrollEmployeeService;
        $result = $service->getEmployeeIncrementsAndCurrency(42, 7);

        $this->assertCount(0, $result['increments']);
        $this->assertSame(7, $result['currency']);
    }

    public function test_default_production_integration_returns_safe_fallbacks(): void
    {
        $service = new DefaultProductionIntegration;

        $this->assertFalse($service->isTenantAllowed());
        $this->assertFalse($service->isEnabledForCompanyId(1));
        $this->assertFalse($service->isBomModuleAvailable());
        $this->assertCount(0, $service->getBomsForEstimateForm(1));
        $this->assertCount(0, $service->getPostedBatchOutputsForCompany(1));

        $lines = $service->getBomLinesForEstimateForm(10, 1);
        $this->assertNotNull($lines['error']);
        $this->assertSame([], $lines['lines']);
    }

    public function test_container_resolves_payroll_and_production_contracts(): void
    {
        $this->assertInstanceOf(PayrollEmployeeContract::class, app(PayrollEmployeeContract::class));
        $this->assertInstanceOf(ProductionIntegrationContract::class, app(ProductionIntegrationContract::class));
    }

    public function test_estimate_production_bom_copier_delegates_to_contract(): void
    {
        $this->app->bind(ProductionIntegrationContract::class, DefaultProductionIntegration::class);

        $this->assertFalse(EstimateProductionBomCopier::moduleAvailable());

        $result = app(EstimateProductionBomCopier::class)->linesForEstimateForm(99, 1);
        $this->assertNotNull($result['error']);
        $this->assertSame([], $result['lines']);
    }
}
