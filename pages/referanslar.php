<?php
$sayfa_baslik   = seo_baslik(ic('referanslar', 'seo.baslik'));
$sayfa_aciklama = ic('referanslar', 'seo.aciklama');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = [
    'ad'     => 'Referanslar',
    'baslik' => ic('referanslar', 'sayfa.baslik'),
    'metin'  => ic('referanslar', 'sayfa.metin'),
];
$referanslar = ic('referanslar', 'referanslar', []);
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <section class="ic-bolum" aria-label="Referans fabrikalar">
    <div class="kap ref-liste">
      <?php foreach ($referanslar as $r): ?>
        <div class="ref-blok">
          <h2><?= e($r['ad']) ?></h2>
          <ul class="ref-gorseller">
            <?php foreach ($r['gorseller'] as $g): ?><li><img src="<?= asset($g['gorsel']) ?>" alt="<?= e($r['ad']) ?>" loading="lazy"></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
