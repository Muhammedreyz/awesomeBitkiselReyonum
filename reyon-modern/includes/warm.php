<?php
/**
 * Page cache warmer for Cache Enabler.
 *
 * Cache Enabler only stores a page after a visitor has waited for it to be
 * built (1-2 s on this server). The cache is emptied by its 6-hour expiry,
 * the midnight clear and content changes, so most visitors used to get the
 * slow version. This refills the home pages, categories, products and
 * pages in every language shortly after a clear and once an hour, skipping
 * pages that are already cached.
 */
defined( 'ABSPATH' ) || exit;

const REYON_MODERN_WARM_HOOK = 'reyon_modern_warm';
const REYON_MODERN_WARM_POS  = 'reyon_modern_warm_pos';

add_action( 'init', 'reyon_modern_warm_schedule' );
function reyon_modern_warm_schedule() {
	if ( reyon_modern_is_staging() || ! class_exists( 'Cache_Enabler' ) ) {
		return;
	}
	if ( ! wp_next_scheduled( REYON_MODERN_WARM_HOOK ) ) {
		wp_schedule_event( time() + 120, 'hourly', REYON_MODERN_WARM_HOOK );
	}
}

/* After any whole-site clear, start a fresh pass in two minutes. */
add_action( 'cache_enabler_complete_cache_cleared', 'reyon_modern_warm_soon' );
add_action( 'cache_enabler_site_cache_cleared', 'reyon_modern_warm_soon' );
function reyon_modern_warm_soon() {
	if ( reyon_modern_is_staging() ) {
		return;
	}
	update_option( REYON_MODERN_WARM_POS, 0, false );
	if ( ! wp_next_scheduled( 'reyon_modern_warm_more' ) ) {
		wp_schedule_single_event( time() + 120, 'reyon_modern_warm_more' );
	}
}

add_action( REYON_MODERN_WARM_HOOK, 'reyon_modern_warm_start' );
function reyon_modern_warm_start() {
	update_option( REYON_MODERN_WARM_POS, 0, false );
	reyon_modern_warm_run();
}
add_action( 'reyon_modern_warm_more', 'reyon_modern_warm_run' );

/**
 * Public URLs worth keeping in the cache, most visited first.
 *
 * @return string[]
 */
function reyon_modern_warm_urls() {
	$urls  = array();
	$langs = function_exists( 'pll_languages_list' ) ? (array) pll_languages_list() : array();
	if ( $langs ) {
		foreach ( $langs as $l ) {
			$urls[] = pll_home_url( $l );
		}
	} else {
		$urls[] = home_url( '/' );
	}
	$all = array( 'lang' => '' );

	$terms = get_terms( array_merge( $all, array( 'taxonomy' => 'product_cat', 'hide_empty' => true ) ) );
	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $t ) {
			$u = get_term_link( $t );
			if ( ! is_wp_error( $u ) ) {
				$urls[] = $u;
			}
		}
	}
	if ( function_exists( 'wc_get_page_id' ) ) {
		$shop = wc_get_page_id( 'shop' );
		if ( $shop > 0 ) {
			$ids = function_exists( 'pll_get_post_translations' ) ? pll_get_post_translations( $shop ) : array( $shop );
			foreach ( (array) $ids as $id ) {
				$urls[] = get_permalink( $id );
			}
		}
	}
	$posts = get_posts(
		array_merge(
			$all,
			array(
				'post_type'        => array( 'product', 'page' ),
				'post_status'      => 'publish',
				'numberposts'      => 400,
				'fields'           => 'ids',
				'orderby'          => array( 'type' => 'DESC', 'menu_order' => 'ASC', 'date' => 'DESC' ),
				'suppress_filters' => false,
			)
		)
	);
	foreach ( $posts as $id ) {
		$urls[] = get_permalink( $id );
	}
	$posts = get_posts( array_merge( $all, array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 30, 'fields' => 'ids', 'suppress_filters' => false ) ) );
	foreach ( $posts as $id ) {
		$urls[] = get_permalink( $id );
	}

	$home  = wp_parse_url( home_url(), PHP_URL_HOST );
	$skip  = '';
	$ce    = get_option( 'cache_enabler' );
	if ( is_array( $ce ) && ! empty( $ce['excluded_page_paths'] ) ) {
		$skip = $ce['excluded_page_paths'];
	}
	$out = array();
	foreach ( $urls as $u ) {
		if ( ! is_string( $u ) || '' === $u || false !== strpos( $u, '?' ) || wp_parse_url( $u, PHP_URL_HOST ) !== $home ) {
			continue;
		}
		$path = (string) wp_parse_url( $u, PHP_URL_PATH );
		if ( $skip && @preg_match( $skip, $path ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors
			continue;
		}
		$out[ $u ] = true;
	}
	return array_keys( $out );
}

/* True when Cache Enabler already holds a fresh copy of the URL. */
function reyon_modern_warm_cached( $url ) {
	$host = wp_parse_url( $url, PHP_URL_HOST );
	$path = rtrim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' );
	$dir  = WP_CONTENT_DIR . '/cache/cache-enabler/' . $host . $path;
	foreach ( array( '/https-index.html.gz', '/https-index.html' ) as $f ) {
		if ( file_exists( $dir . $f ) && filemtime( $dir . $f ) > time() - 5 * HOUR_IN_SECONDS ) {
			return true;
		}
	}
	return false;
}

/* Warm in slices of about 40 seconds; a long list continues in the next slice. */
function reyon_modern_warm_run() {
	if ( reyon_modern_is_staging() || ! class_exists( 'Cache_Enabler' ) ) {
		return;
	}
	$urls  = reyon_modern_warm_urls();
	$pos   = (int) get_option( REYON_MODERN_WARM_POS, 0 );
	$start = time();
	$n     = count( $urls );
	while ( $pos < $n && time() - $start < 40 ) {
		$u = $urls[ $pos++ ];
		if ( reyon_modern_warm_cached( $u ) ) {
			continue;
		}
		wp_remote_get(
			$u,
			array(
				'timeout'     => 20,
				'redirection' => 0,
				'user-agent'  => 'Mozilla/5.0 (compatible; SidraCacheWarm/1.0; +' . home_url( '/' ) . ')',
				'headers'     => array(
					'Accept'          => 'text/html,application/xhtml+xml',
					'Accept-Encoding' => 'gzip',
				),
				'decompress'  => false,
			)
		);
	}
	update_option( REYON_MODERN_WARM_POS, $pos, false );
	if ( $pos < $n && ! wp_next_scheduled( 'reyon_modern_warm_more' ) ) {
		wp_schedule_single_event( time() + 30, 'reyon_modern_warm_more' );
	}
}
