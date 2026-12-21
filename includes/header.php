<?php
/* Header (Arda 2026-12-21, Çim Dünyası kimliği): yüzen beyaz hap — solda logo, ortada büyük harf menü, sağda dil + Teklif Al.
   Kaydırınca tam genişlik düz bara açılır (ana.js). Ürünler → ızgara kutulu mega menü + önizleme. Mobilde sade liste menü.
   Şimdilik yalnız ana sayfa yayında: bağlantılar ana sayfadaki bölümlere gider. */
$kok       = url();
$tesisler  = URUN_GRUPLARI['tesisler'];
$makineler = URUN_GRUPLARI['makineler'];
$dilSimdi  = array_values(array_filter(DILLER, fn($d) => $d['dil'] === DIL))[0];
$menu = [
    ['ad' => 'Kurumsal',    'capa' => '#hakkimizda'],
    ['ad' => 'Ürünler',     'capa' => '#urunler', 'mega' => true],
    ['ad' => 'Süreç',       'capa' => '#surec'],
    ['ad' => 'Referanslar', 'capa' => '#referanslar'],
    ['ad' => 'İletişim',    'capa' => '#iletisim'],
];
/* Mega menü kutuları: tesisler → ölçek şeridi, makineler → ilgili sekme */
$megaOgeler = [];
foreach ($tesisler['urunler'] as $u)  $megaOgeler[] = $u + ['grupAd' => $tesisler['ad'],  'ikon' => 'fabrika', 'hedef' => $kok . '#tesisler'];
foreach ($makineler['urunler'] as $u) $megaOgeler[] = $u + ['grupAd' => $makineler['ad'], 'ikon' => 'makine',  'hedef' => $kok . '#hizmet-' . basename($u['yol'])];
$megaIlk = $megaOgeler[0];
?>
<header class="site-header<?= !empty($ust_bindir) ? ' is-overlay' : '' ?>" data-header>
  <div class="header-main">
    <div class="header-main__inner">
      <a class="brand" href="<?= $kok ?>" aria-label="Kırmaksan ana sayfa">
        <img src="<?= asset('assets/logo/kirmaksan.png') ?>" alt="Kırmaksan" width="188" height="91">
      </a>

      <nav class="nav" aria-label="Ana menü">
        <ul class="nav__list">
          <?php foreach ($menu as $m): ?>
            <?php if (!empty($m['mega'])): ?>
              <li class="nav__item has-mega" data-mega>
                <button class="nav__link" type="button" aria-expanded="false" aria-controls="mega-urunler"><?= e($m['ad']) ?><?= ico('asagi', 14) ?></button>
              </li>
            <?php else: ?>
              <li class="nav__item"><a class="nav__link" href="<?= $kok . $m['capa'] ?>"><?= e($m['ad']) ?></a></li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
      </nav>

      <div class="header-actions">
        <?php if (count(DILLER) > 1): ?>
        <div class="nav__item has-drop dil-sec" data-drop>
          <button class="nav__link" type="button" aria-expanded="false" aria-controls="drop-dil" aria-label="<?= e($dilSimdi['ad']) ?>"><?= e($dilSimdi['kod']) ?><?= ico('asagi', 14) ?></button>
          <div class="drop" id="drop-dil" hidden data-drop-panel>
            <ul>
              <?php foreach (DILLER as $d): ?>
                <li><a class="drop__link" href="<?= dil_url($d['dil']) ?>" lang="<?= $d['lang'] ?>" hreflang="<?= $d['lang'] ?>"<?= $d['dil'] === DIL ? ' aria-current="true"' : '' ?>><span class="drop__name"><?= e($d['ad']) ?></span><span class="drop__desc"><?= e($d['kod']) ?></span></a></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
        <?php endif; ?>
        <a class="btn btn--green btn--sm btn--fly header-actions__cta" href="<?= $kok ?>#iletisim">Teklif Al<span class="btn__ico"><?= ico('ok', 16) ?></span></a>
        <button class="icon-btn menu-toggle" type="button" aria-label="Menüyü aç" aria-expanded="false" aria-controls="mobil-menu" data-menu-toggle><?= ico('menu', 22) ?></button>
      </div>
    </div>

    <!-- Mega menü: Ürünler (ızgara kutular + önizleme) -->
    <div class="mega" id="mega-urunler" hidden data-mega-panel>
      <div class="mega__inner">
        <div class="mv1">
          <div class="mv1__grid">
            <?php foreach ($megaOgeler as $i => $u): ?>
              <a class="mv1__tile" href="<?= e($u['hedef']) ?>" data-mm-item data-img="<?= asset($u['gorsel']) ?>" data-name="<?= e($u['ad']) ?>" data-desc="<?= e($u['kisa']) ?>" data-group="<?= e($u['grupAd']) ?>" data-uses=""<?= $i === 0 ? ' aria-current="true"' : '' ?>>
                <span class="mv1__ico"><?= ico($u['ikon'], 22) ?></span>
                <span class="mv1__name"><?= e($u['ad']) ?></span>
                <span class="mv1__group"><?= e($u['ozellik']) ?></span>
              </a>
            <?php endforeach; ?>
          </div>
          <a class="mmp mmp--side" href="<?= e($megaIlk['hedef']) ?>" data-mm-preview>
            <span class="mmp__media"><img src="<?= asset($megaIlk['gorsel']) ?>" alt="" loading="lazy" decoding="async" data-mm-img></span>
            <span class="mmp__body">
              <span class="mmp__group" data-mm-group><?= e($megaIlk['grupAd']) ?></span>
              <span class="mmp__name" data-mm-name><?= e($megaIlk['ad']) ?></span>
              <span class="mmp__desc" data-mm-desc><?= e($megaIlk['kisa']) ?></span>
              <span class="mmp__go">İncele<?= ico('ok', 16) ?></span>
            </span>
          </a>
        </div>
      </div>
    </div>
  </div>
