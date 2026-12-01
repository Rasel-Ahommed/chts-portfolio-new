# 05 — Database Conventions

## Schema Management

- **No Laravel migrations are used for production.** The source of truth is `database.sql` (full dump) and `update_database/` (version patches).
- When creating new tables or modifying schema, write raw SQL files placed in `update_database/v{version}.sql`.
- Table engine: `InnoDB`, charset: `utf8mb4`, collation: `utf8mb4_unicode_ci` — always.

## Table Naming

- snake_case, plural: `users`, `deposits`, `transactions`, `support_tickets`, `gateway_currencies`
- Pivot/join tables: `{table1}_{table2}` — but the boilerplate avoids pivot tables; uses direct FK references instead
- Table names match Laravel model conventions: `User` → `users`, `WithdrawMethod` → `withdraw_methods`

## Column Types & Conventions

| Purpose               | Type                        | Convention                                             |
|-----------------------|-----------------------------|--------------------------------------------------------|
| Primary key           | `bigint UNSIGNED NOT NULL`  | `id`, auto-increment                                   |
| Foreign key           | `unsignedBigInteger NOT NULL DEFAULT '0'` | `user_id`, `method_id`, etc.                     |
| Money/balance         | `decimal(28,8)`             | 8 decimal places, default `'0.00000000'`               |
| Short text            | `varchar(40)`               | Most name, code, trx, mobile fields use varchar(40)    |
| Medium text           | `varchar(255)`              | Emails, URLs, reasons, feedback                        |
| Long text             | `text`                      | JSON data, addresses, KYC data, withdrawal info        |
| Boolean/toggle        | `tinyint(1)`                | `0` = off/disabled/unverified, `1` = on/enabled/verified |
| Status multi-state    | `tinyint(1)`                | See Status constants: 0=initiate, 1=success, 2=pending, 3=reject |
| Timestamps            | `timestamp NULL DEFAULT NULL` | `created_at`, `updated_at`                           |

## Key Tables Schema

### `users`
```
id, firstname(40), lastname(40), username(40), email(40), dial_code(40), mobile(40),
ref_by(int), balance(28,8), password(255), country_name(255), country_code(40),
city(255), state(255), zip(255), address(text),
status(tinyint) [0=banned,1=active],
kyc_data(text), kyc_rejection_reason(255),
kv(tinyint) [0=unverified,2=pending,1=verified],
ev(tinyint) [0=unverified,1=verified],
sv(tinyint) [0=unverified,1=verified],
profile_complete(tinyint),
ver_code(40), ver_code_send_at(datetime),
ts(tinyint) [0=2fa_off,1=2fa_on], tv(tinyint) [0=2fa_unverified,1=2fa_verified], tsc(255),
ban_reason(255), remember_token(255),
provider(40), provider_id(255),
created_at, updated_at
```

### `transactions`
```
id, user_id(int), amount(28,8), charge(28,8), post_balance(28,8),
trx_type(40) ['+' or '-'], trx(40), details(255), remark(40),
created_at, updated_at
```

### `deposits`
```
id, user_id(int), method_code(int), amount(28,8), method_currency(40),
charge(28,8), rate(28,8), final_amount(28,8), detail(text),
btc_amount(255), btc_wallet(255), trx(40), payment_try(int),
status(tinyint) [0=initiate,1=success,2=pending,3=reject],
from_api(tinyint), is_web(tinyint), admin_feedback(text),
success_url(255), failed_url(255), last_cron(int),
created_at, updated_at
```

### `withdrawals`
```
id, method_id(int), user_id(int), amount(28,8), currency(40),
rate(28,8), charge(28,8), trx(40), final_amount(28,8), after_charge(28,8),
withdraw_information(text), status(tinyint) [same as deposits],
admin_feedback(text), created_at, updated_at
```

### `support_tickets`
```
id, user_id(int), name(255), email(255), ticket(40) [6-digit random],
subject(255), status(tinyint) [0=open,1=answered,2=reply,3=closed],
priority(tinyint) [1=low,2=medium,3=high],
last_reply(datetime), created_at, updated_at
```

## JSON Data Storage Pattern

The boilerplate stores structured data as JSON text columns, cast to `object` in models:
- `kyc_data` on users → array of `{name, type, value}` objects
- `withdraw_information` on withdrawals → array of `{name, type, value}` objects
- `detail` on deposits → gateway-specific response data
- `form_data` on forms → dynamic form field definitions
- `data_values` on frontends → CMS content data

Always cast these as `'object'` (not `'array'`), and access properties with `->` notation.

## Indexing

- Primary key: `id` on every table
- No explicit unique constraints in SQL (handled by Laravel validation `unique:table`)
- FK columns are NOT formally declared as foreign keys with constraints — referential integrity is managed in application code
