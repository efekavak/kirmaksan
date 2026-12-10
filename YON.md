# Kırmaksan — Tasarım Yönü

> **Seçilen yön: B · Mühendislik çizimi** (açık çelik zemin, tek vurgu logo kırmızısı, koyu sahneler).
> Bu dosya tasarımın pusulasıdır. Her bölüm ve her sayfa buradaki kurallara göre yapılır, sayfa bazında yeni stil icat edilmez.
> Mock: [_mock/yon-b.html](_mock/yon-b.html) · Karşılaştırma: [_mock/index.html](_mock/index.html) · Araştırma: [ARASTIRMA.md](ARASTIRMA.md) · Adımlar: [CALISMA.md](CALISMA.md)
> Durum: **öneri olarak kilitlendi (10.12.2026).** Müşteri onayı bekleniyor. Müşteri başka bir yön isterse yalnız bu dosya değişir.

---

## 1. Neden B?

1. **Malzeme uyumu.** Firmanın elindeki en güçlü görseller, gri zeminli 3B hat ve makine render'ları (40'tan 400 tona). Açık çelik zemine dikiş yeri belli olmadan oturuyorlar. Koyu zeminde (A) ise kutu gibi duruyorlar; arka planlarını kaldırmak ek maliyet demek.
2. **Sektörün dili.** Ödül almış endüstriyel siteler (Mecha, Euroinox, Cly-Del, Q-Industrial) aynı formülü kullanıyor: sakin çelik zemin, tek vurgu rengi, gücü görselden alan bir anlatım. Rakiplerin hiçbiri (HAUS, Polat, BSTM) bu kadar sade ve net değil.
3. **Logo uyumu.** Logo kırmızı yazı ve siyah dişliden oluşuyor. Açık zeminde orijinal hâliyle, değiştirmeden kullanılır.
4. **B2B güveni.** Alıcı, yatırım yapacak bir zeytinyağı üreticisi. Teknik ve ciddi bir ton güven verir. Sinematik etki yalnız birkaç koyu sahnede kullanılır, sitenin tamamına yayılmaz.

---

## 2. Renk

