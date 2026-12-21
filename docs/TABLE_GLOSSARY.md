---
type: technical-guide
category: architecture
tags: [docs, production, recruit, ai, devops, security]
---

# TABLE GLOSSARY — Craveva ERP Staging

> **Database**: `craveva_staging`
> **Tổng số bảng**: 505
> **Ngày tạo**: 2026-08-31
> **Mục đích**: Liệt kê toàn bộ bảng, phân loại theo module, đánh dấu bảng trống/thừa để review xóa.

---

## Tổng quan nhanh

| Trạng thái               | Số bảng | Ghi chú                                         |
| ------------------------ | ------- | ----------------------------------------------- |
| ✅ Có dữ liệu (rows > 0) | ~250    | Đang được sử dụng                               |
| ⚠️ Trống (0 rows)        | ~255    | Cần review — có thể thừa hoặc feature chưa dùng |

---

## Chú thích cột

- **Bảng**: Tên bảng trong database
- **Rows**: Số dòng dữ liệu hiện tại
- **Module**: Module sở hữu (nwidart module hoặc core app)
- **Đánh giá**: `✅` = đang dùng, `⚠️` = trống/cần review, `🔴` = ứng viên xóa

---

## 1. CORE / SYSTEM (Laravel framework + SaaS)

| Bảng               | Rows  | Module | Đánh giá                                  |
| ------------------ | ----- | ------ | ----------------------------------------- |
| `migrations`       | 1342  | Core   | ✅ Laravel framework                      |
| `sessions`         | 0     | Core   | ⚠️ Session driver có thể là file/redis    |
| `failed_jobs`      | 13    | Core   | ✅ Queue failures                         |
| `jobs`             | 0     | Core   | ✅ Queue — trống khi không có job pending |
| `job_batches`      | 50    | Core   | ✅                                        |
| `password_resets`  | 1     | Core   | ✅                                        |
| `notifications`    | 688   | Core   | ✅                                        |
| `universal_search` | 20968 | Core   | ✅                                        |
| `flags`            | 266   | Core   | ✅                                        |
| `menus`            | 0     | Core   | ⚠️                                        |
| `menu_settings`    | 0     | Core   | ⚠️                                        |
| `login_expiries`   | 0     | Core   | ⚠️                                        |

---

## 2. COMPANIES / MULTI-TENANT

| Bảng                                 | Rows | Module      | Đánh giá |
| ------------------------------------ | ---- | ----------- | -------- |
| `companies`                          | 11   | Core        | ✅       |
| `company_addresses`                  | 11   | Core        | ✅       |
| `company_customer_pricing`           | 0    | Pricing     | ⚠️       |
| `company_customer_product_pricing`   | 0    | Pricing     | ⚠️       |
| `global_settings`                    | 1    | Core        | ✅       |
| `global_currencies`                  | 9    | Core (SaaS) | ✅       |
| `global_invoice_settings`            | 1    | Core (SaaS) | ✅       |
| `global_invoices`                    | 26   | Core (SaaS) | ✅       |
| `global_payment_gateway_credentials` | 2    | Core (SaaS) | ✅       |
| `global_subscriptions`               | 29   | Core (SaaS) | ✅       |
| `packages`                           | 9    | Core (SaaS) | ✅       |
| `package_settings`                   | 2    | Core (SaaS) | ✅       |
| `package_update_notifies`            | 0    | Core (SaaS) | ⚠️       |
| `subscriptions`                      | 2    | Core (SaaS) | ✅       |
| `subscription_items`                 | 2    | Core (SaaS) | ✅       |
| `sign_up_settings`                   | 0    | Core        | ⚠️       |

---

## 3. USERS / AUTH / ROLES

| Bảng                      | Rows     | Module         | Đánh giá                      |
| ------------------------- | -------- | -------------- | ----------------------------- |
| `users`                   | 17667    | Core           | ✅                            |
| `user_auths`              | 30       | Core           | ✅                            |
| `user_activities`         | 54       | Core           | ✅                            |
| `user_invitations`        | 61       | Core           | ✅                            |
| `user_permissions`        | 10123523 | Core           | ✅ ⚡ **10M+ rows — rất lớn** |
| `user_taskboard_settings` | 7        | Core           | ✅                            |
| `user_leadboard_settings` | 0        | Core           | ⚠️                            |
| `roles`                   | 34       | Core           | ✅                            |
| `role_user`               | 17683    | Core           | ✅                            |
| `permissions`             | 574      | Core           | ✅                            |
| `permission_role`         | 18616    | Core           | ✅                            |
| `permission_types`        | 10       | Core           | ✅                            |
| `modules`                 | 59       | Core           | ✅                            |
| `module_settings`         | 1238     | Core           | ✅                            |
| `custom_field_groups`     | 190      | Core           | ✅                            |
| `custom_fields`           | 210      | Core           | ✅                            |
| `custom_fields_data`      | 79141    | Core           | ✅                            |
| `custom_link_settings`    | 0        | Core           | ⚠️                            |
| `device_user`             | 220      | Core           | ✅                            |
| `track_devices`           | 188      | Core           | ✅                            |
| `socials`                 | 3        | Core           | ✅                            |
| `social_auth_settings`    | 2        | Core           | ✅                            |
| `db_user_mapping`         | 5        | DeveloperTools | ✅                            |

---

## 4. CLIENTS

| Bảng                     | Rows  | Module  | Đánh giá |
| ------------------------ | ----- | ------- | -------- |
| `client_details`         | 17640 | Core    | ✅       |
| `client_categories`      | 3     | Core    | ✅       |
| `client_sub_categories`  | 4     | Core    | ✅       |
| `client_contacts`        | 0     | Core    | ⚠️       |
| `client_docs`            | 0     | Core    | ⚠️       |
| `client_notes`           | 0     | Core    | ⚠️       |
| `client_user_notes`      | 0     | Core    | ⚠️       |
| `client_product_pricing` | 0     | Pricing | ⚠️       |

