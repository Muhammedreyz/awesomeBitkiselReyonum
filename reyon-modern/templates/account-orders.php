<?php
/**
 * Hesabım → orders as cards (replaces the wide orders table).
 *
 * @var WC_Order[]|stdClass $customer_orders WooCommerce passes the paginated query result.
 */
defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_account_orders', $has_orders );
if ( $has_orders ) :
	?>
	<div class="sm-ocs">
		<?php
		foreach ( $customer_orders->orders as $customer_order ) {
			$o = wc_get_order( $customer_order );
			if ( $o ) {
				echo reyon_modern_order_card( $o ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
		}
		?>
	</div>
	<?php if ( 1 < $customer_orders->max_num_pages ) : ?>
		<div class="sm-acc__pager">
			<?php if ( 1 !== $current_page ) : ?><a class="sm-btn sm-btn--line" href="<?php echo esc_url( wc_get_endpoint_url( 'orders', $current_page - 1 ) ); ?>">‹</a><?php endif; ?>
			<?php if ( intval( $customer_orders->max_num_pages ) !== $current_page ) : ?><a class="sm-btn sm-btn--line" href="<?php echo esc_url( wc_get_endpoint_url( 'orders', $current_page + 1 ) ); ?>">›</a><?php endif; ?>
		</div>
	<?php endif; ?>
<?php else : ?>
	<p class="sm-acc__empty"><?php echo esc_html( sm_t( 'acc_noorders' ) ); ?> <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php echo esc_html( sm_t( 'empty_c' ) ); ?></a></p>
<?php endif; ?>
<?php do_action( 'woocommerce_after_account_orders', $has_orders ); ?>
