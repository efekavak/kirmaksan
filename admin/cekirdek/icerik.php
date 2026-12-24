<?php
declare(strict_types=1);

/**
 * İçerik yazma katmanı — panelin content/{tr,en}/*.json dosyalarına yazdığı TEK yer.
 *
 * Site tarafı (app/content.php) salt okur; panel buradan yazar. Kurallar:
 *  - Yazmadan önce mevcut dosyanın kopyası storage/surumler/ altına alınır (dosya başına
 *    son SURUM_SAKLA adet). Her düzenleme ekranının "Geçmiş"i bunlardan okunur (surumler.php).
 *  - Yazma atomik: aynı klasörde geçici dosya + rename. Site yarım dosya okumaz.
 *  - Panel yalnız Türkçe METNİ düzenler. Dilden bağımsız alanlar (görsel, ikon, bağlantı,
 *    tarih, seçim) İngilizce dosyaya da yazılır; listelerde eklenen/silinen/taşınan öğe
 *    İngilizcede de aynı yere gider. Böylece iki dil yapısal olarak hiç ayrışmaz.
 *
 * Şema alanı tanımı (admin/semalar/*.php):
 *   yol     Dosya köküne göre noktalı yol ('hero.slides', listede öğeye göre 'title')
 *   tip     metin | uzun | paragraflar | liste_metin | liste | gorsel | ikon | baglanti
 *           | secim | onay | tarih | sss_secimi | bilgi
 *   etiket  Formdaki ad — sitedeki bölümün adıyla aynı dil
 *   ipucu, zorunlu, max (karakter), satir, vurgu (başlıkta *kelime* turuncu olur)
 *   liste:  alanlar (öğe alanları), oge (öğe adı), baslik_alan, min, max_oge, sabit, senkron
 *   gorsel: alt (alt metin alanının yolu), zorunlu, oran (ipucu metni)
 *   secim:  secenekler, varsayilan, tamsayi (değer dosyaya sayı olarak yazılır)
 */

const SURUM_SAKLA = 30;

/** Dilden bağımsız alan tipleri — İngilizce dosyaya da aynen yazılır. */
const ORTAK_TIPLER = ['gorsel', 'ikon', 'baglanti', 'secim', 'onay', 'tarih', 'sss_secimi'];

/* ── Dosya okuma / yazma ───────────────────────────────────────────────── */

function icerik_yolu(string $dosya, string $dil): string
{
    return MK_CONTENT . '/' . basename($dil) . '/' . basename($dosya) . '.json';
}

/** Ham okuma — sitenin Content önbelleğinden bağımsız, her çağrıda diskten. */
function icerik_oku(string $dosya, string $dil = 'tr'): array
{
    $yol = icerik_yolu($dosya, $dil);
    if (!is_file($yol)) {
        return [];
    }
    $veri = json_decode((string) file_get_contents($yol), true);
    return is_array($veri) ? $veri : [];
}

/** JSON'u dosyalardaki biçimle (2 boşluk girinti) üretir — git farkı gürültüsüz kalsın. */
function icerik_kodla(array $veri): string
{
    $json = json_encode($veri, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        throw new RuntimeException('İçerik kodlanamadı: ' . json_last_error_msg());
    }
    $json = (string) preg_replace_callback('/^(?: {4})+/m', static fn(array $m): string => str_repeat(' ', intdiv(strlen($m[0]), 2)), $json);
    return $json . "\n";
}

/** Değişiklik yoksa dokunmaz; varsa önce sürüm alır, sonra atomik yazar. */
function icerik_yaz(string $dosya, string $dil, array $veri): bool
{
    if (!in_array($dil, MK_LANGS, true)) {
        return false;
    }
    if ($dil !== 'tr') {
        $veri = ceviri_listele($veri);
    }
    $yol  = icerik_yolu($dosya, $dil);
    $json = icerik_kodla($veri);

    if (is_file($yol) && (string) file_get_contents($yol) === $json) {
        return false;
    }

    surum_al($dosya, $dil);

    $gecici = $yol . '.' . bin2hex(random_bytes(4)) . '.tmp';
    if (@file_put_contents($gecici, $json, LOCK_EX) === false) {
        throw new RuntimeException('İçerik dosyası yazılamadı (' . basename($yol) . '). Sunucuda content/ klasörünün yazma izni olmalı.');
    }
    @chmod($gecici, 0666);
    if (!@rename($gecici, $yol)) {
        @unlink($gecici);
        throw new RuntimeException('İçerik dosyası değiştirilemedi (' . basename($yol) . ').');
    }
    if (function_exists('islem_dosya')) {   // işlem kaydı: bu istekte değişen dosyalar
        islem_dosya($dosya, $dil);
    }
    return true;
}

/* ── Sürümler (otomatik yedek) ─────────────────────────────────────────── */

function surum_dizini(string $dosya, string $dil): string
{
    return MK_ROOT . '/storage/surumler/' . basename($dil) . '/' . basename($dosya);
}

