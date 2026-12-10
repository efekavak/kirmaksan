# Kelime haritası

**Veri kaynağı ve tarih (10.12.2026):**
- Google otomatik tamamlama: [oneriler.txt](oneriler.txt), 12 tohumdan 849 öneri. Talebin var olduğunu gösterir, büyüklüğünü göstermez. 288 sorgu boş döndü, liste eksik olabilir.
- Google sonuç sayfası: 4 sorgu (kişiselleştirilmemiş, tek oturum).
- [../ARASTIRMA.md](../ARASTIRMA.md) içindeki sıralama gözlemi.

**Eksik veri:**
- Hacim verisi yok. Ücretli araç ya da Search Console verisi gelirse öncelikler yeniden sıralanır.
- Canlı sitenin Search Console erişimi istenirse kazanılmış sorgular kesinleşir. Müşteri talep listesine eklenecek.

## Kümeler

| Küme | Örnek aramalar | Niyet | Talep sinyali (kaynak) | Rekabet (ilk sonuçlar) | İş değeri | Öncelik |
|---|---|---|---|---|---|---|
| Fabrika kurulumu | zeytinyağı fabrikası kurulumu, zeytinyağı üretim tesisi, zeytinyağı tesisi projesi, anahtar teslim | Ticari | Otomatik tamamlama; Kırmaksan "fabrikası kurulumu" aramasında 4. sırada | HAUS (reklam), Polat, Kocamaz | Yüksek | **1** |
| Kurma maliyeti | zeytinyağı fabrikası kurma maliyeti, kurulum maliyeti 2026, ne kadara mal olur, tesisi maliyeti | Bilgi + ticari | 11 öneri, yıllı varyantlar var; sonuçta AI Bakışı çıkıyor | AI Bakışı kaynakları: Farmonaut, olivasa, Tarım İmar. Web sonuçları: maliyeti.com.tr, Zeytin Dergisi. Kırmaksan ilk sonuçlarda yok | Yüksek | **1** |
| Butik tesis | butik zeytinyağı makinesi, butik zeytinyağı tesisi, butik fabrika maliyeti, soğuk sıkım makinesi | Ticari | 30+ öneri | Kocamaz 1. sırada ve AI Bakışı'nın ana kaynağı; Dikmaksan, Polat | Yüksek | **1** |
| Dekantör (ticari) | zeytinyağı dekantör, dekantör fiyatları, dekantör markaları, 2 el dekantör, 3 fazlı dekantör | Ticari | Otomatik tamamlama; Kırmaksan "zeytinyağı dekantör" aramasında 3. sırada | HAUS 1. sırada | Yüksek | **1** |
| Dekantör (bilgi) | dekantör nedir, ne işe yarar, çalışma prensibi, nasıl çalışır | Bilgi | Güçlü talep. **Kırmaksan organik 1. sırada ve AI Bakışı kaynağı** | Ermak, Polat, Aces | Orta | Koru |
| Kurulum rehberi | zeytinyağı fabrikası nasıl kurulur, kurmak için gerekli makineler, nasıl çalışır | Bilgi | Otomatik tamamlama | Polat 1. sırada ve AI özeti kaynağı (ARASTIRMA.md) | Yüksek | **2** |
| Belge ve ruhsat | gerekli belgeler, fabrikası ruhsatı nasıl alınır | Bilgi | Otomatik tamamlama; mevcut yazı var | Resmî kurum ve rehber siteleri | Orta | 2 |
| Hibe ve teşvik | zeytinyağı fabrikası hibe desteği 2026, devlet desteği, KOSGEB, teşvik | Bilgi | 9 öneri, yıllı varyantlar | Resmî kurumlar (TKDK, KOSGEB) ve haber siteleri | Orta | 2 |
| Orta ve büyük ölçek | kontinü zeytinyağı tesisi, sanayi tipi zeytinyağı makinesi, ton/gün | Ticari | Az öneri. Alıcı kitle dar ama değerli | HAUS, Polat | Yüksek | 2 |
| Malaksör | malaksör fiyatları, zeytinyağı malaksör, vakumlu malaksör, malaksör nedir | Ticari + bilgi | 16 öneri | BSTM (LETO), Polat, HAUS | Orta | 2 |
| Separatör | zeytinyağı separatörü, santrifüj separatör, separatör ve dekantör farkı, separator alfa laval | Ticari + bilgi | "Separatör" önerilerinin çoğu başka sektör (motor, tıp, kırtasiye); zeytinyağı payı küçük | HAUS, Polat | Orta | 3 |
| Pirina | pirina fabrikası kurulum maliyeti, pirina fabrikası nedir | Ticari + bilgi | 17 öneri. Çoğu belirli fabrikaların adı (Ayvalık, Gömeç, Havran), yani yön arama | Kırmaksan ilk 7'de yok | Orta | 3 |
| Renk ayırma | zeytin renk ayırma makinası, renk ayırma makinesi fiyatı | Ticari | 3 öneri. Dar ama Kırmaksan 5. sırada, ürün yerli | Az rakip | Orta | 3 |
| Kırıcı (sanayi) | zeytin kırıcı makinesi, sanayi tipi zeytin kırma | Ticari | Sanayi tipi payı küçük (aşağıya bakın) | BSTM (KRUSA) | Düşük-orta | 3 |
| Yıkama | zeytin yıkama makinesi | Ticari | 1 öneri | BSTM (KLARA) | Düşük | 3 |
| Servis ve yedek parça | dekantör bakımı, dekantör helezon, separatör servisi | Ticari | Az öneri. Mevcut müşterinin araması ve marka aramasıyla birlikte gelir | Az rakip | Yüksek (tekrarlayan gelir) | 2 |
| Marka | kırmaksan, kırmaksan zeytinyağı makinesi | Marka | Temiz (marka.md) | Yok | Yüksek | Koru |