</header>

<!-- Mobil menü -->
<div class="mobile-menu mm" id="mobil-menu" hidden data-mobile-menu>
  <div class="mm__panel">
    <div class="mm__head">
      <a class="brand" href="<?= $kok ?>" aria-label="Kırmaksan ana sayfa"><img src="<?= asset('assets/logo/kirmaksan.png') ?>" alt="Kırmaksan" width="188" height="91"></a>
      <button class="icon-btn" type="button" aria-label="Menüyü kapat" data-menu-close><?= ico('kapat', 22) ?></button>
    </div>

    <nav class="mm__body" aria-label="Mobil menü">
      <details class="mm1__acc">
        <summary>Ürünler<?= ico('asagi', 16) ?></summary>
        <div class="mm1__sub">
          <?php foreach ([$tesisler, $makineler] as $gi => $g): ?>
            <p class="mm__label"><?= e($g['ad']) ?></p>
            <?php foreach ($g['urunler'] as $u): ?>
              <a class="mm1__svc" href="<?= $kok . ($gi === 0 ? '#tesisler' : '#hizmet-' . basename($u['yol'])) ?>" data-menu-close><?= ico($gi === 0 ? 'fabrika' : 'makine', 18) ?><span><?= e($u['ad']) ?></span></a>
            <?php endforeach; ?>
          <?php endforeach; ?>
        </div>
      </details>
      <?php foreach ($menu as $m): if (!empty($m['mega'])) continue; ?>
        <a class="mm1__link" href="<?= $kok . $m['capa'] ?>" data-menu-close><?= e($m['ad']) ?><?= ico('ok', 16) ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="mm__foot">
      <?php if (count(DILLER) > 1): ?>
        <div class="mm__dil"><?php foreach (DILLER as $d): ?><a href="<?= dil_url($d['dil']) ?>" lang="<?= $d['lang'] ?>" hreflang="<?= $d['lang'] ?>"<?= $d['dil'] === DIL ? ' aria-current="true"' : '' ?>><?= e($d['kod']) ?></a><?php endforeach; ?></div>
      <?php endif; ?>
      <a class="btn btn--green btn--block" href="<?= $kok ?>#iletisim" data-menu-close>Teklif Al<?= ico('ok', 16) ?></a>
      <div class="mm__contact">
        <a href="tel:<?= SITE['tel_href'] ?>"><?= ico('telefon', 16) ?><?= e(SITE['tel']) ?></a>
        <a href="<?= e(wa_bag('Merhaba, bilgi almak istiyorum.')) ?>" target="_blank" rel="noopener"><?= ico('whatsapp', 16) ?>WhatsApp</a>
      </div>
    </div>
  </div>
</div>
