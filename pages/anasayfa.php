<?php
/* Ana sayfa (Arda 2026-12-21): Çim Dünyası tasarım kimliği, Kırmaksan içeriği ve marka renkleri (beyaz · siyah · kırmızı).
   Akış: hero videosu → hakkımızda → tesisler (ölçek şeridi) → makineler (sekmeler) → süreç → referanslar → SSS → iletişim.
   Metinler panelden: content/<dil>/home.json, urunler.json, referanslar.json, site.json. Şimdilik alt sayfa yok; bağlantılar bölümlere gider. */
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
        'metin' => ($ic['ozet'] ?? '') ?: $u['kisa'], 'gorsel' => ($ic['gorsel'] ?? '') ?: $u['gorsel'],
        'beyaz' => !empty($ic['beyaz']),
        'maddeler' => array_slice(array_values(array_filter((array) ($ic['ozellikler'] ?? []), 'is_string')), 0, 4),
    ];
}

/* Referans görselleri: her referansın SON karelerinden başlayarak sırayla birer kare (en çok 8) —
   galerilerin başı şantiye tabelası ve hafriyat, sonu bitmiş tesis; şeritte bitmiş hâller öne gelsin. */
$kareler = [];
$refler  = array_map(fn($r) => ['ad' => $r['ad'], 'g' => array_reverse(array_column((array) ($r['gorseller'] ?? []), 'gorsel'))], (array) ic('referanslar', 'referanslar', []));
for ($n = 0; $n < 7 && count($kareler) < 8; $n++) {
    foreach ($refler as $r) {
        if (isset($r['g'][$n]) && count($kareler) < 8) $kareler[] = ['ad' => $r['ad'], 'gorsel' => $r['g'][$n]];
    }
}
$bicimler = ['wide', 'tall', 'square', 'tall', 'wide', 'square'];

$fabrika  = ADRESLER[0] ?? ['ad' => 'Fabrika', 'metin' => SITE['fabrika']];
$harita   = 'https://maps.google.com/maps?q=' . rawurlencode($fabrika['metin']) . '&z=14&hl=tr&output=embed';
$yolTarif = 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($fabrika['metin']);
?>

