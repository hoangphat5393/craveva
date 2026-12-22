<?php

declare(strict_types=1);

namespace Modules\Production\Services;

use App\Contracts\ProductionIntegrationContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Schema;
use Modules\Production\Entities\ProductionBatchOutput;
use Modules\Production\Entities\ProductionBom;
use Modules\Production\Support\ProductionBomLineCostCalculator;
use Modules\Production\Support\ProductionTenantAccess;

class ModuleProductionIntegration implements ProductionIntegrationContract
{
    public function isTenantAllowed(): bool
    {
        return ProductionTenantAccess::tenantMayUseProduction();
    }

    public function isEnabledForCompanyId(int $companyId): bool
    {
        return ProductionTenantAccess::productionEnabledForCompanyId($companyId);
    }

    public function getPostedBatchOutputsForCompany(int $companyId): Collection
    {
        if (! Schema::hasTable('production_batch_outputs')) {
            return new Collection;
        }

        return ProductionBatchOutput::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->whereNotNull('posted_at')
            ->orderBy('id')
            ->get();
    }

    public function isBomModuleAvailable(): bool
    {
        return Schema::hasTable('production_boms')
            && Schema::hasTable('production_bom_items');
    }

    public function getBomsForEstimateForm(int $companyId): Collection
    {
        if (! $this->isBomModuleAvailable()) {
            return new Collection;
        }

        return ProductionBom::query()
            ->with('outputProduct')
            ->where('company_id', $companyId)
            ->orderByDesc('id')
            ->get();
    }

    public function getBomLinesForEstimateForm(int $productionBomId, int $companyId): array
    {
        if (! $this->isBomModuleAvailable()) {
            return ['error' => __('modules.estimates.productionBomModuleUnavailable'), 'lines' => []];
        }

        $bom = ProductionBom::query()
            ->with(['items.componentProduct.unit'])
            ->where('company_id', $companyId)
            ->find($productionBomId);

        if ($bom === null) {
            return ['error' => __('messages.itemNotFound'), 'lines' => []];
        }

        $lines = [];
        $costCalculator = app(ProductionBomLineCostCalculator::class);

        foreach ($bom->items as $item) {
            $product = $item->componentProduct;
            $quantity = round((float) $item->quantity, 4);

            if ($quantity <= 0) {
                continue;
            }

            $unitId = $item->unit_id !== null
                ? (int) $item->unit_id
                : ($product?->unit_id !== null ? (int) $product->unit_id : null);

            $costs = $costCalculator->lineCostFromInput([
                'component_product_id' => $item->component_product_id,
                'unit_id' => $unitId,
                'quantity' => $quantity,
                'waste_percent' => $item->waste_percent ?? 0,
            ], $companyId, $unitId);

            $unitCost = $costs['unit_cost'] !== null ? round((float) $costs['unit_cost'], 4) : 0.0;

            $materialName = trim((string) ($product?->name ?? ''));

            if ($materialName === '') {
                continue;
            }

            $lines[] = [
                'id' => null,
                'product_id' => $product?->id,
                'material_name' => $materialName,
                'quantity' => $quantity,
                'unit_id' => $unitId,
                'unit_cost' => $unitCost,
                'line_total' => round($quantity * $unitCost, 4),
                'notes' => null,
            ];
        }

        if ($lines === []) {
            return ['error' => __('modules.estimates.productionBomNoLines'), 'lines' => []];
        }

        return ['error' => null, 'lines' => $lines];
    }
}
