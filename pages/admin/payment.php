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
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (DEMO) {
        $_SESSION['alerts'][] = array(
            'type'      => 'e',
            'content'	=> lng('Payment methods cannot be updated on Demo')
        );

        redirect('admin/payment');
    }

    extract($_POST);
    foreach ($data as $k => $v) {
        $v['enabled'] = $v['enabled'] ? 1 : 0;
        if (DEMO) {
            unset($v['mode']);
            unset($v['param1']);
            unset($v['param2']);
        }

        $db->array2update("payment_methods", $v, "paymentid='".addslashes($k)."'");
    }

    $_SESSION['alerts'][] = array(
        'content'	=> lng('Payment methods have been successfully updated')
    );

    redirect('admin/payment');
}

$template['head_title'] = lng('Payment methods').' :: '.$template['head_title'];
$template['location'] .= ' &gt; '.lng('Payment methods');

$payment_methods = $db->all("SELECT * FROM payment_methods ORDER BY enabled DESC, orderby");
foreach ($payment_methods as $k=>$v) {
    if ($v['moduleid']) {
        $payment_methods[$k]['module'] = $module = $db->row("SELECT * FROM modules WHERE moduleid='".$v['moduleid']."'");
        $template['payment_method'] = $v;
        $payment_methods[$k]['module_template'] = get_template_contents('modules/' . $module['author'] . '/' . $module['module'] . '/payment_settings.php');
    }
}

$template['payment_methods'] = $payment_methods;

$template['page'] = get_template_contents('admin/pages/payment.php');

$template['css'][] = 'admin_payment';
$template['js'][] = 'admin_payment';

?>
