<?php
declare(strict_types=1);

/**
 * Şema güdümlü düzenleme ekranı — modül tanımında 'sema' ya da 'sekmeler' olan her satır
 * buraya gelir. Sekmeli modülde (Sayfalar, Hizmetler, Site Ayarları) ?section= yoksa önce kutular
 * gelir; kutuya tıklanınca ?section= ile o sayfanın düzenleme ekranı açılır, üstte geri bağlantısı durur.
 * Motor: admin/cekirdek/duzenleyici.php
 */
$sekmeler = panel_sekmeleri($modul);
$semaAdi  = (string) ($modul['sema'] ?? '');
$arg      = $modul['arg'] ?? [];

if ($sekmeler !== []) {
    $secili = (string) ($_GET['section'] ?? '');
    if (!isset($sekmeler[$secili]) && $rota === 'products') {   // Ürünler: sıralanabilir liste + yeni ürün + çöpe taşıma
        require __DIR__ . '/urunler.php';
        return;
    }
    if (!isset($sekmeler[$secili]) && $rota === 'pages') {   // 2026-12-17: liste düzeni (adres, son kayıt, SEO puanı) — vufitmutfak'tan
        require_once __DIR__ . '/../cekirdek/sayfa-listesi.php';
        sayfa_listesi_ciz($sekmeler);
        return;
    }
    if (!isset($sekmeler[$secili])) {
        sekme_kutulari_ciz($sekmeler);
        return;
    }
    if (!empty($sekmeler[$secili]['url'])) {   // bağlı liste kutusu: kendi ekranında yaşar
        panel_yonlendir((string) $sekmeler[$secili]['url']);
    }
    $pBaslik = (string) $sekmeler[$secili]['ad'];
    $pGeri   = ['ad' => (string) $modul['ad'], 'url' => panel_url($rota)];
    $semaAdi = (string) ($sekmeler[$secili]['sema'] ?? '');
    $arg     = $sekmeler[$secili]['arg'] ?? [];
    // Sekme şema yerine kendi ekranını açıyorsa (Site Ayarları › Kullanıcılar)
    if (!empty($sekmeler[$secili]['sayfa'])) {
        require __DIR__ . '/' . basename((string) $sekmeler[$secili]['sayfa']) . '.php';
        return;
    }
}

$sema  = sema_yukle($semaAdi, $arg);
if (!empty($sema['geri']) && empty($pGeri)) {   // menüde olmayan ekran (SSS soruları): bağlı olduğu yere dönüş
    $pGeri = $sema['geri'];
}
if (isset($_GET['history'])) {   // ekranın eski hâlleri (admin/cekirdek/surumler.php)
    $geri    = '?' . http_build_query(array_diff_key($_GET, ['history' => 1]));
    $pGeri   = ['ad' => $pBaslik, 'url' => $geri];
    $pBaslik = 'Geçmiş: ' . $pBaslik;
    $pAlt    = 'Bu ekranın eski hâlleri ve bugünküyle farkları.';
    gecmis_ekrani($sema, $geri);
    return;
}
$sonuc = duzenleyici_isle($sema);
if (!empty($sema['aciklama'])) {
    $pAlt = $sema['aciklama'];
}
if (!empty($sema['ekran_basligi'])) {   // alt belgeli ekran (Sözleşmeler): başlık seçili belgenin adı
    $pBaslik = (string) $sema['ekran_basligi'];
}
duzenleyici_ciz($sema, $sonuc);
