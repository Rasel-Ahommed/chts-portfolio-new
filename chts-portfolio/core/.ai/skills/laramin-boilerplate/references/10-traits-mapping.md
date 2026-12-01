# 10 — Traits Mapping

## GlobalStatus (`App\Traits\GlobalStatus`)

**Used by:** `Gateway`, `WithdrawMethod`, `Extension`, `CronJob`, `CronSchedule`

Provides enable/disable toggle functionality for any model with a `status` column.

**What it adds:**
- `scopeActive($query)` → `where('status', Status::ENABLE)`
- `scopeInactive($query)` → `where('status', Status::DISABLE)`
- `statusBadge(): Attribute` → Returns HTML badge (Enabled/Disabled)
- `static changeStatus($id, $column = 'status')` → Toggles status, saves, returns `back()->withNotify()`

**Controller usage for status toggle:**
```php
public function status($id)
{
    return Model::changeStatus($id);
}
```

## SupportTicketManager (`App\Traits\SupportTicketManager`)

**Used by:** `TicketController` (web guest/user), `Admin\SupportTicketController`, `Api\TicketController`

A shared trait that implements the full support ticket CRUD lifecycle. Each controller sets properties to configure behavior.

**Properties to set in the using controller:**
- `$userType` — `'user'` or `'admin'`
- `$user` — The authenticated user/admin
- `$column` — FK column name (`'user_id'` or `'admin_id'`)
- `$layout` — Layout view name (if needed)
- `$redirectLink` — Route name for redirect after ticket creation
- `$apiRequest` — `true` for API controllers

**Methods provided:**
- `supportTicket()` — List tickets
- `openSupportTicket()` — Show create form
- `storeSupportTicket($request)` — Create new ticket + message + admin notification
- `viewTicket($ticket)` — View ticket thread
- `replyTicket($request, $id)` — Add reply
- `closeTicket($id)` — Close ticket
- `ticketDownload($attachmentId)` — Download attachment

**Setup example in a controller:**
```php
class TicketController extends Controller
{
    use SupportTicketManager;

    public function __construct()
    {
        $this->userType = 'user';
        $this->user = auth()->user();
        $this->column = 'user_id';
        $this->redirectLink = 'ticket.view';
    }
}
```

## UserNotify (`App\Traits\UserNotify`)

**Used by:** `User` model

Provides user segmentation scopes for the notification system. Each scope filters users by a specific criterion.

**Static method:**
- `notifyToUser()` — Returns label map of all segment names (used in notification UI dropdown)

**Scopes provided:**
- `scopeAllUsers()`, `scopeSelectedUsers()` (from request `user` array)
- `scopeEmptyBalanceUsers()`, `scopeWithBalance()` (from User model)
- `scopeTwoFaDisableUsers()`, `scopeTwoFaEnableUsers()`
- `scopeHasDepositedUsers()`, `scopeNotDepositedUsers()`, `scopePendingDepositedUsers()`, `scopeRejectedDepositedUsers()`
- `scopeTopDepositedUsers()` — with `withSum` and `take()`
- `scopeHasWithdrawUsers()`, `scopePendingWithdrawUsers()`, `scopeRejectedWithdrawUsers()`
- `scopePendingTicketUser()`, `scopeClosedTicketUser()`, `scopeAnswerTicketUser()`
- `scopeNotLoginUsers()` — users who haven't logged in for N days
- `scopeKycVerified()`

## ApiQuery (`App\Traits\ApiQuery`)

**Used by:** `NotificationLog`

Adds a `scopeApiQuery()` that handles API query parameters:
- `?take=N` → `limit(N)->get()`
- `?order_by=asc|desc` → `orderBy('id', $direction)`
- `?calc=sum:column` or `?calc=count` → returns aggregation
- `?pagination=N` → `paginate(N)`
- Default: `paginate(getPaginate())`

```php
$logs = NotificationLog::where('user_id', $id)->apiQuery();
```

## Rules for Adding Traits

1. Use `GlobalStatus` on any model that has an enable/disable toggle.
2. Use `SupportTicketManager` when implementing ticket functionality — never rewrite ticket logic.
3. Use `UserNotify` only on the `User` model — it provides notification targeting scopes.
4. Use `ApiQuery` on any model that needs flexible API query support.
5. Never create Service traits — logic goes in Lib classes or controller methods.
