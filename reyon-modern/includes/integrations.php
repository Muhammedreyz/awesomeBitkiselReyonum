<?php
/**
 * Third-party snippets that lived in the old theme's (Flatsome) custom-code
 * boxes and would be lost with the theme switch.
 */
defined( 'ABSPATH' ) || exit;

/* Search Console verification tag from the settings (Site Kit / Rank Math may add their own). */
add_action( 'wp_head', 'reyon_modern_verification_tags', 2 );
function reyon_modern_verification_tags() {
	if ( is_front_page() ) {
		$g = trim( (string) reyon_modern_opt( 'gsc_verify' ) );
		if ( preg_match( '/content=["\']([^"\']+)/', $g, $m ) ) {
			$g = $m[1];
		}
		if ( $g && preg_match( '/^[A-Za-z0-9_\-]{20,80}$/', $g ) ) {
			echo '<meta name="google-site-verification" content="' . esc_attr( $g ) . '" />' . "\n";
		}
	}
}

/*
 * Tawk.to live chat. Loaded after the first interaction (or 6 s) so it does not
 * slow the first paint, and lifted above the mobile tab bar and buy bar.
 */
add_action( 'wp_footer', 'reyon_modern_tawk', 99 );
function reyon_modern_tawk() {
	$id = trim( (string) reyon_modern_opt( 'tawk' ) );
	if ( '' === $id || ! preg_match( '#^[a-z0-9]+/[a-z0-9]+$#i', $id ) || is_checkout() ) {
		return;
	}
	?>
<script>
(function(){var done=false;function go(){if(done)return;done=true;
window.Tawk_API=window.Tawk_API||{};window.Tawk_LoadStart=new Date();
var m=window.matchMedia('(max-width: 849px)').matches;
Tawk_API.customStyle={visibility:{desktop:{position:'br',xOffset:18,yOffset:18},mobile:{position:'br',xOffset:10,yOffset:m?(document.body.classList.contains('single-product')?96:84):18}}};
var s=document.createElement('script');s.async=true;s.src='https://embed.tawk.to/<?php echo esc_js( $id ); ?>';s.charset='UTF-8';s.setAttribute('crossorigin','*');document.body.appendChild(s);}
['scroll','pointerdown','keydown','touchstart'].forEach(function(e){window.addEventListener(e,go,{once:true,passive:true});});setTimeout(go,6000);})();
</script>
	<?php
}

/*
 * Polylang's browser-language redirect marks the home page DONOTCACHEPAGE, so the
 * most visited page could never be served from the page cache. Visitors pick a
 * language from the globe menu instead; the URL decides the language.
 */
add_filter( 'option_polylang', 'reyon_modern_pll_no_browser_detect' );
function reyon_modern_pll_no_browser_detect( $o ) {
	if ( is_array( $o ) && ! is_admin() ) {
		$o['browser'] = 0;
	}
	return $o;
}

/* Page cache (Cache Enabler): day-based coupons and banners must not outlive their day. */
function reyon_modern_clear_page_cache() {
	if ( class_exists( 'Cache_Enabler' ) && method_exists( 'Cache_Enabler', 'clear_complete_cache' ) ) {
		Cache_Enabler::clear_complete_cache();
	} elseif ( has_action( 'cache_enabler_clear_site_cache' ) ) {
		do_action( 'cache_enabler_clear_site_cache' );
	}
}
/* A plugin or theme update (e.g. a new Reyon Modern zip) clears the page cache right away. */
add_action( 'upgrader_process_complete', 'reyon_modern_clear_page_cache' );
add_action( 'update_option_reyon_modern', 'reyon_modern_clear_page_cache' );
add_action( 'reyon_modern_midnight', 'reyon_modern_clear_page_cache' );
add_action( 'init', 'reyon_modern_schedule_midnight' );
function reyon_modern_schedule_midnight() {
	if ( ! wp_next_scheduled( 'reyon_modern_midnight' ) ) {
		$next = new DateTime( 'tomorrow 00:05', new DateTimeZone( 'Europe/Istanbul' ) );
		wp_schedule_event( $next->getTimestamp(), 'daily', 'reyon_modern_midnight' );
	}
}

