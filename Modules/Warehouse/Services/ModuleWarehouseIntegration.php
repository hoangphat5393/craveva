<?php

declare(strict_types=1);

namespace Modules\Warehouse\Services;

use App\Contracts\WarehouseIntegrationContract;
use App\Models\CreditNote;
use App\Models\CreditNoteItem;
use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Modules\Warehouse\Entities\Warehouse;
use Modules\Warehouse\Imports\WarehouseImport;

class ModuleWarehouseIntegration implements WarehouseIntegrationContract
{
    public function isInvoiceStockEnabled(?int $companyId = null): bool
    {
        return app(InvoiceWarehouseStockService::class)->isEnabled($companyId);
    }

    public function validateInvoiceHasResolvableWarehouse(Request $request): bool
    {
        return app(InvoiceWarehouseStockService::class)->validateRequestHasResolvableWarehouse($request);
    }

    public function validateInvoiceLinesAgainstWarehouse(Request $request, ?int $excludeInvoiceId = null): array
    {
        return app(InvoiceWarehouseStockService::class)->validateRequestLinesAgainstWarehouse($request, $excludeInvoiceId);
    }

    public function salesOutboundMode(?int $companyId = null): string
    {
        return app(WarehouseFlowConfigService::class)->salesOutboundMode($companyId);
    }

    public function syncInvoiceStock(?Invoice $invoice): void
    {
        if ($invoice === null) {
            return;
        }

        app(InvoiceWarehouseStockService::class)->syncInvoiceStock($invoice);
    }

    public function reverseAllInvoiceStockPostings(Invoice $invoice): void
    {
        app(InvoiceWarehouseStockService::class)->reverseAllPostings($invoice);
    }

    public function orderCompletionBlockingMessage(Order $order): ?string
    {
        return app(OrderCompletionShippedSalesDoGate::class)->blockingMessage($order);
    }

    public function reverseInboundForCreditNote(CreditNote $creditNote): void
    {
        app(CreditNoteWarehouseStockService::class)->reverseInboundForCreditNote($creditNote);
    }

    public function postInboundForCreditNoteItem(CreditNoteItem $item): void
    {
        app(CreditNoteWarehouseStockService::class)->postInboundForCreditNoteItem($item);
    }

    public function assertAiOrderWebhookStockAllowsOrder(
        int $companyId,
        array $items,
        array $warehouseIds,
        bool $skipPayloadStockCheck
    ): void {
        if (app(WarehouseFlowConfigService::class)->aiOrderWebhookCheckStock($companyId) && ! $skipPayloadStockCheck) {
            app(WarehouseAvailabilityService::class)->validateAiOrderWebhookItems($companyId, $items, $warehouseIds);
        }
    }

    public function getActiveWarehousesForCompany(int $companyId): Collection
    {
        if (! Schema::hasTable('warehouses')) {
            return collect();
        }

        return Warehouse::where('company_id', $companyId)
            ->where('status', 'active')
            ->get();
    }

    public function resolveWarehouseIdByCodeOrName(int $companyId, string $code, string $name): ?int
    {
        if ($companyId < 1 || ! Schema::hasTable('warehouses')) {
            return null;
        }

        $code = trim($code);
        $name = trim($name);

        if ($code === '' && $name === '') {
            return null;
        }

        $query = Warehouse::query()->where('company_id', $companyId);

        if ($code !== '') {
            $warehouse = (clone $query)->where('code', $code)->first();
            if ($warehouse) {
                return (int) $warehouse->id;
            }
        }

        if ($name !== '') {
            $warehouse = (clone $query)->where('name', $name)->first();
            if ($warehouse) {
                return (int) $warehouse->id;
            }
        }

        return null;
    }

    public function sellableUnits(int $companyId, int $productId, bool $forSaleOnly = true): array
    {
        if (! Schema::hasTable('product_unit_conversions')) {
            return [];
        }

        return app(ProductSellableUnitsService::class)->sellableUnits($companyId, $productId, $forSaleOnly);
    }

    public function resolveSellingUnitPrice(int $companyId, int $productId, ?int $unitId): ?float
    {
        return app(ProductUnitPriceResolver::class)->resolveSellingPrice($companyId, $productId, $unitId);
    }

    public function resolvePurchaseUnitPrice(int $companyId, int $productId, ?int $unitId): ?float
    {
        return app(ProductUnitPriceResolver::class)->resolvePurchasePrice($companyId, $productId, $unitId);
    }

    public function productUnitQuantityHint(
        int $companyId,
        int $productId,
        float $quantity,
        ?int $unitId = null
    ): ?string {
        return app(ProductUnitQuantityHintService::class)->hint($companyId, $productId, $quantity, $unitId);
    }

    public function warehouseImportClass(): ?string
    {
        return WarehouseImport::class;
    }
}
