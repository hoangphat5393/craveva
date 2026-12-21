---
type: index
category: architecture
tags: [purchase, crm, ai, languagepack, biomixing, maolin]
---

# START HERE — Tài liệu Craveva ERP

**Cửa vào chính** cho dev, PM và AI đọc doc trong repo. Một chủ đề = **một file living (SSOT)**; file khác chỉ **link**, không copy nội dung.

---

## Đọc gì trước

| Thứ tự | Nhu cầu | File |
| ------ | ------- | ---- |
| 1 | Tổng quan sản phẩm + schema ERP | [`MASTER_DOCUMENTATION.md`](MASTER_DOCUMENTATION.md) |
| 2 | Logic nghiệp vụ theo module | [`FUNC_LOGIC/INDEX.md`](FUNC_LOGIC/INDEX.md) |
| 3 | Biomixing (luồng + gap + UAT) | [`FUNC_IMPROVE/BIOMIXING_DOC_HUB.md`](FUNC_IMPROVE/BIOMIXING_DOC_HUB.md) |
| 4 | Lỗi đã gặp / cách xử lý | [`FUNC_BUG/SO_LOI.md`](FUNC_BUG/SO_LOI.md) |
| 5 | Deploy / staging / server | [`docs/SERVER_RUNBOOK.md`](docs/SERVER_RUNBOOK.md) |
| 6 | Package, nwidart module, LanguagePack | [`docs/SYSTEM_MODULE_LANGUAGEPACK_CUSTOM_FIELDS.md`](docs/SYSTEM_MODULE_LANGUAGEPACK_CUSTOM_FIELDS.md) |
| 7 | Lịch sử đổi tên / file đã xóa | [`FUNC_LOGIC/LEGACY_ARCHIVE.md`](FUNC_LOGIC/LEGACY_ARCHIVE.md) |

---

## Vai trò từng thư mục

| Thư mục | Dùng cho |
| ------- | -------- |
| [`FUNC_LOGIC/`](FUNC_LOGIC/) | **Nghiệp vụ & vận hành** — luồng module, UAT, deep-dive (`MODULE_*.md`) |
| [`FUNC_IMPROVE/`](FUNC_IMPROVE/) | **Kế hoạch / backlog** — gap status, refactor, import, runbook triển khai |
| [`FUNC_BUG/`](FUNC_BUG/) | **Sổ lỗi** — triệu chứng → nguyên nhân → cách xử lý |
| [`FUNC_TEST/`](FUNC_TEST/) | Ma trận test theo domain |
| [`PROJECT BIOMIXING/`](PROJECT%20BIOMIXING/) | Collateral PM — proposal, diagram, UI runbook (không thay SSOT living) |
| [`PROJECT MAOLIN/`](PROJECT%20MAOLIN/) | Dữ liệu mẫu / spec khách Maolin |
| [`docs/`](docs/) | Kỹ thuật nền, platform-help, audits, migration guides |
| [`ai-context/`](ai-context/) | **Generated** — không phải SSOT; chạy `scripts/generate_ai_context.php` khi cần |
| [`DIAGRAM/`](DIAGRAM/) | Sơ đồ Mermaid / flowchart tham chiếu |

---

## SSOT theo chủ đề (sửa ở đây, đừng nhân bản)

