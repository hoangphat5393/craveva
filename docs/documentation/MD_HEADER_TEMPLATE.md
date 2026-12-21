---
type: template
category: architecture
tags: [docs, purchase, warehouse, crm, sales, ai]
---

﻿# Markdown Header Template

Use this header block at the top of every new functional documentation file (starting with the mandatory YAML Frontmatter for search indexing).

```md
---
type: <module-spec | business-logic | business-flow | improvement-plan | bug-report | test-matrix | technical-guide>
category: <domain-category>
tags: [tag-1, tag-2, tag-3]
---

# <DOCUMENT_TITLE>

## Metadata

| Field                | Value                                                   |
| -------------------- | ------------------------------------------------------- |
| Doc ID               | <DOC_ID>                                                |
| Module               | <MODULE_NAME>                                           |
| Group                | <FUNC_BUG \| FUNC_IMPROVE \| FUNC_LOGIC> |
| Status               | <draft \| active \| review \| deprecated \| archived>   |
| Owner                | <TEAM_OR_PERSON>                                        |
| Last Updated         | <YYYY-MM-DD>                                            |
| Source of Truth      | <Yes/No>                                                |
| Related Master Guide | <PATH_TO_MASTER_GUIDE>                                  |
| Related Docs         | <DOC_PATH_1, DOC_PATH_2, ...>                           |

## Purpose

<Why this document exists and what decision/process it supports.>

## Scope

- In scope: <items>
- Out of scope: <items>

## Business/Technical Context

<Short context required before reading details.>
```

## Recommended Section Order

1. Purpose
2. Scope
3. Preconditions
4. Main flow or implementation details
5. Rules and validations
6. Risks and limitations
7. Test or verification checklist
8. Change log

## Minimal Change Log Template

```md
## Change Log

| Date       | Author | Change    |
| ---------- | ------ | --------- |
| YYYY-MM-DD | <name> | <summary> |
```

## Naming Suggestions

- Prefix by sequence when needed: `01_`, `02_`, `03_`
- Use uppercase snake-like style for clarity:
    - `MODULE_WAREHOUSE_MASTER_GUIDE.md`
    - `CLIENT_IMPORT_REVIEW_AND_IMPROVEMENTS.md`
- Do not add `_VI` suffix for Vietnamese docs; use clear Vietnamese titles/content instead. Keep language suffixes only when a non-Vietnamese variant must coexist, e.g. `_EN`.
