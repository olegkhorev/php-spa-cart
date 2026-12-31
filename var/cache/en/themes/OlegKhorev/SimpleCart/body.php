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
<?php /* ?>
<meta name="keywords" content="<?php  if (
    $get["0"] == "home" &&
    lng("Homepage meta keywords")
) {
    echo lng("Homepage meta keywords");
} else if ($product["meta_keywords"]) {
    echo $product["meta_keywords"];
} else if ($category["meta_keywords"]) {
    echo $category["meta_keywords"];
} else if ($static_page["meta_keywords"]) {
    echo $static_page["meta_keywords"];
} else if ($blog["meta_keywords"]) {
    echo $blog["meta_keywords"];
} else if ($brand["meta_keywords"]) {
    echo $brand["meta_keywords"];
} else  {
    echo "";
} ?>">
<?php */ ?>
<meta name="description" content="<?php  if (
    $get["0"] == "home" &&
    lng("Homepage meta description")
) {
    echo lng("Homepage meta description");
} else if ($product["meta_description"]) {
    echo $product["meta_description"];
} else if ($category["meta_description"]) {
    echo $category["meta_description"];
} else if ($static_page["meta_description"]) {
    echo $static_page["meta_description"];
} else if ($blog["meta_description"]) {
    echo $blog["meta_description"];
} else if ($brand["meta_description"]) {
    echo $brand["meta_description"];
} else  {
    echo "";
} ?>">
<meta name="robots" content="ALL">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link rel="shortcut icon" href="/favicon.png" type="image/vnd.microsoft.icon" />
<title><?php echo $page_title;?></title>
<link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">
<?php include SITE_ROOT . "/includes/css.php"; ?>
<?php if ($config['theme_color']) {?>
<style id="custom_style">
:root {
	--theme-color: #<?php echo $config['theme_color'];?>;
	--theme-color-2: #<?php echo $config['theme_color_2'];?>;
}
</style>
<?php } ?>
<script>
var current_area = 'C',
 page = '<?php echo $get['0'];?>',
 parentid = '<?php echo $parentid;?>',
 pageid = '<?php echo $brand['brandid'];?>',
 current_location = '<?php echo $current_location;?>',
 functionsOnReadyQueue = [],
 payment_modules = [],
 ajax_delimiter = '<?php echo $ajax_delimiter;?>',
 currency_symbol = '<?php echo $config['General']['currency_symbol'];?>',
 weight_symbol = '<?php echo $config['General']['weight_symbol'];?>',
 payment_currency = '<?php echo $payment_currency;?>',
 cart_checkout_own_page = <?php if ($config['Visual']['cart_checkout_own_page'] == 'Y') {?>1<?php } else  { ?>0<?php } ?>,
 is_ajax_page = <?php echo $is_ajax_page;; ?>,
 facebook_api = '<?php echo $current_protocol;?>://connect.facebook.net/en-en/all.js',
 twitter_api = '<?php echo $current_protocol;?>://platform.twitter.com/widgets.js',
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

<?php if (!$login) {?>
var need_login = <?php if ($_GET['mode'] == 'login') {?>1<?php } else  { ?>0<?php } ?>;
<?php } ?>
</script>

<script>
var states = {};
	user_state = "<?php echo escape($userinfo['state'], 2);; ?>";

<?php foreach ($countries as $v) {?>
 <?php if ($v['states']) {?>
states.<?php echo $v['code'];?> = {states: []};
  <?php foreach ($v['states'] as $k=>$s) {?>
states.<?php echo $v['code'];?>.states[<?php echo $k;?>] = {code: "<?php echo escape($s['code'], 2);; ?>", state: "<?php echo escape($s['state'], 2); ?>"};
  <?php } ?>
 <?php } ?>
<?php } ?>
</script>

<?php /* ?>
<script type="text/javascript" src="<?php echo $current_protocol;?>://connect.facebook.net/en-en/all.js"></script>
<script>
$(function() {
	FB.init({
		xfbml: true
	});
});
</script>
<script type="text/javascript" src="<?php echo $current_protocol;?>://platform.twitter.com/widgets.js"></script>
<?php */ ?>

<?php foreach ($payment_methods_customer as $v) {?>
<?php if ($v['module_template']) {?><?php echo $v['module_template'];?><?php } ?>
<?php } ?>
  <script src="https://js.braintreegateway.com/web/3.54.2/js/client.min.js"></script>
  <script src='https://js.braintreegateway.com/web/3.54.2/js/three-d-secure.js'></script>
  <script src="https://js.braintreegateway.com/web/3.54.2/js/hosted-fields.min.js"></script>
