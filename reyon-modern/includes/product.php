<?php
/**
 * Single product page. The plugin draws the whole page (templates/
 * content-single-product.php): gallery, price, pack tiles that switch without
 * reloading, AJAX add to cart, coupon ribbon, small size, add-ons, description,
 * reviews and related products.
 */
defined( 'ABSPATH' ) || exit;

add_filter( 'wc_get_template_part', 'reyon_modern_single_template', 50, 3 );
function reyon_modern_single_template( $template, $slug, $name ) {
	if ( 'content' === $slug && 'single-product' === $name && reyon_modern_opt( 'enable_design' ) ) {
		return REYON_MODERN_DIR . 'templates/content-single-product.php';
	}
	return $template;
}

/** Image ids of a product: main image first, then the gallery. */
function reyon_modern_image_ids( $p ) {
	$ids = array_filter( array_merge( array( (int) $p->get_image_id() ), array_map( 'intval', $p->get_gallery_image_ids() ) ) );
	return $ids ? array_values( array_unique( $ids ) ) : array();
}

function reyon_modern_gallery_html( $p ) {
	$ids    = reyon_modern_image_ids( $p );
	$slides = '';
	$thumbs = '';
	foreach ( $ids as $i => $id ) {
		// All slides load eagerly: lazy images inside a sideways scroller are only fetched once swiped to (blank flash).
		$slides .= '<figure class="sm-gal__s" data-full="' . esc_url( (string) wp_get_attachment_image_url( $id, 'full' ) ) . '">' . wp_get_attachment_image( $id, 'woocommerce_single', false, array( 'alt' => $p->get_name() . ( $i ? ' ' . ( $i + 1 ) : '' ), 'loading' => $i < 4 ? 'eager' : 'lazy', 'decoding' => 'async', 'fetchpriority' => 0 === $i ? 'high' : 'low', 'sizes' => '(max-width: 849px) 100vw, 600px' ) ) . '</figure>';
		$thumbs .= '<button type="button" data-gi="' . (int) $i . '"' . ( 0 === $i ? ' class="is-on"' : '' ) . ' aria-label="' . esc_attr( ( $i + 1 ) . ' / ' . count( $ids ) ) . '">' . wp_get_attachment_image( $id, 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ) . '</button>';
	}
	if ( ! $slides ) {
		$slides = '<figure class="sm-gal__s">' . wc_placeholder_img( 'woocommerce_single' ) . '</figure>';
	}
	$off = sm_discount_pct( $p );
	return '<div class="sm-gal__main"><div class="sm-gal__track">' . $slides . '</div>'
		. ( $off ? '<span class="sm-gal__off">' . esc_html( reyon_modern_off_label( $off ) ) . '</span>' : '' )
		. ( count( $ids ) > 1 ? '<span class="sm-gal__n"><b>1</b>/' . count( $ids ) . '</span><button type="button" class="sm-gal__nav is-prev" aria-label="‹">‹</button><button type="button" class="sm-gal__nav is-next" aria-label="›">›</button>' : '' )
		. '</div>' . ( count( $ids ) > 1 ? '<div class="sm-gal__thumbs">' . $thumbs . '</div>' : '' );
}

function reyon_modern_price_box( $p ) {
	$off  = sm_discount_pct( $p );
	$unit = '';
	if ( sm_pack( $p ) > 1 ) {
		$unit = sm_t( 'per_unit', array( 'p' => esc_html( reyon_modern_price_text( sm_unit_price( $p ) ) ) ) );
		if ( sm_pack_saving( $p ) > 0 ) {
			$unit .= ' · <b>' . esc_html( sm_t( 'saving', array( 'p' => reyon_modern_price_text( sm_pack_saving( $p ) ) ) ) ) . '</b>';
		}
	}
	return '<div class="sm-pr' . ( $off ? ' is-sale' : '' ) . '">'
		. ( $off ? '<span class="sm-pr__off">' . esc_html( reyon_modern_off_label( $off ) ) . '</span><s>' . reyon_modern_price( $p->get_regular_price() ) . '</s>' : '' )
		. '<strong>' . reyon_modern_price( $p->get_price() ) . '</strong>'
		. ( $unit ? '<span class="sm-pr__unit">' . wp_kses_post( $unit ) . '</span>' : '' )
		. '</div>';
}