/*
 * On the live site another plugin strips the endpoint from WooCommerce
 * account and checkout URLs (orders, view-order, order-received, ...), so
 * every account link pointed back to /hesabim/ and the thank-you page could
 * not be reached. When the endpoint is missing, build the URL again.
 */
add_filter( 'woocommerce_get_endpoint_url', 'reyon_modern_fix_endpoint_url', PHP_INT_MAX, 4 );
function reyon_modern_fix_endpoint_url( $url, $endpoint, $value, $permalink ) {
	if ( ! function_exists( 'WC' ) || ! WC()->query ) {
		return $url;
	}
	$vars = WC()->query->get_query_vars();
	$slug = ! empty( $vars[ $endpoint ] ) ? $vars[ $endpoint ] : $endpoint;
	if ( 'dashboard' === $endpoint || '' === (string) $slug ) {
		return $url;
	}
	$path = (string) wp_parse_url( $url, PHP_URL_PATH );
	if ( preg_match( '#/' . preg_quote( $slug, '#' ) . '(/|$)#', $path ) ) {
		return $url;
	}
	if ( ! $permalink ) {
		$permalink = get_permalink();
	}
	$query = (string) wp_parse_url( $permalink, PHP_URL_QUERY );
	$base  = $query ? strtok( $permalink, '?' ) : $permalink;
	if ( get_option( 'permalink_structure' ) ) {
		$fixed = trailingslashit( $base ) . user_trailingslashit( $slug . ( '' !== (string) $value ? '/' . $value : '' ) );
		if ( $query ) {
			$fixed .= '?' . $query;
		}
	} else {
		$fixed = add_query_arg( $slug, $value, $permalink );
	}
	return $fixed;
}

/*
 * Read-only diagnostics for administrators: how WooCommerce endpoint URLs
 * are built on this site and which callbacks touch them.
 * /wp-admin/admin-ajax.php?action=sm_urldiag
 */
add_action( 'wp_ajax_sm_urldiag', 'reyon_modern_urldiag' );
function reyon_modern_urldiag() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( 'forbidden', 403 );
	}
	$hooks = array();
	foreach ( array( 'woocommerce_get_endpoint_url', 'user_trailingslashit', 'clean_url', 'page_link', 'woocommerce_get_myaccount_page_permalink', 'woocommerce_account_menu_item_url', 'woocommerce_get_query_vars', 'option_permalink_structure', 'pre_option_permalink_structure', 'home_url', 'woocommerce_get_view_order_url', 'woocommerce_get_endpoint_url', 'option_woocommerce_myaccount_orders_endpoint', 'wp_redirect', 'the_content' ) as $h ) {
		global $wp_filter;
		if ( empty( $wp_filter[ $h ] ) ) {
			continue;
		}
		foreach ( $wp_filter[ $h ]->callbacks as $prio => $cbs ) {
			foreach ( $cbs as $cb ) {
				$f = $cb['function'];
				if ( is_array( $f ) ) {
					$name = ( is_object( $f[0] ) ? get_class( $f[0] ) : $f[0] ) . '::' . $f[1];
				} elseif ( $f instanceof Closure ) {
					$r    = new ReflectionFunction( $f );
					$name = 'closure ' . str_replace( WP_CONTENT_DIR, '', $r->getFileName() ) . ':' . $r->getStartLine();
				} else {
					$name = (string) $f;
				}
				$hooks[ $h ][] = $prio . ' ' . $name;
			}
		}
	}
	$my = wc_get_page_permalink( 'myaccount' );
	wp_send_json_success(
		array(
			'permalink_structure' => get_option( 'permalink_structure' ),
			'myaccount'           => $my,
			'orders'              => wc_get_endpoint_url( 'orders', '', $my ),
			'view'                => wc_get_endpoint_url( 'view-order', 123, $my ),
			'uts'                 => user_trailingslashit( 'orders' ),
			'uts2'                => user_trailingslashit( 'view-order/123', 'single' ),
			'vars'                => WC()->query ? WC()->query->get_query_vars() : null,
			'hooks'               => $hooks,
			'ob'                  => array_map( function ( $o ) { return $o['name']; }, ob_get_status( true ) ),
			'logout'              => wc_logout_url(),
			'view_real'           => ( $o = wc_get_orders( array( 'limit' => 1 ) ) ) ? $o[0]->get_view_order_url() : '',
		)
	);
}

