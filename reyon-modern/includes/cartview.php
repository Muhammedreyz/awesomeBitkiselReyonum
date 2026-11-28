<?php
/**
 * One cart view used in two places:
 * - the side drawer that opens on every page when something is added (no page change),
 * - the cart page itself (WooCommerce's cart templates are replaced by it).
 *
 * Both are WooCommerce cart fragments, so every change made through AJAX
 * (quantity, remove, pack upgrade, add-on, coupon) redraws them in place.
 */
defined( 'ABSPATH' ) || exit;

/** Cart money in one place: subtotal, discounts, estimated shipping, total (all incl. tax). */
function reyon_modern_cart_money() {
	$cart = WC()->cart;
	$sub  = (float) $cart->get_subtotal() + (float) $cart->get_subtotal_tax();
	$disc = (float) $cart->get_discount_total() + (float) $cart->get_discount_tax();
	$free = reyon_modern_free_shipping_min();
	$fee  = reyon_modern_flat_fee();
	$base = max( 0, $sub - $disc );
	$ship = ( $free > 0 && $base >= $free ) ? 0.0 : (float) $fee;
	$cod  = reyon_modern_cod_selected() ? reyon_modern_cod_fee( $base + $ship ) : 0.0;
	return array(
		'cod'   => $cod,
		'sub'   => $sub,
		'disc'  => $disc,
		'ship'  => $ship,
		'free'  => $free,
		'left'  => $free > 0 ? max( 0, $free - $base ) : 0,
		'total' => $base + $ship + $cod,
		'count' => $cart->get_cart_contents_count(),
	);
}

/** Visible, in-stock products of the current language (ids cached for an hour). */
function reyon_modern_pool() {
	$key = 'reyon_modern_pool_' . reyon_modern_lang();
	$ids = get_transient( $key );
	if ( false === $ids ) {
		$ids = wc_get_products( array( 'status' => 'publish', 'limit' => 60, 'visibility' => 'catalog', 'stock_status' => 'instock', 'orderby' => 'popularity', 'order' => 'DESC', 'return' => 'ids' ) );
		set_transient( $key, $ids, HOUR_IN_SECONDS );
	}
	return array_filter( array_map( 'wc_get_product', (array) $ids ) );
}

/** Suggestions for a cart: items that close the free-shipping gap, then add-ons. */
function reyon_modern_cart_suggestions( $n = 6 ) {
	list( $fams, $ids ) = reyon_modern_cart_lines();
	$m   = reyon_modern_cart_money();
	$out = array();
	if ( $m['left'] > 0 ) {
		$tmap   = reyon_modern_trial_families();
		$near   = $fams;
		foreach ( $fams as $f ) {
			$near = array_merge( $near, isset( $tmap[ $f ] ) ? $tmap[ $f ] : array() );
		}
		$pool = array_filter( reyon_modern_pool(), function ( $p ) use ( $m, $ids ) { return (float) $p->get_price() >= $m['left'] && ! in_array( $p->get_id(), $ids, true ); } );
		usort(
			$pool,
			function ( $a, $b ) use ( $near ) {
				$ra = in_array( sm_family( $a ), $near, true );
				$rb = in_array( sm_family( $b ), $near, true );
				return ( $rb <=> $ra ) ?: ( (float) $a->get_price() <=> (float) $b->get_price() );
			}
		);
		foreach ( array_slice( $pool, 0, 3 ) as $p ) {
			$out[ $p->get_id() ] = array( $p, sm_t( 'gap_why' ) );
		}
	}
	foreach ( reyon_modern_addons_for( $fams, 6, $ids ) as $p ) {
		if ( ! isset( $out[ $p->get_id() ] ) ) {
			$out[ $p->get_id() ] = array( $p, '' );
		}
	}
	return array_slice( array_values( $out ), 0, $n );
}

function reyon_modern_reco_card( $p, $why = '' ) {
	return sprintf(
		'<div class="sm-rc" data-pid="%1$d"><a href="%2$s" class="sm-rc__img">%3$s</a><span class="sm-rc__nm">%4$s</span><span class="sm-rc__pr">%5$s</span>%6$s<button type="button" class="sm-rc__add" data-quick="%1$d" aria-label="%7$s">+</button></div>',
		$p->get_id(),
		esc_url( $p->get_permalink() ),
		$p->get_image( 'woocommerce_thumbnail', array( 'alt' => $p->get_name(), 'loading' => 'lazy' ) ),
		esc_html( $p->get_name() ),
		reyon_modern_price( $p->get_price() ),
		$why ? '<span class="sm-rc__why">' . esc_html( $why ) . '</span>' : '',
		esc_attr( sm_t( 'add' ) . ': ' . $p->get_name() )
	);
}

