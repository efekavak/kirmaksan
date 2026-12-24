<?php
declare(strict_types=1);

/**
 * Yardım — panelin kullanım kılavuzu. Bölüm listesi app/panel.php'deki modüllerden (ve kutulu
 * ekranların kutularından) kendiliğinden kurulur: yeni modül eklenince kılavuza da girer.
 * Sabit metin yalnız panelin ortak davranışları ve sık karşılaşılan durumlar için.
 */
$gruplar = pcfg('gruplar');
$bolumler = array_fill_keys(array_merge(array_values($gruplar), ['Ayarlar']), []);   // sol menüdeki sırayla
foreach (panel_moduller() as $kod => $m) {
    if (($m['menude'] ?? true) === false || $kod === 'help') {
        continue;
    }
    $grup = !empty($m['altta']) ? 'Ayarlar' : ($gruplar[$m['grup']] ?? $m['grup']);
    $bolumler[$grup][$kod] = $m + ['kutular' => panel_sekmeleri($m)];
}

$temeller = [
    ['fi-check', 'Kaydet ve yayın', 'Kaydettiğiniz değişiklik hemen sitede görünür. Bir değişiklik yaptığınızda ekranın altında “Kaydedilmemiş değişiklikler var” çubuğu çıkar; Kaydet ile yayına alır, Vazgeç ile geri alırsınız. Klavyede Ctrl+S (Mac’te Cmd+S) de kaydeder.'],
    ['fi-globe', 'Dört dil', 'Metin alanlarının üstünde TR · EN · AR · GR düğmeleri vardır. Türkçe yazıp kaydedin, sonra EN, AR ya da GR’ye geçip çeviriyi yazın. Çevirisi boş olan alan o dilde Türkçesiyle görünür. Türkçe metni değiştirirseniz çeviri yerinde kalır ama düğmenin yanında uyarı noktası çıkar ve Özet’te “Türkçesi değişen çeviri” olarak listelenir.'],
    ['fi-clock', 'Otomatik saklama', 'Yazarken birkaç saniyede bir kaydedilmemiş hâliniz sunucuda saklanır (siteye gitmez). Tarayıcı kapanırsa ekrana döndüğünüzde “Geri yükle” sorulur.'],
    ['fi-time-past', 'Geçmiş', 'Her düzenleme ekranının Yayınla kutusunda “Geçmiş” bağlantısı vardır: eski hâlleri alan alan görür, istediğinize tek tıkla dönersiniz. Dönüş de geçmişe eklenir.'],
    ['fi-trash', 'Silme', 'Silinen blog yazısı, mesaj ve görsel 30 gün Site Ayarları › Çöp Kutusu’nda durur; oradan geri gelir. Silme düğmeleri iki kez tıklama ister.'],
    ['fi-grip-dots-vertical', 'Sıralama', 'Listelerde satırın solundaki tutamaçtan tutup sürükleyin. Klavyeyle tutamağa gelip yukarı / aşağı ok tuşlarıyla da taşıyabilirsiniz.'],
    ['fi-search', 'Arama', 'Üstteki “Ayar veya içerik ara” kutusu (klavyede / tuşu) aradığınız alanı bulur ve doğrudan oraya götürür.'],
    ['fi-bell', 'Bekleyen işler', 'Zil simgesi okunmamış mesajları, güncellenecek çevirileri, yönlendirilmesi gereken adresleri ve eksik alanları listeler; tıklayınca ilgili ekran açılır.'],
];
$sorular = [
    ['Kaydettim ama sitede göremiyorum.', 'Önce sayfayı yenileyin (tarayıcı eski hâli gösteriyor olabilir). Ürünse durumunun “Taslak” olmadığını, blog yazısıysa tarihinin bugünden ileri olmadığını kontrol edin.'],
    ['İngilizce, Arapça ya da Yunanca sayfada Türkçe metin görünüyor.', 'O alanın çevirisi boş. Alanın üstündeki EN, AR ya da GR düğmesine geçip çeviriyi yazın ve kaydedin. Kutunun altında Türkçe kaynak metin gösterilir.'],
    ['Yanlışlıkla bir şeyi değiştirdim ya da sildim.', 'Değiştirdiğiniz ekranın “Geçmiş” bağlantısından eski hâline dönün. Yazı, mesaj ya da görsel sildiyseniz Site Ayarları › Çöp Kutusu’ndan geri yükleyin.'],
    ['Görsel yüklenmiyor.', 'JPG, PNG ya da WEBP olmalı, en fazla 8 MB ve en az 200 x 200 piksel. Güvenlik nedeniyle SVG kabul edilmez. Her görselin açıklamasını (alt metin) yazmanız istenir.'],
    ['Blog yazısı eklemek istiyorum.', 'Blog ekranında “Yeni yazı”ya basın; başlığı ve metni yazın, kapak görselini seçin. “Taslak olarak kaydet” sitede göstermez, “Önizle” yeni sekmede gösterir, “Yayınla” Blog sayfasına koyar. Tarihi ileri bir güne alırsanız yazı o gün kendiliğinden yayına girer.'],
    ['Yeni ürün eklemek, ürün silmek ya da sırasını değiştirmek istiyorum.', 'Ürünler ekranında sağdaki “Yeni ürün” kutusuna adını yazıp grubunu seçin; ürün taslak açılır, bilgilerini girip Durum’u Yayında yapınca sitede görünür. Sırayı soldaki tutamaçtan sürükleyip Kaydet’e basarak değiştirin. Silinen ürün 30 gün Çöp Kutusu’nda durur.'],
    ['Bir ürünün teknik değerleri değişti.', 'Ürünler ekranında ürünü açın, ilgili bölümdeki değeri düzeltip kaydedin. Ürün sayfası ve ürün kartları birlikte güncellenir.'],
    ['Sitedeki formdan gelen mesajlar nerede?', 'Gelen Kutusu’nda. Yeni mesaj gelince menüde okunmamış sayısı görünür ve Site Ayarları › E-posta’daki adreslere bildirim gider. E-posta gitmese de mesaj Gelen Kutusu’nda kayıtlıdır.'],
    ['Telefon numarası ya da adres değişti.', 'Site Ayarları › İşletme Bilgileri’nden değiştirin; header, footer ve İletişim sayfası birlikte güncellenir.'],
    ['Eski bir adrese gelenler hata sayfası görüyor.', 'SEO › Bulunamayan adresler, açılmayan adresleri sayar. “Yönlendir” ile doğru sayfaya bağlayın.'],
    ['Menüdeki bir yazıyı ya da bağlantıyı değiştirmek istiyorum.', 'Menü ekranında Üst Menü ya da Footer Bağlantıları’nı açın. Bağlantıyı göz simgesiyle gizleyebilir, tutamaçtan sürükleyip sırasını değiştirebilirsiniz. Ürünler menüsü Ürünler ekranındaki sırayı izler.'],
    ['Yeni bir kullanıcı açmak istiyorum.', 'Site Ayarları › Kullanıcılar’dan kullanıcı ekleyin. Her hesap panelin tamamını kullanır; şifre paylaşmak yerine herkese ayrı hesap açın.'],
    ['Kimin neyi değiştirdiğini görmek istiyorum.', 'Site Ayarları › İşlem Kaydı her kaydı kişisi, ekranı ve değişen alanlarıyla listeler.'],
];
$pAlt = 'Panelin nasıl çalıştığı, her bölümün ne işe yaradığı ve sık karşılaşılan durumlar.';
?>

