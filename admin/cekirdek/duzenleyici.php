<?php
declare(strict_types=1);

/**
 * Şema güdümlü düzenleme ekranı — sayfaların, derslerin ve site ayarlarının ortak motoru.
 *
 * GET  → formu çizer.
 * POST → CSRF → şemaya göre birleştir → hata varsa form gönderilen değerlerle yeniden
 *        çizilir (kayıt yapılmaz); yoksa yazılır, bildirim bırakılır ve aynı adrese
 *        dönülür (PRG — yenilemede form ikinci kez gönderilmez).
 *
 * Şema dosyası (admin/semalar/*.php) şunu döndürür:
 *   dosya      Varsayılan içerik dosyası (content/{tr,en}/<dosya>.json)
 *   site       Sitede bu içeriğin göründüğü TR adres ("Sitede görüntüle")
 *   aciklama   Üst şeritteki tek satırlık açıklama
 *   duzen      'wp' → WordPress düzeni: sağ sütunda Yayınla kutusu ve yan kutular
 *   yayinla    (isteğe bağlı) Yayınla kutusundaki alanlar (ör. durum)
 *   sekmeler   (isteğe bağlı) aynı ekranın alt belgeleri: ['param', 'secenekler', 'secili']
 *   bolumler   ['anahtar' => ['baslik', 'nerede', 'dosya'?, 'yer'? ('yan'), 'cercevesiz'?, 'alanlar']]
 *   seo_h1     (isteğe bağlı) [dosya, yol] — ana başlık bir listenin içindeyse
 *   seo_disi   (isteğe bağlı) SEO metin sayımına katılmayan bölüm anahtarları
 *   bag        (isteğe bağlı) alan çizicisine giden ek bağlam
 *   yayinla_ek (isteğe bağlı) Yayınla kutusunun altına hazır HTML (ör. blog yazısını silme)
 *   seo_girdi  (isteğe bağlı) SEO kutusunun sayfa metni başka şemadan geliyorsa (SEO ekranı)
 *   kayit_oncesi(array &$veriler, array $post, array &$hatalar)  (isteğe bağlı)
 *   ekran_basligi (isteğe bağlı) sayfa başlığı modül/sekme adı yerine bu (Sözleşmeler › seçili belge)
 *   kaydet_etiketi (isteğe bağlı) Yayınla kutusundaki düğme; varsayılan "Güncelle"
 *   yayin      (isteğe bağlı) durumu düğmelerle yönetilen kayıt (blog yazısı): ['durum', 'gorunurluk', 'not'?,
 *              'dugmeler' => [['etiket', 'deger', 'tur' (birincil|ikincil), 'zamanla'?, 'yeni_sekme'?]]]. Düğme
 *              name="yayin" ile gönderilir; Ctrl+S, kaydet çubuğu ve Enter değersiz gider (durum korunur).
 *   kayit_sonrasi(array $eslemeler, array $post): ?string        (isteğe bağlı; dönen metin bildirime eklenir)
 *   otokayit_birlestir(array $f): array  (isteğe bağlı) otomatik taslağın [dosya => [tr, en]] hâli —
 *              kendi kayıt akışı olan ekranlar (blog) verir; yoksa sema_kaydet(..., false)
 */

function sema_yukle(string $ad, array $arg = []): array
{
    $dosya = dirname(__DIR__) . '/semalar/' . basename($ad) . '.php';
    if (!is_file($dosya)) {
        throw new RuntimeException('Düzenleme ekranı tanımı bulunamadı: ' . $ad);
    }
    return (static function (string $__dosya, array $arg): array {
        return require $__dosya;
    })($dosya, $arg);
}

/**
 * Sekmeli modülün sekmeleri: ['anahtar' => ['ad', 'sema', 'arg'?, 'taslak'?]].
 * 'hizmetler' kaynağı services.json'dan üretilir — hizmetin adı değişince kutu da değişir.
 */
function panel_sekmeleri(?array $modul): array
{
    $sekmeler = $modul['sekmeler'] ?? [];
    if ($sekmeler === 'urunler') {   // her ürün bir kutu (urunler.json › urunler); kutu anahtarı ürünün kimliği (dekantor …)
        $liste = [];
        $gruplar = array_column(icerik_oku('urunler')['gruplar'] ?? [], 'ad', 'key');
        foreach (icerik_oku('urunler')['urunler'] ?? [] as $u) {
            $liste[(string) $u['key']] = [
                'ad'     => (string) $u['ad'],
                'ikon'   => ($u['grup'] ?? '') === 'tesisler' ? 'fi-building' : 'fi-settings',
                'alt'    => (string) ($u['ozellik'] ?? ''),
                'grup'   => (string) ($gruplar[$u['grup'] ?? ''] ?? ''),
                'sema'   => 'urun',
                'arg'    => ['urun' => (string) $u['key']],
                'taslak' => ($u['durum'] ?? 'yayinda') !== 'yayinda',
            ];
        }
        return $liste;
    }
    return is_array($sekmeler) ? $sekmeler : [];
}

/** Bölümler + Yayınla kutusunun alanları (kayıtta ve aramada aynı muamele görür). */
function sema_tum_bolumler(array $sema): array
{
    $bolumler = $sema['bolumler'];
    if (!empty($sema['yayinla'])) {
        $bolumler['__yayinla'] = ['baslik' => 'Yayınla', 'alanlar' => $sema['yayinla']];
    }
    return $bolumler;
}

/** Alanın yazıldığı içerik dosyası: alan > bölüm > şema. */
function alan_dosyasi(array $a, array $b, array $sema): string
{
    return $a['dosya'] ?? $b['dosya'] ?? $sema['dosya'];
}

function sema_dosyalari(array $sema): array
{
    $liste = [];
    foreach (sema_tum_bolumler($sema) as $b) {
        foreach ($b['alanlar'] as $a) {
            if (!in_array($a['tip'], ['bilgi', 'seo_analiz'], true)) {
                $liste[alan_dosyasi($a, $b, $sema)] = true;
            }
        }
    }
    return array_keys($liste);
}

/**
 * @param bool $yaz  false: yalnız birleştirir, dosyaya yazmaz (otomatik taslağı geri yüklerken)
 * @return array{hatalar: array, degisti: bool, veriler: array}
 */
