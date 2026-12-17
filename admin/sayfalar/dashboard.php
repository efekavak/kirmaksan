<?php
declare(strict_types=1);

/**
 * Özet — panelin açılış ekranı (2026-12-17, proje sahibi üç düzenden A'yı seçti): tek şeritte dört
 * sayı, solda son gelen mesajlar ve son işlemler, sağda yapılacaklar (üst çubuktaki zille aynı liste).
 * Boş karşılama değil, iş listesi.
 */
$donem  = 30;
$simdi  = time();

$talepler  = talepler_oku();
$zamanlar  = array_map(static fn(array $t): int => strtotime((string) ($t['time'] ?? '')) ?: 0, $talepler);
$bu        = count(array_filter($zamanlar, static fn(int $z): bool => $z > $simdi - $donem * 86400));
$onceki    = count(array_filter($zamanlar, static fn(int $z): bool => $z > $simdi - 2 * $donem * 86400 && $z <= $simdi - $donem * 86400));
$okunmamis = talep_okunmamis_sayisi();

$yazilar   = array_filter(icerik_oku('blog'), 'is_array');
$yayinda   = count(array_filter($yazilar, static fn(array $y): bool => yazi_durumu($y) === 'yayinda'));
$taslak    = count($yazilar) - $yayinda;

// SEO puanlarının ortalaması; eksik = iyi olmayan sayfa
$seo       = seo_sayfalari();
$saglik    = $seo ? (int) round(array_sum(array_map(static fn(array $o): int => $o['sonuc']['puan'], $seo)) / count($seo)) : 0;
$zayif     = count(array_filter($seo, static fn(array $o): bool => $o['sonuc']['durum'] !== 'iyi'));
$aksiyonlar = panel_aksiyonlar();

$sonTalepler = array_slice($talepler, 0, 5);
$sonIslemler = array_slice(islem_oku(), 0, 5);
$sonKayit    = max(array_map('filemtime', glob(MK_CONTENT . '/tr/*.json') ?: [0]));

$kisi     = oturum_kullanici() ?? [];
$pBaslik  = 'Merhaba, ' . ((string) ($kisi['ad'] ?? '') ?: 'hoş geldiniz');
$pAlt     = 'Sitenin güncel durumu ve bekleyen işler.';
$pAksiyon = '<a class="pbtn pbtn--birincil" href="' . e(panel_url('pages')) . '">' . ikon_html('fi-edit') . '<span>Sayfa içeriklerini düzenle</span></a>';
?>

<div class="palt-serit">
  <a href="<?= e(panel_url('inbox') . ($okunmamis ? '?status=unread' : '')) ?>">
    <span class="palt-serit__etiket"><?= ikon_html('fi-inbox') ?>Okunmamış Mesaj</span>
    <b class="tabular"><?= $okunmamis ?></b>
    <small><?= $okunmamis ? 'yanıt bekliyor' : 'hepsi okundu' ?></small>
  </a>
  <a href="<?= e(panel_url('inbox')) ?>">
    <span class="palt-serit__etiket"><?= ikon_html('fi-chart-line-up') ?>Son <?= $donem ?> Gün Mesaj</span>
    <b class="tabular"><?= $bu ?></b>
    <small><?= $bu === $onceki ? 'önceki 30 günle aynı' : 'önceki 30 güne göre ' . ($bu > $onceki ? '+' : '−') . abs($bu - $onceki) ?></small>
  </a>
  <a href="<?= e(panel_url('blog')) ?>">
    <span class="palt-serit__etiket"><?= ikon_html('fi-blog-text') ?>Yayındaki Yazı</span>
    <b class="tabular"><?= $yayinda ?></b>
    <small><?= $taslak ? $taslak . ' yazı taslakta' : 'taslakta bekleyen yok' ?></small>
  </a>
  <a href="<?= e(panel_url('seo')) ?>">
    <span class="palt-serit__etiket"><?= ikon_html('fi-search') ?>Ortalama SEO Puanı</span>
    <b class="tabular"><?= $saglik ?></b>
    <small><?= $zayif ? $zayif . ' sayfa iyileştirilebilir' : 'bütün sayfalar iyi' ?></small>
  </a>
</div>

