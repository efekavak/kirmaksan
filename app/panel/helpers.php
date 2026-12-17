<?php
declare(strict_types=1);

require_once __DIR__ . '/ortak.php';   // site ile ortak: önizleme, 404 kaydı, görsel varyantları

/** Aktif dil (router tarafından set edilir). */
function current_lang(): string
{
    return $GLOBALS['MK_LANG'] ?? MK_DEFAULT_LANG;
}

/** HTML kaçışı — şablonlarda her değişken bundan geçer. */
function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Site adresi (panelden siteye bağlantılar). Sitenin biçimi: sonda / yok (/hakkimizda), AR /ar/…, GR /gr/… (adresler Türkçe).
 * Dosya adresleri (sitemap.xml, robots.txt) ve #/? ekleri olduğu gibi korunur.
 */
function url(string $path = '/', ?string $lang = null): string
{
    [$yolu, $ek] = array_pad(preg_split('~(?=[?#])~', $path, 2) ?: [''], 2, '');
    $yolu = trim($yolu, '/');
    $dil  = $lang ?? current_lang();
    if ($dil !== 'tr' && in_array($dil, MK_LANGS, true)) {
        $yolu = trim($dil . '/' . $yolu, '/');
    }
    return BASE_PATH . '/' . $yolu . $ek;
}

/** Statik dosya yolu — dosya damgalı (cache-busting). */
function asset(string $path): string
{
    $path = ltrim($path, '/');
    $file = MK_ROOT . '/' . $path;
    $v    = is_file($file) ? '?v=' . filemtime($file) : '';
    return BASE_PATH . '/' . $path . $v;
}

/**
 * Mutlak URL (canonical, OG, sitemap, schema için).
 * BASE_PATH kasıtlı olarak çıkarılır: yerelde alt dizinde çalışsak da
 * yayımlanan adresler her zaman alan adının kökünden verilir.
 */
function abs_url(string $path = '/', ?string $lang = null): string
{
    $local = url($path, $lang);
    if (BASE_PATH !== '' && str_starts_with($local, BASE_PATH)) {
        $local = substr($local, strlen(BASE_PATH));
    }
    return MK_ORIGIN . ($local === '' ? '/' : $local);
}


/** Vurgu işaretlerini atar — başlık bir nitelikte (title, aria-label) kullanılacaksa. */
function duz(?string $metin): string
{
    return str_replace('*', '', (string) $metin);
}

/**
 * Bileşen çağrısı: partial('button', ['label' => 'Teklif Al'])
 * Parametre adları $__ önekli: aksi hâlde extract(EXTR_SKIP) aynı adlı
 * değişkeni (ör. 'name') atlar ve bileşen yanlış değeri görür.
 */
/** Panelin parçası: önce admin/parca (panelin kendi ikon seti burada — sitenin includes/ikon.php'si başka bir settir). */
function partial(string $__partial, array $__vars = []): void
{
    extract($__vars, EXTR_SKIP);
    $__panel = MK_ROOT . '/admin/parca/' . basename($__partial) . '.php';
    require is_file($__panel) ? $__panel : MK_ROOT . '/includes/' . basename($__partial) . '.php';
}

/* ==========================================================================
   Panel ile ortak yardımcılar (2026-10-14, maivirtualoffice'ten uyarlandı).
   ========================================================================== */

/**
 * Sitede görünen sayfa başlığı: Site Ayarları › Site Kimliği › Başlık şablonu ("%s | Marka").
 * Sayfanın SEO başlığı %s yerine geçer; boşsa site adı.
 */
function site_basligi(string $baslik): string
{
    $site   = Content::load('site');
    $baslik = trim($baslik);
    $sablon = (string) ($site['seo']['sablon'] ?? '%s');
    if ($baslik === '') {
        return (string) ($site['seo']['baslik'] ?? '');
    }
    return str_contains($sablon, '%s') ? str_replace('%s', $baslik, $sablon) : $baslik;
}




/** Panelde önizleme adresi (varsayılan orta boy); görsel yoksa ''. */
function gorsel_onizleme(string $taban, int $tercih = 960): string
{
    foreach (array_unique([$tercih, 960, 1440, 480, 2000]) as $w) {
        if (($yol = gorsel_varyant($taban, $w)) !== null) {
            return asset($yol);
        }
    }
    return '';
}
