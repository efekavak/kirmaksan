<?php
/**
 * Header — logo solda, menü ortada (Tesisler ve Makineler mega menü), sağda telefon + "Teklif alın" (kırmızı).
 * Boy sabit; kayınca yalnız gölge eklenir (titreme dersi). Mega menü solid beyaz.
 * 1100px altında menü düğmesi + soldan tam genişlik çekmece.
 * Mega menü tetikleyicisi hub sayfasına giden bağlantıdır (JS yoksa oraya gider); JS onu açılır düğme yapar (data-mega-ac).
 */
$site      = km_site();
$tesisler  = km_tesisler();
$makineler = km_makineler();
?>
<header class="hdr" data-hdr>
  <div class="kap hdr__ic">
    <a class="hdr__logo" href="<?= e(url('')) ?>" aria-label="Kırmaksan ana sayfa">
      <img src="<?= e(asset($site['logo'])) ?>" alt="Kırmaksan" width="188" height="91">
    </a>

    <nav class="nav" aria-label="Ana menü">
      <ul class="nav__liste">
        <?php foreach (km_menu() as $oge): ?>
        <?php if (!empty($oge['mega'])): ?>
        <li class="nav__mega" data-mega>
          <a class="nav__a" href="<?= e(url($oge['href'])) ?>" data-mega-ac aria-controls="mega-<?= e($oge['mega']) ?>"<?= etkin($oge['href']) ? ' aria-current="page"' : '' ?>><?= e($oge['ad']) ?><?php partial('ikon', ['ad' => 'asagi']); ?></a>
          <div class="mega" id="mega-<?= e($oge['mega']) ?>" hidden>
            <div class="kap mega__ic">
              <?php if ($oge['mega'] === 'tesisler'): ?>
              <ul class="mega__kartlar">
                <?php foreach ($tesisler as $yol => $tesis): ?>
                <li>
                  <a class="mega__kart" href="<?= e(url($yol)) ?>">
                    <?php if ($tesis['gorsel']): ?><span class="mega__resim"><?= gorsel($tesis['gorsel'], $tesis['ad']) ?></span><?php else: /* gerçek görsel yok: yazı karosu (boş kutu ya da sahte görsel değil) */ ?><span class="mega__resim mega__resim--yazi" aria-hidden="true"><?= e($tesis['karo'] ?? $tesis['ad']) ?></span><?php endif; ?>
                    <strong><?= e($tesis['ad']) ?></strong>
                    <span class="sayi"><?= e($tesis['kapasite']) ?></span>
                    <small><?= e($tesis['ozet']) ?></small>
                  </a>
                </li>
                <?php endforeach; ?>
              </ul>
              <aside class="mega__yan">
                <p class="mega__yan-h">Günde kaç ton zeytin işleyeceksiniz?</p>
                <p>Kapasitenizi söyleyin, size uygun hattı ve yerleşimi birlikte planlayalım.</p>
                <a class="mega__hepsi" href="<?= e(url('zeytinyagi-tesisleri')) ?>">Bütün tesisler<?php partial('ikon', ['ad' => 'ok']); ?></a>
                <a class="mega__hepsi" href="<?= e(url('muhendislik')) ?>">Proje ve ruhsat<?php partial('ikon', ['ad' => 'ok']); ?></a>
                <?php partial('buton', ['metin' => 'Teklif alın', 'href' => 'iletisim', 'tur' => 'koyu', 'ok' => true]); ?>
              </aside>
              <?php else: ?>
              <ul class="mega__satirlar">
                <?php foreach ($makineler as $yol => $makine): ?>
                <li>
                  <a class="mega__satir" href="<?= e(url($yol)) ?>">
                    <?php if ($makine['gorsel']): ?><span class="mega__resim"><?= gorsel($makine['gorsel'], $makine['ad']) ?></span><?php else: ?><span class="mega__resim mega__resim--yazi" aria-hidden="true"><?= e($makine['karo'] ?? $makine['ad']) ?></span><?php endif; ?>
                    <span><strong><?= e($makine['ad']) ?></strong><small><?= e($makine['ozet']) ?></small></span>
                  </a>
                </li>
                <?php endforeach; ?>
              </ul>
              <aside class="mega__yan">
                <p class="mega__yan-h">Servis ve yedek parça</p>
                <p>Sezon öncesi bakım, arıza, revizyon ve orijinal yedek parça için arayın.</p>
                <a class="mega__tel" href="<?= e(tel_href($site['telefon'])) ?>"><?php partial('ikon', ['ad' => 'telefon']); ?><?= e($site['telefon']) ?></a>
                <a class="mega__hepsi" href="<?= e(url('makineler')) ?>">Bütün makineler<?php partial('ikon', ['ad' => 'ok']); ?></a>
                <a class="mega__hepsi" href="<?= e(url('servis')) ?>">Servis talebi<?php partial('ikon', ['ad' => 'ok']); ?></a>
              </aside>
              <?php endif; ?>
            </div>
          </div>
        </li>
        <?php else: ?>
        <li><a class="nav__a" href="<?= e(url($oge['href'])) ?>"<?= etkin($oge['href']) ? ' aria-current="page"' : '' ?>><?= e($oge['ad']) ?></a></li>
        <?php endif; ?>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="hdr__sag">
      <a class="hdr__tel" href="<?= e(tel_href($site['telefon'])) ?>" aria-label="Telefon: <?= e($site['telefon']) ?>"><?php partial('ikon', ['ad' => 'telefon']); ?><span><?= e($site['telefon']) ?></span></a>
      <span class="hdr__cta"><?php partial('buton', ['metin' => 'Teklif alın', 'href' => 'iletisim', 'tur' => 'birincil']); ?></span>
      <button class="hdr__menu" type="button" aria-label="Menüyü aç" aria-expanded="false" aria-controls="cekmece" data-cekmece-ac><?php partial('ikon', ['ad' => 'menu']); ?></button>
    </div>
  </div>
