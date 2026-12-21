<?php
/* Ana sayfa (Arda 2026-12-21): Çim Dünyası tasarım kimliği, Kırmaksan içeriği ve marka renkleri (beyaz · siyah · kırmızı).
   Akış: hero videosu → hakkımızda → tesisler (ölçek şeridi) → makineler (sekmeler) → SSS → iletişim.
   Metinler panelden: content/<dil>/home.json, urunler.json, site.json. Referanslar yalnız kendi sayfasında (pages/referanslar.php). */
$sayfa_baslik   = ic('home', 'seo.baslik') ?: null;
$sayfa_aciklama = ic('home', 'seo.aciklama');
$govde_sinif    = 'page-home has-overlay-header';
$ust_bindir     = true;
$on_yukle       = HERO['poster'];
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';

$tesisler  = URUN_GRUPLARI['tesisler'];
$makineler = URUN_GRUPLARI['makineler'];
$hk        = (array) ic('home', 'hakkimizda', []);

/* Makine sekmeleri: menüdeki kısa bilgi + ürün içeriğinden özet, görsel ve öne çıkan özellikler */
$sekmeler = [];
foreach ($makineler['urunler'] as $i => $u) {
    $key = basename($u['yol']);
    $ic  = URUN_ICERIK[$key] ?? [];
    $sekmeler[] = [
        'key' => $key, 'ad' => $u['ad'], 'ozellik' => $u['ozellik'], 'no' => sprintf('%02d', $i + 1),
        'metin' => ($ic['ozet'] ?? '') ?: $u['kisa'], 'gorsel' => urun_gorsel($key, ($ic['gorsel'] ?? '') ?: $u['gorsel'], 'makine'),
        'beyaz' => !empty($ic['beyaz']) && !is_file(MK_ROOT . '/assets/img/makine/' . $key . '.webp'),
        'maddeler' => array_slice(array_values(array_filter((array) ($ic['ozellikler'] ?? []), 'is_string')), 0, 4),
    ];
}

$fabrika  = ADRESLER[0] ?? ['ad' => 'Fabrika', 'metin' => SITE['fabrika']];
$harita   = 'https://maps.google.com/maps?q=' . rawurlencode($fabrika['metin']) . '&z=14&hl=tr&output=embed';
$yolTarif = 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($fabrika['metin']);
?>

