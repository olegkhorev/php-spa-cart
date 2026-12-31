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
func_setcookie('remember_paypal_redirect_id', $orderid);
$payment_method = $db->row("SELECT * FROM payment_methods WHERE paymentid=8");
$paypal_email = $payment_method['param1'];
if ($payment_method['live']) {
    $url = 'https://www.paypal.com/cgi-bin/webscr';
} else {
    $url = 'https://www.sandbox.paypal.com/cgi-bin/webscr';
}
?>
<form action="<?php echo $url; ?>" method="post" name="paypalform" style="display: none;">
<input name="business" type="hidden" value="<?php echo $paypal_email; ?>">
<!--  <input type="hidden" name="business" value="EMAIL">-->
<input type="text" name="amount" value="<?php echo price_format($cart['total']); ?>" />
<br>
<input name="currency_code" type="hidden" value="<?php echo strtoupper($payment_currency); ?>">
<input name="cancel_return" type="hidden" value="<?php echo $current_location; ?>/invoice/<?php echo $orderid; ?>/cancelled">
<input name="notify_url" type="hidden" value="<?php echo $current_location; ?>/payment_callback/<?php $payment_method['moduleid'] ?>'?orderid=' . $orderid . '&key=' . $payment_key">
<input name="return" type="hidden" value="<?php echo $current_location; ?>/invoice/<?php echo $orderid; ?>/success">
<input name="cmd" type="hidden" value="_xclick">
<input name="item_name" type="hidden" value="Order payment">
<input type="hidden" name="no_shipping" value="1">
<input name="lc" type="hidden" value="EN">
<input name="rm" type="hidden" value="2">
<input name="bn" type="hidden" value="PP-BuyNowBF">
<input type="image" src="https://www.paypalobjects.com/en_US/CH/i/btn/btn_buynowCC_LG.gif" border="0" name="submit" alt="PayPal - The safer, easier way to pay online!">
<img alt="" border="0" src="https://www.paypalobjects.com/fr_FR/i/scr/pixel.gif" width="1" height="1">
</form>
<?php
$_SESSION['cart_saved'] = $_SESSION['cart'];
$_SESSION['cart'] = array();
func_remove_cart();
exit;