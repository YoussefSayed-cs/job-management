# UI Guidelines — Shagalni Backoffice (`job-management`)

This document is the single source of truth for visual design, typography, color tokens, status badges, buttons, and reusable Blade components (`resources/views/components/ui/*`).

---

## 1. Brand, Palette & Surfaces

- **Primary brand color**: **Indigo** (`indigo-600` / `indigo-500` in dark mode).
- **Neutral scale**: **Slate** (`slate-50` through `slate-950`). Do not mix `gray-*` or `zinc-*` in portal views.
- **Font family**: Keep the configured `Instrument Sans` sans-serif stack (`--font-sans`).
- **Page background**: `bg-slate-50 dark:bg-slate-950` (provided by `.app-body`).
- **Card surface**: `bg-white border border-slate-200 rounded-xl shadow-sm dark:bg-slate-900 dark:border-slate-800`.
- **Dark mode**: Always include explicit `dark:` Tailwind variants on all surfaces, borders, text, badges, inputs, and buttons.

### Semantic Colors

| Semantic Meaning | Color Family | Typical Usage |
| --- | --- | --- |
| Success | `emerald` | Active/Approved/Accepted/Completed badges, success toasts, soft approve actions |
| Danger | `red` | Suspended/Rejected/Failed badges, error toasts, soft reject/suspend actions, modal confirm CTA |
| Warning | `amber` | Pending Approval/Archived/Interview/Deletion pending badges, expired deadline chip |
| Info | `sky` | Under Review / Processing badges, informational notices |
| Neutral | `slate` (or `gray` for Withdrawn) | Closed/Pending/Deactivated badges, secondary metadata |

---

## 2. Type Scale (Strict Consistency)

Every portal page must use the exact same type scale:

| Role | Classes |
| --- | --- |
| **Page title** | `text-2xl font-semibold tracking-tight text-slate-900 dark:text-white` |
| **Section title** | `text-base font-semibold tracking-tight text-slate-900 dark:text-white` |
| **Body / Table text** | `text-sm text-slate-700 dark:text-slate-300` |
| **Labels / Meta / Table headers** | `text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400` |

> Avoid `text-3xl` page headings or `text-xs` table bodies.

---

## 3. Buttons & Actions

- **Primary button**: Solid Indigo
  - `inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 dark:bg-indigo-500 dark:hover:bg-indigo-600`
- **Secondary button**: White + Border
  - `inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-xs transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700`
- **Table row actions (Approve / Reject / Suspend / Archive)**: **SOFT** buttons only (light background + colored text + border).
  - Approve (emerald): `border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 dark:border-emerald-800/60 dark:bg-emerald-950/40 dark:text-emerald-300 dark:hover:bg-emerald-950/70`
  - Reject / Suspend (red): `border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 dark:border-red-800/60 dark:bg-red-950/40 dark:text-red-300 dark:hover:bg-red-950/70`
  - Warn / Archive (amber): `border border-amber-200 bg-amber-50 text-amber-800 hover:bg-amber-100 dark:border-amber-800/60 dark:bg-amber-950/40 dark:text-amber-300 dark:hover:bg-amber-950/70`
- **Solid red button** (`bg-red-600 hover:bg-red-700 text-white`):
  - **ONLY** used inside confirmation modals (`<x-ui.confirm-modal variant="danger">`). Never use solid red buttons directly in page headers or table rows.

---

## 4. Status Badges (`<x-ui.badge>`)

All status badges are pill-shaped (`rounded-full`), `text-xs font-medium`, and render a **colored dot + label** (or a spinner for `ai_analysis` `processing`).

### Account Status (`type="account"`)
- `active` → **emerald** ("Active")
- `suspended` → **red** ("Suspended")
- `deactivated` → **slate** ("Deactivated")
- `pending_deletion` / `deletion_pending` → **amber** ("Deletion pending")

### Company Registration Status (`type="company"`)
- `pending_approval` → **amber** ("Pending Approval")
- `approved` → **emerald** ("Approved")
- `rejected` → **red** ("Rejected")

