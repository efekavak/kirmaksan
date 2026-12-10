<?php
/**
 * Sahne seçici — gri/beyaz render sahnesi + üstte çipler. Çip değişince görsel ve alt satır değişir.
 * $etiket (çip grubunun adı), $secenekler: [[cip, gorsel, alt, baslik, bilgi, href], ...], $beyaz (beyaz zeminli makine görselleri için).
 * JS yoksa ilk seçenek görünür, çipler gizlenir.
 */
$grupId = 'secici-' . substr(md5($etiket), 0, 6);
?>
<div class="secici<?= !empty($beyaz) ? ' secici--beyaz' : '' ?>" data-secici>
  <div class="secici__ust">
    <span class="secici__etiket" id="<?= e($grupId) ?>"><?= e($etiket) ?></span>
    <div class="secici__cipler" role="group" aria-labelledby="<?= e($grupId) ?>">
      <?php foreach ($secenekler as $i => $secenek): ?>
      <button class="secici__cip" type="button" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>" data-i="<?= $i ?>"><?= e($secenek['cip']) ?></button>
      <?php endforeach; ?>
    </div>
  </div>
  <figure class="secici__sahne">
    <?php foreach ($secenekler as $i => $secenek): ?>
    <?= gorsel($secenek['gorsel'], $secenek['alt'], $i === 0, 'secici__resim' . ($i === 0 ? ' is-secili' : ''), '(max-width: 1100px) 100vw, 56vw') ?>
    <?php endforeach; ?>
  </figure>
  <?php foreach ($secenekler as $i => $secenek): ?>
  <div class="secici__alt"<?= $i === 0 ? '' : ' hidden' ?> data-alt="<?= $i ?>">
    <span><b><?= e($secenek['baslik']) ?></b><?= e($secenek['bilgi']) ?></span>
    <a href="<?= e(url($secenek['href'])) ?>">İnceleyin<?php partial('ikon', ['ad' => 'ok']); ?></a>
  </div>
  <?php endforeach; ?>
</div>
