<?php
/**
 * Staging guard: on staging.* hosts no e-mail leaves the server, so test
 * orders on the copy never reach real customers. Has no effect on the live site.
 */
defined( 'ABSPATH' ) || exit;

add_filter( 'pre_wp_mail', 'reyon_modern_block_staging_mail', 1, 2 );
function reyon_modern_block_staging_mail( $return, $atts ) {
	if ( ! reyon_modern_is_staging() ) {
		return $return;
	}
	if ( function_exists( 'wc_get_logger' ) ) {
		$to = isset( $atts['to'] ) ? ( is_array( $atts['to'] ) ? implode( ',', $atts['to'] ) : $atts['to'] ) : '';
		wc_get_logger()->info( 'Staging: e-posta engellendi → ' . $to . ' | ' . ( isset( $atts['subject'] ) ? $atts['subject'] : '' ), array( 'source' => 'sidra-staging' ) );
	}
	// Keep WordPress recovery-mode links (sent when a plugin crashes the site) so an admin can still get in.
	$msg = isset( $atts['message'] ) ? (string) $atts['message'] : '';
	if ( false !== strpos( $msg, 'rm_token' ) || false !== strpos( $msg, 'recovery_mode' ) ) {
		update_option( 'reyon_modern_recovery_mail', array( 'time' => time(), 'subject' => isset( $atts['subject'] ) ? $atts['subject'] : '', 'message' => $msg ), false );
		error_log( 'Sidra staging recovery mail: ' . $msg ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
	}
	return true; // pretend it was sent
}

add_action( 'admin_notices', 'reyon_modern_staging_notice' );
function reyon_modern_staging_notice() {
	if ( reyon_modern_is_staging() ) {
		echo '<div class="notice notice-warning"><p><strong>STAGING:</strong> Bu kopyada e-posta gönderimi Reyon Modern tarafından kapatıldı. Kayıtlar: WooCommerce → Durum → Günlükler (sidra-staging).</p></div>';
	}
}

/**
 * Staging-only diagnostics for admins: PHP/OPcache status and a CPU timing.
 * /wp-admin/admin-ajax.php?action=sm_diag
 */
add_action( 'wp_ajax_sm_diag', 'reyon_modern_diag' );
function reyon_modern_diag() {
	if ( ! reyon_modern_is_staging() || ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( 'forbidden', 403 );
	}
	$t = microtime( true );
	$x = 0;
	for ( $i = 0; $i < 2000000; $i++ ) {
		$x += $i % 7;
	}
	$cpu = round( ( microtime( true ) - $t ) * 1000 );
	// opcache_get_status() can be restricted on dedicated FPM pools; read the ini value instead.
	if ( isset( $_GET['cats'] ) ) { // phpcs:ignore
		$raw = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true, 'orderby' => 'menu_order', 'lang' => 'tr' ) );
		wp_send_json_success( array( 'map' => get_option( 'reyon_modern_cats' ), 'terms' => is_wp_error( $raw ) ? $raw->get_error_message() : array_map( function ( $t ) { return array( $t->term_id, $t->slug, $t->count, get_term_meta( $t->term_id, 'product_count_product_cat', true ) ); }, $raw ) ) );
	}
	if ( isset( $_GET['cache'] ) ) { // phpcs:ignore
		$ac = WP_CONTENT_DIR . '/advanced-cache.php';
		wp_send_json_success(
			array(
				'WP_CACHE'      => defined( 'WP_CACHE' ) ? WP_CACHE : 'undefined',
				'advanced'      => file_exists( $ac ) ? substr( (string) file_get_contents( $ac ), 0, 400 ) : 'none', // phpcs:ignore
				'ce_class'      => class_exists( 'Cache_Enabler_Engine' ),
				'ce_started'    => class_exists( 'Cache_Enabler_Engine' ) && ! empty( Cache_Enabler_Engine::$started ),
				'cache_dir'     => is_dir( WP_CONTENT_DIR . '/cache/cache-enabler' ) ? 'yes' : 'no',
				'cache_w'       => is_writable( WP_CONTENT_DIR . '/cache' ) ? 'writable' : 'not writable',
				'content_w'     => is_writable( WP_CONTENT_DIR ) ? 'writable' : 'not writable',
				'wpconfig_w'    => is_writable( ABSPATH . 'wp-config.php' ) ? 'writable' : 'not writable',
				'settings_file' => glob( WP_CONTENT_DIR . '/settings/cache-enabler/*' ),
			)
		);
	}
	wp_send_json_success(
		array(
			'php'              => PHP_VERSION,
			'sapi'             => PHP_SAPI,
			'opcache_loaded'   => extension_loaded( 'Zend OPcache' ),
			'opcache_enable'   => ini_get( 'opcache.enable' ),
			'opcache_memory'   => ini_get( 'opcache.memory_consumption' ),
			'opcache_files'    => ini_get( 'opcache.max_accelerated_files' ),
			'cpu_loop_2m_ms'   => $cpu,
			'wp_boot_ms'       => round( timer_stop( 0, 3 ) * 1000 ),
			'memory_peak_mb'   => round( memory_get_peak_usage() / 1048576 ),
			'object_cache'     => wp_using_ext_object_cache(),
			'active_plugins'   => count( (array) get_option( 'active_plugins' ) ),
			'autoload_kb'      => round( strlen( serialize( wp_load_alloptions() ) ) / 1024 ), // phpcs:ignore
		)
	);
}

/* Staging only: stand-in for the cargo plugin's card-at-door gateway (inactive here), to test order routing. */
add_filter( 'woocommerce_payment_gateways', 'reyon_modern_staging_card_gw' );
function reyon_modern_staging_card_gw( $gws ) {
	if ( reyon_modern_is_staging() && class_exists( 'WC_Gateway_COD' ) && ! class_exists( 'PK_COD_Card_Gateway' ) && ! class_exists( 'Sidra_Staging_Card_GW' ) ) {
		eval( 'class Sidra_Staging_Card_GW extends WC_Gateway_COD { public function __construct() { parent::__construct(); $this->id = "pk_cod_card"; $this->title = "Kapıda Kredi Kartı ile Ödeme"; $this->method_title = "Staging kart (test)"; $this->enabled = "yes"; } }' ); // phpcs:ignore
		$gws[] = 'Sidra_Staging_Card_GW';
	}
	return $gws;
}