/*
 * PolyTranslate AI rewrites every link inside page content to "the current
 * language" version of the page. On the account, cart and checkout pages
 * that turned /hesabim/orders/, /hesabim/view-order/123/ and the order
 * links into plain /hesabim/, so no account link worked. Those pages are
 * already in the right language, so the rewrite is switched off there.
 */
add_action( 'wp', 'reyon_modern_keep_wc_links', 1 );
function reyon_modern_keep_wc_links() {
	if ( ! function_exists( 'is_account_page' ) || ! function_exists( 'ptai_rewrite_links_to_current_language' ) ) {
		return;
	}
	if ( is_account_page() || is_checkout() || is_cart() ) {
		$prio = has_filter( 'the_content', 'ptai_rewrite_links_to_current_language' );
		if ( false !== $prio ) {
			remove_filter( 'the_content', 'ptai_rewrite_links_to_current_language', $prio );
		}
	}
}

/*
 * Google Analytics 4. The tag lived in the old theme's settings and went
 * away with it. The order-received page also sends a "purchase" event once
 * per order (purchase is the property's key event).
 */
add_action( 'wp_head', 'reyon_modern_ga4', 2 );
function reyon_modern_ga4() {
	$id = trim( (string) reyon_modern_opt( 'ga4' ) );
	if ( ! preg_match( '/^G-[A-Z0-9]{4,}$/', $id ) || is_admin() || reyon_modern_is_staging() ) {
		return;
	}
	?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $id ); ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config',<?php echo wp_json_encode( $id ); ?>);</script>
	<?php
}

add_action( 'woocommerce_thankyou', 'reyon_modern_ga4_purchase', 20 );
function reyon_modern_ga4_purchase( $order_id ) {
	$order = wc_get_order( $order_id );
	$id    = trim( (string) reyon_modern_opt( 'ga4' ) );
	if ( ! $order || ! $id || reyon_modern_is_staging() || $order->get_meta( '_sm_ga4_sent' ) || in_array( $order->get_status(), array( 'failed', 'cancelled' ), true ) ) {
		return;
	}
	$items = array();
	foreach ( $order->get_items() as $item ) {
		$qty     = max( 1, (int) $item->get_quantity() );
		$items[] = array(
			'item_id'   => (string) ( $item->get_variation_id() ? $item->get_variation_id() : $item->get_product_id() ),
			'item_name' => $item->get_name(),
			'quantity'  => $qty,
			'price'     => round( ( (float) $item->get_total() + (float) $item->get_total_tax() ) / $qty, 2 ),
		);
	}
	$data = array(
		'transaction_id' => (string) $order->get_order_number(),
		'value'          => (float) $order->get_total(),
		'currency'       => $order->get_currency(),
		'shipping'       => (float) $order->get_shipping_total(),
		'tax'            => (float) $order->get_total_tax(),
		'coupon'         => implode( ',', $order->get_coupon_codes() ),
		'items'          => $items,
	);
	$order->update_meta_data( '_sm_ga4_sent', time() );
	$order->save();
	echo '<script>if(window.gtag){gtag("event","purchase",' . wp_json_encode( $data ) . ');}</script>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
