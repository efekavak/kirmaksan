# 301 yönlendirme tablosu

**Kaynak:** canlı sitenin sitemap'i (page, post, category; 10.12.2026). 18 sayfa, 10 yazı ve 1 kategori var.

**Kurallar:**
- Yeni adresler uzantısız ve sondaki eğik çizgi olmadan yazılır.
- Eski `/x/` adresi tek adımda `/x` adresine gider (zincir yok).
- Yayından sonra her satır `curl -sI` ile denetlenir: tek 301, hedef 200.

| Eski adres | Yeni adres | Tür | Not |
|---|---|---|---|
| `/` | `/` | Aynı | |
| `/iletisime-gec/` | `/iletisim` | 301 | |
| `/zeytinyagi-uretim-tesisi/` | `/zeytinyagi-tesisleri` | 301 | Hub'da birleşir |
| `/butik-zeytinyagi-uretim-tesisleri/` | `/zeytinyagi-tesisleri/butik` | 301 | |
| `/orta-olcekli-zeytinyagi-uretim-tesisleri/` | `/zeytinyagi-tesisleri/orta-olcekli` | 301 | Çift sayfa birleşir |
| `/orta-olcekli-zeytinyagi-uretim-tesisi/` | `/zeytinyagi-tesisleri/orta-olcekli` | 301 | Çift sayfa birleşir |
| `/buyuk-olcekli-zeytinyagi-uretim-tesisleri/` | `/zeytinyagi-tesisleri/buyuk-olcekli` | 301 | |
| `/pirina-fabrikalari/` | `/pirina-tesisleri` | 301 | |
| `/dekantorler/` | `/makineler/dekantor` | 301 | "zeytinyağı dekantör" aramasında 3. sırada; içerik ve teknik metin taşınır |
| `/separatorler/` | `/makineler/separator` | 301 | |
| `/malaksor/` | `/makineler/malaksor` | 301 | |
| `/kirici/` | `/makineler/kirici` | 301 | |
| `/zeytin-yikama-makinesi/` | `/makineler/yikama` | 301 | |
| `/zeytin-renk-ayirma-makinasi/` | `/makineler/renk-ayirma` | 301 | 5. sırada; içerik taşınır |
| `/referanslar/` | `/referanslar` | Eğik çizgi | |
| `/hakkimizda/` | `/kurumsal` | 301 | |
| `/kariyer/` | `/kariyer` ya da `/kurumsal` | Karar bekliyor | Müşteri ilan veriyor mu? |
| `/blog/` | `/blog` | Eğik çizgi | |
| `/category/blog/` | `/blog` | 301 | |
| `/dekantor-nedir/` | `/dekantor-nedir` | Eğik çizgi | **Metin ve title aynen kalır** |
| `/zeytinyagi-fabrikasi-kurma-maliyeti/` | `/zeytinyagi-fabrikasi-kurma-maliyeti` | Eğik çizgi | İçerik güncellenir |
| `/zeytinyagi-uretimi-nasil-yapilir/` | `/zeytinyagi-uretimi-nasil-yapilir` | Eğik çizgi | |
| `/zeytin-yag-fabrikasi-kurmak-icin-gerekli-belgeler/` | `/zeytin-yag-fabrikasi-kurmak-icin-gerekli-belgeler` | Eğik çizgi | |
| `/malaksor-nedir/` | `/malaksor-nedir` | Eğik çizgi | |
| `/santrifuj-separator-nedir/` | `/santrifuj-separator-nedir` | Eğik çizgi | |
| `/soguk-sikim-zeytin-yag-nedir/` | `/soguk-sikim-zeytin-yag-nedir` | Eğik çizgi | |
| `/zeytinyagi-hakkinda-merak-edilenler/` | `/zeytinyagi-hakkinda-merak-edilenler` | Eğik çizgi | |
| `/zeytinyagi-seperator-makinesi/` | `/makineler/separator` | 301 (birleşme) | Müşteri onayına bağlı |
| `/zeytin-kirma-makinasi/` | `/makineler/kirici` | 301 (birleşme) | Müşteri onayına bağlı |
| `/ar/…`, `/gr/…` | Karar bekliyor | | Dil kararı gelince sayfa sayfa eşlenir. Dil kapanırsa TR karşılığına 301 yapılır; toplu olarak ana sayfaya yönlendirilmez. |

**Yayın öncesi yapılacaklar:**
- WordPress'in ek adresleri yayından önce taranır: `/wp-content/uploads/` görselleri, `?p=` adresleri, `/feed/`, `/author/`. Gerekenler tabloya eklenir.
- Görsel adresleri yeni sitede değişirse, Google Görseller'de çıkan görseller için ayrıca bakılır.
