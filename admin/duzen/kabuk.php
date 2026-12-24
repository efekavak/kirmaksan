<?php
declare(strict_types=1);

/**
 * Panel kabuğu — sidebar + üst şerit + içerik.
 *
 * Router (admin/index.php) burayı çağırıyor ve sayfa dosyasını içeri basıyor.
 * Sayfa dosyaları yalnızca kendi gövdesini yazar; kabuk her yerde aynıdır.
 *
 * Sayfa ÖNCE tampona basılıyor: üst şerit HTML'de sayfadan önce geliyor ama
 * başlığı sayfanın kendisi ezebilsin isteniyor. Sayfa dosyası şu üçünü
 * doldurabilir; doldurmazsa modülün config'teki adı ve alt satırı geçerli.
 *
 * @var array  $modul  Aktif modülün tanımı
 * @var string $rota   Aktif modül kodu
 * @var string $sayfa  Basılacak sayfa dosyasının tam yolu
 */
$site  = Content::load('site');
$marka = ['name' => 'Kırmaksan'];

$pBaslik  = (string) $modul['ad'];
$pAlt     = (string) ($modul['alt'] ?? '');
$pGeri    = null;   // ['ad' => …, 'url' => …] — düzenleme ekranlarında geri bağlantısı
$pAksiyon = '';     // başlığın sağındaki düğmeler (hazır HTML), ör. Özet › "Yeni blog yazısı"

ob_start();
require $sayfa;
$pIcerik = ob_get_clean();

// Üst çubuktaki yol: Panel / Modül / (alt sayfa). Son parça bağlantısız; geri bağlantısı varsa ara halka o.
$pYol = [['ad' => 'Panel', 'url' => panel_url()]];
// Menüde olmayan modül (Blog yazıları, SSS soruları, Mevzuat) bağlı olduğu bölümün altında anılır: 'ust' => 'pages'
if (!empty($modul['ust']) && ($ustModul = panel_modul((string) $modul['ust'])) !== null) {
    $pYol[] = ['ad' => (string) $ustModul['ad'], 'url' => panel_url((string) $modul['ust'])];
}
if ($rota !== panel_kok_kodu() && isset($modul['ad'])) {
    $pYol[] = ['ad' => (string) $modul['ad'], 'url' => panel_url($rota)];
}
$yoldaVar = static fn(string $ad): bool => in_array(mb_strtolower($ad, 'UTF-8'), array_map(static fn(array $h): string => mb_strtolower((string) $h['ad'], 'UTF-8'), $pYol), true);
if ($pGeri !== null && !$yoldaVar((string) $pGeri['ad'])) {
    $pYol[] = ['ad' => (string) $pGeri['ad'], 'url' => (string) $pGeri['url']];
}
if ($pBaslik !== ($pYol[count($pYol) - 1]['ad'] ?? '') || count($pYol) === 1) {
    $pYol[] = ['ad' => $pBaslik, 'url' => null];
} else {
    $pYol[count($pYol) - 1]['url'] = null;
}
if ($rota === panel_kok_kodu()) {   // Özet: yol yalnız "Panel"
    $pYol = [['ad' => 'Panel', 'url' => null]];
}
?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($pBaslik) ?> — <?= e(pcfg('baslik')) ?></title>
<link rel="icon" href="<?= e(asset('favicon.ico')) ?>" sizes="any">
<link rel="apple-touch-icon" href="<?= e(asset('assets/img/brand/apple-touch-icon.png')) ?>">
<link rel="preload" as="font" type="font/woff2" href="<?= e(asset('assets/fonts/manrope-latin.woff2')) ?>" crossorigin>
<link rel="stylesheet" href="<?= e(asset('assets/css/panel.css')) ?>">
</head>
<body class="ppanel" data-panel>

<a class="patla" href="#picerik">İçeriğe atla</a>

<?php require __DIR__ . '/kenar.php'; ?>

<div class="pgovde">
  <?php require __DIR__ . '/tepe.php'; ?>

  <main class="picerik" id="picerik">
    <div class="psayfa">
      <div class="psayfa-bas">
        <div class="psayfa-bas__metin">
          <?php if ($pGeri !== null): ?>
            <a class="psayfa-bas__geri" href="<?= e($pGeri['url']) ?>"><?php partial('ikon', ['ad' => 'fi-arrow-small-left']); ?><?= e($pGeri['ad']) ?></a>
          <?php endif; ?>
          <h1><?= e($pBaslik) ?></h1>
          <?php if ($pAlt !== ''): ?><p class="psayfa-bas__alt"><?= e($pAlt) ?></p><?php endif; ?>
          <?php if (str_contains($pIcerik, 'data-dil-kutu=')): /* çevrilebilir alanı olan ekran: tek seçim bütün alanları o dile geçirir */ ?>
            <div class="pdil pdil--genel" role="group" aria-label="Düzenlenen dil">
              <button type="button" class="pdil__dugme" data-dil-genel="tr" aria-pressed="true">Türkçe</button>
              <?php foreach (CEVIRI_DILLERI as $dil): ?><button type="button" class="pdil__dugme" data-dil-genel="<?= $dil ?>" aria-pressed="false"><?= e(MK_DIL_UZUN[$dil]) ?></button><?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
        <?php if ($pAksiyon !== ''): ?><div class="psayfa-bas__aksiyon"><?= $pAksiyon ?></div><?php endif; ?>
      </div>

      <?php $bildirim = bildirim_al(); ?>
      <?php if ($bildirim !== null): ?>
        <div class="pbildirim pbildirim--<?= e($bildirim['tur']) ?>" role="status">
          <?php partial('ikon', ['ad' => $bildirim['tur'] === 'olumlu' ? 'fi-check' : 'fi-triangle-warning']); ?>
          <span><?= e($bildirim['metin']) ?></span>
          <?php if (!empty($bildirim['eylem'])): $ey = $bildirim['eylem']; ?>
            <form class="pbildirim__eylem" method="post" action="<?= e((string) $ey['url']) ?>">
              <input type="hidden" name="jeton" value="<?= e(oturum_jeton()) ?>">
              <?php foreach ($ey['alanlar'] ?? [] as $ad => $deger): ?>
                <input type="hidden" name="<?= e((string) $ad) ?>" value="<?= e((string) $deger) ?>">
              <?php endforeach; ?>
              <button type="submit" class="pbtn pbtn--ikincil pbtn--kucuk"><?= e((string) $ey['etiket']) ?></button>
            </form>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <?= $pIcerik ?>
    </div>
  </main>
</div>

<div class="pperde" data-perde></div>

<script src="<?= e(asset('assets/js/panel.js')) ?>" defer></script>
<script src="<?= e(asset('assets/js/panel-icerik.js')) ?>" defer></script>
</body>
</html>
