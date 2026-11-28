<?php
/**
 * Hesabım → one order: status and progress, products with photos, reorder,
 * totals, delivery address and payment.
 *
 * @var WC_Order $order
 * @var int      $order_id
 */
defined( 'ABSPATH' ) || exit;

$sm_status = $order->get_status();
$sm_bad    = in_array( $sm_status, array( 'cancelled', 'failed', 'refunded' ), true );
$sm_step   = 'completed' === $sm_status ? 3 : ( in_array( $sm_status, array( 'processing', 'on-hold' ), true ) ? 2 : 1 );
$sm_steps  = array( sm_t( 'ov_s1' ), sm_t( 'ov_s2' ), sm_t( 'ov_s3' ) );
$sm_notes  = $order->get_customer_order_notes();
?>
<div class="sm-ov">
	<div class="sm-ov__head">
		<div><h2><?php echo esc_html( sm_t( 'ov_title', array( 'no' => $order->get_order_number() ) ) ); ?></h2><small><?php echo esc_html( wc_format_datetime( $order->get_date_created(), 'j F Y, H:i' ) ); ?></small></div>
		<?php echo reyon_modern_status_chip( $order ); // phpcs:ignore ?>
	</div>

	<?php if ( ! $sm_bad ) : ?>
		<ol class="sm-track" aria-label="<?php echo esc_attr( sm_t( 'ov_track' ) ); ?>">
			<?php foreach ( $sm_steps as $i => $label ) : ?>
				<li class="<?php echo $i + 1 < $sm_step ? 'is-done' : ( $i + 1 === $sm_step ? 'is-cur' : '' ); ?>"><span><?php echo $i + 1 <= $sm_step ? reyon_modern_icon( 'check' ) : esc_html( $i + 1 ); // phpcs:ignore ?></span><?php echo esc_html( $label ); ?></li>
			<?php endforeach; ?>
		</ol>
	<?php endif; ?>

	<div class="sm-ov__items">
		<?php foreach ( $order->get_items() as $item ) : ?>
			<?php $p = $item->get_product(); ?>
			<div class="sm-ov__it">
				<?php echo $p ? $p->get_image( 'thumbnail', array( 'alt' => '' ) ) : ''; // phpcs:ignore ?>
				<span><?php if ( $p && $p->is_visible() ) : ?><a href="<?php echo esc_url( $p->get_permalink() ); ?>"><?php echo esc_html( $item->get_name() ); ?></a><?php else : ?><?php echo esc_html( $item->get_name() ); ?><?php endif; ?><small><?php echo esc_html( sm_t( 'ov_qty', array( 'n' => $item->get_quantity() ) ) ); ?></small></span>
				<strong><?php echo wp_kses_post( $order->get_formatted_line_subtotal( $item ) ); ?></strong>
			</div>
		<?php endforeach; ?>
	</div>

	<div class="sm-ov__acts">
		<button type="button" class="sm-btn sm-btn--gold" data-reorder="<?php echo esc_attr( $order->get_id() ); ?>"><?php echo reyon_modern_icon( 'cart' ); // phpcs:ignore ?><?php echo esc_html( sm_t( 'reorder' ) ); ?></button>
		<a class="sm-btn sm-btn--line" href="<?php echo esc_attr( reyon_modern_tel_href( reyon_modern_opt( 'phone' ) ) ); ?>"><?php echo reyon_modern_icon( 'phone' ); // phpcs:ignore ?><?php echo esc_html( sm_t( 'ov_help' ) ); ?></a>
	</div>

	<?php echo reyon_modern_order_review_box( $order ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts ?>

	<div class="sm-ov__grid">
		<section class="sm-ov__box">
			<h3><?php echo esc_html( sm_t( 'summary' ) ); ?></h3>
			<div class="sm-sum">
				<?php foreach ( $order->get_order_item_totals() as $key => $row ) : ?>
					<?php if ( 'payment_method' === $key ) { continue; } ?>
					<div class="sm-sum__r<?php echo 'order_total' === $key ? ' is-total' : ''; ?>"><span><?php echo esc_html( rtrim( wp_strip_all_tags( $row['label'] ), ':' ) ); ?></span><span><?php echo wp_kses_post( $row['value'] ); ?></span></div>
				<?php endforeach; ?>
			</div>
		</section>
		<section class="sm-ov__box">
			<h3><?php echo esc_html( sm_t( 'ov_addr' ) ); ?></h3>
			<address><?php echo wp_kses_post( reyon_modern_address_lines( $order, $order->has_shipping_address() ? 'shipping' : 'billing' ) ); ?></address>
			<h3><?php echo esc_html( sm_t( 'pay_m' ) ); ?></h3>
			<p><?php echo esc_html( $order->get_payment_method_title() ); ?></p>
		</section>
	</div>

	<?php if ( $sm_notes ) : ?>
		<section class="sm-ov__box">
			<h3><?php echo esc_html( sm_t( 'ov_notes' ) ); ?></h3>
			<?php foreach ( $sm_notes as $note ) : ?><p><small><?php echo esc_html( wp_date( 'j F Y H:i', strtotime( $note->comment_date_gmt . ' UTC' ) ) ); ?></small><br><?php echo esc_html( wp_strip_all_tags( $note->comment_content ) ); ?></p><?php endforeach; ?>
		</section>
	<?php endif; ?>
	<p><a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>">‹ <?php echo esc_html( sm_t( 'acc_orders' ) ); ?></a></p>
</div>
