# Kırmaksan — Çalışma Dosyası

> Kurumsal kimlik sitesi yenileme. Araştırma notu: [ARASTIRMA.md](ARASTIRMA.md) · Tasarım yönü: [YON.md](YON.md).
> **Çalışma kuralı:** Adımları sırayla, tek tek yapıyoruz. Her adımın sonunda kontrol var. Kontrol geçmeden ve onay alınmadan bir sonraki adıma geçilmiyor.
> Bir adım bittiğinde kutusu `[x]` yapılır ve tarihi yazılır.

---

## 1. İzleyeceğimiz yön

### 1.1 Mesaj
**"Edremit'ten anahtar teslim zeytinyağı tesisi."**
Kırmaksan dev bir üretici değil, tek makine satan bir firma da değil. Projeyi, ruhsatı, kurulumu ve servisi tek elden veriyor. Sitenin her sayfası bu mesajı taşıyacak.

Ziyaretçinin izleyeceği yol:
1. Ne kurduğunu görür (tesisler).
2. Nasıl çalıştığını anlar (süreç).
3. Kime kurulduğunu görür (referanslar).
4. Teklif ister.

### 1.2 Görsel yön: B seçildi, ayrıntılar [YON.md](YON.md) içinde

**B tabanlı hibrit: "Mühendislik çizimi" ve koyu sahneler.**

