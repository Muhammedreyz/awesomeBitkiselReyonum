<?php
get_header();
?>
<div class="sd-container sd-narrow">
	<div class="sd-card sd-entry" style="text-align:center">
		<h1><?php esc_html_e( 'Sayfa bulunamadı', 'reyon' ); ?></h1>
		<p><?php esc_html_e( 'Aradığınız sayfa taşınmış ya da kaldırılmış olabilir.', 'reyon' ); ?></p>
		<p><a class="button" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Ürünlere göz at', 'reyon' ); ?></a></p>
	</div>
</div>
<?php
get_footer();
