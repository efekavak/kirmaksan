<?php
declare(strict_types=1);

/* Blog yazıları: app/blog.json (mevcut kirmaksan.com yazılarından, yeniden eskiye). Blok türleri: p, h2, h3, ul, img. */
function blog_yazilar(): array
{
    static $yazilar = null;
    return $yazilar ??= json_decode((string) file_get_contents(__DIR__ . '/blog.json'), true);
}

function tr_tarih(string $iso): string
{
    $aylar = ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
    [$y, $a, $g] = array_map('intval', explode('-', $iso));
    return $g . ' ' . $aylar[$a - 1] . ' ' . $y;
}

/* Okuma süresi: dakikada ~200 kelime */
function okuma_suresi(array $yazi): int
{
    $kelime = 0;
    foreach ($yazi['bloklar'] as $b) {
        $kelime += count(preg_split('/\s+/u', trim(is_array($b['v']) ? implode(' ', $b['v']) : $b['v'])));
    }
    return max(1, (int) round($kelime / 200));
}

function baslik_id(string $metin): string
{
    $metin = strtr(mb_strtolower($metin, 'UTF-8'), ['ç' => 'c', 'ğ' => 'g', 'ı' => 'i', 'ö' => 'o', 'ş' => 's', 'ü' => 'u', 'â' => 'a', 'î' => 'i', 'û' => 'u']);
    return trim(preg_replace('/[^a-z0-9]+/', '-', $metin), '-');
}
