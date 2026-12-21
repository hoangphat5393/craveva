---
type: index
category: erp-business
tags: [func-logic, purchase, warehouse, production, pricing, crm]
---

# FUNC_LOGIC — Legacy index (pass 6, 2026-05-27)

Các file dưới đây **đã xóa** — chức năng đã có trong living doc hoặc chỉ là snapshot audit một lần. Tra cứu lịch sử: `git log -- <path>`.

## Pass 26 (2026-07-04) — gộp module hub và xóa index trùng

| File đã xóa          | Đọc thay                                                                                   |
| -------------------- | ------------------------------------------------------------------------------------------ |
| `WAREHOUSE_INDEX.md` | `MODULE_WAREHOUSE.md`, `MODULE_WAREHOUSE_DEEP_DIVE.md`, `MODULE_WAREHOUSE_MASTER_GUIDE.md` |

## Pass 27 (2026-07-05) — chuẩn hóa tên file theo prefix MODULE

Các file deep-dive, checklist, mapping và runbook trong `FUNC_LOGIC` được đổi tên để cùng nhóm với hub `MODULE_*.md`.

| Tên cũ                                      | Tên mới                                       |
| ------------------------------------------- | --------------------------------------------- |
| `AI_ORDER_REST_RUNBOOK.md`                  | `MODULE_WEBHOOKS_AI_ORDER_REST.md`            |
| `CLIENT_BUSINESS.md`                        | `MODULE_CORE_CLIENT.md`                       |
| `INVENTORY_BUSINESS.md`                     | `MODULE_PURCHASE_INVENTORY_ADJUSTMENT.md`     |
| `MAOLIN_BUSINESS.md`                        | `MODULE_MAOLIN.md`                            |
| `MAOLIN_IMPORT_MAPPING.md`                  | `MODULE_MAOLIN_IMPORT_MAPPING.md`             |
| `PRICING_BUSINESS.md`                       | `MODULE_PRICING_DEEP_DIVE.md`                 |
| `PRODUCT_BUSINESS.md`                       | `MODULE_CORE_PRODUCT.md`                      |
| `PRODUCTION_BUSINESS.md`                    | `MODULE_PRODUCTION_DEEP_DIVE.md`              |
| `PURCHASE_RETURN_BUSINESS.md`               | `MODULE_PURCHASE_RETURN.md`                   |
| `SALES_BUSINESS.md`                         | `MODULE_PURCHASE_SALES_WAREHOUSE_FLOW.md`     |
| `SALES_FULFILLMENT_QA_CHECKLIST.md`         | `MODULE_PURCHASE_SALES_FULFILLMENT_QA.md`     |
| `SALES_FULFILLMENT_SCHEMA_MATRIX.md`        | `MODULE_PURCHASE_SALES_FULFILLMENT_SCHEMA.md` |
| `SALES_PURCHASE_WAREHOUSE_UAT_CHECKLIST.md` | `MODULE_PURCHASE_WAREHOUSE_UAT.md`            |
| `SALES_RETURN_BUSINESS.md`                  | `MODULE_WAREHOUSE_SALES_RETURN.md`            |
| `WAREHOUSE_BUSINESS.md`                     | `MODULE_WAREHOUSE_DEEP_DIVE.md`               |
| `WAREHOUSE_MASTER_GUIDE.md`                 | `MODULE_WAREHOUSE_MASTER_GUIDE.md`            |

## Pass 6 — module audit snapshots (đã xóa)

