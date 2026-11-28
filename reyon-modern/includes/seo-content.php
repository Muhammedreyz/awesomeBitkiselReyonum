<?php
/**
 * Turkish product copy written for search: one unique text per product line
 * (the old texts were the same on every product, which search engines treat as
 * duplicate content) and no disease or performance claims (Turkish rules for
 * herbal products forbid them, and the old copy contradicted its own notice).
 *
 * Applied from Ayarlar → Reyon Modern → "Ürün açıklamalarını yenile".
 * The previous description and short description are kept in post meta
 * (_sm_old_content / _sm_old_excerpt) and can be restored from the same screen.
 */
defined( 'ABSPATH' ) || exit;

function reyon_modern_ingredient_notes() {
	return array(
		'cam'     => array( 'Çam balı', 'Ege ve Akdeniz\'in çam ormanlarında, çam ağaçlarının özsuyuyla beslenen böceklerin salgısından arıların ürettiği koyu renkli bal. Karışımın tatlı tabanını oluşturur.' ),
		'polen'   => array( 'Arı poleni', 'Bal arılarının çiçeklerden topladığı polen taneleri. Karışıma doğal bir tat ve doku katar.' ),
		'keci'    => array( 'Keçiboynuzu tozu', 'Keçiboynuzu meyvesinin kurutulup öğütülmesiyle elde edilir; doğal tatlılığıyla macunun kıvamını tamamlar.' ),
		'ginseng' => array( 'Ginseng ekstraktı', 'Panax ginseng bitkisinin kökünden elde edilen, Asya mutfağında ve geleneksel kullanımda bilinen bir ekstrakt.' ),
		'ginkgo'  => array( 'Ginkgo ekstraktı', 'Dünyanın en eski ağaç türlerinden Ginkgo biloba\'nın yapraklarından elde edilen ekstrakt.' ),
	);
}

