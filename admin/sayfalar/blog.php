<?php
declare(strict_types=1);

/**
 * Blog yazıları — liste, ekle / düzenle / sil.
 *
 * Yazılar content/tr/blog.json'da (liste); AR/GR çevirileri content/ar|gr/blog.json'da AYNI SIRADA durur ve her
 * metin alanının üstündeki TR · AR · GR seçimiyle düzenlenir (Kırmaksan, 2026-12-17). Silinen yazı çevirileriyle
 * birlikte
 * Site Ayarları › Çöp Kutusu'na gider, 30 gün geri yüklenebilir.
 * Yayınlanmış yazının adresi (slug) değişmez — dışarıdan verilmiş bağlantılar kırılmasın.
 *
 * Yayın durumu (yazi_durumu): taslak ('durum' => 'taslak', sitede yok), zamanlanmış (tarihi ileride,
 * o gün kendiliğinden yayına girer) ve yayında. Taslağın adresi başlığından her kayıtta yeniden
 * üretilir; ilk yayından sonra sabitlenir. Taslak kaydında yalnız başlık zorunludur.
 */

/* Blog sayfasının metinleri (başlık, SEO) Sayfa İçerikleri › Blog'da (panel-ux §13 kural 9). */

/** Blog ekranının adresi: blog_panel_url('post=x') → /admin/blog?post=x */
function blog_panel_url(string $sorgu = ''): string
{
    return panel_url('blog') . ($sorgu === '' ? '' : '?' . $sorgu);
}

/** Çevirilerin blog dosyaları: ['ar' => [...], 'gr' => [...]] (TR ile aynı sırada). */
function blog_cevirileri(): array
{
    $dv = [];
    foreach (CEVIRI_DILLERI as $dil) {
        $dv[$dil] = array_values(icerik_oku('blog', $dil));
    }
    return $dv;
}

$yazilar = icerik_oku('blog');

