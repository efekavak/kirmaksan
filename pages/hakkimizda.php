<?php
/* Hakkımızda (Arda 2026-12-21, yeni kimlik): başlık kutusu → hikâye (görsel + metin) → öne çıkanlar (gri şerit, ikonlu) → misyon/vizyon (fotoğraf üstünde metin) → fuarlar → kapanış.
   Metinler panelden: content/<dil>/hakkimizda.json */
$sayfa_baslik   = seo_baslik(ic('hakkimizda', 'seo.baslik'));
$sayfa_aciklama = ic('hakkimizda', 'seo.aciklama');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = ['ad' => 'Hakkımızda', 'baslik' => ic('hakkimizda', 'sayfa.baslik'), 'metin' => ic('hakkimizda', 'sayfa.metin')];
$fuar = (array) ic('hakkimizda', 'fuar.gorseller', []);
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <section class="ic-sec" aria-labelledby="hikaye-baslik">
    <div class="container hk">
      <figure class="hk__gorsel" data-reveal><img src="<?= asset(ic('hakkimizda', 'hikaye.gorsel')) ?>" alt="<?= e(ic('hakkimizda', 'hikaye.gorsel_alt')) ?>" loading="lazy" decoding="async"></figure>
      <div class="hk__metin">
        <h2 class="ic-h2" id="hikaye-baslik" data-reveal><?= e(ic('hakkimizda', 'hikaye.baslik')) ?></h2>
        <?php foreach ((array) ic('hakkimizda', 'hikaye.paragraflar', []) as $p): ?><p data-reveal><?= e($p) ?></p><?php endforeach; ?>
        <ul class="hk__rakam" data-reveal>
          <?php foreach (array_slice(RAKAMLAR, 0, 3) as $r): ?>
            <li><strong><?= e((string) $r['sayi']) ?></strong><span><?= e(trim(($r['ek'] ?? '') . ' · ' . $r['metin'], ' ·')) ?></span></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </section>

  <section class="hk__serit sec--grey" aria-label="Öne çıkanlar">
    <div class="container">
      <ul class="feats feats--izgara">
        <?php foreach ((array) ic('hakkimizda', 'artilar', []) as $i => $a): ?>
          <li class="feats__item" data-reveal style="--d: <?= $i * 80 ?>ms">
            <span class="feats__ikon"><?= ikon($a['ikon'] ?? 'tik') ?></span>
            <div>
              <strong class="feats__title"><?= e($a['metin']) ?></strong>
              <?php if (!empty($a['aciklama'])): ?><span class="feats__text"><?= e($a['aciklama']) ?></span><?php endif; ?>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <section class="ic-sec" aria-label="Misyon ve vizyon">
    <div class="container ilke">
      <?php foreach (['misyon', 'vizyon'] as $k): ?>
        <article class="ilke__kutu" data-reveal>
          <img src="<?= asset(ic('hakkimizda', $k . '.gorsel')) ?>" alt="" loading="lazy" decoding="async">
          <h2 class="ilke__baslik"><?= e(ic('hakkimizda', $k . '.baslik')) ?></h2>
          <p class="ilke__metin"><?= e(ic('hakkimizda', $k . '.metin')) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <?php if ($fuar): ?>
  <section class="ic-sec" aria-labelledby="fuar-baslik">
    <div class="container">
      <h2 class="ic-h2" id="fuar-baslik" data-reveal><?= e(ic('hakkimizda', 'fuar.baslik')) ?></h2>
      <ul class="galeri" data-gallery>
        <?php foreach ($fuar as $g): ?>
          <li><button class="galeri__btn" type="button" data-full="<?= asset($g['gorsel']) ?>" data-cap="<?= e($g['alt']) ?>" aria-label="<?= e($g['alt']) ?> görselini büyüt">
            <img src="<?= asset($g['gorsel']) ?>" alt="<?= e($g['alt']) ?>" loading="lazy" decoding="async"><span class="car__zoom"><?= ico('ara', 16) ?></span>
          </button></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php require __DIR__ . '/../includes/lightbox.php'; ?>
  </section>
  <?php endif; ?>

  <?php require __DIR__ . '/../includes/kapanis.php'; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
