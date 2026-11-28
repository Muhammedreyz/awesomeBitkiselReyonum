<?php
/**
 * Search fixes that live in code, so they reach the live site with the plugin
 * (the staging database is never copied over):
 * - Turkish titles, descriptions and intro text for the shop and the four categories
 * - a visible-to-crawlers H1 on the home page, one H1 on content pages
 * - cleaner Rank Math structured data (product name, brand, address, no Article on pages)
 * - sitemap without cart/checkout/account copies or the empty post category
 * - 301s for the old category URLs, author archives closed
 * - Quform assets only on the page that has the form
 * - /llms.txt: a short Markdown guide to the shop, built from live data
 */
defined( 'ABSPATH' ) || exit;

/** Turkish copy for the shop and our categories. */
function reyon_modern_seo_cat_copy() {
	return array(
		'shop'  => array(
			'title' => 'Bitkisel Macun Reyonu: Sidra ve Mysem | Bitkisel Reyonum',
			'desc'  => 'Bitkisel Reyonum mağazası: Sidra Maximum Power, Power Plus ve Mysem Life macunları; 240 g kavanoz, 3\'lü ve 6\'lı paket, 43 g ve stick. Kapıda ödeme.',
			'intro' => 'Reyonumuzda Sidra ve Mysem\'in bitkisel karışımlı macunlarının tamamı var: 240 g kavanozlar, adet başı daha hesaplı 3\'lü ve 6\'lı paketler, tanışmak için 43 g küçük boylar ve çantada taşınan 12 g stick\'ler. Ödemeyi kapıda nakit ya da kartla yapabilirsiniz.',
		),
		'macun' => array(
			'title' => 'Kuvvet Macunu Çeşitleri 240 g | Bitkisel Reyonum',
			'desc'  => 'Kuvvet macunu olarak bilinen bitkisel karışımlı macunlar 240 g: Sidra Maximum Power, Power Plus, Mysem Life Plus+, Mor ve Red. Kapıda nakit veya kartla ödeme.',
			'intro' => 'Halk arasında kuvvet macunu diye bilinen bitkisel karışımlı macunların 240 gramlık kavanozları bu reyonda: Sidra Maximum Power, Maximum Power Plus, Mysem Life Plus+, Sidra Mor ve Sidra Red. Her ürünün içeriği ve kullanım önerisi kendi sayfasında yazılıdır.',
		),
		'paket' => array(
			'title' => 'Macun Paketleri 3\'lü ve 6\'lı: Adet Başı Daha Ucuz | Bitkisel Reyonum',
			'desc'  => 'Sidra ve Mysem macunlarında 3\'lü ve 6\'lı paketler: adet başı daha düşük fiyat, kargo bedava. Kapıda nakit veya kartla ödeme, özenli paketleme.',
			'intro' => 'Düzenli kullananlar için aynı macunun 3\'lü ve 6\'lı paketleri. Üstü çizili fiyat, aynı sayıda kavanozu tek tek almanın toplamıdır; paketle aldığınızda aradaki fark cebinizde kalır.',
		),
		'kucuk' => array(
			'title' => '43 g Küçük Boy Macunlar: Denemelik | Bitkisel Reyonum',
			'desc'  => 'Sidra Maximum Power, Sidra Mor ve Mysem Life macunlarının 43 g denemelik küçük boyları. İlk kez alacaklar için uygun fiyat, kapıda ödeme.',
			'intro' => 'Bir macunu ilk kez alacaksanız 43 gramlık küçük boyla başlayın. Beğendiğinizde aynı ürünün 240 g kavanozu ve avantajlı paketleri de reyonumuzda.',
		),
		'stick' => array(
			'title' => 'Tek Kullanımlık Macun Stick 12 g x 10 | Bitkisel Reyonum',
			'desc'  => 'Maximum Power, Power Plus, Sidra Red ve Mysem Life Plus+ macunlarının 12 g tek kullanımlık stick\'leri: 10\'lu kutu. Kaşık gerektirmez, kapıda ödeme.',
			'intro' => 'Kavanoz açmadan, kaşık kullanmadan: 12 gramlık tek kullanımlık stick\'ler çantada ve seyahatte pratiktir. 10\'lu kutu olarak alabilir, tek stick\'i de siparişinize ekleyebilirsiniz.',
		),
	);
}

