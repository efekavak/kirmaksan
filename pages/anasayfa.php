<?php
/* Ana sayfa (Arda 2026-12-21): Çim Dünyası tasarım kimliği, Kırmaksan içeriği ve marka renkleri (beyaz · siyah · kırmızı).
   Akış: hero videosu → hakkımızda → tesisler (ölçek şeridi) → makineler (açılan paneller) → SSS → iletişim.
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

/* Makine panelleri: ad ve görsel menüden, özet ürün içeriğinden */
$paneller = [];
foreach ($makineler['urunler'] as $u) {
    $key = basename($u['yol']);
    $ic  = URUN_ICERIK[$key] ?? [];
    $paneller[] = [
        'key' => $key, 'ad' => $u['ad'],
        'metin' => ($ic['ozet'] ?? '') ?: $u['kisa'], 'gorsel' => urun_gorsel($key, ($ic['gorsel'] ?? '') ?: $u['gorsel'], 'makine'),
    ];
}
?>

<main id="icerik">

  <?php /* ---------- Hero (Arda 2026-12-25, samsuncimdunyasi.com düzeni): başlık, metin ve butonlar sabit, alta yaslı;
           altta sekme şeridi. Sekmenin çizgisi dolunca arka plan sıradaki görsele geçer: ilk sekme hero videosu,
           diğerleri makine görselleri (assets/img/makine, 1600×900). ---------- */
  $ikinciYol = str_starts_with(HERO['ikinci']['yol'], '/#') ? substr(HERO['ikinci']['yol'], 1) : url(HERO['ikinci']['yol']);
  $heroSlayt = [['ad' => 'Zeytinyağı Tesisleri', 'video' => HERO['video'], 'poster' => HERO['poster'], 'alt' => HERO['alt']]];
  foreach (['dekantor', 'separator', 'malaksor', 'renk-ayirma'] as $k) {
      foreach ($makineler['urunler'] as $u) {
          if (basename($u['yol']) === $k && is_file(MK_ROOT . "/assets/img/makine/$k.webp")) {
              $heroSlayt[] = ['ad' => $u['ad'], 'gorsel' => "assets/img/makine/$k.webp", 'alt' => $u['ad']];
          }
      }
  }
  ?>
  <section class="hero" aria-label="Kırmaksan" data-hero>
    <div class="hero__frame" data-hero-frame>
      <?php foreach ($heroSlayt as $i => $sl): ?>
        <div class="hero__media<?= $i === 0 ? ' is-active' : '' ?>" id="hero-slayt-<?= $i ?>" role="tabpanel" aria-labelledby="hero-sekme-<?= $i ?>" data-hero-slide<?= $i ? ' aria-hidden="true"' : '' ?>>
          <?php if (!empty($sl['video'])): ?>
            <video src="<?= asset($sl['video']) ?>" poster="<?= asset($sl['poster']) ?>" muted playsinline preload="auto" aria-label="<?= e($sl['alt']) ?>"></video>
          <?php else: ?>
            <img data-src="<?= asset($sl['gorsel']) ?>" alt="<?= e($sl['alt']) ?>" width="1600" height="900" decoding="async">
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="container hero__inner">
      <h1 class="hero__title"><?= e(HERO['baslik']) ?></h1>
      <p class="hero__lead"><?= e(HERO['metin']) ?></p>
      <div class="hero__ctas">
        <a class="btn btn--light" href="#iletisim">Teklif Al<?= ico('ok', 18) ?></a>
        <a class="btn btn--ghost" href="<?= e($ikinciYol) ?>"><?= e(HERO['ikinci']['ad']) ?></a>
      </div>
    </div>

    <div class="container hero__bottom">
      <div class="hero__tabs" role="tablist" aria-label="Ürünler" style="--n: <?= count($heroSlayt) ?>">
        <?php foreach ($heroSlayt as $i => $sl): ?>
          <button type="button" class="hero__tab<?= $i === 0 ? ' is-active' : '' ?>" id="hero-sekme-<?= $i ?>" role="tab" aria-controls="hero-slayt-<?= $i ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" data-hero-tab><span class="hero__tab-bar"><i></i></span><span class="hero__tab-name"><?= e($sl['ad']) ?></span></button>
        <?php endforeach; ?>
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
      <ul class="feats feats--izgara feats--koyu" aria-label="Öne çıkan özellikler">
        <?php foreach (HK_OZELLIK as $i => $o): ?>
          <li class="feats__item" data-reveal style="--d: <?= min($i, 4) * 80 ?>ms">
            <span class="feats__ikon"><?= ikon($o['ikon'] ?? 'tik') ?></span>
            <div>
              <strong class="feats__title"><?= e($o['ad']) ?></strong>
              <span class="feats__text"><?= e($o['metin'] ?? '') ?></span>
            </div>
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

  <?php /* ---------- Makineler: yan yana paneller; üzerine gelinen (mobilde dokunulan) genişler.
     Menüden #hizmet-<makine> ile gelince o makine açılır (ana.js › data-paneller). ---------- */ ?>
  <section class="services" id="urunler" aria-labelledby="urunler-baslik">
    <div class="container">
      <?= bolum_bas($makineler['baslik'], 'urunler-baslik', 'Hattı oluşturan makineleri kendi fabrikamızda üretiyoruz.') ?>
      <div class="mk" data-paneller data-reveal>
        <?php foreach ($paneller as $i => $m): ?>
          <article class="mk__panel<?= $i === 0 ? ' is-on' : '' ?>" id="hizmet-<?= e($m['key']) ?>">
            <img src="<?= asset($m['gorsel']) ?>" alt="<?= e($m['ad']) ?>" width="1600" height="900" loading="lazy" decoding="async">
            <button class="mk__ac" type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>"><span><?= e($m['ad']) ?></span></button>
            <div class="mk__yazi">
              <h3><?= e($m['ad']) ?></h3>
              <p><?= e($m['metin']) ?></p>
              <a class="btn btn--green" href="<?= e(wa_bag('Merhaba, ' . $m['ad'] . ' için teklif almak istiyorum.')) ?>" target="_blank" rel="noopener">Teklif Al</a>
            </div>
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
        <div class="faq__more" data-reveal>
          <p><?= e((string) ic('home', 'sss.tel_metin')) ?></p>
          <a class="btn btn--dark" href="tel:<?= SITE['tel_href'] ?>"><?= ico('telefon', 18) ?><span><?= e(SITE['tel']) ?></span></a>
        </div>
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

  <?php /* ---------- İletişim (Arda 2026-12-25, samsuncimdunyasi.com düzeni): solda başlık ve satır satır kanallar,
           sağda fabrika haritası + yol tarifi kartı. Satırlar: includes/iletisim-satirlar.php ---------- */ ?>
  <section class="contact sec--grey" id="iletisim" aria-labelledby="iletisim-baslik">
    <div class="container ctc">
      <div class="ctc__info">
        <?= bolum_bas((string) ic('home', 'dunya.baslik'), 'iletisim-baslik', (string) ic('home', 'dunya.metin')) ?>
        <?php require __DIR__ . '/../includes/iletisim-satirlar.php'; ?>
      </div>
      <?php require __DIR__ . '/../includes/iletisim-harita.php'; ?>
    </div>
  </section>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
