# ShujaaPay PHP SDK

Official PHP SDK for the ShujaaPay B2B payments API.

## Installation
Add composer package or require the files.

## Usage

```php
<?php
require 'vendor/autoload.php';

use ShujaaPay\ShujaaPayClient;

$shujaapay = new ShujaaPayClient('sk_live_...');
$session = $shujaapay->createCheckoutSession(45.00, 'USD', 'alice@example.com', 'https://yourshop.com/callback');
echo "Checkout URL: " . $session["checkoutUrl"];
?>
```
