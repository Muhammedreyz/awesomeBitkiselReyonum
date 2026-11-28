<?php
/**
 * Turkish shop strings.
 *
 * The live site runs tr_TR but WooCommerce/Flatsome strings render in English
 * ("Add to cart", "Billing details", "Place order"...), which reads as a
 * half-finished store. These filters fix the visible ones for Turkish pages
 * only; English/Russian/Arabic pages served by Polylang are untouched.
 */
defined( 'ABSPATH' ) || exit;

function reyon_modern_tr_strings() {
	return array(
		// Product & loop.
		'Add to cart'                       => 'Sepete Ekle',
		'Select options'                    => 'Seçenekleri Gör',
		'Read more'                         => 'İncele',
		'Out of stock'                      => 'Stokta Yok',
		'In stock'                          => 'Stokta Var',
		'Sale!'                             => 'İndirim',
		'Description'                       => 'Açıklama',
		'Additional information'            => 'Ek Bilgi',
		'Related products'                  => 'Benzer Ürünler',
		'You may also like&hellip;'         => 'Bunları da beğenebilirsiniz',
		'Quick View'                        => 'Hızlı Bakış',
		'Category:'                         => 'Kategori:',
		'Categories:'                       => 'Kategoriler:',
		'Tag:'                              => 'Etiket:',
		'Tags:'                             => 'Etiketler:',
		'Default sorting'                   => 'Önerilen sıralama',
		'Sort by popularity'                => 'En çok satanlar',
		'Sort by average rating'            => 'En yüksek puan',
		'Sort by latest'                    => 'En yeniler',
		'Sort by price: low to high'        => 'Fiyat: düşükten yükseğe',
		'Sort by price: high to low'        => 'Fiyat: yüksekten düşüğe',
		'Showing the single result'         => 'Tek ürün gösteriliyor',
		'Search for:'                       => 'Ara:',
		'Search&hellip;'                    => 'Ürün ara…',
		'Search'                            => 'Ara',
		'No products were found matching your selection.' => 'Aramanıza uygun ürün bulunamadı.',
		'Your review'                       => 'Yorumunuz',
		'Your rating'                       => 'Puanınız',
		'Submit'                            => 'Gönder',
		'There are no reviews yet.'         => 'Henüz yorum yapılmamış.',

		// Header / account.
		'Login'                             => 'Giriş Yap',
		'Register'                          => 'Üye Ol',
		'Cart'                              => 'Sepet',
		'My account'                        => 'Hesabım',
		'Logout'                            => 'Çıkış Yap',
		'Lost your password?'               => 'Şifremi unuttum',
		'Remember me'                       => 'Beni hatırla',
		'Log in'                            => 'Giriş Yap',
		'Username or email address'         => 'E-posta adresi veya kullanıcı adı',
		'Password'                          => 'Şifre',
		'Email address'                     => 'E-posta adresi',

		// Cart.
		'View cart'                         => 'Sepete Git',
		'Checkout'                          => 'Ödemeye Geç',
		'Proceed to checkout'               => 'Siparişi Tamamla',
		'Update cart'                       => 'Sepeti Güncelle',
		'Apply coupon'                      => 'Kuponu Uygula',
		'Coupon code'                       => 'Kupon kodu',
		'Coupon:'                           => 'Kupon:',
		'Coupon: %s'                        => 'Kupon: %s',
		'Order received'                    => 'Siparişiniz alındı',
		'Order #%s'                         => 'Sipariş #%s',
		'Orders'                            => 'Siparişlerim',
		'Addresses'                         => 'Adreslerim',
		'Account details'                   => 'Hesap bilgilerim',
		'Edit address'                      => 'Adresi düzenle',
		'Billing address'                   => 'Teslimat adresi',
		'Shipping address'                  => 'Farklı teslimat adresi',
		'Save address'                      => 'Adresi kaydet',
		'Address changed successfully.'     => 'Adresiniz kaydedildi.',
		'First name'                        => 'Ad',
		'Last name'                         => 'Soyad',
		'Display name'                      => 'Görünen ad',
		'This will be how your name will be displayed in the account section and in reviews' => 'Hesabınızda ve yorumlarınızda bu ad görünür.',
		'Email address'                     => 'E-posta adresi',
		'Password change'                   => 'Şifre değiştir',
		'Current password (leave blank to leave unchanged)' => 'Mevcut şifre (değiştirmeyecekseniz boş bırakın)',
		'New password (leave blank to leave unchanged)' => 'Yeni şifre (değiştirmeyecekseniz boş bırakın)',
		'Confirm new password'              => 'Yeni şifre (tekrar)',
		'Save changes'                      => 'Kaydet',
		'Account details changed successfully.' => 'Bilgileriniz kaydedildi.',
		'Shipping:'                         => 'Kargo:',
		'Subtotal:'                         => 'Ara toplam:',
		'Payment method:'                   => 'Ödeme yöntemi:',
		'Total:'                            => 'Toplam:',
		'Discount:'                         => 'İndirim:',
		'Shipping'                          => 'Kargo',
		'Free shipping'                     => 'Ücretsiz kargo',
		'Register'                          => 'Üye ol',
		'Login'                             => 'Giriş yap',
		'Log in'                            => 'Giriş yap',
		'Password'                          => 'Şifre',
		'Remember me'                       => 'Beni hatırla',
		'Lost your password?'               => 'Şifremi unuttum',
		'Username or email address'         => 'E-posta adresi',
		'Create account password'           => 'Şifre belirleyin',
		'Create an account?'                => 'Hesap oluşturulsun mu?',
		'Phone'                             => 'Telefon',
		'Street address'                    => 'Sokak adresi',
		'Country / Region'                  => 'Ülke',
		'[Remove]'                          => '[Kaldır]',
		'privacy policy'                    => 'gizlilik politikası',
		'Cart totals'                       => 'Sipariş Özeti',
		'Continue shopping'                 => 'Alışverişe Devam Et',
		'Return to shop'                    => 'Alışverişe Başla',
		'Your cart is currently empty.'     => 'Sepetiniz şu an boş.',
		'No products in the cart.'          => 'Sepetinizde ürün yok.',
		'Product'                           => 'Ürün',
		'Price'                             => 'Fiyat',
		'Quantity'                          => 'Adet',
		'Subtotal'                          => 'Ara Toplam',
		'Subtotal:'                         => 'Ara Toplam:',
		'Total'                             => 'Toplam',
		'Shipping'                          => 'Kargo',
		'Remove this item'                  => 'Ürünü kaldır',
		'Calculate shipping'                => 'Kargo ücretini hesapla',
		'Free shipping'                     => 'Ücretsiz kargo',
		'Free!'                             => 'Ücretsiz',

		// Checkout.
		'Billing details'                   => 'Teslimat Bilgileri',
		'Billing &amp; Shipping'            => 'Teslimat Bilgileri',
		'Ship to a different address?'      => 'Farklı bir adrese gönderilsin mi?',
		'Your order'                        => 'Siparişiniz',
		'Place order'                       => 'Siparişi Onayla',
		'Have a coupon?'                    => 'İndirim kuponunuz var mı?',
		'Click here to enter your code'     => 'Kodu girmek için tıklayın',
		'If you have a coupon code, please apply it below.' => 'Kupon kodunuz varsa aşağıya girin.',
		'(optional)'                        => '(isteğe bağlı)',
		'optional'                          => 'isteğe bağlı',
		'Apartment, suite, unit, etc. (optional)' => 'Daire, kat, blok (isteğe bağlı)',
		'Apartment, suite, unit, etc.'      => 'Daire, kat, blok',
		'Select a country / region&hellip;' => 'Ülke seçin…',
		'Select a country / region…'        => 'Ülke seçin…',
		'Update country / region'           => 'Ülkeyi güncelle',
		'Select an option&hellip;'          => 'Seçiniz…',
		'Select an option…'                 => 'Seçiniz…',
		'Order notes'                       => 'Sipariş notu',
		'Payment method:'                   => 'Ödeme yöntemi:',
		'Order number:'                     => 'Sipariş numarası:',
		'Date:'                             => 'Tarih:',
		'Total:'                            => 'Toplam:',
		'Order details'                     => 'Sipariş Detayları',
		'Thank you. Your order has been received.' => 'Teşekkürler! Siparişiniz alındı.',
		'Returning customer?'               => 'Daha önce üye oldunuz mu?',
		'Click here to login'               => 'Giriş yapmak için tıklayın',
		'Create an account?'                => 'Üyelik oluşturulsun mu?',
	);
}

