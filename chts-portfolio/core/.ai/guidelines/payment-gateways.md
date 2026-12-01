# Payment Gateways

Each gateway lives in `app/Http/Controllers/Gateway/<Name>/ProcessController.php`.

## Required surface

```php
namespace App\Http\Controllers\Gateway\<Name>;

use App\Lib\CurlRequest;
use App\Models\Deposit;
use Illuminate\Http\Request;

class ProcessController extends Controller
{
    public static function process($deposit): string   // returns JSON
    {
        $account = json_decode($deposit->gatewayCurrency()->gateway_parameter);
        // ... call gateway API via App\Lib\CurlRequest
        return json_encode(['redirect' => true, 'redirect_url' => $url]);
    }

    public function ipn(Request $request)               // IPN/webhook callback
    {
        $deposit = Deposit::where('btc_wallet', $request->paymentID)->first();
        // verify, update status to Status::PAYMENT_SUCCESS or Status::PAYMENT_REJECT, finalize
    }
}
```

## Conventions

- Credentials are read from `GatewayCurrency.gateway_parameter` (JSON-encoded). Never hardcode credentials in code.
- All outbound HTTP goes through `App\Lib\CurlRequest`. Do not import Guzzle directly into a gateway.
- IPN routes are named `ipn.<gateway-alias>` and registered as public webhook endpoints (no `auth` middleware).
- Read amounts and currency from the `$deposit` object — do not recompute from request input.
- Status transitions use `App\Constants\Status` constants (see status-constants guideline).
- After a successful finalize, dispatch the user notification via `notify($user, '<TEMPLATE_KEY>', $shortCodes)`.

## When adding a new gateway

1. Create `app/Http/Controllers/Gateway/<Name>/ProcessController.php` with `process()` and `ipn()`.
2. Register the IPN route under the `ipn.<alias>` name.
3. Add the gateway row in `gateways` and `gateway_currencies` (via admin UI seed, not migration).
4. Do not add new fields to the `deposits` table unless absolutely required. Store gateway-specific data in `deposit.detail` (cast `object`).
