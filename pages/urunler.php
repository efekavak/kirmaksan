<?php
/* Ürünler: iki grup (Zeytinyağı tesisleri, Makineler) — ürün kartları (includes/urun-kart.php), ürün sayfalarına bağlanır */
require_once __DIR__ . '/../app/urunler.php';
$sayfa_baslik   = 'Ürünler | Kırmaksan';
$sayfa_aciklama = 'Butik, orta ve büyük ölçekli zeytinyağı tesisleri, pirina fabrikaları; dekantör, separatör, malaksör, kırıcı, yıkama ve renk ayırma makineleri.';
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = ['ad' => 'Ürünler', 'baslik' => 'Ürünler', 'metin' => 'Butik tesisten 400 ton/gün fabrikaya zeytinyağı hatları ve hattı oluşturan makineler.'];
$i = 0;
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <?php foreach (URUN_GRUPLARI as $anahtar => $g): ?>
    <section class="ic-bolum<?= $i++ % 2 ? ' gri' : '' ?>" id="<?= e($anahtar) ?>" aria-labelledby="grup-<?= e($anahtar) ?>">
      <div class="kap">
        <h2 class="ic-h2" id="grup-<?= e($anahtar) ?>"><?= e(mb_convert_case($g['ad'], MB_CASE_TITLE, 'UTF-8')) ?></h2>
        <ul class="uk-izgara"><?php foreach ($g['urunler'] as $uk) require __DIR__ . '/../includes/urun-kart.php'; ?></ul>
      </div>
    </section>
  <?php endforeach; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
