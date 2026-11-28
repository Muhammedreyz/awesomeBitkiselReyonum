<?php
/**
 * Pages. Home and the shop flow (cart, checkout, account) get the full width;
 * content pages get a title band, the corporate/info page navigation and a
 * readable text column.
 */
get_header();
while ( have_posts() ) :
	the_post();
	if ( is_front_page() ) {
		the_content();
		continue;
	}
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		echo '<div class="sd-container">';
		if ( ! is_cart() ) {
			echo '<h1 class="sd-page-title">' . esc_html( get_the_title() ) . '</h1>';
		}
		// Only the shop form: older page builder blocks around it are left out.
		if ( is_cart() ) {
			echo do_shortcode( '[woocommerce_cart]' );
		} elseif ( is_checkout() ) {
			echo do_shortcode( '[woocommerce_checkout]' );
		} else {
			the_content();
		}
		echo '</div>';
		continue;
	}
	$sd_groups = array_slice( reyon_theme_footer_columns(), 1, null, true );
	$sd_here   = get_permalink();
	?>
	<div class="sd-container">
		<header class="sd-page-head">
			<nav class="woocommerce-breadcrumb" aria-label="Breadcrumb"><a href="<?php echo esc_url( function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' ) ); ?>"><?php echo esc_html( function_exists( 'sm_t' ) ? sm_t( 'home' ) : 'Anasayfa' ); ?></a> / <?php the_title(); ?></nav>
			<h1><?php the_title(); ?></h1>
		</header>
		<div class="sd-page-grid">
			<aside class="sd-page-nav">
				<?php foreach ( $sd_groups as $title => $links ) : ?>
					<?php if ( $links ) : ?>
						<nav aria-label="<?php echo esc_attr( $title ); ?>"><h2><?php echo esc_html( $title ); ?></h2>
							<?php foreach ( $links as $l ) : ?><a href="<?php echo esc_url( $l[1] ); ?>"<?php echo untrailingslashit( $l[1] ) === untrailingslashit( $sd_here ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $l[0] ); ?></a><?php endforeach; ?>
						</nav>
					<?php endif; ?>
				<?php endforeach; ?>
				<?php if ( function_exists( 'reyon_modern_opt' ) ) : ?>
					<div class="sd-help"><strong><?php echo esc_html( sm_t( 'f_help' ) ); ?></strong><?php echo esc_html( sm_t( 'f_hours', array( 'h' => reyon_modern_opt( 'support_hours' ) ) ) ); ?><br><a href="<?php echo esc_attr( reyon_modern_tel_href( reyon_modern_opt( 'phone' ) ) ); ?>" dir="ltr"><?php echo esc_html( reyon_modern_opt( 'phone_local' ) ); ?></a></div>
				<?php endif; ?>
			</aside>
			<article class="sd-card sd-entry"><?php the_content(); ?></article>
		</div>
	</div>
	<?php
endwhile;
get_footer();