function reyon_modern_shipbar( $m ) {
	if ( $m['free'] <= 0 ) {
		return '';
	}
	$pct = $m['left'] > 0 ? max( 4, min( 100, 100 - ( $m['left'] / $m['free'] ) * 100 ) ) : 100;
	$txt = $m['left'] > 0
		? sm_t( 'sheet_left', array( 'left' => esc_html( reyon_modern_price_text( $m['left'], false ) ) ) )
		: sm_t( 'sheet_free' );
	return '<div class="sm-shipbar' . ( $m['left'] > 0 ? '' : ' is-free' ) . '">' . reyon_modern_icon( 'truck' ) . '<div><span>' . wp_kses_post( $txt ) . '</span><i><b style="width:' . esc_attr( round( $pct ) ) . '%"></b></i></div></div>';
}

function reyon_modern_cart_line( $key, $item ) {
	$p     = $item['data'];
	$qty   = (int) $item['quantity'];
	$link  = $p->get_permalink( $item );
	$line  = (float) $item['line_subtotal'] + (float) $item['line_subtotal_tax'];
	$reg   = (float) $p->get_regular_price() * $qty;
	$extra = '';
	if ( reyon_modern_opt( 'enable_upsell' ) ) {
		if ( sm_pack( $p ) > 1 ) {
			$extra = '<span class="sm-ln__unit">' . esc_html( sm_t( 'per_unit', array( 'p' => reyon_modern_price_text( sm_unit_price( $p ) ) ) ) ) . '</span>';
		}
		$up = sm_pack( $p ) === 1 ? sm_upsell_pack( $p, $qty ) : null;
		if ( $up ) {
			$extra .= sprintf(
				'<button type="button" class="sm-ln__up" data-swap="%s:%d">%s<span>%s</span></button>',
				esc_attr( $key ),
				$up->get_id(),
				reyon_modern_icon( 'arrow' ),
				wp_kses_post( sm_t( 'upsell_short', array( 'pack' => esc_html( sm_pack_word( $up ) ), 's' => esc_html( reyon_modern_price_text( sm_pack_saving( $up ) ) ) ) ) )
			);
		}
	}
	$down = '';
	$small = reyon_modern_opt( 'enable_upsell' ) ? sm_downsell_pack( $p ) : null;
	if ( $small ) {
		$down = wp_json_encode(
			array(
				'key'  => $key,
				'to'   => $small->get_id(),
				'text' => sm_pack( $small ) > 1
					? sm_t( 'down_s', array( 'pack' => sm_pack_label( $small ), 'p' => reyon_modern_price_text( $small->get_price() ), 'u' => reyon_modern_price_text( sm_unit_price( $small ) ) ) )
					: sm_pack_label( $small ) . ': ' . reyon_modern_price_text( $small->get_price() ),
				'keep' => sm_t( 'down_keep', array( 'pack' => sm_pack_label( $small ) ) ),
			)
		);
	}
	return sprintf(
		'<div class="sm-ln" data-key="%1$s"><a class="sm-ln__img" href="%2$s">%3$s</a><div class="sm-ln__body"><a class="sm-ln__nm" href="%2$s">%4$s</a>%5$s<div class="sm-ln__row"><div class="sm-qty"><button type="button" data-line="%1$s" data-q="%6$d" aria-label="−">%7$s</button><output>%8$d</output><button type="button" data-line="%1$s" data-q="%9$d" aria-label="+">+</button></div><span class="sm-ln__pr">%10$s<strong>%11$s</strong></span></div></div><button type="button" class="sm-ln__rm" data-line="%1$s" data-q="0" %12$s aria-label="%13$s">%14$s</button></div>',
		esc_attr( $key ),
		esc_url( $link ),
		$p->get_image( 'woocommerce_thumbnail', array( 'alt' => $p->get_name(), 'loading' => 'lazy' ) ),
		esc_html( $p->get_name() ),
		$extra,
		$qty - 1,
		$qty > 1 ? '−' : reyon_modern_icon( 'trash' ),
		$qty,
		$qty + 1,
		$p->is_on_sale() && $reg > $line ? '<s>' . reyon_modern_price( $reg ) . '</s>' : '',
		reyon_modern_price( $line ),
		$down ? 'data-down="' . esc_attr( $down ) . '"' : '',
		esc_attr( sm_t( 'remove' ) ),
		reyon_modern_icon( 'x' )
	);
}

