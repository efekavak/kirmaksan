<?php
declare(strict_types=1);

/* Çok dil (Efe 2026-12-17): TR kök, EN /en/…, AR /ar/…, GR /gr/… (adresler Türkçe kalır).
   Şablonlara dokunmadan çeviri: sayfa TR üretilir, çıktıdaki her metin parçası ve alt/aria-label/title/placeholder/content
   değeri app/dil/<dil>.json sözlüğünde birebir aranır, bulunursa değiştirilir; bulunmazsa Türkçe kalır.
   Sözlük anahtarları: araclar dışında, scratchpad'deki çıkarma betiğiyle TR sayfalardan toplanır. */

const DIL_AYAR = [
    'tr' => ['onek' => '',   'lang' => 'tr', 'dir' => 'ltr', 'og' => 'tr_TR'],
    'en' => ['onek' => 'en', 'lang' => 'en', 'dir' => 'ltr', 'og' => 'en_GB'],
    'ar' => ['onek' => 'ar', 'lang' => 'ar', 'dir' => 'rtl', 'og' => 'ar_AR'],
    'gr' => ['onek' => 'gr', 'lang' => 'el', 'dir' => 'ltr', 'og' => 'el_GR'],
];

/* Adresin başındaki dil önekini ayırır; DIL ve SAYFA_YOL sabitlerini tanımlar. */
function dil_baslat(string $slug): string
{
    $dil = 'tr';
    if (preg_match('#^(en|ar|gr)(?:/(.*))?$#', $slug, $m)) {
        $dil = $m[1];
        $slug = $m[2] ?? '';
    }
    define('DIL', $dil);
    define('SAYFA_YOL', $slug);
    return $slug;
}

/* Bu sayfanın başka dildeki adresi */
function dil_url(string $dil): string
{
    $onek = DIL_AYAR[$dil]['onek'];
    return BASE_PATH . ($onek === '' ? '' : '/' . $onek) . '/' . SAYFA_YOL;
}

function dil_anahtar(string $metin): string
{
    return trim((string) preg_replace('/\s+/u', ' ', html_entity_decode($metin, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
}

/* Çıktı tamponu: TR dışındaki dillerde metinleri sözlükten çevirir. */
function dil_cevir(string $html): string
{
    if (DIL === 'tr') return $html;
    $dosya = __DIR__ . '/dil/' . DIL . '.json';
    $sozluk = is_file($dosya) ? (json_decode((string) file_get_contents($dosya), true) ?: []) : [];
    if (!$sozluk) return $html;

    $parcalar = preg_split('#(<script\b.*?</script>|<style\b.*?</style>)#si', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
    foreach ($parcalar as $i => $p) {
        if ($i % 2 === 1) continue; // script/style olduğu gibi
        $p = preg_replace_callback('#>([^<]+)<#u', function ($m) use ($sozluk) {
            $k = dil_anahtar($m[1]);
            if ($k === '' || !isset($sozluk[$k])) return $m[0];
            preg_match('#^\s*#u', $m[1], $bas);
            preg_match('#\s*$#u', $m[1], $son);
            return '>' . $bas[0] . e($sozluk[$k]) . $son[0] . '<';
        }, $p);
        $p = preg_replace_callback('#\b(alt|aria-label|title|placeholder|content)="([^"]*)"#u', function ($m) use ($sozluk) {
            $k = dil_anahtar($m[2]);
            return isset($sozluk[$k]) ? $m[1] . '="' . e($sozluk[$k]) . '"' : $m[0];
        }, $p);
        $parcalar[$i] = $p;
    }
    return implode('', $parcalar);
}
