<?php
/**
 * SEO › Ölçüm ve doğrulama — content/<dil>/site.json › olcum (2026-12-17, Efe: "vufitmutfakta aynı yapıyı istiyorum").
 * Search Console ve Meta doğrulama etiketleri; Google Analytics, Tag Manager, Meta Pixel ve Clarity kimlikleri; çerez onay bandı
 * (dört dilde); sayfaya eklenen kod. Ölçüm kimliği girilmedikçe sitede ne kod ne bant basılır; kodlar Consent Mode v2 ile "izinsiz"
 * başlar, Clarity yalnız onaydan sonra yüklenir (includes/head.php, includes/footer.php, app/veri.php › olcum_kodlari()).
 * Her servis kendi ekranında açılır: admin/sayfalar/seo.php bölümü ve alanları süzer. $arg['bolum']: dogrulama | olcum | cerez | ozel-kod.
 */
$sema = [
    'dosya'    => 'site',
    'site'     => null,   // kodların sitede görünen bir hâli yok: önizleme kutusu çıkmaz
    'bolumler' => [
        'dogrulama' => [
            'baslik'  => 'Arama motoru doğrulama',
            'ikon'    => 'fi-search',
            'nerede'  => 'Search Console ve Meta’nın site sahipliğini doğrulaması için sayfanın başına eklenen etiketler.',
            'acik'    => true,
            'alanlar' => [
                ['yol' => 'olcum.search_console', 'tip' => 'metin', 'ortak' => true, 'etiket' => 'Google Search Console', 'max' => 300, 'yer_tutucu' => '<meta name="google-site-verification" …>',
                 'ipucu' => 'Search Console › Mülk ekle › URL öneki › HTML etiketi. Etiketin tamamını yapıştırabilirsiniz; kod kendiliğinden ayıklanır.'],
                ['yol' => 'olcum.facebook', 'tip' => 'metin', 'ortak' => true, 'etiket' => 'Meta (Facebook) alan adı doğrulaması', 'max' => 300, 'yer_tutucu' => '<meta name="facebook-domain-verification" …>',
                 'ipucu' => 'Meta Business › Marka güvenliği › Alan adları › Meta etiketi. Etiketin tamamını yapıştırabilirsiniz.'],
            ],
        ],
        'olcum' => [
            'baslik'  => 'Ölçüm kodları',
            'ikon'    => 'fi-chart-line-up',
            'nerede'  => 'Ziyaretçi istatistikleri ve reklam ölçümü. Kimlik girilince sitede çerez onay bandı çıkar; kodlar yalnız ziyaretçi “Kabul et” derse çalışır.',
            'acik'    => true,
            'alanlar' => [
                ['yol' => 'olcum.ga4', 'tip' => 'metin', 'ortak' => true, 'etiket' => 'Google Analytics ölçüm kimliği', 'max' => 3000, 'yer_tutucu' => 'G-XXXXXXXXXX',
                 'ipucu' => 'Analytics › Yönetici › Veri akışları’ndaki “G-” ile başlayan kimlik. Kodun tamamını yapıştırırsanız kimlik ayıklanır.'],
                ['yol' => 'olcum.gtm', 'tip' => 'metin', 'ortak' => true, 'etiket' => 'Google Tag Manager kapsayıcı kimliği', 'max' => 3000, 'yer_tutucu' => 'GTM-XXXXXXX',
                 'ipucu' => 'Tag Manager kullanıyorsanız Analytics’i Tag Manager içinden bağlayın ve üstteki alanı boş bırakın; ikisi birden doluysa ziyaretler iki kez sayılır.'],
                ['yol' => 'olcum.pixel', 'tip' => 'metin', 'ortak' => true, 'etiket' => 'Meta (Facebook) Pixel kimliği', 'max' => 3000, 'yer_tutucu' => 'ör. 123456789012345',
                 'ipucu' => 'Meta Olay Yöneticisi’ndeki 15–16 haneli sayı. Kodun tamamını yapıştırırsanız kimlik ayıklanır.'],
                ['yol' => 'olcum.clarity', 'tip' => 'metin', 'ortak' => true, 'etiket' => 'Microsoft Clarity proje kimliği', 'max' => 3000, 'yer_tutucu' => 'ör. abcd1234ef',
                 'ipucu' => 'Clarity › Settings › Overview’daki “Project ID”. Kodun tamamını yapıştırırsanız kimlik ayıklanır.'],
                ['tip' => 'bilgi', 'metin' => 'Kimlik girilince kod sitenin başına eklenir ve ziyaretçiye çerez onay bandı çıkar; GA4, Tag Manager ve Pixel “Kabul et” denene kadar izinsiz (Consent Mode v2) çalışır, Clarity yalnız onaydan sonra yüklenir. Boş bırakılan servisin kodu basılmaz.'],
            ],
        ],
        'cerez' => [
            'baslik'  => 'Çerez onay bandı',
            'ikon'    => 'fi-info',
            'nerede'  => 'Ölçüm kimliği girildiyse sitenin altında çıkan bant ve footer’daki tercih bağlantısı. Kimlik yoksa bant da bağlantı da görünmez.',
            'acik'    => true,
            'alanlar' => [
                ['yol' => 'olcum.cerez.metin', 'tip' => 'uzun', 'etiket' => 'Bant metni', 'zorunlu' => true, 'satir' => 3, 'max' => 400],
                ['yol' => 'olcum.cerez.kabul', 'tip' => 'metin', 'etiket' => 'Kabul düğmesi', 'zorunlu' => true, 'yarim' => true, 'max' => 30],
                ['yol' => 'olcum.cerez.ret', 'tip' => 'metin', 'etiket' => 'Ret düğmesi', 'zorunlu' => true, 'yarim' => true, 'max' => 30,
                 'ipucu' => 'KVKK gereği ret de kabul kadar kolay olmalı: iki düğme aynı büyüklükte görünür.'],
                ['yol' => 'olcum.cerez.tercih', 'tip' => 'metin', 'etiket' => 'Footer’daki “tercihler” bağlantısı', 'zorunlu' => true, 'yarim' => true, 'max' => 40,
                 'ipucu' => 'Ziyaretçi kararını buradan değiştirebilir (onayın geri alınabilmesi zorunludur).'],
            ],
        ],
        'ozel-kod' => [
            'baslik'  => 'Sayfaya eklenen kod (HTML)',
            'ikon'    => 'fi-edit',
            'nerede'  => 'Yukarıdaki alanlara sığmayan bir şey için: chat/canlı destek, randevu widget’ı, reklam kodu. Yapıştırdığınız kod SİTENİN HER SAYFASINDA (dört dilde) olduğu gibi çalışır; kaynağına güvenmediğiniz kodu eklemeyin, ekledikten sonra siteyi bir kez kontrol edin.',
            'acik'    => true,
            'alanlar' => [
                ['yol' => 'olcum.kod.head', 'tip' => 'uzun', 'ortak' => true, 'etiket' => '<head> içine (sayfa yüklenirken)', 'satir' => 5, 'max' => 8000,
                 'ipucu' => 'Doğrulama etiketleri, yazı tipi ya da stil bağlantıları. Ağır betikler burada sayfayı yavaşlatır.'],
                ['yol' => 'olcum.kod.body', 'tip' => 'uzun', 'ortak' => true, 'etiket' => '</body> öncesine (sayfa sonunda)', 'satir' => 5, 'max' => 8000,
                 'ipucu' => 'Chat, canlı destek, randevu ve reklam kodları buraya; sayfa açılışını yavaşlatmaz.'],
                ['tip' => 'bilgi', 'metin' => 'Bu kodlar çerez onay bandına bağlı DEĞİLDİR, her ziyaretçide çalışır. Çerez bırakan bir ölçüm/reklam kodu ekleyecekseniz yukarıdaki kimlik alanlarını kullanın ya da Tag Manager içinden ekleyin (KVKK).'],
            ],
        ],
    ],

    // Ham POST'tan okunur: metin temizliği yapıştırılan <script …>/<meta …> etiketini (içindeki kimlikle birlikte) silerdi.
    'kayit_oncesi' => static function (array &$veriler, array $post, array &$hatalar): void {
        $tr = $veriler['site']['tr'];
        $p  = (array) ($post['site']['olcum'] ?? []);
        // Doğrulama etiketleri: yapıştırılan <meta …> etiketinden content değeri ayıklanır.
        foreach (['search_console' => 'Google Search Console', 'facebook' => 'Meta (Facebook)'] as $k => $ad) {
            if (!isset($p[$k])) {
                continue;
            }
            $ham = trim((string) $p[$k]);
            $kod = preg_match('/content\s*=\s*["\']([^"\']+)["\']/i', $ham, $m) ? $m[1] : $ham;
            if ($kod !== '' && !preg_match('/^[A-Za-z0-9_=-]{8,120}$/', $kod)) {
                $hatalar[] = "Arama motoru doğrulama › $ad kodu tanınmadı; verilen etiketi olduğu gibi yapıştırın.";
            }
            $tr['olcum'][$k] = $kod;
        }
        // Ölçüm kimlikleri: yapıştırılan kodun tamamından kimlik ayıklanır, biçimi doğrulanır.
        foreach (['ga4'   => ['/\bG-[A-Z0-9]{4,20}\b/i', 'Google Analytics kimliği “G-” ile başlamalı (örn. G-AB12CD34EF).'],
                  'gtm'   => ['/\bGTM-[A-Z0-9]{4,12}\b/i', 'Tag Manager kimliği “GTM-” ile başlamalı (örn. GTM-AB12CD3).'],
                  'pixel' => ['/(?:fbq\(\s*[\'"]init[\'"]\s*,\s*[\'"]|^)(\d{8,20})\b/', 'Meta Pixel kimliği yalnız rakamlardan oluşmalı (15–16 hane).']] as $k => [$desen, $mesaj]) {
            if (!isset($p[$k])) {
                continue;
            }
            $ham = trim((string) $p[$k]);
            if ($ham === '') {
                $tr['olcum'][$k] = '';
                continue;
            }
            if (!preg_match($desen, $ham, $m)) {
                $hatalar[] = 'Ölçüm kodları › ' . $mesaj;
                continue;
            }
            $tr['olcum'][$k] = $k === 'pixel' ? $m[1] : strtoupper($m[0]);
        }
        // Clarity: tam koddan ("clarity", "script", "<kimlik>") ya da yalnız kimlikten.
        if (isset($p['clarity'])) {
            $ham = trim((string) $p['clarity']);
            $kod = preg_match('~["\']script["\']\s*,\s*["\']([a-z0-9]{6,20})["\']~i', $ham, $m) ? $m[1]
                 : (preg_match('~^[a-z0-9]{6,20}$~i', $ham) ? $ham : null);
            if ($ham !== '' && $kod === null) {
                $hatalar[] = 'Ölçüm kodları › Clarity kimliği tanınmadı (6–20 harf/rakam, örn. abcd1234ef).';
            } else {
                $tr['olcum']['clarity'] = strtolower((string) $kod);
            }
        }
        // Özel kod: SÜZÜLMEDEN (alanın amacı kod çalıştırmak; yalnız panel kullanıcısı yazabilir, 8000 karakter sınırı).
        foreach (['head' => '<head> içine', 'body' => '</body> öncesine'] as $k => $ad) {
            if (!isset($p['kod'][$k])) {
                continue;
            }
            $ham = trim(str_replace(["\r\n", "\r"], "\n", (string) $p['kod'][$k]));
            if (mb_strlen($ham) > 8000) {
                $hatalar[] = "Sayfaya eklenen kod › $ad en fazla 8000 karakter olabilir.";
                continue;
            }
            $tr['olcum']['kod'][$k] = $ham;
        }
        $veriler['site']['tr'] = $tr;
    },
];

$bolum = (string) ($arg['bolum'] ?? '');
if (isset($sema['bolumler'][$bolum])) {
    $sema['bolumler'] = array_intersect_key($sema['bolumler'], [$bolum => true]);
    $sema['aciklama'] = $sema['bolumler'][$bolum]['nerede'];
}
return $sema;
