<?php
/**
 * E-posta pazarlama: "Yenilendik" kupon kampanyası, sepette ürün bırakanlara
 * hatırlatma ve her pazarlama e-postasında abonelikten çıkma.
 *
 * - Kampanya: belirli sayıda (varsayılan 2) gerçek siparişi olan her e-posta
 *   adresine kişiye özel, tek kullanımlık bir WooCommerce kuponu açılır ve
 *   e-postayla gönderilir. Kupon sepette ve ödeme adımında "Kuponlarım"
 *   kartlarında görünür (coupons.php, tür: renew).
 * - Sepet hatırlatma: ödeme adımında e-postasını yazıp siparişi bitirmeyen
 *   (ya da giriş yapmış ve sepetinde ürün bırakan) ziyaretçiye, ayarlanan
 *   süre sonra sepetini tek tıkla geri getiren bir e-posta gider.
 * - Abonelikten çıkanlar hiçbir pazarlama e-postası almaz. Sipariş
 *   e-postaları (WooCommerce) bundan etkilenmez.
 *
 * Yönetim: Ayarlar → Reyon E-posta.
 */
defined( 'ABSPATH' ) || exit;

/* ---------- Ayarlar ---------- */

function reyon_modern_mkt_opt( $key = null ) {
	$defaults = array(
		'rn_amount'     => 100,
		'rn_min'        => 300,
		'rn_days'       => 30,
		'rn_min_orders' => 2,
		'rn_subject'    => 'Yenilendik! Size özel {amount} indirim kuponu',
		'cb_amount'     => 100,
		'cb_min'        => 300,
		'cb_days'       => 30,
		'cb_subject'    => 'Sizi yeniden ağırlamak isteriz: ilk siparişinize özel {amount} indirim',
		'batch'         => 20,
		'ab_on'         => 0,
		'ab_delay'      => 1,
		'ab_second'     => 24,
	);
	$saved = get_option( 'reyon_modern_mkt', array() );
	$opts  = wp_parse_args( is_array( $saved ) ? $saved : array(), $defaults );
	return null === $key ? $opts : ( isset( $opts[ $key ] ) ? $opts[ $key ] : null );
}

/* ---------- Kurulum: sepet tablosu ve zamanlayıcılar ---------- */

function reyon_modern_carts_table() {
	global $wpdb;
	return $wpdb->prefix . 'sm_carts';
}

add_action( 'init', 'reyon_modern_mkt_install', 5 );
function reyon_modern_mkt_install() {
	if ( '2' !== get_option( 'reyon_modern_mkt_db' ) ) {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$t = reyon_modern_carts_table();
		dbDelta(
			"CREATE TABLE $t (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			skey varchar(64) NOT NULL default '',
			email varchar(190) NOT NULL default '',
			name varchar(100) NOT NULL default '',
			lang varchar(5) NOT NULL default 'tr',
			cart longtext NOT NULL,
			total decimal(12,2) NOT NULL default 0,
			token varchar(32) NOT NULL default '',
			created datetime NOT NULL,
			updated datetime NOT NULL,
			sent1 datetime NULL,
			sent2 datetime NULL,
			order_id bigint(20) NOT NULL default 0,
			PRIMARY KEY  (id),
			KEY skey (skey),
			KEY email (email),
			KEY token (token)
			) " . $wpdb->get_charset_collate() . ';'
		);
		update_option( 'reyon_modern_mkt_db', '2', true );
	}
	if ( ! wp_next_scheduled( 'reyon_modern_abandon_cron' ) ) {
		wp_schedule_event( time() + 300, 'hourly', 'reyon_modern_abandon_cron' );
	}
	// A plugin update deactivates the plugin for a moment and clears the
	// campaign timers; a campaign that is still running gets its timer back.
	foreach ( array( 'renew', 'sorry' ) as $type ) {
		$k  = reyon_modern_camp_keys( $type );
		$st = get_option( $k['state'], array() );
		if ( ! empty( $st['running'] ) && ! empty( $st['queue'] ) && ! wp_next_scheduled( $k['hook'] ) ) {
			wp_schedule_event( time() + 30, 'sm_5min', $k['hook'] );
		}
	}
}

add_filter( 'cron_schedules', 'reyon_modern_mkt_schedules' );
function reyon_modern_mkt_schedules( $s ) {
	$s['sm_5min'] = array( 'interval' => 300, 'display' => 'Her 5 dakika (Sidra kampanya)' );
	return $s;
}

register_deactivation_hook( REYON_MODERN_FILE, 'reyon_modern_mkt_deactivate' );
function reyon_modern_mkt_deactivate() {
	wp_clear_scheduled_hook( 'reyon_modern_abandon_cron' );
	wp_clear_scheduled_hook( 'reyon_modern_rn_tick' );
	wp_clear_scheduled_hook( 'reyon_modern_cb_tick' );
}

/* ---------- Abonelikten çıkma ---------- */

function reyon_modern_mail_key( $email ) {
	return substr( hash_hmac( 'sha256', strtolower( trim( $email ) ), wp_salt( 'auth' ) . 'sm-mail' ), 0, 20 );
}

