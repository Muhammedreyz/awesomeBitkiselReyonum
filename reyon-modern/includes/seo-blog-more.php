<?php
/**
 * Blog, part 2: new Turkish posts for searches the site had no page for, and
 * English / Russian / Arabic versions of the most searched posts (written for
 * each language's own search terms, not word-for-word).
 *
 * Created or updated by the same "Blog yazılarını yenile" tool. Posts are found
 * by slug, so running the tool again updates instead of duplicating.
 * Placeholders as in seo-blog.php; {post:x} takes a post id or a new post's slug,
 * and every link points to the page in the post's own language when one exists.
 */
defined( 'ABSPATH' ) || exit;

/** New Turkish posts: slug => fields ('img' = product whose photo becomes the featured image). */
function reyon_modern_blog_new_posts() {
	return array(
		'kuvvet-macunu-nedir' => array(
			'title' => 'Kuvvet Macunu Nedir? İçinde Neler Var, Nasıl Seçilir? (2026)',
			'mt'    => 'Kuvvet Macunu Nedir? İçeriği ve Nasıl Seçilir',
			'md'    => 'Kuvvet macunu nedir, nereden gelir, içinde hangi bileşenler olur? Etiket okuma, doğru boyu seçme ve kimlerin kullanmaması gerektiği.',
			'kw'    => 'kuvvet macunu',
			'img'   => 789,
			'more'  => array( 925, 'bitkisel-macun-fiyatlari-ve-cesitleri', 1024 ),
			'html'  => <<<'HTML'
<p><strong>Kuvvet macunu</strong>, bal tabanına çeşitli bitki ve baharat ekstraktları katılarak hazırlanan, kaşıkla yenen yoğun kıvamlı macunlara verilen genel addır. "Padişah macunu", "güç macunu" ya da içeriğine göre "epimedyumlu macun" diye de anılır. Bu yazıda kuvvet macununun nereden geldiğini, içinde neler bulunduğunu ve bir ürün seçerken nelere bakmanız gerektiğini anlattık.</p>

<h2>Kuvvet macununun kökeni</h2>
<p>Anadolu'da bal ve baharatla hazırlanan macunların uzun bir geçmişi vardır; Manisa'nın meşhur <strong>Mesir macunu</strong> bunun en bilinen örneğidir. Osmanlı döneminden beri şifa ve dinçlikle ilişkilendirilen bu macun geleneği, bugün "kuvvet macunu" adıyla satılan ürünlere ilham vermiştir. Günümüz macunları geleneksel tariflere ginseng, ginkgo, maka kökü ve epimedyum gibi Asya kökenli bitkilerin ekstraktlarını da ekler.</p>

<h2>İçinde neler olur?</h2>
<ul>
<li><strong>Bal:</strong> Çoğunlukla çam balı veya çiçek balı; ana bileşendir.</li>
<li><strong>Arı ürünleri:</strong> Polen, arı sütü, propolis.</li>
<li><strong>Keçiboynuzu, hurma, pekmez:</strong> Kıvam ve tatlılık için.</li>
<li><strong>Bitki ekstraktları:</strong> Ginseng, ginkgo, maka kökü, epimedyum, zencefil, tarçın, karanfil.</li>
</ul>
<p>Tarif markadan markaya değişir. Aynı adı taşıyan iki macunun içeriği tamamen farklı olabilir; bu yüzden ismine değil etiketine bakın.</p>

<h2>Kuvvet macunu nasıl seçilir?</h2>
<ol>
<li><strong>Etiketi okuyun:</strong> İçerik listesi, üretici adresi, işletme kayıt numarası ve son kullanma tarihi olmalı.</li>
<li><strong>İddialara dikkat:</strong> "İlaç gibi", "mucize", "garantili" diyen ürünler hem mevzuata aykırıdır hem de güven vermez. Bitkisel macunlar gıdadır.</li>
<li><strong>Bal tabanına bakın:</strong> İçerik listesinde ilk sırada bal olmalı; glikoz şurubu ilk sıradaysa macun ağırlıklı olarak şeker şurubudur.</li>
<li><strong>Küçük boyla başlayın:</strong> İlk denemede <a href="{cat:kucuk}">43 g küçük boylar</a> hem ekonomik hem de mantıklıdır.</li>
<li><strong>Düzenli kullanıyorsanız paket alın:</strong> <a href="{cat:paket}">2'li, 4'lü ve 6'lı paketlerde</a> adet başı fiyat düşer.</li>
</ol>

<h2>Reyonumuzdaki kuvvet macunları</h2>
<ul>
<li><a href="{p:789}">Sidra Maximum Power</a>: En çok tercih edilen; çam balı, arı poleni, ginseng ve ginkgo. {price:789}</li>
<li><a href="{p:1174}">Sidra Maximum Power Plus</a>: Serinin Plus formülü. {price:1174}</li>
<li><a href="{p:2088}">Mysem Life Plus+</a>: Mysem'in yeni formülü. {price:2088}</li>
<li><a href="{p:784}">Sidra Mor</a> ve <a href="{p:2114}">Sidra Red</a>: Uygun fiyatlı klasik seri. {price:784}</li>
</ul>

<h2>Kimler kullanmamalı?</h2>
<p>Kalp, tansiyon ve şeker hastaları, hamileler, emziren anneler, 18 yaş altı, bal ve polen alerjisi olanlar ile düzenli ilaç kullananlar doktora danışmadan kullanmamalıdır. Ayrıntılar: <a href="{post:1024}">zararları ve yan etkileri</a>.</p>

<h2>Sık sorulan sorular</h2>
<h3>Kuvvet macunu ile epimedyumlu macun aynı şey mi?</h3>
<p>Epimedyumlu macun, kuvvet macunlarının epimedyum ekstraktı içeren bir türüdür. Her kuvvet macununda epimedyum bulunmaz.</p>
<h3>Mesir macunu kuvvet macunu mudur?</h3>
<p>Mesir macunu geleneksel, baharatlı bir Manisa macunudur. Kuvvet macunları bu geleneğin modern ve farklı tariflerle yapılmış uzantılarıdır.</p>
<h3>Ne zaman yenir?</h3>
<p>Etiketteki öneriye uyun; genellikle bir tatlı kaşığı, 24 saatte bir kez. Rehber: <a href="{post:952}">macun nasıl kullanılır</a>.</p>
HTML
		),

		'mysem-life-macun-nedir' => array(
			'title' => 'Mysem Life Macun Nedir? Mysem Life ve Plus+ Farkı, İçeriği, Fiyatı',
			'mt'    => 'Mysem Life Macun Nedir? Mysem Life ve Plus+ Farkı',
			'md'    => 'Mysem Life macun nedir, içinde neler var? Klasik Mysem Life ile Mysem Life Plus+ arasındaki fark, boyları, paket fiyatları ve kullanım.',
			'kw'    => 'mysem life macun',
			'img'   => 2088,
			'more'  => array( 'bitkisel-macun-fiyatlari-ve-cesitleri', 966, 952 ),
			'html'  => <<<'HTML'
<p><strong>Mysem Life</strong>, Sidra Bitkisel'in Mysem markası altında ürettiği bitkisel karışımlı macun serisidir. Kırmızı tonlu ambalajıyla tanınır ve unisex olarak satılır. Seride iki ürün var: klasik <strong>Mysem Life</strong> ve yeni formül <strong>Mysem Life Plus+</strong>. Bu yazıda ikisinin farkını, içeriklerini ve hangi boyların bulunduğunu topladık.</p>

<h2>Mysem Life (klasik)</h2>
<p>Cam kavanozda, 240 gram olarak satılır. Çam balı ve arı poleni tabanında ginseng ve ginkgo ekstraktı içerir. Uygun fiyatlı olduğu için ilk kez kuvvet macunu deneyenlerin sık tercih ettiği ürünlerden biridir.</p>
<ul>
<li><a href="{p:1355}">Mysem Life 240 g</a>: {price:1355}</li>
<li><a href="{p:788}">Mysem Life 43 g (denemelik)</a>: {price:788}</li>
<li><a href="{p:1547}">Mysem Life 4'lü paket</a>: {price:1547}</li>
</ul>

<h2>Mysem Life Plus+ (yeni formül)</h2>
<p>Kırmızı silindir kutusu ve "Plus" yazısıyla ayırt edilir. Çam balı, arı poleni ve keçiboynuzu tozundan oluşan tabana ginseng ve ginkgo ekstraktları eklenir. 240 gramlık kutunun yanı sıra 12 gramlık tek kullanımlık stick'leri de vardır.</p>
<ul>
<li><a href="{p:2088}">Mysem Life Plus+ 240 g</a>: {price:2088}</li>
<li><a href="{p:2293}">Mysem Life Plus+ 4'lü paket</a>: {price:2293}</li>
<li><a href="{p:2131}">Mysem Life Plus+ stick, 10'lu kutu</a>: {price:2131}</li>
</ul>

<h2>Hangisini seçmeli?</h2>
<ul>
<li><strong>İlk kez deneyecekseniz:</strong> <a href="{p:788}">Mysem Life 43 g</a> ile başlayın.</li>
<li><strong>Uygun fiyat arıyorsanız:</strong> Klasik Mysem Life 240 g.</li>
<li><strong>Yeni formülü isterseniz:</strong> Mysem Life Plus+.</li>
<li><strong>Yanınızda taşımak için:</strong> Plus+ stick kutusu.</li>
<li><strong>Düzenli kullanıyorsanız:</strong> 4'lü veya 6'lı paket; adet başına daha az ödersiniz ve kargo bedavadır.</li>
</ul>

<h2>Nasıl kullanılır?</h2>
<p>Kullanmadan önce karıştırın, bir tatlı kaşığı alın, ihtiyaç duyduğunuz zamandan 30–40 dakika önce tüketin; 24 saatte birden fazla kullanmayın. Alkolle birlikte almayın.</p>

<h2>Kimler kullanmamalı?</h2>
<p>Hamileler, emziren anneler, 18 yaş altı, kalp, tansiyon ve şeker hastaları, bal ve polen alerjisi olanlar ile düzenli ilaç kullananlar. Kadın kullanıcılar için ayrıntılar: <a href="{post:966}">kadınlarda etkisi ve kullanımı</a>.</p>

<h2>Sık sorulan sorular</h2>
<h3>Mysem Life kadınlar için mi?</h3>
<p>Unisex olarak satılır; kadınlar ve erkekler kullanabilir. Hamilelik ve emzirme döneminde kullanılmamalıdır.</p>
<h3>Mysem ile Sidra aynı firma mı?</h3>
<p>Evet, Mysem Sidra Bitkisel'in markasıdır. İki seri farklı tariflerle hazırlanır.</p>
<h3>Orijinal Mysem Life nasıl anlaşılır?</h3>
<p>Etikette üretici bilgisi, işletme kayıt numarası, parti numarası ve son kullanma tarihi olmalıdır. Rehber: <a href="{post:1031}">nerede satılır, orijinali nasıl anlaşılır</a>.</p>
HTML
		),

		'bitkisel-macun-fiyatlari-ve-cesitleri' => array(
			'title' => 'Bitkisel Macun Fiyatları 2026: Sidra ve Mysem Macun Çeşitleri Karşılaştırma',
			'mt'    => 'Bitkisel Macun Fiyatları 2026: Sidra ve Mysem Çeşitleri',
			'md'    => 'Sidra ve Mysem bitkisel macun fiyatları 2026: 240 g, 43 g, stick ve 2/4/6\'lı paket fiyatları tek tabloda. Hangi macun kime uygun?',
			'kw'    => 'macun fiyatları',
			'img'   => 1560,
			'more'  => array( 'kuvvet-macunu-nedir', 'mysem-life-macun-nedir', 1056 ),
			'html'  => <<<'HTML'
<p>Bu sayfada Bitkisel Reyonum'daki <strong>bitkisel macunların güncel fiyatlarını</strong> tek yerde topladık. Fiyatlar sayfa her açıldığında mağazadan canlı olarak okunur, yani gördüğünüz rakam sepette ödeyeceğiniz rakamdır. Altında da hangi macunun kime uygun olduğunu kısaca anlattık.</p>

<h2>240 g macun fiyatları</h2>
<table>
<thead><tr><th>Ürün</th><th>Tekli</th><th>4'lü paket</th><th>6'lı paket</th></tr></thead>
<tbody>
<tr><td><a href="{p:789}">Sidra Maximum Power</a></td><td>{price:789}</td><td>{price:1554}</td><td>{price:1560}</td></tr>
<tr><td><a href="{p:1174}">Sidra Maximum Power Plus</a></td><td>{price:1174}</td><td>{price:1532}</td><td>{price:1538}</td></tr>
<tr><td><a href="{p:2088}">Mysem Life Plus+</a></td><td>{price:2088}</td><td>{price:2293}</td><td>{price:2295}</td></tr>
<tr><td><a href="{p:784}">Sidra Mor</a></td><td>{price:784}</td><td>{price:1517}</td><td>{price:1524}</td></tr>
<tr><td><a href="{p:2114}">Sidra Red</a></td><td>{price:2114}</td><td>{price:1526}</td><td>{price:2284}</td></tr>
<tr><td><a href="{p:1355}">Mysem Life</a></td><td>{price:1355}</td><td>{price:1547}</td><td>{price:2289}</td></tr>
</tbody>
</table>
<p>2'li paketler de mevcut; tüm paketleri <a href="{cat:paket}">avantajlı paketler</a> sayfasında görebilirsiniz.</p>

<h2>43 g küçük boy fiyatları</h2>
<ul>
<li><a href="{p:790}">Sidra Maximum Power 43 g</a>: {price:790}</li>
<li><a href="{p:1354}">Sidra Bitkisel Karışımlı Macun 43 g</a>: {price:1354}</li>
<li><a href="{p:788}">Mysem Life 43 g</a>: {price:788}</li>
</ul>

<h2>Tek kullanımlık stick fiyatları (10'lu kutu)</h2>
<ul>
<li><a href="{p:1505}">Maximum Power stick</a>: {price:1505}</li>
<li><a href="{p:2110}">Maximum Power Plus stick</a>: {price:2110}</li>
<li><a href="{p:1508}">Sidra Red stick</a>: {price:1508}</li>
<li><a href="{p:2131}">Mysem Life Plus+ stick</a>: {price:2131}</li>
</ul>

<h2>Hangi macun kime uygun?</h2>
<ul>
<li><strong>En çok tercih edilen:</strong> Sidra Maximum Power. Reyonumuzun en çok satanı ve en çok yorum alanı.</li>
<li><strong>Yeni formül arayanlar:</strong> Maximum Power Plus veya Mysem Life Plus+.</li>
<li><strong>Bütçe dostu:</strong> Sidra Mor, Sidra Red ve klasik Mysem Life.</li>
<li><strong>İlk deneme:</strong> 43 g küçük boylar.</li>
<li><strong>Yanında taşımak isteyen:</strong> 12 g stick'ler. Ayrıntı: <a href="{post:tek-kullanimlik-stick-macun-nedir}">stick macun nedir</a>.</li>
</ul>

<h2>Daha az ödemenin 3 yolu</h2>
<ol>
<li><strong>Paket alın:</strong> 4'lü ve 6'lı paketlerde adet başı fiyat belirgin şekilde düşer.</li>
<li><strong>1.000 ₺ eşiğini geçin:</strong> Bu tutar ve üzerindeki siparişlerde kargo ücretsizdir.</li>
<li><strong>Kuponları kullanın:</strong> İlk siparişe ve o aya özel kuponlar sepette otomatik görünür.</li>
</ol>

<h2>Sık sorulan sorular</h2>
<h3>Fiyatlara KDV dahil mi?</h3>
<p>Evet, gösterilen fiyatlar KDV dahildir.</p>
<h3>Kapıda ödeme ücretli mi?</h3>
<p>Kapıda ödemede kargo firmasının tahsilat hizmet bedeli ödeme adımında açıkça gösterilir.</p>
<h3>Fiyatlar neden sitelere göre farklı?</h3>
<p>Satıcıların kargo, paket ve kampanya politikaları farklıdır. Çok düşük fiyatlı ürünlerde eski stok ya da taklit riskine dikkat edin.</p>
HTML
		),

		'tek-kullanimlik-stick-macun-nedir' => array(
			'title' => 'Stick Macun Nedir? Tek Kullanımlık Macun Nasıl Kullanılır, Kavanozdan Farkı',
			'mt'    => 'Stick Macun Nedir? Tek Kullanımlık Macun Rehberi',
			'md'    => 'Tek kullanımlık stick macun nedir, kavanozdan farkı ne, nasıl kullanılır ve saklanır? Maximum Power, Plus, Red ve Mysem Plus+ stick fiyatları.',
			'kw'    => 'stick macun',
			'img'   => 2110,
			'more'  => array( 952, 'bitkisel-macun-fiyatlari-ve-cesitleri', 1056 ),
			'html'  => <<<'HTML'
<p><strong>Stick macun</strong>, bitkisel karışımlı macunun tek seferlik miktarda, ince uzun saşe paketlere doldurulmuş hâlidir. Kavanoz açmanız ya da kaşık kullanmanız gerekmez; cebinizde, çantanızda ya da seyahatte rahatça taşınır. Bu yazıda stick macunun kavanozdan farkını, nasıl kullanıldığını ve hangi çeşitlerin bulunduğunu anlattık.</p>

<h2>Kavanozdan farkı ne?</h2>
<table>
<thead><tr><th></th><th>Stick (12 g)</th><th>Kavanoz (240 g)</th></tr></thead>
<tbody>
<tr><td>Miktar</td><td>Tek kullanımlık, ölçülü</td><td>Yaklaşık 16 kullanımlık</td></tr>
<tr><td>Taşıma</td><td>Cepte, çantada</td><td>Evde kullanım</td></tr>
<tr><td>Kaşık</td><td>Gerekmez</td><td>Gerekir</td></tr>
<tr><td>Hijyen</td><td>Her stick ayrı kapalı</td><td>Kavanoz açılıp kapanır</td></tr>
<tr><td>Adet fiyatı</td><td>Biraz daha yüksek</td><td>Daha ekonomik</td></tr>
</tbody>
</table>
<p>İçerik olarak stick, aynı serinin kavanozuyla aynı karışımdır; fark sadece paketlemededir.</p>

<h2>Nasıl kullanılır?</h2>
<ol>
<li>Stick'in üst kısmındaki çentikten yırtarak açın.</li>
<li>İçindeki macunu doğrudan ağzınıza sıkın; ardından bir bardak su için.</li>
<li>İhtiyaç duyduğunuz zamandan 30–40 dakika önce kullanın.</li>
<li>Bir stick tek kullanımlıktır; açtığınız stick'i saklamayın.</li>
<li>24 saat içinde birden fazla kullanmayın.</li>
</ol>

<h2>Nasıl saklanır?</h2>
<p>Serin ve kuru bir yerde, doğrudan güneş almayacak şekilde saklayın. Kışın macun koyulaşırsa stick'i birkaç dakika avucunuzda tutmanız yeterlidir. Sıcak arabada ya da güneş altında bırakmayın.</p>

<h2>Stick çeşitleri ve fiyatları</h2>
<ul>
<li><a href="{p:1505}">Sidra Maximum Power stick, 10'lu kutu</a>: {price:1505}</li>
<li><a href="{p:2110}">Sidra Maximum Power Plus stick, 10'lu kutu</a>: {price:2110}</li>
<li><a href="{p:1508}">Sidra Red stick, 10'lu kutu</a>: {price:1508}</li>
<li><a href="{p:2131}">Mysem Life Plus+ stick, 10'lu kutu</a>: {price:2131}</li>
</ul>
<p>Tek stick'ler de var: Maximum Power {price:2057}, Plus {price:2106}, Red {price:2120}. Tek stick'ler başka bir ürünle birlikte siparişe eklenir; ürün sayfasında ve sepette "Birlikte ekle" olarak görünür.</p>

<h2>Kimler kullanmamalı?</h2>
<p>Kalp, tansiyon ve şeker hastaları, hamileler, emziren anneler, 18 yaş altı, bal ve polen alerjisi olanlar ile düzenli ilaç kullananlar doktora danışmadan kullanmamalıdır.</p>

<h2>Sık sorulan sorular</h2>
<h3>Bir kutuda kaç stick var?</h3>
<p>10 adet 12 gramlık stick, toplam 120 gram.</p>
<h3>Tek stick sipariş edebilir miyim?</h3>
<p>Tek stick yalnızca başka bir ürünle birlikte alınabilir. Tek başına sipariş için 10'lu kutuyu seçin.</p>
<h3>Uçakta taşınır mı?</h3>
<p>12 gramlık stick'ler küçük miktardadır; kabin kurallarındaki sıvı ve jel sınırları için havayolunuzun güncel kurallarını kontrol edin.</p>
HTML
		),
	);
}

/** Other-language versions: source (post id) => lang => fields. */
function reyon_modern_blog_intl() {
	return array(
		925  => array(
			'en' => array(
				'slug'  => 'what-is-epimedium-paste',
				'title' => 'What Is Epimedium Paste? Ingredients, Uses and What Science Says',
				'mt'    => 'What Is Epimedium (Horny Goat Weed) Paste?',
				'md'    => 'What epimedium paste is, what is usually in it, what it is claimed to do and what research actually shows. Safe use, who should avoid it, FAQ.',
				'kw'    => 'epimedium paste',
				'html'  => <<<'HTML'
<p><strong>Epimedium paste</strong> is a thick, spoonable paste made from a honey base mixed with extract of the epimedium plant and other herbs. In Turkey it is often called "kuvvet macunu" (strength paste). This guide explains what epimedium is, what these pastes usually contain, what the evidence says and who should not use them.</p>
<h2>What is epimedium?</h2>
<p>Epimedium is a perennial plant from East Asia and the Mediterranean, known in English as <strong>horny goat weed</strong>. Its leaves contain a flavonoid called <strong>icariin</strong>, the compound most studied by researchers. Pastes contain an extract of the leaves, not the plant itself.</p>
<h2>What is in the paste?</h2>
<ul><li><strong>Honey</strong> (often pine honey) as the base</li><li><strong>Bee pollen</strong> and other bee products</li><li><strong>Carob powder</strong> for texture and natural sweetness</li><li>Herbal extracts such as <strong>ginseng, ginkgo, maca, ginger</strong></li></ul>
<p>Recipes vary by brand, so always read the label. The full ingredient list of every product we sell is on its page; for example <a href="{p:789}">Sidra Maximum Power 240 g</a> is made with pine honey, bee pollen, carob powder, ginseng and ginkgo extract.</p>
<h2>What is it used for, and what does the science say?</h2>
<p>Epimedium has a long traditional reputation in East Asia linked to vitality. Most research on icariin, however, has been done in the laboratory and on animals; good-quality studies in people are few. A honey paste should therefore be seen as a <strong>nourishing herbal food</strong>, not as a treatment. Sellers who promise cures or compare it to medicine are not being honest. If you have a persistent health complaint, see a doctor.</p>
<h2>How to use</h2>
<p>Stir the jar, take <strong>one teaspoon</strong> about 30–40 minutes before you need it, and do not use it more than <strong>once in 24 hours</strong>. Do not combine it with alcohol. See our <a href="{post:952}">how-to-use guide</a>.</p>
<h2>Who should not use it</h2>
<ul><li>People with heart disease, high blood pressure or diabetes</li><li>Pregnant or breastfeeding women and anyone under 18</li><li>People taking blood thinners, blood pressure medicine or erectile dysfunction drugs</li><li>Anyone allergic to honey, pollen or bee products</li></ul>
<p>More: <a href="{post:1024}">side effects and who should avoid it</a>.</p>
<h2>FAQ</h2>
<h3>Is epimedium paste a medicine?</h3><p>No. It is a herbal food product and does not replace any medicine.</p>
<h3>Can women use it?</h3><p>Most products are unisex, but it must not be used during pregnancy or breastfeeding. See <a href="{post:966}">epimedium paste for women</a>.</p>
<h3>Which size should I start with?</h3><p>Try a <a href="{cat:kucuk}">43 g small jar</a> first; regular users save with <a href="{cat:paket}">value packs</a>.</p>
HTML
			),
			'ru' => array(
				'slug'  => 'chto-takoe-pasta-s-epimediumom',
				'title' => 'Эпимедиумная паста: что это, состав, применение и мнение науки',
				'mt'    => 'Эпимедиумная паста: что это и как действует',
				'md'    => 'Что такое эпимедиумная паста (паста с эпимедиумом), из чего она состоит, что о ней говорят исследования, как употреблять и кому нельзя.',
				'kw'    => 'эпимедиумная паста',
				'html'  => <<<'HTML'
<p><strong>Эпимедиумная паста</strong> (турецкая «kuvvet macunu») — густая паста на основе мёда с экстрактом растения эпимедиум и других трав. В этой статье: что такое эпимедиум, что обычно входит в состав пасты, что известно науке и кому её употреблять не стоит.</p>
<h2>Что такое эпимедиум?</h2>
<p>Эпимедиум (горянка) — многолетнее растение, распространённое в Восточной Азии и Средиземноморье. В его листьях содержится флавоноид <strong>икариин</strong> — именно его чаще всего изучают учёные. В пастах используется экстракт листьев.</p>
<h2>Состав пасты</h2>
<ul><li><strong>Мёд</strong> (часто сосновый) — основа</li><li><strong>Пчелиная пыльца</strong> и другие продукты пчеловодства</li><li><strong>Порошок рожкового дерева</strong> — для густоты и естественной сладости</li><li>Экстракты <strong>женьшеня, гинкго, маки, имбиря</strong></li></ul>
<p>Рецептура зависит от производителя, поэтому всегда читайте этикетку. Полный состав каждого товара указан на его странице, например <a href="{p:789}">Sidra Maximum Power 240 г</a>: сосновый мёд, пчелиная пыльца, рожковое дерево, экстракты женьшеня и гинкго.</p>
<h2>Для чего её употребляют и что говорит наука?</h2>
<p>В традиционной восточной практике эпимедиум связывают с бодростью и жизненной энергией. Однако большинство исследований икариина проведено в лаборатории и на животных; качественных исследований на людях мало. Поэтому пасту стоит рассматривать как <strong>питательный растительный продукт</strong>, а не лекарство. Если у вас есть постоянные жалобы на здоровье, обратитесь к врачу.</p>
<h2>Как употреблять</h2>
<p>Перемешайте пасту, возьмите <strong>одну чайную ложку</strong> за 30–40 минут до нужного момента; не чаще <strong>одного раза в 24 часа</strong>. Не сочетайте с алкоголем. Подробнее: <a href="{post:952}">как употреблять пасту</a>.</p>
<h2>Кому нельзя</h2>
<ul><li>Людям с заболеваниями сердца, гипертонией, диабетом</li><li>Беременным, кормящим и лицам младше 18 лет</li><li>Принимающим препараты для разжижения крови, от давления или для потенции</li><li>При аллергии на мёд, пыльцу и продукты пчеловодства</li></ul>
<p>Подробнее о <a href="{post:1024}">вреде и побочных эффектах</a>.</p>
<h2>Частые вопросы</h2>
<h3>Это лекарство?</h3><p>Нет. Это растительный пищевой продукт, он не заменяет лекарства.</p>
<h3>Могут ли её употреблять женщины?</h3><p>Большинство паст универсальны, но во время беременности и кормления их употреблять нельзя. См. <a href="{post:966}">эпимедиумная паста для женщин</a>.</p>
<h3>С какого объёма начать?</h3><p>Начните с <a href="{cat:kucuk}">маленькой банки 43 г</a>; при регулярном употреблении выгоднее <a href="{cat:paket}">наборы</a>.</p>
HTML
			),
			'ar' => array(
				'slug'  => 'maajoun-epimedium-ma-huwa',
				'title' => 'ما هو معجون الإبيميديوم؟ مكوناته واستخداماته وماذا يقول العلم',
				'mt'    => 'ما هو معجون الإبيميديوم؟ المكونات والاستخدام',
				'md'    => 'ما هو معجون الإبيميديوم (عشبة العنزة)، ما مكوناته، ماذا تقول الأبحاث، طريقة الاستخدام ومن يجب ألا يستخدمه.',
				'kw'    => 'معجون الإبيميديوم',
				'html'  => <<<'HTML'
<p><strong>معجون الإبيميديوم</strong> معجون كثيف أساسه العسل، تُضاف إليه خلاصة نبات الإبيميديوم وأعشاب أخرى، ويُعرف في تركيا باسم «معجون القوة». نشرح هنا ما هو الإبيميديوم، وما الذي يحتويه المعجون عادةً، وماذا تقول الأبحاث، ومن يجب أن يتجنبه.</p>
<h2>ما هو الإبيميديوم؟</h2>
<p>الإبيميديوم نبات معمّر ينمو في شرق آسيا وحوض المتوسط، ويُعرف بالإنجليزية باسم «عشبة العنزة». تحتوي أوراقه على مركّب يسمى <strong>الإيكاريين</strong>، وهو الأكثر دراسة. تُستخدم في المعاجين خلاصة الأوراق.</p>
<h2>مكونات المعجون</h2>
<ul><li><strong>العسل</strong> (غالباً عسل الصنوبر) كأساس</li><li><strong>حبوب لقاح النحل</strong> ومنتجات النحل الأخرى</li><li><strong>مسحوق الخروب</strong> للقوام والحلاوة الطبيعية</li><li>خلاصات <strong>الجنسنج والجنكة والماكا والزنجبيل</strong></li></ul>
<p>تختلف الوصفة من منتج لآخر، لذا اقرأ الملصق دائماً. القائمة الكاملة لمكونات كل منتج موجودة في صفحته، مثل <a href="{p:789}">Sidra Maximum Power 240 غ</a>.</p>
<h2>لماذا يُستخدم وماذا يقول العلم؟</h2>
<p>ارتبط الإبيميديوم في الممارسات التقليدية بشرق آسيا بالحيوية والنشاط، لكن معظم أبحاث الإيكاريين أُجريت في المختبر وعلى الحيوانات، والدراسات الجيدة على البشر قليلة. لذلك يُعدّ المعجون <strong>غذاءً عشبياً مغذياً</strong> وليس علاجاً. إذا كانت لديك شكوى صحية مستمرة فراجع الطبيب.</p>
<h2>طريقة الاستخدام</h2>
<p>حرّك المعجون جيداً، وتناول <strong>ملعقة صغيرة واحدة</strong> قبل 30–40 دقيقة من الوقت المطلوب، ولا تستخدمه أكثر من <strong>مرة واحدة كل 24 ساعة</strong>، ولا تجمعه مع الكحول. التفاصيل في <a href="{post:952}">دليل الاستخدام</a>.</p>
<h2>من يجب ألا يستخدمه</h2>
<ul><li>مرضى القلب وارتفاع ضغط الدم والسكري</li><li>الحوامل والمرضعات ومن هم دون 18 عاماً</li><li>من يتناولون مميعات الدم أو أدوية الضغط أو أدوية الانتصاب</li><li>من لديهم حساسية من العسل أو حبوب اللقاح</li></ul>
<p>المزيد عن <a href="{post:1024}">الأضرار والآثار الجانبية</a>.</p>
<h2>أسئلة شائعة</h2>
<h3>هل هو دواء؟</h3><p>لا، هو منتج غذائي عشبي ولا يحل محل أي دواء.</p>
<h3>هل يمكن للنساء استخدامه؟</h3><p>معظم المنتجات للجنسين، لكن لا يُستخدم أثناء الحمل والرضاعة. انظر <a href="{post:966}">معجون الإبيميديوم للنساء</a>.</p>
<h3>بأي حجم أبدأ؟</h3><p>ابدأ بـ<a href="{cat:kucuk}">العلبة الصغيرة 43 غ</a>، ومن يستخدمه بانتظام يوفّر مع <a href="{cat:paket}">العبوات المتعددة</a>.</p>
HTML
			),
		),

		1024 => array(
			'en' => array(
				'slug'  => 'epimedium-paste-side-effects',
				'title' => 'Epimedium Paste Side Effects, Interactions and Who Should Avoid It',
				'mt'    => 'Epimedium Paste Side Effects and Who Should Avoid It',
				'md'    => 'Possible side effects of epimedium (horny goat weed) paste, important drug interactions, who should not use it and what to do if you react.',
				'kw'    => 'epimedium paste side effects',
				'html'  => <<<'HTML'
<p>Herbal does not mean harmless for everyone. Problems with <strong>epimedium paste</strong> usually come from the wrong person using it, using too much, or combining it with medicines. Here are the reported side effects, key interactions and who should stay away.</p>
<h2>Reported side effects</h2>
<ul><li>Headache, dizziness</li><li>Facial flushing, feeling hot</li><li>Palpitations, faster heartbeat</li><li>Dry mouth, thirst</li><li>Nausea, heartburn</li><li>Sleeplessness, restlessness</li><li>Allergic reactions to honey, pollen or bee products (itching, rash, breathing difficulty)</li></ul>
<p><strong>What to do:</strong> stop using it and drink water. For chest pain, shortness of breath, severe palpitations or swelling of the face or lips, call emergency services immediately.</p>
<h2>Important interactions</h2>
<ul><li><strong>Blood pressure medicines:</strong> may cause blood pressure to drop or fluctuate.</li><li><strong>Blood thinners</strong> (warfarin, aspirin): may raise bleeding risk; stop at least two weeks before surgery.</li><li><strong>Erectile dysfunction drugs and nitrates:</strong> do not combine without a doctor's advice.</li><li><strong>Hormone treatments:</strong> icariin's hormone-like effects are being studied; do not combine.</li></ul>
<h2>Who should not use it</h2>
<ul><li>People with heart disease, arrhythmia or high blood pressure</li><li>People with diabetes (the base is honey)</li><li>Pregnant or breastfeeding women; anyone under 18</li><li>People with hormone-sensitive conditions or bleeding disorders</li><li>Anyone allergic to honey, pollen or bee products</li><li>Anyone on regular medication, unless a doctor agrees</li></ul>
<h2>Using it more safely</h2>
<ol><li>Never exceed the label: usually <strong>one teaspoon, at most once in 24 hours</strong>.</li><li>Start small with a <a href="{cat:kucuk}">43 g jar</a>.</li><li>Do not mix with alcohol.</li><li>Choose products with a full ingredient list and producer details, such as <a href="{p:789}">Sidra Maximum Power</a>.</li></ol>
<h2>FAQ</h2><h3>Can people with high blood pressure use it?</h3><p>Not recommended. Ask your doctor if you take blood pressure medicine.</p><h3>It gave me a headache. What now?</h3><p>Stop, drink water and rest. If it continues or comes back, see a doctor.</p>
HTML
			),
			'ru' => array(
				'slug'  => 'epimedium-pasta-vred-i-pobochnye-effekty',
				'title' => 'Эпимедиумная паста: вред, побочные эффекты и кому нельзя',
				'mt'    => 'Эпимедиумная паста: вред и побочные эффекты',
				'md'    => 'Возможный вред эпимедиумной пасты: побочные эффекты, взаимодействие с лекарствами, кому нельзя её употреблять и что делать при реакции.',
				'kw'    => 'эпимедиумная паста вред',
				'html'  => <<<'HTML'
<p>Растительный продукт не значит безвредный для всех. <strong>Вред эпимедиумной пасты</strong> чаще всего проявляется, когда её употребляет человек с противопоказаниями, превышает дозу или сочетает с лекарствами. Ниже — известные побочные эффекты, важные взаимодействия и противопоказания.</p>
<h2>Возможные побочные эффекты</h2>
<ul><li>Головная боль, головокружение</li><li>Покраснение лица, ощущение жара</li><li>Учащённое сердцебиение</li><li>Сухость во рту, жажда</li><li>Тошнота, изжога</li><li>Бессонница, беспокойство</li><li>Аллергия на мёд, пыльцу и продукты пчеловодства (зуд, сыпь, затруднённое дыхание)</li></ul>
<p><strong>Что делать:</strong> прекратите приём и пейте воду. При боли в груди, одышке, сильном сердцебиении, отёке лица или губ сразу вызывайте скорую помощь.</p>
<h2>Взаимодействие с лекарствами</h2>
<ul><li><strong>Препараты от давления:</strong> возможно чрезмерное снижение или скачки давления.</li><li><strong>Препараты для разжижения крови:</strong> может повышаться риск кровотечения; прекратите приём минимум за две недели до операции.</li><li><strong>Препараты для потенции и нитраты:</strong> не сочетайте без консультации врача.</li><li><strong>Гормональная терапия:</strong> не сочетайте.</li></ul>
<h2>Кому нельзя</h2>
<ul><li>При болезнях сердца, аритмии, гипертонии</li><li>При диабете (основа пасты — мёд)</li><li>Беременным, кормящим, лицам младше 18 лет</li><li>При гормонозависимых заболеваниях и нарушениях свёртываемости крови</li><li>При аллергии на мёд и пыльцу</li><li>Если вы регулярно принимаете лекарства — только после консультации с врачом</li></ul>
<h2>Как снизить риски</h2>
<ol><li>Не превышайте дозу: обычно <strong>одна чайная ложка не чаще раза в 24 часа</strong>.</li><li>Для начала выберите <a href="{cat:kucuk}">банку 43 г</a>.</li><li>Не сочетайте с алкоголем.</li><li>Выбирайте продукты с полным составом и данными производителя, например <a href="{p:789}">Sidra Maximum Power</a>.</li></ol>
<h2>Частые вопросы</h2><h3>Можно ли при гипертонии?</h3><p>Не рекомендуется. Если вы принимаете препараты от давления, посоветуйтесь с врачом.</p><h3>Болит голова после пасты — что делать?</h3><p>Прекратите приём, выпейте воды и отдохните. Если боль повторяется, обратитесь к врачу.</p>
HTML
			),
			'ar' => array(
				'slug'  => 'adrar-maajoun-epimedium',
				'title' => 'أضرار معجون الإبيميديوم وآثاره الجانبية ومن لا يجب أن يستخدمه',
				'mt'    => 'أضرار معجون الإبيميديوم وآثاره الجانبية',
				'md'    => 'الآثار الجانبية المحتملة لمعجون الإبيميديوم، تداخلاته مع الأدوية، من يجب ألا يستخدمه وماذا تفعل عند ظهور أعراض.',
				'kw'    => 'أضرار معجون الإبيميديوم',
				'html'  => <<<'HTML'
<p>كون المنتج عشبياً لا يعني أنه آمن للجميع. تظهر <strong>أضرار معجون الإبيميديوم</strong> غالباً عند استخدامه من قِبل شخص لديه موانع، أو بكمية زائدة، أو مع أدوية أخرى.</p>
<h2>الآثار الجانبية المحتملة</h2>
<ul><li>صداع ودوخة</li><li>احمرار الوجه والشعور بالحرارة</li><li>خفقان وتسارع النبض</li><li>جفاف الفم والعطش</li><li>غثيان وحرقة في المعدة</li><li>أرق وقلق</li><li>حساسية من العسل أو حبوب اللقاح (حكة، طفح، صعوبة في التنفس)</li></ul>
<p><strong>ماذا تفعل؟</strong> توقف عن الاستخدام واشرب الماء. عند ألم الصدر أو ضيق التنفس أو الخفقان الشديد أو تورم الوجه اتصل بالإسعاف فوراً.</p>
<h2>التداخلات الدوائية</h2>
<ul><li><strong>أدوية الضغط:</strong> قد يحدث هبوط أو تذبذب في الضغط.</li><li><strong>مميعات الدم:</strong> قد يزيد خطر النزيف؛ توقف عنه قبل أي عملية بأسبوعين على الأقل.</li><li><strong>أدوية الانتصاب والنترات:</strong> لا تجمعها دون استشارة الطبيب.</li><li><strong>العلاجات الهرمونية:</strong> لا تجمعها.</li></ul>
<h2>من يجب ألا يستخدمه</h2>
<ul><li>مرضى القلب واضطراب النظم وارتفاع الضغط</li><li>مرضى السكري (أساس المعجون العسل)</li><li>الحوامل والمرضعات ومن هم دون 18 عاماً</li><li>أصحاب الحالات الحساسة للهرمونات واضطرابات النزف</li><li>من لديهم حساسية من العسل أو حبوب اللقاح</li></ul>
<h2>للاستخدام بأمان</h2>
<ol><li>لا تتجاوز الكمية: <strong>ملعقة صغيرة، مرة واحدة كل 24 ساعة</strong> كحد أقصى.</li><li>ابدأ بـ<a href="{cat:kucuk}">علبة 43 غ</a>.</li><li>لا تجمعه مع الكحول.</li><li>اختر منتجات واضحة المكونات مثل <a href="{p:789}">Sidra Maximum Power</a>.</li></ol>
HTML
			),
		),

		952  => array(
			'en' => array(
				'slug'  => 'how-to-use-epimedium-paste',
				'title' => 'How to Use Epimedium Paste: When, How Much and How to Store It',
				'mt'    => 'How to Use Epimedium Paste: Step-by-Step Guide',
				'md'    => 'How to use epimedium paste: how much to take, how long before, with water or not, how to store it. Jar, 43 g and single-use stick explained.',
				'kw'    => 'how to use epimedium paste',
				'html'  => <<<'HTML'
<p>Using it correctly decides both what you get from a herbal paste and how likely you are to have side effects. Here is <strong>how to use epimedium paste</strong>, step by step.</p>
<h2>Step by step</h2>
<ol><li><strong>Stir:</strong> ingredients in a honey paste can separate; stir the jar with a clean, dry spoon.</li><li><strong>Amount:</strong> <strong>one teaspoon</strong> is enough. More does not work better; it raises the risk of side effects.</li><li><strong>Timing:</strong> labels usually suggest taking it <strong>30–40 minutes</strong> before you need it.</li><li><strong>How:</strong> eat it straight from the spoon and drink a glass of water. Do not stir it into hot drinks.</li><li><strong>Limit:</strong> <strong>no more than once in 24 hours</strong>, and never with alcohol.</li></ol>
<h2>Jar, small jar or stick?</h2>
<ul><li><strong>240 g jar:</strong> for occasional use at home, e.g. <a href="{p:789}">Sidra Maximum Power 240 g</a>.</li><li><strong>43 g jar:</strong> to try it first or for travel, e.g. <a href="{p:790}">Maximum Power 43 g</a>.</li><li><strong>12 g stick:</strong> single-use, no spoon needed, e.g. <a href="{p:1505}">box of 10 sticks</a>.</li></ul>
<h2>Storage</h2>
<ul><li>Keep it cool, dry and out of direct sun, with the lid tightly closed.</li><li><strong>Do not refrigerate</strong>: honey hardens and crystallises in the cold.</li><li>Never put a wet spoon in the jar.</li><li>Keep out of reach of children.</li></ul>
<p>Crystallised honey is normal and does not mean the paste has gone off. Stand the closed jar in warm (not hot) water for a few minutes and stir. Do not eat it if it smells sour, foams or shows mould.</p>
<h2>Who should not use it</h2>
<p>People with heart disease, high blood pressure or diabetes, pregnant or breastfeeding women, anyone under 18 and anyone on regular medication without a doctor's approval. See <a href="{post:1024}">side effects and who should avoid it</a>.</p>
HTML
			),
			'ru' => array(
				'slug'  => 'kak-upotreblyat-pastu-s-epimediumom',
				'title' => 'Как употреблять эпимедиумную пасту: когда, сколько и как хранить',
				'mt'    => 'Как употреблять эпимедиумную пасту: инструкция',
				'md'    => 'Как употреблять пасту с эпимедиумом: сколько брать, за сколько минут, запивать ли водой, как хранить. Банка, 43 г и одноразовые стики.',
				'kw'    => 'как употреблять эпимедиумную пасту',
				'html'  => <<<'HTML'
<p>От правильного употребления зависит и результат, и риск побочных эффектов. Вот пошаговая инструкция, <strong>как употреблять эпимедиумную пасту</strong>.</p>
<h2>Пошагово</h2>
<ol><li><strong>Перемешайте:</strong> компоненты медовой пасты со временем расслаиваются; перемешайте сухой чистой ложкой.</li><li><strong>Количество:</strong> достаточно <strong>одной чайной ложки</strong>. Больше — не эффективнее, но повышает риск побочных эффектов.</li><li><strong>Время:</strong> обычно рекомендуют за <strong>30–40 минут</strong> до нужного момента.</li><li><strong>Как:</strong> съешьте с ложки и запейте стаканом воды. Не добавляйте в горячие напитки.</li><li><strong>Ограничение:</strong> <strong>не чаще раза в 24 часа</strong> и никогда с алкоголем.</li></ol>
<h2>Банка, маленькая банка или стик?</h2>
<ul><li><strong>Банка 240 г</strong> — для употребления дома, например <a href="{p:789}">Sidra Maximum Power 240 г</a>.</li><li><strong>Банка 43 г</strong> — чтобы попробовать или взять в дорогу: <a href="{p:790}">Maximum Power 43 г</a>.</li><li><strong>Стик 12 г</strong> — одноразовый, без ложки: <a href="{p:1505}">коробка из 10 стиков</a>.</li></ul>
<h2>Хранение</h2>
<ul><li>В прохладном сухом месте без прямого солнца, крышка плотно закрыта.</li><li><strong>Не храните в холодильнике</strong>: мёд густеет и кристаллизуется.</li><li>Не опускайте в банку мокрую ложку.</li><li>Храните в недоступном для детей месте.</li></ul>
<p>Засахаривание мёда — нормальное явление. Поставьте закрытую банку на несколько минут в тёплую (не горячую) воду и перемешайте. Если появился кислый запах, пена или плесень — не употребляйте.</p>
<h2>Кому нельзя</h2>
<p>При болезнях сердца, гипертонии и диабете, беременным, кормящим, лицам до 18 лет и тем, кто регулярно принимает лекарства, без согласия врача. Подробнее: <a href="{post:1024}">вред и побочные эффекты</a>.</p>
HTML
			),
			'ar' => array(
				'slug'  => 'tariqat-istikhdam-maajoun-epimedium',
				'title' => 'طريقة استخدام معجون الإبيميديوم: متى وكم وكيف يُحفظ',
				'mt'    => 'طريقة استخدام معجون الإبيميديوم خطوة بخطوة',
				'md'    => 'طريقة استخدام معجون الإبيميديوم: الكمية، قبل كم دقيقة، مع الماء أم لا، وطريقة الحفظ. العلبة الكبيرة والصغيرة والأعواد.',
				'kw'    => 'طريقة استخدام معجون الإبيميديوم',
				'html'  => <<<'HTML'
<p>الاستخدام الصحيح يحدد ما تحصل عليه من المعجون ومدى خطر الآثار الجانبية. إليك <strong>طريقة استخدام معجون الإبيميديوم</strong> خطوة بخطوة.</p>
<h2>خطوة بخطوة</h2>
<ol><li><strong>التحريك:</strong> قد تنفصل مكونات المعجون مع الوقت؛ حرّكه بملعقة نظيفة وجافة.</li><li><strong>الكمية:</strong> <strong>ملعقة صغيرة واحدة</strong> تكفي، والزيادة ترفع خطر الآثار الجانبية.</li><li><strong>التوقيت:</strong> يُنصح عادةً بتناوله قبل <strong>30–40 دقيقة</strong> من الوقت المطلوب.</li><li><strong>الطريقة:</strong> يؤكل من الملعقة مباشرة مع كوب ماء، ولا يُضاف إلى المشروبات الساخنة.</li><li><strong>الحد:</strong> <strong>مرة واحدة كل 24 ساعة</strong> كحد أقصى، ولا يُجمع مع الكحول.</li></ol>
<h2>علبة كبيرة أم صغيرة أم عود؟</h2>
<ul><li><strong>علبة 240 غ</strong> للاستخدام في المنزل، مثل <a href="{p:789}">Sidra Maximum Power 240 غ</a>.</li><li><strong>علبة 43 غ</strong> للتجربة أو السفر: <a href="{p:790}">Maximum Power 43 غ</a>.</li><li><strong>عود 12 غ</strong> للاستخدام مرة واحدة دون ملعقة: <a href="{p:1505}">علبة 10 أعواد</a>.</li></ul>
<h2>الحفظ</h2>
<ul><li>في مكان بارد وجاف بعيداً عن الشمس مع إحكام الغطاء.</li><li><strong>لا تضعه في الثلاجة</strong>، فالعسل يتصلب ويتبلور.</li><li>لا تُدخل ملعقة مبللة في العلبة.</li><li>يُحفظ بعيداً عن متناول الأطفال.</li></ul>
<p>تبلور العسل أمر طبيعي؛ ضع العلبة المغلقة في ماء دافئ (غير ساخن) لبضع دقائق ثم حرّكها. لا تتناوله إذا ظهرت رائحة حامضة أو رغوة أو عفن.</p>
<h2>من يجب ألا يستخدمه</h2>
<p>مرضى القلب والضغط والسكري، الحوامل والمرضعات، من هم دون 18 عاماً، ومن يتناول أدوية بانتظام دون موافقة الطبيب. انظر <a href="{post:1024}">الأضرار والآثار الجانبية</a>.</p>
HTML
			),
		),

		966  => array(
			'en' => array(
				'slug'  => 'epimedium-paste-for-women',
				'title' => 'Epimedium Paste for Women: Can Women Use It Safely?',
				'mt'    => 'Epimedium Paste for Women: Safety and Use',
				'md'    => 'Can women use epimedium paste? What is known about its effects in women, and when to avoid it: pregnancy, breastfeeding, hormone treatment, menopause.',
				'kw'    => 'epimedium paste for women',
				'html'  => <<<'HTML'
<p>Strength pastes are often linked with men, yet "<strong>epimedium paste for women</strong>" is one of the most searched questions on the topic, and most products are sold as unisex. Here is what is known and when women should not use it.</p>
<h2>Can women use it?</h2>
<p>Healthy adult women who are not pregnant or breastfeeding can generally use these herbal pastes within the label's amount. The answer changes with health conditions and medicines, so read the warnings below.</p>
<h2>What is known about its effects in women</h2>
<ul><li><strong>Traditional use:</strong> in East Asia epimedium is associated with vitality for both women and men.</li><li><strong>Research:</strong> icariin's hormone-like (phyto-oestrogen-like) and bone effects are being studied in laboratories and animals; reliable clinical studies in women are very limited.</li><li><strong>Bottom line:</strong> claims such as "boosts women's desire" or "balances hormones" are not supported by good evidence.</li></ul>
<h2>When not to use it</h2>
<ul><li><strong>Pregnancy and breastfeeding</strong>: safety is unknown, do not use.</li><li><strong>Trying to conceive or IVF:</strong> ask your doctor first.</li><li><strong>Hormone-sensitive conditions</strong> (history of breast, uterine or ovarian disease, endometriosis, fibroids): do not use.</li><li><strong>Contraceptive pill or hormone therapy:</strong> ask your doctor first.</li></ul>
<h2>Menopause</h2>
<p>Icariin's effects on bone and hormones in menopause are a research topic, but the evidence is not strong enough to recommend it as a treatment. Speak to a gynaecologist about menopause symptoms.</p>
<h2>Which product?</h2>
<p>Women often choose <a href="{p:2088}">Mysem Life Plus+</a> or classic <a href="{p:1355}">Mysem Life</a>; to try one first, pick <a href="{p:788}">Mysem Life 43 g</a>. Safety details: <a href="{post:1024}">side effects</a>.</p>
HTML
			),
			'ru' => array(
				'slug'  => 'epimedium-pasta-dlya-zhenshchin',
				'title' => 'Эпимедиумная паста для женщин: можно ли и когда нельзя',
				'mt'    => 'Эпимедиумная паста для женщин: польза и риски',
				'md'    => 'Можно ли женщинам эпимедиумную пасту? Что известно о её действии и когда её нельзя употреблять: беременность, кормление, гормоны, менопауза.',
				'kw'    => 'эпимедиумная паста для женщин',
				'html'  => <<<'HTML'
<p>Хотя такие пасты чаще связывают с мужчинами, запрос «<strong>эпимедиумная паста для женщин</strong>» — один из самых популярных, а большинство продуктов продаются как универсальные. Разберём, что известно и когда женщинам её употреблять нельзя.</p>
<h2>Можно ли женщинам?</h2>
<p>Здоровые взрослые женщины, которые не беременны и не кормят грудью, в целом могут употреблять такие пасты в количестве, указанном на этикетке. Но многое зависит от состояния здоровья и лекарств — см. предупреждения ниже.</p>
<h2>Что известно о действии на женщин</h2>
<ul><li><strong>Традиционное применение:</strong> на Востоке эпимедиум связывают с бодростью и у женщин, и у мужчин.</li><li><strong>Исследования:</strong> гормоноподобное действие икариина изучается в лаборатории и на животных; надёжных клинических исследований у женщин очень мало.</li><li><strong>Итог:</strong> утверждения вроде «повышает желание» или «нормализует гормоны» доказательствами не подтверждены.</li></ul>
<h2>Когда нельзя</h2>
<ul><li><strong>Беременность и кормление грудью</strong> — безопасность неизвестна.</li><li><strong>Планирование беременности, ЭКО</strong> — только после консультации с врачом.</li><li><strong>Гормонозависимые заболевания</strong> (молочная железа, матка, яичники, эндометриоз, миома) — нельзя.</li><li><strong>Оральные контрацептивы, гормональная терапия</strong> — сначала спросите врача.</li></ul>
<h2>Менопауза</h2>
<p>Влияние икариина на кости и гормоны в менопаузе изучается, но доказательств недостаточно, чтобы рекомендовать его как средство лечения. Обсудите симптомы с гинекологом.</p>
<h2>Какой продукт выбрать?</h2>
<p>Женщины часто выбирают <a href="{p:2088}">Mysem Life Plus+</a> или классическую <a href="{p:1355}">Mysem Life</a>; для знакомства подойдёт <a href="{p:788}">Mysem Life 43 г</a>. О безопасности: <a href="{post:1024}">вред и побочные эффекты</a>.</p>
HTML
			),
			'ar' => array(
				'slug'  => 'maajoun-epimedium-lil-nisaa',
				'title' => 'معجون الإبيميديوم للنساء: هل يمكن استخدامه ومتى يجب تجنبه؟',
				'mt'    => 'معجون الإبيميديوم للنساء: الاستخدام والأمان',
				'md'    => 'هل يمكن للنساء استخدام معجون الإبيميديوم؟ ما المعروف عن تأثيره ومتى يجب تجنبه: الحمل والرضاعة والعلاج الهرموني وسن اليأس.',
				'kw'    => 'معجون الإبيميديوم للنساء',
				'html'  => <<<'HTML'
<p>رغم ارتباط هذه المعاجين غالباً بالرجال، فإن سؤال «<strong>معجون الإبيميديوم للنساء</strong>» من أكثر الأسئلة بحثاً، ومعظم المنتجات تُباع للجنسين. إليكِ ما هو معروف ومتى يجب تجنبه.</p>
<h2>هل يمكن للنساء استخدامه؟</h2>
<p>يمكن للنساء البالغات الأصحاء غير الحوامل وغير المرضعات استخدامه عموماً ضمن الكمية المذكورة على الملصق، لكن الإجابة تختلف حسب الحالة الصحية والأدوية.</p>
<h2>ما المعروف عن تأثيره عند النساء</h2>
<ul><li><strong>الاستخدام التقليدي:</strong> ارتبط الإبيميديوم في شرق آسيا بالحيوية لدى النساء والرجال.</li><li><strong>الأبحاث:</strong> التأثيرات الشبيهة بالهرمونات للإيكاريين تُدرس في المختبر وعلى الحيوانات، والدراسات السريرية على النساء قليلة جداً.</li><li><strong>الخلاصة:</strong> عبارات مثل «يزيد الرغبة» أو «يوازن الهرمونات» غير مثبتة علمياً.</li></ul>
<h2>متى يجب تجنبه</h2>
<ul><li><strong>الحمل والرضاعة:</strong> سلامته غير معروفة.</li><li><strong>التخطيط للحمل وأطفال الأنابيب:</strong> استشيري الطبيب أولاً.</li><li><strong>الحالات الحساسة للهرمونات:</strong> لا يُستخدم.</li><li><strong>حبوب منع الحمل أو العلاج الهرموني:</strong> استشيري الطبيب أولاً.</li></ul>
<h2>سن اليأس</h2>
<p>تأثير الإيكاريين على العظام والهرمونات في سن اليأس موضوع بحث، لكن الأدلة غير كافية للتوصية به كعلاج. ناقشي الأعراض مع طبيبة النساء.</p>
<h2>أي منتج؟</h2>
<p>تختار النساء غالباً <a href="{p:2088}">Mysem Life Plus+</a> أو <a href="{p:1355}">Mysem Life</a> الكلاسيكي، وللتجربة <a href="{p:788}">Mysem Life 43 غ</a>. للسلامة: <a href="{post:1024}">الأضرار والآثار الجانبية</a>.</p>
HTML
			),
		),
	);
}

function reyon_modern_blog_note_l( $lang ) {
	$t = array(
		'en' => 'This article is for general information and is not medical advice. Herbal mixed pastes are food products and are not intended to prevent or treat any disease. If you take medication or have a health condition, ask your doctor or pharmacist before use.',
		'ru' => 'Статья носит информационный характер и не является медицинской рекомендацией. Травяные пасты — пищевые продукты, они не предназначены для профилактики или лечения заболеваний. Если вы принимаете лекарства или у вас есть заболевания, проконсультируйтесь с врачом или фармацевтом.',
		'ar' => 'هذه المقالة للمعلومات العامة وليست نصيحة طبية. المعاجين العشبية منتجات غذائية ولا تهدف إلى الوقاية من أي مرض أو علاجه. إذا كنت تتناول أدوية أو لديك حالة صحية فاستشر طبيبك أو الصيدلي قبل الاستخدام.',
	);
	return isset( $t[ $lang ] ) ? '<p class="rm-note"><em>' . esc_html( $t[ $lang ] ) . '</em></p>' : reyon_modern_blog_note();
}

/** Post id for a {post:x} key (an id or a new post's slug). */
function reyon_modern_blog_key_id( $key ) {
	if ( is_numeric( $key ) ) {
		return (int) $key;
	}
	$p = get_page_by_path( $key, OBJECT, 'post' );
	return $p ? (int) $p->ID : 0;
}

/** Fill placeholders for a post in $lang: links go to that language's page when it exists. */
function reyon_modern_blog_fill_l( $html, $lang ) {
	$tr = function ( $id ) use ( $lang ) {
		if ( $id && 'tr' !== $lang && function_exists( 'pll_get_post' ) ) {
			$t = pll_get_post( $id, $lang );
			return $t ? (int) $t : $id;
		}
		return $id;
	};
	return preg_replace_callback(
		'/\{(p|post|cat|price):([a-z0-9-]+)\}/',
		function ( $m ) use ( $lang, $tr ) {
			if ( 'price' === $m[1] ) {
				return '{price:' . $tr( (int) $m[2] ) . '}';
			}
			if ( 'cat' === $m[1] ) {
				$map = get_option( 'reyon_modern_cats', array() );
				$id  = isset( $map[ $m[2] ][ $lang ] ) ? $map[ $m[2] ][ $lang ] : ( isset( $map[ $m[2] ]['tr'] ) ? $map[ $m[2] ]['tr'] : 0 );
				$l   = $id ? get_term_link( (int) $id, 'product_cat' ) : '';
				return esc_url( $l && ! is_wp_error( $l ) ? $l : wc_get_page_permalink( 'shop' ) );
			}
			$id   = 'post' === $m[1] ? reyon_modern_blog_key_id( $m[2] ) : (int) $m[2];
			$link = $id ? get_permalink( $tr( $id ) ) : '';
			return esc_url( $link ? $link : home_url( '/' ) );
		},
		$html
	);
}

/** Create the new Turkish posts and the translations; returns log lines. */
function reyon_modern_apply_blog_more() {
	$log  = array();
	$fill = array(); // id => [raw html, lang] (filled after every post exists)
	$save = function ( $id, $p, $lang, $status = 'publish' ) use ( &$fill ) {
		$data = array( 'post_title' => $p['title'], 'post_content' => '', 'post_status' => $status, 'post_type' => 'post' );
		if ( $id ) {
			$data['ID'] = $id;
			unset( $data['post_content'] );
			wp_update_post( $data );
		} else {
			$data['post_name'] = $p['slug'];
			$id                = wp_insert_post( $data );
		}
		if ( ! $id || is_wp_error( $id ) ) {
			return 0;
		}
		update_post_meta( $id, 'rank_math_title', $p['mt'] );
		update_post_meta( $id, 'rank_math_description', $p['md'] );
		update_post_meta( $id, 'rank_math_focus_keyword', $p['kw'] );
		$fill[ $id ] = array( $p['html'], $lang );
		return (int) $id;
	};

	// New Turkish posts.
	$new    = reyon_modern_blog_new_posts();
	$titles = wp_list_pluck( $new, 'title' );
	foreach ( $new as $slug => $p ) {
		$p['slug'] = $slug;
		$ex        = get_page_by_path( $slug, OBJECT, 'post' );
		$more      = array();
		foreach ( $p['more'] as $k ) {
			$more[ $k ] = isset( $titles[ $k ] ) ? $titles[ $k ] : get_the_title( reyon_modern_blog_key_id( $k ) );
		}
		$p['html'] .= '<h2>Bunlar da ilginizi çekebilir</h2><ul>';
		foreach ( $more as $k => $t ) {
			$p['html'] .= '<li><a href="{post:' . $k . '}">' . esc_html( $t ) . '</a></li>';
		}
		$p['html'] .= '</ul>' . reyon_modern_blog_note();
		$id = $save( $ex ? $ex->ID : 0, $p, 'tr' );
		if ( $id && function_exists( 'pll_set_post_language' ) ) {
			pll_set_post_language( $id, 'tr' );
		}
		if ( $id && ! has_post_thumbnail( $id ) && ! empty( $p['img'] ) ) {
			$thumb = get_post_thumbnail_id( $p['img'] );
			if ( $thumb ) {
				set_post_thumbnail( $id, $thumb );
			}
		}
		$log[] = sprintf( '%s #%d %s', $ex ? 'Güncellendi' : 'Yeni yazı', $id, $p['title'] );
	}

	// Translations.
	if ( function_exists( 'pll_set_post_language' ) ) {
		foreach ( reyon_modern_blog_intl() as $src => $langs ) {
			if ( ! get_post( $src ) ) {
				continue;
			}
			if ( ! pll_get_post_language( $src ) ) {
				pll_set_post_language( $src, 'tr' );
			}
			$set       = pll_get_post_translations( $src );
			$set['tr'] = $src;
			foreach ( $langs as $lang => $p ) {
				$p['html'] .= reyon_modern_blog_note_l( $lang );
				$ex  = ! empty( $set[ $lang ] ) ? (int) $set[ $lang ] : 0;
				$id  = $save( $ex, $p, $lang );
				if ( ! $id ) {
					continue;
				}
				if ( ! $ex ) {
					pll_set_post_language( $id, $lang );
				}
				$thumb = get_post_thumbnail_id( $src );
				if ( $thumb && ! has_post_thumbnail( $id ) ) {
					set_post_thumbnail( $id, $thumb );
				}
				$set[ $lang ] = $id;
				$log[]        = sprintf( '%s #%d (%s) %s', $ex ? 'Güncellendi' : 'Çeviri', $id, $lang, $p['title'] );
			}
			pll_save_post_translations( $set );
		}
	}

	// Second pass: every post exists now, so links can point to the right language.
	foreach ( $fill as $id => $f ) {
		wp_update_post( array( 'ID' => $id, 'post_content' => reyon_modern_blog_fill_l( $f[0], $f[1] ) ) );
	}
	return $log;
}
