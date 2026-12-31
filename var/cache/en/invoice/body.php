<?php 
/**
* SPA-Cart
* Copyright (c) Oleg Khorev
*
* Released under the MIT License.
* https://github.com/olegkhorev/php-spa-cart
*/
?>
<?php if (!$pdf_invoice) {?>
<?php if ($get['2'] == 'payment_error') {?>
There was an error processing your order. Please, try checkout again.
<br /><br />
<?php } ?>

<?php if ($get['2'] != 'print' && !$is_mail) {?>
<?php if ($userinfo['usertype'] == 'A' && $order['gift_card']) {?>
<b>Gift Card order: <?php echo $order['gift_card'];?></b><br /><br />
<?php } ?>
 <?php if ($get['2'] == 'success') {?>
<div class="checkout-success-message">Your order placed successfully.</div>
 <?php } else if ($get['2'] == 'failed') {?>
<div class="checkout-fail-message">We are unable to process your order.</div>
 <?php } ?>
<div class="print-invoice-button">
<a class="link-button" href="/invoice/<?php echo $order['orderid'];?>/print" target="_blank" onclick="javascript: return print_invoice($(this));">Print invoice</a> &nbsp; &nbsp; <a class="link-button" href="/invoice_pdf/<?php echo $order['orderid'];?>" target="_blank">Download PDF invoice</a>
<br /><br />
</div>
<?php } ?>
<?php } ?>
<div style="max-width: 870px; width: 100%; margin: 0 auto; background: #fff; padding: 10px; <?php if ($get['2'] != 'print' && !$is_mail) {?>border: 1px solid #ccc;<?php } ?>" class="invoice">
<h1 style="text-align: center;">Invoice</h1>

<table class="invoice-table" style="width: 100%; margin: 10px auto 10px auto;">
<tr>
 <td class="invoice-table-td-1" style="vertical-align: top; width: 50%;">
<h2 style="margin: 0; padding: 10px 0; text-align: center;">Order #<?php echo $order['orderid'];?> (<?php echo $order_statuses[$order['status']];?>)</h2>
<?php if ($order['status'] == '1' && strstr(strtolower($order['payment_method']), 'paypal')) {?>
<i>PayPal delivers the Paid status with delay</i>
<br /><br />
<?php } ?>
<div>
<?php echo date($datetime_format, $order['date']);; ?>
</div>
<?php if ($order['shipping_method']) {?>
<span style="text-align:right; float: none;" class="delivery-method"><?php if ($order['local_pickup']) {?>Local pickup:<?php if ($admin_display) {?> <?php echo $order['warehouse']['wcode'];?>,<?php } ?> <?php echo $order['warehouse']['title'];?> (<?php echo $order['warehouse']['address'];?>)<?php } else  { ?>Delivery method: <?php echo $order['shipping_method']['shipping'];?><?php if ($order['shipping_method']['shipping_time']) {?> (<?php echo $order['shipping_method']['shipping_time'];?>)<?php } ?><?php } ?></span><br />
<?php } ?>
<?php if ($order['payment_method']) {?>
Payment method: <?php echo $order['payment_method'];?><?php if ($order['payment_details']) {?> (<?php echo $order['payment_details'];?>)<?php } ?>
<?php } ?>
<?php if ($order['tracking']) {?>
<br />
Tracking number: <?php echo $order['tracking'];?>
<?php } ?>
<?php if ($order['tracking_url']) {?>
<br />
<a href="<?php echo $order['tracking_url'];?>" target="_blank">Track order</a>
<?php } ?>
 </td>
 <td class="invoice-table-td-2" style="vertical-align: top;">
<h2 style="margin: 0; padding: 10px 0; text-align: center;">Company information</h2>
<b><?php echo $config['Company']['company_name'];?></b><br />
<a href="<?php echo $https_location;?>" target="_blank" style="color: black; text-decoration: none;"><?php echo $https_location;?></a><br /><br />
<?php echo $config['Company']['location_address'];?>, <?php echo $config['Company']['location_city'];?><br />
<?php echo $config['Company']['location_zipcode'];?>, <?php echo $config['Company']['location_statename'];?><br />
<?php echo $config['Company']['location_countryname'];?><br />
<?php if ($config['Company']['company_phone']) {?>CALL US: <?php echo $config['Company']['company_phone'];?><br /><?php } ?>
<?php if ($config['Company']['company_phone_2']) {?>International: <?php echo $config['Company']['company_phone_2'];?><br /><?php } ?>
<?php if ($config['Company']['company_fax']) {?>Fax: <?php echo $config['Company']['company_fax'];?><br /><?php } ?>
<?php if ($config['Company']['orders_department']) {?>Email: <?php echo $config['Company']['orders_department'];?><?php } ?>
 </td>
</tr>
</table>
<table class="invoice-table" style="width: 100%; margin: 10px auto 10px auto;">
<tr>
 <td class="invoice-table-td-1" style="vertical-align: top; width: 50%;">
 <h2 style="margin: 0; padding: 10px 0; text-align: center;">Shipping address</h2>
