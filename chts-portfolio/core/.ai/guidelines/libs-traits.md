# Libraries & Traits

Custom code lives in `app/Lib/` and `app/Traits/`. Prefer extending/reusing these over importing new packages.

## Lib (`app/Lib/`)

| Class                    | Purpose                                                       |
|--------------------------|---------------------------------------------------------------|
| `FormProcessor`          | Dynamic form config & validation.                             |
| `FileManager`            | Upload/delete with config-driven paths.                       |
| `Searchable`             | Query macro `->searchable([...])` for filterable list pages.  |
| `CurlRequest`            | All outbound HTTP (gateways, webhooks). Do not import Guzzle. |
| `GoogleAuthenticator`    | 2FA / TOTP.                                                   |
| `Captcha`                | reCAPTCHA + custom CAPTCHA.                                   |
| `SocialLogin`            | OAuth via Socialite.                                          |
| `ClientInfo`             | IP / browser / OS detection.                                  |
| `UserNotificationSender` | Batch user notifications.                                     |

## Traits (`app/Traits/`)

| Trait                   | Purpose                                          |
|-------------------------|--------------------------------------------------|
| `UserNotify`            | Scopes for filtering users by notification type. |
| `GlobalStatus`          | Shared status constants for models.              |
| `SupportTicketManager`  | Ticket CRUD helpers.                             |
| `ApiQuery`              | API filtering/sorting/paging helpers.            |

## Rules

- Don't mutate a shared lib/trait to fix one screen. Extend or add a new method that doesn't break existing callers.
- Before adding a new dependency to `composer.json`, check whether `app/Lib/` already covers the use case.