/** Key of the current TR category/shop page in the copy table, or ''. */
function reyon_modern_seo_ctx() {
	if ( 'tr' !== reyon_modern_lang() || ! function_exists( 'is_shop' ) ) {
		return '';
	}
	if ( is_shop() && ! is_search() ) {
		return 'shop';
	}
	if ( is_product_category() ) {
		$map = get_option( 'reyon_modern_cats', array() );
		$id  = (int) get_queried_object_id();
		foreach ( $map as $key => $ids ) {
			if ( isset( $ids['tr'] ) && (int) $ids['tr'] === $id ) {
				return $key;
			}
		}
	}
	return '';
}

/* ---------- Titles and descriptions ---------- */

add_filter( 'rank_math/frontend/title', 'reyon_modern_seo_title', 20 );
function reyon_modern_seo_title( $title ) {
	$copy = reyon_modern_seo_cat_copy();
	$key  = reyon_modern_seo_ctx();
	if ( $key && isset( $copy[ $key ] ) && ! is_paged() ) {
		return $copy[ $key ]['title'];
	}
	if ( is_front_page() && 'tr' === reyon_modern_lang() ) {
		return 'Bitkisel Reyonum | Sidra ve Mysem Bitkisel Macun, Kapıda Ödeme';
	}
	return $title;
}

add_filter( 'rank_math/frontend/description', 'reyon_modern_seo_desc', 20 );
function reyon_modern_seo_desc( $desc ) {
	$copy = reyon_modern_seo_cat_copy();
	$key  = reyon_modern_seo_ctx();
	if ( $key && isset( $copy[ $key ] ) ) {
		return $copy[ $key ]['desc'];
	}
	$tr = 'tr' === reyon_modern_lang();
	if ( is_front_page() && $tr ) {
		return 'Sidra Maximum Power, Power Plus ve Mysem Life macunları tek reyonda. 3\'lü ve 6\'lı paketlerde adet başı daha uygun fiyat, kapıda nakit veya kartla ödeme.';
	}
	if ( $tr && is_home() ) {
		return 'Bitkisel macunlar, kuvvet macunu içerikleri, ginseng, propolis ve keçiboynuzu hakkında sade ve anlaşılır yazılar: Bitkisel Reyonum bilgi köşesi.';
	}
	if ( $tr && is_page() ) {
		$fixed = array(
			'siparis-takibi'              => 'Bitkisel Reyonum siparişinizin durumunu sipariş numarası ve telefon numaranızla sorgulayın; kargo ve teslimat bilgisini görün.',
			'mesafeli-satis-sozlesmesi'   => 'Bitkisel Reyonum mesafeli satış sözleşmesi: taraflar, ürün ve ödeme bilgileri, teslimat, cayma hakkı ve uyuşmazlık durumunda izlenecek yol.',
			'iptal-iade-kosullari'        => 'Paketi açılmamış ve yeniden satılabilir durumdaki ürünleri teslimden itibaren 14 gün içinde iade edebilirsiniz. Bitkisel Reyonum iptal ve iade koşulları.',
			'gizlilik-ve-guvenlik-politikasi' => 'Bitkisel Reyonum gizlilik ve güvenlik politikası: kişisel verilerinizin nasıl toplandığı, saklandığı ve ödeme güvenliğinin nasıl sağlandığı.',
			'indirimli-urunler'           => 'Bitkisel Reyonum indirimli ürünler: bitkisel karışımlı macunlarda güncel fırsatlar, avantajlı paketler ve kampanyalar. Kapıda ödeme.',
		);
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		if ( isset( $fixed[ $slug ] ) ) {
			return $fixed[ $slug ];
		}
	}
	if ( is_front_page() ) {
		$home = array(
			'en' => 'Bitkisel Reyonum: Sidra Maximum Power, Power Plus and Mysem Life herbal mixed pastes. Pack prices, cash or card on delivery in Turkey.',
			'ru' => 'Bitkisel Reyonum: травяные пасты Sidra Maximum Power, Power Plus и Mysem Life. Выгодные наборы, оплата наличными или картой при получении.',
			'ar' => 'Bitkisel Reyonum: معاجين سدرة ومايسم العشبية Maximum Power وPower Plus وMysem Life. عبوات بأسعار أفضل والدفع عند الاستلام.',
		);
		$l = reyon_modern_lang();
		if ( isset( $home[ $l ] ) ) {
			return $home[ $l ];
		}
	}
	if ( reyon_modern_has_epi( $desc ) && ! is_singular( 'post' ) && ! is_home() ) {
		$desc = reyon_modern_noepi_text( $desc );
	}
	// Product descriptions: keep them inside the length search results show.
	if ( is_product() && function_exists( 'mb_strlen' ) && mb_strlen( (string) $desc ) > 160 ) {
		$cut  = mb_substr( $desc, 0, 157 );
		$desc = rtrim( mb_substr( $cut, 0, (int) mb_strrpos( $cut, ' ' ) ), ' ,.:;' ) . '…';
	}
	return $desc;
}

