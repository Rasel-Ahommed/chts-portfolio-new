# Laramin / ViserAdmin — AI Agent Coding Guidelines

> **ENFORCEMENT LEVEL: ABSOLUTE**
> Every line of code you write for this project MUST follow these rules.
> No alternative patterns, no "improvements", no modernization. Match the existing codebase exactly.

---

## 1. TECH STACK (LOCKED — DO NOT CHANGE)

- PHP ^8.3, Laravel ^13.0
- MySQL (InnoDB, utf8mb4_unicode_ci)
- Laravel Sanctum (API auth) — NO Passport, NO JWT
- Intervention Image ^4.0 (GD driver)
- Bootstrap 5, jQuery 3.7.1, NicEdit (admin WYSIWYG)
- Select2, Bootstrap Toggle, Font Awesome, Line Awesome
- **NO Vue, NO React, NO Livewire, NO Inertia, NO Alpine.js, NO Tailwind**

---

## 2. ARCHITECTURE

This is a **server-rendered multi-page** Laravel application. Three actor zones:

| Zone   | Guard    | Controllers                        | Views                                     |
|--------|----------|------------------------------------|--------------------------------------------|
| Admin  | `admin`  | `App\Http\Controllers\Admin\`      | `resources/views/admin/`                   |
| User   | default  | `App\Http\Controllers\User\`       | `resources/views/templates/{name}/user/`   |
| API    | sanctum  | `App\Http\Controllers\Api\`        | JSON only                                  |

**NO Service layer. NO Repository layer. NO Form Requests. NO API Resources. NO Events/Listeners.**

Business logic lives ONLY in: Controller methods, Helper functions, Lib classes (`app/Lib/`), Traits (`app/Traits/`).

---

## 3. NAMING CONVENTIONS

### PHP
- **Classes**: PascalCase — `ManageUsersController`, `WithdrawMethod`, `GlobalStatus`
- **Methods**: camelCase — `allUsers()`, `depositHistory()`, `addSubBalance()`
- **Variables**: camelCase — `$pageTitle`, `$totalDeposit`, `$userLoginData`
- **Scopes**: `scope` + PascalCase — `scopeActive()`, `scopePending()`, `scopeEmailUnverified()`
- **Accessors**: camelCase + Attribute return — `fullname(): Attribute`, `statusBadge(): Attribute`

### Database
- **Tables**: snake_case, plural — `users`, `deposits`, `support_tickets`, `gateway_currencies`
- **Columns**: snake_case — `user_id`, `method_code`, `post_balance`, `created_at`
- **Foreign keys**: `{table_singular}_id` — `user_id`, `method_id`, `support_ticket_id`
- **Money columns**: `decimal(28,8)` with default `'0.00000000'`
- **Boolean columns**: `tinyint(1)`, abbreviated names — `ev`, `sv`, `kv`, `ts`, `tv`
- **Status columns**: `tinyint(1)` with Status constants

### Routes
- **Names**: dot-separated — `admin.users.all`, `user.deposit.history`
- **URLs**: kebab-case — `email-unverified`, `send-notification`, `add-sub-balance`
- **HTTP methods**: GET for reads, POST for ALL mutations (no PUT/PATCH/DELETE)

### Blade
- **Files**: snake_case — `deposit_history.blade.php`, `notification_single.blade.php`
- **Layouts**: `layouts/master.blade.php`, `layouts/app.blade.php`

### Notification Templates
- **Act keys**: UPPER_SNAKE_CASE — `KYC_APPROVE`, `BAL_ADD`, `DEPOSIT_REJECT`

---

## 4. CONTROLLER RULES

### Every controller method MUST:
1. Set `$pageTitle` first for view-returning methods
2. Use `$request->validate([...])` inline — NEVER Form Request classes
3. Use `findOrFail($id)` — never `find()` with null checks
4. Use `$notify[] = ['type', 'message']` for flash messages
5. Return `back()->withNotify($notify)` or `to_route('name')->withNotify($notify)`
6. Use `compact()` for view data
7. Use `getPaginate()` for pagination — never hardcode

### Admin controller pattern:
```php
public function allItems()
{
    $pageTitle = 'All Items';
    $items = $this->itemData();
    return view('admin.module.list', compact('pageTitle', 'items'));
}

protected function itemData($scope = null)
{
    if ($scope) {
        $items = Model::$scope();
    } else {
        $items = Model::query();
    }
    return $items->searchable(['trx', 'user:username'])
                 ->dateFilter()
                 ->orderBy('id', 'desc')
                 ->with('user')
                 ->paginate(getPaginate());
}
```

### API controller pattern:
```php
$validator = Validator::make($request->all(), ['field' => 'required']);
if ($validator->fails()) {
    return responseError('validation_error', $validator->errors());
}
// ... process ...
return responseSuccess('remark_key', $notify, ['data' => $result]);
```

### NEVER in controllers:
- Constructor dependency injection
- `redirect()->route()` — use `to_route()`
- `Model::create([...])` — assign fields individually
- `$request->all()` for mass assignment
- Return JSON from web controllers
- Format currency manually — use `showAmount()`

---

## 5. MODEL RULES

### Structure:
```php
class ModelName extends Model
{
    use GlobalStatus;  // Only if has enable/disable toggle

