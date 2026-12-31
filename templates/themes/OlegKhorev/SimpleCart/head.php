<?php
/**
* SPA-Cart
* Copyright (c) Oleg Khorev
*
* Released under the MIT License.
* https://github.com/olegkhorev/php-spa-cart
*/
?>
<div class="head-line">

<div class="head-line-links">
{if $login}
<a href="/profile" onclick="javascript: return profile_popup(1);">{lng[Account]}</a>
<a href="/wishlist" class="wishlist-link">{lng[Wishlist]}</a>
<a href="/logout">{lng[Log out]}</a>
<a href="/gift_cards" class="ajax_link">{lng[Gift Cards]}</a>
{else}
<a href="/login" onclick="javascript: return login_popup();">{lng[Login]}</a>
<a href="/register" onclick="javascript: return register_popup();">{lng[Register]}</a>
<a href="/login" onclick="javascript: return login_popup();">{lng[Wishlist]}</a>
<a href="/login" onclick="javascript: return login_popup();">{lng[Gift Cards]}</a>
{/if}
<div>
<a class="parent-link no-ajax" href="/page/about.html">{lng[Modules]}</a>
<ul>
 <li><a class="ajax_link" href="{$current_location}/module/sample_page/sample_page">Custom module</a></li>
 <li><a class="no-ajax" href="{$current_location}/module/force_theme/simple_cart_theme">Simple design theme</a></li>
 <li><a class="no-ajax" href="{$current_location}/module/force_theme/sample_theme">Custom theme</a></li>
 <li><a class="no-ajax" href="{$current_location}/module/force_theme/christmas_theme">Christmas theme</a></li>
 <li><a class="no-ajax" href="{$current_location}/module/force_theme/default">Default theme</a></li>
</ul>
</div>
</div>

</div>


<div class="header desktop_head">
{if $bot || (stripos($_SERVER['HTTP_USER_AGENT'], 'Safari') !== false && !preg_match('/Chrome|Chromium|Edg|OPR|Android/i', $_SERVER['HTTP_USER_AGENT']))}
<a href="/" class="logo-link"><img src="/images/logo_bot.svg" alt="" /></a>
{else}
<a href="/" class="logo-link"><svg><use xlink:href="/images/logo.svg"></use></svg></a>
{/if}
<div class="menu-container">
<ul id="menu">
{if $categories_top_menu}
 {foreach $categories_top_menu as $k=>$v}
 <li id="menu-{$v['categoryid']}" class="{if $v['subcategories']}with-drop-down {/if}{if $v['categoryid'] == $parentid} active{/if}"><a class="parent-link" href="{$current_location}/{if $v['cleanurl']}{$v['cleanurl']}{else}{$v['categoryid']}{/if}">{$v['title']}</a>
  {if $v['subcategories']}
  <ul>
   {foreach $v['subcategories'] as $s}
   <li><a href="{$current_location}/{if $s['cleanurl']}{$s['cleanurl']}{else}{$s['categoryid']}{/if}">{$s['title']}</a>
	{if $s['subcategories']}<div>
	 {foreach $s['subcategories'] as $s2}
<a href="{$current_location}/{if $s2['cleanurl']}{$s2['cleanurl']}{else}{$s2['categoryid']}{/if}">{$s2['title']}</a>
	 {/foreach}
	 </div>
	{/if}
   </li>
   {/foreach}
  </ul>
  {/if}
 </li>
 {/foreach}
{/if}
  <li class="search-dd"><button><svg><use xlink:href="/images/sprite.svg#search"></use></svg></button>
  </li>
</ul>
</div>

<div class="menu_right_part">
<div class="mrp-row mrp-row-cart">
<div id="minicart">
{$minicart}
</div>
</div>

</div>
</div>

<div id="head_mobile">
<div id="minicart-mobile">
{$minicart}
</div>

<div class="navigation-toggle"><div class="toggle-box"><div class="toggle-inner"></div></div></div>


<a href="/" class="logo-link"><img src="/images/logo_new.png" alt="" /></a>

<form method="POST" action="/search" class="searchform searchform_mobile">
<div class="search">
<input type="text" name="substring" value="{if $substring}{php echo escape($substring, 2);}{/if}" placeholder="{lng[Search|escape]}" autocomplete="off" />
<button type="submit"><svg><use xlink:href="/images/sprite.svg#search"></use></svg></button>
</div>
</form>

</div>

