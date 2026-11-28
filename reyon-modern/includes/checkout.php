<?php
/**
 * Checkout: step indicator, field order and keyboards, reassurance and a
 * one-tap order bump, coupon tickets. Province/district fields stay with the
 * Intense il/ilçe plugin; the Panthera cargo sync reads them.
 */
defined( 'ABSPATH' ) || exit;

add_filter( 'woocommerce_checkout_fields', 'reyon_modern_checkout_fields', 9999 );
function reyon_modern_checkout_fields( $fields ) {
	if ( ! reyon_modern_opt( 'enable_checkout' ) || empty( $fields['billing'] ) ) {
		return $fields;
	}
	$b = &$fields['billing'];
	if ( isset( $b['billing_phone'] ) ) {
		$b['billing_phone']['priority']          = 22;
		$b['billing_phone']['type']              = 'tel';
		$b['billing_phone']['placeholder']       = '05XX XXX XX XX';
		$b['billing_phone']['description']       = sm_t( 'phone_hint' );
		$b['billing_phone']['custom_attributes'] = array_merge( isset( $b['billing_phone']['custom_attributes'] ) ? (array) $b['billing_phone']['custom_attributes'] : array(), array( 'inputmode' => 'tel', 'autocomplete' => 'tel', 'dir' => 'ltr' ) );
	}
	if ( isset( $b['billing_email'] ) ) {
		// Phone is how the courier reaches the customer; e-mail is optional (order summary only).
		$b['billing_email']['required']          = false;
		$b['billing_email']['label']             = trim( preg_replace( '/\s*\([^)]*\)\s*$/u', '', sm_t( 'email' ) ) ); // WooCommerce adds "(optional)" itself
		$b['billing_email']['priority']          = 24;
		$b['billing_email']['custom_attributes'] = array_merge( isset( $b['billing_email']['custom_attributes'] ) ? (array) $b['billing_email']['custom_attributes'] : array(), array( 'inputmode' => 'email', 'autocomplete' => 'email', 'dir' => 'ltr' ) );
	}
	if ( isset( $b['billing_address_1'] ) ) {
		$b['billing_address_1']['placeholder'] = sm_t( 'address_ph' );
	}
	unset( $b );
	// Turkish pages sell to Turkey: the country stays (Turkey) but is not shown.
	if ( reyon_modern_is_tr() ) {
		foreach ( array( 'billing', 'shipping' ) as $g ) {
			if ( isset( $fields[ $g ][ $g . '_country' ] ) ) {
				$fields[ $g ][ $g . '_country' ]['class'][] = 'sm-hide-field';
			}
		}
	}
	// District select from the il/ilçe plugin: after the province, before the street.
	foreach ( array( 'billing', 'shipping' ) as $g ) {
		if ( isset( $fields[ $g ][ $g . '_ilce' ] ) ) {
			$fields[ $g ][ $g . '_ilce' ]['priority'] = 65;
		}
	}
	return $fields;
}

add_action( 'woocommerce_before_checkout_form', 'reyon_modern_checkout_steps', 5 );
function reyon_modern_checkout_steps() {
	if ( ! reyon_modern_opt( 'enable_checkout' ) ) {
		return;
	}
	printf(
		'<nav class="sm-steps" aria-label="%1$s"><ol><li class="is-done"><span class="sm-steps__n">%2$s</span><a href="%3$s">%4$s</a></li><li class="is-cur" aria-current="step"><span class="sm-steps__n">2</span>%1$s</li><li><span class="sm-steps__n">3</span>%5$s</li></ol></nav>',
		esc_html( sm_t( 'st_del' ) ),
		reyon_modern_icon( 'check' ), // phpcs:ignore
		esc_url( wc_get_cart_url() ),
		esc_html( sm_t( 'st_cart' ) ),
		esc_html( sm_t( 'st_ok' ) )
	);
}

add_action( 'woocommerce_review_order_before_payment', 'reyon_modern_order_bump', 5 );
/**
 * Single-serve sticks next to the order, each with a quantity stepper.
 * The stick of the line in the cart comes first.
 */
function reyon_modern_order_bump() {
	echo reyon_modern_order_bump_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts
}

/* Redrawn with the order review, so quantities stay in step with the cart. */
add_filter( 'woocommerce_update_order_review_fragments', 'reyon_modern_order_bump_fragment' );
function reyon_modern_order_bump_fragment( $fragments ) {
	$fragments['.sm-obump'] = reyon_modern_order_bump_html();
	if ( '' === $fragments['.sm-obump'] ) {
		$fragments['.sm-obump'] = '<div class="sm-obump" hidden></div>';
	}
	return $fragments;
}

