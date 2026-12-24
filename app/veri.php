<?php
declare(strict_types=1);

/* Sitenin içeriği content/<dil>/*.json dosyalarında; panel (admin/) bu dosyalara yazar.
   TR asıl dosyadır. EN/AR/GR dosyaları yalnız çevrilmiş metinleri taşır: boş ya da eksik alan TR'den gelir.
   Şablonlar eski sabit adlarını (SITE, HERO, URUN_GRUPLARI …) kullanmaya devam eder; değerleri burada dosyalardan kurulur.
   Önce app/dil.php yüklenip dil_baslat() çağrılmış olmalı (DIL). */

/* Çeviriyi TR'nin üstüne bindirir: yalnız TR'de var olan anahtarlar, yalnız dolu metinler; '_' ile başlayan anahtar (çeviri kaynak izi) atlanır. */
function ceviri_bindir(array $tr, array $ceviri): array
{
    foreach ($ceviri as $k => $v) {
        if ((is_string($k) && str_starts_with($k, '_')) || !array_key_exists($k, $tr)) continue;
        if (is_array($v) && is_array($tr[$k])) $tr[$k] = ceviri_bindir($tr[$k], $v);
        elseif (is_string($v) && trim($v) !== '' && is_string($tr[$k])) $tr[$k] = $v;
    }
    return $tr;
}

/* Bir içerik dosyası, sayfanın dilinde */
function icerik(string $ad, ?string $dil = null): array
{
    static $onbellek = [];
    $dil ??= defined('DIL') ? DIL : 'tr';
    if (isset($onbellek[$dil][$ad])) return $onbellek[$dil][$ad];
    $oku = function (string $d) use ($ad): array {
        $yol = dirname(__DIR__) . '/content/' . $d . '/' . basename($ad) . '.json';
        $v = is_file($yol) ? json_decode((string) file_get_contents($yol), true) : null;
        return is_array($v) ? $v : [];
    };
    $veri = $oku('tr');
    if ($dil !== 'tr') $veri = ceviri_bindir($veri, $oku($dil));
    return $onbellek[$dil][$ad] = $veri;
}

/* Noktalı yolla tek değer: ic('home', 'hero.baslik') */
function ic(string $ad, string $yol, mixed $yedek = ''): mixed
{
    $d = icerik($ad);
    foreach (explode('.', $yol) as $p) {
        if (!is_array($d) || !array_key_exists($p, $d)) return $yedek;
        $d = $d[$p];
    }
    return $d;
}

/**
 * Ölçüm kodları (panel › SEO › Ölçüm ve doğrulama → site.json › olcum). Kimlik yoksa boş dizi: sitede ne kod ne çerez bandı basılır.
 * Dönüş: ['ga4' => 'G-…'|'', 'gtm' => 'GTM-…'|'', 'pixel' => rakamlar|'', 'clarity' => kimlik|'', 'cerez' => [metin, kabul, ret, tercih]].
 * Bant yazıları sayfanın dilinde (çevirisi yoksa Türkçesi).
 */
function olcum_kodlari(): array
{
    $v = static fn(string $k, string $desen): string => preg_match($desen, (string) ic('site', "olcum.$k")) ? (string) ic('site', "olcum.$k") : '';
    $o = [
        'ga4'     => $v('ga4', '/^G-[A-Z0-9]{4,20}$/'),
        'gtm'     => $v('gtm', '/^GTM-[A-Z0-9]{4,12}$/'),
        'pixel'   => $v('pixel', '/^\d{8,20}$/'),
        'clarity' => $v('clarity', '/^[a-z0-9]{6,20}$/'),
    ];
    if (implode('', $o) === '') {
        return [];
    }
    $c = (array) ic('site', 'olcum.cerez', []);
    $yaz = static fn(string $k, string $v): string => trim((string) ($c[$k] ?? '')) !== '' ? trim((string) $c[$k]) : $v;
    return $o + ['cerez' => [
        'metin'  => $yaz('metin', 'Sitemizi geliştirmek için ziyaret istatistiklerini çerezlerle ölçüyoruz.'),
        'kabul'  => $yaz('kabul', 'Kabul et'),
        'ret'    => $yaz('ret', 'Reddet'),
        'tercih' => $yaz('tercih', 'Çerez tercihleri'),
    ]];
}

