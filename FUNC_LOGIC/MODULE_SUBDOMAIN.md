---
type: module-spec
category: platform-modules
tags: [func-logic, subdomain, purchase, pricing, ai, security]
---

﻿# Subdomain Business Logic

Status: Audited (2026-12-21). Đã đối chiếu source code thực tế trong `Modules/Subdomain/`.

## Module Metadata

- Module: Subdomain
- Alias: subdomain
- Provider: Modules\Subdomain\Providers\SubdomainServiceProvider
- Source root: Modules/Subdomain/

## Business Purpose

Quản lý định tuyến subdomain cho tenant, tra cứu workspace (`signin` / `forgot-company`), kiểm tra domain khả dụng, chặn `banned-subdomains` và gửi thông báo URL công ty.

## Main Business Flow Draft

- **`SubdomainCheck` middleware**:
  - Nếu truy cập ở domain chính (`main_application_subdomain` hoặc `getDomain()`) vào route `login`, tự động redirect sang `/signin` (`front.workspace`).
  - Nếu truy cập bằng `Company->sub_domain` hợp lệ, cho phép các route `login`, `password.request`, `password.reset`, `logout` (và `front.signup.index` nếu module `Affiliate` đang bật); các route khác redirect về `login`.
  - Nếu không khớp domain chính và không tìm thấy `Company`, hiển thị trang `companyNotFound`.
- **Quên workspace / Thông báo URL**:
  - `CompanyUrlEvent` được xử lý bởi `ForgotCompanyListener`, gửi `CompanyUrlNotification` tới các user có role `admin` thuộc `company_id`.
- **Quản lý Banned Subdomains**:
  - Super-admin quản lý danh sách subdomain bị cấm qua `/account/banned-subdomains` (`BannedSubdomainController`).

## Code Evidence

### Routes

- Modules/Subdomain/Routes/api.php (trống — không có API route)
- Modules/Subdomain/Routes/web.php

### Route Entry Points Snapshot

- Modules/Subdomain/Routes/web.php:45-52 (`web`, `SubdomainCheck`, `DisableFrontend`): `/`, `/contact`, `/contact-us`, `/features`, `/pricing`, `POST check-domain` (`front.check-domain` -> `SubdomainController::checkDomain`).
- Modules/Subdomain/Routes/web.php:55-59 (`web`, `SubdomainCheck`): Fortify `GET /login` (`login`), `GET /forgot-password` (`password.request`), `GET /reset-password/{token}` (`password.reset`).
- Modules/Subdomain/Routes/web.php:61-68 (`SubdomainCheck`): `GET/POST /super-admin-login` (Fortify `AuthenticatedSessionController`), `GET/POST forgot-company` (`SubdomainController`), `GET signin` (`front.workspace` -> `SubdomainController::workspace`), `GET signup` (`front.signup.index` -> `CompanyRegisterController::index`).
- Modules/Subdomain/Routes/web.php:70-75 (`auth`, `prefix => 'account'`): `GET/PUT banned-subdomains` & `DELETE banned-subdomains/{keyIndex}` (`BannedSubdomainController`), `POST notify/domain` (`notify.domain` -> `SubdomainController::notifyDomain`).

### Controllers

- Modules/Subdomain/Http/Controllers/BannedSubdomainController.php
- Modules/Subdomain/Http/Controllers/SubdomainController.php

### Entities / Models

- Modules/Subdomain/Entities/SubdomainSetting.php

### Middleware, Events & Listeners

- Modules/Subdomain/Http/Middleware/SubdomainCheck.php
- Modules/Subdomain/Http/Middleware/CompanyNotFound.php
- Modules/Subdomain/Events/CompanyUrlEvent.php
- Modules/Subdomain/Listeners/ForgotCompanyListener.php
- Modules/Subdomain/Notifications/CompanyUrlNotification.php

### Services

- Chưa thấy service riêng trong module.

### Views Snapshot

- Modules/Subdomain/Resources/views/forgot-company.blade.php
- Modules/Subdomain/Resources/views/forgot-subdomain.blade.php
- Modules/Subdomain/Resources/views/iframe.blade.php
- Modules/Subdomain/Resources/views/login-subdomain.blade.php
- Modules/Subdomain/Resources/views/saas/forgot-company.blade.php
- Modules/Subdomain/Resources/views/saas/workspace.blade.php
- Modules/Subdomain/Resources/views/sections/superadmin/setting-sidebar.blade.php
- Modules/Subdomain/Resources/views/super-admin/company/create.blade.php
- Modules/Subdomain/Resources/views/super-admin/company/edit.blade.php
- Modules/Subdomain/Resources/views/super-admin/company/script.blade.php
- Modules/Subdomain/Resources/views/super-admin/setting/edit.blade.php
- Modules/Subdomain/Resources/views/workspace.blade.php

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

- Chưa map tài liệu liên quan.

## Next Audit Checklist

- [ ] Đọc controller chính và ghi lại từng action create/update/delete/status.
- [ ] Đối chiếu DB schema/migration với entity fillable/casts/relations.
- [ ] Mở UI route chính và xác nhận workflow thực tế.
- [ ] Kiểm tra permission/menu/role gating.
- [ ] Ghi test URL và dữ liệu mẫu để UAT.
