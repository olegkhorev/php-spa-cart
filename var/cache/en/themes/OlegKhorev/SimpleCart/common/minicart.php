<?php 
/**
* SPA-Cart
* Copyright (c) Oleg Khorev
*
* Released under the MIT License.
* https://github.com/olegkhorev/php-spa-cart
*/
?>
<a href="<?php echo $current_location;?>/cart" class="cart-link">Cart: <?php if ($cart && $cart['products']) {?><?php echo count($cart['products']);; ?><?php } else  { ?>0<?php } ?></a>
