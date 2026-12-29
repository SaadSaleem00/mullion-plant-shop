<?php
// Shop settings: pounds, UK delivery, collections, sizes. Safe to run again.
$options = array(
	'blogname' => 'Mullion', 'blogdescription' => 'House plants, sorted by the way your window faces.', 'timezone_string' => 'Europe/London', 'date_format' => 'j F Y',
	'woocommerce_currency' => 'GBP', 'woocommerce_currency_pos' => 'left', 'woocommerce_price_num_decimals' => 2, 'woocommerce_default_country' => 'GB', 'woocommerce_store_address' => '1 Example Street', 'woocommerce_store_city' => 'Sheffield', 'woocommerce_store_postcode' => 'S1 2HE',
	'woocommerce_allowed_countries' => 'specific', 'woocommerce_specific_allowed_countries' => array( 'GB' ), 'woocommerce_ship_to_countries' => '', 'woocommerce_calc_taxes' => 'no', 'woocommerce_enable_coupons' => 'yes', 'woocommerce_coming_soon' => 'no', 'woocommerce_default_customer_address' => 'base',
	'woocommerce_enable_guest_checkout' => 'yes', 'woocommerce_enable_myaccount_registration' => 'yes', 'woocommerce_enable_reviews' => 'no', 'woocommerce_registration_generate_password' => 'no', 'woocommerce_manage_stock' => 'yes', 'woocommerce_notify_low_stock_amount' => 2,
	'woocommerce_thumbnail_cropping' => 'custom', 'woocommerce_thumbnail_cropping_custom_width' => 4, 'woocommerce_thumbnail_cropping_custom_height' => 5, 'woocommerce_feature_order_attribution_enabled' => 'no', 'woocommerce_allow_tracking' => 'no', 'woocommerce_show_marketplace_suggestions' => 'no', 'woocommerce_task_list_hidden' => 'yes', 'woocommerce_onboarding_profile' => array( 'skipped' => true ),
	'woocommerce_permalinks' => array( 'product_base' => '/plant', 'category_base' => 'for', 'tag_base' => 'plant-tag', 'attribute_base' => '', 'use_verbose_page_rules' => false ),
	'woocommerce_cod_settings' => array( 'enabled' => 'yes', 'title' => 'Payment link by email', 'description' => 'We check your plants first, then email you a secure payment link. Nothing is charged today.', 'instructions' => 'We are checking your plants now. Your payment link comes by email within one working day.', 'enable_for_methods' => array(), 'enable_for_virtual' => 'yes' ),
	'default_pingback_flag' => 0, 'default_ping_status' => 'closed', 'default_comment_status' => 'closed',
);
foreach ( $options as $key => $value ) { update_option( $key, $value ); }
WC_Install::create_pages();
if ( ! wc_attribute_taxonomy_id_by_name( 'size' ) ) { wc_create_attribute( array( 'name' => 'Size', 'slug' => 'size', 'type' => 'select', 'order_by' => 'menu_order' ) ); }
$zone = null;
foreach ( WC_Shipping_Zones::get_zones() as $z ) { if ( 'United Kingdom' === $z['zone_name'] ) { $zone = $z; } }
if ( ! $zone ) {
	$zone = new WC_Shipping_Zone();
	$zone->set_zone_name( 'United Kingdom' );
	$zone->add_location( 'GB', 'country' );
	$zone->save();
	$flat = $zone->add_shipping_method( 'flat_rate' );
	update_option( "woocommerce_flat_rate_{$flat}_settings", array( 'title' => 'Tracked, 2 to 3 days', 'tax_status' => 'none', 'cost' => '4.95' ) );
	$free = $zone->add_shipping_method( 'free_shipping' );
	update_option( "woocommerce_free_shipping_{$free}_settings", array( 'title' => 'Free tracked delivery', 'requires' => 'min_amount', 'min_amount' => '50', 'ignore_discounts' => 'no' ) );
}
if ( ! wc_get_coupon_id_by_code( 'firstplant' ) ) { $c = new WC_Coupon(); $c->set_code( 'firstplant' ); $c->set_discount_type( 'percent' ); $c->set_amount( 10 ); $c->set_usage_limit_per_user( 1 ); $c->set_description( '10% off the first order' ); $c->save(); }
echo 'settings saved, attribute ', wc_attribute_taxonomy_id_by_name( 'size' ), "\n";