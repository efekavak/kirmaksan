<?php /* İç sayfaların kapanışı (Efe 2026-12-24): tam genişlikte açık gri alan, footer'a bitişik — başlık + metin solda, Teklif Al / telefon sağda */ ?>
<section class="kapanis" aria-labelledby="kapanis-baslik">
  <div class="container kapanis__ic">
    <div>
      <h2 class="kapanis__baslik" id="kapanis-baslik"><?= e((string) ic('site', 'footer.kapanis_baslik')) ?></h2>
      <p class="kapanis__metin"><?= e((string) ic('site', 'footer.kapanis_metin')) ?></p>
    </div>
    <div class="kapanis__eylem">
      <a class="btn btn--green" href="<?= url('iletisim') ?>">Teklif Al</a>
      <a class="btn kapanis__tel" href="tel:<?= SITE['tel_href'] ?>"><?= e(SITE['tel']) ?></a>
    </div>
  </div>
</section>