/** Copy per product line. */
function reyon_modern_seo_lines() {
	$fs   = function_exists( 'reyon_modern_free_shipping_min' ) && reyon_modern_free_shipping_min() > 0 ? number_format_i18n( reyon_modern_free_shipping_min() ) : '1.000';
	$all  = array( 'cam', 'polen', 'keci', 'ginseng', 'ginkgo' );
	$noep = array( 'cam', 'polen', 'keci', 'ginseng', 'ginkgo' );
	return array(
		'max'       => array(
			'name'  => 'Sidra Maximum Power Bitkisel Karışımlı Macun',
			'kw'    => 'maximum power macun',
			'size'  => '240 g kavanoz',
			'ing'   => $all,
			'intro' => 'Sidra Maximum Power, çam balı ve arı poleni tabanına ginseng ve ginkgo ekstraktları eklenerek hazırlanan bitkisel karışımlı bir macundur. 240 gramlık kavanozda, kaşıkla kolayca alınabilen yumuşak bir kıvamdadır.',
			'about' => 'Maximum Power, Sidra\'nın en çok tercih edilen macunudur. Tarifinde altı bileşen bulunur ve her kavanoz aynı oranlarla hazırlanır. Tek kavanoz olarak ya da adet başı daha uygun gelen 3\'lü ve 6\'lı paketlerle alınabilir; önce tanımak isteyenler için 43 gramlık küçük boyu da vardır.',
			'title' => 'Sidra Maximum Power Macun 240 g | Bitkisel Karışımlı Macun',
			'desc'  => 'Sidra Maximum Power bitkisel karışımlı macun 240 g: çam balı, arı poleni, ginseng ve ginkgo. Kapıda ödeme, ' . $fs . ' TL üzeri kargo bedava.',
			'short' => 'Çam balı, arı poleni, keçiboynuzu tozu, ginseng ve ginkgo ekstraktıyla hazırlanan bitkisel karışımlı macun. 240 g kavanoz; kapıda nakit veya kartla ödeme.',
		),
		'plus'      => array(
			'name'  => 'Sidra Maximum Power Plus Bitkisel Karışımlı Macun',
			'kw'    => 'maximum power plus',
			'size'  => '240 g kavanoz',
			'ing'   => $all,
			'intro' => 'Maximum Power Plus, Sidra\'nın Maximum Power serisinin Plus formülüdür. Çam balı ve arı poleni tabanında ginseng ve ginkgo ekstraktlarını bir araya getirir ve 240 gramlık kavanozda sunulur.',
			'about' => 'Plus formülü, serinin klasik macununu kullananların bir sonraki tercihi olarak hazırlandı. Kavanoz tek başına ya da adet başı daha avantajlı 3\'lü ve 6\'lı paketlerle satılır. Siparişler kapıda nakit veya kredi kartıyla ödenir.',
			'title' => 'Maximum Power Plus Macun 240 g | Sidra Bitkisel',
			'desc'  => 'Sidra Maximum Power Plus 240 g: çam balı, arı poleni, ginseng ve ginkgo ekstraktlı bitkisel karışımlı macun. 3\'lü ve 6\'lı paket seçenekleri.',
			'short' => 'Maximum Power serisinin Plus formülü: çam balı ve arı poleni tabanında ginseng ve ginkgo ekstraktı. 240 g kavanoz, 3\'lü ve 6\'lı paket seçenekleriyle.',
		),
		'mor'       => array(
			'name'  => 'Sidra Bitkisel Karışımlı Macun (Mor)',
			'kw'    => 'bitkisel karışımlı macun',
			'size'  => '240 g kavanoz',
			'ing'   => $all,
			'intro' => 'Sidra Bitkisel Karışımlı Macun (Mor), Sidra\'nın klasik bitkisel karışımlı macunudur. Çam balı, arı poleni ve keçiboynuzu tozuyla hazırlanan tabana ginseng ve ginkgo ekstraktları eklenir.',
			'about' => 'Uygun fiyatlı klasik seri olarak 240 gramlık kavanozda sunulur. Kavanoz başına daha avantajlı 3\'lü ve 6\'lı paketleri ve 43 gramlık küçük boyu da mevcuttur.',
			'title' => 'Bitkisel Karışımlı Macun 240 g (Mor) | Sidra',
			'desc'  => 'Sidra bitkisel karışımlı macun (Mor) 240 g. Çam balı, arı poleni, keçiboynuzu, ginseng ve ginkgo. 3\'lü, 6\'lı paket ve 43 g küçük boy.',
			'short' => 'Sidra\'nın klasik bitkisel karışımlı macunu: çam balı, arı poleni ve keçiboynuzu tozu tabanında ginseng ve ginkgo ekstraktı. 240 g kavanoz.',
		),
		'red'       => array(
			'name'  => 'Sidra Bitkisel Karışımlı Macun (Red)',
			'kw'    => 'sidra red macun',
			'size'  => '240 g kavanoz',
			'ing'   => $all,
			'intro' => 'Sidra Red, klasik Sidra bitkisel karışımlı macunun kırmızı ambalajlı versiyonudur. Çam balı, arı poleni ve keçiboynuzu tozu tabanında ginseng ve ginkgo ekstraktları bulunur.',
			'about' => '240 gramlık kavanoz olarak ya da adet başı daha uygun 3\'lü paketle alınabilir. Aynı karışımın 12 gramlık tek kullanımlık stick\'leri de 10\'lu kutu halinde satılır.',
			'title' => 'Sidra Red Bitkisel Karışımlı Macun 240 g',
			'desc'  => 'Sidra Red bitkisel karışımlı macun 240 g: çam balı, arı poleni, ginseng ve ginkgo ekstraktı. 3\'lü paket ve 10\'lu stick kutusu seçenekleri.',
			'short' => 'Klasik Sidra karışımı kırmızı ambalajında: çam balı, arı poleni, keçiboynuzu, ginseng ve ginkgo. 240 g kavanoz.',
		),
		'mysem'     => array(
			'name'  => 'Mysem Life Bitkisel Karışımlı Macun',
			'kw'    => 'mysem life macun',
			'size'  => '240 g kavanoz',
			'ing'   => $all,
			'intro' => 'Mysem Life, Sidra Bitkisel\'in Mysem markası altında hazırladığı bitkisel karışımlı macundur. Çam balı ve arı poleni tabanına ginseng ve ginkgo ekstraktları eklenir.',
			'about' => 'Mysem Life 240 gramlık kavanozda ve adet başı daha uygun 3\'lü pakette satılır. Yeni formülü merak edenler için Mysem Life Plus+ da mağazamızda.',
			'title' => 'Mysem Life Macun 240 g | Bitkisel Karışımlı Macun',
			'desc'  => 'Mysem Life bitkisel karışımlı macun 240 g: çam balı, arı poleni, ginseng ve ginkgo ekstraktı. Kapıda ödeme ve 3\'lü paket seçeneği.',
			'short' => 'Mysem markasının klasik macunu: çam balı ve arı poleni tabanında ginseng ve ginkgo ekstraktı. 240 g kavanoz.',
		),
		'mysemplus' => array(
			'name'  => 'Mysem Life Plus+ Bitkisel Karışımlı Macun',
			'kw'    => 'mysem life plus',
			'size'  => '240 g kavanoz',
			'ing'   => $noep,
			'intro' => 'Mysem Life Plus+, Mysem Life\'ın yeni formülüdür. Çam balı, arı poleni ve keçiboynuzu tozu tabanına ginseng ve ginkgo ekstraktları eklenerek hazırlanır ve 240 gramlık kavanozda sunulur.',
			'about' => 'Plus+ formülü kırmızı silindir ambalajıyla serinin yeni üyesidir. Siparişinizi kapıda nakit veya kartla ödeyebilir, ' . $fs . ' TL ve üzeri siparişlerde ücretsiz kargodan yararlanabilirsiniz.',
			'title' => 'Mysem Life Plus+ Macun 240 g | Yeni Formül',
			'desc'  => 'Mysem Life Plus+ bitkisel karışımlı macun 240 g, Mysem Life\'ın yeni formülü: çam balı, arı poleni, keçiboynuzu, ginseng ve ginkgo. Kapıda ödeme.',
			'short' => 'Mysem Life\'ın yeni formülü: çam balı, arı poleni ve keçiboynuzu tozu tabanında ginseng ve ginkgo ekstraktı. 240 g kavanoz.',
		),
		'maxstick'  => array(
			'name'  => 'Sidra Maximum Power Macun Stick 12 g',
			'kw'    => 'maximum power stick macun',
			'size'  => '12 g tek kullanımlık stick',
			'stick' => true,
			'ing'   => $all,
			'intro' => 'Maximum Power Stick, Maximum Power macununun 12 gramlık tek kullanımlık paketleridir. Kavanoz açmadan, kaşık gerektirmeden yanınızda taşıyabilmeniz için tek dozluk stick\'ler halinde hazırlanır.',
			'about' => 'Stick\'ler 10\'lu kutu halinde satılır; kutu, tek tek almaya göre adet başı daha uygundur. Tek stick, başka bir ürünle birlikte siparişinize eklenebilir.',
			'title' => 'Maximum Power Stick Macun 12 g x 10 | Tek Kullanımlık',
			'desc'  => 'Sidra Maximum Power macun stick 12 g, 10\'lu kutu. Tek kullanımlık, taşıması kolay paketler. Çam balı, arı poleni, ginseng, ginkgo.',
			'short' => 'Maximum Power macunu 12 g\'lık tek kullanımlık stick\'lerde: kaşık gerektirmez, yanınızda taşıyabilirsiniz. 10\'lu kutu.',
		),
		'plusstick' => array(
			'name'     => 'Sidra Maximum Power Plus Macun Stick 12 g',
			'kw'       => 'maximum power plus stick',
			'size'     => '12 g tek kullanımlık stick',
			'stick'    => true,
			'nosingle' => true,
			'ing'      => $all,
			'intro'    => 'Maximum Power Plus Stick, Plus formülünün 12 gramlık tek kullanımlık saşe paketleridir. Kavanoz açmadan, kaşık gerektirmeden yanınızda taşıyabilmeniz için tek dozluk stick\'ler halinde hazırlanır.',
			'about'    => 'Stick\'ler 10\'lu kutu halinde satılır (10 × 12 g, toplam 120 g). İçindeki karışım 240 gramlık Maximum Power Plus kavanozuyla aynı formüldür; seyahatte, iş yerinde ya da çantanızda pratik kullanım içindir.',
			'title'    => 'Maximum Power Plus Stick Macun 12 g x 10 | Tek Kullanımlık',
			'desc'     => 'Sidra Maximum Power Plus macun stick 12 g, 10\'lu kutu (120 g). Tek kullanımlık saşe; çam balı, arı poleni, ginseng ve ginkgo.',
			'short'    => 'Maximum Power Plus formülü 12 g\'lık tek kullanımlık saşelerde: kaşık gerektirmez, yanınızda taşıyabilirsiniz. 10\'lu kutu, toplam 120 g.',
		),
		'mysemplusstick' => array(
			'name'     => 'Mysem Life Plus+ Macun Stick 12 g',
			'kw'       => 'mysem life plus stick',
			'size'     => '12 g tek kullanımlık stick',
			'stick'    => true,
			'nosingle' => true,
			'ing'      => $noep,
			'intro'    => 'Mysem Life Plus+ Stick, Mysem Life Plus+ formülünün 12 gramlık tek kullanımlık saşe paketleridir. Kavanoz açmadan, kaşık gerektirmeden yanınızda taşıyabilmeniz için tek dozluk stick\'ler halinde hazırlanır.',
			'about'    => 'Stick\'ler 10\'lu kutu halinde satılır (10 × 12 g, toplam 120 g). İçindeki karışım 240 gramlık Mysem Life Plus+ kavanozuyla aynı formüldür; seyahatte, iş yerinde ya da çantanızda pratik kullanım içindir.',
			'title'    => 'Mysem Life Plus+ Stick Macun 12 g x 10 | Tek Kullanımlık',
			'desc'     => 'Mysem Life Plus+ macun stick 12 g, 10\'lu kutu (120 g). Tek kullanımlık saşe; çam balı, arı poleni, keçiboynuzu, ginseng ve ginkgo.',
			'short'    => 'Mysem Life Plus+ formülü 12 g\'lık tek kullanımlık saşelerde: kaşık gerektirmez, yanınızda taşıyabilirsiniz. 10\'lu kutu, toplam 120 g.',
		),
		'redstick'  => array(
			'name'  => 'Sidra Bitkisel Karışımlı Macun Stick (Red) 12 g',
			'kw'    => 'macun stick',
			'size'  => '12 g tek kullanımlık stick',
			'stick' => true,
			'ing'   => $all,
			'intro' => 'Sidra Red Stick, klasik Sidra bitkisel karışımlı macunun 12 gramlık tek kullanımlık paketleridir. Her stick tek seferlik kullanım içindir ve çantada, cepte kolayca taşınır.',
			'about' => 'Stick\'ler 10\'lu kutu halinde satılır; tek stick ise siparişinize ek olarak alınabilir. Kutu, tek tek almaya göre adet başı daha uygundur.',
			'title' => 'Sidra Red Macun Stick 12 g x 10 | Tek Kullanımlık',
			'desc'  => 'Sidra Red bitkisel karışımlı macun stick 12 g, 10\'lu kutu. Tek kullanımlık paketler; çam balı, arı poleni, keçiboynuzu, ginseng ve ginkgo.',
			'short' => 'Klasik Sidra Red karışımı 12 g\'lık tek kullanımlık stick\'lerde. 10\'lu kutu; tek stick siparişinize ek olarak alınabilir.',
		),
		'max43'     => array(
			'name'  => 'Sidra Maximum Power Bitkisel Karışımlı Macun 43 g',
			'kw'    => 'maximum power 43 g',
			'size'  => '43 g küçük kavanoz',
			'ing'   => $all,
			'intro' => 'Maximum Power 43 g, Sidra Maximum Power macununun küçük kavanozudur. Aynı karışımı 240 gramlık kavanoza geçmeden önce tanımak isteyenler için hazırlanmıştır.',
			'about' => 'Küçük boy, ilk sipariş ya da yolculuk için pratiktir. Beğenirseniz 240 g kavanoza veya adet başı daha uygun 3\'lü ve 6\'lı paketlere geçebilirsiniz.',
			'title' => 'Maximum Power Macun 43 g Küçük Boy | Sidra',
			'desc'  => 'Sidra Maximum Power bitkisel karışımlı macun 43 g küçük kavanoz: aynı karışımı denemek için. Çam balı, arı poleni, ginseng, ginkgo.',
			'short' => 'Maximum Power macununun 43 g\'lık küçük kavanozu: aynı karışımı tanımak için ideal boy.',
		),
		'mor43'     => array(
			'name'  => 'Sidra Bitkisel Karışımlı Macun 43 g',
			'kw'    => 'bitkisel macun 43 g',
			'size'  => '43 g küçük kavanoz',
			'ing'   => $all,
			'intro' => 'Sidra Bitkisel Karışımlı Macun 43 g, klasik Sidra bitkisel karışımlı macununun küçük kavanozudur. Uygun fiyatıyla karışımı tanımak için iyi bir başlangıçtır.',
			'about' => 'Beğendiğinizde 240 gramlık kavanoza ya da 3\'lü ve 6\'lı paketlere geçebilirsiniz. Küçük boy, başka bir siparişin yanına da eklenebilir.',
			'title' => 'Bitkisel Karışımlı Macun 43 g Küçük Boy | Sidra',
			'desc'  => 'Sidra bitkisel karışımlı macun 43 g küçük kavanoz. Çam balı, arı poleni, keçiboynuzu, ginseng ve ginkgo. Kapıda ödeme.',
			'short' => 'Klasik Sidra bitkisel karışımlı macunun 43 g\'lık küçük kavanozu: karışımı tanımak için uygun fiyatlı boy.',
		),
		'mysem43'   => array(
			'name'  => 'Mysem Life Bitkisel Karışımlı Macun 43 g',
			'kw'    => 'mysem life 43 g',
			'size'  => '43 g küçük kavanoz',
			'ing'   => $all,
			'intro' => 'Mysem Life 43 g, Mysem Life macununun küçük kavanozudur. 240 gramlık kavanoz almadan önce karışımı tanımak isteyenler için hazırlanmıştır.',
			'about' => 'Küçük boy, siparişinizin yanına kolayca eklenir. Beğendiğinizde 240 g kavanoza veya 3\'lü pakete geçebilirsiniz.',
			'title' => 'Mysem Life Macun 43 g Küçük Boy',
			'desc'  => 'Mysem Life bitkisel karışımlı macun 43 g küçük kavanoz: çam balı, arı poleni, ginseng ve ginkgo. Siparişinize ekleyin, kapıda ödeyin.',
			'short' => 'Mysem Life macununun 43 g\'lık küçük kavanozu: karışımı tanımak için ideal.',
		),
	);
}

