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
<?php if ($login) {?>
<a href="/profile" onclick="javascript: return profile_popup(1);">Account</a>
<a href="/wishlist" class="wishlist-link">Wishlist</a>
<a href="/logout">Log out</a>
<a href="/gift_cards" class="ajax_link">Gift Cards</a>
<?php } else  { ?>
<a href="/login" onclick="javascript: return login_popup();">Login</a>
<a href="/register" onclick="javascript: return register_popup();">Register</a>
<a href="/login" onclick="javascript: return login_popup();">Wishlist</a>
<a href="/login" onclick="javascript: return login_popup();">Gift Cards</a>
<?php } ?>
<div>
<a class="parent-link no-ajax" href="/page/about.html">Modules</a>
<ul>
 <li><a class="ajax_link" href="<?php echo $current_location;?>/module/sample_page/sample_page">Custom module</a></li>
 <li><a class="no-ajax" href="<?php echo $current_location;?>/module/force_theme/simple_cart_theme">Simple design theme</a></li>
 <li><a class="no-ajax" href="<?php echo $current_location;?>/module/force_theme/sample_theme">Custom theme</a></li>
 <li><a class="no-ajax" href="<?php echo $current_location;?>/module/force_theme/christmas_theme">Christmas theme</a></li>
 <li><a class="no-ajax" href="<?php echo $current_location;?>/module/force_theme/default">Default theme</a></li>
</ul>
</div>
</div>

</div>


<div class="header desktop_head">
<?php if ($bot || (stripos($_SERVER['HTTP_USER_AGENT'], 'Safari') !== false && !preg_match('/Chrome|Chromium|Edg|OPR|Android/i', $_SERVER['HTTP_USER_AGENT']))) {?>
<a href="/" class="logo-link"><img src="/images/logo_bot.svg" alt="" /></a>
<?php } else  { ?>
<a href="/" class="logo-link"><svg><use xlink:href="/images/logo.svg"></use></svg></a>
<?php } ?>
<div class="menu-container">
<ul id="menu">
<?php if ($categories_top_menu) {?>
 <?php foreach ($categories_top_menu as $k=>$v) {?>
 <li id="menu-<?php echo $v['categoryid'];?>" class="<?php if ($v['subcategories']) {?>with-drop-down <?php } ?><?php if ($v['categoryid'] == $parentid) {?> active<?php } ?>"><a class="parent-link" href="<?php echo $current_location;?>/<?php if ($v['cleanurl']) {?><?php echo $v['cleanurl'];?><?php } else  { ?><?php echo $v['categoryid'];?><?php } ?>"><?php echo $v['title'];?></a>
  <?php if ($v['subcategories']) {?>
  <ul>
   <?php foreach ($v['subcategories'] as $s) {?>
   <li><a href="<?php echo $current_location;?>/<?php if ($s['cleanurl']) {?><?php echo $s['cleanurl'];?><?php } else  { ?><?php echo $s['categoryid'];?><?php } ?>"><?php echo $s['title'];?></a>
	<?php if ($s['subcategories']) {?><div>
	 <?php foreach ($s['subcategories'] as $s2) {?>
<a href="<?php echo $current_location;?>/<?php if ($s2['cleanurl']) {?><?php echo $s2['cleanurl'];?><?php } else  { ?><?php echo $s2['categoryid'];?><?php } ?>"><?php echo $s2['title'];?></a>
	 <?php } ?>
	 </div>
	<?php } ?>
   </li>
   <?php } ?>
  </ul>
  <?php } ?>
 </li>
 <?php } ?>
<?php } ?>
  <li class="search-dd"><button><svg><use xlink:href="/images/sprite.svg#search"></use></svg></button>
  </li>
</ul>
</div>

<div class="menu_right_part">
<div class="mrp-row mrp-row-cart">
<div id="minicart">
<?php echo $minicart;?>
</div>
</div>

</div>
</div>

<div id="head_mobile">
<div id="minicart-mobile">
<?php echo $minicart;?>
</div>

<div class="navigation-toggle"><div class="toggle-box"><div class="toggle-inner"></div></div></div>


<a href="/" class="logo-link"><img src="/images/logo_new.png" alt="" /></a>

<form method="POST" action="/search" class="searchform searchform_mobile">
<div class="search">
<input type="text" name="substring" value="<?php if ($substring) {?><?php echo escape($substring, 2);; ?><?php } ?>" placeholder="Search" autocomplete="off" />
<button type="submit"><svg><use xlink:href="/images/sprite.svg#search"></use></svg></button>
</div>
</form>

</div>

