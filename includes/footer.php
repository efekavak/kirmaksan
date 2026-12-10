<?php
/**
 * Kapanış bandı + footer — ikisi aynı koyu zeminde, birbirine yapışık (footer üstü renkli banner değil).
 * Kapanışta tek dekoratif motif: kırmızı glow. Fotoğraf: fabrika binası (firmanın kendi görseli).
 * $kapanis === false ise bant basılmaz (ör. 404).
 */
$site = km_site();
?>
</main>
<div class="koyu">
  <?php if (($kapanis ?? true) !== false): ?>
  <section class="kapanis" aria-labelledby="kapanis-h">
    <div class="kapanis__foto" aria-hidden="true"><?= gorsel('assets/img/foto/bina.webp', '', false, '', '100vw') ?></div>
    <div class="kapanis__glow" aria-hidden="true"></div>
    <div class="grain" aria-hidden="true"></div>
    <div class="kap kapanis__ic">
      <div class="reveal">
        <h2 class="kapanis__h" id="kapanis-h">Projenizi Birlikte Planlayalım</h2>
        <p class="kapanis__a">Kapasitenizi, arazinizi ve hedefinizi anlatın; hattı, yerleşimi ve kurulum takvimini birlikte çıkaralım.</p>
      </div>
      <div class="kapanis__sag reveal">
        <div class="kapanis__tel">
          <small>Telefon</small>
          <a class="sayi" href="<?= e(tel_href($site['telefon'])) ?>"><?= e($site['telefon']) ?></a>
        </div>
        <div class="btnlar">
          <?php partial('buton', ['metin' => 'Teklif alın', 'href' => 'iletisim', 'tur' => 'birincil', 'ok' => true]); ?>
          <?php partial('buton', ['metin' => 'WhatsApp', 'href' => wa_href($site['whatsapp']), 'tur' => 'hayalet', 'ikon' => 'whatsapp', 'ek' => 'target="_blank" rel="noopener"']); ?>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <footer class="ftr">
    <div class="kap">
      <div class="ftr__ust">
        <div class="ftr__marka">
          <a class="ftr__logo" href="<?= e(url('')) ?>" aria-label="Kırmaksan ana sayfa"><img src="<?= e(asset($site['logo_beyaz'])) ?>" alt="Kırmaksan" width="188" height="91" loading="lazy"></a>
          <p class="ftr__tanim"><?= e($site['tanim']) ?></p>
        </div>
        <nav aria-labelledby="ftr-tesisler">
          <p class="ftr__h" id="ftr-tesisler">Tesisler</p>
          <ul class="ftr__liste">
            <?php foreach (km_tesisler() as $yol => $tesis): ?><li><a href="<?= e(url($yol)) ?>"><?= e($tesis['ad']) ?></a></li><?php endforeach; ?>
          </ul>
        </nav>
        <nav aria-labelledby="ftr-makineler">
          <p class="ftr__h" id="ftr-makineler">Makineler</p>
          <ul class="ftr__liste">
            <?php foreach (km_makineler() as $yol => $makine): ?><li><a href="<?= e(url($yol)) ?>"><?= e($makine['ad']) ?></a></li><?php endforeach; ?>
          </ul>
        </nav>
        <nav aria-labelledby="ftr-kurumsal">
          <p class="ftr__h" id="ftr-kurumsal">Kurumsal</p>
          <ul class="ftr__liste">
            <li><a href="<?= e(url('servis')) ?>">Servis</a></li>
            <li><a href="<?= e(url('muhendislik')) ?>">Mühendislik</a></li>
            <li><a href="<?= e(url('referanslar')) ?>">Referanslar</a></li>
            <li><a href="<?= e(url('kurumsal')) ?>">Hakkımızda</a></li>
            <li><a href="<?= e(url('blog')) ?>">Blog</a></li>
            <li><a href="<?= e(url('iletisim')) ?>">İletişim</a></li>
          </ul>
        </nav>
        <div class="ftr__iletisim">
          <p class="ftr__h">İletişim</p>
          <ul class="ftr__liste">
            <li><a class="sayi" href="<?= e(tel_href($site['telefon'])) ?>"><?= e($site['telefon']) ?></a></li>
            <li><a class="sayi" href="<?= e(wa_href($site['whatsapp'])) ?>" target="_blank" rel="noopener">WhatsApp <?= e($site['whatsapp']) ?></a></li>
            <li><a href="mailto:<?= e($site['eposta']) ?>"><?= e($site['eposta']) ?></a></li>
          </ul>
          <div class="ftr__adresler">
            <?php foreach (['ofis', 'fabrika'] as $yerAnahtar): $yer = $site[$yerAnahtar]; ?>
            <address class="ftr__adres"><strong><?= e($yer['ad']) ?></strong><?= e($yer['adres']) ?>, <?= e($yer['ilce']) ?> / <?= e($yer['il']) ?></address>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <div class="ftr__alt">
        <span>© <?= date('Y') ?> Kırmaksan</span>
        <div class="ftr__sosyal">
          <?php foreach ($site['sosyal'] as $profil): ?><a href="<?= e($profil['href']) ?>" target="_blank" rel="noopener"><?= e($profil['ad']) ?></a><?php endforeach; ?>
        </div>
        <a class="imza" href="https://sitedestek.com" target="_blank" rel="noopener noreferrer" aria-label="Powered by Site Destek — sitedestek.com">
          <span class="imza-metin">Powered by</span>
          <img src="<?= e(asset('assets/img/brand/sitedestek-logo.png')) ?>" alt="Site Destek" width="300" height="86" loading="lazy">
        </a>
      </div>
    </div>
  </footer>
</div>
</body>
</html>
