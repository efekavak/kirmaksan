<?php
declare(strict_types=1);

/**
 * Kırmaksan — yapılandırma.
 * XAMPP'ta alt dizinde (/kirmaksan), php -S ile ve canlıda kökte çalışır; BASE_PATH kendiliğinden ayarlanır.
 */

date_default_timezone_set('Europe/Istanbul');

define('KM_ROOT', dirname(__DIR__));

$kokDizin = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
define('BASE_PATH', $kokDizin === '/' ? '' : $kokDizin);

/* Kanonik alan adı: müşteri kararı bekleniyor (.com mu .com.tr mi). Boşken canonical, og:url, şema @id/url basılmaz. */
define('KM_ORIGIN', '');

/* Arama motorlarına yalnız asıl alan adında ve alan adı belliyken açık; yerelde noindex + Disallow. */
define('KM_CANLI', KM_ORIGIN !== '' && strtolower($_SERVER['HTTP_HOST'] ?? '') === parse_url(KM_ORIGIN, PHP_URL_HOST));

define('KM_DEBUG', in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true));
if (KM_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
}
