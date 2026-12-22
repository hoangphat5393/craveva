<?php

declare(strict_types=1);

namespace App\Contracts;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

interface PricingResolverContract
{
    /**
     * Whether the Pricing module is enabled for the active tenant/user package.
     */
    public function isEnabledForCurrentTenant(): bool;

    /**
     * Resolve effective unit price for a product/client/quantity, falling back to $fallbackPrice.
     */
    public function resolveUnitPrice(int $productId, int $clientId, float $quantity, float $fallbackPrice): float;

    /**
     * Load pricing tier and contract pricing summary for a client detail tab.
     *
     * @return array{
     *     pricingTier: mixed,
     *     contractPricingRows: Collection<int, mixed>,
     *     contractPricingTotal: int,
     *     contractPricingActiveTotal: int
     * }
     */
    public function getClientPricingSummary(
        int $clientId,
        int $companyId,
        ?int $pricingTierId,
        bool $includeContracts,
        string $today
    ): array;

    /**
     * Apply optional pricing_tiers join and contract_pricing_active subquery to a client listing query.
     */
    public function applyClientListQuery(
        Builder $query,
        ?int $companyId,
        string $today,
        bool $includeContractStatus = true
    ): Builder;
}
