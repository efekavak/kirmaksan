<?php
$sayfa_baslik   = 'Kariyer | Kırmaksan';
$sayfa_aciklama = 'Kırmaksan\'da çalışmak ister misiniz? Açık pozisyonlar ve başvuru bilgileri.';
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = [
    'ad'     => 'Kariyer',
    'baslik' => 'Kariyer',
    'metin'  => 'Mühendis ve danışmanlarla çalışan, araştırmacı ve genç bir ekibiz. Özgeçmişinizi bekliyoruz.',
];
/* Mevcut sitenin Kariyer sayfasındaki ilan bilgileri */
$ilan = [
    'Sektör'          => 'Zeytin ve Zeytinyağı Seperasyon Teknolojileri',
    'Departman'       => 'Mühendislik',
    'Çalışma Şekli'   => 'Sürekli / Tam zamanlı',
    'Pozisyon Seviyesi' => 'Uzman',
    'Personel Sayısı' => '1',
];
$aranan = [
    'Makine Mühendisliği bölümü mezunu',
    'Takım çalışmasına yatkın, analitik düşünebilen ve sorumluluk sahibi',
    'İkna ve müzakere becerisi gelişmiş',
    'İletişim ve raporlama becerisi güçlü',
    'Problem çözme, sonuç odaklılık ve zaman yönetimi becerisi olan',
    'MS Office ve AutoCAD programlarını iyi derecede kullanabilen',
    'Tercihen İngilizce ve İtalyanca bilen',
    'Erkek adaylar için askerlik hizmetini tamamlamış',
    'Edremit ve çevresinde ikamet eden ya da edebilecek',
];
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <section class="ic-bolum" aria-labelledby="ilan-baslik">
    <div class="kap kr-ic">
      <div class="kr-ilan">
        <h2 id="ilan-baslik">Mühendislik Ekibine Katılın</h2>
        <dl class="kr-bilgi">
          <?php foreach ($ilan as $k => $v): ?><div><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd></div><?php endforeach; ?>
        </dl>
        <h3>Aradığımız Nitelikler</h3>
        <ul class="ic-liste">
          <?php foreach ($aranan as $a): ?><li><?= e($a) ?></li><?php endforeach; ?>
        </ul>
      </div>
      <aside class="kr-basvuru">
        <h2>Başvuru</h2>
        <p>Özgeçmişinizi e-posta ile gönderebilir ya da ofisimize elden teslim edebilirsiniz.</p>
        <a class="btn btn-kirmizi" href="mailto:<?= e(SITE['eposta']) ?>?subject=<?= rawurlencode('İş Başvurusu') ?>"><?= ikon('posta') ?><?= e(SITE['eposta']) ?></a>
        <address><strong>Ofis</strong><?= e(ADRESLER[1]['metin']) ?></address>
      </aside>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
