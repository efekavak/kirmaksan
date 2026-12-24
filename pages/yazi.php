<?php
/* Blog yazısı (Arda 2026-12-21, yeni kimlik): solda yazı (bilgi, kapak, içindekiler kutusu, metin), sağda yapışkan teklif kutusu + diğer yazılar. */
require_once __DIR__ . '/../app/blog.php';
$yazilar = blog_yazilar();
$yazi = null;
foreach ($yazilar as $y) { if ($y['yol'] === $yaziAd) $yazi = $y; }
$sayfa_baslik   = seo_baslik($yazi['meta_title'] ?: $yazi['baslik']);
$sayfa_aciklama = $yazi['meta_description'] ?: $yazi['ozet'];
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = ['ad' => $yazi['baslik'], 'baslik' => $yazi['baslik'], 'metin' => $yazi['ozet'], 'ust' => ['Blog', 'blog']];
$basliklar = yazi_basliklari($yazi);
$digerler = array_slice(array_values(array_filter($yazilar, fn($y) => $y['yol'] !== $yazi['yol'])), 0, 3);
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <section class="ic-sec ic-sec--ust">
    <div class="container yz">
      <article class="yz__yazi">
        <p class="yz__bilgi"><time datetime="<?= e($yazi['tarih']) ?>"><?= e(tr_tarih($yazi['tarih'])) ?></time><span><?= okuma_suresi($yazi) ?> dk okuma</span></p>
        <figure class="yz__kapak"><img src="<?= asset($yazi['gorsel']) ?>" alt="<?= e($yazi['gorsel_alt'] ?: $yazi['baslik']) ?>" fetchpriority="high" decoding="async"></figure>
        <?php if (count($basliklar) > 1): ?>
          <nav class="yz__icindekiler" aria-labelledby="icindekiler"><p id="icindekiler">İçindekiler</p>
            <ol><?php foreach ($basliklar as [$bid, $bmetin]): ?><li><a href="#<?= $bid ?>"><?= e($bmetin) ?></a></li><?php endforeach; ?></ol>
          </nav>
        <?php endif; ?>
        <div class="yz__metin">
          <?= yazi_html($yazi) /* panelde izinli etiketlere indirgenmiş HTML (admin › zengin_temizle) */ ?>
        </div>
      </article>
      <aside class="yz__yan">
        <div class="yz__kart yz__kart--koyu">
          <h2><?= e((string) ic('site', 'footer.kapanis_baslik')) ?></h2>
          <p><?= e((string) ic('site', 'footer.kapanis_metin')) ?></p>
          <a class="btn btn--green btn--block" href="<?= url('iletisim') ?>">Teklif Al<?= ico('ok', 16) ?></a>
          <a class="btn btn--koyu-line btn--block" href="tel:<?= SITE['tel_href'] ?>"><?= ico('telefon', 16) ?><?= e(SITE['tel']) ?></a>
        </div>
        <?php if ($digerler): ?>
        <div class="yz__kart">
          <p class="yz__kart-baslik">Diğer Yazılar</p>
          <ul class="yz__diger"><?php foreach ($digerler as $d): ?><li><a href="<?= url('blog/' . $d['yol']) ?>"><span><?= e($d['baslik']) ?></span><?= ico('ok', 14) ?></a></li><?php endforeach; ?></ul>
          <a class="yz__tum" href="<?= url('blog') ?>">Tüm yazılar<?= ico('ok', 14) ?></a>
        </div>
        <?php endif; ?>
      </aside>
    </div>
  </section>

  <?php if ($digerler): ?>
  <section class="ic-sec" aria-labelledby="diger-yazilar">
    <div class="container">
      <h2 class="ic-h2" id="diger-yazilar">Diğer Yazılar</h2>
      <ul class="bizgara"><?php foreach ($digerler as $y) require __DIR__ . '/../includes/blog-kart.php'; ?></ul>
    </div>
  </section>
  <?php endif; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