/* ── Yazı ekle / düzenle ───────────────────────────────────────────────── */
$slug = isset($_GET['post']) ? (string) $_GET['post'] : null;
if ($slug !== null || isset($_GET['new'])) {
    $indeks = null;
    foreach ($yazilar as $i => $y) {
        if ($slug !== null && ($y['slug'] ?? '') === $slug) {
            $indeks = $i;
        }
    }
    if ($slug !== null && $indeks === null) {
        bildirim('olumsuz', 'Yazı bulunamadı; silinmiş olabilir.');
        panel_yonlendir(blog_panel_url());
    }
    $k = $indeks !== null ? (string) $indeks : 'yeni';

    // Listedeki "Önizle": kayıtlı hâlin önizlemesi (taslak ya da zamanlanmış yazı sitede açılmaz)
    if ($indeks !== null && isset($_GET['preview'])) {
        panel_yonlendir(yazi_onizleme_adresi($yazilar[$indeks]));
    }
    $onceki = $indeks !== null ? yazi_durumu($yazilar[$indeks]) : 'yeni';
    $gunde  = $indeks !== null ? tr_date((string) ($yazilar[$indeks]['date'] ?? '')) : '';
    $zamanNotu = 'Yayın tarihini ileri bir güne alırsanız yazı o gün kendiliğinden yayına girer.';
    $yayin = match ($onceki) {
        'yeni'       => ['durum' => 'Henüz kaydedilmedi', 'gorunurluk' => 'Gizli', 'not' => $zamanNotu, 'dugmeler' => [
                            ['etiket' => 'Taslak olarak kaydet', 'deger' => 'taslak', 'tur' => 'ikincil'],
                            ['etiket' => 'Önizle', 'deger' => 'onizle', 'tur' => 'ikincil', 'yeni_sekme' => true],
                            ['etiket' => 'Yayınla', 'deger' => 'yayinla', 'tur' => 'birincil', 'zamanla' => 'Zamanla']]],
        'taslak'     => ['durum' => 'Taslak', 'gorunurluk' => 'Gizli — sitede görünmüyor', 'not' => $zamanNotu, 'dugmeler' => [
                            ['etiket' => 'Taslağı kaydet', 'deger' => 'taslak', 'tur' => 'ikincil'],
                            ['etiket' => 'Önizle', 'deger' => 'onizle', 'tur' => 'ikincil', 'yeni_sekme' => true],
                            ['etiket' => 'Yayınla', 'deger' => 'yayinla', 'tur' => 'birincil', 'zamanla' => 'Zamanla']]],
        'zamanlandi' => ['durum' => 'Zamanlandı', 'gorunurluk' => "Gizli — $gunde tarihinde yayına girer", 'dugmeler' => [
                            ['etiket' => 'Taslağa çevir', 'deger' => 'taslak', 'tur' => 'ikincil'],
                            ['etiket' => 'Önizle', 'deger' => 'onizle', 'tur' => 'ikincil', 'yeni_sekme' => true],
                            ['etiket' => 'Güncelle', 'deger' => 'koru', 'tur' => 'birincil']]],
        default      => ['durum' => 'Yayında', 'gorunurluk' => 'Herkese açık', 'dugmeler' => [
                            ['etiket' => 'Yayından kaldır', 'deger' => 'taslak', 'tur' => 'ikincil'],
                            ['etiket' => 'Önizle', 'deger' => 'onizle', 'tur' => 'ikincil', 'yeni_sekme' => true],
                            ['etiket' => 'Güncelle', 'deger' => 'koru', 'tur' => 'birincil', 'zamanla' => 'Zamanla']]],
    };

    /* Silme Yayınla kutusunda durur ama ana formun parçası değildir: iç içe form tarayıcıda
       çözülür ve "Kaydet" silmeyi tetikleyebilirdi. Alanlar `form` niteliğiyle sayfanın
       altındaki ayrı #sil-form'a bağlıdır. */
    $silKutusu = $indeks === null ? '' : ''
        . '<input type="hidden" name="jeton" value="' . e(oturum_jeton()) . '" form="sil-form">'
        . '<input type="hidden" name="islem" value="sil" form="sil-form">'
        . '<button type="submit" form="sil-form" class="pbtn pbtn--tehlike pbtn--kucuk" data-iki-asamali="Emin misiniz? Tekrar tıklayın">' . ikon_html('fi-trash') . '<span>Çöpe taşı</span></button>';
    if (!yonetici_mi()) {   // Editör silemez
        $silKutusu = '';
    }

    $ek = trim(str_replace('%s', '', (string) (Content::load('site')['seo']['sablon'] ?? '%s')));   // başlık şablonunun eki
    // WordPress düzeni: solda başlık ve metin, sağda Yayınla, kapak ve tarih kutuları.
    // Yazının Google başlığı başlığıdır, açıklaması metninin ilk cümleleridir; SEO kutusu odak kelimeyi ekler.
    $sema = [
        'dosya'          => 'blog',
        'duzen'          => 'wp',
        'site'           => $onceki === 'yayinda' ? '/blog/' . $slug : null,
        'yayin'          => $yayin,
        'son_kayit'      => $indeks !== null,
        'yayinla_ek'     => $silKutusu,
        'bolumler'       => [
            'yazi' => [
                'baslik'     => 'Başlık',
                'cercevesiz' => true,
                'alanlar'    => array_values(array_filter([
                    ['yol' => "$k.title", 'tip' => 'metin', 'etiket' => 'Başlık', 'buyuk' => true, 'seo_rol' => 'baslik_yedek', 'h1' => true, 'zorunlu' => true, 'max' => 140,
                     'ipucu' => 'Yazı sayfasının başlığı; Google’da ve tarayıcı sekmesinde de bu başlık görünür.'],
                ])),
            ],
            'ozet' => [
                'baslik'  => 'Özet',
                'acik'    => true,
                'nerede'  => 'Yazının başında iri puntoyla ve Google açıklamasında; boşsa metnin ilk cümleleri kullanılır.',
                'alanlar' => [
                    ['yol' => "$k.ozet", 'tip' => 'uzun', 'etiket' => 'Özet (isteğe bağlı)', 'satir' => 3, 'max' => 320],
                ],
            ],
            'metin' => [
                'baslik'  => 'Yazı',
                'acik'    => true,   // yazma alanı sayfa açılınca hazır
                'nerede'  => 'Yazı sayfasının metni.',
                'alanlar' => [
                    ['yol' => "$k.icerik", 'tip' => 'zengin', 'etiket' => 'Yazının metni', 'seo_rol' => 'aciklama_yedek', 'zorunlu' => true,
                     'ipucu' => '“Başlık” ile eklediğiniz ara başlıklar sitede İçindekiler kutusunda listelenir. Görsel düğmesiyle yazının içine fotoğraf eklenir.'],
                ],
            ],
            'seo' => [
                'baslik'  => 'Arama motoru görünümü (SEO)',
                'ikon'    => 'fi-search',
                'nerede'  => 'Google arama sonuçlarında ve paylaşımlarda görünür; sitede görünmez. Boş bırakılan alanlar yazının başlığından ve özetinden gelir.',
                'alanlar' => [
                    ['tip' => 'seo_analiz', 'etiket' => 'Google önizlemesi'],
                    ['yol' => "$k.meta_title", 'tip' => 'metin', 'etiket' => 'SEO başlığı (isteğe bağlı)', 'seo_rol' => 'baslik', 'sayac' => max(30, 60 - mb_strlen($ek) - 1), 'max' => 100,
                     'ipucu' => 'Boş bırakılırsa yazının başlığı kullanılır.' . ($ek !== '' ? " Sonuna otomatik olarak “ {$ek}” eklenir." : ''), 'anahtarlar' => 'seo meta title'],
                    ['yol' => "$k.meta_description", 'tip' => 'uzun', 'etiket' => 'Meta açıklama (isteğe bağlı)', 'seo_rol' => 'aciklama', 'satir' => 3, 'sayac' => 155, 'max' => 320,
                     'ipucu' => 'Boş bırakılırsa yazının özeti kullanılır. 120–155 karakter idealdir.', 'anahtarlar' => 'seo meta description'],
                    ['yol' => "$k.odak", 'tip' => 'metin', 'ortak' => true, 'etiket' => 'Odak anahtar kelime (isteğe bağlı)', 'seo_rol' => 'odak', 'max' => 80, 'yer_tutucu' => 'ör. dekantör',
                     'ipucu' => 'Yalnız SEO puanı için kullanılır; arama motoruna gönderilmez.', 'anahtarlar' => 'seo anahtar kelime keyword'],
                    ['tip' => 'seo_analiz', 'parca' => 'puan', 'etiket' => 'SEO puanı'],
                ],
            ],
            'kapak' => [
                'baslik'  => 'Kapak görseli',
                'ikon'    => 'fi-picture',
                'yer'     => 'yan',
                'nerede'  => 'Yazının üstünde ve listelerdeki kartta.',
                'alanlar' => [
                    ['yol' => "$k.image", 'tip' => 'gorsel', 'etiket' => 'Kapak görseli', 'zorunlu' => true, 'alt' => "$k.image_alt", 'oran' => 'yatay, 3:2 oranında, en az 1440 px genişlik'],
                ],
            ],
            'tarih' => [
                'baslik'  => 'Yayın tarihi',
                'ikon'    => 'fi-edit',
                'yer'     => 'yan',
                'alanlar' => [
                    ['yol' => "$k.date", 'tip' => 'tarih', 'etiket' => 'Tarih', 'zorunlu' => true,
                     'ipucu' => 'Yazılar yeniden eskiye bu tarihe göre sıralanır. İleri bir tarih seçilirse yazı o gün yayına girer.'],
                ],
            ],
        ],
    ];

    // Geçmiş kayıt düzeyinde: blog.json'daki bu yazı (adresiyle bulunur; geri dönüşte adres korunur)
    $sema['gecmis_kayit'] = [
        'bul' => static function (array $dosya) use ($slug): ?array {
            foreach ($dosya as $y) {
                if (is_array($y) && ($y['slug'] ?? '') === $slug) {
                    return $y;
                }
            }
            return null;
        },
        'koy' => static function (array $dosya, array $kayit) use ($slug): array {
            foreach ($dosya as $i => $y) {
                if (($y['slug'] ?? '') === $slug) {
                    $dosya[$i] = array_merge($kayit, ['slug' => $slug]);
                }
            }
            return $dosya;
        },
    ];
    if (isset($_GET['history']) && $indeks !== null) {
        $pBaslik = 'Geçmiş: ' . (string) $yazilar[$indeks]['title'];
        $pAlt    = 'Yazının eski hâlleri ve bugünküyle farkları.';
        $pGeri   = ['ad' => (string) $yazilar[$indeks]['title'], 'url' => blog_panel_url('post=' . rawurlencode((string) $slug))];
        gecmis_ekrani($sema, $pGeri['url']);
        return;
    }

    // Formu yazıya işler: kaydet, önizle ve otomatik taslağın geri yüklenmesi aynı birleştirmeyi kullanır
    $birlestir = static function (array $sema, array $post) use ($indeks): array {
        $tr = icerik_oku('blog');
        $dv = blog_cevirileri();
        if ($indeks === null) {
            $tr['yeni'] = ['slug' => '', 'title' => '', 'ozet' => '', 'date' => date('Y-m-d'), 'image' => '', 'image_alt' => '', 'icerik' => '', 'durum' => 'taslak'];
        }
        $hatalar = [];
        $es      = [];
        foreach ($sema['bolumler'] as $b) {
            $alanlar = array_values(array_filter($b['alanlar'], static fn(array $a): bool => $a['tip'] !== 'bilgi'));
            [$tr, $dv] = sema_birlestir($alanlar, $tr, $dv, $post, $hatalar, $b['baslik'], $es, 'f[blog]');
        }
        return [$tr, $hatalar, $dv];
    };
    $sema['otokayit_birlestir'] = static function (array $f) use ($birlestir, $sema): array {
        [$tr, , $dv] = $birlestir($sema, is_array($f['blog'] ?? null) ? $f['blog'] : []);
        return ['blog' => ['tr' => $tr] + $dv];
    };

    otokayit_istegi();
    otokayit_sil_istegi();
    $sonuc = null;
    if (($oto = ($_GET['autosave'] ?? '') === 'geri' ? otokayit_oku() : null) !== null) {
        $sonuc = ['hatalar' => [], 'geri' => true, 'veriler' => ($sema['otokayit_birlestir'])($oto['f'])];
    }
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        if (!oturum_jeton_gecerli($_POST['jeton'] ?? null)) {
            bildirim('olumsuz', 'Oturum süreniz dolduğu için işlem yapılmadı; lütfen tekrar deneyin.');
            panel_yonlendir();
        }
        $tr = icerik_oku('blog');

        try {
            if (($_POST['islem'] ?? '') === 'sil' && $indeks !== null) {   // kalıcı silme yok: çöp kutusuna (çevirileriyle)
                $ad = (string) ($tr[$indeks]['title'] ?? '');
                $dv = blog_cevirileri();
                $id = cop_ekle('blog', $ad, $tr[$indeks] + ['_ceviri' => array_map(static fn(array $l): array => is_array($l[$indeks] ?? null) ? $l[$indeks] : [], $dv)]);
                array_splice($tr, $indeks, 1);
                icerik_yaz('blog', 'tr', $tr);
                foreach ($dv as $dil => $l) {   // çeviriler TR ile aynı sırada kalsın
                    if (array_key_exists($indeks, $l)) {
                        array_splice($l, $indeks, 1);
                        icerik_yaz('blog', $dil, $l);
                    }
                }
                otokayit_sil();
                bildirim('olumlu', '“' . $ad . '” çöp kutusuna taşındı; sitede artık görünmüyor. 30 gün Site Ayarları › Çöp Kutusu’nda durur.',
                         ['etiket' => 'Geri al', 'url' => blog_panel_url(), 'alanlar' => ['islem' => 'geri-yukle', 'id' => $id]]);
                panel_yonlendir(blog_panel_url());
            }

            // Basılan düğme: taslak | yayinla | koru | onizle. Ctrl+S, kaydet çubuğu ve Enter değersiz gelir:
            // yeni yazı taslak kaydedilir, var olanın durumu korunur.
            $istek = (string) ($_POST['yayin'] ?? '');
            $onizle = $istek === 'onizle';
            $taslakOlsun = $istek === 'taslak' || ($istek !== 'yayinla' && in_array($onceki, ['yeni', 'taslak'], true));
            if ($taslakOlsun || $onizle) {   // yarım yazı kaydedilebilsin, önizlenebilsin: yalnız başlık zorunlu
                foreach ($sema['bolumler'] as $bk => $b) {
                    foreach ($b['alanlar'] as $ak => $a) {
                        if ($bk !== 'yazi') {
                            unset($sema['bolumler'][$bk]['alanlar'][$ak]['zorunlu']);
                        }
                    }
                }
            }

            [$tr, $hatalar, $dv] = $birlestir($sema, is_array($_POST['f']['blog'] ?? null) ? $_POST['f']['blog'] : []);

            if ($onizle) {   // kaydetmeden: formdaki hâl önizlemeye bırakılır, yeni sekmede sitede açılır
                panel_yonlendir(yazi_onizleme_adresi($tr[$indeks ?? 'yeni']));
            }
            if ($hatalar !== []) {
                $sonuc = ['hatalar' => $hatalar, 'veriler' => ['blog' => ['tr' => $tr] + $dv]];
            } else {
                if ($indeks === null) {
                    $yeniOge = $tr['yeni'];
                    unset($tr['yeni']);
                    $tr     = array_values($tr);
                    $tr[]   = $yeniOge;
                    $indeks = count($tr) - 1;
                    foreach ($dv as $dil => $l) {   // yeni yazının çevirisi TR'deki sırasına
                        $c = is_array($l['yeni'] ?? null) ? $l['yeni'] : [];
                        unset($l['yeni']);
                        $l = array_values($l);
                        if ($c !== []) {
                            $l = array_pad($l, $indeks, []);
                            $l[$indeks] = $c;
                        }
                        $dv[$dil] = $l;
                    }
                }
                $tr[$indeks]['durum'] = $taslakOlsun ? 'taslak' : 'yayinda';
                // Henüz yayımlanmamış yazının adresi başlığını izler; yayımlandıktan sonra sabittir
                if (in_array($onceki, ['yeni', 'taslak'], true)) {
                    $taban      = slug_uret((string) $tr[$indeks]['title']) ?: 'yazi';
                    $kullanilan = array_column(array_diff_key($tr, [$indeks => true]), 'slug');
                    $yeniSlug   = $taban;
                    for ($n = 2; in_array($yeniSlug, $kullanilan, true); $n++) {
                        $yeniSlug = $taban . '-' . $n;
                    }
                    $tr[$indeks]['slug'] = $yeniSlug;
                }
                $slug    = (string) $tr[$indeks]['slug'];
                $sonraki = yazi_durumu($tr[$indeks]);
                // İşlem kaydı: yazının adı ve değişen alanları
                $GLOBALS['mk_islem']['kayit'] = (string) $tr[$indeks]['title'];
                $eskiKayit = $onceki === 'yeni' ? [] : ($yazilar[$indeks] ?? []);
                $degisen   = [];
                foreach ($sema['bolumler'] as $b) {
                    foreach ($b['alanlar'] as $a) {
                        $yol = isset($a['yol']) ? (string) preg_replace('/^[^.]+\./', '', $a['yol']) : null;
                        if ($yol !== null && yol_al($eskiKayit, $yol) !== yol_al($tr[$indeks], $yol)) {
                            $degisen[$a['etiket']] = true;
                        }
                    }
                }
                if (($eskiKayit['durum'] ?? '') !== ($tr[$indeks]['durum'] ?? '')) {
                    $degisen['Durum'] = true;
                }
                islem_alanlar(array_keys($degisen));
                $yazildi = icerik_yaz('blog', 'tr', $tr);
                foreach ($dv as $dil => $l) {
                    if ($l !== [] || is_file(icerik_yolu('blog', $dil))) {
                        $yazildi = icerik_yaz('blog', $dil, $l) || $yazildi;
                    }
                }
                otokayit_sil();
                bildirim('olumlu', match (true) {
                    !$yazildi                    => 'Değişiklik yapılmadığı için içerik olduğu gibi kaldı.',
                    $sonraki === 'taslak'        => in_array($onceki, ['yeni', 'taslak'], true)
                                                    ? 'Taslak kaydedildi. Yazı sitede görünmüyor; hazır olduğunda “Yayınla”ya basın.'
                                                    : 'Yazı yayından kaldırıldı. Taslak olarak duruyor, sitede görünmüyor.',
                    $sonraki === 'zamanlandi'    => 'Yazı zamanlandı: ' . tr_date((string) $tr[$indeks]['date']) . ' tarihinde sitede kendiliğinden yayına girecek.',
                    $onceki !== 'yayinda'        => 'Yazı yayınlandı. Blog sayfasında görünüyor.',
                    default                      => 'Kaydedildi. Değişiklikler sitede yayında.',
                });
                panel_yonlendir(blog_panel_url('post=' . rawurlencode((string) $slug)));
            }
        } catch (RuntimeException $h) {
            $sonuc = ['hatalar' => [$h->getMessage()], 'veriler' => []];
        }
    }

    // Yeni yazı formu boş değil, bugünün tarihiyle açılır.
    if ($indeks === null && $sonuc === null) {
        $taslak         = icerik_oku('blog');
        $taslak['yeni'] = ['title' => '', 'date' => date('Y-m-d'), 'ozet' => '', 'image' => '', 'image_alt' => '', 'icerik' => ''];
        $sonuc          = ['hatalar' => [], 'bos' => true, 'veriler' => ['blog' => ['tr' => $taslak] + blog_cevirileri()]];
    }

    $pBaslik = $indeks !== null ? (string) ($yazilar[$indeks]['title'] ?? 'Yazıyı düzenle') : 'Yeni Yazı';
    $pAlt    = $indeks !== null ? 'Yazının metnini, kapağını ve tarihini düzenleyin.' : 'Başlığı ve metni yazın, kapak görselini seçin, yayınlayın.';
    $pGeri   = ['ad' => 'Blog yazıları', 'url' => blog_panel_url()];

    duzenleyici_ciz($sema, $sonuc);
    if ($indeks !== null) {
        echo '<form id="sil-form" method="post" hidden></form>';
    }
    return;
}