## Hedeflenmeyen kümeler

| Küme | Neden |
|---|---|
| Ev tipi ve sofralık zeytin kırma: "ev tipi zeytin kırma makinesi", "yeşil zeytin kırma", "ahşap zeytin kırma makinesi yapımı", "zeytin kırma ve çizme" | Önerilerin çoğu (65 kırma önerisinin büyük kısmı) sofralık zeytini çizen ev aleti arıyor. Kırmaksan'ın kırıcısı yağ hattı için hamur kırıcı. Trafik gelir, teklif gelmez. |
| Ev tipi zeytinyağı makinesi: "zeytinyağı makinesi ev tipi bim" | Ürün yok |
| Başka sektör separatörü ve dekantörü: motor, tıp, kırtasiye separatörü; şarap ve viski dekantörü; atık su ve çamur dekantörü | Ürün ve niyet uyumsuz. Atık su dekantörü yalnız müşteri bu işi yapıyorsa açılır (sorulacak). |
| İkinci el ve sahibinden: "2 el dekantör", "sahibinden butik makine" | İlan sitesi niyeti. İkinci el ya da yenilenmiş makine satışı varsa açılabilir (sorulacak). |
| Belirli pirina fabrikalarının adı: "Gömeç pirina fabrikası" | Yön ya da iş arama niyeti |
| Tüketici zeytinyağı konuları: soğuk sıkım nedir, zeytinyağı hakkında merak edilenler | Alıcı kitle değil. Mevcut iki yazı silinmez, ama yeni yazı açılmaz. |
| Rakip marka aramaları: HAUS dekantör, Polat malaksör, LETO malaksör | Rakip adını hedeflemek marka riski taşır. Karşılaştırma yazısı açılmaz. |

## Site haritası kararı

[../CALISMA.md](../CALISMA.md) 1.3'teki taslağa göre farklar:

1. **Blog yazıları kökte kalır** (`/dekantor-nedir` gibi). Mevcut yapı bu ve "dekantör nedir" 1. sırada. Adresi değişmeyen yazı, sıralama riski taşımaz. Yeni yazılar da aynı düzende açılır.
2. **Tesisler hub'ı:** `/zeytinyagi-tesisleri` altında `/butik`, `/orta-olcekli`, `/buyuk-olcekli`. Mevcut üç benzer sayfa (`/zeytinyagi-uretim-tesisi` ve iki ayrı "orta ölçekli" sayfa) bunlarda birleşir.
3. **Makineler hub'ı:** `/makineler` altında 6 ürün sayfası. Ürün sayfası ticari aramayı, aynı makinenin "nedir" yazısı bilgi aramasını karşılar; ikisi birbirine link verir.
4. **Çakışan yazılar birleşir** (öneri, müşteri onayına sunulur):
   - `/zeytinyagi-seperator-makinesi` → `/makineler/separator`
   - `/zeytin-kirma-makinasi` → `/makineler/kirici`
   - Gerekçe: aynı işi yapan ikinci sayfa, sitenin kendi sayfasıyla yarışıyor. Kırma yazısı ayrıca ev tipi niyete çekiyor.
