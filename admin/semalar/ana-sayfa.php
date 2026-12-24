<?php
/** Ana Sayfa — content/<dil>/home.json. Makineler şeridi Ürünler'den, iletişim bilgileri Site Ayarları'ndan gelir. */
return [
    'dosya'    => 'home',
    'duzen'    => 'wp',
    'site'     => '/',
    'aciklama' => 'Ana sayfanın bölümleri. Makineler şeridi Ürünler’den, telefon ve adres Site Ayarları’ndan gelir.',
    'bolumler' => [
        'hero' => [
            'baslik'  => 'Açılış',
            'acik'    => true,
            'nerede'  => 'Sayfanın en üstündeki videolu alan.',
            'alanlar' => [
                ['yol' => 'hero.baslik', 'tip' => 'metin', 'etiket' => 'Başlık', 'h1' => true, 'seo_rol' => 'baslik_yedek', 'zorunlu' => true, 'max' => 80],
                ['yol' => 'hero.metin', 'tip' => 'uzun', 'etiket' => 'Başlığın altındaki metin', 'seo_rol' => 'aciklama_yedek', 'satir' => 2, 'max' => 240],
                ['yol' => 'hero.ikinci.ad', 'tip' => 'metin', 'etiket' => 'İkinci düğmenin yazısı', 'yarim' => true, 'zorunlu' => true, 'max' => 40,
                 'ipucu' => '“Teklif Al” düğmesinin yanındaki bağlantı.'],
                ['yol' => 'hero.ikinci.yol', 'tip' => 'baglanti', 'etiket' => 'İkinci düğmenin gideceği sayfa', 'yarim' => true],
            ],
        ],
        'hero-gorsel' => [
            'baslik'  => 'Video Kapağı',
            'yer'     => 'yan',
            'nerede'  => 'Video yüklenene kadar ve telefonlarda görünen görsel. Video dosyası kodla gelir.',
            'alanlar' => [
                ['yol' => 'hero.poster', 'tip' => 'gorsel', 'etiket' => 'Kapak görseli', 'zorunlu' => true, 'alt' => 'hero.alt', 'oran' => 'yatay, 16:9, en az 1920 px'],
            ],
        ],
        'hakkimizda' => [
            'baslik'  => 'Hakkımızda Özeti',
            'nerede'  => 'Açılışın altındaki iki fotoğraflı tanıtım ve özellik listesi.',
            'alanlar' => [
                ['yol' => 'hakkimizda.baslik', 'tip' => 'metin', 'etiket' => 'Başlık', 'zorunlu' => true, 'max' => 80],
                ['yol' => 'hakkimizda.metin', 'tip' => 'uzun', 'etiket' => 'Metin', 'satir' => 5, 'max' => 900],
                ['yol' => 'hakkimizda.ozellikler', 'tip' => 'liste', 'etiket' => 'Özellikler', 'oge' => 'Özellik', 'max_oge' => 6, 'yeni' => ['ikon' => 'tik', 'ad' => ''],
                 'alanlar' => [
                    ['yol' => 'ad', 'tip' => 'metin', 'etiket' => 'Yazı', 'zorunlu' => true, 'max' => 60],
                    ['yol' => 'ikon', 'tip' => 'ikon', 'etiket' => 'İkon'],
                 ]],
                ['yol' => 'hakkimizda.buton', 'tip' => 'metin', 'etiket' => 'Düğme yazısı', 'zorunlu' => true, 'max' => 30, 'ipucu' => 'Düğme Hakkımızda sayfasına gider.'],
                ['yol' => 'hakkimizda.gorsel', 'tip' => 'gorsel', 'etiket' => 'Büyük fotoğraf', 'zorunlu' => true, 'alt' => 'hakkimizda.gorsel_alt', 'oran' => 'dikey, 4:5'],
                ['yol' => 'hakkimizda.gorsel2', 'tip' => 'gorsel', 'etiket' => 'Küçük fotoğraf', 'zorunlu' => true, 'alt' => 'hakkimizda.gorsel2_alt', 'oran' => 'kare'],
            ],
        ],
        'hizmetler' => [
            'baslik'  => 'Hizmetler',
            'nerede'  => 'Üç görselli kart: projelendirme, kurulum, servis.',
            'alanlar' => [
                ['yol' => 'hizmetler.baslik', 'tip' => 'metin', 'etiket' => 'Başlık', 'zorunlu' => true, 'max' => 80],
                ['yol' => 'hizmetler.liste', 'tip' => 'liste', 'etiket' => 'Kartlar', 'oge' => 'Kart', 'sabit' => true, 'alanlar' => [
                    ['yol' => 'ad', 'tip' => 'metin', 'etiket' => 'Başlık', 'zorunlu' => true, 'max' => 50],
                    ['yol' => 'metin', 'tip' => 'uzun', 'etiket' => 'Metin', 'satir' => 3, 'max' => 300],
                    ['yol' => 'yol', 'tip' => 'baglanti', 'etiket' => 'Kartın gideceği sayfa'],
                    ['yol' => 'gorsel', 'tip' => 'gorsel', 'etiket' => 'Görsel', 'zorunlu' => true, 'oran' => 'dikey, 3:4'],
                ]],
            ],
        ],
        'rakamlar' => [
            'baslik'  => 'Rakamlar',
            'nerede'  => 'Sayarak artan dört rakam.',
            'alanlar' => [
                ...km_baslik('rakamlar'),
                ['yol' => 'rakamlar.liste', 'tip' => 'liste', 'etiket' => 'Rakamlar', 'oge' => 'Rakam', 'sabit' => true, 'alanlar' => [
                    ['yol' => 'sayi', 'tip' => 'sayi', 'etiket' => 'Sayı', 'yarim' => true, 'zorunlu' => true,
                     'ipucu' => 'Yalnız rakam (ör. 2012, 400). Yıl olmayan sayı sitede sayarak artar.'],
                    ['yol' => 'ek', 'tip' => 'metin', 'etiket' => 'Sayının eki', 'yarim' => true, 'max' => 10, 'ipucu' => 'ör. + ya da ton'],
                    ['yol' => 'metin', 'tip' => 'metin', 'etiket' => 'Açıklama', 'zorunlu' => true, 'max' => 80],
                ]],
            ],
        ],
        'blog' => [
            'baslik'  => 'Blog Yazıları',
            'nerede'  => 'Kaydırmalı yazı kartları.',
            'alanlar' => [
                ...km_baslik('blog'),
                ['yol' => 'blog.yazilar', 'tip' => 'yazi_secimi', 'etiket' => 'Gösterilecek yazılar',
                 'ipucu' => 'İşaretlenen yazılar bu sırayla görünür; yeni işaretlenen sona eklenir. Taslak ve zamanlanmış yazı sitede görünmez.'],
            ],
        ],
        'sss' => [
            'baslik'  => 'Sıkça Sorulan Sorular',
            'nerede'  => 'Açılır soru kutuları; Google’a soru-cevap olarak da bildirilir.',
            'alanlar' => [
                ...km_baslik('sss'),
                ['yol' => 'sss.tel_metin', 'tip' => 'metin', 'etiket' => 'Telefon kutusunun yazısı', 'max' => 80, 'ipucu' => 'Altında Site Ayarları’ndaki telefon numarası görünür.'],
                ['yol' => 'sss.sorular', 'tip' => 'liste', 'etiket' => 'Sorular', 'oge' => 'Soru', 'max_oge' => 20, 'yeni' => ['soru' => '', 'cevap' => ''], 'alanlar' => [
                    ['yol' => 'soru', 'tip' => 'metin', 'etiket' => 'Soru', 'zorunlu' => true, 'max' => 200],
                    ['yol' => 'cevap', 'tip' => 'uzun', 'etiket' => 'Yanıt', 'zorunlu' => true, 'satir' => 4, 'max' => 1500],
                ]],
            ],
        ],
        'dunya' => [
            'baslik'  => 'İletişim',
            'nerede'  => 'Footer üstündeki iletişim bölümü.',
            'alanlar' => [
                ...km_baslik('dunya'),
                ['yol' => 'dunya.buton', 'tip' => 'metin', 'etiket' => 'Düğme yazısı', 'zorunlu' => true, 'max' => 30, 'ipucu' => 'Düğme İletişim sayfasına gider.'],
                ['yol' => 'dunya.ulkeler', 'tip' => 'liste_metin', 'etiket' => 'Ülkeler', 'oge' => 'Ülke', 'max' => 60, 'max_oge' => 60,
                 'ipucu' => 'Makine gönderdiğiniz ülkeler. Liste boşsa bölümde ülke adı görünmez.'],
            ],
        ],
        'seo' => km_seo_bolumu(),
    ],
];
