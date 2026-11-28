<?php
/**
 * Plugin Name:       Reyon Modern
 * Plugin URI:        https://bitkiselreyonum.com
 * Description:       Bitkisel Reyonum mağaza deneyimi: header ve alt menü, ürün kartları, sayfa yenilemeden paket seçen ürün sayfası, kenar sepet, upsell/downsell, kuponlar, kapıda ödeme ve ödül kuponu. Bitkisel Reyonum teması ve WooCommerce ile çalışır.
 * Version:           1.6.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Bitkisel Reyonum
 * Text Domain:       reyon-modern
 * WC requires at least: 7.5
 */

defined( 'ABSPATH' ) || exit;

define( 'REYON_MODERN_VERSION', '1.6.0' );
define( 'REYON_MODERN_FILE', __FILE__ );
define( 'REYON_MODERN_DIR', plugin_dir_path( __FILE__ ) );
define( 'REYON_MODERN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Plugin options with defaults (single option row).
 */
function reyon_modern_opt( $key = null ) {
	$defaults = array(
		'enable_design'   => 1,
		'enable_i18n'     => 1,
		'enable_checkout' => 1,
		'enable_upsell'   => 1,
		'enable_currency' => 1,
		'phone'           => '+90 531 862 41 41',
		'phone_local'     => '0531 862 41 41',
		'whatsapp'        => '',
		'tawk'            => '5d0ccb9253d10a56bd7b37ab/default',
		'gsc_verify'      => '',
		'ga4'             => '',
		'support_hours'   => '10:00–03:00',
		'cod_fee'         => 50,
		'hero_image'      => '',
		'enable_coupons'  => 1,
		'cp_first'        => 75,
		'cp_first_min'    => 500,
		'cp_month'        => 50,
		'cp_month_min'    => 700,
		'cp_day'          => 100,
		'cp_day_min'      => 1500,
		'cp_day_date'     => '',
		'rw_amount'       => 150,
		'rw_loyal'        => 200,
		'rw_loyal_after'  => 2,
		'rw_min'          => 750,
		'rw_days'         => 60,
		'rw_earn_min'     => 0,
		'enable_cod_fee'  => 1,
		'cod_margin'      => 12,
		'cod_vat'         => 20,
	);
	$saved = get_option( 'reyon_modern', array() );
	$opts  = wp_parse_args( is_array( $saved ) ? $saved : array(), $defaults );
	$opts  = apply_filters( 'reyon_modern_options', $opts );
	if ( null === $key ) {
		return $opts;
	}
	return isset( $opts[ $key ] ) ? $opts[ $key ] : null;
}

/**
 * Two-letter language of the current request (Polylang aware).
 */
function reyon_modern_lang() {
	static $lang = null;
	if ( null !== $lang ) {
		return $lang;
	}
	$known = array( 'tr', 'en', 'de', 'ru', 'kk', 'ar' );
	if ( function_exists( 'pll_current_language' ) ) {
		$cur = (string) pll_current_language( 'slug' );
		if ( '' === $cur ) {
			// Polylang has not chosen the language yet (early hooks): answer, but do not remember.
			if ( wp_doing_ajax() && isset( $_COOKIE['pll_language'] ) ) { // phpcs:ignore
				$c = sanitize_key( wp_unslash( $_COOKIE['pll_language'] ) ); // phpcs:ignore
				return in_array( $c, $known, true ) ? $c : 'tr';
			}
			return 'tr';
		}
		$lang = in_array( $cur, $known, true ) ? $cur : 'tr';
		return $lang;
	}
	$lang = substr( determine_locale(), 0, 2 );
	if ( ! in_array( $lang, $known, true ) ) {
		$lang = 'tr';
	}
	return $lang;
}

function reyon_modern_is_tr() {
	return 'tr' === reyon_modern_lang();
}

/**
 * True on the staging copy (host starts with "staging.").
 */
function reyon_modern_is_staging() {
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	return is_string( $host ) && 0 === strpos( $host, 'staging.' );
}

require_once REYON_MODERN_DIR . 'includes/staging.php';
require_once REYON_MODERN_DIR . 'includes/helpers.php';
require_once REYON_MODERN_DIR . 'includes/strings.php';
require_once REYON_MODERN_DIR . 'includes/i18n.php';
require_once REYON_MODERN_DIR . 'includes/catalog.php';
require_once REYON_MODERN_DIR . 'includes/card.php';
require_once REYON_MODERN_DIR . 'includes/header.php';
require_once REYON_MODERN_DIR . 'includes/home.php';
require_once REYON_MODERN_DIR . 'includes/product.php';
require_once REYON_MODERN_DIR . 'includes/cart.php';
require_once REYON_MODERN_DIR . 'includes/coupons.php';
require_once REYON_MODERN_DIR . 'includes/cartview.php';
require_once REYON_MODERN_DIR . 'includes/cod.php';
require_once REYON_MODERN_DIR . 'includes/tools.php';
require_once REYON_MODERN_DIR . 'includes/account.php';
require_once REYON_MODERN_DIR . 'includes/seo.php';
require_once REYON_MODERN_DIR . 'includes/noepi.php';
require_once REYON_MODERN_DIR . 'includes/integrations.php';
require_once REYON_MODERN_DIR . 'includes/marketing.php';
require_once REYON_MODERN_DIR . 'includes/warm.php';
require_once REYON_MODERN_DIR . 'includes/multilang.php';
register_deactivation_hook( __FILE__, function () {
	wp_clear_scheduled_hook( 'reyon_modern_midnight' );
} );
if ( is_admin() ) {
	require_once REYON_MODERN_DIR . 'includes/seo-content.php';
}
require_once REYON_MODERN_DIR . 'includes/seo-blog.php'; // also on the front end: live prices in posts
require_once REYON_MODERN_DIR . 'includes/seo-blog-more.php';
require_once REYON_MODERN_DIR . 'includes/checkout.php';
require_once REYON_MODERN_DIR . 'includes/ajax.php';
require_once REYON_MODERN_DIR . 'includes/currency.php';
require_once REYON_MODERN_DIR . 'includes/admin.php';

add_action( 'wp_enqueue_scripts', 'reyon_modern_assets', 120 );
function reyon_modern_assets() {
	if ( ! reyon_modern_opt( 'enable_design' ) || ! function_exists( 'WC' ) ) {
		return;
	}
	$css = REYON_MODERN_DIR . 'assets/css/reyon.css';
	$js  = REYON_MODERN_DIR . 'assets/js/reyon.js';
	// Poppins has no Cyrillic or Arabic glyphs: load Noto only where it is needed.
	$lang = reyon_modern_lang();
	if ( 'ar' === $lang ) {
		wp_enqueue_style( 'reyon-fonts-i18n', 'https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@400;600;700&display=swap', array(), null );
	} elseif ( in_array( $lang, array( 'ru', 'kk' ), true ) ) {
		wp_enqueue_style( 'reyon-fonts-i18n', 'https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;600;700&display=swap', array(), null );
	}
	wp_enqueue_style( 'reyon-modern', REYON_MODERN_URL . 'assets/css/reyon.css', array(), REYON_MODERN_VERSION . '.' . filemtime( $css ) );
	wp_enqueue_script( 'reyon-modern', REYON_MODERN_URL . 'assets/js/reyon.js', array( 'jquery' ), REYON_MODERN_VERSION . '.' . filemtime( $js ), true );
	wp_localize_script( 'reyon-modern', 'ReyonModern', reyon_modern_js_config() );
}

function reyon_modern_js_config() {
	$lang = reyon_modern_lang();
	return array(
		'ajax'      => function_exists( 'pll_current_language' ) && pll_current_language() ? add_query_arg( 'lang', pll_current_language(), admin_url( 'admin-ajax.php' ) ) : admin_url( 'admin-ajax.php' ),
		'nonce'     => wp_create_nonce( 'reyon_modern' ),
		'lang'      => $lang,
		'dir'       => 'ar' === $lang ? 'rtl' : 'ltr',
		'store'     => esc_url_raw( rest_url( 'wc/store/v1/products' ) ),
		'cartUrl'   => wc_get_cart_url(),
		'checkout'  => wc_get_checkout_url(),
		'isCart'    => is_cart(),
		'isCheckout'=> is_checkout(),
		'free'      => reyon_modern_free_shipping_min(),
		'fx'        => reyon_modern_opt( 'enable_currency' ) ? reyon_modern_fx_payload() : null,
		'i18n'      => reyon_modern_js_strings(),
	);
}

add_filter( 'body_class', 'reyon_modern_body_class' );
function reyon_modern_body_class( $classes ) {
	if ( reyon_modern_opt( 'enable_design' ) ) {
		$classes[] = 'reyon-modern';
		$classes[] = 'sm-lang-' . reyon_modern_lang();
	}
	return $classes;
}
