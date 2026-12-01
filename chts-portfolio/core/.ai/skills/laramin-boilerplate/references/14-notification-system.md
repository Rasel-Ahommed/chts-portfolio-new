# 14 — Notification System

## Architecture

The notification system is built in `app/Notify/` and triggered via the global `notify()` helper.

```
Notify/
├── Notify.php           ← Main dispatcher
├── NotifyProcess.php    ← Base process class
├── Notifiable.php       ← Interface
├── Email.php            ← Email sender (PHPMailer, SMTP, SendGrid, Mailjet)
├── Sms.php              ← SMS sender (multiple gateways)
├── SmsGateway.php       ← SMS gateway factory
├── Push.php             ← Firebase push notification sender
└── Textmagic/           ← Textmagic SMS SDK
```

## Sending Notifications

Always use the `notify()` helper:
```php
notify($user, 'TEMPLATE_NAME', [
    'shortcode_key' => 'value',
    'amount'        => showAmount($amount, currencyFormat: false),
    'trx'           => $trx,
], $sendVia = null, $createLog = true, $pushImage = null);
```

**Parameters:**
- `$user` — User model instance, or an object/array with `email`, `mobile`, `fullname` for guest notifications
- `$templateName` — Matches `NotificationTemplate.act` (UPPER_SNAKE_CASE)
- `$shortCodes` — Key-value pairs to replace `{{key}}` in template body
- `$sendVia` — Array of channels: `['email', 'sms', 'push']`, or `null` for all enabled
- `$createLog` — Whether to create a `NotificationLog` entry
- `$pushImage` — Optional image URL for push notifications

## Global Shortcodes (always available)

These are merged automatically by the `notify()` helper:
```php
$globalShortCodes = [
    'site_name'       => gs('site_name'),
    'site_currency'   => gs('cur_text'),
    'currency_symbol' => gs('cur_sym'),
];
```

## Notification Templates

Stored in the `notification_templates` table. Each template has:
- `act` — Template identifier (e.g., `KYC_APPROVE`, `BAL_ADD`, `DEPOSIT_REJECT`)
- `name` — Human-readable name
- `subj` — Email subject line (with `{{shortcodes}}`)
- `email_body` — Email HTML body (with `{{shortcodes}}`)
- `sms_body` — SMS text body
- `push_title` — Push notification title
- `push_body` — Push notification body
- `email_status`, `sms_status`, `push_status` — Enable/disable per channel
- `shortcodes` — JSON object documenting available shortcodes

## Known Template Keys

| Template Key              | Used When                                      | Common Shortcodes                              |
|---------------------------|------------------------------------------------|------------------------------------------------|
| `KYC_APPROVE`             | Admin approves KYC                             | (global only)                                  |
| `KYC_REJECT`              | Admin rejects KYC                              | `reason`                                       |
| `BAL_ADD`                 | Admin adds balance                             | `trx`, `amount`, `remark`, `post_balance`      |
| `BAL_SUB`                 | Admin subtracts balance                        | `trx`, `amount`, `remark`, `post_balance`      |
| `DEPOSIT_REJECT`          | Admin rejects manual deposit                   | `method_name`, `method_currency`, `method_amount`, `amount`, `charge`, `rate`, `trx`, `rejection_message` |
| `ADMIN_SUPPORT_REPLY`     | Admin replies to ticket                        | `ticket_id`, `ticket_subject`, `reply`, `link` |
| `DEFAULT`                 | Bulk/manual notifications                      | `subject`, `message`                           |

## Adding a New Notification

1. Add a new record to `notification_templates` table via SQL in `update_database/`.
2. Define the shortcodes in the `shortcodes` JSON column.
3. Call `notify()` from the controller with the template key and shortcode values.

```php
// In controller
notify($user, 'ORDER_CONFIRMED', [
    'order_id'     => $order->id,
    'amount'       => showAmount($order->amount, currencyFormat: false),
    'trx'          => $order->trx,
]);
```

## Bulk Notifications

Bulk notifications use `UserNotificationSender` Lib class with session-based batching:
- Users are processed in batches (configurable `batch` size)
- Progress tracked via `SEND_NOTIFICATION` session
- Supports segmentation via `UserNotify` trait scopes
- Auto-refreshes page to continue batches until complete

## Rules

1. NEVER use Laravel's built-in notification system (no `$user->notify()`, no `Notification::send()`).
2. NEVER use Events/Listeners for notifications.
3. ALWAYS use the `notify()` global helper.
4. ALWAYS use `showAmount($amount, currencyFormat: false)` for money values in shortcodes.
5. ALWAYS use UPPER_SNAKE_CASE for template `act` keys.
