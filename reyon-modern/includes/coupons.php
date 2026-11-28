<?php
/**
 * Coupons: campaign coupons the shop shows as tickets (first order, this month,
 * today) and a reward coupon issued after every order for the next one.
 *
 * All of them are ordinary WooCommerce coupons (Marketing → Coupons), so
 * WooCommerce validates minimum amounts, expiry and usage. This file creates
 * them from the settings and adds the two rules WooCommerce lacks: "first
 * order only" and "reward voids when the order is cancelled".
 */
defined( 'ABSPATH' ) || exit;

/** Turkish month names in capitals without diacritics, for codes like KASIM50. */
function reyon_modern_month_code() {
	$m = array( 'OCAK', 'SUBAT', 'MART', 'NISAN', 'MAYIS', 'HAZIRAN', 'TEMMUZ', 'AGUSTOS', 'EYLUL', 'EKIM', 'KASIM', 'ARALIK' );
	return $m[ (int) wp_date( 'n' ) - 1 ];
}

/** End of today / this month as a timestamp in the site's time zone. */
function reyon_modern_ts_end( $what ) {
	$tz  = wp_timezone();
	$now = new DateTime( 'now', $tz );
	if ( 'month' === $what ) {
		$now->modify( 'last day of this month' );
	}
	$now->setTime( 23, 59, 59 );
	return $now->getTimestamp();
}

/**
 * Create or update a campaign coupon when its settings changed. A small option
 * remembers what was written, so normal page views do not touch the database.
 */
function reyon_modern_coupon_ensure( $code, $type, $amount, $min, $expires ) {
	$state = get_option( 'reyon_modern_cp_state', array() );
	$sig   = md5( wp_json_encode( array( $type, $amount, $min, $expires ) ) );
	if ( isset( $state[ $code ] ) && $state[ $code ] === $sig ) {
		return;
	}
	$id = wc_get_coupon_id_by_code( $code );
	$c  = new WC_Coupon( $id ? $id : 0 );
	$c->set_code( $code );
	$c->set_discount_type( 'fixed_cart' );
	$c->set_amount( $amount );
	$c->set_minimum_amount( $min );
	$c->set_individual_use( true );
	$c->set_date_expires( $expires ? $expires : null );
	$c->set_description( 'Reyon Modern kampanya kuponu (' . $type . '). Ayarlar → Reyon Modern ekranından yönetilir.' );
	if ( 'first' === $type ) {
		$c->set_usage_limit_per_user( 1 );
	}
	$c->update_meta_data( '_sm_campaign', $type );
	$c->save();
	if ( 'publish' !== get_post_status( $c->get_id() ) ) {
		wp_update_post( array( 'ID' => $c->get_id(), 'post_status' => 'publish' ) );
	}
	$state[ $code ] = $sig;
	update_option( 'reyon_modern_cp_state', $state, true );
}

/**
 * Active campaign coupons, best first.
 *
 * @return array[] code, type, amount, min, ends (timestamp or 0)
 */
function reyon_modern_campaigns() {
	static $list = null;
	if ( null !== $list ) {
		return $list;
	}
	$list = array();
	if ( ! reyon_modern_opt( 'enable_coupons' ) || ! class_exists( 'WC_Coupon' ) ) {
		return $list;
	}
	$o     = reyon_modern_opt();
	$today = wp_date( 'Y-m-d' );
	$defs  = array();
	if ( (float) $o['cp_day'] > 0 && $o['cp_day_date'] === $today ) {
		$defs[] = array( 'BUGUN' . (int) $o['cp_day'], 'day', (float) $o['cp_day'], (float) $o['cp_day_min'], reyon_modern_ts_end( 'day' ) );
	}
	if ( (float) $o['cp_month'] > 0 ) {
		$defs[] = array( reyon_modern_month_code() . (int) $o['cp_month'], 'month', (float) $o['cp_month'], (float) $o['cp_month_min'], reyon_modern_ts_end( 'month' ) );
	}
	if ( (float) $o['cp_first'] > 0 ) {
		$defs[] = array( 'ILK' . (int) $o['cp_first'], 'first', (float) $o['cp_first'], (float) $o['cp_first_min'], 0 );
	}
	foreach ( $defs as $d ) {
		reyon_modern_coupon_ensure( $d[0], $d[1], $d[2], $d[3], $d[4] );
		$list[] = array( 'code' => $d[0], 'type' => $d[1], 'amount' => $d[2], 'min' => $d[3], 'ends' => $d[4] );
	}
	// Reward coupons this shopper earned earlier (known e-mail in the session).
	foreach ( reyon_modern_my_rewards() as $r ) {
		array_unshift( $list, $r );
	}
	// A first-order coupon makes no sense for someone who already ordered.
	if ( reyon_modern_known_customer_orders() > 0 ) {
		$list = array_values( array_filter( $list, function ( $c ) { return 'first' !== $c['type']; } ) );
	}
	return $list;
}

