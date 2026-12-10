<?php
/**
 * Buton. $metin, $href (site içi yol ya da tel:/https:), $tur: birincil (kırmızı; yalnız teklif/iletişim) | koyu | hayalet,
 * $ok (sağa ok), $ikon (soldaki ikon adı), $ek (ek öznitelik dizgesi, ör. data-cekmece-kapat).
 */
$tur  = $tur ?? 'koyu';
$adres = preg_match('~^(https?:|tel:|mailto:|#)~', $href ?? '') ? $href : url($href ?? '');
?><a class="btn btn--<?= e($tur) ?>" href="<?= e($adres) ?>"<?= !empty($ek) ? ' ' . $ek : '' ?>><?php if (!empty($ikon)) { partial('ikon', ['ad' => $ikon]); } ?><?= e($metin) ?><?php if (!empty($ok)) { partial('ikon', ['ad' => 'ok', 'sinif' => 'ikon--ok']); } ?></a>