| Chủ đề | File living |
| ------ | ----------- |
| Luồng Biomixing (bước–cửa–tồn kho) | [`FUNC_IMPROVE/BIOMIXING_BUSINESS_FLOW_LIVE.md`](FUNC_IMPROVE/BIOMIXING_BUSINESS_FLOW_LIVE.md) |
| Code đã làm / còn thiếu (Biomixing) | [`FUNC_IMPROVE/BIOMIXING_GAP_STATUS.md`](FUNC_IMPROVE/BIOMIXING_GAP_STATUS.md) |
| Production vận hành (BOM, lệnh SX, UOM, FG ledger) | [`FUNC_LOGIC/MODULE_PRODUCTION_DEEP_DIVE.md`](FUNC_LOGIC/MODULE_PRODUCTION_DEEP_DIVE.md) |
| SO / PO / DO / Invoice / Warehouse | [`FUNC_LOGIC/MODULE_PURCHASE_SALES_WAREHOUSE_FLOW.md`](FUNC_LOGIC/MODULE_PURCHASE_SALES_WAREHOUSE_FLOW.md) |
| Warehouse deep-dive | [`FUNC_LOGIC/MODULE_WAREHOUSE_DEEP_DIVE.md`](FUNC_LOGIC/MODULE_WAREHOUSE_DEEP_DIVE.md) |
| Client (tạo / import) | [`FUNC_LOGIC/MODULE_CORE_CLIENT.md`](FUNC_LOGIC/MODULE_CORE_CLIENT.md) |
| Product | [`FUNC_LOGIC/MODULE_CORE_PRODUCT.md`](FUNC_LOGIC/MODULE_CORE_PRODUCT.md) |
| Pricing B2B | [`FUNC_LOGIC/MODULE_PRICING_DEEP_DIVE.md`](FUNC_LOGIC/MODULE_PRICING_DEEP_DIVE.md) |
| Bật/tắt module nwidart + package | [`docs/SYSTEM_MODULE_LANGUAGEPACK_CUSTOM_FIELDS.md`](docs/SYSTEM_MODULE_LANGUAGEPACK_CUSTOM_FIELDS.md) |

---

## Quy tắc bảo trì doc

1. **Một luồng = một file SSOT** — ví dụ SO/DO chỉ cập nhật `MODULE_PURCHASE_SALES_WAREHOUSE_FLOW.md` + `BIOMIXING_GAP_STATUS.md` khi liên quan pilot.
2. **Đổi tên / xóa file** → ghi vào [`FUNC_LOGIC/LEGACY_ARCHIVE.md`](FUNC_LOGIC/LEGACY_ARCHIVE.md) (hoặc `FUNC_IMPROVE/LEGACY_ARCHIVE.md`).
3. **Plan chưa xong** → `FUNC_IMPROVE/`; **bug đã gặp** → `FUNC_BUG/`; **logic đang chạy** → `FUNC_LOGIC/`.
4. **Không** duplicate nội dung giữa `PROJECT BIOMIXING/` và `FUNC_IMPROVE/` — PROJECT chỉ diagram/PM, FUNC_IMPROVE là living.

---

## Đổi tên file (pass 27 — tra cứu nhanh)

| Tên cũ (đã retire) | Đọc thay |
| ------------------ | -------- |
| `PRODUCTION_BUSINESS.md` | `FUNC_LOGIC/MODULE_PRODUCTION_DEEP_DIVE.md` |
| `CLIENT_BUSINESS.md` | `FUNC_LOGIC/MODULE_CORE_CLIENT.md` |
| `PRODUCT_BUSINESS.md` | `FUNC_LOGIC/MODULE_CORE_PRODUCT.md` |
| `PRICING_BUSINESS.md` | `FUNC_LOGIC/MODULE_PRICING_DEEP_DIVE.md` |
| `SALES_BUSINESS.md` | `FUNC_LOGIC/MODULE_PURCHASE_SALES_WAREHOUSE_FLOW.md` |
| `WAREHOUSE_BUSINESS.md` | `FUNC_LOGIC/MODULE_WAREHOUSE_DEEP_DIVE.md` |
| `WAREHOUSE_INDEX.md` | `FUNC_LOGIC/MODULE_WAREHOUSE.md` |
| `INVENTORY_BUSINESS.md` | `FUNC_LOGIC/MODULE_PURCHASE_INVENTORY_ADJUSTMENT.md` |
| `WAREHOUSE_MASTER_GUIDE.md` | `FUNC_LOGIC/MODULE_WAREHOUSE_MASTER_GUIDE.md` |
| `Login_Flow.md` | `docs/AUTH_USERS_CLIENT_FLOW.md` |
| `PACKAGE_MODULES_ACTIVATE.md` | `docs/SYSTEM_MODULE_LANGUAGEPACK_CUSTOM_FIELDS.md` |

Chi tiết đầy đủ: [`FUNC_LOGIC/LEGACY_ARCHIVE.md`](FUNC_LOGIC/LEGACY_ARCHIVE.md) § Pass 27.

---

_Cập nhật: 2026-07-10 — pass START_HERE + sửa link chết._