<main id="icerik">

  <?php /* ---------- Hero: tam ekran video + başlık + ürün şeridi ---------- */ ?>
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

    <div class="container hero__bottom">
      <nav class="hero__tabs" aria-label="Ürün grupları">
        <?php foreach ($tesisler['urunler'] as $u): ?>
          <a class="hero__tab" href="#tesisler"><span class="hero__tab-bar"><i></i></span><span class="hero__tab-name"><?= e($u['ad']) ?></span></a>
        <?php endforeach; ?>
        <a class="hero__tab" href="#urunler"><span class="hero__tab-bar"><i></i></span><span class="hero__tab-name"><?= e($makineler['ad']) ?></span></a>
      </nav>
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
              <img src="<?= asset(($ic['gorsel'] ?? '') ?: $u['gorsel']) ?>" alt="<?= e($u['ad']) ?>" loading="lazy" decoding="async">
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

  <?php /* ---------- Makineler: sekmeli yapı (menüden #hizmet-<makine> ile gelince o sekme açılır) ---------- */ ?>
  <section class="services" id="urunler" aria-labelledby="urunler-baslik">
    <div class="container">
      <div class="sec-top">
        <?= bolum_bas($makineler['baslik'], 'urunler-baslik', 'Hattı oluşturan makineleri kendi fabrikamızda üretiyoruz.') ?>
        <a class="btn btn--green" href="#iletisim" data-reveal>Teklif Al<?= ico('ok', 16) ?></a>
      </div>

      <div class="stabs" data-tabs data-reveal>
        <div class="stabs__list" role="tablist" aria-label="<?= e($makineler['ad']) ?>">
          <?php foreach ($sekmeler as $i => $s): ?>
            <button class="stab<?= $i === 0 ? ' is-on' : '' ?>" type="button" role="tab" id="tab-<?= e($s['key']) ?>" aria-controls="hizmet-<?= e($s['key']) ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"<?= $i === 0 ? '' : ' tabindex="-1"' ?> data-tab>
              <span class="stab__ico"><?= ico('makine', 16) ?></span><?= e($s['ad']) ?>
            </button>
          <?php endforeach; ?>
          <span class="stabs__ink" aria-hidden="true" data-tabs-ink></span>
        </div>

        <?php foreach ($sekmeler as $i => $s): ?>
          <article class="spanel<?= $s['beyaz'] ? ' spanel--beyaz' : '' ?>" role="tabpanel" id="hizmet-<?= e($s['key']) ?>" aria-labelledby="tab-<?= e($s['key']) ?>" data-tab-panel<?= $i === 0 ? '' : ' hidden' ?>>
            <figure class="spanel__media"><img src="<?= asset($s['gorsel']) ?>" alt="<?= e($s['ad']) ?>" loading="lazy" decoding="async"></figure>
            <div class="spanel__body">
              <p class="spanel__count"><?= $s['no'] ?> / <?= sprintf('%02d', count($sekmeler)) ?> · <?= e($s['ozellik']) ?></p>
              <h3 class="spanel__title"><?= e($s['ad']) ?></h3>
              <p class="spanel__desc"><?= e($s['metin']) ?></p>
              <?php if ($s['maddeler']): ?>
                <p class="spanel__k">Öne çıkan özellikler</p>
                <ul class="spanel__uses">
                  <?php foreach ($s['maddeler'] as $m): ?><li><?= ico('tik', 14) ?><?= e($m) ?></li><?php endforeach; ?>
                </ul>
              <?php endif; ?>
              <div class="spanel__ctas">
                <a class="btn btn--green" href="<?= e(wa_bag('Merhaba, ' . $s['ad'] . ' için teklif almak istiyorum.')) ?>" target="_blank" rel="noopener">Teklif iste<?= ico('ok', 16) ?></a>
                <a class="btn btn--line" href="tel:<?= SITE['tel_href'] ?>"><?= ico('telefon', 16) ?><?= e(SITE['tel']) ?></a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php /* ---------- Süreç: sabitlenen yatay şerit (kaydırdıkça kartlar akar) ---------- */ ?>
  <section class="process" id="surec" aria-labelledby="surec-baslik">
    <div class="container">
      <div class="sec-top">
        <?= bolum_bas((string) ic('home', 'hizmetler.baslik'), 'surec-baslik') ?>
        <a class="btn btn--green" href="#iletisim" data-reveal>Bize Ulaşın<?= ico('ok', 16) ?></a>
      </div>
    </div>

    <div class="container">
      <ol class="surec">
        <?php foreach (HIZMETLER as $i => $h): ?>
          <li class="surec__kart" data-reveal style="--d: <?= $i * 90 ?>ms">
            <figure class="surec__gorsel"><img src="<?= asset($h['gorsel']) ?>" alt="<?= e($h['ad']) ?>" loading="lazy" decoding="async"></figure>
            <div class="surec__govde">
              <span class="surec__no"><?= sprintf('%02d', $i + 1) ?></span>
              <h3 class="surec__baslik"><?= e($h['ad']) ?></h3>
              <p class="surec__metin"><?= e($h['metin']) ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <?php /* ---------- Referanslar: sürüklenen görsel şeridi, dokununca büyür ---------- */ ?>
  <?php if ($kareler): ?>
  <section class="projects" id="referanslar" aria-labelledby="referanslar-baslik">
    <div class="container sec-top">
      <?= bolum_bas((string) ic('referanslar', 'sayfa.baslik'), 'referanslar-baslik', (string) ic('referanslar', 'sayfa.metin')) ?>
      <div class="car__ctrl" data-reveal>
        <button class="icon-btn" type="button" aria-label="Önceki görseller" data-car-prev><?= ico('onceki', 18) ?></button>
        <button class="icon-btn" type="button" aria-label="Sonraki görseller" data-car-next><?= ico('sonraki', 18) ?></button>
      </div>
    </div>

    <div class="car" data-car>
      <ul class="car__track" data-car-track data-gallery tabindex="0" aria-label="Referans görselleri, sağa ve sola kaydırın">
        <?php foreach ($kareler as $i => $k): ?>
          <li class="car__item car__item--<?= $bicimler[$i % count($bicimler)] ?>">
            <button class="car__btn" type="button" data-full="<?= asset($k['gorsel']) ?>" data-cap="<?= e($k['ad']) ?>" aria-label="<?= e($k['ad']) ?> görselini büyüt">
              <img src="<?= asset($k['gorsel']) ?>" alt="<?= e($k['ad']) ?>" loading="lazy" decoding="async" draggable="false">
              <span class="car__cap"><span class="tag tag--glass"><span class="tag__ad"><?= e($k['ad']) ?></span></span><span class="car__zoom"><?= ico('ara', 16) ?></span></span>
            </button>
          </li>
        <?php endforeach; ?>
      </ul>
      <div class="container car__foot"><div class="car__bar" aria-hidden="true"><i data-car-bar></i></div><span class="car__hint">Sürükleyin ya da okları kullanın</span></div>
    </div>

    <dialog class="lightbox" data-lightbox aria-label="Görsel önizleme">
      <img src="" alt="" data-lb-img>
      <p class="lightbox__cap" data-lb-cap></p>
      <button class="lightbox__btn lightbox__btn--close" type="button" aria-label="Kapat" data-lb-close><?= ico('kapat', 20) ?></button>
      <button class="lightbox__btn lightbox__btn--prev" type="button" aria-label="Önceki görsel" data-lb-prev><?= ico('onceki', 20) ?></button>
      <button class="lightbox__btn lightbox__btn--next" type="button" aria-label="Sonraki görsel" data-lb-next><?= ico('sonraki', 20) ?></button>
    </dialog>
  </section>
  <?php endif; ?>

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
