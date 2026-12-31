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
{if $config['Visual']['visual_language'] == 'Y' && $languages}
<div class="language_select mobile_languages_select">
{lng[Language]}:
<select aria-label="{lng[Language]}">
{foreach $languages as $c}
<option value="{$c['id']}"{if $current_language['id'] == $c['id'] || (!$current_language['id'] && $c['main'])} selected{/if}>{$c['name']}</option>
{/foreach}
</select>
</div>
{/if}

{if $config['Visual']['visual_currency'] == 'Y' && $currencies}
<div class="currency_select mobile_currency_select">
{lng[Currency]}:
<select aria-label="{lng[Currency]}">
{foreach $currencies as $c}
<option value="{$c['id']}"{if $current_currency['id'] == $c['id'] || (!$current_currency['id'] && $c['main'])} selected{/if}>{$c['code']}</option>
{/foreach}
</select>
</div>
{/if}

{if ($config['Visual']['visual_language'] == 'Y' && $languages) || ($currencies && $config['Visual']['visual_currency'] == 'Y')}
<div class="clear"></div>
<hr />
{/if}


{if $login}
<a href="/profile" class="ajax_link">{lng[Account]}</a>
<a href="/profile/orders" class="ajax_link">{lng[Orders history]}</a>
<a href="/wishlist" class="ajax_link mobile_wishlist_link">{lng[Wishlist]}</a>
<a href="/gift_cards" class="ajax_link">{lng[Gift Cards]}</a>
<a href="/logout">{lng[Logout]}</a>
{else}
<a href="/login" class="ajax_link">{lng[Login]}</a>
<a href="/register" class="ajax_link">{lng[Register]}</a>
<a href="/login" class="ajax_link">{lng[Wishlist]}</a>
<a href="/login" class="ajax_link">{lng[Gift Cards]}</a>
{/if}
<hr />
<?php $categories_menu = $categories_top_menu; ?>
{foreach $categories_menu as $k=>$v}
<?php echo '<a class="ajax_link root-link" href="/' .
    ($v["cleanurl"] ? $v["cleanurl"] : $v["categoryid"]) .
    '">' .
    $v["title"] .
    "</a>"; ?>
{/foreach}
<hr />
<a class="ajax_link" href="{$current_location}/brands">{lng[Brands]}</a>
<a class="ajax_link" href="{$current_location}/news">{lng[News]}</a>
<a class="ajax_link" href="{$current_location}/blog">{lng[Blog]}</a>
<a class="ajax_link" href="/page/about-us.html">{lng[About us]}</a>
<a class="ajax_link" href="{if $config['Tickets']['use_tickets']}/support_desk{else}/help{/if}">{lng[Contact]}</a>
</div>
</div>