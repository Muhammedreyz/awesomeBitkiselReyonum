<?php
/**
 * Bitkisel Reyonum blog: rewritten posts (same addresses, new text).
 *
 * Written for search and for the reader: long, structured answers with a
 * question-and-answer section, internal links to products and categories, and
 * no disease or performance claims (Turkish rules for herbal foods forbid them
 * and search engines rank health pages by trust). Where research is thin the
 * text says so.
 *
 * Applied from Ayarlar → Reyon Modern → "Blog yazılarını yenile". The old title
 * and text are kept in _sm_old_title / _sm_old_content and can be restored.
 *
 * Placeholders: {p:ID} product link, {price:ID} current price, {post:ID} post
 * link, {cat:key} category link.
 */
defined( 'ABSPATH' ) || exit;

function reyon_modern_blog_note() {
	return '<p class="rm-note"><em>Bu yazı genel bilgilendirme amaçlıdır, tıbbi tavsiye değildir. Bitkisel karışımlı macunlar gıda ürünüdür; bir hastalığı önleme ya da tedavi etme amacı taşımaz. Düzenli ilaç kullanıyorsanız veya bir sağlık sorununuz varsa kullanmadan önce doktorunuza ya da eczacınıza danışın.</em></p>';
}

/** "Read next" list at the end of every post. */
function reyon_modern_blog_more( $ids, $titles = array() ) {
	$h = '<h2>Bunlar da ilginizi çekebilir</h2><ul>';
	foreach ( $ids as $id ) {
		$h .= '<li><a href="{post:' . $id . '}">' . esc_html( isset( $titles[ $id ] ) ? $titles[ $id ] : get_the_title( $id ) ) . '</a></li>';
	}
	return $h . '</ul>';
}