---

## 5. EMPLOYEES / HR

| Bảng                         | Rows  | Module | Đánh giá |
| ---------------------------- | ----- | ------ | -------- |
| `employee_details`           | 22    | Core   | ✅       |
| `employee_docs`              | 0     | Core   | ⚠️       |
| `employee_document_expiries` | 0     | Core   | ⚠️       |
| `employee_activity`          | 26558 | Core   | ✅       |
| `employee_skills`            | 0     | Core   | ⚠️       |
| `employee_teams`             | 0     | Core   | ⚠️       |
| `emergency_contacts`         | 0     | Core   | ⚠️       |
| `designations`               | 12    | Core   | ✅       |
| `teams`                      | 7     | Core   | ✅       |
| `skills`                     | 0     | Core   | ⚠️       |
| `promotions`                 | 0     | Core   | ⚠️       |
| `appreciations`              | 2     | Core   | ✅       |
| `awards`                     | 3     | Core   | ✅       |
| `award_icons`                | 30    | Core   | ✅       |
| `passport_details`           | 0     | Core   | ⚠️       |
| `visa_details`               | 0     | Core   | ⚠️       |

---

## 6. ATTENDANCE / SHIFTS

| Bảng                             | Rows | Module | Đánh giá |
| -------------------------------- | ---- | ------ | -------- |
| `attendances`                    | 2    | Core   | ✅       |
| `attendance_settings`            | 11   | Core   | ✅       |
| `employee_shifts`                | 22   | Core   | ✅       |
| `employee_shift_schedules`       | 5    | Core   | ✅       |
| `employee_shift_change_requests` | 0    | Core   | ⚠️       |
| `employee_shift_rotations`       | 0    | Core   | ⚠️       |
| `shift_rotation_sequences`       | 0    | Core   | ⚠️       |
| `automate_shifts`                | 0    | Core   | ⚠️       |
| `rotation_automate_log`          | 0    | Core   | ⚠️       |
| `check_ins`                      | 0    | Core   | ⚠️       |

---

## 7. LEAVES

| Bảng                             | Rows | Module | Đánh giá |
| -------------------------------- | ---- | ------ | -------- |
| `leaves`                         | 0    | Core   | ⚠️       |
| `leave_types`                    | 33   | Core   | ✅       |
| `leave_settings`                 | 11   | Core   | ✅       |
| `leave_files`                    | 0    | Core   | ⚠️       |
| `employee_leave_quotas`          | 60   | Core   | ✅       |
| `employee_leave_quota_histories` | 141  | Core   | ✅       |

---

## 8. PROJECTS

| Bảng                          | Rows | Module         | Đánh giá |
| ----------------------------- | ---- | -------------- | -------- |
| `projects`                    | 11   | Core           | ✅       |
| `project_activity`            | 195  | Core           | ✅       |
| `project_category`            | 1    | Core           | ✅       |
| `project_sub_categories`      | 0    | Core           | ⚠️       |
| `project_departments`         | 5    | Core           | ✅       |
| `project_files`               | 0    | Core           | ⚠️       |
| `project_label_list`          | 0    | Core           | ⚠️       |
| `project_labels`              | 0    | Core           | ⚠️       |
| `project_members`             | 57   | Core           | ✅       |
| `project_milestones`          | 1    | Core           | ✅       |
| `project_notes`               | 0    | Core           | ⚠️       |
| `project_ratings`             | 0    | Core           | ⚠️       |
| `project_settings`            | 11   | Core           | ✅       |
| `project_status_settings`     | 56   | Core           | ✅       |
| `project_time_logs`           | 4    | Core           | ✅       |
| `project_time_log_breaks`     | 2    | Core           | ✅       |
| `project_user_notes`          | 0    | Core           | ⚠️       |
| `project_templates`           | 0    | Core           | ⚠️       |
| `project_template_members`    | 0    | Core           | ⚠️       |
| `project_template_milestone`  | 0    | Core           | ⚠️       |
| `project_template_tasks`      | 0    | Core           | ⚠️       |
| `project_template_task_users` | 0    | Core           | ⚠️       |
| `project_template_sub_tasks`  | 0    | Core           | ⚠️       |
| `project_roadmap_settings`    | 1    | ProjectRoadmap | ✅       |

---

## 9. TASKS

| Bảng                       | Rows | Module | Đánh giá |
| -------------------------- | ---- | ------ | -------- |
| `tasks`                    | 144  | Core   | ✅       |
| `task_users`               | 215  | Core   | ✅       |
| `task_comments`            | 34   | Core   | ✅       |
| `task_comment_emoji`       | 0    | Core   | ⚠️       |
| `task_files`               | 14   | Core   | ✅       |
| `task_history`             | 410  | Core   | ✅       |
| `task_category`            | 3    | Core   | ✅       |
| `task_settings`            | 11   | Core   | ✅       |
| `task_label_list`          | 0    | Core   | ⚠️       |
| `task_labels`              | 0    | Core   | ⚠️       |
| `task_notes`               | 0    | Core   | ⚠️       |
| `taskboard_columns`        | 56   | Core   | ✅       |
| `sub_tasks`                | 22   | Core   | ✅       |
| `sub_task_files`           | 0    | Core   | ⚠️       |
| `gantt_links`              | 0    | Core   | ⚠️       |
| `weekly_timesheets`        | 0    | Core   | ⚠️       |
| `weekly_timesheet_entries` | 0    | Core   | ⚠️       |
| `log_time_for`             | 11   | Core   | ✅       |

