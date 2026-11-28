<?php
/**
 * Rewritten Turkish blog posts (search titles, meta descriptions, structured
 * headings, internal links, no disease claims). Applied from
 * Ayarlar → Reyon Modern → "Blog yazılarını yenile"; old text is kept in
 * _sm_old_content / _sm_old_title and can be restored. URLs (slugs) stay the same.
 *
 * Placeholders: {p:ID} product link, {post:ID} post link, {cat:key} category link.
 */
defined( 'ABSPATH' ) || exit;

function reyon_modern_blog_posts() {
	$note = '<p><em>Bu yazı genel bilgilendirme amaçlıdır; tıbbi tavsiye yerine geçmez. Sağlık durumunuzla ilgili kararlar için doktorunuza veya eczacınıza danışın.</em></p>';
	return array(
		911  => array(
			'title' => 'Epimedyumlu Macun Nedir? İçeriği ve Doğru Kullanımı',
			'mt'    => 'Epimedyumlu Macun Nedir? İçeriği, Kullanımı ve Dikkat Edilecekler',
			'md'    => 'Epimedyumlu macun nedir, içinde neler bulunur, nasıl kullanılır? Epimedyum bitkisi, macun içerikleri ve kimlerin kullanmaması gerektiği bu rehberde.',
			'kw'    => 'epimedyumlu macun',
			'html'  => <<<'HTML'
<p>Epimedyumlu macun, bal tabanına epimedyum bitkisi ekstraktı ve çeşitli bitkisel bileşenler eklenerek hazırlanan bir macun türüdür. Bu rehberde epimedyumun ne olduğunu, macunlarda hangi bileşenlerin bulunduğunu ve kullanırken nelere dikkat etmeniz gerektiğini bulacaksınız.</p>
<h2>Epimedyum bitkisi nedir?</h2>
<p>Epimedyum (Epimedium), kızamıkgiller (Berberidaceae) familyasından, çoğunlukla Çin, Japonya ve Akdeniz çevresinde yetişen çok yıllık bir bitkidir. Yaprakları Doğu Asya'da yüzyıllardır geleneksel olarak kullanılır. Macunlarda bitkinin kendisi değil, yapraklarından elde edilen ekstrakt kullanılır.</p>
<h2>Epimedyumlu macunun içinde neler var?</h2>
<p>Tarifler üreticiye göre değişir. Bu tür macunlarda genellikle şu bileşenler bulunur:</p>
<ul>
<li><strong>Çam balı:</strong> Karışımın tatlı ve yoğun tabanı.</li>
<li><strong>Arı poleni:</strong> Arıların çiçeklerden topladığı polen.</li>
<li><strong>Keçiboynuzu tozu:</strong> Kıvam ve doğal tatlılık verir.</li>
<li><strong>Epimedyum, ginseng ve ginkgo ekstraktları.</strong></li>
</ul>
<p>Ürünlerin tam içeriğini her ürün sayfasında bulabilirsiniz, örneğin <a href="{p:789}">Sidra Maximum Power</a> ve <a href="{p:784}">klasik Sidra bitkisel karışımlı macun</a>.</p>
<h2>Nasıl kullanılır?</h2>
<ul>
<li>Kullanmadan önce kavanozdaki macunu karıştırın.</li>
<li>Genellikle bir tatlı kaşığı yeterlidir; ihtiyaç duyulan zamandan 30–40 dakika önce tüketilmesi önerilir.</li>
<li>24 saat içinde birden fazla kullanılmamalıdır.</li>
</ul>
<p>Daha fazlası her zaman daha iyi değildir. Doz ve dikkat edilmesi gerekenler için <a href="{post:1941}">epimedyumlu macunun yan etkileri ve doğru kullanımı</a> yazımıza bakabilirsiniz.</p>
<h2>Kimler kullanmamalı?</h2>
<ul>
<li>Kalp, tansiyon ve şeker gibi kronik rahatsızlığı olanlar</li>
<li>Hamileler ve emziren anneler</li>
<li>18 yaşından küçükler</li>
<li>Düzenli ilaç kullananlar (önce doktora danışılmalı)</li>
</ul>
<h2>Hangi boyu seçmeli?</h2>
<p>İlk kez deneyecekseniz <a href="{cat:kucuk}">43 g küçük boy</a>, düzenli kullanım için 240 g kavanoz, adet başı en uygun fiyat için <a href="{cat:paket}">3'lü ve 6'lı paketler</a> uygundur. Yanınızda taşımak için <a href="{cat:stick}">tek kullanımlık stick'ler</a> de var.</p>
<h2>Sık sorulan sorular</h2>
<h3>Epimedyumlu macun ilaç mıdır?</h3>
<p>Hayır. Epimedyumlu macunlar bitkisel karışımlı gıda ürünleridir; bir hastalığı önleme veya tedavi etme amacı taşımaz.</p>
<h3>Kadınlar kullanabilir mi?</h3>
<p>Kronik rahatsızlığı olmayan, hamile veya emziren olmayan yetişkinler kullanabilir. Ayrıntılar için <a href="{post:1700}">epimedyumlu macun ve kadınlar</a> yazımıza bakın.</p>
HTML
			. $note,
		),
		1941 => array(
			'title' => 'Epimedyumlu Macunun Zararları, Yan Etkileri ve Doğru Kullanımı',
			'mt'    => 'Epimedyumlu Macunun Zararları ve Yan Etkileri: Bilmeniz Gerekenler',
			'md'    => 'Epimedyumlu macunun zararları neler, yan etkisi var mı? Kimler kullanmamalı, doğru miktar ve kullanım zamanı: kısa ve anlaşılır rehber.',
			'kw'    => 'epimedyumlu macun zararları',
			'html'  => <<<'HTML'
<p>Epimedyumlu macun bitkisel bileşenlerden oluşur, ancak "bitkisel" olması herkes için ve her miktarda uygun olduğu anlamına gelmez. Bu yazıda olası yan etkileri, kimlerin uzak durması gerektiğini ve doğru kullanımı özetledik.</p>
<h2>Epimedyumlu macun zararlı mı?</h2>
<p>Sağlıklı yetişkinler önerilen miktarda kullandığında genellikle sorun yaşanmaz. Sorunlar çoğunlukla fazla miktarda tüketim, kronik bir rahatsızlık ya da başka ilaçlarla birlikte kullanım sırasında ortaya çıkar. Bu yüzden aşağıdaki kurallara uymak önemlidir.</p>
<h2>Görülebilecek yan etkiler</h2>
<ul>
<li>Baş ağrısı veya baş dönmesi</li>
<li>Çarpıntı hissi</li>
<li>Mide rahatsızlığı, bulantı</li>
<li>Uykusuzluk veya huzursuzluk</li>
<li>Bal veya polene karşı alerjik reaksiyon</li>
</ul>
<p>Bu belirtilerden birini yaşarsanız kullanımı bırakın ve doktorunuza başvurun.</p>
<h2>Kimler kullanmamalı?</h2>
<ul>
<li>Kalp hastalığı, yüksek veya düşük tansiyonu olanlar</li>
<li>Şeker hastaları (macun bal tabanlıdır)</li>
<li>Hamileler ve emziren anneler</li>
<li>Bal, polen veya arı ürünlerine alerjisi olanlar</li>
<li>Kan sulandırıcı, tansiyon ya da başka düzenli ilaç kullananlar (doktor onayı olmadan)</li>
<li>18 yaşından küçükler</li>
</ul>
<h2>Doğru kullanım</h2>
<ol>
<li>Kavanozu kullanmadan önce karıştırın.</li>
<li>Bir tatlı kaşığı yeterlidir; stick ürünlerde bir stick tek kullanımlıktır.</li>
<li>İhtiyaç duyduğunuz zamandan 30–40 dakika önce tüketin.</li>
<li>24 saat içinde birden fazla kullanmayın.</li>
<li>Alkolle birlikte kullanmayın.</li>
</ol>
<h2>İlk kez deneyecekler için</h2>
<p>Önce küçük bir miktarla başlayıp vücudunuzun tepkisini görmeniz iyi olur. Bunun için <a href="{cat:kucuk}">43 g küçük kavanozlar</a> ya da <a href="{cat:stick}">tek kullanımlık stick'ler</a> uygundur.</p>
<h2>Sık sorulan sorular</h2>
<h3>Her gün kullanılabilir mi?</h3>
<p>Ürün etiketlerinde 24 saatte bir kullanım önerilir. Düzenli kullanım düşünüyorsanız doktorunuza danışın.</p>
<h3>Tansiyon ilacı kullanan biri kullanabilir mi?</h3>
<p>Doktor onayı olmadan kullanılmamalıdır.</p>
<p>Macunun ne olduğunu ve içeriğini merak ediyorsanız <a href="{post:911}">Epimedyumlu Macun Nedir?</a> yazımızı okuyun.</p>
HTML
			. $note,
		),
		1700 => array(
			'title' => 'Epimedyumlu Macun Kadınlar Kullanabilir mi?',
			'mt'    => 'Epimedyumlu Macun Kadınlar Kullanabilir mi? Bilmeniz Gerekenler',
			'md'    => 'Epimedyumlu macunu kadınlar kullanabilir mi? Hamilelik, emzirme, kronik rahatsızlıklar ve doğru kullanım hakkında kadınlar için kısa rehber.',
			'kw'    => 'epimedyumlu macun kadınlar',
			'html'  => <<<'HTML'
<p>Epimedyumlu macunlar çoğunlukla erkeklere yönelik ürünler olarak bilinse de, içerikleri kadınlar için ayrı bir formül gerektirmez. Kadınların bu ürünü kullanmadan önce bilmesi gerekenleri bu yazıda topladık.</p>
<h2>Kadınlar epimedyumlu macun kullanabilir mi?</h2>
<p>Kronik bir rahatsızlığı olmayan, hamile veya emziren olmayan yetişkin kadınlar, ürün etiketindeki kullanım önerilerine uyarak kullanabilir. Sidra macunları etiketlerinde de "bay ve bayanlar tarafından kullanıma uygundur" ifadesi yer alır.</p>
<h2>Kesinlikle kullanılmaması gereken durumlar</h2>
<ul>
<li><strong>Hamilelik:</strong> Bitkisel ekstraktların hamilelikteki etkileri yeterince bilinmediği için kullanılmamalıdır.</li>
<li><strong>Emzirme dönemi:</strong> Aynı nedenle önerilmez.</li>
<li><strong>Hormon tedavisi veya doğum kontrol ilacı kullananlar:</strong> Önce doktora danışılmalıdır.</li>
<li><strong>Kalp, tansiyon, şeker gibi kronik rahatsızlıklar.</strong></li>
</ul>
<h2>Nasıl kullanılır?</h2>
<p>Kullanım kadınlar ve erkekler için aynıdır: bir tatlı kaşığı, ihtiyaç duyulan zamandan 30–40 dakika önce ve 24 saatte bir kez. İlk denemede küçük bir miktarla başlamak iyi bir fikirdir; <a href="{cat:kucuk}">43 g küçük boy</a> bunun için uygundur.</p>
<h2>İçindekiler</h2>
<p>Sidra macunlarında çam balı, arı poleni, keçiboynuzu tozu, ginseng ve ginkgo ekstraktları bulunur; tam içerik ürün etiketinde ve ürün sayfasında yazılıdır. Bal veya arı ürünlerine alerjiniz varsa kullanmayın. Ayrıntılı bilgi için <a href="{post:911}">Epimedyumlu Macun Nedir?</a> ve <a href="{post:1941}">yan etkiler ve doğru kullanım</a> yazılarımıza bakabilirsiniz.</p>
<h2>Sık sorulan sorular</h2>
<h3>Kadınlar için ayrı bir macun var mı?</h3>
<p>Sidra macunları kadın ve erkek için aynı içerikle hazırlanır; ayrı bir formül yoktur.</p>
<h3>Adet döneminde kullanılabilir mi?</h3>
<p>Bu konuda yeterli bilgi olmadığından, şüpheniz varsa kullanmadan önce doktorunuza danışın.</p>
HTML
			. $note,
		),
		2070 => array(
			'title' => 'Kuvvet Macunu Nedir? İçeriği ve Kullanımı',
			'mt'    => 'Kuvvet Macunu Nedir, Ne İşe Yarar? İçeriği ve Kullanımı',
			'md'    => 'Kuvvet macunu nedir, içinde neler bulunur, nasıl kullanılır? Geleneksel kuvvet macunu ile epimedyumlu macun arasındaki farklar ve dikkat edilecekler.',
			'kw'    => 'kuvvet macunu',
			'html'  => <<<'HTML'
<p>Kuvvet macunu, bal tabanına çeşitli baharat, tohum ve bitki özleri eklenerek hazırlanan geleneksel bir karışımdır. Anadolu'da ve Orta Doğu'da yüzyıllardır bilinen bu macunun bugün pek çok farklı tarifi vardır.</p>
<h2>Kuvvet macununun içinde neler bulunur?</h2>
<p>Tarif bölgeden bölgeye değişse de genellikle şu bileşenler kullanılır:</p>
<ul>
<li>Bal (çoğunlukla çam balı veya çiçek balı)</li>
<li>Arı poleni ve arı ürünleri</li>
<li>Keçiboynuzu, hurma gibi doğal tatlandırıcılar</li>
<li>Zencefil, tarçın, karanfil gibi baharatlar</li>
<li>Ginseng, epimedyum gibi bitki ekstraktları</li>
</ul>
<p>Evde nasıl hazırlandığını merak ediyorsanız <a href="{post:2302}">kuvvet macunu içeriği ve tarifi</a> yazımıza göz atabilirsiniz.</p>
<h2>Kuvvet macunu ile epimedyumlu macun aynı şey mi?</h2>
<p>Epimedyumlu macun, kuvvet macunlarının epimedyum ekstraktı içeren bir türüdür. Sidra'nın <a href="{p:789}">Maximum Power</a> ve <a href="{p:960}">Maximum Power Plus</a> macunları ise çam balı, arı poleni, keçiboynuzu tozu, ginseng ve ginkgo ekstraktlarıyla hazırlanır; tam içerik ürün sayfasında yazılıdır.</p>
<h2>Nasıl kullanılır?</h2>
<ul>
<li>Kullanmadan önce karıştırın.</li>
<li>Bir tatlı kaşığı yeterlidir.</li>
<li>İhtiyaç duyduğunuz zamandan 30–40 dakika önce tüketin, 24 saatte birden fazla kullanmayın.</li>
</ul>
<h2>Kimler kullanmamalı?</h2>
<p>Kalp, tansiyon, şeker gibi kronik rahatsızlığı olanlar, hamileler, emziren anneler, 18 yaş altı ve düzenli ilaç kullananlar (doktor onayı olmadan) kullanmamalıdır. Ayrıntılar için <a href="{post:1941}">yan etkiler ve doğru kullanım</a> rehberimize bakın.</p>
<h2>Hazır macun mu, ev yapımı mı?</h2>
<p>Hazır macunlarda içerik oranları her kavanozda aynıdır ve ürün etiketinde yazılıdır. Ev yapımı tariflerde ise bitki ekstraktlarının miktarını ayarlamak zordur. Bu yüzden özellikle güçlü ekstraktları evde kullanmanızı önermiyoruz.</p>
HTML
			. $note,
		),
		2302 => array(
			'title' => 'Kuvvet Macunu İçeriği: Bileşenler ve Evde Hazırlarken Dikkat Edilecekler',
			'mt'    => 'Kuvvet Macunu İçeriği Nedir? Evde Nasıl Yapılır?',
			'md'    => 'Kuvvet macununun içinde neler var? Bal, polen, keçiboynuzu, zencefil, ginseng gibi bileşenler ve evde kuvvet macunu hazırlarken dikkat edilmesi gerekenler.',
			'kw'    => 'kuvvet macunu içeriği',
			'html'  => <<<'HTML'
<p>Kuvvet macunu tariflerinin ortak noktası bal tabanlı olmalarıdır. Bu yazıda en sık kullanılan bileşenleri, evde basit bir bal karışımı hazırlarken dikkat etmeniz gerekenleri ve hazır macunlarla farklarını anlattık.</p>
<h2>Kuvvet macununda kullanılan başlıca bileşenler</h2>
<h3>Bal</h3>
<p>Macunun taban maddesidir. Çam balı koyu kıvamı ve yoğun tadıyla sık tercih edilir.</p>
<h3>Arı poleni</h3>
<p>Arıların çiçeklerden topladığı polen tanecikleridir; karışıma tat ve doku katar.</p>
<h3>Keçiboynuzu</h3>
<p>Kurutulup öğütülen meyvesi doğal tatlılık verir. Ayrıntılar için <a href="{post:824}">Keçiboynuzu Özü Nedir?</a> yazımıza bakabilirsiniz.</p>
<h3>Zencefil ve tarçın</h3>
<p>Karışıma sıcak ve baharatlı bir tat verir. <a href="{post:860}">Zencefil hakkında</a> daha fazla bilgi alabilirsiniz.</p>
<h3>Ginseng, epimedyum ve ginkgo</h3>
<p>Hazır macunlarda ekstrakt olarak kullanılan bitkilerdir. <a href="{post:666}">Ginseng</a> ve <a href="{post:911}">epimedyum</a> hakkındaki yazılarımızda bu bitkileri tanıtıyoruz.</p>
<h2>Evde basit bir bal karışımı nasıl hazırlanır?</h2>
<p>Evde hazırlanan karışımlarda yalnızca mutfakta bilinen ve güvenle kullanılan malzemeleri tercih edin:</p>
<ol>
<li>Temiz ve kuru bir kavanoza 250 g bal koyun.</li>
<li>2 yemek kaşığı keçiboynuzu tozu ve 1 yemek kaşığı arı poleni ekleyin.</li>
<li>İsteğe göre birer çay kaşığı toz zencefil ve tarçın ekleyip iyice karıştırın.</li>
<li>Ağzı kapalı olarak serin ve kuru bir yerde saklayın.</li>
</ol>
<p><strong>Önemli:</strong> Epimedyum, ginseng gibi bitki ekstraktlarını evde gözle ölçerek eklemeyin. Bu ekstraktların miktarı önemlidir ve yanlış miktar istenmeyen etkilere yol açabilir.</p>
<h2>Hazır macunun farkı</h2>
<p>Hazır macunlarda içerik oranları sabittir ve etikette yazılıdır. Sidra'nın <a href="{p:789}">Maximum Power</a> macununda çam balı, arı poleni, keçiboynuzu tozu, ginseng ve ginkgo ekstraktı bulunur. Denemek isteyenler için <a href="{cat:kucuk}">43 g küçük boy</a> mevcuttur.</p>
<h2>Kimler kullanmamalı?</h2>
<p>Bal tabanlı olduğu için şeker hastaları, ayrıca kalp ve tansiyon rahatsızlığı olanlar, hamileler, emzirenler ve arı ürünlerine alerjisi olanlar kullanmamalıdır.</p>
HTML
			. $note,
		),
		666  => array(
			'title' => 'Ginseng Nedir? Özellikleri ve Kullanım Şekilleri',
			'mt'    => 'Ginseng Nedir? Faydaları, Kullanımı ve Dikkat Edilecekler',
			'md'    => 'Ginseng nedir, hangi türleri vardır, nasıl kullanılır? Kore ginsengi, Amerikan ginsengi ve ginseng kullanırken dikkat edilmesi gerekenler.',
			'kw'    => 'ginseng',
			'html'  => <<<'HTML'
<p>Ginseng, kökü binlerce yıldır Asya'da kullanılan bir bitkidir. Bugün çay, kapsül, toz ve macun gibi pek çok farklı biçimde tüketilir. Bu yazıda ginsengin ne olduğunu, türlerini ve kullanırken dikkat edilmesi gerekenleri bulacaksınız.</p>
<h2>Ginseng nedir?</h2>
<p>Ginseng, Panax cinsine ait yavaş büyüyen bir bitkinin köküdür. "Panax" adı Yunanca "her derde deva" anlamına gelen kelimeden türetilmiştir; bu ad, bitkinin geleneksel kullanımdaki ününü yansıtır.</p>
<h2>Ginseng türleri</h2>
<ul>
<li><strong>Kore ginsengi (Panax ginseng):</strong> En bilinen türdür; Kore, Çin ve Rusya'da yetişir.</li>
<li><strong>Amerikan ginsengi (Panax quinquefolius):</strong> Kuzey Amerika'da yetişir.</li>
<li><strong>Kırmızı ve beyaz ginseng:</strong> Aynı kökün farklı işlemlerden geçirilmiş halleridir. Kırmızı ginseng buharda pişirilip kurutulur.</li>
</ul>
<h2>Ginseng hakkında ne biliniyor?</h2>
<p>Ginseng, en çok araştırılan bitkilerden biridir. Araştırmalar genellikle enerji, yorgunluk ve zihinsel performans gibi konular üzerinde yapılmıştır. Sonuçlar çalışmaya göre değişir ve ginsengin bir hastalığı tedavi ettiği kanıtlanmış değildir. Bu nedenle ginsengi bir ilaç yerine geçecek bir ürün olarak görmemek gerekir.</p>
<h2>Nasıl tüketilir?</h2>
<ul>
<li>Kurutulmuş kökten çay olarak demlenebilir.</li>
<li>Toz veya ekstrakt olarak bal ve macunlara eklenebilir.</li>
<li>Kapsül veya tablet formları bulunur.</li>
</ul>
<p>Sidra'nın <a href="{p:789}">Maximum Power</a> ve <a href="{p:2271}">Mysem Life Plus+</a> macunlarında ginseng ekstraktı bulunur.</p>
<h2>Kimler dikkat etmeli?</h2>
<ul>
<li>Tansiyon, kalp ve şeker hastaları</li>
<li>Kan sulandırıcı veya antidepresan ilaç kullananlar</li>
<li>Hamileler, emzirenler ve çocuklar</li>
<li>Uyku sorunu yaşayanlar (akşam saatlerinde tüketim uykuyu etkileyebilir)</li>
</ul>
<h2>Sık sorulan sorular</h2>
<h3>Ginseng her gün kullanılabilir mi?</h3>
<p>Uzun süreli düzenli kullanım düşünüyorsanız doktorunuza danışın; genellikle ara vererek kullanılması önerilir.</p>
<h3>Ginseng çayı nasıl yapılır?</h3>
<p>Bir bardak sıcak suya birkaç ince dilim kurutulmuş ginseng kökü ekleyip 5–10 dakika demlendirebilirsiniz.</p>
HTML
			. $note,
		),
		824  => array(
			'title' => 'Keçiboynuzu Özü Nedir? Besin Değeri ve Kullanımı',
			'mt'    => 'Keçiboynuzu Özü Nedir? Faydaları ve Nasıl Tüketilir?',
			'md'    => 'Keçiboynuzu özü nedir, nasıl yapılır, besin değeri nedir? Keçiboynuzu pekmezi, tozu ve özünün mutfakta kullanımı ve dikkat edilecekler.',
			'kw'    => 'keçiboynuzu özü',
			'html'  => <<<'HTML'
<p>Keçiboynuzu, Akdeniz ikliminde yetişen keçiboynuzu ağacının (Ceratonia siliqua) kahverengi, kabuklu meyvesidir. Türkiye'de özellikle Akdeniz ve Ege kıyılarında yaygındır ve pekmez, toz ya da öz olarak tüketilir.</p>
<h2>Keçiboynuzu özü nedir?</h2>
<p>Keçiboynuzu özü, meyvenin suda kaynatılıp süzülmesi ve koyulaştırılmasıyla elde edilen yoğun bir sıvıdır. Pekmeze benzer, ancak genellikle daha akışkandır. Keçiboynuzu tozu ise kurutulmuş meyvenin öğütülmesiyle elde edilir.</p>
<h2>Besin değeri</h2>
<ul>
<li>Doğal şeker içeriği yüksektir; bu yüzden tatlı bir tadı vardır.</li>
<li>Lif bakımından zengindir.</li>
<li>Kalsiyum, potasyum ve magnezyum gibi mineraller içerir.</li>
<li>Kafein içermez; bu nedenle kakao yerine kullanılabilir.</li>
</ul>
<h2>Mutfakta nasıl kullanılır?</h2>
<ul>
<li>Kahvaltıda tahinle karıştırılarak</li>
<li>Kek, kurabiye ve tatlılarda kakao yerine</li>
<li>Süt veya yoğurtla karıştırılarak</li>
<li>Bal tabanlı macun ve karışımlarda kıvam vermek için</li>
</ul>
<p>Sidra macunlarının tamamında keçiboynuzu tozu bulunur; örneğin <a href="{p:784}">Sidra Bitkisel Karışımlı Macun</a>. Ev yapımı karışımlar için <a href="{post:2302}">kuvvet macunu içeriği</a> yazımıza bakabilirsiniz.</p>
<h2>Kimler dikkat etmeli?</h2>
<p>Doğal şeker oranı yüksek olduğu için şeker hastalarının ve kan şekerini kontrol etmesi gerekenlerin miktara dikkat etmesi, gerekirse doktoruna danışması gerekir.</p>
<h2>Sık sorulan sorular</h2>
<h3>Keçiboynuzu özü ile pekmezi aynı mı?</h3>
<p>Benzer yöntemlerle yapılırlar; pekmez genellikle daha koyu kıvamlıdır.</p>
<h3>Günde ne kadar tüketilebilir?</h3>
<p>Sağlıklı yetişkinler için 1–2 yemek kaşığı makul bir miktardır.</p>
HTML
			. $note,
		),
		855  => array(
			'title' => 'Propolis Nedir? Nasıl Kullanılır?',
			'mt'    => 'Propolis Nedir, Ne İşe Yarar? Kullanımı ve Dikkat Edilecekler',
			'md'    => 'Propolis nedir, arılar nasıl üretir, hangi formlarda satılır ve nasıl kullanılır? Propolis kullanırken alerji ve dikkat edilmesi gerekenler.',
			'kw'    => 'propolis',
			'html'  => <<<'HTML'
<p>Propolis, bal arılarının ağaç tomurcuklarından ve kabuklarından topladığı reçineli maddelere kendi salgılarını ve balmumunu ekleyerek ürettiği yapışkan bir maddedir. Arılar propolisi kovanın çatlaklarını kapatmak ve kovanı temiz tutmak için kullanır.</p>
<h2>Propolisin içeriği</h2>
<p>Propolisin bileşimi arıların bulunduğu bölgeye ve topladıkları bitkilere göre değişir. Genel olarak reçineler, balmumu, uçucu yağlar ve polen içerir. Rengi sarıdan koyu kahverengiye kadar değişebilir.</p>
<h2>Hangi formlarda satılır?</h2>
<ul>
<li><strong>Damla (sıvı ekstrakt):</strong> Su veya bal ile karıştırılarak kullanılır.</li>
<li><strong>Sprey:</strong> Ağız ve boğaz bölgesine uygulanan formdur.</li>
<li><strong>Kapsül ve tablet</strong></li>
<li><strong>Ham propolis:</strong> Doğrudan kovandan alınan parçalar.</li>
<li><strong>Bal ve macun karışımları</strong></li>
</ul>
<h2>Nasıl kullanılır?</h2>
<p>Damla formunda genellikle bir bardak suya veya bir kaşık bala birkaç damla eklenir. Ürünlerin yoğunluğu farklı olduğundan her zaman ürün etiketindeki miktarı takip edin.</p>
<h2>Propolis hakkında ne biliniyor?</h2>
<p>Propolis geleneksel olarak uzun süredir kullanılan bir arı ürünüdür ve üzerinde pek çok laboratuvar çalışması yapılmıştır. Ancak bu çalışmalar propolisin bir hastalığı tedavi ettiğini göstermez; propolis ilaç yerine kullanılmamalıdır.</p>
<h2>Kimler kullanmamalı?</h2>
<ul>
<li>Bal, polen veya arı sokmasına alerjisi olanlar</li>
<li>Astım hastaları (önce doktora danışılmalı)</li>
<li>Hamileler, emzirenler ve küçük çocuklar</li>
<li>Kan sulandırıcı ilaç kullananlar</li>
</ul>
<p>Arı ürünlerini seviyorsanız <a href="{post:2302}">bal tabanlı karışımlar</a> ve <a href="{p:789}">çam balı ve arı poleni içeren Sidra macunları</a> ilginizi çekebilir.</p>
HTML
			. $note,
		),
		860  => array(
			'title' => 'Zencefil Nedir? Mutfakta ve Günlük Hayatta Kullanımı',
			'mt'    => 'Zencefil Nedir? Faydaları, Kullanımı ve Zencefil Çayı Tarifi',
			'md'    => 'Zencefil nedir, nasıl tüketilir? Taze ve toz zencefil farkı, zencefil çayı tarifi ve zencefil tüketirken dikkat edilmesi gerekenler.',
			'kw'    => 'zencefil',
			'html'  => <<<'HTML'
<p>Zencefil (Zingiber officinale), Güneydoğu Asya kökenli bir bitkinin toprak altındaki gövdesidir. Keskin ve hafif acı tadıyla dünya mutfaklarında baharat olarak, ayrıca çay ve içeceklerde yaygın olarak kullanılır.</p>
<h2>Zencefilin özellikleri</h2>
<ul>
<li>Taze zencefil sulu ve aromatik, toz zencefil ise daha keskin tatlıdır.</li>
<li>Gingerol adı verilen bileşenler zencefile karakteristik tadını verir.</li>
<li>Kurutulmuş, toz, şekerlenmiş ve turşu olarak da tüketilir.</li>
</ul>
<h2>Zencefil hakkında ne biliniyor?</h2>
<p>Zencefil, mide bulantısı gibi konularda en çok araştırılan baharatlardan biridir. Bazı çalışmalar olumlu sonuçlar gösterse de zencefil bir ilaç değildir ve tedavi yerine kullanılmamalıdır.</p>
<h2>Nasıl tüketilir?</h2>
<h3>Zencefil çayı</h3>
<ol>
<li>2–3 cm taze zencefili ince dilimleyin.</li>
<li>Bir bardak kaynar suyun içine ekleyip 5–10 dakika demlendirin.</li>
<li>İsteğe göre limon ve bir tatlı kaşığı bal ekleyin.</li>
</ol>
<h3>Yemeklerde</h3>
<p>Çorbalarda, sebze yemeklerinde, et marinasyonunda ve tatlılarda kullanılabilir.</p>
<h3>Bal karışımlarında</h3>
<p>Toz zencefil, bal tabanlı karışımlara sıcak bir tat katar. Tarif için <a href="{post:2302}">kuvvet macunu içeriği</a> yazımıza bakabilirsiniz.</p>
<h2>Kimler dikkat etmeli?</h2>
<ul>
<li>Kan sulandırıcı ilaç kullananlar</li>
<li>Safra kesesi rahatsızlığı olanlar</li>
<li>Hamileler (yüksek miktarlarda tüketmeden önce doktora danışmalı)</li>
<li>Mide hassasiyeti olanlar (aç karnına yüksek miktar mideyi rahatsız edebilir)</li>
</ul>
<h2>Sık sorulan sorular</h2>
<h3>Günde ne kadar zencefil tüketilebilir?</h3>
<p>Yemeklerde ve çayda kullanılan miktarlar sağlıklı yetişkinler için genellikle sorun oluşturmaz. Takviye olarak yüksek miktarda kullanmayı düşünüyorsanız doktorunuza danışın.</p>
HTML
			. $note,
		),
		926  => array(
			'title' => 'Papatya Çayı Nedir? Nasıl Demlenir?',
			'mt'    => 'Papatya Çayı Nedir, Ne İşe Yarar? Nasıl Demlenir?',
			'md'    => 'Papatya çayı nedir, nasıl demlenir, ne zaman içilir? Papatya çayı hakkında bilinenler ve kimlerin dikkat etmesi gerektiği.',
			'kw'    => 'papatya çayı',
			'html'  => <<<'HTML'
<p>Papatya çayı, papatya bitkisinin (Matricaria chamomilla) kurutulmuş çiçeklerinden demlenen, hafif ve çiçeksi tatlı bir bitki çayıdır. Kafein içermediği için özellikle akşam saatlerinde tercih edilir.</p>
<h2>Papatya çayı nasıl demlenir?</h2>
<ol>
<li>Bir bardak suyu kaynatın ve 1–2 dakika bekleyin.</li>
<li>1 tatlı kaşığı kurutulmuş papatya çiçeği veya bir poşet ekleyin.</li>
<li>Üzerini kapatıp 5 dakika demlendirin, sonra süzün.</li>
<li>İsteğe göre bal veya limon ekleyin.</li>
</ol>
<h2>Papatya çayı hakkında ne biliniyor?</h2>
<p>Papatya, Avrupa ve Orta Doğu'da yüzyıllardır geleneksel olarak kullanılır. Pek çok kişi akşamları rahatlamak için papatya çayı içer. Bilimsel çalışmalar sınırlıdır ve papatya çayı bir tedavi yöntemi değildir.</p>
<h2>Ne zaman içilir?</h2>
<p>Kafein içermediği için günün her saatinde içilebilir. Akşam yemeğinden sonra veya yatmadan önce içilmesi yaygındır.</p>
<h2>Kimler dikkat etmeli?</h2>
<ul>
<li>Papatya, ambrosia veya krizantem gibi papatyagillere alerjisi olanlar</li>
<li>Kan sulandırıcı ilaç kullananlar</li>
<li>Hamileler ve emzirenler (düzenli tüketmeden önce doktora danışmalı)</li>
</ul>
<h2>Papatya çayına neler eklenebilir?</h2>
<ul>
<li>Bal: Tatlandırmak için şeker yerine</li>
<li>Limon veya portakal kabuğu</li>
<li>Taze nane yaprağı</li>
<li>Bir dilim <a href="{post:860}">zencefil</a></li>
</ul>
<h2>Sık sorulan sorular</h2>
<h3>Papatya çayı her gün içilir mi?</h3>
<p>Sağlıklı yetişkinler için günde 1–2 bardak genellikle sorun oluşturmaz.</p>
<h3>Poşet mi, kurutulmuş çiçek mi?</h3>
<p>Kurutulmuş çiçekler genellikle daha aromatiktir; poşet çaylar ise pratiktir.</p>
HTML
			. $note,
		),
		2173 => array(
			'title' => 'Hindistan Cevizi Yağı Nedir? Mutfakta ve Bakımda Kullanımı',
			'mt'    => 'Hindistan Cevizi Yağı Nedir, Nasıl Kullanılır? Rehber',
			'md'    => 'Hindistan cevizi yağı nedir, soğuk sıkım ve rafine farkı nedir, mutfakta ve cilt-saç bakımında nasıl kullanılır? Dikkat edilmesi gerekenler.',
			'kw'    => 'hindistan cevizi yağı',
			'html'  => <<<'HTML'
<p>Hindistan cevizi yağı, olgun hindistan cevizinin beyaz etinden elde edilen bitkisel bir yağdır. 24 °C'nin altında katılaşır, üzerinde sıvılaşır. Mutfakta, cilt ve saç bakımında yaygın olarak kullanılır.</p>
<h2>Soğuk sıkım ve rafine hindistan cevizi yağı</h2>
<ul>
<li><strong>Soğuk sıkım (natürel, sızma):</strong> Taze hindistan cevizi etinden ısıl işlem uygulanmadan elde edilir. Belirgin hindistan cevizi kokusu ve tadı vardır.</li>
<li><strong>Rafine:</strong> Kurutulmuş hindistan cevizinden elde edilir ve arıtılır. Kokusu ve tadı nötrdür, yüksek ısıya daha dayanıklıdır.</li>
</ul>
<h2>Mutfakta kullanımı</h2>
<ul>
<li>Kek, kurabiye ve tatlılarda tereyağı yerine</li>
<li>Sebze sotelerinde</li>
<li>Smoothie ve kahvelerde</li>
<li>Patlamış mısır yaparken</li>
</ul>
<p>Hindistan cevizi yağı doymuş yağ oranı yüksek bir yağdır; bu nedenle beslenmede ölçülü kullanılması önerilir.</p>
<h2>Cilt ve saç bakımında kullanımı</h2>
<ul>
<li>Kuru ciltlerde nemlendirici olarak</li>
<li>Saç uçlarına bakım yağı olarak</li>
<li>Makyaj temizlemede</li>
</ul>
<p>Yağlı veya akneye eğilimli ciltlerde gözenekleri tıkayabileceği için yüze uygulamadan önce küçük bir bölgede deneyin.</p>
<h2>Nasıl saklanır?</h2>
<p>Ağzı kapalı kavanozda, serin ve güneş görmeyen bir yerde saklayın. Katılaşması bozulduğu anlamına gelmez; ılık ortamda yeniden sıvılaşır.</p>
<h2>Sık sorulan sorular</h2>
<h3>Hindistan cevizi yağı katılaşırsa bozulmuş mudur?</h3>
<p>Hayır. 24 °C'nin altında doğal olarak katılaşır.</p>
<h3>Kızartmada kullanılır mı?</h3>
<p>Rafine hindistan cevizi yağı yüksek ısıya daha dayanıklıdır; soğuk sıkım yağ düşük ve orta ısıda pişirmeye daha uygundur.</p>
HTML
			. $note,
		),
	);
}

function reyon_modern_blog_fill( $html ) {
	return preg_replace_callback(
		'/\{(p|post|cat):([a-z0-9]+)\}/',
		function ( $m ) {
			if ( 'cat' === $m[1] ) {
				return esc_url( reyon_modern_cat_url( $m[2] ) );
			}
			$link = get_permalink( (int) $m[2] );
			return $link ? esc_url( $link ) : esc_url( home_url( '/' ) );
		},
		$html
	);
}

/** @return string[] log */
function reyon_modern_apply_blog( $restore = false ) {
	$log = array();
	foreach ( reyon_modern_blog_posts() as $id => $p ) {
		$post = get_post( $id );
		if ( ! $post ) {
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
		wp_update_post( array( 'ID' => $id, 'post_title' => $p['title'], 'post_content' => reyon_modern_blog_fill( $p['html'] ) ) );
		update_post_meta( $id, 'rank_math_title', $p['mt'] );
		update_post_meta( $id, 'rank_math_description', $p['md'] );
		update_post_meta( $id, 'rank_math_focus_keyword', $p['kw'] );
		$log[] = sprintf( '#%d %s', $id, $p['title'] );
	}
	return $log;
}
