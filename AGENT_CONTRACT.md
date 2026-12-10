# AGENT_CONTRACT — Kırmaksan

Her bileşen ve sayfa bu sözleşmeye göre üretilir, yeni stil icat edilmez. Bu dosya ile [DURUM.md](DURUM.md) her zaman birlikte güncellenir.

- **Kalite çıtası:** ana sayfa (`pages/home.php`) onaylandıktan sonra burada kilitlenir. O zamana kadar çıta [YON.md](YON.md) ve `_mock/yon-b.html`.
- **Marka:** Kırmaksan. Edremit merkezli; zeytinyağı ve pirina tesislerini projeden servise kadar anahtar teslim kuruyor. 2012'de kuruldu. Dil: Türkçe.
- **Ton:** B · Mühendislik çizimi. Açık çelik zemin, siyah tipografi, tek vurgu rengi logo kırmızısı (yalnız dolgu), iki koyu sahne.

## Yığın

- PHP 8.2, build yok. Mimari Akyol ve maikurumsal ile aynı.
- `index.php` tek giriş ve yönlendirici.
- `app/`:
  - `config.php`: alan adı, ortam, indeks izni
  - `helpers.php`: `e()`, `url()`, `asset()`, `mutlak()`, `partial()`, `render()`, `gorsel()`, `tel_href()`, `wa_href()`, `etkin()`
  - `veri.php`: **bütün içerik burada**. Rotalar da burada: `km_sayfalar()` (adres → ad, title, desc, h1, gorsel, sablon). `sablon` yoksa `pages/yapim.php` basılır
  - `yonlendirmeler.php`: 301 tablosu, [.seokome/yonlendirme.md](.seokome/yonlendirme.md) dosyasından
- `includes/`: bileşenler. `pages/`: sayfalar.
- `assets/css/main.css`: tek stil dosyası. `assets/js/app.js`: tek betik, `defer` ile yüklenir, kütüphane yok.
- `.htaccess`:
  - Adresler uzantısız. `.php` uzantılı adres uzantısız hâline 301 olur.
  - Sondaki `/` atılır, `index.php` adresi dizine 301 olur.
  - `.seokome/`, `_mock/`, `_kaynak/` ve `*.md` dosyalarına dışarıdan erişim yok (403).
- Yönetim paneli ana sayfa onayından sonra, site-panel skill'iyle kurulur. Veri yapısı panele hazır tutulur: içerik dizileri `veri.php` içinde.

## Önce okunacaklar

1. Bu dosya ve [DURUM.md](DURUM.md)
2. [YON.md](YON.md): renk, tipografi, bileşen ve ana sayfa kurgusu
3. [.seokome/kelime-haritasi.md](.seokome/kelime-haritasi.md): her sayfanın title, description, H1 ve şeması
4. [.seokome/marka.md](.seokome/marka.md): tanım cümlesi, NAP, kullanılabilir kanıtlar
5. `_mock/yon-b.html`: onaya giden hero

## Bileşenler

Adım 6'da kuruldu (10.12.2026). "Kuruldu" işaretsiz satırlar ilgili sayfayla birlikte kurulacak; dosya adları kilitli.

