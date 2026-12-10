<?php
/**
 * Ana sayfa. Şimdilik yalnız hero; diğer bölümler Adım 7'de (DURUM.md › Ana sayfa bölümleri).
 * GEÇİCİ: ?hero=makine|slider|foto|bento alternatif hero'ları gösterir. Karar verilince seçilmeyenler silinir.
 */
partial('head', ['sayfa' => $sayfa]);
partial('header');
$tesisler  = km_tesisler();
$makineler = km_makineler();
$hero = in_array($_GET['hero'] ?? '', ['makine', 'slider', 'foto', 'bento'], true) ? $_GET['hero'] : 'kapasite';
$orta  = $tesisler['zeytinyagi-tesisleri/orta-olcekli'];
$buyuk = $tesisler['zeytinyagi-tesisleri/buyuk-olcekli'];
$aciklama = "Projeden ruhsata, kurulumdan servise. Edremit'ten, tek elden.";

if ($hero === 'makine') {
    $etiket = 'Makine';
    $secenekler = [];
    /* Beyaz sahnede yalnız beyaz zeminli görseller (malaksör görseli gri zeminli) */
    foreach (['makineler/dekantor' => null, 'makineler/separator' => null, 'makineler/kirici' => 'assets/img/makine/kirici-buyuk.webp'] as $yol => $beyazGorsel) {
        $makine = $makineler[$yol];
        $secenekler[] = ['cip' => $makine['ad'], 'gorsel' => $beyazGorsel ?? $makine['gorsel'], 'alt' => $makine['ad'], 'baslik' => $makine['ad'], 'bilgi' => $makine['ozet'], 'href' => $yol];
    }
} elseif ($hero === 'kapasite') {
    $etiket = 'Günlük kapasite';
    $secenekler = [
        ['cip' => '40 ton',  'gorsel' => 'assets/img/hat/40.webp',  'alt' => '40 ton/gün zeytinyağı üretim hattı',  'baslik' => 'Orta ölçekli hat', 'bilgi' => $orta['kapasite'],  'href' => 'zeytinyagi-tesisleri/orta-olcekli'],
        ['cip' => '120 ton', 'gorsel' => 'assets/img/hat/120.webp', 'alt' => '120 ton/gün zeytinyağı üretim hattı', 'baslik' => 'Orta ölçekli hat', 'bilgi' => $orta['kapasite'],  'href' => 'zeytinyagi-tesisleri/orta-olcekli'],
        ['cip' => '400 ton', 'gorsel' => 'assets/img/hat/400.webp', 'alt' => '400 ton/gün zeytinyağı üretim hattı', 'baslik' => 'Büyük ölçekli hat', 'bilgi' => $buyuk['kapasite'], 'href' => 'zeytinyagi-tesisleri/buyuk-olcekli'],
    ];
} elseif ($hero === 'slider') {
    /* Hepsi aynı gri render zemininde (#D0D0D0) → geniş sahnede dikiş görünmez */
    $slaytlar = [
        ['gorsel' => 'assets/img/hat/400.webp',              'alt' => '400 ton/gün zeytinyağı üretim hattı', 'baslik' => 'Büyük ölçekli hat', 'bilgi' => $buyuk['kapasite'], 'href' => 'zeytinyagi-tesisleri/buyuk-olcekli'],
        ['gorsel' => 'assets/img/makine/dekantor-kare.webp', 'alt' => 'Zeytinyağı dekantörü',               'baslik' => 'Dekantör',          'bilgi' => $makineler['makineler/dekantor']['ozet'], 'href' => 'makineler/dekantor'],
        ['gorsel' => 'assets/img/makine/malaksor.webp',      'alt' => 'Malaksör grubu',                      'baslik' => 'Malaksör',          'bilgi' => $makineler['makineler/malaksor']['ozet'], 'href' => 'makineler/malaksor'],
        ['gorsel' => 'assets/img/hat/120.webp',              'alt' => '120 ton/gün zeytinyağı üretim hattı', 'baslik' => 'Orta ölçekli hat',  'bilgi' => $orta['kapasite'],  'href' => 'zeytinyagi-tesisleri/orta-olcekli'],
    ];
}
?>
<main id="icerik">
<?php if ($hero === 'foto'): ?>
<section class="giris-foto koyu">
  <div class="giris-foto__resim" aria-hidden="true"><?= gorsel('assets/img/foto/bina.webp', '', true, '', '100vw') ?></div>
  <div class="grain" aria-hidden="true"></div>
  <div class="kap giris-foto__ic">
    <h1 class="giris__h"><?= e($sayfa['h1']) ?></h1>
    <p class="giris__a"><?= e($aciklama) ?></p>
    <div class="btnlar">
      <?php partial('buton', ['metin' => 'Teklif alın', 'href' => 'iletisim', 'tur' => 'birincil', 'ok' => true]); ?>
      <?php partial('buton', ['metin' => 'Makineleri inceleyin', 'href' => 'makineler', 'tur' => 'hayalet']); ?>
    </div>
    <div class="giris__sayilar">
      <div><b class="sayi">2012</b><span>Edremit'te kuruldu</span></div>
      <div><b class="sayi">50 kg – 400 ton</b><span>Butikten büyük ölçeğe tesis</span></div>
      <div><b>Tek elden</b><span>Kurulum, bakım, revizyon, yedek parça</span></div>
    </div>
  </div>
