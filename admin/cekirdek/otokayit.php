<?php
declare(strict_types=1);

/**
 * Otomatik taslak — düzenleme ekranı kirlenince tarayıcı formu yazma durduktan birkaç saniye
 * sonra sessizce gönderir (panel-icerik.js › otomatik kayıt, yayin=otokayit). Siteye hiçbir şey
 * yazılmaz: formun ham hâli storage/otokayit'e kullanıcı + ekran + dil başına tek dosya olarak
 * bırakılır. Ekran yeniden açıldığında kayıtlı içerikten farklıysa "Geri yükle / Sil" sorulur;
 * geri yüklenen değerler kaydedilene kadar formda kirli durur. Başarılı kayıtta dosya silinir.
 * Ham form, geri yüklenirken kaydetmedeki şema birleştirmesinden geçer (aynı temizlik).
 */

const OTOKAYIT_OMRU = 7 * 86400;   // bir haftadan eski otomatik taslak unutulur

/** Ekranın kimliği: rota + dil dışındaki adres parametreleri (?section=…, ?post=…, ?new=1). */
function otokayit_ekrani(): string
{
    $q = array_diff_key($_GET, array_flip(['dil', 'otokayit', 'onizle']));
    ksort($q);
    return panel_rota() . '?' . http_build_query($q);
}

function otokayit_yolu(): string
{
    $kullanici = mb_strtolower((string) (oturum_kullanici()['kullanici'] ?? ''), 'UTF-8');
    return MK_ROOT . '/storage/otokayit/' . hash('sha256', $kullanici . '|' . otokayit_ekrani() . '|' . panel_dil()) . '.json';
}

/** @return array{f: array, zaman: int}|null */
function otokayit_oku(): ?array
{
    $yol = otokayit_yolu();
    if (!is_file($yol)) {
        return null;
    }
    if (filemtime($yol) < time() - OTOKAYIT_OMRU) {
        @unlink($yol);
        return null;
    }
    $v = json_decode((string) file_get_contents($yol), true);
    return is_array($v) && is_array($v['f'] ?? null) ? ['f' => $v['f'], 'zaman' => (int) ($v['zaman'] ?? filemtime($yol))] : null;
}

function otokayit_sil(): void
{
    @unlink(otokayit_yolu());
}

/**
 * yayin=otokayit isteğini karşılar ve çıkar (JSON). Diğer isteklerde hiçbir şey yapmaz.
 * Kaydetme akışından ÖNCE çağrılır.
 */
function otokayit_istegi(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || ($_POST['yayin'] ?? '') !== 'otokayit') {
        return;
    }
    while (ob_get_level() > 0) {
        ob_end_clean();   // kabuk sayfayı tampona basıyor
    }
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    if (!oturum_jeton_gecerli(is_string($_POST['jeton'] ?? null) ? $_POST['jeton'] : null)) {
        http_response_code(403);
        echo '{"ok":false}';
        exit;
    }
    $dizin = MK_ROOT . '/storage/otokayit';
    if (!is_dir($dizin)) {
        @mkdir($dizin, 0777, true);
        @chmod($dizin, 0777);
    }
    $yol   = otokayit_yolu();
    $simdi = time();
    $json  = json_encode(['f' => is_array($_POST['f'] ?? null) ? $_POST['f'] : [], 'zaman' => $simdi], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $ok    = $json !== false && strlen($json) < 2_000_000 && @file_put_contents($yol, $json, LOCK_EX) !== false;
    if ($ok) {
        @chmod($yol, 0666);
    }
    http_response_code($ok ? 200 : 500);
    echo json_encode(['ok' => $ok, 'saat' => date('H:i', $simdi)]);
    exit;
}

/** "Kaydedilmemiş değişiklikler bulundu" uyarısı: geri yükle bağlantısı + sil düğmesi (ayrı form). */
function otokayit_uyarisi_ciz(int $zaman): void
{
    $q = $_GET;
    $q['otokayit'] = 'geri';
    echo '<div class="potokayit" role="status">' . ikon_html('fi-clock')
        . '<p><strong>Kaydedilmemiş değişiklikler bulundu.</strong> Bu ekranda ' . e(goreli_zaman($zaman))
        . ' otomatik saklanan, henüz kaydedilmemiş bir hâl var.</p>'
        . '<span class="potokayit__butonlar">'
        . '<a class="pbtn pbtn--birincil pbtn--kucuk" href="?' . e(http_build_query($q)) . '">Geri yükle</a>'
        . '<button type="submit" form="otokayit-sil" class="pbtn pbtn--ikincil pbtn--kucuk">Yok say</button>'
        . '</span></div>'
        . '<form id="otokayit-sil" method="post" hidden><input type="hidden" name="jeton" value="' . e(oturum_jeton()) . '">'
        . '<input type="hidden" name="yayin" value="otokayit-sil"></form>';
}

/** yayin=otokayit-sil: otomatik taslağı atar, aynı ekrana döner. */
function otokayit_sil_istegi(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['yayin'] ?? '') === 'otokayit-sil'
        && oturum_jeton_gecerli(is_string($_POST['jeton'] ?? null) ? $_POST['jeton'] : null)) {
        otokayit_sil();
        panel_yonlendir();
    }
}