/** E-mail of the current shopper if WooCommerce knows it (account or earlier checkout). */
function reyon_modern_shopper_email() {
	if ( is_user_logged_in() ) {
		return strtolower( wp_get_current_user()->user_email );
	}
	if ( function_exists( 'WC' ) && WC()->customer ) {
		return strtolower( (string) WC()->customer->get_billing_email() );
	}
	return '';
}

/** Earlier orders of the current shopper (0 when unknown). */
function reyon_modern_known_customer_orders() {
	static $n = null;
	if ( null === $n ) {
		$email = reyon_modern_shopper_email();
		$n     = $email ? reyon_modern_count_orders( $email, '' ) : 0;
	}
	return $n;
}

/** Orders that count as real purchases, by e-mail and/or phone. */
function reyon_modern_count_orders( $email, $phone ) {
	$statuses = array( 'wc-processing', 'wc-completed', 'wc-on-hold' );
	$ids      = array();
	if ( $email ) {
		$ids = array_merge( $ids, wc_get_orders( array( 'billing_email' => $email, 'status' => $statuses, 'limit' => 10, 'return' => 'ids' ) ) );
	}
	$digits = preg_replace( '/\D/', '', (string) $phone );
	if ( strlen( $digits ) >= 10 ) {
		$ten = substr( $digits, -10 );
		foreach ( array_unique( array( $phone, $ten, '0' . $ten, '90' . $ten, '+90' . $ten ) ) as $variant ) {
			$ids = array_merge( $ids, wc_get_orders( array( 'billing_phone' => $variant, 'status' => $statuses, 'limit' => 10, 'return' => 'ids' ) ) );
		}
	}
	return count( array_unique( $ids ) );
}

/** Unused, unexpired reward coupons that belong to the shopper's e-mail. */
function reyon_modern_my_rewards() {
	$email = reyon_modern_shopper_email();
	if ( ! $email ) {
		return array();
	}
	$ids = get_posts(
		array(
			'post_type'      => 'shop_coupon',
			'post_status'    => 'publish',
			'posts_per_page' => 3,
			'fields'         => 'ids',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array( 'key' => '_sm_campaign', 'value' => array( 'reward', 'renew', 'sorry' ), 'compare' => 'IN' ),
				array( 'key' => '_sm_owner', 'value' => $email ),
			),
		)
	);
	$out = array();
	foreach ( $ids as $id ) {
		$c   = new WC_Coupon( $id );
		$exp = $c->get_date_expires();
		if ( ( $exp && $exp->getTimestamp() < time() ) || ( $c->get_usage_limit() && $c->get_usage_count() >= $c->get_usage_limit() ) ) {
			continue;
		}
		$out[] = array( 'code' => strtoupper( $c->get_code() ), 'type' => in_array( $c->get_meta( '_sm_campaign' ), array( 'renew', 'sorry' ), true ) ? $c->get_meta( '_sm_campaign' ) : 'reward', 'amount' => (float) $c->get_amount(), 'min' => (float) $c->get_minimum_amount(), 'ends' => $exp ? $exp->getTimestamp() : 0 );
	}
	return $out;
}

/** Best campaign for a product page ribbon (largest amount the shopper can use). */
function reyon_modern_best_campaign() {
	$best = null;
	foreach ( reyon_modern_campaigns() as $c ) {
		if ( ! $best || $c['amount'] > $best['amount'] ) {
			$best = $c;
		}
	}
	return $best;
}

function reyon_modern_campaign_label( $c ) {
	$map = array( 'first' => 'cp_first_t', 'month' => 'cp_month_t', 'day' => 'cp_day_t', 'reward' => 'cp_reward_t', 'renew' => 'cp_renew_t', 'sorry' => 'cp_sorry_t' );
	return sm_t( isset( $map[ $c['type'] ] ) ? $map[ $c['type'] ] : 'cp_reward_t' );
}

function reyon_modern_applied_codes() {
	return ( function_exists( 'WC' ) && WC()->cart ) ? array_map( 'strtoupper', WC()->cart->get_applied_coupons() ) : array();
}

/**
 * Coupon tickets for the drawer, cart page and checkout.
 *
 * @param float $sub cart subtotal incl. tax
 */