---

## 10. INVOICES / FINANCE / PAYMENTS

| Bảng                               | Rows | Module      | Đánh giá |
| ---------------------------------- | ---- | ----------- | -------- |
| `invoices`                         | 1    | Core        | ✅       |
| `invoice_items`                    | 1    | Core        | ✅       |
| `invoice_item_images`              | 0    | Core        | ⚠️       |
| `invoice_files`                    | 0    | Core        | ⚠️       |
| `invoice_settings`                 | 11   | Core        | ✅       |
| `invoice_payment_details`          | 0    | Core        | ⚠️       |
| `invoice_recurring`                | 0    | Core        | ⚠️       |
| `invoice_recurring_items`          | 0    | Core        | ⚠️       |
| `invoice_recurring_item_images`    | 0    | Core        | ⚠️       |
| `invoice_warehouse_stock_postings` | 0    | Warehouse   | ⚠️       |
| `payments`                         | 0    | Core        | ⚠️       |
| `payment_gateway_credentials`      | 11   | Core        | ✅       |
| `currencies`                       | 33   | Core        | ✅       |
| `currency_format_settings`         | 1    | Core        | ✅       |
| `taxes`                            | 1    | Core        | ✅       |
| `bank_accounts`                    | 0    | Core        | ⚠️       |
| `bank_transactions`                | 0    | Core        | ⚠️       |
| `credit_notes`                     | 0    | Core        | ⚠️       |
| `credit_note_items`                | 0    | Core        | ⚠️       |
| `credit_note_item_images`          | 0    | Core        | ⚠️       |
| `expenses`                         | 1    | Core        | ✅       |
| `expenses_category`                | 0    | Core        | ⚠️       |
| `expenses_category_roles`          | 0    | Core        | ⚠️       |
| `expenses_recurring`               | 0    | Core        | ⚠️       |
| `offline_payment_methods`          | 1    | Core        | ✅       |
| `offline_invoices`                 | 0    | Core (SaaS) | ⚠️       |
| `offline_plan_changes`             | 0    | Core (SaaS) | ⚠️       |

---

## 11. ORDERS / SALES

| Bảng                  | Rows   | Module   | Đánh giá            |
| --------------------- | ------ | -------- | ------------------- |
| `orders`              | 37     | Core     | ✅                  |
| `order_items`         | 39     | Core     | ✅                  |
| `order_item_images`   | 0      | Core     | ⚠️                  |
| `order_carts`         | 0      | Core     | ⚠️                  |
| `order_import_rows`   | 0      | Core     | ⚠️                  |
| `sales_histories`     | 17     | Core     | ✅                  |
| `sales_history_lines` | 487671 | Core     | ✅ ⚡ **487K rows** |
| `sales_dos`           | 0      | Purchase | ⚠️                  |
| `sales_do_items`      | 0      | Purchase | ⚠️                  |

---

## 12. ESTIMATES / PROPOSALS / CONTRACTS

| Bảng                            | Rows | Module | Đánh giá |
| ------------------------------- | ---- | ------ | -------- |
| `estimates`                     | 1    | Core   | ✅       |
| `estimate_items`                | 2    | Core   | ✅       |
| `estimate_item_images`          | 0    | Core   | ⚠️       |
| `estimate_templates`            | 0    | Core   | ⚠️       |
| `estimate_template_items`       | 0    | Core   | ⚠️       |
| `estimate_template_item_images` | 0    | Core   | ⚠️       |
| `estimate_requests`             | 0    | Core   | ⚠️       |
| `estimate_approval_events`      | 0    | Core   | ⚠️       |
| `estimate_bom_lines`            | 0    | Core   | ⚠️       |
| `proposals`                     | 0    | Core   | ⚠️       |
| `proposal_items`                | 0    | Core   | ⚠️       |
| `proposal_item_images`          | 0    | Core   | ⚠️       |
| `proposal_signs`                | 0    | Core   | ⚠️       |
| `proposal_templates`            | 0    | Core   | ⚠️       |
| `proposal_template_items`       | 0    | Core   | ⚠️       |
| `proposal_template_item_images` | 0    | Core   | ⚠️       |
| `contracts`                     | 0    | Core   | ⚠️       |
| `contract_discussions`          | 0    | Core   | ⚠️       |
| `contract_files`                | 0    | Core   | ⚠️       |
| `contract_renews`               | 0    | Core   | ⚠️       |
| `contract_signs`                | 0    | Core   | ⚠️       |
| `contract_templates`            | 0    | Core   | ⚠️       |
| `contract_types`                | 0    | Core   | ⚠️       |
| `quotations`                    | 0    | Core   | ⚠️       |
| `quotation_items`               | 0    | Core   | ⚠️       |

---

## 13. LEADS / DEALS / CRM

| Bảng                    | Rows | Module | Đánh giá |
| ----------------------- | ---- | ------ | -------- |
| `leads`                 | 5    | Core   | ✅       |
| `lead_agents`           | 4    | Core   | ✅       |
| `lead_category`         | 4    | Core   | ✅       |
| `lead_sources`          | 66   | Core   | ✅       |
| `lead_status`           | 33   | Core   | ✅       |
| `lead_pipelines`        | 11   | Core   | ✅       |
| `lead_pipeline_stages`  | 0    | Core   | ⚠️       |
| `lead_custom_forms`     | 143  | Core   | ✅       |
| `lead_follow_up`        | 0    | Core   | ⚠️       |
| `lead_notes`            | 0    | Core   | ⚠️       |
| `lead_products`         | 0    | Core   | ⚠️       |
| `lead_setting`          | 0    | Core   | ⚠️       |
| `lead_user_notes`       | 0    | Core   | ⚠️       |
| `deals`                 | 6    | Core   | ✅       |
| `deal_files`            | 0    | Core   | ⚠️       |
| `deal_histories`        | 8    | Core   | ✅       |
| `deal_notes`            | 0    | Core   | ⚠️       |
| `deal_proposal_pricing` | 0    | Core   | ⚠️       |
| `pipeline_stages`       | 77   | Core   | ✅       |

