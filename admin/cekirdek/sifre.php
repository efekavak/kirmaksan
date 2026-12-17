<?php
declare(strict_types=1);

/**
 * Şifremi unuttum — /admin/sifre (giriş gerektirmez; admin/index.php giriş kapısından önce çağırır).
 *
 *  1. Kullanıcı adı ya da e-posta yazılır. Yanıt her durumda AYNI genel iletidir: "bu hesap var mı"
 *     sorusu ele verilmez. Hesap aktif, e-postası kayıtlı ve gönderim ayarlıysa bağlantı gider.
 *  2. Bağlantıdaki jeton 256 bit, 30 dakika geçerli, tek kullanımlık; dosyada yalnız SHA-256 özeti
 *     durur (storage/sifre-sifirlama.json). Bağlantının adresi site adresinden (MK_ORIGIN) kurulur,
 *     isteğin Host başlığından değil — e-postaya başka bir alan adı sızdırılamaz.
 *  3. Yeni şifre kullanıcı ekranındaki kuralla denetlenir; kaydedilince hesabın bütün oturumları
 *     kapanır (surum) ve o hesabın bekleyen bütün jetonları silinir.
 * Her istek giriş kilidine bir deneme sayar (aynı IP'den kaba kuvvet ve e-posta seli sınırlanır).
 */

const SIFIRLAMA_DOSYASI = MK_ROOT . '/storage/sifre-sifirlama.json';
const SIFIRLAMA_OMRU    = 1800;

function sifirlama_oku(): array
{
    $v = is_file(SIFIRLAMA_DOSYASI) ? json_decode((string) file_get_contents(SIFIRLAMA_DOSYASI), true) : null;
    $v = is_array($v) ? $v : [];
    return array_filter($v, static fn(array $j): bool => (int) ($j['son'] ?? 0) > time());   // süresi dolanlar düşer
}

function sifirlama_yaz(array $v): void
{
    if (@file_put_contents(SIFIRLAMA_DOSYASI, (string) json_encode($v), LOCK_EX) === false) {
        throw new RuntimeException('Sıfırlama kaydı yazılamadı.');
    }
    @chmod(SIFIRLAMA_DOSYASI, 0600);
}

/** Jetonun geçerli olduğu hesap adı; geçersiz ya da süresi dolmuşsa null. */
function sifirlama_hesabi(string $jeton): ?string
{
    if (preg_match('/^[a-f0-9]{64}$/', $jeton) !== 1) {
        return null;
    }
    return sifirlama_oku()[hash('sha256', $jeton)]['kullanici'] ?? null;
}

$mod   = 'sifre-iste';
$hata  = null;
$bilgi = null;
$jeton = is_string($_GET['t'] ?? null) ? (string) $_GET['t'] : (is_string($_POST['t'] ?? null) ? (string) $_POST['t'] : '');
$genel = 'Bu bilgilerle kayıtlı etkin bir hesap varsa şifre sıfırlama bağlantısı e-posta adresine gönderildi. Bağlantı 30 dakika geçerli; gelen kutunuzu ve istenmeyen klasörünü kontrol edin.';

if ($jeton !== '') {
    $mod = sifirlama_hesabi($jeton) === null ? 'sifre-gecersiz' : 'sifre-yeni';
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!oturum_jeton_gecerli(post_metin('jeton'))) {
        $hata = 'Oturum süresi doldu. Lütfen tekrar deneyin.';
    } elseif ($mod === 'sifre-iste') {
        if (($kalan = panel_kilit_kalan()) > 0) {
            $hata = 'Çok fazla deneme yapıldı. ' . ceil($kalan / 60) . ' dakika sonra tekrar deneyin.';
        } elseif (!eposta_hazir()) {
            $hata = 'E-posta gönderimi henüz ayarlanmadı. Şifrenizi panele giriş yapabilen başka bir yönetici Site Ayarları › Kullanıcılar’dan değiştirebilir.';
        } else {
            panel_kilit_arttir();
            $aranan = mb_strtolower(trim(post_metin('kullanici')));
            foreach ($aranan === '' ? [] : kullanicilar() as $k) {
                $eposta = (string) ($k['eposta'] ?? '');
                if (!empty($k['aktif']) && filter_var($eposta, FILTER_VALIDATE_EMAIL)
                    && ($aranan === mb_strtolower((string) $k['kullanici']) || $aranan === mb_strtolower($eposta))) {
                    $ham = bin2hex(random_bytes(32));
                    try {
                        $liste = sifirlama_oku();
                        $liste[hash('sha256', $ham)] = ['kullanici' => (string) $k['kullanici'], 'son' => time() + SIFIRLAMA_OMRU];
                        sifirlama_yaz($liste);
                        eposta_gonder([$eposta], 'Şifre sıfırlama — ' . pcfg('baslik'),
                            "Merhaba {$k['ad']},\n\n" . pcfg('baslik') . " paneli için şifre sıfırlama istendi. Yeni şifre belirlemek için 30 dakika içinde bu bağlantıyı açın:\n\n"
                            . MK_ORIGIN . '/admin/password?t=' . $ham . "\n\nBu isteği siz yapmadıysanız bu e-postayı yok sayın; şifreniz değişmez.\n");
                        islem_ekle('Şifre sıfırlama bağlantısı gönderildi.', $k, 'Giriş');
                    } catch (RuntimeException $h) {
                        error_log('[mk] şifre sıfırlama e-postası gönderilemedi: ' . $h->getMessage());
                    }
                    break;
                }
            }
            $mod   = 'sifre-gonderildi';
            $bilgi = $genel;
        }
    } elseif ($mod === 'sifre-yeni') {
        $yeni   = post_metin('yeni');
        $sorun  = kullanici_sifre_hatasi($yeni) ?? ($yeni !== post_metin('tekrar') ? 'İki şifre birbiriyle aynı değil.' : null);
        if ($sorun !== null) {
            $hata = $sorun;
        } else {
            $ad    = (string) sifirlama_hesabi($jeton);
            $liste = kullanicilar();
            $sira  = kullanici_sirasi($liste, $ad);
            try {
                if ($sira === null || empty($liste[$sira]['aktif'])) {
                    throw new RuntimeException('Hesap bulunamadı ya da pasif.');
                }
                $liste[$sira]['hash']  = password_hash($yeni, PASSWORD_DEFAULT);
                $liste[$sira]['surum'] = (int) ($liste[$sira]['surum'] ?? 1) + 1;   // açık oturumlar düşer
                kullanicilari_yaz($liste);
                sifirlama_yaz(array_filter(sifirlama_oku(), static fn(array $j): bool => mb_strtolower($j['kullanici']) !== mb_strtolower($ad)));
                islem_ekle('Şifre e-postadaki bağlantıyla yenilendi.', $liste[$sira], 'Giriş');
                $_SESSION['giris_bilgi'] = 'Şifreniz değişti. Yeni şifrenizle giriş yapabilirsiniz.';
                header('Location: ' . panel_url(), true, 303);
                exit;
            } catch (RuntimeException $h) {
                $hata = $h->getMessage();
            }
        }
    }
}

require dirname(__DIR__) . '/duzen/giris.php';
