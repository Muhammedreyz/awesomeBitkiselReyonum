<?php
/**
 * Loop item: Reyon Modern product card inside Flatsome's grid column.
 */
defined( 'ABSPATH' ) || exit;

global $product;
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
?>
<div <?php wc_product_class( 'col sm-col', $product ); ?>>
	<?php echo reyon_modern_card( $product ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts ?>
</div>
