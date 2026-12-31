<?php 
/**
* SPA-Cart
* Copyright (c) Oleg Khorev
*
* Released under the MIT License.
* https://github.com/olegkhorev/php-spa-cart
*/
?>
<?php /* ?> Page container assign <?php */ ?>
</div>
</div>
<div class="clear"></div>
</div>
</div></div>

<div class="banners-homepage">
<?php foreach ($banners as $k=>$v) {?>
<div id="hp_banner_<?php echo $k;?>" class="slide<?php if (!$k) {?> active<?php } ?>">
<?php if ($v['url']) {?>
<a href="<?php echo escape($v['url'], 2);; ?>">
<?php } ?>
<img src="/images/spacer.gif" class="hp-banner" style="background: url('<?php echo $v['image_url'];?>');" alt="<?php echo escape($v['alt'], 2);; ?>" />
<?php if ($v['url']) {?>
</a>
<?php } ?>
</div>
<?php } ?>

    <div class="arrow arrow-left">
    <span></span>
    </div>
    <div class="arrow arrow-right">
    <span></span>
    </div>
</div>
<br />
<div class="home-tabs-wrap">
<ul class="home-tabs">
 <li class="tab-1 active" data-tab="1">Featured products</li>
</ul>
</div>

<?php /* ?> Start page container <?php */ ?>
<div class="page-container page-container-2">
<div class="content">
	<div class="center-column no_left_menu">

<?php if ($featured_products) {?>
 <?php $tag_id = "featured_products"; $products = $featured_products; $per_row = 4;; ?>
<div class="tab-content" id="tab-1">
<div class="carousel-pr" id="carousel-0">
  <div class="controls">
    <div class="button-left">
      <div class="icon">
        <span></span>
      </div>
    </div>
    <div class="button-right">
      <div class="icon">
        <span></span>
      </div>
    </div>
  </div>
  <div class="carousel-wrapper">
    <div class="content-pr">
 <?php get_template_contents("themes/OlegKhorev/SimpleCart/common/products.php", false, true); include SITE_ROOT."/var/cache/en/themes/OlegKhorev/SimpleCart/common/products.php";?>
     </div>
  </div>
</div>

</div>
<?php } ?>

<?php if ($config['Visual']['visual_news'] == 'Y' && $last_news) {?>
<?php /* ?> Page container assign <?php */ ?>
</div>
</div>
<div class="clear"></div>
</div>

<div class="page-container page-container-news">
<div class="content">
	<div class="center-column no_left_menu">

<div class="news-list">
<h2>Browse our news</h2>
<?php foreach ($last_news as $b) {?>
<div class="news-item">
<?php $url = $current_location.'/news/'.($b['cleanurl'] ? $b['cleanurl'].'.html' : $b['newsid']);; ?>
<?php if ($b['imageid']) {?>
<a class="ajax_link" href="<?php echo $url;?>">
<?php $image = $b; $image['new_width'] = 250; $image['new_height'] = 200; include SITE_ROOT . "/includes/news_image.php"; ?>
</a>
<?php } ?>
<a class="ajax_link" href="<?php echo $url;?>"><h5><?php echo $b['title'];?> <span class="date"><?php  echo date(
    $date_format,
    $b["date"],
); ?></span></h5></a>
<div class="short-descr message-box"><?php echo $b['descr'];?></div>
<br />
<a class="news-more ajax_link link-button" href="<?php echo $url;?>">See full article</a>
</div>
<div class="clear"></div>
<?php } ?>
<a href="/news" class="ajax_link link-button">All news</a>
<br /><br />
</div>
<?php } ?>
