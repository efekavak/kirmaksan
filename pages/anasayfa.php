<?php require __DIR__ . '/../includes/head.php'; ?>
<?php require __DIR__ . '/../includes/header.php'; ?>

<main id="icerik">
  <section class="hero grain" aria-label="Kırmaksan">
    <video class="hero-gorsel" src="<?= asset(HERO['video']) ?>" poster="<?= asset(HERO['poster']) ?>" autoplay muted loop playsinline preload="auto" aria-label="<?= e(HERO['alt']) ?>"></video>
    <div class="kap hero-ic">
      <div class="hero-sol">
        <h1 class="hero-baslik"><?= e(HERO['baslik']) ?></h1>
        <p class="hero-alt"><?= e(HERO['metin']) ?></p>
        <div class="hero-eylem">
          <a class="btn btn-kirmizi" href="<?= url('iletisim') ?>">Teklif Al<?= ikon('sag') ?></a>
          <a class="bag-ok hero-bag" href="<?= url(HERO['ikinci']['yol']) ?>"><?= e(HERO['ikinci']['ad']) ?><?= ikon('sag') ?></a>
        </div>
      </div>
    </div>
  </section>

  <?php
  /* Hakkımızda: sade — solda başlık + yaptığımız işler (etiket), sağda kısa metin + buton */
  $hkEtiket = ['Projelendirme', 'Üretim', 'Kurulum', 'Servis', 'Yedek Parça', 'Kontinü Hat', 'Malaksör', 'Dekantör', 'Separatör'];
  ?>
  <section class="hakkimizda" aria-labelledby="hakkimizda-baslik">
    <div class="kap hk-ic">
      <div class="hk-sol">
        <h2 id="hakkimizda-baslik">Zeytinin Başkentinde, 2012'den Beri.</h2>
        <ul class="hk-etiket">
          <?php foreach ($hkEtiket as $et): ?><li><?= e($et) ?></li><?php endforeach; ?>
        </ul>
      </div>
      <div class="hk-sag">
        <p>Kırmaksan, 2012 yılında Makine Mühendisi İlkan Kırdan tarafından Edremit'te kuruldu. Bugün zeytinyağı fabrikalarının ihtiyaç duyduğu kontinü hatları, yıkama ve kırma makinelerini, dekantör ve separatörleri üretiyor, kuruyor ve teknik desteğini veriyoruz.</p>
        <a class="btn btn-koyu" href="<?= url('hakkimizda') ?>">Hakkımızda<?= ikon('sag') ?></a>
      </div>
    </div>
  </section>

  <?php
  /* Makineler: yan yana koyu paneller — beyaz çizgi makine çizimi, altta ad + özellik (Efe referansı) */
  $mkCizim = [
    // Zeytin yıkama: fanlı yıkama haznesi
    '<path d="M36 64h183v6H36z"/><path d="M40 70h175v58H40zM90 70v58M130 70v58M170 70v58"/><circle cx="65" cy="82" r="3"/><circle cx="110" cy="82" r="3"/><circle cx="150" cy="82" r="3"/><circle cx="192" cy="82" r="3"/><path d="M70 112h12M110 112h12M150 112h12M190 112h12"/><circle cx="52" cy="42" r="16"/><circle cx="52" cy="42" r="6"/><path d="M68 30h24v24H68zM46 57l-6 7M48 128v12M207 128v12M42 140h14M200 140h14"/>',
    // Kırıcı: huni, kırma odası, motor
    '<path d="M95 18h80l-20 34h-40zM105 52h60v48h-60z"/><circle cx="135" cy="76" r="16"/><path d="M135 62v28M121 76h28"/><path d="M40 70h55v30H40zM50 72v26M58 72v26M66 72v26M74 72v26M82 72v26M95 85h10"/><path d="M30 100h150v12H30zM40 112v26M170 112v26M150 112l15 18h15M34 138h14M164 138h14"/>',
    // Malaksör: üç yoğurma haznesi, üstte motorlar
    '<path d="M20 60h205"/><path d="M27 60v32a28 20 0 0 0 56 0V60M93 60v32a28 20 0 0 0 56 0V60M159 60v32a28 20 0 0 0 56 0V60"/><path d="M45 40h20v20H45zM111 40h20v20h-20zM177 40h20v20h-20zM55 34v6M121 34v6M187 34v6"/><path d="M20 126h205M30 60v80M215 60v80M122 112v14M24 140h14M207 140h14"/>',
    // Dekantör: konik gövdeli yatay tambur, motor, şase
    '<path d="M40 60h135l30 12v26l-30 12H40z"/><path d="M40 72h135M175 60v50M70 60v50M120 60v50"/><path d="M28 64h12v42H28z"/><circle cx="34" cy="85" r="5"/><path d="M205 75h20v20h-20zM100 60V44h30"/><path d="M48 110v18M168 110v18M30 128h185M30 128v12M215 128v12"/>',
    // Separatör: dikey motor, konik kapaklı tambur, şase
    '<path d="M40 40h40v60H40zM50 44v52M60 44v52M70 44v52"/><path d="M150 14v16M120 60l20-30h20l20 30z"/><path d="M115 60h70v40h-70z"/><circle cx="150" cy="78" r="6"/><path d="M80 70h35"/><path d="M35 100h160v12H35zM45 112v26M185 112v26M39 138h14M179 138h14"/>',
  ];
  $mkSira = [4, 3, 2, 0, 1]; // URUN_GRUPLARI makineler: yıkama, kırıcı, malaksör, dekantör, separatör
  /* Makineler (Efe, 2026-12-15 "daha minimal ve sade"): koyu tek ton, arka plan görseli ve ok kutusu yok; çizim + ad + özellik */
  ?>
  <section class="makineler" aria-label="Makinelerimiz">
    <ul class="mk-liste">
      <?php foreach ($mkSira as $i => $k): $u = URUN_GRUPLARI['makineler']['urunler'][$k]; ?>
        <li>
          <a class="mk-panel" href="<?= url($u['yol']) ?>">
            <svg class="mk-cizim" viewBox="0 0 240 150" aria-hidden="true"><?= $mkCizim[$i] ?></svg>
            <span class="mk-yazi"><span><?= e($u['ozellik']) ?></span><strong><?= e($u['ad']) ?></strong></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>

  <?php /* Projeden Servise (Efe, 2026-12-15): Makineler ile Rakamlar arasında beyaz bölüm; görsel kart, altta içeri çekilmiş buzlu cam panelde başlık + metin (Efe referansı) */ ?>
  <section class="hizmetler" aria-labelledby="hizmet-baslik">
    <div class="kap">
      <div class="bolum-bas">
        <h2 id="hizmet-baslik">Projeden Servise Yanınızdayız.</h2>
      </div>
      <ul class="hz-liste">
        <?php foreach (HIZMETLER as $h): ?>
          <li>
            <a class="hz-kart" href="<?= url($h['yol']) ?>">
              <img src="<?= asset($h['gorsel']) ?>" alt="" loading="lazy">
              <span class="hz-panel">
                <strong><?= e($h['ad']) ?></strong>
                <span><?= e($h['metin']) ?></span>
              </span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <?php /* Rakamlarla Kırmaksan (Efe, 2026-12-15): beyaz zemin, kutusuz — üstte/altta ince çizgi; solda başlık + metin + butonlar, sağda dikey ince çizgili 4 rakam */ ?>
  <section class="rakamlar" aria-labelledby="rakam-baslik">
    <div class="kap">
      <div class="rk-kutu">
        <div class="rk-sol">
          <h2 id="rakam-baslik">Rakamlarla Kırmaksan</h2>
          <p>Edremit'te kurulan Kırmaksan, bugün Balıkesir 2. OSB'deki 7.000 m² fabrikasında üretiyor. Hattınızı kapasitenize göre birlikte planlayalım.</p>
          <div class="rk-butonlar">
            <a class="btn btn-kirmizi" href="<?= url('iletisim') ?>">Teklif Al<?= ikon('sag') ?></a>
            <a class="btn btn-cizgili" href="tel:<?= SITE['tel_href'] ?>"><?= ikon('telefon') ?><?= e(SITE['tel']) ?></a>
          </div>
        </div>
        <ul class="rk-liste">
          <?php foreach (RAKAMLAR as $r): $yil = $r['sayi'] === SITE['kurulus']; ?>
            <li>
              <span class="rk-sayi"><span<?= $yil ? '' : ' data-sayac="' . $r['sayi'] . '"' ?>><?= $yil ? $r['sayi'] : number_format($r['sayi'], 0, ',', '.') ?></span><?php if ($r['ek'] !== ''): ?><small><?= e(trim($r['ek'])) ?></small><?php endif; ?></span>
              <span class="rk-metin"><?= e($r['metin']) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </section>

  <?php
  /* Sizin İçin Yazdıklarımız (Efe, 2026-12-15, sekizlounge.com akışı): solda başlık + metin + Tüm yazılar + oklar, sağda kayan kartlar */
  ?>
  <section class="blog-bolum" id="blog" aria-labelledby="blog-baslik">
    <div class="kap">
        <div class="bl-3" data-bl-akis>
          <div class="bl-3-sol">
            <h2 id="blog-baslik">Sizin İçin Yazdıklarımız</h2>
            <p>Zeytinyağı fabrikası kurulumu, makineler ve üretim üzerine rehber yazılar.</p>
            <div class="bl-3-alt">
              <a class="btn btn-cizgili" href="<?= url('blog') ?>">Tüm yazılar<?= ikon('sag') ?></a>
              <button class="bl-3-ok" type="button" data-bl-geri aria-label="Önceki yazılar"><?= ikon('sag') ?></button>
              <button class="bl-3-ok" type="button" data-bl-ileri aria-label="Sonraki yazılar"><?= ikon('sag') ?></button>
            </div>
          </div>
          <div class="bl-3-pencere">
            <ul class="bl-3-ray" data-bl-ray>
              <?php foreach (BLOG as $b): ?>
                <li>
                  <a class="bl-3-kart" href="<?= url($b['yol']) ?>" draggable="false">
                    <span class="bl-3-gorsel"><img src="<?= asset($b['gorsel']) ?>" alt="" loading="lazy" draggable="false"></span>
                    <span class="bl-3-yazi"><strong><?= e($b['baslik']) ?></strong><?= ikon('sag') ?></span>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
    </div>
  </section>

  <?php /* SSS (Efe referansı): üstte ortalı başlık; solda "başka sorunuz mu var" kartı, sağda sorular */ ?>
  <section class="sss" id="sss" aria-labelledby="sss-baslik">
    <div class="kap">
      <div class="sss-bas">
        <h2 id="sss-baslik">Sıkça Sorulan Sorular</h2>
        <p>Kırmaksan, makinelerimiz, tesis kapasiteleri ve servis hakkında en çok sorulanlar.</p>
      </div>
      <div class="sss-ic">
        <aside class="sss-kart">
          <div class="sss-kart-ic">
            <?= ikon('destek') ?>
            <h3>Başka Sorunuz mu Var?</h3>
            <p>Aradığınız cevabı bulamazsanız bizi arayın; hattınızı birlikte konuşalım.</p>
          </div>
          <ul class="sss-kart-iletisim">
            <li><a href="tel:<?= SITE['tel_href'] ?>"><?= ikon('telefon') ?><span><?= e(SITE['tel']) ?></span><?= ikon('sag') ?></a></li>
            <li><a href="https://wa.me/<?= SITE['wa_href'] ?>" target="_blank" rel="noopener"><?= ikon('whatsapp') ?><span><span class="gizli">WhatsApp: </span><?= e(SITE['wa']) ?></span><?= ikon('sag') ?></a></li>
            <li><a href="mailto:<?= SITE['eposta'] ?>"><?= ikon('posta') ?><span><?= e(SITE['eposta']) ?></span><?= ikon('sag') ?></a></li>
          </ul>
        </aside>
        <div class="sss-liste">
          <?php foreach (SSS as $i => $q): ?>
            <details name="sss"<?= $i === 0 ? ' open' : '' ?>>
              <summary><?= e($q['soru']) ?><span class="sss-isaret" aria-hidden="true"></span></summary>
              <p><?= e($q['cevap']) ?></p>
            </details>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <?php
  /* Balıkesir'den dünyaya: solda başlık + metin + buton, sağda noktalı dünya haritası.
     Merkez Balıkesir; IHRACAT listesindeki ülkelere yay çizilir (liste boşsa yalnız merkez görünür). */
  $hx = fn(float $boylam): float => round(($boylam + 180), 2);   // harita viewBox: 0 0 360 140
  $hy = fn(float $enlem): float => round((80 - $enlem), 2);
  $mx = $hx(27.9); $my = $hy(39.6);
  ?>
  <section class="dunya" aria-labelledby="dunya-baslik">
    <div class="kap dn-ic">
      <div class="dn-metin">
        <h2 id="dunya-baslik">Balıkesir'den Dünyaya</h2>
        <p>Hattınızı nerede kurmak isterseniz; projelendirme, kurulum ve servis için bize ulaşın.</p>
        <a class="btn btn-koyu" href="<?= url('iletisim') ?>">Bize Ulaşın<?= ikon('sag') ?></a>
      </div>
      <div class="dn-harita">
        <img src="<?= asset('assets/img/dunya.svg') ?>" alt="" width="360" height="140" loading="lazy">
        <svg class="dn-katman" viewBox="0 0 360 140" aria-hidden="true">
          <?php foreach (IHRACAT as $u): $ux = $hx($u['boylam']); $uy = $hy($u['enlem']); ?>
            <path d="M<?= $mx ?> <?= $my ?> Q<?= ($mx + $ux) / 2 ?> <?= min($my, $uy) - abs($ux - $mx) * .25 ?> <?= $ux ?> <?= $uy ?>"/>
            <circle cx="<?= $ux ?>" cy="<?= $uy ?>" r="1.4"/>
          <?php endforeach; ?>
        </svg>
        <span class="dn-merkez" style="left: <?= round($mx / 3.6, 2) ?>%; top: <?= round($my / 1.4, 2) ?>%;"><span class="dn-etiket">Balıkesir</span></span>
      </div>
    </div>
  </section>
</main>


<?php require __DIR__ . '/../includes/footer.php'; ?>