5. **Pirina:** `/pirina-tesisleri` (mevcut `/pirina-fabrikalari` adresinden 301).
6. **Kariyer:** müşteri hâlâ ilan veriyorsa `/kariyer` kalır, vermiyorsa `/kurumsal` sayfasına 301 yapılır (sorulacak).
7. **Yeni yazılar:**
   - `/zeytinyagi-fabrikasi-nasil-kurulur`
   - `/zeytinyagi-fabrikasi-hibe-ve-tesvik`
   - `/dekantor-ve-separator-farki`

Eski adreslerden yenilere tam liste: [yonlendirme.md](yonlendirme.md).

## Sayfa planı

Title eşiği 50–60, description eşiği 120–156 karakter. Hepsi betikle sayıldı (` | Kırmaksan` eki dahil).

**Rakamlar:** Title ve description'lardaki rakamlar canlı siteden alındı (kapasite aralıkları, V14 değerleri). Müşteri farklı rakam verirse güncellenir.

**Ana sayfa H1:** tasarımdaki hero başlığıyla aynı olur. Burada önerilen H1, ana terimi taşıyan sürüm. Hero metni bundan farklı olacaksa ana terim alt metinde geçer.

### Kurumsal ve ticari sayfalar

| URL | Küme | Sayfa türü | Title | Alternatif title | Description | H1 | Şema |
|---|---|---|---|---|---|---|---|
| `/` | Fabrika kurulumu, marka | Ana sayfa | Zeytinyağı Fabrikası Kurulumu ve Makineleri \| Kırmaksan | Kırmaksan: Anahtar Teslim Zeytinyağı Tesisleri, Edremit | Edremit'ten anahtar teslim zeytinyağı ve pirina tesisleri: proje, ruhsat, kurulum ve servis tek elden. 50 kg/saatten 400 ton/güne teklif alın. | Anahtar teslim zeytinyağı tesisleri | Organization, WebSite |
| `/zeytinyagi-tesisleri` | Fabrika kurulumu | Hub + kapasite seçici | Anahtar Teslim Zeytinyağı Üretim Tesisi Kurulumu \| Kırmaksan | Zeytinyağı Fabrikası Kurulumu: Butikten Büyüğe \| Kırmaksan | Günde kaç ton zeytin işleyeceksiniz? Kapasitenize göre butik, orta ya da büyük ölçekli zeytinyağı tesisini projeden servise anahtar teslim kuruyoruz. | Zeytinyağı üretim tesisi kurulumu | Service, BreadcrumbList |
| `/zeytinyagi-tesisleri/butik` | Butik tesis | Ürün/hizmet | Butik Zeytinyağı Makinesi, 50–850 kg/saat \| Kırmaksan | Butik Zeytinyağı Fabrikası Kurulumu ve Servisi \| Kırmaksan | Saatte 50 ile 850 kg zeytin işleyen butik zeytinyağı tesisleri: kırıcı, malaksör ve dekantörle soğuk sıkıma uygun kompakt hat. Kurulum ve servis dahil. | Butik zeytinyağı tesisleri | Product (model başına), BreadcrumbList |
| `/zeytinyagi-tesisleri/orta-olcekli` | Orta ölçek | Ürün/hizmet | Orta Ölçekli Zeytinyağı Tesisi, 40–120 Ton/Gün \| Kırmaksan | 40–120 Ton/Gün Kontinü Zeytinyağı Fabrikası \| Kırmaksan | Günde 40 ile 120 ton zeytin işleyen kontinü zeytinyağı tesisleri. Hat şeması, makine listesi, bina ihtiyacı ve kurulum süreci tek sayfada; teklif isteyin. | Orta ölçekli zeytinyağı tesisleri | Service, BreadcrumbList |
| `/zeytinyagi-tesisleri/buyuk-olcekli` | Büyük ölçek | Ürün/hizmet | Büyük Ölçekli Zeytinyağı Tesisi, 200–400 Ton/Gün \| Kırmaksan | 200–400 Ton/Gün Zeytinyağı Üretim Tesisi \| Kırmaksan | Günde 200 ile 400 ton zeytin işleyen büyük ölçekli zeytinyağı fabrikaları: çok hatlı yerleşim, proje, kurulum ve sezon boyunca servis. Teklif isteyin. | Büyük ölçekli zeytinyağı tesisleri | Service, BreadcrumbList |
| `/pirina-tesisleri` | Pirina | Hizmet | Pirina Fabrikası Kurulumu ve Ekipmanları \| Kırmaksan | Pirina Tesisi: Proje, Makine ve Kurulum \| Kırmaksan | Pirina fabrikası nedir, hangi makinelerle kurulur? Zeytinyağı tesisinden çıkan pirinayı değerlendiren tesisleri projeden servise anahtar teslim kuruyoruz. | Pirina fabrikası kurulumu | Service, BreadcrumbList |
| `/makineler` | Makine (genel) | Kategori hub | Zeytinyağı Fabrikası Makineleri ve Ekipmanları \| Kırmaksan | Zeytinyağı Makineleri: Dekantör ve Separatör \| Kırmaksan | Zeytinyağı üretim hattındaki her makine tek yerde: yıkama, kırıcı, malaksör, dekantör, separatör ve renk ayırma. Teknik bilgi alın, teklif isteyin. | Zeytinyağı makineleri | CollectionPage, ItemList, BreadcrumbList |
| `/makineler/dekantor` | Dekantör (ticari) | Ürün | Zeytinyağı Dekantörü: Modeller ve Teklif \| Kırmaksan | Zeytinyağı Dekantör Makinesi, 2 ve 3 Fazlı \| Kırmaksan | Zeytinyağı dekantörü seçerken kapasite, faz sayısı ve servis önemlidir. Sunduğumuz dekantör modellerini, teknik değerlerini ve kurulum desteğini inceleyin. | Zeytinyağı dekantörü | Product (model başına), BreadcrumbList |
| `/makineler/separator` | Separatör | Ürün | Zeytinyağı Separatörü, Santrifüj Ayırıcı \| Kırmaksan | Santrifüj Separatör: Zeytinyağı İçin Modeller \| Kırmaksan | Zeytinyağı separatörü, dekantörden çıkan yağdaki su ve tortuyu santrifüjle ayırır. Modelleri, kapasiteleri, bakım ve yedek parça desteğini inceleyin. | Zeytinyağı separatörü | Product, BreadcrumbList |
| `/makineler/malaksor` | Malaksör | Ürün | Zeytinyağı Malaksörü: Kapasite ve Teklif \| Kırmaksan | Malaksör Makinesi, Zeytin Hamuru Yoğurma \| Kırmaksan | Malaksör, kırılan zeytin hamurunu kontrollü sıcaklıkta yoğurarak yağın ayrılmasını kolaylaştırır. Hat kapasitenize uygun malaksör için teklif isteyin. | Malaksör | Product, BreadcrumbList |
| `/makineler/kirici` | Kırıcı (sanayi) | Ürün | Zeytin Kırıcı Makinesi, Zeytinyağı Hattı İçin \| Kırmaksan | Zeytin Kırıcı: Sanayi Tipi Zeytinyağı Makinesi \| Kırmaksan | Zeytinyağı hattının ilk adımı: zeytini hamura dönüştüren sanayi tipi zeytin kırıcı. Kapasite seçenekleri, elek ve bakım bilgisi; teklif isteyin. | Zeytin kırıcı makinesi | Product, BreadcrumbList |
| `/makineler/yikama` | Yıkama | Ürün | Zeytin Yıkama Makinesi, Zeytinyağı Hattı İçin \| Kırmaksan | Zeytinyağı Tesisi İçin Yıkama Makinesi \| Kırmaksan | Zeytin yıkama makinesi, kırmadan önce zeytini toprak, taş ve yapraktan arındırır. Hat kapasitenize uygun sanayi tipi yıkama ünitesi için teklif isteyin. | Zeytin yıkama makinesi | Product, BreadcrumbList |
| `/makineler/renk-ayirma` | Renk ayırma | Ürün | Zeytin Renk Ayırma Makinesi V14, Yerli Üretim \| Kırmaksan | V14 Zeytin Renk Ayırıcı: 2 Ton/Saat, 12 Çıkış \| Kırmaksan | V14 zeytin renk ayırma makinesi: saatte 2 ton, 12 çıkış, optik kamera ve basınçlı hava ile ayrım. Yerli üretim, kurulum ve servis desteğiyle. | Zeytin renk ayırma makinesi V14 | Product, BreadcrumbList |
| `/servis` | Servis | Hizmet + form | Zeytinyağı Tesisi Servis, Bakım ve Yedek Parça \| Kırmaksan | Dekantör ve Separatör Bakımı, Revizyonu \| Kırmaksan | Sezon öncesi bakım, arıza servisi, dekantör ve separatör revizyonu, orijinal yedek parça. Tesisiniz için servis talebini formdan hemen iletin. | Servis, bakım ve yedek parça | Service, BreadcrumbList |
| `/muhendislik` | Kurulum (proje), belge | Hizmet | Zeytinyağı Fabrikası Projesi ve Ruhsat Desteği \| Kırmaksan | Zeytinyağı Tesisi Projesi, Mimari Çizim \| Kırmaksan | Zeytinyağı fabrikası kurmadan önce yerleşim projesi, mimari çizim ve ruhsat süreci. Arsadan ilk sıkıma kadar mühendislik desteğimizi inceleyin. | Proje, mimari çizim ve ruhsat | Service, BreadcrumbList |
| `/referanslar` | Kanıt | Liste | Kurduğumuz Zeytinyağı Tesisleri ve Referanslar \| Kırmaksan | Referanslar: Teslim Edilen Zeytinyağı Tesisleri \| Kırmaksan | Türkiye'de ve yurt dışında kurduğumuz zeytinyağı ve pirina tesisleri: il, kapasite ve teslim yılıyla. Benzer kapasitedeki tesisleri inceleyin. | Kurduğumuz tesisler | CollectionPage, BreadcrumbList |
| `/kurumsal` | Marka, entity | Hakkımızda | Hakkımızda: 2012'den Beri Edremit'te Mühendislik \| Kırmaksan | Kurumsal: Ekip, Fabrika, Belgeler ve Kariyer \| Kırmaksan | Kırmaksan, 2012'de Edremit'te Makine Mühendisi İlkan Kırdan tarafından kuruldu. Zeytinyağı ve pirina tesislerini projeden servise kuruyoruz. | Hakkımızda | AboutPage, Person (kurucu), BreadcrumbList |
| `/iletisim` | İşlem | İletişim + teklif formu | İletişim ve Teklif: Edremit Ofis, OSB Fabrika \| Kırmaksan | Teklif İsteyin: Zeytinyağı Tesisi ve Makine \| Kırmaksan | Zeytinyağı tesisi ya da makine için teklif isteyin. Edremit ofisimiz ve Balıkesir OSB'deki fabrikamızın adresi, telefon ve WhatsApp hattı bu sayfada. | İletişim ve teklif | ContactPage, BreadcrumbList |
| `/blog` | Rehber hub | Liste | Zeytinyağı Fabrikası Rehberleri ve Blog Yazıları \| Kırmaksan | Blog: Zeytinyağı Tesisi Kurma Rehberleri \| Kırmaksan | Zeytinyağı fabrikası kurma maliyeti, gerekli belgeler, dekantör ve malaksör nedir? Tesis kuracaklar için mühendislik rehberleri ve güncel yazılar. | Rehberler | Blog, BreadcrumbList |

