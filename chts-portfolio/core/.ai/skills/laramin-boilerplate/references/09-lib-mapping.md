# 09 — Lib Classes Mapping

Lib classes live in `app/Lib/`. They are utility classes — NOT services, NOT repositories. They encapsulate reusable operations.

## FileManager (`App\Lib\FileManager`)

The central file handling class. Used via the `fileUploader()` and `fileManager()` helpers.

**Properties:** `$file`, `$path`, `$size`, `$old`, `$thumb`, `$filename`, `$isImage`

**Key methods:**
- `upload()` — Main entry: creates directory, removes old file, uploads new file (resizes if image)
- `uploadImage()` — Uses Intervention Image (GD driver) to resize and save
- `uploadFile()` — Moves non-image files
- `makeDirectory($location)` — Creates directory recursively
- `removeFile($path)` — Deletes file (and thumb if exists)
- `removeDirectory($location)` — Recursively removes directory

**Magic method:** `__call()` resolves method names against `FileInfo::fileInfo()` keys, returning path/size objects.

```php
// Usage pattern — via helper
$filename = fileUploader($request->image, getFilePath('userProfile'), getFileSize('userProfile'), $old);

// Direct usage
$fm = new FileManager($file);
$fm->path = 'assets/images/user/profile';
$fm->size = '350x300';
$fm->old = $oldFilename;
$fm->upload();
```

## FormProcessor (`App\Lib\FormProcessor`)

Handles dynamic form generation (admin-defined forms for KYC, withdraw methods, manual gateways).

**Key methods:**
- `generate($act, $isUpdate, $identifierField, $identifier)` — Creates/updates a `Form` record from request data
- `generatorValidation()` — Returns validation rules for the form builder UI
- `valueValidation($formData)` — Builds validation rules from a form's field definitions
- `processFormData($request, $formData)` — Extracts submitted form values, handling file uploads
- `supportedExt()` — Returns array of allowed file extensions

```php
// Validating a dynamic form submission (KYC example)
$form = Form::where('act', 'kyc')->firstOrFail();
$formProcessor = new FormProcessor();
$validationRule = $formProcessor->valueValidation($form->form_data);
$request->validate($validationRule);
$userData = $formProcessor->processFormData($request, $form->form_data);
```

## Searchable (`App\Lib\Searchable`)

Eloquent Builder mixin registered in `AppServiceProvider`. Adds three macros:

- `searchable(array $params, $like = true)` — WHERE LIKE search with relationship support
- `filter(array $params)` — Exact-match WHERE filtering
- `dateFilter($column = 'created_at')` — Date range filter from `?date=` request param

See `references/06-query-patterns.md` for full usage.

## CurlRequest (`App\Lib\CurlRequest`)

Simple cURL wrapper with two static methods:
- `curlContent($url, $header = null)` — GET request
- `curlPostContent($url, $postData = null, $header = null)` — POST request

Both disable SSL host verification. Used for external API calls (license checks, IP info, payment gateways).

## Captcha (`App\Lib\Captcha`)

Handles both Google reCAPTCHA v2 and custom captcha:
- `reCaptcha()` — Returns reCAPTCHA script HTML
- `customCaptcha($width, $height, $bgColor)` — Renders rotated-digit captcha with HMAC verification
- `verify()` — Verifies both captcha types
- `verifyGoogleCaptcha()` / `verifyCustomCaptcha()` — Individual verifiers

## ClientInfo (`App\Lib\ClientInfo`)

Static utility for client detection:
- `ipInfo()` — Fetches geolocation from `ip-api.com`
- `osBrowser()` — Parses `User-Agent` for OS and browser name

## GoogleAuthenticator (`App\Lib\GoogleAuthenticator`)

TOTP 2FA implementation:
- `createSecret($secretLength = 16)` — Generate a new secret
- `getCode($secret, $timeSlice = null)` — Get current TOTP code
- `getQRCodeGoogleUrl($name, $secret)` — Generate QR code URL
- `verifyCode($secret, $code, $discrepancy = 1)` — Verify a TOTP code

## SocialLogin (`App\Lib\SocialLogin`)

OAuth social login handler:
- Constructor configures Socialite with credentials from `gs('socialite_credentials')`
- `redirectDriver()` — Redirect to OAuth provider
- `login()` — Handle callback, create/find user, log in

## Intended (`App\Lib\Intended`)

Post-login redirect management:
- `identifyRoute()` — Check if previous route should be remembered
- `assignSession($data)` — Store intended redirect in session
- `getRedirection()` — Redirect to stored route after login

## RequiredConfig (`App\Lib\RequiredConfig`)

Setup wizard progress tracker:
- `getConfig()` — Returns array of required configuration steps
- `totalConfigs()` / `completedConfig()` / `completedConfigCount()` / `completedConfigPercent()` — Track progress
- `configured($key)` — Mark a step as complete

## UserNotificationSender (`App\Lib\UserNotificationSender`)

Bulk/single notification dispatcher:
- `notificationToAll($request)` — Send to user segments with batching and session-based progress
- `notificationToSingle($request, $userId)` — Send to one user
- Handles push notification image uploads and session management for batch progress

## Rules: When to Use Each Lib Class

- Need to upload a file? → `fileUploader()` helper (which uses `FileManager`)
- Need to build/validate a dynamic form? → `FormProcessor`
- Need to search/filter Eloquent queries? → `searchable()`, `filter()`, `dateFilter()` macros
- Need to call an external API? → `CurlRequest`
- Need captcha? → `Captcha` (via helpers `verifyCaptcha()`, `loadReCaptcha()`, etc.)
- Need 2FA? → `GoogleAuthenticator` (via helper `verifyG2fa()`)
- Need social login? → `SocialLogin`
- Need IP/browser info? → `ClientInfo` (via helpers `getIpInfo()`, `osBrowser()`)
- Need bulk notifications? → `UserNotificationSender`
