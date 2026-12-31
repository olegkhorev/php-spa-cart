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
func_load('cart', 'product', 'order');
$module = $db->row("SELECT * FROM modules WHERE moduleid='".$get['1']."'");
$payment_method = $db->row("SELECT * FROM payment_methods WHERE moduleid='".addslashes($module['moduleid'])."' AND enabled='1'");
if ($payment_method) {
    include SITE_ROOT . '/modules/' . $module['author'] . '/' . $module['module'] . '/payment_callback.php';
}

redirect('invoice/'.$_GET['orderid'].'/success');