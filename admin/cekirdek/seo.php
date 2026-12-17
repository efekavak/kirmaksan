<?php
declare(strict_types=1);

/**
 * SEO — sayfa puanlaması, tüm sayfaların SEO listesi ve yönlendirmeler.
 *
 * PUAN KURALLARI JS'TE BİREBİR AYNIDIR (assets/js/panel-icerik.js → seoPuani): düzenleme
 * ekranında yazarken canlı, SEO ekranındaki listede sunucuda hesaplanır. Bir kural
 * değişirse ikisi birlikte değişir.
 *
 * Yönlendirmeler content/yonlendirmeler.json'da durur; sitenin index.php'si sayfayı
 * çözmeden önce bu listeye bakar (301 kalıcı / 302 geçici).
 */

const YONLENDIRME_DOSYASI = MK_CONTENT . '/yonlendirmeler.json';

/* ── Puanlama ──────────────────────────────────────────────────────────── */

/** Karşılaştırma için sadeleştirir: Türkçe küçük harf, aksansız, vurgu yıldızsız. */
function seo_sade(string $s): string
{
    $s = strtr(str_replace('*', '', $s), ['I' => 'ı', 'İ' => 'i']);
    $s = mb_strtolower($s, 'UTF-8');
    return strtr($s, ['ı' => 'i', 'ş' => 's', 'ğ' => 'g', 'ü' => 'u', 'ö' => 'o', 'ç' => 'c', 'â' => 'a', 'î' => 'i', 'û' => 'u']);
}

function seo_slug(string $s): string
{
    return trim((string) preg_replace('/[^a-z0-9]+/', '-', seo_sade($s)), '-');
}

/**
 * @param array $g odak, baslik, aciklama, adres, h1, metin, alt_toplam, alt_bos, diger (diğer sayfaların başlıkları)
 * @return array{puan: int, durum: string, kontroller: list<array{durum: string, metin: string}>}
 */
