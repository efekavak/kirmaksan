<?php
declare(strict_types=1);

/**
 * Kırmaksan — bütün içerik bu dosyada (tek kaynak; panel kurulunca buradan beslenir).
 * Rakam ve iddia kuralı: yalnız .seokome/marka.md › "Gerçek kanıtlar" tablosunda "Evet" olanlar.
 * Sayfa title / description / H1 değerleri: .seokome/kelime-haritasi.md (karakter eşikleri betikle sayıldı).
 */

function km_site(): array
{
    return [
        'marka'    => 'Kırmaksan',
        'tanim'    => 'Kırmaksan, Balıkesir Edremit merkezli, zeytinyağı ve pirina tesislerini projeden servise kadar anahtar teslim kuran bir makine mühendislik firmasıdır.',
        'kurulus'  => '2012',
        'kurucu'   => ['ad' => 'İlkan Kırdan', 'unvan' => 'Makine Mühendisi'],
        'telefon'  => '0266 373 11 64',
        'whatsapp' => '0535 625 52 58',
        'eposta'   => 'info@kirmaksan.com.tr',   // alan adı kararı bekleniyor (site .com, e-posta .com.tr)
        'ofis'     => [
            'ad'    => 'Ofis',
            'adres' => 'Gazicelal Mah. Akçay Cad. Körfez İşhanı No:54/39',
            'ilce'  => 'Edremit',
            'il'    => 'Balıkesir',
        ],
        'fabrika'  => [
            'ad'    => 'Fabrika',
            'adres' => 'Gaziosmanpaşa OSB, Haddeciler OSB/1. Sk. No:12 İç Kapı B',
            'ilce'  => 'Altıeylül',
            'il'    => 'Balıkesir',
        ],
        'sosyal'   => [   // yalnız çalışan profiller (marka.md › sameAs)
            ['ad' => 'Facebook', 'href' => 'https://www.facebook.com/kirmaksan'],
            ['ad' => 'YouTube', 'href' => 'https://www.youtube.com/@kirmaksanmuhendislik3843'],
        ],
        'logo'       => 'assets/img/brand/kirmaksan-logo.png',
        'logo_beyaz' => 'assets/img/brand/kirmaksan-logo-beyaz.png',   // GEÇİCİ: dişli beyaza çevrildi; vektör logo gelince değişir
    ];
}

/** Tesisler — kapasiteler canlı sitedeki ürün sayfalarından. */
function km_tesisler(): array
{
    return [
        'zeytinyagi-tesisleri/butik' => [
            'ad'       => 'Butik tesisler',
            'kapasite' => '50–850 kg/saat',
            'ozet'     => 'Kendi bahçesi ya da butik markası için kompakt hat.',
            'karo'     => '50–850 kg',
            'gorsel'   => null,   // butik hatta ait gerçek görsel yok (müşteriden istendi)
        ],
        'zeytinyagi-tesisleri/orta-olcekli' => [
            'ad'       => 'Orta ölçekli tesisler',
            'kapasite' => '40–120 ton/gün',
            'ozet'     => 'Kontinü sistemle sezon boyu kesintisiz sıkım.',
            'gorsel'   => 'assets/img/hat/120.webp',
        ],
        'zeytinyagi-tesisleri/buyuk-olcekli' => [
            'ad'       => 'Büyük ölçekli tesisler',
            'kapasite' => '200–400 ton/gün',
            'ozet'     => 'Çok hatlı yerleşimle yüksek kapasite.',
            'gorsel'   => 'assets/img/hat/400.webp',
        ],
        'pirina-tesisleri' => [
            'ad'       => 'Pirina tesisleri',
            'kapasite' => 'Projeye göre',
            'ozet'     => 'Tesisten çıkan pirinayı değerlendiren hatlar.',
            'karo'     => 'Pirina',
            'gorsel'   => null,   // pirina tesisine ait gerçek görsel yok (müşteriden istendi)
        ],
    ];
}

