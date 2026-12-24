<?php /* İç sayfaların altındaki teklif kutusu (koyu): başlık + metin + Teklif Al / telefon */ ?>
<section class="kapanis" aria-labelledby="kapanis-baslik">
  <div class="container">
    <div class="kapanis__kutu">
      <div>
        <h2 class="kapanis__baslik" id="kapanis-baslik"><?= e((string) ic('site', 'footer.kapanis_baslik')) ?></h2>
        <p class="kapanis__metin"><?= e((string) ic('site', 'footer.kapanis_metin')) ?></p>
      </div>
      <div class="kapanis__eylem">
        <a class="btn btn--green" href="<?= url('iletisim') ?>">Teklif Al<?= ico('ok', 16) ?></a>
        <a class="btn btn--koyu-line" href="tel:<?= SITE['tel_href'] ?>"><?= ico('telefon', 16) ?><?= e(SITE['tel']) ?></a>
      </div>
    </div>
  </div>
</section>
