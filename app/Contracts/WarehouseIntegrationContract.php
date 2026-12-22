<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Exceptions\WarehouseOperationException;
use App\Models\CreditNote;
use App\Models\CreditNoteItem;
use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

interface WarehouseIntegrationContract
{
    public function isInvoiceStockEnabled(?int $companyId = null): bool;

    public function validateInvoiceHasResolvableWarehouse(Request $request): bool;

    /**
     * @return array<int, mixed>
     */
    public function validateInvoiceLinesAgainstWarehouse(Request $request, ?int $excludeInvoiceId = null): array;

    public function salesOutboundMode(?int $companyId = null): string;

    public function syncInvoiceStock(?Invoice $invoice): void;

    public function reverseAllInvoiceStockPostings(Invoice $invoice): void;

    public function orderCompletionBlockingMessage(Order $order): ?string;

    public function reverseInboundForCreditNote(CreditNote $creditNote): void;

    public function postInboundForCreditNoteItem(CreditNoteItem $item): void;

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @param  array<int, int>  $warehouseIds
     *
     * @throws WarehouseOperationException
     */
    public function assertAiOrderWebhookStockAllowsOrder(
        int $companyId,
        array $items,
        array $warehouseIds,
        bool $skipPayloadStockCheck
    ): void;

    /**
     * @return Collection<int, mixed>
     */
    public function getActiveWarehousesForCompany(int $companyId): Collection;

    public function resolveWarehouseIdByCodeOrName(int $companyId, string $code, string $name): ?int;

    /**
     * @return list<array{unit_id:int, label:string, is_base:bool, factor_to_base:float}>
     */
    public function sellableUnits(int $companyId, int $productId, bool $forSaleOnly = true): array;

    public function resolveSellingUnitPrice(int $companyId, int $productId, ?int $unitId): ?float;

    public function resolvePurchaseUnitPrice(int $companyId, int $productId, ?int $unitId): ?float;

    public function productUnitQuantityHint(
        int $companyId,
        int $productId,
        float $quantity,
        ?int $unitId = null
    ): ?string;

    public function warehouseImportClass(): ?string;
}
