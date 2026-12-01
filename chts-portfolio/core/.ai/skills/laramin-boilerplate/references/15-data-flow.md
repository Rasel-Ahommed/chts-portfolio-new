# 15 — Data Flow

## Web Request Lifecycle

```
Browser → Route (web.php/admin.php/user.php)
  → Middleware Stack (auth, check.status, registration.complete, kyc, maintenance, etc.)
    → Controller Method
      → $request->validate([...])          ← Inline validation
      → Eloquent Model queries             ← Direct model usage, no repository
      → Business logic in method           ← No service layer
      → notify($user, 'TEMPLATE', [...])   ← Notification if needed
      → $notify[] = ['success', '...']     ← Flash message
      → return view('...', compact(...))   ← Render view
         OR
      → return back()->withNotify($notify) ← Redirect back
         OR
      → return to_route('...')->withNotify($notify) ← Redirect to named route
```

## API Request Lifecycle

```
App/Client → Route (api.php)
  → Middleware (sanctum, check.status, registration.complete, kyc)
    → Controller Method
      → $validator = Validator::make($request->all(), [...])
      → if ($validator->fails()) return responseError('validation_error', $validator->errors())
      → Eloquent Model queries
      → Business logic
      → notify($user, 'TEMPLATE', [...], [$via])
      → return responseSuccess('remark', $notify, ['key' => $data])
         OR
      → return responseError('remark', $notify)
```

## Deposit Flow (complete example)

```
1. User visits deposit page
   → Gateway\PaymentController@deposit
   → Shows deposit form with available gateways

2. User submits deposit amount + gateway
   → Gateway\PaymentController@depositInsert
   → Validates amount, calculates charge/rate/final_amount
   → Creates Deposit record (status = PAYMENT_INITIATE)
   → Redirects to confirm page

3. User confirms deposit
   → Gateway\PaymentController@depositConfirm
   → If automatic gateway: redirects to payment processor
   → If manual gateway: shows manual upload form

4. Payment processor callback (IPN)
   → routes/ipn.php → Gateway\{Name}\ProcessController@ipn
   → Verifies payment with gateway API
   → Calls PaymentController::userDataUpdate($deposit)

5. userDataUpdate() — THE central deposit completion method
   → Sets deposit status = PAYMENT_SUCCESS
   → Adds amount to user balance
   → Creates Transaction record (trx_type = '+', remark = 'deposit')
   → Sends notification to user
   → Creates AdminNotification

6. For manual deposits, admin reviews:
   → Admin\DepositController@approve → calls userDataUpdate()
   → Admin\DepositController@reject → sets PAYMENT_REJECT, notifies user
```

## Withdrawal Flow

```
1. User selects withdraw method + enters amount
   → User\WithdrawController@withdrawStore
   → Validates amount, calculates charge
   → Creates Withdrawal record (status = PAYMENT_INITIATE)
   → Redirects to preview

2. User confirms withdrawal
   → User\WithdrawController@withdrawSubmit
   → Processes dynamic form data (FormProcessor)
   → Deducts (amount + charge) from user balance
   → Creates Transaction (trx_type = '-', remark = 'withdraw')
   → Sets withdrawal status = PAYMENT_PENDING
   → Creates AdminNotification

3. Admin reviews withdrawal
   → Admin\WithdrawalController@approve
     → Sets status = PAYMENT_SUCCESS, notifies user
   → Admin\WithdrawalController@reject
     → Sets status = PAYMENT_REJECT
     → REFUNDS the full amount back to user balance
     → Creates refund Transaction (trx_type = '+', remark = 'withdraw_reject')
     → Notifies user
```

## Balance Modification Flow

```
ANY balance change MUST follow this exact sequence:

1. Modify user balance:    $user->balance += $amount  OR  $user->balance -= $amount
2. Save user:              $user->save()
3. Create transaction:     new Transaction() with user_id, amount, post_balance, charge, trx, trx_type, details, remark
4. Save transaction:       $transaction->save()
5. Send notification:      notify($user, 'TEMPLATE', [...shortcodes...])

NEVER modify balance without creating a Transaction record.
NEVER modify balance without saving the user BEFORE creating the transaction (post_balance must be accurate).
```

## Support Ticket Flow

```
1. User/Guest creates ticket
   → SupportTicketManager::storeSupportTicket()
   → Creates SupportTicket (status = TICKET_OPEN)
   → Creates SupportMessage
   → Creates AdminNotification
   → Handles file attachments

2. Admin replies
   → SupportTicketManager::replyTicket() (userType = 'admin')
   → Sets ticket status = TICKET_ANSWER
   → Creates SupportMessage with admin_id
   → Notifies user via 'ADMIN_SUPPORT_REPLY' template

3. User replies
   → SupportTicketManager::replyTicket() (userType = 'user')
   → Sets ticket status = TICKET_REPLY

4. Either party closes
   → SupportTicketManager::closeTicket()
   → Sets ticket status = TICKET_CLOSE
```

## Admin Notification Flow

```
When something requires admin attention:

$adminNotification = new AdminNotification();
$adminNotification->user_id = $user->id;       // Related user (if any)
$adminNotification->title = 'Description';      // Short title
$adminNotification->click_url = urlPath('admin.route.name', $id);  // Where to go
$adminNotification->save();
```

This appears in the admin topnav notification bell.

## Settings Access Flow

```
gs('key')
  → Cache::get('GeneralSetting')           ← Check cache first
  → If miss: GeneralSetting::first()       ← Query DB
  → Cache::put('GeneralSetting', $general) ← Store in cache
  → Return $general->$key

Cache is invalidated on save via GeneralSetting::boot() → Cache::forget('GeneralSetting')
```

## File Upload Flow

```
fileUploader($file, $location, $size, $old, $thumb, $filename)
  → Creates FileManager instance
  → Sets path, size, old filename, thumb settings
  → Calls upload()
    → makeDirectory() — creates dir if missing
    → removeFile() — deletes old file if exists
    → If image: Intervention Image resize + save
    → If file: move to directory
    → If thumb requested: create thumbnail version
  → Returns new filename
```
