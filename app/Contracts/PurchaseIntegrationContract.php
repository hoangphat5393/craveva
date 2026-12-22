<?php

declare(strict_types=1);

namespace App\Contracts;

use Illuminate\Support\Collection;

interface PurchaseIntegrationContract
{
    /**
     * Whether the current user can create a Sales Delivery Order (requires Purchase module + permission).
     */
    public function canCreateSalesDo(): bool;

    /**
     * Load prefill payload for creating an invoice from a shipped/delivered Sales Delivery Order.
     *
     * @return array{
     *     order_id: int,
     *     source_no: string,
     *     lines: Collection<int, array{
     *         product_id: int,
     *         quantity: float,
     *         unit_price: float,
     *         item_name: string,
     *         item_summary: string
     *     }>,
     *     client: mixed,
     *     project: mixed
     * }|null
     */
    public function getShippedSalesDoPrefill(int $salesDoId): ?array;

    /**
     * Return total net stock adjustment quantity for a product in the Purchase inventory ledger.
     */
    public function getNetStockAdjustmentForProduct(int $productId): float;

    /**
     * Return product IDs whose invoiced quantity exceeds shipped & uninvoiced Sales DO quantity.
     *
     * @param  array<int, mixed>  $productIds
     * @param  array<int, mixed>  $quantities
     * @return array<int, mixed>
     */
    public function getOverInvoicedSalesDoProducts(
        int $companyId,
        int $orderId,
        array $productIds,
        array $quantities
    ): array;

    /**
     * Check whether an order has a shipped/delivered Sales Delivery Order.
     * Returns null when the Purchase Sales DO table is unavailable (do not block).
     */
    public function hasShippedSalesDoForOrder(int $companyId, int $orderId): ?bool;

    /**
     * Fetch products for the invoice committed-stock modal.
     *
     * @param  array<int, mixed>  $productIds
     * @return Collection<int, mixed>
     */
    public function getProductsByIds(array $productIds): Collection;

    /**
     * Return the InventoryImport FQCN when the Purchase module is installed, or null otherwise.
     */
    public function inventoryImportClass(): ?string;
}
