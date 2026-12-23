---
type: technical-guide
category: architecture
tags: [docs, architecture, overlap-audit, modules, coupling, refactor]
---

# Báo cáo Kiểm toán Chồng chéo & Phụ thuộc chéo (`app/` ↔ `Modules/`)

**Ngày kiểm toán:** 2026-12-21 _(Cập nhật tiến độ: 2026-12-22)_  
**Phạm vi quét:** Toàn bộ `app/`, `resources/views/`, và 26 module trong `Modules/` (loại trừ `vendor/`, `node_modules/`, `packages/`).

---

## Khái niệm: "Core" và `Modules/` trong dự án này

- **Core (Phần lõi):** Toàn bộ bộ khung chính của dự án nằm ở thư mục `app/`, `resources/views/`, và `routes/` ở ngoài cùng — tức là những phần **luôn luôn tồn tại** như Đăng nhập, Công ty, Nhân viên (`Employee`), Khách hàng (`Client`), Sản phẩm (`Product`), Đơn hàng (`Order`), Báo giá (`Estimate`), Hóa đơn (`Invoice`), Dự án (`Project`), Sidebar, Cài đặt...
- **`Modules/` (26 module cắm thêm):** Các phân hệ mở rộng (`Pricing`, `Payroll`, `Production`, `Purchase`, `Warehouse`, `Zoom`, `QRCode`…) — những thứ **có thể bật hoặc tắt** theo từng gói cước khách hàng mua.
- **Nguyên tắc chuẩn:**
  - `Modules/` → gọi vào `Core`: **Đúng** (ví dụ `Payroll` đọc danh sách Nhân viên từ `Core`).
  - `Core` → gọi cứng ngược vào `Modules/`: **Nên tránh** (vì nếu tắt hoặc gỡ 1 module đi mà `Core` vẫn import trực tiếp class bên trong module đó, các màn hình gốc sẽ có nguy cơ bị lỗi).

---

## 0. Tiến độ gỡ rối đã hoàn thành (Cập nhật 2026-12-22)

