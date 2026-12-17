<?php
declare(strict_types=1);

/* /sitemap.xml — sabit sayfalar + yayındaki ürünler + yayındaki blog yazıları, üç dilde (hreflang karşılıklarıyla).
   Panel › SEO'daki "Google'da gösterme" işaretli sayfalar girmez; kural admin/cekirdek/seo.php › site_haritasi_adresleri ile aynı. */
require_once __DIR__ . '/blog.php';

$gizli = array_keys(array_filter((array) (icerik('site', 'tr')['seo']['sayfalar'] ?? []), fn($a) => is_array($a) && !empty($a['noindex'])));
$yollar = ['', 'hakkimizda', 'urunler', 'servis', 'referanslar', 'kariyer', 'iletisim'];
if (blog_yazilar() !== []) $yollar[] = 'blog';
foreach (array_keys(URUN_ICERIK) as $u) $yollar[] = 'urunler/' . $u;
foreach (blog_yazilar() as $y) $yollar[] = 'blog/' . $y['yol'];
$yollar = array_values(array_filter($yollar, fn($y) => !in_array($y === '' ? '/' : '/' . $y, $gizli, true)));

$adres = fn(string $dil, string $y): string => $kok_adres . '/' . ltrim((DIL_AYAR[$dil]['onek'] !== '' ? DIL_AYAR[$dil]['onek'] . '/' : '') . $y, '/');

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
foreach ($yollar as $y) {
    foreach (array_keys(DIL_AYAR) as $dil) {
        echo '  <url><loc>' . e($adres($dil, $y)) . '</loc>';
        foreach (DIL_AYAR as $hk => $hd) {
            echo '<xhtml:link rel="alternate" hreflang="' . $hd['lang'] . '" href="' . e($adres($hk, $y)) . '"/>';
        }
        echo '<xhtml:link rel="alternate" hreflang="x-default" href="' . e($adres('tr', $y)) . '"/></url>' . "\n";
    }
}
echo '</urlset>' . "\n";
