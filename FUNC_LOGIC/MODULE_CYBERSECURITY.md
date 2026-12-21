---
type: module-spec
category: platform-modules
tags: [func-logic, cybersecurity, purchase, crm, ai, security]
---

﻿# CyberSecurity Business Logic

Status: Audited (2026-12-21). Đã đối chiếu source code thực tế trong `Modules/CyberSecurity/`.

## Module Metadata

- Module: CyberSecurity
- Alias: cybersecurity
- Provider: Modules\CyberSecurity\Providers\CyberSecurityServiceProvider, Modules\CyberSecurity\Providers\EventServiceProvider
- Source root: Modules/CyberSecurity/

## Business Purpose

Quản lý thiết lập bảo mật, blacklist IP/email, giới hạn đăng nhập, single-session và chống spam đăng ký hàng loạt.

## Main Business Flow Draft

- **4 Middleware bảo vệ**:
  - `BlackListIpMiddleware`: chặn 403 nếu IP request nằm trong `BlacklistIp`.
  - `BlackListEmailMiddleware`: với user đã đăng nhập, chặn 403 nếu email hoặc domain email (`@domain`) nằm trong `BlacklistEmail`.
  - `LoginExpiryMiddleware`: với user đã đăng nhập, kiểm tra `LoginExpiry` theo `user_id`; nếu `expiry_date->isPast()` thì logout và redirect về `login`.
  - `CyberSecurityMiddleware`:
    - **Auto-IP-blacklisting**: trên các POST `login`, `register`, `accept_invite`, `front.signup.store`, `front.client-register`, nếu có > 1 `User` đăng ký từ cùng `register_ip` trong 5 phút gần nhất thì tự động tạo `BlacklistIp` và trả 403.
    - **Rate-limiting & Lockout**: kiểm tra `BlacklistEmail`, đếm `RateLimiter` (`cybersecurity:login` theo `max_retries`, `lockout_time`, `extended_lockout_time` và `cybersecurity:loginLockout` theo `max_lockouts`, `reset_retries`). Khi đạt ngưỡng `alert_after_lockouts`, dispatch `LockoutEmailEvent` -> `LockoutEmailListener` gửi `LockoutEmailNotification` tới `CyberSecurity->email`.
    - **Single-session enforcement**: khi `auth()->check()` và `CyberSecurity->unique_session` bật (với `session.driver === 'database'`), xóa các session khác của cùng `user_id` trong bảng `sessions`.
- **Event Listeners**:
  - `LockoutEmailEvent` -> `LockoutEmailListener` (gửi email cảnh báo lockout).
  - `UserLoginEvent` -> `DifferentIpListener` (xóa rate limiter `cybersecurity:login` và `cybersecurity:loginLockout` cho IP khi đăng nhập thành công).

## Code Evidence

### Routes

- Modules/CyberSecurity/Routes/web.php

### Route Entry Points Snapshot

- Modules/CyberSecurity/Routes/web.php:23 Route::resource('blacklist-ip', BlacklistIpController::class);
- Modules/CyberSecurity/Routes/web.php:24 Route::resource('blacklist-email', BlacklistEmailController::class);
- Modules/CyberSecurity/Routes/web.php:25 Route::resource('login-expiry', LoginExpiryController::class);
- Modules/CyberSecurity/Routes/web.php:27 Route::resource('cybersecurity', CyberSecuritySettingController::class);

### Controllers

- Modules/CyberSecurity/Http/Controllers/BlacklistEmailController.php
- Modules/CyberSecurity/Http/Controllers/BlacklistIpController.php
- Modules/CyberSecurity/Http/Controllers/CyberSecuritySettingController.php
- Modules/CyberSecurity/Http/Controllers/LoginExpiryController.php

### Entities / Models

- Modules/CyberSecurity/Entities/BlacklistEmail.php
- Modules/CyberSecurity/Entities/BlacklistIp.php
- Modules/CyberSecurity/Entities/CyberSecurity.php
- Modules/CyberSecurity/Entities/CyberSecuritySetting.php
- Modules/CyberSecurity/Entities/LoginExpiry.php

### Middleware, Events, Listeners & Notifications

- Modules/CyberSecurity/Http/Middleware/CyberSecurityMiddleware.php
- Modules/CyberSecurity/Http/Middleware/BlackListIpMiddleware.php
- Modules/CyberSecurity/Http/Middleware/BlackListEmailMiddleware.php
- Modules/CyberSecurity/Http/Middleware/LoginExpiryMiddleware.php
- Modules/CyberSecurity/Events/LockoutEmailEvent.php
- Modules/CyberSecurity/Listeners/DifferentIpListener.php
- Modules/CyberSecurity/Listeners/LockoutEmailListener.php
- Modules/CyberSecurity/Notifications/LockoutEmailNotification.php

### Services

- Chưa thấy service riêng trong module.

### Views Snapshot

- Modules/CyberSecurity/Resources/views/sections/superadmin/setting-sidebar.blade.php
- Modules/CyberSecurity/Resources/views/security-settings/ajax/blacklist-email.blade.php
- Modules/CyberSecurity/Resources/views/security-settings/ajax/blacklist-ip.blade.php
- Modules/CyberSecurity/Resources/views/security-settings/ajax/login-expiry.blade.php
- Modules/CyberSecurity/Resources/views/security-settings/ajax/security.blade.php
- Modules/CyberSecurity/Resources/views/security-settings/ajax/single-session.blade.php
- Modules/CyberSecurity/Resources/views/security-settings/create-blacklist-email.blade.php
- Modules/CyberSecurity/Resources/views/security-settings/create-blacklist-ip.blade.php
- Modules/CyberSecurity/Resources/views/security-settings/create-login-expiry.blade.php
- Modules/CyberSecurity/Resources/views/security-settings/edit-blacklist-email.blade.php
- Modules/CyberSecurity/Resources/views/security-settings/edit-blacklist-ip.blade.php
- Modules/CyberSecurity/Resources/views/security-settings/edit-login-expiry.blade.php
- Modules/CyberSecurity/Resources/views/security-settings/index.blade.php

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
