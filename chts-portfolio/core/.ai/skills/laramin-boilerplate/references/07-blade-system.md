# 07 — Blade Template System

## Layout Hierarchy

### Admin Views
```
admin/layouts/master.blade.php     ← Base HTML shell (DOCTYPE, head, scripts)
  └── admin/layouts/app.blade.php  ← App shell (sidebar + topnav + @yield('content'))
       └── admin/{module}/page.blade.php ← Actual page content
```

### User/Frontend Views
```
templates/{template_name}/layouts/master.blade.php ← Base HTML
  └── templates/{template_name}/layouts/app.blade.php ← App shell
       └── templates/{template_name}/user/page.blade.php ← Page content
```

## Template Resolution

The boilerplate uses a dynamic template system. Frontend views are referenced with `Template::` namespace:
```php
return view('Template::user.dashboard', compact('pageTitle'));
```

The `Template` namespace is registered by `ActiveTemplateMiddleware`:
```php
View::addNamespace('Template', resource_path('views/templates/' . activeTemplateName()));
```

Admin views use direct paths:
```php
return view('admin.dashboard', compact('pageTitle', 'widget'));
return view('admin.users.list', compact('pageTitle', 'users'));
```

## Master Layout Structure (`admin/layouts/master.blade.php`)

```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ gs()->siteName($pageTitle ?? '') }}</title>
    <link rel="shortcut icon" type="image/png" href="{{ siteFavicon() }}">
    {{-- Google Fonts, Bootstrap, FontAwesome, LineAwesome --}}
    @stack('style-lib')
    {{-- Select2, app.css --}}
    @stack('style')
</head>
<body>
    @yield('content')

    {{-- jQuery, Bootstrap Bundle, plugins --}}
    @include('partials.notify')
    @stack('script-lib')
    {{-- NicEdit, Select2, app.js --}}
    @stack('script')
</body>
</html>
```

## Page Title Pattern

Every controller method sets `$pageTitle`, which is displayed via:
```blade
<title>{{ gs()->siteName($pageTitle ?? '') }}</title>
```
Resulting in: `SiteName - Page Title`

## Stacks Used

| Stack Name      | Purpose                                             |
|-----------------|-----------------------------------------------------|
| `@stack('style-lib')` | External CSS libraries (datepicker, datatable, etc.) |
| `@stack('style')`     | Page-specific inline `<style>` blocks              |
| `@stack('script-lib')`| External JS libraries                              |
| `@stack('script')`    | Page-specific inline `<script>` blocks             |

Always use `@push('stack-name')` in child views. Never use `@section` for scripts/styles.

## Notification Display

Flash notifications use `partials/notify.blade.php` which reads the `$notify` session data:
```php
$notify[] = ['success', 'Operation completed'];
$notify[] = ['error', 'Something went wrong'];
return back()->withNotify($notify);
```

## Blade Components Used

| Component Tag                      | Class                          | Purpose                        |
|-----------------------------------|--------------------------------|--------------------------------|
| `<x-confirmation-modal />`        | `ConfirmationModal`            | Delete/action confirmation modal |
| `<x-captcha />`                   | `Captcha`                      | CAPTCHA widget                 |
| `<x-viser-form :identifier="" :identifierValue="" />` | `ViserForm` | Dynamic form renderer    |
| `<x-form-generator />`            | `FormGenerator`                | Form builder admin UI          |

## Blade Directives & Patterns

```blade
{{-- Currency display --}}
{{ showAmount($deposit->amount) }}

{{-- Status badges (accessor returns HTML) --}}
@php echo $deposit->statusBadge @endphp

{{-- Image display with fallback --}}
<img src="{{ getImage(getFilePath('userProfile') . '/' . $user->image, getFileSize('userProfile')) }}">

{{-- Date formatting --}}
{{ showDateTime($item->created_at) }}
{{ diffForHumans($item->created_at) }}

{{-- Pagination --}}
{{ paginateLinks($items) }}

{{-- Translation --}}
{{ __($pageTitle) }}
@lang('Submit')

{{-- Menu active state --}}
<li class="{{ menuActive('admin.users.*') }}">
<li class="{{ menuActive('admin.deposit.pending') }}">

{{-- NicEdit WYSIWYG --}}
<textarea class="nicEdit" name="message"></textarea>

{{-- Empty state --}}
@forelse($items as $item)
    ...
@empty
    <td colspan="100%" class="text-center">{{ __($emptyMessage) }}</td>
@endforelse
```

## Badge CSS Classes

```
badge--success   → green (approved, active, enabled)
badge--warning   → yellow (pending, customer reply)
badge--danger    → red (rejected, high priority)
badge--dark      → gray (closed, initiated, disabled)
badge--primary   → blue (answered, informational)
```

## Important View Helpers

| Helper                           | Output                                     |
|----------------------------------|--------------------------------------------|
| `gs()->siteName($pageTitle)`     | "SiteName - PageTitle"                     |
| `siteLogo()`                     | Logo image URL                             |
| `siteFavicon()`                  | Favicon URL                                |
| `activeTemplate(true)`           | Asset path: `assets/templates/name/`       |
| `activeTemplate()`              | View path: `templates.name.`               |
| `getImage($path, $size)`        | Image URL with fallback to placeholder     |
| `getFilePath('key')`            | File storage path for a FileInfo key       |
| `getFileSize('key')`            | Expected image size for a FileInfo key     |
| `loadExtension('key')`          | Rendered extension script                  |
| `getContent('key', true)`       | Single CMS content item                    |
| `getContent('key.element')`     | Collection of CMS content items            |
