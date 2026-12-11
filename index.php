<?php
declare(strict_types=1);

/* Yerel önizleme (php -S): var olan dosyayı sunucuya bırak. */
if (PHP_SAPI === 'cli-server' && is_file(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
    return false;
}

require __DIR__ . '/app/yardimci.php';
require __DIR__ . '/app/veri.php';
require __DIR__ . '/app/ikon.php';

$yol  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$slug = trim(rawurldecode(substr($yol, strlen(BASE_PATH))), '/');

$rotalar = [
    '' => 'anasayfa',
];
$sayfa = $rotalar[$slug] ?? null;
if ($sayfa === null) {
    http_response_code(404);
    $sayfa = 'anasayfa'; // 404 sayfası iç sayfalarla birlikte gelecek
}

require __DIR__ . '/pages/' . $sayfa . '.php';
