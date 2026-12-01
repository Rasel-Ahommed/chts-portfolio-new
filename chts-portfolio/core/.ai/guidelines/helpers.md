# Global Helpers

Defined in `app/Http/Helpers/helpers.php` and autoloaded. Use them — do not reinvent. Before adding a new helper, grep this file for an existing one.

| Function                                             | Purpose                                                |
|------------------------------------------------------|--------------------------------------------------------|
| `gs($key = null)`                                    | Cached general-settings accessor.                      |
| `getPaginate($n = null)`                             | Per-page count (defaults to `gs('paginate_number')`).  |
| `showAmount($amount, $decimal = 2)`                  | Format money with currency symbol/text.                |
| `getAmount($amount, $length = 2)`                    | Round to N decimals.                                   |
| `getTrx($length = 12)`                               | Generate a transaction id string.                      |
| `notify($user, $template, $codes)`                   | Send templated user notification (email/SMS/push).     |
| `activeTemplate($asset = false)`                     | Current theme path/namespace.                          |
| `menuActive($routeName, $type = null)`               | Returns `'active'` class if the current route matches. |
| `verifyG2fa($user, $code, $secret)`                  | 2FA TOTP check.                                        |
| `showDateTime($d, $format)`                          | Formatted timestamp.                                   |
| `diffForHumans($d)`                                  | "2 days ago" style.                                    |
| `fileUploader($file, $path, $size)`                  | Standard image/file upload.                            |
| `getFilePath($key)` / `getFileSize($key)`            | File-config lookup.                                    |
| `frontendImage($sectionName, $image, $size, $seo = false)` | Resolve a frontend/CMS section image at `assets/images/frontend/<section>/<image>`. **`$size` must always be passed** (e.g., `'500x500'`) so the placeholder fallback matches the slot's dimensions. `$seo = true` swaps to the `seo/` subfolder. |
| `getImage($image, $size = null)`                     | Resolve a non-frontend image by absolute project path. **Do not use for CMS section images** — that's `frontendImage()`'s job. |
| `getContent($dataKeys, $singleQuery = false, $limit = null, $orderById = false)` | The **only** way to fetch frontend section content from `frontends`. Filters by `tempname = activeTemplateName()` automatically. Singleton: `getContent('about.content', true)`. Collection (latest first): `getContent('faq.element')`. Limit + asc order: `getContent('blog.element', false, 6, true)`. Never write raw `Frontend::where('data_keys', ...)->...` — it skips the `tempname` filter and leaks rows from other themes. |
| `responseSuccess($remark, $notify, $data = null)`    | API success envelope.                                  |
| `responseError($remark, $errors)`                    | API error envelope.                                    |
| `buildResponse($remark, $status, $notify, $data)`    | Lower-level envelope builder.                          |

## Rules

- `showAmount()` is the only acceptable way to display money in Blade.
- `gs()` is the only acceptable way to read general settings — do not query the `GeneralSetting` model directly in controllers.
- `getPaginate()` is the only acceptable per-page count for listings.
- `notify()` (the user-notification dispatcher) is distinct from the flash-message `$notify[]` array. Do not conflate them.
- `frontendImage()` — not `getImage()` — for any image stored under the frontend CMS path (`assets/images/frontend/<section>/`). Always pass the size argument so the placeholder fallback renders at the right dimensions.
- `getContent()` — not `Frontend::where(...)` — for every read of frontend section content. The helper auto-filters by the active template; the direct query does not, which causes cross-theme data leaks. Singleton content uses `$singleQuery = true`; element collections use the default `false`.
