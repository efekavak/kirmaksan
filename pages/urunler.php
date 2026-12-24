<?php
/* Ürünler (2026-12-24, yeni kimlik): tesisler kapak kartları (ana sayfadaki .scale), makineler görsel + ad + kısa metin.
   Metinler: content/<dil>/urunler.json */
$sayfa_baslik   = seo_baslik(ic('urunler', 'seo.baslik'));
$sayfa_aciklama = ic('urunler', 'seo.aciklama');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = ['ad' => 'Ürünler', 'baslik' => ic('urunler', 'sayfa.baslik'), 'metin' => ic('urunler', 'sayfa.metin'),
       'teklif' => 'Merhaba, ürünleriniz için teklif almak istiyorum.'];
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <?php foreach (URUN_GRUPLARI as $anahtar => $g): if (!$g['urunler']) continue; ?>
    <section class="ic-sec" id="<?= e($anahtar) ?>" aria-labelledby="grup-<?= e($anahtar) ?>">
      <div class="container">
        <h2 class="ic-h2" id="grup-<?= e($anahtar) ?>"><?= e($g['baslik']) ?></h2>
        <?php $ukListe = $g['urunler']; $ukKapak = $anahtar === 'tesisler'; require __DIR__ . '/../includes/urun-kart.php'; ?>
      </div>
    </section>
  <?php endforeach; ?>

  <?php require __DIR__ . '/../includes/kapanis.php'; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
