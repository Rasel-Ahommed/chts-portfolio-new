# Views & Blade

## Layout

### Admin

- Admin views extend `admin.layouts.app` and define `@section('panel')`.

### Frontend theme (three-layer)

Theme layouts are organized in three layers under `resources/views/templates/<theme>/layouts/`:

```
app.blade.php           ← root: <!doctype>, <head>, body skeleton, global asset
                          stack (bootstrap, fontawesome, jquery), @yield('layout-content')
   ▲
   │ @extends('Template::layouts.app')
   │
frontend.blade.php      ← public chrome: header nav, footer, @guest/@auth blocks
                          wraps @yield('content') under @section('layout-content')
master.blade.php        ← user-dashboard chrome: sidebar, topbar, balance widget
                          wraps @yield('content') under @section('layout-content')
```

- A theme **must** define all three. Global head and shared assets live **only** in `app.blade.php` — do not duplicate them in `frontend.blade.php` or `master.blade.php`.
- Public pages do `@extends('Template::layouts.frontend')` + `@section('content')`.
- User-area pages do `@extends('Template::layouts.master')` + `@section('content')`.
- The `Template::` namespace resolves to the current theme via `activeTemplate()`.

### Translation

- All user-visible strings go through `@lang('...')` for static text and `__('...')` for dynamic/variable text. Do not hardcode visible English in Blade.

## Allowed helpers in Blade

| Helper                                       | Use                                                       |
|----------------------------------------------|-----------------------------------------------------------|
| `showAmount($amount)`                        | Always when rendering money. Don't manually `number_format`. The function also renders the currency symbol, so don't add an extra symbol after calling this function. |
| `showDateTime($date)`, `diffForHumans($date)`| Always for timestamps.                                    |
| `gs('key')`                                  | Read general settings.                                    |
| `route('name', ...)`                         | All internal links.                                       |
| `menuActive('admin.users.*')`                | Active-nav CSS class.                                     |
| `activeTemplate(true)`                       | Asset path inside the active theme.                       |
| `frontendImage($sectionName, $image, $size)` | **Frontend / CMS section images** (`assets/images/frontend/<section>/<image>`). **Always pass `$size`** (e.g., `'500x500'`) so the placeholder fallback renders at the correct dimensions. Pass `$seo = true` for SEO images under the `seo/` subfolder. |
| `getImage($image, $size)`                    | All other images (user avatars, gateway icons, KYC uploads, etc.). For frontend CMS images use `frontendImage()` instead.                                    |
| `siteLogo()`, `siteFavicon()`                | Site brand assets.                                        |

## Form conventions

- **Submit button:** every form's primary submit is `<button type="submit" name="submit" class="btn ... base-color">@lang('Submit')</button>`. Name attribute is literally `submit`. Color is the project's base color (not hardcoded hex).
- **Required labels:** every `<label>` for a required field carries the `required` class — e.g., `<label class="form-label required">@lang('Email')</label>`. The class controls the visual asterisk.
- **File inputs:** `input[type=file]` is styled to match other inputs — same height, same border, no shadow on focus, no native browser UI bleeding through. Always declare `accept` with the explicit extensions (`accept=".jpg,.png,.pdf"`), never leave it unrestricted.
- **Select2:** every `<select>` upgraded to `select2` must use the project's themed `select2` style (matching template colors, borders, focus state) — not the default Select2 stylesheet.
- **Inline CSS forbidden:** no `<style>` blocks inside Blade files and no `style="..."` attributes. All styles live in the theme's `custom.css` (or a section-specific CSS file pushed via `@push('style')`).

## Tables

- Wrap every `<table>` in `.table-responsive` (or the theme's equivalent) so it scrolls horizontally on small screens. Loose `<table>` tags break layout on mobile.

## Breadcrumb

- Every page **except** the homepage must include a breadcrumb at the top: policy, cookie, maintenance, blog details, all auth flows (forgot password, reset, email/mobile verification, 2FA), all user-area pages.

## Components

- Use `<x-component-name>` for reusable UI. Pass data as props.
- Do not edit a shared component to fix one page. See the code-style guideline on reusable components.

## Example

```blade
@extends('admin.layouts.app')
@section('panel')
    <table class="table">
        <thead>
            <tr>
                <th>@lang('User')</th>
                <th>@lang('Action')</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $user->fullname }}</td>
                    <td>
                        <a href="{{ route('admin.users.detail', $user->id) }}" class="btn btn-sm btn-outline--primary">
                            @lang('Details')
                        </a>
                    </td>
                </tr>
            @empty
            @endforelse
        </tbody>
    </table>

    {{ paginateLinks($users) }}
@endsection
```