/* ---------- Intro text on the shop and category pages ---------- */

add_action( 'woocommerce_after_shop_loop', 'reyon_modern_seo_shop_intro', 30 );
function reyon_modern_seo_shop_intro() {
	$key = reyon_modern_seo_ctx();
	if ( ! $key || is_paged() ) {
		return;
	}
	// WooCommerce prints a category's own description; ours only fills an empty one.
	if ( 'shop' !== $key && '' !== trim( (string) get_queried_object()->description ) ) {
		return;
	}
	$copy = reyon_modern_seo_cat_copy();
	if ( isset( $copy[ $key ] ) ) {
		echo '<div class="term-description sm-intro">' . wp_kses_post( reyon_modern_seo_intro_html( $copy[ $key ] ) ) . '</div>';
	}
}

function reyon_modern_seo_intro_html( $c ) {
	$html = '<p>' . esc_html( $c['intro'] ) . '</p>';
	if ( ! empty( $c['blog'] ) ) {
		$post = get_page_by_path( $c['blog'], OBJECT, 'post' );
		if ( $post && 'publish' === $post->post_status ) {
			$html .= '<p><a href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( get_the_title( $post ) ) . ' →</a></p>';
		}
	}
	return $html;
}

/* ---------- Headings ---------- */

/** Content pages print the title as H1 already; headings inside the text step down to H2. */
add_filter( 'the_content', 'reyon_modern_seo_one_h1', 20 );
function reyon_modern_seo_one_h1( $html ) {
	if ( is_page() && ! is_front_page() && in_the_loop() && false !== stripos( $html, '<h1' ) ) {
		$html = preg_replace( array( '/<h1(\s|>)/i', '/<\/h1>/i' ), array( '<h2$1', '</h2>' ), $html );
	}
	return $html;
}

/** Page heading for the home page (it is all banners and product rails). */
function reyon_modern_home_h1() {
	$t = array(
		'tr' => 'Bitkisel Reyonum: Sidra ve Mysem bitkisel karışımlı macunlar',
		'en' => 'Bitkisel Reyonum: Sidra and Mysem herbal pastes',
		'ru' => 'Bitkisel Reyonum: травяные пасты Sidra и Mysem',
		'ar' => 'Bitkisel Reyonum: معاجين سدرة ومايسم العشبية',
	);
	$l = reyon_modern_lang();
	return '<h1 class="sm-vh">' . esc_html( isset( $t[ $l ] ) ? $t[ $l ] : $t['en'] ) . '</h1>';
}

/* ---------- Structured data ---------- */

