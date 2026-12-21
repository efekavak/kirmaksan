<?php
/* İç sayfa başlığı (Arda 2026-12-21, yeni kimlik): site genişliğinde gri kutu — sayfa yolu, H1, kısa metin; sağda isteğe bağlı görsel.
   Beklenen: $sb = ['ad' => sayfa adı (yol), 'baslik' => …, 'metin' => …, 'ust' => [ad, yol] (isteğe bağlı), 'gorsel' => yol (isteğe bağlı)] */
?>
<section class="pbas" aria-labelledby="pbas-baslik">
  <div class="container">
    <div class="pbas__kutu<?= !empty($sb['gorsel']) ? ' pbas__kutu--gorselli' : '' ?>">
      <div class="pbas__yazi">
        <nav class="pbas__yol" aria-label="Sayfa yolu">
          <a href="<?= url() ?>">Ana Sayfa</a><span aria-hidden="true">/</span><?php if (isset($sb['ust'])): ?><a href="<?= url($sb['ust'][1]) ?>"><?= e($sb['ust'][0]) ?></a><span aria-hidden="true">/</span><?php endif; ?><span aria-current="page"><?= e($sb['ad']) ?></span>
        </nav>
        <h1 class="pbas__baslik" id="pbas-baslik"><?= e($sb['baslik']) ?></h1>
        <?php if (!empty($sb['metin'])): ?><p class="pbas__metin"><?= e($sb['metin']) ?></p><?php endif; ?>
      </div>
      <?php if (!empty($sb['gorsel'])): ?>
        <figure class="pbas__gorsel"><img src="<?= asset($sb['gorsel']) ?>" alt="" fetchpriority="high" decoding="async"></figure>
      <?php endif; ?>
    </div>
  </div>
</section>
