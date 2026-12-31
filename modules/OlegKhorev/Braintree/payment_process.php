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
if ($payment_method['param1'] && $payment_method['param2'] && $payment_method['param3']) {
  if ($payment_method['live']) {
      Braintree_Configuration::environment('production');
  } else {
      Braintree_Configuration::environment('sandbox');
  }

  Braintree_Configuration::merchantId($payment_method['param1']);
  Braintree_Configuration::publicKey($payment_method['param2']);
  Braintree_Configuration::privateKey($payment_method['param3']);

  $nonce = $_POST["payment_method_nonce"];
  $result = Braintree\Transaction::sale([
      'amount' => round($cart['total'], 2),
      'paymentMethodNonce' => $nonce,
      'options' => [
          'submitForSettlement' => true
      ],
      'shipping'	=> [
          'firstName'			=> mb_substr($firstname, 0, 32, 'utf-8'),
          'lastName'			=> mb_substr($lastname, 0, 32, 'utf-8'),
          'locality'			=> $city,
          'region'		  	=> $state,
          'countryName'		=> $country,
          'postalCode'		=> $zipcode,
          'streetAddress'	=> $address,
      ],
      'billing'	=> [
          'firstName'			=> mb_substr($b_firstname, 0, 32, 'utf-8'),
          'lastName'			=> mb_substr($b_lastname, 0, 32, 'utf-8'),
          'locality'			=> $b_city,
          'region'			  => $b_state,
          'countryName'		=> $b_country,
          'postalCode'		=> $b_zipcode,
          'streetAddress'	=> $b_address,
      ],
      'customer'	=> [
          'firstName'			=> mb_substr($b_firstname, 0, 32, 'utf-8'),
          'lastName'			=> mb_substr($b_lastname, 0, 32, 'utf-8'),
          'email'				  => $email,
          'phone'				  => $b_phone,
      ],
      'taxAmount'	=> round($cart['tax'], 2)
  ]);

  if ($result->success) {
      $payment_processed = 1;
      $transaction = $result->transaction;
      $transaction_id = $transaction->id;
  } else {
      exit('StripeError');
  }
}