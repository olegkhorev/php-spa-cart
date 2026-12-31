<?php
/**
* SPA-Cart
* Copyright (c) Oleg Khorev
*
* Released under the MIT License.
* https://github.com/olegkhorev/php-spa-cart
*/
?>
{* Page container assign *}
</div>
</div>
<div class="clear"></div>
</div>
</div></div>

<div class="banners-homepage">
{foreach $banners as $k=>$v}
<div id="hp_banner_{$k}" class="slide{if !$k} active{/if}">
{if $v['url']}
<a href="{php echo escape($v['url'], 2);}">
{/if}
<img src="/images/spacer.gif" class="hp-banner" style="background: url('{$v['image_url']}');" alt="{php echo escape($v['alt'], 2);}" />
{if $v['url']}
</a>
{/if}
</div>
{/foreach}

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
 <li class="tab-1 active" data-tab="1">{lng[Featured products]}</li>
</ul>
</div>

{* Start page container *}
<div class="page-container page-container-2">
<div class="content">
	<div class="center-column no_left_menu">

{if $featured_products}
 {php $tag_id = "featured_products"; $products = $featured_products; $per_row = 4;}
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
 {include="common/products.php"}
     </div>
  </div>
</div>

</div>
{/if}

{if $config['Visual']['visual_news'] == 'Y' && $last_news}
{* Page container assign *}
</div>
</div>
<div class="clear"></div>
</div>

<div class="page-container page-container-news">
<div class="content">
	<div class="center-column no_left_menu">

<div class="news-list">
<h2>{lng[Browse our news]}</h2>
{foreach $last_news as $b}
<div class="news-item">
{php $url = $current_location.'/news/'.($b['cleanurl'] ? $b['cleanurl'].'.html' : $b['newsid']);}
{if $b['imageid']}
<a class="ajax_link" href="{$url}">
{news_image image=`$b` new_width=250 new_height=200}
</a>
{/if}
<a class="ajax_link" href="{$url}"><h5>{$b['title']} <span class="date"><?php echo date(
    $date_format,
    $b["date"],
); ?></span></h5></a>
<div class="short-descr message-box">{$b['descr']}</div>
<br />
<a class="news-more ajax_link link-button" href="{$url}">{lng[See full article]}</a>
</div>
<div class="clear"></div>
{/foreach}
<a href="/news" class="ajax_link link-button">{lng[All news]}</a>
<br /><br />
</div>
{/if}