---

## 14. PRODUCTS

| Bảng                       | Rows | Module          | Đánh giá |
| -------------------------- | ---- | --------------- | -------- |
| `products`                 | 2546 | Core + Purchase | ✅       |
| `product_category`         | 6    | Core            | ✅       |
| `product_sub_category`     | 2    | Core            | ✅       |
| `product_files`            | 0    | Core            | ⚠️       |
| `product_unit_conversions` | 39   | Warehouse       | ✅       |
| `product_sku_sequences`    | 2    | Core            | ✅       |
| `unit_types`               | 50   | Core            | ✅       |
| `volume_discount_rules`    | 0    | Core            | ⚠️       |

---

## 15. PURCHASE / VENDORS / INVENTORY

| Bảng                                 | Rows | Module   | Đánh giá |
| ------------------------------------ | ---- | -------- | -------- |
| `purchase_orders`                    | 6    | Purchase | ✅       |
| `purchase_items`                     | 0    | Purchase | ⚠️       |
| `purchase_item_images`               | 0    | Purchase | ⚠️       |
| `purchase_item_taxes`                | 0    | Purchase | ⚠️       |
| `purchase_order_files`               | 0    | Purchase | ⚠️       |
| `purchase_order_histories`           | 10   | Purchase | ✅       |
| `purchase_order_settings`            | 0    | Purchase | ⚠️       |
| `purchase_settings`                  | 12   | Purchase | ✅       |
| `purchase_management_settings`       | 1    | Purchase | ✅       |
| `purchase_notification_settings`     | 66   | Purchase | ✅       |
| `purchase_inventory_adjustment`      | 1713 | Purchase | ✅       |
| `purchase_inventory_files`           | 0    | Purchase | ⚠️       |
| `purchase_inventory_histories`       | 2    | Purchase | ✅       |
| `purchase_stock_adjustments`         | 1710 | Purchase | ✅       |
| `purchase_stock_adjustment_reasons`  | 2    | Purchase | ✅       |
| `purchase_product_histories`         | 45   | Purchase | ✅       |
| `purchase_bills`                     | 1    | Purchase | ✅       |
| `purchase_bill_histories`            | 2    | Purchase | ✅       |
| `purchase_payment_bills`             | 1    | Purchase | ✅       |
| `purchase_payment_histories`         | 1    | Purchase | ✅       |
| `purchase_vendors`                   | 2    | Purchase | ✅       |
| `purchase_vendor_categories`         | 1    | Purchase | ✅       |
| `purchase_vendor_contacts`           | 0    | Purchase | ⚠️       |
| `purchase_vendor_credits`            | 0    | Purchase | ⚠️       |
| `purchase_vendor_credit_histories`   | 0    | Purchase | ⚠️       |
| `purchase_vendor_credit_item_images` | 0    | Purchase | ⚠️       |
| `purchase_vendor_histories`          | 2    | Purchase | ✅       |
| `purchase_vendor_items`              | 0    | Purchase | ⚠️       |
| `purchase_vendor_notes`              | 0    | Purchase | ⚠️       |
| `purchase_vendor_payments`           | 1    | Purchase | ✅       |
| `purchase_vendor_user_notes`         | 0    | Purchase | ⚠️       |
| `grns`                               | 2    | Purchase | ✅       |
| `grn_items`                          | 0    | Purchase | ⚠️       |

---

## 16. WAREHOUSE

| Bảng                                 | Rows | Module    | Đánh giá |
| ------------------------------------ | ---- | --------- | -------- |
| `warehouses`                         | 41   | Warehouse | ✅       |
| `warehouse_product_stock`            | 4    | Warehouse | ✅       |
| `warehouse_product_batches`          | 4    | Warehouse | ✅       |
| `warehouse_company_flow_settings`    | 0    | Warehouse | ⚠️       |
| `warehouse_sync_reconciliation_logs` | 0    | Warehouse | ⚠️       |
| `stock_movements`                    | 9    | Core      | ✅       |
| `stock_movement_commands`            | 0    | Core      | ⚠️       |
| `stock_reservations`                 | 2    | Warehouse | ✅       |

---

## 17. PRODUCTION

| Bảng                                  | Rows | Module     | Đánh giá |
| ------------------------------------- | ---- | ---------- | -------- |
| `production_orders`                   | 1    | Production | ✅       |
| `production_boms`                     | 1    | Production | ✅       |
| `production_bom_items`                | 1    | Production | ✅       |
| `production_batches`                  | 1    | Production | ✅       |
| `production_batch_consumptions`       | 0    | Production | ⚠️       |
| `production_batch_outputs`            | 0    | Production | ⚠️       |
| `production_company_fg_policies`      | 1    | Production | ✅       |
| `production_order_bom_snapshot_items` | 0    | Production | ⚠️       |
| `production_rework_orders`            | 0    | Production | ⚠️       |

---

## 18. PRICING

| Bảng                 | Rows | Module  | Đánh giá |
| -------------------- | ---- | ------- | -------- |
| `pricing_tiers`      | 1    | Pricing | ✅       |
| `pricing_tier_items` | 0    | Pricing | ⚠️       |

