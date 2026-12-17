<?php
/* Blog yazısı (VU Fit Mutfak referansı): solda yazı (bilgi, kapak, içindekiler, metin), sağda yapışkan teklif kartı + diğer yazılar; altta Diğer Yazılar */
require_once __DIR__ . '/../app/blog.php';
$yazilar = blog_yazilar();
$yazi = null;
foreach ($yazilar as $y) { if ($y['yol'] === $yaziAd) $yazi = $y; }
$sayfa_baslik   = $yazi['baslik'] . ' | Kırmaksan';
$sayfa_aciklama = $yazi['ozet'];
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = ['ad' => $yazi['baslik'], 'baslik' => $yazi['baslik'], 'metin' => $yazi['ozet'], 'ust' => ['Blog', 'blog'], 'eylem' => false];
$basliklar = array_values(array_filter($yazi['bloklar'], fn($b) => $b['t'] === 'h2'));
$digerler = array_slice(array_values(array_filter($yazilar, fn($y) => $y['yol'] !== $yazi['yol'])), 0, 3);
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <section class="ic-bolum">
    <div class="kap yz-ic">
      <article class="yz">
        <p class="yz-bilgi"><time datetime="<?= e($yazi['tarih']) ?>"><?= e(tr_tarih($yazi['tarih'])) ?></time><span><?= okuma_suresi($yazi) ?> dk okuma</span></p>
        <figure class="yz-kapak"><img src="<?= asset($yazi['gorsel']) ?>" alt="<?= e($yazi['baslik']) ?>" fetchpriority="high"></figure>
        <?php if (count($basliklar) > 1): ?>
          <nav class="yz-icindekiler" aria-labelledby="icindekiler"><p id="icindekiler">İçindekiler</p>
            <ol><?php foreach ($basliklar as $b): ?><li><a href="#<?= baslik_id($b['v']) ?>"><?= e($b['v']) ?></a></li><?php endforeach; ?></ol>
          </nav>
        <?php endif; ?>
        <div class="yz-metin">
          <?php foreach ($yazi['bloklar'] as $b): ?>
            <?php if ($b['t'] === 'p'): ?><p><?= nl2br(e($b['v'])) ?></p>
            <?php elseif ($b['t'] === 'h2'): ?><h2 id="<?= baslik_id($b['v']) ?>"><?= e($b['v']) ?></h2>
            <?php elseif ($b['t'] === 'h3'): ?><h3><?= e($b['v']) ?></h3>
            <?php elseif ($b['t'] === 'ul'): ?><ul class="ic-liste"><?php foreach ($b['v'] as $l): ?><li><?= e($l) ?></li><?php endforeach; ?></ul>
            <?php elseif ($b['t'] === 'img'): ?><figure><img src="<?= asset($b['v']) ?>" alt="" loading="lazy"></figure>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </article>
      <aside class="yz-yan">
        <div class="yz-kart">
          <h2>Hattınızı Birlikte Planlayalım</h2>
          <p>Kapasitenizi ve alanınızı anlatın; size uygun hattı birlikte çizelim.</p>
          <a class="btn btn-kirmizi" href="<?= url('iletisim') ?>">Teklif Al<?= ikon('sag') ?></a>
          <a class="btn sb-tel" href="tel:<?= SITE['tel_href'] ?>"><?= ikon('telefon') ?><?= e(SITE['tel']) ?></a>
        </div>
        <div class="yz-diger">
          <p>Diğer Yazılar</p>
          <ul><?php foreach ($digerler as $d): ?><li><a href="<?= url('blog/' . $d['yol']) ?>"><strong><?= e($d['baslik']) ?></strong><?= ikon('sag') ?></a></li><?php endforeach; ?></ul>
          <a class="bag-ok" href="<?= url('blog') ?>">Tüm Yazılar<?= ikon('sag') ?></a>
        </div>
      </aside>
    </div>
  </section>

  <section class="ic-bolum gri" aria-labelledby="diger-yazilar">
    <div class="kap">
      <h2 class="ic-h2" id="diger-yazilar">Diğer Yazılar</h2>
      <ul class="bk-izgara"><?php foreach ($digerler as $y) require __DIR__ . '/../includes/blog-kart.php'; ?></ul>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
