<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\PricingResolverContract;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class DefaultPricingResolver implements PricingResolverContract
{
    public function isEnabledForCurrentTenant(): bool
    {
        return false;
    }

    public function resolveUnitPrice(int $productId, int $clientId, float $quantity, float $fallbackPrice): float
    {
        return $fallbackPrice;
    }

    public function getClientPricingSummary(
        int $clientId,
        int $companyId,
        ?int $pricingTierId,
        bool $includeContracts,
        string $today
    ): array {
        return [
            'pricingTier' => null,
            'contractPricingRows' => collect(),
            'contractPricingTotal' => 0,
            'contractPricingActiveTotal' => 0,
        ];
    }

    public function applyClientListQuery(
        Builder $query,
        ?int $companyId,
        string $today,
        bool $includeContractStatus = true
    ): Builder {
        $query->addSelect(DB::raw('NULL as pricing_tier_name'));

        if ($includeContractStatus) {
            $query->addSelect(DB::raw('0 as contract_pricing_active'));
        }

        return $query;
    }
}
