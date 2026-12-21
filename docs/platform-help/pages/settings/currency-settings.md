---
type: help-doc
category: platform-help
tags: [docs, purchase, hr, crm, sales, ai]
---

# Currency Settings

URL: /account/settings/currency-settings
Route name: currency-settings.index
Roles: admin (typical); employee/client per permission
Permissions: view_currency-settings (replace `currency-settings` with actual permission in Settings → Roles)
Modules: currency-settings
Related routes:

- List: `currency-settings.index` → `/account/settings/currency-settings`
- Create/Edit/Show: route `currency-settings.create`, `.edit`, `.show` (usually AJAX modal; list URL unchanged)

## Purpose

Manage **Currency Settings** in the current company.

## Who uses it / access

- Requires module **`currency-settings`** in `user_modules()` and matching permission.
- Role details: [01-ROLES-AND-ACCESS.md](../../01-ROLES-AND-ACCESS.md).

## How to open the screen

Use sidebar group (requires module `currency-settings`).

## Steps

1. Open the list: `/account/settings/currency-settings`.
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

