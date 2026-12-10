<?php
/** Henüz üretilmemiş sayfa: ortak hero + not. Adım 7–8'de her sayfa kendi şablonunu alır. GEÇİCİ: yerelde noindex. */
partial('head', ['sayfa' => $sayfa]);
partial('header');
?>
<main id="icerik">
<?php partial('sayfa-ust', [
    'sayfa'    => $sayfa,
    'aciklama' => $sayfa['desc'],
    'butonlar' => [['metin' => 'Teklif alın', 'href' => 'iletisim', 'tur' => 'birincil', 'ok' => true]],
]); ?>
<?php partial('footer'); ?>
