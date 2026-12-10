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
/*
Enable this to redirect to HTTPS always
*/
/*
if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] == "off") {
    $redirect = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
	header('HTTP/1.1 301 Moved Permanently');
	header('Location: ' . $redirect);
    exit();
}
*/
header("Content-type: text/html;charset=utf-8");

ini_set('log_errors','On'); // enable or disable php error logging (use 'On' or 'Off')
ini_set('display_errors','Off'); // enable or disable public display of errors (use 'On' or 'Off')

if (!file_exists('includes/settings.php')) {
    header('Location: /install/');
    exit;
}

include 'includes/logging.php';
include 'includes/boot.php';

if (file_exists(SITE_ROOT . '/dev.php'))
    include_once(SITE_ROOT . '/dev.php');

include 'includes/index.php';