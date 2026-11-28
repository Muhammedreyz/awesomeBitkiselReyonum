<?php
/**
 * Languages with Polylang (free): Turkish (default, no prefix), English,
 * Russian and Arabic under /en/, /ru/, /ar/.
 *
 * - One-click setup (Ayarlar → Reyon Modern → "Dilleri kur"): adds the
 *   languages, marks existing content Turkish, creates translated products
 *   (name, short text and description from the claim-free template in
 *   noepi.php), the home page and the WooCommerce pages.
 * - WooCommerce pages (shop, cart, checkout, account, terms) follow the
 *   visitor's language, so /en/ shoppers get an English cart and checkout.
 * - Prices, photos and product lines stay in sync with the Turkish product.
 */
defined( 'ABSPATH' ) || exit;

/** Languages besides Turkish: slug => [name, locale, rtl, flag]. */
function reyon_modern_extra_langs() {
	return array(
		'en' => array( 'English', 'en_US', 0, 'us' ),
		'ru' => array( 'Русский', 'ru_RU', 0, 'ru' ),
		'ar' => array( 'العربية', 'ar', 1, 'arab' ),
	);
}

/* ---------- WooCommerce pages follow the current language ---------- */
foreach ( array( 'cart', 'checkout', 'myaccount', 'terms' ) as $reyon_pg ) {
	add_filter( 'woocommerce_get_' . $reyon_pg . '_page_id', 'reyon_modern_pll_page_id' );
}
function reyon_modern_pll_page_id( $id ) {
	if ( $id > 0 && function_exists( 'pll_get_post' ) && function_exists( 'pll_current_language' ) && ( ! is_admin() || wp_doing_ajax() ) ) {
		$lang = pll_current_language();
		if ( $lang ) {
			$tr = pll_get_post( $id, $lang );
			if ( $tr ) {
				return (int) $tr;
			}
		}
	}
	return $id;
}

/* The shop is the product archive: Polylang gives it /en/shop/, /ru/shop/... */
add_filter( 'woocommerce_get_shop_page_permalink', 'reyon_modern_pll_shop_link' );
function reyon_modern_pll_shop_link( $link ) {
	if ( function_exists( 'pll_current_language' ) && function_exists( 'pll_default_language' ) && pll_current_language() && pll_current_language() !== pll_default_language() ) {
		$archive = get_post_type_archive_link( 'product' );
		if ( $archive ) {
			return $archive;
		}
	}
	return $link;
}

/* Prices, stock, photos and the product line are copied to translations and kept in sync. */
add_filter( 'pll_copy_post_metas', 'reyon_modern_pll_sync_metas', 20, 3 );
function reyon_modern_pll_sync_metas( $metas, $sync = false, $from = 0 ) {
	if ( $from && 'product' !== get_post_type( $from ) ) {
		return $metas;
	}
	$keep = array( '_regular_price', '_sale_price', '_price', '_stock_status', '_stock', '_manage_stock', '_thumbnail_id', '_product_image_gallery', '_weight', '_sm_family', '_sm_pack', '_sm_addon_only', '_sku' );
	if ( $sync ) {
		return $keep; // on every save: only these, never SEO titles or descriptions
	}
	return array_values( array_unique( array_merge( (array) $metas, $keep ) ) );
}
add_filter( 'pll_copy_taxonomies', 'reyon_modern_pll_sync_tax', 20, 2 );
function reyon_modern_pll_sync_tax( $taxonomies, $sync = false ) {
	return array_values( array_unique( array_merge( (array) $taxonomies, array( 'product_type', 'product_visibility' ) ) ) );
}