/* Sayfa başlığı: SEO başlığı şablona yerleşir ("%s | Kırmaksan"); boşsa sitenin varsayılan başlığı */
function seo_baslik(string $baslik): string
{
    $baslik = trim($baslik);
    if ($baslik === '') return (string) ic('site', 'seo.baslik');
    $sablon = (string) ic('site', 'seo.sablon', '%s');
    return str_contains($sablon, '%s') ? str_replace('%s', $baslik, $sablon) : $baslik;
}

$site = icerik('site');
$rakam = fn(string $t): string => preg_replace('/\D+/', '', $t);
define('SITE', [
    'ad' => $site['ad'], 'unvan' => $site['unvan'], 'slogan' => $site['slogan'],
    'tel' => $site['tel'], 'tel_href' => '+90' . ltrim($rakam($site['tel']), '0'),
    'wa' => $site['wa'], 'wa_href' => '90' . ltrim($rakam($site['wa']), '0'),
    'eposta' => $site['eposta'], 'fabrika' => $site['fabrika'], 'kurulus' => (int) $site['kurulus'],
]);
define('ADRESLER', $site['adresler']);
define('SOSYAL', $site['sosyal']);

/* Ürünler: gruplar ve yayındaki ürünler (taslak ürün sitede hiçbir yerde görünmez, sayfası açılmaz) */
$urunVeri = icerik('urunler');
$gruplar = [];
$urunIcerik = [];
foreach ($urunVeri['gruplar'] as $g) $gruplar[$g['key']] = ['ad' => $g['ad'], 'baslik' => $g['baslik'], 'diger' => $g['diger'], 'urunler' => []];
foreach ($urunVeri['urunler'] as $u) {
    if (($u['durum'] ?? 'yayinda') !== 'yayinda' || !isset($gruplar[$u['grup']])) continue;
    $gruplar[$u['grup']]['urunler'][] = ['ad' => $u['ad'], 'ozellik' => $u['ozellik'], 'kisa' => $u['kisa'], 'yol' => 'urunler/' . $u['key'], 'gorsel' => $u['menu_gorsel']];
    $u['detay'] = array_column($u['detay'], 'paragraflar', 'baslik');
    $u['galeri'] = array_column($u['galeri'], 'gorsel');
    if (empty($u['secenek']['liste'])) unset($u['secenek']);
    $urunIcerik[$u['key']] = $u;
}
define('URUN_GRUPLARI', $gruplar);
define('URUN_ICERIK', $urunIcerik);
unset($site, $rakam, $urunVeri, $gruplar, $urunIcerik, $g, $u);

$ana = icerik('home');
define('HERO', $ana['hero']);
define('HK_OZELLIK', $ana['hakkimizda']['ozellikler']);
define('HIZMETLER', $ana['hizmetler']['liste']);
define('RAKAMLAR', $ana['rakamlar']['liste']);
define('SSS', $ana['sss']['sorular']);
/* Ana sayfa dünya haritası: Balıkesir'den yay çizilecek ihracat ülkeleri (gerçek liste gelince panelden doldurulur). */
define('IHRACAT', $ana['dunya']['ulkeler']);
define('SERVIS', ic('servis', 'hizmetler.liste', []));
unset($ana);

/* Üst menü (sabit; PANEL-KONTRAT: menü editörü yok). 'tur' => mega (Ürünler) ya da düz bağlantı. */
const MENU = [
    ['ad' => 'Kurumsal',    'yol' => 'hakkimizda',  'tur' => 'link'],
    ['ad' => 'Ürünler',     'yol' => 'urunler',     'tur' => 'mega'],
    ['ad' => 'Servis',      'yol' => 'servis',      'tur' => 'link'],
    ['ad' => 'Referanslar', 'yol' => 'referanslar', 'tur' => 'link'],
    ['ad' => 'Blog',        'yol' => 'blog',        'tur' => 'link'],
    ['ad' => 'İletişim',    'yol' => 'iletisim',    'tur' => 'link'],
];

/* Dil seçici: TR, EN, AR, GR (çeviri altyapısı app/dil.php). */
const DILLER = [
    ['kod' => 'TR', 'ad' => 'Türkçe',   'lang' => 'tr', 'dil' => 'tr'],
    ['kod' => 'EN', 'ad' => 'English',  'lang' => 'en', 'dil' => 'en'],
    ['kod' => 'AR', 'ad' => 'العربية',  'lang' => 'ar', 'dil' => 'ar'],
    ['kod' => 'GR', 'ad' => 'Ελληνικά', 'lang' => 'el', 'dil' => 'gr'],
];