function reyon_modern_blog_posts() {
	$posts = array();

	/* ---------------------------------------------------------------- 925 */
	$posts[925] = array(
		'title' => 'Epimedyumlu Macun Nedir, Ne İşe Yarar? İçeriği ve Bilinmesi Gerekenler (2026)',
		'mt'    => 'Epimedyumlu Macun Nedir, Ne İşe Yarar? 2026 Rehberi',
		'md'    => 'Epimedyumlu macun nedir, içinde neler var, ne işe yaradığı söyleniyor ve bilim ne diyor? İçerik, kullanım, kimlerin uzak durması gerektiği ve SSS.',
		'kw'    => 'epimedyumlu macun nedir',
		'more'  => array( 952, 1024, 966, 974 ),
		'html'  => <<<'HTML'
<p><strong>Epimedyumlu macun</strong>, bal tabanına epimedyum bitkisinin ekstraktı ve başka bitkisel bileşenler katılarak hazırlanan koyu kıvamlı bir macun türüdür. Halk arasında "kuvvet macunu" ya da "padişah macunu" adlarıyla da anılır. Bu rehberde epimedyumun ne olduğunu, bu tür macunlarda genellikle hangi bileşenlerin bulunduğunu, ne işe yaradığı söylenen şeylerin bilimsel karşılığını ve kimlerin uzak durması gerektiğini sade bir dille bulacaksınız.</p>

<h2>Epimedyum bitkisi nedir?</h2>
<p>Epimedyum (<em>Epimedium</em>), kadın tuzluğugiller (Berberidaceae) familyasından, çoğunlukla Çin, Japonya ve Akdeniz çevresinde yetişen çok yıllık bir bitkidir. İngilizcede "horny goat weed", Türkçede ise "azgın teke otu" diye bilinir. Yapraklarında en çok incelenen bileşen <strong>ikariin</strong> adlı bir flavonoittir. Doğu Asya'da yapraklar yüzyıllardır geleneksel olarak kullanılır; macunlarda ise bitkinin kendisi değil, yapraklardan elde edilen ekstrakt bulunur.</p>

<h2>Epimedyumlu macunun içinde neler olur?</h2>
<p>Tarif üreticiden üreticiye değişir. Bu tür macunlarda en sık rastlanan bileşenler şunlardır:</p>
<ul>
<li><strong>Bal:</strong> Çoğunlukla çam balı ya da çiçek balı; macunun tatlı ve koyu tabanını oluşturur.</li>
<li><strong>Arı poleni ve arı sütü:</strong> Arı ürünleri; tada ve dokuya katkı verir.</li>
<li><strong>Keçiboynuzu tozu veya pekmezi:</strong> Kıvamı tamamlar, doğal tatlılık verir.</li>
<li><strong>Ginseng, ginkgo, maka kökü, zencefil, tarçın:</strong> Geleneksel karışımlarda sık görülen bitkisel ekstraktlar.</li>
</ul>
<p>Bir ürünü seçerken ambalajdaki <strong>içerik listesini, üretici bilgisini, işletme kayıt numarasını ve son kullanma tarihini</strong> mutlaka okuyun. Bitkisel Reyonum'daki her ürünün tam içerik listesi kendi sayfasında yazılıdır; örneğin <a href="{p:789}">Sidra Maximum Power 240 g</a> çam balı, arı poleni, keçiboynuzu tozu, ginseng ve ginkgo ekstraktıyla hazırlanır.</p>

<h2>Epimedyumlu macun ne işe yarar?</h2>
<p>Bu sorunun dürüst cevabı iki parçalıdır:</p>
<ul>
<li><strong>Geleneksel kullanım:</strong> Epimedyum, Doğu Asya'daki geleneksel uygulamalarda enerji ve canlılıkla ilişkilendirilmiştir. Kuvvet macunlarının popüler olmasının sebebi de bu geleneksel ün ve macunun yoğun, besleyici bal tabanıdır.</li>
<li><strong>Bilimsel kanıt:</strong> İkariin üzerine yapılan araştırmaların büyük kısmı laboratuvar ve hayvan çalışmalarıdır. İnsanlarda yapılmış, iyi tasarlanmış çalışmalar sınırlıdır; bu yüzden "şu sorunu çözer" demek bilimsel olarak doğru olmaz.</li>
</ul>
<p>Türkiye'de bitkisel karışımlı macunlar <strong>gıda</strong> olarak satılır; gıdalar için hastalık adı geçen ya da tedavi vaat eden tanıtım yapılması yasaktır. İnternette "mucize", "ilaç yerine geçer", "Viagra alternatifi" gibi ifadeler görüyorsanız bu, satıcının hem mevzuata hem de size karşı dürüst olmadığının işaretidir. Sertleşme, isteksizlik ya da yorgunluk gibi sürekli bir şikâyetiniz varsa doğru adres bir doktordur; bu belirtiler bazen tansiyon, şeker veya hormon kaynaklı olabilir ve tanı gerektirir.</p>

<h2>Nasıl kullanılır?</h2>
<p>Ürünün etiketindeki öneri esas alınır. Bizim satışını yaptığımız macunlarda öneri genellikle şöyledir: kavanozdaki macunu iyice karıştırın, <strong>bir tatlı kaşığı</strong> alın, ihtiyaç duyduğunuz zamandan yaklaşık <strong>30–40 dakika önce</strong> tüketin ve <strong>24 saat içinde birden fazla kullanmayın</strong>. Ayrıntılar için <a href="{post:952}">epimedyumlu macun nasıl kullanılır</a> rehberimize bakabilirsiniz.</p>

<h2>Kimler kullanmamalı?</h2>
<ul>
<li>Kalp hastalığı, yüksek tansiyon veya ritim bozukluğu olanlar</li>
<li>Şeker hastaları (macunun tabanı baldır, şeker oranı yüksektir)</li>
<li>Hamileler, emziren anneler ve 18 yaşından küçükler</li>
<li>Kan sulandırıcı, tansiyon ya da ereksiyon ilacı kullananlar</li>
<li>Bal, polen veya arı ürünlerine alerjisi olanlar</li>
</ul>
<p>Olası yan etkileri ve ilaç etkileşimlerini <a href="{post:1024}">epimedyumlu macun zararları ve kimler kullanamaz</a> yazımızda ayrıntılı anlattık.</p>

<h2>Hangi macunu, hangi boyda seçmeli?</h2>
<p>İlk kez deneyecekseniz büyük kavanoz yerine <a href="{cat:kucuk}">43 g küçük boylarla</a> başlamak hem ekonomik hem de mantıklıdır. Düzenli kullananlar için <a href="{cat:paket}">2'li, 4'lü ve 6'lı paketler</a> adet başına daha uygundur; yanınızda taşımak isterseniz <a href="{cat:stick}">tek kullanımlık 12 g stick'ler</a> var. Tüm seriler <a href="{cat:macun}">240 g macunlar</a> sayfasında.</p>

<h2>Sık sorulan sorular</h2>
<h3>Epimedyumlu macun ilaç mıdır?</h3>
<p>Hayır. Bitkisel karışımlı bir gıda ürünüdür; hastalık tedavisi için kullanılmaz ve ilaç yerine geçmez.</p>
<h3>Etkisi ne kadar sürer?</h3>
<p>Kişiden kişiye değişir ve bu konuda güvenilir bilimsel veri yoktur. "Şu kadar saat sürer" diyen kaynaklara temkinli yaklaşın.</p>
<h3>Kadınlar kullanabilir mi?</h3>
<p>Ürünlerin çoğu unisex olarak satılır; ancak hamilelik ve emzirme döneminde kullanılmamalıdır. Ayrıntılar: <a href="{post:966}">epimedyumlu macun kadınlarda etkisi</a>.</p>
<h3>Nereden alınır, sahtesi nasıl anlaşılır?</h3>
<p>Etiketinde üretici adresi ve işletme kayıt numarası olmayan, faturasız satılan ürünlerden uzak durun. Rehber: <a href="{post:1031}">epimedyumlu macun nerede satılır</a>.</p>
HTML
	);

	/* ---------------------------------------------------------------- 1031 */
	$posts[1031] = array(
		'title' => 'Epimedyumlu Macun Nerede Satılır? Orijinali Nasıl Anlaşılır, Fiyatları (2026)',
		'mt'    => 'Epimedyumlu Macun Nerede Satılır? Orijinali ve Fiyatı',
		'md'    => 'Epimedyumlu macun nerede satılır: aktar, eczane, internet. Orijinal ürünü sahtesinden ayırmanın 6 yolu ve 2026 güncel macun fiyatları.',
		'kw'    => 'epimedyumlu macun nerede satılır',
		'more'  => array( 925, 1056, 952 ),
		'html'  => <<<'HTML'
<p>"<strong>Epimedyumlu macun nerede satılır?</strong>" sorusu, ürünü ilk kez alacaklar kadar daha önce kalitesiz bir macunla karşılaşmış olanların da en çok sorduğu sorudur. Bu yazıda macunu nereden alabileceğinizi, satış kanallarının artısını eksisini, orijinal ürünü sahtesinden nasıl ayıracağınızı ve güncel fiyat aralığını bulacaksınız.</p>

<h2>Epimedyumlu macun nerelerde satılır?</h2>
<h3>Aktarlar</h3>
<p>Bitkisel macunların geleneksel satış yeri aktarlardır. Avantajı ürünü elinize alıp etiketini inceleyebilmenizdir. Dezavantajı ise açık tezgâhta, etiketsiz ya da kavanozu sonradan doldurulmuş ürünlerle karşılaşma riskidir.</p>
<h3>Eczaneler</h3>
<p>Kuvvet macunları gıda ürünü olduğu için eczanelerin çoğunda bulunmaz; bulunanlar da genellikle sınırlı markadır.</p>
<h3>İnternet</h3>
<p>Bugün satışın büyük kısmı internetten yapılıyor. Doğru mağazadan alındığında en geniş seçenek ve en uygun paket fiyatları burada. Pazaryerlerinde ise aynı ürünün çok farklı fiyatlarla, kimi zaman taklit ambalajla satıldığını unutmayın.</p>

<h2>Orijinal ürün nasıl anlaşılır? 6 kontrol</h2>
<ol>
<li><strong>Üretici bilgisi:</strong> Ambalajda üretici firmanın adı ve açık adresi yazmalı.</li>
<li><strong>İşletme kayıt numarası:</strong> Gıda üretiminde zorunludur; yoksa ürünü almayın.</li>
<li><strong>Parti numarası ve son kullanma tarihi:</strong> Kapağa ya da etikete basılı olmalı, elle yazılmış olmamalı.</li>
<li><strong>İçerik listesi:</strong> Bileşenler azalan miktar sırasıyla yazılır. İçeriği yazmayan ürün şüphelidir.</li>
<li><strong>Kapak ve jelatin:</strong> Kapak açılmamış, emniyet bandı sağlam olmalı.</li>
<li><strong>Fatura:</strong> Satıcı fatura kesmiyorsa iade ve şikâyet hakkınızı kullanmanız zorlaşır.</li>
</ol>
<p>Fiyat da bir ipucudur: Piyasa fiyatının çok altında satılan "orijinal" ürünler çoğu zaman eski stok ya da taklittir.</p>

<h2>Bitkisel Reyonum'dan almanın farkı</h2>
<ul>
<li><strong>Sidra ve Mysem'in orijinal ürünleri</strong>, faturalı gönderim</li>
<li><strong>Kapıda ödeme:</strong> Ürünü teslim alırken nakit veya kartla ödersiniz</li>
<li><strong>Ücretsiz kargo:</strong> 1.000 ₺ ve üzeri siparişlerde</li>
<li><strong>Paket avantajı:</strong> 2'li, 4'lü ve 6'lı paketlerde adet fiyatı düşer</li>
<li>Siparişiniz özenle paketlenir; her gün telefonla destek alabilirsiniz</li>
</ul>

<h2>Güncel fiyatlar</h2>
<p>Aşağıdaki fiyatlar sayfa her açıldığında mağazadan güncel olarak okunur:</p>
<ul>
<li><a href="{p:789}">Sidra Maximum Power 240 g</a>: {price:789}</li>
<li><a href="{p:1174}">Sidra Maximum Power Plus 240 g</a>: {price:1174}</li>
<li><a href="{p:2088}">Mysem Life Plus+ 240 g</a>: {price:2088}</li>
<li><a href="{p:784}">Sidra Bitkisel Karışımlı Macun (Mor) 240 g</a>: {price:784}</li>
<li><a href="{p:790}">Sidra Maximum Power 43 g (denemelik)</a>: {price:790}</li>
<li><a href="{p:1554}">Maximum Power 4'lü paket</a>: {price:1554}</li>
</ul>
<p>Tüm seçenekler için <a href="{cat:macun}">240 g macunlar</a> ve <a href="{cat:paket}">avantajlı paketler</a> sayfalarına bakabilirsiniz.</p>

<h2>Sık sorulan sorular</h2>
<h3>Kapıda ödeme yapabilir miyim?</h3>
<p>Evet. Siparişinizi ürünü teslim alırken nakit ya da kredi kartıyla ödeyebilirsiniz.</p>
<h3>Paket gizli mi gönderiliyor?</h3>
<p>Ürünler standart kargo kutusunda, özenle paketlenerek gönderilir.</p>
<h3>Kaç günde gelir?</h3>
<p>Kargo süresi bulunduğunuz ile göre değişir; sipariş onayından sonra kargo takip bilgisi paylaşılır.</p>
HTML
	);

	/* ---------------------------------------------------------------- 1024 */
	$posts[1024] = array(
		'title' => 'Epimedyumlu Macun Zararları ve Yan Etkileri: Kimler Kullanamaz?',
		'mt'    => 'Epimedyumlu Macun Zararları, Yan Etkileri ve Kimler Kullanamaz',
		'md'    => 'Epimedyumlu macunun olası zararları ve yan etkileri, ilaç etkileşimleri ve kimlerin kullanmaması gerektiği. Yan etki görürseniz ne yapmalı?',
		'kw'    => 'epimedyumlu macun zararları',
		'more'  => array( 925, 969, 952 ),
		'html'  => <<<'HTML'
<p>Bitkisel olması bir ürünün herkes için zararsız olduğu anlamına gelmez. <strong>Epimedyumlu macunun zararları</strong> genellikle yanlış kişide, yanlış miktarda ya da başka ilaçlarla birlikte kullanıldığında ortaya çıkar. Bu yazıda bildirilen yan etkileri, önemli ilaç etkileşimlerini ve kimlerin bu tür macunlardan uzak durması gerektiğini topladık.</p>

<h2>Bildirilen olası yan etkiler</h2>
<p>Epimedyum ve bu tür bitkisel karışımlar için literatürde ve kullanıcı bildirimlerinde en sık geçen yan etkiler şunlardır. Çoğu, önerilen miktarın üzerine çıkıldığında görülür:</p>
<ul>
<li>Baş ağrısı, baş dönmesi</li>
<li>Yüzde kızarma, sıcak basması</li>
<li>Çarpıntı, nabızda hızlanma</li>
<li>Ağız kuruluğu, susuzluk hissi</li>
<li>Mide bulantısı, mide ekşimesi</li>
<li>Uykusuzluk, huzursuzluk</li>
<li>Bal, polen ya da arı ürünlerine karşı alerjik reaksiyon (kaşıntı, kızarıklık, nefes darlığı)</li>
</ul>
<p><strong>Ne yapmalı?</strong> Hafif bir şikâyet görürseniz kullanmayı bırakın ve bol su için. Göğüs ağrısı, nefes darlığı, şiddetli çarpıntı veya yüz/dudak şişmesi gibi belirtilerde vakit kaybetmeden <strong>112'yi arayın</strong>.</p>

<h2>Önemli ilaç etkileşimleri</h2>
<ul>
<li><strong>Tansiyon ilaçları:</strong> Epimedyumun tansiyonu etkileyebileceği belirtilir; birlikte kullanım tansiyonun fazla düşmesine ya da dalgalanmasına yol açabilir.</li>
<li><strong>Kan sulandırıcılar</strong> (varfarin, aspirin vb.): Kanama riskini artırabileceği bildirilmiştir. Ameliyattan en az iki hafta önce bırakılması önerilir.</li>
<li><strong>Ereksiyon ilaçları ve nitratlar:</strong> Birlikte kullanım tansiyon düşüklüğü riskini artırabilir; kesinlikle doktora danışmadan birleştirmeyin.</li>
<li><strong>Hormon tedavileri:</strong> İkariinin hormon benzeri etkileri araştırılmaktadır; hormon tedavisi görenler kullanmamalıdır.</li>
</ul>

<h2>Kimler kullanamaz?</h2>
<ul>
<li>Kalp hastaları, ritim bozukluğu ya da yüksek tansiyonu olanlar</li>
<li>Şeker hastaları ve kan şekeri dengesizliği yaşayanlar (macunun tabanı baldır)</li>
<li>Hamileler ve emziren anneler</li>
<li>18 yaşından küçükler</li>
<li>Meme, rahim, yumurtalık ya da prostat gibi hormona duyarlı rahatsızlığı olanlar</li>
<li>Kanama bozukluğu olanlar ve ameliyat olacaklar</li>
<li>Bal, polen veya arı ürünlerine alerjisi olanlar</li>
<li>Düzenli ilaç kullananlar (önce doktor ya da eczacıya danışılmalı)</li>
</ul>

<h2>Zararları en aza indirmek için</h2>
<ol>
<li>Etiketteki miktarı aşmayın: genellikle <strong>bir tatlı kaşığı</strong>, <strong>24 saatte en fazla bir kez</strong>.</li>
<li>İlk denemede küçük bir miktarla başlayın; <a href="{cat:kucuk}">43 g küçük boylar</a> bu yüzden var.</li>
<li>Alkolle birlikte kullanmayın. Nedenini <a href="{post:969}">her gün kullanılır mı</a> yazımızda anlattık.</li>
<li>İçeriği belli, üretici bilgisi olan ürünleri tercih edin. Etiketsiz açık macunların içinde ne olduğunu bilemezsiniz.</li>
</ol>

<h2>Sık sorulan sorular</h2>
<h3>Epimedyumlu macun böbreğe zarar verir mi?</h3>
<p>Önerilen miktarda kısa süreli kullanıma ilişkin böbrek zararı gösteren güvenilir bir veri yoktur. Böbrek hastalığınız varsa kullanmadan önce doktorunuza danışın.</p>
<h3>Baş ağrısı yaparsa ne yapmalıyım?</h3>
<p>Kullanmayı bırakın, su için ve dinlenin. Ağrı geçmez ya da tekrarlarsa bir doktora başvurun.</p>
<h3>Tansiyon hastası kullanabilir mi?</h3>
<p>Önerilmez. Tansiyon ilacı kullanıyorsanız mutlaka doktorunuza sorun.</p>
HTML
	);

	/* ---------------------------------------------------------------- 974 */
	$posts[974] = array(
		'title' => 'Epimedyumlu Macun Erkeklerde Etkisi: Bilinenler, Bilinmeyenler ve Dikkat Edilecekler',
		'mt'    => 'Epimedyumlu Macun Erkeklerde Etkisi: Bilim Ne Diyor?',
		'md'    => 'Epimedyumlu macunun erkeklerde etkisi: geleneksel kullanım, ikariin araştırmaları, güvenli kullanım ve ne zaman doktora gitmeniz gerektiği.',
		'kw'    => 'epimedyumlu macun erkeklerde etkisi',
		'more'  => array( 966, 1024, 952, 1056 ),
		'html'  => <<<'HTML'
<p>Epimedyumlu macun en çok erkekler tarafından araştırılır ve "<strong>erkeklerde etkisi nedir?</strong>" sorusu internette en çok yanlış bilgi dolaşan konulardan biridir. Bu yazıda geleneksel kullanımı, araştırmaların gerçekte ne gösterdiğini ve güvenli kullanım için bilmeniz gerekenleri abartmadan anlatıyoruz.</p>

<h2>Neden erkeklerle özdeşleşti?</h2>
<p>Epimedyum, Doğu Asya'daki geleneksel uygulamalarda canlılık ve dinçlikle ilişkilendirilmiş bir bitkidir. İngilizcedeki "horny goat weed" adı da bitkinin hayvanlar üzerindeki gözlemlere dayanan geleneksel ününden gelir. Türkiye'de bal tabanlı "kuvvet macunları" uzun zamandır bilinir; epimedyum ekstraktı içeren karışımlar da bu geleneğin bir parçası olarak popüler oldu.</p>

<h2>Araştırmalar ne gösteriyor?</h2>
<p>Epimedyumun en çok incelenen bileşeni <strong>ikariin</strong>dir. Durum özetle şöyle:</p>
<ul>
<li>Çalışmaların çoğu <strong>laboratuvar ve hayvan</strong> deneyleridir; sonuçlar insanlara doğrudan uyarlanamaz.</li>
<li>İnsanlarda yapılmış, kontrollü ve yeterli büyüklükte çalışma <strong>çok azdır</strong>.</li>
<li>Bal tabanlı bir macundaki ekstrakt miktarı, araştırmalarda kullanılan saf ikariin dozlarıyla karşılaştırılamaz.</li>
</ul>
<p>Bu yüzden "erkeklerde şu sorunu çözer" demek bilimsel olarak doğru değildir. Türkiye'de gıda olarak satılan bitkisel macunlar için hastalık ya da performans iddiasıyla tanıtım yapılması da yasaktır. Size kesin sonuç vaat eden satıcılara temkinli yaklaşın.</p>

<h2>Gerçekçi beklenti</h2>
<p>Bitkisel karışımlı bir macun, içindeki bal, polen ve bitki ekstraktlarıyla <strong>besleyici ve enerji veren bir gıda</strong>dır. Kullanıcıların bir kısmı kendini daha zinde hissettiğini söyler; bir kısmı ise belirgin bir fark görmez. Bu farkın büyük kısmı beslenme, uyku, stres ve genel sağlıkla ilgilidir.</p>

<h2>Ne zaman doktora gitmeli?</h2>
<p>Sertleşme güçlüğü, isteksizlik ya da çabuk yorulma <strong>sürekli</strong> hâle geldiyse bunun arkasında tansiyon, şeker, kolesterol, hormon düzeyleri veya ilaç yan etkileri olabilir. Bu belirtiler bazen kalp-damar hastalıklarının erken habercisidir. Macunla geçiştirmek yerine bir <strong>üroloji uzmanına</strong> başvurmanız, hem sorunun kaynağını bulmak hem de güvenli bir çözüm için en doğru adımdır.</p>

<h2>Erkekler için güvenli kullanım</h2>
<ul>
<li>Etiketteki miktarı aşmayın: genellikle <strong>bir tatlı kaşığı</strong>, <strong>24 saatte bir kez</strong>.</li>
<li><strong>Ereksiyon ilaçları, nitratlar ve tansiyon ilaçlarıyla</strong> birlikte kullanmayın.</li>
<li>Kalp hastalığı, yüksek tansiyon veya şeker hastalığı varsa kullanmayın.</li>
<li>Alkolle birleştirmeyin.</li>
</ul>
<p>Olası yan etkiler ve etkileşimler: <a href="{post:1024}">epimedyumlu macun zararları</a>.</p>

<h2>Hangi ürün, hangi boy?</h2>
<p>Reyonumuzun en çok tercih edilen macunu <a href="{p:789}">Sidra Maximum Power 240 g</a>; Plus formülü isteyenler için <a href="{p:1174}">Maximum Power Plus</a> var. İlk deneme için <a href="{p:790}">Maximum Power 43 g</a>, yanınızda taşımak için <a href="{p:1505}">12 g stick kutusu</a> uygundur. Düzenli kullananlar <a href="{cat:paket}">4'lü ve 6'lı paketlerle</a> adet başına daha az öder.</p>

<h2>Sık sorulan sorular</h2>
<h3>Ne kadar sürede etki eder?</h3>
<p>Etiketlerde genellikle kullanımdan 30–40 dakika önce alınması önerilir; ancak etkinin varlığı ve süresi konusunda güvenilir bilimsel veri yoktur.</p>
<h3>Her gün kullanılabilir mi?</h3>
<p>Günlük düzenli kullanım önerilmez. Ayrıntılar: <a href="{post:969}">epimedyumlu macun her gün kullanılır mı</a>.</p>
<h3>Viagra yerine kullanılabilir mi?</h3>
<p>Hayır. Bitkisel macun bir ilaç değildir ve ilacın yerini tutmaz. İlaçla birlikte kullanılması da önerilmez.</p>
HTML
	);

	/* ---------------------------------------------------------------- 966 */
	$posts[966] = array(
		'title' => 'Epimedyumlu Macun Kadınlarda Etkisi: Kadınlar Kullanabilir mi?',
		'mt'    => 'Epimedyumlu Macun Kadınlarda Etkisi ve Kullanımı',
		'md'    => 'Epimedyumlu macun kadınlarda etkisi, kadınların kullanıp kullanamayacağı, hamilelik, emzirme ve menopoz döneminde dikkat edilmesi gerekenler.',
		'kw'    => 'epimedyumlu macun kadınlarda etkisi',
		'more'  => array( 974, 1024, 925 ),
		'html'  => <<<'HTML'
<p>Kuvvet macunları çoğu zaman erkeklerle anılsa da <strong>epimedyumlu macunun kadınlarda etkisi</strong>, bu konuda en çok aranan sorulardan biridir. Ürünlerin çoğu "unisex" olarak satılır. Peki kadınlar kullanabilir mi, hangi dönemlerde kesinlikle uzak durulmalı? Bu yazıda bilinenleri ve dikkat edilmesi gerekenleri topladık.</p>

<h2>Kadınlar epimedyumlu macun kullanabilir mi?</h2>
<p>Sağlıklı, hamile olmayan ve emzirmeyen yetişkin kadınların etiketteki miktara uyarak bu tür bitkisel macunları kullanmasının önünde genel bir engel yoktur. Ancak macunun içeriğine, kişinin sağlık durumuna ve kullandığı ilaçlara göre bu cevap değişir; aşağıdaki uyarılar bu yüzden önemlidir.</p>

<h2>Kadınlarda etkisi hakkında ne biliniyor?</h2>
<ul>
<li><strong>Geleneksel kullanım:</strong> Epimedyum, Doğu Asya'da hem kadınlar hem erkekler için canlılık ve dinçlikle ilişkilendirilmiş bir bitkidir.</li>
<li><strong>Araştırmalar:</strong> İkariinin hormon benzeri (fitoöstrojen benzeri) etkileri ve kemik sağlığı üzerindeki etkileri laboratuvar ve hayvan çalışmalarında incelenmektedir. Kadınlarda yapılmış güvenilir klinik çalışma ise çok azdır.</li>
<li><strong>Sonuç:</strong> "Kadınlarda isteği artırır", "hormonları dengeler" gibi kesin ifadeler bilimsel olarak desteklenmez. Bu tür iddialarla satış yapan sayfalara şüpheyle yaklaşın.</li>
</ul>

<h2>Hangi dönemlerde kullanılmamalı?</h2>
<ul>
<li><strong>Hamilelik:</strong> Güvenliği bilinmediği için kesinlikle kullanılmamalıdır.</li>
<li><strong>Emzirme:</strong> Bileşenlerin anne sütüne geçip geçmediği bilinmez; kullanılmamalıdır.</li>
<li><strong>Hamilelik planlaması ve tüp bebek tedavisi:</strong> Hormon benzeri etkiler nedeniyle doktora danışmadan kullanılmamalıdır.</li>
<li><strong>Hormona duyarlı rahatsızlıklar</strong> (meme, rahim, yumurtalık kaynaklı hastalık öyküsü, endometriozis, miyom): Kullanılmamalıdır.</li>
<li><strong>Doğum kontrol hapı veya hormon tedavisi:</strong> Etkileşim riski nedeniyle önce doktora sorulmalıdır.</li>
</ul>

<h2>Menopoz döneminde kullanılır mı?</h2>
<p>Menopoz döneminde ikariinin kemik ve hormon üzerindeki etkileri araştırma konusudur, ancak bir tedavi olarak önerilecek düzeyde kanıt yoktur. Menopoz şikâyetleri için kadın doğum uzmanıyla konuşmanız; hormon tedavisi görüyorsanız macunu doktora danışmadan kullanmamanız gerekir.</p>

<h2>Güvenli kullanım</h2>
<ol>
<li>Etiketteki miktarı aşmayın (genellikle bir tatlı kaşığı, 24 saatte bir kez).</li>
<li>Bal, polen veya arı ürünlerine alerjiniz varsa kullanmayın.</li>
<li>Tansiyon, kalp ve şeker hastalığınız varsa kullanmayın.</li>
<li>Baş ağrısı, çarpıntı ya da kızarıklık görürseniz bırakın. Ayrıntılar: <a href="{post:1024}">zararları ve yan etkileri</a>.</li>
</ol>

<h2>Hangi ürün?</h2>
<p>Reyonumuzdaki macunların çoğu unisex olarak satılır. Kırmızı silindir kutusuyla bilinen <a href="{p:2088}">Mysem Life Plus+</a> ve klasik <a href="{p:1355}">Mysem Life</a> kadın kullanıcıların sık tercih ettiği ürünlerdir. İlk deneme için <a href="{p:788}">Mysem Life 43 g</a> uygundur.</p>

<h2>Sık sorulan sorular</h2>
<h3>Kadın ve erkek aynı macunu kullanabilir mi?</h3>
<p>Unisex satılan ürünlerde evet; ancak herkesin kendi sağlık durumuna göre karar vermesi gerekir.</p>
<h3>Adet döneminde kullanılır mı?</h3>
<p>Bu konuda güvenilir veri yoktur. Yoğun kanama yaşıyorsanız ya da kan sulandırıcı kullanıyorsanız kullanmayın.</p>
<h3>Kilo aldırır mı?</h3>
<p>Macunun tabanı bal olduğu için kalorisi yüksektir; bir tatlı kaşığı küçük bir miktardır ama düzenli kullanımda kaloriye dikkat edin.</p>
HTML
	);

	/* ---------------------------------------------------------------- 969 */
	$posts[969] = array(
		'title' => 'Epimedyumlu Macun Her Gün Kullanılır mı? Ne Sıklıkla Alınır, Alkolle Olur mu?',
		'mt'    => 'Epimedyumlu Macun Her Gün Kullanılır mı? Alkolle Alınır mı?',
		'md'    => 'Epimedyumlu macun her gün kullanılır mı, haftada kaç kez alınır, alkolle veya kahveyle birlikte kullanılır mı? Güvenli kullanım sıklığı ve dikkat edilecekler.',
		'kw'    => 'epimedyumlu macun her gün kullanılır mı',
		'more'  => array( 952, 1024, 925 ),
		'html'  => <<<'HTML'
<p>"<strong>Epimedyumlu macun her gün kullanılır mı?</strong>" sorusunun kısa cevabı: <strong>önerilmez.</strong> Bu tür macunlar ihtiyaç anında kullanılmak üzere hazırlanır; yoğun bal tabanı ve bitkisel ekstraktlar nedeniyle günlük, düzenli kullanım için tasarlanmamıştır. Aşağıda kullanım sıklığını, alkol, kahve ve ilaçlarla birlikte kullanımı tek tek ele aldık.</p>

<h2>Ne sıklıkla kullanılabilir?</h2>
<ul>
<li><strong>24 saatte en fazla bir kez</strong> ve <strong>bir tatlı kaşığı</strong>: Etiketlerdeki genel öneri budur.</li>
<li><strong>Günlük kullanım:</strong> Önerilmez. Ekstrakt içeren bitkisel ürünlerin uzun süreli günlük kullanımının güvenliğine dair yeterli veri yoktur.</li>
<li><strong>Ara vermek:</strong> Sık kullanıyorsanız ara vermeniz, vücudunuzun nasıl tepki verdiğini görmenizi de kolaylaştırır.</li>
</ul>
<p>Önerilen miktarın üzerine çıkmak etkiyi artırmaz; baş ağrısı, çarpıntı ve yüzde kızarma gibi <a href="{post:1024}">yan etki</a> riskini artırır.</p>

<h2>Epimedyumlu macun alkolle kullanılır mı?</h2>
<p><strong>Hayır, birlikte kullanılmaması gerekir.</strong> Nedenleri:</p>
<ul>
<li>Alkol de bu tür bitkisel karışımlar da tansiyonu ve nabzı etkileyebilir; birlikte alındığında baş dönmesi, çarpıntı ve tansiyon dalgalanması riski artar.</li>
<li>Alkol vücudu susuz bırakır; bu da baş ağrısı ve halsizliği artırabilir.</li>
<li>Alkol, beklenen etkiyi de olumsuz yönde etkiler.</li>
</ul>
<p>Alkol aldıysanız macunu o gün kullanmayın; macun kullandıysanız alkolden uzak durun.</p>

<h2>Kahve, enerji içeceği ve sigara</h2>
<p>Kafein nabzı hızlandırabilir. Yoğun kahve ya da enerji içeceğiyle birlikte kullanım çarpıntı hissini artırabilir. Sigara ise damar sağlığını olumsuz etkiler; macunun beklenen etkisini de azaltır.</p>

<h2>İlaçlarla birlikte</h2>
<p>Tansiyon ilaçları, kan sulandırıcılar, ereksiyon ilaçları, nitratlar ve hormon tedavileriyle birlikte kullanmayın. Düzenli ilaç kullanıyorsanız önce doktorunuza ya da eczacınıza danışın.</p>

<h2>Aç mı tok mu?</h2>
<p>Hafif tok karnına almak mide hassasiyetini azaltır. Çok ağır bir yemeğin hemen ardından alındığında etkinin daha geç hissedildiğini söyleyen kullanıcılar vardır. Bol su içmeyi unutmayın.</p>

<h2>Sık kullananlar için daha ekonomik seçenekler</h2>
<p>Macunu dönem dönem kullananlar için <a href="{cat:paket}">4'lü ve 6'lı paketler</a> adet başına daha uygundur. Ara ara kullananlar için kavanoz açmadan tek seferlik kullanılan <a href="{cat:stick}">12 g stick'ler</a> pratiktir.</p>

<h2>Sık sorulan sorular</h2>
<h3>Haftada kaç kez kullanılabilir?</h3>
<p>Kesin bir sayı vermek doğru olmaz; etiketteki "24 saatte bir kez" sınırına uyun ve günlük düzenli kullanımdan kaçının.</p>
<h3>Bir bira içtim, macun alabilir miyim?</h3>
<p>Önerilmez. Alkol aldığınız gün kullanmayın.</p>
<h3>Ara vermek gerekir mi?</h3>
<p>Sık kullanıyorsanız evet; ayrıca şikâyet görürseniz kullanımı tamamen bırakın.</p>
HTML
	);

	/* ---------------------------------------------------------------- 952 */
	$posts[952] = array(
		'title' => 'Epimedyumlu Macun Nasıl Kullanılır? Ne Zaman, Ne Kadar, Nasıl Saklanır?',
		'mt'    => 'Epimedyumlu Macun Nasıl Kullanılır? Adım Adım Rehber',
		'md'    => 'Epimedyumlu macun nasıl kullanılır: ne kadar alınır, kaç dakika önce yenir, su ile mi alınır, nasıl saklanır? Kavanoz, 43 g ve stick kullanımı.',
		'kw'    => 'epimedyumlu macun nasıl kullanılır',
		'more'  => array( 969, 1024, 1056 ),
		'html'  => <<<'HTML'
<p>Doğru kullanım, bir macundan beklediğinizi alıp almamanızı ve yan etki riskini doğrudan belirler. Bu rehberde <strong>epimedyumlu macunun nasıl kullanıldığını</strong> adım adım, kavanoz, küçük boy ve stick için ayrı ayrı anlattık.</p>

<h2>Adım adım kullanım</h2>
<ol>
<li><strong>Karıştırın:</strong> Bal tabanlı macunlarda bileşenler zamanla ayrışabilir; kullanmadan önce kavanozu kuru ve temiz bir kaşıkla iyice karıştırın.</li>
<li><strong>Miktar:</strong> Bir <strong>tatlı kaşığı</strong> yeterlidir. Daha fazlası etkiyi artırmaz, yan etki riskini artırır.</li>
<li><strong>Zamanlama:</strong> Etiketlerde genellikle ihtiyaç duyulan zamandan <strong>30–40 dakika önce</strong> alınması önerilir.</li>
<li><strong>Nasıl yenir:</strong> Doğrudan kaşıktan yenebilir; ardından bir bardak su içilmesi önerilir. Sıcak içeceğe karıştırmayın; yüksek ısı balın ve ekstraktların yapısını bozar.</li>
<li><strong>Sınır:</strong> <strong>24 saat içinde birden fazla kullanmayın.</strong></li>
</ol>

<h2>Kavanoz, 43 g ve stick: farkı ne?</h2>
<ul>
<li><strong>240 g kavanoz:</strong> Ara ara kullananlar için. Örnek: <a href="{p:789}">Sidra Maximum Power 240 g</a>.</li>
<li><strong>43 g küçük boy:</strong> İlk kez deneyecekler ya da seyahat için. Örnek: <a href="{p:790}">Maximum Power 43 g</a>.</li>
<li><strong>12 g stick:</strong> Tek kullanımlıktır; kaşık gerekmez, açıp doğrudan tüketilir. Örnek: <a href="{p:1505}">Maximum Power stick 10'lu kutu</a>.</li>
</ul>

<h2>Nasıl saklanır?</h2>
<ul>
<li>Serin, kuru ve güneş görmeyen bir yerde, ağzı sıkıca kapalı saklayın.</li>
<li><strong>Buzdolabına koymayın:</strong> Soğukta bal sertleşir ve kristalleşir, kullanımı zorlaşır.</li>
<li>Kavanoza ıslak kaşık sokmayın; nem macunun bozulmasına yol açar.</li>
<li>Çocukların ulaşamayacağı yerde tutun.</li>
</ul>

<h2>Macun şekerlendi, bozuldu mu?</h2>
<p>Bal tabanlı macunlarda zamanla şekerlenme (kristalleşme) görülmesi doğaldır ve bozulduğu anlamına gelmez. Kavanozu kapağı kapalıyken ılık (sıcak değil) su dolu bir kaba birkaç dakika koyup karıştırırsanız kıvamı yumuşar. Ekşi koku, köpürme ya da küf görürseniz ürünü tüketmeyin.</p>

<h2>Kimler kullanmamalı?</h2>
<p>Kalp hastaları, yüksek tansiyonu olanlar, şeker hastaları, hamileler, emziren anneler, 18 yaş altı ve düzenli ilaç kullananlar doktora danışmadan kullanmamalıdır. Ayrıntılı liste: <a href="{post:1024}">epimedyumlu macun zararları ve kimler kullanamaz</a>.</p>

<h2>Sık sorulan sorular</h2>
<h3>Su ile mi yenir?</h3>
<p>Kaşıktan yiyip ardından su içebilirsiniz; ılık suya karıştırarak da içilebilir, ancak sıcak içeceğe katmayın.</p>
<h3>Açıldıktan sonra ne kadar dayanır?</h3>
<p>Son kullanma tarihine kadar, doğru saklandığı sürece tüketilebilir. Kapağı her kullanımdan sonra sıkıca kapatın.</p>
<h3>Her gün kullanılır mı?</h3>
<p>Önerilmez. Ayrıntılar: <a href="{post:969}">her gün kullanılır mı, alkolle olur mu</a>.</p>
HTML
	);

	/* ---------------------------------------------------------------- 1056 (draft → published) */
	$posts[1056] = array(
		'title'   => 'Sidra Maximum Power Nedir? İçeriği, Boyları, Fiyatı ve Nasıl Kullanılır',
		'mt'      => 'Sidra Maximum Power Nedir? İçeriği, Fiyatı, Kullanımı',
		'md'      => 'Sidra Maximum Power macun nedir, içinde neler var, Plus ile farkı ne? 240 g, 43 g, stick ve 2/4/6\'lı paket fiyatları, kullanım ve sık sorulan sorular.',
		'kw'      => 'sidra maximum power',
		'slug'    => 'maximum-power-macun-nedir-icerigi-fiyati',
		'publish' => true,
		'more'    => array( 925, 952, 1031 ),
		'html'    => <<<'HTML'
<p><strong>Sidra Maximum Power</strong>, Sidra Bitkisel'in en çok bilinen bitkisel karışımlı macunudur ve Bitkisel Reyonum'un da en çok satan ürünüdür. Bu sayfada macunun içeriğini, boylarını, Plus formülüyle farkını, güncel fiyatlarını ve nasıl kullanıldığını bir arada bulacaksınız.</p>

<h2>İçeriği</h2>
<p>Maximum Power, çam balı ve arı poleni tabanına bitkisel ekstraktlar eklenerek hazırlanır:</p>
<ul>
<li><strong>Çam balı:</strong> Macunun koyu, tatlı tabanı</li>
<li><strong>Arı poleni:</strong> Arıların çiçeklerden topladığı polen</li>
<li><strong>Keçiboynuzu tozu:</strong> Kıvamı tamamlar, doğal tatlılık verir</li>
<li><strong>Ginseng ekstraktı</strong></li>
<li><strong>Ginkgo ekstraktı</strong></li>
</ul>
<p>Tam içerik listesi ve besin değerleri ürün etiketinde ve <a href="{p:789}">ürün sayfasında</a> yer alır.</p>

<h2>Boyları ve fiyatları</h2>
<p>Fiyatlar sayfa her açıldığında mağazadan güncel olarak okunur:</p>
<ul>
<li><a href="{p:789}">240 g kavanoz</a>: {price:789}</li>
<li><a href="{p:2272}">2'li paket</a>: {price:2272} (kargo bedava)</li>
<li><a href="{p:1554}">4'lü paket</a>: {price:1554} (en çok tercih edilen)</li>
<li><a href="{p:1560}">6'lı paket</a>: {price:1560} (adet başı en uygun)</li>
<li><a href="{p:790}">43 g küçük boy</a>: {price:790}</li>
<li><a href="{p:1505}">12 g stick, 10'lu kutu</a>: {price:1505}</li>
</ul>

<h2>Maximum Power ile Maximum Power Plus arasındaki fark</h2>
<p><a href="{p:1174}">Maximum Power Plus</a>, serinin yeni formülüdür ve mor-mavi silindir kutusuyla satılır. Klasik Maximum Power cam kavanozdadır. İkisi de 240 gramdır ve çam balı, arı poleni tabanında ginseng ve ginkgo ekstraktı içerir. Plus'ı klasik formülü bilen ve yenisini denemek isteyenler tercih eder.</p>

<h2>Nasıl kullanılır?</h2>
<ol>
<li>Kavanozu kullanmadan önce iyice karıştırın.</li>
<li>Bir tatlı kaşığı alın; ihtiyaç duyduğunuz zamandan 30–40 dakika önce tüketin.</li>
<li>24 saat içinde birden fazla kullanmayın; alkolle birlikte almayın.</li>
</ol>
<p>Ayrıntılar: <a href="{post:952}">macun nasıl kullanılır</a>.</p>

<h2>Kimler kullanmamalı?</h2>
<p>Kalp, tansiyon ve şeker hastaları, hamileler, emziren anneler, 18 yaş altı, bal ve polen alerjisi olanlar ile düzenli ilaç kullananlar doktora danışmadan kullanmamalıdır.</p>

<h2>Neden Bitkisel Reyonum?</h2>
<ul>
<li>Orijinal Sidra ürünü, faturalı gönderim</li>
<li>Kapıda nakit veya kartla ödeme</li>
<li>1.000 ₺ ve üzeri siparişlerde ücretsiz kargo</li>
<li>2'li, 4'lü ve 6'lı paketlerde adet başına daha düşük fiyat</li>
</ul>

<h2>Sık sorulan sorular</h2>
<h3>Sidra Maximum Power ilaç mıdır?</h3>
<p>Hayır, bitkisel karışımlı bir gıda ürünüdür. Herhangi bir hastalığı önleme veya tedavi etme amacı taşımaz.</p>
<h3>Bir kavanoz kaç kullanımlıktır?</h3>
<p>Bir tatlı kaşığı yaklaşık 12–15 gramdır; 240 g kavanoz yaklaşık 16 kullanımlıktır.</p>
<h3>Orijinal olduğunu nasıl anlarım?</h3>
<p>Etikette üretici adresi, işletme kayıt numarası, parti numarası ve son kullanma tarihi bulunmalıdır. Rehber: <a href="{post:1031}">nerede satılır, orijinali nasıl anlaşılır</a>.</p>
HTML
	);

	$titles = wp_list_pluck( $posts, 'title' );
	foreach ( $posts as $id => $p ) {
		$posts[ $id ]['html'] .= reyon_modern_blog_more( $p['more'], $titles ) . reyon_modern_blog_note();
	}
	return $posts;
}