/** Data for switching packs in the browser: one entry per pack of the line. */
function reyon_modern_pack_data( $members ) {
	$out = array();
	foreach ( $members as $f ) {
		$out[ $f->get_id() ] = array(
			'url'   => $f->get_permalink(),
			'title' => $f->get_name(),
			'price' => reyon_modern_price_box( $f ),
			'gal'   => reyon_modern_gallery_html( $f ),
			'p'     => (float) $f->get_price(),
			'buy'   => $f->is_purchasable() && $f->is_in_stock(),
			'doc'   => wp_strip_all_tags( $f->get_name() ) . ' – ' . get_bloginfo( 'name' ),
		);
	}
	return $out;
}

/** Pack tiles: single, 3, 6, box of 10. */
function reyon_modern_pack_tiles( $product, $members ) {
	if ( count( $members ) < 2 ) {
		return '';
	}
	$best = null;
	foreach ( $members as $f ) {
		if ( sm_pack( $f ) > 1 && sm_pack_saving( $f ) > 0 && ( ! $best || sm_unit_price( $f ) < sm_unit_price( $best ) ) ) {
			$best = $f;
		}
	}
	$html = '<div class="sm-packs"><h2>' . esc_html( sm_t( 'choose_pack' ) ) . '</h2><div class="sm-packs__list" role="radiogroup" aria-label="' . esc_attr( sm_t( 'choose_pack' ) ) . '">';
	foreach ( $members as $f ) {
		$on  = $f->get_id() === $product->get_id();
		$sv  = sm_pack_saving( $f );
		$html .= sprintf(
			'<a class="sm-pack%1$s" role="radio" aria-checked="%2$s" href="%3$s" data-pack="%4$d">%5$s%6$s<span class="sm-pack__nm">%7$s</span><strong class="sm-pack__pr">%8$s</strong><span class="sm-pack__sub">%9$s</span></a>',
			( $best && $best->get_id() === $f->get_id() ? ' is-best' : '' ) . ( 4 === sm_pack( $f ) ? ' is-pop' : '' ),
			$on ? 'true' : 'false',
			esc_url( $f->get_permalink() ),
			$f->get_id(),
			$best && $best->get_id() === $f->get_id() ? '<span class="sm-pack__best">' . esc_html( sm_t( 'best_value' ) ) . '</span>' : ( 4 === sm_pack( $f ) && $sv > 0 ? '<span class="sm-pack__best is-pop">' . esc_html( sm_t( 'popular' ) ) . '</span>' : '' ),
			$f->get_image( 'thumbnail', array( 'alt' => '', 'loading' => 'lazy' ) ),
			esc_html( sm_pack_label( $f ) ),
			reyon_modern_price( $f->get_price(), true ),
			$sv > 0 ? '<b>' . esc_html( sm_t( 'saving', array( 'p' => reyon_modern_price_text( $sv ) ) ) ) . '</b>' : esc_html( sm_t( 'per_unit', array( 'p' => reyon_modern_price_text( sm_unit_price( $f ) ) ) ) )
		);
	}
	return $html . '</div></div>';
}

