<?php
declare(strict_types=1);

/**
 * Görsel yükleme — panelin tek upload noktası (admin/upload ucu ve Medya ekranı kullanır).
 *
 * Kabul: JPG, PNG, WEBP · en fazla 8 MB · en az 200 x 200 px. Tür uzantıya değil dosyanın içeriğine (finfo)
 * göre belirlenir. SVG kabul edilmez (betik taşıyabilir). GD ile yeniden kodlanır: EXIF/üstveri atılır, yön
 * düzeltilir ve SİTENİN srcset VARYANTLARI üretilir (480/960/1440/2000 — kaynaktan büyük olanlar atlanır):
 * assets/img/yuklemeler/<ad>-<rastgele>-<genişlik>.<webp|jpg>. Sunucunun GD'sinde WebP varsa webp/82, yoksa
 * JPEG/84 (XAMPP'taki GD'de WebP yok; site ikisini de okur — app/ortak.php › gorsel_varyant).
 * Dönen değer içerikte saklanan yoldur: "assets/img/yuklemeler/<ad>-<rastgele>-1440.<webp|jpg>" (app/panel/ortak.php).
 */

const YUKLEME_DIZINI     = 'assets/img/yuklemeler';
const YUKLEME_MAX        = 8 * 1024 * 1024;
const YUKLEME_GENISLIKLER = [480, 960, 1440, 2000];
const WEBP_KALITE        = 82;

/** Sunucu görseli WebP olarak yazabiliyor mu (GD derlemesine bağlı). */
function webp_destegi(): bool
{
    return function_exists('imagewebp') && !empty(gd_info()['WebP Support']);
}