function seo_puani(array $g): array
{
    $odak     = trim(seo_sade((string) ($g['odak'] ?? '')));
    $baslik   = trim((string) ($g['baslik'] ?? ''));
    $aciklama = trim((string) ($g['aciklama'] ?? ''));
    $metin    = (string) ($g['metin'] ?? '');
    $b        = mb_strlen($baslik);
    $a        = mb_strlen($aciklama);
    $k        = [];

    $k[] = $odak === ''
        ? ['kotu', 'Odak anahtar kelime girilmedi. Sayfanın Google’da hangi aramada çıkmasını istediğinizi yazın.']
        : ['iyi', 'Odak anahtar kelime belirlendi.'];

    $k[] = match (true) {
        $b === 0 => ['kotu', 'Google başlığı boş.'],
        $b < 30  => ['orta', "Google başlığı kısa ($b karakter); 50–60 karakter idealdir."],
        $b <= 60 => ['iyi', "Google başlığının uzunluğu uygun ($b karakter)."],
        $b <= 70 => ['orta', "Google başlığı biraz uzun ($b karakter); sonu kesilebilir."],
        default  => ['kotu', "Google başlığı çok uzun ($b karakter); Google kısaltarak gösterir."],
    };

    $k[] = match (true) {
        $a === 0  => ['kotu', 'Google açıklaması boş.'],
        $a < 70   => ['kotu', "Google açıklaması çok kısa ($a karakter); 120–155 karakter idealdir."],
        $a < 120  => ['orta', "Google açıklaması kısa ($a karakter); 120–155 karakter idealdir."],
        $a <= 155 => ['iyi', "Google açıklamasının uzunluğu uygun ($a karakter)."],
        $a <= 175 => ['orta', "Google açıklaması biraz uzun ($a karakter); sonu kesilebilir."],
        default   => ['kotu', "Google açıklaması çok uzun ($a karakter)."],
    };

    if ($odak !== '') {
        $k[] = str_contains(seo_sade($baslik), $odak)
            ? ['iyi', 'Odak kelime Google başlığında geçiyor.']
            : ['kotu', 'Odak kelime Google başlığında geçmiyor.'];
        $k[] = str_contains(seo_sade($aciklama), $odak)
            ? ['iyi', 'Odak kelime Google açıklamasında geçiyor.']
            : ['orta', 'Odak kelime Google açıklamasında geçmiyor.'];

        $adres = trim((string) ($g['adres'] ?? ''), '/');
        if ($adres !== '') {
            $k[] = str_contains(seo_sade($adres), seo_slug($odak))
                ? ['iyi', 'Odak kelime sayfa adresinde geçiyor.']
                : ['orta', 'Odak kelime sayfa adresinde geçmiyor.'];
        }
        if (trim((string) ($g['h1'] ?? '')) !== '') {
            $k[] = str_contains(seo_sade((string) $g['h1']), $odak)
                ? ['iyi', 'Odak kelime sayfanın ana başlığında geçiyor.']
                : ['orta', 'Odak kelime sayfanın ana başlığında geçmiyor.'];
        }
        $n   = substr_count(seo_sade($metin), $odak);
        $k[] = match (true) {
            $n >= 2 => ['iyi', "Odak kelime sayfa metninde $n kez geçiyor."],
            $n === 1 => ['orta', 'Odak kelime sayfa metninde yalnız bir kez geçiyor.'],
            default => ['kotu', 'Odak kelime sayfa metninde hiç geçmiyor.'],
        };
    }

    $kelime = count(preg_split('/\s+/u', trim(str_replace('*', '', $metin)), -1, PREG_SPLIT_NO_EMPTY) ?: []);
    $k[] = match (true) {
        $kelime >= 300 => ['iyi', "Sayfada $kelime kelime metin var."],
        $kelime >= 150 => ['orta', "Sayfa metni kısa ($kelime kelime); 300 kelime ve üzeri Google için daha güçlüdür."],
        default        => ['kotu', "Sayfa metni çok kısa ($kelime kelime)."],
    };

    $toplam = (int) ($g['alt_toplam'] ?? 0);
    $bos    = (int) ($g['alt_bos'] ?? 0);
    if ($toplam > 0) {
        $k[] = $bos === 0 ? ['iyi', 'Tüm görsellerin açıklaması yazılmış.'] : ['orta', "$bos görselin açıklaması boş."];
    }

    if ($baslik !== '') {
        $digerleri = array_map(static fn($t): string => trim(seo_sade((string) $t)), $g['diger'] ?? []);
        $k[] = in_array(trim(seo_sade($baslik)), $digerleri, true)
            ? ['kotu', 'Bu Google başlığı başka bir sayfada da kullanılıyor.']
            : ['iyi', 'Google başlığı sitede tek.'];
    }

    $deger = ['iyi' => 1.0, 'orta' => 0.5, 'kotu' => 0.0];
    $puan  = (int) round(array_sum(array_map(static fn(array $x): float => $deger[$x[0]], $k)) / count($k) * 100);
    return [
        'puan'       => $puan,
        'durum'      => $puan >= 80 ? 'iyi' : ($puan >= 50 ? 'orta' : 'kotu'),
        'kontroller' => array_map(static fn(array $x): array => ['durum' => $x[0], 'metin' => $x[1]], $k),
    ];
}

/* ── Şemadan SEO girdisi ───────────────────────────────────────────────── */

/** Şemanın SEO bölümünün anahtarı (içinde SEO analiz kutusu olan bölüm). */
function sema_seo_bolumu(array $sema): ?string
{
    foreach ($sema['bolumler'] as $anahtar => $b) {
        foreach ($b['alanlar'] as $a) {
            if ($a['tip'] === 'seo_analiz') {
                return (string) $anahtar;
            }
        }
    }
    return null;
}

