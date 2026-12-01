# 13 — Constants Mapping

## Status Constants (`App\Constants\Status`)

ALWAYS use these constants. NEVER hardcode integer values.

### Toggle States
```php
Status::ENABLE  = 1
Status::DISABLE = 0

Status::YES = 1
Status::NO  = 0
```

### Verification States
```php
Status::VERIFIED   = 1
Status::UNVERIFIED = 0
```

### Payment/Withdrawal States
```php
Status::PAYMENT_INITIATE = 0   // Created but not processed
Status::PAYMENT_SUCCESS  = 1   // Completed successfully
Status::PAYMENT_PENDING  = 2   // Awaiting admin approval
Status::PAYMENT_REJECT   = 3   // Rejected by admin
```

### Support Ticket States
```php
Status::TICKET_OPEN   = 0   // Newly created
Status::TICKET_ANSWER = 1   // Admin answered
Status::TICKET_REPLY  = 2   // Customer replied
Status::TICKET_CLOSE  = 3   // Closed
```

### Ticket Priority
```php
Status::PRIORITY_LOW    = 1
Status::PRIORITY_MEDIUM = 2
Status::PRIORITY_HIGH   = 3
```

### User States
```php
Status::USER_ACTIVE = 1
Status::USER_BAN    = 0
```

### KYC States
```php
Status::KYC_UNVERIFIED = 0
Status::KYC_PENDING    = 2
Status::KYC_VERIFIED   = 1
```

### Special Constants
```php
Status::GOOGLE_PAY = 5001   // Google Pay method code

Status::CUR_BOTH = 1   // Show both symbol and text ($100 USD)
Status::CUR_TEXT = 2   // Show text only (100 USD)
Status::CUR_SYM  = 3   // Show symbol only ($100)
```

## FileInfo Constants (`App\Constants\FileInfo`)

Defines file paths and image sizes. Accessed via `getFilePath('key')` and `getFileSize('key')`.

| Key              | Path                               | Size      |
|------------------|------------------------------------|-----------|
| `verify`         | `assets/verify`                    | —         |
| `default`        | `assets/images/default.png`        | —         |
| `ticket`         | `assets/support`                   | —         |
| `logoIcon`       | `assets/images/logo_icon`          | —         |
| `favicon`        | —                                  | `128x128` |
| `extensions`     | `assets/images/extensions`         | `36x36`   |
| `seo`            | `assets/images/seo`                | `1180x600`|
| `userProfile`    | `assets/images/user/profile`       | `350x300` |
| `adminProfile`   | `assets/admin/images/profile`      | `400x400` |
| `push`           | `assets/images/push_notification`  | —         |
| `appPurchase`    | `assets/in_app_purchase_config`    | —         |
| `maintenance`    | `assets/images/maintenance`        | `660x325` |
| `language`       | `assets/images/language`           | `50x50`   |
| `gateway`        | `assets/images/gateway`            | —         |
| `withdrawMethod` | `assets/images/withdraw_method`    | —         |
| `pushConfig`     | `assets/admin`                     | —         |

### Adding New File Keys

Add a new entry to `FileInfo::fileInfo()`:
```php
$data['newModule'] = [
    'path' => 'assets/images/new_module',
    'size' => '400x300',   // Optional: only for images that need resizing
];
```

Then use in controllers:
```php
$filename = fileUploader($request->image, getFilePath('newModule'), getFileSize('newModule'), $old);
```

## Usage Rules

1. NEVER write `where('status', 1)`. Write `where('status', Status::PAYMENT_SUCCESS)`.
2. NEVER write `if ($user->ev == 1)`. Write `if ($user->ev == Status::VERIFIED)`.
3. NEVER write `$ticket->status = 3`. Write `$ticket->status = Status::TICKET_CLOSE`.
4. ALWAYS add new constants to the `Status` class when introducing new statuses.
5. ALWAYS add new file paths to `FileInfo` when introducing new uploadable content.
