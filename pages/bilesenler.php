<?php
/** GEÇİCİ: Adım 6 bileşen önizlemesi (/bilesenler, noindex). Ana sayfa onaylanınca silinir. */
partial('head', ['sayfa' => $sayfa]);
partial('header');
$ornek = km_sayfalar()['makineler/dekantor'];
?>
<main id="icerik">
<?php partial('sayfa-ust', [
    'sayfa'    => $ornek,
    'aciklama' => 'İç sayfa hero örneği: yol izi, tek H1, açıklama, butonlar ve sağda render sahnesi.',
    'butonlar' => [
        ['metin' => 'Teklif alın', 'href' => 'iletisim', 'tur' => 'birincil', 'ok' => true],
        ['metin' => 'Teknik bilgi', 'href' => 'makineler', 'tur' => 'hayalet'],
    ],
]); ?>

<section class="bolum bolum--bg2">
  <div class="kap">
    <?php partial('bolum-baslik', ['baslik' => 'Sola yaslı bölüm başlığı', 'aciklama' => 'Bütün H2 başlıkları bu bileşenden gelir. Başlık üstünde etiket, altında çizgi yoktur.']); ?>
    <p class="onz-not">Butonlar: birincil (yalnız teklif ve iletişim), koyu, hayalet.</p>
    <div class="onz-satir reveal">
      <?php partial('buton', ['metin' => 'Teklif alın', 'href' => 'iletisim', 'tur' => 'birincil', 'ok' => true]); ?>
      <?php partial('buton', ['metin' => 'Makineleri inceleyin', 'href' => 'makineler', 'tur' => 'koyu', 'ok' => true]); ?>
      <?php partial('buton', ['metin' => 'Servis talebi', 'href' => 'servis', 'tur' => 'hayalet']); ?>
    </div>
  </div>
</section>

<section class="bolum">
  <div class="izgara" aria-hidden="true"></div>
  <div class="kap">
    <?php partial('bolum-baslik', ['baslik' => 'Bölünmüş başlık düzeni', 'aciklama' => 'Başlık solda, açıklama sağda (5/7). Altında sayaçlı stat satırı; sayılar ekrana girince sayar, JS yoksa son değer yazılı.', 'hiza' => 'bol']); ?>
    <div class="onz-sayilar reveal">
      <div><b class="sayi">2012</b><span>Edremit'te kuruldu</span></div>
      <div><b class="sayi">50 kg – <span data-sayac="400">400</span> ton</b><span>Butikten büyük ölçeğe tesis</span></div>
      <div><b class="sayi">%<span data-sayac="20">20</span> / %<span data-sayac="40">40</span> / %<span data-sayac="40">40</span></b><span>Dekantörde tipik yağ / pirina / karasu oranı</span></div>
    </div>
  </div>
</section>

<section class="bolum bolum--koyu">
  <div class="grain" aria-hidden="true"></div>
  <div class="kap">
    <?php partial('bolum-baslik', ['baslik' => 'Koyu sahne örneği', 'aciklama' => 'Üretim hattı anlatımı bu zeminde olacak. Koyu zeminde kırmızı yazı kullanılmaz.']); ?>
    <div class="onz-satir reveal">
      <?php partial('buton', ['metin' => 'Hattı inceleyin', 'href' => 'zeytinyagi-tesisleri', 'tur' => 'koyu', 'ok' => true]); ?>
      <?php partial('buton', ['metin' => 'Makineler', 'href' => 'makineler', 'tur' => 'hayalet']); ?>
    </div>
  </div>
</section>
<?php partial('footer'); ?>
