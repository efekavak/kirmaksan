<?php
declare(strict_types=1);

/**
 * YÖNETİM PANELİ — giriş noktası ve rota tablosu.
 *
 * Rota = modül kodu. app/panel.php'de kapalı ya da tanımsız bir kod adrese
 * elle yazılsa da açılmıyor; panel_modul() null dönünce 404 basılıyor.
 *
 * Tek giriş noktası: admin/.htaccess iç dizinlere doğrudan isteği kesiyor.
 */

require dirname(__DIR__) . '/app/panel/config.php';
require dirname(__DIR__) . '/app/panel/helpers.php';
require dirname(__DIR__) . '/app/panel/content.php';
require dirname(__DIR__) . '/app/panel/eposta.php';
require __DIR__ . '/cekirdek/yardimci.php';
require __DIR__ . '/cekirdek/oturum.php';
require __DIR__ . '/cekirdek/kullanicilar.php';
require __DIR__ . '/cekirdek/icerik.php';
require __DIR__ . '/cekirdek/alanlar.php';
require __DIR__ . '/cekirdek/duzenleyici.php';
require __DIR__ . '/cekirdek/otokayit.php';
require __DIR__ . '/cekirdek/surumler.php';
require __DIR__ . '/cekirdek/islem.php';
require __DIR__ . '/cekirdek/aksiyon.php';
require __DIR__ . '/cekirdek/medya.php';
require __DIR__ . '/cekirdek/talepler.php';
require __DIR__ . '/cekirdek/seo.php';
require __DIR__ . '/cekirdek/km.php';

$GLOBALS['MK_LANG'] = 'tr';   // panel ekranları Türkçe; çeviriler alan başına (cekirdek/alanlar.php › dil_secimi_html)
oturum_baslat();

$rota = panel_rota();

/* POST alanları DİZİ olarak da gelebiliyor (jeton[]=x). Doğrudan string'e
   cast etmek "Array to string" uyarısı, oturum_jeton_gecerli()'ye vermek ise
   ölümcül TypeError üretiyordu — ikisi de <!doctype> öncesine basılıp mutlak
   dosya yolunu sızdırıyordu. Tipi olmayan alan yok sayılır. */
function post_metin(string $ad): string
{
    $d = $_POST[$ad] ?? null;

    return is_string($d) ? $d : '';
}

/* ── Çıkış ─────────────────────────────────────────────────────────────── */
if ($rota === 'logout') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && oturum_jeton_gecerli(post_metin('jeton'))) {
        islem_ekle('Panelden çıkış yaptı.', null, 'Çıkış');
        oturum_cikis();
    }
    header('Location: ' . panel_url(), true, 302);
    exit;
}

/* ── Şifremi unuttum (giriş gerektirmez) ──────────────────────────────── */
if ($rota === 'password') {
    require __DIR__ . '/cekirdek/sifre.php';
    exit;
}

/* ── Giriş kapısı ──────────────────────────────────────────────────────── */
if (!oturum_acik()) {
    /* Hiç şifreli hesap yok: giriş yerine ilk şifre kurulumu (kurulum anahtarıyla). */
    if (kullanicilar() === []) {
        require __DIR__ . '/cekirdek/kurulum.php';
        exit;
    }
    $hata = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $hata = oturum_jeton_gecerli(post_metin('jeton'))
            ? oturum_giris(
                trim(post_metin('kullanici')),
                post_metin('sifre'),
                post_metin('hatirla') === '1'
            )
            : 'Oturum süresi doldu. Lütfen tekrar deneyin.';

        islem_ekle($hata === null ? 'Panele giriş yaptı.' : 'Giriş başarısız: ' . $hata,
                   $hata === null ? null : ['kullanici' => trim(post_metin('kullanici')), 'ad' => ''], 'Giriş');
        if ($hata === null) {
            /* POST sonrası yönlendirme: yenilemede form tekrar gönderilmesin.
               Kök rotada adres /admin/ kalıyor; başka bir sayfaya giderken
               giriş istenmişse oraya dönülüyor. */
            header('Location: ' . panel_url($rota === panel_kok_kodu() ? '' : $rota), true, 302);
            exit;
        }
    }

    require __DIR__ . '/duzen/giris.php';
    exit;
}

/* ── Modül ─────────────────────────────────────────────────────────────── */
$modul = panel_modul($rota);

if ($modul === null) {
    /* 404 kendi ekranını kullanıyor: yer tutucu "<modül> Ekranı Hazır" yazıp
       olmayan bir sayfayı varmış gibi gösteriyordu. */
    http_response_code(404);
    $modul = ['ad' => 'Sayfa Bulunamadı', 'alt' => 'Bu adres panelde tanımlı değil', 'ikon' => 'fi-triangle-warning'];
    $sayfa = __DIR__ . '/sayfalar/bulunamadi.php';
    require __DIR__ . '/duzen/kabuk.php';
    exit;
}

/* Yetki kapısı (Kırmaksan, 2026-12-17): Editör rolü yönetici modüllerini açamaz ve hiçbir yerde
   silme yapamaz (yazı, görsel, talep, çöp kutusu). İçerik düzenleme ve görsel yükleme açıktır. */
if (!yonetici_mi()) {
    $silme = in_array((string) ($_POST['islem'] ?? ''), ['sil', 'temizle'], true) || isset($_POST['kalici']);
    if (!empty($modul['yonetici']) || (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && $silme)) {
        http_response_code(403);
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            bildirim('olumsuz', 'Bu işlem yalnız yönetici hesabıyla yapılabilir.');
            panel_yonlendir();
        }
        $modul = ['ad' => 'Yetkiniz Yok', 'alt' => 'Bu bölüm yalnız yönetici hesabıyla açılır.', 'ikon' => 'fi-lock'];
        $sayfa = __DIR__ . '/sayfalar/bulunamadi.php';
        require __DIR__ . '/duzen/kabuk.php';
        exit;
    }
}

/* Şemalı modüller (sayfalar, dersler, site ayarları) ortak düzenleme ekranını
   kullanır. Diğerlerinde sayfa dosyası yoksa ortak yer tutucu basılır. */
$sayfa = !empty($modul['sema']) || !empty($modul['sekmeler'])
    ? __DIR__ . '/sayfalar/duzenle.php'
    : __DIR__ . '/sayfalar/' . basename($rota) . '.php';
if (!is_file($sayfa)) {
    $sayfa = __DIR__ . '/sayfalar/yer-tutucu.php';
}

require __DIR__ . '/duzen/kabuk.php';
