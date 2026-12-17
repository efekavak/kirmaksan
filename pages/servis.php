<?php
$sayfa_baslik   = 'Servis | Kırmaksan';
$sayfa_aciklama = 'Zeytinyağı fabrikası makinelerinde tamir, bakım, revizyon ve orijinal yedek parça. Kurulum, eğitim ve mühendislik hizmetleri.';
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = [
    'ad'     => 'Servis',
    'baslik' => 'Servis',
    'metin'  => 'Kurduğumuz hatların bakımını, onarımını ve yedek parçasını sezon boyunca biz üstleniyoruz.',
];
$kapsam = ['Kurulum', 'Görevlendirme', 'Eğitim', 'Düzeltici Bakım', 'Önleyici Bakım', 'Yedek Parça'];
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <section class="ic-bolum" aria-labelledby="servis-baslik">
    <div class="kap ic-bolunmus">
      <div class="ic-gorsel"><img src="<?= asset('assets/img/servis.jpg') ?>" alt="Zeytinyağı hattında servis çalışması" loading="lazy"></div>
      <div>
        <h2 class="ic-h2" id="servis-baslik">Servis Hizmetlerimiz</h2>
        <ul class="sv-liste">
          <?php foreach (SERVIS as $s): ?><li><strong><?= e($s['ad']) ?></strong><span><?= e($s['metin']) ?></span></li><?php endforeach; ?>
        </ul>
      </div>
    </div>
  </section>

  <section class="ic-bolum gri" aria-labelledby="muhendislik-baslik">
    <div class="kap sv-muh">
      <div class="sv-muh-metin">
        <h2 class="ic-h2" id="muhendislik-baslik">Mühendislik Hizmetleri</h2>
        <p>Gıda sektöründe faaliyet gösterecek fabrika binalarının mimari çizimleri, deneyimli mimar ve mühendislerimiz tarafından firmamız bünyesinde yapılır. Ruhsat işlemleri de tarafımızdan yürütülür.</p>
        <p>Başta zeytin üretim ve işleme fabrikaları olmak üzere, gıda işleme ve makine ihtiyaçlarınızda yanınızdayız.</p>
      </div>
      <ul class="sv-kapsam">
        <?php foreach ($kapsam as $k): ?><li><?= e($k) ?></li><?php endforeach; ?>
      </ul>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