/** Makineler — üretim hattındaki sırayla. */
function km_makineler(): array
{
    return [
        'makineler/yikama'      => ['ad' => 'Yıkama makinesi', 'ozet' => 'Zeytini toprak, taş ve yapraktan arındırır.', 'gorsel' => 'assets/img/makine/yikama.webp'],
        'makineler/kirici'      => ['ad' => 'Kırıcı', 'ozet' => 'Zeytini hamura dönüştürür.', 'gorsel' => 'assets/img/makine/kirici.webp'],
        'makineler/malaksor'    => ['ad' => 'Malaksör', 'ozet' => 'Hamuru kontrollü sıcaklıkta yoğurur.', 'gorsel' => 'assets/img/makine/malaksor.webp'],
        'makineler/dekantor'    => ['ad' => 'Dekantör', 'ozet' => 'Yağı, pirinayı ve karasuyu ayırır.', 'gorsel' => 'assets/img/makine/dekantor.webp'],
        'makineler/separator'   => ['ad' => 'Separatör', 'ozet' => 'Yağdaki su ve tortuyu ayırır.', 'gorsel' => 'assets/img/makine/separator.webp'],
        'makineler/renk-ayirma' => ['ad' => 'V14 renk ayırma', 'ozet' => 'Zeytini renge göre ayırır, saatte 2 ton.', 'karo' => 'V14', 'gorsel' => null],   // görsel yok (müşteriden istendi)
    ];
}

/**
 * Sayfalar: adres => başlık bilgileri. 'ust' yol izi için üst sayfanın adresi.
 * 'sablon' yoksa sayfa yapım aşamasında (pages/yapim.php).
 */