function reyon_modern_coupon_tickets( $sub ) {
	$list = reyon_modern_campaigns();
	if ( ! $list ) {
		return '';
	}
	$applied = reyon_modern_applied_codes();
	$html    = '<div class="sm-cps"><h3 class="sm-cps__h">' . reyon_modern_icon( 'ticket' ) . esc_html( sm_t( 'cp_title' ) ) . '</h3><div class="sm-cps__list">';
	foreach ( $list as $c ) {
		$on   = in_array( $c['code'], $applied, true );
		$left = max( 0, $c['min'] - $sub );
		$meta = array();
		if ( $c['min'] > 0 ) {
			$meta[] = sm_t( 'cp_min', array( 'min' => reyon_modern_price_text( $c['min'] ) ) );
		}
		if ( $c['ends'] ) {
			$meta[] = 'day' === $c['type'] ? sm_t( 'cp_today' ) : sm_t( 'cp_until', array( 'd' => wp_date( 'j F', $c['ends'] ) ) );
		}
		if ( $on ) {
			$btn = '<button type="button" class="sm-cp__btn is-on" data-coupon-off="' . esc_attr( $c['code'] ) . '">' . reyon_modern_icon( 'check' ) . esc_html( sm_t( 'cp_applied' ) ) . '</button>';
		} elseif ( $left > 0 ) {
			$btn = '<span class="sm-cp__need">' . esc_html( sm_t( 'cp_need', array( 'left' => reyon_modern_price_text( $left ) ) ) ) . '</span>';
		} else {
			$btn = '<button type="button" class="sm-cp__btn" data-coupon="' . esc_attr( $c['code'] ) . '">' . esc_html( sm_t( 'cp_apply' ) ) . '</button>';
		}
		$html .= sprintf(
			'<div class="sm-cp sm-cp--%1$s%2$s"><div class="sm-cp__amt">%3$s<small>%4$s</small></div><div class="sm-cp__body"><strong>%5$s</strong><span>%6$s</span><code>%7$s</code></div><div class="sm-cp__act">%8$s</div></div>',
			esc_attr( $c['type'] ),
			$on ? ' is-on' : ( $left > 0 ? ' is-locked' : '' ),
			reyon_modern_price( $c['amount'], true ),
			esc_html( sm_t( 'off' ) ),
			esc_html( reyon_modern_campaign_label( $c ) ),
			esc_html( implode( ' · ', $meta ) ),
			esc_html( $c['code'] ),
			$btn
		);
	}
	return $html . '</div></div>';
}

/** "Complete this order and earn a coupon for the next one." */
function reyon_modern_reward_promo( $sub ) {
	if ( ! reyon_modern_opt( 'enable_coupons' ) || (float) reyon_modern_opt( 'rw_amount' ) <= 0 ) {
		return '';
	}
	$amt  = reyon_modern_reward_amount_for( reyon_modern_known_customer_orders() );
	$need = max( 0, (float) reyon_modern_opt( 'rw_earn_min' ) - $sub );
	$text = $need > 0
		? sm_t( 'rw_need', array( 'left' => esc_html( reyon_modern_price_text( $need ) ), 'amt' => esc_html( reyon_modern_price_text( $amt ) ) ) )
		: sm_t( 'rw_cart', array( 'amt' => esc_html( reyon_modern_price_text( $amt ) ) ) );
	return '<div class="sm-reward">' . reyon_modern_icon( 'gift' ) . '<span>' . wp_kses_post( $text ) . '</span></div>';
}

/** Reward size: regular customers (enough earlier orders) get the larger one. */
function reyon_modern_reward_amount_for( $earlier_orders ) {
	$o = reyon_modern_opt();
	return ( (float) $o['rw_loyal'] > 0 && $earlier_orders >= (int) $o['rw_loyal_after'] ) ? (float) $o['rw_loyal'] : (float) $o['rw_amount'];
}

/* ---------- Rules ---------- */

