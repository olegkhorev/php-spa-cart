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
func_load('cart', 'product', 'order');

require_once(SITE_ROOT."/bt/lib/autoload.php");
if (isset($_GET['coupon'])) {
    if (empty($_GET['coupon'])) {
        exit('Please, enter coupon');
    }

    $coupon_code = addslashes($_GET['coupon']);
    $coupon = $db->row("SELECT * FROM coupons WHERE coupon='".$coupon_code."'");
    if (!$coupon) {
        exit(lng('Coupon does not exist'));
    } elseif ($coupon['status'] != 'Y') {
        exit(lng('Coupon is disabled'));
    } elseif ($coupon['per_customer']) {
        if (!$login) {
            exit(lng('Please, login to apply this coupon'));
        }

        $used_count = $db->field("SELECT COUNT(*) FROM orders WHERE userid='$login' AND coupon='".$coupon_code."' AND status NOT IN (5, 4)");
        if ($used_count >= $coupon['times']) {
            exit(lng('Coupon was already used'));
        }
    } elseif ($coupon['times_used'] >= $coupon['times']) {
        exit(lng('Coupon is inactive'));
    }

    $cart['coupon'] = $coupon;
    $_SESSION['cart'] = $cart;

    exit('S');
}

if (isset($_GET['gc'])) {
    if (empty($_GET['gc'])) {
        exit('Please, enter Gift Card');
    }

    $gc_code = addslashes($_GET['gc']);
    $gc = $db->row("SELECT * FROM gift_cards WHERE gcid='".$gc_code."' AND amount_left>0");
    if (!$gc) {
        exit(lng('Gift Card does not exist or expired'));
    } elseif ($gc['status'] != 'Y') {
        exit(lng('Gift Card is disabled'));
    }

    $cart['gc'] = $gc;
    $cart['gift_card'] = $gc_code;
    $_SESSION['cart'] = $cart;

    exit('S');
}

if ($get['1'] == 'remove_coupon') {
    unset($cart['coupon']);
    $_SESSION['cart'] = $cart;
    exit;
}

if ($get['1'] == 'remove_gc') {
    unset($cart['gc']);
    unset($cart['gift_card']);
    unset($cart['gc_discount']);
    $_SESSION['cart'] = $cart;
    exit;
}

if ($cart['products']) {
    $cart = func_calculate();
    $_SESSION['cart'] = $cart;
    $template['products'] = $cart['products'];
} else {
    redirect('cart');
}