| Token | Değer | Kullanım |
|---|---|---|
| `--bg` | `#EEF0F1` | Ana zemin (çelik-beyaz) |
| `--bg-2` | `#E4E7E9` | Komşu bölüm zemini (alternasyon) |
| `--surface` | `#FFFFFF` | Kart, form, mega menü paneli |
| `--render` | `#D0D0D0` | Render sahnesi zemini (görsellerin kendi grisi) |
| `--fg` | `#111417` | Metin, koyu buton |
| `--muted` | `#5D646B` | Açıklama metni |
| `--line` | `rgba(20,24,28,.09)` | İnce çizgi, ızgara |
| `--line-strong` | `rgba(20,24,28,.16)` | Bölücü |
| `--brand` | `#E10600` | **Yalnız dolgu:** teklif butonu, CTA hücresi, aktif durum. Yüzeyin yaklaşık %5'i |
| `--brand-hover` | `#C40500` | Kırmızının üzerine gelinmiş hâli |
| `--dark` | `#0B0C0E` | Koyu sahneler (süreç anlatımı, kapanış bandı, footer) |
| `--steel-blue` | `#2B3A8C` civarı (render'dan ölçülecek) | **Opsiyonel ikincil renk:** makinelerin kendi mavisi. Yalnız teknik vurgu (şema çizgisi, aktif makine). Müşteri onayına bağlı |

**Kurallar**
- Logo kırmızısı yazı rengi olarak yalnız büyük başlıktaki tek vurgu kelimesinde kullanılır.
- Koyu sahnede kırmızı yazı kullanılmaz; orada vurgu beyaz ya da açık gri olur.
- Mevcut sitedeki yeşil (`#2E735F`) bırakılır.
- Opak kenar çizgisi kullanılmaz, bütün çizgiler alfalıdır.

---

## 3. Tipografi

- **Aile:** Onest (Google Fonts, latin-ext). Tek aile, 400 / 500 / 600 / 700.
- **H1:** `clamp(2.7rem, 5.6vw, 5.4rem)`, 700, harf aralığı -0.035em, satır yüksekliği 1.02, `text-wrap: balance`. En fazla 8 kelime, tek vurgu kelimesi kırmızı.
- **H2** (tüm bölüm başlıkları tek bileşenden): `clamp(2rem, 4vw, 3.4rem)`, 700, -0.03em. Cesur tutulur, küçük başlık şikâyetine yer bırakılmaz.
- **Gövde:** 17–18px, satır yüksekliği 1.6, renk `--muted`.
- **Sayılar:** `tabular-nums`, Türkçe biçim (`40–120 ton/gün`, `1.200 kg`).
- Başlık üstü küçük etiket (eyebrow) yok. Başlığın altında ikinci bir başlık yok. Başlık altında çizgi yok.

---

## 4. Yerleşim ve ritim

- **Kap:** en fazla 1360px, yan boşluk 32px (mobilde 20px).
- **Bölüm boşluğu:** `py-28 lg:py-36` (112 / 144px). Stat bantları daha hafif (64 / 80px). Mobilde 64px'e iner.
- **Zemin sırası:** `--bg` ve `--bg-2` dönüşümlü kullanılır. Koyu sahneler (`--dark`) sayfada en fazla 2 kez yer alır (süreç anlatımı ve footer'a yapışık kapanış).
- **Kart yerine ince çizgiler:** listeler ve teknik özellikler hairline satırlar (`divide-y`) olarak verilir, üst üste kutu kullanılmaz.
- **Görsel sahne:** render'lar `--render` zeminli, 28px yuvarlatılmış sahnelerde ve `object-fit: cover` ile kullanılır.
- **Mobil sıra:** görsel ile metnin yan yana olduğu bölümlerde görsel önce gelir (hero hariç).

**Premium dokunuşlar** (her sayfada en az 3):
- Radial maskeli 64px hairline ızgara
- `tabular-nums` sayaçlar (count-up)
- Sticky başlıklı bölüm düzeni
- Koyu sahnede film grain

**Dekoratif motif:** sayfa başına en fazla 1 (koyu sahnede tek kırmızı glow).

---

## 5. Bileşenler

| Bileşen | Kural |
|---|---|
| **Header** | Logo solda, menü ortada, sağda kırmızı "Teklif alın" butonu. Açık zemin üstünde solid. Kaydırınca yalnız zemin ve gölge değişir, boyu değişmez (titreme dersi) |
| **Mega menü** | Solid beyaz panel, şeffaf değil. *Tesisler:* kapasite kartları (butik / orta / büyük / pirina) ve render görselleri. *Makineler:* görselli satırlar (dekantör, separatör, malaksör, kırıcı, yıkama, renk ayırma). Sağda servis hattı ve telefon |
| **Mobil menü** | Soldan açılan tam genişlik çekmece, içinde akordeon alt menüler |
| **Buton** | Hepsi `rounded-full`, 52px yükseklik. Birincil: kırmızı dolgu (yalnız teklif ve iletişim). İkincil: koyu dolgu. Hayalet: alfa çerçeve. Hover'da 2px yukarı kalkar, ok sağa kayar |
| **Bölüm başlığı** | Tek bileşen: H2 ve isteğe bağlı açıklama. Sola yaslı ya da 12 kolonlu bölme (5/7) |
| **Sayfa hero'su** (iç sayfalar) | Tek bileşen: yol izi, H1, açıklama ve sağda ilgili render. Sayfa başına farklı hero yok |
| **Render sahnesi** | Gri sahne, üstte seçim çipleri, altta başlık satırı ve "İnceleyin →" bağlantısı |
| **Kapanış** | Footer'a yapışık, footer ile aynı koyu zeminde sinematik bant. Gerçek tesis görseli ve "Projenizi birlikte planlayalım" mesajı. Renkli kutulu pazarlama banner'ı yok |
| **Footer** | Koyu zemin, gerçek logo (beyaz dişli varyantı, vektörden), iletişim, fabrika ve ofis adresi, menüler, "Powered by Site Destek" imza pill'i |
| **Form** | Odakta ve hover'da kenar çizgisi ya da hale yok. Hata mesajı alanın altında kırmızı cümleyle. Açılır listeler özel panel |

---

## 6. Ana sayfa kurgusu (güven yığını)

| Sıra | Bölüm | İçerik | Zemin |
|---|---|---|---|
| 1 | **Hero** | H1, alt metin, "Teklif alın" ve "Makineleri inceleyin" butonları. Sağda **kapasite seçici** (40 / 120 / 400 ton → gerçek hat render'ı). Altta stat satırı (2012 · 50 kg–400 ton · Tek elden) | `--bg` + ızgara |
| 2 | **Tesisler** | Butik, orta, büyük ve pirina tesisleri. Görselli 4 sütun, kapasite aralıklarıyla | `--bg-2` |
| 3 | **Üretim hattı** (imza) | Zeytin → yıkama → kırma → malaksör → dekantör → separatör → tank. Hairline teknik çizim scroll ile çizilir, her durakta gerçek makine render'ı ve 2 satırlık açıklama gelir. Dekantör durağında %20 yağ / %40 pirina / %40 karasu sayaçla gösterilir (canlı sitedeki gerçek veri) | **Koyu sahne** |
| 4 | **Makineler** | Dekantör, separatör, malaksör, kırıcı, yıkama, V14 renk ayırma. Görselli kartlar, kart başına "Teklif iste" ve "Detay" | `--bg` |
| 5 | **Servis** | Kurulum, eğitim, bakım, revizyon, yedek parça. Sticky başlık ve hairline satırlar, servis talep butonu | `--bg-2` |
| 6 | **Mühendislik** | Proje, mimari çizim, ruhsat. Görsel ile metin yan yana | `--bg` |
| 7 | **Referanslar** | Kurulan tesisler (gerçek liste gelince). Gelmezse fuar fotoğrafları ve YouTube teslim videolarıyla "Sahadan" bölümü | `--bg-2` |
| 8 | **SSS** | Maliyet, belgeler, kurulum süresi. Aynı anda tek soru açık, FAQ şeması | `--bg` |
| 9 | **Blog** | Son 3 yazı | `--bg-2` |
| 10 | **Kapanış ve footer** | Sinematik bant ve footer | **Koyu sahne** |

---

## 7. Hareket

- **Tek easing:** `cubic-bezier(.16, 1, .3, 1)`.
- **Tek reveal:** opacity 0 + y 24px'ten görünür hâle, 0.7 saniye, bir kez oynar.
- **Süreler:** mikro etkileşim 120–200ms, kart ve görsel geçişleri 500–700ms. `transition-all` kullanılmaz.
- **İmza hareketler:**
  - Kapasite seçicide görsel geçişi (crossfade)
  - Üretim hattının scroll ile çizilmesi
  - Sayaçların count-up ile sayması
- Fotoğraflarda hover'da yakınlaşma yok.
- `prefers-reduced-motion` açıksa bütün hareketler kapanır, içerik eksiksiz görünür. Başlık hiçbir zaman animasyonla gizlenmez.

---

## 8. Görsel kuralları

- **Öncelik sırası:**
  1. Firmanın gerçek görselleri (render, bina, fuar, YouTube teslim videoları)
  2. Müşteriden gelecek sahadaki tesis fotoğrafları
  3. Eksik kalan yerler için yapay zekâ görseli (Magnific; maliyet önceden söylenir)
- Stok fotoğraf yok. Kodla çizilmiş figür ya da illüstrasyon fotoğrafın yerini almaz. Üretim hattı şeması yalnız çizgi şeması olarak kullanılır ve her durakta gerçek render'a bağlanır.
- Render'lar büyük boyutlarından WebP'ye dönüştürülür. Görsel sünmez, büyütmek için bölüm büyütülmez.

---

## 9. Bu yönde yapılmayacaklar

- Kayan yazı şeridi
- Numara rozetleri (01, 02, …)
- Başlık üstü etiket
- Özel imleç
- Şeffaf menü
- Footer üstü renkli banner
- Üstten açılan mobil menü
- Glow kalabalığı
- Altı çizili bağlantı
- Uydurma rakam, referans ya da sertifika
- Belge gelene kadar "Alfa Laval yetkili" ifadesi

---

## 10. Müşteri onayına gidecekler

1. **Yön B'nin kendisi:** mock ekran görüntüleri ve `_mock/index.html` karşılaştırması.
2. **Marka rengi:** logo kırmızısı. Mevcut sitedeki yeşil bırakılacak.
3. **Makine mavisinin ikincil renk olarak kullanılması** (opsiyonel).
4. **Ana sayfa kurgusu:** 6. bölümdeki 10 bölüm.
