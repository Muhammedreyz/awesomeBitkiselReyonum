<?php
defined( 'ABSPATH' ) || exit;

/**
 * Minimum order amount of the enabled free-shipping method that serves Turkey,
 * read from the WooCommerce shipping zones (cached for an hour).
 */
function reyon_modern_free_shipping_min() {
	static $min = null;
	if ( null !== $min ) {
		return $min;
	}
	$min = 0.0;
	if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
		return $min;
	}
	$cached = get_transient( 'reyon_modern_free_ship_min' );
	if ( false !== $cached ) {
		$min = (float) $cached;
		return $min;
	}
	foreach ( WC_Shipping_Zones::get_zones() as $zone_data ) {
		$zone     = new WC_Shipping_Zone( $zone_data['id'] );
		$serve_tr = false;
		foreach ( $zone->get_zone_locations() as $loc ) {
			if ( ( 'country' === $loc->type && 'TR' === $loc->code ) || ( 'state' === $loc->type && 0 === strpos( $loc->code, 'TR:' ) ) ) {
				$serve_tr = true;
			}
		}
		if ( ! $serve_tr ) {
			continue;
		}
		foreach ( $zone->get_shipping_methods( true ) as $method ) {
			if ( 'free_shipping' === $method->id && in_array( $method->get_option( 'requires' ), array( 'min_amount', 'either', 'both' ), true ) ) {
				$min = (float) $method->get_option( 'min_amount' );
				break 2;
			}
		}
	}
	set_transient( 'reyon_modern_free_ship_min', $min, HOUR_IN_SECONDS );
	return $min;
}

/**
 * Flat shipping fee for Turkey (first enabled flat_rate cost), for copy like "Kargo 99 TL".
 */
function reyon_modern_flat_fee() {
	$cached = get_transient( 'reyon_modern_flat_fee' );
	if ( false !== $cached ) {
		return (float) $cached;
	}
	$fee = 0.0;
	if ( class_exists( 'WC_Shipping_Zones' ) ) {
		foreach ( WC_Shipping_Zones::get_zones() as $zone_data ) {
			$zone = new WC_Shipping_Zone( $zone_data['id'] );
			foreach ( $zone->get_shipping_methods( true ) as $method ) {
				if ( 'flat_rate' === $method->id ) {
					$fee = (float) $method->get_option( 'cost' );
					break 2;
				}
			}
		}
	}
	set_transient( 'reyon_modern_flat_fee', $fee, HOUR_IN_SECONDS );
	return $fee;
}

add_action( 'woocommerce_update_options_shipping', 'reyon_modern_flush_ship_cache' );
add_action( 'woocommerce_shipping_zone_method_status_toggled', 'reyon_modern_flush_ship_cache' );
add_action( 'woocommerce_shipping_zone_method_added', 'reyon_modern_flush_ship_cache' );
add_action( 'woocommerce_shipping_zone_method_deleted', 'reyon_modern_flush_ship_cache' );
add_action( 'update_option', 'reyon_modern_maybe_flush_ship_cache' );
function reyon_modern_flush_ship_cache() {
	delete_transient( 'reyon_modern_free_ship_min' );
	delete_transient( 'reyon_modern_flat_fee' );
}
function reyon_modern_maybe_flush_ship_cache( $option ) {
	if ( 0 === strpos( $option, 'woocommerce_free_shipping_' ) || 0 === strpos( $option, 'woocommerce_flat_rate_' ) ) {
		reyon_modern_flush_ship_cache();
	}
}

/** Price HTML with WooCommerce formatting; $round drops decimals for marketing copy. */
function reyon_modern_price( $amount, $round = false ) {
	return wc_price( (float) $amount, $round ? array( 'decimals' => 0 ) : array() );
}

/** Plain-text price for attributes and sentences. */
function reyon_modern_price_text( $amount, $round = true ) {
	return html_entity_decode( wp_strip_all_tags( reyon_modern_price( $amount, $round ) ), ENT_QUOTES, 'UTF-8' );
}

/** Locale-aware discount label: "%10" in Turkish, "−10 %" in German, "−10%" elsewhere. */
function reyon_modern_off_label( $pct ) {
	$lang = reyon_modern_lang();
	if ( 'tr' === $lang ) {
		return '%' . $pct;
	}
	if ( 'de' === $lang ) {
		return '−' . $pct . ' %';
	}
	return ( 'ar' === $lang ? "\u{200E}" : '' ) . '−' . $pct . '%';
}

