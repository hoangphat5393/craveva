<?php

declare(strict_types=1);

namespace App\Services\Estimates;

use App\Contracts\ProductionIntegrationContract;

final class EstimateProductionBomCopier
{
    public static function moduleAvailable(): bool
    {
        return app(ProductionIntegrationContract::class)->isBomModuleAvailable();
    }

    /**
     * @return array{error: string|null, lines: list<array<string, mixed>>}
     */
    public function linesForEstimateForm(int $productionBomId, int $companyId): array
    {
        return app(ProductionIntegrationContract::class)->getBomLinesForEstimateForm($productionBomId, $companyId);
    }
}
