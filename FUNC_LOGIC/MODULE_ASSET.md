---
type: module-spec
category: platform-modules
tags: [func-logic, asset, purchase, ai, security, platform-modules]
---

﻿# Asset Business Logic

Status: Audited (2026-12-21). Đã đối chiếu source code thực tế trong `Modules/Asset/`.

## Module Metadata

- Module: Asset
- Alias: asset
- Provider: Modules\Asset\Providers\AssetServiceProvider, Modules\Asset\Providers\EventServiceProvider
- Source root: Modules/Asset/

## Business Purpose

Quản lý tài sản, loại tài sản, lịch sử bàn giao/thu hồi (`lent` <-> `available`) và cấu hình tài sản.

## Main Business Flow Draft

- Tạo loại tài sản (`AssetType`) và tài sản (`Asset`).
- Bàn giao tài sản (`AssetHistoryController::store`): tạo bản ghi `AssetHistory` (ghi nhận `user_id`, `lender_id`, `date_given`, `return_date`, `notes`) và chuyển `Asset->status = 'lent'`.
- Thu hồi tài sản (`AssetHistoryController::returnAsset` / `update`): khi có `date_of_return`, cập nhật `AssetHistory->date_of_return`, `returner_id` và chuyển `Asset->status = 'available'`.
- Các trạng thái tài sản định nghĩa trong `Asset::STATUSES`: `lent`, `available`, `non-functional`, `lost`, `damaged`, `under-maintenance`.

## Code Evidence

### Routes

- Modules/Asset/Routes/api.php (trống — không có API route)
- Modules/Asset/Routes/web.php (nhóm `middleware => 'auth'`, `prefix => 'account'`)

### Route Entry Points Snapshot

- Modules/Asset/Routes/web.php:21 Route::resource('assets', AssetController::class) -> `/account/assets`
- Modules/Asset/Routes/web.php:25 Route::get('/asset/{asset}/history/return/{history}', [AssetHistoryController::class, 'returnAsset'])->name('assets.return') -> `/account/assets/asset/{asset}/history/return/{history}`
- Modules/Asset/Routes/web.php:26 Route::resource('/asset/{asset}/history', AssetHistoryController::class) -> `/account/assets/asset/{asset}/history`
- Modules/Asset/Routes/web.php:34 Route::resource('asset-type', AssetTypeController::class) -> `/account/assets/asset-type`
- Modules/Asset/Routes/web.php:37 Route::resource('/asset-setting', AssetSettingController::class) -> `/account/asset-setting`

### Controllers

- Modules/Asset/Http/Controllers/AssetController.php
- Modules/Asset/Http/Controllers/AssetHistoryController.php
- Modules/Asset/Http/Controllers/AssetSettingController.php
- Modules/Asset/Http/Controllers/AssetTypeController.php

### Entities / Models

- Modules/Asset/Entities/Asset.php
- Modules/Asset/Entities/AssetHistory.php
- Modules/Asset/Entities/AssetSetting.php
- Modules/Asset/Entities/AssetType.php

### Services

- Chưa thấy service riêng trong module.

### Views Snapshot

- Modules/Asset/Resources/views/asset/ajax/create.blade.php
- Modules/Asset/Resources/views/asset/ajax/edit.blade.php
- Modules/Asset/Resources/views/asset/ajax/history.blade.php
- Modules/Asset/Resources/views/asset/ajax/history-edit.blade.php
- Modules/Asset/Resources/views/asset/ajax/lend.blade.php
- Modules/Asset/Resources/views/asset/ajax/return.blade.php
- Modules/Asset/Resources/views/asset/ajax/show.blade.php
- Modules/Asset/Resources/views/asset/create.blade.php
- Modules/Asset/Resources/views/asset/index.blade.php
- Modules/Asset/Resources/views/asset-settings/create-asset-type-settings-modal.blade.php
- Modules/Asset/Resources/views/asset-settings/edit-asset-type-settings-modal.blade.php
- Modules/Asset/Resources/views/asset-settings/index.blade.php
- Modules/Asset/Resources/views/asset-settings/type.blade.php
- Modules/Asset/Resources/views/asset-type/create.blade.php
- Modules/Asset/Resources/views/sections/setting-sidebar.blade.php
- Modules/Asset/Resources/views/sections/sidebar.blade.php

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
