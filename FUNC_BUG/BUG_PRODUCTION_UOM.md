---
type: bug-report
category: production
tags: [func-bug, purchase, warehouse, production, ai, biomixing]
---

﻿# Sản xuất — trừ kho nguyên liệu sai đơn vị tính

**Sổ lỗi:** [`SO_LOI.md`](SO_LOI.md) (mã `PROD-UOM-001`)

| Thuộc tính     | Giá trị                |
| -------------- | ---------------------- |
| **Mã**         | `PROD-UOM-001`         |
| **Trạng thái** | **Fixed** (2026-05-20) |
| **Ưu tiên**    | **P0**                 |
| **Cập nhật**   | 2026-05-20             |

## Triệu chứng

- Trên lô SX: planned **100 g**; Inventory SP **kg**.
- Sau **Deduct raw materials**: tồn giảm **100** (đơn vị kho) thay vì **~0,1 kg**.
- Màn **tổng NL lệnh SX** có thể hiển thị đúng (đã `convertToBase`) — **lệch** với số thực post.

## Nguyên nhân

`ProductionPostingService::postSingleConsumption` gọi `recordOutbound` **không** truyền `unit_id` → `StockMovementService` không quy đổi.

## Không phải

- Lỗi «chỉ trừ số nguyên» — DB hỗ trợ decimal.
- Thiếu toàn bộ epic BIOMIXING — Production MVP đã có; thiếu **một call-site**.
- Bắt buộc bật shadow UOM.

## Workaround

BOM line cùng ĐVT với `products.unit_id`; không post đến khi vá.

## Spec

- Gap (living doc, Fixed): [`../FUNC_LOGIC/MODULE_PRODUCTION_DEEP_DIVE.md`](../FUNC_LOGIC/MODULE_PRODUCTION_DEEP_DIVE.md) §3

## Đã vá

- `Modules/Production/Services/ProductionPostingService.php` — `convertToBase` trước allocation/outbound.
- Test: `ProductionPostingServiceTest` — `P2-UOM-OUTBOUND` (100 × 0,001 = 0,1 kg).
