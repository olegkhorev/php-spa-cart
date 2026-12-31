<?php 
/**
* SPA-Cart
* Copyright (c) Oleg Khorev
*
* Released under the MIT License.
* https://github.com/olegkhorev/php-spa-cart
*/
?>
<div id="left_menu">
<div class="mobile-menu-links">
<?php if ($config['Visual']['visual_language'] == 'Y' && $languages) {?>
<div class="language_select mobile_languages_select">
Language:
<select aria-label="Language">
<?php foreach ($languages as $c) {?>
<option value="<?php echo $c['id'];?>"<?php if ($current_language['id'] == $c['id'] || (!$current_language['id'] && $c['main'])) {?> selected<?php } ?>><?php echo $c['name'];?></option>
<?php } ?>
</select>
</div>
<?php } ?>

<?php if ($config['Visual']['visual_currency'] == 'Y' && $currencies) {?>
<div class="currency_select mobile_currency_select">
Currency:
<select aria-label="Currency">
<?php foreach ($currencies as $c) {?>
<option value="<?php echo $c['id'];?>"<?php if ($current_currency['id'] == $c['id'] || (!$current_currency['id'] && $c['main'])) {?> selected<?php } ?>><?php echo $c['code'];?></option>
<?php } ?>
</select>
</div>
<?php } ?>

<?php if (($config['Visual']['visual_language'] == 'Y' && $languages) || ($currencies && $config['Visual']['visual_currency'] == 'Y')) {?>
<div class="clear"></div>
<hr />
<?php } ?>


<?php if ($login) {?>
<a href="/profile" class="ajax_link">Account</a>
<a href="/profile/orders" class="ajax_link">Orders history</a>
<a href="/wishlist" class="ajax_link mobile_wishlist_link">Wishlist</a>
<a href="/gift_cards" class="ajax_link">Gift Cards</a>
<a href="/logout">Logout</a>
<?php } else  { ?>
<a href="/login" class="ajax_link">Login</a>
<a href="/register" class="ajax_link">Register</a>
<a href="/login" class="ajax_link">Wishlist</a>
<a href="/login" class="ajax_link">Gift Cards</a>
<?php } ?>
<hr />
<?php  $categories_menu = $categories_top_menu; ?>
<?php foreach ($categories_menu as $k=>$v) {?>
<?php  echo '<a class="ajax_link root-link" href="/' .
    ($v["cleanurl"] ? $v["cleanurl"] : $v["categoryid"]) .
    '">' .
    $v["title"] .
    "</a>"; ?>
<?php } ?>
<hr />
<a class="ajax_link" href="<?php echo $current_location;?>/brands">Brands</a>
<a class="ajax_link" href="<?php echo $current_location;?>/news">News</a>
<a class="ajax_link" href="<?php echo $current_location;?>/blog">Blog</a>
<a class="ajax_link" href="/page/about-us.html">About us</a>
<a class="ajax_link" href="<?php if ($config['Tickets']['use_tickets']) {?>/support_desk<?php } else  { ?>/help<?php } ?>">Contact</a>
</div>
</div>