/** Sayfa metnini, görsel açıklamalarını toplar (SEO rolündeki alanlar hariç). */
function seo_topla(array $a, array $kap, array &$metin, array &$g): void
{
    // Blog yazısının metni hem sayfa metni hem açıklama yedeğidir; *_yedek rollü alanlar (H1, sayfa başı metni) sayfada görünür
    if (in_array($a['tip'], ['bilgi', 'seo_analiz'], true) || (isset($a['seo_rol']) && $a['tip'] !== 'zengin' && !str_ends_with($a['seo_rol'], '_yedek'))) {
        return;
    }
    $v = yol_al($kap, $a['yol']);
    switch ($a['tip']) {
        case 'zengin':
        case 'paragraflar':
            $metin[] = yazi_metni(['icerik' => paragraf_html($v)]);
            break;
        case 'metin':
        case 'uzun':
            if (is_scalar($v)) {
                $metin[] = (string) $v;
            }
            break;
        case 'liste_metin':
            foreach ((array) $v as $p) {
                if (is_scalar($p)) {
                    $metin[] = (string) $p;
                }
            }
            break;
        case 'gorsel':
            if (!empty($a['alt'])) {
                $g['alt_toplam']++;
                if (trim((string) yol_al($kap, $a['alt'], '')) === '') {
                    $g['alt_bos']++;
                }
            }
            break;
        case 'liste':
            foreach ((array) $v as $oge) {
                if (is_array($oge)) {
                    foreach ($a['alanlar'] as $alt) {
                        seo_topla($alt, $oge, $metin, $g);
                    }
                }
            }
            break;
    }
}

/**
 * Şemanın ve verisinin SEO girdisi. 'adlar' formdaki canlı alanların adlarıdır —
 * JS yazarken bunları okur; olmayanı sunucunun hesapladığı değerle doldurur.
 */
function sema_seo_girdisi(array $sema, array $veriTr): array
{
    $g = ['odak' => '', 'baslik' => '', 'aciklama' => '', 'adres' => (string) ($sema['site'] ?? '/'), 'h1' => '',
          'metin' => '', 'alt_toplam' => 0, 'alt_bos' => 0, 'adlar' => []];
    $metin = [];
    $disi  = $sema['seo_disi'] ?? [];

    foreach (sema_tum_bolumler($sema) as $anahtar => $b) {
        foreach ($b['alanlar'] as $a) {
            if (in_array($a['tip'], ['bilgi', 'seo_analiz'], true)) {
                continue;
            }
            $d  = alan_dosyasi($a, $b, $sema);
            $v  = $veriTr[$d] ?? [];
            $ad = alan_adi('f[' . $d . ']', $a['yol']);
            if (isset($a['seo_rol'])) {
                $g[$a['seo_rol']]           = $a['tip'] === 'zengin' ? yazi_ozet(['icerik' => (string) yol_al($v, $a['yol'], '')], 155) : (string) yol_al($v, $a['yol'], '');
                $g['adlar'][$a['seo_rol']] = $ad;
            }
            if (!empty($a['h1'])) {
                $g['h1']          = (string) yol_al($v, $a['yol'], '');
                $g['adlar']['h1'] = $ad;
                // İki tonlu başlık: sitede H1 = başlık + soluk kısmı (yol + '2', ör. hero.baslik2) ya da h1_devam alanı (el yazısı vurgu)
                $devam = in_array($a['yol'] . '2', array_column($b['alanlar'], 'yol'), true) ? $a['yol'] . '2' : null;
                foreach ($b['alanlar'] as $k) {
                    if (!empty($k['h1_devam'])) {
                        $devam = $k['yol'];
                    }
                }
                if ($devam !== null) {
                    $g['h1']            = trim($g['h1'] . ' ' . yol_al($v, $devam, ''));
                    $g['adlar']['h1_2'] = alan_adi('f[' . $d . ']', $devam);
                }
            }
            if ($a['tip'] === 'slug') {   // kaydın adresi: /<kapsam>/<slug>
                $g['adres']          = '/' . (($a['kapsam'] ?? '') === '' ? '' : $a['kapsam'] . '/') . trim((string) yol_al($v, $a['yol'], ''), '/');
                $g['adlar']['adres'] = $ad;
            }
            if (!in_array($anahtar, $disi, true)) {
                seo_topla($a, $v, $metin, $g);
            }
        }
    }
    if (!empty($sema['seo_h1'])) {
        [$d, $yol] = $sema['seo_h1'];
        $g['h1'] = (string) yol_al($veriTr[$d] ?? icerik_oku($d), $yol, '');
    }
    // Sitede görünen hâli (head.php ile aynı): boş SEO başlığı yerine yedeği (blog: yazının başlığı), sonra şablon;
    // boş açıklama yerine yedeği (blog: metnin ilk cümleleri), o da yoksa site varsayılanı
    $ham         = trim($g['baslik']) !== '' ? $g['baslik'] : (string) ($g['baslik_yedek'] ?? '');
    $g['sablonsuz'] = !empty($sema['seo_sablonsuz']);
    $g['baslik']    = $g['sablonsuz'] ? duz($ham) : site_basligi($ham);   // ana sayfa: başlık olduğu gibi
    if (trim($g['aciklama']) === '') {
        $yedek         = trim((string) ($g['aciklama_yedek'] ?? ''));
        $g['aciklama'] = $yedek !== '' ? $yedek : (string) (Content::load('site')['seo']['varsayilan_aciklama'] ?? '');
    }
    $g['metin'] = implode(' ', $metin);
    /* Sayfada basılan ama bu ekranın alanı olmayan ilgili içerik (Hizmetlerimiz'deki hizmet satırları,
       SSS'deki sorular, blog listesindeki başlıklar): şemanın 'seo_ek_metin'i. Kelime ve odak sayımı sitedeki
       hâli ölçsün diye eklenir; JS (panel-icerik.js › seoGuncelle) aynı eki 'ek_metin'den okur. */
    $g['ek_metin'] = trim((string) ($sema['seo_ek_metin'] ?? ''));
    if ($g['ek_metin'] !== '') {
        $g['metin'] = trim($g['metin'] . ' ' . $g['ek_metin']);
    }
    return $g;
}

