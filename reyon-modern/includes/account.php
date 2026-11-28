<?php
/**
 * Hesabım: simple account area.
 * - Sign in or create an account (e-mail + password) on the account page.
 * - Orders placed as a guest with the same e-mail or phone join the account.
 * - Without an account, an order can be looked up with its number and phone.
 * - Dashboard: last orders as cards, coupons, address; orders list as cards.
 */
defined( 'ABSPATH' ) || exit;

/* Registration on the account page and at checkout; the username is made from the e-mail. */
foreach ( array( 'woocommerce_enable_myaccount_registration', 'woocommerce_enable_signup_and_login_from_checkout', 'woocommerce_registration_generate_username' ) as $sm_opt ) {
	add_filter( 'pre_option_' . $sm_opt, function () { return reyon_modern_opt( 'enable_design' ) ? 'yes' : false; } );
}
add_filter( 'pre_option_woocommerce_registration_generate_password', function () { return reyon_modern_opt( 'enable_design' ) ? 'no' : false; } );

/* Menu: no downloads (the shop sells no files). */
add_filter( 'woocommerce_account_menu_items', 'reyon_modern_account_menu', 20 );
function reyon_modern_account_menu( $items ) {
	unset( $items['downloads'] );
	$names = array( 'dashboard' => 'acc_t', 'orders' => 'acc_orders', 'edit-address' => 'acc_addr', 'edit-account' => 'acc_details', 'customer-logout' => 'acc_out' );
	foreach ( $names as $k => $key ) {
		if ( isset( $items[ $k ] ) ) {
			$items[ $k ] = sm_t( $key );
		}
	}
	return $items;
}

/** Attach guest orders that carry this user's e-mail or phone. */
function reyon_modern_claim_orders( $user_id ) {
	$user = get_userdata( $user_id );
	if ( ! $user ) {
		return;
	}
	$phone = get_user_meta( $user_id, 'billing_phone', true );
	$ids   = wc_get_orders( array( 'billing_email' => $user->user_email, 'customer_id' => 0, 'limit' => 50, 'return' => 'ids' ) );
	$digits = preg_replace( '/\D/', '', (string) $phone );
	if ( strlen( $digits ) >= 10 ) {
		$ten = substr( $digits, -10 );
		foreach ( array( $phone, '0' . $ten, $ten, '+90' . $ten ) as $v ) {
			$ids = array_merge( $ids, wc_get_orders( array( 'billing_phone' => $v, 'customer_id' => 0, 'limit' => 50, 'return' => 'ids' ) ) );
		}
	}
	foreach ( array_unique( $ids ) as $id ) {
		$o = wc_get_order( $id );
		if ( $o && ! $o->get_customer_id() ) {
			$o->set_customer_id( $user_id );
			$o->save();
		}
	}
}
add_action( 'woocommerce_created_customer', 'reyon_modern_claim_orders', 20 );
add_action( 'wp_login', function ( $login, $user ) { reyon_modern_claim_orders( $user->ID ); }, 20, 2 );

/* Our dashboard and orders list. */
add_filter( 'wc_get_template', 'reyon_modern_account_templates', 20, 2 );
function reyon_modern_account_templates( $template, $name ) {
	if ( ! reyon_modern_opt( 'enable_design' ) ) {
		return $template;
	}
	$map = array( 'myaccount/dashboard.php' => 'account-dashboard.php', 'myaccount/orders.php' => 'account-orders.php', 'myaccount/view-order.php' => 'account-view-order.php', 'myaccount/my-address.php' => 'account-addresses.php' );
	return isset( $map[ $name ] ) ? REYON_MODERN_DIR . 'templates/' . $map[ $name ] : $template;
}

/** Status as a coloured chip. */
function reyon_modern_status_chip( $order ) {
	$s   = $order->get_status();
	$cls = in_array( $s, array( 'completed' ), true ) ? 'ok' : ( in_array( $s, array( 'cancelled', 'failed', 'refunded' ), true ) ? 'bad' : 'wait' );
	$tr  = array( 'pending' => 'Onay bekliyor', 'processing' => 'Hazırlanıyor', 'on-hold' => 'Beklemede', 'completed' => 'Teslim edildi', 'cancelled' => 'İptal edildi', 'refunded' => 'İade edildi', 'failed' => 'Tamamlanamadı' );
	$label = reyon_modern_is_tr() && isset( $tr[ $s ] ) ? $tr[ $s ] : wc_get_order_status_name( $s );
	return '<span class="sm-chip-st is-' . esc_attr( $cls ) . '">' . esc_html( $label ) . '</span>';
}

