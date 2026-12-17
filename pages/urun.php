<?php
/* Ürün detay sayfası — endüstriyel üretici düzeni (Alfa Laval / Pieralisi referansı; Efe 2026-12-17):
   ortak sayfa başı · ürün açıklaması (metin + zeminsiz makine) ve özellik kartları
   · Modeller (görselli kartlar) · Nasıl Çalışır / Ayrıntılar (koyu) · Hat Bileşenleri · Görseller · Diğer ürünler.
   $urunAd index.php'den; içerik URUN_GRUPLARI + URUN_ICERIK. */
require_once __DIR__ . '/../app/urunler.php';
$urun = null;
foreach (URUN_GRUPLARI as $g) {
    foreach ($g['urunler'] as $aday) {
        if ($aday['yol'] === 'urunler/' . $urunAd) { $urun = $aday; $urunGrup = $g; }
    }
}
$urunIc = URUN_ICERIK[$urunAd];
$grupAd = mb_convert_case($urunGrup['ad'], MB_CASE_TITLE, 'UTF-8');

$sayfa_baslik   = $urun['ad'] . ' | Kırmaksan';
$sayfa_aciklama = $urunIc['ozet'];
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';

$sb = ['ad' => $urun['ad'], 'baslik' => $urun['ad'], 'metin' => $urunIc['ozet'], 'ust' => ['Ürünler', 'urunler']];

/* Zeminsiz (dekupe) görsel: assets/img/kesik/<ad>.webp varsa onu, yoksa asıl görseli döndürür */
$kesik = function (string $yol): array {
    $k = 'assets/img/kesik/' . basename($yol, '.jpg') . '.webp';
    return is_file(__DIR__ . '/../' . $k) ? [$k, true] : [$yol, false];
};
[$anaGorsel, $anaKesik] = $kesik($urunIc['gorsel']);

$ozellikler = $urunIc['ozellikler'] ?? [];
$gri = false;
$zemin = function () use (&$gri): string { $gri = !$gri; return $gri ? 'up-bolum gri' : 'up-bolum'; };
$giris = $urunIc['giris'];
?>

