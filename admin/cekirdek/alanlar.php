<?php
declare(strict_types=1);

/**
 * Panel form dili — tüm düzenleme ekranlarının alanları BURADAN çizilir.
 *
 * Ekran başına elle input yazılmaz: şema (admin/semalar/*.php) alanları tanımlar,
 * bu dosya hepsini aynı etiket, ipucu, boşluk ve buton düzeniyle basar. Şema
 * biçimi admin/cekirdek/icerik.php başındaki açıklamada.
 *
 * Form adları dosya + yol biçimindedir: f[home][hero][slides][r0][title].
 * Liste satırlarının gizli `__k` alanı öğenin kayıttaki eski indeksini taşır.
 */

/** İkonu metin olarak döndürür (partial doğrudan basıyor). */
function ikon_html(string $ad): string
{
    ob_start();
    partial('ikon', ['ad' => $ad]);
    return (string) ob_get_clean();
}

function alan_adi(string $onek, string $yol): string
{
    foreach (yol_parcalari($yol) as $p) {
        $onek .= '[' . $p . ']';
    }
    return $onek;
}

function alan_kimligi(string $ad): string
{
    return 'a-' . trim((string) preg_replace('/[^a-z0-9]+/i', '-', $ad), '-');
}

function alan_etiketi(array $a, string $id): string
{
    return '<label class="pf__etiket" for="' . e($id) . '">' . e($a['etiket'])
        . (!empty($a['zorunlu']) ? ' <span class="pf__zorunlu" title="Zorunlu alan">*</span>' : '')
        . '</label>';
}

function alan_ipucu(array $a): string
{
    $ipucu = (string) ($a['ipucu'] ?? '');
    if (!empty($a['vurgu'])) {
        $ipucu = trim($ipucu . ' Koyu tonla öne çıkmasını istediğiniz kelimeyi *yıldız* içine alın (sitede başlığın geri kalanı bir ton açık görünür).');
    }
    return $ipucu !== '' ? '<p class="pf__ipucu">' . e($ipucu) . '</p>' : '';
}

function alanlari_ciz(array $alanlar, array $veri, string $onek, array $bag): void
{
    foreach ($alanlar as $a) {
        alan_ciz($a, $veri, $onek, $bag);
    }
}

/** Metin, uzun metin ya da editör girdisi (tek dil). $seo: ' data-seo-metin' ya da '' */
function metin_girdisi(array $a, string $id, string $ad, mixed $deger, string $seo): string
{
    $tip   = $a['tip'] === 'paragraflar' ? 'zengin' : $a['tip'];
    $deger = is_scalar($deger) ? (string) $deger : '';
    $etiket = $a['etiket'] . ($a['etiket_ek'] ?? '');
    if ($tip === 'metin') {
        return '<input type="text" class="pf__girdi" id="' . e($id) . '" name="' . e($ad) . '" value="' . e($deger) . '"' . $seo
            . ($seo === '' && isset($a['etiket_ek']) ? ' aria-label="' . e($etiket) . '"' : '')
            . (!empty($a['sayac']) ? ' data-sayac="' . (int) $a['sayac'] . '"' : '')
            . (!empty($a['baslik_kaynagi']) && $seo !== '' ? ' data-satir-baslik-kaynagi' : '')
            . (!empty($a['yer_tutucu']) ? ' placeholder="' . e($a['yer_tutucu']) . '"' : '') . '>';
    }
    if ($tip === 'uzun') {
        return '<textarea class="pf__girdi" id="' . e($id) . '" name="' . e($ad) . '" rows="' . (int) ($a['satir'] ?? 3) . '"' . $seo
            . (isset($a['etiket_ek']) ? ' aria-label="' . e($etiket) . '"' : '')
            . (!empty($a['sayac']) ? ' data-sayac="' . (int) $a['sayac'] . '"' : '') . '>' . e($deger) . '</textarea>';
    }
    // WordPress klasik editörü gibi: araç çubuğu + akan metin. Gizli alan formla gönderilir,
    // sunucu HTML'i izinli etiketlere indirger (zengin_temizle).
    $html = zengin_temizle($deger);
    // Editörde görseller görünsün diye kayıtlı yol (assets/…) site köküne göre gösterilir; gizli alan kayıtlı hâliyle kalır
    $goster = str_replace('<img src="assets/', '<img src="' . BASE_PATH . '/assets/', $html);
    $dugme = static fn(string $komut, string $ikon, string $ad, string $ek = ''): string =>
        '<button type="button" class="pzengin__dugme" data-komut="' . $komut . '"' . $ek . ' title="' . e($ad) . '" aria-label="' . e($ad) . '">' . ikon_html('ed-' . $ikon) . '</button>';
    $acilir = static fn(string $kimlik, string $ikon, string $ad, string $menu): string =>
        '<div class="pzengin__acilir"><button type="button" class="pzengin__dugme pzengin__dugme--acilir" data-acilir="' . $kimlik . '" aria-haspopup="true" aria-expanded="false" title="' . e($ad) . '" aria-label="' . e($ad) . '">'
        . ikon_html('ed-' . $ikon) . ikon_html('ed-ok') . '</button><div class="pzengin__menu" data-menu="' . $kimlik . '" hidden>' . $menu . '</div></div>';
    $secenek = static fn(string $komut, string $ic, string $ek = ''): string =>
        '<button type="button" class="pzengin__secenek" data-komut="' . $komut . '"' . $ek . '>' . $ic . '</button>';
    $gruplar = [
        $acilir('stil', 'stil', 'Metin biçimi',
            $secenek('p', 'Paragraf') . $secenek('h2', '<span class="pzengin__ornek-h2">Başlık</span>') . $secenek('h3', '<span class="pzengin__ornek-h3">Alt başlık</span>')),
        $dugme('bold', 'kalin', 'Kalın') . $dugme('italic', 'italik', 'İtalik') . $dugme('removeFormat', 'temizle', 'Biçimi temizle'),
        $dugme('insertUnorderedList', 'liste', 'Madde listesi') . $dugme('insertOrderedList', 'numarali', 'Numaralı liste'),
        $dugme('createLink', 'baglanti', 'Bağlantı ekle') . $dugme('unlink', 'baglanti-kaldir', 'Bağlantıyı kaldır'),
        $dugme('kod', 'kod', 'HTML kodunu göster', ' aria-pressed="false"') . str_replace('</button>', ikon_html('ed-tam-ekran-kapat') . '</button>', $dugme('tamEkran', 'tam-ekran', 'Tam ekran', ' aria-pressed="false"')),
    ];
    if (empty($a['sade'])) {   // 'sade' => true: görsel düğmesi yok
        $gruplar[] = $dugme('gorsel', 'gorsel', 'Görsel ekle');
    }
    return '<div class="pzengin" data-zengin data-taban="' . e(BASE_PATH) . '"><div class="pzengin__arac" role="toolbar" aria-label="Biçimlendirme">'
        . '<div class="pzengin__grup">' . implode('</div><div class="pzengin__grup">', $gruplar) . '</div></div>'
        . '<div class="pzengin__alan" id="' . e($id) . '" contenteditable="true" role="textbox" aria-multiline="true" aria-label="' . e($etiket) . '">' . $goster . '</div>'
        . '<textarea class="pzengin__kod" hidden aria-label="' . e($etiket) . ' (HTML)" spellcheck="false" data-zengin-kod></textarea>'
        . '<textarea name="' . e($ad) . '" hidden' . $seo . ' data-zengin-kaynak>' . e($html) . '</textarea></div>';
}

