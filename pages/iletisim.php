<?php
/* İletişim formu: aynı sayfaya POST; bal küpü alanı (web_sitesi) doluysa bot sayılır. Kayıt + bildirim: app/form.php */
require_once __DIR__ . '/../app/form.php';
$form = ['ad' => '', 'telefon' => '', 'eposta' => '', 'mesaj' => ''];
$hatalar = [];
$gonderildi = false;
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    foreach ($form as $k => $_) {
        $form[$k] = trim((string) ($_POST[$k] ?? ''));
    }
    if (($_POST['web_sitesi'] ?? '') !== '') {
        $gonderildi = true; // bot: sessizce geç
    } else {
        if ($form['ad'] === '') $hatalar['ad'] = 'Adınızı yazın.';
        if ($form['telefon'] === '' && $form['eposta'] === '') $hatalar['telefon'] = 'Telefon ya da e-posta yazın.';
        if ($form['eposta'] !== '' && !filter_var($form['eposta'], FILTER_VALIDATE_EMAIL)) $hatalar['eposta'] = 'E-posta adresini kontrol edin.';
        if ($form['mesaj'] === '') $hatalar['mesaj'] = 'Mesajınızı yazın.';
        if (mb_strlen($form['ad']) > 120 || mb_strlen($form['telefon']) > 40 || mb_strlen($form['eposta']) > 160 || mb_strlen($form['mesaj']) > 5000) $hatalar['genel'] = 'Mesaj çok uzun, lütfen kısaltın.';
        if (empty($_POST['kvkk'])) $hatalar['kvkk'] = 'Devam etmek için onay kutusunu işaretleyin.';
        if (!$hatalar && form_sinirda()) $hatalar['genel'] = 'Kısa sürede çok fazla mesaj gönderildi. Lütfen biraz sonra tekrar deneyin.';
        if (!$hatalar) {
            $gonderildi = form_kaydet($form, DIL);
            if (!$gonderildi) $hatalar['genel'] = 'Mesaj şu an gönderilemedi. Lütfen telefon ya da WhatsApp ile ulaşın.';
        }
    }
}

$sayfa_baslik   = seo_baslik(ic('iletisim', 'seo.baslik'));
$sayfa_aciklama = ic('iletisim', 'seo.aciklama');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = [
    'ad'     => 'İletişim',
    'baslik' => ic('iletisim', 'sayfa.baslik'),
    'metin'  => ic('iletisim', 'sayfa.metin'),
];
$kanallar = [
    ['Telefon',  'tel:' . SITE['tel_href'], SITE['tel']],
    ['WhatsApp / Viber', 'https://wa.me/' . SITE['wa_href'], SITE['wa']],
    ['E-posta', 'mailto:' . SITE['eposta'], SITE['eposta']],
];
foreach (ADRESLER as $a) $kanallar[] = [$a['ad'], 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($a['metin']), $a['metin']];
$hata = fn(string $k): string => isset($hatalar[$k]) ? '<span class="frm__hata" role="alert">' . e($hatalar[$k]) . '</span>' : '';
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <section class="ic-sec" aria-label="İletişim bilgileri ve form">
    <div class="container ilt">
      <dl class="ilt__bilgi">
        <?php foreach ($kanallar as [$ad, $h, $deger]): ?>
          <div><dt><?= e($ad) ?></dt><dd><a href="<?= e($h) ?>"<?= str_starts_with($h, 'http') ? ' target="_blank" rel="noopener"' : '' ?>><?= e($deger) ?></a></dd></div>
        <?php endforeach; ?>
      </dl>

      <div class="ilt__form" id="form">
        <?php if ($gonderildi): ?>
          <div role="status">
            <h2 class="ic-h2"><?= e(ic('iletisim', 'form.tamam_baslik')) ?></h2>
            <p><?= e(ic('iletisim', 'form.tamam_metin')) ?></p>
          </div>
        <?php else: ?>
          <form class="frm" method="post" action="<?= url('iletisim') ?>#form" novalidate>
            <h2 class="ic-h2"><?= e(ic('iletisim', 'form.baslik')) ?></h2>
            <?= $hata('genel') ?>
            <label><span>Ad Soyad</span><input type="text" name="ad" autocomplete="name" value="<?= e($form['ad']) ?>" required><?= $hata('ad') ?></label>
            <div class="frm__iki">
              <label><span>Telefon</span><input type="tel" name="telefon" autocomplete="tel" value="<?= e($form['telefon']) ?>"><?= $hata('telefon') ?></label>
              <label><span>E-posta</span><input type="email" name="eposta" autocomplete="email" value="<?= e($form['eposta']) ?>"><?= $hata('eposta') ?></label>
            </div>
            <label><span>Mesajınız</span><textarea name="mesaj" rows="6" required><?= e($form['mesaj']) ?></textarea><?= $hata('mesaj') ?></label>
            <label class="frm__onay"><input type="checkbox" name="kvkk" value="1"<?= !empty($_POST['kvkk']) ? ' checked' : '' ?> required><span>Kişisel verilerimin bu talebe yanıt verilmesi amacıyla işlenmesini kabul ediyorum.</span></label><?= $hata('kvkk') ?>
            <label class="frm__bal" aria-hidden="true">Web sitesi<input type="text" name="web_sitesi" tabindex="-1" autocomplete="off"></label>
            <button class="btn btn--green" type="submit">Gönder</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