/* First-order coupon: logged-in shoppers are checked when the coupon is applied… */
add_filter( 'woocommerce_coupon_is_valid', 'reyon_modern_first_order_valid', 10, 2 );
function reyon_modern_first_order_valid( $valid, $coupon ) {
	if ( $valid && 'first' === $coupon->get_meta( '_sm_campaign' ) && reyon_modern_known_customer_orders() > 0 ) {
		throw new Exception( esc_html( sm_t( 'cp_err_first' ) ), 100 ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	return $valid;
}

/* …and everybody again at checkout, by the e-mail and phone they typed. */
add_action( 'woocommerce_after_checkout_validation', 'reyon_modern_first_order_checkout', 10, 2 );
function reyon_modern_first_order_checkout( $data, $errors ) {
	if ( ! WC()->cart ) {
		return;
	}
	foreach ( WC()->cart->get_applied_coupons() as $code ) {
		$c = new WC_Coupon( $code );
		if ( 'first' !== $c->get_meta( '_sm_campaign' ) ) {
			continue;
		}
		$email = isset( $data['billing_email'] ) ? strtolower( $data['billing_email'] ) : '';
		$phone = isset( $data['billing_phone'] ) ? $data['billing_phone'] : '';
		if ( reyon_modern_count_orders( $email, $phone ) > 0 ) {
			WC()->cart->remove_coupon( $code );
			$errors->add( 'sm_first_order', sm_t( 'cp_err_first' ) );
		}
	}
}

/* ---------- Reward coupon after an order ---------- */

add_action( 'woocommerce_checkout_order_processed', 'reyon_modern_issue_reward', 20, 1 );
function reyon_modern_issue_reward( $order_id ) {
	$order = wc_get_order( $order_id );
	$o     = reyon_modern_opt();
	if ( ! $order || ! $o['enable_coupons'] || (float) $o['rw_amount'] <= 0 || $order->get_meta( '_sm_reward_code' ) ) {
		return;
	}
	$sub = (float) $order->get_subtotal() + (float) $order->get_cart_tax();
	if ( $sub < (float) $o['rw_earn_min'] ) {
		return;
	}
	$email   = strtolower( (string) $order->get_billing_email() );
	$earlier = max( 0, reyon_modern_count_orders( $email, $order->get_billing_phone() ) - 1 );
	$amount  = reyon_modern_reward_amount_for( $earlier );
	$code    = 'SIDRA' . strtoupper( wp_generate_password( 6, false, false ) );
	$c       = new WC_Coupon();
	$c->set_code( $code );
	$c->set_discount_type( 'fixed_cart' );
	$c->set_amount( $amount );
	$c->set_minimum_amount( (float) $o['rw_min'] );
	$c->set_individual_use( true );
	$c->set_usage_limit( 1 );
	$c->set_date_expires( time() + max( 1, (int) $o['rw_days'] ) * DAY_IN_SECONDS );
	if ( $email ) {
		$c->set_email_restrictions( array( $email ) );
	}
	$c->set_description( 'Sipariş #' . $order->get_order_number() . ' sonrası verilen ödül kuponu.' );
	$c->update_meta_data( '_sm_campaign', 'reward' );
	$c->update_meta_data( '_sm_owner', $email );
	$c->update_meta_data( '_sm_order', $order->get_id() );
	$c->save();
	$order->update_meta_data( '_sm_reward_code', $code );
	$order->save();
}

/* The reward is for completed purchases: cancelled, failed or refunded orders void it. */
foreach ( array( 'cancelled', 'failed', 'refunded' ) as $sm_status ) {
	add_action( 'woocommerce_order_status_' . $sm_status, 'reyon_modern_void_reward' );
}
function reyon_modern_void_reward( $order_id ) {
	$order = wc_get_order( $order_id );
	$code  = $order ? $order->get_meta( '_sm_reward_code' ) : '';
	$id    = $code ? wc_get_coupon_id_by_code( $code ) : 0;
	if ( $id ) {
		wp_trash_post( $id );
	}
}

function reyon_modern_reward_box( $order ) {
	$code = $order ? $order->get_meta( '_sm_reward_code' ) : '';
	$id   = $code ? wc_get_coupon_id_by_code( $code ) : 0;
	if ( ! $id ) {
		return '';
	}
	$c   = new WC_Coupon( $id );
	$exp = $c->get_date_expires();
	return sprintf(
		'<div class="sm-rwbox">%1$s<div><strong>%2$s</strong><span>%3$s</span></div><button type="button" class="sm-rwbox__code" data-copy="%4$s"><code>%4$s</code><small>%5$s</small></button></div>',
		reyon_modern_icon( 'gift' ),
		esc_html( sm_t( 'rw_done_t', array( 'amt' => reyon_modern_price_text( $c->get_amount() ) ) ) ),
		esc_html( sm_t( 'rw_done_s', array( 'min' => reyon_modern_price_text( $c->get_minimum_amount() ), 'd' => $exp ? wp_date( 'j F Y', $exp->getTimestamp() ) : '' ) ) ),
		esc_html( $code ),
		esc_html( sm_t( 'rw_copy' ) )
	);
}

add_action( 'woocommerce_thankyou', 'reyon_modern_thankyou_reward', 4 );
function reyon_modern_thankyou_reward( $order_id ) {
	echo reyon_modern_reward_box( wc_get_order( $order_id ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts
}

add_action( 'woocommerce_email_after_order_table', 'reyon_modern_email_reward', 10, 3 );
function reyon_modern_email_reward( $order, $sent_to_admin, $plain_text ) {
	$code = $order->get_meta( '_sm_reward_code' );
	if ( $sent_to_admin || ! $code || ! wc_get_coupon_id_by_code( $code ) ) {
		return;
	}
	$c    = new WC_Coupon( $code );
	$line = sm_t( 'rw_done_t', array( 'amt' => reyon_modern_price_text( $c->get_amount() ) ) ) . ': ' . $code;
	echo $plain_text ? "\n" . esc_html( $line ) . "\n" : '<p style="font-size:16px;padding:12px;border:2px dashed #2f7d12;border-radius:8px"><strong>' . esc_html( $line ) . '</strong></p>';
}
