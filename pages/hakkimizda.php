<?php
$sayfa_baslik   = seo_baslik(ic('hakkimizda', 'seo.baslik'));
$sayfa_aciklama = ic('hakkimizda', 'seo.aciklama');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = [
    'ad'     => 'Hakkımızda',
    'baslik' => ic('hakkimizda', 'sayfa.baslik'),
    'metin'  => ic('hakkimizda', 'sayfa.metin'),
];
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <?php /* Hikâye: mobilde görsel önce (DOM sırası), masaüstünde metin solda */ ?>
  <section class="hk-hikaye" aria-labelledby="hikaye-baslik">
    <div class="kap hh-ic">
      <div class="hh-gorsel"><img src="<?= asset(ic('hakkimizda', 'hikaye.gorsel')) ?>" alt="<?= e(ic('hakkimizda', 'hikaye.gorsel_alt')) ?>" loading="lazy"></div>
      <div class="hh-metin">
        <h2 id="hikaye-baslik"><?= e(ic('hakkimizda', 'hikaye.baslik')) ?></h2>
        <?php foreach (ic('hakkimizda', 'hikaye.paragraflar', []) as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
      </div>
    </div>
    <?php /* Öne çıkanlar (Efe referansı): beyaz dairede ikon + kısa metin, tek sıra */ ?>
    <div class="kap"><ul class="hh-artilar">
      <?php foreach (ic('hakkimizda', 'artilar', []) as $a): ?>
        <li><span><?= ikon($a['ikon']) ?></span><?= e($a['metin']) ?></li>
      <?php endforeach; ?>
    </ul></div>
  </section>


  <section class="hk-ilke" aria-label="Misyon ve vizyon">
    <div class="kap hi-ic">
      <div class="hi-kart">
        <h2><?= e(ic('hakkimizda', 'misyon.baslik')) ?></h2>
        <p><?= e(ic('hakkimizda', 'misyon.metin')) ?></p>
      </div>
      <div class="hi-kart">
        <h2><?= e(ic('hakkimizda', 'vizyon.baslik')) ?></h2>
        <p><?= e(ic('hakkimizda', 'vizyon.metin')) ?></p>
      </div>
    </div>
  </section>

  <section class="hk-fuar" aria-labelledby="fuar-baslik">
    <div class="kap">
      <h2 id="fuar-baslik"><?= e(ic('hakkimizda', 'fuar.baslik')) ?></h2>
      <ul class="hf-liste">
        <?php foreach (ic('hakkimizda', 'fuar.gorseller', []) as $g): ?><li><img src="<?= asset($g['gorsel']) ?>" alt="<?= e($g['alt']) ?>" loading="lazy"></li><?php endforeach; ?>
      </ul>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
