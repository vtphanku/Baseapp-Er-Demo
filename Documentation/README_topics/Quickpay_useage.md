------------------------------------------------------------
Quickpay Usage
------------------------------------------------------------

###### DV: @version 1.0.0_060_ac7e0c1_2022-07-07_10:56:42

### Version: @tag 2.0.0.A

#### Author: [Joseph Pahl]

Quickpay, also known as the Nelnet Commerce Manager, is provided by the Bursar's Office for processing payment methods.
A payment account must be first established by Bursar's Office before the Quickpay library can be used to process
payments. [Becky Ford] is the person to contact in the Bursar's Office to have a payment account to be established.

Notes about the Virginia Tech Quickpay service:

- The Quickpay service for Virginia Tech has two modes: testing and production.
- Payment account may have to be reestablished if the application in which Quickpay is leveraged become idle for too
  long.
- The Quickpay library requires an order type and a secret key from the Virginia Tech Bursar's office for the library to
  be used.

### How to use the Quickpay library

1) Create a Quickpay configuration class that extends `App\Config\Abstracted\Quickpay`. It is recommended to call the
   created Quickpay configuration class `Quickpay`.
2) The Quickpay configuration class created at minimum must declare and populate the following class properties.
   See [Quickpay Abstracted Configuration](../../CIDSAF/app/Config/Abstracted/Quickpay.php) for more information.

```php
/** @var string Defines the order type. */
protected string $orderType = 'TheOrderType';
/** @var string Defines the testing mode secret key. */
protected string $secretKeyTesting = 'TheTestingSecretKey';    
/** @var string Defines the production mode secret key. */
protected string $secretKeyProduction = 'TheProductionSecretKey';
/** @var string Defines the Quickpay URL to be used in production mode. */    
protected string $redirectURL = 'http://TheURLQuickpayWillReturnTheUserToUponSuccessfulTransaction';
```

3) Add the following `use` statements to the controller where the application will need to generate a Quickpay URL for
   payment processing.

```php
use App\Config\Abstracted\Quickpay as QuickpayAbstracted;
use Config\Quickpay as QuickpayConfiguration;
use App\Libraries\QuickPay;
```

4) Add the following code, to instantiate the Quickpay library, to a controller where the application will need to
   generate a Quickpay URL for payment processing.

```php
$quickpay = new QuickPay(new QuickpayConfiguration(QuickpayAbstracted::MODE_TESTING));
```

5) Use the instantiated Quickpay library to generate a Quickpay URL for payment processing. **Note:** The generated
   Quickpay URLs are only good for 5 minutes after generation.

```php
$orderNumber = 1;
$amount = 99.99;
$customerName = "Bob Smith";
$quickpayPaymentURL = $quickpay->generateQuickpayURL($orderNumber, $amount, $customerName);
```

### Quickpay production and testing modes

The Quickpay library can be switched between production and testing mode by instantiating a Quickpay configuration
object, that extends `App\Config\Abstracted\Quickpay`, with an argument
of `App\Config\Abstracted\Quickpay::MODE_PRODUCTION` or `App\Config\Abstracted\Quickpay::MODE_TESTING`.

The logic that leverages the Quickpay library should be heavily tested in while the library is configured for testing
mode before switching the mode to production.

Note: The redirect URL that is set within the application must be whitelisted by [Becky Ford] before Quickpay will
function correctly.

The steps that must be performed to set the Quickpay library into production mode.
1) The application must be set up and configured on a server.
2) The redirect URL, both for testing and production modes, must be whitelisted in Quickpay.
3) The Quickpay configuration must be set into production mode.
4) When ready to move into production [Becky Ford] must be contacted to notify her that the application is ready for testing in production mode.
5) Becky will then conduct a test with a real credit card and report any issues identified.

### Quickpay credit card testing information

Quickpay provides a testing mode URL within their service. Then Quickpay testing URL will be used when the Quickpay
configuration object is instantiated an argument of `App\Config\Abstracted\Quickpay::MODE_TESTING`.

See the [Quickpay Commerce Manager] documentation for more information.

Use the following credit card information to test the Quickpay transaction system while in testing mode.

| Card Type        | Card Number      | Expiration Date               | CVV Values |
|------------------|------------------|-------------------------------|------------|
| Visa             | 4111111111111111 | Any MM/YYYY combo after today | 999        |
| MasterCard       | 5454545454545454 | Any MM/YYYY combo after today | 998        |
| American Express | 378282246310005  | Any MM/YYYY combo after today | 9997       |
| Discover         | 6011111111111117 | Any MM/YYYY combo after today | 996        |

| Here is payment logic to generate the following results for credit card transactions. |
|---------------------------------------------------------------------------------------|
| Success: All amounts that do not match the patterns below.                            |
| Decline: Any amount that ends in .11 ($1.11, 20.11, 1000.11)                          |
| Error: Any amount that ends in .21 ($1.21, 20.21, 1000.21)                            |
| Unknown: Any amount that ends in .31 ($1.31, 20.31, 1000.31)                          |


[//]: # (http://stackoverflow.com/questions/4823468/store-comments-in-markdown-syntax)

[Quickpay Commerce Manager]: documents/Quickpay_commerce_manager.pdf

[Becky Ford]: <huffmanb@vt.edu>

[Joseph Pahl]: <phanku@vt.edu>