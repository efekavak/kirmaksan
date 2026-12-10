<?php
declare(strict_types=1);

/** HTML kaçışı — şablonlarda her değişken bundan geçer. */
function e(?string $metin): string
{
    return htmlspecialchars((string) $metin, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Site içi adres: uzantısız, sonda / yok. */
function url(string $yol = '/'): string
{
    $yol = trim($yol, '/');
    return BASE_PATH . '/' . $yol;
}

/** Statik dosya: dosya damgalı (önbellek kırma). */
function asset(string $yol): string
{
    $yol   = ltrim($yol, '/');
    $dosya = KM_ROOT . '/' . $yol;
    return BASE_PATH . '/' . $yol . (is_file($dosya) ? '?v=' . filemtime($dosya) : '');
}

/** Mutlak adres; alan adı belli değilse boş döner (canonical, og:url, şema basılmaz). */
function mutlak(string $yol = '/'): string
{
    return KM_ORIGIN === '' ? '' : KM_ORIGIN . '/' . trim($yol, '/');
}

/** includes/ altındaki bileşeni kendi değişkenleriyle basar. */
function partial(string $__parca, array $__degiskenler = []): void
{
    extract($__degiskenler, EXTR_SKIP);
    include KM_ROOT . '/includes/' . $__parca . '.php';
}

/** pages/ altındaki sayfayı basar. */
function render(string $__sayfa, array $__degiskenler = []): void
{
    extract($__degiskenler, EXTR_SKIP);
    include KM_ROOT . '/pages/' . $__sayfa . '.php';
}

/** Görsel etiketi: boyutu dosyadan okunur; öncelikli değilse tembel yükleme. */
function gorsel(string $yol, string $alt, bool $oncelikli = false, string $sinif = '', string $sizes = ''): string
{
    $boyut = @getimagesize(KM_ROOT . '/' . ltrim($yol, '/')) ?: [0, 0];
    return sprintf(
        '<img src="%s" alt="%s" width="%d" height="%d"%s%s%s>',
        e(asset($yol)),
        e($alt),
        $boyut[0],
        $boyut[1],
        $oncelikli ? ' fetchpriority="high"' : ' loading="lazy" decoding="async"',
        $sizes !== '' ? ' sizes="' . e($sizes) . '"' : '',
        $sinif !== '' ? ' class="' . e($sinif) . '"' : ''
    );
}

/** tel: bağlantısı (+90 biçiminde). */
function tel_href(string $telefon): string
{
    return 'tel:+90' . ltrim(preg_replace('/\D/', '', $telefon), '0');
}

/** WhatsApp bağlantısı. */
function wa_href(string $telefon): string
{
    return 'https://wa.me/90' . ltrim(preg_replace('/\D/', '', $telefon), '0');
}

/** Geçerli sayfa mı (menüde aria-current için). Alt sayfalarda üst bölüm de etkin sayılır. */
function etkin(string $yol): bool
{
    $yol = trim($yol, '/');
    return KM_YOL === $yol || ($yol !== '' && str_starts_with(KM_YOL, $yol . '/'));
}
