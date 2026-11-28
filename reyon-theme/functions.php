<?php
/**
 * Bitkisel Reyonum theme: skeleton, WooCommerce templates and base styles only.
 * Storefront features come from the Reyon Modern plugin.
 */
defined( 'ABSPATH' ) || exit;

define( 'REYON_THEME_VERSION', '1.0.0' );

add_action( 'after_setup_theme', 'reyon_theme_setup' );
function reyon_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'woocommerce', array( 'thumbnail_image_width' => 420, 'single_image_width' => 700 ) );
	add_theme_support( 'wc-product-gallery-slider' ); // swipe between photos; no zoom/lightbox scripts
	register_nav_menus( array( 'footer' => 'Footer' ) );
}

add_action( 'wp_enqueue_scripts', 'reyon_theme_assets', 5 );
function reyon_theme_assets() {
	wp_enqueue_style( 'reyon-fonts', 'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Manrope:wght@400;500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'reyon-theme', get_stylesheet_uri(), array(), REYON_THEME_VERSION . '.' . filemtime( get_stylesheet_directory() . '/style.css' ) );
}

/* Leaner front end: no emoji script, no block CSS outside posts, no WooCommerce default CSS. */
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );
add_action( 'init', 'reyon_theme_trim_head' );
function reyon_theme_trim_head() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
}
add_action( 'wp_enqueue_scripts', 'reyon_theme_dequeue', 100 );
function reyon_theme_dequeue() {
	if ( ! is_singular( 'post' ) ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	}
	wp_dequeue_style( 'wc-blocks-style' );
	wp_dequeue_style( 'wc-blocks-vendors-style' );
}

/* WooCommerce wrappers → our container. */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/* Product grids use the plugin's card in a CSS grid. */
add_filter( 'woocommerce_product_loop_start', function () { return '<div class="sd-grid-products products">'; } );
add_filter( 'woocommerce_product_loop_end', function () { return '</div>'; } );
add_filter( 'loop_shop_per_page', function () { return 20; } );
add_filter( 'woocommerce_output_related_products_args', function ( $args ) { $args['posts_per_page'] = 5; $args['columns'] = 5; return $args; } );

/* Archive: title + count + sort on one row, category chips under it. */
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
add_filter( 'woocommerce_show_page_title', '__return_false' );
add_action( 'woocommerce_before_shop_loop', 'reyon_theme_archive_head', 5 );
function reyon_theme_archive_head() {
	echo '<div class="sd-archive-head"><div><h1>' . esc_html( woocommerce_page_title( false ) ) . '</h1>';
	woocommerce_result_count();
	echo '</div>';
	woocommerce_catalog_ordering();
	echo '</div>';
	$cur   = is_product_category() ? get_queried_object_id() : 0;
	$terms = function_exists( 'reyon_modern_visible_cats' ) ? reyon_modern_visible_cats() : get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true ) );
	if ( is_wp_error( $terms ) || count( $terms ) < 2 ) {
		return;
	}
	$label = function_exists( 'sm_t' ) ? sm_t( 'c_all' ) : 'Tümü';
	echo '<nav class="sd-chips" aria-label="Kategoriler"><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '"' . ( is_shop() ? ' class="is-on"' : '' ) . '>' . esc_html( $label ) . '</a>';
	foreach ( $terms as $t ) {
		if ( in_array( $t->slug, array( 'uncategorized', 'ana-kategori', 'cesitli-urunler' ), true ) ) {
			continue;
		}
		echo '<a href="' . esc_url( get_term_link( $t ) ) . '"' . ( $cur === $t->term_id ? ' class="is-on"' : '' ) . '>' . esc_html( $t->name ) . '</a>';
	}
	echo '</nav>';
}

/* Single product: no meta block (SKU/categories), the plugin adds packs and extras. */
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );

require get_template_directory() . '/inc/flatsome-compat.php';

/* Fonts: connect early to Google Fonts. */
add_filter( 'wp_resource_hints', function ( $urls, $type ) {
	if ( 'preconnect' === $type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

/**
 * Footer columns: the "Footer" menu if one is assigned, otherwise the store's
 * existing pages found by slug (in the current language when Polylang is on).
 */
function reyon_theme_footer_columns() {
	$t     = function ( $k, $fallback ) { return function_exists( 'sm_t' ) ? sm_t( $k ) : $fallback; };
	$page  = function ( $slug ) {
		$p = get_page_by_path( $slug );
		if ( $p && function_exists( 'pll_get_post' ) ) {
			$tr = pll_get_post( $p->ID );
			$p  = $tr ? get_post( $tr ) : $p;
		}
		return $p && 'publish' === $p->post_status ? array( get_the_title( $p ), get_permalink( $p ) ) : null;
	};
	$cats = array();
	$terms = function_exists( 'reyon_modern_visible_cats' ) ? reyon_modern_visible_cats() : get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true ) );
	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			if ( ! in_array( $term->slug, array( 'uncategorized', 'ana-kategori', 'cesitli-urunler' ), true ) ) {
				$cats[] = array( $term->name, get_term_link( $term ) );
			}
		}
	}
	return array(
		$t( 'categories', 'Kategoriler' ) => $cats,
		$t( 'f_corp', 'Kurumsal' )        => array_values( array_filter( array( $page( 'hakkimizda' ), $page( 'vizyonumuz-misyonumuz' ), $page( 'iletisim' ) ) ) ),
		$t( 'f_info', 'Bilgilendirme' )   => array_values( array_filter( array( $page( 'mesafeli-satis-sozlesmesi' ), $page( 'iptal-iade-kosullari' ), $page( 'yasal-uyari-ve-kvkk' ), $page( 'gizlilik-ve-guvenlik-politikasi' ) ) ) ),
	);
}

/* Breadcrumb "Home" in the visitor's language. */
add_filter( 'woocommerce_breadcrumb_defaults', function ( $d ) {
	if ( function_exists( 'sm_t' ) ) {
		$d['home'] = sm_t( 'home' );
	}
	return $d;
} );