</section>

<?php elseif ($hero === 'slider'): ?>
<section class="giris giris--slider">
  <div class="izgara" aria-hidden="true"></div>
  <div class="kap">
    <div class="giris__ust">
      <h1 class="giris__h"><?= e($sayfa['h1']) ?></h1>
      <div>
        <p class="giris__a"><?= e($aciklama) ?></p>
        <div class="btnlar">
          <?php partial('buton', ['metin' => 'Teklif alın', 'href' => 'iletisim', 'tur' => 'birincil', 'ok' => true]); ?>
          <?php partial('buton', ['metin' => 'Makineleri inceleyin', 'href' => 'makineler', 'tur' => 'hayalet']); ?>
        </div>
      </div>
    </div>
    <div class="kaydirici" data-kaydirici aria-roledescription="carousel" aria-label="Tesisler ve makineler">
      <?php foreach ($slaytlar as $i => $slayt): ?>
      <figure class="kaydirici__slayt<?= $i === 0 ? ' is-secili' : '' ?>" aria-roledescription="slide" aria-label="<?= $i + 1 ?> / <?= count($slaytlar) ?>"<?= $i === 0 ? '' : ' aria-hidden="true"' ?>>
        <?= gorsel($slayt['gorsel'], $slayt['alt'], $i === 0, '', '(max-width: 1360px) 100vw, 1296px') ?>
        <figcaption><b><?= e($slayt['baslik']) ?></b><span><?= e($slayt['bilgi']) ?></span><a href="<?= e(url($slayt['href'])) ?>"<?= $i === 0 ? '' : ' tabindex="-1"' ?>>İnceleyin<?php partial('ikon', ['ad' => 'ok']); ?></a></figcaption>
      </figure>
      <?php endforeach; ?>
      <div class="kaydirici__kontrol">
        <div class="kaydirici__cizgiler" aria-hidden="true"><?php foreach ($slaytlar as $i => $slayt): ?><span<?= $i === 0 ? ' class="is-secili"' : '' ?>><i></i></span><?php endforeach; ?></div>
        <button class="kaydirici__ok kaydirici__ok--geri" type="button" data-onceki aria-label="Önceki"><?php partial('ikon', ['ad' => 'ok']); ?></button>
        <button class="kaydirici__ok" type="button" data-sonraki aria-label="Sonraki"><?php partial('ikon', ['ad' => 'ok']); ?></button>
      </div>
    </div>
  </div>