function reyon_modern_cart_summary( $m ) {
	$rows = '<div class="sm-sum__r"><span>' . esc_html( sm_t( 'products' ) ) . '</span><span>' . reyon_modern_price( $m['sub'] ) . '</span></div>';
	foreach ( WC()->cart->get_applied_coupons() as $code ) {
		$amt   = WC()->cart->get_coupon_discount_amount( $code, false );
		$rows .= '<div class="sm-sum__r is-disc"><span>' . esc_html( sm_t( 'coupon' ) ) . ' <code>' . esc_html( strtoupper( $code ) ) . '</code> <button type="button" data-coupon-off="' . esc_attr( $code ) . '" aria-label="' . esc_attr( sm_t( 'remove' ) ) . '">' . reyon_modern_icon( 'x' ) . '</button></span><span>−' . reyon_modern_price( $amt ) . '</span></div>';
	}
	$rows .= '<div class="sm-sum__r"><span>' . esc_html( sm_t( 'shipping' ) ) . '</span><span>' . ( $m['ship'] > 0 ? reyon_modern_price( $m['ship'] ) : '<b class="sm-free">' . esc_html( sm_t( 'free' ) ) . '</b>' ) . '</span></div>';
	if ( $m['cod'] > 0 ) {
		$rows .= '<div class="sm-sum__r"><span>' . esc_html( sm_t( 'cod_fee' ) ) . '</span><span>' . reyon_modern_price( $m['cod'] ) . '</span></div>';
	}
	$rows .= '<div class="sm-sum__r is-total"><span>' . esc_html( sm_t( 'total' ) ) . '</span><strong>' . reyon_modern_price( $m['total'] ) . '</strong></div>';
	return '<div class="sm-sum">' . $rows . '</div>';
}

/** Coupon code box (for codes the shop gives out elsewhere). */
function reyon_modern_coupon_form() {
	if ( ! wc_coupons_enabled() ) {
		return '';
	}
	return '<details class="sm-cform"><summary>' . esc_html( sm_t( 'cp_have' ) ) . '</summary><form data-coupon-form><input type="text" name="coupon" autocomplete="off" autocapitalize="characters" placeholder="' . esc_attr( sm_t( 'cp_code' ) ) . '" aria-label="' . esc_attr( sm_t( 'cp_code' ) ) . '"><button type="submit">' . esc_html( sm_t( 'cp_apply' ) ) . '</button></form></details>';
}

/**
 * @param string $ctx "drawer" or "page"
 */
