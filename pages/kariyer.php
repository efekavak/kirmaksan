<?php
/* Kariyer (Arda 2026-12-25, yeniden): görselli giriş + ikonlu ilan bilgileri → görselli nitelik listesi →
   siyah kutuda rakamlarla Kırmaksan → iki başvuru yolu (e-posta / ofise elden). Metinler: content/<dil>/kariyer.json */
$sayfa_baslik   = seo_baslik(ic('kariyer', 'seo.baslik'));
$sayfa_aciklama = ic('kariyer', 'seo.aciklama');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = ['ad' => 'Kariyer', 'baslik' => ic('kariyer', 'sayfa.baslik'), 'metin' => ic('kariyer', 'sayfa.metin')];
$ilan    = (array) ic('kariyer', 'ilan', []);
$basvuru = (array) ic('kariyer', 'basvuru', []);
$ofis    = ADRESLER[1] ?? ADRESLER[0] ?? null;
$posta   = 'mailto:' . SITE['eposta'] . '?subject=' . rawurlencode((string) ($basvuru['konu'] ?? 'İş Başvurusu'));
$bilgiIkon = ['katman', 'makine', 'saat', 'rozet', 'kisi'];
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <?php /* Giriş: solda görsel, sağda ilan başlığı + ikonlu bilgi kartları */ ?>
  <section class="ic-sec kr2" aria-labelledby="ilan-baslik">
    <div class="container kr2__giris">
      <figure class="kr2__gorsel" data-reveal>
        <img src="<?= asset('assets/img/projelendirme.jpg') ?>" alt="Kırmaksan mühendislik masası: tesis çizimleri ve üretim hattı" width="1199" height="1500" loading="lazy" decoding="async">
        <figcaption class="kr2__rozet"><span class="kr2__nokta" aria-hidden="true"></span>Açık pozisyon · <?= e((string) ($ilan['bilgiler'][4]['deger'] ?? '1')) ?> kişi</figcaption>
      </figure>
      <div class="kr2__metin">
        <h2 class="ic-h2" id="ilan-baslik" data-reveal><?= e($ilan['baslik'] ?? '') ?></h2>
        <p class="kr2__lead" data-reveal><?= e((string) $sb['metin']) ?></p>
        <ul class="kr2__bilgi" data-reveal>
          <?php foreach ((array) ($ilan['bilgiler'] ?? []) as $i => $b): ?>
            <li>
              <span class="kr2__ikon"><?= ico($bilgiIkon[$i] ?? 'tik', 20) ?></span>
              <span><small><?= e($b['ad']) ?></small><strong><?= e($b['deger']) ?></strong></span>
            </li>
          <?php endforeach; ?>
        </ul>
        <div class="kr2__eylem" data-reveal>
          <a class="btn btn--green" href="<?= e($posta) ?>">Hemen Başvur<?= ico('ok', 18) ?></a>
          <a class="btn btn--line-dark" href="#nitelik-baslik">Aranan Nitelikler</a>
        </div>
      </div>
    </div>
  </section>

  <?php /* Nitelikler: solda başlık ve görsel, sağda tikli liste */ ?>
  <section class="ic-sec sec--grey kr2__nit" aria-labelledby="nitelik-baslik">
    <div class="container kr2__nit-ic">
      <div class="kr2__nit-bas">
        <h2 class="ic-h2" id="nitelik-baslik" data-reveal><?= e($ilan['nitelik_baslik'] ?? '') ?></h2>
        <figure class="kr2__nit-gorsel" data-reveal>
          <img src="<?= asset('assets/img/uretim.jpg') ?>" alt="Kırmaksan fabrikasında paslanmaz çelik üretimi" width="1199" height="1500" loading="lazy" decoding="async">
        </figure>
      </div>
      <ul class="kr2__liste" data-reveal>
        <?php foreach ((array) ($ilan['nitelikler'] ?? []) as $a): ?>
          <li><span class="kr2__tik"><?= ico('tik', 16) ?></span><span><?= e($a) ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <?php /* Rakamlarla Kırmaksan: siyah kutu */ ?>
  <section class="ic-sec" aria-label="<?= e((string) ic('home', 'rakamlar.baslik')) ?>">
    <div class="container">
      <div class="kr2__rakam" data-reveal>
        <div class="kr2__rakam-bas">
          <h2 class="ic-h2"><?= e((string) ic('home', 'rakamlar.baslik')) ?></h2>
          <p><?= e((string) ic('home', 'rakamlar.metin')) ?></p>
        </div>
        <dl>
          <?php foreach (RAKAMLAR as $r): ?>
            <div><dt><?= e(number_format((int) $r['sayi'], 0, ',', $r['ek'] !== '' ? '.' : '')) ?><?php if ($r['ek'] !== ''): ?> <small><?= e($r['ek']) ?></small><?php endif; ?></dt><dd><?= e($r['metin']) ?></dd></div>
          <?php endforeach; ?>
        </dl>
      </div>
    </div>
  </section>

  <?php /* Başvuru: iki yol */ ?>
  <section class="ic-sec kr2__bsv" aria-labelledby="basvuru-baslik">
    <div class="container">
      <header class="kr2__bsv-bas" data-reveal>
        <h2 class="ic-h2" id="basvuru-baslik"><?= e($basvuru['baslik'] ?? 'Başvuru') ?></h2>
        <p><?= e($basvuru['metin'] ?? '') ?></p>
      </header>
      <div class="kr2__yollar">
        <a class="kr2__yol" href="<?= e($posta) ?>" data-reveal>
          <span class="kr2__yol-ikon"><?= ico('posta', 22) ?></span>
          <span class="kr2__yol-metin"><small>E-posta ile</small><strong><?= e(SITE['eposta']) ?></strong><span>Konu: <?= e((string) ($basvuru['konu'] ?? 'İş Başvurusu')) ?> · özgeçmişinizi ekleyin</span></span>
          <span class="kr2__yol-ok"><?= ico('ok-capraz', 18) ?></span>
        </a>
        <?php if ($ofis): ?>
          <a class="kr2__yol" href="https://www.google.com/maps/dir/?api=1&amp;destination=<?= rawurlencode($ofis['metin']) ?>" target="_blank" rel="noopener" data-reveal>
            <span class="kr2__yol-ikon"><?= ico('konum', 22) ?></span>
            <span class="kr2__yol-metin"><small>Ofise elden · <?= e($ofis['ad']) ?></small><strong><?= e($ofis['metin']) ?></strong><span>Yol tarifi için tıklayın</span></span>
            <span class="kr2__yol-ok"><?= ico('ok-capraz', 18) ?></span>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
