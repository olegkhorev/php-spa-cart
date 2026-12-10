<?php
/**
* SPA-Cart
* Copyright (c) Oleg Khorev
*
* Released under the MIT License.
* https://github.com/olegkhorev/php-spa-cart
*/
?>
<h1 class="products-title-h3">{lng[Products]} <a class="ajax_link link-button" href="/admin/products/add">{lng[Add new product]}</a></h1>
<br />

<?php if (!isset($_GET["direction"]) || $_GET["direction"]) {
    $direction = "&direction=0";
} else {
    $direction = "&direction=1";
} ?>
<form method="POST" name="psform" href="/admin/products">
<input type="hidden" name="mode" value="search" />
<table class="search_table">
<tr>
 <td class="data-name">{lng[Search by substring]}:</td>
 <td><input type="text" name="substring" value="<?php echo escape(
     $search_products["substring"],
     2,
 ); ?>" size="40" />
&nbsp;
<button>{lng[Search]}</button> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <a class="ajax_link" href="{$current_location}/admin/products/reset">{lng[Reset]}</a>
 </td>
</tr>
<?php
$found_advanced_search = false;
if ($search_products) {
    foreach ($search_products as $k=>$v) {
        if ($v && in_array($k, array('brandid', 'sku', 'productid', 'price_min', 'price_max', 'list_price_min', 'list_price_max', 'avail_min', 'avail_max', 'weight_min', 'weight_max', 'status'))) {
            $found_advanced_search = true;
            break;
        }
    }
}
?>
{if !$found_advanced_search}
<tr>
 <td colspan="2"><a href="javascript: void(0);" onclick="$(this).hide(); $('#advanced_search').show();">{lng[Advanced search]}</a></td>
</tr>
{/if}
</table>
<table id="advanced_search" class="search_table"{if $found_advanced_search} style="display: block;"{/if}>
<tr>
 <td class="data-name top">{lng[Search in category]}:</td>
 <td><?php echo $categories_tree; ?><br />
<label><input type="checkbox" name="main_category" value="1"<?php if (
    !$search_products ||
    $search_products["main_category"]
) {
    echo ' checked="checked"';
} ?> /> {lng[Main category]}</label>
&nbsp; <label><input type="checkbox" name="additional_category" value="1"<?php if (
    $search_products["additional_category"]
) {
    echo ' checked="checked"';
} ?> /> {lng[Additional category]}</label><br />
<label><input type="checkbox" name="in_subcategories" value="1"<?php if (
    $search_products["in_subcategories"]
) {
    echo ' checked="checked"';
} ?> /> {lng[also search in subcategories]}</label><br />
 </td>
</tr>
<?php if ($brands) { ?>
<tr>
 <td class="data-name">{lng[Search by brand]}:</td>
 <td><select name="brandid">
 <option value="">&nbsp;</option>
<?php foreach ($brands as $b) {
    echo '<option value="' .
        $b["brandid"] .
        '"' .
        ($search_products["brandid"] == $b["brandid"]
            ? ' selected="selected"'
            : "") .
        ">" .
        $b["name"] .
        "</option>";
} ?>

 </select></td>
</tr>
<?php } ?>
<tr>
 <td class="data-name">{lng[SKU]}:</td>
 <td><input type="text" name="sku" value="<?php echo escape(
     $search_products["sku"],
     2,
 ); ?>" /></td>
</tr>
<tr>
 <td class="data-name">{lng[Product #ID]}:</td>
 <td><input type="text" name="productid" value="<?php echo escape(
     $search_products["productid"],
     2,
 ); ?>" /></td>
</tr>
<tr>
 <td class="data-name">{lng[Price]}:</td>
 <td><input type="text" size="8" name="price_min" value="<?php echo escape(
     $search_products["price_min"],
     2,
 ); ?>" /><span class="search-from-to-sep">-</span><input type="text" size="8" name="price_max" value="<?php echo escape(
    $search_products["price_max"],
    2,
); ?>" /></td>
</tr>
<tr>
 <td class="data-name">{lng[Market price]}:</td>
 <td><input type="text" size="8" name="list_price_min" value="<?php echo escape(
     $search_products["list_price_min"],
     2,
 ); ?>" /><span class="search-from-to-sep">-</span><input type="text" size="8" name="list_price_max" value="<?php echo escape(
    $search_products["list_price_max"],
    2,
); ?>" /></td>
</tr>
<tr>
 <td class="data-name">{lng[Quantity]}:</td>
 <td><input type="text" size="8" name="avail_min" value="<?php echo escape(
     $search_products["avail_min"],
     2,
 ); ?>" /><span class="search-from-to-sep">-</span><input type="text" size="8" name="avail_max" value="<?php echo escape(
    $search_products["avail_max"],
    2,
); ?>" /></td>
</tr>
<tr>
 <td class="data-name">{lng[Weight (lbs)]}:</td>
 <td><input type="text" size="8" name="weight_min" value="<?php echo escape(
     $search_products["weight_min"],
     2,
 ); ?>" /><span class="search-from-to-sep">-</span><input type="text" size="8" name="weight_max" value="<?php echo escape(
    $search_products["weight_max"],
    2,
); ?>" /></td>
</tr>
<tr>
 <td class="data-name">{lng[Availability]}:</td>
 <td><select name="status">
 <option value="">&nbsp;</option>
 <option value="1"<?php if ($search_products["status"] == 1) {
     echo ' selected="selected"';
 } ?>>{lng[Available for sale]}</option>
 <option value="2"<?php if ($search_products["status"] == 2) {
     echo ' selected="selected"';
 } ?>>{lng[Not available]}</option>
 <option value="3"<?php if ($search_products["status"] == 3) {
     echo ' selected="selected"';
 } ?>>{lng[Hidden, but available for sale]}</option>
 </select></td>
