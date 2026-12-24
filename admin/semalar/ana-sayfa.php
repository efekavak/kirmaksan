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
                ['yol' => 'hero.ikinci.yol', 'tip' => 'baglanti', 'etiket' => 'İkinci düğmenin gideceği sayfa', 'yarim' => true, 'ek' => ['/#tesisler' => 'Ana Sayfa › Tesisler']],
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
                ['yol' => 'hakkimizda.ozellikler', 'tip' => 'liste', 'etiket' => 'Özellikler', 'oge' => 'Özellik', 'max_oge' => 6, 'yeni' => ['ikon' => 'tik', 'ad' => '', 'metin' => ''],
                 'alanlar' => [
                    ['yol' => 'ad', 'tip' => 'metin', 'etiket' => 'Yazı', 'zorunlu' => true, 'max' => 60],
                    ['yol' => 'metin', 'tip' => 'uzun', 'etiket' => 'Açıklama', 'satir' => 2, 'max' => 200, 'ipucu' => 'Yazının altında görünür.'],
                    ['yol' => 'ikon', 'tip' => 'ikon', 'etiket' => 'İkon'],
                 ]],
                ['yol' => 'hakkimizda.gorsel', 'tip' => 'gorsel', 'etiket' => 'Büyük fotoğraf', 'zorunlu' => true, 'alt' => 'hakkimizda.gorsel_alt', 'oran' => 'dikey, 4:5'],
                ['yol' => 'hakkimizda.gorsel2', 'tip' => 'gorsel', 'etiket' => 'Küçük fotoğraf', 'zorunlu' => true, 'alt' => 'hakkimizda.gorsel2_alt', 'oran' => 'kare'],
            ],
        ],
        'rakamlar' => [
            'baslik'  => 'Rakamlar',
            'nerede'  => 'İlk üçü sitede görünür: ana sayfadaki rozet, Tesisler başlığının yanı ve Hakkımızda.',
            'alanlar' => [
                ['yol' => 'rakamlar.liste', 'tip' => 'liste', 'etiket' => 'Rakamlar', 'oge' => 'Rakam', 'sabit' => true, 'alanlar' => [
                    ['yol' => 'sayi', 'tip' => 'sayi', 'etiket' => 'Sayı', 'yarim' => true, 'zorunlu' => true,
                     'ipucu' => 'Yalnız rakam (ör. 2012, 400). Yıl olmayan sayı sitede sayarak artar.'],
                    ['yol' => 'ek', 'tip' => 'metin', 'etiket' => 'Sayının eki', 'yarim' => true, 'max' => 10, 'ipucu' => 'ör. + ya da ton'],
                    ['yol' => 'metin', 'tip' => 'metin', 'etiket' => 'Açıklama', 'zorunlu' => true, 'max' => 80],
                ]],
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
            ],
        ],
        'seo' => km_seo_bolumu(),
    ],
];
