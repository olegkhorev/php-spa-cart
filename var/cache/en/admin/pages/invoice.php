<?php 
/**
* SPA-Cart
* Copyright (c) Oleg Khorev
*
* Released under the MIT License.
* https://github.com/olegkhorev/php-spa-cart
*/
?>
<table class="invoice-top-box table-w-1000">
<tr>
 <td class="td-w-50pct">
<h1>Shipping info</h1>
<br />
<form method="POST">
<input type="text" name="tracking" placeholder="Tracking number" value="<?php echo escape($order['tracking'], 2); ?>" />
<br /><br />
<input type="text" name="tracking_url" placeholder="Tracking URL" value="<?php echo escape($order['tracking_url'], 2); ?>" />
<br />
<br />
<button type="submit">Save</button>
</form>
 </td>
 <td>
<h1>Order #<?php  echo $order["orderid"]; ?></h1>
<div class="order-invoice-right">
<select id="status">
<?php  foreach ($order_statuses as $k => $v) {
    echo '<option value="' .
        $k .
        '"' .
        ($k == $order["status"] ? " selected" : "") .
        ">" .
        $v .
        "</option>";
} ?>
</select>
<button onclick="javascript: self.location='/admin/invoice/<?php  echo $order[
    "orderid"
]; ?>/status/'+$('#status').val();">Save</button>
</div>
<small>Chagned status will be sent to customer</small>
<br /
<div>Order date: <?php  echo date(
    $datetime_format,
    $order["date"],
); ?></div>
<div class="clear"></div>
<?php if ($order['transaction_id']) {?>
<br />
Transaction #: <?php echo $order['transaction_id'];?>
<br />
<?php } ?>
<?php if ($order['payment_indent']) {?>
<br />
Payment Indent: <?php echo $order['payment_indent'];?>
<br />
<?php } ?>

<?php if ($order['payment_data']) {?>
<br />
Payment data: <?php echo $order['payment_data'];?>
<br />
<?php } ?>

 </td>
</tr>
</table>
<br /><br />
<?php get_template_contents("invoice/body.php", false, true); include SITE_ROOT."/var/cache/en/invoice/body.php";?>
