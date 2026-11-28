<?php
/**
 * Removes every mention of epimedium from product texts in all languages
 * (titles, slugs, descriptions, Rank Math fields, image alt texts, tags).
 * Old values are kept in post meta (_sm_noepi_*) and can be restored.
 */
defined( 'ABSPATH' ) || exit;

function reyon_modern_epi_re() {
	return '(?:epimed[\p{L}\-]*|эпимед\p{L}*|(?:ال)?[إا]بيميديوم)';
}

function reyon_modern_has_epi( $t ) {
	return (bool) preg_match( '/' . reyon_modern_epi_re() . '/iu', (string) $t );
}

/** Same text without epimedium: phrases are reworded, list entries dropped, leftover sentences removed. */
function reyon_modern_noepi_text( $t, $short = false ) {
	$t = (string) $t;
	if ( ! reyon_modern_has_epi( $t ) ) {
		return $t;
	}
	$e     = reyon_modern_epi_re();
	$pairs = array(
		'/epimedyumlu\s+bitkisel\s+karışımlı\s+macun/iu' => 'bitkisel karışımlı macun',
		'/Epimedyumlu Macun/u'                            => 'Bitkisel Karışımlı Macun',
		'/epimedyumlu\s+macun/iu'                         => 'bitkisel karışımlı macun',
		'/epimedyumlu\s+/iu'                              => '',
		'/epimedium\s+paste/iu'                           => 'herbal paste',
		'/паст\p{L}*\s+с\s+эпимедиум\p{L}*/iu'            => 'травяная паста',
	);
	$t = preg_replace( array_keys( $pairs ), array_values( $pairs ), $t );
	// List items that name it.
	$t = preg_replace( '/<li[^>]*>(?:(?!<\/li>).)*' . $e . '(?:(?!<\/li>).)*<\/li>\s*/isu', '', $t );
	// Entries in comma lists: "…, epimedyum, …" / "epimedium extract, …" / "… ve epimedyum".
	$word = $e . '(?:\s+(?:ekstraktı|ekstresi|özü|extract|extracts|экстракт\p{L}*))?';
	$t    = preg_replace( '/(?:экстракт\p{L}*\s+|خلاصة\s+)?' . $word . '\s*[,،]\s*/iu', '', $t );
	$t    = preg_replace( '/\s*[,،]\s*(?:экстракт\p{L}*\s+|خلاصة\s+)?' . $word . '/iu', '', $t );
	$t    = preg_replace( '/\s+(?:ve|and|и|و)\s*' . $word . '/iu', '', $t );
	$t    = preg_replace( '/' . $word . '\s+(?:ve|and|и)\s+/iu', '', $t );
	if ( $short ) {
		$t = preg_replace( '/\s*' . $e . '\s*/iu', ' ', $t );
		return trim( preg_replace( '/\s{2,}/u', ' ', $t ) );
	}
	// Anything left: drop the sentence.
	$t = preg_replace( '/[^.!?<>\n]*' . $e . '[^.!?<>\n]*[.!?]?\s*/iu', '', $t );
	$t = preg_replace( array( '/\s{2,}/u', '/<(p|h\d|strong|em)[^>]*>\s*<\/\1>/u' ), array( ' ', '' ), $t );
	return trim( $t );
}