/* ---------- Product names per language ---------- */
function reyon_modern_intl_names() {
	return array(
		'en' => array(
			'max' => 'Sidra Maximum Power Herbal Mixed Paste 240 g', 'plus' => 'Sidra Maximum Power Plus Herbal Mixed Paste 240 g',
			'mor' => 'Sidra Herbal Mixed Paste (Purple) 240 g', 'red' => 'Sidra Herbal Mixed Paste (Red) 240 g',
			'mysem' => 'Mysem Life Herbal Mixed Paste 240 g', 'mysemplus' => 'Mysem Life Plus+ Herbal Mixed Paste 240 g',
			'max43' => 'Sidra Maximum Power Herbal Mixed Paste 43 g', 'mor43' => 'Sidra Herbal Mixed Paste 43 g', 'mysem43' => 'Mysem Life Herbal Mixed Paste 43 g',
			'maxstick' => 'Sidra Maximum Power Paste Stick 12 g', 'plusstick' => 'Sidra Maximum Power Plus Paste Stick 12 g',
			'redstick' => 'Sidra Herbal Mixed Paste Stick (Red) 12 g', 'mysemplusstick' => 'Mysem Life Plus+ Paste Stick 12 g',
			'pack' => '%s – Pack of %d', 'box' => '%s × 10 (box)', 'one' => '%s (1 piece)',
		),
		'ru' => array(
			'max' => 'Sidra Maximum Power травяная паста 240 г', 'plus' => 'Sidra Maximum Power Plus травяная паста 240 г',
			'mor' => 'Sidra травяная паста (фиолетовая) 240 г', 'red' => 'Sidra травяная паста (красная) 240 г',
			'mysem' => 'Mysem Life травяная паста 240 г', 'mysemplus' => 'Mysem Life Plus+ травяная паста 240 г',
			'max43' => 'Sidra Maximum Power травяная паста 43 г', 'mor43' => 'Sidra травяная паста 43 г', 'mysem43' => 'Mysem Life травяная паста 43 г',
			'maxstick' => 'Sidra Maximum Power паста-стик 12 г', 'plusstick' => 'Sidra Maximum Power Plus паста-стик 12 г',
			'redstick' => 'Sidra паста-стик (красная) 12 г', 'mysemplusstick' => 'Mysem Life Plus+ паста-стик 12 г',
			'pack' => '%s — набор из %d', 'box' => '%s × 10 (коробка)', 'one' => '%s (1 шт.)',
		),
		'ar' => array(
			'max' => 'Sidra Maximum Power معجون عشبي 240 غ', 'plus' => 'Sidra Maximum Power Plus معجون عشبي 240 غ',
			'mor' => 'Sidra معجون عشبي (بنفسجي) 240 غ', 'red' => 'Sidra معجون عشبي (أحمر) 240 غ',
			'mysem' => 'Mysem Life معجون عشبي 240 غ', 'mysemplus' => 'Mysem Life Plus+ معجون عشبي 240 غ',
			'max43' => 'Sidra Maximum Power معجون عشبي 43 غ', 'mor43' => 'Sidra معجون عشبي 43 غ', 'mysem43' => 'Mysem Life معجون عشبي 43 غ',
			'maxstick' => 'Sidra Maximum Power عود معجون 12 غ', 'plusstick' => 'Sidra Maximum Power Plus عود معجون 12 غ',
			'redstick' => 'Sidra عود معجون (أحمر) 12 غ', 'mysemplusstick' => 'Mysem Life Plus+ عود معجون 12 غ',
			'pack' => '%s – عبوة من %d', 'box' => '%s × 10 (علبة)', 'one' => '%s (قطعة واحدة)',
		),
	);
}

function reyon_modern_intl_name( $lang, $fam, $pack ) {
	$n = reyon_modern_intl_names();
	if ( empty( $n[ $lang ][ $fam ] ) ) {
		return '';
	}
	$base = $n[ $lang ][ $fam ];
	if ( false !== strpos( $fam, 'stick' ) ) {
		return sprintf( $n[ $lang ][ $pack >= 10 ? 'box' : 'one' ], $base );
	}
	return $pack > 1 ? sprintf( $n[ $lang ]['pack'], $base, $pack ) : $base;
}