| File đã xóa                            | Đọc thay                                                                      |
| -------------------------------------- | ----------------------------------------------------------------------------- |
| `AUDIT_WAREHOUSE_MODULE.md`            | `MODULE_WAREHOUSE_MASTER_GUIDE.md`, `MODULE_PURCHASE_SALES_FULFILLMENT_QA.md` |
| `AUDIT_PURCHASE_MODULE.md`             | `MODULE_PURCHASE_SALES_WAREHOUSE_FLOW.md`                                     |
| `AUDIT_SALES_DO_FUNCTIONAL.md`         | `INDEX.md`, `MODULE_PURCHASE_SALES_FULFILLMENT_QA.md`                         |
| `AUDIT_REPORTS_ERP.md`                 | `../FUNC_BUG/REVIEW_ERP_TECH.md`                                              |
| `AUDIT_BILLING_MODULE.md`              | —                                                                             |
| `AUDIT_PERFORMANCE_MODULE.md`          | —                                                                             |
| `AUDIT_WEBHOOKS_MODULE.md`             | `docs/AI_ORDER_REST.md`, `docs/AI_ORDER_REST_SETUP.md`                        |
| `AUDIT_AI_ORDER_INBOUND_SO_API.md`     | `docs/AI_ORDER_REST.md`                                                       |
| `AUDIT_LOGIC_2026.md`                  | `INDEX.md`                                                                    |
| `AI_ORDER_REST_API_RUNTIME_AUDIT.md`   | `docs/AI_ORDER_REST.md`                                                       |
| `CF_SYSTEMWIDE_AUDIT.md`               | `../docs/SYSTEM_MODULE_LANGUAGEPACK_CUSTOM_FIELDS.md`                         |
| `SUPERADMIN_PACKAGE_AUDIT.md`          | `../docs/SYSTEM_MODULE_LANGUAGEPACK_CUSTOM_FIELDS.md`                         |
| `multi_warehouse_audit_report.md`      | `MODULE_WAREHOUSE_MASTER_GUIDE.md`                                            |
| `PROJECT_MAOLIN_NEW_FILES_ANALYSIS.md` | `MODULE_MAOLIN.md`                                                            |
| `DEVELOPER_TOOLS_AUDIT_AND_FLOW.md`    | `../FUNC_IMPROVE/DEVTOOLS_DB_LOGGING_PLAN.md`                                 |

## Pass 13 (2026-05-27) — rút gọn

| File                                  | Thay đổi                                                                                                                 |
| ------------------------------------- | ------------------------------------------------------------------------------------------------------------------------ |
| `PRODUCT_IMPORT_SLOWNESS_ANALYSIS.md` | Rút gọn, sau đó retire 2026-06-17 → `../FUNC_IMPROVE/IMPORT_CHUNK_BULK_QUEUE.md`, `FUNC_IMPROVE/IMPORT_POLL_TRACKERS.md` |

## FUNC_IMPROVE / FUNC_BUG retirements

Xem [`../FUNC_IMPROVE/LEGACY_ARCHIVE.md`](../FUNC_IMPROVE/LEGACY_ARCHIVE.md).

## Pass 23 (2026-06-22) — chuẩn hóa tên file business logic

Các file dưới đây **không xóa nội dung**, chỉ đổi tên để file nghiệp vụ chính có chữ `BUSINESS` và dễ phân biệt với schema/checklist/runbook.

| Tên cũ                           | Tên mới                                   |
| -------------------------------- | ----------------------------------------- |
| `SALES_FULFILLMENT_PROCESS.md`   | `MODULE_PURCHASE_SALES_WAREHOUSE_FLOW.md` |
| `WAREHOUSE_BUSINESS_FLOW.md`     | `MODULE_WAREHOUSE_DEEP_DIVE.md`           |
| `CLIENT_CREATE_FLOW.md`          | `MODULE_CORE_CLIENT.md`                   |
| `PRODUCT_CREATE_FLOW.md`         | `MODULE_CORE_PRODUCT.md`                  |
| `INVENTORY_ADJUSTMENT_FLOW.md`   | `MODULE_PURCHASE_INVENTORY_ADJUSTMENT.md` |
| `PRICING_MODULE_FLOW.md`         | `MODULE_PRICING_DEEP_DIVE.md`             |
| `MODULE_PRODUCTION_DEEP_DIVE.md` | `MODULE_PRODUCTION_DEEP_DIVE.md`          |
| `PRODUCTION_PRODUCT_TYPES.md`    | `MODULE_PRODUCTION_DEEP_DIVE.md`          |
| `SALES_RETURN_STOCK_FLOW.md`     | `MODULE_WAREHOUSE_SALES_RETURN.md`        |
| `PURCHASE_RETURN_STOCK_FLOW.md`  | `MODULE_PURCHASE_RETURN.md`               |
| `MAOLIN_MASTER_GUIDE.md`         | `MODULE_MAOLIN.md`                        |

