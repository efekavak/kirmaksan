<?php
declare(strict_types=1);

/**
 * Ekranı henüz yazılmamış modüller için ortak yer tutucu.
 *
 * Panel iskeleti (giriş + navigasyon) ilk aşamada tamamlandı; modül ekranları
 * proje sahibiyle birlikte tek tek geliştirilecek. Bu dosya o zamana kadar
 * "buraya ne gelecek" sorusunu yanıtlıyor — modülün config'teki `alt`
 * açıklamasını gösteriyor, uydurma bir arayüz çizmiyor.
 *
 * @var array $modul  Aktif modül tanımı (kabuk.php'den)
 */
panel_parca('bos', [
    'bosIkon'   => $modul['ikon'],
    'bosBaslik' => $modul['ad'] . ' Ekranı Hazır',
    'bosMetin'  => ($modul['alt'] ?? '') . ' — bu ekranın içeriği henüz geliştirilmedi.',
]);