    protected $casts = ['json_column' => 'object'];  // ALWAYS 'object', never 'array'
    protected $hidden = ['sensitive_field'];

    // Relationships
    public function user() { return $this->belongsTo(User::class); }

    // Accessors (new Attribute syntax)
    public function fullname(): Attribute {
        return new Attribute(get: fn () => $this->first . ' ' . $this->last);
    }

    // Scopes — ALWAYS use Status constants
    public function scopePending($query) {
        return $query->where('status', Status::PAYMENT_PENDING);
    }
}
```

### NEVER in models:
- `$fillable` or `$guarded` (exception: `AdminPasswordReset`)
- Factory definitions
- Subdirectories — all models flat in `App\Models`
- Cast JSON as `'array'` — always `'object'`

---

## 6. QUERY PATTERNS

### Built-in macros (from Searchable mixin):
- `->searchable(['column', 'relation:column'])` — LIKE search from `?search=`
- `->filter(['column'])` — exact match from request params
- `->dateFilter()` — date range from `?date=start - end`

### Rules:
- ALWAYS `orderBy('id', 'desc')` for lists
- ALWAYS eager-load with `->with()` for relationships shown in views
- ALWAYS use model scopes for status filters — never inline `where('status', 1)`
- ALWAYS `->paginate(getPaginate())` — never hardcode
- Use `clone $query` for multiple aggregations from same base
- NEVER use `DB::table()` — always Eloquent

---

## 7. BLADE TEMPLATE RULES

### Layout system:
- Admin: `admin.layouts.master` → `admin.layouts.app` → page view
- User: `Template::` namespace — `return view('Template::user.dashboard')`

### Stacks (NOT sections):
```blade
@push('style-lib')    {{-- External CSS libraries --}}
@push('style')        {{-- Page-specific styles --}}
@push('script-lib')   {{-- External JS libraries --}}
@push('script')       {{-- Page-specific scripts --}}
```

### Required helpers in Blade:
- Currency: `{{ showAmount($amount) }}`
- Images: `{{ getImage($path, $size) }}`
- Dates: `{{ showDateTime($date) }}`, `{{ diffForHumans($date) }}`
- Pagination: `{{ paginateLinks($data) }}`
- Menu: `{{ menuActive('route.name') }}`
- Status badges: `@php echo $model->statusBadge @endphp`

### Badge CSS classes:
- `badge--success` (approved/active), `badge--warning` (pending)
- `badge--danger` (rejected), `badge--dark` (closed/disabled), `badge--primary` (answered)

---

## 8. HELPER FUNCTIONS (USE THESE — DON'T REINVENT)

| Function | Purpose |
|----------|---------|
| `gs('key')` | Get cached general setting |
| `showAmount($amount)` | Format currency with site settings |
| `getAmount($amount)` | Round amount |
| `getTrx($length)` | Generate transaction reference code |
| `fileUploader($file, $path, $size, $old)` | Upload file/image |
| `getFilePath('key')` | Get path from FileInfo |
| `getFileSize('key')` | Get size from FileInfo |
| `getImage($path, $size)` | Image URL with fallback |
| `notify($user, 'TEMPLATE', [...])` | Send notification |
| `getPaginate()` | Get pagination count from settings |
| `paginateLinks($data)` | Render pagination |
| `showDateTime($date, $format)` | Format date with locale |
| `diffForHumans($date)` | Human-readable time diff |
| `verifyCaptcha()` | Verify captcha |
| `verifyG2fa($user, $code)` | Verify 2FA code |
| `getRealIP()` | Get real client IP |
| `slug($string)` | Generate URL slug |
| `keyToTitle($text)` | snake_case to Title Case |
| `titleToKey($text)` | Title Case to snake_case |
| `menuActive($routeName)` | Active menu CSS class |
| `responseSuccess($remark, $notify, $data)` | API success response |
| `responseError($remark, $notify, $data)` | API error response |
| `urlPath($routeName, $param)` | Get path portion of route |

---

## 9. STATUS CONSTANTS (ALWAYS USE — NEVER HARDCODE INTEGERS)

```php
Status::ENABLE = 1, Status::DISABLE = 0
Status::VERIFIED = 1, Status::UNVERIFIED = 0
Status::PAYMENT_INITIATE = 0, Status::PAYMENT_SUCCESS = 1
Status::PAYMENT_PENDING = 2, Status::PAYMENT_REJECT = 3
Status::TICKET_OPEN = 0, Status::TICKET_ANSWER = 1
Status::TICKET_REPLY = 2, Status::TICKET_CLOSE = 3
Status::PRIORITY_LOW = 1, Status::PRIORITY_MEDIUM = 2, Status::PRIORITY_HIGH = 3
Status::USER_ACTIVE = 1, Status::USER_BAN = 0
Status::KYC_UNVERIFIED = 0, Status::KYC_PENDING = 2, Status::KYC_VERIFIED = 1
```

---

## 10. NOTIFICATION RULES

- ALWAYS use `notify($user, 'TEMPLATE_KEY', $shortcodes)` — NEVER Laravel's Notification system
- NEVER use `$user->notify()`, `Notification::send()`, `Mail::send()`, or Mailable classes
- Money values in shortcodes: `showAmount($amount, currencyFormat: false)`
- Template keys: UPPER_SNAKE_CASE matching `notification_templates.act`

---

## 11. BALANCE MODIFICATION RULES

EVERY balance change MUST follow this exact sequence:
1. `$user->balance += $amount` (or `-=`)
2. `$user->save()`
3. Create `Transaction` record with `user_id`, `amount`, `post_balance`, `charge`, `trx`, `trx_type`, `details`, `remark`
4. `$transaction->save()`
5. `notify($user, 'TEMPLATE', [...])`

NEVER modify balance without creating a Transaction. NEVER save transaction before user (post_balance must be accurate).

---

## 12. FILE UPLOAD RULES

ALWAYS use the `fileUploader()` helper:
```php
if ($request->hasFile('image')) {
    try {
        $old = $model->image;
        $model->image = fileUploader($request->image, getFilePath('key'), getFileSize('key'), $old);
    } catch (\Exception $exp) {
        $notify[] = ['error', 'Couldn\'t upload your image'];
        return back()->withNotify($notify);
    }
}
```

Add new file paths to `FileInfo::fileInfo()` — never hardcode paths.

---

## 13. ROUTE RULES

- Use `Route::controller('Name')->prefix('path')->name('prefix.')->group()` pattern
- URL paths: kebab-case
- Route names: dot-separated
- Use `{id}` parameters — NOT implicit model binding
- POST for all mutations — no PUT/PATCH/DELETE
- Catch-all routes (`/{slug}`, `/`) MUST be last in `web.php`

---

## 14. MIDDLEWARE RULES

Key middleware stack:
- `admin` / `admin.guest` — Admin authentication
- `auth` / `guest` — User authentication
- `check.status` — Verifies user status + ev + sv + tv
- `registration.complete` — Ensures profile_complete == 1
- `kyc` — Blocks KYC-unverified users from withdrawals
- `maintenance` — Maintenance mode redirect

For API routes, handle both web and API in middleware (check `$request->is('api/*')`).

---

## 15. FORBIDDEN — HARD BOUNDARIES

### NEVER create:
- Service classes (`App\Services\`)
- Repository classes
- Form Request classes
- API Resource classes
- Event/Listener classes for notifications
- Observer classes
- Policy classes
- Mailable classes
- Job/Queue classes for notifications
- Abstract controller classes
- PHP Enum classes for statuses
- Interface-based abstractions
- Test files

### NEVER use:
- `redirect()->route()` → use `to_route()`
- `Model::create()` / `Model::update()` / `$model->fill()` → assign individually
- `$fillable` / `$guarded` on models
- `DB::table()` → use Eloquent
- PUT / PATCH / DELETE HTTP methods → use POST
- Constructor dependency injection
- Implicit model route binding
- `declare(strict_types=1)`
- Type declarations on controller method signatures

### NEVER install:
- spatie/laravel-permission, spatie/laravel-medialibrary, spatie/laravel-activitylog
- maatwebsite/excel
- Vue, React, Livewire, Inertia, Alpine.js, Tailwind packages
- GraphQL packages
- Admin panel packages (Filament, Nova, Voyager, Backpack)

### NEVER introduce:
- Subdirectories in Models
- `@section('scripts')` in Blade → use `@push('script')`
- Manual date formatting → use `showDateTime()` / `diffForHumans()`
- Manual currency formatting → use `showAmount()`
- Manual pagination numbers → use `getPaginate()`
- Laravel's built-in notification system
- Database migrations for production

---

## 16. WHEN IN DOUBT

Look at these files for the canonical patterns:
- `AdminController.php` — Dashboard, profile, CRUD basics
- `ManageUsersController.php` — Full user management with scopes
- `DepositController.php` — List/detail/approve/reject flow with summary
- `User/UserController.php` — User-facing dashboard, KYC, 2FA
- `helpers.php` — All global functions
- `Status.php` — All constants
- `GlobalStatus.php` — Status toggle trait pattern
- `SupportTicketManager.php` — Shared trait pattern