/**
 * Alanın üstündeki TR · AR · GR seçimi. Çevirisi olmayan ya da Türkçesi sonradan değişen dilin düğmesinde
 * küçük bir nokta durur (açıklaması düğmenin adında). Tıklanan dilin kutusu görünür; öbürleri gizlenir ama
 * formda kalır (gönderilmeyen çeviri silinmesin).
 */
function dil_secimi_html(array $a, mixed $tr, string $yol, array $dv, string $izYolu = ''): string
{
    $html = '<div class="pdil" role="group" aria-label="' . e($a['etiket']) . ' — dil">'
        . '<button type="button" class="pdil__dugme" data-dil-sec="tr" aria-pressed="true">TR</button>';
    foreach (CEVIRI_DILLERI as $dil) {
        $durum = ceviri_durumu($tr, yol_al($dv[$dil] ?? [], $yol), yol_al($dv[$dil] ?? [], $izYolu !== '' ? $izYolu : ceviri_iz_yolu($yol)));
        $not   = ['yok' => ' — çevirisi yok, sitede Türkçesi görünür', 'eski' => ' — Türkçesi değişti, çeviri güncel değil'][$durum] ?? '';
        $html .= '<button type="button" class="pdil__dugme" data-dil-sec="' . $dil . '" aria-pressed="false"'
            . ($not !== '' ? ' data-durum="' . $durum . '" title="' . e(MK_DIL_UZUN[$dil] . $not) . '" aria-label="' . e(MK_DIL_UZUN[$dil] . $not) . '"' : ' aria-label="' . e(MK_DIL_UZUN[$dil]) . '"')
            . '>' . e(MK_DIL_ADLARI[$dil]) . '</button>';
    }
    return $html . '</div>';
}

/** Çeviri kutusunun üstündeki kısa not: çeviri yoksa ya da Türkçesi sonradan değiştiyse. */
function ceviri_notu_html(string $tip, mixed $tr, mixed $ceviri, mixed $iz): string
{
    $durum = ceviri_durumu($tr, $ceviri, is_string($iz) ? $iz : null);
    if ($durum === null || $durum === 'tamam') {
        return '';
    }
    $metin = $durum === 'yok' ? 'Çevirisi yok; sitede Türkçesi görünür.' : 'Türkçe metin bu çeviriden sonra değişti; çeviriyi gözden geçirin.';
    if (in_array($tip, ['metin', 'uzun'], true) && is_scalar($tr)) {
        $kaynak = duz((string) $tr);
        $metin .= ' Türkçesi: “' . (mb_strlen($kaynak) > 160 ? mb_substr($kaynak, 0, 159) . '…' : $kaynak) . '”';
    }
    return '<p class="pdil__not" dir="ltr" lang="tr">' . e($metin) . '</p>';
}

