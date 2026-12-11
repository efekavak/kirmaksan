<footer class="alt">
  <div class="kap">
    <?php /* Footer üstü kapanış: başlık + kısa metin solda, WhatsApp ve telefon sağda; altında ince çizgi */ ?>
    <div class="alt-kapanis">
      <div>
        <h2>Hattınızı Birlikte Planlayalım</h2>
        <p>Kapasitenizi ve alanınızı anlatın; size uygun hattı birlikte çizelim.</p>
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
        <p>Zeytinyağı fabrikası makineleri, tesis kurulumu ve servis. 2012'den beri Edremit, Balıkesir.</p>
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
      <p>© <?= date('Y') ?> <?= e(SITE['unvan']) ?></p>
      <a class="imza" href="https://sitedestek.com" target="_blank" rel="noopener noreferrer" aria-label="Powered by Site Destek — sitedestek.com">
        <span class="imza-metin">Powered by</span>
        <img src="<?= asset('assets/img/brand/sitedestek-logo.png') ?>" alt="Site Destek" width="300" height="86" loading="lazy">
      </a>
    </div>
  </div>
</footer>

</body>
</html>