---

## 19. TICKETS / SUPPORT

| Bảng                         | Rows | Module      | Đánh giá |
| ---------------------------- | ---- | ----------- | -------- |
| `tickets`                    | 0    | Core        | ⚠️       |
| `ticket_activities`          | 0    | Core        | ⚠️       |
| `ticket_agent_groups`        | 0    | Core        | ⚠️       |
| `ticket_channels`            | 44   | Core        | ✅       |
| `ticket_custom_forms`        | 77   | Core        | ✅       |
| `ticket_email_settings`      | 11   | Core        | ✅       |
| `ticket_files`               | 0    | Core        | ⚠️       |
| `ticket_groups`              | 0    | Core        | ⚠️       |
| `ticket_replies`             | 0    | Core        | ⚠️       |
| `ticket_reply_templates`     | 0    | Core        | ⚠️       |
| `ticket_reply_users`         | 0    | Core        | ⚠️       |
| `ticket_settings_for_agents` | 11   | Core        | ✅       |
| `ticket_tag_list`            | 0    | Core        | ⚠️       |
| `ticket_tags`                | 0    | Core        | ⚠️       |
| `ticket_types`               | 99   | Core        | ✅       |
| `support_tickets`            | 0    | Core (SaaS) | ⚠️       |
| `support_ticket_files`       | 0    | Core (SaaS) | ⚠️       |
| `support_ticket_replies`     | 0    | Core (SaaS) | ⚠️       |
| `support_ticket_types`       | 3    | Core (SaaS) | ✅       |

---

## 20. EVENTS / CALENDAR

| Bảng                      | Rows | Module | Đánh giá |
| ------------------------- | ---- | ------ | -------- |
| `events`                  | 1    | Core   | ✅       |
| `event_attendees`         | 2    | Core   | ✅       |
| `event_files`             | 0    | Core   | ⚠️       |
| `holidays`                | 8    | Core   | ✅       |
| `google_calendar_modules` | 11   | Core   | ✅       |

---

## 21. NOTICES / DISCUSSIONS / KNOWLEDGE BASE

| Bảng                    | Rows | Module | Đánh giá |
| ----------------------- | ---- | ------ | -------- |
| `notices`               | 1    | Core   | ✅       |
| `notice_board_users`    | 4    | Core   | ✅       |
| `notice_files`          | 0    | Core   | ⚠️       |
| `notice_views`          | 4    | Core   | ✅       |
| `discussions`           | 0    | Core   | ⚠️       |
| `discussion_categories` | 11   | Core   | ✅       |
| `discussion_files`      | 0    | Core   | ⚠️       |
| `discussion_replies`    | 0    | Core   | ⚠️       |
| `knowledge_bases`       | 5    | Core   | ✅       |
| `knowledge_base_files`  | 5    | Core   | ✅       |
| `knowledge_categories`  | 3    | Core   | ✅       |

---

## 22. CHAT / MESSAGING

| Bảng                 | Rows | Module | Đánh giá |
| -------------------- | ---- | ------ | -------- |
| `users_chat`         | 0    | Core   | ⚠️       |
| `users_chat_files`   | 0    | Core   | ⚠️       |
| `conversation`       | 0    | Core   | ⚠️       |
| `conversation_reply` | 0    | Core   | ⚠️       |
| `mention_users`      | 5    | Core   | ✅       |
| `message_settings`   | 11   | Core   | ✅       |
| `sticky_notes`       | 1    | Core   | ✅       |

---

## 23. SETTINGS / NOTIFICATIONS / EMAIL

| Bảng                            | Rows  | Module       | Đánh giá           |
| ------------------------------- | ----- | ------------ | ------------------ |
| `email_notification_settings`   | 319   | Core         | ✅                 |
| `smtp_settings`                 | 2     | Core         | ✅                 |
| `slack_settings`                | 11    | Core         | ✅                 |
| `push_notification_settings`    | 2     | Core         | ✅                 |
| `push_subscriptions`            | 0     | Core         | ⚠️                 |
| `pusher_settings`               | 2     | Core         | ✅                 |
| `theme_settings`                | 45    | Core         | ✅                 |
| `translate_settings`            | 2     | Core         | ✅                 |
| `language_settings`             | 38    | Core         | ✅                 |
| `language_pack_settings`        | 1     | LanguagePack | ✅                 |
| `ltm_translations`              | 55831 | Core         | ✅ ⚡ **55K rows** |
| `gdpr_settings`                 | 2     | Core         | ✅                 |
| `pinned`                        | 5     | Core         | ✅                 |
| `file_storage`                  | 105   | Core         | ✅                 |
| `file_storage_settings`         | 2     | Core         | ✅                 |
| `database_backups`              | 0     | Core         | ⚠️                 |
| `database_backup_cron_settings` | 2     | Core         | ✅                 |

---

## 24. RECRUIT (Tuyển dụng)

