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
\Stripe\Stripe::setApiKey($stripe_skey);
$items = array();
$items[] = array(
    'price_data' => [
        'currency' => strtolower($payment_currency),
        'product_data' => [
            'name' => 'Order #'.$orderid,
        ],
        'unit_amount' => (int) round($cart['total'] * 100),
    ],
    'quantity' => 1,
  );

$session = \Stripe\Checkout\Session::create([
    'mode' => 'payment',
    'line_items' => $items,
    'success_url' => $current_location.'/payment_callback/'.$payment_method['moduleid'].'?orderid=' . $orderid . '&key=' . $payment_key,
    'cancel_url' => $current_location.'/invoice/'.$orderid.'/cancelled',
]);

$payment_session = $session->id;
$db->query("UPDATE orders SET payment_session='".addslashes($payment_session)."' WHERE orderid='".$orderid."'");
$_SESSION['cart_saved'] = $_SESSION['cart'];
$_SESSION['cart'] = array();
func_remove_cart();
exit((string)$payment_session);