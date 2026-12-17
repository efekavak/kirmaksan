<?php
/** Referanslar — content/<dil>/referanslar.json */
return [
    'dosya'    => 'referanslar',
    'duzen'    => 'wp',
    'site'     => '/referanslar',
    'aciklama' => 'Kurulum yaptığınız fabrikalar ve fotoğrafları.',
    'bolumler' => [
        'ust'         => km_ust_bolumu(),
        'referanslar' => [
            'baslik'  => 'Referanslar',
            'acik'    => true,
            'nerede'  => 'Her fabrika ayrı bir fotoğraf galerisi.',
            'alanlar' => [
                ['yol' => 'referanslar', 'tip' => 'liste', 'etiket' => 'Fabrikalar', 'oge' => 'Fabrika', 'max_oge' => 40, 'yeni' => ['ad' => '', 'gorseller' => []],
                 'ipucu' => 'Sürükleyerek sıralayın.', 'alanlar' => [
                    ['yol' => 'ad', 'tip' => 'metin', 'etiket' => 'Fabrikanın adı', 'zorunlu' => true, 'max' => 100],
                    ['yol' => 'gorseller', 'tip' => 'liste', 'izgara' => true, 'etiket' => 'Fotoğraflar', 'oge' => 'Fotoğraf', 'min' => 1, 'max_oge' => 30, 'yeni' => ['gorsel' => ''], 'alanlar' => [
                        ['yol' => 'gorsel', 'tip' => 'gorsel', 'etiket' => 'Fotoğraf', 'zorunlu' => true],
                    ]],
                ]],
            ],
        ],
        'seo' => km_seo_bolumu(),
    ],
];
