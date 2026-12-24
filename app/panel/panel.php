<?php
declare(strict_types=1);

/**
 * YÖNETİM PANELİ — yapılandırma (Kırmaksan, 2026-12-17; Site Destek'in PHP panel çekirdeğinden uyarlandı; PANEL-KONTRAT.md).
 *
 * Sidebar bu dosyadan çiziliyor: `acik => false` olan modül ne menüde görünür ne de adrese
 * elle yazılınca açılır. Modül kodu = adres (İNGİLİZCE): /admin/pages?section=home … Arayüz metinleri Türkçe.
 */

return [

    'baslik' => 'Site Yönetimi',

    /**
     * İLK HESAP — hash depo dışında: app/panel/panel-hesap.php (.gitignore). Dosya yoksa hash BOŞ kalır ve
     * oturum_giris() reddeder. Hesaplar: Site Ayarları › Kullanıcılar (storage/panel-kullanicilar.json).
     */
    'giris' => array_merge(
        ['kullanici' => 'kirmaksan', 'hash' => '', 'ad' => 'Kırmaksan'],
        is_file(__DIR__ . '/panel-hesap.php') ? (array) require __DIR__ . '/panel-hesap.php' : []
    ),

    /** Kaba kuvvet koruması — sayaç dosyada (storage/panel-kilit.json), IP + hesap başına. */
    'kilit' => [
        'deneme' => 8,
        'sure'   => 600,
    ],

    'gruplar' => [
        'genel'  => 'Genel',
        'icerik' => 'İçerik',
        'sistem' => 'Yapı ve SEO',
    ],

    /**
     * MODÜLLER — alanlar:
     *   acik, grup, sira, ad, ikon (fi-*), alt (tek cümle), anahtarlar (arama)
     *   sema       ekran admin/semalar/<sema>.php'den çizilir
     *   sekmeler   önce kutu ızgarası; kutu → ?section=<anahtar>. Kutu tanımı:
     *              ['ad', 'ikon', 'alt' (≤55 karakter), 'sema', 'arg'?, 'sayfa'?, 'url'?, 'grup'?]
     *   menude     false: menüde görünmeyen uç
     *   altta      true: sidebar'ın altında çerçeveli kutu
     *   ust        menüde olmayan modülün bağlı olduğu bölüm (kırıntı ve aktif menü satırı için)
     */
    'moduller' => [

        'dashboard' => [
            'acik' => true, 'grup' => 'genel', 'sira' => 1,
            'ad' => 'Özet', 'ikon' => 'fi-apps',
            'alt' => 'Teklif talepleri, bekleyen işler ve içerik sağlığı tek bakışta',
            'anahtarlar' => 'panel ana sayfa başlangıç',
        ],
        'inbox' => [
            'acik' => true, 'grup' => 'genel', 'sira' => 20,
            'ad' => 'Gelen Kutusu', 'ikon' => 'fi-inbox',
            'alt' => 'İletişim sayfasındaki formdan gelen teklif talepleri',
            'anahtarlar' => 'form mesaj teklif talep müşteri iletişim',
        ],

        'pages' => [
            'acik' => true, 'grup' => 'icerik', 'sira' => 10,
            'ad' => 'Sayfa İçerikleri', 'ikon' => 'fi-browser',
            'alt' => 'Sitedeki sayfaların metinleri ve görselleri. Düzenlemek istediğiniz sayfaya tıklayın.',
            'anahtarlar' => 'sayfa anasayfa hakkımızda servis kariyer referanslar iletişim blog ürünler sss rakamlar',
            'sekmeler' => [
                'home'          => ['grup' => 'Sayfalar', 'ad' => 'Ana Sayfa', 'ikon' => 'fi-home', 'sema' => 'ana-sayfa',
                                    'alt' => 'Açılış, tanıtım, rakamlar, sorular, iletişim.'],
                'about'         => ['grup' => 'Sayfalar', 'ad' => 'Hakkımızda', 'ikon' => 'fi-info', 'sema' => 'hakkimizda',
                                    'alt' => 'Hikâye, artılar, misyon, vizyon, fuarlar.'],
                'products-page' => ['grup' => 'Sayfalar', 'ad' => 'Ürünler Sayfası', 'ikon' => 'fi-layers', 'sema' => 'urunler-sayfa',
                                    'alt' => 'Sayfa başı ve ürün grubu başlıkları.'],
                'service'       => ['grup' => 'Sayfalar', 'ad' => 'Servis', 'ikon' => 'fi-settings', 'sema' => 'servis',
                                    'alt' => 'Servis hizmetleri ve mühendislik.'],
                'references'    => ['grup' => 'Sayfalar', 'ad' => 'Referanslar', 'ikon' => 'fi-building', 'sema' => 'referanslar',
                                    'alt' => 'Fabrikalar ve fotoğrafları.'],
                'career'        => ['grup' => 'Sayfalar', 'ad' => 'Kariyer', 'ikon' => 'fi-users', 'sema' => 'kariyer',
                                    'alt' => 'İlan, nitelikler, başvuru.'],
                'contact'       => ['grup' => 'Sayfalar', 'ad' => 'İletişim', 'ikon' => 'fi-phone-call', 'sema' => 'iletisim',
                                    'alt' => 'Form başlığı ve gönderildi iletisi.'],
                'blog-page'     => ['grup' => 'Sayfalar', 'ad' => 'Blog Sayfası', 'ikon' => 'fi-blog-text', 'sema' => 'blog-sayfa',
                                    'alt' => 'Blog sayfasının başlığı ve Google görünümü.'],
                'not-found'     => ['grup' => 'Diğer', 'ad' => 'Sayfa Bulunamadı', 'ikon' => 'fi-triangle-warning', 'sema' => 'bulunamadi',
                                    'alt' => 'Olmayan adrese gelen ziyaretçinin sayfası.'],
            ],
        ],
        'products' => [
            'acik' => true, 'grup' => 'icerik', 'sira' => 15, 'sekmeler' => 'urunler',
            'ad' => 'Ürünler', 'ikon' => 'fi-layers',
            'alt' => 'Her ürünün sayfası: tanıtım, modeller, bileşenler, görseller ve yayın durumu.',
            'anahtarlar' => 'ürün tesis makine dekantör separatör malaksör kırıcı model',
        ],
        'blog'    => ['acik' => true, 'grup' => 'icerik', 'sira' => 20, 'ad' => 'Blog', 'ikon' => 'fi-blog-text',
                      'alt' => 'Yazı ekle, düzenle; taslak, zamanlama, önizleme ve çöp kutusu', 'anahtarlar' => 'yazı makale haber blog'],
        'media' => [
            'acik' => true, 'grup' => 'icerik', 'sira' => 30,
            'ad' => 'Medya', 'ikon' => 'fi-picture',
            'alt' => 'Sitedeki görseller: yükleme, alt metin, kullanım yerleri',
            'anahtarlar' => 'görsel fotoğraf resim dosya yükle alt metin kütüphane',
        ],

        'menu' => [
            'acik' => true, 'grup' => 'sistem', 'sira' => 5,
            'ad' => 'Menü', 'ikon' => 'fi-menu-burger',
            'alt' => 'Header, mobil menü ve footer bağlantıları. Ürün menüsü Ürünler ekranından gelir.',
            'anahtarlar' => 'menü header footer bağlantı link kurumsal',
            'sekmeler' => [
                'top'    => ['ad' => 'Üst Menü', 'ikon' => 'fi-menu-burger', 'sema' => 'menu', 'arg' => ['bolum' => 'ust'],
                             'alt' => 'Header’daki başlıklar, Kurumsal menüsü, mobil menü.'],
                'footer' => ['ad' => 'Footer Bağlantıları', 'ikon' => 'fi-list', 'sema' => 'menu', 'arg' => ['bolum' => 'footer'],
                             'alt' => 'Footer’ın son sütunu.'],
            ],
        ],
        'seo' => [
            'acik' => true, 'grup' => 'sistem', 'sira' => 10,
            'ad' => 'SEO', 'ikon' => 'fi-chart-line-up',
            'alt' => 'Tüm sayfaların Google görünümü, SEO puanları, genel arama ayarları, yönlendirmeler, ölçüm ve doğrulama kodları',
            'anahtarlar' => 'google arama puan yönlendirme 301 redirect meta 404 analytics ga4 tag manager gtm ölçüm çerez onay pixel clarity search console doğrulama',
        ],
        'settings' => [
            'acik' => true, 'grup' => 'sistem', 'sira' => 20, 'altta' => true,
            'sekmeler' => [
                'business'  => ['ad' => 'İşletme Bilgileri', 'ikon' => 'fi-marker', 'sema' => 'ayarlar', 'arg' => ['bolum' => 'isletme'],
                                'alt' => 'Unvan, telefon, WhatsApp, e-posta, adresler.'],
                'footer'    => ['ad' => 'Footer ve Kapanış', 'ikon' => 'fi-edit', 'sema' => 'ayarlar', 'arg' => ['bolum' => 'footer'],
                                'alt' => 'Footer metni ve sayfa sonundaki çağrı alanı.'],
                'email'     => ['ad' => 'E-posta', 'ikon' => 'fi-envelope', 'sayfa' => 'eposta',
                                'alt' => 'Talep bildirimi ve şifre e-postası (SMTP).'],
                'users'     => ['ad' => 'Kullanıcılar', 'ikon' => 'fi-users', 'sayfa' => 'kullanicilar',
                                'alt' => 'Panel hesapları, roller, şifreler.'],
                'trash'     => ['ad' => 'Çöp Kutusu', 'ikon' => 'fi-trash', 'sayfa' => 'cop',
                                'alt' => 'Silinenler 30 gün burada; geri yüklenebilir.'],
                'activity'  => ['ad' => 'İşlem Kaydı', 'ikon' => 'fi-clock', 'sayfa' => 'islemler',
                                'alt' => 'Panelde kim, ne zaman, neyi değiştirdi.'],
            ],
            'ad' => 'Site Ayarları', 'ikon' => 'fi-settings',
            'alt' => 'İşletme bilgileri, footer metinleri, e-posta ve panel hesapları.',
            'anahtarlar' => 'ayar genel footer telefon adres e-posta smtp kullanıcı şifre',
        ],

        'upload'  => ['acik' => true, 'menude' => false, 'grup' => 'sistem', 'sira' => 90, 'ad' => 'Görsel yükle', 'ikon' => 'fi-picture', 'alt' => ''],
        'search'  => ['acik' => true, 'menude' => false, 'grup' => 'sistem', 'sira' => 91, 'ad' => 'Ara', 'ikon' => 'fi-search', 'alt' => ''],
        'help'    => ['acik' => true, 'altta' => true, 'grup' => 'sistem', 'sira' => 92, 'ad' => 'Yardım', 'ikon' => 'fi-interrogation',
                      'alt' => 'Panelin nasıl çalıştığı, her bölümün ne işe yaradığı ve sık karşılaşılan durumlar.'],
    ],
];