function alan_ciz(array $a, array $veri, string $onek, array $bag): void
{
    $tip = $a['tip'];

    if ($tip === 'bilgi') {
        if (isset($a['ciz'])) {   // özel bilgi kutusu (Site Kimliği › önizleme, SEO durumu)
            ($a['ciz'])();
            return;
        }
        echo '<div class="pnot">' . ikon_html('fi-info') . '<p>' . e($a['metin']);
        if (!empty($a['baglanti'])) {
            echo ' <a class="pbilgi__link" href="' . e($a['baglanti']['url']) . '">' . e($a['baglanti']['etiket']) . ikon_html('fi-arrow-small-right') . '</a>';
        }
        echo '</p></div>';
        return;
    }
    if ($tip === 'seo_analiz') {   // SEO kartında: önizleme ya da ('parca' => 'puan') puan ve öneriler
        ($a['parca'] ?? '') === 'puan' ? seo_puan_ciz($bag['seo'] ?? null) : seo_analiz_ciz($bag['seo'] ?? null);
        return;
    }

    $yol   = $a['yol'];
    $deger = yol_al($veri, $yol);
    $ad    = alan_adi($onek, $yol);
    $id    = alan_kimligi($ad);
    if ($tip === 'sss_anahtar') {   // SSS konusunun anahtarı: sekmeler soruları buna göre ayırır (panel-icerik.js)
        echo '<input type="hidden" name="' . e($ad) . '" value="' . e(is_scalar($deger) ? (string) $deger : '') . '" data-konu-anahtar>';
        return;
    }
    $yarim = !empty($a['yarim']) && !in_array($tip, ['liste', 'liste_metin', 'gorsel', 'ikon', 'sss_secimi', 'paragraflar'], true);
    // SEO puanı sayfa metnini bu işaretli alanlardan canlı okur (SEO'nun kendi alanları hariç).
    $seoMetin = isset($a['seo_rol']) && !str_ends_with($a['seo_rol'], '_yedek') ? '' : ' data-seo-metin';

    $hata = $tip === 'liste' ? null : (alan_hatalari()[$ad] ?? null);   // kaydedilmeyen formda bu alanın hatası
    $dilAlan = in_array($tip, ['metin', 'uzun', 'paragraflar', 'zengin'], true) && empty($a['ortak']) && isset($bag['dv']);
    echo '<div class="pf pf--' . e($tip) . ($yarim ? ' pf--yarim' : '') . (!empty($a['buyuk']) ? ' pf--buyuk' : '') . ($hata ? ' pf--hata' : '') . '" id="' . e($id) . '-kap"'
        . ($dilAlan ? ' data-dil-alan' : '')
        . ($hata ? ' data-alan-hata="' . e($id) . '-hata"' : '') . '>';

    switch ($tip) {
        case 'metin':
        case 'uzun':
        case 'paragraflar':
        case 'zengin':
            if ($tip === 'paragraflar') {   // araç çubuklu editör (görsel düğmesi yok); eski paragraf dizisi HTML'e çevrilir
                $a['sade'] = true;
                $deger     = paragraf_html($deger);
            }
            $cevrilir = empty($a['ortak']) && isset($bag['dv']);
            echo '<div class="pf__bas">' . alan_etiketi($a, $id) . ($cevrilir ? dil_secimi_html($a, $deger, $yol, $bag['dv']) : '') . '</div>';
            if (!$cevrilir) {
                echo metin_girdisi($a, $id, $ad, $deger, $seoMetin);
            } else {
                echo '<div class="pf__dil" data-dil-kutu="tr">' . metin_girdisi($a, $id, $ad, $deger, $seoMetin) . '</div>';
                foreach (CEVIRI_DILLERI as $dil) {
                    $c = yol_al($bag['dv'][$dil] ?? [], $yol);
                    if ($tip === 'paragraflar') {
                        $c = $c === null ? '' : paragraf_html($c);
                    }
                    echo '<div class="pf__dil" data-dil-kutu="' . $dil . '" lang="' . ($dil === 'gr' ? 'el' : 'ar') . '"' . ($dil === 'ar' ? ' dir="rtl"' : '') . ' hidden>'
                        . ceviri_notu_html($tip, $deger, $c, yol_al($bag['dv'][$dil] ?? [], ceviri_iz_yolu($yol)))
                        . metin_girdisi(array_diff_key($a, ['yer_tutucu' => true]) + ['etiket_ek' => ' (' . MK_DIL_UZUN[$dil] . ')'], $id . '-' . $dil, alan_adi($onek, ceviri_form_yolu($yol, $dil)), $c, '')
                        . '</div>';
                }
            }
            echo alan_ipucu($a);
            break;

        case 'liste_metin':
            liste_metin_ciz($a, is_array($deger) ? array_values($deger) : [], $ad, $id, $bag);
            break;

        case 'slug':
            $slug = trim(is_scalar($deger) ? (string) $deger : '', '/');
            echo alan_etiketi($a, $id);
            $kapsam = (string) ($a['kapsam'] ?? '');   // kayıt adresi: /<kapsam>/<slug>
            $onekYol = $kapsam === '' ? '/' : '/' . $kapsam . '/';
            echo '<div class="pslug"><span class="pslug__onek">' . e((string) preg_replace('~^https?://~', '', MK_ORIGIN)) . e($onekYol) . '</span>'
                . '<input type="text" class="pf__girdi" id="' . e($id) . '" name="' . e($ad) . '" value="' . e($slug) . '" data-slug-girdi spellcheck="false" autocomplete="off">'
                . ($slug === '' ? '' : '<a class="pbtn pbtn--metin pbtn--kucuk" href="' . e(url($onekYol . $slug)) . '" target="_blank" rel="noopener">')
                . ($slug === '' ? '' : ikon_html('fi-arrow-up-right-from-square') . '<span>Aç</span></a>') . '</div>';
            echo alan_ipucu($a + ['ipucu' => 'Yalnız küçük harf, rakam ve tire' . ($slug === '' ? '; boş bırakırsanız addan üretilir.' : '. Değiştirirseniz eski adres yeni adrese otomatik yönlendirilir.')]);
            break;

        case 'liste':
            liste_ciz($a, is_array($deger) ? array_values($deger) : [], $ad, $id, $bag);
            break;

        case 'gorsel':
            gorsel_ciz($a, $veri, $onek, $ad, $id, is_string($deger) ? $deger : '', $bag);
            break;

        case 'ikon':   // sitenin ikon kaydından (includes/ikon.php) seçilir, dosya yüklenmez
            echo alan_etiketi($a, $id);
            echo '<select class="pf__girdi" id="' . e($id) . '" name="' . e($ad) . '">';
            foreach (site_ikonlari() as $ikonAd) {
                echo '<option value="' . e($ikonAd) . '"' . ($ikonAd === (string) $deger ? ' selected' : '') . '>' . e(SITE_IKON_ADLARI[$ikonAd] ?? $ikonAd) . '</option>';
            }
            echo '</select>';
            echo alan_ipucu($a);
            break;

        case 'baglanti':
            $secenekler = sayfa_secenekleri();
            $mevcut     = is_scalar($deger) ? (string) $deger : '';
            echo alan_etiketi($a, $id);
            echo '<select class="pf__girdi" id="' . e($id) . '" name="' . e($ad) . '">';
            if (isset($a['bos'])) {   // isteğe bağlı bağlantı: boş seçenek (ör. "Bu sayfanın kendisi")
                echo '<option value=""' . ($mevcut === '' ? ' selected' : '') . '>' . e((string) $a['bos']) . '</option>';
            }
            if ($mevcut !== '' && !array_key_exists($mevcut, $secenekler)) {
                echo '<option value="' . e($mevcut) . '" selected>' . e($mevcut) . '</option>';
            }
            foreach ($secenekler as $adres => $baslik) {
                echo '<option value="' . e((string) $adres) . '"' . ((string) $adres === $mevcut ? ' selected' : '') . '>' . e($baslik) . '</option>';
            }
            echo '</select>';
            echo alan_ipucu($a + ['ipucu' => 'Butona tıklayan ziyaretçinin gideceği sayfa.']);
            break;

        case 'secim':
            echo alan_etiketi($a, $id);
            echo '<select class="pf__girdi" id="' . e($id) . '" name="' . e($ad) . '">';
            foreach ($a['secenekler'] as $v => $baslik) {
                echo '<option value="' . e((string) $v) . '"' . ((string) $v === (string) $deger ? ' selected' : '') . '>' . e($baslik) . '</option>';
            }
            echo '</select>';
            echo alan_ipucu($a);
            break;

        case 'sss_grup':
            $harita = $bag['grup_haritasi'] ?? [];
            $secili = $bag['satir_k'] !== '' ? ($harita[(int) $bag['satir_k']] ?? '') : '';
            echo alan_etiketi($a, $id);
            echo '<select class="pf__girdi" id="' . e($id) . '" name="' . e($ad) . '" data-sss-grup>';
            foreach (($bag['gruplar'] ?? []) as $anahtar => $baslik) {
                echo '<option value="' . e((string) $anahtar) . '"' . ((string) $anahtar === (string) $secili ? ' selected' : '') . '>' . e($baslik) . '</option>';
            }
            echo '</select>';
            echo alan_ipucu($a);
            break;

        case 'onay':
            echo '<label class="ponay"><input type="hidden" name="' . e($ad) . '" value="0">'
                . '<input type="checkbox" id="' . e($id) . '" name="' . e($ad) . '" value="1"' . (!empty($deger) ? ' checked' : '')
                . (!empty($a['satir_gorunurluk']) ? ' data-satir-gizli' : '') . '>'
                . '<span class="ponay__kutu" aria-hidden="true">' . ikon_html('fi-check') . '</span>'
                . '<span>' . e($a['etiket']) . '</span></label>';
            echo alan_ipucu($a);
            break;

        case 'sayi':   // dosyaya sayı olarak yazılır (icerik.php › sema_birlestir)
            echo alan_etiketi($a, $id);
            echo '<input type="text" inputmode="numeric" class="pf__girdi" id="' . e($id) . '" name="' . e($ad) . '" value="' . e(is_scalar($deger) ? (string) $deger : '') . '"'
                . (!empty($a['zorunlu']) ? ' required' : '') . ' pattern="-?[0-9]+([.][0-9]+)?">';
            echo alan_ipucu($a);
            break;

        case 'tarih':
            // Açılır takvim (panel-icerik.js › tarih seçici); değer gizli alanda YYYY-AA-GG
            $tarih = is_scalar($deger) ? (string) $deger : '';
            echo alan_etiketi($a, $id);
            echo '<div class="ptarih" data-tarih>'
                . '<input type="hidden" name="' . e($ad) . '" value="' . e($tarih) . '" data-tarih-deger>'
                . '<button type="button" class="pf__girdi ptarih__dugme" id="' . e($id) . '" aria-haspopup="dialog" aria-expanded="false" data-tarih-dugme>'
                . '<span data-tarih-yazi>' . e($tarih !== '' ? tr_date($tarih) : 'Tarih seçin') . '</span>' . ikon_html('fi-clock') . '</button>'
                . '<div class="ptarih__panel" role="dialog" aria-label="' . e($a['etiket']) . ' seçin" hidden data-tarih-panel></div></div>';
            echo alan_ipucu($a);
            break;

        case 'yazi_secimi':   // blog yazıları: işaretlenenler seçilme sırasıyla
            $secili = array_values(array_filter(is_array($deger) ? $deger : [], 'is_string'));
            $yazilar = icerik_oku('blog');
            usort($yazilar, static fn(array $x, array $y): int => strcmp((string) ($y['date'] ?? ''), (string) ($x['date'] ?? '')));
            echo '<fieldset class="psecimler"><legend class="pf__etiket">' . e($a['etiket']) . '</legend>';
            echo alan_ipucu($a);
            echo '<input type="hidden" name="' . e($ad) . '[]" value="">';
            echo '<div class="psecimler__liste">';
            foreach ($yazilar as $y) {
                $slug = (string) ($y['slug'] ?? '');
                $sira = array_search($slug, $secili, true);
                echo '<label class="psecimler__oge"><input type="checkbox" name="' . e($ad) . '[]" value="' . e($slug) . '"' . ($sira !== false ? ' checked' : '') . '>'
                    . '<span>' . e((string) ($y['title'] ?? $slug)) . (yazi_durumu($y) !== 'yayinda' ? ' <span class="prozet">' . (yazi_durumu($y) === 'taslak' ? 'Taslak' : 'Zamanlandı') . '</span>' : '') . '</span></label>';
            }
            echo '</div></fieldset>';
            break;

        case 'sss_secimi':
            $secili  = array_map('intval', is_array($deger) ? $deger : []);
            $sorular = $bag['sss'] ?? [];
            echo '<fieldset class="psecimler"><legend class="pf__etiket">' . e($a['etiket']) . '</legend>';
            echo '<p class="pf__ipucu">' . e($a['ipucu'] ?? 'İşaretlediğiniz sorular bu bölümde gösterilir. Yeni işaretlediğiniz soru listenin sonuna eklenir.') . '</p>';
            echo '<div class="psecimler__liste">';
            foreach ($sorular as $i => $s) {
                echo '<label class="psecimler__oge"><input type="checkbox" name="' . e($ad) . '[]" value="' . (int) $i . '"' . (in_array((int) $i, $secili, true) ? ' checked' : '') . '>'
                    . '<span>' . e((string) ($s['soru'] ?? $s['q'] ?? '')) . '</span></label>';
            }
            echo '</div></fieldset>';
            break;
    }

    if ($hata) {   // bağlamı ("Bölüm › Alan") atılmış kısa ileti; özet listesi tam hâlini taşır
        echo '<p class="pf__hata" id="' . e($id) . '-hata">' . ikon_html('fi-triangle-warning')
            . '<span>' . e(implode(' ', array_map(static fn(string $m): string => (string) preg_replace('/^.*›\s*/u', '', $m), array_unique($hata)))) . '</span></p>';
    }
    echo '</div>';
}

