<?php
/**
 * Storefront UI strings in six languages (tr, en, de, ru, kk, ar), loaded from
 * strings.json. Product content is translated with Polylang; these cover the
 * shop chrome the plugin renders.
 */
defined( 'ABSPATH' ) || exit;

function reyon_modern_strings() {
	static $data = null;
	if ( null === $data ) {
		$raw  = file_get_contents( REYON_MODERN_DIR . 'includes/strings.json' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$data = json_decode( (string) $raw, true );
		if ( ! is_array( $data ) ) {
			$data = array( 't' => array( 'tr' => array() ) );
		}
	}
	return $data;
}

/**
 * Translate a UI key for the current language, filling {placeholders}.
 * Values are our own copy (may contain <b>); callers escape placeholder values.
 *
 * @return string|array
 */
function sm_t( $key, $vars = array() ) {
	$d    = reyon_modern_strings();
	$lang = reyon_modern_lang();
	if ( isset( $d['t'][ $lang ][ $key ] ) ) {
		$s = $d['t'][ $lang ][ $key ];
	} elseif ( isset( $d['t']['tr'][ $key ] ) ) {
		$s = $d['t']['tr'][ $key ];
	} else {
		return $key;
	}
	if ( ! is_string( $s ) ) {
		return $s;
	}
	return preg_replace_callback(
		'/\{(\w+)\}/',
		function ( $m ) use ( $vars ) {
			return isset( $vars[ $m[1] ] ) ? $vars[ $m[1] ] : '';
		},
		$s
	);
}

/** Echo a translated string allowing only the inline markup our copy uses. */
function sm_e( $key, $vars = array() ) {
	echo wp_kses( sm_t( $key, $vars ), array( 'b' => array( 'class' => true, 'dir' => true ), 'a' => array( 'href' => true ) ) );
}

/** Strings the browser script needs. */
function reyon_modern_js_strings() {
	$keys = array( 'add', 'in_cart', 'added', 'keep_shop', 'go_cart', 'sheet_left', 'sheet_free', 'upg_b', 'search_none', 'down_t', 'down_drop', 'cur_note', 'lang_title', 'cur_title', 'cur_fine', 'addon_err', 'add_with', 'close', 'review_rate' );
	$out  = array();
	$d    = reyon_modern_strings();
	$lang = reyon_modern_lang();
	foreach ( $keys as $k ) {
		// Raw copy: the browser fills {placeholders} itself (sm_t() would blank them).
		$out[ $k ] = isset( $d['t'][ $lang ][ $k ] ) ? $d['t'][ $lang ][ $k ] : ( isset( $d['t']['tr'][ $k ] ) ? $d['t']['tr'][ $k ] : $k );
	}
	return $out;
}
