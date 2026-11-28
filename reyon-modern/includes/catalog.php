<?php
/**
 * Product lines ("families") and pack sizes.
 *
 * Every product carries _sm_family (e.g. "max") and _sm_pack (1, 3, 6, 10).
 * The pack picker, unit prices, upsell and downsell all read these two fields.
 * They are editable on the product screen and copied to Polylang translations.
 */
defined( 'ABSPATH' ) || exit;

/** Line → trial-size products (downsell), and line → matching stick (order bump). */
function reyon_modern_trial_families() {
	// Single sticks are add-on only, so trial sizes are the 43 g jars.
	return array( 'max' => array( 'max43' ), 'mor' => array( 'mor43' ), 'mysem' => array( 'mysem43' ), 'mysemplus' => array( 'mysem43' ) );
}
function reyon_modern_bump_family( $fam ) {
	$map = array( 'max' => 'maxstick', 'plus' => 'plusstick', 'plusstick' => 'plusstick', 'mysemplusstick' => 'mysemplusstick', 'maxstick' => 'maxstick', 'redstick' => 'redstick', 'max43' => 'maxstick', 'mor' => 'redstick', 'red' => 'redstick', 'mor43' => 'redstick', 'mysem' => 'mysem43', 'mysemplus' => 'mysem43', 'coco' => 'maxstick' );
	return isset( $map[ $fam ] ) ? $map[ $fam ] : 'maxstick';
}

function sm_family( $product ) {
	$product = wc_get_product( $product );
	return $product ? (string) $product->get_meta( '_sm_family' ) : '';
}
function sm_pack( $product ) {
	$product = wc_get_product( $product );
	$n       = $product ? (int) $product->get_meta( '_sm_pack' ) : 0;
	return $n > 0 ? $n : 1;
}
/** Add-on only: sold only together with another product (single sticks). */
function sm_is_addon_only( $product ) {
	$product = wc_get_product( $product );
	return $product && 'yes' === $product->get_meta( '_sm_addon_only' );
}
function sm_is_stick( $product ) {
	return false !== strpos( sm_family( $product ), 'stick' );
}

/**
 * Published products of a line in the current language, smallest pack first.
 *
 * @return WC_Product[]
 */
function sm_family_members( $fam ) {
	static $cache = array();
	if ( '' === $fam ) {
		return array();
	}
	if ( isset( $cache[ $fam ] ) ) {
		return $cache[ $fam ];
	}
	$ids = get_posts(
		array(
			'post_type'        => 'product',
			'post_status'      => 'publish',
			'posts_per_page'   => 12,
			'fields'           => 'ids',
			'meta_key'         => '_sm_family', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'       => $fam,        // phpcs:ignore WordPress.DB.SlowDBQuery
			'suppress_filters' => false,       // Polylang: current language only
		)
	);
	$list = array_filter( array_map( 'wc_get_product', $ids ) );
	$list = array_values(
		array_filter(
			$list,
			function ( $p ) {
				return $p->is_purchasable() && $p->is_in_stock() && ( 'hidden' !== $p->get_catalog_visibility() || sm_is_addon_only( $p ) );
			}
		)
	);
	usort(
		$list,
		function ( $a, $b ) {
			return sm_pack( $a ) - sm_pack( $b );
		}
	);
	$cache[ $fam ] = $list;
	return $list;
}