/* ── Listeler ──────────────────────────────────────────────────────────── */

function liste_satir_basligi(array $a, array $oge): string
{
    $kaynak = $a['baslik_alan'] ?? null;
    if ($kaynak === null) {
        foreach ($a['alanlar'] as $alt) {
            if (in_array($alt['tip'], ['metin', 'uzun'], true)) {
                $kaynak = $alt['yol'];
                break;
            }
        }
    }
    $v = $kaynak !== null ? yol_al($oge, $kaynak, '') : '';
    return is_scalar($v) ? duz((string) $v) : '';
}

function liste_ciz(array $a, array $satirlar, string $ad, string $id, array $bag): void
{
    $derinlik = (int) ($bag['derinlik'] ?? 0);
    $sabit    = !empty($a['sabit']);
    $oge      = $a['oge'] ?? 'Öğe';

    echo '<div class="pliste' . (!empty($a['izgara']) ? ' pliste--izgara' : '') . '" data-liste data-oge="' . e($oge) . '"'
        . (!empty($a['kimlik']) ? ' data-liste-kimlik="' . e($a['kimlik']) . '"' : '')
        . ' data-min="' . (int) ($a['min'] ?? ($sabit ? count($satirlar) : 0)) . '"'
        . ' data-max="' . (int) ($a['max_oge'] ?? ($sabit ? count($satirlar) : 99)) . '">';
    echo '<div class="pliste__bas-satir"><span class="pf__etiket">' . e($a['etiket']) . '</span>'
        . '<span class="pliste__sayi" data-liste-sayi>' . count($satirlar) . ' ' . e(mb_strtolower($oge)) . '</span></div>';
    echo alan_ipucu($a);
    echo '<input type="hidden" name="' . e($ad) . '[__var]" value="1">';
    if (!empty($a['galeri'])) {
        galeri_araclari_ciz($id);
    }
    if (!empty($a['coklu_yukle'])) {   // proje galerisi: birden çok görseli tek seferde yükle, her biri yeni kare olur
        echo '<div class="pcoklu" data-coklu-yukle>'
            . '<label class="pbtn pbtn--ikincil pbtn--kucuk"><input type="file" accept="image/jpeg,image/png,image/webp" multiple hidden data-coklu-dosya>'
            . ikon_html('fi-cloud-upload-alt') . '<span>Görselleri yükle</span></label>'
            . '<span class="pf__ipucu" data-coklu-durum role="status" aria-live="polite">Birden çok görsel seçebilirsiniz; her biri galerinin sonuna eklenir.</span></div>';
    }

    if ($hata = alan_hatalari()[$ad] ?? null) {   // listenin kendi hatası (en az / en fazla öğe)
        echo '<p class="pf__hata" id="' . e($id) . '-hata">' . ikon_html('fi-triangle-warning') . '<span>' . e(implode(' ', array_unique($hata))) . '</span></p>';
    }
    echo '<div class="pliste__ogeler" data-liste-ogeler>';
    $dvListe = [];
    foreach (CEVIRI_DILLERI as $dil) {
        $l = yol_al($bag['dv'][$dil] ?? [], $a['yol'], []);
        $dvListe[$dil] = is_array($l) ? array_values($l) : [];
    }
    foreach ($satirlar as $i => $s) {
        $dvOge = isset($bag['dv']) ? array_map(static fn(array $l): array => is_array($l[$i] ?? null) ? $l[$i] : [], $dvListe) : null;
        liste_satiri_ciz($a, is_array($s) ? $s : [], $ad . '[r' . $i . ']', (string) $i, $i + 1, array_merge($bag, ['derinlik' => $derinlik + 1, 'satir_k' => (string) $i], $dvOge !== null ? ['dv' => $dvOge] : []), false);
    }
    echo '</div>';

    if (!$sabit) {
        echo '<template data-liste-sablon data-yer="__R' . $derinlik . '__">';
        liste_satiri_ciz($a, $a['yeni'] ?? [], $ad . '[__R' . $derinlik . '__]', '', 0, array_merge($bag, ['derinlik' => $derinlik + 1, 'satir_k' => ''], isset($bag['dv']) ? ['dv' => array_fill_keys(CEVIRI_DILLERI, [])] : []), true);
        echo '</template>';
        echo '<button type="button" class="pbtn pbtn--ikincil pbtn--kucuk pliste__ekle" data-liste-ekle>'
            . ikon_html('fi-plus') . '<span>' . e($oge) . ' ekle</span></button>';
    }
    echo '</div>';
}