function reyon_modern_order_card( $order, $link = true ) {
	$imgs = '';
	$n    = 0;
	foreach ( $order->get_items() as $item ) {
		$p = $item->get_product();
		if ( $p && $n++ < 4 ) {
			$imgs .= $p->get_image( 'thumbnail', array( 'alt' => '' ) );
		}
	}
	$acts = '';
	if ( $link ) {
		$acts = '<div class="sm-oc__acts">' . ( 'completed' === $order->get_status() ? '<a class="sm-btn sm-btn--line" href="' . esc_url( $order->get_view_order_url() . '#sm-rate' ) . '">★ ' . esc_html( sm_t( 'rate_b' ) ) . '</a>' : '' ) . '<a class="sm-btn sm-btn--line" href="' . esc_url( $order->get_view_order_url() ) . '">' . esc_html( sm_t( 'ov_detail' ) ) . '</a><button type="button" class="sm-btn sm-btn--gold" data-reorder="' . esc_attr( $order->get_id() ) . '">' . reyon_modern_icon( 'cart' ) . esc_html( sm_t( 'reorder' ) ) . '</button></div>';
	}
	return sprintf(
		'<div class="sm-oc"><div class="sm-oc__top"><span><b>%1$s</b><small>%2$s</small></span>%3$s</div><div class="sm-oc__body"><span class="sm-oc__imgs">%4$s</span><span class="sm-oc__sum"><small>%5$s</small><strong>%6$s</strong></span></div>%7$s</div>',
		esc_html( sm_t( 'ov_title', array( 'no' => $order->get_order_number() ) ) ),
		esc_html( wc_format_datetime( $order->get_date_created(), 'j F Y' ) ),
		reyon_modern_status_chip( $order ),
		$imgs,
		esc_html( sm_t( 'items', array( 'n' => $order->get_item_count() ) ) ),
		wp_kses_post( $order->get_formatted_order_total() ),
		$acts
	);
}

/** Address as plain lines (name, street, district / province, phone), Turkish province names. */
function reyon_modern_address_lines( $obj, $type ) {
	$g      = function ( $k ) use ( $obj, $type ) { $m = "get_{$type}_{$k}"; return is_callable( array( $obj, $m ) ) ? (string) $obj->$m() : ''; };
	$states = WC()->countries ? WC()->countries->get_states( $g( 'country' ) ? $g( 'country' ) : 'TR' ) : array();
	$state  = $g( 'state' );
	$state  = isset( $states[ $state ] ) ? $states[ $state ] : $state;
	$lines  = array_filter( array( trim( $g( 'first_name' ) . ' ' . $g( 'last_name' ) ), $g( 'address_1' ), $g( 'address_2' ), trim( $g( 'city' ) . ( $state ? ' / ' . $state : '' ), ' /' ), 'billing' === $type ? $g( 'phone' ) : '' ) );
	return implode( '<br>', array_map( 'esc_html', $lines ) );
}

/* Reorder: put the products of an earlier order back into the cart. */
add_action( 'wp_ajax_sm_reorder', 'reyon_modern_ajax_reorder' );
function reyon_modern_ajax_reorder() {
	$order = wc_get_order( isset( $_POST['order'] ) ? absint( $_POST['order'] ) : 0 ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! $order || (int) $order->get_customer_id() !== get_current_user_id() || ! WC()->cart ) {
		wp_send_json_error( array( 'message' => sm_t( 'lookup_err' ) ) );
	}
	$items = $order->get_items();
	// Main products first: add-on-only items need another product in the cart.
	uasort( $items, function ( $a, $b ) { return (int) sm_is_addon_only( $a->get_product_id() ) <=> (int) sm_is_addon_only( $b->get_product_id() ); } );
	$added = 0;
	foreach ( $items as $item ) {
		$p = wc_get_product( $item->get_product_id() );
		if ( $p && $p->is_purchasable() && $p->is_in_stock() && WC()->cart->add_to_cart( $p->get_id(), $item->get_quantity() ) ) {
			$added++;
		}
	}
	wc_clear_notices();
	if ( ! $added ) {
		wp_send_json_error( array( 'message' => sm_t( 'reorder_none' ) ) );
	}
	WC_AJAX::get_refreshed_fragments();
}

/* Address forms in the account: the same short Turkish form as checkout. */
foreach ( array( 'billing', 'shipping' ) as $sm_g ) {
	add_filter(
		'woocommerce_' . $sm_g . '_fields',
		function ( $fields ) use ( $sm_g ) {
			if ( ! is_account_page() ) {
				return $fields;
			}
			foreach ( array( 'company', 'address_2', 'postcode' ) as $k ) {
				unset( $fields[ $sm_g . '_' . $k ] );
			}
			if ( reyon_modern_is_tr() && isset( $fields[ $sm_g . '_country' ] ) ) {
				$fields[ $sm_g . '_country' ]['class'][] = 'sm-hide-field';
			}
			if ( isset( $fields['billing_email'] ) ) {
				$fields['billing_email']['required'] = false;
			}
			return $fields;
		},
		30
	);
}