**Kalite notları:**
- **Product şeması:** fiyat (`offers`) yayınlanmadığı için Google ürün zengin sonucu çıkmaz. Şema yine de ürünü, modeli ve markayı tanımlar.
- **Dekantör marka alanı:** Alfa Laval model adları `brand: Alfa Laval` olarak yazılabilir, çünkü bu ürünün kendi markasıdır. "Yetkili distribütör" ifadesi ise ne şemaya ne metne girer.
- **ADRAMİS:** sahibi doğrulanınca yazılır.

### Blog yazıları (adresler korunur)

| URL | Durum | Küme | Title | Not |
|---|---|---|---|---|
| `/dekantor-nedir` | Mevcut, **dokunma** | Dekantör (bilgi) | Mevcut: "Dekantör Nedir? Ne İşe Yarar?" | 1. sırada ve AI Bakışı kaynağı. Taşımada metin, title ve adres aynen kalır; yalnız `/makineler/dekantor` ve `/dekantor-ve-separator-farki` sayfalarına link eklenir. |
| `/zeytinyagi-fabrikasi-kurma-maliyeti` | Mevcut, güncellenecek | Kurma maliyeti | Zeytinyağı Fabrikası Kurma Maliyeti 2026 \| Kırmaksan | Başlıkta "2024" kalmış. Kalem tablosuna dönüşür. Rakam yalnız müşteri verirse girer; vermezse etken tablosu ve teklif çağrısı kullanılır. |
| `/zeytinyagi-uretimi-nasil-yapilir` | Mevcut | Kurulum rehberi (süreç) | Mevcut korunur | Üretim hattı anlatımıyla aynı akış; ana sayfadaki hat bölümüne link verir. |
| `/zeytin-yag-fabrikasi-kurmak-icin-gerekli-belgeler` | Mevcut, title düzeltilecek | Belge ve ruhsat | Zeytinyağı Fabrikası Kurmak İçin Gerekli Belgeler \| Kırmaksan | Adres yazım hatalı ama korunur. Mevzuat iddiaları resmî kaynağa linklenir ve tarih kontrolünden geçer. |
| `/malaksor-nedir` | Mevcut | Malaksör | Mevcut korunur | `/makineler/malaksor` sayfasına link verir. |
| `/santrifuj-separator-nedir` | Mevcut | Separatör | Mevcut korunur | `/makineler/separator` sayfasına link verir. |
| `/soguk-sikim-zeytin-yag-nedir` | Mevcut, düşük öncelik | Tüketici | Title'daki "Özeliikleri" yazım hatası düzeltilir | Yeni yazı açılmaz. |
| `/zeytinyagi-hakkinda-merak-edilenler` | Mevcut, düşük öncelik | Tüketici | Mevcut korunur | |
| `/zeytinyagi-fabrikasi-nasil-kurulur` | **Yeni** | Kurulum rehberi | Zeytinyağı Fabrikası Nasıl Kurulur? Adım Adım \| Kırmaksan | Polat'ın 1. sıradaki rehberine karşı boşluk: kapasiteye göre yol, gerçek kurulum süresi (müşteriden), makine listesi. Description: "Zeytinyağı fabrikası kurmak için arsa, ruhsat, proje, makine seçimi ve kurulum adımları sırasıyla. Kaç ay sürer, hangi makineler gerekir, burada." |
| `/zeytinyagi-fabrikasi-hibe-ve-tesvik` | **Yeni** | Hibe ve teşvik | Zeytinyağı Fabrikası Hibe ve Teşvikleri 2026 \| Kırmaksan | Her iddia TKDK, KOSGEB ya da Sanayi Bakanlığı'nın birincil sayfasına linklenir ve yayın günü doğrulanır. Description: "Zeytinyağı fabrikası kurarken başvurulabilecek hibe ve teşvikler: TKDK, KOSGEB ve yatırım teşvik belgesi. Şartlar ve başvuru adımları resmî kaynaklarla." |
| `/dekantor-ve-separator-farki` | **Yeni** | Separatör, dekantör | Dekantör ve Separatör Farkı Nedir? Karşılaştırma \| Kırmaksan | Öneri listesinde "seperatör ve dekantör farkı" var. Karşılaştırma tablosu. Description: "Dekantör ve separatör ikisi de santrifüjle ayırır ama farklı işi yapar. Zeytinyağı hattında hangisi ne zaman kullanılır, tabloyla karşılaştırdık." |