if ($get['1'] == 'user_form') {
    extract($_POST);
    extract($posted_data);

    if ($db->field("SELECT COUNT(*) as cnt FROM users WHERE id<>'".$login."' AND email='".addslashes($email)."'")) {
        exit('Email');
    }

    $update = array(
        'firstname'		=> $firstname,
        'lastname'		=> $lastname,
        'address'		=> $address,
        'city'			=> $city,
        'state'			=> $state,
        'country'		=> $country,
        'zipcode'		=> $zipcode,
        'phone'			=> $phone,
    );

    if ($same_address) {
        foreach ($update as $k => $v) {
            $update['b_'.$k] = $posted_data[$k];
        }
    } else {
        foreach ($update as $k => $v) {
            $update['b_'.$k] = $posted_data['b_'.$k];
        }
    }

    $update['email'] = $email;
    $update['same_address']	= $same_address;
    if ($login) {
        $db->array2update('users', $update, "id='".$login."'");
    } else {
        $userinfo = $update;
        $_SESSION['user'] = $update;
    }

    func_save_cart();
    $_SESSION['userinfo'] = $userinfo = array_merge($userinfo, $update);
    $calculations = func_cart_calculations($update);
    $template['cart'] = $cart = $_SESSION['cart'] = $calculations['cart'];
    $template['shipping_methods'] = $calculations['shipping_methods'];
    $template['payment_methods'] = $calculations['payment_methods'];

    exit(get_template_contents('checkout/right_part.php'));
} elseif ($_GET['shippingid']) {
    $cart['shippingid'] = $_GET['shippingid'];
    if ($login) {
        $calculations = func_cart_calculations($userinfo);
    } else {
        $calculations = func_cart_calculations($_SESSION['user']);
    }

    $template['cart'] = $cart = $_SESSION['cart'] = $calculations['cart'];
    $template['shipping_methods'] = $calculations['shipping_methods'];
    $template['payment_methods'] = $calculations['payment_methods'];

    exit(get_template_contents('checkout/right_part.php'));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    extract($_POST);
    if ($action == 'register') {
        if ($login && $db->field("SELECT COUNT(*) as cnt FROM users WHERE email='".addslashes($email)."' AND id<>'".$login."'")) {
            exit(lng('This E-mail already registered.'));
        } elseif (!$login && $db->field("SELECT COUNT(*) as cnt FROM users WHERE email='".addslashes($email)."'")) {
            exit(lng('This E-mail already registered.').'<br><a href="#" onclick="return login();">'.lng('Join').'</a> '.lng('or').' <a href="#" onclick="return restore_password()">'.lng('Recovery your password').'</a>');
        } else {
            if ($password) {
                $insert = array(
                    'email'				=> $email,
                    'password'			=> md5($password),
                    'firstname'			=> mb_substr($firstname, 0, 32, 'utf-8'),
                    'lastname'			=> mb_substr($lastname, 0, 32, 'utf-8'),
                    'address'			=> $address,
                    'city'				=> $city,
                    'zipcode'			=> $zipcode,
                    'phone'				=> $phone,
                    'status'			=> 1,
                    'registration_date'	=> time()
                );

                $userid = $db->array2insert('users', $insert);
                func_login($userid);
                $_SESSION['user'] = '';
                exit('1');
            } else {
                exit('1');
            }
        }
    } else {
        if ($login) {
            extract($userinfo);
        } else {
            extract($_SESSION['user']);
        }

        if ($login) {
            $calculations = func_cart_calculations($userinfo);
        } else {
            $calculations = func_cart_calculations($_SESSION['user']);
        }

        $payment_data_key = '';
        $template['cart'] = $cart = $_SESSION['cart'] = $calculations['cart'];

        $checkout_reason = func_check_checkout();
        if ($checkout_reason != 1) {
            $_SESSION['alerts'][] = array(
                'type'		=> 'e',
                'content'	=> $checkout_reason
            );

            redirect('checkout');
        }

        $payment_method = $db->row("SELECT * FROM payment_methods WHERE paymentid='".addslashes($paymentid)."' AND enabled='1'");
        if (!$payment_method)
            exit('PAYMENT_DISABLED');

        if ($payment_method['moduleid']) {
            $payment_module = $db->row("SELECT * FROM modules WHERE moduleid='".$payment_method['moduleid']."'");
            $process_path = SITE_ROOT . '/modules/' . $payment_module['author'] . '/' . $payment_module['module'] . '/payment_process.php';
            if (file_exists($process_path))
                include $process_path;
        }

        $payment_key = md5(time().rand(0, 100000));
        $insert = array(
            'token'			=> md5(time().rand(0, 1000000)),
            'transaction_id' => $transaction_id,
            'payment_key'	=> $payment_key,
            'payment_data'  => $payment_data_key,
            'gift_card'		=> $cart['gift_card'],
            'gc_discount'	=> $cart['gc_discount'],
            'shippingid'	=> $cart['shippingid'],
            'local_pickup'	=> $local_pickup,
            'wid'			=> $wid,
            'paymentid'		=> $paymentid,
            'userid'		=> $login,
            'email'			=> $email,
            'firstname'		=> mb_substr($firstname, 0, 32, 'utf-8'),
            'lastname'		=> mb_substr($lastname, 0, 32, 'utf-8'),
            'address'		=> $address,
            'city'			=> $city,
            'state'			=> $state,
            'country'		=> $country,
            'zipcode'		=> $zipcode,
            'phone'			=> $phone,
            'b_firstname'	=> mb_substr($b_firstname, 0, 32, 'utf-8'),
            'b_lastname'	=> mb_substr($b_lastname, 0, 32, 'utf-8'),
            'b_address'		=> $b_address,
            'b_city'		=> $b_city,
            'b_state'		=> $b_state,
            'b_country'		=> $b_country,
            'b_zipcode'		=> $b_zipcode,
            'b_phone'		=> $b_phone,
            'notes'			=> $notes,
            'status'		=> 1,
            'date'			=> time(),
            'subtotal'		=> $cart['subtotal'],
            'coupon'		=> $cart['coupon']['coupon'],
            'coupon_discount' => $cart['coupon_discount'],
            'shipping'		=> $cart['shipping_cost'],
            'tax'			=> round($cart['tax'], 2),
            'tax_details'	=> serialize($cart['tax_details']),
            'total'			=> $cart['total']
        );

        if (empty($cart['total'])) {
            $payment_processed = 1;
        }

        if ($payment_processed == 1) {
            $order_status = $insert['status'] = 2;
        }

        if ($cart['coupon']) {
            $db->query("UPDATE coupons SET times_used='".($cart['coupon']['times_used'] + 1)."' WHERE coupon='".$cart['coupon']['coupon']."'");
        }

        $order_status = $insert['status'];
        $orderid = $db->array2insert('orders', $insert);
        session_start();
        $_SESSION['invoices'][] = $orderid;
        $total = $insert['total'];
        foreach ($cart['products'] as $k => $v) {
            $insert = array(
                'orderid'	=> $orderid,
                'productid'	=> $v['productid'],
                'price'		=> $v['price'],
                'weight'	=> $v['weight'],
                'quantity'	=> $v['quantity'],
                'extra'		=> serialize(
                    array(
                        'product_options'	=> $v['product_options'],
                        'options'			=> $v['options'],
                        'variantid'			=> $v['variantid']
                    )
                )
            );

            if ($v['gift_card']) {
                $insert['gift_card'] = $v['gift_card'];
                $insert['price'] = $v['amount'];
            }

            $db->array2insert('order_items', $insert);
            $count = $db->field("SELECT COUNT(*) FROM order_items WHERE productid='$v[productid]'");
            $db->query("UPDATE products SET sales_stats='".$count."' WHERE productid='$v[productid]'");
        }

        if ($payment_processed == 1) {
            order_status($orderid, 2, true);
        }

        if ($payment_method['with_redirect']) {
            include SITE_ROOT . '/modules/' . $payment_module['author'] . '/' . $payment_module['module'] . '/payment_redirect.php';
        }

        $template['total'] = $total;

        func_load('order');
        $subject = $company_name.': '.lng('Order').' #'.$orderid.' '.$order_statuses[$order_status];
        if ($order_status == 2) {
            func_decrease_quantity($orderid);
        }

        $orderinfo = func_orderinfo($orderid);
        $template['order'] = $order = $orderinfo['order'];
        $template['products'] = $orderinfo['products'];
        $template['is_mail'] = 'Y';
        $message = get_template_contents('invoice/body.php');
        func_mail($order['firstname'].' '.$order['lastname'], $order['email'], $config['Company']['orders_department'], $subject, $message);
        func_mail($config['Company']['company_name'], $config['Company']['orders_department'], $order['email'], $subject, $message);

        $_SESSION['cart'] = array();
        func_remove_cart();
        if ($is_ajax) {
            exit($orderid.'/');
        } else {
            redirect('invoice/'.$orderid);
        }
    }
}