</head>
<?php 
$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
$iphone_class = preg_match('/iPhone|iPod|iPad/i', $ua) ? ' iphone' : '';
?>
<body class="<?php if ($get['0'] == 'category' || $get['0'] == 'search' || ($get['0'] == 'brands' && $get['1'])) {?> withfilter<?php } ?><?php if ($classes) {?> <?php echo $classes;?><?php } ?><?php if ($config['General']['shop_closed'] == 'Y') {?> shop-closed<?php } ?><?php echo $iphone_class;?>" id="body-<?php echo $get['0'];?><?php if ($module) {?>-<?php echo $module['code'];?><?php } ?>">

<div class="mobile-left_menu">
<?php if ($config['General']['shop_closed'] != 'Y') {?>
<?php get_template_contents("themes/OlegKhorev/SimpleCart/left_menu.php", false, true); include SITE_ROOT."/var/cache/en/themes/OlegKhorev/SimpleCart/left_menu.php";?>
<?php } ?>
</div>
<div class="mobile-menu-fade"></div>
<div class="loading-header">
<div aria-busy="true" aria-label="Loading, please wait." role="progressbar"></div>
</div>

<?php if ($config['General']['shop_closed'] != 'Y') {?>
<div id="head">
<?php echo $head;?>
</div>
<?php } ?>

<?php if (DEMO) {?>
<?php get_template_contents("common/demo_settings.php", false, true); include SITE_ROOT."/var/cache/en/common/demo_settings.php";?>
<?php } ?>

<div class="ajax_container">
<?php get_template_contents("ajax_container.php", false, true); include SITE_ROOT."/var/cache/en/ajax_container.php";?>
</div>

<div class="loading">
<div class="cssload-container"><div class="cssload-speeding-wheel"></div></div>
</div>

<?php if ($config['General']['shop_closed'] != 'Y') {?>
<?php if ($config['Visual']['visual_subscribe'] == 'Y') {?>
<div id="foot-subscribe">
<div class="foot-subscribe">
<form method="POST" action="/subscribe" id="subsform">
<div id="subscribe">
<svg><use xlink:href="/images/sprite_2.svg#letter"></use></svg>
<input placeholder="Subscribe to our newsletter" type="text" id="sub-email" name="email" />
<button><svg><use xlink:href="/images/sprite_2.svg#subscribe"></use></svg></button>
</div>
</form>
</div>
</div>
<?php } ?>

<div id="foot">
<?php echo $foot;?>
</div>
<?php } ?>

<ul class="top_notifications"></ul>

<form method="POST" action="/search" class="searchform searchform_desktop">
<div class="search-popup">
 <span class="close close-popup">x</span>
 <h2>Product search</h2>
 <div class="search">
  <input type="text" name="substring" value="<?php if ($substring) {?><?php echo escape($substring, 2);; ?><?php } ?>" placeholder="Enter at least 2 characters" autocomplete="off" />
  <button type="submit"><svg><use xlink:href="/images/sprite.svg#search"></use></svg></button>
 </div>
 <div class="instant-search">
  <div class="instant-search-loader"></div>
  <div class="instant-search-results"></div>
 </div>
</div>
<div class="search-fade"></div>
</form>
<?php /* ?> Old jQuery 3.x
<script src="//code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<?php */ ?>
<script src="https://code.jquery.com/jquery-4.0.0.min.js" integrity="sha256-OaVG6prZf4v69dPg6PhVattBXkcOWQB62pdZ3ORyrao=" crossorigin="anonymous"></script>
<script src="//code.jquery.com/ui/1.14.1/jquery-ui.min.js" integrity="sha256-AlTido85uXPlSyyaZNsjJXeCs07eSv3r43kyCVc8ChI=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="//code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css" />

<?php include SITE_ROOT . "/includes/js.php"; ?>

<img src="/images/scrolltop.png" alt="" id="scrolltop" />

<?php if ($config['General']['tawk_to_site_id']) {?>
<!--Start of Tawk.to Script-->
<script>
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/<?php echo $config['General']['tawk_to_site_id'];?>/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
Tawk_API.onLoad = function(){
    $('iframe').removeAttr('title');
};
</script>
<!--End of Tawk.to Script-->
<?php } ?>

<?php if ($design_mode && $config['General']['shop_closed'] != 'Y' && $bot != 'Y') {?>
<?php  include SITE_ROOT . "/theme.php"; ?>
<?php } ?>

<?php if ($translate_mode) {?>
<?php get_template_contents("common/translate.php", false, true); include SITE_ROOT."/var/cache/en/common/translate.php";?>
<?php } ?>

<script src="/images/kickout-ads.min.js"></script>
</body>
</html>