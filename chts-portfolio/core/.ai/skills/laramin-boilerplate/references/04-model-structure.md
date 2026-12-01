# 04 — Model Structure

## General Rules

1. **No `$fillable` or `$guarded`** arrays (exception: `AdminPasswordReset` uses `$guarded = ['id']`). Fields are assigned one by one in controllers.
2. **No factory definitions** in models.
3. **Flat namespace** — all models in `App\Models`, no subdirectories.
4. **Minimal models are fine** — some models like `Language`, `Subscriber`, `CronJobLog`, `DeviceToken` have no methods or properties at all.
5. **Extend `Model`** for everything except `User` (extends `Authenticatable`) and `Admin` (extends `Authenticatable`).

## Model Anatomy Template

```php
<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\GlobalStatus;              // Only if it has enable/disable toggle
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class ModuleName extends Model
{
    use GlobalStatus;                      // Only when applicable

    // 1. CASTS — always use 'object' for JSON columns, never 'array'
    protected $casts = [
        'json_column'     => 'object',
        'datetime_column' => 'datetime',
    ];

    // 2. HIDDEN — sensitive fields hidden from toArray/toJson
    protected $hidden = [
        'sensitive_field',
    ];

    // 3. RELATIONSHIPS — camelCase method names, explicit FK where needed
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(Item::class);
    }

    // 4. ACCESSORS — Laravel's new Attribute syntax (not get/set mutators)
    public function computedField(): Attribute
    {
        return new Attribute(
            get: fn () => $this->field_a . ' ' . $this->field_b,
        );
    }

    // 5. STATUS BADGE ACCESSOR — returns HTML badge string
    public function statusBadge(): Attribute
    {
        return new Attribute(function () {
            $html = '';
            if ($this->status == Status::PAYMENT_PENDING) {
                $html = '<span class="badge badge--warning">' . trans('Pending') . '</span>';
            } elseif ($this->status == Status::PAYMENT_SUCCESS) {
                $html = '<span class="badge badge--success">' . trans('Approved') . '</span>';
            } elseif ($this->status == Status::PAYMENT_REJECT) {
                $html = '<span class="badge badge--danger">' . trans('Rejected') . '</span>';
            }
            return $html;
        });
    }

    // 6. SCOPES — always prefixed with `scope`, use Status constants
    public function scopePending($query)
    {
        return $query->where('status', Status::PAYMENT_PENDING);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', Status::PAYMENT_SUCCESS);
    }
}
```

## Existing Model Map

| Model                | Extends          | Uses Traits       | Key Relationships                                     | Cast Columns                                    |
|----------------------|------------------|-------------------|-------------------------------------------------------|-------------------------------------------------|
| `User`               | Authenticatable  | HasApiTokens, UserNotify | hasMany: loginLogs, transactions, deposits, withdrawals, tickets, deviceTokens | kyc_data→object, ver_code_send_at→datetime      |
| `Admin`              | Authenticatable  | —                 | —                                                     | —                                               |
| `Deposit`            | Model            | —                 | belongsTo: user, gateway                              | detail→object                                   |
| `Withdrawal`         | Model            | —                 | belongsTo: user, method                               | withdraw_information→object                     |
| `Transaction`        | Model            | —                 | belongsTo: user                                       | —                                               |
| `Gateway`            | Model            | GlobalStatus      | hasMany: currencies; belongsTo: form; hasOne: singleCurrency | code→string, extra→object, input_form→object, supported_currencies→object |
| `GatewayCurrency`    | Model            | —                 | belongsTo: method(Gateway)                            | status→boolean                                  |
| `WithdrawMethod`     | Model            | GlobalStatus      | belongsTo: form                                       | user_data→object                                |
| `SupportTicket`      | Model            | —                 | belongsTo: user; hasMany: supportMessage              | —                                               |
| `SupportMessage`     | Model            | —                 | belongsTo: ticket, admin; hasMany: attachments        | —                                               |
| `SupportAttachment`  | Model            | —                 | belongsTo: supportMessage                             | —                                               |
| `GeneralSetting`     | Model            | —                 | —                                                     | mail_config→object, sms_config→object, global_shortcodes→object, socialite_credentials→object, firebase_config→object, config_progress→object |
| `Frontend`           | Model            | —                 | — (static scopeGetContent)                            | data_values→object, seo_content→object          |
| `NotificationTemplate`| Model           | —                 | —                                                     | shortcodes→object                               |
| `NotificationLog`    | Model            | ApiQuery          | belongsTo: user                                       | —                                               |
| `Extension`          | Model            | GlobalStatus      | — (scopeGenerateScript)                               | shortcode→object                                |
| `Form`               | Model            | —                 | —                                                     | form_data→object                                |
| `Page`               | Model            | —                 | —                                                     | seo_content→object                              |
| `CronJob`            | Model            | GlobalStatus      | belongsTo: schedule; hasMany: logs                    | action→array (EXCEPTION: uses 'array' not 'object') |
| `CronSchedule`       | Model            | GlobalStatus      | —                                                     | —                                               |
| `CronJobLog`         | Model            | —                 | —                                                     | —                                               |
| `AdminNotification`  | Model            | —                 | belongsTo: user                                       | —                                               |
| `UpdateLog`          | Model            | —                 | —                                                     | update_log→object                               |
| `DeviceToken`        | Model            | —                 | —                                                     | —                                               |

## Accessor Pattern — Status Badges

Badge HTML classes follow this pattern:
- `badge--success` = positive/approved/active
- `badge--warning` = pending/awaiting
- `badge--danger`  = rejected/error
- `badge--dark`    = closed/disabled/initiated
- `badge--primary` = answered/informational

Always wrap text in `trans()` for localization support.

## GlobalStatus Trait

When a model uses `GlobalStatus`, it automatically gets:
- `scopeActive($query)` → `where('status', Status::ENABLE)`
- `scopeInactive($query)` → `where('status', Status::DISABLE)`
- `statusBadge(): Attribute` → returns Enabled/Disabled badge HTML
- `static changeStatus($id, $column = 'status')` → toggles the status and redirects back

Use the `changeStatus` method from controllers: `return Model::changeStatus($id);`

## Relationship FK Conventions

- Default FK: `{model_snake}_id` (e.g., `user_id`, `support_ticket_id`)
- Custom FK with code-based linking: `Gateway` uses `'method_code', 'code'` instead of `id` for deposits and gateway currencies
- Always specify FK explicitly when it differs from Laravel convention
