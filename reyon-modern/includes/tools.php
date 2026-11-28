<?php
/**
 * One-click store tools (Ayarlar → Reyon Modern): clear categories in every
 * language, consistent pack prices, and retiring products the shop no longer sells.
 */
defined( 'ABSPATH' ) || exit;

/** Category keys → names per language (slug is derived from the key). */
function reyon_modern_category_defs() {
	return array(
		'macun'  => array( 'tr' => 'Macunlar (240 g)', 'en' => 'Herbal Pastes (240 g)', 'de' => 'Kräuterpasten (240 g)', 'ru' => 'Травяные пасты (240 г)', 'kk' => 'Шөп пасталары (240 г)', 'ar' => 'معاجين عشبية (240 غ)' ),
		'paket'  => array( 'tr' => 'Avantajlı Paketler', 'en' => 'Value Packs', 'de' => 'Sparpakete', 'ru' => 'Выгодные наборы', 'kk' => 'Тиімді жиынтықтар', 'ar' => 'عروض العبوات' ),
		'kucuk'  => array( 'tr' => 'Küçük Boy (43 g)', 'en' => 'Small Size (43 g)', 'de' => 'Kleine Größe (43 g)', 'ru' => 'Маленький размер (43 г)', 'kk' => 'Шағын өлшем (43 г)', 'ar' => 'حجم صغير (43 غ)' ),
		'stick'  => array( 'tr' => 'Tek Kullanımlık Stick', 'en' => 'Single-Use Sticks', 'de' => 'Einzelportion-Sticks', 'ru' => 'Одноразовые стики', 'kk' => 'Бір реттік стиктер', 'ar' => 'أعواد للاستخدام مرة واحدة' ),
	);
}

/** Which category a product belongs to, from its line and pack size. */
function reyon_modern_category_key( $product ) {
	$fam = sm_family( $product );
	if ( '' === $fam || 'coco' === $fam ) {
		return '';
	}
	if ( false !== strpos( $fam, 'stick' ) ) {
		return 'stick';
	}
	if ( '43' === substr( $fam, -2 ) ) {
		return 'kucuk';
	}
	return sm_pack( $product ) > 1 ? 'paket' : 'macun';
}

/** Link to one of our categories in the current language (shop page as fallback). */
function reyon_modern_cat_url( $key ) {
	$map  = get_option( 'reyon_modern_cats', array() );
	$lang = reyon_modern_lang();
	$id   = isset( $map[ $key ][ $lang ] ) ? $map[ $key ][ $lang ] : ( isset( $map[ $key ]['tr'] ) ? $map[ $key ]['tr'] : 0 );
	$link = $id ? get_term_link( (int) $id, 'product_cat' ) : '';
	return $link && ! is_wp_error( $link ) ? $link : wc_get_page_permalink( 'shop' );
}

