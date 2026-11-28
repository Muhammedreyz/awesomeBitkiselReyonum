<?php
/**
 * One product card used everywhere (home, shop, category, related, cart add-ons).
 * Shop loops are switched to it through the content-product template part.
 */
defined( 'ABSPATH' ) || exit;

/**
 * Card HTML. Cart quantity is not printed (pages are cached); the script turns
 * the button into a stepper from the cart fragment.
 */
function reyon_modern_card( $product, $context = 'grid' ) {
	$product = wc_get_product( $product );
	if ( ! $product ) {
		return '';
	}
	$id    = $product->get_id();
	$link  = $product->get_permalink();
	$name  = $product->get_name();
	$pack  = sm_pack( $product );
	$off   = sm_discount_pct( $product );
	$save  = sm_pack_saving( $product );
	$price = (float) $product->get_price();
	$free  = reyon_modern_free_shipping_min();
	$rate  = (float) $product->get_average_rating();
	$img   = $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy', 'alt' => $name ) );

	$unit = '';
	if ( $pack > 1 ) {
		$unit = sm_t( 'per_unit', array( 'p' => esc_html( reyon_modern_price_text( sm_unit_price( $product ) ) ) ) );
		if ( $save > 0 ) {
			$unit .= ', ' . sm_t( 'saving', array( 'p' => esc_html( reyon_modern_price_text( $save ) ) ) );
		}
	} elseif ( $free > 0 && $price >= $free ) {
		$unit = '<span class="sm-shipok">' . esc_html( sm_t( 'free_ship' ) ) . '</span>';
	}

	$brand = '';
	$title = esc_html( $name );
	if ( preg_match( '/^(Sidra|Sıdra|Mysem)\s+(.*)$/u', $name, $m ) ) {
		$brand = $m[1];
		$title = '<b>' . esc_html( $brand ) . '</b> ' . esc_html( $m[2] );
	}

	ob_start();
	?>
	<article class="sm-card" data-pid="<?php echo esc_attr( $id ); ?>">
		<a class="sm-card__media" href="<?php echo esc_url( $link ); ?>">
			<?php echo $img; // phpcs:ignore WordPress.Security.EscapeOutput -- core image markup ?>
			<?php if ( $pack > 1 ) : ?><span class="sm-tag sm-tag--pack"><?php echo esc_html( sm_pack_label( $product ) ); ?></span><?php endif; ?>
		</a>
		<div class="sm-card__body">
			<a class="sm-card__title" href="<?php echo esc_url( $link ); ?>"><?php echo $title; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above ?></a>
			<?php if ( $rate > 0 ) : ?>
				<span class="sm-stars"><i aria-hidden="true"><span style="width:<?php echo esc_attr( ( $rate / 5 ) * 100 ); ?>%"></span></i><?php echo esc_html( number_format_i18n( $rate, 1 ) ); ?></span>
			<?php endif; ?>
			<div class="sm-price<?php echo $off ? ' is-sale' : ''; ?>">
				<?php if ( $off ) : ?><s><?php echo reyon_modern_price( $product->get_regular_price() ); // phpcs:ignore ?></s><span class="sm-tag sm-tag--sale"><?php echo esc_html( reyon_modern_off_label( $off ) ); ?></span><?php endif; ?>
				<strong><?php echo reyon_modern_price( $price ); // phpcs:ignore ?></strong>
			</div>
			<div class="sm-unit"><?php echo wp_kses_post( $unit ); ?></div>
			<div class="sm-addwrap" data-add="<?php echo esc_attr( $id ); ?>">
				<?php if ( $product->is_purchasable() && $product->is_in_stock() && $product->is_type( 'simple' ) ) : ?>
					<a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $id ); ?>" data-product_sku="<?php echo esc_attr( $product->get_sku() ); ?>" class="sm-add add_to_cart_button ajax_add_to_cart product_type_simple" rel="nofollow" aria-label="<?php echo esc_attr( sm_t( 'add' ) . ': ' . $name ); ?>"><?php echo esc_html( sm_t( 'add' ) ); ?></a>
				<?php else : ?>
					<a href="<?php echo esc_url( $link ); ?>" class="sm-add"><?php echo esc_html( $product->add_to_cart_text() ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</article>
	<?php
	return ob_get_clean();
}

/** Grid of cards. */
function reyon_modern_card_grid( $products, $class = 'sm-grid' ) {
	$html = '';
	foreach ( $products as $p ) {
		$html .= reyon_modern_card( $p );
	}
	return $html ? '<div class="' . esc_attr( $class ) . '">' . $html . '</div>' : '';
}

/* ---------- Shop loops use the card ---------- */
add_filter( 'wc_get_template_part', 'reyon_modern_loop_template', 50, 3 );
function reyon_modern_loop_template( $template, $slug, $name ) {
	if ( 'content' === $slug && 'product' === $name && reyon_modern_opt( 'enable_design' ) && ! is_admin() ) {
		return REYON_MODERN_DIR . 'templates/content-product.php';
	}
	return $template;
}

/* Hide the category label above titles that Flatsome prints in its own loops. */
add_filter( 'flatsome_product_box_category', '__return_false' );
