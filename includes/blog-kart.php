<?php /* Blog kartı (VU Fit Mutfak referansı): görsel, tarih · okuma, başlık, özet, Yazıyı oku. Beklenen: $y */ ?>
<li><a class="bk" href="<?= url('blog/' . $y['yol']) ?>">
  <span class="bk-gorsel"><img src="<?= asset($y['gorsel']) ?>" alt="" loading="lazy"></span>
  <span class="bk-govde">
    <small><time datetime="<?= e($y['tarih']) ?>"><?= e(tr_tarih($y['tarih'])) ?></time> · <?= okuma_suresi($y) ?> dk okuma</small>
    <strong><?= e($y['baslik']) ?></strong>
    <span class="bk-ozet"><?= e($y['ozet']) ?></span>
    <span class="bk-oku">Yazıyı oku<?= ikon('sag') ?></span>
  </span>
</a></li>