Blog yazılarının şeması: BlogPosting ve BreadcrumbList. Yazar alanı İlkan Kırdan (Person), yalnız müşteri onaylarsa. Onay yoksa Organization yazar olur.

## İç link planı

| Kaynak | Bağlantı metni (örnek) | Hedef | Neden |
|---|---|---|---|
| Ana sayfa, kapasite seçici | "butik tesis", "orta ölçekli tesis", "büyük ölçekli tesis" | Üç tesis sayfası | En çok link alan sayfadan dönüşüm sayfalarına değer akışı |
| Ana sayfa, üretim hattı bölümü | Her makine adı | `/makineler/*` | Süreç anlatımından ürün sayfalarına |
| `/dekantor-nedir` | "zeytinyağı dekantörü modelleri" | `/makineler/dekantor` | Sıralaması güçlü yazıdan ticari sayfaya |
| `/makineler/dekantor` | "dekantör nasıl çalışır" | `/dekantor-nedir` | Bilgi arayanı rehbere yönlendirir, iki niyet ayrı kalır |
| `/zeytinyagi-fabrikasi-kurma-maliyeti` | "kapasitenize uygun tesis" | `/zeytinyagi-tesisleri` | Maliyet okuyan kişi teklif adayıdır |
| `/zeytinyagi-fabrikasi-kurma-maliyeti` | "hibe ve teşvikler" | `/zeytinyagi-fabrikasi-hibe-ve-tesvik` | Doğal alt soru |
| `/zeytinyagi-fabrikasi-nasil-kurulur` | "proje ve ruhsat desteği", "gerekli belgeler" | `/muhendislik`, belge yazısı | Kurulum rehberi hub görevi görür |
| Tesis sayfaları | Hattaki makine adları | `/makineler/*` | Tesis → bileşen |
| Makine sayfaları | "bu makinenin kullanıldığı tesisler" | İlgili tesis sayfası | Bileşen → tesis |
| Her ürün ve tesis sayfası | "servis ve yedek parça" | `/servis` | Mevcut müşteri yolu |
| Referans kartları | Tesis kapasitesi | İlgili tesis sayfası | Kanıttan ürüne |