add_filter( 'rank_math/json_ld', 'reyon_modern_seo_jsonld', 99, 2 );
function reyon_modern_seo_jsonld( $data, $jsonld = null ) {
	if ( ! is_array( $data ) ) {
		return $data;
	}
	$is_page = is_page() || is_front_page();
	$addr    = array(
		'@type'           => 'PostalAddress',
		'streetAddress'   => 'Yenişehir Mah. Gökhan Sk. No: 36',
		'addressLocality' => 'İzmit',
		'addressRegion'   => 'Kocaeli',
		'postalCode'      => '41050',
		'addressCountry'  => 'TR',
	);
	array_walk_recursive(
		$data,
		function ( &$v, $key ) {
			if ( is_string( $v ) && 'url' !== $key && '@id' !== $key && 0 !== strpos( $v, 'http' ) && reyon_modern_has_epi( $v ) ) {
				$v = false !== strpos( $v, 'Bitkisel Macunlar' ) ? 'Bitkisel Reyonum' : reyon_modern_noepi_text( $v, true );
			}
		}
	);
	foreach ( $data as $k => $e ) {
		if ( ! is_array( $e ) || empty( $e['@type'] ) ) {
			continue;
		}
		$types = (array) $e['@type'];
		if ( $is_page && ( in_array( 'Article', $types, true ) || in_array( 'Person', $types, true ) ) ) {
			unset( $data[ $k ] );
			continue;
		}
		if ( in_array( 'Organization', $types, true ) || in_array( 'WebSite', $types, true ) ) {
			$e['name'] = 'Bitkisel Reyonum';
		}
		if ( isset( $e['address'] ) && is_array( $e['address'] ) ) {
			$e['address'] = $addr;
		}
		if ( $is_page && isset( $e['author'] ) && in_array( 'WebPage', $types, true ) ) {
			unset( $e['author'] );
		}
		if ( in_array( 'Product', $types, true ) && is_product() ) {
			$product = wc_get_product( get_queried_object_id() );
			if ( $product ) {
				$e['name']  = $product->get_name();
				$e['brand'] = array( '@type' => 'Brand', 'name' => 0 === stripos( $product->get_name(), 'Mysem' ) ? 'Mysem' : 'Sidra' );
				$gal        = array_filter( array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) );
				$imgs       = array();
				foreach ( array_slice( $gal, 0, 6 ) as $img_id ) {
					$u = wp_get_attachment_image_url( $img_id, 'full' );
					if ( $u ) {
						$imgs[] = $u;
					}
				}
				if ( $imgs ) {
					$e['image'] = $imgs;
				}
			}
			if ( isset( $e['offers'] ) && is_array( $e['offers'] ) ) {
				$e['offers']['itemCondition'] = 'https://schema.org/NewCondition';
				// 14-day returns for unopened, resaleable products.
				$e['offers']['hasMerchantReturnPolicy'] = array(
					'@type'                => 'MerchantReturnPolicy',
					'applicableCountry'    => 'TR',
					'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
					'merchantReturnDays'   => 14,
					'returnMethod'         => 'https://schema.org/ReturnByMail',
					'itemCondition'        => 'https://schema.org/NewCondition',
				);
				$price = isset( $e['offers']['price'] ) ? (float) $e['offers']['price'] : 0;
				$free  = (float) reyon_modern_free_shipping_min();
				$fee   = ( $free > 0 && $price >= $free ) ? 0 : (float) reyon_modern_flat_fee();
				$e['offers']['shippingDetails'] = array(
					'@type'               => 'OfferShippingDetails',
					'shippingRate'        => array( '@type' => 'MonetaryAmount', 'value' => $fee, 'currency' => 'TRY' ),
					'shippingDestination' => array( '@type' => 'DefinedRegion', 'addressCountry' => 'TR' ),
				);
				if ( isset( $e['offers']['seller']['name'] ) ) {
					$e['offers']['seller']['name'] = 'Bitkisel Reyonum';
				}
			}
		}
		$data[ $k ] = $e;
	}
	return $data;
}

/* ---------- Robots and sitemap ---------- */

/** Blog posts sit in one "Uncategorized" category; its archive is a thin copy of the blog. */
add_filter( 'rank_math/frontend/robots', 'reyon_modern_seo_robots', 20 );
function reyon_modern_seo_robots( $robots ) {
	if ( is_category() || is_tag() ) {
		$robots['index'] = 'noindex';
		$robots['follow'] = 'follow';
	}
	return $robots;
}