</header>

<div class="cekmece" id="cekmece" hidden data-cekmece>
  <div class="cekmece__ust">
    <img src="<?= e(asset($site['logo'])) ?>" alt="Kırmaksan" width="188" height="91">
    <button class="hdr__menu" type="button" aria-label="Menüyü kapat" data-cekmece-kapat><?php partial('ikon', ['ad' => 'kapat']); ?></button>
  </div>
  <nav class="cekmece__nav" aria-label="Mobil menü">
    <?php foreach (km_menu() as $oge): ?>
    <?php if (!empty($oge['mega'])): ?>
    <details class="cekmece__grup">
      <summary><?= e($oge['ad']) ?><?php partial('ikon', ['ad' => 'asagi']); ?></summary>
      <a class="cekmece__alt" href="<?= e(url($oge['href'])) ?>">Bütün <?= e(mb_strtolower($oge['ad'], 'UTF-8')) ?></a>
      <?php foreach ($oge['mega'] === 'tesisler' ? $tesisler : $makineler as $yol => $alt): ?>
      <a class="cekmece__alt" href="<?= e(url($yol)) ?>"><span><?= e($alt['ad']) ?></span><?php if (!empty($alt['kapasite'])): ?><span class="sayi"><?= e($alt['kapasite']) ?></span><?php endif; ?></a>
      <?php endforeach; ?>
    </details>
    <?php else: ?>
    <a href="<?= e(url($oge['href'])) ?>"<?= etkin($oge['href']) ? ' aria-current="page"' : '' ?>><?= e($oge['ad']) ?></a>
    <?php endif; ?>
    <?php endforeach; ?>
    <a href="<?= e(url('blog')) ?>">Blog</a>
    <a href="<?= e(url('iletisim')) ?>">İletişim</a>
  </nav>
  <div class="cekmece__alt-bilgi">
    <?php partial('buton', ['metin' => 'Teklif alın', 'href' => 'iletisim', 'tur' => 'birincil', 'ok' => true]); ?>
    <?php partial('buton', ['metin' => $site['telefon'], 'href' => tel_href($site['telefon']), 'tur' => 'hayalet', 'ikon' => 'telefon']); ?>
  </div>
</div>