function reyon_modern_blog_fill( $html ) {
	return preg_replace_callback(
		'/\{(p|post|cat|price):([a-z0-9]+)\}/',
		function ( $m ) {
			if ( 'cat' === $m[1] ) {
				return esc_url( function_exists( 'reyon_modern_cat_url' ) ? reyon_modern_cat_url( $m[2] ) : wc_get_page_permalink( 'shop' ) );
			}
			if ( 'price' === $m[1] ) {
				// Left in the text: the_content fills it on every view, so prices stay current.
				return $m[0];
			}
			$link = get_permalink( (int) $m[2] );
			return $link ? esc_url( $link ) : esc_url( home_url( '/' ) );
		},
		$html
	);
}

/* {price:ID} in posts → the product's current price. */
add_filter( 'the_content', 'reyon_modern_blog_prices', 20 );
function reyon_modern_blog_prices( $html ) {
	if ( false === strpos( $html, '{price:' ) || ! function_exists( 'wc_get_product' ) ) {
		return $html;
	}
	return preg_replace_callback(
		'/\{price:(\d+)\}/',
		function ( $m ) {
			$p = wc_get_product( (int) $m[1] );
			return $p ? '<strong>' . wp_kses_post( wc_price( $p->get_price(), array( 'decimals' => 0 ) ) ) . '</strong>' : '';
		},
		$html
	);
}

