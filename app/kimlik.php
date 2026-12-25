<?php
declare(strict_types=1);

/* Yeni kimlik (Arda 2026-12-21): Çim Dünyası tasarım dili — Outfit, hap header, ferah bölümler.
   Bu dosya yeni şablonların yardımcılarını taşır; eski ikon() (app/ikon.php) dokunulmadan duruyor. */

/* İnce çizgili ikon (class="ico", boyut öznitelikle). */
function ico(string $ad, int $boyut = 20): string
{
    $yollar = [
        'ok'        => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'ok-capraz' => '<path d="M7 17 17 7M8 7h9v9"/>',
        'asagi'     => '<path d="m6 9 6 6 6-6"/>',
        'onceki'    => '<path d="M15 6l-6 6 6 6"/>',
        'sonraki'   => '<path d="M9 6l6 6-6 6"/>',
        'kapat'     => '<path d="M6 6l12 12M18 6 6 18"/>',
        'menu'      => '<path d="M4 8h16M4 16h10"/>',
        'ara'       => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'tik'       => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
        'konum'     => '<path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
        'telefon'   => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
        'posta'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'whatsapp'  => '<path d="M3.6 20.4l1.25-4.15A8.6 8.6 0 1 1 7.9 19.3z"/><path fill="currentColor" stroke="none" transform="translate(7.15 6.85) scale(.42)" d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>',
        'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6" fill="currentColor"/>',
        'fabrika'   => '<path d="M3 21V10l6 4V10l6 4V5h4a2 2 0 0 1 2 2v14z"/><path d="M8 17h2M14 17h2"/>',
        'katman'    => '<path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 13 9 5 9-5"/>',
        'ekip'      => '<circle cx="9" cy="8" r="3.2"/><path d="M3 20a6 6 0 0 1 12 0"/><path d="M16 4.6a3.2 3.2 0 0 1 0 6.3M18 14.5a6 6 0 0 1 3 5.5"/>',
        'saat'      => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
        'rozet'     => '<circle cx="12" cy="9" r="5.5"/><path d="m8.5 13.5-1.5 7.5 5-2.5 5 2.5-1.5-7.5"/>',
        'kisi'      => '<circle cx="12" cy="8" r="3.6"/><path d="M5 20.5a7 7 0 0 1 14 0"/>',
        'belge'     => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h4"/>',
        'makine'    => '<circle cx="12" cy="12" r="3.2"/><path d="M12 3v2.5M12 18.5V21M3 12h2.5M18.5 12H21M5.6 5.6l1.8 1.8M16.6 16.6l1.8 1.8M18.4 5.6l-1.8 1.8M7.4 16.6l-1.8 1.8"/>',
    ];
    $yon = in_array($ad, ['ok', 'onceki', 'sonraki'], true) ? ' data-yon' : '';
    return '<svg class="ico"' . $yon . ' width="' . $boyut . '" height="' . $boyut . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($yollar[$ad] ?? '') . '</svg>';
}

/* Bölüm başlığı: H2 + isteğe bağlı kısa açıklama. */
function bolum_bas(string $baslik, string $id, string $metin = ''): string
{
    $h = '<header class="s-head" data-reveal><h2 class="s-title" id="' . e($id) . '">' . e($baslik) . '</h2>';
    if ($metin !== '') $h .= '<p class="s-lead">' . e($metin) . '</p>';
    return $h . '</header>';
}

/* Hazır mesajlı WhatsApp bağlantısı. */
function wa_bag(string $mesaj): string
{
    return 'https://wa.me/' . SITE['wa_href'] . '?text=' . rawurlencode($mesaj);
}

/* Tesis kapakları (3:4, assets/img/kapak/<ürün>.webp) ve makine görselleri (16:9 endüstriyel, assets/img/makine/<ürün>.webp):
   dosya varsa onu, yoksa panelden gelen görseli döndürür. (Arda 2026-12-21) */
function urun_gorsel(string $yol, string $yedek, string $klasor): string
{
    $dosya = 'assets/img/' . $klasor . '/' . basename($yol) . '.webp';
    return is_file(MK_ROOT . '/' . $dosya) ? $dosya : $yedek;
}
