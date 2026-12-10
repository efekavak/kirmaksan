<?php
/**
 * Bölüm başlığı — sitedeki BÜTÜN H2'ler bununla. Eyebrow yok, başlık altında çizgi yok.
 * $baslik, $aciklama (isteğe bağlı), $hiza: sol | bol (5/7: başlık solda, açıklama sağda), $id (H2'nin id'si).
 */
$hiza = $hiza ?? 'sol';
?>
<div class="bb<?= $hiza === 'bol' ? ' bb--bol' : '' ?> reveal">
  <h2 class="bb__h"<?= !empty($id) ? ' id="' . e($id) . '"' : '' ?>><?= e($baslik) ?></h2>
  <?php if (!empty($aciklama)): ?><p class="bb__a"><?= e($aciklama) ?></p><?php endif; ?>
</div>
