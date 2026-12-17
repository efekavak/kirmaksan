<?php
declare(strict_types=1);

/* Sitenin tüm içeriği burada; panel geldiğinde bu dosyanın karşılığı veritabanı olur. Kaynak: kirmaksan.com (2026-12-10). */

const SITE = [
    'ad'        => 'Kırmaksan',
    'unvan'     => 'İKMS Makine İmalat İthalat İhracat San. Tic. Ltd. Şti.',
    'slogan'    => 'Zeytinyağı tesis teknolojileri',
    'tel'       => '0266 373 11 64',
    'tel_href'  => '+902663731164',
    'wa'        => '0535 625 52 58',
    'wa_href'   => '905356255258',
    'eposta'    => 'info@kirmaksan.com.tr',
    'fabrika'   => 'Balıkesir 2. OSB, Altıeylül',   // header üst bilgi çubuğu (tam adres İLETİŞİM'de)
    'kurulus'   => 2012,
];

/* Ürünler mega menüsü — kapasite ve özellikler mevcut siteden (kirmaksan.com, 2026-12-10). */
const URUN_GRUPLARI = [
    'tesisler' => [
        'ad'     => 'Zeytinyağı tesisleri',
        'gorsel' => 'assets/img/hero.jpg',
        'urunler' => [
            ['ad' => 'Butik Tesisler',         'ozellik' => '50 – 850 kg/saat',  'kisa' => 'Küçük üreticiye kompakt, düşük bakım maliyetli hatlar.',          'yol' => 'urunler/butik-tesisler',        'gorsel' => 'assets/img/zeytin-bant.jpg'],
            ['ad' => 'Orta Ölçekli Tesisler',  'ozellik' => '40 – 120 ton/gün',  'kisa' => 'Senkronize çalışan dekantör, separatör ve malaksör hattı.',      'yol' => 'urunler/orta-olcekli-tesisler', 'gorsel' => 'assets/img/dekantor.jpg'],
            ['ad' => 'Büyük Ölçekli Tesisler', 'ozellik' => '200 – 400 ton/gün', 'kisa' => 'Yüksek kapasiteli endüstriyel zeytinyağı fabrikaları.',          'yol' => 'urunler/buyuk-olcekli-tesisler','gorsel' => 'assets/img/hero.jpg'],
            ['ad' => 'Pirina Fabrikaları',     'ozellik' => 'İkinci ekstraksiyon','kisa' => 'Pirinayı susuzlaştırırken yağını geri kazanan dekantörler.',    'yol' => 'urunler/pirina-fabrikalari',    'gorsel' => 'assets/img/pirina.jpg'],
        ],
    ],
    'makineler' => [
        'ad'     => 'Makineler',
        'gorsel' => 'assets/img/dekantor.jpg',
        'urunler' => [
            ['ad' => 'Dekantörler',        'ozellik' => '2 faz',              'kisa' => 'Yüksek randımanlı 2 faz zeytinyağı üretimi için santrifüj.',   'yol' => 'urunler/dekantor',      'gorsel' => 'assets/img/dekantor.jpg'],
            ['ad' => 'Separatörler',       'ozellik' => 'Berraklaştırma',     'kisa' => 'Yağı berraklaştırır, zeytin suyundaki yağı geri kazanır.',     'yol' => 'urunler/separator',     'gorsel' => 'assets/img/dekantor.jpg'],
            ['ad' => 'Malaksörler',        'ozellik' => '2×350 – 8×800 kg',   'kisa' => 'Su ceketli, paslanmaz çelik yoğurma hazneleri.',              'yol' => 'urunler/malaksor',      'gorsel' => 'assets/img/hero.jpg'],
            ['ad' => 'Kırıcılar',          'ozellik' => '22 – 45 kW',         'kisa' => 'Dört çekiçli, değiştirilebilir elekli paslanmaz kırıcılar.',  'yol' => 'urunler/kirici',        'gorsel' => 'assets/img/hero.jpg'],
            ['ad' => 'Zeytin Yıkama',      'ozellik' => '40 – 150 ton/gün',   'kisa' => 'Yaprak ayırıcılı, komple paslanmaz yıkama makineleri.',      'yol' => 'urunler/zeytin-yikama', 'gorsel' => 'assets/img/zeytin-bant.jpg'],
            ['ad' => 'Zeytin Renk Ayırma', 'ozellik' => '2 ton/saat · 12 çıkış', 'kisa' => 'Zeytini renk, boy ve kusura göre ayıran yerli makine.',   'yol' => 'urunler/renk-ayirma',   'gorsel' => 'assets/img/renk-ayirma.jpg'],
        ],
    ],
];