## Pass 24 (2026-06-22) — gộp Production type vào Production business

| File đã xóa                    | Đọc thay                            |
| ------------------------------ | ----------------------------------- |
| `PRODUCTION_TYPES_BUSINESS.md` | `MODULE_PRODUCTION_DEEP_DIVE.md` §1 |

## Pass 18 (2026-06-17) — retire AI legacy webhook note

| File đã xóa                          | Đọc thay                                                                                   |
| ------------------------------------ | ------------------------------------------------------------------------------------------ |
| `AI_ORDER_LEGACY_WEBHOOK_REMOVED.md` | `docs/AI_ORDER_REST.md`, `docs/AI_ORDER_REST_SETUP.md`, `MODULE_WEBHOOKS_AI_ORDER_REST.md` |

## Pass 19 (2026-06-20) — retire rollout notes đã nhập vào living doc

| File đã xóa                           | Đọc thay                                |
| ------------------------------------- | --------------------------------------- |
| `CLIENT_INLINE_VALIDATION_ROLLOUT.md` | `../docs/UI_BACKEND_UX_STANDARD.md` §12 |

## Pass 20 (2026-06-20) — xóa bản EN để giữ FUNC_LOGIC tiếng Việt

| File đã xóa                       | Đọc thay                                                                                                |
| --------------------------------- | ------------------------------------------------------------------------------------------------------- |
| `PRODUCTION_BUSINESS_EN.md`       | `MODULE_PRODUCTION_DEEP_DIVE.md`                                                                        |
| `PRODUCTION_PRODUCT_TYPES_EN.md`  | `MODULE_PRODUCTION_DEEP_DIVE.md`                                                                        |
| `CUSTOMER_API_REQUIREMENTS_EN.md` | Đã bỏ cùng `CUSTOMER_AI_DATA_REQUIREMENTS.md`; nội dung API/data dùng `../docs/API_SYSTEM_REFERENCE.md` |

## Pass 21 (2026-06-20) — gộp file nhỏ vào living doc

| File đã xóa                            | Đọc thay                                                                                  |
| -------------------------------------- | ----------------------------------------------------------------------------------------- |
| `CLIENT_USER_1_1_SCHEMA_NOTE.md`       | `MODULE_CORE_CLIENT.md` §11                                                               |
| `DEMO_SO_DO_PO_INVOICE.md`             | `MODULE_PURCHASE_WAREHOUSE_UAT.md` Phụ lục D                                              |
| `SALES_FULFILLMENT_REFACTOR_PROMPT.md` | `FUNC_IMPROVE/05_SO_DO_PO_GRN_REFACTOR.md`, `MODULE_PURCHASE_SALES_FULFILLMENT_SCHEMA.md` |

## Pass 22 (2026-06-20) — chuyển file không thuộc nghiệp vụ ra khỏi FUNC_LOGIC