| Hạng mục | Trước | Sau | Trạng thái | Ghi chú |
| :--- | :---: | :---: | :---: | :--- |
| **`Core → Modules/Pricing`** | 3 file | **0 file** | ✅ **Đã gỡ xong** | Tách qua `App\Contracts\PricingResolverContract` (`DefaultPricingResolver` / `ModulePricingResolver`); kiểm tra đúng gói `pricing` của tenant. |
| **`Core → Modules/Payroll`** | 2 file | **0 file** | ✅ **Đã gỡ xong** | Tách `EmployeeController` qua `App\Contracts\PayrollEmployeeContract` và bỏ tham chiếu cứng `PayrollSetting::MODULE_NAME` ở `people-sidebar-accordions.blade.php`. |
| **`Core → Modules/Production`** | 4 file | **0 file** | ✅ **Đã gỡ xong** | Tách `OrderController`, `EstimateController`, `EstimateProductionBomCopier`, `copy-production-bom.blade.php` qua `App\Contracts\ProductionIntegrationContract`. |
| **`Core → Modules/Performance`** | 1 file | **0 file** | ✅ **Đã gỡ xong** | Bỏ tham chiếu cứng `PerformanceSetting::MODULE_NAME` ở `people-sidebar-accordions.blade.php`. |
| **`Core → 10 add-on modules khác`** | 3 file (`menu.blade.php`, `AuditDeveloperToolsCommand`, `DailyScheduleReminder`) | **0 file** | ✅ **Đã gỡ xong** | Gỡ sạch tham chiếu cứng tới `Asset`, `Policy`, `QRCode`, `Biolinks`, `Biometric`, `Webhooks`, `ServerManager`, `Zoom`, `DeveloperTools`, `Recruit` khỏi Core. |
| **`Core → Modules/Purchase`** | 11 file | **6 file Eloquent relation** _(0 Controller/View/Helper/Trait)_ | ✅ **Đã tách lớp thực thi** | Tạo `App\Contracts\PurchaseIntegrationContract` (`DefaultPurchaseIntegration` / `ModulePurchaseIntegration`); gỡ sạch khỏi `InvoiceController`, `ImportExcel`, `CompanyDocumentTerms`, `CustomFieldGroup`, `orders/ajax/show.blade.php`. Giữ nguyên 6 Model relation (`DeliveryOrder`, `Grn`, `Order`, `Product`, `InvoiceItems`, `StockMovement`) để không vỡ eager loading ở v1. |
| **`Core → Modules/Warehouse`** | 19 file | **5 file Eloquent relation** _(0 Controller/Observer/Service/View/Trait)_ | ✅ **Đã tách lớp thực thi** | Tạo `App\Contracts\WarehouseIntegrationContract` + `App\Exceptions\WarehouseOperationException`; gỡ sạch khỏi 13 file thực thi của Core (`InvoiceController`, `InvoiceObserver`, `OrderController`, `CreditNoteObserver`, `CreditNoteItemObserver`, `ClientController`, `ClientImportProcessor`, `AiIntegrationOrdersController`, `AiOrderWebhookOrderCreationService`, `DocumentLineUnitPricing`, `OrderProductUnitPrice`, `ImportExcel`, `bom-lines.blade.php`). Giữ nguyên 5 Model relation (`ClientDetails`, `CreditNoteItem`, `DeliveryOrder`, `Grn`, `StockMovement`) ở v1. |
| **`Purchase → Modules/Pricing`** | 1 file | **0 file** | ✅ **Đã gỡ xong** | Chuyển `PurchaseProductsDataTable.php` sang `App\Contracts\PricingResolverContract` (đồng thời đảm bảo check đúng gói `pricing` của tenant). |
| **Vòng lặp `Warehouse ↔ Production`** | 1 file ngược | **0 file ngược** | ✅ **Đã cắt đứt** | Bỏ `use Modules\Production\Entities\ProductionBatch` trong `WarehouseProductBatchController.php`. |
| **Vòng lặp `Production ↔ Purchase`** | 3 file `Purchase → Production` | **0 file** | ✅ **Đã cắt đứt** | Chuyển `sidebar.blade.php`, `SalesDoService`, `ProductionFgInventoryLedgerSync` sang dùng `App\Contracts\ProductionIntegrationContract`. |
| **`Warehouse → Purchase`** | 7 file | **6 file** | 🔄 **Đang gỡ** | Đã gỡ `ProductUnitConversionSyncService.php`; còn 6 file (4 service tồn kho + 2 console command). |
| **Logic bán gói (`Packages`)** | Lộn xộn / 3 bug | **Đã chuẩn hóa** | ✅ **Đã sửa xong** | Ẩn `developertools`, `languagepack`, `cybersecurity`, `lineintegration`; tự động bật module phụ thuộc; sửa bug `is_recommended => 0` và xóa cache `user_modules_*`. |
| **Custom Fields (`CustomField*`)** | 7 lỗi logic | **Đã vá sạch** | ✅ **Đã sửa xong** | Lọc module theo `user_modules()` khi tạo mới, bỏ `\GuzzleHttp\json_encode`, sửa `generateUniqueSlug` bỏ qua `$ignoreId`, thống nhất `PurchaseProduct::CUSTOM_FIELD_MODEL`, sửa `belongsTo`, sửa HTML SuperAdmin, chuẩn hóa `CONCAT('field_', ...)`. |
| **Trùng ghi `Product` (`ProductController` vs `PurchaseProductController`)** | Copy-paste 2 nơi | **Gom qua `ProductCatalogService`** | ✅ **Đã chuẩn hóa (v1)** | Tạo `App\Services\ProductCatalogService` thống nhất ~20 trường chung + file upload + Custom Fields; tự chuyển hướng nhân viên vào `/account/products` sang `purchase-products` khi bật gói `purchase`. |
| **`Core → Modules/Gitlab`** | 1 file | **1 file** | ⏸️ **Giữ nguyên** | Giữ theo yêu cầu để dự phòng tích hợp GitLab sau này (đã bọc `module_enabled('Gitlab')`, không gây lỗi). |

---

## 1. Tổng hợp số liệu chồng chéo hiện tại (Sau đợt gỡ Ưu tiên 1–2 & dọn Core — 2026-12-22)

