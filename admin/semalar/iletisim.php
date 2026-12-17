<?php
/** İletişim — content/<dil>/iletisim.json. Telefon, adres ve harita Site Ayarları'ndan gelir. */
return [
    'dosya'    => 'iletisim',
    'duzen'    => 'wp',
    'site'     => '/iletisim',
    'aciklama' => 'İletişim sayfasının yazıları. Telefon, e-posta ve adresler Site Ayarları › İşletme Bilgileri’ndedir.',
    'bolumler' => [
        'ust'  => km_ust_bolumu(),
        'form' => [
            'baslik'  => 'Form',
            'acik'    => true,
            'nerede'  => 'Formun başlığı ve gönderildikten sonra görünen ileti.',
            'alanlar' => [
                ['yol' => 'form.baslik', 'tip' => 'metin', 'etiket' => 'Form başlığı', 'zorunlu' => true, 'max' => 60],
                ['yol' => 'form.tamam_baslik', 'tip' => 'metin', 'etiket' => 'Gönderildi başlığı', 'zorunlu' => true, 'max' => 60],
                ['yol' => 'form.tamam_metin', 'tip' => 'uzun', 'etiket' => 'Gönderildi metni', 'satir' => 2, 'max' => 240],
            ],
        ],
        'seo' => km_seo_bolumu(),
    ],
];