| File cũ trong `FUNC_LOGIC`                    | Đọc thay                                                       |
| --------------------------------------------- | -------------------------------------------------------------- |
| `DEVTOOLS_DB_LOGGING_PLAN.md`                 | `../FUNC_IMPROVE/DEVTOOLS_DB_LOGGING_PLAN.md`                  |
| `IMPORT_CHUNK_BULK_QUEUE.md`                  | `../FUNC_IMPROVE/IMPORT_CHUNK_BULK_QUEUE.md`                   |
| `MAOLIN_DIGIWIN_ORDER_EXPORT_TEMPLATE.md`     | `../FUNC_IMPROVE/MAOLIN_DIGIWIN_ORDER_EXPORT_TEMPLATE.md`      |
| `SECURITY_REVIEW_VERIFICATION.md`             | `../FUNC_BUG/BUG_SECURITY_REVIEW.md`                           |
| `SYSTEM_ERP_TECH_REVIEW.md`                   | `../FUNC_BUG/REVIEW_ERP_TECH.md`                               |
| `API_SYSTEM_REFERENCE.md`                     | `../docs/API_SYSTEM_REFERENCE.md`                              |
| `DB_SYSTEM_OVERVIEW.md`                       | `../docs/DB_SYSTEM_OVERVIEW.md`                                |
| `ENV_LOCAL_SERVER_HOSTNAMES.md`               | `../docs/ENV_LOCAL_SERVER_HOSTNAMES.md`                        |
| `OPS_COMPANY_TRANSACTION_PURGE.md`            | `../docs/OPS_COMPANY_TRANSACTION_PURGE.md`                     |
| `SYSTEM_LIBRARIES_AND_MODULE_NAMES.md`        | `../docs/SYSTEM_LIBRARIES_AND_MODULE_NAMES.md`                 |
| `SYSTEM_MODULE_LANGUAGEPACK_CUSTOM_FIELDS.md` | `../docs/SYSTEM_MODULE_LANGUAGEPACK_CUSTOM_FIELDS.md`          |
| `UI_BACKEND_UX_STANDARD.md`                   | `../docs/UI_BACKEND_UX_STANDARD.md`                            |
| `UI_FRONTEND_LAYOUT_JS.md`                    | `../docs/UI_FRONTEND_LAYOUT_JS.md`                             |
| `MIAOLIN_SO_API_FIELDS.md`                    | `../docs/MIAOLIN_SO_API_FIELDS.md`                             |
| `FILE_CLASSIFICATION.md`                      | `INDEX.md`                                                     |
| `GLOSSARY_PURCHASE_ERP_VI.json`               | `../docs/GLOSSARY_PURCHASE_ERP_VI.json`                        |
| `CUSTOMER_AI_DATA_REQUIREMENTS.md`            | Đã bỏ; nội dung khách hàng/AI không còn giữ trong `FUNC_LOGIC` |

## Pass 23 (2026-06-21) — gộp index nhỏ vào tài liệu canonical

| File đã xóa                         | Đọc thay                                    |
| ----------------------------------- | ------------------------------------------- |
| `PRODUCTION_TERMINOLOGY_CODE_UI.md` | `MODULE_PRODUCTION_DEEP_DIVE.md` §1         |
| `SALES_FULFILLMENT_DOCS_INDEX.md`   | `INDEX.md` mục Sales / Purchase / Warehouse |

## Pass 24 (2026-06-21) — gộp Maolin về 2 file canonical

| File đã xóa                 | Đọc thay              |
| --------------------------- | --------------------- |
| `MAOLIN_INDEX.md`           | `MODULE_MAOLIN.md`    |
| `MAOLIN_IMPORT_SEQUENCE.md` | `MODULE_MAOLIN.md` §9 |

## Pass 25 (2026-06-21) — rút gọn Sales/Warehouse và chuyển tài liệu kỹ thuật ra `docs`

| File cũ trong `FUNC_LOGIC`                  | Đọc thay                                                                                      |
| ------------------------------------------- | --------------------------------------------------------------------------------------------- |
| `SALES_PURCHASE_STOCK_FLOW.md`              | `MODULE_PURCHASE_SALES_WAREHOUSE_FLOW.md` §5.1, `MODULE_PURCHASE_SALES_FULFILLMENT_SCHEMA.md` |
| `WAREHOUSE_BASIC_AND_BIN_LOCATION_GUIDE.md` | `MODULE_WAREHOUSE_DEEP_DIVE.md`, `MODULE_WAREHOUSE_MASTER_GUIDE.md` §8                        |
| `WAREHOUSE_PURCHASE_ENV_REFERENCE.md`       | `../docs/WAREHOUSE_PURCHASE_ENV_REFERENCE.md`                                                 |
| `AUTH_USERS_CLIENT_FLOW.md`                 | `../docs/AUTH_USERS_CLIENT_FLOW.md`                                                           |

## Pass 28 (2026-08-31) — dọn dẹp file thừa, prompt audit và archive snapshot