| Loại chồng chéo / phụ thuộc chéo | Số lượng hiện tại | Mức độ nghiêm trọng |
| :--- | :--- | :--- |
| **1. Core (`app/` & `resources/views/`) phụ thuộc ngược vào `Modules/*`** | **0 Controller/Observer/Service/View/Trait** gọi trực tiếp bất kỳ add-on module nào _(chỉ còn 6 Model Eloquent relation → `Purchase`, 5 Model Eloquent relation → `Warehouse`, và 1 file `Gitlab` giữ lại có chủ đích)_ ✅ | **Thấp (Đã kiểm soát)** |
| **2. Vòng lặp phụ thuộc 2 chiều giữa các Module (Circular Dependencies)** | **1 cặp vòng lặp còn lại** (`Purchase ↔ Warehouse`) — _đã cắt đứt `Production ↔ Warehouse` ✅ và `Production ↔ Purchase` ✅_ | **Cao** |
| **3. Phụ thuộc chéo 1 chiều giữa các Module** | **19 cạnh phụ thuộc** _(đã gỡ `Purchase → Pricing` ✅; còn `Recruit → Zoom/Payroll`, `Onboarding → Recruit`, `Letter → Webhooks`, `Webhooks → 11 modules`)_ | **Trung bình** |
| **4. Bảng/Model Core bị ≥ 2 Module cùng đọc/ghi trực tiếp** | **35 Core Models** _(nặng nhất: `Project` 9 module, `EmployeeDetails` 7 module, `Product` / `Order` / `ClientDetails` 5 module, `Invoice` / `Expense` / `Task` 4 module)_ | **Cao** |
| **5. Trùng Controller / Model đặt sai tầng** | **3 điểm còn lại** (`ProductController` vs `PurchaseProductController`; `App\Models\Grn` & `DeliveryOrder` ở Core nhưng xử lý ở `Modules/Purchase`; `App\Models\StockMovement` ở Core nhưng thuộc `Warehouse`/`Production`) | **Trung bình – Cao** |

---

## 2. Chi tiết từng nhóm chồng chéo

### Nhóm A — Vòng lặp phụ thuộc 2 chiều (Còn 1/3 cặp)

Đây là nút thắt kiến trúc lớn nhất của toàn bộ ERP:

1. **`Purchase` ↔ `Warehouse`** _(đang còn)_:
   - `Purchase → Warehouse`: **23 file** dùng 13 symbol (`Warehouse`, `WarehouseProductStock`, `WarehouseProductBatch`, `WarehouseMovementsDataTable`, `SalesShipmentStockService`…).
   - `Warehouse → Purchase`: **6 file** _(đã gỡ `ProductUnitConversionSyncService.php` ✅; còn 4 service tồn kho `SalesShipmentStockService`, `VendorCreditWarehouseStockService`, `CreditNoteWarehouseStockService`, `OrderCompletionShippedSalesDoGate` + 2 console command)_.
2. ~~**`Production` ↔ `Warehouse`**~~ → ✅ **ĐÃ CẮT ĐỨT (2026-12-22)**:
   - `Production → Warehouse`: **16 file** (1 chiều chuẩn).
   - `Warehouse → Production`: **0 file** _(đã gỡ khỏi `WarehouseProductBatchController.php`)_.
3. ~~**`Production` ↔ `Purchase`**~~ → ✅ **ĐÃ CẮT ĐỨT (2026-12-22)**:
   - `Production → Purchase`: **2 file** (1 chiều: `PurchaseManagementSetting`, `ProductionFgInventoryLedgerSync`).
   - `Purchase → Production`: **0 file** _(đã chuyển `sidebar.blade.php`, `SalesDoService.php`, `ProductionFgInventoryLedgerSync.php` sang `ProductionIntegrationContract`)_.

---

### Nhóm B — Core (`app/` & `resources/views/`) phụ thuộc ngược vào Add-on Modules

Theo nguyên tắc modular, **Module được gọi Core**, nhưng **Core không được import thẳng class bên trong Module**. Hiện tại Core đang gọi ngược:

- ~~**`Core → Modules/Pricing`**~~ → ✅ **ĐÃ GỠ SẠCH (2026-12-22)**: **0 file** (dùng `App\Contracts\PricingResolverContract`).
- ~~**`Core → Modules/Production`**~~ → ✅ **ĐÃ GỠ SẠCH (2026-12-22)**: **0 file** (dùng `App\Contracts\ProductionIntegrationContract`).
- ~~**`Core → Modules/Payroll`**~~ → ✅ **ĐÃ GỠ SẠCH (2026-12-22)**: **0 file** (dùng `App\Contracts\PayrollEmployeeContract`).
- ~~**`Core → 11 add-on modules nhỏ`** (`Asset`, `Biolinks`, `Biometric`, `DeveloperTools`, `Performance`, `Policy`, `QRCode`, `Recruit`, `ServerManager`, `Webhooks`, `Zoom`)~~ → ✅ **ĐÃ GỠ SẠCH (2026-12-22)**: **0 file**.
- **`Core → Modules/Warehouse` (5 file Model Eloquent relation — đã gỡ 13/18 file code thực thi ✅):** Đã tách toàn bộ 13 file Controller/Observer/Service/Support/Trait/View qua `App\Contracts\WarehouseIntegrationContract` và `App\Exceptions\WarehouseOperationException`; chỉ giữ lại 5 quan hệ Eloquent (`ClientDetails`, `CreditNoteItem`, `DeliveryOrder`, `Grn`, `StockMovement`) ở v1.
- **`Core → Modules/Purchase` (6 file Model Eloquent relation — đã gỡ 5/11 file thực thi ✅):** Đã tách `InvoiceController`, `ImportExcel`, `CompanyDocumentTerms`, `CustomFieldGroup`, `orders/ajax/show.blade.php` qua `App\Contracts\PurchaseIntegrationContract`; chỉ giữ lại 6 quan hệ Eloquent (`DeliveryOrder`, `Grn`, `Order`, `Product`, `InvoiceItems`, `StockMovement`) ở v1.
- **`Core → Modules/Gitlab` (1 file Core — Giữ lại có chủ đích):** Tham chiếu `Modules\Gitlab\Entities\GitlabProject/GitlabSetting/GitlabTask` (bọc trong `if (module_enabled('Gitlab'))`, giữ lại để dự phòng phát triển tích hợp GitLab sau này).

---

### Nhóm C — Phụ thuộc chéo 1 chiều giữa các Module

- ~~**`Purchase → Pricing`**~~ → ✅ **ĐÃ GỠ SẠCH (2026-12-22)**: **0 file** (`PurchaseProductsDataTable` dùng `App\Contracts\PricingResolverContract`).
- **`Recruit → Zoom`** (5 file): tạo lịch phỏng vấn Zoom (`ZoomMeeting`, `ZoomSetting`).
- **`Recruit → Payroll`** (1 file): gọi `SalaryComponent` & `EmployeeMonthlySalaryController`.
- **`Onboarding → Recruit`** (1 file): dùng `OnboardingStartEvent`.
- **`Letter → Webhooks`** (1 file): đọc `WebhooksLog`.
- **`Webhooks → 6 Modules`** (`Asset`, `Letter`, `Purchase`, `Recruit`, `Warehouse`, `Zoom` trong `$modelMap` của `WebhooksServiceProvider.php` — _5 module còn lại chỉ nằm trong `WebhookIntegrationTest.php`_): **An toàn runtime** vì đã bọc `class_exists(...)`, chỉ là điểm cải thiện kiến trúc (không phải bug, không cần gấp trên v1).

---

### Nhóm D — 35 Core Domain Models bị nhiều Module cùng truy cập trực tiếp

Các bảng lõi chịu tải chồng chéo nhiều nhất (ngoài `User`, `Company`, `Role`, `Currency`):

- **`Project` (9 module):** `EInvoice`, `Payroll`, `Performance`, `Production`, `ProjectRoadmap`, `ServerManager`, `Sms`, `Webhooks`, `Zoom`.
- **`EmployeeDetails` (7 module):** `Biometric`, `Onboarding`, `Payroll`, `Performance`, `Policy`, `Recruit`, `Webhooks`.
- **`Product` (5 module):** `Pricing`, `Production`, `Purchase`, `Warehouse`, `Webhooks` _(kèm trùng `ProductController` ở Core và `PurchaseProductController` ở `Purchase`)_.
- **`Order` (5 module):** `Production`, `Purchase`, `Sms`, `Warehouse`, `Webhooks` _(kèm `OrderItems` bị `Purchase` & `Warehouse` cùng chạm)_.
- **`ClientDetails` (5 module):** `EInvoice`, `Pricing`, `ServerManager`, `Warehouse`, `Webhooks`.
- **`Invoice` (4 module):** `EInvoice`, `Sms`, `Warehouse`, `Webhooks`.
- **`Expense` (4 module):** `Payroll`, `Purchase`, `Sms`, `Webhooks`.
- **`StockMovement` (2 module):** Model nằm ở `app/Models/StockMovement.php` nhưng nghiệp vụ thuộc `Warehouse` & `Production`.
- **`Grn` & `DeliveryOrder`:** Model nằm ở `app/Models/` nhưng toàn bộ controller/service xử lý nằm ở `Modules/Purchase`.