/** Everything to change: list of [type, id, field, old, new]. */
function reyon_modern_noepi_plan() {
	$plan = array();
	$ids  = get_posts( array( 'post_type' => array( 'product', 'product_variation' ), 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => -1, 'lang' => '', 'fields' => 'ids' ) );
	foreach ( $ids as $id ) {
		$post = get_post( $id );
		$lang = function_exists( 'pll_get_post_language' ) ? pll_get_post_language( $id ) : 'tr';
		$intl = $lang && 'tr' !== $lang && 'product' === $post->post_type;
		if ( reyon_modern_has_epi( $post->post_title ) ) {
			$plan[] = array( 'post', $id, 'post_title', $post->post_title, reyon_modern_noepi_text( $post->post_title, true ) );
		}
		if ( $intl ) {
			// Other languages: old machine-translated texts carry health claims; replace with a plain, claim-free text.
			$name = reyon_modern_noepi_text( $post->post_title, true );
			foreach ( array( 'post_content' => 'body', 'post_excerpt' => 'short' ) as $f => $part ) {
				$new = reyon_modern_intl_copy( $lang, $part, $name, $id );
				if ( $new && $new !== $post->$f ) {
					$plan[] = array( 'post', $id, $f, $post->$f, $new );
				}
			}
			$rd  = get_post_meta( $id, 'rank_math_description', true );
			$new = reyon_modern_intl_copy( $lang, 'short', $name, $id );
			if ( $new && $rd !== $new ) {
				$plan[] = array( 'meta', $id, 'rank_math_description', (string) $rd, wp_strip_all_tags( $new ) );
			}
		} else {
			foreach ( array( 'post_content', 'post_excerpt' ) as $f ) {
				if ( reyon_modern_has_epi( $post->$f ) ) {
					$plan[] = array( 'post', $id, $f, $post->$f, reyon_modern_noepi_text( $post->$f ) );
				}
			}
		}
		if ( preg_match( '/epimed|%d1%8d%d0%bf%d0%b8%d0%bc%d0%b5%d0%b4/i', $post->post_name ) ) {
			$plan[] = array( 'post', $id, 'post_name', $post->post_name, '' ); // new slug is made from the cleaned title
		}
		foreach ( $intl ? array( 'rank_math_title', 'rank_math_focus_keyword' ) : array( 'rank_math_title', 'rank_math_description', 'rank_math_focus_keyword' ) as $m ) {
			$v = get_post_meta( $id, $m, true );
			if ( is_string( $v ) && reyon_modern_has_epi( $v ) ) {
				$plan[] = array( 'meta', $id, $m, $v, reyon_modern_noepi_text( $v, 'rank_math_description' !== $m ) );
			}
		}
		foreach ( array_filter( array_merge( array( get_post_thumbnail_id( $id ) ), (array) get_post_meta( $id, '_product_image_gallery', true ) ? explode( ',', (string) get_post_meta( $id, '_product_image_gallery', true ) ) : array() ) ) as $img ) {
			$alt = get_post_meta( (int) $img, '_wp_attachment_image_alt', true );
			if ( reyon_modern_has_epi( $alt ) ) {
				$plan[] = array( 'meta', (int) $img, '_wp_attachment_image_alt', $alt, reyon_modern_noepi_text( $alt, true ) );
			}
			$at = get_post_field( 'post_title', (int) $img );
			if ( reyon_modern_has_epi( $at ) ) {
				$plan[] = array( 'post', (int) $img, 'post_title', $at, trim( str_replace( '-', ' ', reyon_modern_noepi_text( str_replace( '-', ' ', $at ), true ) ) ) ?: 'Sidra Bitkisel' );
			}
		}
	}
	// Image files whose name carries it: a renamed copy is made, the old file stays so old links keep working.
	$atts = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => -1, 'lang' => '', 'fields' => 'ids', 'meta_query' => array( array( 'key' => '_wp_attached_file', 'value' => 'epimed', 'compare' => 'LIKE' ) ) ) );
	foreach ( $atts as $aid ) {
		$file = (string) get_post_meta( $aid, '_wp_attached_file', true );
		$plan[] = array( 'file', $aid, '_wp_attached_file', $file, reyon_modern_noepi_file( $file ) );
	}
	foreach ( array( 'product_tag', 'product_cat', 'pa_icerik' ) as $tax ) {
		if ( ! taxonomy_exists( $tax ) ) {
			continue;
		}
		$terms = get_terms( array( 'taxonomy' => $tax, 'hide_empty' => false, 'lang' => '' ) );
		foreach ( is_wp_error( $terms ) ? array() : $terms as $term ) {
			if ( reyon_modern_has_epi( $term->name . ' ' . $term->description ) ) {
				$plan[] = array( 'term', $term->term_id, $tax, $term->name, 'product_tag' === $tax ? '(silinecek)' : reyon_modern_noepi_text( $term->name, true ) );
			}
		}
	}
	return $plan;
}