function liste_satiri_ciz(array $a, array $oge, string $onek, string $k, int $no, array $bag, bool $yeni): void
{
    $sabit    = !empty($a['sabit']);
    $siralama = $a['siralama'] ?? true;
    if (!empty($a['izgara'])) {
        kare_ciz($a, $oge, $onek, $k, $bag, $sabit, $siralama);
        return;
    }
    $baslik   = liste_satir_basligi($a, $oge);
    $varsayim = ($a['oge'] ?? 'Öğe') . ($no > 0 ? ' ' . $no : '');
    // Göster/gizle: satır alanlarından biri 'satir_gorunurluk' işaretli onaysa (SSS sorusu) özetinde göz düğmesi
    $gorunurluk = null;
    foreach ($a['alanlar'] as $alt) {
        if (!empty($alt['satir_gorunurluk'])) {
            $gorunurluk = !empty(yol_al($oge, $alt['yol']));
        }
    }

    // Görselli öğede kapalı satırda da küçük önizleme görünür; yalnız görselden oluşan
    // öğede (galeri, kolaj) başlık olarak görselin açıklaması ya da dosya adı yazılır.
    $gorselAlan = null;
    foreach ($a['alanlar'] as $alt) {
        if ($alt['tip'] === 'gorsel') {
            $gorselAlan = $alt;
            break;
        }
    }
    $gorselYol = $gorselAlan !== null ? (string) yol_al($oge, $gorselAlan['yol'], '') : '';
    if ($baslik === '' && $gorselAlan !== null) {
        $aciklama = !empty($gorselAlan['alt']) ? (string) yol_al($oge, $gorselAlan['alt'], '') : '';
        $baslik   = $aciklama !== '' ? $aciklama : ($gorselYol !== '' ? basename($gorselYol) : '');
    }
    ?>
    <?php $satirHatali = !$yeni && array_filter(array_keys(alan_hatalari()), static fn(string $h): bool => str_starts_with($h, $onek . '[')) !== []; ?>
    <details class="pliste__oge<?= $satirHatali ? ' pliste__oge--hata' : '' ?><?= $gorunurluk ? ' pliste__oge--gizli' : '' ?>" data-satir<?= $yeni || $satirHatali || !empty($a['acik']) ? ' open' : '' ?>>
      <summary class="pliste__bas">
        <?php if ($siralama): // sürükleyerek sıralama tutamacı; klavyede odaklanıp ok tuşlarıyla ?>
          <span class="pliste__tut" data-satir-tut tabindex="0" role="button" title="Tutup sürükleyerek taşıyın" aria-label="Sırasını değiştir (ok tuşlarıyla taşıyın)"><?= ikon_html('fi-grip-dots-vertical') ?></span>
        <?php endif; ?>
        <span class="pliste__no" data-satir-no><?= $no > 0 ? $no : '' ?></span>
        <?php if ($gorselAlan !== null): ?>
          <span class="pliste__kucuk" data-satir-kucuk aria-hidden="true"><?php if ($gorselYol !== ''): ?><img src="<?= e(gorsel_onizleme($gorselYol, 480)) ?>" alt="" loading="lazy"><?php endif; ?></span>
        <?php endif; ?>
        <span class="pliste__baslik" data-satir-baslik data-varsayim="<?= e($a['oge'] ?? 'Öğe') ?>"><?= e($baslik !== '' ? $baslik : $varsayim) ?></span>
        <?php if ($gorunurluk !== null): ?><span class="prozet pliste__gizli-rozet">Gizli</span><?php endif; ?>
        <span class="pliste__araclar">
          <?php if ($gorunurluk !== null): ?>
            <button type="button" class="pbtn-ikon pliste__goz" data-satir-gorunurluk aria-pressed="<?= $gorunurluk ? 'true' : 'false' ?>"
                    aria-label="<?= $gorunurluk ? 'Sitede göster' : 'Sitede gizle' ?>" title="<?= $gorunurluk ? 'Sitede göster' : 'Sitede gizle' ?>"><span class="pliste__goz-acik"><?= ikon_html('fi-eye') ?></span><span class="pliste__goz-kapali"><?= ikon_html('fi-eye-crossed') ?></span></button>
          <?php endif; ?>
          <?php if (!$sabit): ?>
            <button type="button" class="pbtn-ikon pbtn-ikon--tehlike" data-satir-sil aria-label="Kaldır" title="Kaldır"><?= ikon_html('fi-trash') ?></button>
          <?php endif; ?>
          <span class="pliste__ac" aria-hidden="true"><?= ikon_html('fi-angle-small-down') ?></span>
        </span>
      </summary>
      <div class="pliste__govde pizgara">
        <input type="hidden" name="<?= e($onek) ?>[__k]" value="<?= e($k) ?>">
        <?php alanlari_ciz($a['alanlar'], $oge, $onek, $bag); ?>
      </div>
    </details>
    <?php
}

/** Izgara listesinin tek karesi (galeri): büyük görsel, altında açıklaması; araçlar karenin üstünde. */
function kare_ciz(array $a, array $oge, string $onek, string $k, array $bag, bool $sabit, bool $siralama): void
{
    ?>
    <div class="pkare" data-satir>
      <span class="pliste__araclar pkare__araclar">
        <?php if ($siralama): ?>
          <span class="pbtn-ikon pkare__tut" data-satir-tut tabindex="0" role="button" title="Tutup sürükleyerek taşıyın" aria-label="Sırasını değiştir (ok tuşlarıyla taşıyın)"><?= ikon_html('fi-grip-dots-vertical') ?></span>
        <?php endif; ?>
        <?php if (!$sabit): ?>
          <button type="button" class="pbtn-ikon pbtn-ikon--tehlike" data-satir-sil aria-label="Kaldır" title="Kaldır"><?= ikon_html('fi-trash') ?></button>
        <?php endif; ?>
      </span>
      <input type="hidden" name="<?= e($onek) ?>[__k]" value="<?= e($k) ?>">
      <?php alanlari_ciz($a['alanlar'], $oge, $onek, $bag); ?>
    </div>
    <?php
}

/**
 * Galeri listesinin üstü: "Galeriye görsel ekle" (kategori + görsel → kategorinin başına) ve
 * kategoriye göre süzen çipler. İkisini de panel-icerik.js doldurur; buradaki alanlar forma
 * gönderilmez (adsız), eklenen kare kategorinin kendi listesine yazılır.
 */
function galeri_araclari_ciz(string $id): void
{
    ?>
    <div class="pgaleri" data-galeri>
      <div class="pgaleri__ekle">
        <p class="pgaleri__baslik">Galeriye görsel ekle</p>
        <p class="pf__ipucu">Görsel, seçtiğiniz kategorinin en başına eklenir. Açıklamasını yazıp kaydedin.</p>
        <div class="pgaleri__satir">
          <div class="pf">
            <label class="pf__etiket" for="<?= e($id) ?>-kategori">Kategori</label>
            <select class="pf__girdi" id="<?= e($id) ?>-kategori" data-galeri-kategori></select>
          </div>
          <div class="pf">
            <span class="pf__etiket">Görsel</span>
            <div class="pgaleri__secim" data-gorsel>
              <input type="hidden" value="" data-gorsel-deger>
              <span class="pgaleri__onizleme" data-gorsel-onizleme></span>
              <span class="pgaleri__ad" data-gorsel-ad>Görsel seçilmedi</span>
              <button type="button" class="pbtn pbtn--ikincil pbtn--kucuk" data-gorsel-sec><?= ikon_html('fi-cloud-upload-alt') ?><span>Görsel seç</span></button>
            </div>
          </div>
          <button type="button" class="pbtn pbtn--birincil" data-galeri-ekle><?= ikon_html('fi-plus') ?><span>Galeriye ekle</span></button>
        </div>
        <p class="pgaleri__durum" data-galeri-durum role="status"></p>
      </div>
      <nav class="pcipler" data-galeri-cipler aria-label="Kategoriye göre göster"></nav>
    </div>
    <?php
}

