<?php
/* Ürün detay sayfası (2026-12-24, yeni kimlik): başlık + görsel · açıklama ve Teklif Al · özellikler · Modeller (solda liste, sağda
   seçilen model; mobilde alt alta) · ayrıntılar · hat bileşenleri · görseller · diğer ürünler.
   $urunAd index.php'den; içerik URUN_GRUPLARI + URUN_ICERIK (content/<dil>/urunler.json). Boş bölüm görünmez. */
foreach (URUN_GRUPLARI as $gk => $g) {
    foreach ($g['urunler'] as $aday) {
        if ($aday['yol'] === 'urunler/' . $urunAd) { $urun = $aday; $urunGrup = $g; $urunGk = $gk; }
    }
}
$urunIc = URUN_ICERIK[$urunAd];

$sayfa_baslik   = seo_baslik($urunIc['seo']['baslik'] ?: $urun['ad']);
$sayfa_aciklama = $urunIc['seo']['aciklama'] ?: $urunIc['ozet'];
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';

$tesisMi = $urunGk === 'tesisler';
$sb = ['ad' => $urun['ad'], 'baslik' => $urun['ad'], 'metin' => $urunIc['ozet'], 'ust' => ['Ürünler', 'urunler'],
       'teklif' => 'Merhaba, ' . $urun['ad'] . ' için teklif almak istiyorum.'];
$anaGorsel = urun_gorsel($urun['yol'], $urunIc['gorsel'], $tesisMi ? 'kapak' : 'makine');

