<?php /* Ürün kartı (Ürünler listesi + ürün sayfası Diğer): görsel, özellik, ad, kısa metin, İncele. Beklenen: $uk (URUN_GRUPLARI ürünü) */ ?>
<li><a class="uk" href="<?= url($uk['yol']) ?>">
  <?php $ukIc = URUN_ICERIK[substr($uk['yol'], 8)]; ?><span class="uk-gorsel<?= empty($ukIc['beyaz']) ? '' : ' beyaz' ?>"><img src="<?= asset($ukIc['gorsel']) ?>" alt="<?= e($uk['ad']) ?>" loading="lazy"></span>
  <span class="uk-govde">
    <small><?= e($uk['ozellik']) ?></small>
    <strong><?= e($uk['ad']) ?></strong>
    <span><?= e($uk['kisa']) ?></span>
    <span class="bk-oku">İncele<?= ikon('sag') ?></span>
  </span>
</a></li>