/** HTML description for one product of a line (packs get a line about the pack). */
function reyon_modern_seo_body( $line, $pack ) {
	$notes = reyon_modern_ingredient_notes();
	$stick = ! empty( $line['stick'] );
	$h     = '';
	if ( $pack > 1 && ! $stick ) {
		$h .= '<p><strong>' . $pack . ' adet ' . esc_html( $line['name'] ) . '</strong> bir arada gelir. Paket fiyatı, aynı sayıda kavanozu tek tek almaya göre adet başı daha uygundur ve siparişiniz ücretsiz kargoyla gönderilir.</p>';
	}
	if ( $stick && $pack >= 10 ) {
		$h .= '<p>Kutuda <strong>10 adet 12 g stick</strong> bulunur.</p>';
	}
	$h .= '<p>' . esc_html( $line['intro'] ) . '</p>';
	$h .= '<h2>' . esc_html( $line['name'] ) . ' hakkında</h2><p>' . esc_html( $line['about'] ) . '</p>';
	$h .= '<h2>İçindekiler</h2><ul>';
	foreach ( $line['ing'] as $k ) {
		$h .= '<li><strong>' . esc_html( $notes[ $k ][0] ) . ':</strong> ' . esc_html( $notes[ $k ][1] ) . '</li>';
	}
	$h .= '</ul>';
	$h .= '<h2>Nasıl kullanılır?</h2><ul>';
	$h .= $stick
		? '<li>Bir stick tek kullanımlıktır; açtıktan sonra doğrudan tüketilir.</li>'
		: '<li>Kullanmadan önce kavanozdaki macunu iyice karıştırın.</li><li>Bir tatlı kaşığı yeterlidir.</li>';
	$h .= '<li>İhtiyaç duyduğunuz zamandan 30–40 dakika önce tüketmeniz önerilir.</li><li>24 saat içinde birden fazla kullanmayın.</li></ul>';
	$h .= '<h2>Kimler kullanmamalı?</h2><ul><li>Kalp, tansiyon, şeker gibi kronik rahatsızlığı olanlar</li><li>Hamileler ve emziren anneler</li><li>18 yaşından küçükler</li><li>Düzenli ilaç kullananlar, kullanmadan önce doktoruna danışmalıdır.</li></ul><p>Beklenmedik bir etki görürseniz kullanımı bırakıp doktorunuza başvurun. Çocukların ulaşamayacağı yerde, serin ve kuru ortamda, ağzı kapalı saklayın.</p>';
	$h .= '<h2>Sık sorulan sorular</h2>';
	$h .= '<h3>Ödemeyi nasıl yaparım?</h3><p>Siparişinizi kapıda nakit veya kredi/banka kartıyla, ürünü teslim alırken ödersiniz.</p>';
	$h .= '<h3>Kargo ücreti ne kadar?</h3><p>' . esc_html( function_exists( 'reyon_modern_free_shipping_min' ) && reyon_modern_free_shipping_min() > 0 ? number_format_i18n( reyon_modern_free_shipping_min() ) : '1.000' ) . ' TL ve üzeri siparişlerde kargo ücretsizdir; altındaki siparişlerde sabit kargo ücreti uygulanır.</p>';
	$h .= ! empty( $line['nosingle'] )
		? '<h3>Kutuda kaç stick var?</h3><p>Kutuda 10 adet 12 g stick bulunur, toplam 120 g. Her stick tek kullanımlıktır.</p>'
		: ( $stick
		? '<h3>Tek stick alabilir miyim?</h3><p>Tek stick, başka bir ürünle birlikte siparişinize ek olarak alınabilir. Tek başına sipariş için 10\'lu kutuyu seçin.</p>'
		: '<h3>Hangi boyu seçmeliyim?</h3><p>İlk kez deneyecekseniz 43 g küçük boy, düzenli kullanım için 240 g kavanoz, en uygun adet fiyatı için 3\'lü veya 6\'lı paket uygundur.</p>' );
	$h .= '<h3>İade edebilir miyim?</h3><p>Paketi açılmamış ve yeniden satılabilir durumdaki ürünü, teslim aldığınız günden itibaren 14 gün içinde iade edebilirsiniz.</p>';
	$h .= '<h3>Bu ürün ilaç mıdır?</h3><p>Hayır. ' . esc_html( $line['name'] ) . ' bitkisel karışımlı bir gıda ürünüdür; herhangi bir hastalığı önleme veya tedavi etme amacı taşımaz.</p>';
	$h .= '<p><em>Bilgilendirme: İlgili mevzuat gereği bitkisel ürünler için hastalık adı veya tedavi iddiası içeren tanıtım yapılmamaktadır. Ürünlerimiz ilaç değildir.</em></p>';
	return $h;
}