add_filter( 'rank_math/sitemap/exclude_taxonomy', 'reyon_modern_seo_sitemap_tax', 20, 2 );
function reyon_modern_seo_sitemap_tax( $exclude, $taxonomy ) {
	return in_array( $taxonomy, array( 'category', 'post_tag' ), true ) ? true : $exclude;
}

/** Page ids that never belong in search: cart, checkout and account pages in every language. */
function reyon_modern_seo_private_pages() {
	static $ids = null;
	if ( null !== $ids ) {
		return $ids;
	}
	$ids = array();
	foreach ( array( 'cart', 'checkout', 'myaccount' ) as $p ) {
		$id = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( $p ) : 0;
		if ( $id > 0 ) {
			$ids[] = $id;
			if ( function_exists( 'pll_get_post_translations' ) ) {
				$ids = array_merge( $ids, array_values( pll_get_post_translations( $id ) ) );
			}
		}
	}
	// Pages that only hold a cart/checkout/account shortcode (older translated copies).
	$q = new WP_Query(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'fields'         => 'ids',
			'lang'           => '',
			's'              => '[woocommerce_',
			'no_found_rows'  => true,
		)
	);
	foreach ( $q->posts as $pid ) {
		if ( preg_match( '/\[woocommerce_(cart|checkout|my_account)/', (string) get_post_field( 'post_content', $pid ) ) ) {
			$ids[] = (int) $pid;
		}
	}
	$ids = array_unique( array_map( 'intval', $ids ) );
	return $ids;
}

add_filter( 'rank_math/sitemap/entry', 'reyon_modern_seo_sitemap_entry', 20, 3 );
function reyon_modern_seo_sitemap_entry( $url, $type, $obj ) {
	if ( 'post' === $type && is_object( $obj ) && isset( $obj->ID ) && in_array( (int) $obj->ID, reyon_modern_seo_private_pages(), true ) ) {
		return false;
	}
	return $url;
}

add_filter( 'rank_math/frontend/robots', 'reyon_modern_seo_private_robots', 21 );
function reyon_modern_seo_private_robots( $robots ) {
	if ( is_page() && in_array( (int) get_queried_object_id(), reyon_modern_seo_private_pages(), true ) ) {
		$robots['index'] = 'noindex';
	}
	return $robots;
}

/* ---------- Redirects ---------- */

/**
 * Category URLs of the old site that Google still shows (e.g. "sidr yağı" →
 * /kategori/bitkisel-yaglar/) go to their closest new page with a 301.
 */