function reyon_modern_run_categories() {
	$log   = array();
	$langs = function_exists( 'pll_languages_list' ) ? pll_languages_list() : array( 'tr' );
	$map   = array();
	$order = 0;
	foreach ( reyon_modern_category_defs() as $key => $names ) {
		$order++;
		$tr = array();
		foreach ( $langs as $lang ) {
			$name = isset( $names[ $lang ] ) ? $names[ $lang ] : $names['en'];
			$slug = 'tr' === $lang ? sanitize_title( $names['tr'] ) : sanitize_title( $names['tr'] ) . '-' . $lang;
			$found = get_terms( array( 'taxonomy' => 'product_cat', 'slug' => $slug, 'hide_empty' => false, 'lang' => '' ) ); // Polylang would filter get_term_by() by language
			$term  = ( ! is_wp_error( $found ) && $found ) ? $found[0] : null;
			// Remove copies an earlier run may have made ("slug-2", "slug-3").
			$dupes = get_terms( array( 'taxonomy' => 'product_cat', 'search' => '', 'hide_empty' => false, 'lang' => '', 'name' => $name ) );
			foreach ( is_wp_error( $dupes ) ? array() : $dupes as $d ) {
				if ( $term && (int) $d->term_id !== (int) $term->term_id && preg_match( '/^' . preg_quote( $slug, '/' ) . '-\\d+$/', $d->slug ) ) {
					wp_delete_term( $d->term_id, 'product_cat' );
					$log[] = 'Kopya kategori silindi: ' . $d->slug;
				}
			}
			if ( ! $term ) {
				$res = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) );
				if ( is_wp_error( $res ) ) {
					$log[] = 'HATA ' . $slug . ': ' . $res->get_error_message();
					continue;
				}
				$term_id = (int) $res['term_id'];
				$log[]   = 'Kategori oluşturuldu: ' . $name . ' (' . $lang . ')';
			} else {
				$term_id = (int) $term->term_id;
				wp_update_term( $term_id, 'product_cat', array( 'name' => $name, 'parent' => 0 ) );
			}
			update_term_meta( $term_id, 'order', $order );
			if ( function_exists( 'pll_set_term_language' ) ) {
				pll_set_term_language( $term_id, $lang );
			}
			$tr[ $lang ]           = $term_id;
			$map[ $key ][ $lang ] = $term_id;
		}
		if ( function_exists( 'pll_save_term_translations' ) && count( $tr ) > 1 ) {
			pll_save_term_translations( $tr );
		}
	}
	update_option( 'reyon_modern_cats', $map, false );

	$ids = get_posts( array( 'post_type' => 'product', 'post_status' => array( 'publish', 'private', 'draft' ), 'posts_per_page' => -1, 'fields' => 'ids', 'lang' => '' ) );
	foreach ( $ids as $pid ) {
		$key  = reyon_modern_category_key( $pid );
		$lang = function_exists( 'pll_get_post_language' ) ? (string) pll_get_post_language( $pid ) : 'tr';
		if ( ! $key || empty( $map[ $key ][ $lang ] ) ) {
			continue;
		}
		wp_set_object_terms( $pid, array( (int) $map[ $key ][ $lang ] ), 'product_cat', false );
		$log[] = sprintf( '#%d → %s (%s)', $pid, $key, $lang );
	}
	// Coconut oil is no longer sold: take it out of the shop in every language.
	foreach ( $ids as $pid ) {
		if ( 'coco' === sm_family( $pid ) && 'publish' === get_post_status( $pid ) ) {
			wp_update_post( array( 'ID' => $pid, 'post_status' => 'draft' ) );
			$log[] = sprintf( '#%d yağ ürünü taslağa alındı', $pid );
		}
	}
	// WooCommerce keeps its own per-category product counts (used to hide empty categories).
	if ( function_exists( '_wc_term_recount' ) ) {
		$all = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false, 'lang' => '' ) );
		if ( ! is_wp_error( $all ) ) {
			_wc_term_recount( $all, get_taxonomy( 'product_cat' ), true, false );
		}
	}
	delete_transient( 'wc_term_counts' );
	foreach ( $langs as $lang ) {
		delete_transient( 'reyon_modern_pool_' . $lang );
	}
	return $log;
}

/* Old categories left empty by the new structure send visitors to the shop (301). */
add_action( 'template_redirect', 'reyon_modern_empty_cat_redirect' );
function reyon_modern_empty_cat_redirect() {
	if ( is_product_category() ) {
		$term = get_queried_object();
		if ( $term && 0 === (int) $term->count && 0 === count( get_term_children( $term->term_id, 'product_cat' ) ) ) {
			wp_safe_redirect( wc_get_page_permalink( 'shop' ), 301 );
			exit;
		}
	}
}

/**
 * Pack prices from the single price of each line: a 3-pack and a 6-pack get a
 * fixed per-unit discount, rounded to a price ending in 49 or 99. The crossed-
 * out price is what the same number of singles costs, so the saving shown is real.
 *
 * @return array[] rows: id, name, old, new, regular, unit
 */
function reyon_modern_pack_price_plan( $pct3, $pct6 ) {
	$rows = array();
	foreach ( reyon_modern_seed_map() as $id => $fp ) {
		if ( $fp[1] < 3 || $fp[1] > 6 ) {
			continue;
		}
		$single = null;
		foreach ( reyon_modern_seed_map() as $sid => $sfp ) {
			if ( $sfp[0] === $fp[0] && 1 === $sfp[1] ) {
				$single = wc_get_product( $sid );
			}
		}
		$p = wc_get_product( $id );
		if ( ! $p || ! $single ) {
			continue;
		}
		$base  = (float) $single->get_price() * $fp[1];
		$pct   = 3 === $fp[1] ? $pct3 : $pct6;
		$raw   = $base * ( 1 - $pct / 100 );
		$price = reyon_modern_nice_price( $raw );
		$rows[] = array( 'id' => $id, 'name' => $p->get_name(), 'old' => (float) $p->get_price(), 'new' => $price, 'regular' => $base, 'unit' => round( $price / $fp[1] ) );
	}
	return $rows;
}

