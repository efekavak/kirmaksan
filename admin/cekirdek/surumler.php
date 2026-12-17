<?php
declare(strict_types=1);

/**
 * Geçmiş — düzenleme ekranının eski hâlleri, farkları ve geri dönüş.
 *
 * Kaynak: icerik_yaz()'ın her kayıttan önce aldığı dosya kopyaları (storage/surumler/{dil}/{dosya}/
 * Ymd-His-xxxx.json, dosya başına son SURUM_SAKLA). Bir dosya birden çok ekranda düzenlendiği
 * için (site.json, hizmet-detay.json) geçmiş EKRANIN alanlarıyla süzülür: yalnız bu ekrandaki
 * bir alanı değiştiren kayıtlar listelenir; geri dönüş de yalnız bu ekranın alanlarını eski
 * hâline getirir. Sayfa adresleri (slug) geri alınmaz: eski adres yönlendirmesiyle çakışırdı.
 * Geri dönüş de icerik_yaz'dan geçtiği için kendisi de geçmişe eklenir (geri alınabilir).
 *
 * Kayıt düzeyinde ekran (blog yazısı) 'gecmis_kayit' verir: dosyadaki kaydı bulan ve yerine
 * koyan iki işlev — ['bul' => fn(array $dosya): ?array, 'koy' => fn(array $dosya, array $kayit): array].
 */

/** Ekranın geri alınabilir alanları: [['dosya', 'yol', 'etiket', 'tip'], …]. */
function gecmis_alanlari(array $sema): array
{
    $liste = [];
    foreach (sema_tum_bolumler($sema) as $b) {
        foreach ($b['alanlar'] as $a) {
            if (in_array($a['tip'], ['bilgi', 'seo_analiz', 'slug'], true)) {
                continue;
            }
            $liste[] = ['dosya' => alan_dosyasi($a, $b, $sema), 'yol' => (string) $a['yol'], 'etiket' => (string) $a['etiket'], 'tip' => $a['tip']];
            if (!empty($a['alt'])) {   // görselin açıklaması ayrı yolda
                $liste[] = ['dosya' => alan_dosyasi($a, $b, $sema), 'yol' => (string) $a['alt'], 'etiket' => $a['etiket'] . ' (açıklama)', 'tip' => 'metin'];
            }
        }
    }
    return $liste;
}

/** Dosyanın kopyaları, eskiden yeniye: [['anahtar' => 'Ymd-His', 'veri' => array], …]. */
function surum_listesi(string $dosya, string $dil): array
{
    $liste = [];
    foreach (glob(surum_dizini($dosya, $dil) . '/*.json') ?: [] as $yol) {
        $veri = json_decode((string) file_get_contents($yol), true);
        if (is_array($veri)) {
            $liste[basename($yol)] = ['anahtar' => substr(basename($yol), 0, 15), 'veri' => $veri];
        }
    }
    ksort($liste);
    return array_values($liste);
}

/** Karşılaştırılacak izdüşüm: kayıt düzeyindeyse kayıt, değilse ekran alanlarının değerleri. */
function gecmis_izdusum(array $sema, string $dosya, array $veri): mixed
{
    if (isset($sema['gecmis_kayit'])) {
        $k = ($sema['gecmis_kayit']['bul'])($veri);
        return $k === null ? null : array_diff_key($k, ['slug' => 1]);
    }
    $d = [];
    foreach (gecmis_alanlari($sema) as $a) {
        if ($a['dosya'] === $dosya) {
            $d[$a['yol']] = yol_al($veri, $a['yol']);
        }
    }
    return $d;
}

/**
 * Ekranın geçmişi, yeniden eskiye: [['anahtar' => 'Ymd-His', 'zaman' => ts, 'hal' => [dosya => [dil => veri]]], …].
 * Her satır o andaki kayıttan ÖNCEKİ hâldir; yalnız bu ekranın alanlarını değiştiren kayıtlar gelir.
 */
