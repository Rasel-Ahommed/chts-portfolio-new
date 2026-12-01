# 03 — Controller Patterns

Every controller follows specific patterns. Replicate these exactly.

## General Rules

1. **No constructor injection.** Controllers have no `__construct()` method. Dependencies (models, libs) are used directly in methods.
2. **Validation inside the method.** Use `$request->validate([...])` inline, never Form Request classes.
3. **`$pageTitle` is always set first** in every method that returns a view.
4. **`$notify[]` array for flash messages.** Always `$notify[] = ['type', 'message']` then `->withNotify($notify)`.
5. **`to_route()` for redirects.** Never `redirect()->route()`.
6. **`compact()` for view data.** Always `return view('...', compact('pageTitle', 'var1', 'var2'))`.
7. **`findOrFail($id)` for single-record lookups.** Never `find()` with manual null checks.
8. **Pagination via `getPaginate()`.** Never hardcode numbers.

## Admin Controller Pattern

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\{RelevantModel};
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    // LIST — index with scope variants
    public function allItems()
    {
        $pageTitle = 'All Items';
        $items = $this->itemData();
        return view('admin.module.list', compact('pageTitle', 'items'));
    }

    public function pendingItems()
    {
        $pageTitle = 'Pending Items';
        $items = $this->itemData('pending');
        return view('admin.module.list', compact('pageTitle', 'items'));
    }

    // SHARED QUERY METHOD — protected, with optional scope
    protected function itemData($scope = null, $userId = null)
    {
        if ($scope) {
            $items = Model::$scope();
        } else {
            $items = Model::query();
        }

        if ($userId) {
            $items = $items->where('user_id', $userId);
        }

        return $items->searchable(['trx', 'user:username'])
                     ->dateFilter()
                     ->orderBy('id', 'desc')
                     ->with('user')
                     ->paginate(getPaginate());
    }

    // DETAIL
    public function detail($id)
    {
        $item = Model::findOrFail($id);
        $pageTitle = 'Item Detail - ' . $item->identifier;
        return view('admin.module.detail', compact('pageTitle', 'item'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'field' => 'required|string|max:255',
        ]);

        $item = Model::findOrFail($id);
        $item->field = $request->field;
        $item->save();

        $notify[] = ['success', 'Item updated successfully'];
        return back()->withNotify($notify);
    }

    // APPROVE / REJECT PATTERN
    public function approve($id)
    {
        $item = Model::where('id', $id)->where('status', Status::PAYMENT_PENDING)->firstOrFail();
        // ... process approval ...
        $notify[] = ['success', 'Request approved successfully'];
        return to_route('admin.module.pending')->withNotify($notify);
    }

    public function reject(Request $request)
    {
        $request->validate([
            'id'      => 'required|integer',
            'message' => 'required|string|max:255',
        ]);
        $item = Model::where('id', $request->id)->where('status', Status::PAYMENT_PENDING)->firstOrFail();
        $item->admin_feedback = $request->message;
        $item->status = Status::PAYMENT_REJECT;
        $item->save();

        notify($item->user, 'TEMPLATE_NAME', [
            'trx'    => $item->trx,
            'amount' => showAmount($item->amount, currencyFormat: false),
            'rejection_message' => $request->message,
        ]);

        $notify[] = ['success', 'Request rejected successfully'];
        return to_route('admin.module.pending')->withNotify($notify);
    }

    // STATUS TOGGLE (for enable/disable type operations)
    public function status($id)
    {
        return Model::changeStatus($id);
    }
}
```

## User Controller Pattern

```php
<?php

namespace App\Http\Controllers\User;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\{RelevantModel};
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    // DASHBOARD / INDEX
    public function home()
    {
        $pageTitle = 'Dashboard';
        return view('Template::user.dashboard', compact('pageTitle'));
    }

    // LIST with user-scoped data
    public function history(Request $request)
    {
        $pageTitle = 'History';
        $items = auth()->user()->items()
            ->searchable(['trx'])
            ->orderBy('id', 'desc')
            ->paginate(getPaginate());
        return view('Template::user.history', compact('pageTitle', 'items'));
    }

    // FORM DISPLAY
    public function formPage()
    {
        $pageTitle = 'Submit Form';
        $form = Form::where('act', 'form_key')->first();
        return view('Template::user.form', compact('pageTitle', 'form'));
    }

    // FORM SUBMIT
    public function formSubmit(Request $request)
    {
        $request->validate([
            'field' => 'required',
        ]);

        $user = auth()->user();
        // ... process ...

        $notify[] = ['success', 'Submitted successfully'];
        return to_route('user.home')->withNotify($notify);
    }
}
```

## API Controller Pattern

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ModuleController extends Controller
{
    public function list()
    {
        $items = auth()->user()->items()->apiQuery();
        $notify[] = 'Item data';
        return responseSuccess('items', $notify, [
            'items' => $items,
        ]);
    }

    public function submit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'field' => 'required',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        // ... process ...

        $notify[] = 'Item submitted successfully';
        return responseSuccess('item_submitted', $notify, [
            'item' => $item,
        ]);
    }
}
```

## Critical Differences Between Zones

| Aspect                    | Admin                                  | User (Web)                            | API                                    |
|---------------------------|----------------------------------------|---------------------------------------|----------------------------------------|
| Auth guard                | `admin` guard                          | Default (web) guard                   | `sanctum` guard                        |
| Auth user access          | `auth('admin')->user()`                | `auth()->user()`                      | `auth()->user()` (via Sanctum)         |
| Validation                | `$request->validate([])`               | `$request->validate([])`              | `Validator::make()` + manual fail check|
| Success response          | `$notify[]` + `back()->withNotify()`   | `$notify[]` + `back()->withNotify()`  | `responseSuccess()`                    |
| Error response            | `$notify[]` + `back()->withNotify()`   | `$notify[]` + `back()->withNotify()`  | `responseError()`                      |
| View prefix               | `admin.`                               | `Template::user.`                     | N/A (JSON only)                        |
| Redirect                  | `to_route('admin.xxx')`                | `to_route('user.xxx')`                | N/A                                    |

## File Upload Pattern (in any controller)

```php
if ($request->hasFile('image')) {
    try {
        $old = $model->image;
        $model->image = fileUploader($request->image, getFilePath('fileKey'), getFileSize('fileKey'), $old);
    } catch (\Exception $exp) {
        $notify[] = ['error', 'Couldn\'t upload your image'];
        return back()->withNotify($notify);
    }
}
```

## Balance Manipulation Pattern

```php
$amount = $request->amount;
$trx = getTrx();

$user->balance += $amount;   // or -= for deduction
$user->save();

$transaction = new Transaction();
$transaction->user_id      = $user->id;
$transaction->amount       = $amount;
$transaction->post_balance = $user->balance;
$transaction->charge       = 0;
$transaction->trx          = $trx;
$transaction->trx_type     = '+';   // or '-'
$transaction->details      = $request->remark;
$transaction->remark       = 'balance_add';  // snake_case remark key
$transaction->save();

notify($user, 'BAL_ADD', [
    'trx'          => $trx,
    'amount'       => showAmount($amount, currencyFormat: false),
    'remark'       => $request->remark,
    'post_balance' => showAmount($user->balance, currencyFormat: false),
]);
```