<table style="width: 100%;">
<tr>
 <td><b>First name:</b></td>
 <td><?php echo $order['firstname'];?></td>
</tr>
<tr>
 <td><b>Last name:</b></td>
 <td><?php echo $order['lastname'];?></td>
</tr>
<tr>
 <td><b>Address:</b></td>
 <td><?php echo $order['address'];?></td>
</tr>
<tr>
 <td><b>City:</b></td>
 <td><?php echo $order['city'];?></td>
</tr>
<tr>
 <td><b>State:</b></td>
 <td><?php echo $order['statename'];?></td>
</tr>
<tr>
 <td><b>Country:</b></td>
 <td><?php echo $order['countryname'];?></td>
</tr>
<tr>
 <td><b>Zip/Postal code:</b></td>
 <td><?php echo $order['zipcode'];?></td>
</tr>
<tr>
 <td><b>Phone:</b></td>
 <td><?php echo $order['phone'];?></td>
</tr>
<tr>
 <td><b>E-mail:</b></td>
 <td><?php echo $order['email'];?></td>
</tr>
</table>

 </td>
 <td class="invoice-table-td-2" style="vertical-align: top;">
 <h2 style="margin: 0; padding: 10px 0; text-align: center;">Billing address</h2>
<table style="width: 100%;">
<tr>
 <td><b>First name:</b></td>
 <td><?php echo $order['b_firstname'];?></td>
</tr>
<tr>
 <td><b>Last name:</b></td>
 <td><?php echo $order['b_lastname'];?></td>
</tr>
<tr>
 <td><b>Address:</b></td>
 <td><?php echo $order['b_address'];?></td>
</tr>
<tr>
 <td><b>City:</b></td>
 <td><?php echo $order['b_city'];?></td>
</tr>
<tr>
 <td><b>State:</b></td>
 <td><?php echo $order['b_statename'];?></td>
</tr>
<tr>
 <td><b>Country:</b></td>
 <td><?php echo $order['b_countryname'];?></td>
</tr>
<tr>
 <td><b>Zip/Postal code:</b></td>
 <td><?php echo $order['b_zipcode'];?></td>
</tr>
<tr>
 <td><b>Phone:</b></td>
 <td><?php echo $order['b_phone'];?></td>
</tr>
</table>
 </td>
</tr>
</table>

<h3>Products</h3>
<table style="width: 100%;">
<?php foreach ($products as $v) {?>
<?php if ($admin_display) {?>
 <?php $url = '/admin/products/'.$v['productid'];; ?>
<?php } else  { ?>
 <?php $url = $v['cleanurl'] ? $v['cleanurl'] .'.html' : 'product/'.$v['productid'];; ?>
<?php } ?>
	<tr>
	 <td class="image hideonmobile" style="vertical-align: top; padding-right: 10px; min-width: 100px;" align="center"><a href="<?php echo $https_location;?>/<?php echo $url;?>" class="ajax_link">
<?php if ($v['variant_photo']) {?>
<?php $image = $v["variant_photo"]; $image['new_width'] = 100; $image['new_height'] = 100; include SITE_ROOT . "/includes/variant_image.php"; ?>
<?php } else if ($v['photo']) {?>
<?php $image = $v['photo']; $image['new_width'] = 100; $image['new_height'] = 100; include SITE_ROOT . "/includes/image.php"; ?>
<?php } ?>
	  </a></td>
	  <td style="<?php if ($pdf_invoice) {?>width: 60%;<?php } else  { ?>width: 100%;<?php } ?> vertical-align: top;">
<?php if ($v['gift_card']) {?>
<b>Gift Card</b>
<?php if ($order['gc_generated']) {?>
<?php if ($userinfo['id'] == $order['userid']) {?>
<br />
Gift Card key phrase: <?php echo $v['gift_card'];?>
<?php } ?>
<?php } ?>
<?php } else  { ?>
<a href="<?php echo $https_location;?>/<?php echo $url;?>" class="ajax_link" style="color: black; text-decoration: none;"><?php echo $v['name'];?></a>
<?php /* ?>
<?php if ($v['weight']) {?>
<br />
<small>Weight: <?php echo price_format($v['weight']).' <span class="weight-symbol">lbs</span>'; ?></small>
<?php } ?>
<?php */ ?>
<?php if ($v['product_options']) {?>
<hr />
<b>Selected options:</b><br />
<table style="width: 100%;">
 <?php foreach ($v['product_options'] as $o) {?>
<tr>
 <td style="vertical-align: top; width: 150px;"><?php if ($o['fullname']) {?><?php echo $o['fullname'];?><?php } else  { ?><?php echo $o['name'];?><?php } ?>:</td>
 <td><?php echo $o['option']['name'];?></td>
</tr>
 <?php } ?>
</table>
<?php } ?>
<?php } ?>
 </td>
<?php $product_subtotal = $v['price'] * $v['quantity'];; ?>
 <td style="<?php if ($pdf_invoice) {?>width: 25%;<?php } else  { ?>white-space: nowrap;<?php } ?> text-align: right; vertical-align: top;">
<?php if ($v['gift_card']) {?>
<?php echo '<span class="currency">'.currency_symbol().'</span>'.price_format_currency($v['price']); ?>
<?php } else  { ?>
<?php echo '<span class="currency">'.currency_symbol().'</span>'.price_format_currency($v['price']); ?> x <?php echo $v['quantity'];?> = <?php echo '<span class="currency">'.currency_symbol().'</span>'.price_format_currency($product_subtotal); ?>
<?php } ?>
 </td>
 <?php if ($admin_display && !$order['local_pickup'] && $warehouse_enabled) {?>
 <td style="white-space: nowrap;"><span class="update-whs" data-itemid="<?php echo $v['itemid'];?>">Update warehouses</span></td>
 <?php } ?>
	</tr>
 <?php } ?>