</section>

<?php elseif ($hero === 'bento'): ?>
<section class="giris">
  <div class="izgara" aria-hidden="true"></div>
  <div class="kap">
    <div class="giris__izgara">
      <div class="giris__metin">
        <h1 class="giris__h"><?= e($sayfa['h1']) ?></h1>
        <p class="giris__a"><?= e($aciklama) ?></p>
        <div class="btnlar">
          <?php partial('buton', ['metin' => 'Teklif alın', 'href' => 'iletisim', 'tur' => 'birincil', 'ok' => true]); ?>
          <?php partial('buton', ['metin' => 'Makineleri inceleyin', 'href' => 'makineler', 'tur' => 'hayalet']); ?>
        </div>
      </div>
      <div class="bento">
        <a class="bento__kart bento__kart--buyuk" href="<?= e(url('makineler/dekantor')) ?>">
          <?= gorsel('assets/img/makine/dekantor-kare.webp', 'Zeytinyağı dekantörü', true, '', '(max-width: 1100px) 60vw, 30vw') ?>
          <span class="bento__yazi"><b>Dekantör</b><small><?= e($makineler['makineler/dekantor']['ozet']) ?></small></span>
        </a>
        <a class="bento__kart bento__kart--foto" href="<?= e(url('kurumsal')) ?>">
          <?= gorsel('assets/img/foto/bina-1000.webp', 'Kırmaksan fabrika binası, Balıkesir', false, '', '(max-width: 1100px) 40vw, 24vw') ?>
          <span class="bento__yazi"><b>Fabrikamız</b><small>Balıkesir OSB</small></span>
        </a>
        <a class="bento__kart" href="<?= e(url('zeytinyagi-tesisleri/buyuk-olcekli')) ?>">
          <?= gorsel('assets/img/hat/400.webp', '400 ton/gün zeytinyağı üretim hattı', false, '', '(max-width: 1100px) 40vw, 24vw') ?>
          <span class="bento__yazi"><b>Büyük ölçekli hat</b><small class="sayi"><?= e($buyuk['kapasite']) ?></small></span>
        </a>
      </div>
    </div>
    <div class="giris__sayilar">
      <div><b class="sayi">2012</b><span>Edremit'te kuruldu</span></div>
      <div><b class="sayi">50 kg – <span data-sayac="400">400</span> ton</b><span>Butikten büyük ölçeğe tesis</span></div>
      <div><b>Tek elden</b><span>Kurulum, bakım, revizyon, yedek parça</span></div>
    </div>
  </div>
</section>

<?php else: ?>
<section class="giris">
  <div class="izgara" aria-hidden="true"></div>
  <div class="kap">
    <div class="giris__izgara">
      <div class="giris__metin">
        <h1 class="giris__h"><?= e($sayfa['h1']) ?></h1>
        <p class="giris__a"><?= e($aciklama) ?></p>
        <div class="btnlar">
          <?php partial('buton', ['metin' => 'Teklif alın', 'href' => 'iletisim', 'tur' => 'birincil', 'ok' => true]); ?>
          <?php partial('buton', ['metin' => 'Makineleri inceleyin', 'href' => 'makineler', 'tur' => 'hayalet']); ?>
        </div>
      </div>
      <?php partial('sahne-secici', ['etiket' => $etiket, 'secenekler' => $secenekler, 'beyaz' => $hero === 'makine']); ?>
    </div>
    <div class="giris__sayilar">
      <div><b class="sayi">2012</b><span>Edremit'te kuruldu</span></div>
      <div><b class="sayi">50 kg – <span data-sayac="400">400</span> ton</b><span>Butikten büyük ölçeğe tesis</span></div>
      <div><b>Tek elden</b><span>Kurulum, bakım, revizyon, yedek parça</span></div>
    </div>
  </div>
</section>
<?php endif; ?>
<?php partial('footer'); ?>