/* ── Silmeden hemen sonra "Geri al" (çöp kutusunun kendisi: Site Ayarları › Çöp Kutusu) ── */
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['islem'] ?? '') === 'geri-yukle') {
    if (!oturum_jeton_gecerli(is_string($_POST['jeton'] ?? null) ? $_POST['jeton'] : null)) {
        bildirim('olumsuz', 'Oturum süreniz dolduğu için işlem yapılmadı; lütfen tekrar deneyin.');
        panel_yonlendir(blog_panel_url());
    }
    try {
        $g = blog_copten_geri_yukle((string) ($_POST['id'] ?? ''));
    } catch (RuntimeException $h) {
        bildirim('olumsuz', $h->getMessage());
        panel_yonlendir(blog_panel_url());
    }
    bildirim('olumlu', blog_geri_yukleme_iletisi($g));
    panel_yonlendir(blog_panel_url('post=' . rawurlencode($g['slug'])));
}

/* ── Yazı listesi ──────────────────────────────────────────────────────── */
usort($yazilar, static fn(array $a, array $b): int => strcmp((string) ($b['date'] ?? ''), (string) ($a['date'] ?? '')));
$aranan = trim((string) ($_GET['q'] ?? ''));
$durumAdlari = ['yayinda' => 'Yayında', 'taslak' => 'Taslak', 'zamanlandi' => 'Zamanlanmış'];
$durumUrl   = ['yayinda' => 'published', 'taslak' => 'draft', 'zamanlandi' => 'scheduled'];   // ?status= İngilizce (URL sınırı)
$sayilar = array_count_values(array_map('yazi_durumu', $yazilar));
$filtre  = (string) (array_search((string) ($_GET['status'] ?? ''), $durumUrl, true) ?: '');
$liste  = array_values(array_filter($yazilar, static fn(array $y): bool => ($filtre === '' || yazi_durumu($y) === $filtre)
    && ($aranan === '' || str_contains(mb_strtolower((string) ($y['title'] ?? '') . ' ' . yazi_metni($y), 'UTF-8'), mb_strtolower($aranan, 'UTF-8')))));