function reyon_modern_b64( $s ) {
	return rtrim( strtr( base64_encode( $s ), '+/', '-_' ), '=' ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions
}

function reyon_modern_unb64( $s ) {
	return (string) base64_decode( strtr( $s, '-_', '+/' ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions
}

function reyon_modern_unsub_url( $email ) {
	return add_query_arg(
		array(
			'sm_unsub' => reyon_modern_b64( strtolower( trim( $email ) ) ),
			'k'        => reyon_modern_mail_key( $email ),
		),
		home_url( '/' )
	);
}

function reyon_modern_is_unsub( $email ) {
	$list = get_option( 'reyon_modern_unsub', array() );
	return is_array( $list ) && isset( $list[ strtolower( trim( $email ) ) ] );
}

function reyon_modern_set_unsub( $email, $on = true ) {
	$list = get_option( 'reyon_modern_unsub', array() );
	$list = is_array( $list ) ? $list : array();
	$e    = strtolower( trim( $email ) );
	if ( $on ) {
		$list[ $e ] = time();
	} else {
		unset( $list[ $e ] );
	}
	update_option( 'reyon_modern_unsub', $list, false );
}

add_action( 'init', 'reyon_modern_unsub_page', 20 );
function reyon_modern_unsub_page() {
	if ( empty( $_GET['sm_unsub'] ) || empty( $_GET['k'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	nocache_headers();
	$email = reyon_modern_unb64( sanitize_text_field( wp_unslash( $_GET['sm_unsub'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$key   = sanitize_text_field( wp_unslash( $_GET['k'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$ok    = is_email( $email ) && hash_equals( reyon_modern_mail_key( $email ), $key );
	$post  = 'POST' === ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ); // phpcs:ignore
	$state = 'ask';
	if ( ! $ok ) {
		$state = 'bad';
	} elseif ( $post ) {
		// The button on this page and one-click unsubscribe from mail apps (RFC 8058) both POST here.
		$again = ! empty( $_POST['sm_resub'] ); // phpcs:ignore WordPress.Security.NonceVerification
		reyon_modern_set_unsub( $email, ! $again );
		$state = $again ? 'resub' : 'done';
	} elseif ( reyon_modern_is_unsub( $email ) ) {
		$state = 'done';
	}
	$texts = array(
		'ask'   => array( 'Abonelikten çık', sprintf( '<strong>%s</strong> adresine kampanya ve hatırlatma e-postası göndermeyi bırakalım mı? Siparişlerinizle ilgili bilgilendirme e-postaları gelmeye devam eder.', esc_html( $email ) ) ),
		'done'  => array( 'Abonelikten çıktınız', sprintf( '<strong>%s</strong> adresine artık kampanya ve hatırlatma e-postası göndermeyeceğiz. Siparişlerinizle ilgili bilgilendirmeler gelmeye devam eder.', esc_html( $email ) ) ),
		'resub' => array( 'Tekrar abone oldunuz', 'Kampanyalarımızdan yeniden e-postayla haberdar olacaksınız. Teşekkürler!' ),
		'bad'   => array( 'Bağlantı geçersiz', 'Bu bağlantı eksik ya da hatalı görünüyor. E-postadaki bağlantıyı tekrar deneyin ya da bize telefonla ulaşın: ' . esc_html( reyon_modern_opt( 'phone_local' ) ) ),
	);
	list( $title, $text ) = $texts[ $state ];
	$action = esc_url( add_query_arg( array( 'sm_unsub' => reyon_modern_b64( strtolower( $email ) ), 'k' => $key ), home_url( '/' ) ) );
	$logo   = function_exists( 'reyon_modern_logo_url' ) ? reyon_modern_logo_url() : '';
	status_header( 'bad' === $state ? 400 : 200 );
	header( 'Content-Type: text/html; charset=utf-8' );
	header( 'X-Robots-Tag: noindex, nofollow' );
	?>
<!doctype html>
<html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title><?php echo esc_html( $title . ' · ' . get_bloginfo( 'name' ) ); ?></title>
<style>
body{margin:0;background:#f4f1ec;font-family:Poppins,Arial,sans-serif;color:#1d1c1a}
.w{max-width:480px;margin:48px auto;padding:0 16px}
.c{background:#fff;border-radius:16px;padding:32px 28px;box-shadow:0 1px 3px rgba(0,0,0,.06);text-align:center}
img{height:48px;width:auto;margin-bottom:16px}
h1{font-size:22px;margin:0 0 12px}
p{font-size:15px;line-height:1.6;color:#5d5a55;margin:0 0 20px}
button,.b{display:inline-block;border:0;border-radius:10px;padding:13px 22px;font:600 15px Poppins,Arial,sans-serif;cursor:pointer;text-decoration:none}
.g{background:#dda642;color:#3b2314}.l{background:#fff;color:#5d5a55;border:1px solid #e4ddd2}
form{margin:0 0 12px}
</style></head>
<body><div class="w"><div class="c">
<?php if ( $logo ) : ?><img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"><?php endif; ?>
<h1><?php echo esc_html( $title ); ?></h1>
<p><?php echo wp_kses_post( $text ); ?></p>
<?php if ( 'ask' === $state ) : ?>
<form method="post" action="<?php echo $action; // phpcs:ignore ?>"><button class="g" type="submit">Evet, abonelikten çık</button></form>
<?php elseif ( 'done' === $state ) : ?>
<form method="post" action="<?php echo $action; // phpcs:ignore ?>"><input type="hidden" name="sm_resub" value="1"><button class="l" type="submit">Yanlışlıkla mı? Tekrar abone ol</button></form>
<?php endif; ?>
<a class="b l" href="<?php echo esc_url( home_url( '/' ) ); ?>">Siteye dön</a>
</div></div></body></html>
	<?php
	exit;
}

/* ---------- E-posta şablonu ---------- */

/**
 * Site görünümünde HTML e-posta.
 *
 * @param array $a title, pre (önizleme metni), body (HTML), cta, url, email (alıcı, abonelikten çıkma için), why
 */
function reyon_modern_mail_html( $a ) {
	$a      = wp_parse_args( $a, array( 'title' => '', 'pre' => '', 'body' => '', 'cta' => '', 'url' => '', 'email' => '', 'why' => '', 'lang' => 'tr' ) );
	$tr     = 'tr' === $a['lang'];
	$logo   = function_exists( 'reyon_modern_logo_url' ) ? reyon_modern_logo_url() : '';
	$site   = home_url( '/' );
	$phone  = reyon_modern_opt( 'phone_local' );
	$free   = function_exists( 'reyon_modern_free_shipping_min' ) ? reyon_modern_free_shipping_min() : 0;
	$free_t = $free > 0 ? number_format_i18n( $free ) . ' ₺' : '';
	$strip  = $tr ? 'Kapıda <b>nakit veya kartla</b> ödeme' . ( $free_t ? ' &nbsp;·&nbsp; <b>' . esc_html( $free_t ) . '</b> üzeri kargo bedava' : '' ) : 'Cash or card <b>on delivery</b>' . ( $free_t ? ' &nbsp;·&nbsp; free shipping over <b>' . esc_html( $free_t ) . '</b>' : '' );
	$unsub  = $a['email'] ? reyon_modern_unsub_url( $a['email'] ) : '#';
	$font   = "Poppins,'Segoe UI',Arial,Helvetica,sans-serif";
	$btn    = $a['cta'] ? '<table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" style="margin:28px auto 8px"><tr><td style="border-radius:12px;background:#dda642"><a href="' . esc_url( $a['url'] ) . '" style="display:inline-block;padding:15px 34px;font:700 16px ' . $font . ';color:#3b2314;text-decoration:none;border-radius:12px">' . esc_html( $a['cta'] ) . '</a></td></tr></table>' : '';
	$perks  = $tr
		? array( array( 'Kapıda ödeme', 'Nakit veya kartla' ), array( 'Hızlı kargo', $free_t ? $free_t . ' üzeri bedava' : 'Türkiye geneli' ), array( 'Destek hattı', $phone ) )
		: array( array( 'Pay on delivery', 'Cash or card' ), array( 'Fast shipping', $free_t ? 'Free over ' . $free_t : 'Across Turkey' ), array( 'Support', $phone ) );
	$perk_h = '';
	foreach ( $perks as $p ) {
		$perk_h .= '<td width="33%" style="padding:14px 6px;text-align:center;font:12px/1.5 ' . $font . ';color:#5d5a55"><strong style="display:block;font-size:13px;color:#1d1c1a">' . esc_html( $p[0] ) . '</strong>' . esc_html( $p[1] ) . '</td>';
	}
	$why = $a['why'] ? $a['why'] : ( $tr ? 'Bu e-postayı bitkiselreyonum.com üzerinden alışveriş yaptığınız için aldınız.' : 'You received this e-mail because you shopped at bitkiselreyonum.com.' );
	ob_start();
	?>
<!doctype html>
<html lang="<?php echo esc_attr( $a['lang'] ); ?>"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="x-apple-disable-message-reformatting">
<title><?php echo esc_html( $a['title'] ); ?></title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>a{color:#8a5d0f}@media (max-width:620px){.sm-p{padding:24px 20px!important}.sm-h1{font-size:22px!important}}</style>
</head>
<body style="margin:0;padding:0;background:#f4f1ec">
<div style="display:none;max-height:0;overflow:hidden;opacity:0;color:#f4f1ec"><?php echo esc_html( $a['pre'] ); ?>&#847;&zwnj;&nbsp;&#847;&zwnj;&nbsp;&#847;&zwnj;&nbsp;</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f4f1ec"><tr><td align="center" style="padding:24px 12px">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:600px">
<tr><td style="background:#3b2314;border-radius:16px 16px 0 0;padding:10px 16px;text-align:center;font:12px/1.5 <?php echo $font; // phpcs:ignore ?>;color:#f3e4c6"><?php echo wp_kses_post( $strip ); ?></td></tr>
<tr><td style="background:#ffffff;padding:22px 16px 18px;text-align:center;border-bottom:1px solid #efe9df">
<a href="<?php echo esc_url( $site ); ?>" style="text-decoration:none"><?php if ( $logo ) : ?><img src="<?php echo esc_url( $logo ); ?>" alt="Sidra Bitkisel" height="54" style="height:54px;width:auto;border:0"><?php else : ?><strong style="font:700 22px <?php echo $font; // phpcs:ignore ?>;color:#3b2314">Sidra Bitkisel</strong><?php endif; ?></a>
</td></tr>
<tr><td class="sm-p" style="background:#ffffff;padding:32px 40px 30px;font:15px/1.65 <?php echo $font; // phpcs:ignore ?>;color:#1d1c1a">
<h1 class="sm-h1" style="margin:0 0 16px;font:700 26px/1.3 <?php echo $font; // phpcs:ignore ?>;color:#1d1c1a"><?php echo esc_html( $a['title'] ); ?></h1>
<?php echo $a['body']; // phpcs:ignore -- built from escaped parts by the callers ?>
<?php echo $btn; // phpcs:ignore ?>
</td></tr>
<tr><td style="background:#fbf8f3;border-top:1px solid #efe9df"><table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr><?php echo $perk_h; // phpcs:ignore ?></tr></table></td></tr>
<tr><td style="background:#3b2314;border-radius:0 0 16px 16px;padding:22px 24px;text-align:center;font:12px/1.7 <?php echo $font; // phpcs:ignore ?>;color:#d9c9ab">
<strong style="color:#f3e4c6">Sidra Bitkisel</strong> · İzmit / Kocaeli · <?php echo esc_html( $phone ); ?><br>
<a href="<?php echo esc_url( $site ); ?>" style="color:#dda642;text-decoration:none">bitkiselreyonum.com</a><br><br>
<?php echo esc_html( $why ); ?><br>
<?php if ( $tr ) : ?>Kampanya ve hatırlatma e-postalarını almak istemiyorsanız <a href="<?php echo esc_url( $unsub ); ?>" style="color:#dda642">abonelikten çıkın</a>.<?php else : ?>Don't want these e-mails? <a href="<?php echo esc_url( $unsub ); ?>" style="color:#dda642">Unsubscribe</a>.<?php endif; ?>
</td></tr>
</table>
</td></tr></table>
</body></html>
	<?php
	return (string) ob_get_clean();
}

/** Pazarlama e-postası gönder (abonelikten çıkanlara hiç gitmez). */
function reyon_modern_send_mkt( $email, $subject, $html, $force = false ) {
	if ( ! is_email( $email ) || ( ! $force && reyon_modern_is_unsub( $email ) ) ) {
		return false;
	}
	$unsub   = reyon_modern_unsub_url( $email );
	$headers = array(
		'Content-Type: text/html; charset=UTF-8',
		'List-Unsubscribe: <' . $unsub . '>',
		'List-Unsubscribe-Post: List-Unsubscribe=One-Click',
	);
	return (bool) wp_mail( $email, $subject, $html, $headers );
}

function reyon_modern_tl( $v ) {
	return number_format_i18n( (float) $v, ( floor( (float) $v ) == (float) $v ) ? 0 : 2 ) . "\u{00A0}₺"; // phpcs:ignore WordPress.PHP.StrictComparisons
}

/* ---------- "Yenilendik" kampanyası ---------- */

/** E-posta başına gerçek sipariş sayısı (iptal, başarısız, iade ve bekleyen ödemeler sayılmaz). */
function reyon_modern_rn_recipients() {
	global $wpdb;
	$min = max( 1, (int) reyon_modern_mkt_opt( 'rn_min_orders' ) );
	// Failed orders count: many of them were card-terminal errors, not lost interest.
	$bad = "'wc-cancelled','wc-refunded','wc-pending','wc-checkout-draft','trash','draft','auto-draft'";
	$hpos = class_exists( '\Automattic\WooCommerce\Utilities\OrderUtil' ) && \Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled();
	if ( $hpos ) {
		$t    = $wpdb->prefix . 'wc_orders';
		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT LOWER(TRIM(billing_email)) AS e, COUNT(*) AS n, MAX(id) AS last FROM $t WHERE type = 'shop_order' AND status NOT IN ($bad) AND billing_email <> '' GROUP BY e HAVING n >= %d ORDER BY last DESC", $min ) ); // phpcs:ignore
	} else {
		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT LOWER(TRIM(m.meta_value)) AS e, COUNT(*) AS n, MAX(p.ID) AS last FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = '_billing_email' WHERE p.post_type = 'shop_order' AND p.post_status NOT IN ($bad) AND m.meta_value <> '' GROUP BY e HAVING n >= %d ORDER BY last DESC", $min ) ); // phpcs:ignore
	}
	$out = array();
	foreach ( (array) $rows as $r ) {
		if ( is_email( $r->e ) ) {
			$out[ $r->e ] = array( 'n' => (int) $r->n, 'last' => (int) $r->last );
		}
	}
	return $out;
}

/**
 * "Özür + ilk sipariş" kampanyası: iptal edilmiş siparişi olan ama hiç
 * tamamlanmış siparişi olmayan e-postalar. "Yenilendik" kampanyasının
 * alıcıları hariç.
 */
function reyon_modern_cb_recipients() {
	global $wpdb;
	$bad  = "'wc-cancelled','wc-failed','wc-refunded','wc-pending','wc-checkout-draft','trash','draft','auto-draft'";
	$hpos = class_exists( '\Automattic\WooCommerce\Utilities\OrderUtil' ) && \Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled();
	if ( $hpos ) {
		$t    = $wpdb->prefix . 'wc_orders';
		$rows = $wpdb->get_results( "SELECT LOWER(TRIM(billing_email)) AS e, SUM(status = 'wc-cancelled') AS c, SUM(status NOT IN ($bad)) AS good, MAX(id) AS last FROM $t WHERE type = 'shop_order' AND billing_email <> '' GROUP BY e HAVING c > 0 AND good = 0 ORDER BY last DESC" ); // phpcs:ignore
	} else {
		$rows = $wpdb->get_results( "SELECT LOWER(TRIM(m.meta_value)) AS e, SUM(p.post_status = 'wc-cancelled') AS c, SUM(p.post_status NOT IN ($bad)) AS good, MAX(p.ID) AS last FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = '_billing_email' WHERE p.post_type = 'shop_order' AND m.meta_value <> '' GROUP BY e HAVING c > 0 AND good = 0 ORDER BY last DESC" ); // phpcs:ignore
	}
	$renew = reyon_modern_rn_recipients();
	$out   = array();
	foreach ( (array) $rows as $r ) {
		if ( is_email( $r->e ) && ! isset( $renew[ $r->e ] ) ) {
			$out[ $r->e ] = array( 'n' => 0, 'last' => (int) $r->last );
		}
	}
	return $out;
}

function reyon_modern_camp_recipients( $type ) {
	return 'sorry' === $type ? reyon_modern_cb_recipients() : reyon_modern_rn_recipients();
}

/** Kişiye özel kampanya kuponu (varsa olanı döndürür). */
function reyon_modern_rn_coupon( $email, $type = 'renew' ) {
	$email = strtolower( trim( $email ) );
	$ids   = get_posts(
		array(
			'post_type'      => 'shop_coupon',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array( 'key' => '_sm_campaign', 'value' => $type ),
				array( 'key' => '_sm_owner', 'value' => $email ),
			),
		)
	);
	if ( $ids ) {
		return new WC_Coupon( $ids[0] );
	}
	$o  = reyon_modern_mkt_opt();
	$px = 'sorry' === $type ? 'cb' : 'rn';
	do {
		$code = ( 'sorry' === $type ? 'HOSGEL' : 'YENI' ) . strtoupper( wp_generate_password( 6, false, false ) );
	} while ( wc_get_coupon_id_by_code( $code ) );
	$c = new WC_Coupon();
	$c->set_code( $code );
	$c->set_discount_type( 'fixed_cart' );
	$c->set_amount( (float) $o[ $px . '_amount' ] );
	$c->set_minimum_amount( (float) $o[ $px . '_min' ] );
	$c->set_individual_use( true );
	$c->set_usage_limit( 1 );
	$c->set_email_restrictions( array( $email ) );
	$c->set_date_expires( reyon_modern_ts_end_in( (int) $o[ $px . '_days' ] ) );
	$c->set_description( 'sorry' === $type ? 'İptal siparişi olan, henüz siparişi tamamlanmamış müşteriye ilk siparişe özel kupon.' : '"Yenilendik" kampanyası: 2+ siparişi olan müşteriye özel kupon.' );
	$c->update_meta_data( '_sm_campaign', $type );
	$c->update_meta_data( '_sm_owner', $email );
	$c->save();
	return $c;
}

/** N gün sonra gün sonu (site saat diliminde). */
function reyon_modern_ts_end_in( $days ) {
	$d = new DateTime( 'now', wp_timezone() );
	$d->modify( '+' . max( 1, $days ) . ' days' );
	$d->setTime( 23, 59, 59 );
	return $d->getTimestamp();
}

/** Kupondaki bağlantı: girince kupon sepete eklenir, e-posta bilinir. */
function reyon_modern_rn_link( $code, $email ) {
	return add_query_arg( array( 'sm_cp' => $code, 'sm_k' => reyon_modern_mail_key( $email . '|' . $code ) ), home_url( '/' ) );
}

function reyon_modern_rn_mail( $email, $name, $code, $amount, $min, $ends, $lang = 'tr', $type = 'renew' ) {
	$sorry = 'sorry' === $type;
	$tr    = 'tr' === $lang;
	$font  = "Poppins,'Segoe UI',Arial,Helvetica,sans-serif";
	$amt   = reyon_modern_tl( $amount );
	$date  = wp_date( $tr ? 'j F Y' : 'F j, Y', $ends );
	$hello = $name ? ( $tr ? 'Merhaba ' : 'Hello ' ) . esc_html( $name ) . ',' : ( $tr ? 'Merhaba,' : 'Hello,' );
	$cond  = array();
	if ( $min > 0 ) {
		$cond[] = $tr ? reyon_modern_tl( $min ) . ' ve üzeri siparişlerde' : 'on orders over ' . reyon_modern_tl( $min );
	}
	$cond[] = $tr ? $date . ' tarihine kadar' : 'valid until ' . $date;
	$cond[] = $tr ? 'tek kullanımlık' : 'single use';
	$p     = 'margin:0 0 14px;font:15px/1.65 ' . $font . ';color:#3a3835';
	$body  = '<p style="' . $p . '">' . $hello . '</p>';
	if ( $sorry && $tr ) {
		$body .= '<p style="' . $p . '">Daha önce verdiğiniz siparişin tamamlanamadığını ve deneyiminizin istediğimiz gibi geçmediğini üzülerek biliyoruz. Bunun için sizden özür dileriz.</p>';
		$body .= '<p style="' . $p . '">Size yepyeni bir deneyim sunmak için sitemizi baştan yeniledik: siparişinizi birkaç dokunuşla verebilir, ödemeyi ürünü teslim alırken kapıda <strong>nakit ya da kartla</strong> yapabilir, siparişinizin her adımını Hesabım sayfasından takip edebilirsiniz. Bir sorunuz olursa <strong>' . esc_html( reyon_modern_opt( 'phone_local' ) ) . '</strong> numaralı destek hattımız yanınızda.</p>';
		$body .= '<p style="' . $p . '">Yeni deneyimimizi denemeniz için <strong>ilk siparişinize özel ' . esc_html( $amt ) . ' net indirim</strong> kuponunuz hazır:</p>';
	} elseif ( $sorry ) {
		$body .= '<p style="' . $p . '">We know your earlier order could not be completed and that your experience was not what it should have been. We are sorry.</p>';
		$body .= '<p style="' . $p . '">We have rebuilt our shop to give you a brand-new experience: order in a few taps, pay <strong>cash or card on delivery</strong>, and follow every step of your order in My Account.</p>';
		$body .= '<p style="' . $p . '">To try it, here is <strong>' . esc_html( $amt ) . ' off your first order</strong>:</p>';
	} elseif ( $tr ) {
		$body .= '<p style="' . $p . '">Sidra Bitkisel olarak sitemizi baştan yeniledik: ürünleri bulmak daha kolay, sipariş vermek birkaç dokunuş ve ödemeyi kapıda <strong>nakit ya da kartla</strong> yapabiliyorsunuz.</p>';
		$body .= '<p style="' . $p . '">Bizi defalarca tercih eden değerli müşterilerimizden biri olarak yenilenmemizi sizinle kutlamak istiyoruz. <strong>Bir sonraki siparişinizde ' . esc_html( $amt ) . ' indirim</strong> kuponunuz hazır:</p>';
	} else {
		$body .= '<p style="' . $p . '">We have rebuilt the Sidra Bitkisel shop from the ground up: easier to browse, faster to order, and you can pay <strong>cash or card on delivery</strong>.</p>';
		$body .= '<p style="' . $p . '">As one of our returning customers, we would like to celebrate with you: here is <strong>' . esc_html( $amt ) . ' off your next order</strong>.</p>';
	}
	$body .= '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:22px 0 6px"><tr><td style="border:2px dashed #dda642;border-radius:14px;background:#fdf6e8;padding:20px;text-align:center">'
		. '<div style="font:700 34px/1.1 ' . $font . ';color:#3b2314">' . esc_html( $amt ) . '<span style="font-size:16px;font-weight:600"> ' . ( $tr ? 'indirim' : 'off' ) . '</span></div>'
		. '<div style="margin:12px 0 10px;font:12px ' . $font . ';color:#8a5d0f;letter-spacing:1px;text-transform:uppercase">' . ( $tr ? 'Kupon kodunuz' : 'Your coupon code' ) . '</div>'
		. '<div style="display:inline-block;background:#ffffff;border:1px solid #ecd9b0;border-radius:10px;padding:10px 22px;font:700 22px/1 \'Courier New\',monospace;letter-spacing:3px;color:#1d1c1a">' . esc_html( $code ) . '</div>'
		. '<div style="margin-top:12px;font:13px ' . $font . ';color:#5d5a55">' . esc_html( implode( ' · ', $cond ) ) . '</div>'
		. '</td></tr></table>';
	$body .= $tr
		? '<p style="margin:16px 0 0;font:13px/1.6 ' . $font . ';color:#5d5a55">Aşağıdaki butonla siteye girerseniz kupon sepetinize kendiliğinden eklenir. Kuponu ayrıca sepette ve ödeme adımında <strong>Kuponlarım</strong> bölümünde görebilirsiniz. Kupon bu e-posta adresine tanımlıdır; siparişte aynı e-postayı yazmanız yeterli.</p>'
		: '<p style="margin:16px 0 0;font:13px/1.6 ' . $font . ';color:#5d5a55">Open the shop with the button below and the coupon is added to your cart automatically. It is tied to this e-mail address, so use the same address at checkout.</p>';
	$subj = str_replace( '{amount}', $amt, (string) reyon_modern_mkt_opt( $sorry ? 'cb_subject' : 'rn_subject' ) );
	if ( ! $tr ) {
		$subj = $sorry ? 'A brand-new experience: ' . $amt . ' off your first order' : 'We have a new look! ' . $amt . ' off your next order';
	}
	return array(
		'subject' => $subj,
		'html'    => reyon_modern_mail_html(
			array(
				'title' => $sorry ? ( $tr ? 'Size yepyeni bir deneyim sunmak istiyoruz' : 'A brand-new experience for you' ) : ( $tr ? 'Yenilendik! Bunu sizinle kutlamak istiyoruz' : 'We have a new look!' ),
				'pre'   => $sorry ? ( $tr ? 'İlk siparişinize özel ' . $amt . ' net indirim kuponunuz hazır.' : $amt . ' off your first order.' ) : ( $tr ? 'Bir sonraki siparişinizde ' . $amt . ' indirim kuponunuz hazır.' : $amt . ' off your next order is waiting for you.' ),
				'body'  => $body,
				'cta'   => $sorry ? ( $tr ? 'Kuponumla sipariş ver' : 'Order with my coupon' ) : ( $tr ? 'Kuponumla alışverişe başla' : 'Shop with my coupon' ),
				'url'   => reyon_modern_rn_link( $code, $email ),
				'email' => $email,
				'lang'  => $lang,
			)
		),
	);
}

/** Tek alıcıya kampanya e-postası (kupon yoksa açılır). */
function reyon_modern_rn_send_one( $email, $info = array(), $type = 'renew' ) {
	if ( reyon_modern_is_unsub( $email ) ) {
		return 'unsub';
	}
	$order = ! empty( $info['last'] ) ? wc_get_order( $info['last'] ) : null;
	$name  = $order ? trim( $order->get_billing_first_name() ) : '';
	$name  = $name ? mb_convert_case( mb_strtolower( $name, 'UTF-8' ), MB_CASE_TITLE, 'UTF-8' ) : '';
	$lang  = ( $order && $order->get_billing_country() && 'TR' !== $order->get_billing_country() ) ? 'en' : 'tr';
	$c     = reyon_modern_rn_coupon( $email, $type );
	if ( $c->get_usage_limit() && $c->get_usage_count() >= $c->get_usage_limit() ) {
		return 'used';
	}
	$exp  = $c->get_date_expires();
	$mail = reyon_modern_rn_mail( $email, $name, strtoupper( $c->get_code() ), (float) $c->get_amount(), (float) $c->get_minimum_amount(), $exp ? $exp->getTimestamp() : reyon_modern_ts_end_in( 30 ), $lang, $type );
	$ok   = reyon_modern_send_mkt( $email, $mail['subject'], $mail['html'] );
	if ( $ok ) {
		$c->update_meta_data( '_sm_mailed', time() );
		$c->save();
	}
	return $ok ? 'sent' : 'fail';
}

/** Kampanya başına durum seçeneği ve zamanlayıcı adı. */
function reyon_modern_camp_keys( $type ) {
	return 'sorry' === $type
		? array( 'state' => 'reyon_modern_cb_state', 'hook' => 'reyon_modern_cb_tick', 'lock' => 'reyon_modern_cb_lock' )
		: array( 'state' => 'reyon_modern_rn_state', 'hook' => 'reyon_modern_rn_tick', 'lock' => 'reyon_modern_rn_lock' );
}

/** Kuyruktan bir parti gönder. */
add_action( 'reyon_modern_rn_tick', 'reyon_modern_rn_tick' );
function reyon_modern_rn_tick() {
	reyon_modern_camp_tick( 'renew' );
}
add_action( 'reyon_modern_cb_tick', 'reyon_modern_cb_tick' );
function reyon_modern_cb_tick() {
	reyon_modern_camp_tick( 'sorry' );
}
function reyon_modern_camp_tick( $type ) {
	$k  = reyon_modern_camp_keys( $type );
	$st = get_option( $k['state'], array() );
	if ( empty( $st['running'] ) || empty( $st['queue'] ) ) {
		wp_clear_scheduled_hook( $k['hook'] );
		if ( ! empty( $st['running'] ) ) {
			$st['running']  = 0;
			$st['finished'] = time();
			update_option( $k['state'], $st, false );
		}
		return;
	}
	if ( get_transient( $k['lock'] ) ) {
		return;
	}
	set_transient( $k['lock'], 1, 240 );
	$n = max( 1, (int) reyon_modern_mkt_opt( 'batch' ) );
	for ( $i = 0; $i < $n && $st['queue']; $i++ ) {
		$email = array_shift( $st['queue'] );
		$info  = isset( $st['info'][ $email ] ) ? $st['info'][ $email ] : array();
		$res   = reyon_modern_rn_send_one( $email, $info, $type );
		$st['log'][ $email ] = $res;
		unset( $st['info'][ $email ] );
		update_option( $k['state'], $st, false );
	}
	if ( ! $st['queue'] ) {
		$st['running']  = 0;
		$st['finished'] = time();
		update_option( $k['state'], $st, false );
		wp_clear_scheduled_hook( $k['hook'] );
	}
	delete_transient( $k['lock'] );
}

/* E-postadaki butonla gelen ziyaretçi: e-postası bilinsin, kupon sepete eklensin. */
add_action( 'wp_loaded', 'reyon_modern_rn_landing', 30 );
function reyon_modern_rn_landing() {
	if ( empty( $_GET['sm_cp'] ) || empty( $_GET['sm_k'] ) || is_admin() || ! function_exists( 'WC' ) || ! WC()->session ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$code  = wc_format_coupon_code( sanitize_text_field( wp_unslash( $_GET['sm_cp'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$key   = sanitize_text_field( wp_unslash( $_GET['sm_k'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$id    = wc_get_coupon_id_by_code( $code );
	$owner = $id ? (string) get_post_meta( $id, '_sm_owner', true ) : '';
	if ( $owner && hash_equals( reyon_modern_mail_key( $owner . '|' . strtoupper( $code ) ), $key ) ) {
		WC()->session->set_customer_session_cookie( true );
		if ( WC()->customer && ! is_user_logged_in() && ! WC()->customer->get_billing_email() ) {
			WC()->customer->set_billing_email( $owner );
			WC()->customer->save();
		}
		WC()->session->set( 'sm_auto_cp', strtoupper( $code ) );
		WC()->session->set( 'sm_rn_banner', strtoupper( $code ) );
	}
	wp_safe_redirect( remove_query_arg( array( 'sm_cp', 'sm_k' ) ) );
	exit;
}

/* E-postadan gelen kuponu sepet dolar dolmaz uygula (sayfa açılışı, ürün ekleme, adet değişimi). */
add_action( 'wp_loaded', 'reyon_modern_rn_try_apply', 40 );
add_action( 'woocommerce_add_to_cart', 'reyon_modern_rn_try_apply', 50 );
add_action( 'woocommerce_after_cart_item_quantity_update', 'reyon_modern_rn_try_apply', 50 );
function reyon_modern_rn_try_apply() {
	static $busy = false;
	if ( $busy || is_admin() && ! wp_doing_ajax() || ! function_exists( 'WC' ) || ! WC()->session || ! WC()->cart ) {
		return;
	}
	$code = WC()->session->get( 'sm_auto_cp' );
	if ( ! $code || WC()->cart->is_empty() ) {
		return;
	}
	$busy = true;
	if ( in_array( strtolower( $code ), WC()->cart->get_applied_coupons(), true ) ) {
		WC()->session->set( 'sm_auto_cp', null );
	} else {
		$c         = new WC_Coupon( $code );
		$discounts = new WC_Discounts( WC()->cart );
		if ( $c->get_id() && true === $discounts->is_coupon_valid( $c ) ) {
			// Other coupons are individual-use too: the e-mail gift wins.
			foreach ( WC()->cart->get_applied_coupons() as $other ) {
				WC()->cart->remove_coupon( $other );
			}
			add_filter( 'woocommerce_coupon_message', '__return_empty_string' ); // the coupon bar already says it
			$ok = WC()->cart->apply_coupon( $code );
			remove_filter( 'woocommerce_coupon_message', '__return_empty_string' );
			if ( $ok ) {
				WC()->session->set( 'sm_auto_cp', null );
			}
		} elseif ( ! $c->get_id() || ( $c->get_usage_limit() && $c->get_usage_count() >= $c->get_usage_limit() ) ) {
			WC()->session->set( 'sm_auto_cp', null );
			WC()->session->set( 'sm_rn_banner', null );
		}
	}
	$busy = false;
}

/* E-postadan gelen ziyaretçiye her sayfanın üstünde kupon şeridi. */
add_action( 'wp_body_open', 'reyon_modern_rn_banner', 4 );
function reyon_modern_rn_banner() {
	if ( ! function_exists( 'WC' ) || ! WC()->session || ! WC()->cart || ( function_exists( 'is_order_received_page' ) && is_order_received_page() ) ) {
		return;
	}
	$code = WC()->session->get( 'sm_rn_banner' );
	$id   = $code ? wc_get_coupon_id_by_code( $code ) : 0;
	if ( ! $id ) {
		return;
	}
	$c   = new WC_Coupon( $id );
	$amt = reyon_modern_tl( $c->get_amount() );
	$min = (float) $c->get_minimum_amount();
	$on  = in_array( strtolower( $code ), WC()->cart->get_applied_coupons(), true );
	$sub = (float) WC()->cart->get_subtotal() + (float) WC()->cart->get_subtotal_tax();
	$tr  = 'tr' === reyon_modern_lang();
	if ( $on ) {
		$txt = $tr ? sprintf( '<b>%s indirim</b> kuponunuz sepetinize uygulandı.', esc_html( $amt ) ) : sprintf( 'Your <b>%s off</b> coupon is applied to your cart.', esc_html( $amt ) );
	} elseif ( $min > 0 && $sub < $min ) {
		$txt = $tr ? sprintf( 'E-posta kampanyası: <b>%1$s indirim</b> kuponunuz tanımlı. %2$s ve üzeri sepette otomatik uygulanır%3$s.', esc_html( $amt ), esc_html( reyon_modern_tl( $min ) ), $sub > 0 ? ' (' . esc_html( reyon_modern_tl( $min - $sub ) ) . ' kaldı)' : '' ) : sprintf( 'E-mail offer: your <b>%1$s off</b> coupon is ready. Applied automatically from %2$s.', esc_html( $amt ), esc_html( reyon_modern_tl( $min ) ) );
	} else {
		$txt = $tr ? sprintf( 'E-posta kampanyası: <b>%s indirim</b> kuponunuz tanımlı. Sepete ürün eklediğinizde otomatik uygulanır.', esc_html( $amt ) ) : sprintf( 'E-mail offer: your <b>%s off</b> coupon is ready and applies automatically in your cart.', esc_html( $amt ) );
	}
	echo '<div class="sm-rnbar' . ( $on ? ' is-on' : '' ) . '" role="status"><div class="sm-wrap sm-rnbar__in">' . reyon_modern_icon( $on ? 'check' : 'gift' ) . '<span>' . wp_kses_post( $txt ) . '</span><code>' . esc_html( strtoupper( $code ) ) . '</code></div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

add_action( 'woocommerce_checkout_order_processed', 'reyon_modern_rn_banner_off', 30 );
function reyon_modern_rn_banner_off() {
	if ( function_exists( 'WC' ) && WC()->session ) {
		WC()->session->set( 'sm_rn_banner', null );
		WC()->session->set( 'sm_auto_cp', null );
	}
}

/* ---------- Sepet hatırlatma ---------- */

function reyon_modern_cart_items() {
	$items = array();
	foreach ( WC()->cart->get_cart() as $it ) {
		$items[] = array(
			'p' => (int) $it['product_id'],
			'v' => (int) $it['variation_id'],
			'q' => (int) $it['quantity'],
		);
	}
	return $items;
}

/** Ziyaretçinin sepetini kaydet ya da güncelle. */
function reyon_modern_cart_capture( $email = '', $name = '' ) {
	if ( ! reyon_modern_mkt_opt( 'ab_on' ) || ! function_exists( 'WC' ) || ! WC()->session || ! WC()->cart ) {
		return;
	}
	global $wpdb;
	$t     = reyon_modern_carts_table();
	$rowid = (int) WC()->session->get( 'sm_cart_row' );
	$row   = $rowid ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $t WHERE id = %d AND order_id = 0", $rowid ) ) : null; // phpcs:ignore
	if ( ! $email && is_user_logged_in() ) {
		$email = wp_get_current_user()->user_email;
		$name  = $name ? $name : wp_get_current_user()->first_name;
	}
	$email = strtolower( trim( (string) $email ) );
	if ( WC()->cart->is_empty() ) {
		if ( $row ) {
			$wpdb->delete( $t, array( 'id' => $row->id ) );
			WC()->session->set( 'sm_cart_row', null );
		}
		return;
	}
	if ( ! $row && ! is_email( $email ) ) {
		return;
	}
	$now  = current_time( 'mysql', true );
	$data = array(
		'cart'    => wp_json_encode( reyon_modern_cart_items() ),
		'total'   => (float) WC()->cart->get_subtotal() + (float) WC()->cart->get_subtotal_tax(),
		'updated' => $now,
		'lang'    => substr( reyon_modern_lang(), 0, 5 ),
	);
	if ( is_email( $email ) ) {
		$data['email'] = $email;
	}
	if ( $name ) {
		$data['name'] = sanitize_text_field( $name );
	}
	if ( $row ) {
		$wpdb->update( $t, $data, array( 'id' => $row->id ) );
		return;
	}
	$data['skey']    = (string) WC()->session->get_customer_id();
	$data['token']   = wp_generate_password( 24, false, false );
	$data['created'] = $now;
	$wpdb->insert( $t, $data );
	WC()->session->set( 'sm_cart_row', (int) $wpdb->insert_id );
	WC()->session->set_customer_session_cookie( true );
}

/* Ödeme adımında e-posta yazılınca sepeti kaydet. */
add_action( 'wp_ajax_sm_cart_capture', 'reyon_modern_ajax_cart_capture' );
add_action( 'wp_ajax_nopriv_sm_cart_capture', 'reyon_modern_ajax_cart_capture' );
function reyon_modern_ajax_cart_capture() {
	check_ajax_referer( 'sm-cap', 'n' );
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$name  = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	if ( is_email( $email ) ) {
		reyon_modern_cart_capture( $email, $name );
	}
	wp_send_json_success();
}

add_action( 'wp_footer', 'reyon_modern_cart_capture_js', 30 );
function reyon_modern_cart_capture_js() {
	if ( ! reyon_modern_mkt_opt( 'ab_on' ) || ! function_exists( 'is_checkout' ) || ! is_checkout() || is_order_received_page() ) {
		return;
	}
	?>
	<script>
	(function () {
		var url = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>, n = <?php echo wp_json_encode( wp_create_nonce( 'sm-cap' ) ); ?>, last = '', t;
		function send() {
			var e = document.getElementById('billing_email'), f = document.getElementById('billing_first_name');
			if (!e || !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(e.value.trim())) { return; }
			var key = e.value.trim() + '|' + (f ? f.value.trim() : '');
			if (key === last) { return; }
			last = key;
			var b = new FormData(); b.append('action', 'sm_cart_capture'); b.append('n', n); b.append('email', e.value.trim()); b.append('name', f ? f.value.trim() : '');
			if (navigator.sendBeacon) { navigator.sendBeacon(url, b); } else { fetch(url, { method: 'POST', body: b, credentials: 'same-origin' }); }
		}
		document.addEventListener('change', function (ev) { if (ev.target && /^billing_(email|first_name)$/.test(ev.target.id)) { clearTimeout(t); t = setTimeout(send, 400); } });
		window.addEventListener('load', function () { setTimeout(send, 1500); });
	})();
	</script>
	<?php
}

/* Sepet değişince kayıtlı satırı güncelle (sayfa sonunda bir kez). */
foreach ( array( 'woocommerce_add_to_cart', 'woocommerce_cart_item_removed', 'woocommerce_after_cart_item_quantity_update', 'woocommerce_cart_emptied' ) as $sm_h ) {
	add_action( $sm_h, 'reyon_modern_cart_dirty' );
}
function reyon_modern_cart_dirty() {
	if ( ! has_action( 'shutdown', 'reyon_modern_cart_flush' ) ) {
		add_action( 'shutdown', 'reyon_modern_cart_flush', 1 );
	}
}
function reyon_modern_cart_flush() {
	if ( ! function_exists( 'WC' ) || ! WC()->session ) {
		return;
	}
	if ( WC()->session->get( 'sm_cart_row' ) || is_user_logged_in() ) {
		reyon_modern_cart_capture();
	}
}

/* Sipariş verilince sepet kaydı kapanır (hatırlatma gitmez). */
add_action( 'woocommerce_checkout_order_processed', 'reyon_modern_cart_recovered', 5 );
add_action( 'woocommerce_store_api_checkout_order_processed', 'reyon_modern_cart_recovered', 5 );
function reyon_modern_cart_recovered( $order ) {
	$order = is_object( $order ) ? $order : wc_get_order( $order );
	if ( ! $order ) {
		return;
	}
	global $wpdb;
	$t     = reyon_modern_carts_table();
	$rowid = ( function_exists( 'WC' ) && WC()->session ) ? (int) WC()->session->get( 'sm_cart_row' ) : 0;
	if ( $rowid ) {
		$wpdb->update( $t, array( 'order_id' => $order->get_id() ), array( 'id' => $rowid ) );
		WC()->session->set( 'sm_cart_row', null );
	}
	$email = strtolower( (string) $order->get_billing_email() );
	if ( $email ) {
		$wpdb->query( $wpdb->prepare( "UPDATE $t SET order_id = %d WHERE email = %s AND order_id = 0", $order->get_id(), $email ) ); // phpcs:ignore
	}
}

/** Bu e-postayla belirli bir tarihten sonra verilmiş sipariş var mı? */
function reyon_modern_ordered_since( $email, $since_gmt ) {
	$ids = wc_get_orders(
		array(
			'billing_email' => $email,
			'date_created'  => '>' . strtotime( $since_gmt . ' UTC' ),
			'status'        => array_diff( array_keys( wc_get_order_statuses() ), array( 'wc-failed', 'wc-checkout-draft' ) ),
			'limit'         => 1,
			'return'        => 'ids',
		)
	);
	return $ids ? (int) $ids[0] : 0;
}

function reyon_modern_ab_mail( $row, $step = 1 ) {
	$lang  = 'tr' === $row->lang || '' === $row->lang ? 'tr' : 'en';
	$tr    = 'tr' === $lang;
	$font  = "Poppins,'Segoe UI',Arial,Helvetica,sans-serif";
	$items = json_decode( (string) $row->cart, true );
	$list  = '';
	foreach ( (array) $items as $it ) {
		$pid = ! empty( $it['v'] ) ? (int) $it['v'] : (int) $it['p'];
		$p   = wc_get_product( $pid );
		if ( ! $p ) {
			continue;
		}
		$img   = wp_get_attachment_image_url( $p->get_image_id() ? $p->get_image_id() : ( $p->get_parent_id() ? wc_get_product( $p->get_parent_id() )->get_image_id() : 0 ), 'woocommerce_thumbnail' );
		$price = wc_get_price_including_tax( $p ) * max( 1, (int) $it['q'] );
		$list .= '<tr><td width="76" style="padding:10px 0;border-bottom:1px solid #f0ebe3">' . ( $img ? '<img src="' . esc_url( $img ) . '" width="64" height="64" alt="" style="display:block;width:64px;height:64px;object-fit:cover;border-radius:10px;background:#f4f1ec">' : '' ) . '</td>'
			. '<td style="padding:10px 8px;border-bottom:1px solid #f0ebe3;font:14px/1.45 ' . $font . ';color:#1d1c1a"><strong>' . esc_html( $p->get_name() ) . '</strong><br><span style="color:#5d5a55;font-size:13px">' . ( $tr ? 'Adet: ' : 'Qty: ' ) . (int) $it['q'] . '</span></td>'
			. '<td align="right" style="padding:10px 0;border-bottom:1px solid #f0ebe3;font:600 14px ' . $font . ';color:#1d1c1a;white-space:nowrap">' . esc_html( reyon_modern_tl( $price ) ) . '</td></tr>';
	}
	if ( ! $list ) {
		return null;
	}
	$hello = $row->name ? ( $tr ? 'Merhaba ' : 'Hello ' ) . esc_html( $row->name ) . ',' : ( $tr ? 'Merhaba,' : 'Hello,' );
	$p     = 'margin:0 0 14px;font:15px/1.65 ' . $font . ';color:#3a3835';
	$body  = '<p style="' . $p . '">' . $hello . '</p>';
	if ( $tr ) {
		$body .= 1 === $step
			? '<p style="' . $p . '">Sepetinizde ürün bıraktığınızı fark ettik. Siparişinizi tamamlamak isterseniz sepetiniz olduğu gibi duruyor; aşağıdaki butonla kaldığınız yerden devam edebilirsiniz.</p>'
			: '<p style="' . $p . '">Sepetinizdeki ürünler hâlâ sizi bekliyor. Ödemeyi ürünü teslim alırken <strong>nakit ya da kartla</strong> yapabilirsiniz; şimdi hiçbir ödeme yapmanız gerekmez.</p>';
	} else {
		$body .= 1 === $step
			? '<p style="' . $p . '">You left some items in your cart. It is saved just as you left it; continue with the button below.</p>'
			: '<p style="' . $p . '">Your cart is still waiting. You can pay <strong>cash or card on delivery</strong>, nothing to pay now.</p>';
	}
	$body .= '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:8px 0 4px">' . $list
		. '<tr><td></td><td style="padding:12px 8px 0;font:600 14px ' . $font . ';color:#5d5a55">' . ( $tr ? 'Toplam' : 'Total' ) . '</td><td align="right" style="padding:12px 0 0;font:700 16px ' . $font . ';color:#1d1c1a;white-space:nowrap">' . esc_html( reyon_modern_tl( $row->total ) ) . '</td></tr></table>';
	$body .= $tr
		? '<p style="margin:18px 0 0;font:13px/1.6 ' . $font . ';color:#5d5a55">Sorunuz mu var? <strong>' . esc_html( reyon_modern_opt( 'phone_local' ) ) . '</strong> numaralı destek hattımızdan bize ulaşabilirsiniz.</p>'
		: '<p style="margin:18px 0 0;font:13px/1.6 ' . $font . ';color:#5d5a55">Questions? Call us on <strong>' . esc_html( reyon_modern_opt( 'phone' ) ) . '</strong>.</p>';
	$subj = $tr ? ( 1 === $step ? 'Sepetinizde ürün kaldı' : 'Sepetiniz hâlâ sizi bekliyor' ) : ( 1 === $step ? 'You left something in your cart' : 'Your cart is still waiting' );
	return array(
		'subject' => $subj,
		'html'    => reyon_modern_mail_html(
			array(
				'title' => $tr ? ( 1 === $step ? 'Sepetinizi unuttunuz mu?' : 'Sepetiniz sizi bekliyor' ) : ( 1 === $step ? 'Forgot something?' : 'Your cart is waiting' ),
				'pre'   => $tr ? 'Sepetiniz kaydedildi, tek tıkla siparişi tamamlayabilirsiniz.' : 'Your cart is saved, finish your order in one tap.',
				'body'  => $body,
				'cta'   => $tr ? 'Siparişi tamamla' : 'Complete my order',
				'url'   => add_query_arg( 'sm_cart', $row->token, home_url( '/' ) ),
				'email' => $row->email,
				'lang'  => $lang,
				'why'   => $tr ? 'Bu e-postayı bitkiselreyonum.com ödeme adımında e-posta adresinizi yazdığınız için aldınız.' : 'You received this e-mail because you entered your address at checkout on bitkiselreyonum.com.',
			)
		),
	);
}

add_action( 'reyon_modern_abandon_cron', 'reyon_modern_abandon_run' );
function reyon_modern_abandon_run() {
	global $wpdb;
	$t = reyon_modern_carts_table();
	$wpdb->query( "DELETE FROM $t WHERE updated < UTC_TIMESTAMP() - INTERVAL 60 DAY" ); // phpcs:ignore
	$o = reyon_modern_mkt_opt();
	if ( empty( $o['ab_on'] ) ) {
		return;
	}
	$delay = max( 1, (int) $o['ab_delay'] );
	$jobs  = array(
		1 => $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $t WHERE order_id = 0 AND email <> '' AND sent1 IS NULL AND updated < UTC_TIMESTAMP() - INTERVAL %d HOUR AND updated > UTC_TIMESTAMP() - INTERVAL 3 DAY ORDER BY id LIMIT 40", $delay ) ), // phpcs:ignore
	);
	if ( (int) $o['ab_second'] > 0 ) {
		$jobs[2] = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $t WHERE order_id = 0 AND email <> '' AND sent1 IS NOT NULL AND sent2 IS NULL AND sent1 < UTC_TIMESTAMP() - INTERVAL %d HOUR AND updated < sent1 + INTERVAL 1 MINUTE AND updated > UTC_TIMESTAMP() - INTERVAL 10 DAY ORDER BY id LIMIT 40", (int) $o['ab_second'] ) ); // phpcs:ignore
	}
	foreach ( $jobs as $step => $rows ) {
		foreach ( (array) $rows as $row ) {
			$col = 1 === $step ? 'sent1' : 'sent2';
			$oid = reyon_modern_ordered_since( $row->email, $row->created );
			if ( $oid ) {
				$wpdb->update( $t, array( 'order_id' => $oid ), array( 'id' => $row->id ) );
				continue;
			}
			// Mark first so a slow mail server never sends the same reminder twice.
			$wpdb->update( $t, array( $col => current_time( 'mysql', true ) ), array( 'id' => $row->id ) );
			if ( reyon_modern_is_unsub( $row->email ) ) {
				continue;
			}
			$mail = reyon_modern_ab_mail( $row, $step );
			if ( $mail ) {
				reyon_modern_send_mkt( $row->email, $mail['subject'], $mail['html'] );
			}
		}
	}
}

/* Hatırlatmadaki buton: sepeti geri getir, ödeme adımına götür. */
add_action( 'wp_loaded', 'reyon_modern_cart_restore', 31 );
function reyon_modern_cart_restore() {
	if ( empty( $_GET['sm_cart'] ) || is_admin() || ! function_exists( 'WC' ) || ! WC()->session || ! WC()->cart ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	global $wpdb;
	$t     = reyon_modern_carts_table();
	$token = preg_replace( '/[^A-Za-z0-9]/', '', wp_unslash( $_GET['sm_cart'] ) ); // phpcs:ignore
	$row   = $token ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $t WHERE token = %s", $token ) ) : null; // phpcs:ignore
	if ( ! $row ) {
		wp_safe_redirect( wc_get_cart_url() );
		exit;
	}
	if ( $row->order_id ) {
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}
	WC()->session->set_customer_session_cookie( true );
	WC()->cart->empty_cart( false );
	foreach ( (array) json_decode( (string) $row->cart, true ) as $it ) {
		if ( ! empty( $it['p'] ) && wc_get_product( ! empty( $it['v'] ) ? $it['v'] : $it['p'] ) ) {
			WC()->cart->add_to_cart( (int) $it['p'], max( 1, (int) $it['q'] ), (int) $it['v'] );
		}
	}
	if ( WC()->customer && ! is_user_logged_in() ) {
		if ( ! WC()->customer->get_billing_email() ) {
			WC()->customer->set_billing_email( $row->email );
		}
		if ( $row->name && ! WC()->customer->get_billing_first_name() ) {
			WC()->customer->set_billing_first_name( $row->name );
		}
		WC()->customer->save();
	}
	WC()->session->set( 'sm_cart_row', (int) $row->id );
	wc_clear_notices();
	$url = wc_get_checkout_url();
	if ( function_exists( 'pll_get_post' ) && $row->lang ) {
		$pid = pll_get_post( wc_get_page_id( 'checkout' ), $row->lang );
		$url = $pid ? get_permalink( $pid ) : $url;
	}
	wp_safe_redirect( $url );
	exit;
}

/* ---------- Yönetim ekranı: Ayarlar → Reyon E-posta ---------- */

add_action( 'admin_menu', 'reyon_modern_mkt_menu' );
function reyon_modern_mkt_menu() {
	add_options_page( 'Reyon E-posta', 'Reyon E-posta', 'manage_woocommerce', 'reyon-mail', 'reyon_modern_mkt_page' );
}

function reyon_modern_mkt_back( $msg ) {
	wp_safe_redirect( add_query_arg( 'sm_msg', rawurlencode( $msg ), admin_url( 'options-general.php?page=reyon-mail' ) ) );
	exit;
}

add_action( 'admin_post_sm_mkt', 'reyon_modern_mkt_post' );
function reyon_modern_mkt_post() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_die( 'Yetki yok.' );
	}
	check_admin_referer( 'sm_mkt' );
	$do   = isset( $_POST['do'] ) ? sanitize_key( wp_unslash( $_POST['do'] ) ) : '';
	$camp = ( isset( $_POST['camp'] ) && 'sorry' === $_POST['camp'] ) ? 'sorry' : 'renew'; // phpcs:ignore
	$k    = reyon_modern_camp_keys( $camp );
	$st   = get_option( $k['state'], array() );
	if ( 'save' === $do ) {
		$in  = isset( $_POST['mkt'] ) ? (array) wp_unslash( $_POST['mkt'] ) : array(); // phpcs:ignore
		$out = array();
		foreach ( reyon_modern_mkt_opt() as $k => $def ) {
			if ( 'ab_on' === $k ) {
				$out[ $k ] = empty( $in[ $k ] ) ? 0 : 1;
			} elseif ( is_numeric( $def ) ) {
				$out[ $k ] = max( 0, (float) str_replace( ',', '.', isset( $in[ $k ] ) ? (string) $in[ $k ] : (string) $def ) );
			} else {
				$out[ $k ] = sanitize_text_field( isset( $in[ $k ] ) ? $in[ $k ] : $def );
			}
		}
		update_option( 'reyon_modern_mkt', $out, false );
		reyon_modern_mkt_back( 'Ayarlar kaydedildi.' );
	}
	if ( 'test' === $do ) {
		$to   = isset( $_POST['to'] ) ? sanitize_email( wp_unslash( $_POST['to'] ) ) : '';
		$type = isset( $_POST['type'] ) ? sanitize_key( wp_unslash( $_POST['type'] ) ) : 'renew';
		$mail = reyon_modern_mkt_sample( $type, $to );
		$ok   = $mail && reyon_modern_send_mkt( $to, '[TEST] ' . $mail['subject'], $mail['html'], true );
		reyon_modern_mkt_back( $ok ? 'Test e-postası gönderildi: ' . $to : 'Test e-postası gönderilemedi. E-posta adresini ve SMTP ayarını kontrol edin.' );
	}
	if ( 'start' === $do ) {
		if ( empty( $_POST['confirm'] ) ) {
			reyon_modern_mkt_back( 'Başlatmak için onay kutusunu işaretleyin.' );
		}
		$rec  = reyon_modern_camp_recipients( $camp );
		$log  = isset( $st['log'] ) ? $st['log'] : array();
		$todo = array();
		$info = array();
		foreach ( $rec as $e => $r ) {
			if ( ! isset( $log[ $e ] ) || 'fail' === $log[ $e ] ) {
				$todo[]     = $e;
				$info[ $e ] = $r;
			}
		}
		$st = array( 'running' => 1, 'started' => time(), 'queue' => $todo, 'info' => $info, 'log' => $log, 'total' => count( $todo ) );
		update_option( $k['state'], $st, false );
		wp_clear_scheduled_hook( $k['hook'] );
		wp_schedule_event( time() + 5, 'sm_5min', $k['hook'] );
		reyon_modern_camp_tick( $camp );
		reyon_modern_mkt_back( count( $todo ) . ' alıcı kuyruğa alındı; ilk parti gönderildi. Kalanlar 5 dakikada bir ' . (int) reyon_modern_mkt_opt( 'batch' ) . ' kişi olarak gider.' );
	}
	if ( 'pause' === $do ) {
		$st['running'] = 0;
		update_option( $k['state'], $st, false );
		wp_clear_scheduled_hook( $k['hook'] );
		reyon_modern_mkt_back( 'Gönderim durduruldu. Kalanlar kuyrukta bekliyor.' );
	}
	if ( 'resume' === $do && ! empty( $st['queue'] ) ) {
		$st['running'] = 1;
		update_option( $k['state'], $st, false );
		wp_clear_scheduled_hook( $k['hook'] );
		wp_schedule_event( time() + 5, 'sm_5min', $k['hook'] );
		reyon_modern_camp_tick( $camp );
		reyon_modern_mkt_back( 'Gönderim sürüyor.' );
	}
	if ( 'unsub_rm' === $do && ! empty( $_POST['email'] ) ) {
		reyon_modern_set_unsub( sanitize_email( wp_unslash( $_POST['email'] ) ), false );
		reyon_modern_mkt_back( 'Adres listeden çıkarıldı.' );
	}
	reyon_modern_mkt_back( '' );
}

/** Önizleme ve test için örnek e-posta (gerçek kupon açmaz). */
function reyon_modern_mkt_sample( $type, $to = '' ) {
	$o  = reyon_modern_mkt_opt();
	$to = $to ? $to : wp_get_current_user()->user_email;
	if ( 'cart' === $type ) {
		$ids  = wc_get_products( array( 'limit' => 2, 'status' => 'publish', 'orderby' => 'popularity', 'return' => 'ids' ) );
		$cart = array();
		$sum  = 0;
		foreach ( $ids as $i => $id ) {
			$cart[] = array( 'p' => $id, 'v' => 0, 'q' => $i ? 1 : 2 );
			$sum   += wc_get_price_including_tax( wc_get_product( $id ) ) * ( $i ? 1 : 2 );
		}
		$row = (object) array( 'lang' => 'tr', 'cart' => wp_json_encode( $cart ), 'name' => 'Ahmet', 'email' => $to, 'total' => $sum, 'token' => 'ornek' );
		return reyon_modern_ab_mail( $row, 1 );
	}
	if ( 'sorry' === $type ) {
		return reyon_modern_rn_mail( $to, 'Ahmet', 'HOSGELORNEK', (float) $o['cb_amount'], (float) $o['cb_min'], reyon_modern_ts_end_in( (int) $o['cb_days'] ), 'tr', 'sorry' );
	}
	return reyon_modern_rn_mail( $to, 'Ahmet', 'YENIORNEK', (float) $o['rn_amount'], (float) $o['rn_min'], reyon_modern_ts_end_in( (int) $o['rn_days'] ) );
}

add_action( 'wp_ajax_sm_mail_preview', 'reyon_modern_mkt_preview' );
function reyon_modern_mkt_preview() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_die( 'Yetki yok.' );
	}
	$mail  = null;
	$email = isset( $_GET['email'] ) ? sanitize_email( wp_unslash( $_GET['email'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$rid = isset( $_GET['row'] ) ? (int) $_GET['row'] : 0; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $rid ) {
		global $wpdb;
		$t   = reyon_modern_carts_table();
		$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $t WHERE id = %d", $rid ) ); // phpcs:ignore
		$mail = $row ? reyon_modern_ab_mail( $row, $row->sent1 ? 2 : 1 ) : null;
	} elseif ( $email ) { // the real e-mail a customer gets (their coupon must already exist)
		$ids = get_posts( array( 'post_type' => 'shop_coupon', 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids', 'meta_query' => array( array( 'key' => '_sm_campaign', 'value' => array( 'renew', 'sorry' ), 'compare' => 'IN' ), array( 'key' => '_sm_owner', 'value' => strtolower( $email ) ) ) ) ); // phpcs:ignore
		if ( $ids ) {
			$c    = new WC_Coupon( $ids[0] );
			$exp  = $c->get_date_expires();
			$mail = reyon_modern_rn_mail( strtolower( $email ), '', strtoupper( $c->get_code() ), (float) $c->get_amount(), (float) $c->get_minimum_amount(), $exp ? $exp->getTimestamp() : time(), 'tr', $c->get_meta( '_sm_campaign' ) );
		}
	} else {
		$mail = reyon_modern_mkt_sample( isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : 'renew' ); // phpcs:ignore WordPress.Security.NonceVerification
	}
	header( 'Content-Type: text/html; charset=utf-8' );
	echo $mail ? $mail['html'] : 'Önizleme için yayında ürün gerekli.'; // phpcs:ignore
	exit;
}

function reyon_modern_mkt_page() {
	global $wpdb;
	$o     = reyon_modern_mkt_opt();
	$st    = get_option( 'reyon_modern_rn_state', array() );
	$log   = isset( $st['log'] ) ? $st['log'] : array();
	$cnt   = array_count_values( $log );
	$rec   = reyon_modern_rn_recipients();
	$unsub = get_option( 'reyon_modern_unsub', array() );
	$unsub = is_array( $unsub ) ? $unsub : array();
	$left  = 0;
	foreach ( $rec as $e => $r ) {
		if ( ! isset( $log[ $e ] ) || 'fail' === $log[ $e ] ) {
			++$left;
		}
	}
	$t   = reyon_modern_carts_table();
	$ab  = $wpdb->get_row( "SELECT COUNT(*) AS n, SUM(sent1 IS NOT NULL) AS s1, SUM(sent2 IS NOT NULL) AS s2, SUM(order_id > 0) AS won, SUM(order_id > 0 AND sent1 IS NOT NULL) AS won_after FROM $t WHERE created > UTC_TIMESTAMP() - INTERVAL 60 DAY" ); // phpcs:ignore
	$msg = isset( $_GET['sm_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['sm_msg'] ) ) : ''; // phpcs:ignore
	$prev = admin_url( 'admin-ajax.php?action=sm_mail_preview&type=' );
	$f    = function ( $k, $label, $help = '', $type = 'number' ) use ( $o ) {
		echo '<tr><th scope="row"><label for="mkt-' . esc_attr( $k ) . '">' . esc_html( $label ) . '</label></th><td>';
		if ( 'checkbox' === $type ) {
			echo '<label><input type="checkbox" id="mkt-' . esc_attr( $k ) . '" name="mkt[' . esc_attr( $k ) . ']" value="1" ' . checked( $o[ $k ], 1, false ) . '> ' . esc_html( $help ) . '</label>';
		} else {
			echo '<input class="' . ( 'text' === $type ? 'large-text' : 'small-text' ) . '" type="' . esc_attr( $type ) . '" id="mkt-' . esc_attr( $k ) . '" name="mkt[' . esc_attr( $k ) . ']" value="' . esc_attr( $o[ $k ] ) . '">' . ( $help ? '<p class="description">' . esc_html( $help ) . '</p>' : '' );
		}
		echo '</td></tr>';
	};
	?>
	<div class="wrap">
		<h1>Reyon E-posta</h1>
		<?php if ( $msg ) : ?><div class="notice notice-info is-dismissible"><p><?php echo esc_html( $msg ); ?></p></div><?php endif; ?>
		<?php if ( reyon_modern_is_staging() ) : ?><div class="notice notice-warning inline"><p><strong>Staging:</strong> bu kopyada e-postalar gönderilmez, yalnızca günlüğe yazılır.</p></div><?php endif; ?>
		<div class="notice notice-warning inline"><p><strong>Yasal not:</strong> Kampanya ve indirim içeren e-postalar 6563 sayılı Kanun kapsamında ticari elektronik iletidir. Alıcıdan önceden onay alınmış olması ve gönderici olarak İYS'ye (iys.org.tr) kayıt gerekir. Her e-postada abonelikten çıkma bağlantısı ve tek tıkla çıkma başlığı vardır; çıkanlara hiçbir pazarlama e-postası gitmez.</p></div>

		<h2>1. "Yenilendik" kupon kampanyası</h2>
		<p><strong><?php echo esc_html( number_format_i18n( count( $rec ) ) ); ?></strong> müşterinin en az <?php echo (int) $o['rn_min_orders']; ?> geçerli siparişi var (başarısız siparişler dahil; iptal, iade ve ödenmemiş siparişler sayılmaz).
		Bunlardan <strong><?php echo esc_html( number_format_i18n( count( array_intersect_key( $rec, $unsub ) ) ) ); ?></strong> kişi abonelikten çıkmış. Her alıcıya kişiye özel, tek kullanımlık, yalnızca kendi e-postasıyla geçerli bir kupon açılır (kod YENI ile başlar). Kupon sepette ve ödeme adımında "Kuponlarım" bölümünde görünür.</p>
		<p>
			Gönderilen: <strong><?php echo (int) ( isset( $cnt['sent'] ) ? $cnt['sent'] : 0 ); ?></strong> ·
			Hata: <strong><?php echo (int) ( isset( $cnt['fail'] ) ? $cnt['fail'] : 0 ); ?></strong> ·
			Abonelikten çıkmış (atlandı): <strong><?php echo (int) ( isset( $cnt['unsub'] ) ? $cnt['unsub'] : 0 ); ?></strong> ·
			Kuponu zaten kullanmış: <strong><?php echo (int) ( isset( $cnt['used'] ) ? $cnt['used'] : 0 ); ?></strong> ·
			Kuyrukta: <strong><?php echo (int) ( isset( $st['queue'] ) ? count( $st['queue'] ) : 0 ); ?></strong>
			<?php if ( ! empty( $st['running'] ) ) : ?> · <span style="color:#1a7f37">Gönderim sürüyor (5 dakikada bir <?php echo (int) $o['batch']; ?> kişi)</span><?php elseif ( ! empty( $st['finished'] ) ) : ?> · Bitti: <?php echo esc_html( wp_date( 'd.m.Y H:i', $st['finished'] ) ); ?><?php endif; ?>
		</p>
		<p><a class="button" href="<?php echo esc_url( $prev . 'renew' ); ?>" target="_blank">E-postayı önizle</a></p>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin:12px 0">
			<input type="hidden" name="action" value="sm_mkt"><?php wp_nonce_field( 'sm_mkt' ); ?>
			<input type="hidden" name="do" value="test">
			<select name="type"><option value="renew">Kampanya e-postası</option><option value="sorry">İptal siparişi olanlara</option><option value="cart">Sepet hatırlatma</option></select>
			<input type="email" name="to" class="regular-text" value="<?php echo esc_attr( wp_get_current_user()->user_email ); ?>">
			<?php submit_button( 'Test e-postası gönder', 'secondary', 'submit', false ); ?>
			<span class="description">Örnek kodla gider; gerçek kupon açılmaz.</span>
		</form>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="padding:14px;background:#fff;border:1px solid #dcdcde;max-width:720px">
			<input type="hidden" name="action" value="sm_mkt"><?php wp_nonce_field( 'sm_mkt' ); ?>
			<?php if ( ! empty( $st['running'] ) ) : ?>
				<input type="hidden" name="do" value="pause"><?php submit_button( 'Gönderimi durdur', 'secondary', 'submit', false ); ?>
			<?php elseif ( ! empty( $st['queue'] ) ) : ?>
				<input type="hidden" name="do" value="resume"><?php submit_button( 'Gönderime devam et (' . count( $st['queue'] ) . ' kişi)', 'primary', 'submit', false ); ?>
			<?php else : ?>
				<input type="hidden" name="do" value="start">
				<label><input type="checkbox" name="confirm" value="1"> <?php echo esc_html( number_format_i18n( $left ) ); ?> müşteriye kupon açılsın ve kampanya e-postası gönderilsin. Daha önce gönderilenlere tekrar gitmez.</label><br><br>
				<?php submit_button( 'Kampanyayı başlat', 'primary', 'submit', false, $left ? array() : array( 'disabled' => 'disabled' ) ); ?>
			<?php endif; ?>
		</form>

		<?php
		$cb_st   = get_option( 'reyon_modern_cb_state', array() );
		$cb_log  = isset( $cb_st['log'] ) ? $cb_st['log'] : array();
		$cb_cnt  = array_count_values( $cb_log );
		$cb_rec  = reyon_modern_cb_recipients();
		$cb_left = 0;
		foreach ( $cb_rec as $e => $r ) {
			if ( ! isset( $cb_log[ $e ] ) || 'fail' === $cb_log[ $e ] ) {
				++$cb_left;
			}
		}
		?>
		<h2>1b. İptal siparişi olanlara: "yepyeni bir deneyim" + ilk siparişe özel kupon</h2>
		<p><strong><?php echo esc_html( number_format_i18n( count( $cb_rec ) ) ); ?></strong> kişinin iptal edilmiş siparişi var ve hiç tamamlanmış siparişi yok ("Yenilendik" alıcıları hariç). Kod HOSGEL ile başlar; tek kullanımlık, yalnızca kendi e-postasıyla geçerli.</p>
		<p>
			Gönderilen: <strong><?php echo (int) ( isset( $cb_cnt['sent'] ) ? $cb_cnt['sent'] : 0 ); ?></strong> ·
			Hata: <strong><?php echo (int) ( isset( $cb_cnt['fail'] ) ? $cb_cnt['fail'] : 0 ); ?></strong> ·
			Abonelikten çıkmış: <strong><?php echo (int) ( isset( $cb_cnt['unsub'] ) ? $cb_cnt['unsub'] : 0 ); ?></strong> ·
			Kuyrukta: <strong><?php echo (int) ( isset( $cb_st['queue'] ) ? count( $cb_st['queue'] ) : 0 ); ?></strong>
			<?php if ( ! empty( $cb_st['running'] ) ) : ?> · <span style="color:#1a7f37">Gönderim sürüyor</span><?php elseif ( ! empty( $cb_st['finished'] ) ) : ?> · Bitti: <?php echo esc_html( wp_date( 'd.m.Y H:i', $cb_st['finished'] ) ); ?><?php endif; ?>
		</p>
		<p><a class="button" href="<?php echo esc_url( $prev . 'sorry' ); ?>" target="_blank">E-postayı önizle</a></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="padding:14px;background:#fff;border:1px solid #dcdcde;max-width:720px">
			<input type="hidden" name="action" value="sm_mkt"><?php wp_nonce_field( 'sm_mkt' ); ?><input type="hidden" name="camp" value="sorry">
			<?php if ( ! empty( $cb_st['running'] ) ) : ?>
				<input type="hidden" name="do" value="pause"><?php submit_button( 'Gönderimi durdur', 'secondary', 'submit', false, array( 'id' => 'sm-cb-pause' ) ); ?>
			<?php elseif ( ! empty( $cb_st['queue'] ) ) : ?>
				<input type="hidden" name="do" value="resume"><?php submit_button( 'Gönderime devam et (' . count( $cb_st['queue'] ) . ' kişi)', 'primary', 'submit', false, array( 'id' => 'sm-cb-resume' ) ); ?>
			<?php else : ?>
				<input type="hidden" name="do" value="start">
				<label><input type="checkbox" name="confirm" value="1" id="sm-cb-confirm"> <?php echo esc_html( number_format_i18n( $cb_left ) ); ?> kişiye ilk siparişe özel kupon açılsın ve e-posta gönderilsin.</label><br><br>
				<?php submit_button( 'İptal kampanyasını başlat', 'primary', 'submit', false, $cb_left ? array( 'id' => 'sm-cb-start' ) : array( 'disabled' => 'disabled' ) ); ?>
			<?php endif; ?>
		</form>

		<h2>2. Sepet hatırlatma</h2>
		<p>Ödeme adımında e-postasını yazıp siparişi tamamlamayanlara ve giriş yapmış olup sepetinde ürün bırakanlara gider. Siparişi veren, sepetini boşaltan ya da abonelikten çıkan kişiye gitmez. Butona tıklayan kişinin sepeti geri gelir ve ödeme adımı açılır.</p>
		<p>Son 60 gün: kaydedilen sepet <strong><?php echo (int) $ab->n; ?></strong> · 1. hatırlatma <strong><?php echo (int) $ab->s1; ?></strong> · 2. hatırlatma <strong><?php echo (int) $ab->s2; ?></strong> · siparişe dönen <strong><?php echo (int) $ab->won; ?></strong> (hatırlatmadan sonra: <?php echo (int) $ab->won_after; ?>)</p>
		<p><a class="button" href="<?php echo esc_url( $prev . 'cart' ); ?>" target="_blank">E-postayı önizle</a></p>

		<?php $sm_rows = $wpdb->get_results( "SELECT id, email, name, total, created, updated, sent1, sent2, order_id FROM $t ORDER BY id DESC LIMIT 25" ); // phpcs:ignore ?>
		<?php if ( $sm_rows ) : ?>
		<table class="widefat striped" style="max-width:960px"><thead><tr><th>E-posta</th><th>Ad</th><th>Sepet</th><th>Son değişiklik</th><th>Durum</th><th></th></tr></thead><tbody>
		<?php foreach ( $sm_rows as $r ) : ?>
			<tr><td><?php echo esc_html( $r->email ); ?></td><td><?php echo esc_html( $r->name ); ?></td><td><?php echo esc_html( reyon_modern_tl( $r->total ) ); ?></td>
			<td><?php echo esc_html( wp_date( 'd.m.Y H:i', strtotime( $r->updated . ' UTC' ) ) ); ?></td>
			<td><?php echo $r->order_id > 0 ? 'Sipariş verdi (#' . (int) $r->order_id . ')' : ( $r->sent2 ? '2 hatırlatma gitti' : ( $r->sent1 ? '1 hatırlatma gitti' : 'Bekliyor' ) ); ?></td>
			<td><a href="<?php echo esc_url( $prev . 'cart&row=' . (int) $r->id ); ?>" target="_blank">E-postayı gör</a></td></tr>
		<?php endforeach; ?>
		</tbody></table>
		<?php endif; ?>

		<h2>3. Ayarlar</h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="sm_mkt"><?php wp_nonce_field( 'sm_mkt' ); ?><input type="hidden" name="do" value="save">
			<table class="form-table" role="presentation">
				<?php
				$f( 'rn_amount', 'Kampanya kupon tutarı (TL)' );
				$f( 'rn_min', 'Kuponun alt sepet tutarı (TL)', '0 = her siparişte geçerli.' );
				$f( 'rn_days', 'Kupon geçerlilik süresi (gün)' );
				$f( 'rn_min_orders', 'Kampanya için en az sipariş sayısı' );
				$f( 'rn_subject', 'Kampanya e-postası konusu', '{amount} yerine tutar yazılır.', 'text' );
				$f( 'cb_amount', 'İptal kampanyası kupon tutarı (TL)' );
				$f( 'cb_min', 'İptal kampanyası alt sepet tutarı (TL)', '0 = her siparişte geçerli.' );
				$f( 'cb_days', 'İptal kampanyası kupon geçerliliği (gün)' );
				$f( 'cb_subject', 'İptal kampanyası e-posta konusu', '{amount} yerine tutar yazılır.', 'text' );
				$f( 'batch', '5 dakikada gönderilecek e-posta', 'SMTP sağlayıcınızın saatlik/günlük sınırına göre ayarlayın (Gmail ~500/gün).' );
				$f( 'ab_on', 'Sepet hatırlatma', 'Açık', 'checkbox' );
				$f( 'ab_delay', '1. hatırlatma (saat sonra)' );
				$f( 'ab_second', '2. hatırlatma (1.\'den kaç saat sonra)', '0 = ikinci hatırlatma yok.' );
				?>
			</table>
			<?php submit_button( 'Kaydet' ); ?>
		</form>

		<h2>4. Abonelikten çıkanlar (<?php echo count( $unsub ); ?>)</h2>
		<?php if ( $unsub ) : ?>
			<table class="widefat striped" style="max-width:720px"><tbody>
			<?php foreach ( array_slice( array_reverse( $unsub, true ), 0, 200, true ) as $e => $when ) : ?>
				<tr><td><?php echo esc_html( $e ); ?></td><td><?php echo esc_html( wp_date( 'd.m.Y H:i', $when ) ); ?></td><td>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin:0"><input type="hidden" name="action" value="sm_mkt"><?php wp_nonce_field( 'sm_mkt' ); ?><input type="hidden" name="do" value="unsub_rm"><input type="hidden" name="email" value="<?php echo esc_attr( $e ); ?>"><button class="button-link" type="submit" onclick="return confirm('Bu kişi yeniden pazarlama e-postası alacak. Yalnızca kişi tekrar onay verdiyse kaldırın.');">Listeden kaldır</button></form>
				</td></tr>
			<?php endforeach; ?>
			</tbody></table>
		<?php else : ?><p>Henüz yok.</p><?php endif; ?>
	</div>
	<?php
}
