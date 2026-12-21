<?php
/* Blog (Arda 2026-12-21, yeni kimlik): solda öne çıkan büyük yazı, sağda üç yazı kutusu; altta tüm yazılar ızgarası. */
require_once __DIR__ . '/../app/blog.php';
$sayfa_baslik   = seo_baslik(ic('blog-sayfa', 'seo.baslik'));
$sayfa_aciklama = ic('blog-sayfa', 'seo.aciklama');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = ['ad' => 'Blog', 'baslik' => ic('blog-sayfa', 'sayfa.baslik'), 'metin' => ic('blog-sayfa', 'sayfa.metin')];
$yazilar = blog_yazilar();
$one = $yazilar[0] ?? null;
$yan = array_slice($yazilar, 1, 3);
$diger = array_slice($yazilar, 4);
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <?php if ($one): ?>
  <section class="ic-sec ic-sec--ust" aria-label="Öne çıkan yazılar">
    <div class="container blg">
      <a class="blg__one" href="<?= url('blog/' . $one['yol']) ?>">
        <img src="<?= asset($one['gorsel']) ?>" alt="" fetchpriority="high" decoding="async">
        <span class="blg__one-yazi">
          <small><time datetime="<?= e($one['tarih']) ?>"><?= e(tr_tarih($one['tarih'])) ?></time> · <?= okuma_suresi($one) ?> dk okuma</small>
          <strong><?= e($one['baslik']) ?></strong>
          <span class="blg__one-ozet"><?= e($one['ozet']) ?></span>
        </span>
      </a>
      <ul class="blg__yan">
        <?php foreach ($yan as $y): ?>
          <li><a class="blg__satir" href="<?= url('blog/' . $y['yol']) ?>">
            <span class="blg__satir-gorsel"><img src="<?= asset($y['gorsel']) ?>" alt="" loading="lazy" decoding="async"></span>
            <span class="blg__satir-yazi"><small><time datetime="<?= e($y['tarih']) ?>"><?= e(tr_tarih($y['tarih'])) ?></time> · <?= okuma_suresi($y) ?> dk okuma</small><strong><?= e($y['baslik']) ?></strong></span>
          </a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($diger): ?>
  <section class="ic-sec" aria-labelledby="diger-yazilar">
    <div class="container">
      <h2 class="ic-h2" id="diger-yazilar">Diğer Yazılar</h2>
      <ul class="bizgara"><?php foreach ($diger as $y) require __DIR__ . '/../includes/blog-kart.php'; ?></ul>
    </div>
  </section>
  <?php endif; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