| Bảng                                    | Rows | Module  | Đánh giá |
| --------------------------------------- | ---- | ------- | -------- |
| `recruit_jobs`                          | 4    | Recruit | ✅       |
| `recruit_job_applications`              | 0    | Recruit | ⚠️       |
| `recruit_job_categories`                | 2    | Recruit | ✅       |
| `recruit_job_sub_categories`            | 2    | Recruit | ✅       |
| `recruit_job_types`                     | 55   | Recruit | ✅       |
| `recruit_job_skills`                    | 5    | Recruit | ✅       |
| `recruit_job_questions`                 | 9    | Recruit | ✅       |
| `recruit_job_addresses`                 | 4    | Recruit | ✅       |
| `recruit_job_alerts`                    | 0    | Recruit | ⚠️       |
| `recruit_job_files`                     | 0    | Recruit | ⚠️       |
| `recruit_job_histories`                 | 16   | Recruit | ✅       |
| `recruit_job_custom_answers`            | 0    | Recruit | ⚠️       |
| `recruit_job_offer_letter`              | 0    | Recruit | ⚠️       |
| `recruit_job_offer_files`               | 0    | Recruit | ⚠️       |
| `recruit_job_offer_questions`           | 0    | Recruit | ⚠️       |
| `recruit_custom_questions`              | 10   | Recruit | ✅       |
| `recruit_skills`                        | 4    | Recruit | ✅       |
| `recruit_settings`                      | 12   | Recruit | ✅       |
| `recruit_global_settings`               | 1    | Recruit | ✅       |
| `recruit_email_notification_settings`   | 55   | Recruit | ✅       |
| `recruit_application_status`            | 55   | Recruit | ✅       |
| `recruit_application_status_categories` | 66   | Recruit | ✅       |
| `recruit_application_files`             | 0    | Recruit | ⚠️       |
| `recruit_application_skills`            | 0    | Recruit | ⚠️       |
| `recruit_candidate_database`            | 0    | Recruit | ⚠️       |
| `recruit_candidate_follow_ups`          | 0    | Recruit | ⚠️       |
| `recruit_interview_schedules`           | 0    | Recruit | ⚠️       |
| `recruit_interview_employees`           | 0    | Recruit | ⚠️       |
| `recruit_interview_comments`            | 0    | Recruit | ⚠️       |
| `recruit_interview_evaluations`         | 0    | Recruit | ⚠️       |
| `recruit_interview_files`               | 0    | Recruit | ⚠️       |
| `recruit_interview_histories`           | 0    | Recruit | ⚠️       |
| `recruit_interview_stages`              | 33   | Recruit | ✅       |
| `recruit_footer_links`                  | 0    | Recruit | ⚠️       |
| `recruit_jobboard_settings`             | 0    | Recruit | ⚠️       |
| `recruit_recommendation_statuses`       | 0    | Recruit | ⚠️       |
| `recruit_salary_structures`             | 0    | Recruit | ⚠️       |
| `recruit_selected_salary_components`    | 0    | Recruit | ⚠️       |
| `recruit_work_experiences`              | 55   | Recruit | ✅       |
| `recruiters`                            | 4    | Recruit | ✅       |
| `application_sources`                   | 55   | Recruit | ✅       |
| `job_interview_stages`                  | 3    | Recruit | ✅       |

---

## 25. PAYROLL

| Bảng                         | Rows | Module  | Đánh giá |
| ---------------------------- | ---- | ------- | -------- |
| `payroll_cycles`             | 4    | Payroll | ✅       |
| `payroll_global_settings`    | 1    | Payroll | ✅       |
| `payroll_settings`           | 11   | Payroll | ✅       |
| `employee_payroll_cycles`    | 8    | Payroll | ✅       |
| `employee_monthly_salaries`  | 0    | Payroll | ⚠️       |
| `employee_salary_groups`     | 0    | Payroll | ⚠️       |
| `employee_variable_salaries` | 0    | Payroll | ⚠️       |
| `salary_components`          | 0    | Payroll | ⚠️       |
| `salary_group_components`    | 0    | Payroll | ⚠️       |
| `salary_groups`              | 0    | Payroll | ⚠️       |
| `salary_payment_methods`     | 44   | Payroll | ✅       |
| `salary_slips`               | 0    | Payroll | ⚠️       |
| `salary_tds`                 | 0    | Payroll | ⚠️       |
| `pay_codes`                  | 0    | Payroll | ⚠️       |
| `overtime_policies`          | 0    | Payroll | ⚠️       |
| `overtime_policy_employees`  | 0    | Payroll | ⚠️       |
| `overtime_requests`          | 0    | Payroll | ⚠️       |

---

## 26. PERFORMANCE / OKR

| Bảng                          | Rows | Module      | Đánh giá |
| ----------------------------- | ---- | ----------- | -------- |
| `performance_global_settings` | 1    | Performance | ✅       |
| `performance_settings`        | 11   | Performance | ✅       |
| `performance_meetings`        | 1    | Performance | ✅       |
| `performance_meeting_agenda`  | 1    | Performance | ✅       |
| `performance_meeting_actions` | 0    | Performance | ⚠️       |
| `objectives`                  | 8    | Performance | ✅       |
| `objective_owners`            | 8    | Performance | ✅       |
| `objective_progress_statuses` | 8    | Performance | ✅       |
| `goal_types`                  | 33   | Performance | ✅       |
| `key_results`                 | 5    | Performance | ✅       |
| `key_results_metrics`         | 33   | Performance | ✅       |

---

## 27. PAYMENT GATEWAYS (SaaS subscription)

| Bảng                      | Rows | Module      | Đánh giá |
| ------------------------- | ---- | ----------- | -------- |
| `stripe_setting`          | 2    | Core (SaaS) | ✅       |
| `stripe_invoices`         | 0    | Core (SaaS) | ⚠️       |
| `razorpay_invoices`       | 0    | Core (SaaS) | ⚠️       |
| `razorpay_subscriptions`  | 0    | Core (SaaS) | ⚠️       |
| `paypal_invoices`         | 0    | Core (SaaS) | ⚠️       |
| `payfast_invoices`        | 0    | Core (SaaS) | ⚠️       |
| `payfast_subscriptions`   | 0    | Core (SaaS) | ⚠️       |
| `paystack_invoices`       | 0    | Core (SaaS) | ⚠️       |
| `paystack_subscriptions`  | 0    | Core (SaaS) | ⚠️       |
| `authorize_invoices`      | 0    | Core (SaaS) | ⚠️       |
| `authorize_subscriptions` | 0    | Core (SaaS) | ⚠️       |
| `mollie_invoices`         | 0    | Core (SaaS) | ⚠️       |
| `mollie_subscriptions`    | 0    | Core (SaaS) | ⚠️       |

