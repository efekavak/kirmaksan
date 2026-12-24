<?php
/* Footer (Arda 2026-12-21, Çim Dünyası kimliği): koyu zemin + hafif dekoratif halkalar; marka + iletişim, ürün kolonları, kurumsal.
   Sağ kenarda Instagram + WhatsApp, mobilde alt bar. Şimdilik yalnız ana sayfa yayında: bağlantılar ana sayfa bölümlerine gider. */
$kok     = url();
$waLink  = wa_bag('Merhaba, teklif almak istiyorum.');
$insta   = current(array_filter(SOSYAL, fn($s) => stripos($s['ad'], 'instagram') !== false)) ?: null;
$fabrika = ADRESLER[0] ?? null;
?>
<footer class="site-footer">
  <div class="footer-deco" aria-hidden="true">
    <span class="footer-deco__ring footer-deco__ring--1"></span>
    <span class="footer-deco__ring footer-deco__ring--2"></span>
  </div>

  <div class="footer-main">
    <div class="container footer-main__grid">
      <div class="footer-brand">
        <a class="footer-brand__logo" href="<?= $kok ?>" aria-label="Kırmaksan ana sayfa"><img src="<?= asset('assets/logo/kirmaksan-acik.svg') ?>" alt="Kırmaksan" width="972" height="474" loading="lazy"></a>
        <p class="footer-brand__about"><?= e(ic('site', 'footer.marka_metin')) ?></p>
        <address class="footer-nap">
          <?php if ($fabrika): ?><a href="https://www.google.com/maps/search/?api=1&query=<?= rawurlencode($fabrika['metin']) ?>" target="_blank" rel="noopener"><?= ico('konum', 16) ?><span><?= e($fabrika['metin']) ?></span></a><?php endif; ?>
          <a href="tel:<?= SITE['tel_href'] ?>"><?= ico('telefon', 16) ?><span><?= e(SITE['tel']) ?></span></a>
          <a href="mailto:<?= e(SITE['eposta']) ?>"><?= ico('posta', 16) ?><span><?= e(SITE['eposta']) ?></span></a>
        </address>
      </div>

      <nav class="footer-col" aria-label="<?= e(URUN_GRUPLARI['tesisler']['ad']) ?>">
        <p class="footer-col__title"><?= e(URUN_GRUPLARI['tesisler']['ad']) ?></p>
        <ul>
          <?php foreach (URUN_GRUPLARI['tesisler']['urunler'] as $u): ?><li><a href="<?= url($u['yol']) ?>"><?= e($u['ad']) ?></a></li><?php endforeach; ?>
        </ul>
      </nav>

      <nav class="footer-col" aria-label="<?= e(URUN_GRUPLARI['makineler']['ad']) ?>">
        <p class="footer-col__title"><?= e(URUN_GRUPLARI['makineler']['ad']) ?></p>
        <ul>
          <?php foreach (URUN_GRUPLARI['makineler']['urunler'] as $u): ?><li><a href="<?= url($u['yol']) ?>"><?= e($u['ad']) ?></a></li><?php endforeach; ?>
        </ul>
      </nav>

      <nav class="footer-col" aria-label="Kurumsal">
        <p class="footer-col__title">Kurumsal</p>
        <ul>
          <li><a href="<?= url('hakkimizda') ?>">Hakkımızda</a></li>
          <li><a href="<?= url('referanslar') ?>">Referanslar</a></li>
          <li><a href="<?= url('kariyer') ?>">Kariyer</a></li>
          <li><a href="<?= url('blog') ?>">Blog</a></li>
          <li><a href="<?= $kok ?>#sss">Sıkça Sorulan Sorular</a></li>
          <li><a href="<?= url('servis') ?>">Servis</a></li>
          <li><a href="<?= url('iletisim') ?>">İletişim</a></li>
          <?php foreach (SOSYAL as $s): ?><li><a href="<?= e($s['href']) ?>" target="_blank" rel="noopener"><?= e($s['ad']) ?></a></li><?php endforeach; ?>
        </ul>
      </nav>
    </div>

    <div class="container footer-bottom">
      <p>© <?= date('Y') ?> <?= e(SITE['unvan']) ?></p>
      <ul>
        <?php if (!empty($GLOBALS['OLCUM'])): ?><li><button class="footer-bottom__ck" type="button" data-cerez-ac><?= e($GLOBALS['OLCUM']['cerez']['tercih']) ?></button></li><?php endif; ?>
      </ul>
      <a class="footer-bottom__imza" href="https://sitedestek.com" target="_blank" rel="noopener noreferrer" aria-label="Powered by Site Destek — sitedestek.com">
        <span>Powered by</span>
        <img src="<?= asset('assets/img/brand/sitedestek-logo.png') ?>" alt="Site Destek" width="300" height="86" loading="lazy">
      </a>
    </div>
  </div>
</footer>

<!-- Sağ kenar: Instagram + WhatsApp -->
<nav class="side-cta" aria-label="Sosyal ve hızlı iletişim">
  <?php if ($insta): ?>
  <a class="side-cta__item side-cta__item--ig" href="<?= e($insta['href']) ?>" target="_blank" rel="noopener">
    <span class="side-cta__label">Instagram'da takip edin</span><span class="side-cta__ico"><?= ico('instagram', 22) ?></span>
  </a>
  <?php endif; ?>
  <a class="side-cta__item side-cta__item--wa" href="<?= e($waLink) ?>" target="_blank" rel="noopener">
    <span class="side-cta__label">WhatsApp'tan yazın</span><span class="side-cta__ico"><?= ico('whatsapp', 22) ?></span>
  </a>
</nav>

<!-- Mobil alt bar -->
<nav class="mobile-bar" aria-label="Hızlı iletişim">
  <a href="tel:<?= SITE['tel_href'] ?>"><?= ico('telefon', 20) ?><span>Ara</span></a>
  <a href="<?= e($waLink) ?>" target="_blank" rel="noopener"><?= ico('whatsapp', 20) ?><span>WhatsApp</span></a>
  <a class="mobile-bar__cta" href="<?= url('iletisim') ?>"><?= ico('ok', 20) ?><span>Teklif Al</span></a>
</nav>

<?php if (!empty($GLOBALS['OLCUM'])): /* Çerez onay bandı: karar localStorage › mk_cerez ('kabul' | 'ret'); ret de kabul kadar kolay (KVKK) */ ?>
<div class="ck" role="region" aria-label="<?= e($GLOBALS['OLCUM']['cerez']['tercih']) ?>" hidden data-cerez>
  <p class="ck__d"><?= e($GLOBALS['OLCUM']['cerez']['metin']) ?></p>
  <div class="ck__a">
    <button class="btn btn--sm btn--dark" type="button" data-cerez-sec="ret"><?= e($GLOBALS['OLCUM']['cerez']['ret']) ?></button>
    <button class="btn btn--sm btn--line" type="button" data-cerez-sec="kabul"><?= e($GLOBALS['OLCUM']['cerez']['kabul']) ?></button>
  </div>
</div>
<?php endif; ?>
<?= (string) ic('site', 'olcum.kod.body') /* panel › SEO › Sayfaya eklenen kod › body (yöneticinin kodu, olduğu gibi) */ ?>
</body>
</html>