/** Nearest price ending in 49 or 99 (149, 199, 2 449 …). */
function reyon_modern_nice_price( $v ) {
	$best = null;
	foreach ( array( 49, 99 ) as $end ) {
		$c = floor( $v / 100 ) * 100 + $end;
		foreach ( array( $c - 100, $c, $c + 100 ) as $x ) {
			if ( $x > 0 && ( null === $best || abs( $x - $v ) < abs( $best - $v ) ) ) {
				$best = $x;
			}
		}
	}
	return (float) $best;
}

function reyon_modern_apply_pack_prices( $pct3, $pct6 ) {
	$log = array();
	foreach ( reyon_modern_pack_price_plan( $pct3, $pct6 ) as $r ) {
		$ids = array( $r['id'] );
		if ( function_exists( 'pll_get_post_translations' ) ) {
			$ids = array_unique( array_merge( $ids, array_values( (array) pll_get_post_translations( $r['id'] ) ) ) );
		}
		foreach ( $ids as $pid ) {
			$p = wc_get_product( $pid );
			if ( ! $p ) {
				continue;
			}
			$p->set_regular_price( (string) $r['regular'] );
			$p->set_sale_price( $r['new'] < $r['regular'] ? (string) $r['new'] : '' );
			$p->save();
		}
		$log[] = sprintf( '%s: %s → %s TL (adet %s TL, tekli toplamı %s TL)', $r['name'], $r['old'], $r['new'], $r['unit'], $r['regular'] );
	}
	foreach ( function_exists( 'pll_languages_list' ) ? pll_languages_list() : array( 'tr' ) as $lang ) {
		delete_transient( 'reyon_modern_pool_' . $lang );
	}
	return $log;
}

add_action( 'admin_post_reyon_modern_tools', 'reyon_modern_handle_tools' );
function reyon_modern_handle_tools() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_die( 'Yetki yok.' );
	}
	check_admin_referer( 'reyon_modern_tools' );
	$do   = isset( $_POST['do'] ) ? sanitize_key( $_POST['do'] ) : '';
	$pct3 = isset( $_POST['pct3'] ) ? (float) $_POST['pct3'] : 8;
	$pct6 = isset( $_POST['pct6'] ) ? (float) $_POST['pct6'] : 15;
	switch ( $do ) {
		case 'langs':
			$log = reyon_modern_setup_languages();
			break;
		case 'cats':
			$log = reyon_modern_run_categories();
			break;
		case 'prices':
			$log = reyon_modern_apply_pack_prices( $pct3, $pct6 );
			break;
		case 'seo':
		case 'seo_restore':
			$log = reyon_modern_apply_seo_copy( 'seo_restore' === $do );
			break;
		case 'blog':
		case 'blog_restore':
			$log = reyon_modern_apply_blog( 'blog_restore' === $do );
			break;
		case 'noepi':
		case 'noepi_restore':
			$log = reyon_modern_apply_noepi( 'noepi_restore' === $do );
			break;
		case 'freeship':
		case 'freeship_restore':
			$log = reyon_modern_apply_freeship( 'freeship_restore' === $do );
			break;
		case 'names':
		case 'names_restore':
			$log = reyon_modern_apply_names( 'names_restore' === $do );
			break;
		default:
			$log = array();
	}
	set_transient( 'reyon_modern_seed_log', $log, 600 );
	wp_safe_redirect( admin_url( 'options-general.php?page=reyon-modern&done=' . $do ) );
	exit;
}