function gorsel_yukle(mixed $f): string
{
    if (!is_array($f) || !isset($f['error']) || is_array($f['error'])) {
        throw new RuntimeException('Dosya alınamadı. Lütfen tekrar seçin.');
    }
    if (in_array($f['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || (int) $f['size'] > YUKLEME_MAX) {
        throw new RuntimeException('Dosya 8 MB’tan büyük. Daha küçük bir görsel seçin.');
    }
    if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) {
        throw new RuntimeException('Yükleme tamamlanamadı. Lütfen tekrar deneyin.');
    }

    $mime   = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $uzanti = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if ($uzanti === null) {
        throw new RuntimeException('Yalnız JPG, PNG veya WEBP görsel yüklenebilir.');
    }
    if ($uzanti === 'webp' && !function_exists('imagecreatefromwebp')) {
        throw new RuntimeException('Bu sunucu WEBP görseli işleyemiyor; görseli JPG ya da PNG olarak yükleyin.');
    }
    $olcu = @getimagesize($f['tmp_name']);
    if ($olcu === false || $olcu[0] < 200 || $olcu[1] < 200) {
        throw new RuntimeException('Görsel okunamadı ya da çok küçük (en az 200 x 200 piksel olmalı).');
    }

    $dizin = MK_ROOT . '/' . YUKLEME_DIZINI;
    if (!is_dir($dizin) && !@mkdir($dizin, 0777, true) && !is_dir($dizin)) {
        throw new RuntimeException('Görsel klasörü oluşturulamadı. Sunucuda assets/img klasörünün yazma izni olmalı.');
    }
    if (!is_writable($dizin)) {
        throw new RuntimeException('Görsel klasörüne yazılamıyor. Sunucuda assets/img/yuklemeler klasörünün yazma izni olmalı.');
    }
    $ad = mb_substr(slug_uret(pathinfo((string) $f['name'], PATHINFO_FILENAME)) ?: 'gorsel', 0, 48) . '-' . bin2hex(random_bytes(3));
    gorsel_varyantlari_uret($f['tmp_name'], $dizin . '/' . $ad, $uzanti);
    return yukleme_yolu(YUKLEME_DIZINI . '/' . $ad);
}

/** Kaynaktan varyantları yazar: $hedefTaban-<genişlik>.<webp|jpg>. Saydam PNG, JPEG'de beyaz zemine oturur. */
function gorsel_varyantlari_uret(string $kaynak, string $hedefTaban, string $uzanti): void
{
    $resim = match ($uzanti) {
        'jpg'  => @imagecreatefromjpeg($kaynak),
        'png'  => @imagecreatefrompng($kaynak),
        'webp' => @imagecreatefromwebp($kaynak),
    };
    if ($resim === false) {
        throw new RuntimeException('Görsel açılamadı; dosya bozuk olabilir.');
    }

    // Telefon fotoğraflarında yön EXIF'te durur; üstveri atılınca görsel yan dönmesin.
    if ($uzanti === 'jpg' && function_exists('exif_read_data')) {
        $yon = (int) (@exif_read_data($kaynak)['Orientation'] ?? 1);
        $aci = [3 => 180, 6 => -90, 8 => 90][$yon] ?? 0;
        if ($aci !== 0 && ($donmus = imagerotate($resim, $aci, 0)) !== false) {
            imagedestroy($resim);
            $resim = $donmus;
        }
    }

    $g      = imagesx($resim);
    $y      = imagesy($resim);
    $webp   = webp_destegi();
    $cikti  = $webp ? 'webp' : 'jpg';
    // Kaynaktan büyük varyant üretilmez (büyütme bulanıklaştırır); en küçüğü her zaman var.
    $genislikler = array_values(array_filter(YUKLEME_GENISLIKLER, static fn(int $w): bool => $w <= $g)) ?: [YUKLEME_GENISLIKLER[0]];
    $yazilan = [];
    try {
        foreach ($genislikler as $w) {
            $yeniG = min($w, $g);
            $yeniY = (int) round($y * $yeniG / $g);
            $tuval = imagecreatetruecolor($yeniG, $yeniY);
            if ($webp) {
                imagealphablending($tuval, false);
                imagesavealpha($tuval, true);
                imagefill($tuval, 0, 0, imagecolorallocatealpha($tuval, 0, 0, 0, 127));
            } else {
                imagefill($tuval, 0, 0, imagecolorallocate($tuval, 255, 255, 255));
            }
            imagecopyresampled($tuval, $resim, 0, 0, 0, 0, $yeniG, $yeniY, $g, $y);
            $hedef = "$hedefTaban-$w.$cikti";
            $tamam = $webp ? imagewebp($tuval, $hedef, WEBP_KALITE) : imagejpeg($tuval, $hedef, 84);
            imagedestroy($tuval);
            if (!$tamam) {
                throw new RuntimeException('Görsel kaydedilemedi.');
            }
            @chmod($hedef, 0666);
            $yazilan[] = $hedef;
        }
    } catch (RuntimeException $h) {
        foreach ($yazilan as $d) {
            @unlink($d);
        }
        throw $h;
    } finally {
        imagedestroy($resim);
    }
}

/** Taban yolun diskteki dosyaları (tam yol): panelden yüklenenin varyantları ya da koddan gelen tek dosya. */
function gorsel_dosyalari(string $yol): array
{
    $kok = yukleme_koku($yol);
    if ($kok === null) {
        return is_file(MK_ROOT . '/' . $yol) ? [MK_ROOT . '/' . $yol] : [];
    }
    return glob(MK_ROOT . '/' . $kok . '-{480,960,1440,2000}.{webp,jpg}', GLOB_BRACE) ?: [];
}

/** Koddan gelen site görselleri (assets/img kökü, tek dosya, salt okunur): yol => değişme zamanı. */
function kod_gorselleri(): array
{
    $liste = [];
    foreach (glob(MK_ROOT . '/assets/img/*.{webp,jpg,jpeg,png}', GLOB_BRACE) ?: [] as $f) {
        $liste[substr($f, strlen(MK_ROOT . '/'))] = (int) filemtime($f);
    }
    return $liste;
}

/* ── Medya kütüphanesi ─────────────────────────────────────────────────── */

/** Kütüphanedeki alt metinler: ['yol' => ['alt' => …]] — içerikteki alanlardan bağımsız, dosyaya ait. */
const MEDYA_BILGI = MK_CONTENT . '/medya.json';
/** Kaldırılan dosyalar silinmez, buraya taşınır (geri alınabilir). */
const MEDYA_COP = 'storage/medya-cop';
/** Kullanım yerlerinin paneldeki adları (içerik dosyası → ekran). */
const MEDYA_YER_ADLARI = [
    'site' => 'Site Ayarları', 'home' => 'Ana Sayfa', 'hakkimizda' => 'Hakkımızda', 'urunler' => 'Ürünler', 'servis' => 'Servis',
    'referanslar' => 'Referanslar', 'kariyer' => 'Kariyer', 'iletisim' => 'İletişim', 'blog' => 'Blog yazıları',
    'blog-sayfa' => 'Blog sayfası', 'bulunamadi' => 'Sayfa Bulunamadı',
];

/** @return list<array{yol: string, tur: string, boyut: int, zaman: int, silinebilir: bool}> yeniden eskiye. 'yol' taban yoldur. */
function medya_dosyalari(): array
{
    $liste = [];
    foreach (glob(MK_ROOT . '/assets/img/yuklemeler/*-480.{webp,jpg}', GLOB_BRACE) ?: [] as $f) {
        $taban = yukleme_yolu((string) preg_replace('~-480\.(webp|jpg)$~', '', substr($f, strlen(MK_ROOT . '/'))));
        if (isset($liste[$taban])) {
            continue;
        }
        $liste[$taban] = ['yol' => $taban, 'tur' => 'gorsel', 'boyut' => array_sum(array_map('filesize', gorsel_dosyalari($taban))),
                          'zaman' => (int) filemtime($f), 'silinebilir' => true];
    }
    foreach (kod_gorselleri() as $taban => $zaman) {   // koddan gelen site görselleri: seçilebilir, silinemez
        $liste[$taban] ??= ['yol' => $taban, 'tur' => 'gorsel', 'boyut' => array_sum(array_map('filesize', gorsel_dosyalari($taban))),
                            'zaman' => $zaman, 'silinebilir' => false];
    }
    $liste = array_values($liste);
    usort($liste, static fn(array $a, array $b): int => $b['zaman'] <=> $a['zaman']);
    return $liste;
}

function medya_bilgi(): array
{
    $v = is_file(MEDYA_BILGI) ? json_decode((string) file_get_contents(MEDYA_BILGI), true) : [];
    return is_array($v) ? $v : [];
}

function medya_bilgi_yaz(array $bilgi): void
{
    ksort($bilgi);
    $gecici = MEDYA_BILGI . '.' . bin2hex(random_bytes(4)) . '.tmp';
    if (@file_put_contents($gecici, icerik_kodla($bilgi), LOCK_EX) === false) {
        throw new RuntimeException('Alt metin kaydedilemedi: content/ klasörünün yazma izni olmalı.');
    }
    @chmod($gecici, 0666);
    if (!@rename($gecici, MEDYA_BILGI)) {
        @unlink($gecici);
        throw new RuntimeException('Alt metin kaydedilemedi.');
    }
}

/** Değerin yanındaki açıklama alanının anahtarı (image → image_alt ya da alt), yoksa null. */
function medya_alt_anahtari(array $kap, string|int $anahtar): ?string
{
    foreach (is_string($anahtar) ? [$anahtar . '_alt', 'alt', 'image_alt'] : [] as $ak) {
        if ($ak !== $anahtar && array_key_exists($ak, $kap)) {
            return $ak;
        }
    }
    return null;
}

/** İçerikte (TR) her dosyanın kullanıldığı yerler ve yanındaki açıklamalar: ['yol' => ['yerler' => [dosya => adet], 'altlar' => [...]]] */
function medya_kullanimlari(): array
{
    static $sonuc = null;
    if ($sonuc !== null) {
        return $sonuc;
    }
    $sonuc = [];
    $yuru  = static function (mixed $v, string $dosya) use (&$yuru, &$sonuc): void {
        if (!is_array($v)) {
            return;
        }
        foreach ($v as $k => $x) {
            if (is_string($x) && preg_match(GORSEL_DESENI, $x)) {
                $sonuc[$x]['yerler'][$dosya] = ($sonuc[$x]['yerler'][$dosya] ?? 0) + 1;
                $ak = medya_alt_anahtari($v, $k);
                if ($ak !== null) {
                    $sonuc[$x]['altlar'][] = (string) $v[$ak];
                }
            } else {
                $yuru($x, $dosya);
            }
        }
    };
    foreach (glob(MK_CONTENT . '/tr/*.json') ?: [] as $f) {
        $yuru(json_decode((string) file_get_contents($f), true), basename($f, '.json'));
    }
    return $sonuc;
}

/** Dosya adı sitenin şablonlarında, CSS ya da JS'inde geçiyor mu (logo, varsayılan görsel gibi)? */
function medya_kodda(string $yol): bool
{
    static $metin = null;
    if ($metin === null) {
        $metin = '';
        foreach (['pages/*.php', 'includes/*.php', 'app/*.php', 'assets/css/main.css', 'assets/js/app.js'] as $desen) {
            foreach (glob(MK_ROOT . '/' . $desen) ?: [] as $f) {
                $metin .= (string) file_get_contents($f);
            }
        }
    }
    return str_contains($metin, basename($yol));
}

/** Kütüphane kartlarının verisi: dosya + alt metin + kullanım. */
function medya_ozetleri(): array
{
    $bilgi = medya_bilgi();
    $kul   = medya_kullanimlari();
    $liste = [];
    foreach (medya_dosyalari() as $d) {
        $k      = $kul[$d['yol']] ?? [];
        $altlar = array_map(static fn($a): string => trim((string) $a), $k['altlar'] ?? []);
        $icAlt  = current(array_filter($altlar, static fn(string $a): bool => $a !== '')) ?: '';
        $alt    = trim((string) ($bilgi[$d['yol']]['alt'] ?? '')) ?: $icAlt;
        $sayi   = array_sum($k['yerler'] ?? []);
        $kodda  = medya_kodda($d['yol']);
        $liste[] = $d + [
            'alt' => $alt, 'yerler' => $k['yerler'] ?? [], 'sayi' => $sayi, 'kodda' => $kodda,
            'kullanilmiyor' => $sayi === 0 && !$kodda,
            // Yalnız sitede kullanılan görselin eksik alt metni sayılır (dekoratif kullanım: alt alanı olmayan yer)
            'alt_eksik' => $sayi > 0 && $altlar !== [] && ($alt === '' || in_array('', $altlar, true)),
        ];
    }
    return $liste;
}

/** Alt metni içerikte bu dosyanın açıklaması BOŞ olan kullanımlarına yazar (yalnız TR). Yazılan yer sayısını döner. */
function medya_alt_yay(string $yol, string $alt): int
{
    $toplam = 0;
    foreach (glob(MK_CONTENT . '/tr/*.json') ?: [] as $f) {
        $ad  = basename($f, '.json');
        $n   = 0;
        $yaz = static function (array $v) use (&$yaz, $yol, $alt, &$n): array {
            foreach ($v as $k => $x) {
                if (is_array($x)) {
                    $v[$k] = $yaz($x);
                } elseif ($x === $yol && ($ak = medya_alt_anahtari($v, $k)) !== null && trim((string) $v[$ak]) === '') {
                    $v[$ak] = $alt;
                    $n++;
                }
            }
            return $v;
        };
        $yeni = $yaz(icerik_oku($ad, 'tr'));
        if ($n > 0) {
            icerik_yaz($ad, 'tr', $yeni);
            $toplam += $n;
        }
    }
    return $toplam;
}

/** Kullanılmayan yüklenmiş görseli kütüphaneden kaldırır: silmez, varyantlarıyla storage/medya-cop/<zaman>-<ad>/ altına taşır. */
function medya_cope_tasi(array $d): void
{
    $dizin = MK_ROOT . '/' . MEDYA_COP . '/' . date('Ymd-His') . '-' . basename($d['yol']);
    if (!is_dir($dizin) && !@mkdir($dizin, 0777, true) && !is_dir($dizin)) {
        throw new RuntimeException('Çöp klasörü oluşturulamadı: storage/ klasörünün yazma izni olmalı.');
    }
    foreach (gorsel_dosyalari($d['yol']) as $f) {
        if (!@rename($f, $dizin . '/' . basename($f))) {
            throw new RuntimeException('Dosya kaldırılamadı.');
        }
    }
    $bilgi = medya_bilgi();
    if (isset($bilgi[$d['yol']])) {
        unset($bilgi[$d['yol']]);
        medya_bilgi_yaz($bilgi);
    }
}

/* ── Çöp kutusu (Site Ayarları › Çöp Kutusu) ───────────────────────────── */

/** Çöpteki görseller (storage/medya-cop/Ymd-His-<ad>/ klasörleri), son silinen önce. 30 günü geçenler kalıcı silinir. */
function medya_cop_oku(): array
{
    $liste = [];
    foreach (glob(MK_ROOT . '/' . MEDYA_COP . '/*', GLOB_ONLYDIR) ?: [] as $yol) {
        $ad    = basename($yol);
        $an    = DateTime::createFromFormat('Ymd-His', substr($ad, 0, 15));
        $zaman = $an ? $an->getTimestamp() : (int) filemtime($yol);
        $dosyalar = glob($yol . '/*') ?: [];
        if ($zaman < time() - COP_OMRU) {
            array_map('unlink', $dosyalar);
            @rmdir($yol);
            continue;
        }
        $liste[] = ['id' => $ad, 'ad' => $an ? substr($ad, 16) : $ad, 'silindi' => $zaman, 'boyut' => array_sum(array_map('filesize', $dosyalar))];
    }
    usort($liste, static fn(array $a, array $b): int => $b['silindi'] <=> $a['silindi']);
    return $liste;
}

/** Çöpteki görseli yuklemeler/'e geri koyar ya da kalıcı siler; görselin adını döner. */
function medya_copten_cikar(string $id, bool $geri): ?string
{
    $id  = basename($id);
    $yol = MK_ROOT . '/' . MEDYA_COP . '/' . $id;
    if ($id === '' || !is_dir($yol)) {
        return null;
    }
    $ad       = preg_match('/^\d{8}-\d{6}-/', $id) ? substr($id, 16) : $id;
    $dosyalar = glob($yol . '/*') ?: [];
    if (!$geri) {
        array_map('unlink', $dosyalar);
        if (!@rmdir($yol)) {
            throw new RuntimeException('Dosya silinemedi.');
        }
        return $ad;
    }
    $dizin = MK_ROOT . '/' . YUKLEME_DIZINI;
    foreach ($dosyalar as $f) {
        if (!@rename($f, $dizin . '/' . basename($f))) {
            throw new RuntimeException('Dosya geri konamadı: assets/img klasörünün yazma izni olmalı.');
        }
    }
    @rmdir($yol);
    return $ad;
}
