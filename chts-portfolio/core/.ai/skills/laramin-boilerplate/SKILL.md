---
name: laramin-boilerplate
description: >
  Mandatory coding standards, architecture rules, and style guide for the Laramin (ViserAdmin) Laravel dashboard boilerplate.
  Use this skill EVERY TIME you write, edit, generate, review, or refactor ANY PHP, Blade, JavaScript, SQL, or route code
  for projects built on the Laramin/ViserAdmin framework. This includes creating new controllers, models, migrations,
  blade views, helpers, middleware, API endpoints, traits, Lib classes, View Components, notification templates, gateway
  integrations, and CRUD modules. Also use when answering questions about the codebase architecture, debugging Laramin code,
  or planning new features. If the user mentions "laramin", "viseradmin", "viser", "admin panel", "dashboard boilerplate",
  or any of the core modules (deposit, withdrawal, KYC, support ticket, notification, gateway, frontend builder, cron system),
  trigger this skill. NEVER deviate from the patterns documented here. Any output that breaks these rules is incorrect.
---

# Laramin / ViserAdmin — Boilerplate Coding Skill

This skill enforces the **exact** coding style, architecture, naming conventions, data flow, and patterns used
in the Laramin (ViserAdmin) Laravel dashboard boilerplate. Every file you produce MUST be indistinguishable
from existing boilerplate files. No alternative styles are permitted.

## Tech Stack (Locked)

- PHP ^8.3, Laravel ^13.0
- MySQL (InnoDB, utf8mb4_unicode_ci)
- Laravel Sanctum ^4.0 (API auth)
- Laravel Socialite ^5.6
- Intervention Image ^4.0 (GD driver)
- Bootstrap 5, jQuery 3.7.1, NicEdit (admin WYSIWYG)
- Select2, Bootstrap Toggle
- Font Awesome + Line Awesome icons
- No Vue, No React, No Livewire, No Inertia

## Quick Architecture Summary

The project lives under `core/` with standard Laravel structure. The codebase is NOT a single-page app.
It is a classic **server-rendered multi-page** Laravel app using Blade templates, jQuery for interactivity,
and a separate REST API (Sanctum) for mobile apps.

**Three actor zones exist:**
1. `Admin` — guard `admin`, controllers in `App\Http\Controllers\Admin\`, views in `resources/views/admin/`
2. `User` — default guard, controllers in `App\Http\Controllers\User\`, views in `resources/views/templates/{template_name}/user/`
3. `API` — Sanctum-authenticated, controllers in `App\Http\Controllers\Api\`

Read the relevant reference file BEFORE writing any code:

| When you are working on...                        | Read this reference file                                                              |
|---------------------------------------------------|---------------------------------------------------------------------------------------|
| Project structure, file placement                 | `.ai/skills/laramin-boilerplate/references/01-project-structure.md`                  |
| Variable, method, class, DB naming                | `.ai/skills/laramin-boilerplate/references/02-naming-conventions.md`                 |
| Controller code (admin, user, API)                | `.ai/skills/laramin-boilerplate/references/03-controller-patterns.md`                |
| Eloquent models, scopes, relationships, casts     | `.ai/skills/laramin-boilerplate/references/04-model-structure.md`                    |
| Database schema, migrations, SQL conventions      | `.ai/skills/laramin-boilerplate/references/05-database-conventions.md`               |
| Query builder, Eloquent patterns, Searchable      | `.ai/skills/laramin-boilerplate/references/06-query-patterns.md`                     |
| Blade layouts, components, template system        | `.ai/skills/laramin-boilerplate/references/07-blade-system.md`                       |
| Helpers, global functions                         | `.ai/skills/laramin-boilerplate/references/08-helpers-mapping.md`                    |
| Lib classes (FileManager, FormProcessor, etc.)    | `.ai/skills/laramin-boilerplate/references/09-lib-mapping.md`                        |
| Traits (GlobalStatus, SupportTicketManager, etc.) | `.ai/skills/laramin-boilerplate/references/10-traits-mapping.md`                     |
| Middleware stack                                  | `.ai/skills/laramin-boilerplate/references/11-middleware-mapping.md`                 |
| Routes (web, admin, user, API)                    | `.ai/skills/laramin-boilerplate/references/12-routes-conventions.md`                 |
| Constants (Status, FileInfo)                      | `.ai/skills/laramin-boilerplate/references/13-constants-mapping.md`                  |
| Notification system (email, SMS, push)            | `.ai/skills/laramin-boilerplate/references/14-notification-system.md`                |
| Data flow: request → response lifecycle           | `.ai/skills/laramin-boilerplate/references/15-data-flow.md`                          |
| FORBIDDEN patterns — what NOT to do               | `.ai/skills/laramin-boilerplate/references/16-forbidden-patterns.md`                 |

## Absolute Rules (Never Break These)

1. NEVER use Form Requests. Validation lives inside the controller method via `$request->validate([...])`.
2. NEVER use Laravel Resources / API Resources. Build response arrays manually or use `responseSuccess()` / `responseError()`.
3. NEVER use Repository pattern classes. Models and queries live directly in controllers or traits.
4. NEVER use Events/Listeners for notifications. Use the global `notify()` helper.
5. NEVER use `$fillable` or `$guarded` on models (except `AdminPasswordReset` which uses `$guarded`). Data is assigned field-by-field.
6. NEVER return `response()->json()` from web controllers. Use `$notify[]` arrays with `back()->withNotify($notify)` or `to_route()->withNotify($notify)`.
7. NEVER use `redirect()->route()`. Use `to_route()`.
8. NEVER use constructor dependency injection in controllers. Access models and services directly in methods.
9. NEVER create Service classes. Business logic lives in controller methods, helper functions, Lib classes, or Traits.
10. ALWAYS use the `Status` constants class — never hardcode status integers (0, 1, 2, 3).
11. ALWAYS use `getPaginate()` for pagination — never hardcode page sizes.
12. ALWAYS use `showAmount()` for displaying currency — never format manually.
13. ALWAYS use `fileUploader()` for file uploads — never handle uploads manually.
14. ALWAYS use the `gs()` helper for general settings — never query `GeneralSetting` directly (except in the helper itself).
15. ALWAYS use `getTrx()` for transaction reference codes.