**Zemin ve tipografi**
- Açık çelik-beyaz zemin (#EEF0F1 civarı) ve siyah tipografi.
- Ödüllü endüstriyel sitelerin ortak dili bu (Mecha, Euroinox, Cly-Del).
- Ciddi, güven veren, B2B'ye uygun bir ton.

**Renk**
- Tek vurgu rengi: **logo kırmızısı.** Yalnız dolgu olarak kullanılır (birincil buton, teklif CTA'sı); yüzeyin yaklaşık %5'ini geçmez.
- Mevcut sitedeki yeşil bırakılır, çünkü logoyla çelişiyor. Bu karar müşteriye sorulacak.
- Zeytinyağı altını ikincil sıcaklık olarak çok az kullanılır.

**Koyu sahneler**
- Süreç anlatımı ve footer'a yapışık kapanış bandı koyu (near-black) olur.
- Böylece A yönündeki sinematik "wow" etkisi korunur, ama site karanlık bir siteye dönüşmez.

**Görsel**
- Gerçek tesis fotoğrafı ve videosu esas.
- Eksik kalan yerler için yapay zekâ görseli (Magnific) kullanılır. Maliyet önceden söylenir.
- Stok fotoğraf kullanılmaz.

**Font**
- Onest (latin-ext). Ayrı bir display font gerekirse önce sorulur.

**İmza etkileşimler** (ilk teslim "saf görünüm" kalmasın diye baştan planlandı)
1. **Kapasite seçici:** "Günde kaç ton zeytin işleyeceksiniz?" sorusuna verilen cevaba göre uygun tesis (butik / orta / büyük) ve hat şeması önerilir. Rakiplerde bu yok.
2. **Üretim hattı anlatımı:** zeytin → yıkama → kırma → malaksör → dekantör → separatör → tank. Scroll ile ilerleyen ince çizgi (hairline) teknik çizim, her makineye gelindiğinde gerçek fotoğrafa dönüşür. Koyu sahnede, sabit sayfalamalı.
3. **Kurulum haritası:** Türkiye ve ihracat ülkeleri. **Yalnız müşteriden gerçek liste gelirse** yapılır.

> A (tamamen koyu) ve C (krem / zeytin) seçenekleri de [ARASTIRMA.md §5](ARASTIRMA.md) içinde duruyor.
> 3. adımda üç yönün hero mock'u yan yana gösterilecek; karar ekran görüntüsü üzerinden verilecek.

### 1.3 Site haritası (SEO adımında kesinleşti: [.seokome/kelime-haritasi.md](.seokome/kelime-haritasi.md))
```
/                         Ana sayfa
/zeytinyagi-tesisleri     Tesisler (kapasite seçici)
  /butik  /orta-olcekli  /buyuk-olcekli
/pirina-tesisleri
/makineler                Ekipman kataloğu
  /dekantor  /separator  /malaksor  /kirici  /yikama  /renk-ayirma
/servis                   Kurulum, bakım, revizyon, yedek parça + servis talep formu
/muhendislik              Proje, mimari çizim, ruhsat
/referanslar              Kurulan tesisler (gerçek liste gelince)
/kurumsal                 Hakkımızda, belgeler
/iletisim                 Teklif formu, fabrika + ofis
/blog                     Yazı listesi
/<yazi-adresi>            Yazılar kökte kalır (mevcut düzen); /dekantor-nedir 1. sırada, adresi ve metni değişmez
```
- Adreslerde uzantı yok.
- Eski adreslerden yenilerine 301 yönlendirmesi: [.seokome/yonlendirme.md](.seokome/yonlendirme.md).
- Yeni yazılar: zeytinyağı fabrikası nasıl kurulur, hibe ve teşvik, dekantör ve separatör farkı.

### 1.4 Teknik yön (varsayım, onayına bağlı)
- PHP + statik şablon (partial yapı, içerik tek veri dosyasında) ve yönetim paneli.
- Yayın Plesk üzerinde; `~/.claude/plesk/KURULUM.md` kuralları uygulanır.
- Diller: önce TR. EN / AR / GR yapısı baştan hazırlanır; hangilerinin açılacağına müşteri karar verir.

### 1.5 Yapılmayacaklar
- Kayan yazı şeridi
- Numara rozetleri
- Başlık üstü küçük etiket
- Özel imleç
- Şeffaf mega menü
- Footer üstü pazarlama banner'ı
- Üstten açılan mobil menü
- Uydurma içerik, rakam ya da referans
- Doğrulanmamış "Alfa Laval yetkili" ifadesi (belge gelene kadar)

---

## 2. Adımlar

### Adım 1 — Araştırma ✅
- [x] Canlı site incelendi, logo ve görseller `_kaynak/canli-site/` içine indirildi (10.12.2026)
- [x] Marka, rakip ve talep araştırması yapıldı (10.12.2026)
- [x] Tasarım referansları toplandı (10.12.2026)
- **Kontrol:** ARASTIRMA.md hazır ✅

### Adım 2 — Müşteriden bilgi ve materyal toplama
- [ ] Vektör logo (SVG/AI) ve renk kararı (kırmızı mı, yeşil mi)
- [ ] Tesis, fabrika ve kurulum fotoğrafları ile videoları (YouTube'daki teslim videolarının ham hâlleri)
- [ ] Kurulan tesisler listesi: ülke, il, kapasite, yıl, ad verme izni
- [ ] Alfa Laval yetki belgesi ve logo kullanım izni
- [ ] ADRAMİS markasının sahibi ve tescil durumu
- [ ] Güncel rakamlar (çalışan, m², yıllık kapasite) ve TSE/CE/ISO belgeleri
- [ ] Diller, kanonik domain (.com mu .com.tr mi), Instagram'ın durumu
- [ ] Fiyat ve maliyet yayınlama politikası
- [ ] Canlı sitedeki tüm metinlerin ve 10 blog yazısının sayı karşılaştırmalı göçü
- **Kontrol:** ARASTIRMA.md §6'daki listede açık madde kalmadı ya da kalanlar "varsayımla devam" diye işaretlendi.

### Adım 3 — Yön kilitleme
- [x] A / B / C için birer hero mock'u hazırlandı; 1440 ve 375px ekran görüntüleri `_mock/index.html` içinde (10.12.2026)
- [x] Yön B seçildi, [YON.md](YON.md) yazıldı (10.12.2026)
- [ ] Müşteri onayı alınır (ton radikalse zorunlu)
- **Kontrol:** Seçilen yön yazılı ve tarihli.

### Adım 4 — SEO stratejisi (ilk bileşenden önce)
- [x] `.seokome/marka.md`: marka kartı, ad testi ve entity planı (10.12.2026)
- [x] `.seokome/kelime-haritasi.md`: kümeler, her sayfa için title, description, H1, şema, iç link ve soru listesi (10.12.2026)
- [x] `.seokome/rakip-analizi.md`: Kocamaz, Polat, HAUS, BSTM ve maliyet aramasında çıkan siteler (10.12.2026)
- [x] Eski adresten yeni adrese 301 tablosu: `.seokome/yonlendirme.md` (10.12.2026)
- [x] Google İşletme planı: `.seokome/marka.md` içinde (10.12.2026)
- [x] GEO takip soruları ve başlangıç ölçümü: `.seokome/geo-takip.md` (10.12.2026)
- **Kontrol:** Site haritası (1.3) kesinleşti, her sayfanın tek niyeti var ✅. Title ve description uzunlukları betikle sayıldı ✅.
- Açık kalanlar müşteri cevabına bağlı: iki yazının birleşmesi, `/kariyer`, AR/GR sayfaları, maliyet rakamları.

### Adım 5 — Tasarım sözleşmesi
- [x] `AGENT_CONTRACT.md` yazıldı: yığın, token'lar, bileşen dosya adları ve parametreleri, ritim, yasaklar, SEO, bitti ölçütü (10.12.2026)
- [x] `DURUM.md` açıldı; kilitlenen kararlar tablosu ve tarihli kayıt (10.12.2026)
- **Kontrol:** İki dosya hazır ve birbiriyle tutarlı ✅ (renk değerleri YON.md, sözleşme, DURUM ve mock arasında betikle karşılaştırıldı).
- Bileşen tablosu Adım 6 bitince, kalite çıtası ana sayfa onaylanınca güncellenir.

### Adım 6 — Altyapı ve ortak bileşenler
- [x] Proje iskeleti: partial yapı, veri dosyası, `.htaccess` (uzantısız adresler)
- [x] Token seti ve font (Onest, latin-ext)
- [x] Header + mega menü (solid zemin) + soldan açılan mobil menü
- [x] Footer + "Powered by Site Destek" imzası
- [x] Bölüm başlığı, sayfa hero'su, buton, reveal, sayaç bileşenleri
- **Kontrol:** Bileşen önizleme sayfası 1440px ve 375px'te taşmasız.

### Adım 7 — Ana sayfa
Bölümler:
- Hero
- Tesisler ve kapasite seçici
- Üretim hattı anlatımı
- Makineler
- Servis
- Referanslar
- Blog
- Kapanış bandı

İş kalemleri:
- [ ] Bölümler tek tek yapılır, her bölüm sırayla onaylanır
- [ ] Ekran görüntüleri alınıp referanslarla yan yana karşılaştırılır
- **Kontrol:** Ana sayfa onaylandı. Onay gelmeden iç sayfalara geçilmez.

### Adım 8 — İç sayfalar
- [ ] Tesisler: butik, orta ölçekli, büyük ölçekli, pirina
- [ ] Makine sayfaları: dekantör, separatör, malaksör, kırıcı, yıkama, renk ayırma
- [ ] Servis + servis talep formu, mühendislik
- [ ] Referanslar, kurumsal, iletişim + teklif formu
- [ ] Blog listesi ve yazı şablonu (soru başlıkları, SSS, şema)
- [ ] 404 sayfası
- **Kontrol:** Her sayfa ana sayfa çıtasında; 375px taraması temiz.

### Adım 9 — Yönetim paneli
- [ ] Modüller: sayfa içerikleri, tesis ve makine kataloğu, referanslar, blog, formlardan gelenler, SEO alanları, site ayarları
- [ ] Görsel alanlarının tamamı dolu teslim edilir
- **Kontrol:** Bir içerik ekleme akışı en fazla 3 adımda bitiyor; gerçek veriyle deneme yapıldı.

### Adım 10 — Etkileşim katmanı
- [ ] Sayfa geçişleri
- [ ] Üretim hattı scroll koreografisi
- [ ] Kapasite seçici animasyonları
- [ ] Hareket azaltma ayarına (`prefers-reduced-motion`) uyum
- **Kontrol:** Animasyonlar kapalıyken de içerik eksiksiz görünüyor.

### Adım 11 — Denetim
- [ ] 8 boyutlu denetim (görsel, erişilebilirlik, SEO, performans, kırılma noktaları, token, eksik durumlar, dönüşüm)
- [ ] Jüri kartı: 3 puan ve altı alan kriter varsa teslim yok
- [ ] SEO taraması (`seo_tara.py`) temiz
- **Kontrol:** Teslim tablosu dolduruldu.

### Adım 12 — Yayın
- [ ] Plesk kurulumu (KURULUM.md maddeleri eksiksiz)
- [ ] 301 yönlendirmeleri, sitemap, Search Console
- [ ] Canlı adreste son kontrol (`curl` ile tüm rotalar)
- [ ] `.seokome/` klasörü dağıtıma girmez (`curl -sI <site>/.seokome/marka.md` 403/404 döner)
- **Kontrol:** Canlı sitede hata yok, eski adresler yeni sayfalara gidiyor.

---

## 3. Açık kararlar (sana soracaklarım)

| # | Karar | Durum |
|---|---|---|
| 1 | Görsel yön | **B seçildi** (YON.md), müşteri onayı bekleniyor |
| 2 | Marka rengi kırmızı mı (logo), yeşil mi (mevcut site)? | Müşteriye sorulacak |
| 3 | Teknik yapı PHP + panel mi? | Varsayım: evet |
| 4 | Diller (TR / EN / AR / GR) | Müşteriye sorulacak |

## 4. Günlük

- **10.12.2026:** Araştırma tamamlandı, klasör açıldı, çalışma dosyası hazırlandı.
- **10.12.2026:** Canlı siteden gerçek görseller indirildi (`_kaynak/canli-site/`, 58 dosya: tam hat render'ları, makine render'ları, fabrika binası, fuar fotoğrafları). Not: makineler mavi ve paslanmaz boyalı; mavi, palette ikincil renk olarak değerlendirilebilir. A/B/C hero mock'ları hazırlandı (`_mock/`). Önizleme: `python3 -m http.server 8765 --directory _mock`.
  - Mock'larda dişlisi beyaza çevrilmiş geçici logo kullanıldı (`_mock/img/logo-beyaz.png`); vektör logo gelince değişecek.
- **10.12.2026:** Yön B kilitlendi; renk, tipografi, bileşen, ana sayfa kurgusu ve hareket kuralları [YON.md](YON.md) dosyasına yazıldı.
- **10.12.2026:** Müşteriye gidecek yön onayı ve materyal isteği hazırlandı: [MUSTERI-TALEP.md](MUSTERI-TALEP.md) (WhatsApp ve e-posta sürümü). Gönderildiğinde tarih buraya yazılır.
- **10.12.2026:** Adım 4 (SEO stratejisi) tamamlandı, dosyalar `.seokome/` içinde. Öne çıkanlar:
  - "Dekantör nedir" aramasında Kırmaksan 1. sırada ve Google AI Bakışı'nın kaynağı; bu yazının adresi ve metni korunur.
  - "Zeytin kırma makinesi" aramalarının çoğu ev tipi sofralık zeytin aleti arıyor; hedeflenmez.
  - Kurma maliyeti aramasında yapay zekâ özetini tesis kurmayan siteler besliyor; ilk boşluk bu.
- **10.12.2026:** Adım 5 tamamlandı: [AGENT_CONTRACT.md](AGENT_CONTRACT.md) ve [DURUM.md](DURUM.md). Sırada Adım 6 (altyapı ve ortak bileşenler).
- **10.12.2026:** Adım 6 tamamlandı. Önizleme `/bilesenler`; 1440px ve 375px'te taşma yok, mega menü, çekmece ve Esc çalışıyor. Ayrıntı [DURUM.md](DURUM.md). Sırada Adım 7 (ana sayfa).
