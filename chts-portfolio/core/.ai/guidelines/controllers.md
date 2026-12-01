# Controllers

## Structure

- One controller per resource area (e.g., `ManageUsersController`, `DepositController`).
- Methods are named by **action**, not REST verb: `allUsers()`, `kycApprove()`, `addSubBalance()`, `depositHistory()` — not `index()`, `store()`, `update()`. Use REST names only when they genuinely match.
- Always set `$pageTitle` and pass it to the view.
- Always paginate listings with `getPaginate()` and order with `->orderBy('id','desc')`.

## When `php artisan make:controller` generates REST stubs

The stubs are a starting point. After generation, rename methods to action names that match what the admin/user actually does.

## Template

```php
public function depositHistory(Request $request)
{
    $pageTitle = 'Deposit History';
    $deposits = auth()->user()->deposits()
        ->searchable(['trx'])
        ->with(['gateway'])
        ->orderBy('id', 'desc')
        ->paginate(getPaginate());

    return view('Template::user.deposit_history', compact('pageTitle', 'deposits'));
}
```

## List/filter helper pattern

When a listing has multiple "scopes" (all, pending, approved, rejected), extract the query into a `protected` data method:

```php
public function allUsers()    { $pageTitle = 'All Users';    $users = $this->userData();         return view('admin.users.list', compact('pageTitle','users')); }
public function activeUsers() { $pageTitle = 'Active Users'; $users = $this->userData('active'); return view('admin.users.list', compact('pageTitle','users')); }

protected function userData($scope = null)
{
    $users = $scope ? User::$scope() : User::query();
    return $users->searchable(['username','email'])
        ->orderBy('id','desc')
        ->paginate(getPaginate());
}
```

The scope name is passed as a string and resolved via dynamic method call (`User::$scope()`) against the model's `scope*` methods.

## Eager-load relationships

Always eager-load relationships the view will render. Use the Boost `database-query` tool to spot N+1 before shipping.
