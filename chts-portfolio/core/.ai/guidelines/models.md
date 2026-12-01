# Models

## Mass assignment

- **Do not set `$fillable` or `$guarded`** unless there's a specific reason — the codebase relies on default protection plus explicit `$model->column = $value` assignments.
- Hide sensitive columns via `$hidden` (`password`, `remember_token`, `ver_code`, JSON blobs).

## Casts

- Cast JSON blobs as `'object'` (not `'array'`): `protected $casts = ['detail' => 'object'];`
- Cast timestamp fields explicitly when used: `'email_verified_at' => 'datetime'`.

## Relationships

- `belongsTo` / `hasMany` with explicit foreign-key args when the column isn't the convention:
  ```php
  return $this->belongsTo(Gateway::class, 'method_code', 'code');
  ```
- Filter "live" relationships on the relationship itself, not at every callsite:
  ```php
  public function deposits()
  {
      return $this->hasMany(Deposit::class)
          ->where('status', '!=', Status::PAYMENT_INITIATE);
  }
  ```
- **Always use the nullsafe operator** when accessing relation properties that may not exist:
  ```php
  // Yes
  {{ $deposit?->user?->fullname }}
  {{ $withdrawal?->method?->name }}

  // No
  {{ $deposit->user->fullname }}             // crashes if user is missing
  {{ $deposit->user ? $deposit->user->fullname : '' }}  // verbose, use ?->
  ```

## Scopes

`camelCase` scope names, return the query:

```php
public function scopeActive($query)  { return $query->where('status', Status::USER_ACTIVE)->where('ev', Status::VERIFIED)->where('sv', Status::VERIFIED); }
public function scopePending($query) { return $query->where('status', Status::PAYMENT_PENDING); }
```

Used in controllers via dynamic call (`User::$scope()`) or directly (`User::active()->...`).

## Accessors

Use the PHP 8 `Attribute` style:

```php
public function fullname(): Attribute
{
    return new Attribute(get: fn () => $this->firstname.' '.$this->lastname);
}

public function statusBadge(): Attribute
{
    return new Attribute(function () {
        if ($this->status == Status::PAYMENT_PENDING) {
            return '<span class="badge badge--warning">'.trans('Pending').'</span>';
        }
        // ...
    });
}
```

Accessors return `Attribute`. Method name is camelCase, accessed as a snake_case-or-camelCase property in Blade (`$user->fullname`, `$deposit->statusBadge`).

## Factories & seeders

The application does not broadly use factories/seeders. Do not create them when generating a new model unless you're actively writing a test that uses them.
