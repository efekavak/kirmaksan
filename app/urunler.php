<?php
declare(strict_types=1);

/* Ürün sayfaları içeriği — mevcut kirmaksan.com ürün sayfalarından (2026-12-17). Anahtar = URUN_GRUPLARI 'yol' sonundaki ad.
   Alanlar: ozet (sayfa başı metni), gorsel, beyaz (görsel beyaz zeminli: kartta kırpılmadan sığdırılır), giris[], ozellikler[], secenek (baslik + liste), modeller[ad, ozellik, metin, gorsel],
   parcalar[ad, gorsel] (hat bileşenleri), tablolar[] (teknik tablo görseli), galeri[], detay[baslik => paragraflar]. Hepsi isteğe bağlı. */
const URUN_ICERIK = [
    'butik-tesisler' => [
        'ozet'    => 'Saatte 50 kg\'dan 850 kg\'a kadar zeytin işleyen, küçük üreticiye uygun kompakt zeytinyağı hatları.',
        'gorsel'  => 'assets/img/urun-butik-tesisler-4.jpg',
        'giris'   => [
            'Butik zeytinyağı üretim makinaları, teknolojik açıdan gelişmiş makinaların birbiriyle koordineli ve tam verimli kombinasyonlarıdır. Hatlarımız verimli, düşük bakım maliyetli ve zeytinyağı sıkımı için geliştirdiğimiz ürünlerden oluşur.',
            'Makinelerin yanı sıra uzman ekiplerimizle satış sonrası bakım, teknik destek ve yedek parça hizmeti veriyoruz.',
        ],
        'modeller' => [
            ['ad' => '50 Kg/Saat',  'ozellik' => 'Günlük 1,2 ton',  'metin' => 'Saatlik zeytin işleme kapasitesi 50 kg, günlük kapasitesi 1,2 tondur.', 'gorsel' => 'assets/img/urun-butik-tesisler-1.jpg'],
            ['ad' => '100 Kg/Saat', 'ozellik' => 'Günlük 2,4 ton',  'metin' => 'Saatlik zeytin işleme kapasitesi 100 kg, günlük kapasitesi 2,4 tondur.', 'gorsel' => 'assets/img/urun-butik-tesisler-2.jpg'],
            ['ad' => '250 Kg/Saat', 'ozellik' => 'Günlük 6 ton',    'metin' => 'Saatlik zeytin işleme kapasitesi 250 kg, günlük kapasitesi 6 tondur.', 'gorsel' => 'assets/img/urun-butik-tesisler-3.jpg'],
            ['ad' => '500 Kg/Saat', 'ozellik' => 'Günlük 12 ton',   'metin' => 'Saatlik zeytin işleme kapasitesi 500 kg, günlük kapasitesi 12 tondur. Adramis 10 dekantör ve 2×350 kg malaksörle çalışır.', 'gorsel' => 'assets/img/urun-butik-tesisler-4.jpg'],
            ['ad' => '850 Kg/Saat', 'ozellik' => 'Günlük 20 ton',   'metin' => 'Saatlik zeytin işleme kapasitesi 850 kg, günlük kapasitesi 20 tondur. Adramis 10 dekantör ve 3×350 kg malaksörle çalışır.', 'gorsel' => 'assets/img/urun-butik-tesisler-13.jpg'],
        ],
        'parcalar' => [
            ['ad' => 'Dekantör Adramis 10',                   'gorsel' => 'assets/img/urun-butik-tesisler-5.jpg'],
            ['ad' => 'Vibrasyon Eleği',                       'gorsel' => 'assets/img/urun-butik-tesisler-6.jpg'],
            ['ad' => 'Malaksör 2×350 Kg',                     'gorsel' => 'assets/img/urun-butik-tesisler-7.jpg'],
            ['ad' => 'Kırıcı',                                'gorsel' => 'assets/img/urun-butik-tesisler-8.jpg'],
            ['ad' => 'Kırıcı Elevatörü',                      'gorsel' => 'assets/img/urun-butik-tesisler-9.jpg'],
            ['ad' => 'Zeytin Yıkama',                         'gorsel' => 'assets/img/urun-butik-tesisler-10.jpg'],
            ['ad' => 'Zeytin Bunkeri, Taşıma Bandı, Aspiratör', 'gorsel' => 'assets/img/urun-butik-tesisler-11.jpg'],
        ],
        'tablolar' => [
            ['ad' => '500 Kg/Saat hat güç ve ağırlık bilgisi', 'gorsel' => 'assets/img/urun-butik-tesisler-12.jpg'],
            ['ad' => '750 Kg/Saat hat güç ve ağırlık bilgisi', 'gorsel' => 'assets/img/urun-butik-tesisler-15.jpg'],
        ],
        'detay' => [
            'Hat Nasıl Çalışır?' => [
                'Zeytin taşıma bandı, zeytinleri yapraklarından ayırarak yıkama bölümüne gönderir. Bunker, şase ve yaprak ayırıcı fandan oluşur; tamamı paslanmaz çeliktir. Yıkama makinesinde zeytinler kum ve toprak gibi yabancı maddelerden temizlenir.',
                'Kırıcı elevatörü yıkanan zeytinleri kırıcıya taşır. Kırıcı, zeytini parçalayarak hamur haline getirir. Hamur, malaksörün bağımsız haznelerinde belirli bir süre yoğrulur ve yağ salımı beklenir.',
                'Malaksörden gelen hamur, pompa ile dekantöre beslenir. Dekantörde yüksek merkezkaç kuvvetiyle yağ, su ve pirina birbirinden ayrılır. Yağ vibrasyon eleğinden süzülerek dinlenme tankına, pirina ise pirina helezonuyla stok alanına gider.',
            ],
        ],
    ],

    'orta-olcekli-tesisler' => [
        'ozet'    => 'Günde 40 ile 120 ton zeytin işleyen, senkronize çalışan dekantör, separatör ve malaksör hatları.',
        'gorsel'  => 'assets/img/urun-orta-olcekli-tesisler-1.jpg',
        'giris'   => [
            'Orta ölçekli zeytinyağı üretim tesislerinin saatlik ve günlük üretim kapasitesine göre dört farklı modeli bulunur.',
            'Kırmaksan Mühendislik, birbiriyle senkronize çalışan bu üretim teknolojisinin önde gelen markalarının yetkili satış temsilciliğini yapar; satış sonrası bakım, teknik destek ve yedek parça hizmeti verir.',
        ],
        'modeller' => [
            ['ad' => '40 Ton/Gün',  'ozellik' => 'Saatte 1.700 kg', 'metin' => 'Alfa Laval X4 dekantör, Alfa Laval 507 separatör ve 4×800 kg malaksörle kurulur.', 'gorsel' => 'assets/img/urun-orta-olcekli-tesisler-1.jpg'],
            ['ad' => '60 Ton/Gün',  'ozellik' => 'Saatte 2.500 kg', 'metin' => 'Alfa Laval X6 dekantör, Alfa Laval 510 separatör ve 6×800 kg malaksörle kurulur.', 'gorsel' => 'assets/img/urun-orta-olcekli-tesisler-10.jpg'],
            ['ad' => '80 Ton/Gün',  'ozellik' => 'Saatte 3.300 kg', 'metin' => 'Alfa Laval Y8 dekantör, Alfa Laval 510 separatör ve 4×800 kg malaksörle kurulur.', 'gorsel' => 'assets/img/urun-orta-olcekli-tesisler-11.jpg'],
            ['ad' => '120 Ton/Gün', 'ozellik' => 'Saatte 5.000 kg', 'metin' => 'Alfa Laval Y8 dekantör ve 8×800 kg malaksörle kurulur.', 'gorsel' => 'assets/img/urun-orta-olcekli-tesisler-15.jpg'],
        ],
        'parcalar' => [
            ['ad' => 'Separatör Alfa Laval 507',              'gorsel' => 'assets/img/urun-orta-olcekli-tesisler-2.jpg'],
            ['ad' => 'Vibrasyon Eleği',                       'gorsel' => 'assets/img/urun-orta-olcekli-tesisler-3.jpg'],
            ['ad' => 'Dekantör Alfa Laval X4',                'gorsel' => 'assets/img/urun-orta-olcekli-tesisler-4.jpg'],
            ['ad' => 'Malaksör 4×800 Kg',                     'gorsel' => 'assets/img/urun-orta-olcekli-tesisler-5.jpg'],
            ['ad' => 'Kırıcı',                                'gorsel' => 'assets/img/urun-orta-olcekli-tesisler-6.jpg'],
            ['ad' => 'Kırıcı Elevatörü',                      'gorsel' => 'assets/img/urun-orta-olcekli-tesisler-7.jpg'],
            ['ad' => 'Zeytin Yıkama',                         'gorsel' => 'assets/img/urun-orta-olcekli-tesisler-8.jpg'],
            ['ad' => 'Zeytin Bunkeri, Taşıma Bandı, Aspiratör', 'gorsel' => 'assets/img/urun-orta-olcekli-tesisler-9.jpg'],
        ],
    ],

    'buyuk-olcekli-tesisler' => [
        'ozet'    => 'Günde 200 ile 400 ton zeytin işleyen yüksek kapasiteli endüstriyel zeytinyağı fabrikaları.',
        'gorsel'  => 'assets/img/urun-buyuk-olcekli-tesisler-3.jpg',
        'giris'   => [
            'Büyük ölçekli zeytinyağı üretim tesislerinin günlük üretim kapasitesine göre üç farklı modeli bulunur.',
            'Hatlarımız, zeytinyağı sıkımı için koordineli çalışan, verimli ve düşük bakım maliyetli makinelerden oluşur. Kurulumun ardından bakım, teknik destek ve yedek parça hizmetini de biz veriyoruz.',
        ],
        'modeller' => [
            ['ad' => '200 Ton/Gün', 'ozellik' => 'Saatte 8.300 kg',  'metin' => 'Saatlik zeytin işleme kapasitesi 8.300 kg, günlük kapasitesi 200 tondur.', 'gorsel' => 'assets/img/urun-buyuk-olcekli-tesisler-1.jpg'],
            ['ad' => '300 Ton/Gün', 'ozellik' => 'Saatte 12.500 kg', 'metin' => 'Saatlik zeytin işleme kapasitesi 12.500 kg, günlük kapasitesi 300 tondur.', 'gorsel' => 'assets/img/urun-buyuk-olcekli-tesisler-2.jpg'],
            ['ad' => '400 Ton/Gün', 'ozellik' => 'Saatte 16.600 kg', 'metin' => 'Saatlik zeytin işleme kapasitesi 16.600 kg, günlük kapasitesi 400 tondur.', 'gorsel' => 'assets/img/urun-buyuk-olcekli-tesisler-3.jpg'],
        ],
    ],

    'pirina-fabrikalari' => [
        'ozet'    => 'İkinci ekstraksiyonda pirinayı susuzlaştırırken yağını geri kazanan dekantörler ve pirina tesisi makineleri.',
        'gorsel'  => 'assets/img/urun-pirina-fabrikalari-1.jpg',
        'beyaz'   => true,
        'giris'   => [
            'Enerjisi yüksek, katı ve sıvı yakıt olarak kullanılan pirinanın hazırlanması ve üretimi için gereken makine parkurunu mühendislik ekibimizle fabrikanıza kuruyoruz.',
            'Üretim alanınızı ve kapasitenizi göz önünde bulundurarak çizim, imalat ve kurulumu tamamlıyor; kurulumdan sonra bakım, onarım ve yetkili servis hizmetini de veriyoruz.',
        ],
        'secenek' => ['baslik' => 'Pirina Tesisi Ekipmanları', 'liste' => ['Redler bantları', 'Helezonlar', 'Döner tamburlu pirina kurutma fırınları', 'Kurutma kazanları', 'Tanklar']],
        'modeller' => [
            ['ad' => 'Alfa Laval X9T',  'ozellik' => 'Pirina dekantörü', 'metin' => 'İkinci ekstraksiyonda pirinayı susuzlaştırırken aynı anda yağ ekstraksiyonu için tasarlanmış yüksek randımanlı dekantör. Patentli Direct Drive (DD) sistemi, yağ berraklığı ile pirina kuruluğu arasındaki dengeyi korur; güç tüketimini ve bakım maliyetini azaltır.', 'gorsel' => 'assets/img/urun-pirina-fabrikalari-1.jpg'],
            ['ad' => 'Alfa Laval X11T', 'ozellik' => 'Pirina dekantörü', 'metin' => 'İkinci ekstraksiyon için yüksek randımanlı dekantör. Özel iç tasarımı santrifüj sırasında türbülansı en aza indirir; güvenilirlik, kolay bakım ve sessiz çalışmaya odaklanır.', 'gorsel' => null],
        ],
    ],

    'dekantor' => [
        'ozet'    => 'Zeytin hamurundaki yağı, suyu ve pirinayı santrifüj kuvvetiyle ayıran, hattın kapasitesini belirleyen ana makine.',
        'gorsel'  => 'assets/img/urun-dekantor-3.jpg',
        'beyaz'   => true,
        'giris'   => [
            'Dekantör, santrifüj kuvveti uygulayarak zeytin hamurundaki yağı, suyu ve pirinayı yoğunluklarına göre ayırır. Zeytin hamuru sürekli girerken aynı anda yağ çıkaran bu makine, işletmenin kapasitesini belirleyen ana ekipmandır.',
            'Alfa Laval dekantörlerin yanı sıra kendi ürettiğimiz Adramis serisini sunuyoruz.',
        ],
        'modeller' => [
            ['ad' => 'Alfa Laval Sigma 6', 'ozellik' => '2 faz', 'metin' => 'Yüksek randımanlı 2 faz üretim için; çift motorlu ve ters beslemeli. Kaçan yağı geri kazanır, daha az sıcaklık artışıyla temiz yağ çıkarır. 2 kademeli planet şanzıman ve patentli Direct Drive sistemi.', 'gorsel' => 'assets/img/urun-dekantor-1.jpg'],
            ['ad' => 'Alfa Laval X4',      'ozellik' => '2 ve 3 faz', 'metin' => 'Yüksek randıman, güvenilirlik, kolay bakım ve sessiz çalışma için tasarlandı. AISI 316 paslanmaz çelik; menteşeli üst kapak, aşırı yük koruma sistemi.', 'gorsel' => 'assets/img/urun-dekantor-2.jpg'],
            ['ad' => 'Alfa Laval Y8',      'ozellik' => '2 faz', 'metin' => 'Uygun maliyetli işletme için kompakt ve verimli. Birinci ve ikinci sıkımda yüksek randıman; tungsten aşınma koruması ve çift motor.', 'gorsel' => 'assets/img/urun-dekantor-3.jpg'],
            ['ad' => 'Alfa Laval X9T / X11T', 'ozellik' => 'Pirina', 'metin' => 'İkinci ekstraksiyonda pirinayı susuzlaştırırken yağ ekstraksiyonu için tasarlanmış yüksek randımanlı dekantörler.', 'gorsel' => null],
            ['ad' => 'Kırmaksan Adramis 10 / 10E', 'ozellik' => '7,5 kW / 11 kW', 'metin' => 'Yüksek hızda aynı yönde dönen tambur ve helezon, şanzıman ve gövdeden oluşur. Titreşim ve rulman sıcaklığı sensörleri, şanzımanda emniyet pimi ve hız kontrol sistemi bulunur.', 'gorsel' => 'assets/img/urun-dekantor-4.jpg'],
        ],
        'detay' => [
            'Dekantör Santrifüjün Avantajları' => [
                'Dekantör, özgül ağırlığı farklı katı ve sıvı karışımları ayıran yatay santrifüjlü bir makinedir. İşletme şartlarındaki ve üründeki değişimler sonucu etkilemediği için düzenli ve standart bir ayrıştırma sağlar.',
                'Ayrıştırmayı kısa sürede yaparak zaman, iş yükü ve enerji tasarrufu sağlar. Aşınmaya ve paslanmaya dayanıklı malzemeden üretildiği için gıda sektörüne uygundur; kurulumu ve kullanımı kolaydır.',
            ],
            'Dekantör Bakımı' => [
                'Yüzeylerde kalan zeytin hamuru zamanla fermente olarak kötü kokuya yol açabilir. Bu yüzden her sezon başlamadan önce makinenin parçaları sökülüp yıkanmalı ve kurutulmalıdır.',
            ],
        ],
    ],

    'separator' => [
        'ozet'    => 'Zeytinyağını berraklaştıran ve zeytin suyundaki yağ kalıntısını geri kazanan Alfa Laval separatörler.',
        'gorsel'  => 'assets/img/urun-separator-1.jpg',
        'beyaz'   => true,
        'giris'   => [
            'Separatör, yoğunlukları farklı katı ve sıvıları birbirinden ayıran makinedir. Zeytinyağı sektöründe daha saf ve temiz yağ elde etmek için yağın içindeki katıları ayırır.',
            'Yüksek hızda dönen tambur grubu santrifüj ayırmayı gerçekleştirir; normal şartlarda ayrılamayan küçük moleküller bile karışımdan arındırılır.',
        ],
        'ozellikler' => [
            'Kazan, diskler, kapaklar ve borular paslanmaz çelik',
            'Elektronik hız sayacı, hız limiti göstergesi ve vibrasyon sensörü',
            'CIP ile makineyi sökmeden yerinde yıkama',
            'Çalıştırma suyu dışında su tüketimi yok',
            'Aynı yağ üretimi için daha az elektrik tüketimi',
        ],
        'modeller' => [
            ['ad' => 'Alfa Laval 507', 'ozellik' => 'UVPX', 'metin' => 'Birbirine karışmış ve çözünmeyen iki sıvı fazı ayırırken katıları aralıklı olarak boşaltır. En çok yağı berraklaştırmak ve zeytin suyundaki yağı geri kazanmak için kullanılır.', 'gorsel' => 'assets/img/urun-separator-1.jpg'],
            ['ad' => 'Alfa Laval 510', 'ozellik' => 'UVPX', 'metin' => 'Yüksek ayırma verimi, kolay kurulum, çalışma rahatlığı ve hızlı servis. Yağın nihai saflığı son separatöre bağlı olduğundan berraklaştırmada ideal seçimdir.', 'gorsel' => 'assets/img/urun-separator-2.jpg'],
        ],
        'detay' => [
            'Separatör Nasıl Çalışır?' => [
                'Yağ, sabit bir giriş borusundan dönen santrifüj çanağına verilir ve dağıtıcıda yumuşakça hızlandırılır. Ayrışma diskler arasında olur: yağ fazı merkeze doğru hareket edip üst toplama bölümüne boşalır; su ve ağır katılar çevreye doğru ayrılır.',
                'Kazan boşaltma sistemi ve basınç kontrolü sayesinde yağ son damlasına kadar çıkarılabilir. Separasyon su eklemeden yapıldığı için sudan kaynaklı kirletici atık oluşmaz.',
            ],
        ],
    ],

    'malaksor' => [
        'ozet'    => 'Zeytin hamurunu belirli sıcaklıkta yoğurarak yağın ayrışmaya hazır hale gelmesini sağlayan su ceketli hazneler.',
        'gorsel'  => 'assets/img/urun-malaksor-5.jpg',
        'giris'   => [
            'Malaksör; serbest yağ, zeytin özsuyu, zeytin eti ve parçalanmış çekirdekten oluşan hamuru karıştırarak yağın kolayca ayrışabilmesi için gerekli koşulları hazırlar.',
            'Hazne sayısı üretim kapasitesine ve bölgesel koşullara göre değişir. Her hazne sabit hızlı bir redüktörle tahrik edilir ve hamuru hassasça yoğuran özel bir iç helezon içerir.',
        ],
        'ozellikler' => [
            'Hamuru belirli sıcaklıkta tutan kapalı devre su ceketi',
            'İç yüzeyler için su püskürtmeli yıkama sistemi',
            'Taşmayı önleyen sensörler',
            'Tamamen paslanmaz çelik',
            'Tesis ana kumanda panosu malaksör üzerinde',
        ],
        'modeller' => [
            ['ad' => 'Malaksör 2×350 Kg', 'ozellik' => '3 kW',   'metin' => 'Butik tesisler için iki hazneli malaksör.', 'gorsel' => 'assets/img/urun-malaksor-1.jpg'],
            ['ad' => 'Malaksör 3×350 Kg', 'ozellik' => '4,5 kW', 'metin' => 'Üç hazneli malaksör.', 'gorsel' => 'assets/img/urun-malaksor-3.jpg'],
            ['ad' => 'Malaksör 4×350 Kg', 'ozellik' => '6 kW',   'metin' => 'Dört hazneli malaksör.', 'gorsel' => 'assets/img/urun-malaksor-4.jpg'],
            ['ad' => 'Malaksör 4×800 Kg', 'ozellik' => 'Orta ölçek', 'metin' => 'Orta ölçekli tesisler için dört büyük hazneli malaksör.', 'gorsel' => 'assets/img/urun-malaksor-5.jpg'],
            ['ad' => 'Malaksör 6×800 Kg', 'ozellik' => '8,8 kW', 'metin' => 'Altı hazneli malaksör.', 'gorsel' => 'assets/img/urun-malaksor-6.jpg'],
            ['ad' => 'Malaksör 8×800 Kg', 'ozellik' => '10,1 kW', 'metin' => 'Sekiz hazneli malaksör.', 'gorsel' => 'assets/img/urun-malaksor-7.jpg'],
        ],
        'detay' => [
            'Çalışma Prensibi' => [
                'Kırıcıda kırılan zeytinler bir helezonla malaksörün birbirinden bağımsız haznelerine aktarılır. Hamur iç helezonla belirli bir süre yoğrulur ve yağ salımı beklenir.',
                'Hazır duruma gelen hamur, operatörün haznenin altındaki kelebek vanayı açmasıyla alttaki helezona ve oradan dekantörü besleyen hamur pompasına ulaşır.',
            ],
            'İyi Bir Malaksörde Neler Olmalı?' => [
                'Haznelerin üzerinde cam kapaklar bulunmalı; böylece hamurun dış ortamla teması kesilir ve yağ farklı tatlar almaz. Cam bölmeler, biriken yağı izleyip yoğurmanın tamamlanıp tamamlanmadığına karar vermeyi de kolaylaştırır.',
                'Zeytinle doğrudan temas eden tüm ekipman paslanmaz çelik olmalı ve kolay temizlenebilmelidir. Bu, hijyeni korur ve makinenin kullanım ömrünü uzatır.',
            ],
        ],
    ],

    'kirici' => [
        'ozet'    => 'Zeytini parçalayarak hamur haline getiren, dört çekiçli ve değiştirilebilir elekli paslanmaz kırıcılar.',
        'gorsel'  => 'assets/img/urun-kirici-1.jpg',
        'beyaz'   => true,
        'giris'   => [
            'Kırıcı, zeytinin yağa dönüşüm yolculuğundaki ilk adımı gerçekleştirir: zeytinleri parçalayarak hamur haline getirir.',
            'Merkezden beslenen zeytinler, motor miline doğrudan bağlı dört kollu çekiçlerle elek üzerinde kırılır. Aşırı yüklenmede güvenlik sensörü besleme hattını otomatik olarak durdurur.',
        ],
        'secenek'    => ['baslik' => 'Güç Seçenekleri', 'liste' => ['22 kW', '34 kW', '45 kW']],
        'ozellikler' => ['Komple paslanmaz çelik', 'Değiştirilebilir sabit elek', '4 çekiçli tip', 'Kolay bakım', 'Kullanıcı dostu'],
        'galeri'     => ['assets/img/urun-kirici-2.jpg', 'assets/img/urun-kirici-3.jpg'],
    ],

    'zeytin-yikama' => [
        'ozet'    => 'Zeytini yapraktan, kumdan ve topraktan arındıran, yaprak ayırıcılı komple paslanmaz yıkama makineleri.',
        'gorsel'  => 'assets/img/urun-zeytin-yikama-1.jpg',
        'beyaz'   => true,
        'giris'   => [
            'Zeytinler, su dolu hazneye taşıma bandıyla dökülür. Basınçlı suyun kaldırma kuvvetiyle zarar görmeden yüzerek taşınırken, zeytinden ağır yabancı maddeler haznenin dibine çöker.',
            'Biriken kir helezonla dışarı atılır ve yıkama suyu temiz kalır. Yıkanan zeytinler kırıcı elevatörüyle bir sonraki aşamaya geçer.',
        ],
        'secenek'    => ['baslik' => 'Kapasite Seçenekleri', 'liste' => ['40 Ton/Gün', '60 Ton/Gün', '80 Ton/Gün', '120 Ton/Gün', '150 Ton/Gün']],
        'ozellikler' => ['Komple paslanmaz çelik', 'Açık tip paslanmaz pompa', 'Alt temizlik vanası', 'Kir tahliye helezonu', '2 ton yıkama suyu', 'İkincil fan ve bant', 'Kolay bakım', 'Kullanıcı dostu'],
        'galeri'     => ['assets/img/urun-zeytin-yikama-2.jpg', 'assets/img/urun-zeytin-yikama-3.jpg'],
    ],

    'renk-ayirma' => [
        'ozet'    => 'Zeytini renk, boy ve kusura göre ayıran, Türk mühendislerince geliştirilmiş yerli renk ayırma makinesi.',
        'gorsel'  => 'assets/img/renk-ayirma.jpg',
        'giris'   => [
            'Kırmaksan zeytin renk ayırma makinesi, sektörün ihtiyaçlarına göre tamamen Türk mühendisler tarafından geliştirildi. Yerli üretim olduğu için ithal makinelere göre ulaşılabilir fiyatlıdır.',
            'V14 zeytin renk ayırıcı, saatte 2 ton zeytini %90 verimle renk ayırma işleminden geçirir. Optik sistem seçtiğiniz renkteki zeytinleri basınçlı havayla ayırır ve farklı haznelerde toplar.',
        ],
        'ozellikler' => ['Saatte 2 ton kapasite', '%90 ayırma verimi', 'Optik renk ayırma ve basınçlı hava ile ayrıştırma', 'Ayrılan zeytinler için ayrı hazneler', 'Bilgisayara bağlı kamera ile süreç takibi'],
    ],
];