<section class="pkart">
  <header class="pkart__bas"><h2 class="pkart__baslik">Temel kullanım</h2>
    <p class="pkart__nerede"><span>Bütün ekranlarda aynı çalışan davranışlar.</span></p></header>
  <div class="pkart__govde pyardim__izgara">
    <?php foreach ($temeller as [$ikon, $baslik, $metin]): ?>
      <div class="pyardim__madde">
        <span class="pkutu-ikon" aria-hidden="true"><?= ikon_html($ikon) ?></span>
        <div><h3><?= e($baslik) ?></h3><p><?= e($metin) ?></p></div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php foreach (array_filter($bolumler) as $grupAd => $moduller): ?>
  <section class="pyardim__grup">
    <h2 class="pyardim__grup-baslik"><?= e($grupAd) ?></h2>
    <div class="psecim-kutulari">
      <?php foreach ($moduller as $kod => $m): ?>
        <a class="psecim-kutu" href="<?= e(panel_url($kod === panel_kok_kodu() ? '' : $kod)) ?>">
          <span class="psecim-kutu__ikon" aria-hidden="true"><?= ikon_html((string) $m['ikon']) ?></span>
          <span class="psecim-kutu__metin">
            <span class="psecim-kutu__ad"><?= e($m['ad']) ?></span>
            <span class="psecim-kutu__alt"><?= e((string) ($m['alt'] ?? '')) ?></span>
            <?php if ($m['kutular'] !== []): ?>
              <span class="pyardim__alt-liste"><?= e(implode(' · ', array_map(static fn(array $t): string => (string) $t['ad'], $m['kutular']))) ?></span>
            <?php endif; ?>
          </span>
          <span class="psecim-kutu__ok" aria-hidden="true"><?= ikon_html('fi-angle-small-right') ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </section>
<?php endforeach; ?>

<section class="pkart">
  <header class="pkart__bas"><h2 class="pkart__baslik">Sık karşılaşılan durumlar</h2></header>
  <div class="pyardim__sss">
    <?php foreach ($sorular as [$s, $c]): ?>
      <details class="pyardim__soru">
        <summary><?= e($s) ?><span class="pkart__ok" aria-hidden="true"><?= ikon_html('fi-angle-small-down') ?></span></summary>
        <p><?= e($c) ?></p>
      </details>
    <?php endforeach; ?>
  </div>
</section>
