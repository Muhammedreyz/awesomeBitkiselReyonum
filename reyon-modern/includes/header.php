<?php
/**
 * Storefront header (promo strip, logo, search, language/currency, support,
 * cart, category rail) and the mobile tab bar. Flatsome's own header is hidden
 * by CSS while the design is on, so turning the plugin off restores it.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'wp_body_open', 'reyon_modern_header', 5 );
add_action( 'flatsome_after_body_open', 'reyon_modern_header', 5 );
function reyon_modern_header() {
	static $done = false;
	if ( $done || ! reyon_modern_opt( 'enable_design' ) || is_admin() ) {
		return;
	}
	$done  = true;
	$free  = reyon_modern_free_shipping_min();
	$logo  = reyon_modern_logo_url();
	$home  = function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
	$langs = function_exists( 'pll_the_languages' ) ? (array) pll_the_languages( array( 'raw' => 1, 'hide_if_empty' => 0, 'hide_if_no_translation' => 0 ) ) : array();
	?>
	<div class="sm-shell">
	<div class="sm-promo"><div class="sm-wrap sm-promo__in">
		<span><?php echo reyon_modern_icon( 'cash' ); // phpcs:ignore ?><?php sm_e( 'promo1' ); ?></span>
		<?php if ( $free > 0 ) : ?><span><?php echo reyon_modern_icon( 'truck' ); // phpcs:ignore ?><?php sm_e( 'promo2', array( 'free' => esc_html( reyon_modern_price_text( $free ) ) ) ); ?></span><?php endif; ?>
		<span class="sm-hide-s"><?php echo reyon_modern_icon( 'phone' ); // phpcs:ignore ?><?php sm_e( 'promo3' ); ?></span>
	</div></div>
	<header class="sm-top">
		<div class="sm-wrap sm-hdr">
			<a class="sm-logo" href="<?php echo esc_url( $home ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php if ( $logo ) : ?><img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="70" height="42"><?php else : ?><strong><?php bloginfo( 'name' ); ?></strong><?php endif; ?>
			</a>
			<form class="sm-search" role="search" method="get" action="<?php echo esc_url( $home ); ?>" autocomplete="off">
				<label class="screen-reader-text" for="sm-q"><?php echo esc_html( sm_t( 'search_ph' ) ); ?></label>
				<input id="sm-q" type="search" name="s" placeholder="<?php echo esc_attr( sm_t( 'search_ph' ) ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
				<input type="hidden" name="post_type" value="product">
				<button class="sm-search__go" type="submit" aria-label="<?php echo esc_attr( sm_t( 'search_ph' ) ); ?>"><?php echo reyon_modern_icon( 'search' ); // phpcs:ignore ?></button>
				<div class="sm-suggest" hidden></div>
			</form>
			<div class="sm-acts">
				<?php if ( count( $langs ) > 1 || reyon_modern_opt( 'enable_currency' ) ) : ?>
				<div class="sm-loc">
					<button type="button" class="sm-loc__btn" aria-label="Dil / Language" aria-haspopup="true" aria-expanded="false" aria-controls="sm-loc-pop"><?php echo reyon_modern_icon( 'globe' ); // phpcs:ignore ?><span class="sm-loc__lbl"><?php echo esc_html( strtoupper( reyon_modern_lang() ) ); ?></span></button>
					<div class="sm-loc__pop" id="sm-loc-pop" hidden>
						<?php if ( count( $langs ) > 1 ) : ?>
							<div><h3><?php echo esc_html( sm_t( 'lang_title' ) ); ?></h3><div class="sm-loc__opts">
								<?php foreach ( $langs as $l ) : ?>
									<a class="sm-loc__opt" lang="<?php echo esc_attr( $l['slug'] ); ?>" hreflang="<?php echo esc_attr( $l['slug'] ); ?>" href="<?php echo esc_url( $l['url'] ); ?>" aria-current="<?php echo ! empty( $l['current_lang'] ) ? 'true' : 'false'; ?>"><?php echo esc_html( $l['name'] ); ?></a>
								<?php endforeach; ?>
							</div></div>
						<?php endif; ?>
						<?php if ( reyon_modern_opt( 'enable_currency' ) ) : ?>
							<div><h3><?php echo esc_html( sm_t( 'cur_title' ) ); ?></h3><div class="sm-loc__opts sm-curs"></div></div>
							<p class="sm-fine"><?php echo esc_html( sm_t( 'cur_fine' ) ); ?></p>
						<?php endif; ?>
					</div>
				</div>
				<?php endif; ?>
				<a class="sm-act sm-act--support" href="<?php echo esc_attr( reyon_modern_tel_href( reyon_modern_opt( 'phone' ) ) ); ?>"><?php echo reyon_modern_icon( 'phone' ); // phpcs:ignore ?><span><small><?php echo esc_html( sm_t( 'support_small' ) ); ?></small><strong dir="ltr"><?php echo esc_html( reyon_modern_opt( 'phone_local' ) ); ?></strong></span></a>
				<?php echo apply_filters( 'reyon_modern_header_actions', '' ); // phpcs:ignore ?>
				<a class="sm-act sm-act--cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php echo esc_attr( sm_t( 'cart_small' ) ); ?>"><?php echo reyon_modern_icon( 'cart' ); // phpcs:ignore ?><?php echo reyon_modern_cart_badge(); // phpcs:ignore ?><span class="sm-act__lbl"><small><?php echo esc_html( sm_t( 'cart_small' ) ); ?></small><?php echo reyon_modern_cart_total(); // phpcs:ignore ?></span></a>
			</div>
		</div>
		<nav class="sm-cats" aria-label="<?php echo esc_attr( sm_t( 'categories' ) ); ?>"><div class="sm-wrap sm-cats__in"><?php echo reyon_modern_cat_links(); // phpcs:ignore ?></div></nav>
	</header>
	</div>
	<?php
}

function reyon_modern_logo_url() {
	$id = get_theme_mod( 'custom_logo' );
	if ( $id ) {
		$src = wp_get_attachment_image_url( $id, 'medium' );
		if ( $src ) {
			return $src;
		}
	}
	$flatsome = get_theme_mod( 'site_logo' ); // Flatsome stores a URL or attachment id
	if ( ! $flatsome ) {
		// Theme mods are per theme: after switching away from Flatsome, read its saved logo.
		foreach ( array( 'theme_mods_flatsome-child', 'theme_mods_flatsome' ) as $opt ) {
			$mods = get_option( $opt );
			if ( is_array( $mods ) && ! empty( $mods['site_logo'] ) ) {
				$flatsome = $mods['site_logo'];
				break;
			}
		}
	}
	if ( is_numeric( $flatsome ) ) {
		return (string) wp_get_attachment_image_url( (int) $flatsome, 'medium' );
	}
	return is_string( $flatsome ) ? $flatsome : '';
}

/** Top-level shop categories to show (only the four clear ones once they are set up). */
function reyon_modern_visible_cats() {
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true, 'orderby' => 'menu_order' ) );
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	$ours = get_option( 'reyon_modern_cats', array() );
	if ( $ours ) {
		$keep = array();
		foreach ( $ours as $by_lang ) {
			$keep = array_merge( $keep, array_map( 'intval', array_values( (array) $by_lang ) ) );
		}
		$terms = array_filter( $terms, function ( $t ) use ( $keep ) { return in_array( (int) $t->term_id, $keep, true ); } );
	}
	return array_values( array_filter( $terms, function ( $t ) { return ! in_array( $t->slug, array( 'uncategorized', 'ana-kategori', 'cesitli-urunler' ), true ) && 0 !== strpos( $t->slug, 'uncategorized' ); } ) );
}