/** @return string[] log */
function reyon_modern_apply_blog( $restore = false ) {
	$log = array();
	foreach ( reyon_modern_blog_posts() as $id => $p ) {
		$post = get_post( $id );
		if ( ! $post || 'post' !== $post->post_type ) {
			$log[] = '#' . $id . ' bulunamadı';
			continue;
		}
		if ( $restore ) {
			$old = get_post_meta( $id, '_sm_old_content', true );
			if ( '' !== $old ) {
				wp_update_post( array( 'ID' => $id, 'post_content' => $old, 'post_title' => get_post_meta( $id, '_sm_old_title', true ) ) );
				$log[] = '#' . $id . ' eski yazı geri yüklendi';
			}
			continue;
		}
		if ( '' === get_post_meta( $id, '_sm_old_content', true ) ) {
			update_post_meta( $id, '_sm_old_content', $post->post_content );
			update_post_meta( $id, '_sm_old_title', $post->post_title );
		}
		$upd = array( 'ID' => $id, 'post_title' => $p['title'], 'post_content' => reyon_modern_blog_fill( $p['html'] ) );
		if ( ! empty( $p['slug'] ) && '' === $post->post_name ) {
			$upd['post_name'] = $p['slug'];
		}
		if ( ! empty( $p['publish'] ) && 'publish' !== $post->post_status ) {
			$upd['post_status'] = 'publish';
			$upd['post_date']   = current_time( 'mysql' );
			$upd['post_date_gmt'] = current_time( 'mysql', true );
		}
		wp_update_post( $upd );
		update_post_meta( $id, 'rank_math_title', $p['mt'] );
		update_post_meta( $id, 'rank_math_description', $p['md'] );
		update_post_meta( $id, 'rank_math_focus_keyword', $p['kw'] );
		$log[] = sprintf( '#%d %s', $id, $p['title'] );
	}
	if ( ! $restore && function_exists( 'reyon_modern_apply_blog_more' ) ) {
		$log = array_merge( $log, reyon_modern_apply_blog_more() );
	}
	return $log;
}
