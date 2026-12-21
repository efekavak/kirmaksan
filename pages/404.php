<?php
/* Bulunamayan adres (Arda 2026-12-21, yeni kimlik): sade bilgi + ana sayfaya dönüş. Metinler panelden: content/<dil>/bulunamadi.json */
$sayfa_baslik = seo_baslik((string) ic('bulunamadi', 'sayfa.baslik', 'Sayfa Bulunamadı'));
$noindex      = true;
$govde_sinif  = 'page-404';
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>
<main id="icerik">
  <section class="bulunamadi">
    <div class="container">
      <p class="eyebrow">404</p>
      <h1 class="s-title"><?= e((string) ic('bulunamadi', 'sayfa.baslik', 'Sayfa Bulunamadı')) ?></h1>
      <p class="s-lead"><?= e((string) ic('bulunamadi', 'sayfa.metin', 'Aradığınız sayfa taşınmış ya da kaldırılmış olabilir.')) ?></p>
      <a class="btn btn--green" href="<?= url() ?>">Ana Sayfa<?= ico('ok', 16) ?></a>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