function reyon_modern_apply_noepi( $restore ) {
	$log = array();
	if ( $restore ) {
		global $wpdb;
		$rows = $wpdb->get_results( "SELECT post_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE meta_key LIKE '\\_sm\\_noepi\\_%'" ); // phpcs:ignore
		foreach ( $rows as $r ) {
			$f = substr( $r->meta_key, strlen( '_sm_noepi_' ) );
			if ( in_array( $f, array( 'post_title', 'post_content', 'post_excerpt', 'post_name' ), true ) ) {
				wp_update_post( wp_slash( array( 'ID' => (int) $r->post_id, $f => $r->meta_value ) ) );
			} else {
				update_post_meta( (int) $r->post_id, $f, wp_slash( maybe_unserialize( $r->meta_value ) ) );
			}
			delete_post_meta( (int) $r->post_id, $r->meta_key );
			$log[] = 'Geri alındı: #' . $r->post_id . ' ' . $f;
		}
		return $log;
	}
	$slugs = array();
	foreach ( reyon_modern_noepi_plan() as $c ) {
		list( $type, $id, $field, $old, $new ) = $c;
		if ( 'term' === $type ) {
			if ( 'product_tag' === $field ) {
				wp_delete_term( $id, $field );
				$log[] = 'Etiket silindi: ' . $old;
			} else {
				wp_update_term( $id, $field, array( 'name' => $new, 'description' => reyon_modern_noepi_text( get_term_field( 'description', $id, $field, 'raw' ) ) ) );
				$log[] = 'Terim: ' . $old . ' → ' . $new;
			}
			continue;
		}
		if ( 'file' === $type ) {
			if ( reyon_modern_noepi_copy_file( $id, $old, $new ) ) {
				$log[] = 'Dosya: ' . $old . ' → ' . $new;
			}
			continue;
		}
		if ( '' === (string) get_post_meta( $id, '_sm_noepi_' . $field, true ) ) {
			add_post_meta( $id, '_sm_noepi_' . $field, wp_slash( $old ), true );
		}
		if ( 'post_name' === $field ) {
			$slugs[] = $id;
			continue;
		}
		if ( 'post' === $type ) {
			wp_update_post( wp_slash( array( 'ID' => $id, $field => $new ) ) );
		} else {
			update_post_meta( $id, $field, wp_slash( $new ) );
		}
		$log[] = '#' . $id . ' ' . $field . ': ' . wp_html_excerpt( $old, 90, '…' ) . ' → ' . wp_html_excerpt( $new, 90, '…' );
	}
	// Slugs last, from the cleaned titles; WordPress keeps the old slug and redirects it (301).
	foreach ( $slugs as $id ) {
		$slug = wp_unique_post_slug( sanitize_title( get_post_field( 'post_title', $id ) ), $id, get_post_status( $id ), get_post_type( $id ), 0 );
		wp_update_post( array( 'ID' => $id, 'post_name' => $slug ) );
		$log[] = '#' . $id . ' adres: ' . get_post_meta( $id, '_sm_noepi_post_name', true ) . ' → ' . $slug;
	}
	return $log;
}

/**
 * Plain product text for EN/RU/AR: what it is, ingredients without epimedium,
 * how to use, who should not use it, "not a medicine". No health claims.
 */
