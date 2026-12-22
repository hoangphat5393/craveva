<?php

declare(strict_types=1);

namespace Modules\Purchase\Services;

use App\Contracts\PurchaseIntegrationContract;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Modules\Purchase\Entities\PurchaseManagementSetting;
use Modules\Purchase\Entities\PurchaseProduct;
use Modules\Purchase\Entities\PurchaseStockAdjustment;
use Modules\Purchase\Entities\SalesDo;
use Modules\Purchase\Imports\InventoryImport;
use Modules\Purchase\Support\FlowPermission;
use Modules\Purchase\Support\SalesDoRuntime;

class ModulePurchaseIntegration implements PurchaseIntegrationContract
{
    public function canCreateSalesDo(): bool
    {
        return FlowPermission::allowsAlias('sales_do.create')
            && in_array(PurchaseManagementSetting::MODULE_NAME, user_modules(), true);
    }

    public function getShippedSalesDoPrefill(int $salesDoId): ?array
    {
        if ($salesDoId < 1 || ! module_enabled('Purchase') || ! in_array('purchase', user_modules(), true)) {
            return null;
        }

        $salesDo = SalesDo::with(['order.client.clientDetails', 'order.project', 'items.orderItem'])
            ->find($salesDoId);

        if (! $salesDo || ! in_array($salesDo->status, ['shipped', 'delivered'], true)) {
            return null;
        }

        $groupedLines = $salesDo->items
            ->reduce(function (array $carry, $line): array {
                $productId = (int) ($line->orderItem?->product_id ?: $line->product_id);
                $qty = (float) $line->quantity_shipped;

                if ($productId < 1 || $qty <= 0) {
                    return $carry;
                }

                if (! isset($carry[$productId])) {
                    $carry[$productId] = [
                        'product_id' => $productId,
                        'quantity' => 0.0,
                        'unit_price' => (float) ($line->orderItem?->unit_price ?: 0),
                        'item_name' => (string) ($line->orderItem?->item_name ?: ''),
                        'item_summary' => (string) ($line->orderItem?->item_summary ?: ''),
                    ];
                }

                $carry[$productId]['quantity'] += $qty;

                return $carry;
            }, []);

        return [
            'order_id' => (int) ($salesDo->order_id ?: 0),
            'source_no' => $salesDo->do_number ?: ('#'.$salesDo->id),
            'lines' => collect(array_values($groupedLines)),
            'client' => $salesDo->order?->client,
            'project' => $salesDo->order?->project,
        ];
    }

    public function getNetStockAdjustmentForProduct(int $productId): float
    {
        return (float) PurchaseStockAdjustment::where('product_id', $productId)->sum('net_quantity');
    }

    public function getOverInvoicedSalesDoProducts(
        int $companyId,
        int $orderId,
        array $productIds,
        array $quantities
    ): array {
        return app(SalesDoInvoiceGuardService::class)->exceededProducts(
            $companyId,
            $orderId,
            $productIds,
            $quantities
        );
    }

    public function hasShippedSalesDoForOrder(int $companyId, int $orderId): ?bool
    {
        if (! Schema::hasTable(SalesDoRuntime::headerTable())) {
            return null;
        }

        $salesDoHeaderModelClass = SalesDoRuntime::headerModelClass();

        return $salesDoHeaderModelClass::query()
            ->where('company_id', $companyId)
            ->where('order_id', $orderId)
            ->whereIn('status', ['shipped', 'delivered'])
            ->exists();
    }

    public function getProductsByIds(array $productIds): Collection
    {
        if ($productIds === []) {
            return collect();
        }

        return PurchaseProduct::whereIn('id', $productIds)->get();
    }

    public function inventoryImportClass(): ?string
    {
        return InventoryImport::class;
    }
}
