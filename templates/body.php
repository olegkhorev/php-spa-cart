<?php
/**
* SPA-Cart
* Copyright (c) Oleg Khorev
*
* Released under the MIT License.
* https://github.com/olegkhorev/php-spa-cart
*/
?><!DOCTYPE html>
<html lang="en" class="area-c">
<head>
<meta charset="utf-8" />
{*
<meta name="keywords" content="<?php if (
    $get["0"] == "home" &&
    lng("Homepage meta keywords")
) {
    echo lng("Homepage meta keywords");
} elseif ($product["meta_keywords"]) {
    echo $product["meta_keywords"];
} elseif ($category["meta_keywords"]) {
    echo $category["meta_keywords"];
} elseif ($static_page["meta_keywords"]) {
    echo $static_page["meta_keywords"];
} elseif ($blog["meta_keywords"]) {
    echo $blog["meta_keywords"];
} elseif ($brand["meta_keywords"]) {
    echo $brand["meta_keywords"];
} else {
    echo "";
} ?>">
*}
<meta name="description" content="<?php if (
    $get["0"] == "home" &&
    lng("Homepage meta description")
) {
    echo lng("Homepage meta description");
} elseif ($product["meta_description"]) {
    echo $product["meta_description"];
} elseif ($category["meta_description"]) {
    echo $category["meta_description"];
} elseif ($static_page["meta_description"]) {
    echo $static_page["meta_description"];
} elseif ($blog["meta_description"]) {
    echo $blog["meta_description"];
} elseif ($brand["meta_description"]) {
    echo $brand["meta_description"];
} else {
    echo "";
} ?>">
<meta name="robots" content="ALL">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link rel="shortcut icon" href="/favicon.png" type="image/vnd.microsoft.icon" />
<title>{$page_title}</title>
<link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">
{include_css}
{if $config['theme_color']}
<style id="custom_style">
:root {
	--theme-color: #{$config['theme_color']};
	--theme-color-2: #{$config['theme_color_2']};
}
</style>
{/if}
<script>
var current_area = 'C',
 page = '{$get['0']}',
 parentid = '{$parentid}',
 pageid = '{$brand['brandid']}',
 functionsOnReadyQueue = [],
 payment_modules = [],
 current_location = '{$current_location}',
 ajax_delimiter = '{$ajax_delimiter}',
 currency_symbol = '{$config['General']['currency_symbol']}',
 weight_symbol = '{$config['General']['weight_symbol']}',
 payment_currency = '{$payment_currency}',
 cart_checkout_own_page = {if $config['Visual']['cart_checkout_own_page'] == 'Y'}1{else}0{/if},
 is_ajax_page = {php echo $is_ajax_page;},
 facebook_api = '{$current_protocol}://connect.facebook.net/en-en/all.js',
 twitter_api = '{$current_protocol}://platform.twitter.com/widgets.js',
 w_prices = [],
 qadd = '',
 oid = 0,
 variants = [],
 groups = [],
 options = [],
 exceptions = [],
 w_prices = [],
 product_base,
 product_price,
 product_weight,
 product_price_ql,
 product_weight_ql,
 default_images,
 default_images_ql,
 product_avail = [];

variants[0] = [];
variants[1] = [];
groups[0] = [];
groups[1] = [];
options[0] = [];
options[1] = [];
exceptions[0] = [];
exceptions[1] = [];
w_prices[0] = [];
w_prices[1] = [];

{if !$login}
var need_login = {if $_GET['mode'] == 'login'}1{else}0{/if};
{/if}
</script>

<script>
var states = {ldelim}{rdelim};
	user_state = "{php echo escape($userinfo['state'], 2);}";

{foreach $countries as $v}
 {if $v['states']}
states.{$v['code']} = {states: []};
  {foreach $v['states'] as $k=>$s}
states.{$v['code']}.states[{$k}] = {code: "{php echo escape($s['code'], 2);}", state: "{php echo escape($s['state'], 2)}"};
  {/foreach}
 {/if}
{/foreach}
</script>

{*
<script type="text/javascript" src="{$current_protocol}://connect.facebook.net/en-en/all.js"></script>
<script>
$(function() {
	FB.init({
		xfbml: true
	});
});
</script>
<script type="text/javascript" src="{$current_protocol}://platform.twitter.com/widgets.js"></script>
*}

