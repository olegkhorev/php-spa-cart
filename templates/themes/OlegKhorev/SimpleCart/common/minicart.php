<?php
/**
* SPA-Cart
* Copyright (c) Oleg Khorev
*
* Released under the MIT License.
* https://github.com/olegkhorev/php-spa-cart
*/
?>
<a href="{$current_location}/cart" class="cart-link">Cart: {if $cart && $cart['products']}{php echo count($cart['products']);}{else}0{/if}</a>
