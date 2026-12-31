<?php
/**
* SPA-Cart
* Copyright (c) Oleg Khorev
*
* Released under the MIT License.
* https://github.com/olegkhorev/php-spa-cart
*/
?>
<?php
$stripe_skey = $payment_method['param1'];
if ($cart['total']) {
  \Stripe\Stripe::setApiKey($stripe_skey);
  $intent = \Stripe\PaymentIntent::retrieve(
    $_POST['stripe_token']
  );

  if ($intent->status == 'succeeded' || !$cart['total']) {
    $payment_processed = 1;
    $payment_data_key = $_POST['stripe_token'];
    if ($cart['total'])
      $transaction_id = $intent['charges']['data'][0]->balance_transaction;
    else
      $transaction_id = '';
  } else
    exit('E|We have an error processing your credit card.');
}
