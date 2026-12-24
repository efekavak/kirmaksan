<?php
/** Hakkımızda — content/<dil>/hakkimizda.json */
return [
    'dosya'    => 'hakkimizda',
    'duzen'    => 'wp',
    'site'     => '/hakkimizda',
    'aciklama' => 'Hakkımızda sayfasının metinleri ve fotoğrafları.',
    'bolumler' => [
        'ust'    => km_ust_bolumu(),
        'hikaye' => [
            'baslik'  => 'Hikâyemiz',
            'acik'    => true,
            'nerede'  => 'Fotoğraflı tanıtım metni.',
            'alanlar' => [
                ['yol' => 'hikaye.baslik', 'tip' => 'metin', 'etiket' => 'Başlık', 'zorunlu' => true, 'max' => 80],
                km_paragraflar('hikaye.paragraflar', 'Paragraflar', true),
            ],
        ],
        'hikaye-gorsel' => [
            'baslik'  => 'Fotoğraf',
            'yer'     => 'yan',
            'nerede'  => 'Tanıtım metninin yanındaki fotoğraf.',
            'alanlar' => [
                ['yol' => 'hikaye.gorsel', 'tip' => 'gorsel', 'etiket' => 'Fotoğraf', 'zorunlu' => true, 'alt' => 'hikaye.gorsel_alt', 'oran' => 'dikey, 4:5'],
            ],
        ],
        'artilar' => [
            'baslik'  => 'Artılarımız',
            'nerede'  => 'İkonlu kısa maddeler.',
            'alanlar' => [
                ['yol' => 'artilar', 'tip' => 'liste', 'etiket' => 'Maddeler', 'oge' => 'Madde', 'max_oge' => 8, 'yeni' => ['ikon' => 'tik', 'metin' => '', 'aciklama' => ''], 'alanlar' => [
                    ['yol' => 'metin', 'tip' => 'metin', 'etiket' => 'Yazı', 'zorunlu' => true, 'max' => 80],
                    ['yol' => 'aciklama', 'tip' => 'metin', 'etiket' => 'Kısa açıklama', 'max' => 120],
                    ['yol' => 'ikon', 'tip' => 'ikon', 'etiket' => 'İkon'],
                ]],
            ],
        ],
        'misyon' => [
            'baslik'  => 'Misyon ve Vizyon',
            'nerede'  => 'Yan yana iki fotoğraf; metinler fotoğrafın üstünde durur.',
            'alanlar' => [
                ['yol' => 'misyon.baslik', 'tip' => 'metin', 'etiket' => 'Misyon başlığı', 'zorunlu' => true, 'max' => 60],
                ['yol' => 'misyon.metin', 'tip' => 'uzun', 'etiket' => 'Misyon', 'zorunlu' => true, 'satir' => 4, 'max' => 800],
                ['yol' => 'misyon.gorsel', 'tip' => 'gorsel', 'etiket' => 'Misyon fotoğrafı', 'zorunlu' => true, 'oran' => 'yatay, 4:3'],
                ['yol' => 'vizyon.baslik', 'tip' => 'metin', 'etiket' => 'Vizyon başlığı', 'zorunlu' => true, 'max' => 60],
                ['yol' => 'vizyon.metin', 'tip' => 'uzun', 'etiket' => 'Vizyon', 'zorunlu' => true, 'satir' => 4, 'max' => 800],
                ['yol' => 'vizyon.gorsel', 'tip' => 'gorsel', 'etiket' => 'Vizyon fotoğrafı', 'zorunlu' => true, 'oran' => 'yatay, 4:3'],
            ],
        ],
        'fuar' => [
            'baslik'  => 'Fuarlar',
            'nerede'  => 'Fuar fotoğrafları galerisi.',
            'alanlar' => [
                ['yol' => 'fuar.baslik', 'tip' => 'metin', 'etiket' => 'Başlık', 'zorunlu' => true, 'max' => 80],
                ['yol' => 'fuar.gorseller', 'tip' => 'liste', 'izgara' => true, 'etiket' => 'Fotoğraflar', 'oge' => 'Fotoğraf', 'max_oge' => 24, 'yeni' => ['gorsel' => '', 'alt' => ''],
                 'ipucu' => 'Sürükleyerek sıralayın.', 'alanlar' => [
                    ['yol' => 'gorsel', 'tip' => 'gorsel', 'etiket' => 'Fotoğraf', 'zorunlu' => true, 'alt' => 'alt'],
                ]],
            ],
        ],
        'seo' => km_seo_bolumu(),
    ],
];
