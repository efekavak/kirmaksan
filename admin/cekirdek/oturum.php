<?php
declare(strict_types=1);

/**
 * Panel oturumu — giriş, çıkış, CSRF jetonu, kaba kuvvet kilidi.
 *
 * Hesaplar storage/panel-kullanicilar.json'da (admin/cekirdek/kullanicilar.php); dosya yoksa
 * app/panel/panel-hesap.php'deki tek hesap. Parola düz metin durmuyor; password_verify() ile doğrulanıyor.
 */

const PANEL_OTURUM_ADI  = 'mk_panel';
const PANEL_HATIRLA_GUN = 30;

/** Kilit sayacının tutulduğu dosya. Oturumda tutulsaydı çerezi atan sıfırlardı. */
function panel_kilit_dosyasi(): string
{
    return MK_ROOT . '/storage/panel-kilit.json';
}

function oturum_baslat(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    /* Çerez yalnızca /admin altına gidiyor: sitenin geri kalanında panel
       oturum çerezi hiç taşınmıyor. Secure yalnızca HTTPS'te — localhost
       http olduğu için koşullu. */
    $https = ($_SERVER['HTTPS'] ?? '') !== '' && $_SERVER['HTTPS'] !== 'off';

    session_name(PANEL_OTURUM_ADI);
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => BASE_PATH . '/admin/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => $https,
    ]);
    session_start();
}

function oturum_acik(): bool
{
    $o = $_SESSION['panel_kullanici'] ?? null;
    if (empty($o)) {
        return false;
    }
    // Hesap pasifleştirildiyse, şifresi değiştiyse ya da "Oturumları kapat" denildiyse oturum düşer.
    $k = kullanici_bul((string) ($o['kullanici'] ?? ''));
    if ($k === null || empty($k['aktif']) || (int) ($o['surum'] ?? 1) !== (int) ($k['surum'] ?? 1)) {
        $_SESSION = [];
        return false;
    }
    return true;
}

function oturum_kullanici(): ?array
{
    return $_SESSION['panel_kullanici'] ?? null;
}

/* ── CSRF ──────────────────────────────────────────────────────────────── */