function reyon_modern_tools_panel() {
	$plan = reyon_modern_pack_price_plan( 8, 15 );
	?>
	<h2>Kategoriler</h2>
	<p>Ürünleri dört net kategoriye ayırır: <strong>Macunlar (240 g), Avantajlı Paketler, Küçük Boy (43 g), Tek Kullanımlık Stick</strong>. Her dilde oluşturulur, ürünler seri ve paket bilgisine göre yerleşir. Boş kalan eski kategoriler mağazaya yönlenir. Hindistan cevizi yağı taslağa alınır.</p>
	<h3>Diller</h3><p>Polylang kurulu ve etkinken: Türkçe + English, Русский, العربية dillerini ekler, ürün ve sayfa çevirilerini oluşturur. Tekrar çalıştırılabilir (var olan çevirileri günceller).</p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-bottom:12px"><input type="hidden" name="action" value="reyon_modern_tools"><input type="hidden" name="do" value="langs"><?php wp_nonce_field( 'reyon_modern_tools' ); ?><?php submit_button( 'Dilleri kur', 'secondary', 'submit', false ); ?></form>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="reyon_modern_tools"><input type="hidden" name="do" value="cats"><?php wp_nonce_field( 'reyon_modern_tools' ); ?><?php submit_button( 'Kategorileri düzenle', 'secondary', 'submit', false ); ?></form>

	<h2>SEO metinleri (Türkçe)</h2>
	<p>Her ürün serisine özgün açıklama, kısa açıklama ve Rank Math başlık/açıklama/anahtar kelime yazar; 11 Türkçe blog yazısını yeniden yazar (adresleri değişmez). Eski metinler saklanır, "Geri al" ile geri gelir.</p>
	<?php foreach ( array( 'seo' => 'Ürün açıklamalarını yenile', 'seo_restore' => 'Ürün açıklamalarını geri al', 'blog' => 'Blog yazılarını yenile', 'blog_restore' => 'Blog yazılarını geri al' ) as $sm_do => $sm_label ) : ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block;margin:0 6px 6px 0"><input type="hidden" name="action" value="reyon_modern_tools"><input type="hidden" name="do" value="<?php echo esc_attr( $sm_do ); ?>"><?php wp_nonce_field( 'reyon_modern_tools' ); ?><?php submit_button( $sm_label, false === strpos( $sm_do, 'restore' ) ? 'secondary' : 'small', 'submit', false ); ?></form>
	<?php endforeach; ?>

	<h2>Epimedyum ifadelerini kaldır (tüm diller)</h2>
	<?php $sm_np = reyon_modern_noepi_plan(); ?>
	<p>Ürün adı, adresi, açıklaması, Rank Math alanları, görsel alt metinleri ve etiketlerdeki epimedyum geçen yerler. Eski değerler saklanır; adresi değişen ürünlerin eski adresi otomatik yönlenir. Bulunan: <strong><?php echo count( $sm_np ); ?></strong></p>
	<table class="widefat striped" id="sm-noepi" style="max-width:980px"><thead><tr><th>Yer</th><th>Şimdi</th><th>Yeni</th></tr></thead><tbody>
	<?php foreach ( $sm_np as $r ) : ?><tr><td><?php echo esc_html( $r[0] . ' #' . $r[1] . ' ' . $r[2] ); ?></td><td><?php echo esc_html( wp_html_excerpt( $r[3], 160, '…' ) ); ?></td><td><?php echo esc_html( wp_html_excerpt( $r[4], 160, '…' ) ); ?></td></tr><?php endforeach; ?>
	</tbody></table>
	<?php foreach ( array( 'noepi' => 'Epimedyum ifadelerini kaldır', 'noepi_restore' => 'Geri al' ) as $sm_do => $sm_label ) : ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block;margin:8px 6px 6px 0"><input type="hidden" name="action" value="reyon_modern_tools"><input type="hidden" name="do" value="<?php echo esc_attr( $sm_do ); ?>"><?php wp_nonce_field( 'reyon_modern_tools' ); ?><?php submit_button( $sm_label, 'noepi' === $sm_do ? 'secondary' : 'small', 'submit', false ); ?></form>
	<?php endforeach; ?>

	<h2>Ücretsiz kargo tutarı metinlerde</h2>
	<?php $sm_fp = reyon_modern_freeship_plan(); ?>
	<p>Ürün, sayfa ve yazı metinlerinde (tüm diller) kargo ile ilgili cümlelerde geçen eski tutarı, WooCommerce'teki güncel ücretsiz kargo tutarıyla (<strong><?php echo esc_html( number_format_i18n( reyon_modern_free_shipping_min() ) ); ?> TL</strong>) değiştirir. Eski metin saklanır. Bulunan: <strong><?php echo count( $sm_fp ); ?></strong></p>
	<table class="widefat striped" style="max-width:980px"><thead><tr><th>Yer</th><th>Şimdi</th><th>Yeni</th></tr></thead><tbody>
	<?php foreach ( array_slice( $sm_fp, 0, 60 ) as $r ) : ?><tr><td><?php echo esc_html( $r[0] . ' #' . $r[1] . ' ' . $r[2] ); ?></td><td><?php echo esc_html( $r[3] ); ?></td><td><?php echo esc_html( $r[4] ); ?></td></tr><?php endforeach; ?>
	</tbody></table>
	<?php foreach ( array( 'freeship' => 'Kargo tutarını metinlerde güncelle', 'freeship_restore' => 'Geri al' ) as $sm_do => $sm_label ) : ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block;margin:8px 6px 6px 0"><input type="hidden" name="action" value="reyon_modern_tools"><input type="hidden" name="do" value="<?php echo esc_attr( $sm_do ); ?>"><?php wp_nonce_field( 'reyon_modern_tools' ); ?><?php submit_button( $sm_label, 'freeship' === $sm_do ? 'secondary' : 'small', 'submit', false ); ?></form>
	<?php endforeach; ?>

	<h2>Ürün adları (Türkçe)</h2>
	<p>Ürün adlarındaki çift boşlukları ve "(16 SERVİS) Unisex Orjinal" gibi ekleri temizler; paketler tekli ürünün adı + "3'lü Paket" olur. Ürün sayfasındaki başlık (H1) ve sepet bu adı gösterir. Eski adlar saklanır.</p>
	<table class="widefat striped" style="max-width:820px"><thead><tr><th>Şimdi</th><th>Yeni</th></tr></thead><tbody>
	<?php foreach ( reyon_modern_name_plan() as $r ) : ?><tr><td><?php echo esc_html( $r['old'] ); ?></td><td><strong><?php echo esc_html( $r['new'] ); ?></strong></td></tr><?php endforeach; ?>
	</tbody></table>
	<?php foreach ( array( 'names' => 'Ürün adlarını düzelt', 'names_restore' => 'Ürün adlarını geri al' ) as $sm_do => $sm_label ) : ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block;margin:8px 6px 6px 0"><input type="hidden" name="action" value="reyon_modern_tools"><input type="hidden" name="do" value="<?php echo esc_attr( $sm_do ); ?>"><?php wp_nonce_field( 'reyon_modern_tools' ); ?><?php submit_button( $sm_label, 'names' === $sm_do ? 'secondary' : 'small', 'submit', false ); ?></form>
	<?php endforeach; ?>

	<h2>Paket fiyatları</h2>
	<p>Paket fiyatı tekli fiyattan hesaplanır: 3'lüde ve 6'lıda adet başı sabit indirim, 49 veya 99 ile biten fiyat. Üstü çizili fiyat, aynı sayıda tekli almanın tutarıdır. Öneri (%8 / %15):</p>
	<table class="widefat striped" style="max-width:820px"><thead><tr><th>Ürün</th><th>Şimdi</th><th>Öneri</th><th>Adet başı</th></tr></thead><tbody>
	<?php foreach ( $plan as $r ) : ?><tr><td><?php echo esc_html( $r['name'] ); ?></td><td><?php echo esc_html( $r['old'] ); ?></td><td><strong><?php echo esc_html( $r['new'] ); ?></strong></td><td><?php echo esc_html( $r['unit'] ); ?></td></tr><?php endforeach; ?>
	</tbody></table>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:8px"><input type="hidden" name="action" value="reyon_modern_tools"><input type="hidden" name="do" value="prices"><?php wp_nonce_field( 'reyon_modern_tools' ); ?>
		<label>3'lü indirim % <input type="number" name="pct3" value="8" step="0.5" style="width:70px"></label> &nbsp; <label>6'lı indirim % <input type="number" name="pct6" value="15" step="0.5" style="width:70px"></label>
		<?php submit_button( 'Paket fiyatlarını uygula', 'secondary', 'submit', false ); ?></form>
	<?php
}

