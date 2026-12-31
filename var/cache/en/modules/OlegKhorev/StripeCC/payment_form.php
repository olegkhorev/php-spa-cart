<?php 
/**
* SPA-Cart
* Copyright (c) Oleg Khorev
*
* Released under the MIT License.
* https://github.com/olegkhorev/php-spa-cart
*/
?>
<script>
stripe_key = '<?php echo $payment_method['param2'];?>';
</script>
<?php 
$stripe_skey = $payment_method['param1'];
\Stripe\Stripe::setApiKey($stripe_skey);
$paymentIntent = \Stripe\PaymentIntent::create([
  'amount'	=> round($cart['total'] * 100),
  'currency'	=> strtolower($payment_currency)
], []);

$clientSecret = $paymentIntent->client_secret;
?>
<?php if ($clientSecret) {?>
  <input type="hidden" name="stripe_token" id="stripe_token" />
  <div id="cc-info-stripe" secret="<?php echo $clientSecret;?>">
<table cellspacing="0" cellpadding="0">
<tr>
 <td colspan="2">
    <label>Card number *</label>
    <div style="height: 30px;" id="card_number"></div>
 </td>
</tr>
<tr>
 <td><label>Expiry Date *</label>
      <div style="width: 115px; height: 30px;"  id="ex_date">
 </td>
 <td><label>CVV *</label>
  <div style="width: 115px; height: 30px;" id="cv_code"></div>
 </td>
</tr>
</table>
</div>
<?php } ?>