/* ---------- One-click setup ---------- */
function reyon_modern_setup_languages() {
	$log = array();
	if ( ! function_exists( 'PLL' ) || ! function_exists( 'pll_set_post_language' ) ) {
		return array( 'Polylang etkin değil: önce Polylang eklentisini kurup etkinleştirin.' );
	}
	$model = PLL()->model;
	$langs = isset( $model->languages ) && is_object( $model->languages ) ? $model->languages : null; // Polylang 3.7+
	$get   = function ( $slug ) use ( $model, $langs ) {
		return $langs ? $langs->get( $slug ) : $model->get_language( $slug );
	};

	// 1. Languages (Turkish first = default).
	$all = array_merge( array( 'tr' => array( 'Türkçe', 'tr_TR', 0, 'tr' ) ), reyon_modern_extra_langs() );
	$i   = 0;
	foreach ( $all as $slug => $d ) {
		$i++;
		if ( $get( $slug ) ) {
			continue;
		}
		$args = array( 'name' => $d[0], 'slug' => $slug, 'locale' => $d[1], 'rtl' => (bool) $d[2], 'term_group' => $i, 'flag' => $d[3] );
		$res  = $langs ? $langs->add( $args ) : ( method_exists( $model, 'add_language' ) ? $model->add_language( $args ) : new WP_Error( 'x', 'Polylang API bulunamadı' ) );
		$log[] = is_wp_error( $res ) ? 'HATA dil ' . $slug . ': ' . $res->get_error_message() : 'Dil eklendi: ' . $d[0];
		if ( ! is_wp_error( $res ) && 'tr' !== $slug ) {
			require_once ABSPATH . 'wp-admin/includes/translation-install.php';
			if ( function_exists( 'wp_download_language_pack' ) ) {
				wp_download_language_pack( $d[1] );
			}
		}
	}
	if ( $langs && method_exists( $langs, 'clean_cache' ) ) {
		$langs->clean_cache();
	} elseif ( method_exists( $model, 'clean_languages_cache' ) ) {
		$model->clean_languages_cache();
	}

	// 2. Settings: products and categories translatable, /en/ prefixes, Turkish without prefix.
	$opt  = PLL()->options;
	$cur  = function ( $k ) use ( $opt ) {
		return isset( $opt[ $k ] ) ? (array) $opt[ $k ] : array();
	};
	$sets = array(
		'hide_default'  => true,
		'force_lang'    => 1,
		'rewrite'       => true,
		'browser'       => false,
		'redirect_lang' => true, // front page URL is /en/, not /en/page-name/
		'media_support' => false,
		'post_types'    => array_values( array_unique( array_merge( $cur( 'post_types' ), array( 'product' ) ) ) ),
		'taxonomies'    => array_values( array_unique( array_merge( $cur( 'taxonomies' ), array( 'product_cat', 'product_tag' ) ) ) ),
		'sync'          => array_values( array_unique( array_merge( $cur( 'sync' ), array( 'taxonomies', 'post_meta', '_thumbnail_id', 'menu_order' ) ) ) ),
	);
	foreach ( $sets as $k => $v ) {
		if ( is_object( $opt ) && method_exists( $opt, 'set' ) ) {
			$opt->set( $k, $v );
		} else {
			$opt[ $k ] = $v;
		}
	}
	if ( is_object( $opt ) && method_exists( $opt, 'save' ) ) {
		$opt->save();
	} elseif ( is_array( $opt ) ) {
		update_option( 'polylang', $opt );
	}
	$log[] = 'Polylang ayarları: ürünler ve kategoriler çevrilebilir, Türkçe ön eksiz, diğer diller /en/ /ru/ /ar/.';

	// 3. Everything without a language becomes Turkish (the default).
	if ( method_exists( $model, 'set_language_in_mass' ) ) {
		$none = $model->get_objects_with_no_lang( 1000 );
		$model->set_language_in_mass();
		$log[] = sprintf( '%d içerik ve %d kategori Türkçe olarak işaretlendi.', empty( $none['posts'] ) ? 0 : count( $none['posts'] ), empty( $none['terms'] ) ? 0 : count( $none['terms'] ) );
	}
	// Products only become translatable after the option above; tag them too.
	$untagged = get_posts( array( 'post_type' => array( 'product', 'page' ), 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids', 'lang' => '' ) );
	foreach ( $untagged as $pid ) {
		if ( ! pll_get_post_language( $pid ) ) {
			pll_set_post_language( $pid, 'tr' );
		}
	}

	// 4. Pages: home + WooCommerce pages.
	$pages = array(
		'front'     => array( (int) get_option( 'page_on_front' ), '[reyon_home]', array( 'en' => 'Home', 'ru' => 'Главная', 'ar' => 'الرئيسية' ) ),
		'cart'      => array( wc_get_page_id( 'cart' ), '[woocommerce_cart]', array( 'en' => 'Cart', 'ru' => 'Корзина', 'ar' => 'السلة' ) ),
		'checkout'  => array( wc_get_page_id( 'checkout' ), '[woocommerce_checkout]', array( 'en' => 'Checkout', 'ru' => 'Оформление заказа', 'ar' => 'الدفع' ) ),
		'myaccount' => array( wc_get_page_id( 'myaccount' ), '[woocommerce_my_account]', array( 'en' => 'My account', 'ru' => 'Мой аккаунт', 'ar' => 'حسابي' ) ),
	);
	foreach ( $pages as $key => $pg ) {
		$src = $pg[0];
		if ( $src <= 0 || ! get_post( $src ) ) {
			continue;
		}
		if ( ! pll_get_post_language( $src ) ) {
			pll_set_post_language( $src, 'tr' );
		}
		$tr = pll_get_post_translations( $src );
		$tr['tr'] = $src;
		foreach ( reyon_modern_extra_langs() as $l => $d ) {
			if ( ! empty( $tr[ $l ] ) && get_post( $tr[ $l ] ) ) {
				continue;
			}
			$nid = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $pg[2][ $l ], 'post_name' => $key . '-' . $l, 'post_content' => $pg[1] ) );
			if ( $nid && ! is_wp_error( $nid ) ) {
				pll_set_post_language( $nid, $l );
				$tr[ $l ] = $nid;
				$log[]    = 'Sayfa: ' . $pg[2][ $l ] . ' (' . $l . ')';
			}
		}
		pll_save_post_translations( $tr );
	}

	// 5. Products.
	$log = array_merge( $log, reyon_modern_translate_products() );

	// 6. Categories per language (tools.php knows the names in every language).
	if ( function_exists( 'reyon_modern_run_categories' ) ) {
		$cats  = reyon_modern_run_categories();
		$log[] = 'Kategoriler dillere göre düzenlendi (' . count( $cats ) . ' işlem).';
	}

	if ( $langs && method_exists( $langs, 'clean_cache' ) ) {
		$langs->clean_cache(); // the languages' front pages are known only now
	}
	update_option( 'reyon_modern_flush_rules', 1 );
	return $log;
}

