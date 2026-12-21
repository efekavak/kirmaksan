<?php
/* Kariyer (Arda 2026-12-21, yeni kimlik): solda ilan kutusu (bilgi kutucukları + nitelikler), sağda yapışkan başvuru kutusu.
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

  <section class="ic-sec" aria-labelledby="ilan-baslik">
    <div class="container kr">
      <article class="kr__ilan">
        <h2 class="ic-h2" id="ilan-baslik"><?= e($ilan['baslik'] ?? '') ?></h2>
        <dl class="kr__bilgi">
          <?php foreach ((array) ($ilan['bilgiler'] ?? []) as $b): ?><div><dt><?= e($b['ad']) ?></dt><dd><?= e($b['deger']) ?></dd></div><?php endforeach; ?>
        </dl>
        <div class="kr__nitelik">
          <h3><?= e($ilan['nitelik_baslik'] ?? '') ?></h3>
          <ul>
            <?php foreach ((array) ($ilan['nitelikler'] ?? []) as $a): ?><li><?= ico('tik', 14) ?><span><?= e($a) ?></span></li><?php endforeach; ?>
          </ul>
        </div>
      </article>
      <aside class="kr__basvuru">
        <h2><?= e($basvuru['baslik'] ?? 'Başvuru') ?></h2>
        <p><?= e($basvuru['metin'] ?? '') ?></p>
        <a class="btn btn--green btn--block" href="mailto:<?= e(SITE['eposta']) ?>?subject=<?= rawurlencode((string) ($basvuru['konu'] ?? 'İş Başvurusu')) ?>"><?= ico('posta', 16) ?><?= e(SITE['eposta']) ?></a>
        <?php if ($ofis): ?><address><small><?= e($ofis['ad']) ?></small><?= e($ofis['metin']) ?></address><?php endif; ?>
      </aside>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