---

## 28. NWIDART MODULES — OPTIONAL/ADDON

### Affiliate

| Bảng                        | Rows | Module    | Đánh giá    |
| --------------------------- | ---- | --------- | ----------- |
| `affiliate_global_settings` | 1    | Affiliate | ✅ settings |
| `affiliate_settings`        | 1    | Affiliate | ✅ settings |
| `affiliates`                | 0    | Affiliate | ⚠️          |
| `affiliate_payouts`         | 0    | Affiliate | ⚠️          |
| `affiliate_referrals`       | 0    | Affiliate | ⚠️          |

### Asset

| Bảng                    | Rows | Module | Đánh giá    |
| ----------------------- | ---- | ------ | ----------- |
| `asset_settings`        | 1    | Asset  | ✅ settings |
| `asset_types`           | 0    | Asset  | ⚠️          |
| `assets`                | 0    | Asset  | ⚠️          |
| `asset_lending_history` | 0    | Asset  | ⚠️          |

### Biolinks

| Bảng                       | Rows | Module   | Đánh giá    |
| -------------------------- | ---- | -------- | ----------- |
| `biolinks_global_settings` | 1    | Biolinks | ✅ settings |
| `biolinks`                 | 0    | Biolinks | ⚠️          |
| `biolink_blocks`           | 0    | Biolinks | ⚠️          |
| `biolink_settings`         | 0    | Biolinks | ⚠️          |

### Biometric

| Bảng                           | Rows | Module    | Đánh giá    |
| ------------------------------ | ---- | --------- | ----------- |
| `biometric_global_settings`    | 1    | Biometric | ✅ settings |
| `biometric_settings`           | 11   | Biometric | ✅          |
| `biometric_devices`            | 0    | Biometric | ⚠️          |
| `biometric_device_attendances` | 0    | Biometric | ⚠️          |
| `biometric_employees`          | 0    | Biometric | ⚠️          |
| `biometric_commands`           | 0    | Biometric | ⚠️          |

### CyberSecurity

| Bảng                      | Rows | Module        | Đánh giá |
| ------------------------- | ---- | ------------- | -------- |
| `cyber_securities`        | 1    | CyberSecurity | ✅       |
| `cyber_security_settings` | 1    | CyberSecurity | ✅       |
| `blacklist_emails`        | 0    | CyberSecurity | ⚠️       |
| `blacklist_ips`           | 0    | CyberSecurity | ⚠️       |

### DeveloperTools

| Bảng                             | Rows | Module         | Đánh giá |
| -------------------------------- | ---- | -------------- | -------- |
| `developer_tools_credentials`    | 5    | DeveloperTools | ✅       |
| `developer_tools_db_access_logs` | 7    | DeveloperTools | ✅       |
| `developer_tools_dependencies`   | 0    | DeveloperTools | ⚠️       |
| `developer_tools_files`          | 0    | DeveloperTools | ⚠️       |

### EInvoice

| Bảng                         | Rows | Module   | Đánh giá |
| ---------------------------- | ---- | -------- | -------- |
| `e_invoice_company_settings` | 11   | EInvoice | ✅       |
| `e_invoice_settings`         | 1    | EInvoice | ✅       |

### Letter

| Bảng                     | Rows | Module | Đánh giá |
| ------------------------ | ---- | ------ | -------- |
| `letter_settings`        | 1    | Letter | ✅       |
| `letter_templates`       | 77   | Letter | ✅       |
| `letters`                | 1    | Letter | ✅       |
| `offer_letter_histories` | 0    | Letter | ⚠️       |

### Onboarding

| Bảng                               | Rows | Module     | Đánh giá    |
| ---------------------------------- | ---- | ---------- | ----------- |
| `onboarding_settings`              | 1    | Onboarding | ✅ settings |
| `onboarding_tasks`                 | 77   | Onboarding | ✅          |
| `onboarding_completed_task`        | 40   | Onboarding | ✅          |
| `onboarding_notification_settings` | 22   | Onboarding | ✅          |

### Policy

| Bảng                           | Rows | Module | Đánh giá |
| ------------------------------ | ---- | ------ | -------- |
| `policies`                     | 1    | Policy | ✅       |
| `policy_settings`              | 1    | Policy | ✅       |
| `policy_employee_acknowledged` | 0    | Policy | ⚠️       |

### QRCode

| Bảng               | Rows | Module | Đánh giá                         |
| ------------------ | ---- | ------ | -------------------------------- |
| `qr_code_settings` | 1    | QRCode | ✅ settings                      |
| `qr_code_data`     | 0    | QRCode | ⚠️                               |
| `qrcode`           | 0    | Core   | ⚠️ (duplicate với qr_code_data?) |

### SMS

| Bảng                        | Rows | Module | Đánh giá |
| --------------------------- | ---- | ------ | -------- |
| `sms_settings`              | 1    | Sms    | ✅       |
| `sms_notification_settings` | 716  | Sms    | ✅       |
| `sms_template_ids`          | 65   | Sms    | ✅       |

### ServerManager

| Bảng                             | Rows | Module        | Đánh giá    |
| -------------------------------- | ---- | ------------- | ----------- |
| `server_manager_global_settings` | 1    | ServerManager | ✅ settings |
| `server_providers`               | 414  | ServerManager | ✅          |
| `server_types`                   | 432  | ServerManager | ✅          |
| `server_hostings`                | 0    | ServerManager | ⚠️          |
| `server_domains`                 | 0    | ServerManager | ⚠️          |
| `server_logs`                    | 0    | ServerManager | ⚠️          |
| `server_settings`                | 0    | ServerManager | ⚠️          |

