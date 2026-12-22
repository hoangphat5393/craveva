<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\PurchaseIntegrationContract;
use App\Models\Product;
use Illuminate\Support\Collection;

class DefaultPurchaseIntegration implements PurchaseIntegrationContract
{
    public function canCreateSalesDo(): bool
    {
        return false;
    }

    public function getShippedSalesDoPrefill(int $salesDoId): ?array
    {
        return null;
    }

    public function getNetStockAdjustmentForProduct(int $productId): float
    {
        return 0.0;
    }

    public function getOverInvoicedSalesDoProducts(
        int $companyId,
        int $orderId,
        array $productIds,
        array $quantities
    ): array {
        return [];
    }

    public function hasShippedSalesDoForOrder(int $companyId, int $orderId): ?bool
    {
        return null;
    }

    public function getProductsByIds(array $productIds): Collection
    {
        if ($productIds === []) {
            return collect();
        }

        return Product::whereIn('id', $productIds)->get();
    }

    public function inventoryImportClass(): ?string
    {
        return null;
    }
}