/* Logged out: order lookup (order number + phone) under the sign-in forms. */
add_action( 'woocommerce_after_customer_login_form', 'reyon_modern_order_lookup' );
function reyon_modern_order_lookup() {
	if ( ! reyon_modern_opt( 'enable_design' ) ) {
		return;
	}
	$no    = isset( $_POST['sm_order_no'] ) ? absint( $_POST['sm_order_no'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$phone = isset( $_POST['sm_order_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['sm_order_phone'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$found = null;
	$error = '';
	if ( $no ) {
		if ( ! isset( $_POST['sm_lookup_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['sm_lookup_nonce'] ), 'sm_lookup' ) ) {
			$error = sm_t( 'lookup_err' );
		} else {
			$o  = wc_get_order( $no );
			$a  = substr( preg_replace( '/\D/', '', $phone ), -10 );
			$b  = $o ? substr( preg_replace( '/\D/', '', $o->get_billing_phone() ), -10 ) : '';
			if ( $o && strlen( $a ) === 10 && $a === $b ) {
				$found = $o;
			} else {
				$error = sm_t( 'lookup_err' );
			}
		}
	}
	?>
	<section class="sm-lookup">
		<h2><?php echo esc_html( sm_t( 'lookup_t' ) ); ?></h2>
		<p><?php echo esc_html( sm_t( 'lookup_s' ) ); ?></p>
		<form method="post" class="sm-lookup__form">
			<?php wp_nonce_field( 'sm_lookup', 'sm_lookup_nonce' ); ?>
			<input type="text" inputmode="numeric" name="sm_order_no" placeholder="<?php echo esc_attr( sm_t( 'lookup_no' ) ); ?>" aria-label="<?php echo esc_attr( sm_t( 'lookup_no' ) ); ?>" value="<?php echo $no ? esc_attr( $no ) : ''; ?>" required>
			<input type="tel" inputmode="tel" name="sm_order_phone" placeholder="05XX XXX XX XX" aria-label="<?php echo esc_attr( sm_t( 'phone' ) ); ?>" value="<?php echo esc_attr( $phone ); ?>" required>
			<button type="submit" class="sm-btn sm-btn--dark"><?php echo esc_html( sm_t( 'lookup_b' ) ); ?></button>
		</form>
		<?php if ( $error ) : ?><p class="sm-lookup__err" role="alert"><?php echo esc_html( $error ); ?></p><?php endif; ?>
		<?php if ( $found ) : ?>
			<?php echo reyon_modern_order_card( $found, false ); // phpcs:ignore ?>
			<ul class="sm-lookup__items">
				<?php foreach ( $found->get_items() as $item ) : ?><li><?php echo esc_html( $item->get_name() . ' × ' . $item->get_quantity() ); ?></li><?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</section>
	<?php
}

/* Header: account link next to the cart. */
add_filter( 'reyon_modern_header_actions', 'reyon_modern_account_action' );
function reyon_modern_account_action( $html ) {
	$url = wc_get_page_permalink( 'myaccount' );
	return '<a class="sm-act sm-act--acc" href="' . esc_url( $url ) . '" aria-label="' . esc_attr( sm_t( 'acc_t' ) ) . '">' . reyon_modern_icon( 'user' ) . '<span class="sm-act__lbl"><small>' . esc_html( is_user_logged_in() ? sm_t( 'acc_hi' ) : sm_t( 'acc_in' ) ) . '</small><strong>' . esc_html( sm_t( 'acc_t' ) ) . '</strong></span></a>' . $html;
}

/* ---------- Rate the products of a delivered order ---------- */

/** The customer's own review of a product, if any. */
function reyon_modern_my_review( $product_id ) {
	$c = get_comments( array( 'post_id' => $product_id, 'user_id' => get_current_user_id(), 'type' => 'review', 'number' => 1, 'status' => 'all' ) );
	return $c ? $c[0] : null;
}

function reyon_modern_order_review_box( $order ) {
	if ( 'completed' !== $order->get_status() ) {
		return in_array( $order->get_status(), array( 'processing', 'on-hold' ), true ) ? '<p class="sm-rate__wait">' . esc_html( sm_t( 'rate_wait' ) ) . '</p>' : '';
	}
	$seen = array();
	$rows = '';
	foreach ( $order->get_items() as $item ) {
		$pid = (int) $item->get_product_id();
		$p   = wc_get_product( $pid );
		if ( ! $p || isset( $seen[ $pid ] ) || sm_is_addon_only( $p ) ) {
			continue;
		}
		$seen[ $pid ] = 1;
		$mine         = reyon_modern_my_review( $pid );
		$img          = $p->get_image( 'thumbnail', array( 'alt' => '' ) );
		if ( $mine ) {
			$r     = (int) get_comment_meta( $mine->comment_ID, 'rating', true );
			$rows .= '<div class="sm-rate is-done">' . $img . '<div><b>' . esc_html( $p->get_name() ) . '</b><span class="sm-stars"><i aria-hidden="true"><span style="width:' . esc_attr( $r * 20 ) . '%"></span></i></span><small>' . esc_html( '1' === (string) $mine->comment_approved ? sm_t( 'rate_done' ) : sm_t( 'rate_pending' ) ) . '</small></div></div>';
			continue;
		}
		$stars = '';
		for ( $i = 5; $i >= 1; $i-- ) {
			$stars .= '<input type="radio" name="rating" value="' . $i . '" id="sm-r-' . $pid . '-' . $i . '"><label for="sm-r-' . $pid . '-' . $i . '" title="' . $i . '">★</label>';
		}
		$rows .= '<form class="sm-rate" data-rate-form><input type="hidden" name="order" value="' . esc_attr( $order->get_id() ) . '"><input type="hidden" name="product" value="' . esc_attr( $pid ) . '">' . $img . '<div><b>' . esc_html( $p->get_name() ) . '</b><span class="sm-rate__stars" role="radiogroup" aria-label="' . esc_attr( sm_t( 'review_rate' ) ) . '">' . $stars . '</span><textarea name="text" rows="2" placeholder="' . esc_attr( sm_t( 'rate_ph' ) ) . '"></textarea><button type="submit" class="sm-btn sm-btn--gold">' . esc_html( sm_t( 'review_send' ) ) . '</button><p class="sm-rate__msg" role="status"></p></div></form>';
	}
	return $rows ? '<section class="sm-ov__box sm-rates" id="sm-rate"><h3>' . esc_html( sm_t( 'rate_t' ) ) . '</h3><p class="sm-rate__s">' . esc_html( sm_t( 'rate_s' ) ) . '</p>' . $rows . '</section>' : '';
}

add_action( 'wp_ajax_sm_review', 'reyon_modern_ajax_review' );
function reyon_modern_ajax_review() {
	// phpcs:disable WordPress.Security.NonceVerification -- the user must own a delivered order with this product
	$order  = wc_get_order( isset( $_POST['order'] ) ? absint( $_POST['order'] ) : 0 );
	$pid    = isset( $_POST['product'] ) ? absint( $_POST['product'] ) : 0;
	$rating = isset( $_POST['rating'] ) ? absint( $_POST['rating'] ) : 0;
	$text   = isset( $_POST['text'] ) ? sanitize_textarea_field( wp_unslash( $_POST['text'] ) ) : '';
	// phpcs:enable
	$user = wp_get_current_user();
	$ok   = $order && $user->ID && (int) $order->get_customer_id() === (int) $user->ID && 'completed' === $order->get_status() && $rating >= 1 && $rating <= 5;
	$has  = false;
	if ( $ok ) {
		foreach ( $order->get_items() as $item ) {
			$has = $has || (int) $item->get_product_id() === $pid;
		}
	}
	if ( ! $ok || ! $has ) {
		wp_send_json_error( array( 'message' => sm_t( 'rate_err' ) ) );
	}
	if ( reyon_modern_my_review( $pid ) ) {
		wp_send_json_success( array( 'message' => sm_t( 'rate_done' ) ) );
	}
	$name = trim( $user->first_name . ' ' . $user->last_name );
	$id   = wp_insert_comment(
		array(
			'comment_post_ID'      => $pid,
			'comment_author'       => $name ? $name : $user->display_name,
			'comment_author_email' => $user->user_email,
			'comment_content'      => '' !== $text ? $text : str_repeat( '★', $rating ),
			'comment_type'         => 'review',
			'user_id'              => $user->ID,
			'comment_approved'     => get_option( 'comment_moderation' ) ? 0 : 1,
		)
	);
	if ( ! $id ) {
		wp_send_json_error( array( 'message' => sm_t( 'rate_err' ) ) );
	}
	update_comment_meta( $id, 'rating', $rating );
	update_comment_meta( $id, 'verified', 1 );
	if ( class_exists( 'WC_Comments' ) ) {
		WC_Comments::clear_transients( $pid );
	}
	wp_send_json_success( array( 'message' => get_option( 'comment_moderation' ) ? sm_t( 'rate_pending' ) : sm_t( 'rate_done' ) ) );
}