<div class="palt-iki">
  <div class="palt-yigin">
    <section class="ppano-kart">
      <header class="ppano-kart__bas"><div><h2>Son Gelen Mesajlar</h2></div>
        <a class="palt-bas-link" href="<?= e(panel_url('inbox')) ?>">Gelen Kutusu</a></header>
      <div class="ppano-kart__govde">
        <?php if ($sonTalepler === []): ?>
          <div class="palt-bos">
            <span class="pkutu-ikon" aria-hidden="true"><?= ikon_html('fi-inbox') ?></span>
            <span><b>Henüz mesaj yok</b>Sitedeki teklif formu gönderildiğinde burada görünür ve e-postayla da bildirilir.</span>
          </div>
        <?php else: foreach ($sonTalepler as $t): $z = strtotime((string) ($t['time'] ?? '')) ?: 0; ?>
          <a class="palt-satir" href="<?= e(panel_url('inbox')) ?>">
            <span class="palt-satir__ad"><?= e((string) ($t['name'] ?? '')) ?></span>
            <span class="palt-satir__alt"><?= e((string) ($t['service'] ?? '')) ?></span>
            <span class="palt-satir__zaman"><?= e($z ? goreli_zaman($z) : '') ?></span>
          </a>
        <?php endforeach; endif; ?>
      </div>
    </section>
    <section class="ppano-kart">
      <header class="ppano-kart__bas"><div><h2>Son İşlemler</h2></div>
        <a class="palt-bas-link" href="<?= e(panel_url('settings') . '?section=activity') ?>">Tümü</a></header>
      <div class="ppano-kart__govde">
        <?php foreach ($sonIslemler as $i): $z = strtotime((string) ($i['zaman'] ?? '')) ?: 0; ?>
          <div class="palt-satir">
            <span class="palt-satir__ad"><?= e((string) ($i['ekran'] ?? '')) ?></span>
            <span class="palt-satir__alt"><?= e((string) ($i['ozet'] ?? '')) ?></span>
            <span class="palt-satir__zaman"><?= e($z ? goreli_zaman($z) : '') ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  </div>

  <div class="palt-yigin">
    <section class="ppano-kart"><header class="ppano-kart__bas"><div><h2>Yapılacaklar</h2></div></header>
      <div class="ppano-kart__govde">
        <?php if ($aksiyonlar === []): ?>
          <p class="pzil__bos"><?= ikon_html('fi-check') ?>Bekleyen iş yok, her şey yolunda.</p>
        <?php else: ?>
          <?php foreach ($aksiyonlar as $a) { aksiyon_satiri_ciz($a); } ?>
        <?php endif; ?>
      </div>
    </section>
    <section class="ppano-kart"><header class="ppano-kart__bas"><div><h2>Hızlı Erişim</h2></div></header>
      <div class="ppano-kart__govde">
        <a class="pis" href="<?= e(panel_url('products')) ?>"><span class="pis__ikon" aria-hidden="true"><?= ikon_html('fi-plus') ?></span><span class="pis__ad">Yeni ürün ekle</span><span class="pis__ok" aria-hidden="true"><?= ikon_html('fi-arrow-small-right') ?></span></a>
        <a class="pis" href="<?= e(panel_url('blog') . '?new=1') ?>"><span class="pis__ikon" aria-hidden="true"><?= ikon_html('fi-blog-text') ?></span><span class="pis__ad">Yeni blog yazısı</span><span class="pis__ok" aria-hidden="true"><?= ikon_html('fi-arrow-small-right') ?></span></a>
        <a class="pis" href="<?= e(panel_url('media')) ?>"><span class="pis__ikon" aria-hidden="true"><?= ikon_html('fi-picture') ?></span><span class="pis__ad">Görsel yükle</span><span class="pis__ok" aria-hidden="true"><?= ikon_html('fi-arrow-small-right') ?></span></a>
        <a class="pis" href="<?= e(url()) ?>" target="_blank" rel="noopener"><span class="pis__ikon" aria-hidden="true"><?= ikon_html('fi-arrow-up-right-from-square') ?></span><span class="pis__ad">Siteyi yeni sekmede aç</span><span class="pis__ok" aria-hidden="true"><?= ikon_html('fi-arrow-small-right') ?></span></a>
      </div>
    </section>
    <p class="palt-not"><?= ikon_html('fi-time-past') ?>Son içerik kaydı <?= e($sonKayit ? goreli_zaman($sonKayit) : '—') ?></p>
  </div>
</div>
