<?php
declare(strict_types=1);

/**
 * Gelen Kutusu — iletişim formundan gelen mesajlar (storage/teklifler.jsonl, app/form.php).
 * Adres parametreleri İngilizce: ?status=unread, ?q=, ?page= (kayıt Türkçe değil, URL sınırı).
 * Satıra tıklayınca ayrıntı açılır ve başvuru okundu sayılır. Silinen başvuru
 * storage/talep-cop.jsonl'e taşınır; kalıcı olarak kaybolmaz.
 */

/* ── İşlemler ──────────────────────────────────────────────────────────── */
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $arkaPlan = ($_SERVER['HTTP_X_ISTEK'] ?? '') === 'arka-plan';
    $id       = (string) ($_POST['id'] ?? '');
    $islem    = (string) ($_POST['islem'] ?? '');
    $gecerli  = oturum_jeton_gecerli($_POST['jeton'] ?? null) && preg_match('/^[a-f0-9]{16}$/', $id) === 1;

    try {
        if ($gecerli && $islem === 'okundu') {
            talep_okundu_isaretle($id, true);
        } elseif ($gecerli && $islem === 'okunmadi') {
            talep_okundu_isaretle($id, false);
            bildirim('olumlu', 'Mesaj okunmadı olarak işaretlendi.');
        } elseif ($gecerli && $islem === 'sil') {
            $silindi = talep_sil($id);
            bildirim($silindi ? 'olumlu' : 'olumsuz', $silindi ? 'Mesaj çöp kutusuna taşındı; 30 gün Site Ayarları › Çöp Kutusu’ndan geri alınabilir.' : 'Mesaj bulunamadı; daha önce silinmiş olabilir.');
        } elseif (!$gecerli) {
            bildirim('olumsuz', 'İşlem yapılamadı; sayfayı yenileyip tekrar deneyin.');
        }
    } catch (RuntimeException $h) {
        bildirim('olumsuz', $h->getMessage());
    }

    if ($arkaPlan) {
        ob_end_clean();
        http_response_code(204);
        exit;
    }
    panel_yonlendir(panel_url('inbox') . (($_GET['status'] ?? '') === 'unread' ? '?status=unread' : ''));
}

/* ── Liste ─────────────────────────────────────────────────────────────── */
$tumu    = talepler_oku();
$durum   = talep_durumlari();
$yeniler = array_values(array_filter($tumu, static fn(array $t): bool => !isset($durum['okunan'][$t['id']])));

$filtre = ($_GET['status'] ?? '') === 'unread' ? 'yeni' : 'tumu';
$aranan = trim((string) ($_GET['q'] ?? ''));
$liste  = $filtre === 'yeni' ? $yeniler : $tumu;

if ($aranan !== '') {
    $k = mb_strtolower($aranan, 'UTF-8');
    $k = strtr($k, ['I' => 'ı', 'İ' => 'i']);
    $liste = array_values(array_filter($liste, static function (array $t) use ($k): bool {
        $metin = mb_strtolower(implode(' ', [$t['name'] ?? '', $t['company'] ?? '', $t['phone'] ?? '', $t['email'] ?? '', $t['service'] ?? '', $t['message'] ?? '']), 'UTF-8');
        return str_contains($metin, $k);
    }));
}

$sayfaBoyu = 20;
$toplam    = count($liste);
$sayfaNo   = max(1, min((int) ($_GET['page'] ?? 1), max(1, (int) ceil($toplam / $sayfaBoyu))));
$gorunen   = array_slice($liste, ($sayfaNo - 1) * $sayfaBoyu, $sayfaBoyu);
$jeton     = oturum_jeton();

$pAlt = 'Sitedeki iletişim formundan gelen mesajlar. Açtığınız mesaj okundu sayılır.';

$adres = static function (array $ek) use ($filtre, $aranan): string {
    $q = array_filter(['status' => $filtre === 'yeni' ? 'unread' : null, 'q' => $aranan !== '' ? $aranan : null] + $ek, static fn($v) => $v !== null && $v !== '');
    return panel_url('inbox') . ($q ? '?' . http_build_query($q) : '');
};
?>

