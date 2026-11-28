<?php
/**
 * Cart endpoints used by the storefront script. Like WooCommerce's own
 * add-to-cart endpoint they act only on the visitor's own session cart, so they
 * take no nonce (pages are cached and a stale nonce would break them).
 */
defined( 'ABSPATH' ) || exit;

foreach ( array( 'sm_cart_set', 'sm_cart_add', 'sm_cart_line', 'sm_coupon', 'sm_search', 'sm_cart_swap', 'sm_sheet', 'sm_add_with' ) as $sm_action ) {
	add_action( 'wp_ajax_' . $sm_action, 'reyon_modern_ajax_' . $sm_action );
	add_action( 'wp_ajax_nopriv_' . $sm_action, 'reyon_modern_ajax_' . $sm_action );
}

function reyon_modern_ajax_ready() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		wp_send_json_error( 'no-cart', 400 );
	}
}

function reyon_modern_find_cart_key( $pid ) {
	foreach ( WC()->cart->get_cart() as $key => $item ) {
		if ( (int) $item['product_id'] === (int) $pid ) {
			return $key;
		}
	}
	return '';
}

/** Set the quantity of a product (adds it when missing, removes at 0). */
function reyon_modern_ajax_sm_cart_set() {
	reyon_modern_ajax_ready();
	$pid = isset( $_POST['pid'] ) ? absint( $_POST['pid'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$qty = isset( $_POST['qty'] ) ? max( 0, min( 99, (int) $_POST['qty'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$p   = wc_get_product( $pid );
	if ( ! $p || ! $p->is_purchasable() ) {
		wp_send_json_error( 'product', 400 );
	}
	$key = reyon_modern_find_cart_key( $pid );
	if ( $key ) {
		WC()->cart->set_quantity( $key, $qty, true );
	} elseif ( $qty > 0 && ! WC()->cart->add_to_cart( $pid, $qty ) ) {
		reyon_modern_ajax_fail();
	}
	WC_AJAX::get_refreshed_fragments();
}

/** Add a quantity of a product (product page button). */
function reyon_modern_ajax_sm_cart_add() {
	reyon_modern_ajax_ready();
	$pid = isset( $_POST['pid'] ) ? absint( $_POST['pid'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$qty = isset( $_POST['qty'] ) ? max( 1, min( 99, (int) $_POST['qty'] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification
	$p   = wc_get_product( $pid );
	if ( ! $p || ! $p->is_purchasable() || ! WC()->cart->add_to_cart( $pid, $qty ) ) {
		reyon_modern_ajax_fail();
	}
	do_action( 'woocommerce_ajax_added_to_cart', $pid );
	WC_AJAX::get_refreshed_fragments();
}

/** Set the quantity of one cart line by its key (0 removes it). */
function reyon_modern_ajax_sm_cart_line() {
	reyon_modern_ajax_ready();
	$key = isset( $_POST['key'] ) ? sanitize_key( wp_unslash( $_POST['key'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$qty = isset( $_POST['qty'] ) ? max( 0, min( 99, (int) $_POST['qty'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $key && WC()->cart->get_cart_item( $key ) ) {
		if ( $qty > 0 ) {
			WC()->cart->set_quantity( $key, $qty, true );
		} else {
			WC()->cart->remove_cart_item( $key );
		}
	}
	WC_AJAX::get_refreshed_fragments();
}

/** Apply (code) or remove (off) a coupon. */
function reyon_modern_ajax_sm_coupon() {
	reyon_modern_ajax_ready();
	$code = isset( $_POST['code'] ) ? wc_format_coupon_code( wp_unslash( $_POST['code'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$off  = isset( $_POST['off'] ) ? wc_format_coupon_code( wp_unslash( $_POST['off'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $off ) {
		WC()->cart->remove_coupon( $off );
		WC()->cart->calculate_totals();
	} elseif ( $code ) {
		if ( ! WC()->cart->apply_coupon( $code ) ) {
			reyon_modern_ajax_fail();
		}
		WC()->cart->calculate_totals();
	}
	wc_clear_notices();
	WC_AJAX::get_refreshed_fragments();
}

/**
 * Search suggestions in the visitor's language (the Store API mixes all
 * Polylang languages). Hidden and add-on-only products are left out.
 */
function reyon_modern_ajax_sm_search() {
	$q    = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$lang = isset( $_GET['lang'] ) ? sanitize_key( $_GET['lang'] ) : 'tr'; // phpcs:ignore WordPress.Security.NonceVerification
	if ( mb_strlen( $q ) < 2 ) {
		wp_send_json_success( array() );
	}
	$args = array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		's'              => $q,
		'posts_per_page' => 6,
		'fields'         => 'ids',
		'tax_query'      => array( array( 'taxonomy' => 'product_visibility', 'field' => 'name', 'terms' => array( 'exclude-from-search', 'outofstock' ), 'operator' => 'NOT IN' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
	);
	if ( function_exists( 'pll_languages_list' ) ) {
		$args['lang'] = in_array( $lang, pll_languages_list(), true ) ? $lang : pll_default_language();
	}
	$out = array();
	foreach ( get_posts( $args ) as $id ) {
		$p = wc_get_product( $id );
		if ( ! $p || sm_is_addon_only( $p ) ) {
			continue;
		}
		$out[] = array(
			'name'  => $p->get_name(),
			'url'   => $p->get_permalink(),
			'img'   => (string) wp_get_attachment_image_url( $p->get_image_id(), 'thumbnail' ),
			'price' => (float) $p->get_price(),
			'html'  => reyon_modern_price( $p->get_price() ),
		);
	}
	wp_send_json_success( $out );
}

/** Send the first error notice (e.g. the add-on-only rule) back to the script. */
function reyon_modern_ajax_fail() {
	$errors = wc_get_notices( 'error' );
	wc_clear_notices();
	$msg = $errors ? wp_strip_all_tags( is_array( $errors[0] ) ? $errors[0]['notice'] : $errors[0] ) : sm_t( 'addon_err' );
	wp_send_json_error( array( 'message' => $msg ) );
}

/** Add an add-on together with the product it belongs to (main first, so the rule passes). */
function reyon_modern_ajax_sm_add_with() {
	reyon_modern_ajax_ready();
	$main  = isset( $_POST['main'] ) ? absint( $_POST['main'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$addon = isset( $_POST['addon'] ) ? absint( $_POST['addon'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $main && ! reyon_modern_find_cart_key( $main ) && ! WC()->cart->add_to_cart( $main, 1 ) ) {
		reyon_modern_ajax_fail();
	}
	if ( $addon && ! reyon_modern_find_cart_key( $addon ) && ! WC()->cart->add_to_cart( $addon, 1 ) ) {
		reyon_modern_ajax_fail();
	}
	WC_AJAX::get_refreshed_fragments();
}

/** Replace one cart line (by key or product id) with one unit of another product. */
function reyon_modern_ajax_sm_cart_swap() {
	reyon_modern_ajax_ready();
	$from = isset( $_POST['from'] ) ? sanitize_text_field( wp_unslash( $_POST['from'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$to   = isset( $_POST['to'] ) ? absint( $_POST['to'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$p    = wc_get_product( $to );
	if ( ! $p || ! $p->is_purchasable() ) {
		wp_send_json_error( 'product', 400 );
	}
	$key = WC()->cart->get_cart_item( $from ) ? $from : reyon_modern_find_cart_key( absint( $from ) );
	if ( $key ) {
		WC()->cart->remove_cart_item( $key );
	}
	$existing = reyon_modern_find_cart_key( $to );
	if ( $existing ) {
		$item = WC()->cart->get_cart_item( $existing );
		WC()->cart->set_quantity( $existing, (int) $item['quantity'] + 1, true );
	} else {
		WC()->cart->add_to_cart( $to, 1 );
	}
	WC_AJAX::get_refreshed_fragments();
}

/** HTML for the "added to cart" sheet, with a pack upgrade when one saves money. */
function reyon_modern_ajax_sm_sheet() {
	reyon_modern_ajax_ready();
	$pid = isset( $_POST['pid'] ) ? absint( $_POST['pid'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$p   = wc_get_product( $pid );
	if ( ! $p ) {
		wp_send_json_error( 'product', 400 );
	}
	$free = reyon_modern_free_shipping_min();
	$sub  = (float) WC()->cart->get_subtotal() + (float) WC()->cart->get_subtotal_tax();
	$left = $free > 0 ? max( 0, $free - $sub ) : 0;
	$up   = reyon_modern_opt( 'enable_upsell' ) ? sm_upsell_pack( $p ) : null;

	ob_start();
	echo '<div class="sm-sheet__h">' . reyon_modern_icon( 'check' ) . esc_html( sm_t( 'added' ) ) . '</div>'; // phpcs:ignore
	echo '<div class="sm-sheet__it">' . $p->get_image( 'thumbnail', array( 'alt' => '' ) ) . '<span>' . esc_html( $p->get_name() ) . '<br><b>' . wp_kses_post( reyon_modern_price( $p->get_price() ) ) . '</b></span></div>'; // phpcs:ignore
	if ( $up ) {
		printf(
			'<div class="sm-sheet__upg"><span>%s</span><button type="button" data-swap="%d:%d">%s</button></div>',
			esc_html( sm_t( 'upg', array( 'pack' => sm_pack_word( $up ), 's' => reyon_modern_price_text( sm_pack_saving( $up ) ) ) ) ),
			$p->get_id(),
			$up->get_id(),
			esc_html( sm_t( 'upg_b' ) )
		);
	}
	echo '<div class="sm-sheet__fs">' . wp_kses_post( $left > 0 ? sm_t( 'sheet_left', array( 'left' => esc_html( reyon_modern_price_text( $left, false ) ) ) ) : sm_t( 'sheet_free' ) ) . '</div>';
	echo '<div class="sm-sheet__bts"><button type="button" class="sm-btn sm-btn--line" data-close>' . esc_html( sm_t( 'keep_shop' ) ) . '</button><a class="sm-btn sm-btn--gold" href="' . esc_url( wc_get_cart_url() ) . '">' . esc_html( sm_t( 'go_cart' ) ) . '</a></div>';
	wp_send_json_success( array( 'html' => ob_get_clean() ) );
}
