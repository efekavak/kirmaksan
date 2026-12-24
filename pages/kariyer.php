<?php
/* Kariyer (Arda 2026-12-21, yeni kimlik): ilan bilgileri gri şeritte → aranan nitelikler → tam genişlik başvuru alanı (kapanis stilleri).
   Metinler: content/<dil>/kariyer.json */
$sayfa_baslik   = seo_baslik(ic('kariyer', 'seo.baslik'));
$sayfa_aciklama = ic('kariyer', 'seo.aciklama');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = ['ad' => 'Kariyer', 'baslik' => ic('kariyer', 'sayfa.baslik'), 'metin' => ic('kariyer', 'sayfa.metin')];
$ilan = (array) ic('kariyer', 'ilan', []);
$basvuru = (array) ic('kariyer', 'basvuru', []);
$ofis = ADRESLER[1] ?? ADRESLER[0] ?? null;
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <section class="kr__serit sec--grey" aria-labelledby="ilan-baslik">
    <div class="container">
      <h2 class="ic-h2" id="ilan-baslik" data-reveal><?= e($ilan['baslik'] ?? '') ?></h2>
      <dl class="kr__bilgi" data-reveal>
        <?php foreach ((array) ($ilan['bilgiler'] ?? []) as $b): ?><div><dt><?= e($b['ad']) ?></dt><dd><?= e($b['deger']) ?></dd></div><?php endforeach; ?>
      </dl>
    </div>
  </section>

  <section class="ic-sec" aria-labelledby="nitelik-baslik">
    <div class="container kr__nitelik">
      <h2 class="ic-h2" id="nitelik-baslik" data-reveal><?= e($ilan['nitelik_baslik'] ?? '') ?></h2>
      <ul data-reveal>
        <?php foreach ((array) ($ilan['nitelikler'] ?? []) as $a): ?><li><?= e($a) ?></li><?php endforeach; ?>
      </ul>
    </div>
  </section>

  <section class="kapanis" aria-labelledby="basvuru-baslik">
    <div class="container kapanis__ic">
      <div>
        <h2 class="kapanis__baslik" id="basvuru-baslik"><?= e($basvuru['baslik'] ?? 'Başvuru') ?></h2>
        <p class="kapanis__metin"><?= e($basvuru['metin'] ?? '') ?></p>
        <?php if ($ofis): ?><address class="kr__adres"><strong><?= e($ofis['ad']) ?></strong><span><?= e($ofis['metin']) ?></span></address><?php endif; ?>
      </div>
      <div class="kapanis__eylem">
        <a class="btn btn--green" href="mailto:<?= e(SITE['eposta']) ?>?subject=<?= rawurlencode((string) ($basvuru['konu'] ?? 'İş Başvurusu')) ?>"><?= e(SITE['eposta']) ?></a>
      </div>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
