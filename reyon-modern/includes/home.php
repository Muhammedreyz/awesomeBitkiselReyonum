<?php
/**
 * [reyon_home]: coded banners, side promos, category shortcuts, best sellers,
 * value packs, trial sizes and assurances. Text comes from the 6-language
 * dictionary and prices from the live products, so banners never go stale.
 */
defined( 'ABSPATH' ) || exit;

add_shortcode( 'reyon_home', 'reyon_modern_sc_home' );
function reyon_modern_sc_home() {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return '';
	}
	ob_start();
	echo '<div class="sm-home sm-wrap">';
	reyon_modern_home_bento();
	reyon_modern_home_pills();
	reyon_modern_home_section( sm_t( 'best' ), wc_get_page_permalink( 'shop' ), reyon_modern_best_sellers( 8 ), 'sm-rail', 'sm-best' );
	reyon_modern_home_why();
	reyon_modern_home_section( sm_t( 'packs_title' ), function_exists( 'reyon_modern_cat_url' ) ? reyon_modern_cat_url( 'paket' ) : wc_get_page_permalink( 'shop' ), reyon_modern_value_packs( 5 ), 'sm-grid', 'sm-packs-sec' );
	reyon_modern_home_reviews();
	$sticks = reyon_modern_sticks();
	if ( $sticks ) {
		$cats = $sticks[0]->get_category_ids();
		$link = $cats ? get_term_link( (int) $cats[0], 'product_cat' ) : wc_get_page_permalink( 'shop' );
		reyon_modern_home_section( sm_t( 'stick_title' ), is_wp_error( $link ) ? wc_get_page_permalink( 'shop' ) : $link, $sticks, 'sm-grid', 'sm-sticks' );
	}
	reyon_modern_home_section( sm_t( 'trial_title' ), function_exists( 'reyon_modern_cat_url' ) ? reyon_modern_cat_url( 'kucuk' ) : wc_get_page_permalink( 'shop' ), reyon_modern_trials( 5 ), 'sm-grid', 'sm-small' );
	reyon_modern_home_blog();
	echo '</div>';
	return ob_get_clean();
}

function reyon_modern_first( $fam, $pack = 1 ) {
	foreach ( sm_family_members( $fam ) as $m ) {
		if ( sm_pack( $m ) === $pack ) {
			return $m;
		}
	}
	return null;
}

