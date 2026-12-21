---
type: index
category: erp-business
tags: [func-logic, purchase, warehouse, production, pricing, crm]
---

﻿# FUNC_LOGIC — logic nghiệp vụ & lưu ý vận hành

**Điểm vào doc toàn repo:** [`../START_HERE.md`](../START_HERE.md)

Thư mục này chỉ giữ tài liệu giúp hiểu **nghiệp vụ**, **luồng sử dụng chức năng**, và **lưu ý khi vận hành/UAT**.

Không để trong thư mục này:

- kế hoạch dev chưa làm xong → `FUNC_IMPROVE/`
- bug, audit lỗi, security review → `FUNC_BUG/`
- tài liệu kỹ thuật nền, UI standard, API/schema/system ops → `docs/`
- collateral dự án / proposal / hình / sơ đồ gốc → thư mục dự án tương ứng

## Điểm vào chính

| Nhu cầu | Mở file |
| --- | --- |
| Mua / bán / kho tổng thể | `MODULE_PURCHASE_SALES_WAREHOUSE_FLOW.md` |
| SO / PO / Invoice / Stock theo code | `MODULE_PURCHASE_SALES_WAREHOUSE_FLOW.md` §5.1 |
| Schema và cutover Sales DO / GRN | `MODULE_PURCHASE_SALES_FULFILLMENT_SCHEMA.md` |
| UAT mua · bán · kho | `MODULE_PURCHASE_WAREHOUSE_UAT.md` |
| QA hiện trạng SO / PO / DO / Invoice / Warehouse | `MODULE_PURCHASE_SALES_FULFILLMENT_QA.md` |
| Module logic theo từng module | `MODULE_INDEX.md`, rồi mở `MODULE_*.md` |
| Warehouse | `MODULE_WAREHOUSE.md`, rồi `MODULE_WAREHOUSE_DEEP_DIVE.md` |
| Client / Product / Inventory / Pricing | `MODULE_CORE_CLIENT.md`, `MODULE_CORE_PRODUCT.md`, `MODULE_PURCHASE_INVENTORY_ADJUSTMENT.md`, `MODULE_PRICING_DEEP_DIVE.md`; auth/schema kỹ thuật ở `../docs/AUTH_USERS_CLIENT_FLOW.md` |
| Production / BOM | `MODULE_PRODUCTION_DEEP_DIVE.md` |
| Maolin / Miaolin | `MODULE_MAOLIN.md`, chi tiết mapping ở `MODULE_MAOLIN_IMPORT_MAPPING.md` |
| AI order REST | `MODULE_WEBHOOKS_AI_ORDER_REST.md` |

## Tài liệu đã chuyển ra ngoài

| Loại | Nơi đọc |
| --- | --- |
| Import chunk/bulk, dev plan, unfinished improvements | `FUNC_IMPROVE/` |
| Bug/security/tech review | `FUNC_BUG/` |
| API reference, DB/system overview, UI standard, LanguagePack/custom fields, ops scripts | `docs/` |

## Bảo trì

- Cập nhật mục lục ngắn ở `INDEX.md`.
- Khi xóa/gộp file, ghi vào `LEGACY_ARCHIVE.md`.
- Không thêm plan/audit kỹ thuật mới vào đây nếu không phải logic nghiệp vụ hoặc lưu ý vận hành chức năng.