function sema_kaydet(array $sema, array $post, bool $yaz = true): array
{
    $hatalar   = [];
    $veriler   = [];
    $eslemeler = [];
    foreach (sema_dosyalari($sema) as $dosya) {
        foreach (MK_LANGS as $dil) {
            $veriler[$dosya][$dil] = icerik_oku($dosya, $dil);
        }
        $eslemeler[$dosya] = [];
    }

    foreach (sema_tum_bolumler($sema) as $b) {
        foreach ($b['alanlar'] as $a) {
            if (in_array($a['tip'], ['bilgi', 'seo_analiz'], true)) {
                continue;
            }
            $dosya = alan_dosyasi($a, $b, $sema);
            $es    = $eslemeler[$dosya];
            $tr    = $veriler[$dosya]['tr'];
            $dv    = array_diff_key($veriler[$dosya], ['tr' => true]);
            [$tr, $dv] = sema_birlestir([$a], $tr, $dv, is_array($post[$dosya] ?? null) ? $post[$dosya] : [], $hatalar, $b['baslik'], $es, 'f[' . $dosya . ']');
            $veriler[$dosya]   = ['tr' => $tr] + $dv;
            $eslemeler[$dosya] = $es;
        }
    }

    if (isset($sema['kayit_oncesi'])) {
        ($sema['kayit_oncesi'])($veriler, $post, $hatalar);
    }
    if ($hatalar !== [] || !$yaz) {
        return ['hatalar' => $hatalar, 'degisti' => false, 'veriler' => $veriler];
    }

    // İşlem kaydı: değişen alanların panel adları (yazmadan önce, dosyadaki hâlle karşılaştırılır)
    $eski    = [];
    $degisen = [];
    foreach (sema_tum_bolumler($sema) as $b) {
        foreach ($b['alanlar'] as $a) {
            if (in_array($a['tip'], ['bilgi', 'seo_analiz'], true)) {
                continue;
            }
            $d = alan_dosyasi($a, $b, $sema);
            foreach (MK_LANGS as $dil) {
                $eski[$d][$dil] ??= icerik_oku($d, $dil);
                if (yol_al($eski[$d][$dil], $a['yol']) !== yol_al($veriler[$d][$dil], $a['yol'])) {
                    $degisen[$a['etiket'] . ($dil === 'tr' ? '' : ' (' . MK_DIL_ADLARI[$dil] . ')')] = true;
                }
            }
        }
    }
    islem_alanlar(array_keys($degisen));

    $degisti = false;
    foreach ($veriler as $dosya => $diller) {
        foreach ($diller as $dil => $veri) {
            if ($dil === 'tr' || $veri !== [] || is_file(icerik_yolu($dosya, $dil))) {
                $degisti = icerik_yaz($dosya, $dil, $veri) || $degisti;
            }
        }
    }
    $ek = '';
    if ($degisti && isset($sema['kayit_sonrasi'])) {
        $ek = (string) (($sema['kayit_sonrasi'])($eslemeler, $post) ?? '');
    }
    return ['hatalar' => [], 'degisti' => $degisti, 'veriler' => $veriler, 'ek' => $ek];
}

function panel_yonlendir(string $url = ''): never
{
    header('Location: ' . ($url !== '' ? $url : (string) ($_SERVER['REQUEST_URI'] ?? panel_url())), true, 303);
    exit;
}

/** POST'u işler. Başarıda yönlendirir; hata varsa formun yeniden çizileceği sonucu döner. */
function duzenleyici_isle(array $sema): ?array
{
    otokayit_istegi();
    otokayit_sil_istegi();
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        // Otomatik saklanan hâli geri yükle: kaydedilmeden forma döner (kirli)
        $oto = ($_GET['autosave'] ?? '') === 'geri' ? otokayit_oku() : null;
        return $oto === null ? null : ['hatalar' => [], 'degisti' => false, 'geri' => true, 'veriler' => sema_kaydet($sema, $oto['f'], false)['veriler']];
    }
    if (!oturum_jeton_gecerli($_POST['jeton'] ?? null)) {
        bildirim('olumsuz', 'Oturum süreniz dolduğu için kaydedilemedi. Değişikliklerinizi yeniden yapıp kaydedin.');
        panel_yonlendir();
    }
    try {
        $sonuc = sema_kaydet($sema, is_array($_POST['f'] ?? null) ? $_POST['f'] : []);
    } catch (RuntimeException $h) {
        return ['hatalar' => [$h->getMessage()], 'degisti' => false, 'veriler' => []];
    }
    if ($sonuc['hatalar'] === []) {
        otokayit_sil();
        bildirim('olumlu', $sonuc['degisti']
            ? trim('Kaydedildi. Değişiklikler sitede yayında. ' . $sonuc['ek'])
            : 'Değişiklik yapılmadığı için içerik olduğu gibi kaldı.');
        if (!empty($GLOBALS['ag_olcum_uyari'])) {   // kaydı engellemeyen uyarı (Site Ayarları › Ölçüm: GA4 + GTM birlikte)
            bildirim('olumsuz', 'Kaydedildi, ancak dikkat: ' . $GLOBALS['ag_olcum_uyari']);
        }
        panel_yonlendir();
    }
    return $sonuc;
}

function goreli_zaman(int $ts): string
{
    $fark = time() - $ts;
    return match (true) {
        $fark < 60     => 'az önce',
        $fark < 3600   => intdiv($fark, 60) . ' dakika önce',
        $fark < 86400  => intdiv($fark, 3600) . ' saat önce',
        $fark < 172800 => 'dün ' . date('H:i', $ts),
        default        => tr_date(date('Y-m-d', $ts)) . ' ' . date('H:i', $ts),
    };
}