function reyon_modern_tel_href( $phone ) {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', (string) $phone );
}

function reyon_modern_whatsapp_href( $number, $text = '' ) {
	$digits = preg_replace( '/\D/', '', (string) $number );
	if ( '' === $digits ) {
		return '';
	}
	return 'https://wa.me/' . $digits . ( '' !== $text ? '?text=' . rawurlencode( $text ) : '' );
}

/** Inline SVG icons (stroke style, currentColor). */
function reyon_modern_icon( $name, $class = 'sm-ic' ) {
	$paths = array(
		'cart'   => '<path d="M3 4h2l2.2 10.4a1.5 1.5 0 001.5 1.2h8.6a1.5 1.5 0 001.5-1.1L21 8H6.2"/><circle cx="9.5" cy="19.5" r="1.4"/><circle cx="17" cy="19.5" r="1.4"/>',
		'search' => '<circle cx="11" cy="11" r="6.5"/><path d="M20 20l-4.2-4.2"/>',
		'phone'  => '<path d="M5 4h3.5l1.6 4-2.1 1.4a11 11 0 005.6 5.6l1.4-2.1 4 1.6V18a2 2 0 01-2 2A15 15 0 013 6a2 2 0 012-2z"/>',
		'truck'  => '<path d="M3 7h11v9H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/>',
		'cash'   => '<rect x="2.5" y="6" width="19" height="12" rx="2"/><circle cx="12" cy="12" r="2.6"/><path d="M6 9.5v5M18 9.5v5"/>',
		'card'   => '<rect x="2.5" y="5.5" width="19" height="13" rx="2"/><path d="M2.5 10h19M6 15h4"/>',
		'shield' => '<path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/><path d="M8.5 12l2.4 2.4 4.6-4.8"/>',
		'box'    => '<path d="M3 7.5L12 3l9 4.5v9L12 21l-9-4.5z"/><path d="M3 7.5l9 4.5 9-4.5M12 12v9"/>',
		'chat'   => '<path d="M4 5h16v11H9l-5 4z"/>',
		'home'   => '<path d="M4 10.5L12 4l8 6.5V20h-5v-6H9v6H4z"/>',
		'grid'   => '<rect x="4" y="4" width="7" height="7" rx="1.5"/><rect x="13" y="4" width="7" height="7" rx="1.5"/><rect x="4" y="13" width="7" height="7" rx="1.5"/><rect x="13" y="13" width="7" height="7" rx="1.5"/>',
		'check'  => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
		'return' => '<path d="M9 14L4 9l5-5"/><path d="M4 9h11a5 5 0 010 10h-3"/>',
		'globe'  => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9s-1.3 6.3-3.8 9c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3z"/>',
		'leaf'   => '<path d="M5 19c0-8 5-13 15-14-1 10-6 15-14 15"/><path d="M5 19l7-7"/>',
		'arrow'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'user'   => '<circle cx="12" cy="8" r="4"/><path d="M4.5 20.5c1.2-4 4.1-6 7.5-6s6.3 2 7.5 6"/>',
		'mail'   => '<rect x="3" y="5.5" width="18" height="13" rx="2"/><path d="M3.5 7l8.5 6 8.5-6"/>',
		'lock'   => '<rect x="5" y="10.5" width="14" height="10" rx="2"/><path d="M8 10.5V8a4 4 0 018 0v2.5"/>',
		'x'      => '<path d="M6 6l12 12M18 6L6 18"/>',
		'trash'  => '<path d="M4 7h16M9 7V4.5h6V7M6.5 7l1 13h9l1-13M10 11v5M14 11v5"/>',
		'ticket' => '<path d="M3 8a2 2 0 002-2h14a2 2 0 002 2v2a2 2 0 000 4v2a2 2 0 00-2 2H5a2 2 0 00-2-2v-2a2 2 0 000-4z"/><path d="M14 6v2.5M14 11v2M14 15.5V18"/>',
		'gift'   => '<rect x="3.5" y="8" width="17" height="4" rx="1"/><path d="M5 12v8h14v-8M12 8v12M12 8c-1.5-3-5-3.5-5-1.2C7 8 9.5 8 12 8zM12 8c1.5-3 5-3.5 5-1.2C17 8 14.5 8 12 8z"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}
