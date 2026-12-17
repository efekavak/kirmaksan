# Panel Kontratı — Kırmaksan

> Efe'nin kararları (2026-12-17): tam panel · çeviri alanın üstünde TR/AR/GR · hazır PHP panel çekirdeği + JSON (SQLite yerine) · Yönetici + Editör.
> Onay alınmadan şema yazılmaz. Burada yazan her modül teslim denetiminden geçmeden iş kapanmaz.

## 1. Kimlik

- **Proje / domain:** kirmaksan.com (yeni kurumsal site)
- **Site tipi:** sanayi-üretici
- **Stack:** düz PHP 8.3 · içerik `content/<dil>/*.json` (TR asıl kayıt; AR/GR yalnız çevrilen metinler) · panel çekirdeği Site Destek'in çalışan PHP panelinden uyarlandı (yerleşik editör, sürükle-bırak) · `content/` ve `storage/` web kökünden kapalı
- **Panel yolu:** `/admin` — yollar ve sorgu anahtarları İngilizce, arayüz Türkçe
- **Depolama:** yüklemeler `assets/img/yuklemeler/` (GD: döndür → 480/960/1440/2000 px → webp 82, sunucuda WebP yoksa JPEG); içerik dosyalarının her kayıtta kopyası `storage/surumler/` altında

## 2. Roller

| Rol | Kim | Yetki |
|---|---|---|
| Yönetici | Site Destek + Kırmaksan sahibi | her şey: ayarlar, kullanıcılar, silme, yönlendirmeler |
| Editör | Kırmaksan personeli | içerik ekle/düzenle; silme, ayarlar, kullanıcılar yok |

- Roller her POST işleyicisinin ilk satırında denetlenir (`yetki('sil')` gibi).
- Şifre sıfırlama e-postayla yapılır. Posta gitmezse yönetici, panelde tek kullanımlık sıfırlama bağlantısı üretir.
- Girişte hız sınırı var: aynı IP ve hesaptan 8 hatalı denemede 15 dakika kilit.

## 3. Modüller (MVP)

| # | Modül | Sitedeki karşılığı | Alanlar (özet) |
|---|---|---|---|
| 1 | **Site Ayarları** (tek kayıt) | header, footer, iletişim sayfası, şema | Unvan, telefon, WhatsApp, e-posta, fabrika satırı, fabrika ve ofis adresi, sosyal hesaplar, GA4 kimliği, logo, bildirim e-postası |
| 2 | **Ana Sayfa** | anasayfa.php | Hero (başlık, metin, video, poster, alt metin, ikinci buton) · Kurumsal özet ve 4 özellik · Hizmetler (3) · Rakamlar · SSS · İhracat ülkeleri · Başlık ve SEO |
| 3 | **Sayfalar** (kutu ızgarası) | Kurumsal, Servis, Kariyer, Referanslar, İletişim, Blog sayfası | Başlık, sayfa üstü metin, sayfa metinleri, SEO · bağlı listeler: servis kalemleri, referanslar (logo + ad, sürükle-bırak) |
| 4 | **Ürünler** | /urunler ve 10 ürün sayfası | Grup (Tesisler/Makineler), ad, özellik, kısa metin, görsel, genel bakış · Modeller (ad, özellik, metin, görsel; sürükle-bırak) · Hat bileşenleri (ad, görsel) · Teknik tablolar · Detay satırları · Özellik ve seçenek listeleri · durum · SEO |
| 5 | **Blog** | /blog ve yazılar | WP-classic düzen: başlık, adres, özet, Tiptap gövde, kapak, okuma süresi · durum (taslak/zamanlı/yayında/arşiv) + yayın tarihi · SEO · revizyon geçmişi |
| 6 | **Gelen Kutusu** | iletişim formu | Form kayıtları DB'ye yazılır, okundu/okunmadı, rozet, e-posta bildirimi; forma KVKK onay kutusu eklenir, bal küpü alanı kalır |
| 7 | **Medya** | tüm görseller | Yüklenenler (silinebilir) ve sitenin kendi görselleri (salt okunur) tek kütüphanede · PDF · kullanım sayacı · alt metin seçicinin içinde |
| 8 | **SEO araçları** | site geneli | Yönlendirmeler (adres değişince otomatik 301) · 404 kaydı · sitemap.xml · robots.txt |
| 9 | **Kullanıcılar** | — | Ad, e-posta, rol, şifre |
| 10 | **Panel Ana Sayfası** | — | 4 sayaç (okunmamış mesaj, yayındaki yazı, taslak, 404) · Aksiyon Gerekli (okunmamış mesaj, güncel olmayan çeviri, zamanı geçmiş taslak) |

**Çeviri:** Çevrilebilir her metin alanının sağ üstünde TR · AR · GR anahtarı bulunur. Altyapı:
- Çeviriler `content/ar|gr/*.json` dosyalarında, TR ile aynı yolda durur; çevrilmeyen alan sitede Türkçe görünür.
- Her çevirinin yanında, çevrildiği andaki Türkçe metnin kısa özeti (`_tr`) saklanır.
- Mevcut sözlükteki sayfa metinleri bu dosyalara aktarıldı (AR 385, GR 384 metin).
- Türkçe metin değişince o alanın AR/GR çevirisi "güncel değil" diye işaretlenir ve Panel Ana Sayfası'nda listelenir.
- Sözlük yalnız sabit arayüz metinleri (buton, form etiketi) için kalır.

## 4. Standart katman

- [x] Giriş, hız sınırı, şifremi unuttum, oturum teşhis sayfası
- [x] Medya hattı ve merkezi kütüphane (PDF var)
- [x] Her içerik formunda SEO bloğu; adres değişince otomatik 301; 404 kaydı
- [x] Blog ve ürünlerde durum seçenekleri (taslak / zamanlı / yayında / arşiv); zamanlı yayın sayfa isteğinde denetlenir, cron gerekmez
- [x] Taslak önizleme (imzalı, kısa ömürlü bağlantı + "TASLAK ÖNİZLEME" bandı)
- [x] Kaydedilmemiş değişiklik çubuğu ve sayfadan çıkarken uyarı
- [x] Yumuşak silme ve çöp kutusu (yalnız yönetici)
- [x] Revizyon geçmişi: Blog, Ürünler, Ana Sayfa
- [x] İşlem kaydı: kim neyi ne zaman değiştirdi (tüm kayıt ve silmeler)
- [x] Bildirim: yeni form mesajı → e-posta + panel rozeti; posta sağlık kartı + test maili
- [ ] Menü yönetimi — **kurulmaz.** Panelden yeni sayfa açılmıyor; Ürünler menüsü ürün listesinden otomatik beslenir.
- [x] WhatsApp numarası ve mesaj şablonu Site Ayarları'nda
- [x] Yedek: her kayıtta içerik dosyasının kopyası; ekran geçmişinden geri dönülebilir

## 5. Bilinçli olarak YOK

| Modül | Neden |
|---|---|
| Menü editörü | Sabit menü, yeni sayfa açılmıyor (yukarıda) |
| Kariyer başvuru formu | Sitede form yok; kariyer sayfası e-posta yönlendiriyor |
| Sayfa oluşturucu / yerleşim değiştirme | Müşteri içerik düzenler, tasarım koddadır |

## 6. Onay

- Kontrat sunuldu: 2026-12-17 — Onay: Efe, 2026-12-17 ("Onaylıyorum"); depolama aynı gün JSON'a çevrildi ("Hazır çekirdek, JSON").