add_action( 'template_redirect', 'reyon_modern_seo_old_urls', 1 );
function reyon_modern_seo_old_urls() {
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore
	if ( preg_match( '#^(?:urun-)?kategori/(ana-kategori|bitkisel-yaglar|bitkisel-macunlar|epimedyumlu-macun)(/|$)#', $path, $m ) ) {
		$to = in_array( $m[1], array( 'bitkisel-macunlar', 'epimedyumlu-macun' ), true ) ? reyon_modern_cat_url( 'macun' ) : wc_get_page_permalink( 'shop' );
		wp_safe_redirect( $to, 301 );
		exit;
	}
	// One shop, one author: author archives only expose the admin login name.
	if ( is_author() ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}

/* ---------- Assets ---------- */

/** Quform's CSS/JS (≈50 KB, render-blocking) only where a form is on the page. */
add_action( 'wp_enqueue_scripts', 'reyon_modern_seo_trim_assets', 100 );
function reyon_modern_seo_trim_assets() {
	if ( is_singular() && false !== strpos( (string) get_post_field( 'post_content', get_queried_object_id() ), '[quform' ) ) {
		return;
	}
	foreach ( array( 'quform', 'quform-recaptcha' ) as $h ) {
		wp_dequeue_script( $h );
		wp_dequeue_style( $h );
	}
}

/* ---------- llms.txt ---------- */

add_action( 'init', 'reyon_modern_llms_txt', 1 );
function reyon_modern_llms_txt() {
	$path = (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ); // phpcs:ignore
	if ( '/llms.txt' !== $path ) {
		return;
	}
	add_action( 'wp_loaded', 'reyon_modern_llms_txt_send' );
}

function reyon_modern_llms_txt_send() {
	$out = get_transient( 'reyon_modern_llms' );
	if ( false === $out ) {
		$out  = "# Bitkisel Reyonum\n\n";
		$out .= "> Bitkisel Reyonum, Sidra ve Mysem markalı bitkisel karışımlı macunların satıldığı bir online mağazadır. Ürünler Türkiye içine kargo ile gönderilir, ödeme kapıda nakit veya kartla yapılır.\n\n";
		$out .= "Fiyatlar Türk lirası (TL) ve KDV dahildir; güncel fiyat ve stok için ürün sayfası esas alınır.\n\n";
		$out .= "## Kategoriler\n\n";
		$out .= '- [Tüm ürünler](' . wc_get_page_permalink( 'shop' ) . "): mağaza\n";
		foreach ( reyon_modern_category_defs() as $key => $names ) {
			$copy = reyon_modern_seo_cat_copy();
			$out .= '- [' . $names['tr'] . '](' . reyon_modern_cat_url( $key ) . ')' . ( isset( $copy[ $key ] ) ? ': ' . $copy[ $key ]['desc'] : '' ) . "\n";
		}
		$out     .= "\n## Ürünler\n\n";
		$pids = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'numberposts' => 60, 'orderby' => 'menu_order title', 'order' => 'ASC', 'lang' => 'tr', 'fields' => 'ids' ) );
		foreach ( $pids as $pid ) {
			$p = wc_get_product( $pid );
			if ( ! $p || ! $p->is_visible() ) {
				continue;
			}
			$short = wp_strip_all_tags( (string) get_post_meta( $p->get_id(), 'rank_math_description', true ) );
			$out  .= '- [' . $p->get_name() . '](' . $p->get_permalink() . '): ' . html_entity_decode( wp_strip_all_tags( wc_price( wc_get_price_including_tax( $p ) ) ), ENT_QUOTES, 'UTF-8' ) . ( $p->is_in_stock() ? '' : ' (stokta yok)' ) . ( $short ? '. ' . $short : '' ) . "\n";
		}
		$out  .= "\n## Bilgi\n\n";
		$pages = array( 'hakkimizda', 'iletisim', 'kalite-belgelerimiz', 'siparis-takibi', 'mesafeli-satis-sozlesmesi', 'iptal-iade-kosullari', 'gizlilik-ve-guvenlik-politikasi' );
		foreach ( $pages as $slug ) {
			$pg = get_page_by_path( $slug );
			if ( $pg && 'publish' === $pg->post_status ) {
				$out .= '- [' . get_the_title( $pg ) . '](' . get_permalink( $pg ) . ")\n";
			}
		}
		$out  .= "\n## Blog\n\n";
		$posts = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 30, 'lang' => 'tr' ) );
		foreach ( $posts as $post ) {
			if ( reyon_modern_has_epi( $post->post_title ) ) {
				continue;
			}
			$out .= '- [' . html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ) . '](' . get_permalink( $post ) . ")\n";
		}
		$out .= "\n## Optional\n\n- [English](" . home_url( '/en/' ) . ")\n- [Русский](" . home_url( '/ru/' ) . ")\n- [العربية](" . home_url( '/ar/' ) . ")\n";
		set_transient( 'reyon_modern_llms', $out, 6 * HOUR_IN_SECONDS );
	}
	status_header( 200 );
	header( 'Content-Type: text/markdown; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	echo $out; // phpcs:ignore WordPress.Security.EscapeOutput
	exit;
}

/* Products or posts change → rebuild llms.txt on the next request. */
add_action( 'save_post', 'reyon_modern_llms_flush' );
function reyon_modern_llms_flush() {
	delete_transient( 'reyon_modern_llms' );
	if ( function_exists( 'reyon_modern_clear_page_cache' ) ) {
		reyon_modern_clear_page_cache(); // new CSS/JS/banners must not be served from old cached pages
	}
}

