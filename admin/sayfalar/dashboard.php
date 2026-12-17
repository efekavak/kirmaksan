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
$bu        = count(array_filter($talepler, static fn(array $t): bool => (strtotime((string) ($t['time'] ?? '')) ?: 0) > $simdi - $donem * 86400));
$okunmamis = talep_okunmamis_sayisi();

$yayinda   = count(array_filter(array_filter(icerik_oku('blog'), 'is_array'), static fn(array $y): bool => yazi_durumu($y) === 'yayinda'));

// SEO puanlarının ortalaması
$seo       = seo_sayfalari();
$saglik    = $seo ? (int) round(array_sum(array_map(static fn(array $o): int => $o['sonuc']['puan'], $seo)) / count($seo)) : 0;
$aksiyonlar = panel_aksiyonlar();

$sonTalepler = array_slice($talepler, 0, 5);
$sonIslemler = array_slice(islem_oku(), 0, 5);

$kisi     = oturum_kullanici() ?? [];
$pBaslik  = 'Merhaba, ' . ((string) ($kisi['ad'] ?? '') ?: 'hoş geldiniz');
$pAlt     = 'Sitenin güncel durumu ve bekleyen işler.';
$pAksiyon = '<a class="pbtn pbtn--birincil" href="' . e(panel_url('pages')) . '">' . ikon_html('fi-edit') . '<span>Sayfa içeriklerini düzenle</span></a>';
?>

<div class="palt-serit">
  <a href="<?= e(panel_url('inbox') . ($okunmamis ? '?status=unread' : '')) ?>"><span>Okunmamış Mesaj</span><b class="tabular"><?= $okunmamis ?></b></a>
  <a href="<?= e(panel_url('inbox')) ?>"><span>Son <?= $donem ?> Gün Mesaj</span><b class="tabular"><?= $bu ?></b></a>
  <a href="<?= e(panel_url('blog')) ?>"><span>Yayındaki Yazı</span><b class="tabular"><?= $yayinda ?></b></a>
  <a href="<?= e(panel_url('seo')) ?>"><span>Ortalama SEO Puanı</span><b class="tabular"><?= $saglik ?></b></a>
</div>

<div class="palt-iki">
  <div class="palt-yigin">
    <section class="ppano-kart"><header class="ppano-kart__bas"><div><h2>Son Gelen Mesajlar</h2></div></header>
      <div class="ppano-kart__govde">
        <?php if ($sonTalepler === []): ?>
          <p class="palt-bos">Henüz mesaj gelmedi. Teklif formu gönderildiğinde burada görünür.</p>
        <?php else: foreach ($sonTalepler as $t): $z = strtotime((string) ($t['time'] ?? '')) ?: 0; ?>
          <a class="palt-satir" href="<?= e(panel_url('inbox')) ?>">
            <span class="palt-satir__ad"><?= e((string) ($t['name'] ?? '')) ?></span>
            <span class="palt-satir__alt"><?= e((string) ($t['service'] ?? '')) ?></span>
            <span class="palt-satir__zaman"><?= e($z ? goreli_zaman($z) : '') ?></span>
          </a>
        <?php endforeach; endif; ?>
      </div>
    </section>
    <section class="ppano-kart"><header class="ppano-kart__bas"><div><h2>Son İşlemler</h2></div></header>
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
  <section class="ppano-kart"><header class="ppano-kart__bas"><div><h2>Yapılacaklar</h2></div></header>
    <div class="ppano-kart__govde">
      <?php if ($aksiyonlar === []): ?>
        <p class="pzil__bos"><?= ikon_html('fi-check') ?>Bekleyen iş yok, her şey yolunda.</p>
      <?php else: ?>
        <?php foreach ($aksiyonlar as $a) { aksiyon_satiri_ciz($a); } ?>
      <?php endif; ?>
    </div>
  </section>
</div>