function reyon_modern_cat_links() {
	$out  = '';
	$shop = wc_get_page_permalink( 'shop' );
	$cur  = is_product_category() ? get_queried_object_id() : 0;
	$out .= '<a href="' . esc_url( $shop ) . '"' . ( is_shop() ? ' class="is-on"' : '' ) . '>' . esc_html( sm_t( 'c_all' ) ) . '</a>';
	$terms = reyon_modern_visible_cats();
	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $t ) {
			if ( 'uncategorized' === $t->slug || in_array( $t->slug, array( 'ana-kategori', 'cesitli-urunler' ), true ) ) {
				continue;
			}
			$out .= '<a href="' . esc_url( get_term_link( $t ) ) . '"' . ( $cur === $t->term_id ? ' class="is-on"' : '' ) . '>' . esc_html( $t->name ) . '</a>';
		}
	}
	$blog = get_option( 'page_for_posts' );
	if ( $blog ) {
		$out .= '<a href="' . esc_url( get_permalink( $blog ) ) . '">Blog</a>';
	}
	return $out;
}

function reyon_modern_cart_badge() {
	$n = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	return '<span class="sm-badge" data-n="' . esc_attr( $n ) . '">' . esc_html( $n ) . '</span>';
}
function reyon_modern_cart_total() {
	$t = WC()->cart ? WC()->cart->get_cart_contents_total() + WC()->cart->get_cart_contents_tax() : 0;
	return '<strong class="sm-carttotal">' . wp_kses_post( wc_price( $t ) ) . '</strong>';
}
/** Cart map {product_id: qty} so cached pages can show steppers. */
function reyon_modern_cart_json() {
	$map = array();
	if ( WC()->cart ) {
		foreach ( WC()->cart->get_cart() as $item ) {
			$pid         = (int) $item['product_id'];
			$map[ $pid ] = ( isset( $map[ $pid ] ) ? $map[ $pid ] : 0 ) + (int) $item['quantity'];
		}
	}
	$sub = WC()->cart ? (float) WC()->cart->get_subtotal() + (float) WC()->cart->get_subtotal_tax() : 0;
	return '<script type="application/json" id="sm-cart-data">' . wp_json_encode( array( 'items' => (object) $map, 'subtotal' => $sub ) ) . '</script>';
}

