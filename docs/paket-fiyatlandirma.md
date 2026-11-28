# Paket fiyatlandırması: 1 / 2 / 4 / 6

Karar tarihi: 28 Kasım 2026. Kapsam: 240 g ve 43 g serilerin tamamı (Maximum Power, Power Plus, Mor, Red, Mysem Life, Mysem Life Plus+; 43 g Maximum Power, Sidra, Mysem). Stick'ler değişmedi.

> Fiyatlandırma için eğitim amaçlı bir yöntemdir, finansal tavsiye değildir. Rakamlar gerçek siparişlerle doğrulanmalıdır.

## 1. Değer çapası

Müşterinin alternatifi: tekli alıp **99 ₺ kargo + kapıda ödeme bedeli** ödemek, ya da ürünü bittikçe tekrar tekrar sipariş vermek.
Paket bu ikisini çözer: kargo bedava (1.000 ₺ üzeri) ve adet başı daha düşük fiyat, tek teslimat.

## 2. Model

Tek seferlik alım, adet arttıkça kademeli fiyat (hacim indirimi). Üstü çizili fiyat her zaman aynı sayıda tekli ürünün gerçek toplamıdır; gösterilen kazanç gerçektir.

## 3. Kademeler (1 giriş + 3 paket)

| Paket | Rol | İndirim (adet başı) | Neden alınır |
|---|---|---|---|
| 1'li | Deneme / giriş | – | İlk kez alan, tanımak isteyen |
| 2'li | İyi | ~%4–7 | 240 g Maximum Power ve Plus'ta kargoyu bedava yapan ilk basamak |
| **4'lü** | **Daha iyi (ana hedef)** | ~%10–12 | Tüm 240 g serilerde ücretsiz kargo eşiğini geçer; sitede "En çok tercih edilen" |
| 6'lı | En iyi (çapa) | ~%16,5 | Adet başı en ucuz; psikolojik sınırın altına iner (500 / 750 / 300 ₺) |

Paketleme maliyeti paket büyüklüğünden bağımsız (işletme bilgisi). 3'lü yerine 4'lü satıldığında ek maliyet yalnızca ürünün kendisidir ve müşteriden tahsil edilir.

### Fiyatlar (`tools/pack_prices.py`)

| Seri | 1'li | 2'li | 4'lü | 6'lı |
|---|---|---|---|---|
| Maximum Power 240 g | 599 | 1.149 | 2.099 | 2.999 |
| Power Plus 240 g | 899 | 1.699 | 3.149 | 4.499 |
| Mysem Life Plus+ 240 g | 899 | 1.699 | 3.149 | 4.499 |
| Mor / Red / Mysem 240 g | 349 | 649 | 1.249 | 1.749 |
| Maximum Power 43 g | 239 | 459 | 849 | 1.199 |
| Sidra / Mysem 43 g | 99 | 189 | 349 | 499 |

Yuvarlama: 500 ₺ üstü …49 / …99, altı …9.

## 4. Birim ekonomisi

- **Bilinen:** paketleme maliyeti sabit; ücretsiz kargo 1.000 ₺ ve üzeri (altı 99 ₺); kapıda ödeme bedeli tarifeye göre müşteriye yansıtılıyor.
- **Varsayım:** kavanoz başı ürün maliyeti bilinmiyor. 6'lıda en düşük adet fiyatı (500 / 750 / 292 / 200 / 83 ₺) bu maliyetin üzerinde kalmalı. **Maliyet gelince her paketin katkı payı hesaplanacak.**
- Kargo: 4'lü ve 6'lıda kargo işletmeye ait. Ağırlık arttıkça desi ücreti artabilir; kargo faturasıyla kontrol edilmeli.

## 5. Fiyat testi ve karar kuralı

Önceden belirlenen ölçüt (ilk 30 paketli sipariş veya 4 hafta, hangisi önce dolarsa):

- **Başarılı:** paketli siparişlerin **≥ %35'i 4'lü** ve ortalama sepet tutarı eski düzene göre artmış → fiyatlar kalır.
- **4'lü < %20 ve 2'li baskın** → 4'lü indirimi 2 puan artırılır (ör. %12 → %14) veya 2'li indirimi azaltılır.
- **6'lı > %40** → 6'lı indirimi fazla cömert olabilir; 1 puan azaltılıp tekrar ölçülür.

Ölçüm: WooCommerce → Siparişler (ürün adına göre paket sayısı); `_sm_pack` alanı ile raporlanabilir.

## Uygulama notları

- 3'lü paketler aynı ürün üzerinde 4'lüye dönüştürüldü (yorumlar, satış geçmişi ve adres geçmişi korunur; eski adresler otomatik yönlenir).
- Mevcut 6'lı fotoğraflar (dükkânın kendi tasarımı) korundu; yeni 2/4/6 paket fotoğrafları aynı stüdyo zemininde, Higgsfield ile arka planı temizlenmiş gerçek ürün fotoğraflarından dizildi (betikler: `tools/images/`).
- Ürün sayfasında 4'lü pakete "En çok tercih edilen", adet fiyatı en düşük pakete "Adet başı en uygun" rozeti gösterilir.
