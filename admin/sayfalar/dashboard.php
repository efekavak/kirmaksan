<?php
declare(strict_types=1);

/**
 * Özet — panelin açılış ekranı: dönem seçimi (7/30/90 gün), dört durum kartı, bekleyen işler
 * ("Aksiyon gerekli" — üst çubuktaki zille aynı liste) ve içerik sağlık skoru. Boş karşılama değil, iş listesi.
 */
$donem  = in_array((int) ($_GET['period'] ?? 30), [7, 30, 90], true) ? (int) ($_GET['period'] ?? 30) : 30;
$simdi  = time();
$gun    = 86400;

// Teklif talepleri: dönem içi sayı, önceki dönemle fark ve gün gün çizgi (90 günde haftalık)
$talepler  = talepler_oku();
$zamanlar  = array_values(array_filter(array_map(static fn(array $t): int => strtotime((string) ($t['time'] ?? '')) ?: 0, $talepler)));
$bu        = count(array_filter($zamanlar, static fn(int $z): bool => $z > $simdi - $donem * $gun));
$onceki    = count(array_filter($zamanlar, static fn(int $z): bool => $z > $simdi - 2 * $donem * $gun && $z <= $simdi - $donem * $gun));
$fark      = $bu - $onceki;
$adim      = $donem === 90 ? 7 : 1;
$noktalar  = [];
for ($b = $simdi - $donem * $gun; $b < $simdi; $b += $adim * $gun) {
    $noktalar[] = count(array_filter($zamanlar, static fn(int $z): bool => $z > $b && $z <= $b + $adim * $gun));
}
$okunmamis = talep_okunmamis_sayisi();

// Yayındaki blog yazısı; taslak ve zamanlanmış ayrı
$yazilar   = array_filter(icerik_oku('blog'), 'is_array');
$yayinda   = count(array_filter($yazilar, static fn(array $y): bool => yazi_durumu($y) === 'yayinda'));
$taslak    = count($yazilar) - $yayinda;

// Son güncelleme: içerik dosyalarından en yenisi
$sonKayit  = max(array_map('filemtime', glob(MK_CONTENT . '/tr/*.json') ?: [0]));
$medyaSayi = count(medya_dosyalari());

// İçerik sağlığı: SEO puanlarının ortalaması; eksikler = iyi olmayan sayfa + alt metni eksik görsel
$seo       = seo_sayfalari();
$saglik    = $seo ? (int) round(array_sum(array_map(static fn(array $o): int => $o['sonuc']['puan'], $seo)) / count($seo)) : 0;
$eksik     = count(array_filter($seo, static fn(array $o): bool => $o['sonuc']['durum'] !== 'iyi'))
           + count(array_filter(medya_ozetleri(), static fn(array $o): bool => $o['alt_eksik']));
$aksiyonlar = panel_aksiyonlar();

/** Küçük çizgi grafik (SVG): değerler 0..en büyük arasında ölçeklenir, altı dolgulu. */
$spark = static function (array $d): string {
    $n   = max(count($d) - 1, 1);
    $ust = max(max($d ?: [0]), 1);
    $xy  = [];
    foreach ($d as $i => $v) {
        $xy[] = round($i / $n * 100, 2) . ',' . round(38 - $v / $ust * 34, 2);
    }
    $cizgi = implode(' ', $xy);
    return '<svg class="pspark" viewBox="0 0 100 40" preserveAspectRatio="none" aria-hidden="true">'
        . '<polygon class="pspark__alan" points="0,40 ' . $cizgi . ' 100,40"/>'
        . '<polyline class="pspark__cizgi" points="' . $cizgi . '"/></svg>';
};

$kisi     = oturum_kullanici() ?? [];
$pBaslik  = 'Merhaba, ' . ((string) ($kisi['ad'] ?? '') ?: 'hoş geldiniz');
$pAlt     = 'Sitenin güncel durumu ve bekleyen işler.';
$pAksiyon = '<a class="pbtn pbtn--birincil" href="' . e(panel_url('pages')) . '">' . ikon_html('fi-edit') . '<span>Sayfa içeriklerini düzenle</span></a>';
?>

<nav class="pcipler" aria-label="Dönem">
  <?php foreach ([7, 30, 90] as $d): ?>
    <a class="pcip<?= $d === $donem ? ' pcip--aktif' : '' ?>" href="<?= e(panel_url() . ($d === 30 ? '' : '?period=' . $d)) ?>"<?= $d === $donem ? ' aria-current="page"' : '' ?>>Son <?= $d ?> gün</a>
  <?php endforeach; ?>