function reyon_modern_translate_products() {
	$log = array();
	foreach ( reyon_modern_seed_map() as $id => $fp ) {
		if ( 'tr' !== pll_get_post_language( $id ) ) {
			if ( pll_get_post_language( $id ) ) {
				continue; // already a translation
			}
			pll_set_post_language( $id, 'tr' );
		}
		$src = wc_get_product( $id );
		if ( ! $src || 'publish' !== $src->get_status() ) {
			continue;
		}
		$tr       = pll_get_post_translations( $id );
		$tr['tr'] = $id;
		foreach ( array_keys( reyon_modern_extra_langs() ) as $l ) {
			$name = reyon_modern_intl_name( $l, $fp[0], $fp[1] );
			if ( '' === $name ) {
				continue;
			}
			$p = ! empty( $tr[ $l ] ) ? wc_get_product( $tr[ $l ] ) : null;
			$new = ! $p;
			if ( $new ) {
				$p = new WC_Product_Simple();
			}
			// Slug follows the pack size (a 3-pack turned 4-pack gets the new address; WordPress redirects the old one).
			$want = sanitize_title( reyon_modern_intl_name( 'en', $fp[0], $fp[1] ) ) . ( 'en' === $l ? '' : '-' . $l );
			if ( $new || ( $p->get_slug() !== $want && 0 !== strpos( $p->get_slug(), $want . '-' ) ) ) {
				$p->set_slug( $want );
			}
			$p->set_name( $name );
			$p->set_status( 'publish' );
			$p->set_regular_price( $src->get_regular_price() );
			$p->set_sale_price( $src->get_sale_price() );
			$p->set_image_id( $src->get_image_id() );
			$p->set_gallery_image_ids( $src->get_gallery_image_ids() );
			$p->set_catalog_visibility( $src->get_catalog_visibility() );
			$p->set_stock_status( $src->get_stock_status() );
			$p->set_weight( $src->get_weight() );
			$p->set_short_description( reyon_modern_intl_copy( $l, 'short', $name, $id ) );
			$p->set_description( reyon_modern_intl_copy( $l, 'desc', $name, $id ) );
			foreach ( array( '_sm_family', '_sm_pack', '_sm_addon_only' ) as $k ) {
				$p->update_meta_data( $k, $src->get_meta( $k ) );
			}
			$nid = $p->save();
			if ( $new ) {
				pll_set_post_language( $nid, $l );
			}
			$tr[ $l ] = $nid;
			$log[]    = sprintf( '#%d → %s #%d %s', $id, $l, $nid, $name );
		}
		pll_save_post_translations( $tr );
	}
	return $log;
}

