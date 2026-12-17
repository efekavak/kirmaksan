<?php
/** Kariyer — content/<dil>/kariyer.json. Başvuru e-postası Site Ayarları'ndaki adrese gider. */
return [
    'dosya'    => 'kariyer',
    'duzen'    => 'wp',
    'site'     => '/kariyer',
    'aciklama' => 'İş ilanı ve başvuru metni. Başvurular Site Ayarları’ndaki e-posta adresine gider.',
    'bolumler' => [
        'ust'  => km_ust_bolumu(),
        'ilan' => [
            'baslik'  => 'İlan',
            'acik'    => true,
            'nerede'  => 'İlan bilgileri ve aranan nitelikler.',
            'alanlar' => [
                ['yol' => 'ilan.baslik', 'tip' => 'metin', 'etiket' => 'İlan başlığı', 'zorunlu' => true, 'max' => 80],
                ['yol' => 'ilan.bilgiler', 'tip' => 'liste', 'etiket' => 'İlan bilgileri', 'oge' => 'Bilgi', 'max_oge' => 10, 'yeni' => ['ad' => '', 'deger' => ''], 'alanlar' => [
                    ['yol' => 'ad', 'tip' => 'metin', 'etiket' => 'Başlık', 'yarim' => true, 'zorunlu' => true, 'max' => 40, 'yer_tutucu' => 'ör. Çalışma şekli'],
                    ['yol' => 'deger', 'tip' => 'metin', 'etiket' => 'Değer', 'yarim' => true, 'zorunlu' => true, 'max' => 120],
                ]],
                ['yol' => 'ilan.nitelik_baslik', 'tip' => 'metin', 'etiket' => 'Nitelikler başlığı', 'zorunlu' => true, 'max' => 60],
                ['yol' => 'ilan.nitelikler', 'tip' => 'liste_metin', 'etiket' => 'Aranan nitelikler', 'oge' => 'Nitelik', 'max' => 200],
            ],
        ],
        'basvuru' => [
            'baslik'  => 'Başvuru',
            'nerede'  => 'Başvuru kutusu ve e-posta düğmesi.',
            'alanlar' => [
                ...km_baslik('basvuru'),
                ['yol' => 'basvuru.konu', 'tip' => 'metin', 'ortak' => true, 'etiket' => 'E-postanın konusu', 'zorunlu' => true, 'max' => 80,
                 'ipucu' => 'Düğmeye basan adayın e-postasının konu satırı; her dilde aynı kalır.'],
            ],
        ],
        'seo' => km_seo_bolumu(),
    ],
];