function liste_metin_ciz(array $a, array $satirlar, string $ad, string $id, array $bag): void
{
    $derinlik = (int) ($bag['derinlik'] ?? 0);
    $oge      = $a['oge'] ?? 'Madde';
    $cevrilir = empty($a['ortak']) && isset($bag['dv']);
    $ceviri   = [];
    foreach ($cevrilir ? CEVIRI_DILLERI : [] as $dil) {
        $l = yol_al($bag['dv'][$dil], $a['yol'], []);
        $ceviri[$dil] = is_array($l) ? array_values($l) : [];
    }

    echo '<div class="pmadde" data-liste data-oge="' . e($oge) . '" data-min="' . (int) ($a['min'] ?? 0) . '" data-max="' . (int) ($a['max_oge'] ?? 30) . '"' . ($cevrilir ? ' data-dil-alan' : '') . '>';
    echo '<div class="pf__bas"><span class="pf__etiket">' . e($a['etiket']) . '</span>' . ($cevrilir ? dil_secimi_html($a, $satirlar, $a['yol'], $bag['dv']) : '') . '</div>';
    echo alan_ipucu($a);
    if ($cevrilir) {
        foreach (CEVIRI_DILLERI as $dil) {
            echo '<div data-dil-kutu="' . $dil . '" hidden>' . ceviri_notu_html('liste_metin', $satirlar, $ceviri[$dil] === [] ? null : $ceviri[$dil], yol_al($bag['dv'][$dil], ceviri_iz_yolu($a['yol']))) . '</div>';
        }
    }
    echo '<input type="hidden" name="' . e($ad) . '[__var]" value="1">';
    echo '<div class="pmadde__ogeler" data-liste-ogeler>';
    foreach ($satirlar as $i => $s) {
        $c = [];
        foreach ($ceviri as $dil => $l) {
            $c[$dil] = is_scalar($l[$i] ?? null) ? (string) $l[$i] : '';
        }
        madde_satiri_ciz($ad . '[r' . $i . ']', (string) $i, is_scalar($s) ? (string) $s : '', $a, $cevrilir ? $c : null);
    }
    echo '</div>';
    echo '<template data-liste-sablon data-yer="__R' . $derinlik . '__">';
    madde_satiri_ciz($ad . '[__R' . $derinlik . '__]', '', '', $a, $cevrilir ? array_fill_keys(CEVIRI_DILLERI, '') : null);
    echo '</template>';
    echo '<button type="button" class="pbtn pbtn--ikincil pbtn--kucuk pliste__ekle" data-liste-ekle>' . ikon_html('fi-plus') . '<span>' . e($oge) . ' ekle</span></button>';
    echo '</div>';
}

/** Madde girdisi: tek satır, 'uzun' => true ise paragraf kutusu. */
function madde_girdisi(array $a, string $ad, string $deger, string $etiket, string $ek): string
{
    return !empty($a['uzun'])
        ? '<textarea class="pf__girdi" name="' . e($ad) . '" rows="3" aria-label="' . e($etiket) . '"' . $ek . '>' . e($deger) . '</textarea>'
        : '<input type="text" class="pf__girdi" name="' . e($ad) . '" value="' . e($deger) . '" aria-label="' . e($etiket) . '"' . $ek . '>';
}

/** Madde satırı; $ceviri verilirse AR/GR girdileri aynı satırda gizli durur (dil seçimiyle görünür). */
function madde_satiri_ciz(string $onek, string $k, string $deger, array $a, ?array $ceviri = null): void
{
    ?>
    <div class="pmadde__satir" data-satir>
      <?php if ($ceviri === null): ?>
        <?= madde_girdisi($a, $onek . '[v]', $deger, $a['oge'] ?? 'Madde', ' data-seo-metin') ?>
      <?php else: ?>
        <span class="pf__dil" data-dil-kutu="tr"><?= madde_girdisi($a, $onek . '[v]', $deger, $a['oge'] ?? 'Madde', ' data-seo-metin') ?></span>
        <?php foreach ($ceviri as $dil => $c): ?>
          <span class="pf__dil" data-dil-kutu="<?= $dil ?>" hidden>
            <?php if ($deger !== ''): ?><span class="pdil__kaynak" dir="ltr" lang="tr"><?= e($deger) ?></span><?php endif; ?>
            <?= madde_girdisi($a, $onek . '[v__' . $dil . ']', $c, ($a['oge'] ?? 'Madde') . ' (' . MK_DIL_UZUN[$dil] . ')', ' lang="' . ($dil === 'gr' ? 'el' : 'ar') . '"' . ($dil === 'ar' ? ' dir="rtl"' : '')) ?>
          </span>
        <?php endforeach; ?>
      <?php endif; ?>
      <input type="hidden" name="<?= e($onek) ?>[__k]" value="<?= e($k) ?>">
      <span class="pliste__araclar">
        <span class="pliste__tut" data-satir-tut tabindex="0" role="button" title="Tutup sürükleyerek taşıyın" aria-label="Sırasını değiştir (ok tuşlarıyla taşıyın)"><?= ikon_html('fi-grip-dots-vertical') ?></span>
        <button type="button" class="pbtn-ikon pbtn-ikon--tehlike" data-satir-sil aria-label="Kaldır" title="Kaldır"><?= ikon_html('fi-trash') ?></button>
      </span>
    </div>
    <?php
}

/* ── Görsel alanı ve kütüphane ─────────────────────────────────────────── */