add_filter( 'robots_txt', 'reyon_modern_seo_robots_txt', 20, 2 );
function reyon_modern_seo_robots_txt( $txt, $public ) {
	return $txt . "\n# Site guide in Markdown: " . home_url( '/llms.txt' ) . "\n";
}

/* New plugin version → rebuild Rank Math's cached sitemaps and llms.txt once. */
add_action( 'admin_init', 'reyon_modern_seo_upgrade' );
function reyon_modern_seo_upgrade() {
	if ( get_option( 'reyon_modern_seo_ver' ) === REYON_MODERN_VERSION ) {
		return;
	}
	update_option( 'reyon_modern_seo_ver', REYON_MODERN_VERSION, false );
	delete_transient( 'reyon_modern_llms' );
	if ( class_exists( '\\RankMath\\Sitemap\\Cache' ) && method_exists( '\\RankMath\\Sitemap\\Cache', 'invalidate_storage' ) ) {
		\RankMath\Sitemap\Cache::invalidate_storage();
	}
}

/* Return terms in one clear box at the top of the returns page. */
add_filter( 'the_content', 'reyon_modern_return_summary', 5 );
function reyon_modern_return_summary( $html ) {
	if ( is_page( 'iptal-iade-kosullari' ) && in_the_loop() ) {
		$html = '<div class="sm-note"><p><strong>Kısaca:</strong> Paketi açılmamış ve yeniden satılabilir durumdaki ürünleri, teslim aldığınız günden itibaren <strong>14 gün</strong> içinde iade edebilirsiniz. Açılmış gıda ürünleri sağlık ve hijyen nedeniyle iade alınmaz. İade için bize telefon veya WhatsApp ile ulaşmanız yeterli.</p></div>' . $html;
	}
	return $html;
}

/* Old category terms (now redirected) stay out of the sitemap. */
add_filter( 'rank_math/sitemap/entry', 'reyon_modern_seo_sitemap_terms', 22, 3 );
function reyon_modern_seo_sitemap_terms( $url, $type, $obj ) {
	if ( $url && 'term' === $type && is_object( $obj ) && isset( $obj->slug ) && in_array( $obj->slug, array( 'ana-kategori', 'bitkisel-yaglar', 'bitkisel-macunlar', 'bitkisel-caylar' ), true ) ) {
		return false;
	}
	return $url;
}

/* Products no longer sold (tea, ginger paste, coconut oil…): their old addresses go to the shop. */
add_action( 'template_redirect', 'reyon_modern_gone_products', 20 ); // after WordPress' own old-slug redirect (10)
function reyon_modern_gone_products() {
	if ( ! is_404() ) {
		return;
	}
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore
	// Duplicates retired on bitkiselreyonum.com → the product that replaced them.
	$moved = array(
		'sidra-maximum-power-43g-2'                  => 790,
		'maximum-power-240g-2'                       => 789,
		'sidra-maximum-power-plus-epimedyumlu-macun' => 1174,
		'6-adet-mysem-life-240g-macun-16-servis-unisex-orjinal' => 1547,
		'maximum-power-12gx10-tek-kullanimlik-sachet-macun'     => 1505,
	);
	if ( preg_match( '#^urun/([^/]+)/?$#', $path, $mm ) && isset( $moved[ $mm[1] ] ) && 'publish' === get_post_status( $moved[ $mm[1] ] ) ) {
		wp_safe_redirect( get_permalink( $moved[ $mm[1] ] ), 301 );
		exit;
	}
	if ( preg_match( '#^(?:(en|ru|ar)/)?urun/[^/]+/?$#', $path, $m ) ) {
		$shop = wc_get_page_permalink( 'shop' );
		if ( ! empty( $m[1] ) && function_exists( 'pll_get_post' ) ) {
			$tr = pll_get_post( wc_get_page_id( 'shop' ), $m[1] );
			$shop = $tr ? get_permalink( $tr ) : $shop;
		}
		wp_safe_redirect( $shop, 301 );
		exit;
	}
}
