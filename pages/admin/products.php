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
func_load('category', 'product');
if ($get['2'] == 'reset') {
    $_SESSION['search_products'] = array();
    $get['2'] = '';
    $template['get'] = $get;
}

if (empty($section)) {
    $section = $get['3'];
}

if ($_GET['remove_photo']) {
    $photo = $db->row("SELECT * FROM products_photos WHERE photoid='".addslashes($_GET['remove_photo'])."'");
    $dir = SITE_ROOT . '/photos/product/'.$get['2'].'/'.$photo['photoid'];
    unlink($dir.'/'.$photo['file']);
    rmdir($dir);
    $db->query("DELETE FROM products_photos WHERE photoid='".addslashes($_GET['remove_photo'])."'");
    func_optimize_photo($get['2']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    extract($_POST);
    if ($variant_wh) {
        foreach ($variant_wh as $vid => $w) {
            $db->query("DELETE FROM product_inventory WHERE variantid='$vid' AND productid='$get[2]'");
            foreach ($w as $wid => $avail) {
                $db->query("INSERT INTO product_inventory SET wid='$wid', avail='$avail', variantid='$vid', productid='$get[2]'");
            }
        }

        exit;
    }

    if ($mode == 'delete_products') {
        if ($_POST['to_delete']) {
            foreach ($_POST['to_delete'] as $id => $v) {
                func_delete_product($id);
            }

            $_SESSION['alerts'][] = array(
                'type'		=> 'i',
                'content'	=> 'Your products successfully!'
            );
        } else {
            $_SESSION['alerts'][] = array(
                    'type'		=> 'e',
                    'content'	=> 'You need to select products to delete.'
                );
        }

        func_recalculate_subcount();
        redirect('admin/products');
    }

    $product_tab_area = 'update';
    include SITE_ROOT . '/pages/admin/product_details.php';
}

if ($get['2']) {
    $product_tab_area = 'info';
    include SITE_ROOT . '/pages/admin/product_details.php';
} else {
    include SITE_ROOT . '/pages/admin/products_search.php';
}