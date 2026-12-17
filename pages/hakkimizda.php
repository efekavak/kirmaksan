<?php
$sayfa_baslik   = 'Hakkımızda | Kırmaksan';
$sayfa_aciklama = 'Kırmaksan, 2012\'de Edremit\'te kuruldu. Zeytin ve zeytinyağı üretim makinelerini üretiyor, kuruyor ve teknik desteğini veriyoruz.';
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = [
    'ad'     => 'Hakkımızda',
    'baslik' => 'Hakkımızda',
    'metin'  => 'Edremit\'te 2012\'de kurulan Kırmaksan, zeytinyağı fabrikalarının makinelerini üretiyor, kuruyor ve sahada destekliyor.',
];
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <?php /* Hikâye: mobilde görsel önce (DOM sırası), masaüstünde metin solda */ ?>
  <section class="hk-hikaye" aria-labelledby="hikaye-baslik">
    <div class="kap hh-ic">
      <div class="hh-gorsel"><img src="<?= asset('assets/img/uretim.jpg') ?>" alt="Kırmaksan fabrikasında üretimdeki paslanmaz gövde" loading="lazy"></div>
      <div class="hh-metin">
        <h2 id="hikaye-baslik">2012'den Bugüne</h2>
        <p>Kırmaksan, 2012 yılında Makine Mühendisi İlkan Kırdan tarafından Balıkesir Edremit'te kuruldu. Gıda üretim sektöründe uzman kadrosuyla proje danışmanlığı yaparak başladı.</p>
        <p>Türk gıda sektörünün sorunlarını ve ihtiyaçlarını yakından tanıyarak 2016'da yeni yatırımlara girdi; alanında dünyaca tanınan Avrupalı makine üreticilerinin Türkiye distribütörlüğünü üstlendi.</p>
        <p>Bugün merkez ofisimiz Edremit'te, fabrikamız Balıkesir 2. Organize Sanayi Bölgesi'nde: 2.000 m² kapalı, 5.000 m² açık alanda üretiyoruz.</p>
      </div>
    </div>
    <?php /* Öne çıkanlar (Efe referansı): beyaz dairede ikon + kısa metin, tek sıra */ ?>
    <div class="kap"><ul class="hh-artilar">
      <?php foreach ([['fabrika', 'Kendi fabrikamızda üretim'], ['katman', 'Projeden ruhsata tek elden'], ['olcek', '50 kg/saat – 400 ton/gün'], ['anahtar', 'Orijinal yedek parça']] as [$ik, $yz]): ?>
        <li><span><?= ikon($ik) ?></span><?= e($yz) ?></li>
      <?php endforeach; ?>
    </ul></div>
  </section>


  <section class="hk-ilke" aria-label="Misyon ve vizyon">
    <div class="kap hi-ic">
      <div class="hi-kart">
        <h2>Misyonumuz</h2>
        <p>Dinamik, genç ve girişimci ekibimizle zeytin ve zeytinyağı üretiminde kullanılan makineleri fabrikaların ihtiyacına göre üretmek, kurmak ve satmak; üretimin yanında teknik destek de sunmak.</p>
      </div>
      <div class="hi-kart">
        <h2>Vizyonumuz</h2>
        <p>Fabrika makinelerine yeni teknolojiler kazandırmak, müşteri memnuniyetini her zaman ön planda tutmak ve insan, bilim, emek ve teknoloji değerlerinden ayrılmadan hayatı kolaylaştıran yenilikçi ürünler üretmek.</p>
      </div>
    </div>
  </section>

  <section class="hk-fuar" aria-labelledby="fuar-baslik">
    <div class="kap">
      <h2 id="fuar-baslik">Fuarlarda Kırmaksan</h2>
      <ul class="hf-liste">
        <?php for ($i = 1; $i <= 6; $i++): ?><li><img src="<?= asset('assets/img/fuar-' . $i . '.jpg') ?>" alt="Kırmaksan fuar standı" loading="lazy"></li><?php endfor; ?>
      </ul>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
