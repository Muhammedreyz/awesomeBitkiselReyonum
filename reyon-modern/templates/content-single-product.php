<?php
/**
 * Single product (Reyon Modern). Pack tiles switch the page in place: price,
 * photos, title, address bar and the add-to-cart target change without a reload.
 */
defined( 'ABSPATH' ) || exit;

global $product;

do_action( 'woocommerce_before_single_product' );
if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput
	return;
}

$members = sm_family_members( sm_family( $product ) );
$ids     = array_map( function ( $m ) { return $m->get_id(); }, $members );
if ( ! in_array( $product->get_id(), $ids, true ) ) {
	$members = array( $product );
}
$rating  = (float) $product->get_average_rating();
$reviews = (int) $product->get_review_count();
$brand   = preg_match( '/^(Sidra|Sıdra|Mysem)\b/u', $product->get_name(), $bm ) ? $bm[1] : get_bloginfo( 'name' );
$can_buy = $product->is_purchasable() && $product->is_in_stock();
$free    = reyon_modern_free_shipping_min();
$short   = apply_filters( 'woocommerce_short_description', $product->get_short_description() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'sm-pdp', $product ); ?> data-pid="<?php echo esc_attr( $product->get_id() ); ?>">
	<script type="application/json" id="sm-pdp-data"><?php echo wp_json_encode( reyon_modern_pack_data( $members ) ); ?></script>
	<div class="sm-pdp__top">
		<div class="sm-gal" data-f="gal"><?php echo reyon_modern_gallery_html( $product ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>

		<div class="sm-pdp__info">
			<div class="sm-pdp__brand"><?php echo esc_html( $brand ); ?><span><?php echo reyon_modern_icon( 'shield' ); // phpcs:ignore ?><?php echo esc_html( sm_t( 'seller' ) ); ?></span></div>
			<h1 class="sm-pdp__title product_title" data-f="title"><?php echo esc_html( $product->get_name() ); ?></h1>
			<?php if ( $reviews > 0 ) : ?>
				<a class="sm-pdp__rate" href="#sm-reviews"><span class="sm-stars"><i aria-hidden="true"><span style="width:<?php echo esc_attr( ( $rating / 5 ) * 100 ); ?>%"></span></i><b><?php echo esc_html( number_format_i18n( $rating, 1 ) ); ?></b></span><span><?php echo esc_html( sm_t( 'reviews_n', array( 'n' => number_format_i18n( $reviews ) ) ) ); ?></span></a>
			<?php endif; ?>

			<div data-f="price"><?php echo reyon_modern_price_box( $product ); // phpcs:ignore ?></div>
			<?php echo reyon_modern_pdp_coupon(); // phpcs:ignore ?>

			<?php echo reyon_modern_pack_tiles( $product, $members ); // phpcs:ignore ?>

			<?php if ( sm_is_addon_only( $product ) ) : ?><p class="sm-addon-note"><?php echo esc_html( sm_t( 'addon_note' ) ); ?></p><?php endif; ?>

			<div class="sm-buy">
				<?php if ( $can_buy ) : ?>
					<div class="sm-qty sm-qty--lg"><button type="button" data-pq="-1" aria-label="−">−</button><output data-f="qty">1</output><button type="button" data-pq="1" aria-label="+">+</button></div>
					<button type="button" class="sm-btn sm-btn--gold sm-buy__add" data-pdp-add><?php echo reyon_modern_icon( 'cart' ); // phpcs:ignore ?><?php echo esc_html( sm_t( 'add' ) ); ?></button>
					<button type="button" class="sm-btn sm-btn--dark sm-buy__now" data-pdp-add="now"><?php echo esc_html( sm_t( 'buy_now' ) ); ?></button>
				<?php else : ?>
					<p class="sm-out"><?php echo esc_html( sm_t( 'out_of_stock' ) ); ?></p>
				<?php endif; ?>
			</div>

			<ul class="sm-facts">
				<li><?php echo reyon_modern_icon( 'cash' ); // phpcs:ignore ?><span><b><?php echo esc_html( sm_t( 'd1' ) ); ?></b><?php echo esc_html( sm_t( 'f_cash' ) ); ?></span></li>
				<?php if ( $free > 0 ) : ?><li><?php echo reyon_modern_icon( 'truck' ); // phpcs:ignore ?><span><b><?php echo esc_html( sm_t( 'free_ship' ) ); ?></b><?php echo esc_html( sm_t( 'cp_min', array( 'min' => reyon_modern_price_text( $free ) ) ) ); ?></span></li><?php endif; ?>
				<li><?php echo reyon_modern_icon( 'return' ); // phpcs:ignore ?><span><b><?php echo esc_html( sm_t( 'd3' ) ); ?></b><?php echo esc_html( sm_t( 'f_ret_s' ) ); ?></span></li>
			</ul>

			<?php if ( $short ) : ?>
				<div class="sm-pdp__short"><?php echo wp_kses_post( $short ); ?><a href="#sm-desc"><?php echo esc_html( sm_t( 'read_more' ) ); ?></a></div>
			<?php endif; ?>

			<?php echo reyon_modern_pdp_extras( $product ); // phpcs:ignore ?>
		</div>
	</div>

	<nav class="sm-pdp__tabs" aria-label="<?php echo esc_attr( sm_t( 'info' ) ); ?>">
		<a href="#sm-desc"><?php echo esc_html( sm_t( 'desc_t' ) ); ?></a>
		<?php if ( comments_open() || $reviews ) : ?><a href="#sm-reviews"><?php echo esc_html( sm_t( 'reviews_t' ) ); ?><?php echo $reviews ? ' (' . esc_html( $reviews ) . ')' : ''; ?></a><?php endif; ?>
		<a href="#sm-payship"><?php echo esc_html( sm_t( 'payship' ) ); ?></a>
	</nav>

	<section class="sm-pdp__sec" id="sm-desc">
		<h2><?php echo esc_html( sm_t( 'desc_t' ) ); ?></h2>
		<div class="sm-prose"><?php the_content(); ?></div>
	</section>

	<?php if ( comments_open() || $reviews ) : ?>
		<section class="sm-pdp__sec" id="sm-reviews"><?php echo reyon_modern_reviews_html( $product ); // phpcs:ignore ?></section>
	<?php endif; ?>

	<section class="sm-pdp__sec" id="sm-payship">
		<h2><?php echo esc_html( sm_t( 'payship' ) ); ?></h2>
		<div class="sm-deliv">
			<div><?php echo reyon_modern_icon( 'cash' ); // phpcs:ignore ?><span><strong><?php echo esc_html( sm_t( 'd1' ) ); ?></strong><span><?php echo esc_html( sm_t( 'd1s' ) ); ?></span></span></div>
			<div><?php echo reyon_modern_icon( 'truck' ); // phpcs:ignore ?><span><strong><?php echo esc_html( sm_t( 'd2' ) ); ?></strong><span><?php echo esc_html( sm_t( 'd2s', array( 'free' => reyon_modern_price_text( $free ) ) ) ); ?></span></span></div>
			<div><?php echo reyon_modern_icon( 'return' ); // phpcs:ignore ?><span><strong><?php echo esc_html( sm_t( 'd3' ) ); ?></strong><span><?php echo esc_html( sm_t( 'd3s' ) ); ?></span></span></div>
		</div>
	</section>

	<?php
	$related = array_filter( array_map( 'wc_get_product', wc_get_related_products( $product->get_id(), 10 ) ) );
	$related = array_filter( $related, function ( $r ) { return $r->is_visible() && ! sm_is_addon_only( $r ); } );
	if ( $related ) :
		?>
		<section class="sm-sec"><div class="sm-sec__h"><h2><?php echo esc_html( sm_t( 'related' ) ); ?></h2></div><?php echo reyon_modern_card_grid( $related, 'sm-rail' ); // phpcs:ignore ?></section>
	<?php endif; ?>
</div>
<?php
if ( isset( WC()->structured_data ) ) {
	WC()->structured_data->generate_product_data( $product );
}
do_action( 'woocommerce_after_single_product' );
