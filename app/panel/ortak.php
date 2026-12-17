<?php
declare(strict_types=1);

/**
 * SİTE + PANEL ORTAK — iki giriş noktası da yükler (lib/cekirdek.php ve app/helpers.php).
 * Burada url()/asset() gibi tarafa özgü yardımcı KULLANILMAZ (site ile panelin url()'si farklı).
 */

/** Önizleme bağlantısının ömrü (saniye). */
const ONIZLEME_OMRU = 3600;

/**
 * Panelin "Önizle" düğmesiyle storage/onizleme'ye bırakılan proje kopyası: taslak ya da
 * kaydedilmemiş hâli. Jeton tahmin edilemez (128 bit) ve bir saat geçerlidir; sayfa noindex basılır.
 */
function onizleme_oku(string $jeton): ?array
{
    if (preg_match('/^[a-f0-9]{32}$/', $jeton) !== 1) {
        return null;
    }
    $yol = MK_ROOT . '/storage/onizleme/' . $jeton . '.json';
    if (!is_file($yol) || filemtime($yol) < time() - ONIZLEME_OMRU) {
        return null;
    }
    $veri = json_decode((string) file_get_contents($yol), true);
    return is_array($veri) ? $veri : null;
}

/** Bulunamayan adres kaydı (panel › SEO › Bulunamayan adresler). */
const BULUNAMADI_KAYDI = MK_ROOT . '/storage/404.json';

/**
 * 404 dönen adresi sayar: adres => ['sayi', 'ilk', 'son', 'kaynak' (gelinen site)]. Ziyaretçi bilgisi (IP)
 * tutulmaz. Dosya/araç istekleri (uzantılı adresler: .php, .png …) ve panel adresleri sayılmaz; en fazla
 * 300 adres tutulur, taşınca en eski görülen atılır. Kayıt tutulamaması sayfayı etkilemez.
 */