<main id="icerik">

  <?php /* ---------- Hero: tam ekran tek parça video, başlık dikeyde ortada, soldan hafif siyah gradyan ---------- */ ?>
  <section class="hero" aria-label="Kırmaksan">
    <div class="hero__frame">
      <div class="hero__media is-active">
        <video src="<?= asset(HERO['video']) ?>" poster="<?= asset(HERO['poster']) ?>" autoplay muted loop playsinline preload="auto" aria-label="<?= e(HERO['alt']) ?>"></video>
      </div>
    </div>

    <div class="container hero__inner">
      <h1 class="hero__title"><?= e(HERO['baslik']) ?></h1>
      <p class="hero__lead"><?= e(HERO['metin']) ?></p>
      <div class="hero__ctas">
        <a class="btn btn--light" href="#iletisim">Teklif Al<?= ico('ok', 18) ?></a>
        <a class="btn btn--ghost" href="#tesisler"><?= e(HERO['ikinci']['ad']) ?></a>
      </div>
    </div>
  </section>

  <?php /* ---------- Hakkımızda: iki görselli kolaj + metin, altında özellik şeridi ---------- */ ?>
  <section class="about" id="hakkimizda" aria-labelledby="hakkimizda-baslik">
    <div class="container ab2c">
      <div class="ab2c__media" data-reveal>
        <figure class="ab2c__big"><img src="<?= asset($hk['gorsel']) ?>" alt="<?= e($hk['gorsel_alt']) ?>" loading="lazy" decoding="async"></figure>
        <figure class="ab2c__small"><img src="<?= asset($hk['gorsel2']) ?>" alt="<?= e($hk['gorsel2_alt']) ?>" loading="lazy" decoding="async"></figure>
        <div class="ab__badge"><strong><?= e((string) RAKAMLAR[0]['sayi']) ?></strong><span><?= e(RAKAMLAR[0]['metin']) ?></span></div>
      </div>
      <div class="ab2c__body">
        <?= bolum_bas($hk['baslik'], 'hakkimizda-baslik') ?>
        <p class="ab__text" data-reveal><?= e($hk['metin']) ?></p>
        <div class="ab__ctas" data-reveal>
          <a class="btn btn--green" href="#urunler">Ürünlerimiz<?= ico('ok', 16) ?></a>
          <a class="btn btn--line" href="#iletisim">İletişim</a>
        </div>
      </div>
    </div>

    <div class="container">
      <ul class="feats feats--izgara" aria-label="Öne çıkan özellikler">
        <?php foreach (HK_OZELLIK as $i => $o): ?>
          <li class="feats__item" data-reveal style="--d: <?= min($i, 4) * 80 ?>ms">
            <strong class="feats__title"><?= e($o['ad']) ?></strong>
            <span class="feats__text"><?= e($o['metin'] ?? '') ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <?php /* ---------- Tesisler: butikten büyük fabrikaya ölçek şeridi + rakamlar ---------- */ ?>
  <section class="bento sec--grey" id="tesisler" aria-labelledby="tesisler-baslik">
    <div class="container">
      <div class="sec-top">
        <?= bolum_bas($tesisler['baslik'], 'tesisler-baslik', (string) ic('urunler', 'sayfa.metin')) ?>
        <ul class="scale__stats" data-reveal>
          <?php foreach (array_slice(RAKAMLAR, 1, 2) as $r): ?>
            <li><strong data-count="<?= (int) $r['sayi'] ?>"><?= (int) $r['sayi'] ?></strong><span><?= e(trim($r['ek'] . ' · ' . $r['metin'], ' ·')) ?></span></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <ol class="scale">
        <?php foreach (array_slice($tesisler['urunler'], 0, 4) as $i => $u): $ic = URUN_ICERIK[basename($u['yol'])] ?? []; ?>
          <li class="scale__item scale__item--<?= $i + 1 ?>" data-reveal style="--d: <?= $i * 90 ?>ms">
            <a class="scale__card" href="<?= e(wa_bag('Merhaba, ' . $u['ad'] . ' için teklif almak istiyorum.')) ?>" target="_blank" rel="noopener">
              <img src="<?= asset(urun_gorsel($u['yol'], ($ic['gorsel'] ?? '') ?: $u['gorsel'], 'kapak')) ?>" alt="<?= e($u['ad']) ?>" width="1200" height="1600" loading="lazy" decoding="async">
              <span class="scale__idx"><?= sprintf('%02d', $i + 1) ?></span>
              <span class="scale__cap">
                <span class="scale__kicker"><?= e($u['ozellik']) ?></span>
                <span class="scale__title"><?= e($u['ad']) ?></span>
                <span class="scale__service">Teklif al<?= ico('ok-capraz', 15) ?></span>
              </span>
            </a>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <?php /* ---------- Makineler: solda numaralı makine listesi, sağda teknik kutu — metin + ölçülü görsel (teknik ızgara zemin).
     Beyaz fonlu ürün fotoğrafları kutunun gri zeminine karışır (multiply); menüden #hizmet-<makine> ile gelince o makine açılır. ---------- */ ?>
  <section class="services mk" id="urunler" aria-labelledby="urunler-baslik">
    <div class="container">
      <div class="sec-top">
        <?= bolum_bas($makineler['baslik'], 'urunler-baslik', 'Hattı oluşturan makineleri kendi fabrikamızda üretiyoruz.') ?>
        <a class="btn btn--green" href="#iletisim" data-reveal>Teklif Al<?= ico('ok', 16) ?></a>
      </div>

      <div class="mk__wrap" data-tabs data-reveal>
        <div class="mk__list" role="tablist" aria-label="<?= e($makineler['ad']) ?>" aria-orientation="vertical">
          <?php foreach ($sekmeler as $i => $s): ?>
            <button class="mk__tab<?= $i === 0 ? ' is-on' : '' ?>" type="button" role="tab" id="tab-<?= e($s['key']) ?>" aria-controls="hizmet-<?= e($s['key']) ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"<?= $i === 0 ? '' : ' tabindex="-1"' ?> data-tab>
              <span class="mk__no"><?= $s['no'] ?></span>
              <span class="mk__ad"><?= e($s['ad']) ?><small><?= e($s['ozellik']) ?></small></span>
              <span class="mk__ok"><?= ico('ok', 16) ?></span>
            </button>
          <?php endforeach; ?>
        </div>

        <?php foreach ($sekmeler as $i => $s): ?>
          <article class="mk__panel<?= $s['beyaz'] ? ' mk__panel--beyaz' : '' ?>" role="tabpanel" id="hizmet-<?= e($s['key']) ?>" aria-labelledby="tab-<?= e($s['key']) ?>" data-tab-panel<?= $i === 0 ? '' : ' hidden' ?>>
            <div class="mk__body">
              <p class="mk__count"><?= $s['no'] ?> / <?= sprintf('%02d', count($sekmeler)) ?></p>
              <h3 class="mk__title"><?= e($s['ad']) ?></h3>
              <p class="mk__desc"><?= e($s['metin']) ?></p>
              <?php if ($s['maddeler']): ?>
                <ul class="mk__uses">
                  <?php foreach ($s['maddeler'] as $m): ?><li><?= ico('tik', 14) ?><span><?= e($m) ?></span></li><?php endforeach; ?>
                </ul>
              <?php endif; ?>
              <div class="mk__ctas">
                <a class="btn btn--green" href="<?= e(wa_bag('Merhaba, ' . $s['ad'] . ' için teklif almak istiyorum.')) ?>" target="_blank" rel="noopener">Teklif iste<?= ico('ok', 16) ?></a>
                <a class="btn btn--line" href="tel:<?= SITE['tel_href'] ?>"><?= ico('telefon', 16) ?><?= e(SITE['tel']) ?></a>
              </div>
            </div>
            <figure class="mk__media">
              <span class="mk__etiket"><?= e($s['ozellik']) ?></span>
              <img src="<?= asset($s['gorsel']) ?>" alt="<?= e($s['ad']) ?>" loading="lazy" decoding="async">
            </figure>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php /* ---------- SSS: çizgili liste ---------- */ ?>
  <section class="faq" id="sss" aria-labelledby="sss-baslik">
    <div class="container faq__grid">
      <div class="faq__head">
        <?= bolum_bas((string) ic('home', 'sss.baslik'), 'sss-baslik', (string) ic('home', 'sss.metin')) ?>
        <p class="faq__more" data-reveal><?= e((string) ic('home', 'sss.tel_metin')) ?> <a href="tel:<?= SITE['tel_href'] ?>"><?= e(SITE['tel']) ?></a></p>
      </div>
      <div class="faq__list">
        <?php foreach (SSS as $i => $s): ?>
          <details class="qa" name="sss" data-reveal<?= $i === 0 ? ' open' : '' ?>>
            <summary>
              <span class="qa__no" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span>
              <span class="qa__q"><?= e($s['soru']) ?></span>
              <span class="qa__icon" aria-hidden="true"></span>
            </summary>
            <div class="qa__a"><p><?= e($s['cevap']) ?></p></div>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
    <script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn($s) => ['@type' => 'Question', 'name' => $s['soru'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $s['cevap']]], SSS)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
  </section>

  <?php /* ---------- İletişim ve konum ---------- */ ?>
  <section class="contact sec--grey" id="iletisim" aria-labelledby="iletisim-baslik">
    <div class="container contact__grid">
      <div class="contact__info">
        <?= bolum_bas((string) ic('home', 'dunya.baslik'), 'iletisim-baslik', (string) ic('home', 'dunya.metin')) ?>

        <ul class="contact__list" data-reveal>
          <li>
            <a class="contact__row" href="tel:<?= SITE['tel_href'] ?>">
              <span class="contact__ico"><?= ico('telefon', 18) ?></span>
              <span class="contact__txt"><small>Telefon</small><strong><?= e(SITE['tel']) ?></strong></span>
              <span class="contact__go"><?= ico('ok-capraz', 16) ?></span>
            </a>
          </li>
          <li>
            <a class="contact__row" href="<?= e(wa_bag('Merhaba, teklif almak istiyorum.')) ?>" target="_blank" rel="noopener">
              <span class="contact__ico"><?= ico('whatsapp', 18) ?></span>
              <span class="contact__txt"><small>WhatsApp</small><strong><?= e(SITE['wa']) ?></strong></span>
              <span class="contact__go"><?= ico('ok-capraz', 16) ?></span>
            </a>
          </li>
          <li>
            <a class="contact__row" href="mailto:<?= e(SITE['eposta']) ?>">
              <span class="contact__ico"><?= ico('posta', 18) ?></span>
              <span class="contact__txt"><small>E-posta</small><strong><?= e(SITE['eposta']) ?></strong></span>
              <span class="contact__go"><?= ico('ok-capraz', 16) ?></span>
            </a>
          </li>
          <?php foreach (ADRESLER as $a): ?>
          <li>
            <a class="contact__row" href="https://www.google.com/maps/search/?api=1&query=<?= rawurlencode($a['metin']) ?>" target="_blank" rel="noopener">
              <span class="contact__ico"><?= ico('konum', 18) ?></span>
              <span class="contact__txt"><small><?= e($a['ad']) ?></small><strong><?= e($a['metin']) ?></strong></span>
              <span class="contact__go"><?= ico('ok-capraz', 16) ?></span>
            </a>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <figure class="contact__map" data-reveal>
        <iframe src="<?= e($harita) ?>" title="Kırmaksan fabrika konumu — Google Haritalar" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        <figcaption class="contact__pin">
          <span><strong><?= e(SITE['ad']) ?></strong><?= e(SITE['fabrika']) ?></span>
          <a class="btn btn--green btn--sm" href="<?= e($yolTarif) ?>" target="_blank" rel="noopener">Yol tarifi<?= ico('ok', 14) ?></a>
        </figcaption>
      </figure>
    </div>
  </section>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