{foreach $payment_methods_customer as $v}
{if $v['module_template']}{$v['module_template']}{/if}
{/foreach}
  <script src="https://js.braintreegateway.com/web/3.54.2/js/client.min.js"></script>
  <script src='https://js.braintreegateway.com/web/3.54.2/js/three-d-secure.js'></script>
  <script src="https://js.braintreegateway.com/web/3.54.2/js/hosted-fields.min.js"></script>
</head>
<?php
$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
$iphone_class = preg_match('/iPhone|iPod|iPad/i', $ua) ? ' iphone' : '';
?>
<body class="{if $get['0'] == 'category' || $get['0'] == 'search' || ($get['0'] == 'brands' && $get['1'])} withfilter{/if}{if $classes} {$classes}{/if}{if $config['General']['shop_closed'] == 'Y'} shop-closed{/if}{$iphone_class}" id="body-{$get['0']}{if $module}-{$module['code']}{/if}">

<div class="mobile-left_menu">
{if $config['General']['shop_closed'] != 'Y'}
{include="left_menu.php"}
{/if}
</div>
<div class="mobile-menu-fade"></div>
<div class="loading-header">
<div aria-busy="true" aria-label="Loading, please wait." role="progressbar"></div>
</div>

{if $config['General']['shop_closed'] != 'Y'}
<div id="head">
{$head}
</div>
{/if}

{if DEMO}
{include="common/demo_settings.php"}
{/if}

<main class="ajax_container">
{include="ajax_container.php"}
</main>

<div class="loading">
<div class="cssload-container"><div class="cssload-speeding-wheel"></div></div>
</div>

{if $config['General']['shop_closed'] != 'Y'}
{if $config['Visual']['visual_subscribe'] == 'Y'}
<div id="foot-subscribe">
<div class="foot-subscribe">
<form method="POST" action="/subscribe" id="subsform">
<div id="subscribe">
<svg><use xlink:href="/images/sprite_2.svg#letter"></use></svg>
<input placeholder="{lng[Subscribe to our newsletter]}" type="text" id="sub-email" name="email" />
<button aria-label="{lng[Subscribe]}"><svg><use xlink:href="/images/sprite_2.svg#subscribe"></use></svg></button>
</div>
</form>
</div>
</div>
{/if}

<div id="foot">
{$foot}
</div>
{/if}

<ul class="top_notifications"></ul>

<form method="POST" action="/search" class="searchform searchform_desktop">
<div class="search-popup">
 <span class="close close-popup">x</span>
 <h2>{lng[Product search]}</h2>
 <div class="search">
  <input type="text" name="substring" value="{if $substring}{php echo escape($substring, 2);}{/if}" placeholder="{lng[Enter at least 2 characters|escape]}" autocomplete="off" />
  <button type="submit"><svg><use xlink:href="/images/sprite.svg#search"></use></svg></button>
 </div>
 <div class="instant-search">
  <div class="instant-search-loader"></div>
  <div class="instant-search-results"></div>
 </div>
</div>
<div class="search-fade"></div>
</form>
{* Old jQuery 3.x
<script src="//code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
*}
<script src="https://code.jquery.com/jquery-4.0.0.min.js" integrity="sha256-OaVG6prZf4v69dPg6PhVattBXkcOWQB62pdZ3ORyrao=" crossorigin="anonymous"></script>
<script src="//code.jquery.com/ui/1.14.1/jquery-ui.min.js" integrity="sha256-AlTido85uXPlSyyaZNsjJXeCs07eSv3r43kyCVc8ChI=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="//code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css" />

{include_js}

<img src="/images/scrolltop.png" alt="" id="scrolltop" />

{if $config['General']['tawk_to_site_id']}
<!--Start of Tawk.to Script-->
<script>
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/{$config['General']['tawk_to_site_id']}/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
Tawk_API.onLoad = function(){
    $('iframe').removeAttr('title');
};
</script>
<!--End of Tawk.to Script-->
{/if}

{if $design_mode && $config['General']['shop_closed'] != 'Y' && $bot != 'Y'}
<?php include SITE_ROOT . "/theme.php"; ?>
{/if}

{if $translate_mode}
{include="common/translate.php"}
{/if}

<script src="/images/kickout-ads.min.js"></script>
</body>
</html>