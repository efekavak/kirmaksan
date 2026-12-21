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
<?php /* Yeni kimlik (Arda 2026-12-21): Outfit + ana.css / ana.js. Eski site.css / site.js yalnız kapalı duran alt sayfalar için depoda. */ ?>
<link rel="preload" href="<?= asset('assets/fonts/Outfit-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= asset('assets/fonts/Outfit-latin-ext.woff2') ?>" as="font" type="font/woff2" crossorigin>
<?php if (!empty($on_yukle)): ?><link rel="preload" href="<?= asset($on_yukle) ?>" as="image">
<?php endif; ?>
<script>document.documentElement.classList.add('js');</script>
<link rel="stylesheet" href="<?= asset('assets/css/ana.css') ?>">
<script src="<?= asset('assets/js/ana.js') ?>" defer></script>
<?php
/* Ölçüm (panel › SEO › Ölçüm ve doğrulama): Consent Mode v2 — ziyaretçi bantta "Kabul et" diyene kadar izinsiz.
   noindex sayfalarda (404, önizleme) ölçüm yapılmaz, bant da çıkmaz; footer aynı kararı $GLOBALS['OLCUM']'dan okur. */
$olcum = $GLOBALS['OLCUM'] = empty($noindex) ? olcum_kodlari() : [];
if ($olcum): ?>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}
gtag('consent','default',{ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied',analytics_storage:'denied',wait_for_update:500});
try{if(localStorage.getItem('mk_cerez')==='kabul'){gtag('consent','update',{ad_storage:'granted',ad_user_data:'granted',ad_personalization:'granted',analytics_storage:'granted'});}}catch(e){}</script>
<?php if ($olcum['gtm'] !== ''): ?>
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',<?= json_encode($olcum['gtm']) ?>);</script>
<?php endif; ?>
<?php if ($olcum['ga4'] !== ''): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($olcum['ga4']) ?>"></script>
<script>gtag('js',new Date());gtag('config',<?= json_encode($olcum['ga4']) ?>);</script>
<?php endif; ?>
<?php if ($olcum['pixel'] !== ''): /* Meta Pixel: izin yoksa "revoke" — çerez bırakmaz, karar bantta verilir */ ?>
<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
fbq('consent',(function(){try{return localStorage.getItem('mk_cerez')==='kabul'}catch(e){return false}})()?'grant':'revoke');fbq('init',<?= json_encode($olcum['pixel']) ?>);fbq('track','PageView');</script>
<?php endif; ?>
<?php if ($olcum['clarity'] !== ''): /* Clarity yalnız onaydan sonra yüklenir (bant "Kabul et" deyince mkClarity() çağrılır) */ ?>
<script>window.mkClarity=function(){if(window.clarity)return;(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src='https://www.clarity.ms/tag/'+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);})(window,document,'clarity','script',<?= json_encode($olcum['clarity']) ?>);};
try{if(localStorage.getItem('mk_cerez')==='kabul')mkClarity();}catch(e){}</script>
<?php endif; ?>
<?php endif; ?>
<?php if (($dogrula = (string) ic('site', 'olcum.search_console')) !== ''): ?><meta name="google-site-verification" content="<?= e($dogrula) ?>">
<?php endif; ?>
<?php if (($dogrula = (string) ic('site', 'olcum.facebook')) !== ''): ?><meta name="facebook-domain-verification" content="<?= e($dogrula) ?>">
<?php endif; ?>
<?= (string) ic('site', 'olcum.kod.head') /* panel › SEO › Sayfaya eklenen kod › head (yöneticinin kodu, olduğu gibi) */ ?>
</head>
<body class="<?= e($govde_sinif ?? '') ?>">
<a class="skip-link" href="#icerik">İçeriğe geç</a>
