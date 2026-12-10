<?php
/**
 * İç sayfa hero'su — her iç sayfa bununla başlar; sayfanın tek H1'i burada. Sayfa başına farklı hero yok.
 * $sayfa (km_sayfalar() kaydı: h1, ad, ust, gorsel), isteğe bağlı $aciklama, $butonlar (buton parametre dizileri).
 * Hero'da reveal yok: başlık JS'siz ve animasyonsuz görünür (fail-safe).
 */
$sayfalar = km_sayfalar();
$izler = [['ad' => 'Ana sayfa', 'yol' => '']];
if (!empty($sayfa['ust']) && isset($sayfalar[$sayfa['ust']])) {
    $izler[] = ['ad' => $sayfalar[$sayfa['ust']]['ad'], 'yol' => $sayfa['ust']];
}
$gorselYol = $sayfa['gorsel'] ?? null;
?>
<section class="ust<?= $gorselYol ? '' : ' ust--gorselsiz' ?>">
  <div class="izgara" aria-hidden="true"></div>
  <div class="kap ust__izgara">
    <div>
      <nav class="yolizi" aria-label="Yol izi">
        <ol>
          <?php foreach ($izler as $iz): ?><li><a href="<?= e(url($iz['yol'])) ?>"><?= e($iz['ad']) ?></a></li><?php endforeach; ?>
          <li aria-current="page"><?= e($sayfa['ad']) ?></li>
        </ol>
      </nav>
      <h1 class="ust__h"><?= e($sayfa['h1']) ?></h1>
      <?php if (!empty($aciklama)): ?><p class="ust__a"><?= e($aciklama) ?></p><?php endif; ?>
      <?php if (!empty($butonlar)): ?>
      <div class="btnlar"><?php foreach ($butonlar as $b) { partial('buton', $b); } ?></div>
      <?php endif; ?>
    </div>
    <?php if ($gorselYol): ?>
    <figure class="sahne"><?= gorsel($gorselYol, $sayfa['h1'], true, '', '(max-width: 1100px) 100vw, 58vw') ?></figure>
    <?php endif; ?>
  </div>
</section>
