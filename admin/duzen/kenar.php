<?php
declare(strict_types=1);

/**
 * Sol sidebar — açık zemin (Efe, 2026-12-17: referans görseldeki gibi). Gruplu menü; 'altta' => true modüller
 * (Site Ayarları) menünün sonunda kendi "Ayarlar" grubunda; en altta çerçeveli kullanıcı kartı.
 * Arama ve "Siteyi Gör" üst çubukta (tepe.php).
 *
 * Menü app/panel.php'den çiziliyor; burada modül adı yazılı değil.
 * Daraltma tercihi localStorage'da yaşıyor (panel.js).
 * Boş grup hiç basılmıyor.
 */
/* Kendi verisini okuyor: kabuk.php'nin yerel $marka'sına bağlıydı, herhangi
   bir modül sayfası aynı adı kullansa sidebar logosu sessizce bozulurdu. */
$marka    = Content::load('site');
$gruplar  = pcfg('gruplar');
$moduller = panel_moduller();
$kisi     = oturum_kullanici();
$kok      = panel_kok_kodu();
?>
<aside class="pkenar" data-kenar aria-label="Panel menüsü">

  <div class="pkenar__bas">
    <a class="pkenar__marka" href="<?= e(panel_url()) ?>">
      <img src="<?= e(asset('assets/logo/kirmaksan.png')) ?>" alt="Kırmaksan — Panel" width="188" height="91">
    </a>

    <?php /* Daralt logonun yanında: daraltılmış hâlde tek başına kalıp
             genişletme düğmesi olarak da çalışıyor. */ ?>
    <button type="button" class="pkenar__daralt" data-kenar-daralt
            aria-label="Menüyü daralt" title="Menüyü daralt">
      <?php partial('ikon', ['ad' => 'fi-sidebar']); ?>
    </button>

    <button type="button" class="pkenar__kapat" data-kenar-kapat aria-label="Menüyü kapat">
      <?php partial('ikon', ['ad' => 'fi-cross-small']); ?>
    </button>
  </div>

  <nav class="pkenar__nav">
    <?php foreach ($gruplar as $grupKod => $grupAd): ?>
      <?php $satirlar = array_filter($moduller, static fn(array $m): bool => $m['grup'] === $grupKod && ($m['menude'] ?? true) && empty($m['altta'])); ?>
      <?php if ($satirlar === []) { continue; } ?>

      <p class="pkenar__grup"><?= e($grupAd) ?></p>
      <ul class="pkenar__liste">
        <?php foreach ($satirlar as $kod => $m): ?>
          <?php $aktif = panel_aktif($kod); ?>
          <li>
            <?php /* İlk modül kanonik olarak /admin/ adresinde duruyor;
                     /admin/<kod> de aynı sayfayı açar ama menü kökü gösterir. */ ?>
            <a class="pkenar__link<?= $aktif ? ' pkenar__link--aktif' : '' ?>"
               href="<?= e(panel_url($kod === $kok ? '' : $kod)) ?>"
               title="<?= e($m['ad']) ?>"
               <?= $aktif ? 'aria-current="page"' : '' ?>>
              <span class="pkenar__ikon"><?php partial('ikon', ['ad' => $m['ikon']]); ?></span>
              <span class="pkenar__ad"><?= e($m['ad']) ?></span>
              <?php if ($kod === 'inbox' && ($yeni = talep_okunmamis_sayisi()) > 0): ?><span class="pkenar__sayi tabular" aria-label="<?= $yeni ?> okunmamış"><?= $yeni ?></span><?php endif; ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endforeach; ?>

    <?php $altta = array_filter($moduller, static fn(array $m): bool => !empty($m['altta'])); ?>
    <?php if ($altta !== []): ?>
      <p class="pkenar__grup">Ayarlar</p>
      <ul class="pkenar__liste">
        <?php foreach ($altta as $kod => $m): $aktif = panel_aktif($kod); ?>
          <li>
            <a class="pkenar__link<?= $aktif ? ' pkenar__link--aktif' : '' ?>" href="<?= e(panel_url($kod)) ?>" title="<?= e($m['ad']) ?>"<?= $aktif ? ' aria-current="page"' : '' ?>>
              <span class="pkenar__ikon"><?php partial('ikon', ['ad' => $m['ikon']]); ?></span>
              <span class="pkenar__ad"><?= e($m['ad']) ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </nav>

  <div class="pkenar__alt">

    <div class="pkenar__kisi">
      <span class="pkenar__avatar" aria-hidden="true"><?= e(panel_bas_harf((string) ($kisi['ad'] ?? ''))) ?></span>
      <span class="pkenar__kisi-metin">
        <strong><?= e((string) ($kisi['ad'] ?? '')) ?></strong>
        <small><?= e((string) ($kisi['kimlik'] ?? '')) ?></small>
      </span>

      <?php /* Çıkış POST + CSRF jetonu: GET bağlantısı olsaydı bir görsel
               etiketi ya da önizleme isteği oturumu kapatabilirdi. */ ?>
      <form method="post" action="<?= e(panel_url('logout')) ?>">
        <input type="hidden" name="jeton" value="<?= e(oturum_jeton()) ?>">
        <button type="submit" class="pkenar__cikis" aria-label="Çıkış yap" title="Çıkış yap">
          <?php partial('ikon', ['ad' => 'fi-sign-out-alt']); ?>
        </button>
      </form>
    </div>

  </div>

</aside>
