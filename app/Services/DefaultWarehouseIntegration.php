<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\WarehouseIntegrationContract;
use App\Models\CreditNote;
use App\Models\CreditNoteItem;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class DefaultWarehouseIntegration implements WarehouseIntegrationContract
{
    public function isInvoiceStockEnabled(?int $companyId = null): bool
    {
        return false;
    }

    public function validateInvoiceHasResolvableWarehouse(Request $request): bool
    {
        return true;
    }

    public function validateInvoiceLinesAgainstWarehouse(Request $request, ?int $excludeInvoiceId = null): array
    {
        return [];
    }

    public function salesOutboundMode(?int $companyId = null): string
    {
        return 'invoice';
    }

    public function syncInvoiceStock(?Invoice $invoice): void {}

    public function reverseAllInvoiceStockPostings(Invoice $invoice): void {}

    public function orderCompletionBlockingMessage(Order $order): ?string
    {
        return null;
    }

    public function reverseInboundForCreditNote(CreditNote $creditNote): void {}

    public function postInboundForCreditNoteItem(CreditNoteItem $item): void {}

    public function assertAiOrderWebhookStockAllowsOrder(
        int $companyId,
        array $items,
        array $warehouseIds,
        bool $skipPayloadStockCheck
    ): void {}

    public function getActiveWarehousesForCompany(int $companyId): Collection
    {
        return collect();
    }

    public function resolveWarehouseIdByCodeOrName(int $companyId, string $code, string $name): ?int
    {
        return null;
    }

    public function sellableUnits(int $companyId, int $productId, bool $forSaleOnly = true): array
    {
        return [];
    }

    public function resolveSellingUnitPrice(int $companyId, int $productId, ?int $unitId): ?float
    {
        $product = Product::find($productId);

        return $product !== null && $product->price !== null ? (float) $product->price : null;
    }

    public function resolvePurchaseUnitPrice(int $companyId, int $productId, ?int $unitId): ?float
    {
        $product = Product::find($productId);

        return $product !== null && $product->purchase_price !== null ? (float) $product->purchase_price : null;
    }

    public function productUnitQuantityHint(
        int $companyId,
        int $productId,
        float $quantity,
        ?int $unitId = null
    ): ?string {
        return null;
    }

    public function warehouseImportClass(): ?string
    {
        return null;
    }
}
