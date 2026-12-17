<?php
/* Blog (sekizlounge yeni blog düzeni + VU Fit kartları): solda öne çıkan büyük yazı, sağda üç yazı; altta Diğer Yazılar ızgarası */
require_once __DIR__ . '/../app/blog.php';
$sayfa_baslik   = 'Blog | Kırmaksan';
$sayfa_aciklama = 'Zeytinyağı fabrikası kurulumu, makineler ve zeytinyağı üretimi üzerine rehber yazılar.';
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = ['ad' => 'Blog', 'baslik' => 'Blog', 'metin' => 'Zeytinyağı fabrikası kurulumu, makineler ve üretim üzerine rehber yazılar.', 'eylem' => false];
$yazilar = blog_yazilar();
$one = $yazilar[0];
$yan = array_slice($yazilar, 1, 3);
$diger = array_slice($yazilar, 4);
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <section class="ic-bolum" aria-label="Öne çıkan yazılar">
    <div class="kap bl-one">
      <a class="bl-buyuk" href="<?= url('blog/' . $one['yol']) ?>">
        <img src="<?= asset($one['gorsel']) ?>" alt="" fetchpriority="high">
        <span class="bl-buyuk-yazi">
          <small><time datetime="<?= e($one['tarih']) ?>"><?= e(tr_tarih($one['tarih'])) ?></time> · <?= okuma_suresi($one) ?> dk okuma</small>
          <strong><?= e($one['baslik']) ?></strong>
        </span>
      </a>
      <ul class="bl-yan">
        <?php foreach ($yan as $y): ?>
          <li><a href="<?= url('blog/' . $y['yol']) ?>">
            <img src="<?= asset($y['gorsel']) ?>" alt="" loading="lazy">
            <span><strong><?= e($y['baslik']) ?></strong><small><time datetime="<?= e($y['tarih']) ?>"><?= e(tr_tarih($y['tarih'])) ?></time> · <?= okuma_suresi($y) ?> dk okuma</small></span>
          </a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <section class="ic-bolum gri" aria-labelledby="diger-yazilar">
    <div class="kap">
      <h2 class="ic-h2" id="diger-yazilar">Diğer Yazılar</h2>
      <ul class="bk-izgara"><?php foreach ($diger as $y) require __DIR__ . '/../includes/blog-kart.php'; ?></ul>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
