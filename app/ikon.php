<?php
declare(strict_types=1);

/* Satır içi SVG ikonlar; renk currentColor. */
function ikon(string $ad, string $sinif = 'ikon'): string
{
    $yollar = [
        'ok'       => '<path d="M7 17 17 7M8 7h9v9"/>',
        'sag'      => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'tik'      => '<path d="M20 6 9 17l-5-5"/>',
        'telefon'  => '<path d="M5 4h3.5l1.8 4.5-2.3 1.4a11 11 0 0 0 6.1 6.1l1.4-2.3L20 15.5V19a1 1 0 0 1-1 1A16 16 0 0 1 4 5a1 1 0 0 1 1-1Z"/>',
        'whatsapp' => '<path d="M4 20l1.3-3.9A8 8 0 1 1 8 18.8Z"/><path d="M9 9.5c.3 1.8 1.7 3.6 3.6 4.4l1.2-1 1.7.8v1.1c-3.6.4-7-3-6.6-6.6h1.1l.8 1.7Z"/>',
        'posta'    => '<path d="M3 5h18v14H3z"/><path d="m3 7 9 6 9-6"/>',
        'fabrika'  => '<path d="M3 21V10l6 4v-4l6 4V4h6v17Z"/><path d="M3 21h18M7 17h2M12 17h2M17 17h2"/>',
        'katman'   => '<path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 13 9 5 9-5"/><path d="m3 17.5 9 5 9-5"/>',
        'olcek'    => '<path d="M3.5 18a8.5 8.5 0 1 1 17 0"/><path d="m12 18 4-5M3.5 18h17"/>',
        'anahtar'  => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76Z"/>',
        'kapat'    => '<path d="M6 6l12 12M18 6 6 18"/>',
        'asagi'    => '<path d="m6 9 6 6 6-6"/>',
    ];
    /* Yön bildiren oklar sağdan sola dilde (AR) CSS ile aynalanır */
    $yon = in_array($ad, ['sag', 'ok'], true) ? ' data-yon' : '';
    return '<svg class="' . $sinif . '"' . $yon . ' viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($yollar[$ad] ?? '') . '</svg>';
}
