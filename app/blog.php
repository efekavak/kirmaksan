<?php
declare(strict_types=1);

/* Blog yazıları: content/<dil>/blog.json › yazilar (panelden yönetilir, yeniden eskiye). Sitede yalnız yayındaki ve
   tarihi gelmiş yazılar görünür; taslak ve zamanlanmış yazının sayfası açılmaz. Şablonlar eski anahtarları kullanır. */
function blog_yazilar(): array
{
    static $yazilar = null;
    if ($yazilar !== null) return $yazilar;
    $tr = [];
    foreach (icerik('blog', 'tr') as $y) $tr[$y['slug']] = $y;   // başlık kimlikleri (içindekiler) TR metinden
    $yazilar = [];
    foreach (icerik('blog') as $y) {
        if (($y['durum'] ?? 'yayinda') !== 'yayinda' || (string) $y['date'] > date('Y-m-d')) continue;
        $yazilar[] = [
            'yol' => $y['slug'], 'baslik' => $y['title'], 'ozet' => $y['ozet'], 'tarih' => $y['date'],
            'gorsel' => $y['image'], 'gorsel_alt' => $y['image_alt'] ?? '', 'icerik' => $y['icerik'],
            'meta_title' => $y['meta_title'] ?? '', 'meta_description' => $y['meta_description'] ?? '',
            'tr_icerik' => $tr[$y['slug']]['icerik'] ?? $y['icerik'],
        ];
    }
    if (isset($GLOBALS['ONIZLEME_YAZI'])) {   // panel önizlemesi: aynı adresli yazının yerine geçer
        $yazilar = array_values(array_filter($yazilar, fn($y) => $y['yol'] !== $GLOBALS['ONIZLEME_YAZI']['yol']));
        $yazilar[] = $GLOBALS['ONIZLEME_YAZI'];
    }
    usort($yazilar, fn($a, $b) => strcmp($b['tarih'], $a['tarih']));
    return $yazilar;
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
    $metin = trim(html_entity_decode(strip_tags(str_replace('><', '> <', $yazi['tr_icerik'])), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    return max(1, (int) round(count(preg_split('/\s+/u', $metin)) / 200));
}

function baslik_id(string $metin): string
{
    $metin = strtr(mb_strtolower($metin, 'UTF-8'), ['ç' => 'c', 'ğ' => 'g', 'ı' => 'i', 'ö' => 'o', 'ş' => 's', 'ü' => 'u', 'â' => 'a', 'î' => 'i', 'û' => 'u']);
    return trim(preg_replace('/[^a-z0-9]+/', '-', $metin), '-');
}

/* Yazının ara başlıkları (içindekiler): [kimlik, metin]; kimlik TR başlıktan, metin sayfanın dilinden */
function yazi_basliklari(array $yazi): array
{
    preg_match_all('#<h2[^>]*>(.*?)</h2>#su', $yazi['tr_icerik'], $tr);
    preg_match_all('#<h2[^>]*>(.*?)</h2>#su', $yazi['icerik'], $bu);
    $liste = [];
    foreach ($bu[1] as $i => $h) {
        $duz = fn(string $s): string => trim(html_entity_decode(strip_tags($s), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $liste[] = [baslik_id($duz($tr[1][$i] ?? $h)), $duz($h)];
    }
    return $liste;
}

/* Yazı metni: kayıtlı HTML (panelde temizlenmiş) + başlık kimlikleri, liste sınıfı, tembel görsel, site köküne göre görsel yolu */
function yazi_html(array $yazi): string
{
    $kimlikler = array_column(yazi_basliklari($yazi), 0);
    $i = 0;
    $html = preg_replace_callback('#<h2>#', function () use (&$i, $kimlikler) { return '<h2 id="' . ($kimlikler[$i++] ?? '') . '">'; }, $yazi['icerik']);
    $html = str_replace(['<ul>', '<ol>'], ['<ul class="ic-liste">', '<ol class="ic-liste">'], $html);
    $html = preg_replace_callback('#<img src="(assets/[^"]+)"#', fn($m) => '<img src="' . asset($m[1]) . '"', $html);
    return str_replace('<img ', '<img loading="lazy" ', $html);
}