function ekran_gecmisi(array $sema): array
{
    $dosyalar = isset($sema['gecmis_kayit']) ? [$sema['dosya']] : array_values(array_unique(array_column(gecmis_alanlari($sema), 'dosya')));
    $surumler = [];
    $anlar    = [];
    foreach ($dosyalar as $d) {
        foreach (MK_LANGS as $dil) {
            $surumler[$d][$dil] = surum_listesi($d, $dil);
            foreach ($surumler[$d][$dil] as $s) {
                $anlar[$s['anahtar']] = true;
            }
        }
    }
    $anlar = array_keys($anlar);
    sort($anlar);

    // Bir andan hemen önceki hâl: o andaki ya da sonraki ilk kopya; yoksa bugünkü dosya
    $hal = static function (string $d, string $dil, string $an) use ($surumler): array {
        foreach ($surumler[$d][$dil] as $s) {
            if ($s['anahtar'] >= $an) {
                return $s['veri'];
            }
        }
        return icerik_oku($d, $dil);
    };

    $gecmis = [];
    foreach ($anlar as $i => $an) {
        $sonra   = $anlar[$i + 1] ?? null;
        $degisti = false;
        $durum   = [];
        foreach ($dosyalar as $d) {
            foreach (MK_LANGS as $dil) { $j = $dil;
                $once  = $hal($d, $dil, $an);
                // Bu kayıttan sonraki hâl: bir sonraki andaki kopya ya da bugünkü dosya
                $sonraH = $sonra === null ? icerik_oku($d, $dil) : $hal($d, $dil, $sonra);
                $io     = gecmis_izdusum($sema, $d, $once);
                $degisti = $degisti || ($io !== null && $io !== gecmis_izdusum($sema, $d, $sonraH));
                $durum[$d][$j] = $once;
            }
        }
        if ($degisti) {
            $ts = DateTime::createFromFormat('Ymd-His', $an);
            $gecmis[] = ['anahtar' => $an, 'zaman' => $ts ? $ts->getTimestamp() : 0, 'hal' => $durum];
        }
    }
    return array_reverse($gecmis);
}

/** Eski hâl ile bugünkü arasında farklı alanlar: [['etiket', 'dil', 'eski', 'yeni'], …]. */
function gecmis_farklari(array $sema, array $hal): array
{
    $farklar = [];
    foreach (array_combine(MK_LANGS, MK_LANGS) as $dil => $j) {
        if (isset($sema['gecmis_kayit'])) {
            $eski  = ($sema['gecmis_kayit']['bul'])($hal[$sema['dosya']][$j]) ?? [];
            $simdi = ($sema['gecmis_kayit']['bul'])(icerik_oku($sema['dosya'], $dil)) ?? [];
            foreach (gecmis_alanlari($sema) as $a) {
                $yol = (string) preg_replace($sema['gecmis_kayit']['onek'] ?? '/^[^.]+\./', '', $a['yol']);   // "3.title" → "title" (projede "projeler.3.ad" → "ad")
                if (yol_al($eski, $yol) !== yol_al($simdi, $yol)) {
                    $farklar[] = ['etiket' => $a['etiket'], 'dil' => $dil, 'eski' => yol_al($eski, $yol), 'yeni' => yol_al($simdi, $yol)];
                }
            }
            if (($eski['durum'] ?? '') !== ($simdi['durum'] ?? '')) {
                $farklar[] = ['etiket' => 'Durum', 'dil' => $dil, 'eski' => ($eski['durum'] ?? '') === 'taslak' ? 'Taslak' : 'Yayında', 'yeni' => ($simdi['durum'] ?? '') === 'taslak' ? 'Taslak' : 'Yayında'];
            }
            continue;
        }
        foreach (gecmis_alanlari($sema) as $a) {
            $e = yol_al($hal[$a['dosya']][$j], $a['yol']);
            $y = yol_al(icerik_oku($a['dosya'], $dil), $a['yol']);
            if ($e !== $y) {
                $farklar[] = ['etiket' => $a['etiket'], 'dil' => $dil, 'eski' => $e, 'yeni' => $y];
            }
        }
    }
    // İki dilde ortak alan (görsel, tarih) iki kez sayılmasın
    $gorulen = [];
    return array_values(array_filter($farklar, static function (array $f) use (&$gorulen): bool {
        $k = $f['etiket'] . '|' . json_encode([$f['eski'], $f['yeni']]);
        if (isset($gorulen[$k])) {
            return false;
        }
        return $gorulen[$k] = true;
    }));
}

