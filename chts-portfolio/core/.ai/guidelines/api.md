# API Response Envelope

All API endpoints return JSON in this exact shape, built via `responseSuccess` / `responseError` / `buildResponse`:

```json
{
    "remark": "general_setting",
    "status": "success",
    "message": { "success": ["General setting data"] },
    "data": { "general_setting": { "...": "..." } }
}
```

- `remark` — machine-readable action key, snake_case.
- `status` — `"success"` or `"error"`.
- `message` — `{ "success": [...] }` or `{ "error": [...] }`. **Strings have no trailing period.**
- `data` — payload object, omitted on error.

## Success

```php
public function generalSetting()
{
    $notify[] = 'General setting data';
    $data = ['general_setting' => gs()->only([...])];
    return responseSuccess('general_setting', $notify, $data);
}
```

## Error / validation

```php
$validator = Validator::make($request->all(), [...]);
if ($validator->fails()) {
    return responseError('validation_error', $validator->errors());
}
```

## Eloquent API Resources

The project does **not** use Eloquent API Resources. Build the response array inline (`$data = [...]`) and pass it to `responseSuccess`. Do not introduce `JsonResource` classes unless the same shape is reused across 3+ endpoints.

## Auth

API uses Laravel Sanctum (`auth:sanctum` middleware, personal access tokens issued at login). Do not bypass auth for "convenience" routes.

## Versioning

The project does not version its API path (`/api/...` directly, no `/api/v1/...`). Match this convention for new endpoints.
