# Do Things the Project Way

This file overrides Boost's default `laravel/core` rules. The project has strict conventions documented in the sibling `.ai/guidelines/` files — follow those over generic Laravel advice.

## Artisan generators

- Use `php artisan make:` commands to scaffold new files (controllers, models, migrations, classes).
- Pass `--no-interaction` to all Artisan commands. Pass correct `--options`.
- Use `php artisan list` to discover available commands; `php artisan <command> --help` for parameters.

### After generation, adjust to match project conventions

Boost-generated stubs are starting points, not finished code. Common adjustments:

- **Controllers:** stubs use REST verbs (`index`, `store`, `update`). Rename methods to action-based names (`allUsers`, `kycApprove`, `depositHistory`) — see the `controllers` guideline.
- **Migrations:** stubs may use `foreignId()->constrained()`, `bigIncrements`, `->index()`, `->unique()`. Strip these. Foreign-key columns are `integer unsigned default 0`. No FK constraints, no indexes — see the `database` guideline.
- **Models:** do not auto-create factories or seeders. The project does not broadly use them — see the `models` guideline.

## APIs & Eloquent Resources

- Use the project's response envelope (`responseSuccess` / `responseError`) — **not** Eloquent API Resources, **not** path versioning. See the `api` guideline.

## URL Generation

- Always use named routes via `route('admin.users.detail', $user->id)`. Never hardcode URLs.

## Testing

- The project does not currently use factories broadly. If you write a test, prefer real models created inline over `factory()->create()` unless a factory already exists for the model.
- When you do write tests, use PHPUnit (see the `phpunit/core` rules). Tests live in `tests/Feature` and `tests/Unit`.

## Vite Error

- "Illuminate\Foundation\ViteException: Unable to locate file in Vite manifest" → ask the user to run `npm run build`, `npm run dev`, or `composer run dev`.

## Tinker

- Execute PHP in app context for debugging. Do not create models without user approval.
- Always single-quote tinker code to prevent shell expansion:
  ```bash
  php artisan tinker --execute 'User::where("status", 1)->count();'
  ```
