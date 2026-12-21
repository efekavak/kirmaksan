<?php
/* Referanslar (Arda 2026-12-21, yeni kimlik): her fabrika kendi kutusunda — ad, kare sayısı ve büyütülebilir görsel ızgarası.
   Galeriler şantiyeden bitmiş tesise sıralı; kutuda bitmiş hâl önce gelsin diye ters çevrilir. Metinler: content/<dil>/referanslar.json */
$sayfa_baslik   = seo_baslik(ic('referanslar', 'seo.baslik'));
$sayfa_aciklama = ic('referanslar', 'seo.aciklama');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = ['ad' => 'Referanslar', 'baslik' => ic('referanslar', 'sayfa.baslik'), 'metin' => ic('referanslar', 'sayfa.metin')];
$referanslar = (array) ic('referanslar', 'referanslar', []);
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <section class="ic-sec" aria-label="Referans fabrikalar">
    <div class="container ref" data-gallery>
      <?php foreach ($referanslar as $ri => $r): $gs = array_reverse((array) ($r['gorseller'] ?? [])); if (!$gs) continue; ?>
        <article class="ref__kutu" data-reveal>
          <header class="ref__bas">
            <span class="ref__no"><?= sprintf('%02d', $ri + 1) ?></span>
            <h2 class="ref__ad"><?= e($r['ad']) ?></h2>
            <span class="ref__sayi"><?= count($gs) ?> kare</span>
          </header>
          <ul class="galeri galeri--ref">
            <?php foreach ($gs as $g): ?>
              <li><button class="galeri__btn" type="button" data-full="<?= asset($g['gorsel']) ?>" data-cap="<?= e($r['ad']) ?>" data-group="ref-<?= $ri ?>" aria-label="<?= e($r['ad']) ?> görselini büyüt">
                <img src="<?= asset($g['gorsel']) ?>" alt="<?= e($r['ad']) ?>" loading="lazy" decoding="async"><span class="car__zoom"><?= ico('ara', 16) ?></span>
              </button></li>
            <?php endforeach; ?>
          </ul>
        </article>
      <?php endforeach; ?>
    </div>
    <?php require __DIR__ . '/../includes/lightbox.php'; ?>
  </section>

  <?php require __DIR__ . '/../includes/kapanis.php'; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
