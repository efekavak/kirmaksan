# Rakip analizi

**Tarih:** 10.12.2026

**Hedef kümeler:** fabrika kurulumu, kurma maliyeti, butik tesis, dekantör, kurulum rehberi.

**Veri kaynağı ve sınırları:**
- `rakip_karsilastir.py` ile site başına 15 sayfa tarandı ([rakip-veri.md](rakip-veri.md)).
- Google'da 4 sorgunun ilk sayfasına bakıldı. Kişiselleştirilmemiş, tek oturum.
- [../ARASTIRMA.md](../ARASTIRMA.md) içindeki gözlemler kullanıldı.
- Trafik ve sıralama verisi yok. Örneklem küçük olduğu için sonuçlar yön göstericidir.

## Gerçek rakipler

| Site | Tür | Çıktığı kümeler | Neden güçlü |
|---|---|---|---|
| kocamaz.com.tr (Miniolive) | İşletme + arama | Butik tesis (1. sıra ve AI Bakışı'nın ana kaynağı), "zeytinyağı makinesi" (1. sıra) | Model başına ayrı ürün sayfası, adlı ve kapasiteli modeller, galeride gerçek proje (ör. "45–50 ton/gün, Ayvalık"). İçerik ince: ortalama 180 kelime, şema yok. |
| polatas.com.tr | İşletme + arama | Kurulum rehberi (1. sıra, AI özeti kaynağı), dekantör bilgi aramaları | Uzun rehber içerik (ortalama 811 kelime). Zeytinyağı, sitenin birçok sektöründen yalnız biri. Şema yok. |
| hausworld.com | İşletme + arama | Dekantör (organik 1.), kurulum maliyeti (reklam) | Derin içerik (ortalama 1.922 kelime), zengin şema (Product, FAQ, Breadcrumb), ücretli reklam. GPTBot ve Google-Extended'ı engelliyor, bu yüzden bazı AI yanıtlarında kaynak olamıyor. |
| bstm.com.tr | İşletme | Malaksör, kırıcı, yıkama | Adlı modüler üniteler (LETO, KRUSA, KLARA), her ünitenin kendi sayfası var. Şema zayıf (yalnız Organization). |
| Dikmaksan | İşletme + arama | Butik (AI Bakışı kaynağı) | Model sayfaları. Benzer ad riski taşıyor. |
| olivasa.com.tr, maliyeti.com.tr, Farmonaut, Tarım İmar | Arama rakibi | Kurma maliyeti (AI Bakışı kaynakları ve ilk sonuçlar) | Rakamlı bütçe aralıkları ve kalem listeleri. Kaynakları çoğu zaman belirsiz. |

**Niyet sinyali** (rakip sayılmaz): Zeytin Dergisi, ResearchGate, Facebook grupları. Kurma maliyeti aramasında yatırımcı forumları da çıkıyor; bu, talebin gerçek yatırımcıdan geldiğini gösteriyor.

## Yan yana

| Ölçüt | Kırmaksan (canlı) | Kocamaz | Polat | HAUS | BSTM |
|---|---|---|---|---|---|
| Sayfa türleri | Tesis, makine, 10 yazı | Model sayfaları, galeri | Sektör çözümleri, rehber | Ürün, model, vaka | Modüler ünite sayfaları |
| Kapsanan kümeler | Kurulum, dekantör, maliyet, belge | Butik, makine | Kurulum, dekantör, separatör | Dekantör, separatör, tesis | Malaksör, kırıcı, yıkama |
| İçerik derinliği (ort. kelime) | 688 | 180 | 811 | 1.922 | 712 |
| Özgün veri ve kanıt | Teknik oranlar; referans sayfası **boş** | Adlı proje galerisi | Sayaçlar | Ölçek rakamları, vaka hikâyeleri | Deney, kütüphane |
| Yazar ve güven | Rank Math Person şeması var, görünür yazar yok | Yok | Yok | Kurumsal | Kurumsal |
| Şema | Organization, Article, WebPage, Video | Yok | Yok | Çok zengin | Organization |
| Soru H2 oranı | 2/95 | 0/8 | 1/51 | 13/110 | 3/67 |
| AI yanıtlarında görünme | "dekantör nedir" sorgusunda kaynak | Butik sorgusunda ana kaynak | Kurulum rehberi kaynağı | Bot engeli yüzünden kısıtlı | Görülmedi |
| Dış izler | Food Sektör, sektorrehberim, bulurum | | | Basın, bayi ağı | |

## Boşluklar

| Boşluk | Kanıt | Hangi sayfa | Öncelik |
|---|---|---|---|
| **Kurma maliyeti sorgusunda üretici sesi yok.** AI Bakışı ve ilk sonuçlar, tesis kurmayan sitelerden besleniyor (olivasa, maliyeti.com.tr, Farmonaut). | 10.12.2026 sonuç sayfası | `/zeytinyagi-fabrikasi-kurma-maliyeti` yeniden yazılır: kalem tablosu, kapasiteye göre yol. Gerçek aralık ancak müşteri verirse yazılır. | 1 |
| **Kimsede kapasite seçici yok.** Yatırımcının ilk sorusu "günde kaç ton". | Rakip sitelerin incelemesi | `/zeytinyagi-tesisleri` hub'ı ve ana sayfa | 1 |
| **Butikte model sayfası yok.** Kocamaz, adlı ve kapasiteli modellerle AI Bakışı'nı dolduruyor. Kırmaksan'ın 5 kapasitesi var ama tek sayfada ve adsız. | Butik sonuç sayfası | `/zeytinyagi-tesisleri/butik` içinde her kapasite ayrı kart ve ayrı Product şeması. Ayrı adres yalnız içerik yeterliyse açılır. | 1 |
| **Referans ve kurulum kanıtı.** Kırmaksan'ın referans sayfası boş; Kocamaz adlı projeleriyle öne çıkıyor. | Canlı site, Kocamaz galerisi | `/referanslar` (gerçek liste gelince). 2021'deki 90 ton/gün teslimi ilk aday. | 1 |
| **Kurulum rehberi.** Polat 1. sırada, ama rehber çok sektörlü bir siteye ait. Kırmaksan'ın tek odağı zeytinyağı. | ARASTIRMA.md | `/zeytinyagi-fabrikasi-nasil-kurulur` | 2 |
| **Hibe ve teşvik.** Üretici sitelerinde resmî kaynaklı rehber yok. | Otomatik tamamlama (2025 ve 2026 varyantları) | `/zeytinyagi-fabrikasi-hibe-ve-tesvik` | 2 |
| **Servis kapısı.** Rakiplerde ayrı servis talep akışı zayıf ya da yok. | Rakip sitelerin incelemesi | `/servis` + form | 2 |

## Karar

Üç boşluktan, şu sırayla girilir:

1. **Tesis kurulumu ve kapasite.** `/zeytinyagi-tesisleri` hub'ı kapasite seçiciyle kurulur, butik sayfası model kartlarıyla. Hedef: "zeytinyağı fabrikası kurulumu" (şu an 4. sırada) ve "butik zeytinyağı makinesi" (Kocamaz'ın alanı).
2. **Maliyet ve kurulum rehberleri.** Mevcut maliyet yazısı üretici gözüyle yeniden yazılır, kurulum rehberi açılır. Hedef: tesis kurmayan sitelerin tuttuğu AI Bakışı kaynak alanı. Rakam yalnız müşteriden gelirse girer.
3. **Dekantör konumunu korumak ve ticarete bağlamak.** `/dekantor-nedir` aynen kalır, `/makineler/dekantor` sayfasına link verir. Hedef: "zeytinyağı dekantör" aramasında 3. sıradan yukarı çıkmak.

Rakiplerin metni kopyalanmaz. Yalnız kapsam ve boşluk analizi yapıldı.