/**
 * SEO'su olan her sayfa: Sayfa İçerikleri ızgarasındaki sayfalar ve ürünler. Her kayıtta puan hesaplı (Türkçe metin).
 */
function seo_sayfalari(): array
{
    static $liste = null;
    if ($liste !== null) {
        return $liste;
    }
    $liste = [];
    $ekle  = static function (string $id, string $ad, string $tur, array $sema, string $url) use (&$liste): void {
        if (sema_seo_bolumu($sema) === null) {
            return;
        }
        $veri = [];
        foreach (sema_dosyalari($sema) as $d) {
            $veri[$d] = icerik_oku($d, 'tr');
        }
        $girdi = sema_seo_girdisi($sema, $veri);
        // İçeriği olmadığı için Google'a kapalı sayfa (yazısız blog, görselsiz galeri) puanlanmaz;
        // içerik girildiği an listeye ve site haritasına girer.
        if (!in_array(rtrim($girdi['adres'], '/') ?: '/', site_haritasi_adresleri(), true)) {
            return;
        }
        $liste[] = ['id' => $id, 'ad' => $ad, 'tur' => $tur, 'sema' => $sema, 'girdi' => $girdi, 'url' => $url];
    };

    // Sayfa İçerikleri ızgarası: bağlı liste kutuları (url) kendi ekranında, SEO'suz ekran (404, kapanış bandı) atlanır.
    foreach (panel_sekmeleri(panel_modul('pages')) as $s => $t) {
        if (!empty($t['url']) || empty($t['sema'])) {
            continue;
        }
        $ad = $t['ad'] === 'Başlık & SEO' ? (string) ($t['grup'] ?? $t['ad']) : (string) $t['ad'];
        $ekle("sayfa:$s", $ad, 'Sayfa', sema_yukle($t['sema'], $t['arg'] ?? []), panel_url('pages') . '?section=' . rawurlencode((string) $s) . '#b-seo');
    }
    foreach (panel_sekmeleri(panel_modul('products')) as $s => $t) {
        if (!empty($t['taslak'])) {   // taslaktaki ürünün sayfası yok
            continue;
        }
        $ekle("urun:$s", $t['ad'], 'Ürün', sema_yukle('urun', $t['arg']),
              panel_url('products') . '?section=' . rawurlencode((string) $s) . '#b-seo');
    }

    foreach ($liste as $i => $o) {
        $liste[$i]['girdi']['diger'] = seo_diger_basliklar($o['girdi']['adres'], $liste);
        $liste[$i]['sonuc']          = seo_puani($liste[$i]['girdi']);
    }
    return $liste;
}

