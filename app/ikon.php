<?php
declare(strict_types=1);

/* Satır içi SVG ikonlar; renk currentColor. */
function ikon(string $ad, string $sinif = 'ikon'): string
{
    $yollar = [
        'ok'       => '<path d="M7 17 17 7M8 7h9v9"/>',
        'sag'      => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'telefon'  => '<path d="M5 4h3.5l1.8 4.5-2.3 1.4a11 11 0 0 0 6.1 6.1l1.4-2.3L20 15.5V19a1 1 0 0 1-1 1A16 16 0 0 1 4 5a1 1 0 0 1 1-1Z"/>',
        'whatsapp' => '<path d="M4 20l1.3-3.9A8 8 0 1 1 8 18.8Z"/><path d="M9 9.5c.3 1.8 1.7 3.6 3.6 4.4l1.2-1 1.7.8v1.1c-3.6.4-7-3-6.6-6.6h1.1l.8 1.7Z"/>',
        'destek'   => '<path d="M3 11h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-5Zm0 0a9 9 0 1 1 18 0m0 0v5a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3Z"/><path d="M21 16v2a4 4 0 0 1-4 4h-5"/>',
        'posta'    => '<path d="M3 5h18v14H3z"/><path d="m3 7 9 6 9-6"/>',
        'kapat'    => '<path d="M6 6l12 12M18 6 6 18"/>',
        'asagi'    => '<path d="m6 9 6 6 6-6"/>',
    ];
    return '<svg class="' . $sinif . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($yollar[$ad] ?? '') . '</svg>';
}