/* Zeminsiz görsel: assets/img/kesik/<ad>.webp varsa onu, yoksa asıl görseli döndürür */
$kesik = function (string $yol): string {
    $k = 'assets/img/kesik/' . pathinfo($yol, PATHINFO_FILENAME) . '.webp';
    return is_file(MK_ROOT . '/' . $k) ? $k : $yol;
};
/* Büyütülebilen kareler (ana.js › data-gallery; sayfada tek galeri kökü olur) */
$kareler = fn(array $liste): string => implode('', array_map(fn(array $k): string =>
    '<li><button class="ud__kare" type="button" data-full="' . asset($kesik($k['gorsel'])) . '" data-cap="' . e($k['ad']) . '" aria-label="' . e($k['ad']) . '"><img src="' . asset($kesik($k['gorsel'])) . '" alt="" loading="lazy" decoding="async"></button>'
    . (empty($k['gizli']) ? '<span>' . e($k['ad']) . '</span>' : '') . '</li>', $liste));
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <section class="ic-sec" aria-labelledby="genel-baslik">
    <div class="container hk ud__ust<?= $tesisMi ? ' ud__ust--dik' : '' ?>">
      <figure class="hk__gorsel"><img src="<?= asset($anaGorsel) ?>" alt="<?= e($urun['ad']) ?>" fetchpriority="high" decoding="async"></figure>
      <div class="ud__metin">
        <h2 class="ic-h2" id="genel-baslik"><?= e($urunIc['hakkinda']) ?></h2>
        <?php foreach ($urunIc['giris'] as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
      </div>
    </div>
    <?php foreach (array_filter([[$urunIc['secenek']['baslik'] ?? '', $urunIc['secenek']['liste'] ?? []], ['Öne Çıkan Özellikler', $urunIc['ozellikler'] ?? []]], fn($l) => $l[1]) as [$lb, $liste]): ?>
      <div class="container ud__iki ud__iki--alt">
        <h2 class="ic-h2"><?= e($lb) ?></h2>
        <ul class="ud__liste"><?php foreach ($liste as $o): ?><li><?= e($o) ?></li><?php endforeach; ?></ul>
      </div>
    <?php endforeach; ?>
  </section>

  <?php if (!empty($urunIc['modeller'])): ?>
    <section class="mdl__sec sec--grey" id="modeller" aria-labelledby="modeller-baslik">
      <div class="container">
        <h2 class="ic-h2" id="modeller-baslik">Modeller</h2>
        <div class="mdl<?= $tesisMi ? ' mdl--hat' : '' ?>" data-modeller>
          <div class="mdl__liste" role="tablist" aria-label="Modeller" aria-orientation="vertical">
            <?php foreach ($urunIc['modeller'] as $i => $m): ?>
              <button type="button" role="tab" id="mdl-<?= $i ?>" aria-controls="mdl-p-<?= $i ?>" aria-selected="<?= $i ? 'false' : 'true' ?>"<?= $i ? ' tabindex="-1"' : '' ?>><strong><?= e($m['ad']) ?></strong><small><?= e($m['ozellik']) ?></small></button>
            <?php endforeach; ?>
          </div>
          <?php foreach ($urunIc['modeller'] as $i => $m): ?>
            <article class="mdl__panel<?= $i ? '' : ' is-on' ?>" id="mdl-p-<?= $i ?>" aria-labelledby="mdl-<?= $i ?>">
              <figure class="mdl__sahne"><img src="<?= asset($kesik($m['gorsel'] ?: $urunIc['gorsel'])) ?>" alt="<?= $m['gorsel'] ? e($m['ad']) : '' ?>" loading="lazy" decoding="async"><?php if (!$m['gorsel']): ?><figcaption>Temsili görsel</figcaption><?php endif; ?></figure>
              <div>
                <h3><?= e($m['ad']) ?></h3>
                <small><?= e($m['ozellik']) ?></small>
                <p><?= e($m['metin']) ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php if (!empty($urunIc['detay'])): ?>
    <section class="ic-sec" aria-label="Ayrıntılar">
      <?php $yanyana = count($urunIc['detay']) === 2; /* iki başlık yan yana (Hakkımızda › misyon/vizyon düzeni), tek başlık solda başlık sağda metin */ ?>
      <div class="container <?= $yanyana ? 'ilke' : 'ud__detay' ?>">
        <?php foreach ($urunIc['detay'] as $baslik => $paragraflar): ?>
          <div class="<?= $yanyana ? 'ilke__kutu' : 'ud__iki' ?>">
            <h2 class="<?= $yanyana ? 'ilke__baslik' : 'ic-h2' ?>"><?= e($baslik) ?></h2>
            <div class="ud__metin"><?php foreach ($paragraflar as $p): ?><p><?= e($p) ?></p><?php endforeach; ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

  <?php if (!empty($urunIc['parcalar']) || !empty($urunIc['tablolar']) || !empty($urunIc['galeri'])): ?>
    <div data-gallery>
      <?php if (!empty($urunIc['parcalar'])): ?>
        <section class="ic-sec" aria-labelledby="bilesen-baslik">
          <div class="container">
            <h2 class="ic-h2" id="bilesen-baslik">Hat Bileşenleri</h2>
            <ul class="ud__kareler"><?= $kareler($urunIc['parcalar']) ?></ul>
          </div>
        </section>
      <?php endif; ?>
      <?php if (!empty($urunIc['tablolar'])): ?>
        <section class="ic-sec" aria-labelledby="tablo-baslik">
          <div class="container ud__iki">
            <h2 class="ic-h2" id="tablo-baslik">Güç ve Ağırlık Bilgisi</h2>
            <ul class="ud__tablolar"><?= $kareler($urunIc['tablolar']) ?></ul>
          </div>
        </section>
      <?php endif; ?>
      <?php if (!empty($urunIc['galeri'])): ?>
        <section class="ic-sec" aria-labelledby="gorsel-baslik">
          <div class="container">
            <h2 class="ic-h2" id="gorsel-baslik">Görseller</h2>
            <ul class="ud__kareler ud__kareler--galeri"><?= $kareler(array_map(fn(string $gr): array => ['gorsel' => $gr, 'ad' => $urun['ad'], 'gizli' => true], array_merge([$urunIc['gorsel']], $urunIc['galeri']))) ?></ul>
          </div>
        </section>
      <?php endif; ?>
    </div>
    <?php require __DIR__ . '/../includes/lightbox.php'; ?>
  <?php endif; ?>

  <?php $ukListe = array_slice(array_values(array_filter($urunGrup['urunler'], fn($d) => $d['yol'] !== $urun['yol'])), 0, 3); $ukKapak = $tesisMi; if ($ukListe): ?>
    <section class="ic-sec" aria-labelledby="diger-baslik">
      <div class="container">
        <div class="ud__bas">
          <h2 class="ic-h2" id="diger-baslik"><?= e($urunGrup['diger']) ?></h2>
          <a href="<?= url('urunler') ?>">Tüm Ürünler</a>
        </div>
        <?php require __DIR__ . '/../includes/urun-kart.php'; ?>
      </div>
    </section>
  <?php endif; ?>

  <?php require __DIR__ . '/../includes/kapanis.php'; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
