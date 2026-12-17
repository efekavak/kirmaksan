<?php
declare(strict_types=1);

/**
 * Kırmaksan şemalarının ortak parçaları (2026-12-17). İç sayfaların başı aynı yapıdadır:
 * sayfa.baslik (H1) + sayfa.metin; SEO başlığı ve açıklaması seo.baslik / seo.aciklama.
 * Odak kelime yalnız panelin SEO puanı içindir, sitede kullanılmaz ve çevrilmez (seo.odak).
 */

/** İç sayfa başı: büyük başlık ve altındaki kısa metin. */
function km_sayfa_ust(string $onek = 'sayfa', bool $metin = true): array
{
    $alanlar = [
        ['yol' => "$onek.baslik", 'tip' => 'metin', 'etiket' => 'Sayfa başlığı', 'h1' => true, 'seo_rol' => 'baslik_yedek', 'zorunlu' => true, 'max' => 70],
    ];
    if ($metin) {
        $alanlar[] = ['yol' => "$onek.metin", 'tip' => 'uzun', 'etiket' => 'Başlığın altındaki metin', 'seo_rol' => 'aciklama_yedek', 'satir' => 2, 'max' => 320];
    }
    return $alanlar;
}

/** Sayfa başı bölümü (şema bölümü olarak). */
function km_ust_bolumu(string $nerede = 'Sayfanın en üstündeki başlık ve altındaki kısa metin.', bool $metin = true): array
{
    return ['baslik' => 'Sayfa Başı', 'acik' => true, 'nerede' => $nerede, 'alanlar' => km_sayfa_ust('sayfa', $metin)];
}

/** Bölüm başlığı + isteğe bağlı açıklama. */
function km_baslik(string $onek, ?string $metin = 'metin', int $max = 80): array
{
    $alanlar = [['yol' => "$onek.baslik", 'tip' => 'metin', 'etiket' => 'Başlık', 'zorunlu' => true, 'max' => $max]];
    if ($metin !== null) {
        $alanlar[] = ['yol' => "$onek.$metin", 'tip' => 'uzun', 'etiket' => 'Açıklama', 'satir' => 3, 'max' => 600];
    }
    return $alanlar;
}

/** Paragraf listesi: her satır bir paragraf (sitede ayrı <p>). Kayıtta dizi olarak kalır. */
function km_paragraflar(string $yol, string $etiket = 'Paragraflar', bool $zorunlu = false): array
{
    return ['yol' => $yol, 'tip' => 'liste_metin', 'uzun' => true, 'etiket' => $etiket, 'oge' => 'Paragraf', 'max' => 2000, 'max_oge' => 12, 'min' => $zorunlu ? 1 : 0,
            'zorunlu' => $zorunlu, 'ipucu' => 'Her kutu sitede ayrı bir paragraf olur. Tutamaçtan sürükleyerek sıralayın.'];
}

/**
 * SEO bölümü: Google önizlemesi, SEO başlığı, açıklama, odak kelime, puan.
 * Boş başlıkta sayfa başlığı, boş açıklamada sayfa metni kullanılır (app/veri.php › seo_baslik).
 */
function km_seo_bolumu(string $onek = 'seo'): array
{
    $ek = trim(str_replace('%s', '', (string) (Content::load('site', 'tr')['seo']['sablon'] ?? '%s')));
    return [
        'baslik'  => 'Arama Motoru Görünümü (SEO)',
        'ikon'    => 'fi-search',
        'nerede'  => 'Google arama sonuçlarında ve bağlantı paylaşıldığında görünür; sayfada görünmez.',
        'alanlar' => [
            ['tip' => 'seo_analiz', 'etiket' => 'Google önizlemesi'],
            ['yol' => "$onek.baslik", 'tip' => 'metin', 'etiket' => 'SEO başlığı (isteğe bağlı)', 'seo_rol' => 'baslik', 'sayac' => max(30, 60 - mb_strlen($ek) - 1), 'max' => 100,
             'ipucu' => 'Boş bırakılırsa sayfa başlığı kullanılır.' . ($ek !== '' ? " Sonuna otomatik olarak “ {$ek}” eklenir." : ''), 'anahtarlar' => 'seo meta title'],
            ['yol' => "$onek.aciklama", 'tip' => 'uzun', 'etiket' => 'Meta açıklama', 'seo_rol' => 'aciklama', 'satir' => 3, 'sayac' => 155, 'max' => 320,
             'ipucu' => 'Arama sonucunda başlığın altında görünen metin; 120–155 karakter idealdir. Boşsa sayfanın kısa metni kullanılır.', 'anahtarlar' => 'seo meta description'],
            ['yol' => "$onek.odak", 'tip' => 'metin', 'ortak' => true, 'etiket' => 'Odak anahtar kelime (isteğe bağlı)', 'seo_rol' => 'odak', 'max' => 80, 'yer_tutucu' => 'ör. zeytinyağı makinesi',
             'ipucu' => 'Yalnız SEO puanı için kullanılır; arama motoruna gönderilmez.', 'anahtarlar' => 'seo anahtar kelime keyword'],
            ['tip' => 'seo_analiz', 'parca' => 'puan', 'etiket' => 'SEO puanı'],
        ],
    ];
}

/** Ürün kimliğinden (dekantor …) urunler.json'daki sırası; yoksa null. */
function km_urun_sirasi(string $key): ?int
{
    foreach (array_values(icerik_oku('urunler')['urunler'] ?? []) as $i => $u) {
        if (($u['key'] ?? '') === $key) {
            return $i;
        }
    }
    return null;
}