function reyon_modern_best_sellers( $n ) {
	return wc_get_products( array( 'status' => 'publish', 'limit' => $n, 'orderby' => 'popularity', 'order' => 'DESC', 'visibility' => 'catalog', 'stock_status' => 'instock' ) );
}
function reyon_modern_value_packs( $n ) {
	$all = wc_get_products( array( 'status' => 'publish', 'limit' => 40, 'visibility' => 'catalog', 'stock_status' => 'instock', 'meta_key' => '_sm_pack', 'meta_value' => 1, 'meta_compare' => '>' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	$all = array_filter( $all, function ( $p ) { return ! sm_is_stick( $p ) && sm_pack_saving( $p ) > 0; } );
	usort( $all, function ( $a, $b ) { return ( sm_pack_saving( $b ) / max( 1, $b->get_price() ) ) <=> ( sm_pack_saving( $a ) / max( 1, $a->get_price() ) ); } );
	return array_slice( $all, 0, $n );
}
/** 10-stick boxes, side by side on the home page (same photo style). */
function reyon_modern_sticks() {
	$out = array();
	foreach ( array( 'plusstick', 'maxstick', 'redstick', 'mysemplusstick' ) as $fam ) {
		$p = reyon_modern_first( $fam, 10 );
		if ( $p ) {
			$out[] = $p;
		}
	}
	return $out;
}
function reyon_modern_trials( $n ) {
	$out = array();
	foreach ( array( 'max43', 'mor43', 'mysem43' ) as $fam ) {
		foreach ( sm_family_members( $fam ) as $m ) {
			if ( ! sm_is_addon_only( $m ) ) { // single sticks are sold only alongside another product
				$out[] = $m;
				break;
			}
		}
	}
	return array_slice( $out, 0, $n );
}

function reyon_modern_home_hero() {
	$plus  = reyon_modern_first( 'plus' );
	$six   = reyon_modern_first( 'max', 6 );
	$my    = reyon_modern_first( 'mysemplus' );
	$stick = reyon_modern_first( 'maxstick', 1 );
	$box   = reyon_modern_first( 'maxstick', 10 );
	$free  = reyon_modern_free_shipping_min();
	$pt    = function ( $v ) { return esc_html( reyon_modern_price_text( $v ) ); };
	$img   = function ( $p ) { return $p ? get_the_post_thumbnail_url( $p->get_id(), 'woocommerce_single' ) : ''; };

	$slides = array();
	if ( $plus ) {
		$slides[] = array( 's-plus', sm_t( 'b1k' ), sm_t( 'b1h' ), sm_t( 'b1p' ), sm_t( 'b1c' ), $plus->get_permalink(), $img( $plus ), sm_discount_pct( $plus ) ? esc_html( reyon_modern_off_label( sm_discount_pct( $plus ) ) ) . '<small>' . esc_html( sm_t( 'off' ) ) . '</small>' : $pt( $plus->get_price() ) );
	}
	if ( $six && sm_pack_saving( $six ) > 0 ) {
		$slides[] = array( 's-pack', sm_t( 'b2k' ), sm_t( 'b2h', array( 'p' => $pt( sm_unit_price( $six ) ) ) ), sm_t( 'b2p', array( 's' => $pt( sm_pack_saving( $six ) ) ) ), sm_t( 'b2c' ), $six->get_permalink(), $img( $six ), $pt( $six->get_price() ) );
	}
	if ( $my ) {
		$slides[] = array( 's-mysem', sm_t( 'b3k' ), sm_t( 'b3h' ), sm_t( 'b3p' ), sm_t( 'b3c' ), $my->get_permalink(), $img( $my ), sm_discount_pct( $my ) ? esc_html( reyon_modern_off_label( sm_discount_pct( $my ) ) ) . '<small>' . esc_html( sm_t( 'off' ) ) . '</small>' : $pt( $my->get_price() ) );
	}
	if ( $stick && $box ) {
		$slides[] = array( 's-stick', sm_t( 'b4k' ), sm_t( 'b4h' ), sm_t( 'b4p', array( 'p' => $pt( $stick->get_price() ), 'b' => $pt( $box->get_price() ) ) ), sm_t( 'b4c' ), $box->get_permalink(), $img( $box ), $pt( $box->get_price() ) );
	}
	// Designed banners (made in Moda, Turkish copy) replace the coded slides on Turkish pages.
	$designed = array();
	if ( reyon_modern_is_tr() ) {
		$links = array(
			'plus'  => array( $plus ? $plus->get_permalink() : '', 'Maximum Power Plus, yeni formül, yüzde 10 indirim' ),
			'paket' => array( function_exists( 'reyon_modern_cat_url' ) ? reyon_modern_cat_url( 'paket' ) : '', '6\'lı pakette yüzde 15 avantaj, kargo bedava' ),
			'mysem' => array( $my ? $my->get_permalink() : '', 'Mysem Life Plus+ 240 g' ),
			'kupon' => array( wc_get_page_permalink( 'shop' ), 'İlk siparişe özel 75 TL indirim kuponu ILK75' ),
		);
		foreach ( $links as $key => $l ) {
			if ( $l[0] && file_exists( REYON_MODERN_DIR . 'assets/banners/tr-' . $key . '.webp' ) ) {
				$designed[] = array( REYON_MODERN_URL . 'assets/banners/tr-' . $key . '.webp?v=' . REYON_MODERN_VERSION, $l[0], $l[1] );
			}
		}
	}
	?>
	<?php echo reyon_modern_home_h1(); // phpcs:ignore ?>
	<section class="sm-hero">
		<?php if ( $designed ) : ?>
		<div class="sm-slides sm-slides--img" aria-roledescription="carousel">
			<?php foreach ( $designed as $i => $d ) : ?>
				<a class="sm-slide sm-slide--img<?php echo 0 === $i ? ' is-on' : ''; ?>" href="<?php echo esc_url( $d[1] ); ?>" role="group" aria-label="<?php echo esc_attr( ( $i + 1 ) . ' / ' . count( $designed ) ); ?>"><img src="<?php echo esc_url( $d[0] ); ?>" alt="<?php echo esc_attr( $d[2] ); ?>" width="1600" height="800" <?php echo 0 === $i ? 'fetchpriority="high"' : 'loading="lazy"'; ?>></a>
			<?php endforeach; ?>
			<button type="button" class="sm-slide-nav is-prev" aria-label="‹">‹</button><button type="button" class="sm-slide-nav is-next" aria-label="›">›</button>
			<div class="sm-dots"><?php foreach ( $designed as $i => $d ) : ?><button type="button"<?php echo 0 === $i ? ' class="is-on"' : ''; ?> aria-label="<?php echo esc_attr( $i + 1 ); ?>"></button><?php endforeach; ?></div>
		</div>
		<?php elseif ( $slides ) : ?>
		<div class="sm-slides" aria-roledescription="carousel">
			<?php foreach ( $slides as $i => $s ) : ?>
				<div class="sm-slide <?php echo esc_attr( $s[0] ); ?><?php echo 0 === $i ? ' is-on' : ''; ?>" role="group" aria-label="<?php echo esc_attr( ( $i + 1 ) . ' / ' . count( $slides ) ); ?>">
					<div class="sm-slide__copy"><span class="sm-kick"><?php echo esc_html( $s[1] ); ?></span><h2><?php echo wp_kses_post( $s[2] ); ?></h2><p><?php echo wp_kses_post( $s[3] ); ?></p><a class="sm-slide__cta" href="<?php echo esc_url( $s[5] ); ?>"><?php echo esc_html( $s[4] ); ?></a></div>
					<div class="sm-slide__art"><?php if ( $s[6] ) : ?><span class="sm-tile"><img src="<?php echo esc_url( $s[6] ); ?>" alt="" <?php echo 0 === $i ? 'fetchpriority="high"' : 'loading="lazy"'; ?>></span><?php endif; ?><span class="sm-chip"><?php echo wp_kses_post( $s[7] ); ?></span></div>
				</div>
			<?php endforeach; ?>
			<?php if ( count( $slides ) > 1 ) : ?>
				<button type="button" class="sm-slide-nav is-prev" aria-label="‹">‹</button><button type="button" class="sm-slide-nav is-next" aria-label="›">›</button>
				<div class="sm-dots"><?php foreach ( $slides as $i => $s ) : ?><button type="button"<?php echo 0 === $i ? ' class="is-on"' : ''; ?> aria-label="<?php echo esc_attr( $i + 1 ); ?>"></button><?php endforeach; ?></div>
			<?php endif; ?>
		</div>
		<?php endif; ?>
		<div class="sm-side"><?php echo reyon_modern_home_side( $six, $free ); // phpcs:ignore ?></div>
	</section>
	<?php
}

/** Side of the hero: live coupon tickets, or the pack and shipping promos. */
function reyon_modern_home_side( $six, $free ) {
	$cards = array();
	foreach ( array_slice( reyon_modern_campaigns(), 0, 2 ) as $c ) {
		$cond    = array();
		if ( $c['min'] > 0 ) {
			$cond[] = sm_t( 'cp_min', array( 'min' => reyon_modern_price_text( $c['min'] ) ) );
		}
		$cond[]  = sm_t( 'cp_code' ) . ': ' . $c['code'];
		$cards[] = sprintf(
			'<a class="sm-hcp sm-hcp--%1$s" href="%2$s"><span class="sm-hcp__amt">%3$s<small>%4$s</small></span><span class="sm-hcp__t"><strong>%5$s</strong><small>%6$s</small><em>%7$s</em></span></a>',
			esc_attr( $c['type'] ),
			esc_url( wc_get_page_permalink( 'shop' ) ),
			reyon_modern_price( $c['amount'], true ),
			esc_html( sm_t( 'off' ) ),
			esc_html( reyon_modern_campaign_label( $c ) ),
			esc_html( implode( ' · ', $cond ) ),
			esc_html( sm_t( 'cp_in_cart' ) . ' →' )
		);
	}
	if ( count( $cards ) < 2 && $six && sm_pack_saving( $six ) > 0 ) {
		$cards[] = '<a class="sm-side__card is-gold" href="' . esc_url( $six->get_permalink() ) . '"><strong>' . esc_html( sm_t( 'side1h', array( 'p' => reyon_modern_price_text( sm_unit_price( $six ) ) ) ) ) . '</strong><span>' . esc_html( sm_t( 'side1s', array( 's' => reyon_modern_price_text( sm_pack_saving( $six ) ) ) ) ) . '</span></a>';
	}
	if ( count( $cards ) < 2 ) {
		$cards[] = '<a class="sm-side__card is-brown" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '"><strong>' . esc_html( sm_t( 'side2h' ) ) . '</strong><span>' . esc_html( sm_t( 'side2s', array( 'free' => reyon_modern_price_text( $free ) ) ) ) . '</span></a>';
	}
	return implode( '', $cards );
}

/** Round shortcuts under the banners (categories and home sections). */
function reyon_modern_home_quick() {
	$cat = 'reyon_modern_cat_url';
	$img = function ( $fam, $pack = 1 ) {
		$p = reyon_modern_first( $fam, $pack );
		return $p ? get_the_post_thumbnail_url( $p->get_id(), 'thumbnail' ) : '';
	};
	$items = array(
		array( sm_t( 'c_paste' ), $cat( 'macun' ), $img( 'plus' ) ),
		array( sm_t( 'c_pack' ), $cat( 'paket' ), $img( 'max', 6 ) ),
		array( sm_t( 'trial_title' ), $cat( 'kucuk' ), $img( 'max43' ) ),
		array( sm_t( 'b4k' ), $cat( 'stick' ), $img( 'maxstick', 10 ) ),
		array( 'Mysem', $cat( 'macun' ), $img( 'mysemplus' ) ),
		array( sm_t( 'c_all' ), wc_get_page_permalink( 'shop' ), $img( 'mor', 3 ) ),
	);
	echo '<nav class="sm-quick" aria-label="' . esc_attr( sm_t( 'categories' ) ) . '">';
	foreach ( $items as $it ) {
		printf(
			'<a class="sm-qc" href="%s"><span class="sm-qc__i">%s</span><span class="sm-qc__t">%s</span></a>',
			esc_url( $it[1] ),
			$it[2] ? '<img src="' . esc_url( $it[2] ) . '" alt="" loading="lazy" width="72" height="72">' : '',
			esc_html( $it[0] )
		);
	}
	echo '</nav>';
}

function reyon_modern_home_section( $title, $more, $products, $class = 'sm-grid', $id = '' ) {
	if ( ! $products ) {
		return;
	}
	echo '<section class="sm-sec rm-shelf"' . ( $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . '><div class="sm-sec__h rm-h"><h2>' . esc_html( $title ) . '</h2><a href="' . esc_url( $more ) . '">' . esc_html( sm_t( 'see_all' ) ) . ' →</a></div>';
	echo reyon_modern_card_grid( $products, $class ); // phpcs:ignore
	echo '</section>';
}

function reyon_modern_home_assure() {
	$free = reyon_modern_free_shipping_min();
	$fee  = reyon_modern_flat_fee();
	$rows = array(
		array( 'cash', sm_t( 'a1' ), sm_t( 'a1s' ) ),
		array( 'truck', sm_t( 'a2', array( 'free' => reyon_modern_price_text( $free ) ) ), $fee ? sm_t( 'a2s', array( 'fee' => reyon_modern_price_text( $fee ) ) ) : '' ),
		array( 'box', sm_t( 'a3' ), sm_t( 'a3s' ) ),
		array( 'chat', sm_t( 'a4' ), sm_t( 'a4s' ) ),
	);
	echo '<section class="sm-sec sm-assure">';
	foreach ( $rows as $r ) {
		echo '<div>' . reyon_modern_icon( $r[0] ) . '<span><strong>' . esc_html( $r[1] ) . '</strong><span>' . esc_html( $r[2] ) . '</span></span></div>'; // phpcs:ignore
	}
	echo '</section>';
}

/* ---------- Bitkisel Reyonum: aktar band, real reviews, blog ---------- */

/** Approved product reviews with stars (cached for an hour; pages are cached anyway). */
function reyon_modern_review_stats() {
	$stats = get_transient( 'reyon_modern_review_stats' );
	if ( false !== $stats ) {
		return $stats;
	}
	global $wpdb;
	$row   = $wpdb->get_row( "SELECT COUNT(*) n, AVG(m.meta_value) avg FROM {$wpdb->comments} c JOIN {$wpdb->posts} p ON p.ID = c.comment_post_ID AND p.post_type = 'product' JOIN {$wpdb->commentmeta} m ON m.comment_id = c.comment_ID AND m.meta_key = 'rating' WHERE c.comment_approved = '1' AND m.meta_value > 0" ); // phpcs:ignore WordPress.DB
	$stats = array( 'n' => $row ? (int) $row->n : 0, 'avg' => $row && $row->avg ? round( (float) $row->avg, 1 ) : 0 );
	set_transient( 'reyon_modern_review_stats', $stats, HOUR_IN_SECONDS );
	return $stats;
}

function reyon_modern_home_why() {
	$st    = reyon_modern_review_stats();
	$free  = reyon_modern_free_shipping_min();
	$items = array(
		array( 'shield', sm_t( 'rb_orig' ), sm_t( 'rb_orig_s' ) ),
		array( 'cash', sm_t( 'a1' ), sm_t( 'a1s' ) ),
		array( 'truck', $free > 0 ? sm_t( 'a2', array( 'free' => reyon_modern_price_text( $free ) ) ) : sm_t( 'a3' ), sm_t( 'a3s' ) ),
		array( 'chat', sm_t( 'a4' ), sm_t( 'f_hours', array( 'h' => reyon_modern_opt( 'support_hours' ) ) ) ),
	);
	?>
	<section class="sm-sec rm-why" aria-labelledby="rm-why-h">
		<div class="rm-why__intro">
			<span class="rm-eyebrow">Bitkisel Reyonum</span>
			<h2 id="rm-why-h"><?php echo esc_html( sm_t( 'why_h' ) ); ?></h2>
			<p><?php echo esc_html( sm_t( 'why_p' ) ); ?></p>
			<?php if ( $st['n'] >= 5 ) : ?>
				<p class="rm-why__rating"><span class="sm-stars"><i aria-hidden="true"><span style="width:<?php echo esc_attr( $st['avg'] / 5 * 100 ); ?>%"></span></i></span><strong><?php echo esc_html( number_format_i18n( $st['avg'], 1 ) ); ?></strong> / 5 · <?php echo esc_html( sm_t( 'reviews_n', array( 'n' => number_format_i18n( $st['n'] ) ) ) ); ?></p>
			<?php endif; ?>
		</div>
		<ul class="rm-why__list">
			<?php foreach ( $items as $it ) : ?>
				<li><?php echo reyon_modern_icon( $it[0] ); // phpcs:ignore ?><span><strong><?php echo esc_html( $it[1] ); ?></strong><?php echo esc_html( $it[2] ); ?></span></li>
			<?php endforeach; ?>
		</ul>
	</section>
	<?php
}

function reyon_modern_home_reviews() {
	$list = get_transient( 'reyon_modern_home_reviews' );
	if ( false === $list ) {
		$list = array();
		$cs   = get_comments( array( 'post_type' => 'product', 'status' => 'approve', 'number' => 40, 'meta_query' => array( array( 'key' => 'rating', 'value' => 4, 'compare' => '>=', 'type' => 'NUMERIC' ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		foreach ( $cs as $c ) {
			$txt = trim( wp_strip_all_tags( $c->comment_content ) );
			if ( mb_strlen( $txt ) < 25 || mb_strlen( $txt ) > 260 || preg_match( '/pimed|https?:/iu', $txt ) ) {
				continue;
			}
			$parts  = preg_split( '/\s+/u', trim( $c->comment_author ) );
			$name   = $parts[0] . ( isset( $parts[1] ) ? ' ' . mb_substr( $parts[1], 0, 1 ) . '.' : '' );
			$list[] = array( 'n' => $name, 't' => $txt, 'r' => (int) get_comment_meta( $c->comment_ID, 'rating', true ), 'p' => (int) $c->comment_post_ID, 'v' => 'yes' === get_comment_meta( $c->comment_ID, 'verified', true ) );
			if ( count( $list ) >= 8 ) {
				break;
			}
		}
		set_transient( 'reyon_modern_home_reviews', $list, 6 * HOUR_IN_SECONDS );
	}
	if ( count( $list ) < 3 ) {
		return;
	}
	echo '<section class="sm-sec rm-reviews" aria-labelledby="rm-rv-h"><div class="sm-sec__h"><h2 id="rm-rv-h">' . esc_html( sm_t( 'rv_h' ) ) . '</h2></div><div class="rm-reviews__rail">';
	foreach ( $list as $r ) {
		$p = wc_get_product( $r['p'] );
		echo '<figure class="rm-rv"><span class="sm-stars"><i aria-hidden="true"><span style="width:' . esc_attr( $r['r'] * 20 ) . '%"></span></i></span><blockquote>' . esc_html( $r['t'] ) . '</blockquote><figcaption><strong>' . esc_html( $r['n'] ) . '</strong>' . ( $r['v'] ? ' <span class="rm-rv__v">' . reyon_modern_icon( 'check' ) . esc_html( sm_t( 'verified' ) ) . '</span>' : '' ) . ( $p ? '<a href="' . esc_url( $p->get_permalink() ) . '">' . esc_html( $p->get_name() ) . '</a>' : '' ) . '</figcaption></figure>'; // phpcs:ignore
	}
	echo '</div></section>';
}

function reyon_modern_home_blog() {
	$posts = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 3, 'suppress_filters' => false ) );
	if ( count( $posts ) < 3 ) {
		return;
	}
	$blog = get_option( 'page_for_posts' );
	echo '<section class="sm-sec rm-blog"><div class="sm-sec__h"><h2>' . esc_html( sm_t( 'blog_h' ) ) . '</h2>' . ( $blog ? '<a href="' . esc_url( get_permalink( $blog ) ) . '">' . esc_html( sm_t( 'see_all' ) ) . '</a>' : '' ) . '</div><div class="rm-blog__grid">';
	foreach ( $posts as $post ) {
		$img = get_the_post_thumbnail( $post, 'medium_large', array( 'loading' => 'lazy', 'alt' => '' ) );
		echo '<a class="rm-post" href="' . esc_url( get_permalink( $post ) ) . '">' . ( $img ? '<span class="rm-post__img">' . $img . '</span>' : '' ) . '<span class="rm-post__t">' . esc_html( get_the_title( $post ) ) . '</span><span class="rm-post__x">' . esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt( $post ) ), 18 ) ) . '</span></a>'; // phpcs:ignore
	}
	echo '</div></section>';
}

add_action( 'comment_post', 'reyon_modern_flush_review_cache' );
add_action( 'wp_set_comment_status', 'reyon_modern_flush_review_cache' );
function reyon_modern_flush_review_cache() {
	delete_transient( 'reyon_modern_review_stats' );
	delete_transient( 'reyon_modern_home_reviews' );
}

/* ---------- Bento hero: headline tile, rating, coupon, pack saving, COD ---------- */
function reyon_modern_home_bento() {
	$plus = reyon_modern_first( 'plus' );
	$six  = reyon_modern_first( 'max', 6 );
	$hero = $plus ? $plus : reyon_modern_first( 'max' );
	$st   = reyon_modern_review_stats();
	$free = reyon_modern_free_shipping_min();
	$cps  = function_exists( 'reyon_modern_campaigns' ) ? reyon_modern_campaigns() : array();
	$cp   = $cps ? $cps[ count( $cps ) - 1 ] : null; // first-order coupon is listed last
	$shop = wc_get_page_permalink( 'shop' );
	$pack = function_exists( 'reyon_modern_cat_url' ) ? reyon_modern_cat_url( 'paket' ) : $shop;
	echo reyon_modern_home_h1(); // phpcs:ignore
	?>
	<section class="rb-bento">
		<a class="rb-tile rb-tile--hero" href="<?php echo esc_url( $hero ? $hero->get_permalink() : $shop ); ?>">
			<span class="rb-pill rb-pill--glass"><?php echo esc_html( sm_t( 'rb_new' ) ); ?></span>
			<span class="rb-hero__h"><?php echo wp_kses_post( sm_t( 'rb_h' ) ); ?></span>
			<span class="rb-hero__p"><?php echo esc_html( sm_t( 'rb_p' ) ); ?></span>
			<span class="rb-hero__cta"><span class="rb-btn rb-btn--lime"><?php echo esc_html( sm_t( 'rb_cta' ) ); ?> <?php echo reyon_modern_icon( 'arrow' ); // phpcs:ignore ?></span><?php if ( $hero ) : ?><span class="rb-hero__price"><?php echo wp_kses_post( wc_price( $hero->get_price(), array( 'decimals' => 0 ) ) ); ?><?php if ( sm_discount_pct( $hero ) ) : ?><s><?php echo wp_kses_post( wc_price( $hero->get_regular_price(), array( 'decimals' => 0 ) ) ); ?></s><?php endif; ?></span><?php endif; ?></span>
			<?php if ( $hero ) : ?><span class="rb-hero__img"><?php echo $hero->get_image( 'woocommerce_single', array( 'alt' => $hero->get_name(), 'fetchpriority' => 'high', 'loading' => 'eager' ) ); // phpcs:ignore ?></span><?php endif; ?>
		</a>
		<div class="rb-tile rb-tile--rating">
			<?php if ( $st['n'] >= 5 ) : ?>
				<strong class="rb-big"><?php echo esc_html( number_format_i18n( $st['avg'], 1 ) ); ?><small>/5</small></strong>
				<span class="sm-stars"><i aria-hidden="true"><span style="width:<?php echo esc_attr( $st['avg'] / 5 * 100 ); ?>%"></span></i></span>
				<span><?php echo esc_html( sm_t( 'reviews_n', array( 'n' => number_format_i18n( $st['n'] ) ) ) ); ?></span>
			<?php else : ?>
				<?php echo reyon_modern_icon( 'shield' ); // phpcs:ignore ?><strong><?php echo esc_html( sm_t( 'rb_orig' ) ); ?></strong>
			<?php endif; ?>
		</div>
		<?php if ( $cp ) : ?>
		<a class="rb-tile rb-tile--coupon" href="<?php echo esc_url( $shop ); ?>">
			<span class="rb-small"><?php echo esc_html( reyon_modern_campaign_label( $cp ) ); ?></span>
			<strong class="rb-big"><?php echo wp_kses_post( reyon_modern_price( $cp['amount'], true ) ); ?></strong>
			<span class="rb-code"><?php echo esc_html( $cp['code'] ); ?></span>
			<?php if ( $cp['min'] > 0 ) : ?><span class="rb-small"><?php echo esc_html( sm_t( 'cp_min', array( 'min' => reyon_modern_price_text( $cp['min'] ) ) ) ); ?></span><?php endif; ?>
		</a>
		<?php endif; ?>
		<?php if ( $six && sm_pack_saving( $six ) > 0 ) : ?>
		<a class="rb-tile rb-tile--pack" href="<?php echo esc_url( $pack ); ?>">
			<span class="rb-small"><?php echo esc_html( sm_t( 'packs_title' ) ); ?></span>
			<strong><?php echo esc_html( sm_t( 'side1h', array( 'p' => reyon_modern_price_text( sm_unit_price( $six ) ) ) ) ); ?></strong>
			<span class="rb-save"><?php echo esc_html( sm_t( 'saving', array( 'p' => reyon_modern_price_text( sm_pack_saving( $six ) ) ) ) ); ?></span>
			<span class="rb-pack__img"><?php echo $six->get_image( 'woocommerce_thumbnail', array( 'alt' => '', 'loading' => 'lazy' ) ); // phpcs:ignore ?></span>
		</a>
		<?php endif; ?>
		<div class="rb-tile rb-tile--cod">
			<?php echo reyon_modern_icon( 'cash' ); // phpcs:ignore ?>
			<strong><?php echo esc_html( sm_t( 'a1' ) ); ?></strong>
			<span><?php echo esc_html( $free > 0 ? sm_t( 'a2', array( 'free' => reyon_modern_price_text( $free ) ) ) : sm_t( 'a1s' ) ); ?></span>
		</div>
	</section>
	<?php
}

/* ---------- Category pills with thumbnails ---------- */
function reyon_modern_home_pills() {
	$cat = function ( $k ) { return function_exists( 'reyon_modern_cat_url' ) ? reyon_modern_cat_url( $k ) : wc_get_page_permalink( 'shop' ); };
	$img = function ( $fam, $pack = 1 ) {
		$p = reyon_modern_first( $fam, $pack );
		return $p ? get_the_post_thumbnail_url( $p->get_id(), 'thumbnail' ) : '';
	};
	$items = array(
		array( sm_t( 'c_all' ), wc_get_page_permalink( 'shop' ), $img( 'mor', 3 ) ),
		array( sm_t( 'c_paste' ), $cat( 'macun' ), $img( 'plus' ) ),
		array( sm_t( 'c_pack' ), $cat( 'paket' ), $img( 'max', 6 ) ),
		array( sm_t( 'trial_title_s' ), $cat( 'kucuk' ), $img( 'max43' ) ),
		array( sm_t( 'b4k' ), $cat( 'stick' ), $img( 'plusstick', 10 ) ),
	);
	echo '<nav class="rb-pills" aria-label="' . esc_attr( sm_t( 'categories' ) ) . '">';
	foreach ( $items as $it ) {
		printf( '<a href="%s">%s<span>%s</span></a>', esc_url( $it[1] ), $it[2] ? '<img src="' . esc_url( $it[2] ) . '" alt="" width="40" height="40" loading="lazy">' : '', esc_html( $it[0] ) );
	}
	echo '</nav>';
}
