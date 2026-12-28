<?php
define('WP_INSTALLING', true); $_SERVER['HTTP_HOST']='localhost:8899';
require '/tmp/wp/wp-load.php'; require_once ABSPATH.'wp-admin/includes/upgrade.php'; require_once ABSPATH.'wp-admin/includes/plugin.php';
wp_install('AUREX','admin','admin@example.test',false,'','AdminPass!234');
var_dump(activate_plugin('woocommerce/woocommerce.php'));
switch_theme('aurex-store');
