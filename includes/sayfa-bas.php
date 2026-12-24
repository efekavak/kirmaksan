<?php
/* İç sayfa başlığı (Efe 2026-12-24): header'ın altında tam genişlikte tek renk koyu alan — sayfa yolu, H1, kısa metin, isteğe bağlı butonlar.
   Beklenen: $sb = ['ad' => sayfa adı (yol), 'baslik' => …, 'metin' => …, 'ust' => [ad, yol] (isteğe bağlı),
   'teklif' => WhatsApp mesajı (isteğe bağlı; verilirse Teklif Al + telefon butonları çıkar)] */
?>
<section class="pbas" aria-labelledby="pbas-baslik">
  <div class="container">
    <nav class="pbas__yol" aria-label="Sayfa yolu">
      <a href="<?= url() ?>">Ana Sayfa</a><span aria-hidden="true">/</span><?php if (isset($sb['ust'])): ?><a href="<?= url($sb['ust'][1]) ?>"><?= e($sb['ust'][0]) ?></a><span aria-hidden="true">/</span><?php endif; ?><span aria-current="page"><?= e($sb['ad']) ?></span>
    </nav>
    <h1 class="pbas__baslik" id="pbas-baslik"><?= e($sb['baslik']) ?></h1>
    <?php if (!empty($sb['metin'])): ?><p class="pbas__metin"><?= e($sb['metin']) ?></p><?php endif; ?>
    <?php if (!empty($sb['teklif'])): ?>
      <div class="pbas__eylem">
        <a class="btn pbas__ana" href="<?= e(wa_bag($sb['teklif'])) ?>" target="_blank" rel="noopener">Teklif Al</a>
        <a class="btn btn--ghost" href="tel:<?= SITE['tel_href'] ?>"><?= e(SITE['tel']) ?></a>
      </div>
    <?php endif; ?>
  </div>
</section>
