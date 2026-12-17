<?php
/** Ürünler sayfası — content/<dil>/urunler.json › sayfa, gruplar, seo. Ürünlerin kendisi Ürünler menüsünde. */
return [
    'dosya'    => 'urunler',
    'duzen'    => 'wp',
    'site'     => '/urunler',
    'aciklama' => 'Ürünler sayfasının başı ve grup başlıkları. Ürünler kendi ekranlarında düzenlenir.',
    'bolumler' => [
        'ust'     => km_ust_bolumu(),
        'gruplar' => [
            'baslik'  => 'Ürün Grupları',
            'nerede'  => 'Ürünler sayfasında, menüde ve ürün sayfalarının altındaki “Diğer …” bölümünde.',
            'alanlar' => [
                ['yol' => 'gruplar', 'tip' => 'liste', 'etiket' => 'Gruplar', 'oge' => 'Grup', 'sabit' => true, 'siralama' => false, 'alanlar' => [
                    ['yol' => 'ad', 'tip' => 'metin', 'etiket' => 'Menüdeki adı', 'zorunlu' => true, 'max' => 50],
                    ['yol' => 'baslik', 'tip' => 'metin', 'etiket' => 'Sayfadaki başlığı', 'zorunlu' => true, 'max' => 60],
                    ['yol' => 'diger', 'tip' => 'metin', 'etiket' => 'Ürün sayfasının altındaki başlık', 'zorunlu' => true, 'max' => 60, 'ipucu' => 'ör. Diğer Makineler'],
                ]],
            ],
        ],
        'seo' => km_seo_bolumu(),
    ],
];
