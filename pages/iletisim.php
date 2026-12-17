<?php
/* İletişim formu: aynı sayfaya POST; bal küpü alanı (web_sitesi) doluysa bot sayılır. Gönderim PHP mail() ile SITE['eposta']'ya. */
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
        if (!$hatalar) {
            $govde = "Ad Soyad: {$form['ad']}\nTelefon: {$form['telefon']}\nE-posta: {$form['eposta']}\n\n{$form['mesaj']}\n";
            $basliklar = 'Content-Type: text/plain; charset=UTF-8';
            if ($form['eposta'] !== '') $basliklar .= "\r\nReply-To: " . str_replace(["\r", "\n"], '', $form['eposta']);
            $gonderildi = @mail(SITE['eposta'], '=?UTF-8?B?' . base64_encode('Web sitesi mesajı: ' . $form['ad']) . '?=', $govde, $basliklar);
            if (!$gonderildi) $hatalar['genel'] = 'Mesaj şu an gönderilemedi. Lütfen telefon ya da WhatsApp ile ulaşın.';
        }
    }
}

$sayfa_baslik   = 'İletişim | Kırmaksan';
$sayfa_aciklama = 'Kırmaksan iletişim: telefon, WhatsApp, e-posta, Balıkesir fabrika ve Edremit ofis adresleri.';
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
$sb = [
    'ad'     => 'İletişim',
    'baslik' => 'İletişim',
    'metin'  => 'Ürünlerimiz ve hizmetlerimiz hakkında bilgi almak için formu doldurun, arayın ya da yazın.',
];
$kanallar = [
    ['ikon' => 'telefon',  'ad' => 'Telefon',            'metin' => SITE['tel'],    'href' => 'tel:' . SITE['tel_href']],
    ['ikon' => 'whatsapp', 'ad' => 'WhatsApp / Viber',   'metin' => SITE['wa'],     'href' => 'https://wa.me/' . SITE['wa_href']],
    ['ikon' => 'posta',    'ad' => 'E-posta',            'metin' => SITE['eposta'], 'href' => 'mailto:' . SITE['eposta']],
];
$hata = fn(string $k): string => isset($hatalar[$k]) ? '<span class="il-hata">' . e($hatalar[$k]) . '</span>' : '';
?>

<main id="icerik">
  <?php require __DIR__ . '/../includes/sayfa-bas.php'; ?>

  <section class="ic-bolum" aria-label="İletişim bilgileri ve form">
    <div class="kap il-ic">
      <div class="il-bilgi">
        <ul class="il-kanal">
          <?php foreach ($kanallar as $k): ?>
            <li><a href="<?= e($k['href']) ?>"<?= str_starts_with($k['href'], 'http') ? ' target="_blank" rel="noopener"' : '' ?>><span class="il-ikon"><?= ikon($k['ikon']) ?></span><span><small><?= e($k['ad']) ?></small><?= e($k['metin']) ?></span></a></li>
          <?php endforeach; ?>
        </ul>
        <?php foreach (ADRESLER as $a): ?>
          <address><strong><?= e($a['ad']) ?></strong><?= e($a['metin']) ?></address>
        <?php endforeach; ?>
        <p class="il-unvan"><?= e(SITE['unvan']) ?></p>
      </div>

      <div class="il-form-kap">
        <?php if ($gonderildi): ?>
          <div class="il-tamam" role="status">
            <h2>Mesajınız Bize Ulaştı</h2>
            <p>En kısa sürede size dönüş yapacağız.</p>
          </div>
        <?php else: ?>
          <form class="il-form" method="post" action="<?= url('iletisim') ?>" novalidate>
            <h2>Bize Yazın</h2>
            <?php if (isset($hatalar['genel'])): ?><p class="il-hata" role="alert"><?= e($hatalar['genel']) ?></p><?php endif; ?>
            <label>Ad Soyad<input type="text" name="ad" autocomplete="name" value="<?= e($form['ad']) ?>" required><?= $hata('ad') ?></label>
            <div class="il-ikili">
              <label>Telefon<input type="tel" name="telefon" autocomplete="tel" value="<?= e($form['telefon']) ?>"><?= $hata('telefon') ?></label>
              <label>E-posta<input type="email" name="eposta" autocomplete="email" value="<?= e($form['eposta']) ?>"><?= $hata('eposta') ?></label>
            </div>
            <label>Mesajınız<textarea name="mesaj" rows="6" required><?= e($form['mesaj']) ?></textarea><?= $hata('mesaj') ?></label>
            <label class="il-bal" aria-hidden="true">Web sitesi<input type="text" name="web_sitesi" tabindex="-1" autocomplete="off"></label>
            <button class="btn btn-kirmizi" type="submit">Gönder<?= ikon('sag') ?></button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
