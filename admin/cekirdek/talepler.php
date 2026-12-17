<?php
declare(strict_types=1);

/**
 * Talepler — teklif formunun storage/teklifler.jsonl'e yazdığı kayıtlar (app/form.php).
 *
 * Form dosyaya yalnız EKLER. Okundu bilgisi ayrı dosyada (storage/talep-durum.json)
 * tutulur ki panel ile form aynı dosyaya aynı anda yazmasın. Silinen talep
 * kalıcı olarak kaybolmaz: storage/talep-cop.jsonl'e taşınır.
 */

const TALEP_DURUM = MK_ROOT . '/storage/talep-durum.json';
const TALEP_COP   = MK_ROOT . '/storage/talep-cop.jsonl';

function talep_kimligi(array $t): string
{
    return substr(hash('sha256', ($t['time'] ?? '') . '|' . ($t['name'] ?? '') . '|' . ($t['phone'] ?? '')), 0, 16);
}

/** Tüm talepler, yeniden eskiye. Bozuk satır atlanır. */
function talepler_oku(): array
{
    if (!is_file(MK_FORM_LOG)) {
        return [];
    }
    $liste = [];
    foreach (file(MK_FORM_LOG, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $satir) {
        $t = json_decode($satir, true);
        if (is_array($t) && isset($t['ad'])) {   // panel öncesi biçim (2026-11-10'a kadar): Türkçe anahtarlar
            $t = ['name' => $t['ad'], 'phone' => $t['telefon'] ?? '', 'email' => $t['eposta'] ?? '', 'service' => $t['hizmet'] ?? '',
                  'message' => $t['mesaj'] ?? '', 'time' => $t['zaman'] ?? '', 'page' => '', 'lang' => 'tr'];
        }
        if (is_array($t)) {
            $t['id'] = talep_kimligi($t);
            $liste[] = $t;
        }
    }
    return array_reverse($liste);
}

function talep_durumlari(): array
{
    $d = is_file(TALEP_DURUM) ? json_decode((string) file_get_contents(TALEP_DURUM), true) : null;
    return is_array($d) ? $d + ['okunan' => []] : ['okunan' => []];
}

function talep_durum_yaz(array $d): void
{
    if (@file_put_contents(TALEP_DURUM, json_encode($d, JSON_UNESCAPED_UNICODE), LOCK_EX) === false) {
        throw new RuntimeException('Mesaj durumu kaydedilemedi: storage/ klasörünün yazma izni olmalı.');
    }
    @chmod(TALEP_DURUM, 0666);
}

function talep_okundu_mu(string $id, ?array $durum = null): bool
{
    return isset(($durum ?? talep_durumlari())['okunan'][$id]);
}

function talep_okunmamis_sayisi(): int
{
    static $sayi = null;
    if ($sayi === null) {
        $durum = talep_durumlari();
        $sayi  = count(array_filter(talepler_oku(), static fn(array $t): bool => !isset($durum['okunan'][$t['id']])));
    }
    return $sayi;
}

function talep_okundu_isaretle(string $id, bool $okundu): void
{
    $d = talep_durumlari();
    if ($okundu) {
        $d['okunan'][$id] = time();
    } else {
        unset($d['okunan'][$id]);
    }
    talep_durum_yaz($d);
}

/** Talebi listeden çıkarır, çöp dosyasına taşır. */
function talep_sil(string $id): bool
{
    $fp = @fopen(MK_FORM_LOG, 'c+');
    if ($fp === false) {
        throw new RuntimeException('Mesaj dosyası açılamadı.');
    }
    flock($fp, LOCK_EX);
    $satirlar = preg_split('/\R/', (string) stream_get_contents($fp), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $kalan    = [];
    $silinen  = null;
    foreach ($satirlar as $satir) {
        $t = json_decode($satir, true);
        if ($silinen === null && is_array($t) && talep_kimligi($t) === $id) {
            // Çöpte silinme zamanıyla durur (Site Ayarları › Çöp Kutusu: 30 gün sonra kendiliğinden silinir)
            $silinen = (string) json_encode($t + ['_silindi' => time()], JSON_UNESCAPED_UNICODE);
            continue;
        }
        $kalan[] = $satir;
    }
    if ($silinen !== null) {
        @file_put_contents(TALEP_COP, $silinen . PHP_EOL, FILE_APPEND | LOCK_EX);
        @chmod(TALEP_COP, 0666);
        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, $kalan ? implode(PHP_EOL, $kalan) . PHP_EOL : '');
        fflush($fp);
    }
    flock($fp, LOCK_UN);
    fclose($fp);

    if ($silinen !== null) {
        $d = talep_durumlari();
        unset($d['okunan'][$id]);
        talep_durum_yaz($d);
    }
    return $silinen !== null;
}

/* ── Çöp kutusu (Site Ayarları › Çöp Kutusu) ───────────────────────────── */

/** Çöpteki talepler, son silinen önce. 30 günü geçenler atılır; silinme zamanı olmayan eski kayıtlar kalır. */
function talep_cop_oku(): array
{
    if (!is_file(TALEP_COP)) {
        return [];
    }
    $liste = [];
    $kalan = [];
    foreach (file(TALEP_COP, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $satir) {
        $t = json_decode($satir, true);
        if (!is_array($t) || (isset($t['_silindi']) && (int) $t['_silindi'] < time() - COP_OMRU)) {
            continue;
        }
        $kalan[] = $satir;
        $liste[] = $t + ['id' => talep_kimligi($t)];
    }
    if (count($kalan) !== count(file(TALEP_COP, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [])) {
        @file_put_contents(TALEP_COP, $kalan ? implode(PHP_EOL, $kalan) . PHP_EOL : '', LOCK_EX);
    }
    return array_reverse($liste);
}

/** Talebi çöpten çıkarır; $geri true ise talepler dosyasına zaman sırasındaki yerine koyar. Talebin adını döner. */
function talep_copten_cikar(string $id, bool $geri): ?string
{
    $bulunan = null;
    $kalan   = [];
    foreach (is_file(TALEP_COP) ? (file(TALEP_COP, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: []) : [] as $satir) {
        $t = json_decode($satir, true);
        if ($bulunan === null && is_array($t) && talep_kimligi($t) === $id) {
            $bulunan = $t;
            continue;
        }
        $kalan[] = $satir;
    }
    if ($bulunan === null) {
        return null;
    }
    if ($geri) {
        unset($bulunan['_silindi']);
        $fp = @fopen(MK_FORM_LOG, 'c+');
        if ($fp === false) {
            throw new RuntimeException('Mesaj dosyası açılamadı.');
        }
        flock($fp, LOCK_EX);
        $satirlar   = preg_split('/\R/', (string) stream_get_contents($fp), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $satirlar[] = (string) json_encode($bulunan, JSON_UNESCAPED_UNICODE);
        usort($satirlar, static fn(string $a, string $b): int => strcmp((string) (json_decode($a, true)['time'] ?? ''), (string) (json_decode($b, true)['time'] ?? '')));
        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, implode(PHP_EOL, $satirlar) . PHP_EOL);
        fflush($fp);
        flock($fp, LOCK_UN);
        fclose($fp);
        @chmod(MK_FORM_LOG, 0666);
    }
    if (@file_put_contents(TALEP_COP, $kalan ? implode(PHP_EOL, $kalan) . PHP_EOL : '', LOCK_EX) === false) {
        throw new RuntimeException('Çöp kutusu güncellenemedi.');
    }
    return (string) ($bulunan['name'] ?? '');
}

