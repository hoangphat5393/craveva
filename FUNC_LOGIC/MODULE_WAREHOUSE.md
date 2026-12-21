---
type: module-spec
category: warehouse
tags: [func-logic, warehouse, purchase, production, sales, ai]
---

﻿# Warehouse Business Logic

Status: Audited (2026-12-21). Tài liệu này đã đối chiếu với source code `Modules/Warehouse/`.

## Module Metadata

- Module: Warehouse
- Alias: warehouse
- Provider: Modules\Warehouse\Providers\WarehouseServiceProvider
- Source root: Modules/Warehouse/

## Business Purpose

Quản lý warehouse, stock, batch, movement, transfer, reservation và flow setting theo công ty.

## Main Business Flow Draft

- Tạo warehouse và cấu hình flow theo công ty.
- Ghi nhận stock theo product/batch.
- Transfer/movement/reservation/posting phát sinh từ purchase, sales, production.

## Code Evidence

### Routes

- Modules/Warehouse/Routes/api.php
- Modules/Warehouse/Routes/web.php

### Route Entry Points Snapshot

- Modules/Warehouse/Routes/api.php:18 Route::get('warehouse/availability', [WarehouseAvailabilityController::class, 'show'])->name('warehouse.availability');
- Modules/Warehouse/Routes/web.php:23 Route::get('warehouse/{path?}', function (Request $request, ?string $path = null) {
- Modules/Warehouse/Routes/web.php:33 Route::get('warehouse-stock/{path?}', function (Request $request, ?string $path = null) {
- Modules/Warehouse/Routes/web.php:43 Route::get('warehouse-movements', function (Request $request) {
- Modules/Warehouse/Routes/web.php:49 Route::redirect('warehouse-transfer', '/account/warehouse-transfer', 301);
- Modules/Warehouse/Routes/web.php:57 Route::get('import', [WarehouseController::class, 'importWarehouse'])->name('warehouse.import');
- Modules/Warehouse/Routes/web.php:58 Route::post('import', [WarehouseController::class, 'importStore'])->name('warehouse.import.store');
- Modules/Warehouse/Routes/web.php:59 Route::post('import/process', [WarehouseController::class, 'importProcess'])->name('warehouse.import.process');
- Modules/Warehouse/Routes/web.php:62 Route::post('warehouse/update-order', [WarehouseController::class, 'updateOrder'])->name('warehouse.update-order');
- Modules/Warehouse/Routes/web.php:63 Route::post('warehouse/change-status', [WarehouseController::class, 'changeStatus'])->name('warehouse.change_status');
- Modules/Warehouse/Routes/web.php:64 Route::post('warehouse/apply-quick-action', [WarehouseController::class, 'applyQuickAction'])->name('warehouse.apply_quick_action');
- Modules/Warehouse/Routes/web.php:65 Route::get('warehouse/company-flow-settings', [WarehouseCompanyFlowSettingController::class, 'index'])
- Modules/Warehouse/Routes/web.php:67 Route::put('warehouse/company-flow-settings', [WarehouseCompanyFlowSettingController::class, 'update'])
- Modules/Warehouse/Routes/web.php:69 Route::resource('warehouse', WarehouseController::class)->names('warehouse');
- Modules/Warehouse/Routes/web.php:70 Route::get('warehouse-movements', [WarehouseMovementController::class, 'index'])->name('warehouse.movements.index');
- Modules/Warehouse/Routes/web.php:71 Route::get('warehouse-product-batches', [WarehouseProductBatchController::class, 'index'])->name('warehouse.product-batches.index');
- Modules/Warehouse/Routes/web.php:72 Route::get('warehouse-product-batches/{warehouseProductBatch}', [WarehouseProductBatchController::class, 'show'])->name('warehouse.product-batches.show');
- Modules/Warehouse/Routes/web.php:73 Route::resource('warehouse-stock', WarehouseStockController::class)->names('warehouse.stock');
- Modules/Warehouse/Routes/web.php:74 Route::get('warehouse-transfer', [WarehouseTransferController::class, 'create'])->name('warehouse.transfer.create');
- Modules/Warehouse/Routes/web.php:75 Route::post('warehouse-transfer', [WarehouseTransferController::class, 'store'])->name('warehouse.transfer.store');

### Controllers

- Modules/Warehouse/Http/Controllers/Concerns/HandlesWarehouseErrors.php
- Modules/Warehouse/Http/Controllers/WarehouseAvailabilityController.php
- Modules/Warehouse/Http/Controllers/WarehouseCompanyFlowSettingController.php
- Modules/Warehouse/Http/Controllers/WarehouseController.php
- Modules/Warehouse/Http/Controllers/WarehouseMovementController.php
- Modules/Warehouse/Http/Controllers/WarehouseProductBatchController.php
- Modules/Warehouse/Http/Controllers/WarehouseStockController.php
- Modules/Warehouse/Http/Controllers/WarehouseTransferController.php

### Entities / Models

- Modules/Warehouse/Entities/InvoiceWarehouseStockPosting.php
- Modules/Warehouse/Entities/ProductUnitConversion.php
- Modules/Warehouse/Entities/StockReservation.php — giữ chỗ tồn kho theo `warehouse_id`, `product_id`, `batch_number`, `expiration_date`, `reference_type`, `reference_id`, `status`.
- Modules/Warehouse/Entities/Warehouse.php — kho hàng theo company với `warehouse_type`, `is_default`, `status`, `sort_order`.
- Modules/Warehouse/Entities/WarehouseCompanyFlowSetting.php — cấu hình flow kho theo `company_id` gồm các flag: `allow_negative_stock`, `strict_unit_conversion`, `inbound_from_purchase_order_delivered`, `inbound_from_delivery_order_received`, `sales_outbound_enabled`, `sales_outbound_mode`, `ai_order_webhook_check_stock`.
- Modules/Warehouse/Entities/WarehouseProductBatch.php
- Modules/Warehouse/Entities/WarehouseProductStock.php
- Modules/Warehouse/Entities/WarehouseSyncReconciliationLog.php

### Services (19 services)

- `StockMovementService` — ghi nhận nhập/xuất/điều chuyển tồn kho và cập nhật `WarehouseProductStock` / `WarehouseProductBatch`.
- `StockReservationService` — tạo, cập nhật và giải phóng `StockReservation` cho đơn hàng / Sales DO / sản xuất.
- `SalesShipmentStockService` — đảm bảo reservation và xuất kho outbound (hoặc hoàn tác) cho Sales DO/Shipment.
- `InvoiceWarehouseStockService` — xử lý xuất kho từ Invoice theo cấu hình `sales_outbound_mode` và ghi `InvoiceWarehouseStockPosting`.
- `CreditNoteWarehouseStockService` — nhập lại kho khi phát sinh Credit Note (trả hàng bán).
- `VendorCreditWarehouseStockService` — xuất kho khi phát sinh Vendor Credit (trả hàng mua).
- `OrderCompletionShippedSalesDoGate` — kiểm tra điều kiện Sales DO đã `shipped`/`delivered` trước khi hoàn tất đơn hàng.
- `AllowAllSalesReturnInboundGate` — gate cho phép nhập kho trả hàng bán.
- `WarehouseReconciliationService` — đối chiếu tồn kho giữa Warehouse và Purchase Inventory (`WarehouseSyncReconciliationLog`).
- `ProductUnitConversionSyncService` — đồng bộ quy đổi đơn vị sản phẩm (`ProductUnitConversion`).
- `WarehouseAvailabilityService` — tính toán tồn khả dụng (on-hand trừ reserved).
- `EnsureDefaultWarehouseService` — đảm bảo công ty luôn có warehouse mặc định (`is_default`).
- `WarehouseFlowConfigService` & `WarehouseFlowPolicyService` — đọc cấu hình và thực thi policy flow kho theo công ty.
- `WarehouseQueryService` — truy vấn tổng hợp tồn kho, batch, movement.
- `WarehouseUnitConversionService`, `ProductSellableUnitsService`, `ProductUnitPriceResolver`, `ProductUnitQuantityHintService` — xử lý đơn vị bán, quy đổi số lượng và giá theo đơn vị.

### Views Snapshot

- Modules/Warehouse/Resources/views/ajax/create.blade.php
- Modules/Warehouse/Resources/views/ajax/edit.blade.php
- Modules/Warehouse/Resources/views/ajax/import.blade.php
- Modules/Warehouse/Resources/views/ajax/import_progress.blade.php
- Modules/Warehouse/Resources/views/company-flow-settings/index.blade.php
- Modules/Warehouse/Resources/views/create.blade.php
- Modules/Warehouse/Resources/views/edit.blade.php
- Modules/Warehouse/Resources/views/import.blade.php
- Modules/Warehouse/Resources/views/index.blade.php
- Modules/Warehouse/Resources/views/layouts/master.blade.php
- Modules/Warehouse/Resources/views/movements/index.blade.php
- Modules/Warehouse/Resources/views/partials/ajax-form-submit-script.blade.php
- Modules/Warehouse/Resources/views/partials/warehouse-type-label.blade.php
- Modules/Warehouse/Resources/views/product-batches/index.blade.php
- Modules/Warehouse/Resources/views/product-batches/show.blade.php
- Modules/Warehouse/Resources/views/sections/setting-sidebar.blade.php
- Modules/Warehouse/Resources/views/sections/sidebar.blade.php
- Modules/Warehouse/Resources/views/show.blade.php
- Modules/Warehouse/Resources/views/stock/ajax/create.blade.php
- Modules/Warehouse/Resources/views/stock/create.blade.php
- Modules/Warehouse/Resources/views/stock/index.blade.php
- Modules/Warehouse/Resources/views/stock/partials/inventory-reconciliation-widget.blade.php
- Modules/Warehouse/Resources/views/transfer/ajax/create.blade.php
- Modules/Warehouse/Resources/views/transfer/create.blade.php

## Business Rules To Confirm

- Những trạng thái chính của từng object trong module là gì.
- Object nào là master data, object nào là transaction data.
- Có cần ràng buộc company/tenant, role, permission hoặc approval riêng không.
- Có phát sinh dữ liệu kế toán, kho, invoice, payroll hoặc notification qua module khác không.
- Xóa/sửa record trong module này có ảnh hưởng module nào khác không.

## Integration Points To Audit

- Controllers gọi service/helper/model ngoài module.
- Routes hoặc menu trong core app trỏ vào module này.
- Language keys trong Modules/LanguagePack hoặc lang.
- Tests hiện có liên quan module này.
- Seed/migration và permission/module setting liên quan.

## Related Existing Docs

- FUNC_LOGIC/MODULE_WAREHOUSE_DEEP_DIVE.md
- FUNC_LOGIC/MODULE_WAREHOUSE_MASTER_GUIDE.md
- FUNC_LOGIC/MODULE_PURCHASE_SALES_WAREHOUSE_FLOW.md
- FUNC_LOGIC/MODULE_WAREHOUSE_SALES_RETURN.md
- FUNC_LOGIC/MODULE_PURCHASE_RETURN.md
- FUNC_LOGIC/MODULE_PURCHASE_SALES_FULFILLMENT_SCHEMA.md
- FUNC_LOGIC/MODULE_PURCHASE_SALES_FULFILLMENT_QA.md
- FUNC_LOGIC/MODULE_PURCHASE_WAREHOUSE_UAT.md
- FUNC_IMPROVE/04_WH_RUNBOOK_UPGRADE.md
- FUNC_IMPROVE/13_OPENING_STOCK_VS_WAREHOUSE_STOCK.md
- docs/WAREHOUSE_PURCHASE_ENV_REFERENCE.md

## Reading Map

| Need | Read |
| --- | --- |
| PO / GRN / SO / Sales DO / Invoice / Warehouse overview | MODULE_PURCHASE_SALES_WAREHOUSE_FLOW.md |
| Warehouse-only flows: adjustment, transfer, movement | MODULE_WAREHOUSE_DEEP_DIVE.md |
| Sales return / Credit Note inbound stock | MODULE_WAREHOUSE_SALES_RETURN.md |
| Purchase return / Vendor Credit outbound stock | MODULE_PURCHASE_RETURN.md |
| Warehouse technical details: DB, URL, permission, future bin/location | MODULE_WAREHOUSE_MASTER_GUIDE.md |
| Sales DO / GRN schema and removed legacy tables | MODULE_PURCHASE_SALES_FULFILLMENT_SCHEMA.md |
| Current QA and test coverage status | MODULE_PURCHASE_SALES_FULFILLMENT_QA.md |
| End-to-end UAT for purchase, sales, and warehouse | MODULE_PURCHASE_WAREHOUSE_UAT.md |
| Environment/config flags for warehouse, PO, GRN, Sales DO, AI REST | docs/WAREHOUSE_PURCHASE_ENV_REFERENCE.md |
| Warehouse runbook and WUP upgrade plan | FUNC_IMPROVE/04_WH_RUNBOOK_UPGRADE.md |
| Opening stock and inventory direction | FUNC_IMPROVE/13_OPENING_STOCK_VS_WAREHOUSE_STOCK.md |

## Operations Menu

Warehouse sits in the Operations menu group:

- Warehouses
- Adjust stock
- Transfer stock
- Stock movements

For UI steps and UAT flow, use MODULE_PURCHASE_WAREHOUSE_UAT.md appendix C.

## Terminology

- Inbound: an external system calls into ERP, for example POST /api/integrations/orders to create an SO through AI or a third party.
- Outbound: ERP calls out to another system, for example Webhooks pushing an event.
- Sales outbound: stock leaves for sales, usually when Sales DO is shipped if mode is shipment.
- Purchase inbound: stock enters from purchase, usually through PO delivered or GRN received. Do not use both for the same receiving event.

## Next Audit Checklist

- [ ] Đọc controller chính và ghi lại từng action create/update/delete/status.
- [ ] Đối chiếu DB schema/migration với entity fillable/casts/relations.
- [ ] Mở UI route chính và xác nhận workflow thực tế.
- [ ] Kiểm tra permission/menu/role gating.
- [ ] Ghi test URL và dữ liệu mẫu để UAT.
