# UI Inventory — Shagalni Backoffice (`job-management`)

Generated from `routes/web.php`, `routes/settings.php`, `app/Http/Controllers/*`, and `resources/views/`.

## Authenticated Portal Pages

| Route Name | URL | Role | View File | State | Notes |
| --- | --- | --- | --- | --- | --- |
| `home` | `/` | Both | *(Redirects to `/dashboard`)* | styled | Redirect route |
| `dashboard` | `/dashboard` | Admin | `resources/views/analytics/admin.blade.php` | styled | Uses `dashboard.*` components; migrating to `x-ui.*` |
| `dashboard` | `/dashboard` | Owner | `resources/views/account/home.blade.php` | styled | Uses `dashboard.*` components; migrating to `x-ui.*` |
| `notifications.index` | `/notifications` | Both | `resources/views/notifications/index.blade.php` | needs restyle | Uses `x-jobs.page-heading`, `rounded-2xl` card, inline empty `<p>` |
| `ai-analyses.failed` | `/ai-analyses/failed` | Admin | `resources/views/ai-analyses/failed.blade.php` | needs restyle | Uses `x-jobs.page-heading`, `rounded-2xl` table, `bg-green-50` flash |
| `users.index` | `/users` | Both | `resources/views/users/index.blade.php` | needs restyle | Admin: Users, Owner: Applicants; uses `x-jobs.*` |
| `users.show` | `/users/{user}` | Both | `resources/views/users/show.blade.php` | needs restyle | Detail page; needs `x-ui.page-header` + small detail breadcrumb |
| `company-owners.create` | `/company-owners/create` | Admin | `resources/views/company-owners/create.blade.php` | needs restyle | Uses `x-jobs.page-heading`, `rounded-2xl` sections, `text-rose-600` errors |
| `companies.index` | `/companies` | Admin | `resources/views/companies/index.blade.php` | needs restyle | Uses `x-jobs.*` (`rounded-2xl`, old status badge) |
| `companies.show` | `/companies/{company}` | Admin | `resources/views/companies/show.blade.php` | needs restyle | Detail page; needs `x-ui.page-header` + small detail breadcrumb |
| `companies.analytics` | `/companies/{company}/analytics` | Both | `resources/views/analytics/company.blade.php` | needs restyle | Uses `x-jobs.page-heading`, `x-jobs.stat-card` (`text-3xl`) |
| `my-company.show` | `/my-company` | Owner | `resources/views/companies/profile.blade.php` | needs restyle | Uses `x-jobs.page-heading`, `session('success')` banner |
| `my-company.change-requests.index` | `/my-company/change-requests` | Owner | `resources/views/companies/change-requests/index.blade.php` | needs restyle | Uses `x-jobs.page-heading` |
| `company-change-requests.index` | `/company-change-requests` | Admin | `resources/views/companies/change-requests/admin-index.blade.php` | needs restyle | Unstyled `h1 text-gray-900`, `bg-green-100`, unstyled `table` & `select` |
| `jobs.index` | `/jobs` | Both | `resources/views/jobs/index.blade.php` | needs restyle | Uses `x-jobs.*` (`rounded-2xl`, old status badge with `expired` as status) |
| `jobs.create` | `/jobs/create` | Owner | `resources/views/jobs/create.blade.php` | needs restyle | Uses `x-jobs.page-heading`, `_form.blade.php` |
| `jobs.show` | `/jobs/{job}` | Both | `resources/views/jobs/show.blade.php` | needs restyle | Detail page; needs `x-ui.page-header` + small detail breadcrumb |
| `jobs.edit` | `/jobs/{job}/edit` | Owner | `resources/views/jobs/edit.blade.php` | needs restyle | Uses `x-jobs.page-heading`, `_form.blade.php` |
| `applications.index` | `/applications` | Owner | `resources/views/applications/index.blade.php` | needs restyle | Uses `x-jobs.*` (`rounded-2xl`, old status badge) |
| `applications.show` | `/applications/{application}` | Owner | `resources/views/applications/show.blade.php` | needs restyle | Detail page; needs `x-ui.page-header` + small detail breadcrumb |
| `categories.index` | `/categories` | Admin | `resources/views/categories/index.blade.php` | needs restyle | Uses `x-jobs.*` |
| `categories.create` | `/categories/create` | Admin | `resources/views/categories/create.blade.php` | needs restyle | Uses `x-jobs.page-heading`, `rounded-2xl` |
| `categories.edit` | `/categories/{category}/edit` | Admin | `resources/views/categories/edit.blade.php` | needs restyle | Uses `x-jobs.page-heading`, `rounded-2xl` |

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