function bulunamadi_kaydet(string $yol): void
{
    $yol = '/' . trim($yol, '/');
    if (strlen($yol) > 200 || preg_match('~\.[a-z0-9]{1,5}$~i', $yol) || preg_match('~^/(admin|storage|app|content)(/|$)~', $yol)) {
        return;
    }
    $f = @fopen(BULUNAMADI_KAYDI, 'c+');
    if ($f === false) {
        return;
    }
    flock($f, LOCK_EX);
    $liste = json_decode((string) stream_get_contents($f), true) ?: [];
    $simdi = time();
    $kaynak = (string) parse_url((string) ($_SERVER['HTTP_REFERER'] ?? ''), PHP_URL_HOST);
    $k = $liste[$yol] ?? ['sayi' => 0, 'ilk' => $simdi, 'kaynak' => ''];
    $k['sayi']++;
    $k['son'] = $simdi;
    if ($kaynak !== '') {
        $k['kaynak'] = $kaynak;
    }
    $liste[$yol] = $k;
    if (count($liste) > 300) {
        uasort($liste, static fn(array $a, array $b): int => $b['son'] <=> $a['son']);
        $liste = array_slice($liste, 0, 300, true);
    }
    ftruncate($f, 0);
    rewind($f);
    fwrite($f, (string) json_encode($liste, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    flock($f, LOCK_UN);
    fclose($f);
    @chmod(BULUNAMADI_KAYDI, 0666);
}

/* ── Görseller (Kırmaksan, 2026-12-17) ──────────────────────────────────────
   İçerikteki görsel değeri sitenin doğrudan bastığı GERÇEK dosya yoludur: "assets/img/<ad>.<jpg|png|webp>".
   Koddan gelen görseller assets/img kökünde tek dosyadır. Panelden yüklenenler assets/img/yuklemeler/ altında
   genişlik varyantlarıyla durur: <ad>-<480|960|1440|2000>.<webp|jpg>; içerikte 1440 (yoksa en yakın) varyantın
   yolu saklanır, böylece site şablonları ek kural bilmeden basar. Panel önizlemesi küçük varyantı okur. */

const GORSEL_DESENI   = '~^assets/img/(?:yuklemeler/)?[A-Za-z0-9._-]+\.(?:jpe?g|png|webp)$~';
const YUKLEME_DESENI  = '~^(assets/img/yuklemeler/[a-z0-9._-]+)-(?:480|960|1440|2000)\.(?:webp|jpg)$~';
const GORSEL_GENISLIK = [480, 960, 1440, 2000];

/** Yüklenen görselin varyantsız kökü ("assets/img/yuklemeler/<ad>") ya da null (koddan gelen tek dosya). */
function yukleme_koku(string $yol): ?string
{
    return preg_match(YUKLEME_DESENI, $yol, $m) === 1 ? $m[1] : null;
}

/** İstenen genişliğe en uygun dosya (assets/img/... göreli) ya da null. Tek dosyalı görselde o dosya döner. */
function gorsel_varyant(string $yol, int $w): ?string
{
    $kok = yukleme_koku($yol);
    if ($kok === null) {
        return is_file(MK_ROOT . '/' . $yol) ? $yol : null;
    }
    foreach (['webp', 'jpg'] as $uzanti) {
        if (is_file(MK_ROOT . "/$kok-$w.$uzanti")) {
            return "$kok-$w.$uzanti";
        }
    }
    return null;
}

/** Yüklenen görselin içerikte saklanacak yolu: 1440 varyantı, yoksa en yakını. */
function yukleme_yolu(string $kok): string
{
    foreach ([1440, 2000, 960, 480] as $w) {
        if (($v = gorsel_varyant($kok . '-480.jpg', $w)) !== null) {
            return $v;
        }
    }
    return $kok . '-1440.jpg';
}

/** Değer geçerli bir görsel mi: izinli biçim + dosyası (yüklenense en az bir varyantı) var. */
function gorsel_var(string $yol): bool
{
    if (preg_match(GORSEL_DESENI, $yol) !== 1 || str_contains($yol, '..')) {
        return false;
    }
    foreach (GORSEL_GENISLIK as $w) {
        if (gorsel_varyant($yol, $w) !== null) {
            return true;
        }
    }
    return false;
}

/* ── Zengin metin (sözleşmeler) ─────────────────────────────────────────── */

/** Yazı alanında metin rengi seçilmez (Kırmaksan paleti: beyaz, #212121, kırmızı yalnız Teklif Al ve logoda). */
const ZENGIN_RENKLER = [];

/**
 * Panelin yazı alanından gelen HTML'i izinli etiketlere indirger:
 * p, h2, h3, strong, em, u, ul, ol, li, a[href], br, SSS kutusu (dl > dt/dd, yalnız düz metin), görsel
 * (figure > img[src, alt] + figcaption; yalnız sitenin görsel klasörlerindeki var olan dosya) ve tablo
 * (table > thead/tbody > tr > th/td, hücrede yalnız satır içi biçim). Öznitelikler atılır; kalanlar yalnız
 * sınıf listesinden: renk (span.renk-*, ZENGIN_RENKLER) ve hizalama (p/h2/h3.hiza-*). Bağlantı yalnız
 * http(s), mailto, tel ya da site içi (/) olabilir. Kayıtta ve sitede basılırken çalışır.
 */
function zengin_temizle(string $html): string
{
    if (trim($html) === '') {
        return '';
    }
    $kaynak = new DOMDocument();
    $eski   = libxml_use_internal_errors(true);
    $kaynak->loadHTML('<?xml encoding="UTF-8"><body>' . $html . '</body>', LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();
    libxml_use_internal_errors($eski);
    $govde = $kaynak->getElementsByTagName('body')->item(0);
    if ($govde === null) {
        return '';
    }

    $hedef    = new DOMDocument('1.0', 'UTF-8');
    $bloklar  = [];
    $satir    = null;   // üst düzeyde başıboş kalan metni toplayan paragraf
    foreach (zengin_cocuklar($govde, $hedef, 'kok') as $d) {
        if ($d instanceof DOMElement && in_array($d->tagName, ['p', 'h2', 'h3', 'ul', 'ol', 'dl', 'figure', 'table'], true)) {
            $satir     = null;
            $bloklar[] = $d;
            continue;
        }
        if ($satir === null) {
            $satir     = $hedef->createElement('p');
            $bloklar[] = $satir;
        }
        $satir->appendChild($d);
    }

    // SSS yazının sonunda tek kutu: bütün soru–yanıt çiftleri en alta toplanır
    $sss = null;
    foreach ($bloklar as $i => $d) {
        if ($d->tagName === 'dl') {
            if ($sss === null) {
                $sss = $d;
            } else {
                while ($d->firstChild) {
                    $sss->appendChild($d->firstChild);
                }
            }
            unset($bloklar[$i]);
        }
    }
    if ($sss !== null) {
        $bloklar[] = $sss;
    }

    $cikti = [];
    foreach ($bloklar as $d) {
        if ($d->tagName === 'figure' || trim($d->textContent) !== '') {   // görselin metni olmayabilir
            $cikti[] = $hedef->saveHTML($d);
        }
    }
    return implode("\n", $cikti);
}

/**
 * Bir düğümün çocuklarını hedef belgeye izinli hâlleriyle kopyalar.
 * $yer: kok (bloklar serbest) | satir (yalnız satır içi) | liste (yalnız li) | li (satır içi + iç liste)
 */
function zengin_cocuklar(DOMNode $kaynak, DOMDocument $hedef, string $yer): array
{
    static $at = ['script', 'style', 'iframe', 'object', 'embed', 'noscript', 'template', 'svg', 'math',
                  'head', 'title', 'meta', 'link', 'form', 'input', 'button', 'select', 'textarea', 'img', 'video', 'audio'];
    static $es = ['b' => 'strong', 'i' => 'em', 'h1' => 'h2', 'h4' => 'h3', 'h5' => 'h3', 'h6' => 'h3',
                  'div' => 'p', 'blockquote' => 'p', 'section' => 'p', 'article' => 'p'];

    $sonuc = [];
    foreach ($kaynak->childNodes as $n) {
        if ($n instanceof DOMText) {
            $sonuc[] = $hedef->createTextNode($n->data);
            continue;
        }
        if (!$n instanceof DOMElement) {
            continue;   // yorumlar vb.
        }
        $ad = strtolower($n->tagName);
        if (in_array($ad, ['figure', 'img'], true) && $yer === 'kok') {
            $gorsel = zengin_gorsel($n, $hedef);
            if ($gorsel !== null) {
                $sonuc[] = $gorsel;
            }
            continue;
        }
        if (in_array($ad, $at, true)) {
            continue;
        }
        $ad = $es[$ad] ?? $ad;

        if ($ad === 'br') {
            $sonuc[] = $hedef->createElement('br');
        } elseif ($ad === 'li' && $yer === 'liste') {
            $sonuc[] = zengin_sar($hedef, 'li', zengin_cocuklar($n, $hedef, 'li'));
        } elseif (in_array($ad, ['p', 'h2', 'h3', 'li'], true) && $yer === 'kok') {
            $blok = zengin_sar($hedef, $ad === 'li' ? 'p' : $ad, zengin_cocuklar($n, $hedef, 'satir'));
            if (preg_match('/(?:^|\s)(hiza-(?:orta|sag|iki))(?:\s|$)/', $n->getAttribute('class'), $h) === 1) {
                $blok->setAttribute('class', $h[1]);
            }
            $sonuc[] = $blok;
        } elseif ($ad === 'table' && $yer === 'kok') {
            if (($tablo = zengin_tablo($n, $hedef)) !== null) {
                $sonuc[] = $tablo;
            }
        } elseif (in_array($ad, ['ul', 'ol'], true) && in_array($yer, ['kok', 'li'], true)) {
            $sonuc[] = zengin_sar($hedef, $ad, zengin_cocuklar($n, $hedef, 'liste'));
        } elseif ($ad === 'dl' && $yer === 'kok') {
            $sonuc[] = zengin_sss($n, $hedef);
        } elseif (in_array($ad, ['strong', 'em', 'u'], true)) {
            $sonuc[] = zengin_sar($hedef, $ad, zengin_cocuklar($n, $hedef, 'satir'));
        } elseif ($ad === 'span' && ZENGIN_RENKLER !== [] && preg_match('/(?:^|\s)renk-(' . implode('|', array_keys(ZENGIN_RENKLER)) . ')(?:\s|$)/', $n->getAttribute('class'), $r) === 1) {
            $span = zengin_sar($hedef, 'span', zengin_cocuklar($n, $hedef, 'satir'));
            $span->setAttribute('class', 'renk-' . $r[1]);
            $sonuc[] = $span;
        } elseif ($ad === 'a' && ($href = zengin_adres($n->getAttribute('href'))) !== '') {
            $a = zengin_sar($hedef, 'a', zengin_cocuklar($n, $hedef, 'satir'));
            $a->setAttribute('href', $href);
            $sonuc[] = $a;
        } else {
            // İzinsiz ya da yerinde olmayan öğe: kabuğu atılır, içi korunur
            array_push($sonuc, ...zengin_cocuklar($n, $hedef, $yer));
        }
    }

    if ($yer !== 'liste') {
        return $sonuc;
    }
    // Liste içinde li dışında kalanlar tek bir maddede toplanır
    $maddeler = [];
    $acik     = null;
    foreach ($sonuc as $d) {
        if ($d instanceof DOMElement && $d->tagName === 'li') {
            $acik       = null;
            $maddeler[] = $d;
            continue;
        }
        if ($acik === null) {
            $acik       = $hedef->createElement('li');
            $maddeler[] = $acik;
        }
        $acik->appendChild($d);
    }
    return array_values(array_filter($maddeler, static fn(DOMElement $li): bool => trim($li->textContent) !== ''));
}

/**
 * Yazıdaki görsel: <figure><img src="assets/img/…" alt="…"><figcaption>…</figcaption></figure>.
 * Yalnız sitenin görsel klasöründeki var olan dosya kalır (panel editörü önüne site kökünü ekler, burada atılır);
 * dış adres, data: ve başka öznitelikler atılır. Açıklama (alt) boşsa boş kalır, kayıtta uyarı verilir.
 */
function zengin_gorsel(DOMElement $el, DOMDocument $hedef): ?DOMElement
{
    $img = strtolower($el->tagName) === 'img' ? $el : ($el->getElementsByTagName('img')->item(0));
    if (!$img instanceof DOMElement) {
        return null;
    }
    $src = trim($img->getAttribute('src'));
    $src = (string) preg_replace('~^(?:https?://[^/]+)?' . preg_quote(BASE_PATH, '~') . '/~', '', $src);
    $src = ltrim((string) preg_replace('~\?.*$~', '', $src), '/');
    if (!gorsel_var($src)) {
        return null;
    }
    $figure = $hedef->createElement('figure');
    $yeni   = $hedef->createElement('img');
    $yeni->setAttribute('src', $src);
    $yeni->setAttribute('alt', trim((string) preg_replace('/\s+/u', ' ', $img->getAttribute('alt'))));
    $figure->appendChild($yeni);
    $alt = $el->getElementsByTagName('figcaption')->item(0);
    if ($alt instanceof DOMElement && ($metin = trim($alt->textContent)) !== '') {
        $figure->appendChild($hedef->createElement('figcaption'))->appendChild($hedef->createTextNode($metin));
    }
    return $figure;
}

/** Tablo: satırlar thead/tbody/tfoot içinden ya da doğrudan; hücrede satır içi biçim. Baştaki tümü th satırı başlık olur. */
function zengin_tablo(DOMElement $tablo, DOMDocument $hedef): ?DOMElement
{
    $satirlar = [];
    foreach ($tablo->childNodes as $c) {
        if (!$c instanceof DOMElement) {
            continue;
        }
        $grup = in_array(strtolower($c->tagName), ['thead', 'tbody', 'tfoot'], true) ? $c->childNodes : [$c];
        foreach ($grup as $tr) {
            if (!$tr instanceof DOMElement || strtolower($tr->tagName) !== 'tr') {
                continue;
            }
            $hucreler = [];
            foreach ($tr->childNodes as $h) {
                if ($h instanceof DOMElement && in_array($ad = strtolower($h->tagName), ['th', 'td'], true)) {
                    $hucreler[] = zengin_sar($hedef, $ad, zengin_cocuklar($h, $hedef, 'satir'));
                }
            }
            if ($hucreler) {
                $satirlar[] = zengin_sar($hedef, 'tr', $hucreler);
            }
        }
    }
    if (!$satirlar) {
        return null;
    }
    $yeni = $hedef->createElement('table');
    $ilk  = $satirlar[0];
    $bas  = true;
    foreach ($ilk->childNodes as $h) {
        $bas = $bas && $h->nodeName === 'th';
    }
    if ($bas && count($satirlar) > 1) {
        $yeni->appendChild(zengin_sar($hedef, 'thead', [array_shift($satirlar)]));
    }
    $yeni->appendChild(zengin_sar($hedef, 'tbody', $satirlar));
    return $yeni;
}

/** SSS kutusu: yalnız düz metinli soru (dt) – yanıt (dd) çiftleri; soru ya da yanıtı boş çift atılır. */
function zengin_sss(DOMElement $dl, DOMDocument $hedef): DOMElement
{
    $kutu = $hedef->createElement('dl');
    $soru = null;
    foreach ($dl->childNodes as $c) {
        if (!$c instanceof DOMElement) {
            continue;
        }
        $metin = trim((string) preg_replace('/\s+/u', ' ', $c->textContent));
        $ad    = strtolower($c->tagName);
        if ($ad === 'dt') {
            $soru = $metin;
        } elseif ($ad === 'dd' && $soru !== null && $soru !== '' && $metin !== '') {
            $kutu->appendChild($hedef->createElement('dt'))->appendChild($hedef->createTextNode($soru));
            $kutu->appendChild($hedef->createElement('dd'))->appendChild($hedef->createTextNode($metin));
            $soru = null;
        }
    }
    return $kutu;
}

function zengin_sar(DOMDocument $hedef, string $ad, array $cocuklar): DOMElement
{
    $el = $hedef->createElement($ad);
    foreach ($cocuklar as $c) {
        $el->appendChild($c);
    }
    return $el;
}

/** Bağlantı adresi: http(s), mailto, tel ya da site içi yol; değilse boş. */
function zengin_adres(string $href): string
{
    $href = trim($href);
    return preg_match('~^(https?://[^\s<>"]+|mailto:[^\s<>"]+|tel:[+\d\s-]+|/(?!/)[^\s<>"]*)$~i', $href) === 1 ? $href : '';
}

/* ── Blog (site ve panel) ─────────────────────────────────────────────── */

/** Türkçe tarih: 2026-09-07 → 7 Eylül 2026 */
function tr_date(string $iso): string
{
    $ay = [1 => 'Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran',
           'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
    $ts = strtotime($iso);
    if ($ts === false) {
        return $iso;
    }
    return date('j', $ts) . ' ' . $ay[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

/** Türkçe karakterleri çevirip URL'ye uygun kısa ad üretir: "Teşvik Yönetimi 2" → "tesvik-yonetimi-2" */
function slug_uret(string $s): string
{
    $s = strtr($s, ['ç' => 'c', 'Ç' => 'c', 'ğ' => 'g', 'Ğ' => 'g', 'ı' => 'i', 'I' => 'i', 'İ' => 'i',
                    'ö' => 'o', 'Ö' => 'o', 'ş' => 's', 'Ş' => 's', 'ü' => 'u', 'Ü' => 'u']);
    $s = mb_strtolower($s, 'UTF-8');
    $s = (string) preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim($s, '-');
}

/** Yazının düz metni (etiketsiz, tek boşluklu): okuma süresi, SEO ve özet için. */
/**
 * Paragraf alanı (Hakkımızda metni, hizmet paragrafları) panelde araç çubuklu editörle yazılır ve HTML olarak saklanır.
 * Eski kayıt paragraf dizisiydi: her öğe <p> olur, içindeki [metin](sayfa) bağlantısı <a href="/sayfa"> olur
 * HTML gelirse olduğu gibi döner.
 */
function paragraf_html(mixed $deger): string
{
    if (!is_array($deger)) {
        return is_scalar($deger) ? (string) $deger : '';
    }
    $html = '';
    foreach ($deger as $p) {
        $p = htmlspecialchars(trim((string) $p), ENT_QUOTES, 'UTF-8');
        if ($p !== '') {
            $html .= '<p>' . preg_replace('/\[([^\]]+)\]\(([a-z0-9-]+)\)/u', '<a href="/$2">$1</a>', $p) . '</p>';
        }
    }
    return $html;
}

function yazi_metni(array $yazi): string
{
    $duz = strip_tags(str_replace('<', ' <', (string) ($yazi['icerik'] ?? '')));
    return trim((string) preg_replace('/\s+/u', ' ', html_entity_decode($duz, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
}

/** Kartlarda ve Google açıklamasında: yazının ilk cümleleri, kelime sınırında kesilir. */
function yazi_ozet(array $yazi, int $limit = 160): string
{
    $metin = yazi_metni($yazi);
    if (mb_strlen($metin, 'UTF-8') <= $limit) {
        return $metin;
    }
    $kesit  = mb_substr($metin, 0, $limit, 'UTF-8');
    $bosluk = mb_strrpos($kesit, ' ', 0, 'UTF-8');
    if ($bosluk !== false && $bosluk >= (int) ($limit * 0.6)) {
        $kesit = mb_substr($kesit, 0, $bosluk, 'UTF-8');
    }
    return rtrim($kesit, " ,;:.!?-") . '…';
}

/** Yazının yayın durumu: taslak (sitede yok), zamanlandi (tarihi ileride; o gün kendiliğinden yayına girer), yayinda. */
function yazi_durumu(array $yazi): string
{
    if (($yazi['durum'] ?? '') === 'taslak') {
        return 'taslak';
    }
    return (string) ($yazi['date'] ?? '') > date('Y-m-d') ? 'zamanlandi' : 'yayinda';
}

/** Eksik alanları tamamlar; özet boşsa metnin ilk cümleleri. */
function yazi_hazirla(array $y): array
{
    $y += ['slug' => '', 'title' => '', 'date' => date('Y-m-d'), 'kategori' => '', 'image' => '', 'image_alt' => '', 'icerik' => ''];
    if (trim((string) ($y['ozet'] ?? '')) === '') {
        $y['ozet'] = yazi_ozet($y);
    }
    return $y;
}