add_action( 'init', 'reyon_modern_maybe_flush', 99 );
function reyon_modern_maybe_flush() {
	if ( get_option( 'reyon_modern_flush_rules' ) ) {
		delete_option( 'reyon_modern_flush_rules' );
		flush_rewrite_rules( false );
	}
}

/* The single-stick "add-on only" products and every translation share one rule: a cart item counts by its line. */

/*
 * WooCommerce's own AJAX calls (/?wc-ajax=...) carry no language, so Polylang
 * would answer them in Turkish (cart fragments, checkout review, payment
 * methods). Prefix them with the language directory: /en/?wc-ajax=...
 */
add_filter( 'woocommerce_ajax_get_endpoint', 'reyon_modern_pll_wc_ajax', 10, 2 );
function reyon_modern_pll_wc_ajax( $url, $request ) {
	if ( ! function_exists( 'pll_current_language' ) || ! function_exists( 'pll_default_language' ) ) {
		return $url;
	}
	$lang = pll_current_language();
	if ( ! $lang || pll_default_language() === $lang || false !== strpos( $url, '/' . $lang . '/' ) ) {
		return $url;
	}
	return preg_replace( '#^(https?://[^/]+)?/\?#', '$1/' . $lang . '/?', $url, 1 );
}

/* Payment method names come from WooCommerce settings (Turkish); show them in the visitor's language. */
add_filter( 'woocommerce_gateway_title', 'reyon_modern_pll_gateway_title', 20, 2 );
function reyon_modern_pll_gateway_title( $title, $id = '' ) {
	$lang = function_exists( 'reyon_modern_lang' ) ? reyon_modern_lang() : 'tr';
	$map  = array(
		'cod'    => array( 'en' => 'Pay on delivery', 'ru' => 'Оплата при получении', 'ar' => 'الدفع عند الاستلام', 'de' => 'Zahlung bei Lieferung', 'kk' => 'Жеткізгенде төлеу' ),
		'weepay' => array( 'en' => 'Pay online by card', 'ru' => 'Онлайн-оплата картой', 'ar' => 'الدفع بالبطاقة عبر الإنترنت', 'de' => 'Online mit Karte zahlen', 'kk' => 'Картамен онлайн төлеу' ),
	);
	return 'tr' !== $lang && isset( $map[ $id ][ $lang ] ) ? $map[ $id ][ $lang ] : $title;
}

/* WooCommerce keeps cart fragments in the browser; keep one copy per language. */
add_filter( 'woocommerce_cart_fragment_name', 'reyon_modern_pll_fragment_key' );
add_filter( 'woocommerce_cart_hash_key', 'reyon_modern_pll_fragment_key' );
function reyon_modern_pll_fragment_key( $key ) {
	return function_exists( 'pll_current_language' ) && pll_current_language() ? $key . '_' . pll_current_language() : $key;
}
