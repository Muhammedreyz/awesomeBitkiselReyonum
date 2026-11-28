<?php
/**
 * Cash on delivery: the shopper picks cash or card at the door, and the
 * carrier's collection fee (tahsilatlı kargo hizmet bedeli) is added to the
 * order with VAT and the shop's margin.
 *
 * The payment method stays WooCommerce's own "cod" gateway, so the cargo
 * integration keeps reading orders as before; the choice is saved on the order
 * and shown in its payment title ("Kapıda ödeme – Kredi kartı").
 */
defined( 'ABSPATH' ) || exit;

/**
 * Carrier tariff (TK 1, before VAT): order value up to → fee. Above the last
 * band the fee is 117.78 TL plus 1% of the amount over 6 250 TL.
 */
function reyon_modern_cod_tariff() {
	return apply_filters(
		'reyon_modern_cod_tariff',
		array( 400 => 18.49, 500 => 20.60, 600 => 22.71, 1250 => 33.28, 2500 => 54.40, 3750 => 75.53, 5000 => 96.65, 6249.99 => 117.78 )
	);
}

/** Fee the shopper pays for an order value: carrier fee + VAT + margin, rounded up to 5 TL. */
function reyon_modern_cod_fee( $amount ) {
	$o = reyon_modern_opt();
	if ( ! $o['enable_cod_fee'] || $amount <= 0 ) {
		return 0.0;
	}
	$cost = null;
	foreach ( reyon_modern_cod_tariff() as $max => $fee ) {
		if ( $amount <= (float) $max ) {
			$cost = $fee;
			break;
		}
	}
	if ( null === $cost ) {
		$cost = 117.78 + 0.01 * ( $amount - 6250 );
	}
	$gross = $cost * ( 1 + (float) $o['cod_vat'] / 100 ) + (float) $o['cod_margin'];
	return (float) ( ceil( $gross / 5 ) * 5 );
}

/** True when the order will be paid at the door (the cod gateway is chosen or is the only one). */
function reyon_modern_cod_selected() {
	if ( ! function_exists( 'WC' ) || ! WC()->session ) {
		return true;
	}
	$chosen = WC()->session->get( 'chosen_payment_method' );
	if ( $chosen ) {
		return 'cod' === $chosen;
	}
	$gws = WC()->payment_gateways() ? WC()->payment_gateways()->get_available_payment_gateways() : array();
	return ! $gws || 'cod' === array_key_first( $gws );
}

add_action( 'woocommerce_cart_calculate_fees', 'reyon_modern_add_cod_fee', 20 );
function reyon_modern_add_cod_fee( $cart ) {
	if ( ( is_admin() && ! wp_doing_ajax() ) || ! reyon_modern_cod_selected() ) {
		return;
	}
	$value = (float) $cart->get_cart_contents_total() + (float) $cart->get_cart_contents_tax() + (float) $cart->get_shipping_total() + (float) $cart->get_shipping_tax();
	$fee   = reyon_modern_cod_fee( $value );
	if ( $fee > 0 ) {
		$cart->add_fee( sm_t( 'cod_fee' ), $fee, false );
	}
}

/* Payment method change on checkout → recalculate (the fee depends on it). */
add_action( 'wp_footer', 'reyon_modern_cod_js', 30 );
function reyon_modern_cod_js() {
	if ( ! is_checkout() || is_order_received_page() ) {
		return;
	}
	echo "<script>jQuery(function($){ $('form.checkout').on('change','input[name=\"payment_method\"]',function(){ $(document.body).trigger('update_checkout'); }); });</script>"; // phpcs:ignore
}

/* Cash or card at the door, inside the payment method box. */
add_filter( 'woocommerce_gateway_description', 'reyon_modern_cod_choice', 20, 2 );
function reyon_modern_cod_choice( $desc, $id ) {
	if ( 'cod' !== $id || ! is_checkout() ) {
		return $desc;
	}
	$cur = '';
	if ( isset( $_POST['post_data'] ) ) { // keep the choice when the order review is redrawn
		parse_str( wp_unslash( $_POST['post_data'] ), $pd ); // phpcs:ignore
		$cur = isset( $pd['sm_cod_type'] ) ? sanitize_key( $pd['sm_cod_type'] ) : '';
	}
	$cur  = in_array( $cur, array( 'cash', 'card' ), true ) ? $cur : 'cash';
	$opts = '';
	foreach ( array( 'cash' => array( 'cash', sm_t( 'cod_cash' ), sm_t( 'cod_cash_s' ) ), 'card' => array( 'card', sm_t( 'cod_card' ), sm_t( 'cod_card_s' ) ) ) as $val => $o ) {
		$opts .= '<label class="sm-codopt"><input type="radio" name="sm_cod_type" value="' . esc_attr( $val ) . '"' . checked( $cur, $val, false ) . '><span class="sm-codopt__i">' . reyon_modern_icon( $o[0] ) . '</span><span class="sm-codopt__t"><b>' . esc_html( $o[1] ) . '</b><small>' . esc_html( $o[2] ) . '</small></span><span class="sm-codopt__r" aria-hidden="true"></span></label>';
	}
	return '<span class="sm-codpick"><span class="sm-codpick__h">' . esc_html( sm_t( 'cod_pick' ) ) . '</span>' . $opts . '</span>';
}

add_action( 'woocommerce_checkout_create_order', 'reyon_modern_cod_save', 20, 2 );
function reyon_modern_cod_save( $order, $data ) {
	if ( 'cod' !== $order->get_payment_method() ) {
		return;
	}
	$type = isset( $_POST['sm_cod_type'] ) && 'card' === $_POST['sm_cod_type'] ? 'card' : 'cash'; // phpcs:ignore WordPress.Security.NonceVerification
	$order->update_meta_data( '_sm_cod_type', $type );
	$label = 'card' === $type ? 'Kredi kartı' : 'Nakit';
	// Card at the door: hand the order to the cargo plugin's own card gateway
	// (Panthera "pk_cod_card"), so the courier panel collects by card.
	$gws = 'card' === $type && function_exists( 'WC' ) ? WC()->payment_gateways()->payment_gateways() : array();
	if ( isset( $gws['pk_cod_card'] ) ) {
		$order->set_payment_method( $gws['pk_cod_card'] );
		$order->add_order_note( 'Müşteri kapıda KREDİ KARTI ile ödemeyi seçti.' );
		return;
	}
	$order->set_payment_method_title( $order->get_payment_method_title() . ' – ' . $label );
	$order->add_order_note( 'Müşteri kapıda ' . ( 'card' === $type ? 'KREDİ KARTI' : 'NAKİT' ) . ' ile ödemeyi seçti.' );
}

add_action( 'woocommerce_admin_order_data_after_billing_address', 'reyon_modern_cod_admin' );
function reyon_modern_cod_admin( $order ) {
	$type = $order->get_meta( '_sm_cod_type' );
	if ( $type ) {
		echo '<p><strong>Kapıda ödeme:</strong> ' . ( 'card' === $type ? 'Kredi kartı' : 'Nakit' ) . '</p>';
	}
}

/* The card-at-door choice lives inside "Kapıda ödeme"; the separate card gateway is not listed twice. */
add_filter( 'woocommerce_available_payment_gateways', 'reyon_modern_hide_card_gateway', 20 );
function reyon_modern_hide_card_gateway( $gws ) {
	if ( ! is_admin() && isset( $gws['cod'], $gws['pk_cod_card'] ) ) {
		unset( $gws['pk_cod_card'] );
	}
	return $gws;
}
