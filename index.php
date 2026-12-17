<?php
declare(strict_types=1);

/* Yerel önizleme (php -S): var olan dosyayı sunucuya bırak. */
if (PHP_SAPI === 'cli-server' && is_file(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
    return false;
}

require __DIR__ . '/app/yardimci.php';
require __DIR__ . '/app/veri.php';
require __DIR__ . '/app/ikon.php';
require __DIR__ . '/app/dil.php';

$yol  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$slug = dil_baslat(trim(rawurldecode(substr($yol, strlen(BASE_PATH))), '/'));

$rotalar = [
    ''           => 'anasayfa',
    'hakkimizda' => 'hakkimizda',
    'referanslar' => 'referanslar',
    'kariyer'    => 'kariyer',
    'servis'     => 'servis',
    'iletisim'   => 'iletisim',
    'urunler'    => 'urunler',
    'tesisler'   => 'urunler',
    'blog'       => 'blog',
];
$sayfa = $rotalar[$slug] ?? null;
/* Ürün sayfaları: urunler/<ad> (app/urunler.php anahtarları) */
if ($sayfa === null && preg_match('#^urunler/([a-z0-9-]+)$#', $slug, $m)) {
    require_once __DIR__ . '/app/urunler.php';
    if (isset(URUN_ICERIK[$m[1]])) { $sayfa = 'urun'; $urunAd = $m[1]; }
}
/* Blog yazıları: blog/<yol> (app/blog.json) */
if ($sayfa === null && preg_match('#^blog/([a-z0-9-]+)$#', $slug, $m)) {
    require_once __DIR__ . '/app/blog.php';
    foreach (blog_yazilar() as $y) { if ($y['yol'] === $m[1]) { $sayfa = 'yazi'; $yaziAd = $m[1]; } }
}
if ($sayfa === null) {
    http_response_code(404);
    $sayfa = '404';
}

ob_start('dil_cevir');
require __DIR__ . '/pages/' . $sayfa . '.php';
