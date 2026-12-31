<?php
/**
* SPA-Cart
* Copyright (c) Oleg Khorev
*
* Released under the MIT License.
* https://github.com/olegkhorev/php-spa-cart
*/
?>
<div class="responsive-columns products"{if $tag_id} id="{$tag_id}"{/if}>
{foreach $products as $v}
<div class="res-item">
<div class="res-zoom">
</div>
<div class="photo">
{if $v['list_price'] > $v['price']}
<span class="discount">
{php}
$percent = (($v['list_price'] - $v['price'])*100) / $v['list_price'];
echo '-'.round($percent).'%';
{/php}
</span>
{/if}

<span class="save2wl" onclick="javascript: return {if $login}add_wishlist({$v['productid']});{else}login_popup('W');{/if}"><svg><use xlink:href="/images/sprite.svg#favorite"></use></svg></span>

<a class="ajax_link"{*{if $device != 'mobile'} title="Move product to cart to add it"{/if}*} href="{$current_location}/{if $v['cleanurl']}{$v['cleanurl']}.html{else}product/{$v['productid']}{/if}" aria-label="{lng[View product]}">
{if $v['photo']}
{product_image image=`$v['photo']` class=`"product-image"` id=`"pid-".$v["productid"]` new_width=234 new_height=200 center=1}
{/if}
</a>
</div>
 <div class="res-name"><a class="ajax_link" href="{$current_location}/{if $v['cleanurl']}{$v['cleanurl']}.html{else}product/{$v['productid']}{/if}">{$v['name']}</a></div>
 <div class="res-price">
 {price $v['price']}
{if $v['list_price']}<s>{price $v['list_price']}</s>{/if}
 </div>
 <div class="res-rating">
 <div class="rating-votes"><div style="width: {php func_average_rating($v)}%;"></div></div>
 </div>
 <div class="res-buttons">
{if $v['avail'] > 0}
<button data-id="pid{$v['productid']}">{lng[Add to cart]}<span><svg><use xlink:href="/images/sprite.svg#cart"></use></svg></span></button>
{else}
<div class="out-of-stock">
Out of stock
</div>
{/if}
 </div>
</div>
{/foreach}
</div>
<div class="clear"></div>