/* Üst menü. 'tur' => mega (Ürünler), acilir (küçük açılır liste) ya da düz bağlantı. */
const MENU = [
    /* Efe 2026-12-17: Kurumsal açılır liste değil düz bağlantı; Referanslar ve Blog ana menüde */
    ['ad' => 'Kurumsal',    'yol' => 'hakkimizda',  'tur' => 'link'],
    ['ad' => 'Ürünler',     'yol' => 'urunler',     'tur' => 'mega'],
    ['ad' => 'Servis',      'yol' => 'servis',      'tur' => 'link'],
    ['ad' => 'Referanslar', 'yol' => 'referanslar', 'tur' => 'link'],
    ['ad' => 'Blog',        'yol' => 'blog',        'tur' => 'link'],
    ['ad' => 'İletişim',    'yol' => 'iletisim',    'tur' => 'link'],
];

/* Ana sayfa hizmet kartları — eski sitedeki "projelendirme, üretim, kurulum, servis" kapsamından. */
const HIZMETLER = [
    ['ad' => 'Projelendirme',    'metin' => 'Kapasitenize ve alanınıza göre hattı birlikte planlıyoruz.',         'gorsel' => 'assets/img/projelendirme.jpg', 'yol' => 'tesisler'],
    ['ad' => 'Üretim ve Kurulum', 'metin' => 'Makineleri Balıkesir\'deki fabrikamızda üretip sahada kuruyoruz.', 'gorsel' => 'assets/img/uretim.jpg',        'yol' => 'urunler'],
    ['ad' => 'Servis',           'metin' => 'Sezon öncesi bakım ve yedek parçayla hattınız çalışır kalsın.',    'gorsel' => 'assets/img/servis.jpg',        'yol' => 'servis'],
];

/* Hakkımızda — bizi öne çıkaran özellikler (mevcut site ve SSS cevaplarındaki bilgilerden, 2026-12-17). */
const HK_OZELLIK = [
    ['ikon' => 'fabrika', 'ad' => 'Kendi fabrikamızda üretim'],
    ['ikon' => 'katman',  'ad' => 'Projeden ruhsata tek elden'],
    ['ikon' => 'olcek',   'ad' => '50 kg/saat – 400 ton/gün'],
    ['ikon' => 'anahtar', 'ad' => 'Orijinal yedek parça'],
];

/* Hero altı rakam şeridi — hepsi mevcut sitedeki bilgilerden. */
const RAKAMLAR = [
    ['sayi' => 2012, 'ek' => '',          'baslik' => 'Kuruluş', 'metin' => 'Edremit\'te kuruldu'],
    ['sayi' => 7000, 'ek' => ' m²',       'baslik' => 'Fabrika Alanı (m²)', 'metin' => 'Balıkesir 2. OSB\'de fabrika alanı'],
    ['sayi' => 400,  'ek' => ' ton/gün',  'baslik' => 'Tesis Kapasitesi (ton/gün)', 'metin' => 'Sunduğumuz en büyük tesis ölçeği'],
    ['sayi' => 12,   'ek' => ' çıkış',    'baslik' => 'Renk Ayırma Çıkışı', 'metin' => 'Yerli renk ayırma makinesinde'],
];

/* Servis kalemleri — mevcut sitedeki "Kırmaksan Servis & Yedek Parça" bölümünden (2026-12-10). */
const SERVIS = [
    ['ad' => 'Tamir',       'metin' => 'Çalışma aksamında oluşan arızaları yerinde onarıyoruz.'],
    ['ad' => 'Bakım',       'metin' => 'Zamanında bakımla sürekli tamir gerektiren sorunların önüne geçiyoruz.'],
    ['ad' => 'Revizyon',    'metin' => 'Arıza vermeye yüz tutmuş parçaları ilk hâline getiriyoruz.'],
    ['ad' => 'Yedek Parça', 'metin' => 'Kurduğumuz tüm ürünlerde orijinal yedek parça kullanıyoruz.'],
];

/* Blog — başlık ve adresler canlı siteden (kirmaksan.com/post-sitemap.xml, 2026-12-11); görseller geçici site görselleri. */
const BLOG = [
    ['baslik' => 'Zeytinyağı Fabrikası Kurma Maliyeti 2024',          'yol' => 'blog/zeytinyagi-fabrikasi-kurma-maliyeti',              'gorsel' => 'assets/img/hero.jpg'],
    ['baslik' => 'Zeytinyağı Fabrikası Kurmak İçin Gerekli Belgeler', 'yol' => 'blog/zeytin-yag-fabrikasi-kurmak-icin-gerekli-belgeler', 'gorsel' => 'assets/img/projelendirme.jpg'],
    ['baslik' => 'Zeytin Kırma Makinası Nedir?',                      'yol' => 'blog/zeytin-kirma-makinasi',                            'gorsel' => 'assets/img/zeytin-bant.jpg'],
    ['baslik' => 'Dekantör Nedir? Ne İşe Yarar?',                     'yol' => 'blog/dekantor-nedir',                                   'gorsel' => 'assets/img/dekantor.jpg'],
    ['baslik' => 'Malaksör Nedir? Ne İşe Yarar?',                     'yol' => 'blog/malaksor-nedir',                                   'gorsel' => 'assets/img/uretim.jpg'],
];

