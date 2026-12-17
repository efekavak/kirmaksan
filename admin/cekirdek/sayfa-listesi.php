<?php
declare(strict_types=1);

/**
 * Sayfa İçerikleri giriş ekranı — liste düzeni (2026-12-17, vufitmutfak'taki listeden alındı).
 * Her satır: ikon, ad ve açıklama, sitedeki adres, son kayıt, SEO puanı, Sitede gör + Düzenle.
 * Grup başlıkları sekme tanımındaki 'grup'tan (app/panel/panel.php › pages › sekmeler).
 */
function sayfa_listesi_ciz(array $sekmeler): void
{
    $puanlar = [];
    foreach (seo_sayfalari() as $o) {
        $puanlar[$o['id']] = $o['sonuc'];
    }
    $gruplar = [];
    foreach ($sekmeler as $s => $t) {
        $gruplar[(string) ($t['grup'] ?? '')][(string) $s] = $t;
    }

    foreach ($gruplar as $grup => $liste) {
        echo '<section class="palt-a">' . ($grup !== '' ? '<h2 class="psecim-grup">' . e($grup) . '</h2>' : '') . '<div class="palt-a__tablo">';
        foreach ($liste as $s => $t) {
            $href  = !empty($t['url']) ? (string) $t['url'] : '?section=' . rawurlencode($s);
            $adres = '';
            $son   = 0;
            if (!empty($t['sema'])) {
                $sema  = sema_yukle((string) $t['sema'], $t['arg'] ?? []);
                $adres = (string) ($sema['site'] ?? '');
                foreach (sema_dosyalari($sema) as $d) {
                    $son = max($son, (int) @filemtime(icerik_yolu($d, 'tr')));
                }
            }
            $p = $puanlar["sayfa:$s"] ?? null;

            echo '<div class="palt-a__satir">'
                . '<a class="palt-a__ana" href="' . e($href) . '">'
                . '<span class="psecim-kutu__ikon" aria-hidden="true">' . ikon_html((string) ($t['ikon'] ?? 'fi-browser')) . '</span>'
                . '<span class="palt-a__metin"><span class="palt-a__ad">' . e($t['ad'])
                . (!empty($t['taslak']) ? ' <span class="prozet">Taslak</span>' : '') . '</span>'
                . '<span class="palt-a__alt">' . e((string) ($t['alt'] ?? '')) . '</span></span></a>'
                . '<span class="palt-a__adres">' . (!empty($t['url']) ? 'Kendi ekranı' : e($adres === '/404' ? 'Olmayan adresler' : $adres)) . '</span>'
                . '<span class="palt-a__son">' . ($son > 0 ? '<span class="palt-son">' . ikon_html('fi-time-past') . e(goreli_zaman($son)) . '</span>' : '') . '</span>'
                . '<span class="palt-a__puan">' . ($p !== null ? '<span class="palt-puan palt-puan--' . e($p['durum']) . '" title="SEO puanı">' . (int) $p['puan'] . '</span>' : '') . '</span>'
                . '<span class="palt-a__eylem">'
                . ($adres !== '' && $adres !== '/404'
                    ? '<a class="palt-gor" href="' . e(url($adres)) . '" target="_blank" rel="noopener">' . ikon_html('fi-arrow-up-right-from-square') . '<span>Sitede gör</span></a>'
                    : '')
                . '<a class="pbtn pbtn--ikincil pbtn--kucuk" href="' . e($href) . '">Düzenle</a></span>'
                . '</div>';
        }
        echo '</div></section>';
    }
}