</tr>
<tr>
 <td></td>
 <td><br /><button>{lng[Search]}</button> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <a class="ajax_link" href="{$current_location}/admin/products/reset">{lng[Reset]}</a></td>
</tr>
</table>
<br />
{if !$products}
<br />
{lng[No products found]}
{else}
<h3 class="scroll_to_products">{lng[Product search results]}</h3>
{if $total_pages > 2}
{include="common/navigation.php"}
{/if}

<br />

<a href="javascript: void(0);" onclick="javascript: check_all(document.psform, 'to_delete', true);">{lng[Check all]}</a> / <a href="javascript: void(0);" onclick="javascript: check_all(document.psform, 'to_delete', false);">{lng[Uncheck all]}</a>

<br /><br />

<table class="lines-table resp-table products-table">
<thead>
<tr>
 <th style="width:10px"></th>
 <th><a href="/admin/products?sort=sku<?php echo $direction; ?>">{lng[SKU]}</a></th>
 <th style="width:100%"><a href="/admin/products?sort=name&direction={if $_GET['direction']}0{else}1{/if}">{lng[Product]}</a></th>
 <th><a href="/admin/products?sort=price<?php echo $direction; ?>">{lng[Price]}</a></th>
 <th><a href="/admin/products?sort=avail<?php echo $direction; ?>">{lng[In stock]}</a></th>
 <th>{lng[Status]}</th>
</tr>
</thead>
<?php foreach ($products as $v) {
    echo '
<tr>
 <td><input type="checkbox" data-pid="' .
        $v["productid"] .
        '" name="to_delete[' .
        $v["productid"] .
        ']" value="1" /></td>
 <td><label>{lng[SKU]}</label>' .
        $v["sku"] .
        '</td>
 <td><label>{lng[Product name]}</label><a href="/admin/products/' .
        $v["productid"] .
        '">';
?>
{if $v['photo']}
{product_image image=`$v['photo']` new_width=50 new_height=50 center=1} &nbsp;
{/if}
<?php
        echo $v["name"] .
        '</a></td>
 <td class="no-word-break"><label>{lng[Price]}</label><input type="text" size="10" name="posted_data[' .
        $v["productid"] .
        '][price]" value="' .
        $v["price"] .
        '"></td>
 <td class="no-word-break"><label>{lng[In stock]}</label><input type="text" size="10" name="posted_data[' .
        $v["productid"] .
        '][avail]" value="' .
        $v["avail"] .
        '"></td>
 <td class="no-word-break"><label>{lng[Status]}</label>
<select name="posted_data[' .
        $v["productid"] .
        '][status]">
 <option value="1">{lng[Available for sale]}</option>
 <option value="2"' .
        ($v["status"] == 2 ? " selected" : "") .
        '>{lng[Not available]}</option>
 <option value="3"' .
        ($v["status"] == 3 ? " selected" : "") .
        '>{lng[Hidden, but available for sale]}</option>
</select>
 </td>
</tr>
		';
} ?>
</table>
<br />

<div class="fixed_save_button">
<button type="button" onclick="submitForm(this, 'update');">{lng[Save]}</button>
&nbsp; <button type="button" onclick="export_selected();">{lng[Export selected]}</button>
&nbsp;
<button type="button" onclick="javascript: if (confirm('', $(this)) || confirmed) submitForm(this, 'delete_products');">{lng[Delete selected]}</button>
</div>

{if $search_products}
<script>
$([document.documentElement, document.body]).animate({
    scrollTop: $('.scroll_to_products').offset().top
}, 500);
</script>
{/if}
{/if}
</form>

<script>
function export_selected() {
	var selected = '';
	$('.lines-table input').each(function() {
		if ($(this).is(':checked'))
			selected += $(this).attr('data-pid')+',';
	});

	if (selected)
		self.location='/admin/export?product='+selected;
	else
		alert('You not selected any products');
}
</script>