$pAlt = 'Yazıları ekleyin, düzenleyin, kaldırın. Sitede en yeniden eskiye sıralanır.';
$pGeri = ['ad' => 'Sayfa İçerikleri', 'url' => panel_url('pages')];
?>

<div class="parac">
  <?php if ($yazilar !== [] && (count($sayilar) > 1 || !isset($sayilar['yayinda']))): // yazı yokken ya da yalnız yayında yazı varken süzgeç gereksiz ?>
    <nav class="pcipler" aria-label="Yazı durumu">
      <a class="pcip<?= $filtre === '' ? ' pcip--aktif' : '' ?>" href="<?= e(blog_panel_url()) ?>">Tümü <span class="pcip__sayi"><?= count($yazilar) ?></span></a>
      <?php foreach ($durumAdlari as $d => $ad): if (empty($sayilar[$d])) continue; ?>
        <a class="pcip<?= $filtre === $d ? ' pcip--aktif' : '' ?>" href="<?= e(blog_panel_url('status=' . $durumUrl[$d])) ?>"><?= e($ad) ?> <span class="pcip__sayi"><?= $sayilar[$d] ?></span></a>
      <?php endforeach; ?>
    </nav>
  <?php endif; ?>
  <form class="pbul" method="get" role="search">
    <?php if ($filtre !== ''): ?><input type="hidden" name="status" value="<?= e($durumUrl[$filtre]) ?>"><?php endif; ?>
    <?= ikon_html('fi-search') ?>
    <input type="search" class="pf__girdi" name="q" value="<?= e($aranan) ?>" placeholder="Yazılarda ara…" aria-label="Yazılarda ara">
  </form>
  <div class="parac__sag">
    <a class="pbtn pbtn--birincil" href="<?= e(blog_panel_url('new=1')) ?>"><?= ikon_html('fi-plus') ?><span>Yeni yazı</span></a>
  </div>
