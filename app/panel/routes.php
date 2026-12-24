<?php
declare(strict_types=1);

/**
 * Sitenin sayfaları (panel için: bağlantı seçimi, SEO, site haritası, "adres canlı mı").
 * Asıl yönlendirici kökteki index.php. Adresler dört dilde aynıdır (EN /en/…, AR /ar/…, GR /gr/… öneki alır), bu yüzden yalnız TR listelenir.
 * Ürün adresleri urunler.json'dan (yayında olmayan ürünün adresi yok). Anahtar: başta / olmadan yol; '' ana sayfa.
 */
$urunler = [];
$veri = json_decode((string) @file_get_contents(MK_CONTENT . '/tr/urunler.json'), true);
foreach ($veri['urunler'] ?? [] as $u) {
    if (($u['durum'] ?? 'yayinda') === 'yayinda') {
        $urunler['urunler/' . $u['key']] = 'Ürün — ' . (string) ($u['ad'] ?? '');
    }
}

return [
    'tr' => [
        ''            => 'Ana Sayfa',
        'hakkimizda'  => 'Hakkımızda',
        'urunler'     => 'Ürünler',
    ] + $urunler + [
        'servis'      => 'Servis',
        'referanslar' => 'Referanslar',
        'kariyer'     => 'Kariyer',
        'blog'        => 'Blog',
        'iletisim'    => 'İletişim',
    ],
];
