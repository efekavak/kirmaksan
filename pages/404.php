<?php
$sayfa_baslik = 'Sayfa Bulunamadı | Kırmaksan';
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = [
    'ad'     => 'Sayfa Bulunamadı',
    'baslik' => 'Sayfa Bulunamadı',
    'metin'  => 'Aradığınız sayfa taşınmış ya da kaldırılmış olabilir. Aşağıdaki sayfalardan devam edebilirsiniz.',
];
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <section class="ic-bolum" aria-label="Sayfalar">
    <div class="kap">
      <ul class="bulunamadi">
        <?php foreach ([['Ana Sayfa', ''], ['Ürünler', 'urunler'], ['Servis', 'servis'], ['Hakkımızda', 'hakkimizda'], ['Blog', 'blog'], ['İletişim', 'iletisim']] as [$ad, $yol]): ?>
          <li><a href="<?= url($yol) ?>"><?= e($ad) ?><?= ikon('sag') ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