/** Small size of the same blend (43 g) and add-ons bought with it. */
function reyon_modern_pdp_extras( $product ) {
	if ( ! reyon_modern_opt( 'enable_upsell' ) ) {
		return '';
	}
	$html  = '';
	$small = sm_trial_products( $product );
	if ( $small ) {
		$html .= '<div class="sm-xs"><h2>' . esc_html( sm_t( 'try_t' ) ) . '</h2><p>' . esc_html( sm_t( 'try_s' ) ) . '</p><div class="sm-mini-list">';
		foreach ( $small as $t ) {
			$html .= reyon_modern_mini_item( $t );
		}
		$html .= '</div></div>';
	}
	$addons = reyon_modern_addons_for( array( sm_family( $product ) ), 3, array_map( function ( $x ) { return $x->get_id(); }, $small ) );
	if ( $addons ) {
		$html .= '<div class="sm-xs sm-xs--with"><h2>' . esc_html( sm_t( 'addon_t' ) ) . '</h2><p>' . esc_html( sm_t( 'addon_s' ) ) . '</p><div class="sm-mini-list">';
		foreach ( $addons as $a ) {
			// Add-on-only items go into the cart together with the pack chosen on this page.
			$html .= reyon_modern_mini_item( $a, '', sm_is_addon_only( $a ) && ! sm_is_addon_only( $product ) ? -1 : 0 );
		}
		$html .= '</div></div>';
	}
	return $html;
}

/**
 * Low-priced add-ons from other lines (single sticks, 43 g).
 *
 * @param string[] $exclude_fams lines already in view/cart
 * @param int[]    $exclude_ids
 */
function reyon_modern_addons_for( $exclude_fams, $n, $exclude_ids = array() ) {
	$out = array();
	foreach ( array( 'maxstick', 'redstick', 'max43', 'mor43', 'mysem43' ) as $fam ) {
		if ( in_array( $fam, $exclude_fams, true ) ) {
			continue;
		}
		$m = sm_family_members( $fam );
		if ( $m && ! in_array( $m[0]->get_id(), $exclude_ids, true ) ) {
			$out[] = $m[0];
		}
		if ( count( $out ) >= $n ) {
			break;
		}
	}
	return $out;
}

/**
 * @param int $with_main product id to add together with (-1: the pack selected on the page)
 */
function reyon_modern_mini_item( $p, $why = '', $with_main = 0 ) {
	$button = $with_main
		? '<button type="button" class="sm-mini__add" data-with="' . (int) $with_main . ':' . (int) $p->get_id() . '">+ ' . esc_html( sm_t( 'add_with' ) ) . '</button>'
		: '<button type="button" class="sm-mini__add" data-quick="' . (int) $p->get_id() . '">+ ' . esc_html( sm_t( 'add' ) ) . '</button>';
	return sprintf(
		'<div class="sm-mini" data-pid="%1$d"><a href="%7$s">%2$s</a><span class="sm-mini__nm"><a href="%7$s">%3$s</a>%4$s<span class="sm-mini__pr">%5$s</span></span>%6$s</div>',
		$p->get_id(),
		$p->get_image( 'thumbnail', array( 'alt' => '', 'loading' => 'lazy' ) ),
		esc_html( $p->get_name() ),
		$why ? '<span class="sm-shipok">' . esc_html( $why ) . '</span>' : '',
		reyon_modern_price( $p->get_price() ),
		$button,
		esc_url( $p->get_permalink() )
	);
}

/** Coupon ribbon under the price. */
function reyon_modern_pdp_coupon() {
	$c = reyon_modern_best_campaign();
	if ( ! $c ) {
		return '';
	}
	$cond = $c['min'] > 0 ? sm_t( 'cp_min', array( 'min' => reyon_modern_price_text( $c['min'] ) ) ) : '';
	return '<div class="sm-ribbon">' . reyon_modern_icon( 'ticket' ) . '<span><b>' . esc_html( reyon_modern_campaign_label( $c ) . ': ' . sm_t( 'cp_off', array( 'amt' => reyon_modern_price_text( $c['amount'] ) ) ) ) . '</b>' . ( $cond ? ' <small>' . esc_html( $cond ) . '</small>' : '' ) . '</span><em>' . esc_html( sm_t( 'cp_in_cart' ) ) . '</em></div>';
}

