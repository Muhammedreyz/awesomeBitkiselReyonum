<?php
/**
 * Cart page (replaces cart/cart.php and cart/cart-empty.php): the same view as
 * the side drawer, laid out for the page and redrawn in place by AJAX.
 */
defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' );
echo reyon_modern_cart_view( 'page' ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts
