# Kırmaksan — Proje durumu

Son güncelleme: 10.12.2026. Adım 5 tamamlandı: tasarım sözleşmesi yazıldı. Sırada Adım 6, ortak bileşenler.

Adımlar ve kontroller [CALISMA.md](CALISMA.md) içinde. Bu dosya kilitlenen kararları ve yapılan işin tarihli kaydını tutar. [AGENT_CONTRACT.md](AGENT_CONTRACT.md) içine giren her kural burada da yazılıdır.

## Kilitlenen kararlar

| Konu | Karar | Kaynak |
|---|---|---|
| Altyapı | PHP 8.2, `index.php` yönlendirici, build yok (Akyol / maikurumsal mimarisi). Panel ana sayfa onayından sonra | CALISMA 1.4 (varsayım, itiraz gelmedi) |
| Yön | B · Mühendislik çizimi. Müşteri onayı bekleniyor | YON.md |
| Palet | `--bg #EEF0F1` · `--bg-2 #E4E7E9` · `--surface #FFF` · `--render #D0D0D0` · `--fg #111417` · `--muted #5D646B` · `--dark #0B0C0E` · çizgiler alfa | YON.md §2 |
| Vurgu | Logo kırmızısı `#E10600`, yalnız dolgu (yüzeyin yaklaşık %5'i). Yazı rengi olarak yalnız H1'deki tek vurgu kelimesinde. Koyu zeminde kırmızı yazı yok | YON.md §2 |
| Yeşil | Mevcut sitedeki `#2E735F` kullanılmaz (müşteriye soruldu) | MUSTERI-TALEP.md |
| Makine mavisi | Tanımlanmadı. Müşteri onay verirse sözleşmeye OVERRIDE olarak eklenir | MUSTERI-TALEP.md |
| Font | Onest, tek aile, kendi sunucumuzda, latin + latin-ext, 400/500/600/700 | web_dizayn_efe |
| Başlık sistemi | Bütün H2'ler `includes/bolum-baslik.php` ile. İç sayfalarda tek hero (`includes/sayfa-ust.php`). Eyebrow yok, başlık altında çizgi yok | AGENT_CONTRACT |
| Butonlar | `rounded-full`, 52px. Birincil kırmızı (yalnız teklif ve iletişim), koyu, hayalet. Hover'da 2px yukarı, ok sağa | YON.md §5 |
| Header | Solid zemin, boy sabit; kayınca yalnız zemin ve gölge değişir (titreme dersi). Mega menü solid beyaz. Mobilde soldan tam genişlik çekmece | YON.md §5 |
| Koyu sahneler | Sayfa başına en fazla 2: üretim hattı ve kapanış + footer | YON.md §4 |
| Hareket | Tek easing `cubic-bezier(.16,1,.3,1)`. Reveal: opacity + 24px, 700ms, bir kez. Mikro etkileşim 160ms. Hareket azaltma açıkken her şey kapanır | YON.md §7 |
| Form | Odakta ve hover'da kenar, hale ve outline değişmez. Hata alanın altında kırmızı cümle. Ad alanında uydurma isim yok | web_dizayn_efe |
| Bağlantı | Alt çizgi yok (hover dahil), yalnız renk | web_dizayn_efe |
| Görsel | Önce firmanın kendi görselleri, sonra müşteriden gelecek saha fotoğrafları, sonra yapay zekâ görseli (maliyet önceden). Stok fotoğraf yok. Hover'da yakınlaşma yok | YON.md §8 |
| Adresler | Uzantısız, sonda `/` yok. Blog yazıları kökte kalır. Eski adresler 301 ile yönlenir | .seokome/kelime-haritasi.md, yonlendirme.md |
| SEO | Title, description, H1 ve şema kelime haritasından. Alan adı netleşmeden canonical, `og:url` ve `@id` yok. Yerelde `noindex` | .seokome/ |
| İçerik dürüstlüğü | Rakam ve iddia yalnız marka.md'deki "Gerçek kanıtlar" tablosunda "Evet" olanlardan. "Alfa Laval yetkili" ifadesi yok. Fiyat yok | .seokome/marka.md |
| Dokunulmaz | `/dekantor-nedir` yazısının metni, title'ı ve adresi korunur | .seokome/rakip-analizi.md |
| Logo | Elde 188×91 PNG var, vektör istendi. Koyu zemin için geçici beyaz dişli varyantı `_mock/img/logo-beyaz.png` | MUSTERI-TALEP.md |
| İmza | "Powered by Site Destek" pill'i footer'da, koyu zemin varyantı | premium-tasarim |

## Ana sayfa bölümleri (sıra)

Zemin sırası ve içerik ayrıntısı [YON.md §6](YON.md) içinde.

1. Hero + kapasite seçici
2. Tesisler
3. Üretim hattı (koyu)
4. Makineler
5. Servis
6. Mühendislik
7. Referanslar
8. SSS
9. Blog
10. Kapanış + footer (koyu)

## Açık kararlar (müşteri cevabı bekleniyor)

- Yön B onayı, kırmızı renk ve makine mavisi.
- Vektör logo, saha fotoğrafları, kurulan tesisler listesi. Referanslar bölümü bu listeye bağlı.
- Kanonik alan adı (.com ya da .com.tr). Canonical ve şema `@id` bu karara bağlı.
- Diller (TR / EN / AR / GR) ve `/ar/`, `/gr/` sayfalarının akıbeti.
- Resmî unvan, güncel rakamlar ve belgeler.
- Kariyer sayfasının akıbeti. Separatör ve kırma yazılarının makine sayfalarıyla birleşmesi.

## Kayıt

### 10.12.2026 — Proje açıldı
- Araştırma yapıldı ([ARASTIRMA.md](ARASTIRMA.md)), canlı siteden 58 görsel indirildi (`_kaynak/canli-site/`).
- A/B/C hero mock'ları hazırlandı (`_mock/`). B seçildi ([YON.md](YON.md)).
- Müşteri mesajı hazırlandı ([MUSTERI-TALEP.md](MUSTERI-TALEP.md)). Henüz gönderilmedi; gönderen Efe.
- SEO stratejisi `.seokome/` içinde yazıldı. Site haritası kesinleşti, 301 tablosu çıkarıldı.
- `AGENT_CONTRACT.md` ve bu dosya açıldı.

### 10.12.2026 — Adım 6: altyapı ve ortak bileşenler
- PHP iskeleti, `.htaccess`, token seti, Onest (latin + latin-ext), header + mega menü + çekmece, kapanış + footer + imza, sayfa hero'su, bölüm başlığı, buton, ikon, sayaç, reveal kuruldu.
- Bütün rotalar `yapim.php` ile açılıyor (gerçek title/desc/H1). PHP uyarısı yok, her sayfada tek H1. `.php`, sondaki `/` ve eski WordPress adresleri tek adımda 301.
- Önizleme: `/bilesenler` (noindex). **Ana sayfa onaylanınca silinecek** (`km_sayfalar` girdisi + `pages/bilesenler.php` + `.onz-*` stilleri).
- Mega menüde gerçek görseli olmayanlar (butik, pirina, V14 renk ayırma) boş kutu ya da sahte görsel yerine yazı karosu gösteriyor. Fotoğraflar müşteriden istenecek.
- Favicon yok: vektör logo bekleniyor. Footer'daki beyaz logo geçici, vektör gelince yeniden üretilecek.
- Karar: mega menüde ikinci kırmızı buton olmaz (header'daki CTA zaten kırmızı); yan paneldeki "Teklif alın" koyu.
- Yerel önizleme: `php -S 127.0.0.1:8770 index.php` (`.claude/launch.json` içinde `kirmaksan-site`).

### 10.12.2026 — Ana sayfa hero'su (Efe'nin isteği)
- Hero solda yazı, sağda görselli sahne seçici (`includes/sahne-secici.php`). İki sürüm: varsayılan kapasite seçici (40 / 120 / 400 ton hat görselleri), alternatif makine vitrini (`/?hero=makine`: dekantör, separatör, kırıcı). Seçim yapılınca diğeri silinecek.
- **Kural (Efe):** başlıklarda her kelimenin baş harfi büyük ("Anahtar Teslim Zeytinyağı Tesisleri"). Bağlaçlar (ve, ile, ya da) küçük. Bütün H1'ler ve kapanış H2'si buna çevrildi; yeni H2'ler de böyle yazılır. Buton ve gövde metni cümle düzeninde kalır.
- H1 boyutu küçüldü: `--h1: clamp(2.3rem, 4.2vw, 4rem)` (eski 2.7–5.4rem). Bütün hero'lar aynı token'ı kullanır.
