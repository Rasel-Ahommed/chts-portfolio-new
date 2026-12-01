# 11 — Middleware Mapping

## Middleware Stack

| Middleware                | Alias/Key              | Applied To        | Purpose                                                   |
|---------------------------|------------------------|-------------------|-----------------------------------------------------------|
| `Authenticate`            | `auth`                 | User routes       | Redirects unauthenticated users to `user.login`           |
| `RedirectIfAuthenticated` | `guest`                | Auth forms        | Redirects logged-in users to `user.home`                  |
| `RedirectIfNotAdmin`      | `admin`                | Admin routes      | Redirects non-admin users to `admin.login`                |
| `RedirectIfAdmin`         | `admin.guest`          | Admin auth forms  | Redirects logged-in admins to `admin.dashboard`           |
| `CheckStatus`             | `check.status`         | User routes       | Verifies user `status`, `ev`, `sv`, `tv` — redirects to authorization if any fails |
| `RegistrationStep`        | `registration.complete`| User routes       | Redirects to `user.data` if `profile_complete == 0`       |
| `KycMiddleware`           | `kyc`                  | Withdraw routes   | Blocks KYC-unverified users from withdrawals              |
| `MaintenanceMode`         | `maintenance`          | All public routes | Redirects to maintenance page when `gs('maintenance_mode')` is enabled |
| `ActiveTemplateMiddleware`| Applied in group       | Frontend routes   | Registers `Template` view namespace, shares `$pages` with header/footer |
| `LanguageMiddleware`      | Applied in group       | All routes        | Sets locale from session/database default language         |
| `Demo`                    | `demo`                 | (optional)        | Blocks POST/PUT/DELETE requests in demo mode               |

## Middleware Application Pattern

### Admin Routes (`routes/admin.php`)
```
admin.guest → Auth routes (login, forgot password)
admin       → All authenticated admin routes
```

### User Routes (`routes/user.php`)
```
guest                                → Auth routes (login, register, forgot password)
auth                                 → User data submit
auth + registration.complete         → Authorization verification
auth + check.status + registration.complete → Dashboard, profile, transactions
auth + check.status + registration.complete + kyc → Withdraw routes
```

### Web Routes (`routes/web.php`)
```
(no middleware) → Ticket routes, site pages
maintenance     → Applied globally via RouteServiceProvider or middleware group
```

### API Routes (`routes/api.php`)
```
(none)                              → Public API routes
auth:sanctum                        → Authenticated API routes
auth:sanctum + registration.complete → Profile/KYC/transactions
auth:sanctum + check.status         → Full user features
auth:sanctum + check.status + kyc   → Withdraw
```

## CheckStatus Middleware Logic

This is the most important middleware. It checks FOUR conditions:
```php
if ($user->status && $user->ev && $user->sv && $user->tv) {
    return $next($request);  // All good
}
// Otherwise → redirect to user.authorization (web) or return JSON error (API)
```

For API requests, it returns:
```json
{
    "remark": "unverified",
    "status": "error",
    "message": {"error": ["You need to verify your account first"]},
    "data": {"user": {...}}
}
```

## KYC Middleware Logic

Blocks access based on `$user->kv`:
- `KYC_UNVERIFIED (0)` → Redirect to KYC form
- `KYC_PENDING (2)` → Show "under review" message, redirect to dashboard
- `KYC_VERIFIED (1)` → Allow access

## Creating New Middleware

Follow these patterns:
1. Place in `app/Http/Middleware/`
2. Use PascalCase naming
3. Handle both web and API requests (check `$request->is('api/*')`)
4. For web: redirect with `$notify[]` flash messages
5. For API: return `response()->json()` with `remark`, `status`, `message` structure
6. Register in the route groups, not globally