function sm_single_of( $product ) {
	foreach ( sm_family_members( sm_family( $product ) ) as $m ) {
		if ( 1 === sm_pack( $m ) ) {
			return $m;
		}
	}
	return null;
}
function sm_unit_price( $product ) {
	return (float) $product->get_price() / sm_pack( $product );
}
/** Money saved vs buying singles at today's price; 0 when the pack is not cheaper. */
function sm_pack_saving( $product ) {
	$n = sm_pack( $product );
	$s = sm_single_of( $product );
	if ( $n < 2 || ! $s ) {
		return 0.0;
	}
	$v = (float) $s->get_price() * $n - (float) $product->get_price();
	return $v > 0 ? $v : 0.0;
}
function sm_discount_pct( $product ) {
	$reg  = (float) $product->get_regular_price();
	$sale = (float) $product->get_price();
	return ( $product->is_on_sale() && $reg > 0 && $sale < $reg ) ? (int) round( ( 1 - $sale / $reg ) * 100 ) : 0;
}
/** "3'lü paket", "Pack of 3", "10'lu kutu", "1 adet"... */
function sm_pack_label( $product ) {
	$n = sm_pack( $product );
	if ( sm_is_stick( $product ) ) {
		return 1 === $n ? sm_t( 'one_piece' ) : sm_t( 'box10' );
	}
	if ( 1 === $n ) {
		return sm_t( 'single' );
	}
	return sm_t( 'pack_n', array( 'n' => $n, 'sfx' => sm_t( 'sfx' . $n ) ) );
}
/** Short form for sentences: "3'lü" (TR) / "Pack of 3". */
function sm_pack_word( $product ) {
	$n = sm_pack( $product );
	return 'tr' === reyon_modern_lang() ? $n . "'" . sm_t( 'sfx' . $n ) : sm_pack_label( $product );
}
/** Next bigger pack that is really cheaper per unit, for the upsell. */
function sm_upsell_pack( $product, $min_pack = 1 ) {
	if ( 1 !== sm_pack( $product ) ) {
		return null;
	}
	foreach ( sm_family_members( sm_family( $product ) ) as $m ) {
		if ( sm_pack( $m ) > max( 1, $min_pack ) && sm_pack_saving( $m ) > 0 ) {
			return $m;
		}
	}
	return null;
}
/** Next smaller pack, for the downsell when a pack is removed from the cart. */
function sm_downsell_pack( $product ) {
	$n    = sm_pack( $product );
	$best = null;
	foreach ( sm_family_members( sm_family( $product ) ) as $m ) {
		if ( sm_pack( $m ) < $n ) {
			$best = $m;
		}
	}
	return $n > 1 ? $best : null;
}
/** Trial-size products for a line (43 g jar, single stick). */
function sm_trial_products( $product ) {
	$map = reyon_modern_trial_families();
	$fam = sm_family( $product );
	$out = array();
	if ( isset( $map[ $fam ] ) ) {
		foreach ( $map[ $fam ] as $tf ) {
			foreach ( sm_family_members( $tf ) as $m ) {
				if ( ! sm_is_addon_only( $m ) ) {
					$out[] = $m; // smallest sellable pack of the trial line
					break;
				}
			}
		}
	}
	return $out;
}

/* ---------- Polylang: keep the two fields on translations ---------- */
add_filter( 'pll_copy_post_metas', 'reyon_modern_pll_copy_metas' );
function reyon_modern_pll_copy_metas( $metas ) {
	$metas[] = '_sm_family';
	$metas[] = '_sm_pack';
	$metas[] = '_sm_addon_only';
	return $metas;
}