/** Ekranın üst sekmeleri (SEO ekranının görünümleri). */
function ust_sekmeleri_ciz(array $sekmeler, string $secili): void
{
    echo '<nav class="psekmeler" aria-label="Düzenlenecek sayfa">';
    foreach ($sekmeler as $anahtar => $t) {
        $aktif = (string) $anahtar === $secili;
        echo '<a class="psekme' . ($aktif ? ' psekme--aktif' : '') . '" href="?section=' . e(rawurlencode((string) $anahtar)) . '"'
            . ($aktif ? ' aria-current="page"' : '') . '>' . (!empty($t['ikon']) ? ikon_html($t['ikon']) : '') . e($t['ad'])
            . (!empty($t['taslak']) ? ' <span class="prozet">Taslak</span>' : '') . '</a>';
    }
    echo '</nav>';
}

/** Sekmeli modülün giriş ekranı (Sayfalar, Dersler, Site Ayarları): her sekme bir kutu; tıklanınca o sayfa açılır. */
function sekme_kutulari_ciz(array $sekmeler): void
{
    /* Kutu iki şey taşıyabilir (2026-10-14):
       - 'url'  : kutu bu ekranda bir alan değil, KENDİ ekranına gider (Blog yazıları, SSS soruları —
                  sayfanın bağlı listeleri ızgarada kardeş kutudur; panel-ux §13 kural 7, sahadan §7.17)
       - 'grup' : 8+ kutuda grup başlığı (§13 kural 6); grup değişince yeni başlık + yeni ızgara. */
    $grup  = null;
    $acik  = false;
    foreach ($sekmeler as $anahtar => $t) {
        $g = (string) ($t['grup'] ?? '');
        if (!$acik || $g !== $grup) {
            if ($acik) {
                echo '</nav>';
            }
            if ($g !== '') {
                echo '<h2 class="psecim-grup">' . e($g) . '</h2>';
            }
            echo '<nav class="psecim-kutulari" aria-label="' . e($g !== '' ? $g : 'Düzenlenecek sayfa') . '">';
            $grup = $g;
            $acik = true;
        }
        $href = !empty($t['url']) ? (string) $t['url'] : '?section=' . rawurlencode((string) $anahtar);
        echo '<a class="psecim-kutu" href="' . e($href) . '">'
            . '<span class="psecim-kutu__ikon" aria-hidden="true">' . ikon_html((string) ($t['ikon'] ?? 'fi-browser')) . '</span>'
            . '<span class="psecim-kutu__metin"><span class="psecim-kutu__ad">' . e($t['ad'])
            . (!empty($t['taslak']) ? ' <span class="prozet">Taslak</span>' : '') . '</span>'
            . (!empty($t['alt']) ? '<span class="psecim-kutu__alt">' . e($t['alt']) . '</span>' : '')
            . '</span><span class="psecim-kutu__ok" aria-hidden="true">' . ikon_html('fi-angle-small-right') . '</span></a>';
    }
    if ($acik) {
        echo '</nav>';
    }
}

/** Sekmeler gruplu satır listesi olarak: ikon · ad · kısa açıklama · ok. Grup başlığında öğe sayısı. */
function sekme_listesi_ciz(array $sekmeler): void
{
    $gruplu = [];
    foreach ($sekmeler as $anahtar => $t) {
        $gruplu[(string) ($t['grup'] ?? '')][$anahtar] = $t;
    }
    foreach ($gruplu as $g => $liste) {
        echo '<section class="psatir-grup">';
        if ($g !== '') {
            echo '<h2 class="psatir-grup__baslik">' . e($g) . ' <span>' . count($liste) . '</span></h2>';
        }
        echo '<nav class="psatirlar" aria-label="' . e($g !== '' ? $g : 'Düzenlenecek sayfa') . '">';
        foreach ($liste as $anahtar => $t) {
            $href = !empty($t['url']) ? (string) $t['url'] : '?section=' . rawurlencode((string) $anahtar);
            echo '<a class="psatir" href="' . e($href) . '">'
                . '<span class="psatir__ikon" aria-hidden="true">' . ikon_html((string) ($t['ikon'] ?? 'fi-browser')) . '</span>'
                . '<span class="psatir__ad">' . e($t['ad']) . (!empty($t['taslak']) ? ' <span class="prozet">Taslak</span>' : '') . '</span>'
                . '<span class="psatir__alt">' . e($t['alt'] ?? '') . '</span>'
                . '<span class="psatir__ok" aria-hidden="true">' . ikon_html('fi-angle-small-right') . '</span></a>';
        }
        echo '</nav></section>';
    }
}

/**
 * "Sitede Böyle Görünecek" kutusu (Sekiz panelinden, 2026-12-24). Menü ekranlarında ($sema['onizleme'] = 'ust' | 'footer')
 * header / footer maketi formdaki değerlerle canlı çizilir (panel-icerik.js); diğer ekranlarda sayfanın kayıtlı hâli küçültülür.
 */
function onizleme_ciz(array $sema, string $siteUrl): void
{
    $menu = (string) ($sema['onizleme'] ?? '');
    echo '<div class="ponizle"><div class="ponizle__bas"><span class="ponizle__baslik">Sitede Böyle Görünecek</span>'
        . '<span class="ponizle__durum' . ($menu !== '' ? ' is-canli">Canlı' : '">Kayıtlı hâli') . '</span></div>'
        . '<div class="ponizle__pencere"><div class="ponizle__cubuk" aria-hidden="true"><i></i><i></i><i></i><span>' . e((string) substr($siteUrl, strlen(BASE_PATH))) . '</span></div>'
        . ($menu !== ''
            ? '<div class="ponizle__sahne" data-onizle-menu="' . e($menu) . '" data-logo="' . e(asset('assets/logo/kirmaksan.png')) . '"></div>'
            : '<div class="ponizle__sayfa"><iframe src="' . e($siteUrl) . '" tabindex="-1" aria-hidden="true" loading="lazy"></iframe></div>')
        . '</div><div class="ponizle__alt"><p>' . ($menu !== '' ? 'Yazdıkça güncellenir; Kaydet’e basana kadar sitede değişmez.' : 'Sayfanın sitedeki kayıtlı hâli; kaydettikten sonra yenilenir.') . '</p>'
        . '<a href="' . e($siteUrl) . '" target="_blank" rel="noopener">' . ikon_html('fi-arrow-up-right-from-square') . '<span>Sitede aç</span></a></div></div>';
}

