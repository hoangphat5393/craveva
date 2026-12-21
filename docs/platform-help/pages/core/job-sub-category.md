---
type: help-doc
category: platform-help
tags: [docs, purchase, recruit, hr, crm, sales]
---

# Job Sub Category

URL: /account/job-sub-category
Route name: job-sub-category.index
Roles: admin (typical); employee/client per permission
Permissions: view_job-sub-category (replace `job-sub-category` with actual permission in Settings → Roles)
Modules: recruit
Related routes:

- List: `job-sub-category.index` → `/account/job-sub-category`
- Create/Edit/Show: route `job-sub-category.create`, `.edit`, `.show` (usually AJAX modal; list URL unchanged)

## Purpose

Manage **Job Sub Category** in the current company.

## Who uses it / access

- Requires module **`recruit`** in `user_modules()` and matching permission.
- Role details: [01-ROLES-AND-ACCESS.md](../../01-ROLES-AND-ACCESS.md).

## How to open the screen

Use sidebar group (requires module `recruit`).

## Steps

1. Open the list: `/account/job-sub-category`.
2. Use **Add** / **Edit** (usually right modal).
3. Fill the form → **Save**.
4. On list: filter, export, quick actions if available.

## Important fields and buttons

| (see on-screen form) | Per UI labels |

## Expected results

- On successful save: return to list or close modal; new/updated row on DataTable.
- AJAX form: toast success; validation errors → red border + toast (see [UI-CONVENTIONS.md](../../REFERENCE/UI-CONVENTIONS.md)).

## Common errors

| 403 | Module/permission | Enable module; grant role permissions |

## FAQ

**Q:** Menu item missing?  
**A:** Check **Module Settings** và subscription package.

## Related

[01-ROLES-AND-ACCESS.md](../../01-ROLES-AND-ACCESS.md)