---

## 3. Cách giải quyết (Theo 2 chiến lược: Gỡ rối trên `v1` vs Thiết kế sạch cho `v2`)

### Chiến lược 1 — Nếu tiếp tục gỡ rối & tối ưu trên `v1` (Ít rủi ro, làm cuốn chiếu)

1. **Dọn ngay các điểm nhỏ an toàn 100%:**
   - Gỡ tham chiếu ma `Modules\Gitlab\*` ở Core.
   - Bọc các chỗ Core gọi `Modules/Pricing`, `Modules/Warehouse`, `Modules/Purchase` qua **Interface/Contract đặt ở `app/Contracts/`** (ví dụ `PricingResolverContract`, `InventoryPostingContract`), đăng ký implementation trong `ServiceProvider` của từng module và có **Null/Fallback implementation** khi module bị tắt → **Core không bao giờ crash khi tắt module**.
2. **Phá 3 vòng lặp `Purchase ↔ Warehouse ↔ Production` theo hướng 1 chiều (Event-Driven + Service Contract):**
   - Đặt **`Warehouse` làm tầng nền (Inventory Core)** — chỉ nhận lệnh nhập/xuất/giữ chỗ qua Service (`StockMovementService`, `StockReservationService`), **không import ngược Entity của `Purchase` hay `Production`**.
   - `Purchase` và `Production` chỉ được phép gọi xuống `Warehouse` (1 chiều); khi cần phản hồi trạng thái (như GRN received, Production batch completed) thì phát **Domain Event** (`GoodsReceived`, `ProductionBatchCompleted`) thay vì gọi chéo model nhau.
3. **Thống nhất chủ sở hữu (Single Owner) cho `Product` & `Sales DO`:**
   - Mọi thao tác ghi `products` đi qua 1 service chung (ví dụ `ProductCatalogService`), tránh sửa 1 logic phải sửa cả `ProductController` lẫn `PurchaseProductController`.
   - Không di chuyển file vật lý của `App\Models\Grn` / `StockMovement` trong `v1` để tránh vỡ namespace ở các migration & test cũ; chỉ gom quyền ghi qua 1 Service duy nhất.
4. **Đảo ngược phụ thuộc của `Webhooks`:**
   - Thay vì `Modules/Webhooks` import cứng 11 module khác, để từng module tự đăng ký model/variable vào `WebhookRegistry` trong `ServiceProvider::boot()` của chính module đó.

---

### Chiến lược 2 — Nếu xây `Craveva v2` sạch từ đầu (Triệt để 100%)

Thiết kế **4 tầng phụ thuộc 1 chiều nghiêm ngặt** (cấm tuyệt đối tầng dưới gọi ngược tầng trên và cấm 2 module ngang hàng gọi chéo nhau):

1. **Tầng 0 — Platform & SaaS (`SuperAdmin`, `Tenant`, `Auth/RBAC`, `Packages`):** Tách hẳn Landing Page marketing ra khỏi thư mục `super-admin`.
2. **Tầng 1 — Master Data (`Clients`, `Vendors`, `Products`, `Units/UOM`, `Employees`):** Là chủ sở hữu duy nhất của bảng `products`, `clients`, `employees`.
3. **Tầng 2 — Inventory & Pricing Engine (`Warehouse`, `Pricing`):** Chỉ phụ thuộc Tầng 1 (`Products`, `Clients`), cung cấp Contract/API nội bộ cho Tầng 3.
4. **Tầng 3 — Business Transactions (`Sales` [Quote/SO/Sales DO/Invoice], `Purchase` [PO/GRN/Bill], `Production` [BOM/Work Order/Batch], `HR/Payroll`):**
   - **Tách `Sales DO` về đúng `Sales`**, trả `Purchase` về đúng phạm vi mua hàng (PO/GRN/Bill).
   - Giao tiếp giữa `Sales`, `Purchase`, `Production` hoàn toàn qua **Contract/Event**, không bao giờ có vòng lặp 2 chiều.
