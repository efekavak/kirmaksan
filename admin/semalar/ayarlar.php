<?php
/** Site Ayarları — content/<dil>/site.json. $arg['bolum']: isletme | kimlik | olcum */
$bolum = (string) ($arg['bolum'] ?? 'isletme');
$sema  = ['dosya' => 'site'];

if ($bolum === 'isletme') {
    $sema['aciklama'] = 'Header, footer, İletişim sayfası ve Google’a bildirilen işletme bilgileri tek yerden buradan gelir.';
    $sema['bolumler'] = [
        'kimlik' => [
            'baslik'  => 'Firma',
            'acik'    => true,
            'alanlar' => [
                ['yol' => 'ad', 'tip' => 'metin', 'ortak' => true, 'etiket' => 'Marka adı', 'yarim' => true, 'zorunlu' => true, 'max' => 40],
                ['yol' => 'kurulus', 'tip' => 'sayi', 'etiket' => 'Kuruluş yılı', 'yarim' => true],
                ['yol' => 'unvan', 'tip' => 'metin', 'ortak' => true, 'etiket' => 'Ticari unvan', 'zorunlu' => true, 'max' => 160, 'ipucu' => 'Footer’ın en altında görünür.'],
                ['yol' => 'slogan', 'tip' => 'metin', 'etiket' => 'Kısa tanım', 'max' => 80],
            ],
        ],
        'iletisim' => [
            'baslik'  => 'İletişim',
            'acik'    => true,
            'alanlar' => [
                ['yol' => 'tel', 'tip' => 'metin', 'ortak' => true, 'etiket' => 'Telefon', 'yarim' => true, 'zorunlu' => true, 'max' => 20, 'yer_tutucu' => '0266 373 11 64'],
                ['yol' => 'wa', 'tip' => 'metin', 'ortak' => true, 'etiket' => 'WhatsApp numarası', 'yarim' => true, 'zorunlu' => true, 'max' => 20, 'yer_tutucu' => '0535 625 52 58'],
                ['yol' => 'eposta', 'tip' => 'metin', 'ortak' => true, 'etiket' => 'E-posta', 'zorunlu' => true, 'max' => 120, 'eposta' => true],
                ['yol' => 'fabrika', 'tip' => 'metin', 'etiket' => 'Fabrika satırı', 'max' => 80, 'ipucu' => 'Header’ın üst şeridinde; ör. Balıkesir 2. OSB, Altıeylül'],
                ['yol' => 'adresler', 'tip' => 'liste', 'etiket' => 'Adresler', 'oge' => 'Adres', 'max_oge' => 4, 'yeni' => ['ad' => '', 'metin' => ''], 'alanlar' => [
                    ['yol' => 'ad', 'tip' => 'metin', 'etiket' => 'Başlık', 'zorunlu' => true, 'max' => 40, 'yer_tutucu' => 'ör. Fabrika'],
                    ['yol' => 'metin', 'tip' => 'uzun', 'etiket' => 'Adres', 'zorunlu' => true, 'satir' => 2, 'max' => 240],
                ]],
            ],
        ],
        'sosyal' => [
            'baslik'  => 'Sosyal Medya',
            'alanlar' => [
                ['yol' => 'sosyal', 'tip' => 'liste', 'etiket' => 'Hesaplar', 'oge' => 'Hesap', 'max_oge' => 6, 'yeni' => ['ad' => '', 'href' => ''], 'alanlar' => [
                    ['yol' => 'ad', 'tip' => 'metin', 'ortak' => true, 'etiket' => 'Ad', 'yarim' => true, 'zorunlu' => true, 'max' => 30, 'yer_tutucu' => 'Instagram'],
                    ['yol' => 'href', 'tip' => 'metin', 'ortak' => true, 'etiket' => 'Adres', 'yarim' => true, 'zorunlu' => true, 'max' => 200, 'url' => true, 'yer_tutucu' => 'https://'],
                ]],
            ],
        ],
        'bildirim' => [
            'baslik'  => 'Teklif Bildirimi',
            'yer'     => 'yan',
            'alanlar' => [
                ['yol' => 'bildirim_eposta', 'tip' => 'metin', 'ortak' => true, 'etiket' => 'Bildirimin gideceği adres', 'zorunlu' => true, 'max' => 120, 'eposta' => true,
                 'ipucu' => 'İletişim formundan gelen her talep bu adrese e-postayla bildirilir.'],
            ],
        ],
    ];
} elseif ($bolum === 'kimlik') {
    $sema['aciklama'] = 'Sitenin Google’daki varsayılan başlığı ve açıklaması, footer metinleri.';
    $sema['bolumler'] = [
        'seo' => [
            'baslik'  => 'Arama Motoru',
            'acik'    => true,
            'alanlar' => [
                ['yol' => 'seo.baslik', 'tip' => 'metin', 'etiket' => 'Ana sayfanın Google başlığı', 'zorunlu' => true, 'sayac' => 60, 'max' => 100],
                ['yol' => 'seo.aciklama', 'tip' => 'uzun', 'etiket' => 'Varsayılan açıklama', 'zorunlu' => true, 'satir' => 3, 'sayac' => 155, 'max' => 320,
                 'ipucu' => 'Kendi açıklaması olmayan sayfalarda kullanılır.'],
                ['yol' => 'seo.sablon', 'tip' => 'metin', 'ortak' => true, 'etiket' => 'Başlık şablonu', 'zorunlu' => true, 'max' => 60,
                 'ipucu' => '%s yerine sayfanın başlığı gelir; ör. %s | Kırmaksan'],
            ],
        ],
        'footer' => [
            'baslik'  => 'Footer',
            'alanlar' => [
                ['yol' => 'footer.kapanis_baslik', 'tip' => 'metin', 'etiket' => 'Kapanış başlığı', 'zorunlu' => true, 'max' => 80],
                ['yol' => 'footer.kapanis_metin', 'tip' => 'uzun', 'etiket' => 'Kapanış metni', 'satir' => 2, 'max' => 300],
                ['yol' => 'footer.marka_metin', 'tip' => 'uzun', 'etiket' => 'Logonun altındaki metin', 'satir' => 2, 'max' => 300],
            ],
        ],
    ];
} else {
    $sema['aciklama'] = 'Google Analytics ölçüm kimliği. Kod siteye otomatik eklenir; panele kod yapıştırılmaz.';
    $sema['bolumler'] = [
        'analitik' => [
            'baslik'  => 'Google Analytics',
            'acik'    => true,
            'alanlar' => [
                ['yol' => 'analitik.ga4', 'tip' => 'metin', 'ortak' => true, 'etiket' => 'GA4 ölçüm kimliği', 'max' => 20, 'yer_tutucu' => 'G-XXXXXXXXXX',
                 'desen' => '/^G-[A-Z0-9]{4,16}$/', 'desen_hata' => 'G- ile başlayan ölçüm kimliği olmalı (ör. G-AB12CD34EF).',
                 'ipucu' => 'Google Analytics › Yönetici › Veri akışları’nda yazar. Boş bırakılırsa ölçüm yapılmaz.'],
            ],
        ],
    ];
}
return $sema;