function km_sayfalar(): array
{
    return [
        '' => [
            'ad' => 'Ana sayfa', 'sablon' => 'anasayfa',
            'title' => 'Zeytinyağı Fabrikası Kurulumu ve Makineleri | Kırmaksan',
            'desc'  => "Edremit'ten anahtar teslim zeytinyağı ve pirina tesisleri: proje, ruhsat, kurulum ve servis tek elden. 50 kg/saatten 400 ton/güne teklif alın.",
            'h1'    => 'Anahtar Teslim Zeytinyağı Tesisleri',
        ],
        'zeytinyagi-tesisleri' => [
            'ad' => 'Tesisler',
            'title' => 'Anahtar Teslim Zeytinyağı Üretim Tesisi Kurulumu | Kırmaksan',
            'desc'  => 'Günde kaç ton zeytin işleyeceksiniz? Kapasitenize göre butik, orta ya da büyük ölçekli zeytinyağı tesisini projeden servise anahtar teslim kuruyoruz.',
            'h1'    => 'Zeytinyağı Üretim Tesisi Kurulumu',
            'gorsel' => 'assets/img/hat/120.webp',
        ],
        'zeytinyagi-tesisleri/butik' => [
            'ad' => 'Butik', 'ust' => 'zeytinyagi-tesisleri',
            'title' => 'Butik Zeytinyağı Makinesi, 50–850 kg/saat | Kırmaksan',
            'desc'  => 'Saatte 50 ile 850 kg zeytin işleyen butik zeytinyağı tesisleri: kırıcı, malaksör ve dekantörle soğuk sıkıma uygun kompakt hat. Kurulum ve servis dahil.',
            'h1'    => 'Butik Zeytinyağı Tesisleri',
        ],
        'zeytinyagi-tesisleri/orta-olcekli' => [
            'ad' => 'Orta ölçekli', 'ust' => 'zeytinyagi-tesisleri',
            'title' => 'Orta Ölçekli Zeytinyağı Tesisi, 40–120 Ton/Gün | Kırmaksan',
            'desc'  => 'Günde 40 ile 120 ton zeytin işleyen kontinü zeytinyağı tesisleri. Hat şeması, makine listesi, bina ihtiyacı ve kurulum süreci tek sayfada; teklif isteyin.',
            'h1'    => 'Orta Ölçekli Zeytinyağı Tesisleri',
            'gorsel' => 'assets/img/hat/120.webp',
        ],
        'zeytinyagi-tesisleri/buyuk-olcekli' => [
            'ad' => 'Büyük ölçekli', 'ust' => 'zeytinyagi-tesisleri',
            'title' => 'Büyük Ölçekli Zeytinyağı Tesisi, 200–400 Ton/Gün | Kırmaksan',
            'desc'  => 'Günde 200 ile 400 ton zeytin işleyen büyük ölçekli zeytinyağı fabrikaları: çok hatlı yerleşim, proje, kurulum ve sezon boyunca servis. Teklif isteyin.',
            'h1'    => 'Büyük Ölçekli Zeytinyağı Tesisleri',
            'gorsel' => 'assets/img/hat/400.webp',
        ],
        'pirina-tesisleri' => [
            'ad' => 'Pirina tesisleri',
            'title' => 'Pirina Fabrikası Kurulumu ve Ekipmanları | Kırmaksan',
            'desc'  => 'Pirina fabrikası nedir, hangi makinelerle kurulur? Zeytinyağı tesisinden çıkan pirinayı değerlendiren tesisleri projeden servise anahtar teslim kuruyoruz.',
            'h1'    => 'Pirina Fabrikası Kurulumu',
        ],
        'makineler' => [
            'ad' => 'Makineler',
            'title' => 'Zeytinyağı Fabrikası Makineleri ve Ekipmanları | Kırmaksan',
            'desc'  => 'Zeytinyağı üretim hattındaki her makine tek yerde: yıkama, kırıcı, malaksör, dekantör, separatör ve renk ayırma. Teknik bilgi alın, teklif isteyin.',
            'h1'    => 'Zeytinyağı Makineleri',
            'gorsel' => 'assets/img/makine/dekantor.webp',
        ],
        'makineler/dekantor' => [
            'ad' => 'Dekantör', 'ust' => 'makineler',
            'title' => 'Zeytinyağı Dekantörü: Modeller ve Teklif | Kırmaksan',
            'desc'  => 'Zeytinyağı dekantörü seçerken kapasite, faz sayısı ve servis önemlidir. Sunduğumuz dekantör modellerini, teknik değerlerini ve kurulum desteğini inceleyin.',
            'h1'    => 'Zeytinyağı Dekantörü',
            'gorsel' => 'assets/img/makine/dekantor.webp',
        ],
        'makineler/separator' => [
            'ad' => 'Separatör', 'ust' => 'makineler',
            'title' => 'Zeytinyağı Separatörü, Santrifüj Ayırıcı | Kırmaksan',
            'desc'  => 'Zeytinyağı separatörü, dekantörden çıkan yağdaki su ve tortuyu santrifüjle ayırır. Modelleri, kapasiteleri, bakım ve yedek parça desteğini inceleyin.',
            'h1'    => 'Zeytinyağı Separatörü',
            'gorsel' => 'assets/img/makine/separator.webp',
        ],
        'makineler/malaksor' => [
            'ad' => 'Malaksör', 'ust' => 'makineler',
            'title' => 'Zeytinyağı Malaksörü: Kapasite ve Teklif | Kırmaksan',
            'desc'  => 'Malaksör, kırılan zeytin hamurunu kontrollü sıcaklıkta yoğurarak yağın ayrılmasını kolaylaştırır. Hat kapasitenize uygun malaksör için teklif isteyin.',
            'h1'    => 'Malaksör',
            'gorsel' => 'assets/img/makine/malaksor.webp',
        ],
        'makineler/kirici' => [
            'ad' => 'Kırıcı', 'ust' => 'makineler',
            'title' => 'Zeytin Kırıcı Makinesi, Zeytinyağı Hattı İçin | Kırmaksan',
            'desc'  => 'Zeytinyağı hattının ilk adımı: zeytini hamura dönüştüren sanayi tipi zeytin kırıcı. Kapasite seçenekleri, elek ve bakım bilgisi; teklif isteyin.',
            'h1'    => 'Zeytin Kırıcı Makinesi',
            'gorsel' => 'assets/img/makine/kirici.webp',
        ],
        'makineler/yikama' => [
            'ad' => 'Yıkama', 'ust' => 'makineler',
            'title' => 'Zeytin Yıkama Makinesi, Zeytinyağı Hattı İçin | Kırmaksan',
            'desc'  => 'Zeytin yıkama makinesi, kırmadan önce zeytini toprak, taş ve yapraktan arındırır. Hat kapasitenize uygun sanayi tipi yıkama ünitesi için teklif isteyin.',
            'h1'    => 'Zeytin Yıkama Makinesi',
            'gorsel' => 'assets/img/makine/yikama.webp',
        ],
        'makineler/renk-ayirma' => [
            'ad' => 'Renk ayırma', 'ust' => 'makineler',
            'title' => 'Zeytin Renk Ayırma Makinesi V14, Yerli Üretim | Kırmaksan',
            'desc'  => 'V14 zeytin renk ayırma makinesi: saatte 2 ton, 12 çıkış, optik kamera ve basınçlı hava ile ayrım. Yerli üretim, kurulum ve servis desteğiyle.',
            'h1'    => 'Zeytin Renk Ayırma Makinesi V14',
        ],
        'servis' => [
            'ad' => 'Servis',
            'title' => 'Zeytinyağı Tesisi Servis, Bakım ve Yedek Parça | Kırmaksan',
            'desc'  => 'Sezon öncesi bakım, arıza servisi, dekantör ve separatör revizyonu, orijinal yedek parça. Tesisiniz için servis talebini formdan hemen iletin.',
            'h1'    => 'Servis, Bakım ve Yedek Parça',
            'gorsel' => 'assets/img/makine/separator.webp',
        ],
        'muhendislik' => [
            'ad' => 'Mühendislik',
            'title' => 'Zeytinyağı Fabrikası Projesi ve Ruhsat Desteği | Kırmaksan',
            'desc'  => 'Zeytinyağı fabrikası kurmadan önce yerleşim projesi, mimari çizim ve ruhsat süreci. Arsadan ilk sıkıma kadar mühendislik desteğimizi inceleyin.',
            'h1'    => 'Proje, Mimari Çizim ve Ruhsat',
            'gorsel' => 'assets/img/hat/400.webp',
        ],
        'referanslar' => [
            'ad' => 'Referanslar',
            'title' => 'Kurduğumuz Zeytinyağı Tesisleri ve Referanslar | Kırmaksan',
            'desc'  => "Türkiye'de ve yurt dışında kurduğumuz zeytinyağı ve pirina tesisleri: il, kapasite ve teslim yılıyla. Benzer kapasitedeki tesisleri inceleyin.",
            'h1'    => 'Kurduğumuz Tesisler',
            'gorsel' => 'assets/img/foto/fuar-1.webp',
        ],
        'kurumsal' => [
            'ad' => 'Kurumsal',
            'title' => "Hakkımızda: 2012'den Beri Edremit'te Mühendislik | Kırmaksan",
            'desc'  => "Kırmaksan, 2012'de Edremit'te Makine Mühendisi İlkan Kırdan tarafından kuruldu. Zeytinyağı ve pirina tesislerini projeden servise kuruyoruz.",
            'h1'    => 'Hakkımızda',
            'gorsel' => 'assets/img/foto/bina-1000.webp',
        ],
        'iletisim' => [
            'ad' => 'İletişim',
            'title' => 'İletişim ve Teklif: Edremit Ofis, OSB Fabrika | Kırmaksan',
            'desc'  => "Zeytinyağı tesisi ya da makine için teklif isteyin. Edremit ofisimiz ve Balıkesir OSB'deki fabrikamızın adresi, telefon ve WhatsApp hattı bu sayfada.",
            'h1'    => 'İletişim ve Teklif',
            'gorsel' => 'assets/img/foto/bina-1000.webp',
        ],
        'blog' => [
            'ad' => 'Blog',
            'title' => 'Zeytinyağı Fabrikası Rehberleri ve Blog Yazıları | Kırmaksan',
            'desc'  => 'Zeytinyağı fabrikası kurma maliyeti, gerekli belgeler, dekantör ve malaksör nedir? Tesis kuracaklar için mühendislik rehberleri ve güncel yazılar.',
            'h1'    => 'Rehberler',
        ],
        'bilesenler' => [
            'ad' => 'Bileşenler', 'sablon' => 'bilesenler', 'noindex' => true,   // GEÇİCİ: Adım 6 önizlemesi, yayından önce silinir
            'title' => 'Bileşen önizlemesi | Kırmaksan',
            'desc'  => 'Ortak bileşenlerin önizleme sayfası.',
            'h1'    => 'Bileşen Önizlemesi',
        ],
    ];
}

/** Ana menü: Tesisler ve Makineler mega menü açar. */
function km_menu(): array
{
    return [
        ['ad' => 'Tesisler', 'href' => 'zeytinyagi-tesisleri', 'mega' => 'tesisler'],
        ['ad' => 'Makineler', 'href' => 'makineler', 'mega' => 'makineler'],
        ['ad' => 'Servis', 'href' => 'servis'],
        ['ad' => 'Mühendislik', 'href' => 'muhendislik'],
        ['ad' => 'Referanslar', 'href' => 'referanslar'],
        ['ad' => 'Kurumsal', 'href' => 'kurumsal'],
    ];
}
