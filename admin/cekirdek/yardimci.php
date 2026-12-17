<?php
declare(strict_types=1);

/**
 * Panel yardımcıları — yapılandırma okuma, rota çözümü, bildirim.
 *
 * Sitenin kendi yardımcıları (e, url, asset, partial) app/helpers.php'den
 * geliyor; burada yalnızca panele ait olanlar var.
 */

/** Panel yapılandırması — noktalı yol ile derin okuma: pcfg('kilit.sure') */
function pcfg(?string $yol = null): mixed
{
    static $veri = null;
    if ($veri === null) {
        $veri = require MK_ROOT . '/app/panel/panel.php';
    }
    if ($yol === null) {
        return $veri;
    }

    $node = $veri;
    foreach (explode('.', $yol) as $parca) {
        if (!is_array($node) || !array_key_exists($parca, $node)) {
            return null;
        }
        $node = $node[$parca];
    }

    return $node;
}

/** Panel adresi: panel_url() → /admin/ · panel_url('blog') → /admin/blog */
function panel_url(string $kod = ''): string
{
    return BASE_PATH . '/admin/' . ($kod === '' ? '' : $kod);
}

/**
 * Adresten modül kodu.
 * /admin/ kökü ilk modüle düşüyor; kodun kendisi config'ten okunuyor ki
 * ilk modül yeniden adlandırıldığında burada bir string kalmasın.
 */
function panel_rota(): string
{
    $yol = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
    /* '//x' protokolsüz URL sanılıp parse_url null döndürebiliyor; ham yolun
       sorgu dizesinden arındırılmışı yedek. */
    if (!is_string($yol)) {
        $yol = explode('?', (string) ($_SERVER['REQUEST_URI'] ?? '/'), 2)[0];
    }

    $kok = BASE_PATH . '/admin';

    /* Önek GERÇEKTEN tutuyor mu diye bakılıyor: eskiden ofset körlemesine
       uygulanıyordu ve '//maivirtualoffice/admin/blog' gibi bir yolda substr
       sınır dışına düşüp sessizce kök modülü açıyordu. */
    if (!str_starts_with($yol, $kok)) {
        return '';   // panel_modul() null döner → 404
    }

    $kalan = trim(substr($yol, strlen($kok)), '/');

    return $kalan === '' ? panel_kok_kodu() : $kalan;
}

/** İlk (varsayılan) modülün kodu — sıralanmış listenin başı. */
function panel_kok_kodu(): string
{
    $moduller = panel_moduller();

    return $moduller === [] ? '' : (string) array_key_first($moduller);
}

/** Açık modüller, grup içi sıraya göre. Kapalı modül listeye hiç girmiyor. */
function panel_moduller(): array
{
    static $liste = null;
    if ($liste === null) {
        $liste = array_filter(pcfg('moduller') ?? [], static fn(array $m): bool => !empty($m['acik']));
        uasort($liste, static fn(array $a, array $b): int => $a['sira'] <=> $b['sira']);
    }

    return $liste;
}

/** Modül tanımı — kapalı ya da tanımsızsa null (router sayfayı açmıyor). */
function panel_modul(string $kod): ?array
{
    return panel_moduller()[$kod] ?? null;
}

/** Sidebar'da hangi satır işaretli. Kök adres ilk modülü işaretliyor. */
function panel_aktif(string $kod): bool
{
    $rota = panel_rota();
    return $rota === $kod || (string) (panel_modul($rota)['ust'] ?? '') === $kod;   // menüde olmayan ekran üst bölümünü işaretler
}

/** Ad ve soyadın baş harfleri — avatar rozetinde kullanılıyor. */
function panel_bas_harf(string $ad): string
{
    $parcalar = preg_split('/\s+/u', trim($ad)) ?: [];
    $harf = '';
    foreach (array_slice($parcalar, 0, 2) as $p) {
        if ($p !== '') {
            $harf .= mb_strtoupper(mb_substr($p, 0, 1, 'UTF-8'), 'UTF-8');
        }
    }

    return $harf === '' ? '?' : $harf;
}

/**
 * Panel parçası basar — admin/parca/ altından.
 *
 * Sitenin partial() fonksiyonu includes/ dizinine sabitlenmiş; panel
 * bileşenleri oraya taşınmıyor (biri pazarlama sayfalarının, diğeri panelin
 * dili). İkon kaydı ORTAK olduğu için o yine partial('ikon') ile geliyor.
 * Değişken adları __ önekli: extract() çağıranın değişkenini ezmesin.
 */
function panel_parca(string $__parca, array $__vars = []): void
{
    extract($__vars, EXTR_SKIP);
    require dirname(__DIR__) . '/parca/' . basename($__parca) . '.php';
}

/**
 * Tek seferlik bildirim yazar — kabuk bir sonraki istekte basıp siliyor.
 * $eylem: bildirimin yanında tek düğme (ör. silmeden sonra "Geri al"):
 * ['etiket' => …, 'url' => POST adresi, 'alanlar' => [ad => değer]] — jetonla gönderilir.
 */
function bildirim(string $tur, string $metin, ?array $eylem = null): void
{
    $_SESSION['panel_bildirim'] = ['tur' => $tur, 'metin' => $metin, 'eylem' => $eylem];
    if ($tur === 'olumlu' && function_exists('islem_ekle')) {   // başarılı işlem, aynı özetle işlem kaydına (islem.php)
        islem_ekle($metin);
    }
}

/** Bildirimi okuyup siler. */
function bildirim_al(): ?array
{
    $b = $_SESSION['panel_bildirim'] ?? null;
    unset($_SESSION['panel_bildirim']);

    return is_array($b) ? $b : null;
}

/**
 * Panel ekranları her zaman Türkçe kayıt üzerinden açılır; çeviriler (AR, GR) alan başına, her metin alanının üstündeki
 * TR · AR · GR seçimiyle düzenlenir (alanlar.php › dil_secimi_ciz). Ekran düzeyinde dil geçişi yoktur.
 */
define('PANEL_DILLER', MK_LANGS);

function panel_dil(): string
{
    return 'tr';
}
