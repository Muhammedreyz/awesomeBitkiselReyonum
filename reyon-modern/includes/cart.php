<?php
/**
 * Cart helpers. The cart page and drawer are drawn by cartview.php.
 *
 */
defined( 'ABSPATH' ) || exit;

/** Lines in the cart (family slugs) and product ids. */
function reyon_modern_cart_lines() {
	$fams = array();
	$ids  = array();
	if ( WC()->cart ) {
		foreach ( WC()->cart->get_cart() as $item ) {
			$ids[]  = (int) $item['product_id'];
			$fams[] = sm_family( $item['product_id'] );
		}
	}
	return array( array_values( array_unique( array_filter( $fams ) ) ), $ids );
}