| Bileşen | Dosya | Parametreler / not |
|---|---|---|
| head (meta, OG, şema @graph) | `includes/head.php` | **Kuruldu.** `$sayfa` (title, desc, noindex), `$ekSema` (ek JSON-LD dizileri). Organization her sayfada; WebSite ve canonical, `og:url`, `@id` yalnız `KM_ORIGIN` doluyken. `KM_CANLI` değilse noindex |
| Header + mega menü + çekmece | `includes/header.php` | **Kuruldu.** Mega menü ve çekmece aynı dosyada (ayrı `mega-menu.php` yok). Menü `km_menu()`'den. Görseli olmayan tesis/makine `karo` metniyle yazı karosu gösterir. Solid zemin, boy sabit (kayınca yalnız zemin ve gölge değişir). Mega menü solid beyaz. Mobilde soldan tam genişlik çekmece |
| Footer + kapanış bandı | `includes/footer.php` | **Kuruldu.** Kapanış bandı aynı dosyada (ayrı `kapanis.php` yok); `$kapanis => false` bandı kapatır (404). `</main>` burada kapanır. İkisi aynı koyu zemin (`--dark`). İmza pill'i `snippets/sitedestek-imza/imza.php.html` dosyasından |
| Sayfa hero'su (iç sayfalar) | `includes/sayfa-ust.php` | **Kuruldu.** `$sayfa` (h1, gorsel; yol izi `ust` zincirinden), `$aciklama`, `$butonlar` (buton parametre dizileri). Her iç sayfa bununla başlar, tek H1 burada |
| Bölüm başlığı (bütün H2'ler) | `includes/bolum-baslik.php` | **Kuruldu.** `baslik`, `aciklama`, `hiza` (`sol` / `bol`, yani 5/7), `id`. Elle H2 yazılmaz |
| Buton | `includes/buton.php` | **Kuruldu.** `metin`, `href` (site yolu ya da tel:/https:/mailto:), `tur` (`birincil` kırmızı / `koyu` / `hayalet`), `ok`, `ikon`, `ek` (ek nitelikler) |
| Render sahnesi | `includes/render-sahne.php` | Gri sahne + çipler. Kapasite seçici bu bileşeni kullanır |
| Kapasite seçici | `includes/kapasite-secici.php` | Hero ve `/zeytinyagi-tesisleri` sayfasında aynı bileşen. JS olmadan ilk seçenek görünür |
| Üretim hattı | `includes/uretim-hatti.php` | Koyu sahne. JS olmadan duraklar alt alta görünür |
| SSS | `includes/sss.php` | `details[name]`, aynı anda tek soru açık |
| Form | `includes/form-teklif.php`, `includes/form-servis.php` | Hata mesajı alanın altında, sunucu doğrulamasıyla aynı metin |
| İkon | `includes/ikon.php` | **Kuruldu** (ok, asagi, menu, kapat, telefon, whatsapp, eposta, konum). Satır içi SVG, 1.5px çizgi, 24px. Boyutu kap CSS'i belirler. Sosyal logolar ayrı |
| Görsel | `gorsel()` (helpers) | `width`/`height` zorunlu, `loading=lazy`. Hero için `true` (eager + `fetchpriority=high`). WebP + srcset |
| Sayaç | `data-sayac` + `app.js` | `tabular-nums`, tr-TR biçim. JS yoksa son değer yazılı |
| Reveal | `.reveal` → `.is-gorundu` | Tek sözleşme. Hero başlığı reveal'sız |

## Tokenlar (`main.css :root`)

- **Renk:**
  - Zemin: `--bg #EEF0F1` · `--bg-2 #E4E7E9` · `--surface #FFF` · `--render #D0D0D0` · `--dark #0B0C0E`
  - Metin: `--fg #111417` · `--muted #5D646B` · koyu zeminde `--fg-ters #F3F4F5` · `--muted-ters rgba(243,244,245,.6)`
  - Çizgi (alfa): `--line rgba(20,24,28,.09)` · `--line-strong rgba(20,24,28,.16)` · koyu zeminde `--line-ters rgba(255,255,255,.1)`
  - Marka: `--brand #E10600` · `--brand-hover #C40500` · `--baglanti` (açık zeminde `--fg` + 500 ağırlık; koyu zeminde beyaz)
  - `--steel-blue` **tanımlanmaz**. Müşteri onay verirse OVERRIDE bölümüne yazılır.
- **Tipografi:**
  - `--font "Onest"`. Kendi sunucumuzda, latin + latin-ext, 400/500/600/700.
  - `--h1 clamp(2.7rem,5.6vw,5.4rem)` · `--h2 clamp(2rem,4vw,3.4rem)` · gövde 17–18px, satır yüksekliği 1.6.
- **Ölçü:**
  - Yarıçap: `--r 12px` (kart, girdi) · `--r-sahne 28px` (render sahnesi) · butonlar `999px`
  - `--kap 1360px` · yan boşluk 32 / 20px
  - Bölüm boşluğu `--bolum` 144 / 112 / 64px (geniş / orta / mobil). Stat bandı 80 / 64px.
- **Hareket:**
  - `--ease cubic-bezier(.16,1,.3,1)`. **Tek easing**, başkası kullanılmaz.
  - Süreler: `--hizli 160ms` (mikro etkileşim) · `--yavas 600ms` (kart, görsel, reveal 700ms).

## Ritim

- **Zemin:** `--bg` ve `--bg-2` sırayla değişir, komşu bölümler aynı zemini paylaşmaz. Koyu sahne sayfa başına en fazla 2 (üretim hattı ve kapanış + footer).
- **Liste ve teknik özellik:** hairline satırlar (`divide`). Kutu içinde kutu yok.
- **Premium dokunuşlar** (her sayfada en az 3): maskeli hairline ızgara, sayaç, yapışkan başlıklı bölüm, koyu sahnede grain.
- **Dekoratif motif:** sayfa başına en fazla 1 (koyu sahnede tek kırmızı glow).
- **Dozaj:** kırmızı dolgu ekran başına en fazla 1 büyük yüzey (birincil buton ya da CTA hücresi). Kırmızı yazı yalnız H1'deki tek vurgu kelimesinde. Koyu zeminde kırmızı yazı yok.
- **Mobil:** görselin metinle yan yana olduğu bölümlerde görsel DOM'da önce gelir; `order` hilesi yok. Hero bu kuralın dışındadır (H1 ilk ekranda kalır).
- **İç sayfalar:** ana sayfa bölümlerini partial olarak yeniden kullanır.

## Sert kurallar

**Genel (her Site Destek sitesi):**
- Eyebrow / kicker, numara rozeti (01/02), kayan yazı şeridi, özel imleç, şeffaf mega menü, footer üstü pazarlama banner'ı, üstten açılan mobil menü, `transition-all` **yok**.
- Başlık altında çizgi yok. Bağlantıda alt çizgi yok (hover dahil; yalnız renk değişir). Opak kenar çizgisi yok.
- **Form alanı:** odakta ve üzerine gelindiğinde kenar rengi değişmez; `box-shadow` halesi ve `outline` yok. Odağı imleç gösterir.
  - Girdi ölçüsü veren seçici `input:not([type=checkbox]):not([type=radio])` ile yazılır.
- `:focus-visible` (klavye odağı) bağlantı ve butonlarda 2px görünür. Form alanları bu kuralın dışındadır.
- `::selection` marka renginde.
- Fotoğrafta hover yakınlaşması yok. Görsel sünmez (`object-fit: cover`). Kart olarak kullanılan `figure` öğesine `margin: 0` yazılır.
- Gizlenip açılan her bileşen için `.sinif[hidden]{display:none}` yazılır.
- PHP şablonlarında `$s`, `$v`, `$i` gibi ortak değişken adları döngüde kullanılmaz. Ayarlar `$ayar`, döngü değişkeni anlamlı adla yazılır.
- `prefers-reduced-motion` açıkken bütün hareketler kapanır, içerik eksiksiz görünür. Başlık hiçbir zaman animasyonla gizlenmez.
- Form ad alanında uydurma kişi adı yok ("Adınız ve soyadınız" yazılır). Telefon biçimi "05xx xxx xx xx".
- "Powered by Site Destek" imza pill'i footer'da bulunur.

**Proje:**
- **Uydurma rakam, referans, sertifika ve müşteri adı yok.** Sitede yalnız [.seokome/marka.md](.seokome/marka.md) "Gerçek kanıtlar" tablosunda "Evet" olanlar kullanılır.
  - 50 çalışan, 5.000 m², yılda 100 tesis ve TSE/CE bilgisi belge gelene kadar girmez.
- **"Alfa Laval yetkili / distribütör" ifadesi belge gelene kadar yok.** Model adları (Sigma 6, X4…) ürün adı olarak geçebilir. ADRAMİS'in sahibi yazılmaz.
- **Fiyat yok.** Fiyat ve maliyet soruları kalem tablosu ve "Teklif alın" ile karşılanır.
- **Görsel önceliği:** firmanın kendi görselleri (`_kaynak/canli-site/`) → müşteriden gelecek saha fotoğrafları → yapay zekâ görseli (Magnific, maliyeti önceden söylenir). Stok fotoğraf yok.
- Mevcut sitedeki yeşil (`#2E735F`) kullanılmaz.
- `/dekantor-nedir` yazısının metni, title'ı ve adresi değişmez (1. sırada ve AI Bakışı kaynağı).

## SEO (her sayfa)

- Title, description, H1 ve şema [.seokome/kelime-haritasi.md](.seokome/kelime-haritasi.md) tablosundan alınır. Tabloda olmayan sayfa önce tabloya eklenir.
- Sayfa başına tek H1. Asıl metin sunucudan gelen HTML'de bulunur; akordeon ve sekmenin içeriği de DOM'da olur.
- Şema her sayfada `Organization` ve `WebSite`; iç sayfalarda bunlara ek olarak `BreadcrumbList`.
  - Ürünlerde `Product` (fiyatsız). Tesislerde `Service`. Yazılarda `BlogPosting`.
  - Şemadaki her bilgi sayfada görünür.
- `aggregateRating` kullanılmaz.
- Yerelde ve alan adı belirsizken `noindex`.

## Bitti sayılma ölçütü

Her bileşen ve sayfa için:
- 1440 ve 375px ekran görüntüsü alındı; 375px'te yatay taşma 0.
- Her rotada `curl` ile `Warning|Notice|Fatal` 0.
- `/sayfa`, `/sayfa.php` ve `/sayfa/` adresleri doğru davranıyor.
- Tek H1, title ve description eşikte, şema görünür içerikle aynı.
- Odaktaki girdi ile dinlenmedeki girdinin hesaplanan kenar rengi aynı.
- Klavye ile menü, çekmece, SSS ve kapasite seçici kullanılabiliyor.
- Hareket azaltma açıkken içerik eksiksiz.
- `grep "text-decoration: underline\|transition: all"` boş.

## OVERRIDE (tarihli, üsttekileri ezer)

- **10.12.2026 (Efe):** Başlıklarda (H1, H2) her kelimenin baş harfi büyük, bağlaçlar (ve, ile, ya da) küçük. Buton ve gövde metni cümle düzeninde.
- **10.12.2026 (Efe):** H1 küçüldü: `--h1: clamp(2.3rem, 4.2vw, 4rem)`.
- **10.12.2026:** Ana sayfa hero'su `includes/sahne-secici.php` (`$etiket`, `$secenekler` [cip, gorsel, alt, baslik, bilgi, href], `$beyaz`). Beyaz sahnede yalnız beyaz zeminli görsel kullanılır.