/**
 * Write the copy to every Turkish product of each line.
 *
 * @param bool $restore put the saved old copy back instead
 * @return string[] log
 */
function reyon_modern_apply_seo_copy( $restore = false, $only = null ) {
	$log   = array();
	$lines = reyon_modern_seo_lines();
	$ids   = null !== $only ? (array) $only : get_posts( array( 'post_type' => 'product', 'post_status' => array( 'publish', 'private' ), 'posts_per_page' => -1, 'fields' => 'ids', 'lang' => 'tr' ) );
	foreach ( $ids as $id ) {
		$fam = sm_family( $id );
		if ( ! isset( $lines[ $fam ] ) ) {
			continue;
		}
		$post = get_post( $id );
		if ( $restore ) {
			$old = get_post_meta( $id, '_sm_old_content', true );
			if ( '' !== $old ) {
				wp_update_post( array( 'ID' => $id, 'post_content' => $old, 'post_excerpt' => (string) get_post_meta( $id, '_sm_old_excerpt', true ) ) );
				$log[] = '#' . $id . ' eski metin geri yüklendi';
			}
			continue;
		}
		if ( '' === get_post_meta( $id, '_sm_old_content', true ) ) {
			update_post_meta( $id, '_sm_old_content', $post->post_content );
			update_post_meta( $id, '_sm_old_excerpt', $post->post_excerpt );
		}
		$l    = $lines[ $fam ];
		$pack = sm_pack( $id );
		wp_update_post( array( 'ID' => $id, 'post_content' => reyon_modern_seo_body( $l, $pack ), 'post_excerpt' => $l['short'] ) );
		$title = $pack > 1 && empty( $l['stick'] ) ? $pack . '\'lü Paket ' . $l['title'] : $l['title'];
		if ( $pack > 1 && empty( $l['stick'] ) ) {
			$sfx   = array( 3 => 'lü', 6 => 'lı' );
			$title = $pack . '\'' . ( isset( $sfx[ $pack ] ) ? $sfx[ $pack ] : 'lu' ) . ' Paket ' . preg_replace( '/\s*\|.*$/', '', $l['title'] ) . ' | Sidra';
		}
		$desc = $pack > 1 && empty( $l['stick'] ) ? $pack . ' kavanoz bir arada, adet başı daha uygun. ' . $l['desc'] : $l['desc'];
		if ( ! empty( $l['stick'] ) && $pack < 10 ) { // single stick, sold only alongside another product
			$title = str_replace( ' x 10', ' (1 Adet)', $title );
			$desc  = str_replace( '10\'lu kutu', 'tek stick, siparişinize ek olarak', $desc );
		}
		update_post_meta( $id, 'rank_math_title', $title );
		update_post_meta( $id, 'rank_math_description', $desc );
		update_post_meta( $id, 'rank_math_focus_keyword', $l['kw'] );
		$log[] = sprintf( '#%d %s → %s', $id, get_the_title( $id ), $title );
	}
	return $log;
}

/*
 * A new Turkish product of a known line saved with an empty description
 * gets that line's copy, title and meta description (the same text the
 * "seo" tool writes), so new products need no hand-written text.
 */
add_action( 'woocommerce_process_product_meta', 'reyon_modern_seo_copy_new', 40 );
function reyon_modern_seo_copy_new( $id ) {
	$lines = reyon_modern_seo_lines();
	$fam   = sm_family( $id );
	if ( ! isset( $lines[ $fam ] ) || '' !== trim( (string) get_post_field( 'post_content', $id ) ) ) {
		return;
	}
	if ( function_exists( 'pll_get_post_language' ) && ! in_array( pll_get_post_language( $id ), array( 'tr', false, '' ), true ) ) {
		return;
	}
	remove_action( 'woocommerce_process_product_meta', 'reyon_modern_seo_copy_new', 40 );
	reyon_modern_apply_seo_copy( false, array( $id ) );
}
