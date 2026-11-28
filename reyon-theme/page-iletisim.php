<?php
/**
 * Contact page (slug "iletisim"): ways to reach the shop as cards, the contact
 * form from the page content (Quform shortcode) in a card, and quick answers.
 * Phone and hours come from the Reyon Modern settings; the e-mail address and
 * the form are read from the page itself, so editing the page still works.
 */
get_header();
while ( have_posts() ) :
	the_post();
	$sd_raw   = get_post_field( 'post_content', get_the_ID() );
	$sd_email = preg_match( '/mailto:([^"\'>\s]+)/i', $sd_raw, $m ) ? sanitize_email( $m[1] ) : get_option( 'admin_email' );
	$sd_form  = preg_match( '/\[(quform|contact-form-7|wpforms)[^\]]*\]/i', $sd_raw, $f ) ? do_shortcode( $f[0] ) : '';
	$sd_plug  = function_exists( 'reyon_modern_opt' );
	$sd_t     = function ( $k, $fb, $v = array() ) { return function_exists( 'sm_t' ) ? sm_t( $k, $v ) : $fb; };
	$sd_tel   = $sd_plug ? reyon_modern_opt( 'phone_local' ) : '';
	$sd_wa    = $sd_plug ? reyon_modern_whatsapp_href( reyon_modern_opt( 'whatsapp' ) ) : '';
	?>
	<div class="sd-container">
		<header class="sd-contact-hero">
			<nav class="woocommerce-breadcrumb" aria-label="Breadcrumb"><a href="<?php echo esc_url( function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' ) ); ?>"><?php echo esc_html( $sd_t( 'home', 'Anasayfa' ) ); ?></a> / <?php the_title(); ?></nav>
			<h1><?php echo esc_html( $sd_t( 'c_contact_t', 'Bize ulaşın' ) ); ?></h1>
			<p>Sipariş, ürünler, kargo, bayilik ve distribütörlük için bize her gün ulaşabilirsiniz.</p>
		</header>

		<div class="sd-contact-cards">
			<?php if ( $sd_tel ) : ?>
				<a class="sd-cc sd-cc--main" href="<?php echo esc_attr( reyon_modern_tel_href( reyon_modern_opt( 'phone' ) ) ); ?>">
					<span class="sd-cc__i"><?php echo reyon_modern_icon( 'phone' ); // phpcs:ignore ?></span>
					<span><small><?php echo esc_html( $sd_t( 'f_support_t', 'Sipariş ve destek hattı' ) ); ?></small><strong dir="ltr"><?php echo esc_html( $sd_tel ); ?></strong><em><?php echo esc_html( $sd_t( 'f_hours', '', array( 'h' => reyon_modern_opt( 'support_hours' ) ) ) ); ?></em></span>
				</a>
			<?php endif; ?>
			<?php if ( $sd_wa ) : ?>
				<a class="sd-cc" href="<?php echo esc_url( $sd_wa ); ?>" target="_blank" rel="noopener">
					<span class="sd-cc__i is-wa"><?php echo reyon_modern_icon( 'chat' ); // phpcs:ignore ?></span>
					<span><small>WhatsApp</small><strong><?php echo esc_html( $sd_t( 'f_wa', 'WhatsApp' ) ); ?></strong><em>Hızlı yanıt</em></span>
				</a>
			<?php endif; ?>
			<?php if ( $sd_email ) : ?>
				<a class="sd-cc" href="mailto:<?php echo esc_attr( $sd_email ); ?>">
					<span class="sd-cc__i"><?php echo $sd_plug ? reyon_modern_icon( 'mail' ) : ''; // phpcs:ignore ?></span>
					<span><small>E-posta</small><strong><?php echo esc_html( $sd_email ); ?></strong><em>Bayilik ve distribütörlük</em></span>
				</a>
			<?php endif; ?>
		</div>

		<div class="sd-contact-grid">
			<section class="sd-card sd-contact-form">
				<h2>Bize yazın</h2>
				<p class="sd-muted">Formu doldurun, en kısa sürede dönüş yapalım.</p>
				<?php echo $sd_form ? $sd_form : '<div class="sd-entry">' . apply_filters( 'the_content', $sd_raw ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</section>
			<?php if ( $sd_plug ) : ?>
				<aside class="sd-contact-faq">
					<h2>Sık sorulanlar</h2>
					<details open><summary><?php echo esc_html( sm_t( 'd1' ) ); ?></summary><p><?php echo esc_html( sm_t( 'd1s' ) ); ?></p></details>
					<details><summary><?php echo esc_html( sm_t( 'd2' ) ); ?></summary><p><?php echo esc_html( sm_t( 'd2s', array( 'free' => reyon_modern_price_text( reyon_modern_free_shipping_min() ) ) ) ); ?></p></details>
					<details><summary><?php echo esc_html( sm_t( 'd3' ) ); ?></summary><p><?php echo esc_html( sm_t( 'd3s' ) ); ?></p></details>
					<details><summary>Bayilik ve distribütörlük</summary><p>Bayilik ve toptan satış için <a href="mailto:<?php echo esc_attr( $sd_email ); ?>"><?php echo esc_html( $sd_email ); ?></a> adresine yazın veya bizi arayın.</p></details>
				</aside>
			<?php endif; ?>
		</div>
	</div>
	<?php
endwhile;
?>
<script>document.querySelectorAll('.sd-contact-form .quform-submit, .sd-contact-form .quform-button-text').forEach(function (b) { if (/^\s*Send\s*$/i.test(b.textContent)) { b.textContent = 'Gönder'; } });</script>
<?php
get_footer();
