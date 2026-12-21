---
type: index
category: erp-business
tags: [func-logic, purchase, warehouse, production, pricing, crm]
---

﻿# FUNC_LOGIC Index

Status: Audited (2026-12-21).

Mục lục rút gọn cho tài liệu nghiệp vụ và lưu ý sử dụng chức năng.

## Module Business Logic

- `MODULE_INDEX.md` — điểm vào cho toàn bộ 26 module.
- `MODULE_PLAYBOOK.md` — nguyên tắc cập nhật file `MODULE_*.md`.
- `MODULE_WAREHOUSE.md`, `MODULE_PURCHASE.md`, `MODULE_PRODUCTION.md`, `MODULE_PRICING.md` — hub module ưu tiên cho luồng kho, mua, sản xuất, pricing.

## Sales / Purchase / Warehouse

- Đọc nhanh theo thứ tự: `MODULE_PURCHASE_SALES_WAREHOUSE_FLOW.md` → `MODULE_WAREHOUSE_DEEP_DIVE.md` → `MODULE_PURCHASE_SALES_FULFILLMENT_SCHEMA.md` → `MODULE_PURCHASE_SALES_FULFILLMENT_QA.md` → `MODULE_PURCHASE_WAREHOUSE_UAT.md`.
- `MODULE_PURCHASE_SALES_WAREHOUSE_FLOW.md` — quy trình PO / GRN / SO / Sales DO / Invoice / Warehouse.
- `MODULE_PURCHASE_SALES_FULFILLMENT_SCHEMA.md` — schema canonical, Sales DO/GRN, legacy/cutover.
- `MODULE_PURCHASE_SALES_FULFILLMENT_QA.md` — trạng thái QA và test coverage hiện tại.
- `MODULE_PURCHASE_WAREHOUSE_UAT.md` — checklist UAT end-to-end.
- `MODULE_WAREHOUSE_SALES_RETURN.md` — trả hàng bán / Credit Note và tồn kho.
- `MODULE_PURCHASE_RETURN.md` — trả hàng mua / Vendor Credit và tồn kho.
- Sơ đồ E2E: `DIAGRAM/pis_e2e_current.mmd` (đầy đủ) và `DIAGRAM/pis_e2e.mmd` (rút gọn).

## Warehouse

- `MODULE_WAREHOUSE.md` — điểm vào Warehouse theo chuẩn module.
- `MODULE_WAREHOUSE_DEEP_DIVE.md` — nghiệp vụ kho, inbound/outbound, hạn chế.
- `MODULE_WAREHOUSE_MASTER_GUIDE.md` — master guide vận hành/kỹ thuật Warehouse.

## Master Data

- `MODULE_CORE_CLIENT.md` — tạo/import client, custom field, duplicate `client_code`.
- `MODULE_CORE_PRODUCT.md` — tạo/import product, loại hàng, SKU, custom field.
- `MODULE_PURCHASE_INVENTORY_ADJUSTMENT.md` — thêm/sửa phiếu điều chỉnh tồn.
- `MODULE_PRICING_DEEP_DIVE.md` — pricing tier, client/product pricing, priority.
- `../docs/AUTH_USERS_CLIENT_FLOW.md` — users/client/login flow và schema kỹ thuật.

## Production

- `MODULE_PRODUCTION_DEEP_DIVE.md` — loại sản phẩm, BOM, lifecycle, reserve/release/consume/complete, quy tắc thuật ngữ code vs UI.

## Maolin / AI

- **Craveva AI Chatbot** — `App\Ai\Agents\CravevaAdvisorAgent` (model `gemini-3.5-flash`), `App\Http\Controllers\AiChatController` (`POST ai-chat`, `POST ai-chat/reset`), `App\Http\Controllers\AiWorkspaceController`, `App\Http\Controllers\CravevaAiSettingController`, `resources/views/components/ai-chat-widget.blade.php`.
- `MODULE_MAOLIN.md` — điểm vào và master guide Maolin/Miaolin.
- `MODULE_MAOLIN_IMPORT_MAPPING.md` — mapping import Maolin.
- `MODULE_WEBHOOKS_AI_ORDER_REST.md` — inbound AI/third-party order REST.

## Maintenance

- `README.md` — nguyên tắc thư mục.
- `LEGACY_ARCHIVE.md` — lịch sử file đã gộp/xóa/chuyển nơi khác.
