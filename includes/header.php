<?php
/* Header (Arda 2026-12-21, Çim Dünyası kimliği): yüzen beyaz hap — solda logo, ortada büyük harf menü, sağda dil + Teklif Al.
   Menü başlıkları ve hiyerarşi canlı siteyle aynı: Ana Sayfa · Kurumsal (Hakkımızda, Referanslar, Kariyer, Blog) · Ürünler · İletişim.
   Ürünler → mega menü (solda başlıklar, sağda görsel). Ürünler ürün sayfalarına, Teklif Al ve İletişim iletişim sayfasına gider. */
$kok       = url();
$tesisler  = URUN_GRUPLARI['tesisler'];
$makineler = URUN_GRUPLARI['makineler'];
$dilSimdi  = array_values(array_filter(DILLER, fn($d) => $d['dil'] === DIL))[0];
$menu      = ic('site', 'menu', []);   // panel › Menü
$kurumsal  = menu_baglantilari('kurumsal');
$simdiki = $sayfa ?? 'anasayfa';
if ($simdiki === 'yazi') $simdiki = 'blog';
/* Mega menü öğeleri: her ürün kendi sayfasına */
$megaOgeler = [];
foreach ($tesisler['urunler'] as $u)  $megaOgeler[] = ['gorsel' => urun_gorsel($u['yol'], $u['gorsel'], 'kapak')] + $u + ['grupAd' => $tesisler['ad'],  'ikon' => 'fabrika', 'hedef' => url($u['yol'])];
foreach ($makineler['urunler'] as $u) $megaOgeler[] = ['gorsel' => urun_gorsel($u['yol'], $u['gorsel'], 'makine')] + $u + ['grupAd' => $makineler['ad'], 'ikon' => 'makine',  'hedef' => url($u['yol'])];
$megaIlk = $megaOgeler[0];
/* Mega menü sütunları: canlı sitedeki sıra — Zeytinyağı Üretim Tesisi (butik/orta/büyük), Pirina, makineler */
$olcekli = array_values(array_filter($megaOgeler, fn($u) => $u['grupAd'] === $tesisler['ad'] && stripos(basename($u['yol']), 'pirina') === false));
$digerTesis = array_values(array_filter($megaOgeler, fn($u) => $u['grupAd'] === $tesisler['ad'] && stripos(basename($u['yol']), 'pirina') !== false));
$makineOge = array_values(array_filter($megaOgeler, fn($u) => $u['grupAd'] === $makineler['ad']));
$megaOge = function (array $u, string $sinif, bool $ilk = false) {
    return '<a class="' . $sinif . '" href="' . e($u['hedef']) . '" data-mm-item data-img="' . asset($u['gorsel']) . '" data-name="' . e($u['ad']) . '" data-desc="' . e($u['kisa']) . '" data-group="' . e($u['grupAd']) . '" data-uses=""' . ($ilk ? ' aria-current="true"' : '') . '>';
};
?>
<header class="site-header<?= !empty($ust_bindir) ? ' is-overlay' : '' ?>" data-header>
  <div class="header-main">
    <div class="header-main__inner">
      <a class="brand" href="<?= $kok ?>" aria-label="Kırmaksan ana sayfa">
        <img src="<?= asset('assets/logo/kirmaksan.svg') ?>" alt="Kırmaksan" width="972" height="474">
      </a>

      <nav class="nav" aria-label="Ana menü">
        <ul class="nav__list">
          <li class="nav__item"><a class="nav__link" href="<?= $kok ?>"<?= $simdiki === 'anasayfa' ? ' aria-current="page"' : '' ?>><?= e($menu['anasayfa']) ?></a></li>
          <li class="nav__item has-drop" data-drop>
            <button class="nav__link" type="button" aria-expanded="false" aria-controls="drop-kurumsal"<?= in_array($simdiki, array_column($kurumsal, 'yol'), true) ? ' aria-current="page"' : '' ?>><?= e($menu['kurumsal_ad']) ?><?= ico('asagi', 14) ?></button>
            <div class="drop drop--kurumsal" id="drop-kurumsal" hidden data-drop-panel>
              <ul>
                <?php foreach ($kurumsal as $k): ?>
                  <li><a class="drop__link" href="<?= url($k['yol']) ?>"<?= $simdiki === $k['yol'] ? ' aria-current="page"' : '' ?>><span class="drop__name"><?= e($k['ad']) ?></span><?= ico('ok-capraz', 14) ?></a></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </li>
          <li class="nav__item has-mega" data-mega>
            <button class="nav__link" type="button" aria-expanded="false" aria-controls="mega-urunler"<?= in_array($simdiki, ['urunler', 'urun'], true) ? ' aria-current="page"' : '' ?>><?= e($menu['urunler']) ?><?= ico('asagi', 14) ?></button>
          </li>
          <li class="nav__item"><a class="nav__link" href="<?= url('iletisim') ?>"<?= $simdiki === 'iletisim' ? ' aria-current="page"' : '' ?>><?= e($menu['iletisim']) ?></a></li>
        </ul>
      </nav>

      <div class="header-actions">
        <?php if (count(DILLER) > 1): ?>
        <div class="nav__item has-drop dil-sec" data-drop>
          <button class="nav__link dil-sec__btn" type="button" aria-expanded="false" aria-controls="drop-dil" aria-label="Dil: <?= e($dilSimdi['ad']) ?>"><img class="bayrak" src="<?= asset('assets/img/bayrak/' . strtolower($dilSimdi['kod']) . '.svg') ?>" alt="" width="20" height="15"><?= e($dilSimdi['kod']) ?><?= ico('asagi', 14) ?></button>
          <div class="drop dil-sec__drop" id="drop-dil" hidden data-drop-panel>
            <ul>
              <?php foreach (DILLER as $d): ?>
                <li><a class="dil-sec__link" href="<?= dil_url($d['dil']) ?>" lang="<?= $d['lang'] ?>" hreflang="<?= $d['lang'] ?>"<?= $d['dil'] === DIL ? ' aria-current="true"' : '' ?>><img class="bayrak" src="<?= asset('assets/img/bayrak/' . strtolower($d['kod']) . '.svg') ?>" alt="" width="20" height="15"><?= e($d['ad']) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
        <?php endif; ?>
        <a class="btn btn--green btn--sm btn--fly header-actions__cta" href="<?= url('iletisim') ?>"><?= e($menu['dugme']) ?><span class="btn__ico"><?= ico('ok', 16) ?></span></a>
        <button class="icon-btn menu-toggle" type="button" aria-label="Menüyü aç" aria-expanded="false" aria-controls="mobil-menu" data-menu-toggle><?= ico('menu', 22) ?></button>
      </div>
    </div>

    <!-- Mega menü: Ürünler — solda tesis ve makine başlıkları, sağda üzerine gelinen ürünün görseli -->
    <div class="mega" id="mega-urunler" hidden data-mega-panel>
      <div class="mega__inner">
        <div class="mgc">
          <div class="mgc__liste">
            <p class="mg__baslik"><?= e($tesisler['ad']) ?></p>
            <?php foreach (array_merge($olcekli, $digerTesis) as $i => $u): ?><?= $megaOge($u, 'mgc__link', $i === 0) ?><?= e($u['ad']) ?></a><?php endforeach; ?>
          </div>
          <div class="mgc__liste">
            <p class="mg__baslik"><?= e($makineler['ad']) ?></p>
            <?php foreach ($makineOge as $u): ?><?= $megaOge($u, 'mgc__link') ?><?= e($u['ad']) ?></a><?php endforeach; ?>
            <a class="mgc__link mgc__tum" href="<?= url('urunler') ?>">Tüm Ürünler</a>
          </div>
          <a class="mgc__gorsel" href="<?= e($megaIlk['hedef']) ?>" data-mm-preview aria-label="<?= e($megaIlk['ad']) ?>">
            <img src="<?= asset($megaIlk['gorsel']) ?>" alt="" loading="lazy" decoding="async" data-mm-img>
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
      <a class="brand" href="<?= $kok ?>" aria-label="Kırmaksan ana sayfa"><img src="<?= asset('assets/logo/kirmaksan.svg') ?>" alt="Kırmaksan" width="972" height="474"></a>
      <button class="icon-btn" type="button" aria-label="Menüyü kapat" data-menu-close><?= ico('kapat', 22) ?></button>
    </div>

    <nav class="mm__body" aria-label="Mobil menü">
      <a class="mm1__link" href="<?= $kok ?>" data-menu-close><?= e($menu['anasayfa']) ?><?= ico('ok', 16) ?></a>
      <details class="mm1__acc">
        <summary><?= e($menu['kurumsal_ad']) ?><?= ico('asagi', 16) ?></summary>
        <div class="mm1__sub">
          <?php foreach ($kurumsal as $k): ?>
            <a class="mm1__svc" href="<?= url($k['yol']) ?>"><span><?= e($k['ad']) ?></span></a>
          <?php endforeach; ?>
        </div>
      </details>
      <details class="mm1__acc">
        <summary><?= e($menu['urunler']) ?><?= ico('asagi', 16) ?></summary>
        <div class="mm1__sub">
          <a class="mm1__svc" href="<?= url('urunler') ?>"><span>Tüm Ürünler</span></a>
          <?php foreach ([$tesisler, $makineler] as $g): ?>
            <p class="mm__label"><?= e($g['ad']) ?></p>
            <?php foreach ($g['urunler'] as $u): ?>
              <a class="mm1__svc" href="<?= url($u['yol']) ?>"><span><?= e($u['ad']) ?></span></a>
            <?php endforeach; ?>
          <?php endforeach; ?>
        </div>
      </details>
      <a class="mm1__link" href="<?= url('iletisim') ?>"><?= e($menu['iletisim']) ?><?= ico('ok', 16) ?></a>
    </nav>

    <div class="mm__foot">
      <?php if (count(DILLER) > 1): ?>
        <div class="mm__dil"><?php foreach (DILLER as $d): ?><a href="<?= dil_url($d['dil']) ?>" lang="<?= $d['lang'] ?>" hreflang="<?= $d['lang'] ?>"<?= $d['dil'] === DIL ? ' aria-current="true"' : '' ?>><img class="bayrak" src="<?= asset('assets/img/bayrak/' . strtolower($d['kod']) . '.svg') ?>" alt="" width="20" height="15"><?= e($d['kod']) ?></a><?php endforeach; ?></div>
      <?php endif; ?>
      <a class="btn btn--green btn--block" href="<?= url('iletisim') ?>"><?= e($menu['dugme']) ?><?= ico('ok', 16) ?></a>
      <div class="mm__contact">
        <a href="tel:<?= SITE['tel_href'] ?>"><?= ico('telefon', 16) ?><?= e(SITE['tel']) ?></a>
        <a href="<?= e(wa_bag('Merhaba, bilgi almak istiyorum.')) ?>" target="_blank" rel="noopener"><?= ico('whatsapp', 16) ?>WhatsApp</a>
      </div>
    </div>
  </div>
</div>