function surum_al(string $dosya, string $dil): void
{
    $kaynak = icerik_yolu($dosya, $dil);
    if (!is_file($kaynak)) {
        return;
    }
    $dizin = surum_dizini($dosya, $dil);
    if (!is_dir($dizin)) {
        if (!@mkdir($dizin, 0777, true) && !is_dir($dizin)) {
            throw new RuntimeException('Yedek alınamadığı için kayıt yapılmadı: storage/ klasörünün yazma izni olmalı.');
        }
        // umask yüzünden 0755 kalmasın: sunucu kullanıcısı dışında (yerelde geliştirici)
        // de klasörü temizleyebilsin.
        foreach ([$dizin, dirname($dizin), dirname($dizin, 2)] as $d) {
            @chmod($d, 0777);
        }
    }
    $hedef = $dizin . '/' . date('Ymd-His') . '-' . bin2hex(random_bytes(2)) . '.json';
    if (!@copy($kaynak, $hedef)) {
        throw new RuntimeException('Yedek alınamadığı için kayıt yapılmadı.');
    }
    @chmod($hedef, 0666);

    $liste = glob($dizin . '/*.json') ?: [];
    rsort($liste);
    foreach (array_slice($liste, SURUM_SAKLA) as $eski) {
        @unlink($eski);
    }
}

/* ── Çöp kutusu ────────────────────────────────────────────────────────── */

const COP_OMRU = 30 * 86400;   // çöpteki kayıt 30 gün sonra kendiliğinden silinir

function cop_yolu(string $tur): string
{
    return MK_ROOT . '/storage/cop/' . basename($tur) . '.json';
}

/** Çöpteki kayıtlar, son silinen önce: [['id', 'ad', 'silindi', 'silen', 'veri'], …]. Süresi dolanlar atılır. */
function cop_oku(string $tur): array
{
    $yol   = cop_yolu($tur);
    $liste = is_file($yol) ? (json_decode((string) file_get_contents($yol), true) ?: []) : [];
    $kalan = array_values(array_filter($liste, static fn(array $k): bool => (int) ($k['silindi'] ?? 0) >= time() - COP_OMRU));
    if (count($kalan) !== count($liste)) {
        cop_yaz($tur, $kalan);
    }
    return $kalan;
}