function reyon_modern_cart_view( $ctx = 'drawer' ) {
	$cart = WC()->cart;
	if ( ! $cart ) {
		return '<div class="sm-cv sm-cv--' . esc_attr( $ctx ) . '"></div>';
	}
	$m    = reyon_modern_cart_money();
	$head = '';
	if ( 'drawer' === $ctx ) {
		$head = '<div class="sm-cv__head"><h2>' . esc_html( sm_t( 'cart_t' ) ) . ( $m['count'] ? ' <small>' . esc_html( sm_t( 'items', array( 'n' => $m['count'] ) ) ) . '</small>' : '' ) . '</h2><button type="button" class="sm-cv__x" data-drawer-close aria-label="' . esc_attr( sm_t( 'close' ) ) . '">' . reyon_modern_icon( 'x' ) . '</button></div>';
	}
	if ( $cart->is_empty() ) {
		$picks = array_slice( reyon_modern_pool(), 0, 4 );
		$html  = '<div class="sm-cv__empty">' . reyon_modern_icon( 'cart' ) . '<strong>' . esc_html( sm_t( 'empty_t' ) ) . '</strong><span>' . esc_html( sm_t( 'empty_s' ) ) . '</span><a class="sm-btn sm-btn--gold" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html( sm_t( 'empty_c' ) ) . '</a></div>';
		if ( $picks ) {
			$html .= '<div class="sm-cv__recos"><h3>' . esc_html( sm_t( 'best' ) ) . '</h3><div class="sm-rcs">';
			foreach ( $picks as $p ) {
				$html .= reyon_modern_reco_card( $p );
			}
			$html .= '</div></div>';
		}
		return '<div class="sm-cv sm-cv--' . esc_attr( $ctx ) . ' is-empty">' . $head . '<div class="sm-cv__scroll">' . $html . '</div></div>';
	}

	$lines = '';
	foreach ( $cart->get_cart() as $key => $item ) {
		if ( ! empty( $item['data'] ) && $item['quantity'] > 0 ) {
			$lines .= reyon_modern_cart_line( $key, $item );
		}
	}
	$warn = reyon_modern_cart_has_main() ? '' : '<div class="sm-cv__warn" role="alert">' . esc_html( sm_t( 'addon_cart_err' ) ) . '</div>';
	$recos = '';
	if ( reyon_modern_opt( 'enable_upsell' ) ) {
		$sug = reyon_modern_cart_suggestions( 'page' === $ctx ? 8 : 6 );
		if ( $sug ) {
			$recos = '<div class="sm-cv__recos"><h3>' . esc_html( sm_t( 'addons_t' ) ) . '</h3><div class="sm-rcs">';
			foreach ( $sug as $s ) {
				$recos .= reyon_modern_reco_card( $s[0], $s[1] );
			}
			$recos .= '</div></div>';
		}
	}
	$tickets  = reyon_modern_coupon_tickets( $m['sub'] );
	$reward   = reyon_modern_reward_promo( $m['sub'] );
	$checkout = '<a class="sm-btn sm-btn--gold sm-cv__go" href="' . esc_url( wc_get_checkout_url() ) . '"' . ( $warn ? ' aria-disabled="true"' : '' ) . '>' . esc_html( sm_t( 'complete' ) ) . reyon_modern_icon( 'arrow' ) . '</a>';

	if ( 'drawer' === $ctx ) {
		return '<div class="sm-cv sm-cv--drawer">' . $head
			. '<div class="sm-cv__scroll">' . reyon_modern_shipbar( $m ) . $warn . '<div class="sm-lns">' . $lines . '</div>' . $reward . $tickets . $recos . '</div>'
			. '<div class="sm-cv__foot">' . reyon_modern_cart_summary( $m ) . '<div class="sm-cv__btns"><a class="sm-btn sm-btn--line" href="' . esc_url( wc_get_cart_url() ) . '">' . esc_html( sm_t( 'go_cart' ) ) . '</a>' . $checkout . '</div></div></div>';
	}
	return '<div class="sm-cv sm-cv--page">'
		. '<div class="sm-cv__main"><h1 class="sm-cv__title">' . esc_html( sm_t( 'cart_t' ) ) . ' <small>' . esc_html( sm_t( 'items', array( 'n' => $m['count'] ) ) ) . '</small></h1>' . reyon_modern_shipbar( $m ) . $warn . '<div class="sm-lns sd-card">' . $lines . '</div>' . $recos . '</div>'
		. '<aside class="sm-cv__side"><div class="sd-card"><h2>' . esc_html( sm_t( 'summary' ) ) . '</h2>' . reyon_modern_cart_summary( $m ) . $checkout . $reward . '</div>' . $tickets . reyon_modern_coupon_form() . '</aside>'
		. '<div class="sm-cv__bar"><span><small>' . esc_html( sm_t( 'total' ) ) . '</small><strong>' . reyon_modern_price( $m['total'] ) . '</strong></span>' . $checkout . '</div>'
		. '</div>';
}

/* The cart page uses the same view (WooCommerce's cart and empty-cart templates are swapped). */
add_filter( 'wc_get_template', 'reyon_modern_cart_templates', 20, 2 );
function reyon_modern_cart_templates( $template, $name ) {
	if ( in_array( $name, array( 'cart/cart.php', 'cart/cart-empty.php' ), true ) && reyon_modern_opt( 'enable_design' ) ) {
		return REYON_MODERN_DIR . 'templates/cart-page.php';
	}
	return $template;
}

/* Drawer markup on every storefront page except cart and checkout. */
add_action( 'wp_footer', 'reyon_modern_drawer', 6 );
function reyon_modern_drawer() {
	if ( ! reyon_modern_opt( 'enable_design' ) || is_cart() || is_checkout() || ! WC()->cart ) {
		return;
	}
	echo '<div class="sm-drawer" aria-hidden="true"><div class="sm-drawer__bg" data-drawer-close></div><div class="sm-drawer__panel" role="dialog" aria-modal="true" aria-label="' . esc_attr( sm_t( 'cart_t' ) ) . '">' . reyon_modern_cart_view( 'drawer' ) . '</div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts
}

add_filter( 'woocommerce_add_to_cart_fragments', 'reyon_modern_cart_view_fragments', 20 );
function reyon_modern_cart_view_fragments( $fragments ) {
	if ( ! reyon_modern_opt( 'enable_design' ) ) {
		return $fragments;
	}
	$ctx = isset( $_REQUEST['sm_ctx'] ) ? sanitize_key( $_REQUEST['sm_ctx'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( 'page' === $ctx ) {
		WC()->cart->calculate_totals();
		$fragments['div.sm-cv--page'] = reyon_modern_cart_view( 'page' );
	} elseif ( 'checkout' !== $ctx ) {
		$fragments['div.sm-cv--drawer'] = reyon_modern_cart_view( 'drawer' );
	}
	return $fragments;
}
