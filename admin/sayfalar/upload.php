<?php
declare(strict_types=1);

/**
 * Görsel yükleme ucu — görsel penceresi buraya POST eder, JSON döner.
 * Kabuğun çıktı tamponu atılır: bu uç HTML değil yalnız JSON üretir.
 */
ob_end_clean();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$yanit = static function (bool $ok, array $veri = []): never {
    echo json_encode(['ok' => $ok] + $veri, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
};

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    $yanit(false, ['mesaj' => 'Bu adres yalnız görsel yüklemek içindir.']);
}
if (!oturum_jeton_gecerli($_POST['jeton'] ?? null)) {
    $yanit(false, ['mesaj' => 'Oturum süresi doldu. Sayfayı yenileyip tekrar deneyin.']);
}

try {
    $yol = gorsel_yukle($_FILES['dosya'] ?? null);
    $yanit(true, ['yol' => $yol, 'url' => gorsel_onizleme($yol), 'ad' => basename($yol)]);
} catch (RuntimeException $h) {
    $yanit(false, ['mesaj' => $h->getMessage()]);
}