/**
 * Sitede yayında olan kayıtların sayfada görünen metni — şemaların 'seo_ek_metin'i için (kelime ve odak sayımı sitedeki hâli ölçsün).
 * $tur: sss (genel sorular) · blog (yayındaki yazılar) · hizmetler (kart adları ve özetleri) · sektorler (gruplar, sektörler, notlar).
 */
function seo_liste_metni(string $tur, string $grup = ''): string
{
    $parca = [];
    if ($tur === 'sss') {
        foreach (Content::load('sss')['sorular'] ?? [] as $q) {
            array_push($parca, $q['soru'] ?? '', $q['cevap'] ?? '');
        }
    } elseif ($tur === 'blog') {
        foreach (Content::load('blog') as $y) {
            if (is_array($y) && yazi_durumu($y) === 'yayinda') {
                array_push($parca, $y['title'] ?? '', yazi_hazirla($y)['ozet']);
            }
        }
    } elseif ($tur === 'hizmetler') {
        foreach (Content::load('services')['hizmetler'] ?? [] as $h) {
            array_push($parca, $h['ad'] ?? '', $h['ozet'] ?? '');
        }
    } elseif ($tur === 'ortak') {   // sayfada basılan ortak bölümler: $grup = 'ofisler,iletisim,sss' gibi
        $o = Content::load('ortak');
        foreach (array_filter(explode(',', $grup)) as $b) {
            if ($b === 'ofisler') {
                array_push($parca, $o['ofisler']['baslik'] ?? '', $o['ofisler']['baslik2'] ?? '', $o['ofisler']['metin'] ?? '');
                foreach ($o['ofisler']['ofisler'] ?? [] as $of) {
                    array_push($parca, $of['ad'] ?? '', $o['ofisler']['turler'][$of['tur'] ?? '']['ad'] ?? '', $o['ofisler']['turler'][$of['tur'] ?? '']['metin'] ?? '');
                }
            } elseif (in_array($b, ['iletisim', 'sss'], true)) {
                array_push($parca, $o[$b]['baslik'] ?? '', $o[$b]['baslik2'] ?? '', $o[$b]['metin'] ?? '');
            }
        }
    } elseif ($tur === 'sektorler') {
        foreach (Content::load('ortak')['sektorler']['gruplar'] ?? [] as $g) {
            $parca[] = $g['ad'] ?? '';
            foreach ($g['liste'] ?? [] as $sk) {
                array_push($parca, $sk['ad'] ?? '', $sk['not'] ?? '');
            }
        }
    }
    return trim((string) preg_replace('/\s+/u', ' ', implode(' ', array_filter(array_map('strval', $parca)))));
}

/**
 * Site haritasındaki Türkçe adresler (sitedeki biçim, sonda / yok): sabit sayfalar + yayındaki ürünler + blog yazıları;
 * "Google'da gösterme" işaretli sayfalar ve içeriği olmayan sayfalar düşer. Sitenin /sitemap.xml'i aynı kuralı
 * app/veri.php › ag_site_haritasi()'nde uygular (İngilizce karşılıklarıyla).
 */
function site_haritasi_adresleri(): array
{
    $gizli    = array_keys(array_filter(Content::load('site')['seo']['sayfalar'] ?? [], static fn($a): bool => is_array($a) && !empty($a['noindex'])));
    $bos      = [
        'blog'             => array_filter(icerik_oku('blog'), static fn($y): bool => is_array($y) && yazi_durumu($y) === 'yayinda') === [],
    ];
    $adresler = [];
    foreach (array_keys((require MK_ROOT . '/app/panel/routes.php')['tr']) as $slug) {
        if (empty($bos[$slug])) {
            $adresler[] = $slug === '' ? '/' : '/' . $slug;
        }
    }
    foreach (Content::load('blog') as $y) {
        if (is_array($y) && yazi_durumu($y) === 'yayinda' && empty($y['noindex'])) {
            $adresler[] = '/blog/' . $y['slug'];
        }
    }
    return array_values(array_diff($adresler, $gizli));
}

