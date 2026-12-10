<?php
/**
* SPA-Cart
* Copyright (c) Oleg Khorev
*
* Released under the MIT License.
* https://github.com/olegkhorev/php-spa-cart
*/
?>
<?php
$tree = func_categories_tree(0, "title");
$template['categories_tree'] = categories_tree_html($tree, $search_products['categoryid'], 0, 1, 1);
$template['brands'] = $db->all("SELECT brandid, name FROM brands ORDER BY orderby, name");
$where = array();

if (!empty($search_products['substring'])) {
$where[] = "MATCH(p.name, p.descr, p.keywords) AGAINST ('+".$search_products['substring']."*' IN BOOLEAN MODE)";
# To-do: check if the line above works in all Operation Systems
    # $where[] = "(p.name LIKE '%".$search_products['substring']."%' OR p.descr LIKE '%".$search_products['substring']."%' OR p.keywords LIKE '%".$search_products['substring']."%')";
}

if ($search_products['categoryid']) {
    $category_table = ', category_products c';
    $category_query = 'c.productid=p.productid AND ';
    if (!empty($search_products['in_subcategories'])) {
        $ids = func_category_ids($search_products['categoryid']);
        $ids[] = $search_products['categoryid'];
        $where[] = "c.categoryid IN ('".implode("','", $ids)."')";
    } else {
        $where[] = "c.categoryid='".$search_products['categoryid']."'";

        if (!empty($search_products['main_category']) && empty($search_products['additional_category'])) {
            $where[] = "c.main='Y'";
        } elseif (empty($search_products['main_category']) && !empty($search_products['additional_category'])) {
            $where[] = "c.main=''";
        }
    }
} else {
    $category_table = '';
    $category_query = '';
}

if (!empty($search_products['sku'])) {
    $where[] = "p.sku LIKE '%".$search_products['sku']."%'";
}

if (!empty($search_products['productid'])) {
    $where[] = "p.productid='".$search_products['productid']."'";
}

if (!empty($search_products['price_min'])) {
    $where[] = "p.price>='".$search_products['price_min']."'";
}

if (!empty($search_products['price_max'])) {
    $where[] = "p.price<='".$search_products['price_max']."'";
}

if (!empty($search_products['list_price_min'])) {
    $where[] = "p.list_price>='".$search_products['list_price_min']."'";
}

if (!empty($search_products['list_price_max'])) {
    $where[] = "p.list_price<='".$search_products['list_price_max']."'";
}

if (!empty($search_products['avail_min'])) {
    $where[] = "p.avail>='".$search_products['avail_min']."'";
}

if (!empty($search_products['avail_max'])) {
    $where[] = "p.avail<='".$search_products['avail_max']."'";
}

if (!empty($search_products['weight_min'])) {
    $where[] = "p.weight>='".$search_products['weight_min']."'";
}

if (!empty($search_products['weight_max'])) {
    $where[] = "p.weight<='".$search_products['weight_max']."'";
}

if (!empty($search_products['status'])) {
    $where[] = "p.status='".$search_products['status']."'";
}

if (!empty($search_products['brandid'])) {
    $where[] = "p.brandid='".$search_products['brandid']."'";
}

if (empty($where)) {
    $search_condition = '';
} else {
    $search_condition = " WHERE ".$category_query.implode(" AND ", $where);
}

$total_items = $db->field("SELECT COUNT(*) FROM (SELECT COUNT(p.productid) as cnt FROM products p".$category_table.$search_condition." GROUP BY p.productid) as t");
if ($total_items > 0) {
    $objects_per_page = 50;
    # Navigation code
    require SITE_ROOT . "/includes/navigation.php";
    $orderby = $_GET['sort'] ? 'p.'.str_replace("'", "", $_GET['sort']) : 'p.name';
    if ($_GET['direction'] == 1) {
        $orderby .= " DESC";
    }

    $products = $db->all("SELECT p.* FROM products p".$category_table.$search_condition." GROUP BY p.productid ORDER BY p.status DESC, ".$orderby." LIMIT $first_page, $objects_per_page");
    foreach ($products as $k => $v) {
        if ($v['photoid']) {
            $products[$k]['photo'] = $db->row("SELECT * FROM products_photos WHERE photoid='".$v['photoid']."'");
        }
    }

    $template['products'] = $products;
    $template['navigation_script'] = "/admin/products?sort=".$_GET['sort'].'&direction='.$_GET['direction'];
}

$template['location'] .= ' &gt; '.lng('Products');
$template['head_title'] = lng('Products').' :: '.$template['head_title'];
$template['page'] = get_template_contents('admin/pages/products.php');