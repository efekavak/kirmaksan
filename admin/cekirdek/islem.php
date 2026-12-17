<?php
declare(strict_types=1);

/**
 * İşlem kaydı — "bunu kim, ne zaman değiştirdi" sorusunun yanıtı (Site Ayarları › İşlem Kaydı).
 *
 * Paneldeki her başarılı işlem zaten kullanıcıya Türkçe bir özetle bildiriliyor; bildirim('olumlu')
 * aynı özeti buraya da yazar (yardimci.php). Satıra kullanıcı, ekran, bu istekte değişen içerik
 * dosyaları (icerik_yaz) ve değişen alanların adları (şema kaydı) eklenir. Girişler ayrıca yazılır.
 * Dosya storage/islem-kaydi.jsonl (depoya girmez); ISLEM_SINIR'ı aşınca son ISLEM_KALAN satır kalır.
 */

const ISLEM_KAYDI = MK_ROOT . '/storage/islem-kaydi.jsonl';
const ISLEM_SINIR = 2_000_000;
const ISLEM_KALAN = 5000;

/** Değişiklik olmayan bildirimler kayda geçmez. */
const ISLEM_ATLA = ['Değişiklik yapılmadığı', 'Seçilen hâl bugünküyle aynı'];

/** Bu istekte yazılan içerik dosyası (icerik_yaz çağırır). */
function islem_dosya(string $dosya, string $dil): void
{
    $GLOBALS['mk_islem']['dosyalar']["$dil/$dosya"] = true;
}

/** Bu istekte değişen alanların panel adları (şema kaydı çağırır). */
function islem_alanlar(array $etiketler): void
{
    foreach ($etiketler as $e) {
        $GLOBALS['mk_islem']['alanlar'][$e] = true;
    }
}

/** Kaydın hangi ekranda yapıldığı: modül › sekme / yazı adı. */
function islem_ekrani(): string
{
    $m  = panel_modul(panel_rota());
    $ad = (string) ($m['ad'] ?? panel_rota());
    $s  = (string) ($_GET['section'] ?? '');
    if ($s !== '' && isset(panel_sekmeleri($m)[$s])) {
        $ad .= ' › ' . panel_sekmeleri($m)[$s]['ad'];
    }
    if (!empty($GLOBALS['mk_islem']['kayit'])) {
        $ad .= ' › ' . $GLOBALS['mk_islem']['kayit'];
    }
    return $ad;
}

/** Kayda satır ekler; $kullanici verilmezse oturumdaki kullanıcı, $ekran verilmezse bulunduğu ekran. */
function islem_ekle(string $ozet, ?array $kullanici = null, ?string $ekran = null): void
{
    foreach (ISLEM_ATLA as $a) {
        if (str_starts_with($ozet, $a)) {
            return;
        }
    }
    $k     = $kullanici ?? oturum_kullanici() ?? [];
    $satir = json_encode([
        'zaman'     => date('c'),
        'kullanici' => (string) ($k['kullanici'] ?? ''),
        'ad'        => (string) ($k['ad'] ?? ''),
        'ekran'     => $ekran ?? islem_ekrani(),
        'ozet'      => $ozet,
        'alanlar'   => array_keys($GLOBALS['mk_islem']['alanlar'] ?? []),
        'dosyalar'  => array_keys($GLOBALS['mk_islem']['dosyalar'] ?? []),
        'adres'     => (string) ($_SERVER['REQUEST_URI'] ?? ''),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $GLOBALS['mk_islem'] = ['kayit' => $GLOBALS['mk_islem']['kayit'] ?? null];
    if ($satir === false) {
        return;
    }
    // Kayıt tutulamaması işlemi durdurmaz (yalnız sunucu günlüğüne düşer)
    if (@file_put_contents(ISLEM_KAYDI, $satir . "\n", FILE_APPEND | LOCK_EX) === false) {
        error_log('[mk] işlem kaydı yazılamadı: ' . ISLEM_KAYDI);
        return;
    }
    @chmod(ISLEM_KAYDI, 0666);
    clearstatcache(true, ISLEM_KAYDI);
    if ((int) @filesize(ISLEM_KAYDI) > ISLEM_SINIR) {
        $satirlar = file(ISLEM_KAYDI, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
        @file_put_contents(ISLEM_KAYDI, implode("\n", array_slice($satirlar, -ISLEM_KALAN)) . "\n", LOCK_EX);
    }
}

/** Kayıttaki satırlar, yeniden eskiye. */
function islem_oku(): array
{
    $liste = [];
    foreach (is_file(ISLEM_KAYDI) ? (file(ISLEM_KAYDI, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: []) : [] as $s) {
        $v = json_decode($s, true);
        if (is_array($v)) {
            $liste[] = $v;
        }
    }
    return array_reverse($liste);
}

/** Geçmiş ekranı için: o saniyede (ya da bir sonrakinde) kayıt yapan kişinin adı. */
function islem_kaydeden(string $anahtar): ?string
{
    static $dizin = null;
    if ($dizin === null) {
        $dizin = [];
        foreach (islem_oku() as $s) {
            if (($s['dosyalar'] ?? []) !== [] && ($ts = strtotime((string) $s['zaman'])) !== false) {
                $dizin[date('Ymd-His', $ts)] ??= (string) ($s['ad'] ?: $s['kullanici']);
            }
        }
    }
    $ts = DateTime::createFromFormat('Ymd-His', $anahtar);
    if ($ts === false) {
        return null;
    }
    return $dizin[$anahtar] ?? $dizin[date('Ymd-His', $ts->getTimestamp() + 1)] ?? null;
}