/** Ekranın alt belgeleri (sözleşmeler gibi) — mevcut adres parametreleri korunur. */
function sekmeleri_ciz(array $sekmeler): void
{
    echo '<nav class="pcipler" aria-label="Düzenlenecek belge">';
    foreach ($sekmeler['secenekler'] as $anahtar => $ad) {
        $aktif = (string) $anahtar === (string) $sekmeler['secili'];
        $sorgu = array_merge($_GET, [$sekmeler['param'] => (string) $anahtar]);
        echo '<a class="pcip' . ($aktif ? ' pcip--aktif' : '') . '" href="?' . e(http_build_query($sorgu)) . '"'
            . ($aktif ? ' aria-current="page"' : '') . '>' . e($ad) . '</a>';
    }
    echo '</nav>';
}

/**
 * Kart başlığı: isteğe bağlı ikon kutusu + başlık + "sitede nerede" satırı. Açılır kartta
 * <summary> olur ve sağında aç/kapa oku durur.
 */
function kutu_basligi(string $sinif, string $baslik, string $nerede = '', ?string $ikon = null, bool $acilir = false, string $renk = ''): void
{
    $etiket = $acilir ? 'summary' : 'header';
    $not    = $nerede === '' ? '' : '<p class="pkart__nerede">' . ($ikon === null ? ikon_html('fi-marker') : '') . '<span>' . e($nerede) . '</span></p>';
    echo '<' . $etiket . ' class="' . $sinif . '__bas' . ($ikon !== null ? ' pbas--ikonlu' : '') . ($acilir ? ' pkart__ozet' : '') . '">'
        . ($ikon !== null ? '<span class="pkutu-ikon' . ($renk !== '' ? ' pkutu-ikon--' . $renk : '') . '" aria-hidden="true">' . ikon_html($ikon) . '</span>' : '')
        . '<div class="pkart__ozet-metin"><h2 class="' . $sinif . '__baslik">' . e($baslik) . '</h2>' . $not . '</div>'
        . ($acilir ? '<span class="pkart__ok" aria-hidden="true">' . ikon_html('fi-angle-small-down') . '</span>' : '')
        . '</' . $etiket . '>';
}

/** Şemada ikon verilmemiş bölümün rozet ikonu: bölüm anahtarından (sayfalar arasında ortak adlar). */
function bolum_ikonu(string $anahtar): string
{
    return match (true) {
        in_array($anahtar, ['slaytlar', 'ust', 'liste-ust'], true) => 'fi-browser',
        in_array($anahtar, ['fayda', 'degerler', 'kapsam'], true)  => 'fi-check',
        in_array($anahtar, ['hizmetler', 'odalar', 'alanlar', 'kategoriler', 'liste', 'diger'], true) => 'fi-apps',
        in_array($anahtar, ['neden', 'kim', 'ofis'], true)         => 'fi-building',
        in_array($anahtar, ['surec', 'yol'], true)                  => 'fi-list',
        $anahtar === 'galeri'                                       => 'fi-picture',
        $anahtar === 'iletisim'                                     => 'fi-marker',
        $anahtar === 'sss'                                          => 'fi-interrogation',
        str_contains($anahtar, 'bant')                              => 'fi-phone-call',
        default                                                     => 'fi-edit',
    };
}

function bolum_karti_ciz(string $anahtar, array $b, array $sema, array $veriTr, array $bag, string $sinif = 'pkart', string $renk = ''): void
{
    $cercevesiz = !empty($b['cercevesiz']);
    // SEO dışı bölüm: canlı puan bu bölümün metnini saymaz (sunucudaki seo_disi ile aynı)
    $seoDisi    = in_array($anahtar, $sema['seo_disi'] ?? [], true) ? ' data-seo-disi' : '';
    // Sol sütundaki bölümler açılır/kapanır (kapalı gelir); çerçevesiz alanlar ve yan kutular hep açık.
    $acilir = !$cercevesiz;   // yan kutular (WordPress meta kutusu) açık gelir
    $etiket = $acilir ? 'details' : 'section';
    echo '<' . $etiket . ' class="' . $sinif . ($cercevesiz ? ' pkart--cercevesiz' : '') . ($acilir ? ' pkart--acilir' : '') . '" id="b-' . e($anahtar) . '"'
        . $seoDisi . ($acilir && ($sinif === 'pyan-kutu' || !empty($bag['bolum_acik']) || !empty($b['acik'])) ? ' open' : '') . '>';   // 'acik' => true: bölüm açık gelir
    if (!$cercevesiz) {
        $yan = $sinif === 'pyan-kutu';
        $ikon = $b['ikon'] ?? ($renk !== '' ? bolum_ikonu($anahtar) : null);
        kutu_basligi($sinif, (string) $b['baslik'], $yan ? '' : (string) ($b['nerede'] ?? ''), $ikon, $acilir, $yan && $ikon !== null ? 'mor' : $renk);
    }
    echo '<div class="' . $sinif . '__govde pizgara">';
    foreach ($b['alanlar'] as $a) {
        $d = in_array($a['tip'], ['bilgi', 'seo_analiz'], true) ? '' : alan_dosyasi($a, $b, $sema);
        alan_ciz($a, $d !== '' ? $veriTr[$d] : [], 'f[' . $d . ']', array_merge($bag, ['dv' => $d !== '' ? ($bag['ceviri'][$d] ?? []) : []]));
    }
    if ($sinif === 'pyan-kutu' && !empty($b['nerede'])) {
        echo '<p class="pf__ipucu pyan-kutu__not">' . e((string) $b['nerede']) . '</p>';
    }
    echo '</div></' . $etiket . '>';
}

