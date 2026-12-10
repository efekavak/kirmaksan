<?php
partial('head', ['sayfa' => $sayfa]);
partial('header');
?>
<main id="icerik">
<section class="ust ust--gorselsiz">
  <div class="izgara" aria-hidden="true"></div>
  <div class="kap ust__izgara">
    <div>
      <h1 class="ust__h">Aradığınız sayfa burada değil</h1>
      <p class="ust__a">Adres değişmiş ya da kaldırılmış olabilir. Tesislere, makinelere ya da ana sayfaya dönebilirsiniz.</p>
      <div class="btnlar">
        <?php partial('buton', ['metin' => 'Ana sayfa', 'href' => '', 'tur' => 'koyu', 'ok' => true]); ?>
        <?php partial('buton', ['metin' => 'Tesisler', 'href' => 'zeytinyagi-tesisleri', 'tur' => 'hayalet']); ?>
        <?php partial('buton', ['metin' => 'Makineler', 'href' => 'makineler', 'tur' => 'hayalet']); ?>
      </div>
    </div>
  </div>
</section>
<?php partial('footer', ['kapanis' => false]); ?>