function oturum_jeton(): string
{
    if (empty($_SESSION['panel_jeton'])) {
        $_SESSION['panel_jeton'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['panel_jeton'];
}

function oturum_jeton_gecerli(?string $gelen): bool
{
    return is_string($gelen)
        && $gelen !== ''
        && !empty($_SESSION['panel_jeton'])
        && hash_equals($_SESSION['panel_jeton'], $gelen);
}

/* ── Kaba kuvvet kilidi ────────────────────────────────────────────────── */

function panel_kilit_anahtari(): string
{
    return hash('sha256', (string) ($_SERVER['REMOTE_ADDR'] ?? 'bilinmeyen'));
}

/**
 * Kilit dosyasını TEK flock altında oku-değiştir-yaz.
 *
 * Önceden okuma ve yazma ayrı açılışlardaydı: aynı anda gelen istekler aynı
 * sayacı okuyup üstüne yazıyor, 8'lik sınır 15-17 denemeye kadar aşılıyordu.
 * Kilit bcrypt doğrulamasının ETRAFINDA tutulmuyor — 100ms'lik hash tüm
 * girişleri serileştirip kendi başına bir hizmet reddi yüzeyi olurdu.
 *
 * $degistir null ise yalnız okur.
 */
function panel_kilit_islem(?callable $degistir = null): array
{
    $yol = panel_kilit_dosyasi();
    $dir = dirname($yol);
    if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
        error_log('[mk] panel kilit dizini oluşturulamadı: ' . $dir);
        return [];
    }

    $fp = @fopen($yol, 'c+');
    if ($fp === false) {
        error_log('[mk] panel kilit dosyası açılamadı: ' . $yol);
        return [];
    }

    /* Salt okuma paylaşımlı, yazma özel kilit ister. */
    if (!flock($fp, $degistir === null ? LOCK_SH : LOCK_EX)) {
        fclose($fp);
        return [];
    }

    $ham  = stream_get_contents($fp);
    $veri = json_decode((string) $ham, true);
    $veri = is_array($veri) ? $veri : [];

    if ($degistir !== null) {
        $sure  = (int) pcfg('kilit.sure');
        $simdi = time();
        /* Süresi geçmiş kayıtlar temizleniyor: dosya IP başına bir satırla
           sınırsız büyümesin. */
        foreach ($veri as $k => $v) {
            if ($simdi - (int) ($v['son'] ?? 0) >= $sure) {
                unset($veri[$k]);
            }
        }

        $veri = $degistir($veri);

        rewind($fp);
        ftruncate($fp, 0);
        fwrite($fp, json_encode($veri, JSON_UNESCAPED_UNICODE));
        fflush($fp);
    }

    flock($fp, LOCK_UN);
    fclose($fp);

    return $veri;
}

/** Kilitliyse kalan saniye, değilse 0. */
function panel_kilit_kalan(): int
{
    $kayit = panel_kilit_islem()[panel_kilit_anahtari()] ?? null;
    if (!is_array($kayit)) {
        return 0;
    }

    $sinir = (int) pcfg('kilit.deneme');
    $sure  = (int) pcfg('kilit.sure');
    $gecen = time() - (int) ($kayit['son'] ?? 0);

    if ($gecen >= $sure) {
        return 0;
    }

    return (int) ($kayit['sayi'] ?? 0) >= $sinir ? $sure - $gecen : 0;
}

/**
 * Sayacı arttırır ve arttırma SONRASI kalan kilit süresini döndürür.
 * Kontrol ile artış tek kilit altında: iki istek arasına sıkışılamıyor.
 */
function panel_kilit_arttir(): int
{
    $anahtar = panel_kilit_anahtari();
    $sinir   = (int) pcfg('kilit.deneme');
    $sure    = (int) pcfg('kilit.sure');
    $simdi   = time();

    $veri = panel_kilit_islem(static function (array $veri) use ($anahtar, $simdi): array {
        $sayi = (int) ($veri[$anahtar]['sayi'] ?? 0);
        $veri[$anahtar] = ['sayi' => $sayi + 1, 'son' => $simdi];

        return $veri;
    });

    $kayit = $veri[$anahtar] ?? null;

    return is_array($kayit) && (int) $kayit['sayi'] >= $sinir ? $sure : 0;
}

function panel_kilit_sifirla(): void
{
    $anahtar = panel_kilit_anahtari();
    panel_kilit_islem(static function (array $veri) use ($anahtar): array {
        unset($veri[$anahtar]);

        return $veri;
    });
}

/* ── Beni hatırla ──────────────────────────────────────────────────────── */

/**
 * Yalnızca KULLANICI ADI hatırlanıyor, parola değil ve oturum jetonu değil.
 * Amaç, giriş ekranında adı önceden doldurup odağı şifreye taşımak.
 */
function hatirlanan_kullanici(): string
{
    return (string) ($_COOKIE['mk_panel_ad'] ?? '');
}

function hatirlanan_yaz(string $kullanici, bool $hatirla): void
{
    $https = ($_SERVER['HTTPS'] ?? '') !== '' && $_SERVER['HTTPS'] !== 'off';
    setcookie('mk_panel_ad', $hatirla ? $kullanici : '', [
        'expires'  => $hatirla ? time() + PANEL_HATIRLA_GUN * 86400 : time() - 3600,
        'path'     => BASE_PATH . '/admin/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => $https,
    ]);
}

/* ── Giriş / çıkış ─────────────────────────────────────────────────────── */

/**
 * Giriş denemesi. Başarılıysa null, değilse kullanıcıya gösterilecek hata.
 *
 * Kullanıcı adı yanlış olsa bile password_verify çalıştırılıyor: aksi hâlde
 * yanıt süresi "bu kullanıcı var mı" sorusunu ele veriyor.
 */
function oturum_giris(string $kullanici, string $sifre, bool $hatirla): ?string
{
    $kalan = panel_kilit_kalan();
    if ($kalan > 0) {
        return 'Çok fazla hatalı deneme yapıldı. ' . ceil($kalan / 60) . ' dakika sonra tekrar deneyin.';
    }

    if ($kullanici === '' || $sifre === '') {
        return 'Kullanıcı adı ve şifre zorunludur.';
    }

    $hesap = kullanici_bul($kullanici);
    // Hesap yoksa da password_verify çalışır (ana hesabın özetiyle): süre "bu kullanıcı var mı"yı ele vermez.
    $hash       = (string) ($hesap['hash'] ?? (pcfg('giris')['hash'] ?? ''));
    $sifreDogru = $hash !== '' && password_verify($sifre, $hash);

    if ($hesap === null || !$sifreDogru || empty($hesap['aktif'])) {
        panel_kilit_arttir();

        return 'Kullanıcı adı veya şifre hatalı.';
    }

    /* Oturum sabitleme koruması: giriş anında kimlik yenileniyor. */
    session_regenerate_id(true);

    $_SESSION['panel_kullanici'] = [
        'kullanici' => (string) $hesap['kullanici'],
        'ad'        => (string) $hesap['ad'],
        /* Rol (Kırmaksan, 2026-12-17): yonetici | editor. Editör içerik düzenler; silme, site ayarları ve
           başka hesaplar kapalıdır (admin/index.php › yetki kapısı). Rolü olmayan eski kayıt yöneticidir. */
        'rol'       => kullanici_rolu($hesap),
        'kimlik'    => (string) ($hesap['eposta'] ?? '') !== ''
            ? (string) $hesap['eposta']
            : '@' . (string) $hesap['kullanici'],
        'giris'     => time(),
        'surum'     => (int) ($hesap['surum'] ?? 1),
    ];
    // Son giriş zamanı (Site Ayarları › Kullanıcılar); yazılamazsa giriş yine olur
    $liste = kullanicilar();
    $sira  = kullanici_sirasi($liste, (string) $hesap['kullanici']);
    if ($sira !== null) {
        $liste[$sira]['son_giris'] = time();
        try {
            kullanicilari_yaz($liste);
        } catch (RuntimeException) {
        }
    }
    unset($_SESSION['panel_jeton']);   // yeni oturuma yeni CSRF jetonu

    panel_kilit_sifirla();
    hatirlanan_yaz($kullanici, $hatirla);

    return null;
}

/** Açık oturum yönetici mi? Rol oturumda tutulur; hesabın rolü değişince 'surum' artar ve oturum yenilenir. */
function yonetici_mi(): bool
{
    return (oturum_kullanici()['rol'] ?? 'yonetici') === 'yonetici';
}

function oturum_cikis(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 42000,
            'path'     => $p['path'],
            'domain'   => $p['domain'],
            'httponly' => $p['httponly'],
            'samesite' => $p['samesite'],
            'secure'   => $p['secure'],
        ]);
    }

    session_destroy();
}
