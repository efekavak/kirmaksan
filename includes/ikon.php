<?php
/**
 * Satır içi çizgi ikon (24px ızgara, 1.5px çizgi). Boyutu kap CSS'i belirler (.ikon = 1em).
 * Kullanım: partial('ikon', ['ad' => 'ok']); ok ikonuna ['ad' => 'ok', 'sinif' => 'ikon--ok'] verilir (hover'da kayar).
 */
$yollar = [
    'ok'       => '<path d="M5 12h14M13 6l6 6-6 6"/>',
    'asagi'    => '<path d="m6 9 6 6 6-6"/>',
    'menu'     => '<path d="M4 8h16M4 16h16"/>',
    'kapat'    => '<path d="M6 6l12 12M18 6 6 18"/>',
    'telefon'  => '<path d="M5 4h3l2 5-2.5 1.5a11 11 0 0 0 6 6L15 14l5 2v3a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
    'whatsapp' => '<path d="M4 20l1.3-3.9A8 8 0 1 1 8 18.8z"/><path d="M9 9.5c.3 1.8 1.7 3.6 3.6 4.4l1.1-1.1 2 .9v1.3c-3 .5-7.2-3.2-7.4-6.5H9.6l.9 2"/>',
    'eposta'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
    'konum'    => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
];
$ad = $ad ?? 'ok';
?><svg class="ikon<?= isset($sinif) ? ' ' . e($sinif) : '' ?>" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><?= $yollar[$ad] ?? '' ?></svg>