function duzenleyici_ciz(array $sema, ?array $sonuc): void
{
    // 'tam' düzen (Site Ayarları): sağ sütun yok, Kaydet altta. Paylaşım görseli SEO bölümünde kalır (2026-11-11, proje
    // sahibi: sağ sütunda sayfanın ikinci fotoğrafı gibi görünüyordu; sitede görünmez).
    $tam = ($sema['duzen'] ?? '') === 'tam';
    $dosyalar = sema_dosyalari($sema);
    $veriTr   = [];   // TR kayıt (formun asıl değerleri)
    $ceviri   = [];   // dosya => ['ar' => …, 'gr' => …] (alanların AR/GR kutuları)
    $sonKayit = 0;
    foreach ($dosyalar as $d) {
        foreach (MK_LANGS as $dil) {
            $v = $sonuc['veriler'][$d][$dil] ?? icerik_oku($d, $dil);
            if ($dil === 'tr') {
                $veriTr[$d] = $v;
            } else {
                $ceviri[$d][$dil] = $v;
            }
            $sonKayit = max($sonKayit, (int) @filemtime(icerik_yolu($d, $dil)));
        }
    }
    $bag = array_merge(['derinlik' => 0, 'satir_k' => '', 'ceviri' => $ceviri], $sema['bag'] ?? []);

    // SEO kutusu: formdaki canlı alanların adları + sunucuda hesaplanan sayfa metni
    if (sema_seo_bolumu($sema) !== null) {
        $canli = sema_seo_girdisi($sema, $veriTr);
        // SEO ekranındaki kısa düzenleyici: sayfa metni tam şemadan, SEO alanları bu formdan
        $girdi = isset($sema['seo_girdi'])
            ? array_merge($sema['seo_girdi'], array_intersect_key($canli, array_flip(['baslik', 'aciklama', 'odak', 'adlar'])))
            : $canli;
        $girdi['diger']       = seo_diger_basliklar((string) $girdi['adres']);
        $girdi['sabit_metin'] = isset($sema['seo_girdi']);   // formda sayfa metni yok: JS sunucunun saydığını kullanır
        $bag['seo']           = ['girdi' => $girdi];
    }

    $wp       = ($sema['duzen'] ?? '') === 'wp';
    $ana      = array_filter($sema['bolumler'], static fn(array $b): bool => ($b['yer'] ?? '') !== 'yan');
    $yan      = array_filter($sema['bolumler'], static fn(array $b): bool => ($b['yer'] ?? '') === 'yan');
    $siteUrl  = empty($sema['site']) ? null : url($sema['site'], 'tr');
    $gorselli = (bool) preg_match('/"tip":"(gorsel|ikon)"/', (string) json_encode($sema['bolumler']));

    if (!empty($sema['sekmeler'])) {
        sekmeleri_ciz($sema['sekmeler']);
    }
    // Otomatik saklanmış, kaydedilmemiş hâl: kayıtlı içerikten farklıysa sorulur, aynıysa atılır
    if (($sonuc === null || !empty($sonuc['bos'])) && ($oto = otokayit_oku()) !== null) {   // 'bos': yeni kaydın boş formu
        $otoVeri = ($sema['otokayit_birlestir'] ?? static fn(array $f): array => sema_kaydet($sema, $f, false)['veriler'])($oto['f']);
        $ayni    = true;
        foreach ($otoVeri as $d => $diller) {
            foreach ($diller as $dil => $v) {
                $ayni = $ayni && $v === icerik_oku($d, $dil);
            }
        }
        if ($ayni) {
            otokayit_sil();
        } else {
            otokayit_uyarisi_ciz($oto['zaman']);
        }
    }
    if (!empty($sonuc['geri'])) {
        echo '<p class="pbildirim pbildirim--olumlu" role="status">' . ikon_html('fi-info')
            . '<span>Otomatik saklanan hâl yüklendi. Kaydedene kadar sitede görünmez.</span></p>';
    }
    ?>
    <form method="post" class="pduzen<?= $wp ? ' pduzen--wp' : '' ?><?= $tam ? ' pduzen--tam' : '' ?>" id="ana-form" data-kirli-takip data-otokayit<?= !empty($sonuc['geri']) ? ' data-kirli-baslat' : '' ?>>
      <input type="hidden" name="jeton" value="<?= e(oturum_jeton()) ?>">
      <?php if (isset($sema['yayin'])): ?>
        <?php // Metin alanında Enter formun İLK gönder düğmesine basar: o da durumu değiştirmeyen bu düğme olsun ?>
        <button type="submit" hidden tabindex="-1" aria-hidden="true"></button>
      <?php endif; ?>

      <div class="pduzen__icerik">
        <?php if (!empty($sonuc['hatalar'])): ?>
          <div class="phatalar" role="alert" tabindex="-1" data-hata-ozeti>
            <strong>Kaydedilmedi — lütfen şunları düzeltin:</strong>
            <ul>
              <?php
              // Alanına bağlanabilen hata tıklanınca o alana gider (alan açılır, odaklanır)
              $hataAlani = [];
              foreach (alan_hatalari() as $ad => $iletiler) {
                  foreach ($iletiler as $m) {
                      $hataAlani[$m] ??= alan_kimligi($ad);
                  }
              }
              foreach (array_unique($sonuc['hatalar']) as $h): ?>
                <li><?php if (isset($hataAlani[$h])): ?><a href="#<?= e($hataAlani[$h]) ?>-kap"><?= e($h) ?></a><?php else: ?><?= e($h) ?><?php endif; ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <?php
        // Kayıt hatasında ya da ekranda tek bölüm varsa kartlar açık gelir
        $bag['bolum_acik'] = !empty($sonuc['hatalar']) || count($ana) === 1 || $tam;
        // Açılır bölüm kartları renkli ikon rozetiyle ayrışır (Mai Müşavirlik paneli gibi); renk sırayla döner
        $renkler = ['mavi', 'yesil', 'amber', 'mor'];
        $sira    = 0;
        foreach ($ana as $anahtar => $b) {
            $renk = !$tam && empty($b['cercevesiz']) ? $renkler[$sira++ % 4] : '';
            bolum_karti_ciz((string) $anahtar, $b, $sema, $veriTr, $bag, 'pkart', $renk);
        } ?>
        <?php if ($tam): ?>
          <div class="pduzen__alt"><a class="pbtn pbtn--metin" href="<?= e(gecmis_baglantisi()) ?>"><?= ikon_html('fi-clock') ?><span>Geçmiş</span></a>
            <button type="submit" class="pbtn pbtn--birincil" data-kaydet-dugme>Kaydet</button></div>
        <?php endif; ?>
      </div>

      <?php if (!$tam): ?>
      <aside class="pduzen__yan">
        <?php
        if ($siteUrl !== null) {
            onizleme_ciz($sema, $siteUrl);
        }
        // WordPress "Yayımla" kutusu: üstte görüntüle, ortada ikonlu durum satırları, altta gri şeritte kaydet
        $yayin   = $sema['yayinla'][0] ?? null;
        $durumV  = $yayin !== null ? (string) (yol_al($veriTr[alan_dosyasi($yayin, [], $sema)], $yayin['yol']) ?? ($yayin['varsayilan'] ?? '')) : '';
        $durumAd = $yayin !== null ? explode(' — ', (string) ($yayin['secenekler'][$durumV] ?? $durumV))[0] : ($siteUrl !== null ? 'Yayında' : 'Henüz yayımlanmadı');
        $yayinD  = $sema['yayin'] ?? null;
        if ($yayinD !== null) {
            $durumAd = (string) $yayinD['durum'];
        }
        ?>
        <details class="pyan-kutu pkart--acilir pwp" open>
          <?php kutu_basligi('pyan-kutu', 'Yayınla', '', 'fi-cloud-upload-alt', true, 'yesil'); ?>
          <?php
          // WordPress gibi: ikincil durum düğmeleri (Taslak olarak kaydet) üstte solda, görüntüle sağda; asıl düğme altta
          $dugme = static fn(array $d): string => '<button type="submit" name="yayin" value="' . e($d['deger']) . '" class="pbtn pbtn--' . e($d['tur'])
              . ($d['tur'] === 'birincil' ? '' : ' pbtn--kucuk') . '" data-kaydet-dugme'
              . (!empty($d['zamanla']) ? ' data-zamanla="' . e($d['zamanla']) . '" data-etiket="' . e($d['etiket']) . '"' : '')
              . (!empty($d['yeni_sekme']) ? ' formtarget="_blank"' : '') . '>' . e($d['etiket']) . '</button>';
          $ustDugmeler = array_filter($yayinD['dugmeler'] ?? [], static fn(array $d): bool => $d['tur'] !== 'birincil');
          $altDugmeler = array_filter($yayinD['dugmeler'] ?? [], static fn(array $d): bool => $d['tur'] === 'birincil');
          ?>
          <?php if ($ustDugmeler !== []): // yayında olanın canlı bağlantısı Görünürlük satırında ?>
            <div class="pwp__ust"><?= implode('', array_map($dugme, $ustDugmeler)) ?></div>
          <?php endif; ?>
          <div class="pwp__satirlar">
            <div class="pwp__satir">
              <?= ikon_html('fi-marker') ?><span>Durum:</span>
              <span class="prozet <?= in_array($durumAd, ['Yayında', 'Yayımlandı'], true) ? 'prozet--ok' : 'prozet--yeni' ?>"><?= e($durumAd) ?></span>
              <?php if ($yayin !== null): ?>
                <details class="pwp__duzenle">
                  <summary>Düzenle</summary>
                  <div class="pwp__duzenle-govde">
                    <?php foreach ($sema['yayinla'] as $a) {
                        $d = alan_dosyasi($a, [], $sema);
                        alan_ciz($a, $veriTr[$d], 'f[' . $d . ']', array_merge($bag, ['dv' => $bag['ceviri'][$d] ?? []]));
                    } ?>
                  </div>
                </details>
              <?php endif; ?>
            </div>
            <div class="pwp__satir"><?= ikon_html('fi-eye') ?><span>Görünürlük: <strong><?= e($yayinD['gorunurluk'] ?? ($durumV === 'taslak' ? 'Gizli (taslak)' : ($siteUrl !== null ? 'Herkese açık' : '—'))) ?></strong></span>
              <?php if ($yayinD !== null && $siteUrl !== null): ?><a class="pwp__bag" href="<?= e($siteUrl) ?>" target="_blank" rel="noopener">Sitede aç</a><?php endif; ?></div>
            <?php if ($sonKayit > 0 && ($sema['son_kayit'] ?? true)): // yeni kayıtta gösterilmez ?>
              <div class="pwp__satir"><?= ikon_html('fi-clock') ?><span>Son kayıt: <strong><?= e(goreli_zaman($sonKayit)) ?></strong></span>
                <a class="pwp__bag" href="<?= e(gecmis_baglantisi()) ?>">Geçmiş</a></div>
            <?php endif; ?>
            <?php if ($yayinD !== null): ?>
              <?php if (!empty($yayinD['not'])): ?><p class="pwp__not"><?= e($yayinD['not']) ?></p><?php endif; ?>
            <?php elseif ($yayin === null): ?>
              <p class="pwp__not"><?= e($sema['yayinla_not'] ?? 'Bu sayfanın taslak durumu yoktur; kaydettiğiniz anda sitede görünür.') ?></p>
            <?php endif; ?>
          </div>
          <div class="pwp__alt">
            <?= $sema['yayinla_ek'] ?? '' ?>
            <?php if ($yayinD !== null): ?>
              <?= implode('', array_map($dugme, $altDugmeler)) ?>
            <?php else: ?>
              <button type="submit" class="pbtn pbtn--birincil" data-kaydet-dugme><?= e($sema['kaydet_etiketi'] ?? 'Güncelle') ?></button>
            <?php endif; ?>
            <?php if ($ustDugmeler === [] && $siteUrl !== null): ?>
              <a class="pwp__gor" href="<?= e($siteUrl) ?>" target="_blank" rel="noopener"><?= ikon_html('fi-eye') ?><span>Sayfayı görüntüle</span></a>
            <?php endif; ?>
          </div>
        </details>
        <?php foreach ($yan as $anahtar => $b) {
            bolum_karti_ciz((string) $anahtar, $b, $sema, $veriTr, $bag, 'pyan-kutu');
        } ?>
        <?php $acilirlar = array_filter($ana, static fn(array $b): bool => empty($b['cercevesiz'])); ?>
        <?php if (count($acilirlar) >= 8): // yalnız uzun sayfada (Ana Sayfa) bölüme atlama; tıklanan kutu açılır ?>
          <details class="pyan-kutu pkart--acilir" open>
            <?php kutu_basligi('pyan-kutu', 'Bölümler', '', 'fi-list', true, 'amber'); ?>
            <nav class="pbolumler" aria-label="Bölümler">
              <?php foreach ($acilirlar as $anahtar => $b): ?>
                <a href="#b-<?= e((string) $anahtar) ?>"><span><?= e((string) $b['baslik']) ?></span><?= ikon_html('fi-angle-small-right') ?></a>
              <?php endforeach; ?>
            </nav>
          </details>
        <?php endif; ?>
      </aside>
      <?php endif; ?>
    </form>

    <div class="pkaydet" data-kaydet-cubugu hidden role="status" aria-live="polite">
      <?php /* Dar ekranda çubuk hep görünür (Kaydet kaydırmadan erişilsin): temizken "Kaydedildi" yazar */ ?>
      <span class="pkaydet__metin pkaydet__kirli"><?= ikon_html('fi-triangle-warning') ?>Kaydedilmemiş değişiklikler var<span class="pkaydet__oto" data-otokayit-durum hidden></span></span>
      <span class="pkaydet__metin pkaydet__temiz"><?= ikon_html('fi-check') ?>Değişiklik yok</span>
      <span class="pkaydet__butonlar">
        <button type="button" class="pbtn pbtn--ikincil pbtn--kucuk" data-kaydet-vazgec><span>Vazgeç</span></button>
        <button type="submit" class="pbtn pbtn--birincil pbtn--kucuk" form="ana-form">Kaydet</button>
      </span>
    </div>
    <?php
    if ($gorselli) {
        medya_modali();
    }
}

