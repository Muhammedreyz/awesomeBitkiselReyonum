</main>
<?php
$sd_has_plugin = function_exists( 'reyon_modern_opt' );
$sd_langs      = function_exists( 'pll_the_languages' ) ? (array) pll_the_languages( array( 'raw' => 1, 'hide_if_empty' => 0 ) ) : array();
?>
<footer class="sd-footer">
	<?php if ( $sd_has_plugin ) : ?>
		<?php
		$sd_free = reyon_modern_free_shipping_min();
		$sd_fee  = reyon_modern_flat_fee();
		$sd_rows = array(
			array( 'cash', sm_t( 'a1' ), sm_t( 'a1s' ) ),
			array( 'truck', sm_t( 'a2', array( 'free' => reyon_modern_price_text( $sd_free ) ) ), $sd_fee ? sm_t( 'a2s', array( 'fee' => reyon_modern_price_text( $sd_fee ) ) ) : '' ),
			array( 'box', sm_t( 'a3' ), sm_t( 'a3s' ) ),
			array( 'chat', sm_t( 'a4' ), sm_t( 'a4s' ) ),
		);
		?>
		<div class="sd-footer__assure"><div class="sd-container">
			<?php foreach ( $sd_rows as $r ) : ?>
				<div><?php echo reyon_modern_icon( $r[0] ); // phpcs:ignore ?><span><strong><?php echo esc_html( $r[1] ); ?></strong><span><?php echo esc_html( $r[2] ); ?></span></span></div>
			<?php endforeach; ?>
		</div></div>
	<?php endif; ?>

	<div class="sd-container sd-footer__grid">
		<div class="sd-footer__brand">
			<a class="sd-footer__logo" href="<?php echo esc_url( function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' ) ); ?>">
				<?php $sd_logo = $sd_has_plugin ? reyon_modern_logo_url() : ''; ?>
				<?php if ( $sd_logo ) : ?><img src="<?php echo esc_url( $sd_logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="80" height="46" loading="lazy"><?php else : ?><strong><?php bloginfo( 'name' ); ?></strong><?php endif; ?>
			</a>
			<?php if ( $sd_has_plugin ) : ?>
				<p><?php echo esc_html( sm_t( 'f_help_s' ) ); ?></p>
				<a class="sd-footer__tel" href="<?php echo esc_attr( reyon_modern_tel_href( reyon_modern_opt( 'phone' ) ) ); ?>"><small><?php echo esc_html( sm_t( 'f_support_t' ) . ' · ' . sm_t( 'f_hours', array( 'h' => reyon_modern_opt( 'support_hours' ) ) ) ); ?></small><strong dir="ltr"><?php echo esc_html( reyon_modern_opt( 'phone_local' ) ); ?></strong></a>
				<?php $sd_wa = reyon_modern_whatsapp_href( reyon_modern_opt( 'whatsapp' ) ); ?>
				<?php if ( $sd_wa ) : ?><br><a class="sd-footer__wa" href="<?php echo esc_url( $sd_wa ); ?>" target="_blank" rel="noopener"><?php echo reyon_modern_icon( 'chat' ); // phpcs:ignore ?><?php echo esc_html( sm_t( 'f_wa' ) ); ?></a><?php endif; ?>
			<?php endif; ?>
		</div>
		<?php foreach ( reyon_theme_footer_columns() as $title => $links ) : ?>
			<?php if ( $links ) : ?>
				<div><h2 class="sd-footer__h"><?php echo esc_html( $title ); ?></h2><ul>
					<?php foreach ( $links as $l ) : ?><li><a href="<?php echo esc_url( $l[1] ); ?>"><?php echo esc_html( $l[0] ); ?></a></li><?php endforeach; ?>
				</ul></div>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>

	<div class="sd-footer__bottom"><div class="sd-container">
		<span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
		<?php if ( $sd_has_plugin ) : ?>
			<span class="sd-footer__pay"><span><?php echo reyon_modern_icon( 'cash' ); // phpcs:ignore ?><?php echo esc_html( sm_t( 'f_cod' ) ); ?></span></span>
		<?php endif; ?>
		<?php if ( count( $sd_langs ) > 1 ) : ?>
			<nav class="sd-footer__langs" aria-label="Language"><?php foreach ( $sd_langs as $l ) : ?><a href="<?php echo esc_url( $l['url'] ); ?>" hreflang="<?php echo esc_attr( $l['slug'] ); ?>" aria-current="<?php echo ! empty( $l['current_lang'] ) ? 'true' : 'false'; ?>"><?php echo esc_html( strtoupper( $l['slug'] ) ); ?></a><?php endforeach; ?></nav>
		<?php endif; ?>
	</div></div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