function gorsel_ciz(array $a, array $veri, string $onek, string $ad, string $id, string $yol, array $bag = []): void
{
    $altCevrilir = !empty($a['alt']) && isset($bag['dv']);
    $zorunlu = !empty($a['zorunlu']);
    $altAd   = !empty($a['alt']) ? alan_adi($onek, $a['alt']) : null;
    $altVal  = !empty($a['alt']) ? (string) yol_al($veri, $a['alt'], '') : '';
    ?>
    <div class="pgorsel<?= !empty($a['logo']) ? ' pgorsel--logo' . ($a['logo'] === 'koyu' ? ' pgorsel--koyu' : '') : ' pgorsel--genis' ?>" data-gorsel<?= $zorunlu ? ' data-zorunlu' : '' ?>>
      <input type="hidden" name="<?= e($ad) ?>" value="<?= e($yol) ?>" data-gorsel-deger>
      <button type="button" class="pgorsel__onizleme" data-gorsel-sec aria-label="<?= e($a['etiket']) ?> — görseli değiştir">
        <span data-gorsel-onizleme>
          <?php if ($yol !== ''): ?>
            <img src="<?= e(gorsel_onizleme($yol)) ?>" alt="" loading="lazy">
          <?php else: ?>
            <span class="pgorsel__bos"><?= ikon_html('fi-picture') ?>Görsel seçilmedi</span>
          <?php endif; ?>
        </span>
      </button>
      <div class="pgorsel__govde">
        <span class="pf__etiket"><?= e($a['etiket']) ?><?= $zorunlu ? ' <span class="pf__zorunlu" title="Zorunlu alan">*</span>' : '' ?></span>
        <span class="pgorsel__ad" data-gorsel-ad><?= e($yol !== '' ? basename($yol) : 'Görsel seçilmedi') ?></span>
        <div class="pgorsel__butonlar">
          <button type="button" class="pbtn pbtn--ikincil pbtn--kucuk" data-gorsel-sec><?= ikon_html('fi-picture') ?><span>Medya seç</span></button>
          <?php if (!$zorunlu): ?>
            <button type="button" class="pbtn pbtn--metin pbtn--kucuk" data-gorsel-kaldir<?= $yol === '' ? ' hidden' : '' ?>><?= ikon_html('fi-trash') ?><span>Kaldır</span></button>
          <?php endif; ?>
        </div>
        <?php if (!empty($a['ipucu'])): ?>
          <p class="pf__ipucu"><?= e($a['ipucu']) ?></p>
        <?php endif; ?>
        <?php if (!empty($a['oran'])): ?>
          <p class="pf__ipucu">Önerilen: <?= e($a['oran']) ?></p>
        <?php endif; ?>
        <?php if ($altAd !== null): ?>
          <div class="pgorsel__alt"<?= $altCevrilir ? ' data-dil-alan' : '' ?>>
          <div class="pf__bas"><label class="pf__etiket pf__etiket--kucuk" for="<?= e(alan_kimligi($altAd)) ?>">Görsel açıklaması</label>
            <?= $altCevrilir ? dil_secimi_html(['etiket' => 'Görsel açıklaması'], $altVal, $a['alt'], $bag['dv']) : '' ?></div>
          <div class="pf__dil" data-dil-kutu="tr"><input type="text" class="pf__girdi" id="<?= e(alan_kimligi($altAd)) ?>" name="<?= e($altAd) ?>" value="<?= e($altVal) ?>" placeholder="Görsel açıklaması" data-seo-alt></div>
          <?php foreach ($altCevrilir ? CEVIRI_DILLERI : [] as $dil): $c = (string) yol_al($bag['dv'][$dil] ?? [], $a['alt'], ''); ?>
            <div class="pf__dil" data-dil-kutu="<?= $dil ?>" hidden>
              <?= ceviri_notu_html('metin', $altVal, $c, yol_al($bag['dv'][$dil] ?? [], ceviri_iz_yolu($a['alt']))) ?>
              <input type="text" class="pf__girdi" name="<?= e(alan_adi($onek, ceviri_form_yolu($a['alt'], $dil))) ?>" value="<?= e($c) ?>" lang="<?= $dil === 'gr' ? 'el' : 'ar' ?>"<?= $dil === 'ar' ? ' dir="rtl"' : '' ?> aria-label="<?= e('Görsel açıklaması (' . MK_DIL_UZUN[$dil] . ')') ?>">
            </div>
          <?php endforeach; ?>
          </div>
          <p class="pf__ipucu">Görselde ne olduğunu kısaca yazın; görme engelli ziyaretçiler ve Google bu metni okur.</p>
        <?php endif; ?>
      </div>
    </div>
    <?php
}

/** Sitenin ikon kaydındaki adların panelde okunur karşılığı (yalnız içerikte seçilebilenler anlamlı). */
const SITE_IKON_ADLARI = [
    'tik' => 'Onay işareti', 'telefon' => 'Telefon', 'whatsapp' => 'WhatsApp', 'posta' => 'E-posta', 'fabrika' => 'Fabrika',
    'katman' => 'Katmanlar', 'olcek' => 'Ölçek', 'anahtar' => 'İngiliz anahtarı',
];

/** Görsel kütüphanesi (taban yollar): önce panelden yüklenenler (yeniden eskiye), sonra sitenin kendi görselleri. */
function gorsel_kutuphanesi(): array
{
    $yuklenen = [];
    foreach (glob(MK_ROOT . '/assets/img/yuklemeler/*-480.{webp,jpg}', GLOB_BRACE) ?: [] as $f) {
        $yuklenen[yukleme_yolu((string) preg_replace('~-480\.(webp|jpg)$~', '', substr($f, strlen(MK_ROOT . '/'))))] = filemtime($f);
    }
    arsort($yuklenen);
    $kod = kod_gorselleri();
    ksort($kod, SORT_NATURAL);
    return array_keys($yuklenen + $kod);
}

/* ── SEO analiz kutusu ─────────────────────────────────────────────────── */

/**
 * Google önizlemesi — SEO bölümünün başında. Puan ve öneriler aynı kartta, odak kelimenin
 * altında (seo_puan_ciz). JS ikisini de yazdıkça günceller (panel-icerik.js → seoPuani,
 * kurallar seo.php → seo_puani ile birebir).
 */
function seo_analiz_ciz(?array $seo): void
{
    if ($seo === null) {
        return;
    }
    $g      = $seo['girdi'];
    $site   = Content::load('site', 'tr');
    $ayar   = ['girdi' => array_diff_key($g, ['adlar' => 1]), 'adlar' => $g['adlar'] ?? [], 'alan' => MK_ORIGIN,
               'sablon' => !empty($g['sablonsuz']) ? '%s' : (string) ($site['seo']['baslik_sablonu'] ?? '%s'), 'varsayilan' => (string) ($site['seo']['varsayilan_aciklama'] ?? ''),
               'marka' => (string) ($site['unvan'] ?? '')];
    $baslik = duz((string) $g['baslik']);
    ?>
    <div class="pseo" aria-label="Google’da görünüm önizlemesi" data-seo="<?= e((string) json_encode($ayar, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>">
      <span class="pseo__site"><?= e((string) (Content::load('site', 'tr')['unvan'] ?? '')) ?></span>
      <span class="pseo__url" data-seo-url><?= e(MK_ORIGIN . ((string) $g['adres'] !== '' ? $g['adres'] : '/')) ?></span>
      <span class="pseo__baslik" data-seo-baslik><?= e($baslik !== '' ? $baslik : 'Başlık girilmedi') ?></span>
      <span class="pseo__aciklama" data-seo-aciklama><?= e((string) $g['aciklama'] !== '' ? (string) $g['aciklama'] : 'Açıklama girilmedi') ?></span>
    </div>
    <?php
}

/** SEO kartındaki puan: puan + önce düzeltilmesi gerekenler (JS yazdıkça günceller). */
function seo_puan_ciz(?array $seo): void
{
    if ($seo === null) {
        return;
    }
    $sonuc = seo_puani($seo['girdi']);
    $durum = ['iyi' => 'İyi', 'orta' => 'Geliştirilebilir', 'kotu' => 'Zayıf'];
    $sira  = ['kotu' => 0, 'orta' => 1, 'iyi' => 2];
    $kontroller = $sonuc['kontroller'];
    usort($kontroller, static fn(array $x, array $y): int => $sira[$x['durum']] <=> $sira[$y['durum']]);
    ?>
    <div class="pseo-puan">
      <div class="pseo__ust">
        <span class="pseo__puan pseo__puan--<?= e($sonuc['durum']) ?>" data-seo-puan><?= $sonuc['puan'] ?></span>
        <div>
          <strong class="pseo__durum" data-seo-durum>SEO puanı: <?= e($durum[$sonuc['durum']]) ?></strong>
          <p class="pf__ipucu">Yazdıkça güncellenir; aşağıdaki önerileri tamamladıkça yükselir.</p>
        </div>
      </div>
      <ul class="pseo__liste" data-seo-liste>
        <?php foreach ($kontroller as $k): ?>
          <li class="pseo__kontrol pseo__kontrol--<?= e($k['durum']) ?>"><?= e($k['metin']) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php
}

