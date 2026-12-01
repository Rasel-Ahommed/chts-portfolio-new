# Database Conventions

These rules are project-mandatory and override Laravel/Boost defaults. Always inspect the existing schema with the `database-schema` MCP tool before writing a migration.

## Column types

| Purpose            | Type                    | Default | Notes                                                            |
|--------------------|-------------------------|---------|------------------------------------------------------------------|
| Status flag        | `tinyInteger`           | `0`     | Map values via `App\Constants\Status` — never use raw numbers.   |
| Amount / money     | `decimal(28, 8)`        | `0`     | 8 decimals supports crypto. Never use `float`/`double`/`decimal(10,2)`. |
| Percentage / rate  | `decimal(5, 2)`         | `0`     | e.g., `percent_charge`, `tax_rate`.                              |
| Foreign-key id     | `unsignedBigInteger`      | `0`     | `unsignedBigInteger`. Do not use `bigIncrements`/`foreignId` for new FKs. |
| Short string       | `varchar(40)`           | `NULL`  | Names, codes, transaction ids, currency, mobile, country.        |
| Long string / url  | `varchar(255)`          | `NULL`  | Wallet addresses, URLs, single-line descriptions.                |
| JSON detail blob   | `text` (cast `object`)  | `NULL`  | e.g., `detail`, `kyc_data`, `withdraw_information`.              |
| Timestamps         | `timestamp` × 2         | —       | Standard `created_at`, `updated_at` only.                        |

## Hard rules

- **No foreign-key constraints.** Reference columns by name only (`user_id`, `method_code`). The application enforces integrity.
- **No database-level indexes.** Do not add `->index()`, `->unique()`, composite, or full-text indexes.
- **No primary-key declarations beyond the default `id`.** No composite PKs.
- String columns are nullable (`default NULL`). Numeric columns default to `0`, never `NULL`.
- Column names are snake_case (`final_amount`, `method_code`, `kyc_data`).
- Always include `$table->timestamps()` unless the table is genuinely append-only metadata.

## When `php artisan make:migration` generates code that conflicts

Boost-generated migrations may include `foreignId()->constrained()`, `bigIncrements`, `->index()`. Strip them and rewrite to match the table above before running the migration.

## Example migration

```php
Schema::create('deposits', function (Blueprint $table) {
    $table->id();
    $table->integer('user_id')->unsigned()->default(0);
    $table->unsignedBigInteger('gateway_currency_id')->default(0);
    $table->string('method_code', 40)->nullable();
    $table->string('method_currency', 40)->nullable();
    $table->decimal('amount', 28, 8)->default(0);
    $table->decimal('charge', 28, 8)->default(0);
    $table->decimal('rate', 28, 8)->default(0);
    $table->decimal('final_amount', 28, 8)->default(0);
    $table->string('trx', 40)->nullable();
    $table->string('btc_wallet', 255)->nullable();
    $table->text('detail')->nullable();
    $table->tinyInteger('status')->default(0);
    $table->timestamps();
});
```
# Database Conventions

These rules are project-mandatory and override Laravel/Boost defaults. Always inspect the existing schema with the `database-schema` MCP tool before writing a migration.

## Column types

| Purpose            | Type                    | Default | Notes                                                            |
|--------------------|-------------------------|---------|------------------------------------------------------------------|
| Status flag        | `tinyInteger`           | `0`     | Map values via `App\Constants\Status` — never use raw numbers.   |
| Amount / money     | `decimal(28, 8)`        | `0`     | 8 decimals supports crypto. Never use `float`/`double`/`decimal(10,2)`. |
| Percentage / rate  | `decimal(5, 2)`         | `0`     | e.g., `percent_charge`, `tax_rate`.                              |
| Foreign-key id     | `unsignedBigInteger`      | `0`     | `unsignedBigInteger`. Do not use `bigIncrements`/`foreignId` for new FKs. |
| Short string       | `varchar(40)`           | `NULL`  | Names, codes, transaction ids, currency, mobile, country.        |
| Long string / url  | `varchar(255)`          | `NULL`  | Wallet addresses, URLs, single-line descriptions.                |
| JSON detail blob   | `text` (cast `object`)  | `NULL`  | e.g., `detail`, `kyc_data`, `withdraw_information`.              |
| Timestamps         | `timestamp` × 2         | —       | Standard `created_at`, `updated_at` only.                        |

## Hard rules

- **No foreign-key constraints.** Reference columns by name only (`user_id`, `method_code`). The application enforces integrity.
- **No database-level indexes.** Do not add `->index()`, `->unique()`, composite, or full-text indexes.
- **No primary-key declarations beyond the default `id`.** No composite PKs.
- String columns are nullable (`default NULL`). Numeric columns default to `0`, never `NULL`.
- Column names are snake_case (`final_amount`, `method_code`, `kyc_data`).
- Always include `$table->timestamps()` unless the table is genuinely append-only metadata.

## When `php artisan make:migration` generates code that conflicts

Boost-generated migrations may include `foreignId()->constrained()`, `bigIncrements`, `->index()`. Strip them and rewrite to match the table above before running the migration.

## Example migration

```php
Schema::create('deposits', function (Blueprint $table) {
    $table->id();
    $table->integer('user_id')->unsigned()->default(0);
    $table->unsignedBigInteger('gateway_currency_id')->default(0);
    $table->string('method_code', 40)->nullable();
    $table->string('method_currency', 40)->nullable();
    $table->decimal('amount', 28, 8)->default(0);
    $table->decimal('charge', 28, 8)->default(0);
    $table->decimal('rate', 28, 8)->default(0);
    $table->decimal('final_amount', 28, 8)->default(0);
    $table->string('trx', 40)->nullable();
    $table->string('btc_wallet', 255)->nullable();
    $table->text('detail')->nullable();
    $table->tinyInteger('status')->default(0);
    $table->timestamps();
});
```