function reyon_modern_order_bump_html() {
	if ( ! reyon_modern_opt( 'enable_upsell' ) || ! WC()->cart || WC()->cart->is_empty() || ! reyon_modern_cart_has_main() ) {
		return '';
	}
	$first = null;
	foreach ( WC()->cart->get_cart() as $item ) {
		if ( ! sm_is_addon_only( $item['product_id'] ) ) {
			$first = $item;
			break;
		}
	}
	$fams = array( 'plusstick', 'maxstick', 'redstick', 'mysemplusstick' );
	$lead = $first ? reyon_modern_bump_family( sm_family( $first['product_id'] ) ) : '';
	if ( in_array( $lead, $fams, true ) ) {
		$fams = array_values( array_unique( array_merge( array( $lead ), $fams ) ) );
	}
	$rows = '';
	foreach ( $fams as $fam ) {
		$p = reyon_modern_first( $fam, 1 );
		if ( ! $p || ! $p->is_purchasable() || ! $p->is_in_stock() ) {
			continue;
		}
		$key = reyon_modern_find_cart_key( $p->get_id() );
		$qty = $key ? (int) WC()->cart->get_cart_item( $key )['quantity'] : 0;
		$pid = $p->get_id();
		$ctl = $qty > 0
			? sprintf( '<span class="sm-ob__step"><button type="button" data-bump-pid="%1$d" data-qty="%2$d" aria-label="%5$s">−</button><b>%3$d</b><button type="button" data-bump-pid="%1$d" data-qty="%4$d" aria-label="%6$s">+</button></span>', $pid, $qty - 1, $qty, min( 99, $qty + 1 ), esc_attr( sm_t( 'bump_less' ) ), esc_attr( sm_t( 'bump_more' ) ) )
			: sprintf( '<button type="button" class="sm-ob__add" data-bump-pid="%1$d" data-qty="1">+ %2$s</button>', $pid, esc_html( sm_t( 'bump_add' ) ) );
		$rows .= sprintf(
			'<li class="sm-ob%1$s">%2$s<span class="sm-ob__t"><strong>%3$s</strong><span>%4$s</span></span>%5$s</li>',
			$qty > 0 ? ' is-on' : '',
			$p->get_image( 'thumbnail', array( 'alt' => '' ) ),
			esc_html( $p->get_name() ),
			esc_html( sm_t( 'bump_each', array( 'p' => reyon_modern_price_text( $p->get_price(), false ) ) ) ),
			$ctl
		);
	}
	return $rows ? '<div class="sm-obump"><div class="sm-obump__h">' . reyon_modern_icon( 'gift' ) . '<span>' . esc_html( sm_t( 'bump_h' ) ) . '</span></div><ul>' . $rows . '</ul></div>' : '';
}