add_filter( 'gettext', 'reyon_modern_gettext', 20, 3 );
function reyon_modern_gettext( $translation, $text, $domain ) {
	static $map = null;
	if ( ! reyon_modern_opt( 'enable_i18n' ) ) {
		return $translation;
	}
	// Leave admin screens alone; only shoppers see these.
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $translation;
	}
	if ( 'woocommerce' !== $domain && 'flatsome' !== $domain && 'default' !== $domain ) {
		return $translation;
	}
	// Only replace strings that are still untranslated.
	if ( $translation !== $text ) {
		return $translation;
	}
	if ( null === $map ) {
		$map = reyon_modern_tr_strings();
	}
	if ( ! isset( $map[ $text ] ) ) {
		return $translation;
	}
	return reyon_modern_is_tr() ? $map[ $text ] : $translation;
}

add_filter( 'ngettext', 'reyon_modern_ngettext', 20, 5 );
function reyon_modern_ngettext( $translation, $single, $plural, $number, $domain ) {
	if ( ! reyon_modern_opt( 'enable_i18n' ) || 'woocommerce' !== $domain ) {
		return $translation;
	}
	if ( ( $translation !== $single && $translation !== $plural ) || ! reyon_modern_is_tr() ) {
		return $translation;
	}
	$map = array(
		'Reviews (%d)'                => 'Yorumlar (%d)',
		'Showing all %d result'       => '%d ürün gösteriliyor',
		'Showing all %d results'      => '%d ürün gösteriliyor',
		'%s customer review'          => '%s müşteri yorumu',
		'%s customer reviews'         => '%s müşteri yorumu',
	);
	return isset( $map[ $translation ] ) ? $map[ $translation ] : $translation;
}

add_filter( 'gettext_with_context', 'reyon_modern_gettext_ctx', 20, 4 );
function reyon_modern_gettext_ctx( $translation, $text, $context, $domain ) {
	return reyon_modern_gettext( $translation, $text, $domain );
}

/* Turkish date order on TR pages ("26 Kasım 2026", not "Kasım 26, 2026"). */
add_filter( 'option_date_format', 'reyon_modern_tr_date_format' );
function reyon_modern_tr_date_format( $f ) {
	return ( ! is_admin() && function_exists( 'reyon_modern_lang' ) && 'tr' === reyon_modern_lang() && 'F j, Y' === $f ) ? 'j F Y' : $f;
}
