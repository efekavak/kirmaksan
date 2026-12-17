<?php
/** Servis — content/<dil>/servis.json */
return [
    'dosya'    => 'servis',
    'duzen'    => 'wp',
    'site'     => '/servis',
    'aciklama' => 'Servis sayfasının metinleri ve fotoğrafı.',
    'bolumler' => [
        'ust'       => km_ust_bolumu(),
        'hizmetler' => [
            'baslik'  => 'Servis Hizmetleri',
            'acik'    => true,
            'nerede'  => 'Fotoğrafın yanındaki hizmet listesi.',
            'alanlar' => [
                ['yol' => 'hizmetler.baslik', 'tip' => 'metin', 'etiket' => 'Başlık', 'zorunlu' => true, 'max' => 80],
                ['yol' => 'hizmetler.liste', 'tip' => 'liste', 'etiket' => 'Hizmetler', 'oge' => 'Hizmet', 'max_oge' => 10, 'yeni' => ['ad' => '', 'metin' => ''], 'alanlar' => [
                    ['yol' => 'ad', 'tip' => 'metin', 'etiket' => 'Hizmet', 'zorunlu' => true, 'max' => 60],
                    ['yol' => 'metin', 'tip' => 'uzun', 'etiket' => 'Açıklama', 'satir' => 3, 'max' => 500],
                ]],
            ],
        ],
        'gorsel' => [
            'baslik'  => 'Fotoğraf',
            'yer'     => 'yan',
            'alanlar' => [
                ['yol' => 'hizmetler.gorsel', 'tip' => 'gorsel', 'etiket' => 'Fotoğraf', 'zorunlu' => true, 'alt' => 'hizmetler.gorsel_alt'],
            ],
        ],
        'muhendislik' => [
            'baslik'  => 'Mühendislik Hizmetleri',
            'nerede'  => 'Paragraflar ve kapsam listesi.',
            'alanlar' => [
                ['yol' => 'muhendislik.baslik', 'tip' => 'metin', 'etiket' => 'Başlık', 'zorunlu' => true, 'max' => 80],
                km_paragraflar('muhendislik.paragraflar'),
                ['yol' => 'muhendislik.kapsam', 'tip' => 'liste_metin', 'etiket' => 'Kapsam', 'oge' => 'Madde', 'max' => 80],
            ],
        ],
        'seo' => km_seo_bolumu(),
    ],
];
