<?php
$sayfa_baslik   = $sayfa_baslik ?? 'Kırmaksan | Zeytinyağı Fabrikası Makineleri ve Tesis Kurulumu';
$sayfa_aciklama = $sayfa_aciklama ?? 'Butik tesisten 400 ton/gün zeytinyağı fabrikasına; dekantör, separatör, malaksör, kurulum ve servis. 2012\'den beri Balıkesir Edremit.';
?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($sayfa_baslik) ?></title>
<meta name="description" content="<?= e($sayfa_aciklama) ?>">
<meta property="og:type" content="website">
<meta property="og:locale" content="tr_TR">
<meta property="og:site_name" content="<?= e(SITE['ad']) ?>">
<meta property="og:title" content="<?= e($sayfa_baslik) ?>">
<meta property="og:description" content="<?= e($sayfa_aciklama) ?>">
<meta name="theme-color" content="#212121">
<link rel="preload" href="<?= asset('assets/fonts/arimo-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= asset('assets/img/zeytin-hat-poster.jpg') ?>" as="image">
<link rel="stylesheet" href="<?= asset('assets/css/site.css') ?>">
<script src="<?= asset('assets/js/site.js') ?>" defer></script>
</head>
<body>
<a class="atla" href="#icerik">İçeriğe geç</a>