/* ── Panel araması ─────────────────────────────────────────────────────── */

/**
 * "Ayar ara" dizini: her ekranın (ve sekmenin) bölümleri ve alan etiketleri, doğrudan
 * o alana giden bağlantıyla. İstemci ilk odakta bir kez çeker (admin/ara).
 */
function ara_dizini(): array
{
    $dizin = [];
    foreach (panel_moduller() as $kod => $m) {
        if (($m['menude'] ?? true) === false) {
            continue;
        }
        $url     = panel_url($kod === panel_kok_kodu() ? '' : $kod);
        $dizin[] = ['e' => $m['ad'], 'y' => $m['alt'] ?? '', 'u' => $url, 'k' => $m['anahtarlar'] ?? ''];

        $hedefler = [];
        $sekmeler = panel_sekmeleri($m);
        if ($sekmeler !== []) {
            foreach ($sekmeler as $s => $t) {
                $tu      = panel_url($kod) . '?section=' . rawurlencode((string) $s);
                $dizin[] = ['e' => $t['ad'], 'y' => $m['ad'], 'u' => $tu, 'k' => ''];
                if (!empty($t['sema'])) {
                    $hedefler[] = [$t['sema'], $t['arg'] ?? [], $tu, $m['ad'] . ' › ' . $t['ad']];
                }
            }
        } elseif (!empty($m['sema'])) {
            $hedefler[] = [$m['sema'], $m['arg'] ?? [], $url, $m['ad']];
        }

        foreach ($hedefler as [$semaAdi, $arg, $u, $yolAdi]) {
            try {
                $sema = sema_yukle($semaAdi, $arg);
            } catch (Throwable) {
                continue;
            }
            foreach ($sema['bolumler'] as $anahtar => $b) {
                $dizin[] = ['e' => $b['baslik'], 'y' => $yolAdi, 'u' => $u . '#b-' . $anahtar, 'k' => $b['nerede'] ?? ''];
                foreach ($b['alanlar'] as $a) {
                    if (in_array($a['tip'], ['bilgi', 'seo_analiz'], true)) {
                        continue;
                    }
                    $ad      = alan_adi('f[' . alan_dosyasi($a, $b, $sema) . ']', $a['yol']);
                    $dizin[] = ['e' => $a['etiket'], 'y' => $yolAdi . ' › ' . $b['baslik'], 'u' => $u . '#' . alan_kimligi($ad) . '-kap', 'k' => $a['anahtarlar'] ?? ''];
                }
            }
        }
    }
    return $dizin;
}

