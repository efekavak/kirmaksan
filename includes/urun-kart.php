<?php
/* Ürün kartları (Ürünler sayfası + ürün sayfasındaki "Diğer"): kart ürün sayfasını açar.
   Beklenen: $ukListe (URUN_GRUPLARI ürünleri), $ukKapak (true: 3:4 tesis kapağı, false: makine görseli + metin) */
if ($ukKapak): ?>
<ul class="scale<?= count($ukListe) === 3 ? ' scale--uc' : '' ?>">
  <?php foreach ($ukListe as $uk): ?>
    <li class="scale__item" data-reveal>
      <a class="scale__card" href="<?= url($uk['yol']) ?>">
        <img src="<?= asset(urun_gorsel($uk['yol'], URUN_ICERIK[basename($uk['yol'])]['gorsel'], 'kapak')) ?>" alt="<?= e($uk['ad']) ?>" width="1200" height="1600" loading="lazy" decoding="async">
        <span class="scale__cap">
          <span class="scale__title"><?= e($uk['ad']) ?></span>
          <span class="uk__ozellik"><?= e($uk['ozellik']) ?></span>
        </span>
      </a>
    </li>
  <?php endforeach; ?>
</ul>
<?php else: ?>
<ul class="bizgara">
  <?php foreach ($ukListe as $uk): ?>
    <li data-reveal><a class="bkart" href="<?= url($uk['yol']) ?>">
      <span class="bkart__gorsel"><img src="<?= asset(urun_gorsel($uk['yol'], URUN_ICERIK[basename($uk['yol'])]['gorsel'], 'makine')) ?>" alt="" width="1600" height="900" loading="lazy" decoding="async"></span>
      <span class="bkart__govde"><strong class="bkart__baslik"><?= e($uk['ad']) ?></strong><span class="bkart__ozet"><?= e($uk['kisa']) ?></span></span>
    </a></li>
  <?php endforeach; ?>
</ul>
<?php endif; ?>