/** Aynı başlık kontrolü için diğer sayfaların Google başlıkları. */
function seo_diger_basliklar(string $adres, ?array $liste = null): array
{
    $liste ??= seo_sayfalari();
    $digerleri = [];
    foreach ($liste as $o) {
        if ($o['girdi']['adres'] !== $adres && $o['girdi']['baslik'] !== '') {
            $digerleri[] = $o['girdi']['baslik'];
        }
    }
    return $digerleri;
}

/* ── Yönlendirmeler ────────────────────────────────────────────────────── */

function yonlendirmeler(): array
{
    $v = is_file(YONLENDIRME_DOSYASI) ? json_decode((string) file_get_contents(YONLENDIRME_DOSYASI), true) : [];
    return is_array($v) ? array_values($v) : [];
}

function yonlendirmeleri_yaz(array $liste): void
{
    $gecici = YONLENDIRME_DOSYASI . '.' . bin2hex(random_bytes(4)) . '.tmp';
    if (@file_put_contents($gecici, icerik_kodla(array_values($liste)), LOCK_EX) === false) {
        throw new RuntimeException('Yönlendirmeler kaydedilemedi: content/ klasörünün yazma izni olmalı.');
    }
    @chmod($gecici, 0666);
    if (!@rename($gecici, YONLENDIRME_DOSYASI)) {
        @unlink($gecici);
        throw new RuntimeException('Yönlendirmeler kaydedilemedi.');
    }
}

/** Kullanıcının yazdığı adresi yola çevirir: tam site adresi, yerel alt dizin ve sondaki / atılır. */
function adres_normalle(string $a): string
{
    $a = trim($a);
    if ($a === '') {
        return '';
    }
    $a = (string) preg_replace('~^' . preg_quote(MK_ORIGIN, '~') . '~i', '', $a);
    if (preg_match('~^https?://~i', $a)) {
        return $a;   // dış adres — yalnız hedef olarak kabul edilir
    }
    $yol = '/' . trim((string) parse_url($a, PHP_URL_PATH), '/');
    if (BASE_PATH !== '' && str_starts_with($yol . '/', BASE_PATH . '/')) {
        $yol = '/' . trim(substr($yol, strlen(BASE_PATH)), '/');
    }
    return $yol;
}

/** Yönlendirmede kullanılabilir adres mi: site içi yol ya da geçerli dış adres (header'a güvenle yazılır). */
function adres_dogrula(string $adres): void
{
    $dis = (bool) preg_match('~^https?://~i', $adres);
    if ($dis ? filter_var($adres, FILTER_VALIDATE_URL) === false : (!preg_match('#^/[A-Za-z0-9._~%/-]*$#', $adres) || str_contains($adres, '//'))) {
        throw new RuntimeException("$adres geçerli bir adres değil. Sitenin içindeki adresler / ile başlar ve yalnız harf, rakam, tire içerir.");
    }
}

/** Adreste yayında bir sayfa var mı (sabit sayfa, ders)? Yol sondaki / ile de gelebilir. */
function adres_canli_mi(string $yol): bool
{
    $yol = '/' . trim($yol, '/');
    foreach (site_haritasi_adresleri() as $a) {
        if ('/' . trim($a, '/') === $yol) {
            return true;
        }
    }
    return array_key_exists(trim($yol, '/'), (require MK_ROOT . '/app/panel/routes.php')['tr']);
}

/**
 * Yönlendirme ekler. Aynı kaynağın eski kuralı ve yeni hedefi kaynak alan kural (döngü)
 * atılır; eski kaynağa giden kurallar yeni hedefe bağlanır (zincir tek adıma iner).
 */