<main id="icerik" class="up">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <?php /* Ürün açıklaması: metin solda, zeminsiz makine sağda (mobilde görsel önce: DOM sırası, masaüstünde grid alanları) */ ?>
  <section class="<?= $zemin() ?>" id="genel-bakis" aria-labelledby="genel-baslik">
    <div class="kap">
      <div class="up-genel">
        <div class="up-genel-gorsel<?= $anaKesik ? ' kesik' : '' ?>"><img src="<?= asset($anaGorsel) ?>" alt="<?= e($urun['ad']) ?>" fetchpriority="high"></div>
        <div class="up-genel-metin">
          <h2 class="ic-h2" id="genel-baslik"><?= e($urun['ad']) ?> Hakkında</h2>
          <p class="up-oz"><?= e($giris[0]) ?></p>
          <?php foreach (array_slice($giris, 1) as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
          <a class="bag-ok" href="<?= url('iletisim') ?>">Bu ürün için teklif alın<?= ikon('sag') ?></a>
        </div>
      </div>
      <?php if ($ozellikler || !empty($urunIc['secenek'])): ?>
        <div class="up-ozellik-bas">
          <h3><?= !empty($urunIc['secenek']) ? e($urunIc['secenek']['baslik']) : 'Öne Çıkan Özellikler' ?></h3>
        </div>
        <?php if (!empty($urunIc['secenek'])): ?>
          <ul class="up-secenek"><?php foreach ($urunIc['secenek']['liste'] as $s): ?><li><?= e($s) ?></li><?php endforeach; ?></ul>
          <?php if ($ozellikler): ?><div class="up-ozellik-bas"><h3>Öne Çıkan Özellikler</h3></div><?php endif; ?>
        <?php endif; ?>
        <?php if ($ozellikler): ?>
          <ul class="up-ozellik" style="--sutun: <?= count($ozellikler) === 5 ? 5 : 4 ?>"><?php foreach ($ozellikler as $o): ?><li><span><?= ikon('tik') ?></span><?= e($o) ?></li><?php endforeach; ?></ul>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </section>

  <?php if (!empty($urunIc['modeller'])): /* Modeller (Efe 2026-12-17, alternatif 2): solda model listesi (sekme), sağda seçilen modelin büyük görseli ve bilgisi; mobilde modeller alt alta */ ?>
    <section class="<?= $zemin() ?>" id="modeller" aria-labelledby="modeller-baslik">
      <div class="kap">
        <h2 class="ic-h2" id="modeller-baslik">Modeller</h2>
        <div class="mv" data-mv>
          <ul class="mv-liste" role="tablist" aria-label="Modeller" aria-orientation="vertical">
            <?php foreach ($urunIc['modeller'] as $mi => $m): ?><li><button type="button" role="tab" id="mv-sekme-<?= $mi ?>" aria-controls="mv-panel-<?= $mi ?>" aria-selected="<?= $mi ? 'false' : 'true' ?>"<?= $mi ? ' tabindex="-1"' : '' ?>><strong><?= e($m['ad']) ?></strong><small><?= e($m['ozellik']) ?></small></button></li><?php endforeach; ?>
          </ul>
          <div class="mv-paneller">
            <?php foreach ($urunIc['modeller'] as $mi => $m): [$mg, $mk] = $kesik($m['gorsel'] ?: $urunIc['gorsel']); ?>
              <div class="mv-panel" role="tabpanel" id="mv-panel-<?= $mi ?>" aria-labelledby="mv-sekme-<?= $mi ?>"<?= $mi ? ' hidden' : '' ?>>
                <span class="mv-sahne<?= $mk ? ' kesik' : '' ?>"><img src="<?= asset($mg) ?>" alt="<?= $m['gorsel'] ? e($m['ad']) : '' ?>" loading="lazy"<?= $m['gorsel'] ? '' : ' class="up-temsili"' ?>></span>
                <div class="mv-yazi">
                  <div><strong><?= e($m['ad']) ?></strong><small><?= e($m['ozellik']) ?></small></div>
                  <p><?= e($m['metin']) ?></p>
                  <a class="btn btn-kirmizi" href="<?= url('iletisim') ?>">Teklif Al<?= ikon('sag') ?></a>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php if (!empty($urunIc['detay'])): /* Nasıl Çalışır / Ayrıntılar: koyu bant, her başlık satır; paragraflar sütun */ ?>
    <section class="up-bolum koyu" id="ayrintilar" aria-label="Ayrıntılar">
      <div class="kap up-detay">
        <?php foreach ($urunIc['detay'] as $baslik => $paragraflar): ?>
          <div class="up-detay-satir">
            <h2><?= e($baslik) ?></h2>
            <div class="up-detay-sutun" style="--sutun: <?= min(3, count($paragraflar)) ?>">
              <?php foreach ($paragraflar as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

  <?php if (!empty($urunIc['parcalar'])): ?>
    <section class="<?= $zemin() ?>" id="bilesenler" aria-labelledby="bilesen-baslik">
      <div class="kap">
        <div class="up-bilesen-kutu" data-bl-akis>
          <div class="up-bilesen-bas">
            <h2 class="ic-h2" id="bilesen-baslik">Hat Bileşenleri</h2>
            <div class="bl-3-alt">
              <button class="bl-3-ok" type="button" data-bl-geri aria-label="Önceki bileşenler"><?= ikon('sag') ?></button>
              <button class="bl-3-ok" type="button" data-bl-ileri aria-label="Sonraki bileşenler"><?= ikon('sag') ?></button>
            </div>
          </div>
          <div class="bl-3-pencere">
            <ul class="up-bilesen" data-bl-ray>
              <?php foreach ($urunIc['parcalar'] as $p): ?><li><img src="<?= asset($p['gorsel']) ?>" alt="<?= e($p['ad']) ?>" loading="lazy" draggable="false"><strong><?= e($p['ad']) ?></strong></li><?php endforeach; ?>
            </ul>
          </div>
        </div>
        <?php if (!empty($urunIc['tablolar'])): ?>
          <h3 class="up-alt-baslik">Güç ve Ağırlık Bilgisi</h3>
          <div class="up-tablolar">
            <?php foreach ($urunIc['tablolar'] as $t): ?><figure><img src="<?= asset($t['gorsel']) ?>" alt="<?= e($t['ad']) ?>" loading="lazy"><figcaption><?= e($t['ad']) ?></figcaption></figure><?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
  <?php endif; ?>

  <?php if (!empty($urunIc['galeri'])): ?>
    <section class="<?= $zemin() ?>" id="gorseller" aria-labelledby="gorsel-baslik">
      <div class="kap">
        <h2 class="ic-h2" id="gorsel-baslik">Görseller</h2>
        <ul class="up-galeri"><?php foreach ($urunIc['galeri'] as $gr): [$gg] = $kesik($gr); ?><li><img src="<?= asset($gg) ?>" alt="<?= e($urun['ad']) ?>" loading="lazy"></li><?php endforeach; ?></ul>
      </div>
    </section>
  <?php endif; ?>

  <section class="<?= $zemin() ?>" aria-labelledby="diger-baslik">
    <div class="kap">
      <div class="ic-bas">
        <h2 class="ic-h2" id="diger-baslik">Diğer <?= e($grupAd) ?></h2>
        <a class="bag-ok" href="<?= url('urunler') ?>">Tüm Ürünler<?= ikon('sag') ?></a>
      </div>
      <ul class="uk-izgara">
        <?php foreach (array_slice(array_values(array_filter($urunGrup['urunler'], fn($d) => $d['yol'] !== $urun['yol'])), 0, 3) as $uk) require __DIR__ . '/../includes/urun-kart.php'; ?>
      </ul>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
