<?php
/**
 * Hesabım → dashboard: greeting, quick links, last orders, coupons, address.
 */
defined( 'ABSPATH' ) || exit;

$sm_user   = wp_get_current_user();
$sm_name   = $sm_user->first_name ? $sm_user->first_name : $sm_user->display_name;
$sm_orders = wc_get_orders( array( 'customer_id' => $sm_user->ID, 'limit' => 3, 'orderby' => 'date', 'order' => 'DESC' ) );
$sm_cps    = reyon_modern_my_rewards();
$sm_addr   = WC()->customer ? WC()->customer->get_billing_address_1() : '';
?>
<div class="sm-acc">
	<div class="sm-acc__hello">
		<h2><?php echo esc_html( sm_t( 'acc_hello', array( 'name' => $sm_name ) ) ); ?></h2>
		<a href="<?php echo esc_url( wc_logout_url() ); ?>"><?php echo esc_html( sm_t( 'acc_out' ) ); ?></a>
	</div>

	<nav class="sm-acc__quick">
		<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>"><?php echo reyon_modern_icon( 'box' ); // phpcs:ignore ?><span><?php echo esc_html( sm_t( 'acc_orders' ) ); ?></span></a>
		<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-address' ) ); ?>"><?php echo reyon_modern_icon( 'home' ); // phpcs:ignore ?><span><?php echo esc_html( sm_t( 'acc_addr' ) ); ?></span></a>
		<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-account' ) ); ?>"><?php echo reyon_modern_icon( 'user' ); // phpcs:ignore ?><span><?php echo esc_html( sm_t( 'acc_details' ) ); ?></span></a>
		<a href="<?php echo esc_attr( reyon_modern_tel_href( reyon_modern_opt( 'phone' ) ) ); ?>"><?php echo reyon_modern_icon( 'phone' ); // phpcs:ignore ?><span><?php echo esc_html( sm_t( 'support' ) ); ?></span></a>
	</nav>

	<section>
		<div class="sm-acc__h"><h3><?php echo esc_html( sm_t( 'acc_last' ) ); ?></h3><?php if ( $sm_orders ) : ?><a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>"><?php echo esc_html( sm_t( 'see_all' ) ); ?></a><?php endif; ?></div>
		<?php if ( $sm_orders ) : ?>
			<div class="sm-ocs"><?php foreach ( $sm_orders as $o ) { echo reyon_modern_order_card( $o ); } // phpcs:ignore ?></div>
		<?php else : ?>
			<p class="sm-acc__empty"><?php echo esc_html( sm_t( 'acc_noorders' ) ); ?> <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php echo esc_html( sm_t( 'empty_c' ) ); ?></a></p>
		<?php endif; ?>
	</section>

	<?php if ( $sm_cps ) : ?>
		<section>
			<div class="sm-acc__h"><h3><?php echo esc_html( sm_t( 'cp_title' ) ); ?></h3></div>
			<div class="sm-acc__cps">
				<?php foreach ( $sm_cps as $c ) : ?>
					<div class="sm-cp sm-cp--reward"><div class="sm-cp__amt"><?php echo reyon_modern_price( $c['amount'], true ); // phpcs:ignore ?><small><?php echo esc_html( sm_t( 'off' ) ); ?></small></div><div class="sm-cp__body"><strong><?php echo esc_html( $c['code'] ); ?></strong><span><?php echo esc_html( sm_t( 'cp_min', array( 'min' => reyon_modern_price_text( $c['min'] ) ) ) . ( $c['ends'] ? ' · ' . sm_t( 'cp_until', array( 'd' => wp_date( 'j F', $c['ends'] ) ) ) : '' ) ); ?></span></div></div>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<section>
		<div class="sm-acc__h"><h3><?php echo esc_html( sm_t( 'acc_addr' ) ); ?></h3><a href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-address' ) ); ?>"><?php echo esc_html( sm_t( 'acc_edit' ) ); ?></a></div>
		<div class="sm-acc__addr"><?php echo $sm_addr ? wp_kses_post( wc_get_account_formatted_address( 'billing' ) ) : esc_html( sm_t( 'acc_noaddr' ) ); ?></div>
	</section>
</div>