function reyon_modern_intl_copy( $lang, $part, $name, $id ) {
	$p     = wc_get_product( $id );
	$pack  = $p ? sm_pack( $p ) : 1;
	$stick = $p && false !== strpos( sm_family( $p ), 'stick' );
	$t     = array(
		'en' => array(
			'is'    => '%s is a herbal mixed paste made by Sidra Bitkisel in Turkey.',
			'pack'  => 'This pack contains %d jars; the price per jar is lower than buying them one by one.',
			'box'   => 'The box contains 10 single-use 12 g sticks.',
			'ing_h' => 'Ingredients',
			'ing'   => array( 'Pine honey', 'Bee pollen', 'Carob powder', 'Ginseng extract', 'Ginkgo extract' ),
			'label' => 'The full ingredient list is printed on the label.',
			'use_h' => 'How to use',
			'use'   => array( 'Stir the paste well before use.', 'One teaspoon is enough.', 'Do not use more than once in 24 hours.' ),
			'use_s' => array( 'Each stick is single-use; open and consume directly.', 'Do not use more than once in 24 hours.' ),
			'no_h'  => 'Who should not use it',
			'no'    => array( 'People with chronic conditions such as heart disease, high blood pressure or diabetes', 'Pregnant or breastfeeding women', 'Anyone under 18', 'If you take medication regularly, ask your doctor first.' ),
			'store' => 'Keep out of reach of children, in a cool and dry place, with the lid closed.',
			'med'   => 'This is a herbal food product, not a medicine. It is not intended to prevent or treat any disease.',
			'short' => '%s: herbal mixed paste with pine honey, bee pollen, carob, ginseng and ginkgo extract. Pay by cash or card on delivery.',
		),
		'ru' => array(
			'is'    => '%s — травяная паста-смесь производства Sidra Bitkisel (Турция).',
			'pack'  => 'В наборе %d банок; цена за банку ниже, чем при покупке по одной.',
			'box'   => 'В коробке 10 одноразовых стиков по 12 г.',
			'ing_h' => 'Состав',
			'ing'   => array( 'Сосновый мёд', 'Пчелиная пыльца', 'Порошок рожкового дерева', 'Экстракт женьшеня', 'Экстракт гинкго' ),
			'label' => 'Полный состав указан на этикетке.',
			'use_h' => 'Как употреблять',
			'use'   => array( 'Перед употреблением хорошо перемешайте пасту.', 'Достаточно одной чайной ложки.', 'Не употребляйте чаще одного раза в 24 часа.' ),
			'use_s' => array( 'Стик одноразовый: откройте и употребите сразу.', 'Не употребляйте чаще одного раза в 24 часа.' ),
			'no_h'  => 'Кому не рекомендуется',
			'no'    => array( 'Людям с хроническими заболеваниями: сердце, давление, диабет', 'Беременным и кормящим женщинам', 'Лицам младше 18 лет', 'Если вы регулярно принимаете лекарства, сначала посоветуйтесь с врачом.' ),
			'store' => 'Хранить в недоступном для детей, прохладном и сухом месте, с закрытой крышкой.',
			'med'   => 'Это травяной пищевой продукт, а не лекарство. Он не предназначен для профилактики или лечения каких-либо заболеваний.',
			'short' => '%s: травяная паста с сосновым мёдом, пчелиной пыльцой, рожковым деревом, экстрактами женьшеня и гинкго. Оплата наличными или картой при получении.',
		),
		'ar' => array(
			'is'    => '%s معجون عشبي مخلوط من إنتاج سدرة للأعشاب في تركيا.',
			'pack'  => 'تحتوي هذه العبوة على %d علب، وسعر العلبة فيها أقل من شرائها منفردة.',
			'box'   => 'تحتوي العلبة على 10 أعواد للاستخدام مرة واحدة، وزن كل عود 12 غ.',
			'ing_h' => 'المكونات',
			'ing'   => array( 'عسل الصنوبر', 'حبوب لقاح النحل', 'مسحوق الخروب', 'خلاصة الجنسنج', 'خلاصة الجنكة' ),
			'label' => 'القائمة الكاملة للمكونات مطبوعة على الملصق.',
			'use_h' => 'طريقة الاستخدام',
			'use'   => array( 'حرّك المعجون جيداً قبل الاستخدام.', 'تكفي ملعقة صغيرة واحدة.', 'لا تستخدمه أكثر من مرة واحدة خلال 24 ساعة.' ),
			'use_s' => array( 'العود للاستخدام مرة واحدة؛ افتحه وتناوله مباشرة.', 'لا تستخدمه أكثر من مرة واحدة خلال 24 ساعة.' ),
			'no_h'  => 'من لا ينبغي له استخدامه',
			'no'    => array( 'أصحاب الأمراض المزمنة مثل أمراض القلب وضغط الدم والسكري', 'الحوامل والمرضعات', 'من هم دون 18 عاماً', 'إذا كنت تتناول أدوية بانتظام فاستشر طبيبك أولاً.' ),
			'store' => 'يُحفظ بعيداً عن متناول الأطفال في مكان بارد وجاف مع إغلاق الغطاء.',
			'med'   => 'هذا منتج غذائي عشبي وليس دواءً، ولا يهدف إلى الوقاية من أي مرض أو علاجه.',
			'short' => '%s: معجون عشبي بعسل الصنوبر وحبوب لقاح النحل والخروب وخلاصة الجنسنج والجنكة. الدفع نقداً أو بالبطاقة عند الاستلام.',
		),
	);
	if ( ! isset( $t[ $lang ] ) ) {
		return '';
	}
	$c = $t[ $lang ];
	if ( 'short' === $part ) {
		return sprintf( $c['short'], $name );
	}
	$li = function ( $items ) {
		return '<ul><li>' . implode( '</li><li>', array_map( 'esc_html', $items ) ) . '</li></ul>';
	};
	$h = '<p>' . esc_html( sprintf( $c['is'], $name ) ) . '</p>';
	if ( $stick && $pack >= 10 ) {
		$h .= '<p>' . esc_html( $c['box'] ) . '</p>';
	} elseif ( $pack > 1 ) {
		$h .= '<p>' . esc_html( sprintf( $c['pack'], $pack ) ) . '</p>';
	}
	$h .= '<h2>' . esc_html( $c['ing_h'] ) . '</h2>' . $li( $c['ing'] ) . '<p>' . esc_html( $c['label'] ) . '</p>';
	$h .= '<h2>' . esc_html( $c['use_h'] ) . '</h2>' . $li( $stick ? $c['use_s'] : $c['use'] );
	$h .= '<h2>' . esc_html( $c['no_h'] ) . '</h2>' . $li( $c['no'] ) . '<p>' . esc_html( $c['store'] ) . '</p>';
	$h .= '<p><em>' . esc_html( $c['med'] ) . '</em></p>';
	return $h;
}

