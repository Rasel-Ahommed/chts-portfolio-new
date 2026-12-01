# Project Structure

The Laravel application lives in `core/`. Do not add new top-level directories under `core/app/` without approval.

```
core/
├── app/
│   ├── Constants/Status.php          ← status integer constants — use these, never raw numbers
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/                ← admin panel CRUD
│   │   │   ├── User/                 ← authenticated user-facing
│   │   │   ├── Api/                  ← Sanctum-protected API
│   │   │   ├── Gateway/<Name>/       ← one folder per payment gateway
│   │   │   └── Auth/                 ← web auth (login/register/reset)
│   │   ├── Helpers/helpers.php       ← global functions, autoloaded
│   │   └── Middleware/
│   ├── Models/                       ← Eloquent models, flat (no subfolders)
│   ├── Lib/                          ← custom utility classes
│   ├── Traits/                       ← shared scopes & behavior
│   ├── Notify/                       ← notification senders (SMS/email drivers)
│   ├── Rules/                        ← custom validation rules
│   └── View/Components/              ← Blade components
├── resources/views/
│   ├── admin/                        ← admin panel views
│   ├── templates/<theme>/            ← user-facing theme views
│   ├── components/                   ← Blade components
│   └── partials/
└── routes/
    ├── web.php
    ├── admin.php                     ← prefix /admin, middleware('admin')
    ├── user.php                      ← middleware('auth')
    └── api.php                       ← middleware('auth:sanctum')
```

## Where new code goes

- Admin CRUD screen → `app/Http/Controllers/Admin/`, view under `resources/views/admin/`.
- User-facing screen → `app/Http/Controllers/User/`, view under `resources/views/templates/<theme>/user/`.
- Payment integration → `app/Http/Controllers/Gateway/<NewGateway>/ProcessController.php`. See the payment-gateways guideline.
- Reusable HTTP wrapper / utility → `app/Lib/`.
- Cross-model query helpers → `app/Traits/`.
- Public API endpoint → `app/Http/Controllers/Api/`, register in `routes/api.php`.

## Localization

The project supports **four languages**: English, Spanish, Hindi, Bangla. Lang files live under `core/resources/lang/<locale>/`. When adding any UI string:

- Pass it through `@lang('Key')` (static) or `__($variable)` (dynamic) in Blade. Don't hardcode visible English.
- Long-form static text (policy paragraphs, FAQ answers, hero copy) belongs in the CMS (`frontends` table) so admins can edit and translators can translate per locale — not hardcoded in Blade.
- After adding new strings, regenerate lang files for all four locales (admin panel translation tool or manual `core/resources/lang/<locale>/file.json` edits).

## Notifications

- User notifications dispatched via `notify($user, $template, $shortCodes)` reference template keys in the `notification_templates` table.
- Project-specific notification templates must use scopes/keys that are topic-related (`KYC_APPROVE`, `DEPOSIT_SUCCESS`), not generic (`SUCCESS_1`). Don't reuse a notification template across unrelated flows.