if (empty($login) && !empty($social_login)) {
    if (!empty($social_login['profile']['name']['givenName'])) {
        $_SESSION['user']['firstname'] = $social_login['profile']['name']['givenName'];
        $_SESSION['user']['lastname'] = $social_login['profile']['name']['familyName'];
    } else {
        $tmp = explode(" ", $social_login['profile']['displayName']);
        $_SESSION['user']['firstname'] = $tmp['0'];
        $_SESSION['user']['lastname'] = $tmp['1'];
    }

    $_SESSION['user']['email'] = $social_login['profile']['verifiedEmail'];
    $template['userinfo'] = $_SESSION['user'];
} elseif (empty($login)) {
    $template['userinfo'] = $_SESSION['user'];
}

$calculations = func_cart_calculations($template['userinfo']);
$template['cart'] = $cart = $_SESSION['cart'] = $calculations['cart'];
$template['shipping_methods'] = $calculations['shipping_methods'];
$template['payment_methods'] = $calculations['payment_methods'];

$template['no_left_menu'] = 'Y';
$template['page'] = get_template_contents('checkout/body.php');

if ($is_ajax && !$_GET['its_ajax_page']) {
    $page_title = lng('Checkout');
    $result = array($template['page'], $page_title, $template['bread_crumbs_html'], $get['0'], $template['parentid']);
    exit(json_encode($result));
}

$template['page'] = get_template_contents('checkout/page.php');