function reyon_modern_noepi_file( $file ) {
	$f = preg_replace( '/epimed[a-z]*-?/i', '', $file );
	return preg_replace( '#/-#', '/', $f );
}

/** Copies the image and its sizes under the clean name and points the attachment at them. */
function reyon_modern_noepi_copy_file( $id, $old, $new ) {
	$up   = wp_get_upload_dir();
	$base = trailingslashit( $up['basedir'] );
	$dir  = trailingslashit( dirname( $base . $old ) );
	if ( ! file_exists( $base . $old ) ) {
		return false;
	}
	$meta = wp_get_attachment_metadata( $id );
	add_post_meta( $id, '_sm_noepi__wp_attached_file', $old, true );
	add_post_meta( $id, '_sm_noepi__wp_attachment_metadata', $meta, true );
	$new = dirname( $old ) . '/' . wp_unique_filename( dirname( $base . $old ), basename( $new ) );
	copy( $base . $old, $base . $new );
	$old_stem = pathinfo( $old, PATHINFO_FILENAME );
	$new_stem = pathinfo( $new, PATHINFO_FILENAME );
	if ( is_array( $meta ) ) {
		$meta['file'] = $new;
		foreach ( (array) ( isset( $meta['sizes'] ) ? $meta['sizes'] : array() ) as $k => $sz ) {
			$nf = str_replace( $old_stem, $new_stem, $sz['file'] );
			if ( file_exists( $dir . $sz['file'] ) && ! file_exists( $dir . $nf ) ) {
				copy( $dir . $sz['file'], $dir . $nf );
			}
			$meta['sizes'][ $k ]['file'] = $nf;
		}
		if ( ! empty( $meta['original_image'] ) ) {
			$orig                   = $meta['original_image'];
			$meta['original_image'] = str_replace( $old_stem, $new_stem, $orig );
			if ( file_exists( $dir . $orig ) && ! file_exists( $dir . $meta['original_image'] ) ) {
				copy( $dir . $orig, $dir . $meta['original_image'] );
			}
		}
		wp_update_attachment_metadata( $id, $meta );
	}
	update_post_meta( $id, '_wp_attached_file', $new );
	return true;
}