Tüm önemli sayfalar ana sayfadan en çok 2 tıklama uzakta (menü ve hub üzerinden).

## Soru listesi (SSS ve blog başlıkları)

Kaynaklar: otomatik tamamlama, Google'daki "Diğer sorular" kutusu, rakip SSS'leri. En değerli kaynak, müşterinin telefonda en sık duyduğu sorular (istendi).

| Küme | Soru | Sayfa | Özgün kanıt |
|---|---|---|---|
| Kurma maliyeti | Zeytinyağı fabrikası kurmak ne kadara mal olur? | Maliyet yazısı | Müşterinin gerçek bütçe aralıkları (istendi) |
| Kurma maliyeti | Butik zeytinyağı fabrikası maliyeti nedir? | `/zeytinyagi-tesisleri/butik` + maliyet yazısı | Aynı |
| Kurulum rehberi | Zeytinyağı fabrikası nasıl kurulur, kaç ayda kurulur? | Kurulum yazısı | Gerçek kurulum süresi (müşteriden) |
| Kurulum rehberi | Zeytinyağı fabrikası için hangi makineler gerekir? | Kurulum yazısı, `/makineler` | Kırmaksan hat şeması |
| Fabrika kurulumu | Günde kaç ton zeytin için hangi tesis gerekir? | `/zeytinyagi-tesisleri` (kapasite seçici) | Canlı sitedeki kapasite tablosu |
| Fabrika kurulumu | Zeytinyağı fabrikası yılda kaç ay çalışır? | `/zeytinyagi-tesisleri` SSS | Müşteri deneyimi |
| Belge ve ruhsat | Zeytinyağı fabrikası ruhsatı nasıl alınır? | Belgeler yazısı, `/muhendislik` | Resmî kaynak + Kırmaksan'ın ruhsat hizmeti |
| Hibe ve teşvik | Zeytinyağı fabrikası için devlet desteği var mı? | Hibe yazısı | Resmî kaynaklar |
| Dekantör | Dekantör nasıl çalışır? 2 fazlı ve 3 fazlı farkı nedir? | `/dekantor-nedir` | Mevcut teknik metin |
| Dekantör | Dekantörden ne kadar yağ çıkar? | `/makineler/dekantor` | %20 / %40 / %40 tipik oranı (koşuluyla) |
| Separatör | Dekantör ve separatör farkı nedir? | Fark yazısı | Hattaki yerleri |
| Malaksör | Malaksörde sıcaklık ve süre neden önemli? | `/malaksor-nedir` | Mühendislik bilgisi |
| Pirina | Pirina fabrikası nedir, ne üretir? | `/pirina-tesisleri` SSS | Müşteri bilgisi |
| Servis | Sezon öncesi bakım neleri kapsar? | `/servis` | Müşterinin bakım listesi |
| Renk ayırma | Zeytin renk ayırma makinesi ne işe yarar? | `/makineler/renk-ayirma` | V14 değerleri |

**Biçim:** soru başlığı ve ilk 1–2 cümlede tam cevap (40–60 kelime) yalnız blog ve SSS'de uygulanır. Ürün ve tesis sayfalarında başlıkların hepsi soruya çevrilmez.