<div class="parac">
  <nav class="pcipler" aria-label="Mesaj filtresi">
    <a class="pcip<?= $filtre === 'tumu' ? ' pcip--aktif' : '' ?>" href="<?= e(panel_url('inbox')) ?>">Tümü <span class="pcip__sayi"><?= count($tumu) ?></span></a>
    <a class="pcip<?= $filtre === 'yeni' ? ' pcip--aktif' : '' ?>" href="<?= e(panel_url('inbox') . '?status=unread') ?>">Okunmamış <span class="pcip__sayi"><?= count($yeniler) ?></span></a>
  </nav>
  <form class="pbul" method="get" role="search">
    <?php if ($filtre === 'yeni'): ?><input type="hidden" name="status" value="unread"><?php endif; ?>
    <?= ikon_html('fi-search') ?>
    <input type="search" class="pf__girdi" name="q" value="<?= e($aranan) ?>" placeholder="Ad, telefon, e-posta, mesaj" aria-label="Mesajlarda ara">
  </form>
</div>

<?php if ($tumu === []): ?>
  <?php panel_parca('bos', [
      'bosIkon'   => 'fi-inbox',
      'bosBaslik' => 'Henüz mesaj yok',
      'bosMetin'  => 'İletişim sayfasındaki form doldurulduğunda mesajlar burada listelenir. Menüdeki sayı okunmamış mesajları gösterir.',
  ]); ?>
<?php elseif ($gorunen === []): ?>
  <div class="pbos">
    <span class="pbos__ikon" aria-hidden="true"><?= ikon_html('fi-search') ?></span>
    <p class="pbos__baslik">Bu filtreye uyan mesaj yok</p>
    <p class="pbos__metin">Arama sözcüğünü değiştirin ya da tüm mesajlara dönün.</p>
    <p style="margin-top: var(--p-sp-4)"><a class="pbtn pbtn--ikincil pbtn--kucuk" href="<?= e(panel_url('inbox')) ?>">Filtreyi temizle</a></p>
  </div>