/* ---------- Product edit screen fields ---------- */
add_action( 'woocommerce_product_options_general_product_data', 'reyon_modern_product_fields' );
function reyon_modern_product_fields() {
	echo '<div class="options_group">';
	woocommerce_wp_text_input( array( 'id' => '_sm_family', 'label' => 'Ürün serisi (Reyon Modern)', 'description' => 'Aynı ürünün tekli ve paketleri aynı seriyi taşır. Örn. max, plus, mor, red, mysem, maxstick.', 'desc_tip' => true ) );
	woocommerce_wp_checkbox( array( 'id' => '_sm_addon_only', 'label' => 'Sadece ek ürün', 'description' => 'Tek başına sipariş edilemez; sepette başka bir ürün varken eklenebilir (tek stick gibi).' ) );
	woocommerce_wp_text_input( array( 'id' => '_sm_pack', 'label' => 'Paketteki adet', 'type' => 'number', 'custom_attributes' => array( 'min' => 1, 'step' => 1 ), 'description' => 'Tekli için 1, 3\'lü için 3, 10\'lu kutu için 10.', 'desc_tip' => true ) );
	echo '</div>';
}
add_action( 'woocommerce_admin_process_product_object', 'reyon_modern_save_product_fields' );
function reyon_modern_save_product_fields( $product ) {
	if ( isset( $_POST['_sm_family'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- WooCommerce verifies the product form.
		$product->update_meta_data( '_sm_family', sanitize_key( wp_unslash( $_POST['_sm_family'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
	}
	if ( isset( $_POST['_sm_family'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- product form; checkbox absent means "no"
		$product->update_meta_data( '_sm_addon_only', isset( $_POST['_sm_addon_only'] ) ? 'yes' : 'no' ); // phpcs:ignore WordPress.Security.NonceVerification
	}
	if ( isset( $_POST['_sm_pack'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$product->update_meta_data( '_sm_pack', max( 1, absint( $_POST['_sm_pack'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
	}
}

/* ---------- Product lines on bitkiselreyonum.com ---------- */

/**
 * Product id → [family, pack] for every product that carries a line. The
 * catalogue sync (data/catalog.json) writes _sm_family/_sm_pack, so the map is
 * read from the database instead of being hard-coded.
 */
function reyon_modern_seed_map() {
	static $map = null;
	if ( null !== $map ) {
		return $map;
	}
	$map = array();
	$ids = get_posts( array( 'post_type' => 'product', 'post_status' => array( 'publish', 'private', 'draft' ), 'posts_per_page' => -1, 'fields' => 'ids', 'lang' => '', 'meta_key' => '_sm_family', 'meta_compare' => 'EXISTS' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	foreach ( $ids as $id ) {
		$fam = (string) get_post_meta( $id, '_sm_family', true );
		if ( '' !== $fam ) {
			$map[ (int) $id ] = array( $fam, max( 1, (int) get_post_meta( $id, '_sm_pack', true ) ) );
		}
	}
	return $map;
}

/** Id of the 10-stick box of a stick line (0 when there is none). */
function reyon_modern_stick_box_id( $fam ) {
	foreach ( reyon_modern_seed_map() as $id => $fp ) {
		if ( $fam === $fp[0] && 10 === $fp[1] ) {
			return $id;
		}
	}
	return 0;
}

/**
 * Applies the family map (to translations too) and creates the single-stick
 * products when they do not exist yet. Safe to run more than once.
 *
 * @return string[] log lines
 */
function reyon_modern_run_seed( $stick_prices = array() ) {
	$stick_prices = wp_parse_args( $stick_prices, array( 'maxstick' => 69, 'redstick' => 39, 'plusstick' => 99, 'mysemplusstick' => 99 ) );
	$names        = array( 'plusstick' => 'Sidra Maximum Power Plus Macun Stick', 'mysemplusstick' => 'Mysem Life Plus+ Macun Stick' );
	$log = array();
	foreach ( reyon_modern_seed_map() as $id => $fp ) {
		$ids = array( $id );
		if ( function_exists( 'pll_get_post_translations' ) ) {
			$ids = array_unique( array_merge( $ids, array_values( (array) pll_get_post_translations( $id ) ) ) );
		}
		foreach ( $ids as $pid ) {
			$p = wc_get_product( $pid );
			if ( ! $p ) {
				continue;
			}
			$p->update_meta_data( '_sm_family', $fp[0] );
			$p->update_meta_data( '_sm_pack', $fp[1] );
			$p->save();
			$log[] = sprintf( '#%d %s → %s × %d', $pid, $p->get_name(), $fp[0], $fp[1] );
		}
	}
	foreach ( array( 'maxstick', 'redstick', 'plusstick', 'mysemplusstick' ) as $fam ) {
		$box_id = reyon_modern_stick_box_id( $fam );
		$existing = get_posts( array( 'post_type' => 'product', 'post_status' => 'any', 'fields' => 'ids', 'posts_per_page' => 1, 'lang' => '', 'meta_query' => array( array( 'key' => '_sm_family', 'value' => $fam ), array( 'key' => '_sm_pack', 'value' => 1 ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( $existing ) {
			$ex = wc_get_product( $existing[0] );
			$ex->update_meta_data( '_sm_addon_only', 'yes' );
			$ex->set_catalog_visibility( 'hidden' );
			$ex->save();
			$log[] = sprintf( 'Tek stick zaten var: #%d (sadece ek ürün, katalogda gizli)', $existing[0] );
			continue;
		}
		$box = wc_get_product( $box_id );
		if ( ! $box ) {
			$log[] = 'Kutu ürünü bulunamadı: #' . $box_id;
			continue;
		}
		$single = new WC_Product_Simple();
		$name   = isset( $names[ $fam ] ) ? $names[ $fam ] : preg_replace( '/\s*12\s*g\s*x\s*10.*$/i', '', $box->get_name() );
		$single->set_name( trim( $name ) . ' 12 g (1 Adet)' );
		$single->set_status( 'publish' );
		$single->set_regular_price( (string) $stick_prices[ $fam ] );
		$single->set_category_ids( $box->get_category_ids() );
		$single->set_image_id( $box->get_image_id() );
		$single->set_short_description( 'Tek kullanımlık 12 g stick. 10\'lu kutu da mevcuttur.' );
		$single->set_description( $box->get_description() );
		if ( $box->get_weight() ) {
			$single->set_weight( (string) round( (float) $box->get_weight() / 10, 3 ) );
		}
		$single->set_stock_status( 'instock' );
		$single->update_meta_data( '_sm_family', $fam );
		$single->update_meta_data( '_sm_pack', 1 );
		$single->update_meta_data( '_sm_addon_only', 'yes' );
		$single->set_catalog_visibility( 'hidden' );
		$new_id = $single->save();
		if ( function_exists( 'pll_set_post_language' ) ) {
			pll_set_post_language( $new_id, 'tr' );
		}
		$log[] = sprintf( 'Tek stick oluşturuldu: #%d %s, %s TL', $new_id, $single->get_name(), $stick_prices[ $fam ] );
	}
	update_option( 'reyon_modern_seeded', time() );
	return $log;
}

/* ---------- Add-on only rule (enforced on the server) ---------- */

/** True when the cart holds at least one product that can be ordered on its own. */
function reyon_modern_cart_has_main( $ignore_key = '' ) {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return false;
	}
	foreach ( WC()->cart->get_cart() as $key => $item ) {
		if ( $key !== $ignore_key && ! sm_is_addon_only( $item['product_id'] ) ) {
			return true;
		}
	}
	return false;
}

add_filter( 'woocommerce_add_to_cart_validation', 'reyon_modern_addon_add_validation', 20, 2 );
function reyon_modern_addon_add_validation( $passed, $product_id ) {
	if ( $passed && sm_is_addon_only( $product_id ) && ! reyon_modern_cart_has_main() ) {
		wc_add_notice( sm_t( 'addon_err' ), 'error' );
		return false;
	}
	return $passed;
}

/* Cart and checkout: block when only add-on items are left (e.g. the main product was removed). */
add_action( 'woocommerce_check_cart_items', 'reyon_modern_addon_cart_check' );
function reyon_modern_addon_cart_check() {
	if ( WC()->cart && ! WC()->cart->is_empty() && ! reyon_modern_cart_has_main() ) {
		wc_add_notice( sm_t( 'addon_cart_err' ), 'error' );
	}
}

/* Product page of an add-on: say how it is sold. */
add_action( 'woocommerce_before_add_to_cart_form', 'reyon_modern_addon_note', 4 );
function reyon_modern_addon_note() {
	global $product;
	static $done = false;
	if ( ! $done && $product && is_product() && sm_is_addon_only( $product ) ) {
		$done = true;
		echo '<p class="sm-addon-note">' . esc_html( sm_t( 'addon_note' ) ) . '</p>';
	}
}
