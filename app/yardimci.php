<?php
declare(strict_types=1);

/* Adres yardımcıları. Site alt dizinde de (XAMPP: /kimaksan) kökte de (canlı) çalışır; BASE_PATH kendiliğinden bulunur. */
$kokDizin = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
define('BASE_PATH', $kokDizin === '/' ? '' : $kokDizin);

/* Sayfa adresi; EN/AR/GR'de dil öneki eklenir (app/dil.php). */
function url(string $yol = ''): string
{
    $onek = defined('DIL') ? DIL_AYAR[DIL]['onek'] : '';
    return BASE_PATH . ($onek === '' ? '' : '/' . $onek) . '/' . ltrim($yol, '/');
}

/* Statik dosya; css/js dosya damgalı (önbellek kırma). */
function asset(string $yol): string
{
    $yol = ltrim($yol, '/');
    $dosya = dirname(__DIR__) . '/' . $yol;
    $damga = preg_match('/\.(css|js)$/', $yol) && is_file($dosya) ? '?v=' . filemtime($dosya) : '';
    return BASE_PATH . '/' . $yol . $damga;
}

function e(string $metin): string
{
    return htmlspecialchars($metin, ENT_QUOTES, 'UTF-8');
}