/** Clean, consistent Turkish product names: "<single name> – 3'lü Paket". */
function reyon_modern_clean_name( $name ) {
	$name = preg_replace( '/\s*\(16 SERV[İI]S\)\s*|\s*Unisex\s*|\s*Orjinal\s*/iu', ' ', $name );
	$name = preg_replace( '/^(\d+)\s+(Adet\s+)?/u', '', $name );
	$name = preg_replace( '/\b(\d+)\s*(gr|g)\b/u', '$1 g', $name );
	$name = preg_replace( '/\(RED\)/u', '(Red)', $name );
	$name = preg_replace( '/\(MOR\)/u', '(Mor)', $name );
	$name = preg_replace( '/\s+Macun\s*$/u', '', trim( preg_replace( '/\s+/u', ' ', $name ) ) );
	$name = preg_replace( '/\s+Macun(\s+\(\w+\))?\s+(\d+ g)$/u', ' Macun$1 $2', $name );
	return trim( preg_replace( '/\s+/u', ' ', $name ) );
}

function reyon_modern_name_plan() {
	$ids  = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'numberposts' => 100, 'lang' => 'tr', 'fields' => 'ids' ) );
	$prod = array();
	foreach ( $ids as $id ) {
		$p = wc_get_product( $id );
		if ( $p && '' !== sm_family( $p ) ) {
			$prod[] = $p;
		}
	}
	// Single (pack = 1) name per line, used as the base for its packs.
	$base = array();
	foreach ( $prod as $p ) {
		if ( 1 === sm_pack( $p ) ) {
			$n = reyon_modern_clean_name( $p->get_name() );
			if ( 'mor' === sm_family( $p ) && false === mb_stripos( $n, 'mor' ) ) {
				$n = preg_replace( '/ (\d+ g)$/u', ' (Mor) $1', $n );
			}
			$base[ sm_family( $p ) ] = $n;
		}
	}
	$plan = array();
	foreach ( $prod as $p ) {
		$fam  = sm_family( $p );
		$pack = sm_pack( $p );
		$new  = 1 === $pack || false !== strpos( $fam, 'stick' ) ? ( isset( $base[ $fam ] ) && 1 === $pack ? $base[ $fam ] : reyon_modern_clean_name( $p->get_name() ) ) : ( isset( $base[ $fam ] ) ? $base[ $fam ] . ' – ' . $pack . ( 6 === $pack ? "'lı" : "'lü" ) . ' Paket' : reyon_modern_clean_name( $p->get_name() ) );
		if ( $new !== $p->get_name() ) {
			$plan[] = array( 'id' => $p->get_id(), 'old' => $p->get_name(), 'new' => $new );
		}
	}
	return $plan;
}

