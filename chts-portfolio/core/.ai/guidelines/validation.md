# Validation

## Default: inline `$request->validate()`

```php
$request->validate([
    'firstname' => 'required|string|max:40',
    'lastname'  => 'required|string|max:40',
    'email'     => 'required|email|string|max:40|unique:users,email,'.$user->id,
    'mobile'    => 'required|string|max:40',
    'country'   => 'required|in:'.$countries,
]);
```

- `max:40` for short strings, `max:255` for long strings — matches the DB column widths in the database guideline.
- Don't customize validation messages unless the default is genuinely unclear.

## API: manual `Validator::make`

API controllers fail through the response envelope:

```php
$validator = Validator::make($request->all(), [...]);
if ($validator->fails()) {
    return responseError('validation_error', $validator->errors());
}
```

## FormRequest classes

Do not introduce FormRequest classes unless the same validation set is reused across 3+ endpoints. Inline validation is the project default.