/* ── Şemalarda tekrar eden bölümler ────────────────────────────────────── */

/** Sayfa sonundaki koyu, fotoğraflı bant (WhatsApp + telefon butonlu). */
function bant_bolumu(string $yol = 'banner', ?string $gorselYol = null, string $not = ''): array
{
    $alanlar = [
        ['yol' => "$yol.title", 'tip' => 'metin', 'etiket' => 'Bant başlığı', 'zorunlu' => true, 'vurgu' => true, 'max' => 90],
        ['yol' => "$yol.desc", 'tip' => 'uzun', 'etiket' => 'Bant açıklaması', 'satir' => 2, 'max' => 260],
    ];
    if ($gorselYol !== '') {
        $alanlar[] = ['yol' => $gorselYol ?? "$yol.image", 'tip' => 'gorsel', 'etiket' => 'Bant fotoğrafı', 'zorunlu' => true,
                      'oran' => 'yatay, en az 1600 px genişlik (üzerine koyu perde gelir)'];
    }
    if ($not !== '') {
        $alanlar[] = ['tip' => 'bilgi', 'metin' => $not];
    }
    return [
        'baslik'  => 'Alt Bant',
        'nerede'  => 'Sayfanın en altında, footer’ın hemen üstündeki koyu fotoğraflı bant. WhatsApp ve telefon butonları Site Ayarları’ndan gelir.',
        'alanlar' => $alanlar,
    ];
}

/**
 * SEO bölümü — her sayfanın en altında. Odak anahtar kelime, Google başlığı ve açıklaması,
 * Google önizlemesi ve yazdıkça güncellenen puan. Odak kelime başlığın yanına yazılır
 * (meta.title → meta.odak); sitede kullanılmaz, yalnız puanlama içindir.
 */