/* Sticky buy bar on phones. */
add_action( 'wp_footer', 'reyon_modern_sticky_buy', 4 );
function reyon_modern_sticky_buy() {
	if ( ! reyon_modern_opt( 'enable_design' ) || ! is_product() ) {
		return;
	}
	$product = wc_get_product( get_queried_object_id() );
	if ( ! $product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
		return;
	}
	printf(
		'<div class="sm-stickybuy"><span data-f="sticky">%s</span><button type="button" class="sm-btn sm-btn--gold" data-sticky-add>%s</button></div>',
		reyon_modern_price_box( $product ), // phpcs:ignore
		esc_html( sm_t( 'add' ) )
	);
}

/* No product meta (SKU, categories) and no sale flash; the page has its own. */
add_action( 'init', 'reyon_modern_tidy_single' );
function reyon_modern_tidy_single() {
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
	remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
}

/** Reviews list and form (WooCommerce saves the star rating from the form's "rating" field). */
function reyon_modern_reviews_html( $product ) {
	$list = get_comments( array( 'post_id' => $product->get_id(), 'status' => 'approve', 'type' => 'review', 'number' => 20 ) );
	if ( ! $list ) {
		$list = get_comments( array( 'post_id' => $product->get_id(), 'status' => 'approve', 'number' => 20 ) );
	}
	$avg  = (float) $product->get_average_rating();
	$html = '<div class="sm-rv__head"><h2>' . esc_html( sm_t( 'reviews_t' ) ) . '</h2>';
	if ( $avg > 0 ) {
		$html .= '<span class="sm-rv__avg"><b>' . esc_html( number_format_i18n( $avg, 1 ) ) . '</b><span class="sm-stars"><i aria-hidden="true"><span style="width:' . esc_attr( $avg / 5 * 100 ) . '%"></span></i></span><small>' . esc_html( sm_t( 'reviews_n', array( 'n' => count( $list ) ) ) ) . '</small></span>';
	}
	$html .= '</div><div class="sm-rv__list">';
	foreach ( $list as $c ) {
		$r     = (int) get_comment_meta( $c->comment_ID, 'rating', true );
		$name  = $c->comment_author ? $c->comment_author : '—';
		$short = mb_substr( $name, 0, 1 ) . str_repeat( '*', max( 2, min( 5, mb_strlen( $name ) - 1 ) ) );
		$html .= '<article class="sm-rv"><div class="sm-rv__meta">' . ( $r ? '<span class="sm-stars"><i aria-hidden="true"><span style="width:' . esc_attr( $r * 20 ) . '%"></span></i></span>' : '' ) . '<b>' . esc_html( $short ) . '</b><time>' . esc_html( get_comment_date( 'j F Y', $c ) ) . '</time></div><p>' . esc_html( wp_strip_all_tags( $c->comment_content ) ) . '</p></article>';
	}
	if ( ! $list ) {
		$html .= '<p class="sm-rv__none">' . esc_html( sm_t( 'reviews_none' ) ) . '</p>';
	}
	$html .= '</div>';
	if ( comments_open( $product->get_id() ) ) {
		ob_start();
		comment_form(
			array(
				'title_reply'          => sm_t( 'review_write' ),
				'title_reply_before'   => '<h3 id="reply-title" class="comment-reply-title">',
				'title_reply_after'    => '</h3>',
				'label_submit'         => sm_t( 'review_send' ),
				'comment_notes_before' => '',
				'logged_in_as'         => '',
				'comment_field'        => '<p class="comment-form-rating"><label for="rating">' . esc_html( sm_t( 'review_rate' ) ) . '</label><select name="rating" id="rating" required><option value="">—</option><option value="5">5</option><option value="4">4</option><option value="3">3</option><option value="2">2</option><option value="1">1</option></select></p><p class="comment-form-comment"><label for="comment">' . esc_html( sm_t( 'review_text' ) ) . '</label><textarea id="comment" name="comment" rows="4" required></textarea></p>',
			),
			$product->get_id()
		);
		$html .= '<details class="sm-rv__form"><summary>' . esc_html( sm_t( 'review_write' ) ) . '</summary>' . ob_get_clean() . '</details>';
	}
	return $html;
}
