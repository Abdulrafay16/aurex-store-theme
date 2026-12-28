<?php
$_SERVER['HTTP_HOST']='localhost:8899'; require '/tmp/wp/wp-load.php';
require_once ABSPATH.'wp-admin/includes/user.php';
foreach(get_users(['role'=>'customer']) as $u) wp_delete_user($u->ID);
foreach(wc_get_orders(['limit'=>-1]) as $o) $o->delete(true);
$p=new WC_Product_Simple(); $p->set_name('AUREX Studio ANC Headphones with a deliberately long product name'); $p->set_regular_price('24999'); $p->save();
$out=[];
foreach(['alice','bob'] as $n){ $id=wc_create_new_customer("$n@example.test",$n,'Str0ng!Passw0rd#9');
 $o=wc_create_order(['customer_id'=>$id]); $o->add_product(wc_get_product($p->get_id()),2); $o->set_billing_email("$n@example.test"); $o->set_billing_first_name(ucfirst($n)); $o->set_billing_address_1('1 Test Road'); $o->set_billing_city('Karachi'); $o->set_billing_country('PK'); $o->calculate_totals(); $o->update_status('processing'); $out[$n]=['id'=>$id,'order'=>$o->get_id()]; }
$g=wc_create_order(); $g->add_product(wc_get_product($p->get_id()),1); $g->set_billing_email('guest@example.test'); $g->calculate_totals(); $g->update_status('processing'); $out['guest']=['order'=>$g->get_id()];
file_put_contents('/tmp/seed.json',json_encode($out));
