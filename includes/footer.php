<footer class="alt">
  <div class="kap">
    <?php /* Footer üstü kapanış: başlık + kısa metin solda, WhatsApp ve telefon sağda; altında ince çizgi */ ?>
    <div class="alt-kapanis">
      <div>
        <h2><?= e(ic('site', 'footer.kapanis_baslik')) ?></h2>
        <p><?= e(ic('site', 'footer.kapanis_metin')) ?></p>
      </div>
      <div class="alt-kapanis-eylem">
        <a class="kp-wa" href="https://wa.me/<?= SITE['wa_href'] ?>" target="_blank" rel="noopener">WhatsApp'tan Yazın<span><?= ikon('whatsapp') ?></span></a>
        <a class="kp-tel" href="tel:<?= SITE['tel_href'] ?>"><?= ikon('telefon') ?><?= e(SITE['tel']) ?></a>
      </div>
    </div>

    <div class="alt-ust">
      <div class="alt-marka">
        <a class="alt-logo" href="<?= url() ?>" aria-label="Kırmaksan ana sayfa">
          <img src="<?= asset('assets/logo/kirmaksan-acik.png') ?>" alt="Kırmaksan" width="188" height="91" loading="lazy">
        </a>
        <p><?= e(ic('site', 'footer.marka_metin')) ?></p>
        <ul class="alt-sosyal">
          <?php foreach (SOSYAL as $s): ?>
            <li><a href="<?= e($s['href']) ?>" target="_blank" rel="noopener"><?= e($s['ad']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <nav class="alt-kolon" aria-label="Tesisler">
        <p class="alt-etiket"><?= e(URUN_GRUPLARI['tesisler']['ad']) ?></p>
        <ul>
          <?php foreach (URUN_GRUPLARI['tesisler']['urunler'] as $u): ?>
            <li><a href="<?= url($u['yol']) ?>"><?= e($u['ad']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>

      <nav class="alt-kolon" aria-label="Makineler">
        <p class="alt-etiket"><?= e(URUN_GRUPLARI['makineler']['ad']) ?></p>
        <ul>
          <?php foreach (URUN_GRUPLARI['makineler']['urunler'] as $u): ?>
            <li><a href="<?= url($u['yol']) ?>"><?= e($u['ad']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>

      <nav class="alt-kolon" aria-label="Kurumsal">
        <p class="alt-etiket">Kurumsal</p>
        <ul>
          <li><a href="<?= url('hakkimizda') ?>">Hakkımızda</a></li>
          <li><a href="<?= url('referanslar') ?>">Referanslar</a></li>
          <li><a href="<?= url('servis') ?>">Servis</a></li>
          <li><a href="<?= url('blog') ?>">Blog</a></li>
          <li><a href="<?= url('kariyer') ?>">Kariyer</a></li>
          <li><a href="<?= url('iletisim') ?>">İletişim</a></li>
        </ul>
      </nav>

      <div class="alt-kolon alt-iletisim">
        <p class="alt-etiket">İletişim</p>
        <ul>
          <li><a href="tel:<?= SITE['tel_href'] ?>"><?= e(SITE['tel']) ?></a></li>
          <li><a href="https://wa.me/<?= SITE['wa_href'] ?>" target="_blank" rel="noopener">WhatsApp: <?= e(SITE['wa']) ?></a></li>
          <li><a href="mailto:<?= e(SITE['eposta']) ?>"><?= e(SITE['eposta']) ?></a></li>
        </ul>
        <?php foreach (ADRESLER as $a): ?>
          <address><strong><?= e($a['ad']) ?></strong><?= e($a['metin']) ?></address>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="alt-alt">
      <p>© <?= date('Y') ?> <?= e(SITE['unvan']) ?><?php if (!empty($GLOBALS['OLCUM'])): ?> <button type="button" class="ft-cerez" data-cerez-ac><?= e($GLOBALS['OLCUM']['cerez']['tercih']) ?></button><?php endif; ?></p>
      <a class="imza" href="https://sitedestek.com" target="_blank" rel="noopener noreferrer" aria-label="Powered by Site Destek — sitedestek.com">
        <span class="imza-metin">Powered by</span>
        <img src="<?= asset('assets/img/brand/sitedestek-logo.png') ?>" alt="Site Destek" width="300" height="86" loading="lazy">
      </a>
    </div>
  </div>
</footer>

<a class="wa-sabit" href="https://wa.me/<?= SITE['wa_href'] ?>" target="_blank" rel="noopener" aria-label="WhatsApp'tan yazın: <?= e(SITE['wa']) ?>">
  <span class="wa-sabit-etiket" aria-hidden="true"><small>WhatsApp'tan yazın</small><?= e(SITE['wa']) ?></span>
  <span class="wa-sabit-dugme"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.08-.3-.15-1.26-.47-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.14.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.92-2.2-.24-.59-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.07c.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.7.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2-1.41.25-.7.25-1.29.18-1.42-.08-.12-.27-.2-.57-.34m-5.42 7.4h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.89 9.89-9.89 2.64 0 5.12 1.03 6.99 2.9a9.83 9.83 0 0 1 2.89 6.99c0 5.45-4.44 9.89-9.88 9.89m8.41-18.3A11.82 11.82 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.89c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.88 11.88 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.9a11.82 11.82 0 0 0-3.48-8.41Z"/></svg></span>
</a>

<?php if (!empty($GLOBALS['OLCUM'])): /* Çerez onay bandı: karar localStorage › mk_cerez ('kabul' | 'ret'); ret de kabul kadar kolay (KVKK) */ ?>
<div class="cerez" data-cerez hidden role="region" aria-label="<?= e($GLOBALS['OLCUM']['cerez']['tercih']) ?>">
  <p class="cerez-metin"><?= e($GLOBALS['OLCUM']['cerez']['metin']) ?></p>
  <div class="cerez-dugmeler">
    <button type="button" class="btn btn-cizgili" data-cerez-sec="ret"><?= e($GLOBALS['OLCUM']['cerez']['ret']) ?></button>
    <button type="button" class="btn btn-koyu" data-cerez-sec="kabul"><?= e($GLOBALS['OLCUM']['cerez']['kabul']) ?></button>
  </div>
</div>
<?php endif; ?>
<?= (string) ic('site', 'olcum.kod.body') /* panel › SEO › Sayfaya eklenen kod › body (yöneticinin kodu, olduğu gibi) */ ?>
</body>
</html>