<?php else: ?>
  <div class="psatirlar">
    <?php foreach ($gorunen as $t):
        $okunmadi = !isset($durum['okunan'][$t['id']]);
        $rakam    = preg_replace('/\D/', '', (string) ($t['phone'] ?? ''));
        $rakam    = str_starts_with($rakam, '0') ? '90' . substr($rakam, 1) : (strlen($rakam) === 10 ? '90' . $rakam : $rakam);   // 0530… → 90530… (tel: ve wa.me ülke kodu ister)
        $zaman    = strtotime((string) ($t['time'] ?? '')) ?: 0;
    ?>
      <details class="ptalep<?= $okunmadi ? ' is-yeni' : '' ?>" data-talep="<?= e($t['id']) ?>" data-jeton="<?= e($jeton) ?>"<?= $okunmadi ? ' data-okunmadi' : '' ?>>
        <summary>
          <span class="ptalep__nokta" aria-hidden="true"></span>
          <span class="psatir__govde">
            <span class="psatir__baslik"><?= e((string) ($t['name'] ?? '')) ?><?= $okunmadi ? ' <span class="prozet prozet--yeni">Yeni</span>' : '' ?></span>
            <span class="psatir__alt"><?= e(implode(' · ', array_filter([(string) ($t['service'] ?? ''), (string) ($t['phone'] ?? '')]))) ?></span>
          </span>
          <span class="ptalep__zaman" title="<?= e($zaman ? date('d.m.Y H:i', $zaman) : '') ?>"><?= e($zaman ? goreli_zaman($zaman) : '') ?></span>
        </summary>
        <div class="ptalep__govde">
          <dl class="ptalep__bilgi">
            <?php if (($t['phone'] ?? '') !== ''): // telefon formda isteğe bağlı ?>
              <dt>Telefon</dt>
              <dd><a href="tel:+<?= e($rakam) ?>"><?= e((string) $t['phone']) ?></a></dd>
            <?php endif; ?>
            <?php if (($t['email'] ?? '') !== ''): ?>
              <dt>E-posta</dt>
              <dd><a href="mailto:<?= e($t['email']) ?>"><?= e($t['email']) ?></a></dd>
            <?php endif; ?>
            <?php if (($t['company'] ?? '') !== ''): ?>
              <dt>Firma</dt>
              <dd><?= e($t['company']) ?></dd>
            <?php endif; ?>
            <?php if (($t['employees'] ?? '') !== ''): ?>
              <dt>Çalışan sayısı</dt>
              <dd class="num"><?= e($t['employees']) ?></dd>
            <?php endif; ?>
            <dt>Sitenin dili</dt>
            <dd><?= e(MK_DIL_UZUN[$t['lang'] ?? 'tr'] ?? 'Türkçe') ?></dd>
            <dt>Gönderim</dt>
            <dd><?= e($zaman ? tr_date(date('Y-m-d', $zaman)) . ' ' . date('H:i', $zaman) : '') ?></dd>
            <?php if (($t['message'] ?? '') !== ''): ?>
              <dd class="ptalep__mesaj"><?= e($t['message']) ?></dd>
            <?php endif; ?>
          </dl>
          <div class="ptalep__aksiyon">
            <?php if (($t['phone'] ?? '') !== ''): ?>
              <a class="pbtn pbtn--birincil pbtn--kucuk" href="tel:+<?= e($rakam) ?>"><?= ikon_html('fi-phone-call') ?><span>Ara</span></a>
              <a class="pbtn pbtn--ikincil pbtn--kucuk" href="https://wa.me/<?= e($rakam) ?>" target="_blank" rel="noopener"><span>WhatsApp’tan yaz</span></a>
            <?php endif; ?>
            <?php if (($t['email'] ?? '') !== ''): ?>
              <a class="pbtn pbtn--ikincil pbtn--kucuk" href="mailto:<?= e($t['email']) ?>"><?= ikon_html('fi-envelope') ?><span>E-posta</span></a>
            <?php endif; ?>
            <form method="post">
              <input type="hidden" name="jeton" value="<?= e($jeton) ?>">
              <input type="hidden" name="id" value="<?= e($t['id']) ?>">
              <input type="hidden" name="islem" value="okunmadi">
              <button type="submit" class="pbtn pbtn--metin pbtn--kucuk pbtn--tam">Okunmadı yap</button>
            </form>
            <form method="post">
              <input type="hidden" name="jeton" value="<?= e($jeton) ?>">
              <input type="hidden" name="id" value="<?= e($t['id']) ?>">
              <input type="hidden" name="islem" value="sil">
              <button type="submit" class="pbtn pbtn--tehlike pbtn--kucuk pbtn--tam" data-iki-asamali="Silmek için tekrar tıklayın"><?= ikon_html('fi-trash') ?><span>Sil</span></button>
            </form>
          </div>
        </div>
      </details>
    <?php endforeach; ?>
  </div>

  <?php if ($toplam > $sayfaBoyu): ?>
    <nav class="psayfalama" aria-label="Sayfalar">
      <span><?= $toplam ?> mesajdan <?= ($sayfaNo - 1) * $sayfaBoyu + 1 ?>–<?= min($toplam, $sayfaNo * $sayfaBoyu) ?> arası</span>
      <span class="parac__sag">
        <?php if ($sayfaNo > 1): ?><a class="pbtn pbtn--ikincil pbtn--kucuk" href="<?= e($adres(['page' => $sayfaNo - 1])) ?>">Önceki</a><?php endif; ?>
        <?php if ($sayfaNo * $sayfaBoyu < $toplam): ?><a class="pbtn pbtn--ikincil pbtn--kucuk" href="<?= e($adres(['page' => $sayfaNo + 1])) ?>">Sonraki</a><?php endif; ?>
      </span>
    </nav>
  <?php endif; ?>
<?php endif; ?>