/* Adresler ve sosyal hesaplar — mevcut sitenin iletişim sayfası ve footer'ı. */
const ADRESLER = [
    ['ad' => 'Fabrika', 'metin' => 'Gaziosmanpaşa OSB Mah. Haddeciler OSB/1. Sk. No: 12 İç Kapı B, Altıeylül / Balıkesir'],
    ['ad' => 'Ofis',    'metin' => 'Gazicelal Mah. Akçay Cad. Körfez İşhanı No: 54/39, Edremit / Balıkesir'],
];
const SOSYAL = [
    ['ad' => 'Instagram', 'href' => 'https://www.instagram.com/kirmaksan/'],
    ['ad' => 'Facebook',  'href' => 'https://www.facebook.com/kirmaksan'],
    ['ad' => 'YouTube',   'href' => 'https://www.youtube.com/@kirmaksanmuhendislik3843'],
];

/* Sıkça sorulan sorular — cevaplar mevcut sitedeki bilgilerden (ana sayfa, iletişim, ürün sayfaları). */
const SSS = [
    ['soru' => 'Kırmaksan ne zaman ve nerede kuruldu?',
     'cevap' => 'Kırmaksan, 2012 yılında Makine Mühendisi İlkan Kırdan tarafından zeytinin başkenti Balıkesir\'in Edremit ilçesinde kuruldu.'],
    ['soru' => 'Hangi makineleri üretiyorsunuz?',
     'cevap' => 'Zeytin ve zeytinyağı fabrikaları için kontinü hatlar, yıkama makineleri, kırıcılar, malaksörler, dekantörler, separatörler, helezonlar ve zeytin renk ayırma makinesi üretiyoruz.'],
    ['soru' => 'Hangi kapasitelerde tesis kuruyorsunuz?',
     'cevap' => 'Butik tesislerde 50 – 850 kg/saat, orta ölçekli tesislerde 40 – 120 ton/gün, büyük ölçekli tesislerde 200 – 400 ton/gün kapasiteyle çalışıyoruz. Pirina fabrikaları için de çözüm sunuyoruz.'],
    ['soru' => 'Fabrika binasının projesini de hazırlıyor musunuz?',
     'cevap' => 'Evet. Gıda işleme fabrika binalarının mimari çizimleri bünyemizdeki mimar ve mühendisler tarafından yapılıyor; ruhsat alım hizmeti de veriyoruz.'],
    ['soru' => 'Kurulumdan sonra servis veriyor musunuz?',
     'cevap' => 'Satış ve kurulumunu yaptığımız tüm ürünler için kurulum, eğitim, görevlendirme, önleyici ve düzeltici bakım ile yedek parça desteği veriyoruz. Yedek parçalarda orijinal parça kullanıyoruz.'],
];

/* Ana sayfa hero'su — tek video (slider yok, 2026-12-11); metinler mevcut sitedeki bilgilerden. */
const HERO = [
    'baslik' => 'Zeytinden yağa, kesintisiz hat.',
    'metin'  => 'Butik tesisten 400 ton/gün fabrikaya; projelendirme, kurulum ve servis tek elden.',
    'video'  => 'assets/video/zeytin-hat.mp4', // Magnific stok videosu (Olives Processing, 1280×720, 5 sn)
    'poster' => 'assets/img/zeytin-hat-poster.jpg',
    'alt'    => 'Yıkama hattında bant üzerinde ilerleyen yeşil zeytinler',
    'ikinci' => ['ad' => 'Tesisleri İncele', 'yol' => 'tesisler'],
];

/* Dil seçici — mevcut sitedeki diller: TR, AR, GR. AR/GR çevirileri gelene kadar kapalı (2026-12-17);
   tek dil kalınca header dil seçiciyi hiç göstermez. Çeviri gelince satırları geri açın. */
const DILLER = [
    ['kod' => 'TR', 'ad' => 'Türkçe',   'lang' => 'tr', 'yol' => ''],
    // ['kod' => 'AR', 'ad' => 'العربية',  'lang' => 'ar', 'yol' => 'ar'],
    // ['kod' => 'GR', 'ad' => 'Ελληνικά', 'lang' => 'el', 'yol' => 'gr'],
];

/* Ana sayfa dünya haritası: Balıkesir'den yay çizilecek ihracat ülkeleri.
   BOŞ — Kırmaksan'ın gerçek ihracat listesi gelince doldurulacak (uydurma ülke eklenmez).
   Biçim: ['ad' => 'Yunanistan', 'boylam' => 22.0, 'enlem' => 39.0] */
const IHRACAT = [];