</table>

<?php if ($admin_display) {?>
<?php foreach ($products as $v) {?>
<div class="warehouses" id="warehouses-<?php echo $v['itemid'];?>" data-itemid="<?php echo $v['itemid'];?>">
Ordered amount: <?php echo $v['quantity'];?>
<form method="POST">
<input type="hidden" name="itemid" value="<?php echo $v['itemid'];?>" />
<div class="wh-list">
<table style="width: 100%;">
<tr>
 <th>Warehouse</th>
 <th>Qty</th>
</tr>
<?php foreach ($v['warehouses'] as $w) {?>
<tr>
 <td style="width: 100%;"><?php echo $w['wcode'];?></td>
 <td style="white-space: nowrap;"><input type="text" size="3" name="update_wh[<?php echo $v['itemid'];?>][<?php echo $w['wid'];?>]" value="<?php echo $w['spent'];?>" /> (<?php echo $w['avail'];?>)</td>
</tr>
<?php } ?>
</table>
</div>
<br />
<button class="save">Save</button>
<button type="button" class="cancel">Cancel</button>
</form>
</div>
<?php } ?>
<?php } ?>

<div style="text-align: right;">
<table style="width: 100%;">
<tr>
 <td style="width: 50%;"></td>
 <td style="text-align: right;">
<table class="subtotal" style="border-top: 1px solid black; border-collapse: collapse;" width="100%">
<tr>
 <td style="width: 250px; text-align: right;">Subtotal:</td>
 <td style="width: 70px; text-align: right;"><?php echo '<span class="currency">'.currency_symbol().'</span>'.price_format_currency($order['subtotal']); ?></td>
</tr>
<?php if ($order['coupon']) {?>
<?php if ($order['coupon']) {?>
<tr>
 <td style="text-align: right;">Coupon discount(<?php echo $order['coupon'];?>):</td>
 <td style="text-align: right;"><?php echo '<span class="currency">'.currency_symbol().'</span>'.price_format_currency($order['coupon_discount']); ?></td>
</tr>
<?php } ?>
<?php $discounted_subtotal = $order['subtotal'] - $order['coupon_discount'];; ?>
<tr>
 <td style="text-align: right;">Discounted subtotal:</td>
 <td style="width: 50px; text-align: right;"><?php echo '<span class="currency">'.currency_symbol().'</span>'.price_format_currency($discounted_subtotal); ?></td>
</tr>
<?php } ?>

<tr>
 <td style="text-align: right;">Shipping:</td>
 <td style="text-align: right;"><?php echo '<span class="currency">'.currency_symbol().'</span>'.price_format_currency($order['shipping']); ?></td>
</tr>
<?php if ($order['tax_details']['tax_name']) {?>
<tr class="totals">
 <td style="text-align: right;">Tax(<?php echo $order['tax_details']['tax_name'];?>):</td>
 <td style="text-align: right;"><?php echo '<span class="currency">'.currency_symbol().'</span>'.price_format_currency($order['tax']); ?></td>
</tr>
<?php } ?>
<?php if ($order['gc_discount'] > 0) {?>
<tr>
 <td style="text-align: right;">Gift Card:</td>
 <td style="text-align: right;"><?php echo '<span class="currency">'.currency_symbol().'</span>'.price_format_currency($order['gc_discount']); ?></td>
</tr>
<?php } ?>
<tr class="totals">
 <td style="text-align: right;">Total:</td>
 <td style="text-align: right;"><?php echo '<span class="currency">'.currency_symbol().'</span>'.price_format_currency($order['total']); ?></td>
</tr>
</table>
 </td>
</tr>
</table>
</div>

<?php if ($order['notes']) {?>
<br />
Comments:
<hr />
<?php echo $order['notes'];?>
<?php } ?>
<h2 style="padding: 20px 0; margin: 0; text-align: center;">Thank you for your ordering</h2>
</div>