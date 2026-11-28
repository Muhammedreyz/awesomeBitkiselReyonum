<?php
/**
 * Reference currencies. Orders are always taken in TRY (cash/card on delivery);
 * the visitor can view prices in USD, EUR, RUB or KZT. Conversion happens in the
 * browser from a data-tl attribute, so cached pages stay correct.
 * Rates are refreshed daily from open.er-api.com (free, no key).
 */
defined( 'ABSPATH' ) || exit;

function reyon_modern_currencies() {
	return array(
		'TRY' => 'TL',
		'USD' => 'USD $',
		'EUR' => 'EUR €',
		'RUB' => 'RUB ₽',
		'KZT' => 'KZT ₸',
	);
}

/** Default display currency per language. */
function reyon_modern_lang_currency( $lang ) {
	$map = array( 'tr' => 'TRY', 'en' => 'USD', 'de' => 'EUR', 'ru' => 'RUB', 'kk' => 'KZT', 'ar' => 'USD' );
	return isset( $map[ $lang ] ) ? $map[ $lang ] : 'TRY';
}

function reyon_modern_fx_rates() {
	$fx = get_option( 'reyon_modern_fx' );
	if ( ! is_array( $fx ) || empty( $fx['rates'] ) || ( time() - (int) $fx['updated'] ) > 2 * DAY_IN_SECONDS ) {
		$fresh = reyon_modern_fx_fetch();
		if ( $fresh ) {
			$fx = $fresh;
		}
	}
	return is_array( $fx ) ? $fx : null;
}

function reyon_modern_fx_fetch() {
	$res = wp_remote_get( 'https://open.er-api.com/v6/latest/TRY', array( 'timeout' => 8 ) );
	if ( is_wp_error( $res ) || 200 !== wp_remote_retrieve_response_code( $res ) ) {
		return null;
	}
	$body = json_decode( wp_remote_retrieve_body( $res ), true );
	if ( empty( $body['rates'] ) || ! is_array( $body['rates'] ) ) {
		return null;
	}
	$rates = array( 'TRY' => 1 );
	foreach ( array_keys( reyon_modern_currencies() ) as $c ) {
		if ( isset( $body['rates'][ $c ] ) ) {
			$rates[ $c ] = (float) $body['rates'][ $c ];
		}
	}
	$fx = array( 'rates' => $rates, 'updated' => time() );
	update_option( 'reyon_modern_fx', $fx, false );
	return $fx;
}

add_action( 'reyon_modern_fx_cron', 'reyon_modern_fx_fetch' );
add_action( 'init', 'reyon_modern_fx_schedule' );
function reyon_modern_fx_schedule() {
	if ( ! wp_next_scheduled( 'reyon_modern_fx_cron' ) ) {
		wp_schedule_event( time() + 60, 'daily', 'reyon_modern_fx_cron' );
	}
}
register_deactivation_hook( REYON_MODERN_FILE, 'reyon_modern_fx_unschedule' );
function reyon_modern_fx_unschedule() {
	wp_clear_scheduled_hook( 'reyon_modern_fx_cron' );
}

function reyon_modern_fx_payload() {
	$fx = reyon_modern_fx_rates();
	if ( ! $fx ) {
		return null;
	}
	$curs = array();
	foreach ( reyon_modern_currencies() as $code => $label ) {
		if ( isset( $fx['rates'][ $code ] ) ) {
			$curs[] = array( 'code' => $code, 'label' => $label, 'rate' => $fx['rates'][ $code ] );
		}
	}
	return array(
		'curs'     => $curs,
		'default'  => reyon_modern_lang_currency( reyon_modern_lang() ),
		'locale'   => array( 'tr' => 'tr-TR', 'en' => 'en-US', 'de' => 'de-DE', 'ru' => 'ru-RU', 'kk' => 'ru-KZ', 'ar' => 'ar-u-nu-latn' )[ reyon_modern_lang() ],
		'updated'  => (int) $fx['updated'],
	);
}

/** Mark every price with its TL amount so the script can convert it. */
add_filter( 'wc_price', 'reyon_modern_mark_price', 20, 4 );
function reyon_modern_mark_price( $html, $price, $args, $unformatted ) {
	if ( ! reyon_modern_opt( 'enable_currency' ) || ( is_admin() && ! wp_doing_ajax() ) || doing_action( 'woocommerce_email_header' ) ) {
		return $html;
	}
	$decimals = isset( $args['decimals'] ) ? (int) $args['decimals'] : wc_get_price_decimals();
	return '<span class="sm-p" data-tl="' . esc_attr( (float) $unformatted ) . '" data-d="' . esc_attr( $decimals ) . '">' . $html . '</span>';
}
