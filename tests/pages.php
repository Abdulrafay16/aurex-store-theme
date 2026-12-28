<?php
$_SERVER['HTTP_HOST']='localhost:8899'; require '/tmp/wp/wp-load.php';
WC_Install::install(); WC_Install::create_pages();
foreach (['my-account'=>null] as $k=>$v){}
global $wp_rewrite; $wp_rewrite->set_permalink_structure('/%postname%/');
if(!get_page_by_path('track-order')) wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>'Track Order','post_name'=>'track-order','page_template'=>'page-templates/track-order.php']);
update_option('woocommerce_coming_soon','no'); update_option('woocommerce_enable_myaccount_registration','yes');
do_action('init'); flush_rewrite_rules();
echo WC()->version,"\n"; echo get_post(wc_get_page_id('myaccount'))->post_content,"\n";
foreach(['woocommerce_registration_generate_password','woocommerce_registration_generate_username'] as $o) echo "$o=",get_option($o),"\n";