function reyon_modern_apply_names( $restore ) {
	$log = array();
	if ( $restore ) {
		$ids = get_posts( array( 'post_type' => 'product', 'post_status' => 'any', 'numberposts' => -1, 'lang' => '', 'fields' => 'ids', 'meta_key' => '_sm_old_name' ) );
		foreach ( $ids as $id ) {
			wp_update_post( array( 'ID' => $id, 'post_title' => get_post_meta( $id, '_sm_old_name', true ) ) );
			delete_post_meta( $id, '_sm_old_name' );
			$log[] = 'Geri alındı: ' . get_the_title( $id );
		}
		return $log;
	}
	foreach ( reyon_modern_name_plan() as $r ) {
		if ( '' === (string) get_post_meta( $r['id'], '_sm_old_name', true ) ) {
			update_post_meta( $r['id'], '_sm_old_name', $r['old'] );
		}
		wp_update_post( array( 'ID' => $r['id'], 'post_title' => $r['new'] ) );
		$log[] = $r['old'] . ' → ' . $r['new'];
	}
	return $log;
}

/* ---------- Free-shipping amount in stored texts ---------- */

/** Old amounts that may still be written in texts (the current one is skipped). */
function reyon_modern_freeship_re() {
	return '/(?<![\d.,])(700|500)(\s*(?:TL|₺|TRY|lira|турецких лир|ليرة))/u';
}