/** Farkta gösterilecek kısa metin. */
function gecmis_deger(mixed $v): string
{
    if ($v === null || $v === '' || $v === []) {
        return '(boş)';
    }
    if (is_bool($v)) {
        return $v ? 'Açık' : 'Kapalı';
    }
    if (is_array($v)) {
        return array_is_list($v) ? count($v) . ' öğe' : 'değişti';
    }
    $s = duz(trim((string) preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', (string) $v)), ENT_QUOTES | ENT_HTML5, 'UTF-8'))));   // *vurgu* işaretsiz
    return mb_strlen($s) > 180 ? mb_substr($s, 0, 179) . '…' : $s;
}

/** Ekranı seçilen eski hâle döndürür (yalnız bu ekranın alanları, adres hariç). */
function gecmise_don(array $sema, string $anahtar): bool
{
    foreach (ekran_gecmisi($sema) as $g) {
        if ($g['anahtar'] !== $anahtar) {
            continue;
        }
        if (isset($sema['gecmis_kayit'])) {
            $d   = $sema['dosya'];
            $yaz = false;
            foreach (array_combine(MK_LANGS, MK_LANGS) as $dil => $j) {
                $eski = ($sema['gecmis_kayit']['bul'])($g['hal'][$d][$j]);
                if ($eski !== null) {
                    $yaz = icerik_yaz($d, $dil, ($sema['gecmis_kayit']['koy'])(icerik_oku($d, $dil), $eski)) || $yaz;
                }
            }
            return $yaz;
        }
        $yeni = [];
        foreach (gecmis_alanlari($sema) as $a) {
            foreach (array_combine(MK_LANGS, MK_LANGS) as $dil => $j) {
                $yeni[$a['dosya']][$j] ??= icerik_oku($a['dosya'], $dil);
                $deger = yol_al($g['hal'][$a['dosya']][$j], $a['yol']);
                if ($deger === null) {
                    yol_sil($yeni[$a['dosya']][$j], $a['yol']);
                } else {
                    yol_koy($yeni[$a['dosya']][$j], $a['yol'], $deger);
                }
            }
        }
        $yaz = false;
        foreach ($yeni as $d => $diller) {
            foreach ($diller as $dil => $veri) {
                $yaz = icerik_yaz($d, $dil, $veri) || $yaz;
            }
        }
        return $yaz;
    }
    throw new RuntimeException('Bu eski hâl artık saklanmıyor (yalnız son ' . SURUM_SAKLA . ' kayıt tutulur).');
}

/** Noktalı yoldaki anahtarı kaldırır (eski hâlde hiç olmayan alan). */
function yol_sil(array &$veri, string $yol): void
{
    $parcalar = yol_parcalari($yol);
    $son      = array_pop($parcalar);
    $ref      = &$veri;
    foreach ($parcalar as $p) {
        if (!isset($ref[$p]) || !is_array($ref[$p])) {
            return;
        }
        $ref = &$ref[$p];
    }
    unset($ref[$son]);
}

/** ?history=1: POST geri dönüşü işler, yoksa listeyi çizer. $geri: düzenleme ekranının adresi. */
function gecmis_ekrani(array $sema, string $geri): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        if (!oturum_jeton_gecerli(is_string($_POST['jeton'] ?? null) ? $_POST['jeton'] : null)) {
            bildirim('olumsuz', 'Oturum süreniz dolduğu için işlem yapılmadı; lütfen tekrar deneyin.');
            panel_yonlendir();
        }
        try {
            $yazildi = gecmise_don($sema, (string) ($_POST['an'] ?? ''));
            otokayit_sil_ekran($geri);
            bildirim('olumlu', $yazildi ? 'Eski hâle dönüldü; değişiklikler sitede yayında. Bu dönüş de geçmişe eklendi, isterseniz geri alabilirsiniz.'
                                        : 'Seçilen hâl bugünküyle aynı; bir şey değişmedi.');
            panel_yonlendir($geri);
        } catch (RuntimeException $h) {
            bildirim('olumsuz', $h->getMessage());
            panel_yonlendir();
        }
    }

    // Bugünküyle aynı hâle dönmenin anlamı yok: yalnız farkı olan satırlar
    $gecmis = [];
    foreach (ekran_gecmisi($sema) as $g) {
        $g['farklar'] = gecmis_farklari($sema, $g['hal']);
        if ($g['farklar'] !== []) {
            $gecmis[] = $g;
        }
    }
    echo '<p class="pf__ipucu pgecmis__not">Her kayıttan önce bu ekranın hâli saklanır (son ' . SURUM_SAKLA . ' kayıt). Bir hâle döndüğünüzde yalnız bu ekrandaki alanlar değişir; '
        . 'sayfa adresi değişmez. Dönüş de geçmişe eklenir, yani geri alınabilir.</p>';
    if ($gecmis === []) {
        panel_parca('bos', ['bosIkon' => 'fi-clock', 'bosBaslik' => 'Henüz geçmiş yok',
                            'bosMetin' => 'Bu ekranda kaydettiğiniz her değişiklikten önceki hâl burada listelenir.']);
        return;
    }
    echo '<div class="psatirlar pgecmis">';
    foreach ($gecmis as $i => $g) {
        $farklar = $g['farklar'];
        echo '<details class="pgecmis__oge"' . ($i === 0 ? ' open' : '') . '><summary class="pgecmis__ozet">'
            . '<span class="psatir__govde"><span class="psatir__baslik">' . e(tr_date(date('Y-m-d', $g['zaman'])) . ' ' . date('H:i', $g['zaman'])) . ' kaydından önceki hâl</span>'
            . '<span class="psatir__alt">' . count($farklar) . ' alan bugünkünden farklı'
            . (($kim = islem_kaydeden($g['anahtar'])) !== null ? ' · o kaydı yapan: ' . e($kim) : '') . '</span></span>'
            . '<span class="pkart__ok" aria-hidden="true">' . ikon_html('fi-angle-small-down') . '</span></summary><div class="pgecmis__govde">';
        echo '<table class="pgecmis__tablo"><thead><tr><th>Alan</th><th>O zamanki</th><th>Şimdiki</th></tr></thead><tbody>';
        foreach ($farklar as $f) {
            echo '<tr><th scope="row">' . e($f['etiket']) . ($f['dil'] !== 'tr' ? ' <span class="prozet">' . e(MK_DIL_ADLARI[$f['dil']] ?? $f['dil']) . '</span>' : '') . '</th>'
                . '<td>' . e(gecmis_deger($f['eski'])) . '</td><td>' . e(gecmis_deger($f['yeni'])) . '</td></tr>';
        }
        echo '</tbody></table>';
        echo '<form method="post" class="pgecmis__eylem"><input type="hidden" name="jeton" value="' . e(oturum_jeton()) . '">'
            . '<input type="hidden" name="an" value="' . e($g['anahtar']) . '">'
            . '<button type="submit" class="pbtn pbtn--ikincil pbtn--kucuk" data-iki-asamali="Emin misiniz? Tekrar tıklayın"><span>Bu hâle geri dön</span></button></form>';
        echo '</div></details>';
    }
    echo '</div>';
}

/** Geçmişe dönüldükten sonra ekranın otomatik taslağı eskir: düzenleme ekranının adresiyle silinir. */
function otokayit_sil_ekran(string $adres): void
{
    $eski = $_GET;
    parse_str((string) parse_url($adres, PHP_URL_QUERY), $_GET);
    otokayit_sil();
    $_GET = $eski;
}

/** Düzenleme ekranındaki "Geçmiş" bağlantısı (Yayınla kutusunda / Kaydet'in yanında). */
function gecmis_baglantisi(): string
{
    $q = array_diff_key($_GET, ['autosave' => 1]);
    $q['history'] = 1;
    return '?' . http_build_query($q);
}
