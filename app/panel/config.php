<?php
declare(strict_types=1);

/**
 * Kırmaksan — PANEL yapılandırması (Akyol Gümrük çekirdeğinden uyarlandı, 2026-12-17; PANEL-KONTRAT.md).
 * Yalnız /admin yükler; site tarafı app/config.php + app/helpers.php ile çalışır (aynı adlı url()/asset() yardımcıları
 * çakışmasın diye panel sitenin helpers.php'sini YÜKLEMEZ). Sunucuya taşındığında BASE_PATH otomatik boşalır.
 */

date_default_timezone_set('Europe/Istanbul');

define('MK_ROOT', dirname(__DIR__, 2));
define('MK_CONTENT', MK_ROOT . '/content');

// Alt dizinde mi çalışıyoruz? (XAMPP: /kimaksan, canlı: ''). /admin altındaki sayfalar sitenin kökünü baz alır.
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
if (str_ends_with(strtolower($scriptDir), '/admin')) {
    $scriptDir = substr($scriptDir, 0, -6);
}
define('BASE_PATH', $scriptDir === '/' ? '' : $scriptDir);

// Site dört dilli (TR kök, EN /en/, AR /ar/, GR /gr/). Çeviri alan başına: her metin alanının üstünde TR · EN · AR · GR seçimi (alanlar.php).
define('MK_LANGS', ['tr', 'en', 'ar', 'gr']);
const MK_DIL_ADLARI = ['tr' => 'TR', 'en' => 'EN', 'ar' => 'AR', 'gr' => 'GR'];
const MK_DIL_UZUN   = ['tr' => 'Türkçe', 'en' => 'İngilizce', 'ar' => 'Arapça', 'gr' => 'Yunanca'];
define('MK_DEFAULT_LANG', 'tr');

// Kanonik alan adı — canlıya alınırken tek yerden değişir.
define('MK_ORIGIN', 'https://www.kirmaksan.com');

// İletişim formu bildirimi varsayılan alıcısı (Site Ayarları › E-posta'dan değişir). Mesajlar storage/teklifler.jsonl'e yazılır (app/form.php).
define('MK_FORM_TO', 'info@kirmaksan.com.tr');
define('MK_FORM_LOG', MK_ROOT . '/storage/teklifler.jsonl');

define('MK_DEBUG', ($_SERVER['SERVER_NAME'] ?? '') === 'localhost');
if (MK_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
}
