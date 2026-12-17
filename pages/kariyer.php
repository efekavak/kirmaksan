<?php
$sayfa_baslik   = seo_baslik(ic('kariyer', 'seo.baslik'));
$sayfa_aciklama = ic('kariyer', 'seo.aciklama');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = [
    'ad'     => 'Kariyer',
    'baslik' => ic('kariyer', 'sayfa.baslik'),
    'metin'  => ic('kariyer', 'sayfa.metin'),
];
$ilan = ic('kariyer', 'ilan', []);
$basvuru = ic('kariyer', 'basvuru', []);
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <section class="ic-bolum" aria-labelledby="ilan-baslik">
    <div class="kap kr-ic">
      <div class="kr-ilan">
        <h2 id="ilan-baslik"><?= e($ilan['baslik']) ?></h2>
        <dl class="kr-bilgi">
          <?php foreach ($ilan['bilgiler'] as $b): ?><div><dt><?= e($b['ad']) ?></dt><dd><?= e($b['deger']) ?></dd></div><?php endforeach; ?>
        </dl>
        <h3><?= e($ilan['nitelik_baslik']) ?></h3>
        <ul class="ic-liste">
          <?php foreach ($ilan['nitelikler'] as $a): ?><li><?= e($a) ?></li><?php endforeach; ?>
        </ul>
      </div>
      <aside class="kr-basvuru">
        <h2><?= e($basvuru['baslik']) ?></h2>
        <p><?= e($basvuru['metin']) ?></p>
        <a class="btn btn-kirmizi" href="mailto:<?= e(SITE['eposta']) ?>?subject=<?= rawurlencode($basvuru['konu']) ?>"><?= ikon('posta') ?><?= e(SITE['eposta']) ?></a>
        <address><strong>Ofis</strong><?= e(ADRESLER[1]['metin']) ?></address>
      </aside>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