function seo_bolumu(string $baslikYol = 'meta.title', string $aciklamaYol = 'meta.description', ?string $gorselYol = null, ?string $odakYol = null, ?string $sayfaYolu = null): array
{
    $onek       = str_contains($baslikYol, '.') ? substr($baslikYol, 0, (int) strrpos($baslikYol, '.')) . '.' : '';
    $odakYol  ??= $onek . 'odak';
    $gorselYol ??= $onek . 'og_image';
    $ek          = trim(str_replace('%s', '', (string) (Content::load('site', 'tr')['seo']['sablon'] ?? '%s')));   // şablonun eki
    $alanlar = [
        ['tip' => 'seo_analiz', 'etiket' => 'Google önizlemesi'],
        // SEO başlığı isteğe bağlı — boşsa sayfanın adı kullanılır (sitedeki sayfa_basi() ile aynı kural)
        ['yol' => $baslikYol, 'tip' => 'metin', 'etiket' => 'SEO başlığı (isteğe bağlı)', 'seo_rol' => 'baslik', 'sayac' => max(30, 60 - mb_strlen($ek) - 1), 'max' => 100,
         'ipucu' => 'Boş bırakılırsa sayfanın adı kullanılır.' . ($ek !== '' ? " Sonuna otomatik olarak “ {$ek}” eklenir (Site Ayarları › Arama Motoru); sayaç bu eki de hesaba katar." : ''),
         'anahtarlar' => 'seo meta title'],
        ['yol' => $aciklamaYol, 'tip' => 'uzun', 'etiket' => 'Meta açıklama', 'seo_rol' => 'aciklama', 'satir' => 3, 'sayac' => 155, 'max' => 320,
         'ipucu' => 'Arama sonucunda başlığın altında görünen metin. Boş bırakılırsa sayfanın kısa açıklaması, o da yoksa Site Ayarları’ndaki varsayılan açıklama kullanılır.', 'anahtarlar' => 'seo meta description'],
        ['yol' => $odakYol, 'tip' => 'metin', 'etiket' => 'Odak anahtar kelime (isteğe bağlı)', 'seo_rol' => 'odak', 'max' => 80, 'yer_tutucu' => 'ör. iç mimar istanbul',
         'ipucu' => 'Yalnız SEO puanı için kullanılır; arama motoruna gönderilmez.', 'anahtarlar' => 'seo anahtar kelime keyword'],
        ['tip' => 'seo_analiz', 'parca' => 'puan', 'etiket' => 'SEO puanı'],
    ];
    // Sayfa başına arama motoru ayarı: site.json › seo.sayfalar.<TR adres> (sitede sayfa_ayari() okur)
    if ($sayfaYolu !== null) {
        $alanlar = array_merge($alanlar, sayfa_seo_alanlari($sayfaYolu));
    }
    // Paylaşım görseli — isteğe bağlı; sağ sütunda "Sayfa görseli" kutusu olarak çizilir
    $alanlar[] = ['yol' => $gorselYol, 'tip' => 'gorsel', 'etiket' => 'Paylaşım görseli', 'oran' => '1200 x 630 piksel',
                  'ipucu' => 'Bağlantı WhatsApp, LinkedIn gibi yerlerde paylaşılınca görünür; sayfada görünmez.'];
    return [
        'baslik'  => 'Arama motoru görünümü (SEO)',
        'ikon'    => 'fi-search',
        'nerede'  => 'Google arama sonuçlarında ve bağlantı paylaşıldığında görünür; sitede görünmez.',
        'alanlar' => $alanlar,
    ];
}

/**
 * "Google'da gösterme" + asıl sayfa (canonical). $yol sayfanın TR adresi ya da kayıt içi önek:
 * '/hakkimizda' → site.json › seo.sayfalar./hakkimizda.*; blog yazısında kayıt alanları verilir ($dosya null).
 */
function sayfa_seo_alanlari(string $yol, ?string $dosya = 'site'): array
{
    $onek = $dosya === null ? $yol : "seo.sayfalar.$yol";
    $alanlar = [
        ['yol' => "$onek.noindex", 'tip' => 'onay', 'etiket' => 'Bu sayfayı Google’da gösterme', 'anahtarlar' => 'noindex gizle arama motoru',
         'ipucu' => 'İşaretlenirse sayfa arama sonuçlarından çıkar ve site haritasına girmez; ziyaretçiler sayfayı açmaya devam eder.'],
        ['yol' => "$onek.canonical", 'tip' => 'baglanti', 'etiket' => 'Asıl sayfa (canonical, isteğe bağlı)', 'bos' => 'Bu sayfanın kendisi', 'anahtarlar' => 'canonical kanonik kopya',
         'ipucu' => 'Bu sayfanın içeriği başka bir sayfanın kopyasıysa o sayfayı seçin; Google sıralamayı asıl sayfaya verir. Emin değilseniz dokunmayın.'],
    ];
    return $dosya === null ? $alanlar : array_map(static fn(array $a): array => $a + ['dosya' => $dosya], $alanlar);
}

/** "Nasıl başlıyoruz" üç adımı. */
function surec_alanlari(string $yol): array
{
    return [
        ['yol' => "$yol.title", 'tip' => 'metin', 'etiket' => 'Bölüm başlığı', 'zorunlu' => true, 'vurgu' => true, 'max' => 90],
        ['yol' => "$yol.desc", 'tip' => 'uzun', 'etiket' => 'Bölüm açıklaması', 'satir' => 2, 'max' => 240],
        ['yol' => "$yol.steps", 'tip' => 'liste', 'etiket' => 'Adımlar', 'oge' => 'Adım', 'sabit' => true, 'alanlar' => [
            ['yol' => 'title', 'tip' => 'metin', 'etiket' => 'Adım başlığı', 'zorunlu' => true, 'max' => 60],
            ['yol' => 'desc', 'tip' => 'uzun', 'etiket' => 'Adım açıklaması', 'satir' => 2, 'max' => 240],
            ['yol' => 'icon', 'tip' => 'ikon', 'etiket' => 'İkon'],
        ]],
    ];
}

/** Sayfanın en üstündeki küçük "Ana Sayfa / Sayfa adı" yolu — liste biçimli olanlar. */
function kirinti_alani(string $yol = 'hero.kirinti'): array
{
    return ['yol' => $yol, 'tip' => 'liste', 'etiket' => 'Sayfa yolu', 'oge' => 'Adım', 'sabit' => true, 'siralama' => false,
            'ipucu' => 'Başlığın üstündeki küçük “Ana Sayfa / …” bağlantıları.',
            'alanlar' => [['yol' => 'label', 'tip' => 'metin', 'etiket' => 'Görünen ad', 'zorunlu' => true, 'max' => 60]]];
}
