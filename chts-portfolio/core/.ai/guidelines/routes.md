# Routes

## File split

| File           | Prefix      | Middleware                     |
|----------------|-------------|--------------------------------|
| `admin.php`    | `/admin`    | `admin` (auth + role)          |
| `user.php`     | `/`         | `auth`                         |
| `api.php`      | `/api`      | `auth:sanctum` (where needed)  |
| `web.php`      | `/`         | guest / public pages           |

## Style

- Group by controller, use `name()` + `prefix()` so route names stay compact:
  ```php
  Route::controller('ManageUsersController')->name('users.')->prefix('users')->group(function () {
      Route::get('/',                  'allUsers')->name('all');
      Route::get('detail/{id}',        'detail')->name('detail');
      Route::post('kyc-approve/{id}',  'kycApprove')->name('kyc.approve');
  });
  ```
- URL segments use **kebab-case**, route names use **dot-separated kebab**.
- Always name your routes. Reference via `route('admin.users.detail', $id)`, never via hardcoded URLs.
- IPN/webhook routes are named `ipn.<gateway-alias>` and grouped with other public webhook endpoints.
