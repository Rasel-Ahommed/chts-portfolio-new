# Code Style

## Naming

- **Variables:** `camelCase` — `$pageTitle`, `$userData`, `$finalAmount`.
- **Methods / functions:** `camelCase` — `depositHistory()`, `kycApprove()`, `addSubBalance()`.
- **Classes:** `PascalCase` — `ManageUsersController`, `ProcessController`.
- **Constants / enum keys:** `UPPER_SNAKE` (status constants) or `TitleCase` (PHP enum keys).
- **Database columns:** `snake_case` — `final_amount`, `method_code`.
- **Route names:** `dot.kebab` — `admin.users.kyc.approve`, `user.deposit.history`.
- **URL segments:** `kebab-case` — `kyc-approve`, `deposit-history`.
- **Blade files:** `snake_case` — `deposit_history.blade.php`, `user_detail.blade.php`.

## Notification / flash messages

Every flash message follows this exact shape:

```php
$notify[] = ['success', 'Profile updated successfully'];
$notify[] = ['error', 'Insufficient balance'];
return back()->withNotify($notify);
```

- **No trailing period.** Ever. `'Profile updated successfully'`, not `'Profile updated successfully.'`
- First word capitalized, rest sentence case.
- Status is one of: `'success'`, `'error'`, `'warning'`, `'info'`.
- Always return via `->withNotify($notify)` — never `Session::flash`, never `->with('success', ...)`.
- For API endpoints use `responseSuccess($remark, $notify, $data)` / `responseError($remark, $errors)`. See the API guideline.

## Reusable components & shared code

- **Never edit a global component** to suit one screen — `resources/views/components/*`, `app/View/Components/*`, shared partials, traits in `app/Traits/`, libs in `app/Lib/`. Extend, don't mutate.
- If you need a variant, make a new component or pass a prop.
- Before writing a new component/partial/trait, search for an existing one. Re-use beats re-implement.

## General PHP

- PHP 8.3 features are allowed: constructor property promotion, readonly, enums, `match`, named args.
- Always declare return types and parameter types.
- Curly braces on all control structures, even single-line bodies.
- PHPDoc blocks over inline comments. Inline comments only for non-obvious WHY.
- **Nullsafe operator** `?->` for any relation access that may be missing — `$deposit?->user?->fullname`, not `$deposit->user->fullname` followed by a defensive null check. Reserve explicit `if (! $x)` only when you need branching behavior, not for safe property access.
- Run `vendor/bin/pint --dirty --format agent` before finalizing PHP changes.

## JavaScript

- Every JS file starts with `'use strict';` at the top.
- Bind jQuery events via `.on()` / `.click()` / `.change()` / `.submit()`. No inline `onclick="..."` handlers in Blade.
- Prefer `$(document).on('click', '<selector>', handler)` for elements added dynamically after page load.

## Dead code & cleanup

- No commented-out code in committed files. If you're unsure whether code is needed, delete it — git history holds it.
- Remove unused features wholesale: unused routes, controllers, models, helpers, JS, CSS, assets. Don't leave "in case we need it later."
- If the project has no public API surface, drop `routes/api.php` controllers and the API-response helpers. Don't keep API plumbing "just in case."
- If `frontends` rows reference removed `data_keys`, delete them — don't leave orphan content for a section that no longer exists.

## Naming & terminology

- Routes, controllers, models, methods, and variables should be **topic-related** to the actual feature, not generic. `KycController` and `kycApprove()` — not `VerificationController` and `verify()`.
- **"Deposit" vs "Payment":** if the project genuinely accepts deposits into a wallet, use "Deposit". If the project takes one-off payments without a wallet concept, use "Payment" everywhere — model, controller, route, view, table. Don't mix the two terminologies in one project.
