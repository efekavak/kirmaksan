<?php
/* İletişim satırları (Arda 2026-12-25): yuvarlak ikon · küçük etiket · değer · çapraz ok. Ana sayfa ve iletişim sayfası ortak.
   Veriler: content/<dil>/site.json (SITE, ADRESLER). */
$ctcSatir = [
    ['telefon', 'Telefon', SITE['tel'], 'tel:' . SITE['tel_href'], false],
    ['whatsapp', 'WhatsApp', SITE['wa'], wa_bag('Merhaba, bilgi almak istiyorum.'), true],
    ['posta', 'E-posta', SITE['eposta'], 'mailto:' . SITE['eposta'], false],
];
foreach (ADRESLER as $a) {
    $ctcSatir[] = [str_contains(mb_strtolower($a['ad']), 'fabrika') ? 'fabrika' : 'konum', $a['ad'], $a['metin'], 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($a['metin']), true];
}
?>
<ul class="ctc__list" data-reveal>
  <?php foreach ($ctcSatir as [$ik, $etiket, $deger, $bag, $dis]): ?>
    <li>
      <a class="ctc__row" href="<?= e($bag) ?>"<?= $dis ? ' target="_blank" rel="noopener"' : '' ?>>
        <span class="ctc__ico"><?= ico($ik, 18) ?></span>
        <span class="ctc__txt"><small><?= e($etiket) ?></small><strong><?= e($deger) ?></strong></span>
        <span class="ctc__go"><?= ico('ok-capraz', 16) ?></span>
      </a>
    </li>
  <?php endforeach; ?>
</ul>