</nav>

<div class="pstatlar">
  <a class="pstat" href="<?= e(panel_url('inbox') . ($okunmamis ? '?status=unread' : '')) ?>">
    <span class="pstat__etiket"><?= ikon_html('fi-inbox') ?>Okunmamış mesaj</span>
    <span class="pstat__satir"><span class="pstat__deger tabular"><?= $okunmamis ?></span>
      <span class="pstat__alt"><?= $okunmamis ? 'yanıt bekliyor' : 'hepsi okundu' ?></span></span>
  </a>
  <a class="pstat" href="<?= e(panel_url('inbox')) ?>">
    <span class="pstat__etiket"><?= ikon_html('fi-chart-line-up') ?>Dönem içi mesaj</span>
    <span class="pstat__satir"><span class="pstat__deger tabular"><?= $bu ?></span>
      <span class="pstat__alt pstat__fark<?= $fark > 0 ? ' pstat__fark--art' : ($fark < 0 ? ' pstat__fark--azal' : '') ?>"><?=
        $fark === 0 ? 'önceki döneme göre değişim yok' : 'önceki döneme göre ' . ($fark > 0 ? '+' : '−') . abs($fark) ?></span></span>
    <?= $spark($noktalar) ?>
  </a>
  <a class="pstat" href="<?= e(panel_url('blog')) ?>">
    <span class="pstat__etiket"><?= ikon_html('fi-blog-text') ?>Yayındaki yazı</span>
    <span class="pstat__satir"><span class="pstat__deger tabular"><?= $yayinda ?></span>
      <span class="pstat__alt"><?= $taslak ? $taslak . ' yazı taslakta ya da zamanlanmış' : 'taslakta bekleyen yok' ?></span></span>
  </a>
  <a class="pstat" href="<?= e(panel_url('settings') . '?section=activity') ?>">
    <span class="pstat__etiket"><?= ikon_html('fi-clock') ?>Son güncelleme</span>
    <span class="pstat__satir"><span class="pstat__deger pstat__deger--metin"><?= e($sonKayit ? goreli_zaman($sonKayit) : '—') ?></span>
      <span class="pstat__alt"><?= $medyaSayi ?> medya dosyası</span></span>
  </a>
</div>

<div class="ppano">
  <section class="ppano-kart">
    <header class="ppano-kart__bas">
      <span class="pkutu-ikon" aria-hidden="true"><?= ikon_html('fi-triangle-warning') ?></span>
      <div><h2>Aksiyon gerekli</h2><p>Tıklayınca ilgili listeye filtreli gider.</p></div>
    </header>
    <div class="ppano-kart__govde">
      <?php if ($aksiyonlar === []): ?>
        <p class="pzil__bos"><?= ikon_html('fi-check') ?>Bekleyen iş yok, her şey yolunda.</p>
      <?php else: ?>
        <?php foreach ($aksiyonlar as $a) { aksiyon_satiri_ciz($a); } ?>
      <?php endif; ?>
    </div>
  </section>

  <section class="ppano-kart">
    <header class="ppano-kart__bas">
      <span class="pkutu-ikon pkutu-ikon--mor" aria-hidden="true"><?= ikon_html('fi-search') ?></span>
      <div><h2>İçerik sağlık skoru</h2><p>SEO alanları ve görsellerin alt metin eksikleri.</p></div>
    </header>
    <div class="ppano-kart__govde psaglik">
      <span class="psaglik__halka psaglik__halka--<?= $saglik >= 80 ? 'iyi' : ($saglik >= 50 ? 'orta' : 'kotu') ?>" style="--puan: <?= $saglik ?>" role="img" aria-label="Sağlık skoru <?= $saglik ?> / 100">
        <span class="tabular"><?= $saglik ?></span>
      </span>
      <span class="psaglik__metin">
        <?= $eksik ? $eksik . ' eksik alan var.' : 'Eksik alan yok.' ?>
        <?php if (yonetici_mi()): ?><a href="<?= e(panel_url('seo')) ?>">SEO denetimini aç<?= ikon_html('fi-arrow-small-right') ?></a><?php endif; ?>
      </span>
    </div>
  </section>
</div>
