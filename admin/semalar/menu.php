<?php
/** Menü — content/<dil>/site.json › menu. $arg['bolum']: ust | footer. Ürün bağlantıları Ürünler ekranından gelir. */
$bolum = (string) ($arg['bolum'] ?? 'ust');
$liste = static fn(string $yol, int $max, string $ipucu): array => ['yol' => $yol, 'tip' => 'liste', 'satir_ici' => true, 'etiket' => 'Bağlantılar', 'oge' => 'Bağlantı',
    'min' => 1, 'max_oge' => $max, 'yeni' => ['ad' => '', 'href' => '/'], 'ipucu' => $ipucu . ' Soldaki tutamaçtan sürükleyerek sıralayın.', 'alanlar' => [
        ['yol' => 'ad', 'tip' => 'metin', 'etiket' => 'Menüde görünen ad', 'yarim' => true, 'zorunlu' => true, 'max' => 40],
        ['yol' => 'href', 'tip' => 'baglanti', 'etiket' => 'Açılan sayfa', 'ipucu' => '', 'yarim' => true, 'ek' => ['/#sss' => 'Ana Sayfa › Sıkça Sorulan Sorular']],
        ['yol' => 'gizli', 'tip' => 'onay', 'etiket' => 'Bu bağlantıyı gizle', 'satir_gorunurluk' => true],
    ]];
$ad = static fn(string $yol, string $etiket): array => ['yol' => $yol, 'tip' => 'metin', 'etiket' => $etiket, 'yarim' => true, 'zorunlu' => true, 'max' => 30];
return [
    'dosya'    => 'site',
    'site'     => '/',
    'onizleme' => $bolum,
    'yayinla_not' => 'Kaydettiğiniz anda sitenin bütün sayfalarında görünür.',
    'aciklama' => $bolum === 'footer' ? 'Footer’ın son sütunu. Ürün sütunları Ürünler ekranından, sosyal hesaplar Site Ayarları’ndan gelir.'
        : 'Header’daki ve mobil menüdeki başlıklar.',
    'bolumler' => $bolum === 'footer' ? [
        'footer' => ['baslik' => 'Footer Bağlantıları', 'acik' => true, 'alanlar' => [
            $ad('menu.footer_ad', 'Sütun başlığı'),
            $liste('menu.footer', 10, 'Footer’daki sırasıyla.'),
        ]],
    ] : [
        'ust' => ['baslik' => 'Menü Başlıkları', 'acik' => true, 'alanlar' => [
            $ad('menu.anasayfa', 'Ana sayfa'),
            $ad('menu.kurumsal_ad', 'Kurumsal menüsü'),
            $ad('menu.urunler', 'Ürünler menüsü'),
            $ad('menu.iletisim', 'İletişim'),
            $ad('menu.dugme', 'Teklif düğmesi') + ['ipucu' => 'İletişim sayfasını açar.'],
        ]],
        'kurumsal' => ['baslik' => 'Kurumsal Açılır Menüsü', 'acik' => true, 'alanlar' => [
            $liste('menu.kurumsal', 8, 'Kurumsal başlığının altında açılır.'),
        ]],
    ],
];