/* Coupon tickets and the next-order reward above the payment methods (redrawn with the order review). */
add_action( 'woocommerce_review_order_before_payment', 'reyon_modern_checkout_coupons', 3 );
function reyon_modern_checkout_coupons() {
	if ( ! WC()->cart || WC()->cart->is_empty() ) {
		return;
	}
	$m       = reyon_modern_cart_money();
	$tickets = reyon_modern_coupon_tickets( $m['sub'] );
	if ( $tickets ) {
		$open    = WC()->cart->get_applied_coupons() ? ' open' : '';
		$best    = reyon_modern_best_campaign();
		$tickets = '<details class="sm-cpfold"' . $open . '><summary>' . reyon_modern_icon( 'ticket' ) . '<span>' . esc_html( $open ? sm_t( 'cp_title' ) : sm_t( 'cp_use', array( 'amt' => reyon_modern_price_text( $best ? $best['amount'] : 0 ) ) ) ) . '</span></summary>' . $tickets . '</details>';
	}
	echo $tickets . reyon_modern_reward_promo( $m['sub'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts
}

add_action( 'woocommerce_review_order_before_payment', 'reyon_modern_checkout_assurance', 8 );
function reyon_modern_checkout_assurance() {
	if ( ! reyon_modern_opt( 'enable_checkout' ) ) {
		return;
	}
	$free  = reyon_modern_free_shipping_min();
	$lines = array( array( 'cash', sm_t( 'd1s' ) ) );
	if ( $free > 0 ) {
		$lines[] = array( 'truck', sm_t( 'd2s', array( 'free' => reyon_modern_price_text( $free ) ) ) );
	}
	$lines[] = array( 'phone', sm_t( 'sup_t' ) . ': ' . reyon_modern_opt( 'phone_local' ) );
	echo '<div class="sm-assure-box">';
	foreach ( $lines as $l ) {
		echo '<p>' . reyon_modern_icon( $l[0] ) . '<span>' . esc_html( $l[1] ) . '</span></p>'; // phpcs:ignore
	}
	echo '</div>';
}

add_filter( 'body_class', 'reyon_modern_checkout_body_class' );
function reyon_modern_checkout_body_class( $classes ) {
	if ( reyon_modern_opt( 'enable_checkout' ) && function_exists( 'is_checkout' ) && is_checkout() && ! is_order_received_page() ) {
		$classes[] = 'sm-checkout';
	}
	return $classes;
}

/**
 * Checkout fields as the store used them under YITH Checkout Manager, so that
 * plugin can go: billing without company, address line 2 and postcode;
 * Turkish labels. Province/district fields stay with the il/ilçe plugin.
 */
add_filter( 'woocommerce_checkout_fields', 'reyon_modern_store_fields', 20 );
function reyon_modern_store_fields( $fields ) {
	if ( ! reyon_modern_opt( 'enable_checkout' ) ) {
		return $fields;
	}
	foreach ( array( 'billing_company', 'billing_address_2', 'billing_postcode' ) as $k ) {
		unset( $fields['billing'][ $k ] );
	}
	// Turkish addresses need no postcode or second line (the street field holds the full address).
	foreach ( array( 'shipping_company', 'shipping_address_2', 'shipping_postcode' ) as $k ) {
		unset( $fields['shipping'][ $k ] );
	}
	if ( ! reyon_modern_is_tr() ) {
		return $fields;
	}
	$labels = array(
		'first_name' => array( 'Ad', 10 ),
		'last_name'  => array( 'Soyad', 20 ),
		'country'    => array( 'Ülke', 40 ),
		'address_1'  => array( 'Sokak adresi', 70 ),
		'address_2'  => array( 'Daire, kat, blok', 75 ),
		'postcode'   => array( 'Posta kodu', 80 ),
	);
	foreach ( array( 'billing', 'shipping' ) as $group ) {
		foreach ( $labels as $key => $lp ) {
			$k = $group . '_' . $key;
			if ( isset( $fields[ $group ][ $k ] ) ) {
				$fields[ $group ][ $k ]['label']    = $lp[0];
				$fields[ $group ][ $k ]['priority'] = $lp[1];
			}
		}
	}
	if ( isset( $fields['billing']['billing_phone'] ) ) {
		$fields['billing']['billing_phone']['label'] = 'Telefon';
	}
	if ( isset( $fields['billing']['billing_email'] ) ) {
		$fields['billing']['billing_email']['label'] = 'E-posta adresi';
	}
	if ( isset( $fields['order']['order_comments'] ) ) {
		$fields['order']['order_comments']['label']       = 'Siparişinizle ilgili notlar';
		$fields['order']['order_comments']['placeholder'] = 'Siparişiniz ile ilgili notları bu alana yazabilirsiniz.';
	}
	return $fields;
}

/**
 * When free shipping applies, show only the free option (replaces the
 * "WC Hide Shipping Methods" plugin).
 */
add_filter( 'woocommerce_package_rates', 'reyon_modern_only_free_shipping', 100 );
function reyon_modern_only_free_shipping( $rates ) {
	$free = array();
	foreach ( $rates as $id => $rate ) {
		if ( 'free_shipping' === $rate->method_id ) {
			$free[ $id ] = $rate;
		}
	}
	return $free ? $free : $rates;
}

/**
 * WooCommerce re-labels and re-orders address fields in the browser from the
 * country "locale". Give Turkey the store's own labels and order (the il/ilçe
 * plugin copies the city label onto its district select).
 */
add_filter( 'woocommerce_get_country_locale', 'reyon_modern_tr_locale', 20 );
function reyon_modern_tr_locale( $locale ) {
	if ( ! reyon_modern_opt( 'enable_checkout' ) ) {
		return $locale;
	}
	$tr = isset( $locale['TR'] ) ? $locale['TR'] : array();
	$is = reyon_modern_is_tr();
	$tr['state']     = array_merge( isset( $tr['state'] ) ? $tr['state'] : array(), array( 'label' => $is ? 'Şehir' : __( 'Province', 'woocommerce' ), 'priority' => 50, 'required' => true ) );
	$tr['city']      = array_merge( isset( $tr['city'] ) ? $tr['city'] : array(), array( 'label' => $is ? 'İlçe / Semt' : __( 'Town / City', 'woocommerce' ), 'priority' => 60 ) );
	$tr['address_1'] = array_merge( isset( $tr['address_1'] ) ? $tr['address_1'] : array(), array( 'label' => $is ? 'Sokak adresi' : __( 'Street address', 'woocommerce' ), 'placeholder' => sm_t( 'address_ph' ), 'priority' => 70 ) );
	$tr['address_2'] = array_merge( isset( $tr['address_2'] ) ? $tr['address_2'] : array(), array( 'priority' => 75 ) );
	$tr['postcode']  = array_merge( isset( $tr['postcode'] ) ? $tr['postcode'] : array(), array( 'priority' => 80 ) );
	$locale['TR']    = $tr;
	return $locale;
}
add_filter( 'woocommerce_get_country_locale_default', 'reyon_modern_locale_default', 20 );
function reyon_modern_locale_default( $fields ) {
	if ( reyon_modern_opt( 'enable_checkout' ) && reyon_modern_is_tr() ) {
		foreach ( array( 'first_name' => 'Ad', 'last_name' => 'Soyad', 'country' => 'Ülke' ) as $k => $label ) {
			if ( isset( $fields[ $k ] ) ) {
				$fields[ $k ]['label'] = $label;
			}
		}
	}
	return $fields;
}

/* ---------- Order review: photos, free shipping, place-order button, terms pop-up ---------- */

add_filter( 'woocommerce_cart_item_name', 'reyon_modern_review_thumb', 20, 3 );
function reyon_modern_review_thumb( $name, $item, $key ) {
	if ( ! reyon_modern_opt( 'enable_checkout' ) || ! is_checkout() || empty( $item['data'] ) ) {
		return $name;
	}
	return '<span class="sm-ro">' . $item['data']->get_image( 'thumbnail', array( 'alt' => '' ) ) . '<span class="sm-ro__nm">' . $name . '</span></span>';
}

add_action( 'woocommerce_review_order_after_shipping', 'reyon_modern_review_free_ship' );
function reyon_modern_review_free_ship() {
	$chosen = WC()->session ? (array) WC()->session->get( 'chosen_shipping_methods' ) : array();
	if ( ! $chosen || 0 !== strpos( (string) reset( $chosen ), 'free_shipping' ) ) {
		return;
	}
	$fee = reyon_modern_flat_fee();
	echo '<tr class="sm-freeship"><td colspan="2"><span>' . reyon_modern_icon( 'truck' ) . '<b>' . esc_html( sm_t( 'free_ship' ) ) . '</b>' . ( $fee > 0 ? esc_html( sm_t( 'ship_saved', array( 'p' => reyon_modern_price_text( $fee ) ) ) ) : '' ) . '</span></td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

/* WooCommerce rewrites the button text with data-value, so the total goes there as plain text. */
add_filter( 'woocommerce_order_button_html', 'reyon_modern_order_button' );
function reyon_modern_order_button( $html ) {
	if ( ! reyon_modern_opt( 'enable_checkout' ) || ! WC()->cart ) {
		return $html;
	}
	$text = sm_t( 'place', array( 'total' => reyon_modern_price_text( WC()->cart->get_total( 'edit' ), false ) ) );
	return '<button type="submit" class="button alt sm-place" name="woocommerce_checkout_place_order" id="place_order" value="' . esc_attr( $text ) . '" data-value="' . esc_attr( $text ) . '">' . esc_html( $text ) . '</button><p class="sm-place__note">' . esc_html( sm_t( 'pay_note' ) ) . '</p>';
}

/* Terms checkbox: the agreement name opens the agreement in a pop-up. */
add_filter( 'woocommerce_get_terms_and_conditions_checkbox_text', 'reyon_modern_terms_text' );
function reyon_modern_terms_text( $text ) {
	$id = wc_terms_and_conditions_page_id();
	if ( ! reyon_modern_opt( 'enable_checkout' ) || ! $id ) {
		return $text;
	}
	return sm_t( 'terms_txt', array( 'link' => '<a href="' . esc_url( get_permalink( $id ) ) . '" class="sm-terms-open">' . esc_html( get_the_title( $id ) ) . '</a>' ) );
}

add_action( 'wp_footer', 'reyon_modern_terms_modal', 20 );
function reyon_modern_terms_modal() {
	if ( ! reyon_modern_opt( 'enable_checkout' ) || ! is_checkout() || is_order_received_page() ) {
		return;
	}
	$id = wc_terms_and_conditions_page_id();
	if ( ! $id ) {
		return;
	}
	$page = get_post( $id );
	?>
	<dialog class="sm-modal" id="sm-terms" aria-labelledby="sm-terms-h">
		<div class="sm-modal__head"><h2 id="sm-terms-h"><?php echo esc_html( get_the_title( $page ) ); ?></h2><button type="button" class="sm-cv__x" data-modal-close aria-label="<?php echo esc_attr( sm_t( 'close' ) ); ?>"><?php echo reyon_modern_icon( 'x' ); // phpcs:ignore ?></button></div>
		<div class="sm-modal__body sm-prose"><?php echo apply_filters( 'the_content', $page->post_content ); // phpcs:ignore ?></div>
		<div class="sm-modal__foot"><button type="button" class="sm-btn sm-btn--gold" data-modal-accept><?php echo esc_html( sm_t( 'terms_ok' ) ); ?></button></div>
	</dialog>
	<script>
	(function () {
		var d = document.getElementById('sm-terms');
		if (!d || !d.showModal) { return; }
		document.addEventListener('click', function (e) {
			var a = e.target.closest && e.target.closest('.sm-terms-open');
			if (a) { e.preventDefault(); d.showModal(); return; }
			if (e.target.closest && e.target.closest('[data-modal-close]')) { d.close(); }
			if (e.target.closest && e.target.closest('[data-modal-accept]')) { var c = document.getElementById('terms'); if (c && !c.checked) { c.click(); } d.close(); }
			if (e.target === d) { d.close(); }
		});
	})();
	</script>
	<?php
}

/* ---------- Simpler checkout ---------- */

// Coupons are offered as one-tap tickets next to the order; the separate code box at the top goes.
add_action( 'init', 'reyon_modern_checkout_trim' );
function reyon_modern_checkout_trim() {
	if ( reyon_modern_opt( 'enable_checkout' ) && reyon_modern_opt( 'enable_coupons' ) ) {
		remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );
	}
}

/* Phones: what is in the cart, at the top (the full summary is further down). */
add_action( 'woocommerce_checkout_before_customer_details', 'reyon_modern_checkout_mini', 5 );
function reyon_modern_checkout_mini() {
	if ( ! reyon_modern_opt( 'enable_checkout' ) || ! WC()->cart || WC()->cart->is_empty() ) {
		return;
	}
	$imgs = '';
	$n    = 0;
	foreach ( WC()->cart->get_cart() as $item ) {
		if ( $n++ < 4 && ! empty( $item['data'] ) ) {
			$imgs .= $item['data']->get_image( 'thumbnail', array( 'alt' => '' ) );
		}
	}
	echo '<a class="sm-comini" href="#order_review"><span class="sm-comini__imgs">' . $imgs . '</span><span class="sm-comini__t">' . esc_html( sm_t( 'items', array( 'n' => WC()->cart->get_cart_contents_count() ) ) ) . '<small>' . esc_html( sm_t( 'summary' ) ) . ' ↓</small></span></a>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

/* Phones: total and the order button always in reach. */
add_action( 'wp_footer', 'reyon_modern_checkout_bar', 25 );
function reyon_modern_checkout_bar() {
	if ( ! reyon_modern_opt( 'enable_checkout' ) || ! is_checkout() || is_order_received_page() || ! WC()->cart || WC()->cart->is_empty() ) {
		return;
	}
	?>
	<div class="sm-cobar"><span><small><?php echo esc_html( sm_t( 'total' ) ); ?></small><strong data-cobar-total><?php echo wp_kses_post( WC()->cart->get_total() ); ?></strong></span><button type="button" class="sm-btn sm-btn--gold" data-cobar-go><?php echo esc_html( sm_t( 'complete' ) ); ?></button></div>
	<script>
	jQuery(function ($) {
		var $body = $(document.body);
		$body.on('updated_checkout', function () {
			var t = $('#order_review .order-total .amount').last().text();
			if (t) { $('[data-cobar-total]').text(t); }
		});
		$(document).on('click', '[data-cobar-go]', function () {
			var $t = $('#terms');
			if ($t.length && !$t.is(':checked')) {
				$('html, body').animate({ scrollTop: $t.closest('.form-row').offset().top - 140 }, 300);
				$t.closest('.form-row').addClass('sm-flash');
				setTimeout(function () { $t.closest('.form-row').removeClass('sm-flash'); }, 1600);
				return;
			}
			$('#place_order').trigger('click');
		});
		/* Order note: hidden behind a link until wanted. */
		var $note = $('.woocommerce-additional-fields');
		if ($note.length && !$('#order_comments').val()) {
			$note.addClass('is-folded');
			$('<button type="button" class="sm-addnote"></button>').text('+ ' + <?php echo wp_json_encode( sm_t( 'add_note' ) ); ?>).insertBefore($note).on('click', function () { $note.removeClass('is-folded'); $(this).remove(); $('#order_comments').trigger('focus'); });
		}
	});
	</script>
	<?php
}