| File đã xóa / chuyển                                     | Loại    | Lý do / Đọc thay                                                                                 |
| -------------------------------------------------------- | ------- | ------------------------------------------------------------------------------------------------ |
| `docs/FULL_SYSTEM_AUDIT_PROMPT.md`                       | Xóa     | Prompt AI dùng một lần (2026-07-02), không phải tài liệu hệ thống                                |
| `docs/DEEP_BUSINESS_LOGIC_AUDIT_PROMPT.md`               | Xóa     | Prompt AI dùng một lần (2026-07-03), không phải tài liệu hệ thống                                |
| `docs/CURSOR_TASKS.md`                                   | Xóa     | Ghi chép cá nhân về công cụ Cursor IDE                                                           |
| `docs/CURSOR_USAGE.md`                                   | Xóa     | Ghi chép cá nhân về công cụ Cursor IDE                                                           |
| `docs/LARAVEL_11_TOM_TAT.md`                             | Xóa     | Tóm tắt trùng lặp; đọc bản chi tiết `docs/LARAVEL_11_UPGRADE.md`                                 |
| `docs/STAGING_DEPLOY_PROGRESS.md`                        | Xóa     | Nhật ký triển khai deploy cũ (PHP 8.3 & Laravel 11 đã hoàn thành)                                |
| `FUNC_BUG/INDEX.md`                                      | Xóa     | Index trùng lặp; dùng `FUNC_BUG/README.md` và `FUNC_BUG/SO_LOI.md`                               |
| `Modules/Pricing/FUNC_LOGIC/GAP_ANALYSIS_B2B_PRICING.md` | Xóa     | Báo cáo gap cũ trước khi module Pricing hoàn thiện; đọc `FUNC_LOGIC/MODULE_PRICING_DEEP_DIVE.md` |
| `docs/audits/` (19 files)                                | Archive | Chuyển sang `docs/archive/audits/` vì các lỗi audit đã được fix xong                             |
| `SPECIFICATION/STAGING_HUB_SERVER_INFO_2026-04-06.md`    | Archive | Chuyển sang `docs/archive/STAGING_HUB_SERVER_INFO_2026-04-06.md`                                 |

### Pass 29 (2026-12-21) — Dọn thư mục `docs/archive/`

| File / Thư mục | Hành động | Lý do |
| --- | --- | --- |
| `docs/archive/` (25 files) | Xóa | Các audit 2026-07-02/03 đã remediate xong; các plan/snapshot đã được thay thế bởi `docs/platform-help/`, `docs/SERVER_RUNBOOK.md`, `docs/STAGING_OPERATIONS.md`, `docs/GCP_INVENTORY.md` và `FUNC_LOGIC/` |

### Pass 30 (2026-12-21) — Dọn thư mục `FUNC_TEST/`

| File / Thư mục | Hành động | Lý do |
| --- | --- | --- |
| `FUNC_TEST/` (`INDEX.md`, `01_BIOMIXING_TEST_MATRIX.md`) | Xóa | Đã bỏ theo yêu cầu người dùng |

### Pass 31 (2026-12-21) — Dọn thư mục `SPECIFICATION/`

| File / Thư mục | Hành động | Lý do |
| --- | --- | --- |
| `SPECIFICATION/CRAVEVA_SYSTEM_SPECIFICATION_EN.md`, `GCP_AND_CLOUDSQL_SNAPSHOT.md`, `INDEX.md` | Xóa | Lỗi thời (Laravel 11, snapshot GCP cũ 2026-04/05), đã có `MASTER_DOCUMENTATION.md`, `docs/GCP_INVENTORY.md`, `docs/SERVER_RUNBOOK.md` |
| `SPECIFICATION/MENU_ROUTES_AND_CACHE.md`, `SPECIFICATION/SIGN_UP_FLOW_AUDIT.md` | Chuyển về `docs/` | Giữ lại tài liệu kỹ thuật còn giá trị tại `docs/MENU_ROUTES_AND_CACHE.md` và `docs/SIGN_UP_FLOW_AUDIT.md` |

### Pass 32 (2026-12-21) — Dọn doc & script one-off lỗi thời

| File / Thư mục | Hành động | Lý do |
| --- | --- | --- |
| `docs/LARAVEL_11_UPGRADE.md` | Xóa | Tài liệu nâng cấp Laravel 10 → 11 cũ; dự án đã lên Laravel 13 |
| `scripts/` (7 script one-off: `demo-so-do-invoice.ps1`, `staging-pull-keep-htaccess.ps1`, `cleanup_redundant_client_custom_fields.php`, `blade_html_comments_to_blade.php`, `audit_company_devtools.php`, `audit_orphan_controllers.php`, `bulk_translate_file.py`) | Xóa | Script chạy một lần / demo / Apache cũ, không còn dùng trong vận hành hiện tại |