function cop_yaz(string $tur, array $liste): void
{
    $dizin = dirname(cop_yolu($tur));
    if (!is_dir($dizin) && !@mkdir($dizin, 0777, true) && !is_dir($dizin)) {
        throw new RuntimeException('Çöp kutusuna yazılamadı: storage/ klasörünün yazma izni olmalı.');
    }
    @chmod($dizin, 0777);
    if (@file_put_contents(cop_yolu($tur), json_encode($liste, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX) === false) {
        throw new RuntimeException('Çöp kutusuna yazılamadı: storage/ klasörünün yazma izni olmalı.');
    }
    @chmod(cop_yolu($tur), 0666);
}

/** Kaydı çöpe koyar; geri yükleme için kimliğini döner. */
function cop_ekle(string $tur, string $ad, array $veri): string
{
    $id    = bin2hex(random_bytes(6));
    $liste = cop_oku($tur);
    array_unshift($liste, ['id' => $id, 'ad' => $ad, 'silindi' => time(), 'silen' => (string) (oturum_kullanici()['ad'] ?? ''), 'veri' => $veri]);
    cop_yaz($tur, $liste);
    return $id;
}

function cop_bul(string $tur, string $id): ?array
{
    foreach (cop_oku($tur) as $k) {
        if ($k['id'] === $id) {
            return $k;
        }
    }
    return null;
}

function cop_cikar(string $tur, string $id): void
{
    cop_yaz($tur, array_values(array_filter(cop_oku($tur), static fn(array $k): bool => $k['id'] !== $id)));
}

/** Kaydedilmemiş içeriği önizleme için bırakır; sitenin okuyacağı jetonu döner (app/helpers.php › onizleme_oku). */
function onizleme_kaydet(array $veri): string
{
    $dizin = MK_ROOT . '/storage/onizleme';
    if (!is_dir($dizin) && !@mkdir($dizin, 0777, true) && !is_dir($dizin)) {
        throw new RuntimeException('Önizleme hazırlanamadı: storage/ klasörünün yazma izni olmalı.');
    }
    @chmod($dizin, 0777);
    foreach (glob($dizin . '/*.json') ?: [] as $eski) {   // süresi dolanlar temizlenir
        if (filemtime($eski) < time() - ONIZLEME_OMRU) {
            @unlink($eski);
        }
    }
    $jeton = bin2hex(random_bytes(16));
    if (@file_put_contents("$dizin/$jeton.json", json_encode($veri, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX) === false) {
        throw new RuntimeException('Önizleme hazırlanamadı: storage/ klasörünün yazma izni olmalı.');
    }
    @chmod("$dizin/$jeton.json", 0666);
    return $jeton;
}


/* ── Noktalı yol ile okuma / yazma ─────────────────────────────────────── */

function yol_parcalari(string $yol): array
{
    return $yol === '' ? [] : explode('.', $yol);
}

function yol_al(mixed $veri, string $yol, mixed $varsayilan = null): mixed
{
    foreach (yol_parcalari($yol) as $p) {
        if (!is_array($veri) || !array_key_exists($p, $veri)) {
            return $varsayilan;
        }
        $veri = $veri[$p];
    }
    return $veri;
}

function yol_koy(array &$veri, string $yol, mixed $deger): void
{
    $parcalar = yol_parcalari($yol);
    if ($parcalar === []) {
        $veri = is_array($deger) ? $deger : [];
        return;
    }
    $ref = &$veri;
    foreach ($parcalar as $p) {
        if (!isset($ref[$p]) || !is_array($ref[$p])) {
            $ref[$p] = [];
        }
        $ref = &$ref[$p];
    }
    $ref = $deger;
}

/* ── Değer temizleme ve doğrulama ──────────────────────────────────────── */

function metin_temizle(mixed $gelen, array $a, string $etiket, array &$hatalar): string|array
{
    $tip = $a['tip'] === 'paragraflar' ? 'zengin' : $a['tip'];   // paragraf alanı da editörle yazılır, HTML saklanır
    $s   = is_scalar($gelen) ? (string) $gelen : '';
    $s   = str_replace(["\r\n", "\r"], "\n", $s);

    if ($tip === 'zengin') {   // biçimli yazı: izinli etiketler kalır
        $html = zengin_temizle($s);
        if (!empty($a['zorunlu']) && yazi_metni(['icerik' => $html]) === '') {
            $hatalar[] = "$etiket boş bırakılamaz.";
        }
        if (str_contains($html, ' alt="">')) {
            $hatalar[] = "$etiket: yazıdaki her görselin açıklamasını yazın (görme engelli ziyaretçiler ve Google bu metni okur).";
        }
        return $html;
    }
    $s   = strip_tags($s);
    $s   = (string) preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $s);

    $s   = $tip === 'metin' ? trim((string) preg_replace('/\s+/u', ' ', $s)) : trim($s);
    $max = (int) ($a['max'] ?? ($tip === 'metin' ? 300 : 3000));

    if (!empty($a['zorunlu']) && $s === '') {
        $hatalar[] = "$etiket boş bırakılamaz.";
    }
    if (mb_strlen($s) > $max) {
        $hatalar[] = "$etiket en fazla $max karakter olabilir (şu an " . mb_strlen($s) . ').';
    }
    return $s;
}

/** Görsel değeri: izinli klasörde, varyantları gerçekten var olan taban yol (app/ortak.php › gorsel_var). */
function gorsel_dogrula(string $yol, array $a, string $etiket, array &$hatalar): string
{
    $yol = trim(trim($yol), '/');
    if ($yol === '') {
        if (!empty($a['zorunlu'])) {
            $hatalar[] = "$etiket için bir görsel seçilmeli.";
        }
        return '';
    }
    if (!gorsel_var($yol)) {
        $hatalar[] = "$etiket: seçilen görsel bulunamadı. Lütfen yeniden seçin.";
        return '';
    }
    return $yol;
}

/** Sitenin ikon kaydındaki içerik ikonları (app/ikon.php); arayüz ikonları (oklar, kapat) seçilemez. */
function site_ikonlari(): array
{
    static $adlar = null;
    if ($adlar !== null) {
        return $adlar;
    }
    preg_match_all("/^\s{8}'([a-z-]+)'\s*=>/m", (string) file_get_contents(MK_ROOT . '/app/ikon.php'), $m);
    return $adlar = array_values(array_diff(array_unique($m[1]), ['ok', 'sag', 'kapat', 'asagi']));
}

/* ── İç bağlantılar ────────────────────────────────────────────────────── */

/**
 * Bağlantı seçimi için sitenin sayfaları: adres (sitedeki biçim, sonda / yok) => okunur ad.
 * Sabit sayfalar (app/panel/routes.php) + ana sayfa bölümleri + menü sayfaları (Fit, Pro, Bulk).
 */
function sayfa_secenekleri(): array
{
    static $liste = null;
    if ($liste !== null) {
        return $liste;
    }
    $liste = [];
    foreach ((require MK_ROOT . '/app/panel/routes.php')['tr'] as $slug => $ad) {
        $liste[$slug === '' ? '/' : '/' . $slug] = $ad;
    }
    return $liste;
}

/** Adres (slug) kullanımda mı? Sabit sayfaların, ürünlerin ve blog yazılarının adresleri dolu sayılır ($kapsam: 'urunler', 'blog'). */
function adres_kullanimda(string $slug, string $kapsam = ''): bool
{
    $dolu = array_map('strval', array_keys((require MK_ROOT . '/app/panel/routes.php')['tr']));
    $dolu = array_merge($dolu, ['en', 'ar', 'gr', 'admin', 'assets', 'content', 'storage', 'app', 'sitemap.xml', 'robots.txt']);
    $tam  = trim($kapsam . '/' . $slug, '/');
    if ($kapsam === 'urunler') {   // taslak ürünlerin adresleri de dolu sayılır
        foreach (icerik_oku('urunler')['urunler'] ?? [] as $u) {
            $dolu[] = 'urunler/' . (string) ($u['key'] ?? '');
        }
    }
    return in_array($tam, $dolu, true);
}

/* ── Çeviri (EN, AR, GR) ───────────────────────────────────────────────────
   TR asıl kayıttır; EN/AR/GR dosyaları yalnız çevrilen metin yapraklarını taşır (eksik/boş alan sitede TR görünür,
   app/veri.php › ceviri_bindir). Listeler TR ile aynı sıradadır. Her çevrilmiş alanın, çevrildiği andaki TR metninin
   kısa özeti kapsayan nesnenin `_tr` haritasında durur: TR metni sonradan değişirse çeviri "güncel değil" sayılır. */

const CEVIRI_DILLERI = ['en', 'ar', 'gr'];

/** Çeviri dosyasında yalnız sayı anahtarlı dizileri sıralı listeye çevirir; aradaki boş sıralar [] olur (TR ile hizalı kalsın). */
function ceviri_listele(mixed $v): mixed
{
    if (!is_array($v)) {
        return $v;
    }
    foreach ($v as $k => $x) {
        $v[$k] = ceviri_listele($x);
    }
    if ($v !== [] && !array_is_list($v) && array_filter(array_keys($v), 'is_string') === []) {
        $son = max(array_keys($v));
        $l   = [];
        for ($i = 0; $i <= $son; $i++) {
            $l[] = $v[$i] ?? [];
        }
        return $l;
    }
    return $v;
}
const CEVIRILI_TIPLER = ['metin', 'uzun', 'paragraflar', 'zengin', 'liste_metin'];

function ceviri_ozeti(mixed $v): string
{
    return substr(md5(is_string($v) ? $v : (string) json_encode($v, JSON_UNESCAPED_UNICODE)), 0, 12);
}

/** 'hero.baslik' → 'hero._tr.baslik' (özetin yolu) */
function ceviri_iz_yolu(string $yol): string
{
    $p = yol_parcalari($yol);
    $son = array_pop($p);
    return implode('.', array_merge($p, ['_tr', (string) $son]));
}

/**
 * Türkçesi çeviriden sonra değişen alanlar: [['dosya', 'dil', 'yol', 'tr'], …]. Her çevirinin `_tr` özeti bugünkü TR
 * metninin özetiyle karşılaştırılır (TR'de artık olmayan alan sayılmaz). Özet'te ve zilde listelenir.
 */
function eski_ceviriler(): array
{
    static $liste = null;
    if ($liste !== null) {
        return $liste;
    }
    $liste = [];
    $yuru  = static function (mixed $c, mixed $tr, string $yol, string $dosya, string $dil) use (&$yuru, &$liste): void {
        if (!is_array($c) || !is_array($tr)) {
            return;
        }
        foreach ((array) ($c['_tr'] ?? []) as $k => $iz) {
            if (array_key_exists($k, $tr) && isset($c[$k]) && $c[$k] !== '' && $iz !== ceviri_ozeti($tr[$k])) {
                $liste[] = ['dosya' => $dosya, 'dil' => $dil, 'yol' => ltrim("$yol.$k", '.'), 'tr' => $tr[$k]];
            }
        }
        foreach ($c as $k => $alt) {
            if ($k !== '_tr' && is_array($alt) && array_key_exists($k, $tr)) {
                $yuru($alt, $tr[$k], ltrim("$yol.$k", '.'), $dosya, $dil);
            }
        }
    };
    foreach (glob(MK_CONTENT . '/tr/*.json') ?: [] as $f) {
        $dosya = basename($f, '.json');
        $tr    = icerik_oku($dosya, 'tr');
        foreach (CEVIRI_DILLERI as $dil) {
            $yuru(icerik_oku($dosya, $dil), $tr, '', $dosya, $dil);
        }
    }
    return $liste;
}

/** Çevirinin düzenlendiği ekranın adresi (dosya + yol → panel ekranı). */
function ceviri_ekrani(string $dosya, string $yol): string
{
    $p = explode('.', $yol);
    if ($dosya === 'blog') {
        $slug = (string) (icerik_oku('blog')[(int) $p[0]]['slug'] ?? '');
        return panel_url('blog') . '?post=' . rawurlencode($slug);
    }
    if ($dosya === 'urunler' && ($p[0] ?? '') === 'urunler') {
        return panel_url('products') . '?section=' . rawurlencode((string) (icerik_oku('urunler')['urunler'][(int) ($p[1] ?? 0)]['key'] ?? ''));
    }
    if ($dosya === 'site') {
        return panel_url('settings') . '?section=' . (in_array($p[0] ?? '', ['seo', 'footer'], true) ? 'identity' : 'business');
    }
    $sayfa = ['home' => 'home', 'hakkimizda' => 'about', 'urunler' => 'products-page', 'servis' => 'service', 'referanslar' => 'references',
              'kariyer' => 'career', 'iletisim' => 'contact', 'blog-sayfa' => 'blog-page', 'bulunamadi' => 'not-found'][$dosya] ?? 'home';
    return panel_url('pages') . '?section=' . $sayfa;
}

/** Çeviri alanının doğrulama kuralı: zorunlu değil; karakter sınırı Türkçenin 1,5 katı (Yunanca ve Arapça daha uzun yazılır). */
function ceviri_siniri(array $a): array
{
    $a = array_diff_key($a, ['zorunlu' => true]);
    if (isset($a['max'])) {
        $a['max'] = (int) ceil((int) $a['max'] * 1.5);
    }
    return $a;
}

/** Formda çeviri alanının adı: son parçaya __<dil> eklenir ('hero.baslik' → 'hero.baslik__ar') */
function ceviri_form_yolu(string $yol, string $dil): string
{
    return $yol . '__' . $dil;
}

/** Alanın çeviri durumu: 'yok' (çeviri boş), 'eski' (TR değişmiş), 'tamam'; TR boşsa null */
function ceviri_durumu(mixed $tr, mixed $ceviri, ?string $iz): ?string
{
    $bos = static fn(mixed $v): bool => $v === null || $v === '' || $v === [] || (is_array($v) && array_filter($v, static fn($x) => trim((string) $x) !== '') === []);
    if ($bos($tr)) {
        return null;
    }
    if ($bos($ceviri)) {
        return 'yok';
    }
    return $iz !== null && $iz !== ceviri_ozeti($tr) ? 'eski' : 'tamam';
}

/** Bir metin alanının AR/GR değerlerini formdan alır; formda olmayan dile dokunmaz. */
function ceviri_birlestir(array $a, string $yol, array &$dv, array $post, array &$hatalar, string $etiket, mixed $eskiTr, mixed $yeniTr): void
{
    foreach (CEVIRI_DILLERI as $dil) {
        $gelen = yol_al($post, ceviri_form_yolu($yol, $dil));
        if ($gelen === null) {
            continue;
        }
        $dv[$dil] ??= [];
        if ($a['tip'] === 'liste_metin') {   // satırlar TR ile aynı sırada gelir; boş satır '' kalır (sıra korunur)
            $deger = [];
            foreach ((is_array($gelen) ? $gelen : []) as $v) {
                $deger[] = metin_temizle(is_scalar($v) ? $v : '', ['tip' => 'metin', 'max' => (int) ceil(((int) ($a['max'] ?? 200)) * 1.5)], $etiket . ' (' . MK_DIL_UZUN[$dil] . ')', $hatalar);
            }
            if (array_filter($deger, static fn(string $v): bool => $v !== '') === []) {
                $deger = '';
            }
        } else {
            $deger = metin_temizle($gelen, ceviri_siniri($a), $etiket . ' (' . MK_DIL_UZUN[$dil] . ')', $hatalar);
        }
        $eskiC  = yol_al($dv[$dil], $yol);
        $izYolu = ceviri_iz_yolu($yol);
        if ($deger === '' || $deger === []) {
            if ($eskiC !== null) {
                yol_sil($dv[$dil], $yol);
            }
            if (yol_al($dv[$dil], $izYolu) !== null) {
                yol_sil($dv[$dil], $izYolu);
            }
            continue;
        }
        $eskiIz = yol_al($dv[$dil], $izYolu);
        $iz = match (true) {
            $deger !== $eskiC   => ceviri_ozeti($yeniTr),   // çeviri şimdi yazıldı: bugünkü TR'ye göre
            $eskiIz !== null    => $eskiIz,                 // dokunulmadı: eski özet kalır (TR değiştiyse "güncel değil")
            default             => ceviri_ozeti($eskiTr),
        };
        yol_koy($dv[$dil], $yol, $deger);
        yol_koy($dv[$dil], $izYolu, $iz);
    }
}

/**
 * Gönderilen form alt ağacını şemaya göre TR'ye ve çevirilere ($dv = ['ar' => …, 'gr' => …]) işler.
 * Şemada olmayan anahtarlar korunur. Dilden bağımsız alanlar (görsel, ikon, seçim, tarih, bağlantı) yalnız TR'ye yazılır.
 *
 * @param array $eslemeler  Liste yolu => [eski indeks => yeni indeks]
 * @return array{0: array, 1: array}
 */
function sema_birlestir(array $alanlar, array $tr, array $dv, array $post, array &$hatalar, string $baglam = '', array &$eslemeler = [], string $onek = ''): array
{
    foreach ($alanlar as $a) {
        $hataOnce = count($hatalar);
        $tip = $a['tip'];
        if ($tip === 'bilgi' || $tip === 'seo_analiz') {
            continue;
        }
        $yol    = $a['yol'];
        $gelen  = yol_al($post, $yol);
        $etiket = $baglam !== '' ? $baglam . ' › ' . $a['etiket'] : $a['etiket'];
        $eskiTr = yol_al($tr, $yol);

        switch ($tip) {
            case 'metin':
            case 'uzun':
            case 'paragraflar':
            case 'zengin':
                $deger = metin_temizle($gelen, $a, $etiket, $hatalar);
                if (!empty($a['url']) && $deger !== '' && !preg_match('~^https://[^\s]+$~i', (string) $deger)) {
                    $hatalar[] = "$etiket https:// ile başlayan tam bir adres olmalı.";
                }
                if (!empty($a['eposta']) && $deger !== '' && filter_var($deger, FILTER_VALIDATE_EMAIL) === false) {
                    $hatalar[] = "$etiket geçerli bir e-posta adresi olmalı.";
                }
                if (!empty($a['desen']) && $deger !== '' && !preg_match($a['desen'], (string) $deger)) {
                    $hatalar[] = "$etiket: " . ($a['desen_hata'] ?? 'biçimi geçersiz.');
                }
                // Dosyada hiç olmayan isteğe bağlı alan boş kaldıysa eklenmez — dokunulmadan kaydedilen ekran dosyayı değiştirmesin.
                if (!(($deger === '' || $deger === []) && $eskiTr === null)) {
                    yol_koy($tr, $yol, $deger);
                }
                if (empty($a['ortak'])) {
                    ceviri_birlestir($a, $yol, $dv, $post, $hatalar, $etiket, $eskiTr, $deger);
                }
                break;

            case 'liste_metin':
                $satirlar = [];
                $ceviriler = array_fill_keys(CEVIRI_DILLERI, []);
                foreach ((is_array($gelen) ? $gelen : []) as $satir) {
                    if (is_array($satir)) {
                        $v = metin_temizle($satir['v'] ?? '', ['tip' => 'metin', 'max' => $a['max'] ?? 200], $etiket, $hatalar);   // uzun satır (paragraf) da tek satıra iner
                        if ($v !== '') {
                            $satirlar[] = $v;
                            foreach (CEVIRI_DILLERI as $dil) {
                                $ceviriler[$dil][] = $satir['v__' . $dil] ?? null;
                            }
                        }
                    }
                }
                if (!empty($a['zorunlu']) && $satirlar === []) {
                    $hatalar[] = "$etiket en az bir satır içermeli.";
                }
                if (!($satirlar === [] && $eskiTr === null)) {
                    yol_koy($tr, $yol, $satirlar);
                }
                // Çeviri satırları TR satırlarıyla birlikte gelir (aynı satırda); formda hiç yoksa dokunulmaz
                $cPost = [];
                foreach (CEVIRI_DILLERI as $dil) {
                    if (array_filter($ceviriler[$dil], static fn($v) => $v !== null) !== [] || ($satirlar === [] && is_array($gelen))) {
                        yol_koy($cPost, ceviri_form_yolu($yol, $dil), array_map(static fn($v) => (string) $v, $ceviriler[$dil]));
                    }
                }
                ceviri_birlestir($a, $yol, $dv, $cPost, $hatalar, $etiket, $eskiTr, $satirlar);
                break;

            case 'yazi_secimi':   // blog yazılarının adresleri, seçilme sırasıyla
                $var    = array_column(icerik_oku('blog'), 'slug');
                $secili = array_values(array_unique(array_filter(is_array($gelen) ? $gelen : [], static fn($s): bool => is_string($s) && in_array($s, $var, true))));
                $eski   = array_values(array_filter(is_array($eskiTr) ? $eskiTr : [], static fn($s): bool => in_array($s, $secili, true)));
                yol_koy($tr, $yol, array_values(array_unique(array_merge($eski, $secili))));   // eski sıra korunur, yeni seçilen sona
                break;

            case 'gorsel':
                $deger = gorsel_dogrula(is_scalar($gelen) ? (string) $gelen : '', $a, $etiket, $hatalar);
                // İsteğe bağlı görsel boşsa ve dosyada hiç yoksa anahtar eklenmez (dokunmadan kaydet dosyayı değiştirmesin)
                if ($deger !== '' || $eskiTr !== null) {
                    yol_koy($tr, $yol, $deger);
                }
                // 'alt' yolu görselin yoluyla aynı düzeydedir (listede öğeye, dışarıda dosyaya göre); açıklama çevrilir.
                if (!empty($a['alt'])) {
                    $eskiAlt = yol_al($tr, $a['alt']);
                    $alt = metin_temizle(yol_al($post, $a['alt'], ''), ['tip' => 'metin', 'max' => 200], "$etiket (açıklama)", $hatalar);
                    if ($alt !== '' || $eskiAlt !== null) {
                        yol_koy($tr, $a['alt'], $alt);
                    }
                    ceviri_birlestir(['tip' => 'metin', 'max' => 200], $a['alt'], $dv, $post, $hatalar, "$etiket (açıklama)", $eskiAlt, $alt);
                }
                break;

            case 'ikon':
                $deger = is_scalar($gelen) ? (string) $gelen : '';
                if (!in_array($deger, site_ikonlari(), true)) {
                    $hatalar[] = "$etiket için listeden bir ikon seçin.";
                    break;
                }
                yol_koy($tr, $yol, $deger);
                break;

            case 'baglanti':
                $deger = is_scalar($gelen) ? (string) $gelen : '';
                if ($deger === '' && isset($a['bos'])) {   // isteğe bağlı bağlantı boş: dosyada yoksa eklenmez
                    if ($eskiTr !== null) {
                        yol_koy($tr, $yol, '');
                    }
                    break;
                }
                if (!array_key_exists($deger, sayfa_secenekleri() + ($a['ek'] ?? [])) && $deger !== (string) ($eskiTr ?? '')) {
                    $hatalar[] = "$etiket için listeden bir sayfa seçilmeli.";
                    break;
                }
                yol_koy($tr, $yol, $deger);
                break;

            case 'secim':
                $deger = is_scalar($gelen) ? (string) $gelen : '';
                if (!array_key_exists($deger, $a['secenekler'])) {
                    $hatalar[] = "$etiket için geçerli bir seçim yapılmalı.";
                    break;
                }
                // Varsayılan değer dosyada yazılı değilse eklenmez (ör. ürünün 'durum'u yoksa yayında sayılır).
                if (isset($a['varsayilan']) && $deger === (string) $a['varsayilan'] && $eskiTr === null) {
                    break;
                }
                yol_koy($tr, $yol, !empty($a['tamsayi']) ? (int) $deger : $deger);
                break;

            case 'sayi':
                $deger = is_scalar($gelen) ? trim((string) $gelen) : '';
                if (!preg_match('/^-?\d+(\.\d+)?$/', $deger)) {
                    $hatalar[] = "$etiket bir sayı olmalı.";
                    break;
                }
                yol_koy($tr, $yol, str_contains($deger, '.') ? (float) $deger : (int) $deger);
                break;

            case 'slug':
                // Kaydın adresi: çıplak slug; sitede /<kapsam>/<slug> olur.
                $eski = trim((string) ($eskiTr ?? ''), '/');
                $slug = slug_uret(is_scalar($gelen) ? (string) $gelen : '');
                if ($slug === '') {
                    $hatalar[] = "$etiket boş bırakılamaz.";
                    break;
                }
                if (mb_strlen($slug) > 60) {
                    $hatalar[] = "$etiket en fazla 60 karakter olabilir.";
                    break;
                }
                $kapsam = (string) ($a['kapsam'] ?? '');
                if ($slug !== $eski && adres_kullanimda($slug, $kapsam)) {
                    $hatalar[] = "$etiket: “/" . ($kapsam === '' ? '' : "$kapsam/") . "$slug” adresi başka bir sayfada kullanılıyor.";
                    break;
                }
                yol_koy($tr, $yol, $slug);
                break;

            case 'onay':
                $deger = !empty($gelen) && $gelen !== '0';
                if (!$deger && $eskiTr === null) {   // işaretsiz ve dosyada yok: eklenmez (dokunmadan kaydet)
                    break;
                }
                yol_koy($tr, $yol, $deger);
                break;

            case 'tarih':
                $deger = is_scalar($gelen) ? trim((string) $gelen) : '';
                $d     = DateTime::createFromFormat('!Y-m-d', $deger);
                if ($d === false || $d->format('Y-m-d') !== $deger) {
                    $hatalar[] = "$etiket geçerli bir tarih olmalı.";
                    break;
                }
                yol_koy($tr, $yol, $deger);
                break;

            case 'liste':
                $eskiDv = [];
                foreach (CEVIRI_DILLERI as $dil) {
                    $eskiDv[$dil] = yol_al($dv[$dil] ?? [], $yol, []);
                }
                [$yeniTr, $yeniDv, $esleme] = liste_birlestir($a, $eskiTr ?? [], $eskiDv, $gelen, $hatalar, $etiket, $eslemeler, alan_adi($onek, $yol));
                // Dosyada olmayan liste boş kaldıysa eklenmez
                if ($yeniTr === [] && $eskiTr === null) {
                    break;
                }
                yol_koy($tr, $yol, $yeniTr);
                foreach (CEVIRI_DILLERI as $dil) {
                    $dolu = array_filter($yeniDv[$dil], static fn(array $o): bool => $o !== []) !== [];
                    if ($dolu) {
                        $dv[$dil] ??= [];
                        yol_koy($dv[$dil], $yol, $yeniDv[$dil]);
                    } elseif (yol_al($dv[$dil] ?? [], $yol) !== null) {
                        yol_sil($dv[$dil], $yol);
                    }
                }
                $eslemeler[$yol] = $esleme;
                break;
        }
        // Bu alanın ürettiği hatalar alanın yanında da gösterilir (listelerin satır hataları kendi alanlarında)
        if ($onek !== '' && $a['tip'] !== 'liste' && count($hatalar) > $hataOnce) {
            alan_hatasi_kaydet(alan_adi($onek, $yol), array_slice($hatalar, $hataOnce));
        }
    }
    return [$tr, $dv];
}

/**
 * Alan adı (form name) → hata iletileri; form hatayla yeniden çizilirken alanın altına yazılır
 * (alanlar.php › alan_ciz) ve özetteki satır o alana bağlanır. Liste satırları çizimdeki gibi
 * sırayla anılır (r0, r1…): kaydedilmeyen form, satırları gönderildiği sırayla yeniden çizer.
 */
function alan_hatasi_kaydet(string $ad, array $iletiler): void
{
    foreach ($iletiler as $m) {
        $GLOBALS['mk_alan_hatalari'][$ad][] = (string) $m;
    }
}

function alan_hatalari(): array
{
    return $GLOBALS['mk_alan_hatalari'] ?? [];
}

/**
 * Liste satırları formda DOM sırasıyla gelir; her satırın gizli `__k` alanı öğenin kayıttaki eski indeksini taşır
 * (yeni satırda boş). Silinen, eklenen ve yeri değişen öğe çevirilerde de aynı işlemi görür; şemada olmayan anahtarlar korunur.
 * @return array{0: array, 1: array, 2: array}  [yeni TR, ['ar' => …, 'gr' => …], eski indeks => yeni indeks]
 */
function liste_birlestir(array $a, mixed $eskiTr, array $eskiDv, mixed $gelen, array &$hatalar, string $etiket, array &$eslemeler, string $ad = ''): array
{
    $eskiTr = is_array($eskiTr) ? array_values($eskiTr) : [];
    $yeniTr = [];
    $yeniDv = array_fill_keys(CEVIRI_DILLERI, []);
    $esleme = [];
    $oge    = $a['oge'] ?? 'Öğe';

    foreach ((is_array($gelen) ? $gelen : []) as $satir) {
        if (!is_array($satir)) {
            continue;   // listenin boş gönderilebilmesi için konan işaret alanı
        }
        $k    = (string) ($satir['__k'] ?? '');
        $eski = ($k !== '' && ctype_digit($k) && array_key_exists((int) $k, $eskiTr)) ? (int) $k : null;

        $tabanTr = $eski !== null && is_array($eskiTr[$eski]) ? $eskiTr[$eski] : ($a['yeni'] ?? []);
        $tabanDv = [];
        foreach (CEVIRI_DILLERI as $dil) {
            $liste = is_array($eskiDv[$dil] ?? null) ? array_values($eskiDv[$dil]) : [];
            $tabanDv[$dil] = $eski !== null && is_array($liste[$eski] ?? null) ? $liste[$eski] : [];
        }

        $sira = count($yeniTr) + 1;
        [$ogeTr, $ogeDv] = sema_birlestir($a['alanlar'], $tabanTr, $tabanDv, $satir, $hatalar, "$etiket › $oge $sira", $eslemeler,
                                          $ad !== '' ? $ad . '[r' . ($sira - 1) . ']' : '');
        $yeniTr[] = $ogeTr;
        foreach (CEVIRI_DILLERI as $dil) {
            $yeniDv[$dil][] = $ogeDv[$dil] ?? [];
        }
        if ($eski !== null) {
            $esleme[$eski] = count($yeniTr) - 1;
        }
    }

    $adet = count($yeniTr);
    $once = count($hatalar);
    if (isset($a['min']) && $adet < (int) $a['min']) {
        $hatalar[] = "$etiket en az {$a['min']} $oge içermeli.";
    }
    if (isset($a['max_oge']) && $adet > (int) $a['max_oge']) {
        $hatalar[] = "$etiket en fazla {$a['max_oge']} $oge içerebilir.";
    }
    if ($ad !== '' && count($hatalar) > $once) {
        alan_hatasi_kaydet($ad, array_slice($hatalar, $once));
    }
    return [$yeniTr, $yeniDv, $esleme];
}


/* ── Blog yazıları (content/tr/blog.json; panel tek dilli) ─────────────── */

/** Kaydedilmiş ya da formdaki hâlin sitede önizleme adresi (taslak ve zamanlanmış yazı sitede açılmaz). */
function yazi_onizleme_adresi(array $yazi): string
{
    $slug = (string) ($yazi['slug'] ?? '') ?: (slug_uret((string) ($yazi['title'] ?? '')) ?: 'onizleme');
    $yazi['slug'] = $slug;
    return url('/blog/' . $slug, 'tr') . '?preview=' . onizleme_kaydet(['tur' => 'blog', 'yazi' => $yazi]);
}

/** Çöpteki yazıyı listeye geri koyar; adresi bu arada başka yazıya verildiyse sonuna -2, -3 eklenir. */
function blog_copten_geri_yukle(string $id): array
{
    $kayit = cop_bul('blog', $id);
    if ($kayit === null) {
        throw new RuntimeException('Yazı çöp kutusunda bulunamadı; zaten geri yüklenmiş ya da silinmiş olabilir.');
    }
    $tr    = icerik_oku('blog');
    $oge   = $kayit['veri'];
    $taban = (string) $oge['slug'];
    for ($n = 2; in_array($oge['slug'], array_column($tr, 'slug'), true); $n++) {
        $oge['slug'] = $taban . '-' . $n;
    }
    $ceviri = is_array($oge['_ceviri'] ?? null) ? $oge['_ceviri'] : [];
    unset($oge['_ceviri']);
    $tr[] = $oge;
    icerik_yaz('blog', 'tr', $tr);
    foreach (CEVIRI_DILLERI as $dil) {   // çevirisi TR'deki yeni sırasına
        if (!empty($ceviri[$dil])) {
            $l = array_pad(array_values(icerik_oku('blog', $dil)), count($tr) - 1, []);
            $l[count($tr) - 1] = $ceviri[$dil];
            icerik_yaz('blog', $dil, $l);
        }
    }
    cop_cikar('blog', $kayit['id']);
    return ['ad' => (string) $kayit['ad'], 'slug' => (string) $oge['slug'], 'ilk_slug' => $taban, 'durum' => yazi_durumu($oge)];
}

function blog_geri_yukleme_iletisi(array $g): string
{
    $durum = ['yayinda' => 'sitede yeniden yayında', 'taslak' => 'taslak olarak duruyor', 'zamanlandi' => 'zamanlanmış olarak duruyor'][$g['durum']] ?? '';
    return '“' . $g['ad'] . '” geri yüklendi; ' . $durum . ($g['slug'] !== $g['ilk_slug'] ? ' (adresi /blog/' . $g['slug'] . ' oldu)' : '') . '.';
}