function yonlendirme_ekle(string $kaynak, string $hedef, int $tip = 301, string $not = ''): void
{
    $kaynak = adres_normalle($kaynak);
    $hedef  = adres_normalle($hedef);
    if ($kaynak === '' || $kaynak === '/' || preg_match('~^https?://~i', $kaynak)) {
        throw new RuntimeException('Eski adres sitenin içinden bir yol olmalı, örn. /eski-sayfa.');
    }
    if ($hedef === '') {
        throw new RuntimeException('Yeni adres boş bırakılamaz.');
    }
    if ($kaynak === $hedef) {
        throw new RuntimeException('Eski ve yeni adres aynı olamaz.');
    }
    adres_dogrula($kaynak);
    adres_dogrula($hedef);

    $liste = array_values(array_filter(yonlendirmeler(), static fn(array $y): bool => $y['kaynak'] !== $kaynak && $y['kaynak'] !== $hedef));
    foreach ($liste as $i => $y) {
        if ($y['hedef'] === $kaynak) {
            $liste[$i]['hedef'] = $hedef;
        }
    }
    $liste[] = ['kaynak' => $kaynak, 'hedef' => $hedef, 'tip' => $tip === 302 ? 302 : 301, 'not' => $not, 'tarih' => date('Y-m-d')];
    yonlendirmeleri_yaz($liste);
    bulunamadi_sil($kaynak);   // artık yönlendiriliyor: bulunamayanlar listesinden düşer
}

/* ── Bulunamayan adresler (404 kaydı: app/helpers.php › bulunamadi_kaydet) ── */

/** Kayıttaki adresler, en son görülen önce. */
function bulunamadilar(): array
{
    $liste = is_file(BULUNAMADI_KAYDI) ? (json_decode((string) file_get_contents(BULUNAMADI_KAYDI), true) ?: []) : [];
    uasort($liste, static fn(array $a, array $b): int => $b['son'] <=> $a['son']);
    return $liste;
}

/** Adresi (ya da $yol null ise hepsini) kayıttan siler. */
function bulunamadi_sil(?string $yol): void
{
    $liste = bulunamadilar();
    if ($yol === null) {
        $liste = [];
    } elseif (!isset($liste[$yol])) {
        return;
    } else {
        unset($liste[$yol]);
    }
    if (@file_put_contents(BULUNAMADI_KAYDI, (string) json_encode($liste, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX) === false && is_file(BULUNAMADI_KAYDI)) {
        throw new RuntimeException('Bulunamayan adres kaydı güncellenemedi: storage/ klasörünün yazma izni olmalı.');
    }
}

function yonlendirme_sil(string $kaynak): bool
{
    $liste = yonlendirmeler();
    $kalan = array_values(array_filter($liste, static fn(array $y): bool => $y['kaynak'] !== $kaynak));
    if (count($kalan) === count($liste)) {
        return false;
    }
    yonlendirmeleri_yaz($kalan);
    return true;
}

/** Sayfa adresi değişince içerikte o adrese giden bütün bağlantılar da güncellenir (TR). */
function baglanti_yeniden_adlandir(string $eski, string $yeni): void
{
    $degistir = static function (mixed $v) use (&$degistir, $eski, $yeni): mixed {
        if (is_array($v)) {
            foreach ($v as $k => $x) {
                $v[$k] = $degistir($x);
            }
            return $v;
        }
        return $v === $eski ? $yeni : $v;
    };
    foreach (glob(MK_CONTENT . '/tr/*.json') ?: [] as $f) {
        $ad  = basename($f, '.json');
        $v   = icerik_oku($ad, 'tr');
        $yen = $degistir($v);
        if ($yen !== $v) {
            icerik_yaz($ad, 'tr', $yen);
        }
    }
    // Sayfa başına SEO ayarı (Google'da gösterme, asıl sayfa) TR adresle anılır: yeni adrese taşınır
    foreach (MK_LANGS as $dil) {
        $site = icerik_oku('site', $dil);
        if (isset($site['seo']['sayfalar'][$eski])) {
            $site['seo']['sayfalar'][$yeni] = $site['seo']['sayfalar'][$eski];
            unset($site['seo']['sayfalar'][$eski]);
            icerik_yaz('site', $dil, $site);
        }
    }
}
