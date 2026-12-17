<?php
declare(strict_types=1);

/**
 * Bekleyen işler — Özet'teki "Aksiyon gerekli" kartı ile üst çubuktaki zil AYNI listeyi gösterir.
 * Her satır filtreli listeye gider. Sayısı sıfır olan satır listelenmez. İstek başına bir kez hesaplanır.
 *
 * @return list<array{kod: string, ad: string, sayi: int, url: string, ikon: string}>
 */
function panel_aksiyonlar(): array
{
    static $liste = null;
    if ($liste !== null) {
        return $liste;
    }
    $seo   = seo_sayfalari();
    $urunler = icerik_oku('urunler')['urunler'] ?? [];
    $eskiler = eski_ceviriler();
    $adaylar = [
        ['kod' => 'talep',  'ad' => 'Okunmamış mesaj',                    'sayi' => talep_okunmamis_sayisi(),
         'url' => panel_url('inbox') . '?status=unread', 'ikon' => 'fi-inbox'],
        ['kod' => '404',    'ad' => 'Yönlendirme bekleyen 404 adres',     'sayi' => count(bulunamadilar()),
         'url' => panel_url('seo') . '?section=not-found', 'ikon' => 'fi-arrow-small-right'],
        ['kod' => 'alt',    'ad' => 'Alt metni eksik görsel',             'sayi' => count(array_filter(medya_ozetleri(), static fn(array $o): bool => $o['alt_eksik'])),
         'url' => panel_url('media') . '?section=missing-alt', 'ikon' => 'fi-picture'],
        ['kod' => 'seo',    'ad' => 'SEO puanı zayıf sayfa',              'sayi' => count(array_filter($seo, static fn(array $o): bool => $o['sonuc']['durum'] === 'kotu')),
         'url' => panel_url('seo') . '?status=poor', 'ikon' => 'fi-chart-line-up'],
        ['kod' => 'eposta', 'ad' => 'E-posta gönderilemiyor (son deneme başarısız)', 'sayi' => (int) (eposta_hazir() && (eposta_durum()['son_sonuc'] ?? '') === 'hata'),
         'url' => panel_url('settings') . '?section=email', 'ikon' => 'fi-envelope'],
        ['kod' => 'ceviri', 'ad' => 'Türkçesi değişen, güncellenecek çeviri', 'sayi' => count($eskiler),
         'url' => $eskiler === [] ? panel_url() : ceviri_ekrani($eskiler[0]['dosya'], $eskiler[0]['yol']), 'ikon' => 'fi-globe'],
        ['kod' => 'taslak', 'ad' => 'Taslakta bekleyen ürün',             'sayi' => count(array_filter($urunler, static fn(array $u): bool => ($u['durum'] ?? 'yayinda') === 'taslak')),
         'url' => panel_url('products'), 'ikon' => 'fi-layers'],
    ];
    $yetkili = static fn(array $a): bool => yonetici_mi() || !preg_match('~/admin/(seo|settings)~', $a['url']);   // Editör açamadığı ekrana yönlendirilmez
    return $liste = array_values(array_filter($adaylar, static fn(array $a): bool => $a['sayi'] > 0 && $yetkili($a)));
}

/** Zilin rozetindeki toplam. */
function panel_aksiyon_sayisi(): int
{
    return array_sum(array_column(panel_aksiyonlar(), 'sayi'));
}

/** Bir satır: ikon · ad · sayı · ok (Özet kartında ve zil kutusunda aynı). */
function aksiyon_satiri_ciz(array $a): void
{
    echo '<a class="pis" href="' . e($a['url']) . '">'
        . '<span class="pis__ikon" aria-hidden="true">' . ikon_html($a['ikon']) . '</span>'
        . '<span class="pis__ad">' . e($a['ad']) . '</span>'
        . '<span class="pis__sayi tabular">' . (int) $a['sayi'] . '</span>'
        . '<span class="pis__ok" aria-hidden="true">' . ikon_html('fi-arrow-small-right') . '</span></a>';
}
