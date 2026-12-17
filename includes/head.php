<?php
/* Başlık ve açıklama: sayfa vermezse Site Ayarları › SEO'daki varsayılanlar */
$sayfa_baslik   = $sayfa_baslik ?? seo_baslik('');
$sayfa_aciklama = ($sayfa_aciklama ?? '') ?: (string) ic('site', 'seo.aciklama');
?>
<!doctype html>
<html lang="<?= DIL_AYAR[DIL]['lang'] ?>" dir="<?= DIL_AYAR[DIL]['dir'] ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($sayfa_baslik) ?></title>
<meta name="description" content="<?= e($sayfa_aciklama) ?>">
<?php if (!empty($noindex)): ?><meta name="robots" content="noindex, follow">
<?php endif; ?>
<meta property="og:type" content="website">
<meta property="og:locale" content="<?= DIL_AYAR[DIL]['og'] ?>">
<?php foreach (DIL_AYAR as $hk => $hd): ?><link rel="alternate" hreflang="<?= $hd['lang'] ?>" href="<?= e((isset($_SERVER['HTTP_HOST']) ? ((($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] : '') . dil_url($hk)) ?>">
<?php endforeach; ?>
<meta property="og:site_name" content="<?= e(SITE['ad']) ?>">
<meta property="og:title" content="<?= e($sayfa_baslik) ?>">
<meta property="og:description" content="<?= e($sayfa_aciklama) ?>">
<meta name="theme-color" content="#212121">
<link rel="preload" href="<?= asset('assets/fonts/arimo-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= asset('assets/img/zeytin-hat-poster.jpg') ?>" as="image">
<link rel="stylesheet" href="<?= asset('assets/css/site.css') ?>">
<script src="<?= asset('assets/js/site.js') ?>" defer></script>
<?php $ga4 = (string) ic('site', 'analitik.ga4'); if (empty($noindex) && preg_match('/^G-[A-Z0-9]{4,16}$/', $ga4)): /* Site Ayarları › Ölçüm: yalnız kimlik alınır, kod burada */ ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= $ga4 ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= $ga4 ?>');</script>
<?php endif; ?>
</head>
<body>
<a class="atla" href="#icerik">İçeriğe geç</a>
