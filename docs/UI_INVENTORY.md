# UI Inventory — Shagalni Backoffice (`job-management`)

Generated from `routes/web.php`, `routes/settings.php`, `app/Http/Controllers/*`, and `resources/views/`.

## Authenticated Portal Pages

| Route Name | URL | Role | View File | State | Notes |
| --- | --- | --- | --- | --- | --- |
| `home` | `/` | Both | *(Redirects to `/dashboard`)* | styled | Redirect route |
| `dashboard` | `/dashboard` | Admin | `resources/views/analytics/admin.blade.php` | styled | Uses `dashboard.*` components; migrating to `x-ui.*` |
| `dashboard` | `/dashboard` | Owner | `resources/views/account/home.blade.php` | styled | Uses `dashboard.*` components; migrating to `x-ui.*` |
| `notifications.index` | `/notifications` | Both | `resources/views/notifications/index.blade.php` | styled | Shared `x-ui.page-header`, `x-ui.card`, `x-ui.empty-state`, and `x-ui.toast` |
| `ai-analyses.failed` | `/ai-analyses/failed` | Admin | `resources/views/ai-analyses/failed.blade.php` | styled | Shared `x-ui` header, table, toast, empty state, and retry action; admin view excludes scores and feedback |
| `users.index` | `/users` | Both | `resources/views/users/index.blade.php` | styled | Shared `x-ui` header, filters, table, avatar, and status treatments |
| `users.show` | `/users/{user}` | Both | `resources/views/users/show.blade.php` | needs restyle | Legacy detail heading remains; dark status, alert, actions, and account labels are polished |
| `company-owners.create` | `/company-owners/create` | Admin | `resources/views/company-owners/create.blade.php` | styled | Shared `x-ui` header and cards with inline validation and dark-mode form controls |
| `companies.index` | `/companies` | Admin | `resources/views/companies/index.blade.php` | styled | Shared `x-ui` header, filters, table, avatar, and registration badge |
| `companies.show` | `/companies/{company}` | Admin | `resources/views/companies/show.blade.php` | styled | Shared `x-ui` header with detail breadcrumb, cards, and status badges |
| `companies.analytics` | `/companies/{company}/analytics` | Both | `resources/views/analytics/company.blade.php` | styled | Shared `x-ui` cards and the theme-aware Chart.js component |
| `my-company.show` | `/my-company` | Owner | `resources/views/companies/profile.blade.php` | styled | Shared `x-ui` header, cards, status badge, toast, and logo preview |
| `my-company.change-requests.index` | `/my-company/change-requests` | Owner | `resources/views/companies/change-requests/index.blade.php` | styled | Shared `x-ui` header, cards, table, badges, toast, and empty state |
| `company-change-requests.index` | `/company-change-requests` | Admin | `resources/views/companies/change-requests/admin-index.blade.php` | styled | Shared `x-ui` header, cards, status badges, confirmation modal, and empty state; soft Indigo approval action and mobile-stacked controls |
| `jobs.index` | `/jobs` | Both | `resources/views/jobs/index.blade.php` | styled | Shared `x-ui` status tabs, filters, table, badges, and row actions |
| `jobs.create` | `/jobs/create` | Owner | `resources/views/jobs/create.blade.php` | styled | Shared `x-ui` header and three-card job form |
| `jobs.show` | `/jobs/{job}` | Both | `resources/views/jobs/show.blade.php` | styled | Shared `x-ui` detail header, breadcrumb, cards, and status badges |
| `jobs.edit` | `/jobs/{job}/edit` | Owner | `resources/views/jobs/edit.blade.php` | styled | Shared `x-ui` header and three-card job form |
| `applications.index` | `/applications` | Owner | `resources/views/applications/index.blade.php` | styled | Shared `x-ui` filters, table, applicant avatar, and AI/status badges |
| `applications.show` | `/applications/{application}` | Owner | `resources/views/applications/show.blade.php` | styled | Shared `x-ui` review cards, status actions, and history timeline |
| `categories.index` | `/categories` | Admin | `resources/views/categories/index.blade.php` | styled | Shared `x-ui` header, responsive table, pagination, empty state, and actions |
| `categories.create` | `/categories/create` | Admin | `resources/views/categories/create.blade.php` | styled | Shared `x-ui` header, breadcrumb, card, and accessible inline validation |
| `categories.edit` | `/categories/{category}/edit` | Admin | `resources/views/categories/edit.blade.php` | styled | Shared `x-ui` header, breadcrumb, card, and accessible inline validation |

## Account & Settings Pages (`routes/settings.php`)

| Route Name | URL | Role | View File | State | Notes |
| --- | --- | --- | --- | --- | --- |
| `profile.edit` | `/settings/profile` | Both | `resources/views/livewire/settings/profile.blade.php` | styled | Livewire + `x-settings.layout` + `x-settings.card` |
| `security.edit` | `/settings/security` | Both | `resources/views/livewire/settings/security.blade.php` | styled | Livewire + `x-settings.layout` + `x-settings.card` |
| `appearance.edit` | `/settings/appearance` | Both | `resources/views/livewire/settings/appearance.blade.php` | styled | Livewire + `x-settings.layout` + `x-settings.card` |

