# 06 — Query Patterns

## Core Query Tools

The boilerplate uses three custom Eloquent Builder macros registered via `Searchable` mixin in `AppServiceProvider`:

### 1. `searchable(array $params, $like = true)`
Adds `WHERE ... LIKE` conditions for search. Supports relationships with `:` syntax.

```php
// Simple column search
$users = User::searchable(['username', 'email'])->paginate(getPaginate());

// Relationship search — format: 'relation:column1,column2'
$deposits = Deposit::searchable(['trx', 'user:username'])->paginate(getPaginate());

// Triggered by ?search=VALUE in the request
```

### 2. `filter(array $params)`
Adds exact-match `WHERE` conditions from request parameters.

```php
// Filter by request params ?trx_type=+&remark=deposit
$transactions = Transaction::filter(['trx_type', 'remark'])->paginate(getPaginate());

// Relationship filter — same ':' syntax as searchable
$items = Model::filter(['relation:column'])->paginate(getPaginate());
```

### 3. `dateFilter($column = 'created_at')`
Parses `?date=startDate - endDate` from request and filters by date range.

```php
$deposits = Deposit::dateFilter()->paginate(getPaginate());
// Request: ?date=2024-01-01 - 2024-12-31
```

## Standard Query Patterns

### Listing with scopes + search + filter
```php
protected function itemData($scope = null)
{
    if ($scope) {
        $items = Model::$scope();
    } else {
        $items = Model::query();
    }
    return $items->searchable(['trx', 'user:username'])
                 ->dateFilter()
                 ->orderBy('id', 'desc')
                 ->with('user')
                 ->paginate(getPaginate());
}
```

### Summary aggregation pattern (DepositController style)
```php
$successful = clone $query;
$pending    = clone $query;

$successfulSum = $successful->where('status', Status::PAYMENT_SUCCESS)->sum('amount');
$pendingSum    = $pending->where('status', Status::PAYMENT_PENDING)->sum('amount');
```

### Date-grouped reporting (AdminController style)
```php
$deposits = Deposit::successful()
    ->whereDate('created_at', '>=', $request->start_date)
    ->whereDate('created_at', '<=', $request->end_date)
    ->selectRaw('SUM(amount) AS amount')
    ->selectRaw("DATE_FORMAT(created_at, '{$format}') as created_on")
    ->latest()
    ->groupBy('created_on')
    ->get();
```

### User-scoped queries (from UserController)
```php
$deposits = auth()->user()->deposits()
    ->searchable(['trx'])
    ->with(['gateway'])
    ->orderBy('id', 'desc')
    ->paginate(getPaginate());
```

### API queries (ApiQuery trait)
```php
// Supports ?take=N, ?order_by=asc|desc, ?calc=sum:column|count, ?pagination=N
$items = $user->items()->apiQuery();
```

## Query Rules

1. **Always `orderBy('id', 'desc')`** for listing queries — newest first.
2. **Always `with()` eager-load** relationships shown in views.
3. **Always use scopes** for status filtering, never inline `where('status', 1)`.
4. **Always chain `searchable()` and `dateFilter()`** on admin listing pages.
5. **Use `$query->paginate(getPaginate())`** — never hardcode page size.
6. **Use `clone $query`** when you need multiple aggregations from the same base query.
7. **Use `selectRaw()`** for aggregate reporting — not `DB::raw()` in select.
8. **Never use `DB::table()`** — always use Eloquent models.
9. **Use `firstOrFail()` / `findOrFail()`** — never `find()` with manual null checks.
10. **For relationship-based FK queries**, use the relationship method, not manual `where('user_id', $id)` when accessing from the parent.

## View Composer Queries (AppServiceProvider)

The sidebar and topnav counts are loaded via `view()->composer()`:
```php
view()->composer('admin.partials.sidenav', function ($view) {
    $view->with([
        'bannedUsersCount'          => User::banned()->count(),
        'pendingTicketCount'        => SupportTicket::whereIN('status', [Status::TICKET_OPEN, Status::TICKET_REPLY])->count(),
        'pendingDepositsCount'      => Deposit::pending()->count(),
        'pendingWithdrawCount'      => Withdrawal::pending()->count(),
    ]);
});
```

This pattern is used for sidebar badge counts — replicate it when adding new modules with pending counts.
