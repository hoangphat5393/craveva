---
type: module-spec
category: platform-modules
tags: [func-logic, developertools, purchase, hr, ai, webhooks]
---

﻿# DeveloperTools Business Logic

Status: Audited (2026-12-21). Đã đối chiếu source code thực tế trong `Modules/DeveloperTools/`.

## Module Metadata

- Module: DeveloperTools
- Alias: developertools
- Provider: Modules\DeveloperTools\Providers\DeveloperToolsServiceProvider
- Source root: Modules/DeveloperTools/

## Business Purpose

Công cụ nội bộ cấp phát gateway DB credential cô lập theo tenant (qua MySQL database + scoped views), quét/export codemap (`funcnews`) và ghi log truy cập DB.

## Main Business Flow Draft

- **Access gating**: Mọi action trong `DeveloperToolsController` kiểm tra `user_can_access_developertools_module()` (yêu cầu user đăng nhập, có `company` context, package còn hiệu lực có module `developertools`, `ModuleSetting` active & `is_allowed = 1`, và user có role admin hoặc quyền `manage_module_setting`).
- **Gateway DB Credential Provisioning (`DbAccessPolicy` + `DeveloperToolsController`)**:
  - `previewTables()`: dùng `DbAccessPolicy` truy vấn `information_schema.TABLES` để lọc danh sách bảng hợp lệ theo module được chọn (áp dụng `deny_tables`, `exclude_tables`, `exclude_table_patterns`, `sensitive_tables`).
  - `store()`: tạo gateway database riêng (`CREATE DATABASE IF NOT EXISTS`), kiểm tra `information_schema.COLUMNS` để tạo `VIEW` cho từng bảng được phép (lọc theo `company_id = company->id`, `global_tables`, hoặc `join_views`), tạo MySQL user (`CREATE USER ...` + `GRANT ALL PRIVILEGES ON gatewayDb.*`), lưu `DbUserMapping`, `DeveloperToolsCredential`, và ghi `DbAccessLog` (`success`/`failed`). Mật khẩu DB mới chỉ flash 1 lần vào session.
  - `destroy()`: chạy `DROP USER IF EXISTS`, xóa `DbUserMapping` và `DeveloperToolsCredential`.
- **CodeMap & `funcnews` alias (`FileScanner`)**:
  - Route `/account/funcnews` và `/account/funcnews/export` là alias của `developertools/codemap/view` (`codeMap`) và `developertools/codemap/export` (`exportCodeMap`), sử dụng `FileScanner` để quét và lưu `FileRecord` / `FileDependency`.

## Code Evidence

### Routes

- Modules/DeveloperTools/Routes/api.php
- Modules/DeveloperTools/Routes/web.php

### Route Entry Points Snapshot

- Modules/DeveloperTools/Routes/api.php:18 Route::get('developertools', fn (Request $request) => $request->user())->name('developertools');
- Modules/DeveloperTools/Routes/web.php:17 Route::redirect('developertools', '/account/developertools', 301);
- Modules/DeveloperTools/Routes/web.php:18 Route::redirect('developertools/codemap/view', '/account/developertools/codemap/view', 301);
- Modules/DeveloperTools/Routes/web.php:19 Route::redirect('funcnews', '/account/funcnews', 301);
- Modules/DeveloperTools/Routes/web.php:20 Route::redirect('funcnews/export', '/account/funcnews/export', 301);
- Modules/DeveloperTools/Routes/web.php:27 Route::get('developertools', [DeveloperToolsController::class, 'index'])->name('developertools.index');
- Modules/DeveloperTools/Routes/web.php:28 Route::post('developertools/preview-tables', [DeveloperToolsController::class, 'previewTables'])->name('developertools.preview_tables');
- Modules/DeveloperTools/Routes/web.php:29 Route::post('developertools/create-credential', [DeveloperToolsController::class, 'store'])->name('developertools.store');
- Modules/DeveloperTools/Routes/web.php:30 Route::delete('developertools/revoke/{id}', [DeveloperToolsController::class, 'destroy'])->name('developertools.destroy');
- Modules/DeveloperTools/Routes/web.php:32 Route::get('developertools/codemap/view', [DeveloperToolsController::class, 'codeMap'])->name('developertools.codemap');
- Modules/DeveloperTools/Routes/web.php:33 Route::post('developertools/codemap/scan', [DeveloperToolsController::class, 'scanCodeMap'])->name('developertools.codemap.scan');
- Modules/DeveloperTools/Routes/web.php:34 Route::get('developertools/codemap/export', [DeveloperToolsController::class, 'exportCodeMap'])->name('developertools.codemap.export');
- Modules/DeveloperTools/Routes/web.php:36 Route::get('funcnews', [DeveloperToolsController::class, 'codeMap'])->name('funcnews.index');
- Modules/DeveloperTools/Routes/web.php:37 Route::get('funcnews/export', [DeveloperToolsController::class, 'exportCodeMap'])->name('funcnews.export');

### Controllers

- Modules/DeveloperTools/Http/Controllers/DeveloperToolsController.php

### Entities / Models

- Modules/DeveloperTools/Entities/DbAccessLog.php
- Modules/DeveloperTools/Entities/DbUserMapping.php
- Modules/DeveloperTools/Entities/DeveloperToolsCredential.php
- Modules/DeveloperTools/Entities/FileDependency.php
- Modules/DeveloperTools/Entities/FileRecord.php

### Services

- Modules/DeveloperTools/Services/DbAccessPolicy.php
- Modules/DeveloperTools/Services/FileScanner.php

### Views Snapshot

- Modules/DeveloperTools/Resources/views/codemap/index.blade.php
- Modules/DeveloperTools/Resources/views/index.blade.php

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