/** Replace old free-shipping amounts in one text, only next to a shipping word. */
function reyon_modern_freeship_text( $t, &$changes = null ) {
	$new = number_format_i18n( reyon_modern_free_shipping_min() );
	if ( '' === (string) $t || reyon_modern_free_shipping_min() <= 0 ) {
		return $t;
	}
	return preg_replace_callback(
		reyon_modern_freeship_re(),
		function ( $mm ) use ( $t, $new, &$changes ) {
			$pos = $mm[0][1];
			$m   = array( $mm[0][0], $mm[1][0], $mm[2][0] );
			$ctx = mb_strtolower( substr( $t, max( 0, $pos - 80 ), 180 ), 'UTF-8' );
			if ( ! preg_match( '/kargo|shipping|delivery|versand|доставк|شحن|teslimat/u', $ctx ) ) {
				return $m[0];
			}
			if ( is_array( $changes ) ) {
				$changes[] = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( substr( $t, max( 0, $pos - 50 ), 120 ) ) ) );
			}
			return $new . $m[2];
		},
		$t,
		-1,
		$count,
		PREG_OFFSET_CAPTURE
	);
}

/** @return array[] [type, id, field, before, after] */
function reyon_modern_freeship_plan() {
	if ( reyon_modern_free_shipping_min() <= 0 ) {
		return array();
	}
	$rows = array();
	$ids  = get_posts( array( 'post_type' => array( 'product', 'page', 'post' ), 'post_status' => array( 'publish', 'private', 'draft' ), 'posts_per_page' => -1, 'fields' => 'ids', 'lang' => '' ) );
	foreach ( $ids as $id ) {
		$post   = get_post( $id );
		$fields = array( 'content' => $post->post_content, 'excerpt' => $post->post_excerpt, 'rank_math_description' => (string) get_post_meta( $id, 'rank_math_description', true ), 'rank_math_title' => (string) get_post_meta( $id, 'rank_math_title', true ) );
		foreach ( $fields as $f => $v ) {
			$ch  = array();
			$out = reyon_modern_freeship_text( $v, $ch );
			if ( $out !== $v ) {
				$rows[] = array( $post->post_type, $id, $f, implode( ' … ', $ch ), reyon_modern_freeship_text( implode( ' … ', $ch ) ) );
			}
		}
	}
	return $rows;
}

function reyon_modern_apply_freeship( $restore = false ) {
	$log = array();
	$ids = get_posts( array( 'post_type' => array( 'product', 'page', 'post' ), 'post_status' => array( 'publish', 'private', 'draft' ), 'posts_per_page' => -1, 'fields' => 'ids', 'lang' => '' ) );
	foreach ( $ids as $id ) {
		$post = get_post( $id );
		if ( $restore ) {
			$old = get_post_meta( $id, '_sm_fs_old', true );
			if ( is_array( $old ) ) {
				wp_update_post( array( 'ID' => $id, 'post_content' => $old['content'], 'post_excerpt' => $old['excerpt'] ) );
				foreach ( array( 'rank_math_description', 'rank_math_title' ) as $mk ) {
					update_post_meta( $id, $mk, $old[ $mk ] );
				}
				delete_post_meta( $id, '_sm_fs_old' );
				$log[] = '#' . $id . ' geri alındı';
			}
			continue;
		}
		$cur = array( 'content' => $post->post_content, 'excerpt' => $post->post_excerpt, 'rank_math_description' => (string) get_post_meta( $id, 'rank_math_description', true ), 'rank_math_title' => (string) get_post_meta( $id, 'rank_math_title', true ) );
		$new = array_map( 'reyon_modern_freeship_text', $cur );
		if ( $new === $cur ) {
			continue;
		}
		if ( ! is_array( get_post_meta( $id, '_sm_fs_old', true ) ) ) {
			update_post_meta( $id, '_sm_fs_old', $cur );
		}
		if ( $new['content'] !== $cur['content'] || $new['excerpt'] !== $cur['excerpt'] ) {
			wp_update_post( array( 'ID' => $id, 'post_content' => $new['content'], 'post_excerpt' => $new['excerpt'] ) );
		}
		foreach ( array( 'rank_math_description', 'rank_math_title' ) as $mk ) {
			if ( $new[ $mk ] !== $cur[ $mk ] ) {
				update_post_meta( $id, $mk, $new[ $mk ] );
			}
		}
		$log[] = sprintf( '#%d %s güncellendi', $id, get_the_title( $id ) );
	}
	delete_transient( 'reyon_modern_llms' );
	if ( function_exists( 'reyon_modern_clear_page_cache' ) ) {
		reyon_modern_clear_page_cache();
	}
	return $log;
}