### Subdomain

| Bảng                         | Rows | Module    | Đánh giá |
| ---------------------------- | ---- | --------- | -------- |
| `sub_domain_module_settings` | 1    | Subdomain | ✅       |

### Webhooks

| Bảng                       | Rows | Module   | Đánh giá |
| -------------------------- | ---- | -------- | -------- |
| `webhooks_global_settings` | 1    | Webhooks | ✅       |
| `webhooks_settings`        | 1    | Webhooks | ✅       |
| `webhooks_logs`            | 3735 | Webhooks | ✅       |
| `webhooks_requests`        | 0    | Webhooks | ⚠️       |

### Zoom

| Bảng                         | Rows | Module | Đánh giá |
| ---------------------------- | ---- | ------ | -------- |
| `zoom_global_settings`       | 1    | Zoom   | ✅       |
| `zoom_setting`               | 12   | Zoom   | ✅       |
| `zoom_notification_settings` | 11   | Zoom   | ✅       |
| `zoom_meetings`              | 0    | Zoom   | ⚠️       |
| `zoom_meeting_notes`         | 0    | Zoom   | ⚠️       |
| `zoom_categories`            | 0    | Zoom   | ⚠️       |
| `user_zoom_meeting`          | 0    | Zoom   | ⚠️       |

---

## 29. FRONTEND / CMS / SEO (SaaS)

| Bảng                 | Rows | Module      | Đánh giá |
| -------------------- | ---- | ----------- | -------- |
| `front_details`      | 1    | Core (SaaS) | ✅       |
| `front_clients`      | 36   | Core (SaaS) | ✅       |
| `front_faqs`         | 18   | Core (SaaS) | ✅       |
| `front_features`     | 27   | Core (SaaS) | ✅       |
| `front_menu_buttons` | 9    | Core (SaaS) | ✅       |
| `front_widgets`      | 0    | Core (SaaS) | ⚠️       |
| `tr_front_details`   | 9    | Core (SaaS) | ✅       |
| `footer_menu`        | 18   | Core (SaaS) | ✅       |
| `faq_categories`     | 0    | Core        | ⚠️       |
| `faq_files`          | 0    | Core        | ⚠️       |
| `faqs`               | 0    | Core        | ⚠️       |
| `features`           | 198  | Core (SaaS) | ✅       |
| `testimonials`       | 81   | Core (SaaS) | ✅       |
| `seo_details`        | 54   | Core (SaaS) | ✅       |
| `dashboard_widgets`  | 957  | Core        | ✅       |

---

## 30. GDPR / CONSENT

| Bảng                    | Rows | Module | Đánh giá |
| ----------------------- | ---- | ------ | -------- |
| `purpose_consent`       | 0    | Core   | ⚠️       |
| `purpose_consent_leads` | 0    | Core   | ⚠️       |
| `purpose_consent_users` | 0    | Core   | ⚠️       |
| `removal_requests`      | 0    | Core   | ⚠️       |
| `removal_requests_lead` | 0    | Core   | ⚠️       |

---

## 31. QUICK BOOKS

| Bảng                   | Rows | Module | Đánh giá |
| ---------------------- | ---- | ------ | -------- |
| `quick_books_settings` | 11   | Core   | ✅       |

---

## ⚡ Bảng lớn cần chú ý

| Bảng                  | Rows           | Ghi chú                     |
| --------------------- | -------------- | --------------------------- |
| `user_permissions`    | **10,123,523** | Rất lớn — review cần thiết? |
| `sales_history_lines` | **487,671**    | Data lịch sử bán hàng       |
| `custom_fields_data`  | **79,141**     | Custom field values         |
| `ltm_translations`    | **55,831**     | Bản dịch ngôn ngữ           |
| `employee_activity`   | **26,558**     | Activity log                |
| `universal_search`    | **20,968**     | Search index                |
| `permission_role`     | **18,616**     | Role-permission mapping     |
| `role_user`           | **17,683**     | User-role mapping           |
| `users`               | **17,667**     | Users                       |
| `client_details`      | **17,640**     | Client records              |
| `webhooks_logs`       | **3,735**      | Webhook logs                |
| `products`            | **2,546**      | Products                    |

---

## 🔴 Ứng viên xóa — Module không sử dụng (toàn bộ bảng trống)

> **⚠️ CẢNH BÁO**: Trước khi xóa bất kỳ bảng nào, hãy:
>
> 1. Kiểm tra xem module có đang bật trong `module_settings` không
> 2. Kiểm tra có migration nào reference đến bảng đó không
> 3. Backup database trước khi xóa

### Module hoàn toàn trống — ứng viên tắt/xóa:

- **Affiliate**: `affiliates`, `affiliate_payouts`, `affiliate_referrals` (3 bảng data, 2 settings)
- **Asset**: `assets`, `asset_types`, `asset_lending_history` (3 bảng data, 1 settings)
- **Biolinks**: `biolinks`, `biolink_blocks`, `biolink_settings` (3 bảng data, 1 settings)
- **Biometric**: `biometric_devices`, `biometric_device_attendances`, `biometric_employees`, `biometric_commands` (4 bảng data)

### Bảng trùng lặp hoặc legacy:

- `qrcode` vs `qr_code_data` — có thể trùng?
- `conversation` + `conversation_reply` — chat cũ vs `users_chat`?

---

_Cập nhật: 2026-08-31_
