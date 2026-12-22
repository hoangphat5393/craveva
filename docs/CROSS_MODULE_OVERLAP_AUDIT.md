---
type: technical-guide
category: architecture
tags: [docs, architecture, overlap-audit, modules, coupling, refactor]
---

# Báo cáo Kiểm toán Chồng chéo & Phụ thuộc chéo (`app/` ↔ `Modules/`)

**Ngày kiểm toán:** 2026-12-21  
**Phạm vi quét:** Toàn bộ `app/`, `resources/views/`, và 26 module trong `Modules/` (loại trừ `vendor/`, `node_modules/`, `packages/`).

---

## 1. Tổng hợp số liệu chồng chéo toàn hệ thống

| Loại chồng chéo / phụ thuộc chéo                                          | Số lượng đo được                                                                                                                                                                                                                                                         | Mức độ nghiêm trọng                                               |
| :------------------------------------------------------------------------ | :----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | :---------------------------------------------------------------- |
| **1. Core (`app/` & `resources/views/`) phụ thuộc ngược vào `Modules/*`** | **35+ file Core** trỏ vào **17 module** _(19 file → `Warehouse`, 11 file → `Purchase`, 4 file → `Production`, 3 file → `Pricing`, 2 file → `Payroll`, 1 file → `Gitlab` không tồn tại…)_                                                                                 | **Cao** — tắt module có thể gây lỗi Core                          |
| **2. Vòng lặp phụ thuộc 2 chiều giữa các Module (Circular Dependencies)** | **3 cặp vòng lặp** (`Purchase ↔ Warehouse`, `Production ↔ Warehouse`, `Production ↔ Purchase`)                                                                                                                                                                           | **Rất cao** — không thể tách rời hay tắt độc lập 1 trong 3 module |
| **3. Phụ thuộc chéo 1 chiều giữa các Module**                             | **20 cạnh phụ thuộc** (`Purchase → Pricing`, `Recruit → Zoom/Payroll`, `Onboarding → Recruit`, `Letter → Webhooks`, `Webhooks → 11 modules`)                                                                                                                             | **Trung bình**                                                    |
| **4. Bảng/Model Core bị ≥ 2 Module cùng đọc/ghi trực tiếp**               | **35 Core Models** _(nặng nhất: `Project` 9 module, `EmployeeDetails` 7 module, `Product` / `Order` / `ClientDetails` 5 module, `Invoice` / `Expense` / `Task` 4 module)_                                                                                                | **Cao** — dễ xung đột dữ liệu & vỡ schema                         |
| **5. Trùng Controller / Model đặt sai tầng**                              | **4 điểm rõ rệt** (`ProductController` vs `PurchaseProductController`; `App\Models\Grn` & `DeliveryOrder` ở Core nhưng xử lý ở `Modules/Purchase`; `App\Models\StockMovement` ở Core nhưng thuộc `Warehouse`/`Production`; tham chiếu ma `Modules\Gitlab` không tồn tại) | **Trung bình – Cao**                                              |

---

## 2. Chi tiết từng nhóm chồng chéo

### Nhóm A — 3 Vòng lặp phụ thuộc 2 chiều (Tam giác dính chặt `Purchase ↔ Warehouse ↔ Production`)

Đây là nút thắt kiến trúc lớn nhất của toàn bộ ERP:

1. **`Purchase` ↔ `Warehouse`**:
   - `Purchase → Warehouse`: **23 file** dùng 13 symbol (`Warehouse`, `WarehouseProductStock`, `WarehouseProductBatch`, `WarehouseMovementsDataTable`, `SalesShipmentStockService`…).
   - `Warehouse → Purchase`: **7 file** dùng 9 symbol (`PurchaseBill`, `PurchaseProduct`, `PurchaseVendorCredit`, `PurchaseVendorItem`…).
2. **`Production` ↔ `Warehouse`**:
   - `Production → Warehouse`: **16 file** dùng 10 symbol (`Warehouse`, `WarehouseProductStock`, `WarehouseProductBatch`, `StockReservation`…).
   - `Warehouse → Production`: **1 file** (`ProductionBatch`).
3. **`Production` ↔ `Purchase`**:
   - `Production → Purchase`: **2 file** (`PurchaseManagementSetting`, `ProductionFgInventoryLedgerSync`).
   - `Purchase → Production`: **3 file** (`ProductionBatchOutput`, `ProductionTenantAccess`).

---

### Nhóm B — Core (`app/` & `resources/views/`) phụ thuộc ngược vào Add-on Modules

Theo nguyên tắc modular, **Module được gọi Core**, nhưng **Core không được import thẳng class bên trong Module**. Hiện tại Core đang gọi ngược:

- **`Core → Modules/Warehouse` (19 file Core):** `Warehouse`, `WarehouseImport`, `WarehouseBusinessException`…
- **`Core → Modules/Purchase` (11 file Core):** `PurchaseOrder`, `PurchaseInventory`, `DeliveryOrderItem`, `PurchaseManagementSetting`…
- **`Core → Modules/Production` (4 file Core):** `ProductionBom`, `ProductionBomLineCostCalculator`, `ProductionTenantAccess`.
- **`Core → Modules/Pricing` (3 file Core):** `PricingService`, `PricingTier`, `ClientProductPricing` (ví dụ `ClientsDataTable` ở Core `leftJoin('pricing_tiers')` và query `client_product_pricing`).
- **`Core → Modules/Payroll` (2 file Core):** `EmployeeMonthlySalary`, `PayrollSetting`.
- **`Core → Modules/Gitlab` (1 file Core — Dead Reference):** Tham chiếu `Modules\Gitlab\Entities\GitlabProject/GitlabSetting/GitlabTask` dù `Modules/Gitlab/` không tồn tại trong dự án.
- Các module khác bị Core gọi 1 file (thường là check `*Setting` / `*GlobalSetting`): `Asset`, `Biolinks`, `Biometric`, `DeveloperTools`, `Performance`, `Policy`, `QRCode`, `Recruit`, `ServerManager`, `Webhooks`, `Zoom`.

---

### Nhóm C — Phụ thuộc chéo 1 chiều giữa các Module

- **`Purchase → Pricing`** (1 file): dùng `PricingService`.
- **`Recruit → Zoom`** (5 file): tạo lịch phỏng vấn Zoom (`ZoomMeeting`, `ZoomSetting`).
- **`Recruit → Payroll`** (1 file): gọi `SalaryComponent` & `EmployeeMonthlySalaryController`.
- **`Onboarding → Recruit`** (1 file): dùng `OnboardingStartEvent`.
- **`Letter → Webhooks`** (1 file): đọc `WebhooksLog`.
- **`Webhooks → 11 Modules`** (`Affiliate`, `Asset`, `Biometric`, `Letter`, `Onboarding`, `Payroll`, `Performance`, `Purchase`, `Recruit`, `Warehouse`, `Zoom`): đăng ký Observer/Variable cho từng entity.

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
