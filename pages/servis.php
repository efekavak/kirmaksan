<?php
/* Servis (2026-12-24, yeni kimlik): görsel + hizmet listesi → mühendislik metni + kapsam. Metinler: content/<dil>/servis.json */
$sayfa_baslik   = seo_baslik(ic('servis', 'seo.baslik'));
$sayfa_aciklama = ic('servis', 'seo.aciklama');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = ['ad' => 'Servis', 'baslik' => ic('servis', 'sayfa.baslik'), 'metin' => ic('servis', 'sayfa.metin'),
       'teklif' => 'Merhaba, servis hizmetiniz için bilgi almak istiyorum.'];
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <section class="ic-sec" aria-labelledby="servis-baslik">
    <div class="container hk">
      <figure class="hk__gorsel sv__gorsel" data-reveal><img src="<?= asset(ic('servis', 'hizmetler.gorsel')) ?>" alt="<?= e(ic('servis', 'hizmetler.gorsel_alt')) ?>" loading="lazy" decoding="async"></figure>
      <div>
        <h2 class="ic-h2" id="servis-baslik"><?= e(ic('servis', 'hizmetler.baslik')) ?></h2>
        <ul class="sv__liste">
          <?php foreach (SERVIS as $s): ?><li><strong><?= e($s['ad']) ?></strong><span><?= e($s['metin']) ?></span></li><?php endforeach; ?>
        </ul>
      </div>
    </div>
  </section>

  <section class="ic-sec" aria-labelledby="muhendislik-baslik">
    <div class="container ud__iki">
      <h2 class="ic-h2" id="muhendislik-baslik"><?= e(ic('servis', 'muhendislik.baslik')) ?></h2>
      <div class="ud__metin">
        <?php foreach ((array) ic('servis', 'muhendislik.paragraflar', []) as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
        <ul class="ud__liste"><?php foreach ((array) ic('servis', 'muhendislik.kapsam', []) as $k): ?><li><?= e($k) ?></li><?php endforeach; ?></ul>
      </div>
    </div>
  </section>

  <?php require __DIR__ . '/../includes/kapanis.php'; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
