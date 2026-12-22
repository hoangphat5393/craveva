<?php

declare(strict_types=1);

namespace Modules\Pricing\Services;

use App\Contracts\PricingResolverContract;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Modules\Pricing\Entities\ClientProductPricing;
use Modules\Pricing\Entities\PricingTier;

class ModulePricingResolver implements PricingResolverContract
{
    public function __construct(
        private readonly PricingService $pricingService,
    ) {}

    public function isEnabledForCurrentTenant(): bool
    {
        if (function_exists('module_enabled') && ! module_enabled('Pricing')) {
            return false;
        }

        if (! function_exists('user_modules')) {
            return false;
        }

        $modules = array_map('strtolower', (array) (user_modules() ?? []));

        return in_array('pricing', $modules, true);
    }

    public function resolveUnitPrice(int $productId, int $clientId, float $quantity, float $fallbackPrice): float
    {
        if (! $this->isEnabledForCurrentTenant()) {
            return $fallbackPrice;
        }

        try {
            $intQuantity = max(1, (int) round($quantity));
            $calculated = $this->pricingService->calculate($productId, $clientId, $intQuantity);

            if (isset($calculated['price']) && $intQuantity > 0) {
                return (float) ($calculated['price'] / $intQuantity);
            }

            if (isset($calculated['unit_price'])) {
                return (float) $calculated['unit_price'];
            }
        } catch (\Throwable) {
            // Fall back to base product price when pricing lookup fails.
        }

        return $fallbackPrice;
    }

    public function getClientPricingSummary(
        int $clientId,
        int $companyId,
        ?int $pricingTierId,
        bool $includeContracts,
        string $today
    ): array {
        $summary = [
            'pricingTier' => null,
            'contractPricingRows' => collect(),
            'contractPricingTotal' => 0,
            'contractPricingActiveTotal' => 0,
        ];

        if (! $this->isEnabledForCurrentTenant()) {
            return $summary;
        }

        if ($pricingTierId !== null) {
            $summary['pricingTier'] = PricingTier::query()
                ->where('company_id', $companyId)
                ->find($pricingTierId);
        }

        if ($includeContracts) {
            $baseContractPricing = ClientProductPricing::query()
                ->with('product:id,name,sku')
                ->where('company_id', $companyId)
                ->where('client_id', $clientId);

            $summary['contractPricingTotal'] = (clone $baseContractPricing)->count();
            $summary['contractPricingActiveTotal'] = (clone $baseContractPricing)
                ->where('is_active', true)
                ->whereDate('start_date', '<=', $today)
                ->where(function ($query) use ($today): void {
                    $query->whereNull('end_date')
                        ->orWhereDate('end_date', '>=', $today);
                })
                ->count();
            $summary['contractPricingRows'] = (clone $baseContractPricing)
                ->latest('id')
                ->limit(10)
                ->get();
        }

        return $summary;
    }

    public function applyClientListQuery(
        Builder $query,
        ?int $companyId,
        string $today,
        bool $includeContractStatus = true
    ): Builder {
        if (! $this->isEnabledForCurrentTenant()) {
            $query->addSelect(DB::raw('NULL as pricing_tier_name'));

            if ($includeContractStatus) {
                $query->addSelect(DB::raw('0 as contract_pricing_active'));
            }

            return $query;
        }

        $query->leftJoin('pricing_tiers', 'client_details.pricing_tier_id', '=', 'pricing_tiers.id')
            ->addSelect('pricing_tiers.name as pricing_tier_name');

        if ($includeContractStatus) {
            $query->selectSub(function ($sub) use ($today, $companyId): void {
                $sub->from('client_product_pricing')
                    ->select(DB::raw('1'))
                    ->whereColumn('client_product_pricing.client_id', 'users.id')
                    ->where('client_product_pricing.company_id', $companyId)
                    ->where('client_product_pricing.is_active', true)
                    ->whereDate('client_product_pricing.start_date', '<=', $today)
                    ->where(function ($q) use ($today): void {
                        $q->whereNull('client_product_pricing.end_date')
                            ->orWhereDate('client_product_pricing.end_date', '>=', $today);
                    })
                    ->limit(1);
            }, 'contract_pricing_active');
        }

        return $query;
    }
}
