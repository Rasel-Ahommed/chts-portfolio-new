# 17 â€” Process Controller Style

## Goal

Gateway `ProcessController` files should stay small, readable, and consistent with the existing payment controllers in this codebase.

## Canonical Pattern

Most gateway controllers in `app/Http/Controllers/Gateway/` follow this shape:

```php
class ProcessController extends Controller
{
    public static function process($deposit)
    {
        // build request / redirect payload
    }

    public function ipn(Request $request)
    {
        // verify callback / webhook
        // finalize deposit
    }
}
```

## Rules

1. Keep the file minimal.
2. Prefer only `process()` and `ipn()` unless another method already exists in a nearby gateway controller.
3. Do not split logic into many private helper methods.
4. Keep gateway-specific logic inline when it is only used once.
5. Match the structure of nearby controllers like `Payeer`, `Paystack`, `Stripe`, `Mollie`, `Aamarpay`, `Checkout`, and `BTCPay`.
6. Use simple variable names and straightforward condition checks.
7. Avoid extra abstraction, service classes, or wrapper methods for one-off gateway work.
8. Keep the flow easy to scan from top to bottom.

## Writing Style

- Build the outgoing request in `process()`.
- Handle the callback or webhook in `ipn()`.
- Call `PaymentController::userDataUpdate($deposit)` once the payment is confirmed.
- Use the existing helper functions and the same response style as the other gateway files.
- If a helper becomes necessary, keep it tiny and only introduce it when the same logic is repeated in multiple places.

## Good Example

```php
public static function process($deposit)
{
    $gatewayAcc = json_decode($deposit->gatewayCurrency()->gateway_parameter);

    $send['val'] = [
        'trx' => $deposit->trx,
        'amount' => $deposit->final_amount,
    ];
    $send['view'] = 'payment.redirect';
    $send['method'] = 'post';
    $send['url'] = route('ipn.' . $deposit->gateway->alias);

    return json_encode($send);
}
```

## Avoid

- Breaking one gateway flow into many small private methods.
- Moving simple payment logic into a service class.
- Adding abstraction before the file actually needs it.
- Making the controller harder to read than the existing gateway controllers.

## Default Expectation

When adding a new gateway:

1. Put request creation in `process()`.
2. Put callback verification in `ipn()`.
3. Finish the deposit with `PaymentController::userDataUpdate($deposit)`.
4. Keep the controller simple and aligned with the surrounding style.
