<?php
/* Ürünler: iki grup (Zeytinyağı tesisleri, Makineler) — ürün kartları (includes/urun-kart.php), ürün sayfalarına bağlanır */
$sayfa_baslik   = seo_baslik(ic('urunler', 'seo.baslik'));
$sayfa_aciklama = ic('urunler', 'seo.aciklama');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = ['ad' => 'Ürünler', 'baslik' => ic('urunler', 'sayfa.baslik'), 'metin' => ic('urunler', 'sayfa.metin')];
$i = 0;
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <?php foreach (URUN_GRUPLARI as $anahtar => $g): ?>
    <section class="ic-bolum<?= $i++ % 2 ? ' gri' : '' ?>" id="<?= e($anahtar) ?>" aria-labelledby="grup-<?= e($anahtar) ?>">
      <div class="kap">
        <h2 class="ic-h2" id="grup-<?= e($anahtar) ?>"><?= e($g['baslik']) ?></h2>
        <ul class="uk-izgara"><?php foreach ($g['urunler'] as $uk) require __DIR__ . '/../includes/urun-kart.php'; ?></ul>
      </div>
    </section>
  <?php endforeach; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
