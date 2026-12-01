# 12 — Routes Conventions

## Route File Organization

| File              | Prefix          | Name Prefix     | Namespace                        | Middleware                |
|-------------------|-----------------|-----------------|----------------------------------|---------------------------|
| `routes/web.php`  | `/`             | (none)          | `App\Http\Controllers`           | web, maintenance          |
| `routes/admin.php`| `/admin`        | `admin.`        | `App\Http\Controllers\Admin`     | admin guard               |
| `routes/user.php` | `/`             | `user.`         | `App\Http\Controllers\User`      | auth guard                |
| `routes/api.php`  | `/api`          | `api.`          | `App\Http\Controllers\Api`       | api, sanctum              |
| `routes/ipn.php`  | `/ipn`          | `ipn.`          | gateway-specific                 | none (webhooks)           |

## Route Definition Patterns

### Controller Group Pattern (primary pattern used)
```php
Route::controller('ControllerName')->group(function () {
    Route::get('path', 'methodName')->name('route.name');
    Route::post('path', 'methodName')->name('route.name');
});
```

### Prefixed + Named Group Pattern
```php
Route::controller('ModuleController')->prefix('module')->name('module.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('create', 'create')->name('create');
    Route::post('create', 'store')->name('store');
    Route::get('edit/{id}', 'edit')->name('edit');
    Route::post('edit/{id}', 'update')->name('update');
    Route::post('status/{id}', 'status')->name('status');
});
```

### Nested Group Pattern
```php
Route::name('gateway.')->prefix('gateway')->group(function () {
    Route::controller('AutomaticGatewayController')->prefix('automatic')->name('automatic.')->group(function () {
        Route::get('/', 'index')->name('index');
    });
    Route::controller('ManualGatewayController')->prefix('manual')->name('manual.')->group(function () {
        Route::get('/', 'index')->name('index');
    });
});
```

## URL Path Conventions

- **kebab-case** for multi-word paths: `email-unverified`, `kyc-pending`, `send-notification`, `add-sub-balance`
- **Singular nouns** for detail/action routes: `detail/{id}`, `edit/{id}`, `status/{id}`
- **Optional user_id** for filtered views: `all/{user_id?}`, `pending/{user_id?}`
- **`{id}`** for primary key parameters (not `{user}` model binding — the boilerplate does NOT use implicit model binding)

## Route Name Conventions

Dot-separated, fully qualified:
```
admin.dashboard
admin.users.all
admin.users.detail
admin.users.notification.single
admin.deposit.pending
admin.deposit.approve
admin.gateway.automatic.index
admin.withdraw.method.create
admin.setting.general
admin.setting.notification.global.email
user.home
user.deposit.history
user.withdraw.money
user.profile.setting
```

## HTTP Method Conventions

| Action                  | Method | Example                                           |
|-------------------------|--------|---------------------------------------------------|
| List / View             | GET    | `Route::get('/', 'index')`                        |
| Show form               | GET    | `Route::get('create', 'create')`                  |
| Store / Submit           | POST   | `Route::post('create', 'store')`                  |
| Update                  | POST   | `Route::post('edit/{id}', 'update')`              |
| Delete / Remove          | POST   | `Route::post('remove/{id}', 'remove')`            |
| Status toggle           | POST   | `Route::post('status/{id}', 'status')`            |
| Approve                 | POST   | `Route::post('approve/{id}', 'approve')`          |
| Reject                  | POST   | `Route::post('reject', 'reject')` (id in body)    |

**Important:** The boilerplate uses POST for updates and deletes — NOT PUT/PATCH/DELETE. No `@method('PUT')` in forms.

## Route Exclusions

```php
Route::get('placeholder-image/{size}', 'placeholderImage')
    ->withoutMiddleware('maintenance')
    ->name('placeholder.image');
```

The `withoutMiddleware()` is used to exclude specific routes from maintenance mode.

## Wildcard/Catch-All Routes

The `SiteController` catch-all routes MUST be defined LAST in `web.php`:
```php
Route::get('/{slug}', 'pages')->name('pages');
Route::get('/', 'index')->name('home');
```

## Adding New Module Routes

When adding a new module, follow this pattern in `routes/admin.php`:
```php
Route::controller('NewModuleController')->prefix('new-module')->name('new.module.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('pending', 'pending')->name('pending');
    Route::get('create', 'create')->name('create');
    Route::post('store', 'store')->name('store');
    Route::get('edit/{id}', 'edit')->name('edit');
    Route::post('update/{id}', 'update')->name('update');
    Route::post('status/{id}', 'status')->name('status');
    Route::post('delete/{id}', 'delete')->name('delete');
});
```
