# 16 — FORBIDDEN Patterns

This file defines what you MUST NOT do. Any output that includes these patterns is **incorrect** and must be revised. These are hard boundaries — there are no exceptions.

## FORBIDDEN: Architecture Patterns

| NEVER DO THIS                                | DO THIS INSTEAD                                           |
|----------------------------------------------|-----------------------------------------------------------|
| Create Service classes (`App\Services\`)     | Put logic in controller methods, Lib classes, or Traits   |
| Create Repository classes                    | Use Eloquent directly in controllers                      |
| Create Form Request classes                  | Use `$request->validate([...])` inline in controller      |
| Create API Resource classes                  | Build response arrays manually with `responseSuccess()`   |
| Create Event/Listener classes for notifications | Use the `notify()` global helper                       |
| Create Observer classes                      | Put model hooks in `boot()` method or controller logic    |
| Create Policy classes                        | Check permissions inline in controllers or middleware     |
| Create Job/Queue classes for notifications   | Use the `notify()` helper (it handles queuing internally) |
| Use constructor dependency injection         | Access dependencies directly in methods                   |
| Use implicit model route binding (`{user}`)  | Use `{id}` and `findOrFail($id)` manually                |

## FORBIDDEN: Database Patterns

| NEVER DO THIS                                | DO THIS INSTEAD                                           |
|----------------------------------------------|-----------------------------------------------------------|
| Use Laravel migrations for production        | Write SQL files in `update_database/`                     |
| Use `DB::table()` query builder              | Use Eloquent models                                       |
| Use `$fillable` or `$guarded` on models      | Assign fields individually in controllers                 |
| Cast JSON columns as `'array'`               | Cast as `'object'` (exception: CronJob uses 'array')     |
| Add formal FK constraints in SQL             | Manage referential integrity in application code          |
| Hardcode status integers (0, 1, 2, 3)        | Use `Status::CONSTANT_NAME`                               |
| Hardcode pagination numbers                  | Use `getPaginate()`                                       |
| Use `->get()` without pagination on lists    | Use `->paginate(getPaginate())`                           |

## FORBIDDEN: Controller Patterns

| NEVER DO THIS                                | DO THIS INSTEAD                                           |
|----------------------------------------------|-----------------------------------------------------------|
| `redirect()->route('name')`                  | `to_route('name')`                                       |
| `return redirect()->back()`                  | `return back()`                                           |
| `$request->all()` for mass assignment        | Assign each field individually                            |
| `Model::create([...])` mass creation         | `$model = new Model(); $model->field = ...; $model->save()` |
| `Model::update([...])` mass update           | `$model->field = ...; $model->save()`                     |
| `$model->fill($request->all())`              | Assign each field individually                            |
| Return JSON from web controllers             | Use `$notify[]` + `withNotify()` + view/redirect          |
| Use `abort(404)` for missing records         | Use `findOrFail()` (which auto-aborts)                    |
| Use PUT/PATCH/DELETE HTTP methods             | Use POST for all mutations                                |
| Format currency manually                     | Use `showAmount()` helper                                 |
| Handle file uploads manually                 | Use `fileUploader()` helper                               |
| Generate transaction codes manually          | Use `getTrx()` helper                                     |
| Query GeneralSetting directly                | Use `gs()` helper                                         |

## FORBIDDEN: Blade Patterns

| NEVER DO THIS                                | DO THIS INSTEAD                                           |
|----------------------------------------------|-----------------------------------------------------------|
| Use `@section('scripts')`                    | Use `@push('script')` / `@push('script-lib')`            |
| Use `@section('styles')`                     | Use `@push('style')` / `@push('style-lib')`              |
| Use Vue.js components                        | Use jQuery + Blade                                        |
| Use React components                         | Use jQuery + Blade                                        |
| Use Livewire                                 | Use jQuery + Blade                                        |
| Use Inertia.js                               | Use jQuery + Blade                                        |
| Use Alpine.js                                | Use jQuery + Blade                                        |
| Format dates manually                        | Use `showDateTime()` or `diffForHumans()`                 |
| Show images without fallback                 | Use `getImage()` helper                                   |
| Hardcode pagination links                    | Use `paginateLinks($data)`                                |

## FORBIDDEN: Notification Patterns

| NEVER DO THIS                                | DO THIS INSTEAD                                           |
|----------------------------------------------|-----------------------------------------------------------|
| Use Laravel's Notification system            | Use the custom `notify()` helper                          |
| Use `$user->notify(new SomeNotification)`    | Use `notify($user, 'TEMPLATE_KEY', [...])`                |
| Use Mail::send() directly                    | Use `notify()` which handles email routing                |
| Create Mailable classes                      | Use the notification template system                      |

## FORBIDDEN: Naming Patterns

| NEVER DO THIS                                | DO THIS INSTEAD                                           |
|----------------------------------------------|-----------------------------------------------------------|
| `UserService`, `PaymentService`              | Put logic directly in controller or Lib class             |
| `UserRepository`, `DepositRepository`        | Use Eloquent directly                                     |
| `StoreUserRequest`, `UpdateUserRequest`      | Validate inline with `$request->validate()`               |
| `UserResource`, `DepositResource`            | Build arrays manually                                     |
| `UserCreated`, `DepositApproved` (Events)    | Call `notify()` directly after the action                 |
| `HandleUserCreated` (Listeners)              | Inline the logic                                          |
| camelCase table names                        | snake_case plural: `users`, `support_tickets`             |
| PascalCase columns                           | snake_case: `user_id`, `created_at`                       |

## FORBIDDEN: Third-Party Package Additions

Do not introduce these packages:
- `spatie/laravel-permission` — permissions are handled by guard-based middleware
- `spatie/laravel-medialibrary` — use FileManager
- `spatie/laravel-activitylog` — use Transaction/NotificationLog
- `barryvdh/laravel-ide-helper` — development only, not in production
- `maatwebsite/excel` — not part of the stack
- Any Vue/React/Livewire/Inertia packages
- Any GraphQL packages
- Any separate admin panel packages (Filament, Nova, Voyager, Backpack)

## FORBIDDEN: Code Style

| NEVER DO THIS                                | DO THIS INSTEAD                                           |
|----------------------------------------------|-----------------------------------------------------------|
| Type declarations on controller methods      | No type hints on controller method signatures             |
| PHP 8 constructor promotion                  | Standard property declarations                            |
| PHP 8 Enum classes for statuses              | Use the `Status` constants class                          |
| Interface-based abstractions                 | Concrete classes only                                     |
| Abstract controller classes                  | Standard Controller extending base Controller             |
| Trait-based controller composition (beyond existing) | Use the existing 4 traits only                   |
| PHPDoc on every method                       | PHPDoc only where truly clarifying (follow existing style)|
| Strict typing (`declare(strict_types=1)`)    | Not used in the boilerplate                               |

## FORBIDDEN: Testing Patterns

The boilerplate does not have a test suite. Do not:
- Create `tests/Feature/` or `tests/Unit/` test files
- Add testing packages beyond what's in composer.json dev dependencies
- Suggest test-driven development for this codebase

## Summary: The Golden Rules

1. If the boilerplate has a helper for it → use the helper.
2. If the boilerplate has a Lib class for it → use the Lib class.
3. If the boilerplate has a Trait for it → use the Trait.
4. If the boilerplate has a Constants class for it → use the constant.
5. If none of the above exist → write it inline in the controller, following the exact style of existing controllers.
6. NEVER add architectural layers (services, repositories, events, resources, form requests) that don't exist.
7. When in doubt, look at `ManageUsersController`, `DepositController`, or `AdminController` for the canonical patterns.
