<?php
/**
 * Hesabım → addresses as cards.
 */
defined( 'ABSPATH' ) || exit;

$sm_c = WC()->customer;
?>
<div class="sm-addrs">
	<?php foreach ( array( 'billing' => sm_t( 'addr_main' ), 'shipping' => sm_t( 'addr_other' ) ) as $sm_type => $sm_title ) : ?>
		<?php $sm_has = $sm_c && '' !== $sm_c->{"get_{$sm_type}_address_1"}(); ?>
		<section class="sm-addr">
			<h3><?php echo esc_html( $sm_title ); ?></h3>
			<address><?php echo $sm_has ? wp_kses_post( reyon_modern_address_lines( $sm_c, $sm_type ) ) : esc_html( sm_t( 'acc_noaddr' ) ); ?></address>
			<a class="sm-btn sm-btn--line" href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address', $sm_type ) ); ?>"><?php echo esc_html( $sm_has ? sm_t( 'acc_edit' ) : sm_t( 'addr_add' ) ); ?></a>
		</section>
	<?php endforeach; ?>
</div>