add_filter( 'woocommerce_add_to_cart_fragments', 'reyon_modern_fragments' );
function reyon_modern_fragments( $fragments ) {
	$fragments['span.sm-badge']       = reyon_modern_cart_badge();
	$fragments['strong.sm-carttotal'] = reyon_modern_cart_total();
	$fragments['#sm-cart-data']       = reyon_modern_cart_json();
	return $fragments;
}

add_action( 'wp_footer', 'reyon_modern_footer_bits', 5 );
function reyon_modern_footer_bits() {
	if ( ! reyon_modern_opt( 'enable_design' ) ) {
		return;
	}
	$home = function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
	echo reyon_modern_cart_json(); // phpcs:ignore
	?>
	<nav class="sm-tabbar" aria-label="Menu">
		<a href="<?php echo esc_url( $home ); ?>"<?php echo is_front_page() ? ' class="is-on"' : ''; ?>><?php echo reyon_modern_icon( 'home' ); // phpcs:ignore ?><span><?php echo esc_html( sm_t( 'home' ) ); ?></span></a>
		<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"<?php echo ( is_shop() || is_product_taxonomy() || is_product() ) ? ' class="is-on"' : ''; ?>><?php echo reyon_modern_icon( 'grid' ); // phpcs:ignore ?><span><?php echo esc_html( sm_t( 'categories' ) ); ?></span></a>
		<a class="sm-tab-cart<?php echo ( is_cart() || is_checkout() ) ? ' is-on' : ''; ?>" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php echo reyon_modern_icon( 'cart' ); // phpcs:ignore ?><?php echo reyon_modern_cart_badge(); // phpcs:ignore ?><span><?php echo esc_html( sm_t( 'cart_small' ) ); ?></span></a>
		<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"<?php echo is_account_page() ? ' class="is-on"' : ''; ?>><?php echo reyon_modern_icon( 'user' ); // phpcs:ignore ?><span><?php echo esc_html( sm_t( 'acc_t' ) ); ?></span></a>
		<a href="<?php echo esc_attr( reyon_modern_tel_href( reyon_modern_opt( 'phone' ) ) ); ?>"><?php echo reyon_modern_icon( 'phone' ); // phpcs:ignore ?><span><?php echo esc_html( sm_t( 'support' ) ); ?></span></a>
	</nav>
	<div class="sm-sheet" role="status" aria-live="polite"></div>
	<?php
	$wa = reyon_modern_whatsapp_href( reyon_modern_opt( 'whatsapp' ) );
	if ( $wa && ! is_checkout() ) {
		echo '<a class="sm-wa" href="' . esc_url( $wa ) . '" target="_blank" rel="noopener" aria-label="WhatsApp">WhatsApp</a>';
	}
}
