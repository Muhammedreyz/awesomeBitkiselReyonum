<?php
/**
 * Ayarlar → Reyon Modern.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', 'reyon_modern_admin_menu' );
function reyon_modern_admin_menu() {
	add_options_page( 'Reyon Modern', 'Reyon Modern', 'manage_options', 'reyon-modern', 'reyon_modern_admin_page' );
}

add_action( 'admin_init', 'reyon_modern_register_setting' );
function reyon_modern_register_setting() {
	register_setting( 'reyon_modern', 'reyon_modern', array( 'type' => 'array', 'sanitize_callback' => 'reyon_modern_sanitize' ) );
}

function reyon_modern_fields() {
	return array(
		'enable_design'   => array( 'Yeni tasarım', 'checkbox', 'Header, kartlar, ana sayfa ve sayfa düzeni. Kapatınca site eski görünümüne döner.' ),
		'enable_i18n'     => array( 'Türkçe mağaza metinleri', 'checkbox', 'İngilizce kalan WooCommerce metinlerini Türkçe sayfalarda düzeltir.' ),
		'enable_checkout' => array( 'Ödeme sayfası düzeni', 'checkbox', 'Adım göstergesi, alan sırası, güven kutusu.' ),
		'enable_upsell'   => array( 'Upsell ve downsell', 'checkbox', 'Pakete yükseltme, küçük paket önerisi, deneme boyu, kargo açığı önerileri, ödeme adımında ürün ekleme.' ),
		'enable_currency' => array( 'Bilgi amaçlı döviz', 'checkbox', 'USD, EUR, RUB, KZT gösterimi. Ödeme her zaman TL alınır.' ),
		'phone'           => array( 'Telefon (uluslararası)', 'text', 'Örn. +90 531 862 41 41' ),
		'phone_local'     => array( 'Telefon (görünen)', 'text', 'Örn. 0531 862 41 41' ),
		'whatsapp'        => array( 'WhatsApp numarası', 'text', 'Ülke koduyla, örn. 905318624141. Boşsa buton gösterilmez.' ),
		'tawk'            => array( 'Tawk.to canlı destek', 'text', 'Tawk.to kimliği (örn. 5d0ccb9253d10a56bd7b37ab/default). Boşsa sohbet penceresi yüklenmez.' ),
		'gsc_verify'      => array( 'Google Search Console doğrulama kodu', 'text', 'Search Console → Mülk ekle → URL öneki → HTML etiketi. Etiketin tamamını ya da yalnızca content="…" içindeki kodu yapıştırın.' ),
		'ga4'             => array( 'Google Analytics 4 ölçüm kimliği', 'text', 'G- ile başlayan kimlik (Analytics → Yönetici → Veri akışları). Boş = etiket eklenmez.' ),
		'support_hours'   => array( 'Destek saatleri', 'text', '' ),
		'enable_coupons'  => array( 'Kuponlar', 'checkbox', 'Sepette ve ürün sayfasında kampanya kuponları, siparişten sonra ödül kuponu.' ),
		'cp_first'        => array( 'İlk siparişe özel indirim (TL)', 'number', 'Kod: ILK + tutar (örn. ILK75). Aynı e-posta veya telefonla önceki siparişi olanlar kullanamaz. 0 = kapalı.' ),
		'cp_first_min'    => array( 'İlk sipariş kuponu alt sepet tutarı (TL)', 'number', '' ),
		'cp_month'        => array( 'Bu aya özel indirim (TL)', 'number', 'Kod ayın adıyla oluşur (örn. KASIM50) ve ay sonunda biter. 0 = kapalı.' ),
		'cp_month_min'    => array( 'Ay kuponu alt sepet tutarı (TL)', 'number', '' ),
		'cp_day'          => array( 'Bugüne özel indirim (TL)', 'number', 'Kod: BUGUN + tutar. Yalnızca aşağıda seçilen gün geçerlidir; gece 23:59\'da biter.' ),
		'cp_day_min'      => array( 'Bugüne özel alt sepet tutarı (TL)', 'number', '' ),
		'cp_day_date'     => array( 'Bugüne özel kampanya günü', 'date', 'Boş = kapalı. Her gün kendiliğinden yenilenen "bugüne özel" yanıltıcı reklam sayılabilir; gerçek kampanya günlerinde açın.' ),
		'rw_amount'       => array( 'Sipariş sonrası ödül kuponu (TL)', 'number', 'Her siparişten sonra müşteriye bir sonraki alışveriş için tek kullanımlık kod verilir (teşekkür sayfası ve e-posta). İptal/iade edilen siparişin kuponu silinir. 0 = kapalı.' ),
		'rw_loyal'        => array( 'Sadık müşteri ödülü (TL)', 'number', 'Belirli sayıda önceki siparişi olanlara verilen daha büyük ödül.' ),
		'rw_loyal_after'  => array( 'Sadık müşteri için önceki sipariş sayısı', 'number', '' ),
		'rw_min'          => array( 'Ödül kuponu alt sepet tutarı (TL)', 'number', 'Ödül kuponu bu tutar ve üzeri sepette kullanılabilir.' ),
		'rw_days'         => array( 'Ödül kuponu geçerlilik (gün)', 'number', '' ),
		'rw_earn_min'     => array( 'Ödül için gereken sipariş tutarı (TL)', 'number', '0 = her siparişe ödül.' ),
		'enable_cod_fee'  => array( 'Kapıda ödeme hizmet bedeli', 'checkbox', 'Kargo firmasının tahsilatlı gönderi tarifesi (TK 1) + KDV + aşağıdaki kâr payı, 5 TL\'ye yuvarlanarak siparişe eklenir. Sepette de gösterilir.' ),
		'cod_margin'      => array( 'Kapıda ödeme kâr payı (TL)', 'number', 'Tarifenin üstüne eklenen tutar.' ),
		'cod_vat'         => array( 'Tarife KDV oranı (%)', 'number', '' ),
	);
}

function reyon_modern_sanitize( $input ) {
	$out = array();
	foreach ( reyon_modern_fields() as $key => $f ) {
		$v           = isset( $input[ $key ] ) ? $input[ $key ] : '';
		if ( 'gsc_verify' === $key && preg_match( '/content=["\\\']*([A-Za-z0-9_\-]{20,80})/', (string) $v, $gm ) ) {
			$v = $gm[1]; // a pasted <meta> tag keeps only its code
		}
		if ( 'checkbox' === $f[1] ) {
			$out[ $key ] = $v ? 1 : 0;
		} elseif ( 'number' === $f[1] ) {
			$out[ $key ] = max( 0, (float) str_replace( ',', '.', (string) $v ) );
		} elseif ( 'date' === $f[1] ) {
			$out[ $key ] = preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $v ) ? $v : '';
		} else {
			$out[ $key ] = sanitize_text_field( $v );
		}
	}
	delete_option( 'reyon_modern_cp_state' ); // rewrite campaign coupons with the new values
	return $out;
}

add_action( 'admin_post_reyon_modern_seed', 'reyon_modern_handle_seed' );
function reyon_modern_handle_seed() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_die( 'Yetki yok.' );
	}
	check_admin_referer( 'reyon_modern_seed' );
	$prices = array(
		'maxstick' => isset( $_POST['price_maxstick'] ) ? (float) str_replace( ',', '.', sanitize_text_field( wp_unslash( $_POST['price_maxstick'] ) ) ) : 69,
		'redstick' => isset( $_POST['price_redstick'] ) ? (float) str_replace( ',', '.', sanitize_text_field( wp_unslash( $_POST['price_redstick'] ) ) ) : 39,
		'plusstick' => isset( $_POST['price_plusstick'] ) ? (float) str_replace( ',', '.', sanitize_text_field( wp_unslash( $_POST['price_plusstick'] ) ) ) : 99,
		'mysemplusstick' => isset( $_POST['price_mysemplusstick'] ) ? (float) str_replace( ',', '.', sanitize_text_field( wp_unslash( $_POST['price_mysemplusstick'] ) ) ) : 99,
	);
	set_transient( 'reyon_modern_seed_log', reyon_modern_run_seed( $prices ), 600 );
	wp_safe_redirect( admin_url( 'options-general.php?page=reyon-modern&seeded=1' ) );
	exit;
}

function reyon_modern_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$opts = reyon_modern_opt();
	$fx   = get_option( 'reyon_modern_fx' );
	$log  = get_transient( 'reyon_modern_seed_log' );
	?>
	<div class="wrap">
		<h1>Reyon Modern <small style="font-weight:400">v<?php echo esc_html( REYON_MODERN_VERSION ); ?></small></h1>
		<?php if ( reyon_modern_is_staging() ) : ?><div class="notice notice-warning inline"><p><strong>Staging:</strong> bu kopyada e-posta gönderimi kapalı.</p></div><?php endif; ?>
		<p>Ana sayfa için sayfa içeriğine <code>[reyon_home]</code> yazın. Ücretsiz kargo eşiği WooCommerce kargo ayarlarından okunur: <strong><?php echo esc_html( reyon_modern_price_text( reyon_modern_free_shipping_min() ) ); ?></strong>.
		Döviz kurları: <?php echo is_array( $fx ) ? esc_html( wp_date( 'd.m.Y H:i', $fx['updated'] ) ) : 'henüz alınmadı'; ?>.</p>

		<h2>1. Ürün serileri ve tek stick ürünleri</h2>
		<p>Mevcut ürünleri serilere bağlar (tekli / 3'lü / 6'lı / 10'lu kutu) ve tek stick ürünlerini oluşturur. Tekrar çalıştırmak güvenlidir; var olan stick ürünü yeniden oluşturulmaz.
		<?php $seeded = get_option( 'reyon_modern_seeded' ); echo $seeded ? 'Son çalıştırma: ' . esc_html( wp_date( 'd.m.Y H:i', $seeded ) ) . '.' : ''; ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="reyon_modern_seed">
			<?php wp_nonce_field( 'reyon_modern_seed' ); ?>
			<label>Maximum Power tek stick fiyatı (TL) <input type="text" name="price_maxstick" value="69" size="6"></label>
			&nbsp; <label>Red tek stick fiyatı (TL) <input type="text" name="price_redstick" value="39" size="6"></label>
			&nbsp; <label>Maximum Power Plus tek stick (TL) <input type="text" name="price_plusstick" value="99" size="6"></label>
			&nbsp; <label>Mysem Life Plus tek stick (TL) <input type="text" name="price_mysemplusstick" value="99" size="6"></label>
			<?php submit_button( 'Serileri uygula', 'secondary', 'submit', false ); ?>
		</form>
		<?php if ( $log ) : ?><pre style="background:#fff;padding:10px;max-height:240px;overflow:auto"><?php echo esc_html( implode( "\n", $log ) ); ?></pre><?php endif; ?>

		<?php reyon_modern_tools_panel(); ?>
		<h3>Kapıda ödeme bedelleri (şu anki ayarlarla)</h3>
		<p><?php foreach ( array( 300, 450, 550, 1000, 2000, 3000, 4500, 6000, 8000 ) as $sm_v ) { echo esc_html( number_format_i18n( $sm_v ) . ' TL sipariş → ' . reyon_modern_cod_fee( $sm_v ) . ' TL' ) . '<br>'; } ?></p>

		<h2>2. Ayarlar</h2>
		<form method="post" action="options.php">
			<?php settings_fields( 'reyon_modern' ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( reyon_modern_fields() as $key => $f ) : ?>
					<tr><th scope="row"><label for="sm-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $f[0] ); ?></label></th><td>
					<?php if ( 'checkbox' === $f[1] ) : ?>
						<label><input type="checkbox" id="sm-<?php echo esc_attr( $key ); ?>" name="reyon_modern[<?php echo esc_attr( $key ); ?>]" value="1" <?php checked( $opts[ $key ] ); ?>> <?php echo esc_html( $f[2] ); ?></label>
					<?php else : ?>
						<input class="regular-text" type="<?php echo esc_attr( 'text' === $f[1] ? 'text' : $f[1] ); ?>" id="sm-<?php echo esc_attr( $key ); ?>" name="reyon_modern[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $opts[ $key ] ); ?>"><?php if ( $f[2] ) : ?><p class="description"><?php echo esc_html( $f[2] ); ?></p><?php endif; ?>
					<?php endif; ?>
					</td></tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button( 'Kaydet' ); ?>
		</form>
	</div>
	<?php
}

add_filter( 'plugin_action_links_' . plugin_basename( REYON_MODERN_FILE ), 'reyon_modern_action_links' );
function reyon_modern_action_links( $links ) {
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=reyon-modern' ) ) . '">Ayarlar</a>' );
	return $links;
}
