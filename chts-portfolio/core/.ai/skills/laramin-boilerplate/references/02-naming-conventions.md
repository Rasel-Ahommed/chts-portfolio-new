# 02 — Naming Conventions

Every name you create MUST follow these exact patterns. If the boilerplate uses a convention, replicate it — do not "improve" or "modernize" it.

## PHP Classes

| Type              | Convention              | Example                                    |
|-------------------|-------------------------|--------------------------------------------|
| Model             | PascalCase, singular    | `User`, `Deposit`, `SupportTicket`, `WithdrawMethod`, `GatewayCurrency` |
| Controller        | PascalCase + Controller | `ManageUsersController`, `DepositController`, `AdminController` |
| Middleware         | PascalCase              | `CheckStatus`, `RedirectIfAdmin`, `KycMiddleware`, `MaintenanceMode` |
| Trait             | PascalCase              | `GlobalStatus`, `SupportTicketManager`, `UserNotify`, `ApiQuery` |
| Lib class         | PascalCase              | `FileManager`, `FormProcessor`, `CurlRequest`, `Searchable` |
| Constants class   | PascalCase              | `Status`, `FileInfo` |
| View Component    | PascalCase              | `ConfirmationModal`, `ViserForm`, `FormGenerator` |
| Rule              | PascalCase              | `FileTypeValidate` |

## PHP Methods

| Context               | Convention           | Examples                                                      |
|-----------------------|----------------------|---------------------------------------------------------------|
| Controller actions    | camelCase            | `allUsers()`, `activeUsers()`, `depositHistory()`, `addSubBalance()` |
| Model relationships   | camelCase            | `loginLogs()`, `transactions()`, `supportMessage()`, `gatewayCurrency()` |
| Model scopes          | `scope` + PascalCase | `scopeActive()`, `scopePending()`, `scopeEmailUnverified()`, `scopeWithBalance()` |
| Model accessors       | camelCase + Attribute| `fullname(): Attribute`, `statusBadge(): Attribute`, `mobileNumber(): Attribute` |
| Helper functions      | camelCase            | `getAmount()`, `showAmount()`, `getTrx()`, `fileUploader()`, `getImage()` |
| Private/protected     | camelCase            | `userData()`, `depositData()`, `getAllDates()`, `getAllMonths()` |

## PHP Variables

| Type                  | Convention         | Examples                                              |
|-----------------------|-------------------|-------------------------------------------------------|
| Regular variables     | camelCase          | `$pageTitle`, `$totalDeposit`, `$userLoginData`       |
| Model instances       | camelCase          | `$user`, `$deposit`, `$ticket`, `$gateway`            |
| Collections           | camelCase plural   | `$users`, `$deposits`, `$transactions`, `$loginLogs`  |
| Array data groups     | camelCase          | `$widget['total_users']`, `$chart['user_browser_counter']` |
| Request fields        | snake_case         | `$request->start_date`, `$request->being_sent_to`     |
| Notification arrays   | `$notify[]`        | `$notify[] = ['success', 'Message here']`             |

## Database

| Element           | Convention                     | Examples                                           |
|-------------------|-------------------------------|----------------------------------------------------|
| Table names       | snake_case, plural             | `users`, `deposits`, `support_tickets`, `gateway_currencies`, `withdraw_methods` |
| Column names      | snake_case                     | `user_id`, `method_code`, `created_at`, `final_amount`, `post_balance` |
| Foreign keys      | `{related_table_singular}_id`  | `user_id`, `method_id`, `support_ticket_id`, `cron_schedule_id` |
| Boolean columns   | Short abbreviated names        | `ev` (email verified), `sv` (SMS verified), `kv` (KYC verified), `ts` (2FA status), `tv` (2FA verified) |
| Status columns    | `status` (tinyint)             | 0/1 for simple toggles, 0/1/2/3 for multi-state    |
| Money columns     | `decimal(28,8)`                | `balance`, `amount`, `charge`, `rate`, `final_amount`, `post_balance` |
| Timestamps        | Laravel default                | `created_at`, `updated_at` (nullable timestamps)    |

## Routes

| Element          | Convention                      | Examples                                          |
|------------------|--------------------------------|---------------------------------------------------|
| Route names      | dot-separated, lowercase       | `admin.users.all`, `user.deposit.history`, `admin.deposit.pending` |
| URL paths        | kebab-case                     | `email-unverified`, `kyc-pending`, `add-sub-balance`, `send-notification` |
| Route prefixes   | lowercase                      | `users`, `deposit`, `withdraw`, `ticket`, `notification` |

## Blade Views

| Element          | Convention                     | Examples                                          |
|------------------|-------------------------------|---------------------------------------------------|
| File names       | snake_case                     | `deposit_history.blade.php`, `notification_single.blade.php`, `kyc_detail.blade.php` |
| Layout dirs      | `layouts/`                     | `admin/layouts/master.blade.php`, `admin/layouts/app.blade.php` |
| Partials dirs    | `partials/`                    | `admin/partials/sidenav.blade.php`, `admin/partials/topnav.blade.php` |

## Notification Templates

| Element           | Convention                    | Examples                                          |
|-------------------|------------------------------|---------------------------------------------------|
| Template act key  | UPPER_SNAKE_CASE             | `KYC_APPROVE`, `KYC_REJECT`, `BAL_ADD`, `BAL_SUB`, `DEPOSIT_REJECT`, `ADMIN_SUPPORT_REPLY`, `DEFAULT` |
| Shortcode keys    | snake_case in double braces  | `{{site_name}}`, `{{amount}}`, `{{trx}}`, `{{post_balance}}` |

## Transaction Remarks

| Convention                | Examples                                          |
|--------------------------|---------------------------------------------------|
| snake_case, descriptive  | `deposit`, `withdraw`, `balance_add`, `balance_subtract`, `withdraw_reject` |