/** Site Ayarları › Site Kimliği: ana sayfanın Google önizlemesi — alanlar değiştikçe JS günceller. */
function site_onizleme_ciz(): void
{
    $site     = icerik_oku('site');
    $ana      = icerik_oku('home')['meta'] ?? [];
    $aciklama = trim((string) ($ana['description'] ?? ''));
    ?>
    <div class="pseo" data-site-onizleme data-ana="<?= e(duz((string) ($ana['title'] ?? ''))) ?>" data-aciklama="<?= e($aciklama) ?>">
      <span class="pseo__site" data-o-ad><?= e((string) ($site['unvan'] ?? '')) ?></span>
      <span class="pseo__url" data-o-adres><?= e(MK_ORIGIN . '/') ?></span>
      <span class="pseo__baslik" data-o-baslik><?= e(duz((string) ($ana['title'] ?? '')) ?: site_basligi('')) ?></span>
      <span class="pseo__aciklama" data-o-aciklama><?= e($aciklama !== '' ? $aciklama : (string) ($site['seo']['varsayilan_aciklama'] ?? '')) ?></span>
    </div>
    <p class="pf__ipucu">Bu yalnız bir önizlemedir; Google başlığı ve açıklamayı bazen kendi seçtiği metinle değiştirir.</p>
    <?php
}

/** Header ekranı: sitedeki üst barın küçük kopyası; yazılar formdaki alanlardan canlı dolar (panel-icerik.js › data-canli). */
function header_onizleme_ciz(): void
{
    $u = icerik_oku('common')['ust'] ?? [];
    $y = static fn(string $k): string => ' data-canli="' . e(alan_adi('f[common]', 'ust.' . $k)) . '">' . e((string) ($u[$k] ?? ''));
    ?>
    <div class="phdr" aria-hidden="true">
      <div class="phdr__bar">
        <img class="phdr__logo" src="<?= e(asset('assets/img/brand/logo-yatay.png')) ?>" alt="" width="657" height="200">
        <span class="phdr__nav">
          <span class="phdr__grup">
            <span<?= $y('kurumsal') ?></span><?= ikon_html('fi-angle-small-down') ?>
            <span class="phdr__alt"><span<?= $y('hakkimizda') ?></span><span<?= $y('sss') ?></span><span<?= $y('blog') ?></span></span>
          </span>
          <span<?= $y('paketler') ?></span>
          <span<?= $y('hazir') ?></span>
          <span<?= $y('nasil') ?></span>
          <span<?= $y('diyet') ?></span>
        </span>
        <span class="phdr__dugme"><span<?= $y('iletisim') ?></span><span class="phdr__ok"><?= ikon_html('fi-arrow-small-right') ?></span></span>
      </div>
    </div>
    <?php
}

/** Site Ayarları › Site Kimliği: SEO durumu — arama motoru dosyaları ve sayfaların puanı. */
function seo_durum_ciz(): void
{
    $acik  = (bool) (icerik_oku('site')['seo']['indekslensin'] ?? true);
    $liste = seo_sayfalari();
    $ort   = $liste ? (int) round(array_sum(array_map(static fn(array $o): int => $o['sonuc']['puan'], $liste)) / count($liste)) : 0;
    $eksik = count(array_filter($liste, static fn(array $o): bool => $o['sonuc']['durum'] !== 'iyi'));
    $adres = count(site_haritasi_adresleri());
    ?>
    <dl class="pdurum">
      <div><dt>Arama motorlarına açık</dt><dd><span class="prozet <?= $acik ? 'prozet--ok' : 'prozet--yeni' ?>"><?= $acik ? 'Açık' : 'Kapalı' ?></span></dd></div>
      <div><dt>Ortalama SEO puanı</dt><dd><strong><?= $ort ?>/100</strong> · <?= $eksik ?> sayfa geliştirilebilir</dd></div>
      <div><dt>Site haritası</dt><dd><a href="<?= e(url('/sitemap.xml', 'tr')) ?>" target="_blank" rel="noopener">sitemap.xml</a> · <?= $adres ?> adres</dd></div>
      <div><dt>robots.txt</dt><dd><a href="<?= e(url('/robots.txt', 'tr')) ?>" target="_blank" rel="noopener">robots.txt</a></dd></div>
    </dl>
    <div class="pdurum__araclar">
      <a class="pbtn pbtn--ikincil pbtn--kucuk" href="<?= e(panel_url('seo')) ?>"><?= ikon_html('fi-search') ?><span>SEO ekranını aç</span></a>
      <a class="pbtn pbtn--ikincil pbtn--kucuk" href="<?= e(panel_url('seo') . '?section=redirects') ?>"><?= ikon_html('fi-arrow-small-right') ?><span>Yönlendirmeler</span></a>
    </div>
    <?php
}

/** Tek görsel penceresi — sayfadaki TÜM görsel alanları bunu açar. */
function medya_modali(): void
{
    ?>
    <dialog class="pmodal" id="medya-modal" aria-labelledby="medya-modal-baslik"
            data-yukle-url="<?= e(panel_url('upload')) ?>" data-jeton="<?= e(oturum_jeton()) ?>">
      <div class="pmodal__bas">
        <h2 id="medya-modal-baslik">Görsel seçin</h2>
        <button type="button" class="pbtn-ikon" data-modal-kapat aria-label="Kapat"><?= ikon_html('fi-cross-small') ?></button>
      </div>
      <div class="pmodal__govde">
        <label class="pyukle">
          <input type="file" accept="image/jpeg,image/png,image/webp" data-yukle-dosya>
          <span class="pyukle__ikon"><?= ikon_html('fi-cloud-upload-alt') ?></span>
          <span class="pyukle__metin">
            <strong>Bilgisayarınızdan yeni görsel yükleyin</strong>
            <span>JPG, PNG veya WEBP · en fazla 8 MB · büyük görseller otomatik küçültülür</span>
          </span>
        </label>
        <p class="pyukle__durum" data-yukle-durum role="status" aria-live="polite"></p>
        <p class="pmodal__ara-baslik">Kütüphanedeki görseller</p>
        <div class="pmodal__izgara" data-medya-izgara>
          <?php foreach (gorsel_kutuphanesi() as $yol): ?>
            <button type="button" class="pmedya" data-medya-yol="<?= e($yol) ?>" data-medya-url="<?= e(gorsel_onizleme($yol)) ?>" title="<?= e(basename($yol)) ?>">
              <img src="<?= e(gorsel_onizleme($yol, 480)) ?>" alt="" loading="lazy">
              <span><?= e(basename($yol)) ?></span>
            </button>
          <?php endforeach; ?>
        </div>
      </div>
    </dialog>
    <?php
}
