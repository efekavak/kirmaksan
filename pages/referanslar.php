<?php
$sayfa_baslik   = 'Referanslar | Kırmaksan';
$sayfa_aciklama = 'Kırmaksan\'ın kurulum yaptığı ve makine sağladığı zeytinyağı fabrikaları: Alemizade, Anbarlıoğlu, Havran Tariş.';
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = [
    'ad'     => 'Referanslar',
    'baslik' => 'Referanslar',
    'metin'  => 'Hat kurduğumuz ve makine sağladığımız zeytinyağı fabrikalarından kareler.',
];
/* Mevcut sitenin Referanslar galerisi (fabrika adı + fotoğraflar) */
$referanslar = [
    ['ad' => 'Alemizade Zeytinyağı Fabrikası',   'gorsel' => 'ref-alemizade', 'sira' => [1, 2, 3, 4, 5, 6, 7]],
    ['ad' => 'Anbarlıoğlu Zeytinyağı Fabrikası', 'gorsel' => 'ref-anbarlioglu', 'sira' => [2, 3, 4]],
    ['ad' => 'Havran Tariş Zeytinyağı Fabrikası', 'gorsel' => 'ref-havran', 'sira' => [2, 3]],
    ['ad' => 'Alemizade Pirina Bunkeri',          'gorsel' => 'ref-prina', 'sira' => [3, 4, 5]],
];
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <section class="ic-bolum" aria-label="Referans fabrikalar">
    <div class="kap ref-liste">
      <?php foreach ($referanslar as $r): ?>
        <div class="ref-blok">
          <h2><?= e($r['ad']) ?></h2>
          <ul class="ref-gorseller">
            <?php foreach ($r['sira'] as $i): ?><li><img src="<?= asset('assets/img/' . $r['gorsel'] . '-' . $i . '.jpg') ?>" alt="<?= e($r['ad']) ?>" loading="lazy"></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
