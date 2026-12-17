<?php
$sayfa_baslik   = seo_baslik(ic('servis', 'seo.baslik'));
$sayfa_aciklama = ic('servis', 'seo.aciklama');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = [
    'ad'     => 'Servis',
    'baslik' => ic('servis', 'sayfa.baslik'),
    'metin'  => ic('servis', 'sayfa.metin'),
];
$kapsam = ic('servis', 'muhendislik.kapsam', []);
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <section class="ic-bolum" aria-labelledby="servis-baslik">
    <div class="kap ic-bolunmus">
      <div class="ic-gorsel"><img src="<?= asset(ic('servis', 'hizmetler.gorsel')) ?>" alt="<?= e(ic('servis', 'hizmetler.gorsel_alt')) ?>" loading="lazy"></div>
      <div>
        <h2 class="ic-h2" id="servis-baslik"><?= e(ic('servis', 'hizmetler.baslik')) ?></h2>
        <ul class="sv-liste">
          <?php foreach (SERVIS as $s): ?><li><strong><?= e($s['ad']) ?></strong><span><?= e($s['metin']) ?></span></li><?php endforeach; ?>
        </ul>
      </div>
    </div>
  </section>

  <section class="ic-bolum gri" aria-labelledby="muhendislik-baslik">
    <div class="kap sv-muh">
      <div class="sv-muh-metin">
        <h2 class="ic-h2" id="muhendislik-baslik"><?= e(ic('servis', 'muhendislik.baslik')) ?></h2>
        <?php foreach (ic('servis', 'muhendislik.paragraflar', []) as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
      </div>
      <ul class="sv-kapsam">
        <?php foreach ($kapsam as $k): ?><li><?= e($k) ?></li><?php endforeach; ?>
      </ul>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
