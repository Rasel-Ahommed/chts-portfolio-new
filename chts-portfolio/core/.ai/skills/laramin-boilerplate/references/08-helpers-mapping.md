# 08 — Helpers Mapping

All global helpers are defined in `app/Http/Helpers/helpers.php` and autoloaded via `composer.json`. Use these helpers instead of writing custom utility code.

## System Helpers

| Function              | Signature                                    | Purpose                                              |
|-----------------------|----------------------------------------------|------------------------------------------------------|
| `systemDetails()`     | `(): array`                                  | Returns `['name'=>'viseradmin', 'version'=>'1.0', 'build_version'=>'6.0.10']` |
| `gs($key = null)`     | `($key = null): mixed`                       | Get cached GeneralSetting. `gs('site_name')`, `gs('cur_sym')`, `gs()` for full object |

## String / Code Helpers

| Function              | Signature                                    | Purpose                                              |
|-----------------------|----------------------------------------------|------------------------------------------------------|
| `slug($string)`       | `($string): string`                          | Wrapper for `Str::slug()`                            |
| `getTrx($length=12)`  | `($length = 12): string`                     | Generate random alphanumeric transaction code (A-Z, 1-9) |
| `getNumber($length=8)` | `($length = 8): string`                     | Generate random numeric string                       |
| `verificationCode($length)` | `($length): int`                       | Generate random numeric verification code            |
| `strLimit($title, $length=10)` | `($title, $length): string`          | Wrapper for `Str::limit()`                           |
| `keyToTitle($text)`   | `($text): string`                            | Converts `snake_case` to `Title Case`                |
| `titleToKey($text)`   | `($text): string`                            | Converts `Title Text` to `snake_case`                |

## Money / Amount Helpers

| Function              | Signature                                              | Purpose                                    |
|-----------------------|--------------------------------------------------------|--------------------------------------------|
| `getAmount($amount, $length=2)` | `($amount, $length): float`               | Round amount and strip trailing zeros      |
| `showAmount($amount, $decimal=2, $separate=true, $exceptZeros=false, $currencyFormat=true)` | `(): string` | Format amount with currency symbol/text per site settings |

`showAmount()` is the ONLY way to display currency values. It respects `gs('currency_format')`:
- `CUR_BOTH (1)` → `$100.00 USD`
- `CUR_TEXT (2)` → `100.00 USD`
- `CUR_SYM (3)` → `$100.00`

## Template & Content Helpers

| Function                | Signature                                   | Purpose                                        |
|-------------------------|---------------------------------------------|-------------------------------------------------|
| `activeTemplate($asset=false)` | `($asset): string`                  | Returns view path `templates.name.` or asset path `assets/templates/name/` |
| `activeTemplateName()`  | `(): string`                                | Returns current template directory name         |
| `getContent($dataKeys, $singleQuery, $limit, $orderById)` | `(): mixed` | Get CMS frontend content           |
| `getPageSections($arr=false)` | `($arr): object\|array`              | Load template's `sections.json`                |
| `frontendImage($section, $image, $size, $seo)` | `(): string`          | Get frontend section image URL                 |

## Image / File Helpers

| Function                | Signature                                   | Purpose                                        |
|-------------------------|---------------------------------------------|-------------------------------------------------|
| `getImage($image, $size=null)` | `($image, $size): string`            | Get image URL with fallback to placeholder     |
| `fileUploader($file, $location, $size, $old, $thumb, $filename)` | `(): string` | Upload file/image, returns filename |
| `fileManager()`         | `(): FileManager`                           | Get FileManager instance                       |
| `getFilePath($key)`     | `($key): string`                            | Get path from FileInfo for a key               |
| `getFileSize($key)`     | `($key): string`                            | Get size from FileInfo for a key               |
| `getFileExt($key)`      | `($key): array`                             | Get allowed extensions for a key               |
| `isImage($string)`      | `($string): bool`                           | Check if filename has image extension          |

## Auth / Security Helpers

| Function                | Signature                                   | Purpose                                        |
|-------------------------|---------------------------------------------|-------------------------------------------------|
| `verifyCaptcha()`       | `(): bool`                                  | Verify both Google + Custom captcha            |
| `loadReCaptcha()`       | `(): string\|null`                          | Load reCAPTCHA script                          |
| `loadCustomCaptcha($w, $h, $bg)` | `(): string\|int`                  | Render custom captcha HTML                     |
| `verifyG2fa($user, $code, $secret)` | `(): bool`                       | Verify Google 2FA code                         |
| `getRealIP()`           | `(): string`                                | Get real client IP (checks proxies, CF)        |
| `getIpInfo()`           | `(): array`                                 | Get IP geolocation data                        |
| `osBrowser()`           | `(): array`                                 | Detect OS and browser from user agent          |

## Notification Helper

| Function                | Signature                                                              | Purpose            |
|-------------------------|------------------------------------------------------------------------|--------------------|
| `notify($user, $templateName, $shortCodes, $sendVia, $createLog, $pushImage)` | `(): void` | Send notification (email/SMS/push) |

## Pagination & Display Helpers

| Function                | Signature                                   | Purpose                                        |
|-------------------------|---------------------------------------------|-------------------------------------------------|
| `getPaginate($paginate=null)` | `($paginate): int`                    | Get pagination count from settings             |
| `paginateLinks($data, $view)` | `($data, $view): string`             | Render pagination links with query string      |
| `showDateTime($date, $format)` | `($date, $format): string`           | Format datetime with locale                    |
| `diffForHumans($date)`  | `($date): string`                           | Human-readable time diff ("2 hours ago")       |
| `menuActive($routeName, $type, $param)` | `(): string`                  | Return CSS class for active menu item          |
| `showMobileNumber($number)` | `($number): string`                    | Mask mobile number (12***89)                   |
| `showEmailAddress($email)` | `($email): string`                      | Mask email (u***@site.com)                     |

## URL Helpers

| Function                | Signature                                   | Purpose                                        |
|-------------------------|---------------------------------------------|-------------------------------------------------|
| `urlPath($routeName, $routeParam)` | `(): string`                      | Get path portion of a route URL                |
| `appendQuery($key, $value)` | `($key, $value): string`               | Add query parameter to current URL             |
| `siteLogo($type=null)`  | `($type): string`                           | Get logo URL (`logo.png` or `logo_$type.png`)  |
| `siteFavicon()`         | `(): string`                                | Get favicon URL                                |

## API Response Helpers

| Function                       | Signature                              | Returns                                  |
|--------------------------------|----------------------------------------|------------------------------------------|
| `responseSuccess($remark, $notify, $data)` | `(): JsonResponse`          | `{remark, status:'success', message, data}` |
| `responseError($remark, $notify, $data)`   | `(): JsonResponse`          | `{remark, status:'error', message, data}`   |
| `buildResponse($remark, $status, $notify, $data)` | `(): JsonResponse`  | Internal builder for both above          |

## Extension / Misc Helpers

| Function                | Purpose                                                              |
|-------------------------|----------------------------------------------------------------------|
| `loadExtension($key)`   | Get rendered script for an extension by its `act` key               |
| `cryptoQR($wallet)`     | Generate QR code URL for a crypto wallet address                    |
| `removeElement($array, $value)` | Remove value(s) from an array                                |
| `isHtml($string)`       | Check if string contains HTML tags                                  |
| `convertToReadableSize($size)` | Convert `5M` → `5MB`, `2G` → `2GB`                           |
