<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\ProductionIntegrationContract;
use Illuminate\Database\Eloquent\Collection;

class DefaultProductionIntegration implements ProductionIntegrationContract
{
    public function isTenantAllowed(): bool
    {
        return false;
    }

    public function isEnabledForCompanyId(int $companyId): bool
    {
        return false;
    }

    public function getPostedBatchOutputsForCompany(int $companyId): Collection
    {
        return new Collection;
    }

    public function isBomModuleAvailable(): bool
    {
        return false;
    }

    public function getBomsForEstimateForm(int $companyId): Collection
    {
        return new Collection;
    }

    public function getBomLinesForEstimateForm(int $productionBomId, int $companyId): array
    {
        return [
            'error' => __('modules.estimates.productionBomModuleUnavailable'),
            'lines' => [],
        ];
    }
}