</div>

<?php if ($yazilar === []): ?>
  <?php panel_parca('bos', [
      'bosIkon'   => 'fi-blog-text',
      'bosBaslik' => 'Henüz yazı yok',
      'bosMetin'  => 'İlk yazınızı eklemek için sağ üstteki “Yeni yazı” butonunu kullanın.',
  ]); ?>
<?php elseif ($liste === []): ?>
  <div class="pbos">
    <span class="pbos__ikon" aria-hidden="true"><?= ikon_html('fi-search') ?></span>
    <p class="pbos__baslik"><?= $aranan !== '' ? '“' . e($aranan) . '” ile eşleşen yazı yok' : 'Bu durumda yazı yok' ?></p>
    <p style="margin-top: var(--p-sp-4)"><a class="pbtn pbtn--ikincil pbtn--kucuk" href="<?= e(blog_panel_url()) ?>"><?= $aranan !== '' ? 'Aramayı temizle' : 'Tüm yazılar' ?></a></p>
  </div>
<?php else: ?>
  <div class="psatirlar">
    <?php foreach ($liste as $y): $yd = yazi_durumu($y); ?>
      <div class="psatir">
        <span class="psatir__gorsel"><?php if (($kucuk = gorsel_onizleme((string) ($y['image'] ?? ''), 480)) !== ''): ?><img src="<?= e($kucuk) ?>" alt="" loading="lazy"><?php endif; ?></span>
        <span class="psatir__govde">
          <a class="psatir__baslik" href="<?= e(blog_panel_url('post=' . rawurlencode((string) $y['slug']))) ?>"><?= e((string) ($y['title'] ?? '')) ?></a>
          <span class="psatir__alt">
            <?php if ($yd === 'taslak'): ?><span class="prozet">Taslak</span>
            <?php elseif ($yd === 'zamanlandi'): ?><span class="prozet prozet--yeni">Zamanlandı</span>
            <?php endif; ?>
            <?= e(tr_date((string) ($y['date'] ?? ''))) ?> · /blog/<?= e((string) $y['slug']) ?>
          </span>
        </span>
        <span class="psatir__aksiyon">
          <a class="pbtn pbtn--ikincil pbtn--kucuk" href="<?= e(blog_panel_url('post=' . rawurlencode((string) $y['slug']))) ?>"><?= ikon_html('fi-edit') ?><span>Düzenle</span></a>
          <?php if ($yd === 'yayinda'): ?>
            <a class="pbtn pbtn--metin pbtn--kucuk" href="<?= e(url('/blog/' . $y['slug'], 'tr')) ?>" target="_blank" rel="noopener" aria-label="Sitede görüntüle"><?= ikon_html('fi-eye') ?></a>
          <?php else: // sitede açılmayan yazının önizlemesi ?>
            <a class="pbtn pbtn--metin pbtn--kucuk" href="<?= e(blog_panel_url('post=' . rawurlencode((string) $y['slug'])) . '&preview=1') ?>" target="_blank" rel="noopener" aria-label="Önizle"><?= ikon_html('fi-eye') ?></a>
          <?php endif; ?>
        </span>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
