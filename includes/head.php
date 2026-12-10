<?php
/**
 * Belge başı: meta, OG, şema. Beklenen: $sayfa (title, desc, noindex). İsteğe bağlı: $ekSema (ek JSON-LD dizileri).
 * Alan adı (KM_ORIGIN) belli değilken canonical, og:url ve şemada url/@id/logo basılmaz (kelime haritası kuralı).
 */
$site    = km_site();
$noindex = !empty($sayfa['noindex']) || !KM_CANLI;
$hata    = http_response_code() === 404;
$kanonik = $hata ? '' : mutlak(KM_YOL);
$telSema = '+90' . ltrim(preg_replace('/\D/', '', $site['telefon']), '0');

$kurum = array_filter([
    '@type'        => 'Organization',
    '@id'          => KM_ORIGIN !== '' ? mutlak('') . '#kurum' : null,
    'name'         => $site['marka'],
    'description'  => $site['tanim'],
    'url'          => KM_ORIGIN !== '' ? mutlak('') : null,
    'logo'         => KM_ORIGIN !== '' ? mutlak($site['logo']) : null,
    'foundingDate' => $site['kurulus'],
    'founder'      => ['@type' => 'Person', 'name' => $site['kurucu']['ad'], 'jobTitle' => $site['kurucu']['unvan']],
    'telephone'    => $telSema,
    'email'        => $site['eposta'],
    'address'      => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => $site['ofis']['adres'],
        'addressLocality' => $site['ofis']['ilce'],
        'addressRegion'   => $site['ofis']['il'],
        'addressCountry'  => 'TR',
    ],
    'location'     => [
        '@type'   => 'Place',
        'name'    => $site['fabrika']['ad'],
        'address' => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => $site['fabrika']['adres'],
            'addressLocality' => $site['fabrika']['ilce'],
            'addressRegion'   => $site['fabrika']['il'],
            'addressCountry'  => 'TR',
        ],
    ],
    'sameAs'       => array_column($site['sosyal'], 'href'),
]);
$graf = ['@context' => 'https://schema.org', '@graph' => [$kurum]];
if (KM_ORIGIN !== '') {
    $graf['@graph'][] = ['@type' => 'WebSite', '@id' => mutlak('') . '#site', 'url' => mutlak(''), 'name' => $site['marka'], 'inLanguage' => 'tr-TR', 'publisher' => ['@id' => mutlak('') . '#kurum']];
}
?>
<!doctype html>
<html lang="tr" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($sayfa['title']) ?></title>
<meta name="description" content="<?= e($sayfa['desc']) ?>">
<?php if ($noindex): ?><meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<?php if ($kanonik !== ''): ?><link rel="canonical" href="<?= e($kanonik) ?>">
<meta property="og:url" content="<?= e($kanonik) ?>">
<?php endif; ?>
<meta name="theme-color" content="#EEF0F1">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e($site['marka']) ?>">
<meta property="og:title" content="<?= e($sayfa['title']) ?>">
<meta property="og:description" content="<?= e($sayfa['desc']) ?>">
<meta property="og:locale" content="tr_TR">
<?php /* Adres CSS'teki @font-face ile birebir aynı (damgasız), yoksa font iki kez iner. */ ?>
<link rel="preload" href="<?= e(BASE_PATH . '/assets/fonts/onest-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= e(BASE_PATH . '/assets/fonts/onest-latin-ext.woff2') ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset('assets/css/main.css')) ?>">
<script>document.documentElement.classList.replace('no-js', 'js');</script>
<script type="application/ld+json"><?= json_encode($graf, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php foreach ($ekSema ?? [] as $sema): ?>
<script type="application/ld+json"><?= json_encode($sema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php endforeach; ?>
<script src="<?= e(asset('assets/js/app.js')) ?>" defer></script>
</head>
<body>
<a class="atla" href="#icerik">İçeriğe geç</a>
