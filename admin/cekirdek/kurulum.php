<?php
declare(strict_types=1);

/**
 * İlk şifre kurulumu — panelde hiç şifreli hesap yokken giriş ekranının yerine çıkar.
 *
 * Hesap app/panel/panel-hesap.php'deki kullanıcı adıdır (hash boş). Şifre belirlenene kadar
 * giriş yapılamaz (oturum_giris boş hash'i reddeder). Site yayındayken /admin herkese açık olduğu
 * için ilk şifreyi yalnız sunucuya erişimi olan kişi koyabilsin diye "kurulum anahtarı" istenir:
 * storage/panel-kurulum-anahtari.txt (web'den kapalı; cPanel › Dosya Yöneticisi'nden okunur).
 * Şifre kaydedilince anahtar dosyası silinir ve hesap storage/panel-kullanicilar.json'a yazılır.
 */

function kurulum_anahtar_dosyasi(): string
{
    return MK_ROOT . '/storage/panel-kurulum-anahtari.txt';
}

/** Anahtarı okur; yoksa üretir. Yazılamazsa '' döner (kurulum kapalı kalır). */
function kurulum_anahtari(): string
{
    $dosya = kurulum_anahtar_dosyasi();
    if (is_file($dosya)) {
        return trim((string) file_get_contents($dosya));
    }
    $anahtar = bin2hex(random_bytes(8));
    if (@file_put_contents($dosya, $anahtar . "\n", LOCK_EX) === false) {
        return '';
    }
    @chmod($dosya, 0644);   // cPanel Dosya Yöneticisi okuyabilsin; storage/ web'den kapalı
    return $anahtar;
}

$mod      = 'kurulum';
$hata     = null;
$bilgi    = null;
$hesapAdi = trim((string) (pcfg('giris')['kullanici'] ?? ''));
$anahtar  = kurulum_anahtari();

if ($hesapAdi === '') {
    $hata = 'Panel hesabı tanımlı değil (app/panel/panel-hesap.php).';
} elseif ($anahtar === '') {
    $hata = 'Kurulum anahtarı oluşturulamadı: storage/ klasörünün yazma izni olmalı.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kalan = panel_kilit_kalan();
    $yeni  = post_metin('yeni');
    if ($kalan > 0) {
        $hata = 'Çok fazla hatalı deneme yapıldı. ' . ceil($kalan / 60) . ' dakika sonra tekrar deneyin.';
    } elseif (!oturum_jeton_gecerli(post_metin('jeton'))) {
        $hata = 'Oturum süresi doldu. Lütfen tekrar deneyin.';
    } elseif (!hash_equals($anahtar, trim(post_metin('anahtar')))) {
        panel_kilit_arttir();
        $hata = 'Kurulum anahtarı hatalı.';
    } elseif (($sorun = kullanici_sifre_hatasi($yeni) ?? ($yeni !== post_metin('tekrar') ? 'İki şifre birbiriyle aynı değil.' : null)) !== null) {
        $hata = $sorun;
    } else {
        try {
            $hesap = [
                'id' => 'k1', 'ad' => (string) (pcfg('giris')['ad'] ?? $hesapAdi), 'kullanici' => $hesapAdi, 'eposta' => '',
                'hash' => password_hash($yeni, PASSWORD_DEFAULT), 'aktif' => true, 'son_giris' => 0, 'surum' => 1,
            ];
            kullanicilari_yaz([$hesap]);
            @unlink(kurulum_anahtar_dosyasi());
            panel_kilit_sifirla();
            islem_ekle('İlk panel şifresi belirlendi.', $hesap, 'Giriş');
            $_SESSION['giris_bilgi'] = 'Şifreniz kaydedildi. Şimdi giriş yapabilirsiniz.';
            header('Location: ' . panel_url(), true, 303);
            exit;
        } catch (RuntimeException $h) {
            $hata = $h->getMessage();
        }
    }
}

require dirname(__DIR__) . '/duzen/giris.php';
