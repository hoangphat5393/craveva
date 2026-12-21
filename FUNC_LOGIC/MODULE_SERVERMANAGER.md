---
type: module-spec
category: platform-modules
tags: [func-logic, servermanager, purchase, recruit, ai, devops]
---

﻿# ServerManager Business Logic

Status: Audited (2026-12-21). Đã đối chiếu source code thực tế trong `Modules/ServerManager/`.

## Module Metadata

- Module: ServerManager
- Alias: servermanager
- Provider: Modules\ServerManager\Providers\ServerManagerServiceProvider, Modules\ServerManager\Providers\EventServiceProvider
- Source root: Modules/ServerManager/

## Business Purpose

Quản lý provider, server hosting, domain, tra cứu DNS (Google DNS), ghi nhận `ServerLog`, và cảnh báo hết hạn domain/hosting.

## Main Business Flow Draft

- Khai báo `ServerProvider`, `ServerHosting`, `ServerDomain`.
- `ServerDomainObserver` và `ServerHostingObserver` tự động ghi `ServerLog` (action `created`/`updated`, `performed_by`, `description`) và dispatch `DomainCreated`/`DomainUpdated`/`HostingCreated`/`HostingUpdated`.
- `DnsLookupService` tra cứu các bản ghi DNS (`A`, `AAAA`, `CNAME`, `MX`, `TXT`, `NS`, `SOA`, `PTR`) qua Google DNS (`https://dns.google.com/resolve`).
- `CheckExpiringDomainsJob` và `CheckExpiringHostingsJob` kiểm tra các domain/hosting `active` bật `expiry_notification` đến hạn theo `notification_days_before` và gửi `DomainExpiringNotification` / `HostingExpiringNotification` tới các admin của company.

## Code Evidence

### Routes

- Modules/ServerManager/Routes/api.php (nhóm `middleware => 'auth:sanctum'`, `prefix => 'server-manager'`)
- Modules/ServerManager/Routes/web.php (nhóm `middleware => 'auth'`, `prefix => 'account/server-manager'`)

### Route Entry Points Snapshot

- Modules/ServerManager/Routes/api.php:10 GET `/server-manager/statistics` -> `ServerManagerController::getStatistics`
- Modules/ServerManager/Routes/api.php:11 GET `/server-manager/activities` -> `ServerManagerController::getRecentActivities`
- Modules/ServerManager/Routes/api.php:14-18 `/server-manager/hosting` (`index`, `store`, `show`, `update`, `destroy` -> `HostingController`)
- Modules/ServerManager/Routes/api.php:22-26 `/server-manager/domain` (`index`, `store`, `show`, `update`, `destroy` -> `DomainController`)
- Modules/ServerManager/Routes/web.php:27-29 `/account/server-manager/` (`index`, `statistics`, `activities` -> `ServerManagerController`)
- Modules/ServerManager/Routes/web.php:35-40 `/account/server-manager/hosting` (`export-all`, `apply-quick-action`, `change-status`, resource -> `HostingController`)
- Modules/ServerManager/Routes/web.php:46-56 `/account/server-manager/domain` (`export-all`, `apply-quick-action`, `change-status`, `{id}/dns-details`, `{id}/dns-health`, resource -> `DomainController`)
- Modules/ServerManager/Routes/web.php:62-68 `/account/server-manager/provider` (`export-all`, `get-url`, `apply-quick-action`, `change-status`, resource -> `ProviderController`)

### Controllers

- Modules/ServerManager/Http/Controllers/DomainController.php
- Modules/ServerManager/Http/Controllers/HostingController.php
- Modules/ServerManager/Http/Controllers/ProviderController.php
- Modules/ServerManager/Http/Controllers/ServerManagerController.php

### Entities / Models

- Modules/ServerManager/Entities/ServerDomain.php
- Modules/ServerManager/Entities/ServerHosting.php
- Modules/ServerManager/Entities/ServerLog.php
- Modules/ServerManager/Entities/ServerManagerGlobalSetting.php
- Modules/ServerManager/Entities/ServerProvider.php
- Modules/ServerManager/Entities/ServerSetting.php
- Modules/ServerManager/Entities/ServerType.php

### Services

- Modules/ServerManager/Services/DnsLookupService.php (Google DNS `https://dns.google.com/resolve`)
- Modules/ServerManager/Services/DomainService.php
- Modules/ServerManager/Services/HostingService.php

### Jobs, Observers & Notifications

- Modules/ServerManager/Jobs/CheckExpiringDomainsJob.php
- Modules/ServerManager/Jobs/CheckExpiringHostingsJob.php
- Modules/ServerManager/Observers/ServerDomainObserver.php
- Modules/ServerManager/Observers/ServerHostingObserver.php
- Modules/ServerManager/Notifications/DomainExpiringNotification.php
- Modules/ServerManager/Notifications/HostingExpiringNotification.php

### Views Snapshot

- Modules/ServerManager/Resources/views/dashboard/index.blade.php
- Modules/ServerManager/Resources/views/dashboard/recent-activities.blade.php
- Modules/ServerManager/Resources/views/domain/ajax/create.blade.php
- Modules/ServerManager/Resources/views/domain/ajax/edit.blade.php
- Modules/ServerManager/Resources/views/domain/ajax/show.blade.php
- Modules/ServerManager/Resources/views/domain/create.blade.php
- Modules/ServerManager/Resources/views/domain/index.blade.php
- Modules/ServerManager/Resources/views/domain/show.blade.php
- Modules/ServerManager/Resources/views/hosting/ajax/activities.blade.php
- Modules/ServerManager/Resources/views/hosting/ajax/associated-domains.blade.php
- Modules/ServerManager/Resources/views/hosting/ajax/billing.blade.php
- Modules/ServerManager/Resources/views/hosting/ajax/create.blade.php
- Modules/ServerManager/Resources/views/hosting/ajax/edit.blade.php
- Modules/ServerManager/Resources/views/hosting/ajax/hosting-information.blade.php
- Modules/ServerManager/Resources/views/hosting/ajax/show.blade.php
- Modules/ServerManager/Resources/views/hosting/ajax/statistics.blade.php
- Modules/ServerManager/Resources/views/hosting/create.blade.php
- Modules/ServerManager/Resources/views/hosting/index.blade.php
- Modules/ServerManager/Resources/views/hosting/show.blade.php
- Modules/ServerManager/Resources/views/provider/ajax/create.blade.php
- Modules/ServerManager/Resources/views/provider/ajax/create_provider.blade.php
- Modules/ServerManager/Resources/views/provider/ajax/edit.blade.php
- Modules/ServerManager/Resources/views/provider/ajax/show.blade.php
- Modules/ServerManager/Resources/views/provider/create.blade.php
- Modules/ServerManager/Resources/views/provider/index.blade.php
- Modules/ServerManager/Resources/views/provider/show.blade.php
- Modules/ServerManager/Resources/views/sections/sidebar.blade.php
- Modules/ServerManager/Resources/views/test-sidebar.blade.php
- Modules/ServerManager/Resources/views/test-translations.blade.php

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
