<?php
declare(strict_types=1);

/**
 * Boş durum — İKİ VARYANT.
 *
 *   'yok'    hiç kayıt yok        → kullanıcıyı ilk kaydı eklemeye yönlendirir
 *   'filtre' arama/filtre sonucu boş → filtreyi temizlemeye yönlendirir
 *
 * İkisini ayırmak şart: "sonuç yok" gören kullanıcı, listede gerçekten kayıt
 * olmadığını sanıp filtreyi temizlemeyi denemiyor.
 *
 * @var string      $bosIkon    includes/ikon.php anahtarı
 * @var string      $bosBaslik
 * @var string      $bosMetin
 * @var string      $bosTur     'yok' (varsayılan) | 'filtre'
 * @var array|null  $bosEylem   ['ad' => …, 'url' => …] — tek yönlendirici bağlantı
 */
$bosTur    = ($bosTur ?? 'yok') === 'filtre' ? 'filtre' : 'yok';
$bosIkon   = $bosIkon   ?? ($bosTur === 'filtre' ? 'fi-search' : 'fi-browser');
$bosBaslik = $bosBaslik ?? ($bosTur === 'filtre' ? 'Sonuç yok' : '');
$bosMetin  = $bosMetin  ?? ($bosTur === 'filtre'
    ? 'Aramanıza uyan kayıt bulunamadı. Farklı bir terim deneyin ya da filtreyi temizleyin.'
    : '');
$bosEylem  = $bosEylem ?? null;
?>
<div class="pbos pbos--<?= e($bosTur) ?>">
  <span class="pbos__ikon" aria-hidden="true"><?php partial('ikon', ['ad' => $bosIkon]); ?></span>
  <h2 class="pbos__baslik"><?= e($bosBaslik) ?></h2>
  <?php if ($bosMetin !== ''): ?>
    <p class="pbos__metin"><?= e($bosMetin) ?></p>
  <?php endif; ?>
  <?php if (is_array($bosEylem) && ($bosEylem['ad'] ?? '') !== ''): ?>
    <a class="pbtn pbtn--ikincil pbos__eylem" href="<?= e((string) $bosEylem['url']) ?>"><?= e((string) $bosEylem['ad']) ?></a>
  <?php endif; ?>
</div>