### Job Status (`type="job"`)
- `active` → **emerald** ("Active")
- `closed` → **slate** ("Closed")
- `archived` → **amber** ("Archived")
- **Important**: `"Expired"` is **NOT** a status. When a job's deadline has passed, render its actual status badge (`Active` / `Closed`) and show **Expired** as a separate small amber chip next to the deadline (`<x-ui.badge type="chip" status="expired" />` or inline amber chip).

### Application Status (`type="application"`)
- `pending` → **slate** ("Pending")
- `under_review` → **sky** ("Under Review")
- `shortlisted` → **indigo** ("Shortlisted")
- `interview` → **amber** ("Interview")
- `accepted` → **emerald** ("Accepted")
- `rejected` → **red** ("Rejected")
- `withdrawn` → **gray** ("Withdrawn")

### AI Analysis Status (`type="ai"`)
- `pending` → **slate** ("Pending")
- `processing` → **sky** + animated spinner icon ("Processing")
- `completed` → **emerald** ("Completed")
- `failed` → **red** ("Failed")

---

## 5. Layout & Navigation Rules

- **No global topbar breadcrumb**: The topbar contains the mobile hamburger button, notification bell with unread badge, role/company badge, and user menu.
- **Page header**: Every page renders `<x-ui.page-header>` with `title`, optional `description`, and `actions` slot.
- **Detail breadcrumbs**: Show a small breadcrumb inside `<x-ui.page-header>` (`breadcrumb` slot or `:breadcrumbs` prop) **only on detail pages** (e.g., `Companies / Karnak Tours`, `Users / Jane Doe`, `Jobs / Senior Laravel Developer`, `Applications / Review`).
- **Sidebar**:
  - Role-aware groups:
    - **Admin**: Overview (`Dashboard`, `Notifications`) / Governance (`Users`, `Companies`, `Change Requests`, `Failed AI analyses`) / Recruitment Catalog (`All Jobs`, `Job Categories`) / Account (`Profile`, `Security`, `Appearance`).
    - **Company Owner**: Overview (`Dashboard`, `Notifications`) / My Company (`Company Profile`, `Analytics`) / Hiring (`Jobs`, `Applications`) / Account (`Profile`, `Security`, `Appearance`).
  - Every item has a `title` tooltip attribute.
  - Every link is guarded with `Route::has(...)` so there are no dead links.
  - Active item uses `bg-indigo-50` (`dark:bg-indigo-950/40`) and a left `3px` indigo bar.
  - Mobile (`< lg`): sidebar acts as an off-canvas drawer with backdrop overlay, opened via hamburger button.

---

## 6. Reusable Blade Components (`resources/views/components/ui/*`)

| Component | Purpose | Key Props / Slots |
| --- | --- | --- |
| `<x-ui.page-header>` | Standard page header | `title`, `description`, `breadcrumbs` (detail pages only), `badge` slot, `meta` slot, `actions` slot |
| `<x-ui.card>` | Standard surface container | `title`, `description`, `padding`, `header` slot, `footer` slot |
| `<x-ui.stat-card>` | KPI / metric card | `label`, `value`, `delta`, `icon`, `href`, `accent` |
| `<x-ui.badge>` | Status badge with dot/spinner | `type` (`account`, `company`, `job`, `application`, `ai`, `chip`), `status`, `label` |
| `<x-ui.table>` | Responsive data table | `headers`, `sticky` (default true), `empty` slot; `56px` (`h-14`) rows, hover, right-aligned actions |
| `<x-ui.empty-state>` | Empty table/list placeholder | `icon`, `title`, `text`, `action` slot |
| `<x-ui.filter-bar>` | Search & filter toolbar | `action`, `method`, `resetUrl`, `actions` slot |
| `<x-ui.confirm-modal>` | Destructive / confirmation dialog | `name`, `title`, `message`, `confirmLabel`, `variant` (`danger`\|`primary`), `requireReason`, `requireText` (e.g. `DELETE`) |
| `<x-ui.toast>` | Flash notification banner/toast | `type`, `message`, auto-dismisses after `4000ms` via Alpine |
| `<x-ui.avatar>` | User/company avatar | `src`, `name`, `size` (`sm`\|`md`\|`lg`), initials fallback |
| `<x-ui.dropdown>` | Row actions (`...`) menu | `align` (`right`\|`left`), `trigger` slot, default menu items slot |
