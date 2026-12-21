<?php
declare(strict_types=1);

/* Yerel önizleme (php -S): var olan dosyayı sunucuya bırak. */
if (PHP_SAPI === 'cli-server' && is_file(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
    return false;
}

require __DIR__ . '/app/yardimci.php';
require __DIR__ . '/app/dil.php';

$yol  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$ham  = trim(rawurldecode(substr($yol, strlen(BASE_PATH))), '/');

/* Panel yerelde php -S ile: /admin isteği panelin kendi giriş dosyasına */
if (PHP_SAPI === 'cli-server' && preg_match('#^admin(/|$)#', $ham)) {
    require __DIR__ . '/admin/index.php';
    return;
}

defined('MK_ROOT') || define('MK_ROOT', __DIR__);
require_once __DIR__ . '/app/panel/ortak.php';   // önizleme jetonu ve bulunamayan adres kaydı (panelle ortak)
$kok_adres = (((($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'www.kirmaksan.com')) . BASE_PATH;

/* Panel › SEO › Yönlendirmeler (content/yonlendirmeler.json): eski adres tek adımda yenisine */
$ham_yol = '/' . $ham;
foreach ((is_file(__DIR__ . '/content/yonlendirmeler.json') ? json_decode((string) file_get_contents(__DIR__ . '/content/yonlendirmeler.json'), true) : null) ?: [] as $y) {
    if (is_array($y) && rtrim((string) ($y['kaynak'] ?? ''), '/') === rtrim($ham_yol, '/') && $ham_yol !== '/') {
        $hedef = (string) $y['hedef'];
        header('Location: ' . (preg_match('#^https?://#i', $hedef) ? $hedef : $kok_adres . $hedef), true, (int) ($y['tip'] ?? 301) === 302 ? 302 : 301);
        return;
    }
}

if ($ham === 'robots.txt') {
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nDisallow: /admin/\n\nSitemap: {$kok_adres}/sitemap.xml\n";
    return;
}

$slug = dil_baslat($ham);

require __DIR__ . '/app/veri.php';
require __DIR__ . '/app/ikon.php';
require __DIR__ . '/app/kimlik.php';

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
/* Ürün sayfaları: urunler/<ad> (content/tr/urunler.json › yayındaki ürünler) */
if ($sayfa === null && preg_match('#^urunler/([a-z0-9-]+)$#', $slug, $m)) {
    if (isset(URUN_ICERIK[$m[1]])) { $sayfa = 'urun'; $urunAd = $m[1]; }
}
/* Panelin "Önizle" düğmesi: blog/<yol>?preview=<jeton> taslağı ya da kaydedilmemiş hâli gösterir (1 saat, noindex) */
require_once __DIR__ . '/app/blog.php';
if (preg_match('#^blog/([a-z0-9-]+)$#', $slug, $m) && ($on = onizleme_oku((string) ($_GET['preview'] ?? ''))) && ($on['tur'] ?? '') === 'blog') {
    $o = (array) $on['yazi'];
    $GLOBALS['ONIZLEME_YAZI'] = ['yol' => $m[1], 'baslik' => (string) ($o['title'] ?? ''), 'ozet' => (string) ($o['ozet'] ?? ''), 'tarih' => (string) ($o['date'] ?? date('Y-m-d')),
        'gorsel' => (string) ($o['image'] ?? ''), 'gorsel_alt' => (string) ($o['image_alt'] ?? ''), 'icerik' => (string) ($o['icerik'] ?? ''),
        'meta_title' => (string) ($o['meta_title'] ?? ''), 'meta_description' => (string) ($o['meta_description'] ?? ''), 'tr_icerik' => (string) ($o['icerik'] ?? '')];
    $sayfa = 'yazi'; $yaziAd = $m[1]; $noindex = true;
}
/* Blog yazıları: blog/<yol> (content/tr/blog.json › yayındaki yazılar) */
if ($sayfa === null && preg_match('#^blog/([a-z0-9-]+)$#', $slug, $m)) {
    foreach (blog_yazilar() as $y) { if ($y['yol'] === $m[1]) { $sayfa = 'yazi'; $yaziAd = $m[1]; } }
}
if ($slug === 'sitemap.xml') {
    require __DIR__ . '/app/site-haritasi.php';
    return;
}
/* GEÇİCİ (Arda 2026-12-21): yeni kimlikte ana sayfa ve Kurumsal sayfaları (Hakkımızda, Referanslar, Kariyer, Blog) yayında.
   Ürün, servis ve iletişim adresleri ana sayfadaki ilgili bölüme geçici olarak (302) döner; o sayfalar yeni kimlikle kurulunca bu blok kalkar. */
if ($sayfa !== null && !in_array($sayfa, ['anasayfa', 'hakkimizda', 'referanslar', 'kariyer', 'blog', 'yazi'], true) && empty($GLOBALS['ONIZLEME_YAZI'])) {
    $capa = ['urunler' => '#urunler', 'urun' => '#urunler', 'iletisim' => '#iletisim'][$sayfa] ?? '';
    header('Location: ' . url() . $capa, true, 302);
    return;
}
if ($sayfa === null) {
    http_response_code(404);
    bulunamadi_kaydet($ham_yol);
    $sayfa = '404';
    $noindex = true;
}

ob_start('dil_cevir');
require __DIR__ . '/pages/' . $sayfa . '.php';
