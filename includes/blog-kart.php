<?php /* Blog kartı (yeni kimlik): görsel, tarih · okuma süresi, başlık, özet. Beklenen: $y */ ?>
<li><a class="bkart" href="<?= url('blog/' . $y['yol']) ?>">
  <span class="bkart__gorsel"><img src="<?= asset($y['gorsel']) ?>" alt="" loading="lazy" decoding="async"></span>
  <span class="bkart__govde">
    <small class="bkart__bilgi"><time datetime="<?= e($y['tarih']) ?>"><?= e(tr_tarih($y['tarih'])) ?></time> · <?= okuma_suresi($y) ?> dk okuma</small>
    <strong class="bkart__baslik"><?= e($y['baslik']) ?></strong>
    <span class="bkart__ozet"><?= e($y['ozet']) ?></span>
    <span class="bkart__oku">Yazıyı oku<?= ico('ok', 14) ?></span>
  </span>
</a></li>
