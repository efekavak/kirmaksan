<?php
/* Fabrika haritası + altında yol tarifi kartı (Arda 2026-12-25). Adres: ADRESLER'deki ilk kayıt (fabrika). */
$hrt = ADRESLER[0] ?? null;
if ($hrt):
    $hrtSorgu = rawurlencode($hrt['metin']);
    $hrtParca = explode(',', $hrt['metin']);
    $hrtSehir = trim((string) end($hrtParca));   // "…, Altıeylül / Balıkesir" → son parça
?>
<figure class="ctc__map" data-reveal>
  <iframe src="https://maps.google.com/maps?q=<?= $hrtSorgu ?>&amp;z=15&amp;hl=tr&amp;output=embed" title="Kırmaksan <?= e($hrt['ad']) ?> konumu — Google Haritalar" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
  <figcaption class="ctc__pin">
    <span><strong>Kırmaksan <?= e($hrt['ad']) ?></strong><?= e($hrtSehir) ?></span>
    <a class="btn btn--green btn--sm" href="https://www.google.com/maps/dir/?api=1&amp;destination=<?= $hrtSorgu ?>" target="_blank" rel="noopener">Yol tarifi<?= ico('ok', 16) ?></a>
  </figcaption>
</figure>
<?php endif; ?>