## Guest / Signed / Auth Pages

| Route Name | URL | Role | View File | State | Notes |
| --- | --- | --- | --- | --- | --- |
| `login` | `/login` | Guest | `resources/views/livewire/auth/login.blade.php` | styled | Split auth layout (`x-layouts::auth`) |
| `password.request` | `/forgot-password` | Guest | `resources/views/livewire/auth/forgot-password.blade.php` | styled | Auth layout |
| `password.reset` | `/reset-password/{token}` | Guest | `resources/views/livewire/auth/reset-password.blade.php` | styled | Auth layout |
| `verification.notice` | `/email/verify` | Both | `resources/views/livewire/auth/verify-email.blade.php` | styled | Auth layout |
| `password.confirm` | `/user/confirm-password` | Both | `resources/views/livewire/auth/confirm-password.blade.php` | styled | Auth layout |
| `two-factor.login` | `/two-factor-challenge` | Guest | `resources/views/livewire/auth/two-factor-challenge.blade.php` | styled | Auth layout |
| `account-reactivation.create` | `/account-reactivation` | Guest | `resources/views/account/request-reactivation.blade.php` | styled | Auth layout |
| `company-owner-invitation.show` | `/company-owner-invitation/{user}` | Guest (signed) | `resources/views/account/accept-invitation.blade.php` | styled | Auth layout |
| `account-deletion.cancel` | `/account-deletion/{user}/cancel` | Signed | *(Redirects / action)* | styled | Action route |
| `account-reactivation.confirm` | `/account-reactivation/{user}/confirm` | Signed | *(Redirects / action)* | styled | Action route |

## Dark Mode QA Checklist

The local base URL is `https://job-management.test`; append each path below. The shared theme control is `/settings/appearance` (Light / Dark / System). Walk each page below in Light and Dark at **375px**, **768px**, and **1280px**; check System once with the OS set to each theme. Record a manual pass only after checking: no page-level horizontal scroll, tables scroll inside their cards, readable text and status colors, visible borders and focus rings, intact logos/avatars, and readable charts. This checklist is ready for a browser pass; the automated run in this environment has no Playwright installation.

### Authenticated pages

| Route | Exact URL | Role | 375 Light | 375 Dark | 768 Light | 768 Dark | 1280 Light | 1280 Dark |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| `home` | `/` (redirects to `/dashboard`) | Both | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `dashboard` | `/dashboard` | Admin | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `dashboard` | `/dashboard` | Owner | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `notifications.index` | `/notifications` | Both | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `ai-analyses.failed` | `/ai-analyses/failed` | Admin | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `users.index` | `/users` | Both | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `users.show` | `/users/{user}` | Both | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `company-owners.create` | `/company-owners/create` | Admin | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `companies.index` | `/companies` | Admin | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `companies.show` | `/companies/{company}` | Admin | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `companies.analytics` | `/companies/{company}/analytics` | Both | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `my-company.show` | `/my-company` | Owner | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `my-company.change-requests.index` | `/my-company/change-requests` | Owner | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `company-change-requests.index` | `/company-change-requests` | Admin | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `jobs.index` | `/jobs` | Both | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `jobs.create` | `/jobs/create` | Owner | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `jobs.show` | `/jobs/{job}` | Both | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `jobs.edit` | `/jobs/{job}/edit` | Owner | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `applications.index` | `/applications` | Owner | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `applications.show` | `/applications/{application}` | Owner | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `categories.index` | `/categories` | Admin | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `categories.create` | `/categories/create` | Admin | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `categories.edit` | `/categories/{category}/edit` | Admin | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |

For parameterized pages, substitute a valid record ID. Open owner and admin variants with accounts in the stated role.

### Account, guest, and signed pages

| Route | Exact URL | Access | 375 Light | 375 Dark | 768 Light | 768 Dark | 1280 Light | 1280 Dark |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| `profile.edit` | `/settings/profile` | Signed in | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `security.edit` | `/settings/security` | Signed in | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `appearance.edit` | `/settings/appearance` | Signed in | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `login` | `/login` | Guest | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `password.request` | `/forgot-password` | Guest | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `password.reset` | `/reset-password/{token}` | Guest, valid token | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `verification.notice` | `/email/verify` | Signed in | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `password.confirm` | `/user/confirm-password` | Signed in | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `two-factor.login` | `/two-factor-challenge` | Guest, 2FA enabled | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `account-reactivation.create` | `/account-reactivation` | Guest | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `company-owner-invitation.show` | `/company-owner-invitation/{user}` | Guest, signed URL | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `account-deletion.cancel` | `/account-deletion/{user}/cancel` | Signed URL action | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |
| `account-reactivation.confirm` | `/account-reactivation/{user}/confirm` | Signed URL action | [ ] | [ ] | [ ] | [ ] | [ ] | [ ] |

Use valid tokens and signed links for parameterized guest/action routes. Signed action routes may redirect after applying the action.
