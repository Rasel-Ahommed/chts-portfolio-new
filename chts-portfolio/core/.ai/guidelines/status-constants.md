# Status Constants

All status fields in the database are TINYINT integers (see the database guideline). **Never use raw numbers** in code — use `App\Constants\Status`.

```php
use App\Constants\Status;

// Yes
$deposit->status = Status::PAYMENT_SUCCESS;
if ($user->status == Status::USER_ACTIVE) {
    // ...
}

// No
$deposit->status = 1;
if ($user->status == 1) {
    // ...
}
```

## Adding a new status value

If you need a new status value, add it to `app/Constants/Status.php` first, then reference the constant. Do not introduce ad-hoc integers in controllers or migrations.

## Boost MCP tool

When in doubt about what status values exist, read `app/Constants/Status.php` directly or query the column distribution with the `database-query` MCP tool (read-only).
