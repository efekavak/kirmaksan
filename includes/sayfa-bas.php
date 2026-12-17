<?php
/* İç sayfa başlığı (tüm iç sayfalarda tek stil, VU Fit Mutfak referansı): koyu bant — sayfa yolu, H1, kısa metin, iki buton.
   Beklenen: $sb = ['ad' => sayfa adı (yol), 'baslik' => …, 'metin' => …, 'ust' => [ad, yol] (isteğe bağlı ara basamak), 'eylem' => false (butonsuz; blog)] */
?>
<section class="sayfa-bas" aria-labelledby="sb-baslik">
  <div class="kap">
    <nav class="sb-yol" aria-label="Sayfa yolu">
      <a href="<?= url() ?>">Ana Sayfa</a><span aria-hidden="true">/</span><?php if (isset($sb['ust'])): ?><a href="<?= url($sb['ust'][1]) ?>"><?= e($sb['ust'][0]) ?></a><span aria-hidden="true">/</span><?php endif; ?><span aria-current="page"><?= e($sb['ad']) ?></span>
    </nav>
    <h1 id="sb-baslik"><?= e($sb['baslik']) ?></h1>
    <p><?= e($sb['metin']) ?></p>
    <?php if ($sb['eylem'] ?? true): ?>
    <div class="sb-eylem">
      <a class="btn btn-kirmizi" href="<?= url('iletisim') ?>">Teklif Al<?= ikon('sag') ?></a>
      <a class="btn sb-tel" href="tel:<?= SITE['tel_href'] ?>"><?= ikon('telefon') ?><?= e(SITE['tel']) ?></a>
    </div>
    <?php endif; ?>
  </div>
</section>
