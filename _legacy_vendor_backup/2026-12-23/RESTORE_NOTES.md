---
type: backup-log
category: frontend
tags: [vendor-consolidation, backup, jquery, bootstrap, vite]
---

# Ghi chú Backup Thư viện Trùng lặp (2026-12-23)

## Mục đích
Toàn bộ thư viện lõi (`jquery 3.7.1`, `bootstrap 4.6.2`, `bootstrap-icons`, `sweetalert2`, `quill`, `cropperjs`, `pickr`, `dropify`, `bootstrap-select`) đã được đồng nhất về **1 nguồn duy nhất từ `node_modules/` → `public/vendor/`** qua lệnh `pnpm run build` (`scripts/sync-vendor-assets.mjs`).

Các thư mục trùng lặp cũ trong `public/saas/vendor/` **KHÔNG bị xóa**, mà được di chuyển vào thư mục backup này để kiểm thử trước.

## Danh sách file đã di chuyển
| Đường dẫn gốc | Đường dẫn backup hiện tại | Đã thay bằng |
| :--- | :--- | :--- |
| `public/saas/vendor/jquery/` | `_legacy_vendor_backup/2026-12-23/public/saas/vendor/jquery/` | `public/vendor/jquery/jquery.min.js` (từ `node_modules/jquery`) |
| `public/saas/vendor/bootstrap/` | `_legacy_vendor_backup/2026-12-23/public/saas/vendor/bootstrap/` | `public/vendor/bootstrap/css/bootstrap.min.css` & `js/bootstrap.bundle.min.js` (từ `node_modules/bootstrap`) |
| `public/saas/css/quill.snow.css` | `_legacy_vendor_backup/2026-12-23/public/saas/css/quill.snow.css` | `public/vendor/quill/quill.snow.css` (từ `node_modules/quill`) |
| `webpack.mix.js` | `_legacy_vendor_backup/2026-12-23/webpack.mix.js` | `vite.config.mjs` + `scripts/sync-vendor-assets.mjs` + `scripts/build-legacy-js.mjs` |
| 9 file Blade SaaS cũ (`home`, `feature`, `pricing`, `contact`, `footer-page` + `section/{header,client,feature,testimonial}`) | `_legacy_vendor_backup/2026-12-23/resources/views/super-admin/saas/` | Vue 3 SPA trong `resources/js/vue/Pages/Saas/` |

## Các file Blade đã đổi đường dẫn trỏ về `public/vendor/`
1. `resources/views/layouts/saas-vue.blade.php`
2. `resources/views/super-admin/layouts/saas-app.blade.php`
3. `resources/views/super-admin/saas/login.blade.php`
4. `resources/views/super-admin/saas/forget.blade.php`

## Cách khôi phục nhanh trong 5 giây (nếu phát hiện lỗi sau khi test)
Chạy lệnh PowerShell sau tại `e:\web\craveva`:
```powershell
Move-Item _legacy_vendor_backup\2026-12-23\public\saas\vendor\jquery public\saas\vendor\jquery -Force
Move-Item _legacy_vendor_backup\2026-12-23\public\saas\vendor\bootstrap public\saas\vendor\bootstrap -Force
Move-Item _legacy_vendor_backup\2026-12-23\public\saas\css\quill.snow.css public\saas\css\quill.snow.css -Force
```
Sau đó đổi lại `vendor/jquery/` và `vendor/bootstrap/` về `saas/vendor/...` trong 4 file Blade nêu trên (hoặc `git checkout -- resources/views/layouts/saas-vue.blade.php resources/views/super-admin/`).

## Khi đã test ổn hoàn toàn
Bạn có thể xóa gọn thư mục `_legacy_vendor_backup/` này bất cứ lúc nào.
