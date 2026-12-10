<?php
declare(strict_types=1);

/* Yerel önizleme (php -S): var olan statik dosyayı sunucu versin (.php dosyaları hep yönlendiriciden geçer). */
$__dosya = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (PHP_SAPI === 'cli-server' && !str_ends_with($__dosya, '.php') && is_file(__DIR__ . $__dosya)) {
    return false;
}

require __DIR__ . '/app/config.php';
require __DIR__ . '/app/helpers.php';
require __DIR__ . '/app/veri.php';
require __DIR__ . '/app/yonlendirmeler.php';

$istek = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/');
$ham   = substr($istek, strlen(BASE_PATH));
$yol   = trim($ham, '/');
$qs    = (string) ($_SERVER['QUERY_STRING'] ?? '');

/* Tek adımda kanonik adres: .php uzantısı, index.php ve sondaki / atılır; eski sitenin adresleri yeni karşılığına. */
$hedef = $yol;
if ($hedef === 'index.php' || $hedef === 'index') {
    $hedef = '';
}
$hedef = preg_replace('~\.php$~', '', $hedef);
$hedef = km_yonlendirmeler()[$hedef] ?? $hedef;
if ($hedef !== $yol || ($yol !== '' && str_ends_with($ham, '/'))) {
    header('Location: ' . url($hedef) . ($qs !== '' ? '?' . $qs : ''), true, 301);
    exit;
}

if ($yol === 'robots.txt') {
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\n" . (KM_CANLI ? "Disallow:\n\nSitemap: " . mutlak('sitemap.xml') . "\n" : "Disallow: /\n");
    exit;
}

$sayfalar = km_sayfalar();
define('KM_YOL', $yol);

if (!isset($sayfalar[$yol])) {
    http_response_code(404);
    render('404', ['sayfa' => ['title' => 'Sayfa bulunamadı | Kırmaksan', 'desc' => 'Aradığınız sayfa bulunamadı.', 'noindex' => true]]);
    exit;
}

$sayfa = $sayfalar[$yol];
render($sayfa['sablon'] ?? 'yapim', ['sayfa' => $sayfa]);
