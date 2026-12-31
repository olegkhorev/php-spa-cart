<?php
/**
* Flirtle
* Copyright (c) 2026
*
* Copying the code is prohibited
* https://flirtle.com
*/
?>
<?php
if (!$_SESSION['demo_settings']) {
    $_SESSION['demo_settings'] = [];
}

if ($_GET['mode'] == 'reset_demo_settings') {
    $_SESSION['demo_settings'] = [];
    redirect('');
}

$conf = $db->all("SELECT * FROM config WHERE category='Visual' ORDER BY orderby");
if ($_GET['mode'] == 'save_demo_settings') {
    foreach ($conf as $v) {
        $_SESSION['demo_settings'][$v['name']] = $_POST[$v['name']] ? "Y" : "N";
    }

    redirect('');
}

if ($conf) {
    foreach ($conf as $k => $v) {
        if ($_SESSION['demo_settings'][$v['name']])
            $conf[$k]['value'] = $_SESSION['demo_settings'][$v['name']];
    }

    $template['config_demo_settings'] = $conf;
}