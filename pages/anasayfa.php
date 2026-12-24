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
        <a class="btn btn--ghost" href="<?= str_starts_with(HERO['ikinci']['yol'], '/#') ? e(substr(HERO['ikinci']['yol'], 1)) : url(HERO['ikinci']['yol']) ?>"><?= e(HERO['ikinci']['ad']) ?></a>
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

  <?php /* ---------- İletişim: solda kırmızı ana blok, sağda dört sade blok ---------- */ ?>
  <section class="contact" id="iletisim" aria-labelledby="iletisim-baslik">
    <div class="container contact__grid" data-reveal>
      <div class="contact__ana">
        <div>
          <h2 class="s-title" id="iletisim-baslik"><?= e((string) ic('home', 'dunya.baslik')) ?></h2>
          <p class="s-lead"><?= e((string) ic('home', 'dunya.metin')) ?></p>
        </div>
        <a class="btn" href="<?= e(wa_bag('Merhaba, teklif almak istiyorum.')) ?>" target="_blank" rel="noopener">Teklif Al</a>
      </div>
      <a class="contact__blok" href="tel:<?= SITE['tel_href'] ?>"><small>Telefon</small><strong><?= e(SITE['tel']) ?></strong></a>
      <a class="contact__blok" href="mailto:<?= e(SITE['eposta']) ?>"><small>E-posta</small><strong><?= e(SITE['eposta']) ?></strong></a>
      <?php foreach (ADRESLER as $a): ?>
        <a class="contact__blok" href="https://www.google.com/maps/dir/?api=1&destination=<?= rawurlencode($a['metin']) ?>" target="_blank" rel="noopener"><small><?= e($a['ad']) ?></small><strong><?= e($a['metin']) ?></strong></a>
      <?php endforeach; ?>
    </div>
  </section>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
