<?php
declare(strict_types=1);

/**
 * Medya Kütüphanesi — sitedeki görseller: panelden yüklenenler (assets/img/yuklemeler), proje görselleri
 * (assets/img/projeler) ve stok görseller (assets/img/stok). Çekirdek: admin/cekirdek/medya.php.
 * Kullanım sayısı içerik dosyalarından; "tasarımda kullanılıyor" şablon/CSS/JS'ten okunur.
 * Alt metin dosyaya ait (content/medya.json); istenirse açıklaması boş kullanımlara da yazılır.
 * Sil yalnız panelden yüklenen ve hiçbir yerde kullanılmayan dosyada — silmez, çöpe taşır.
 */
$sekmeler = ['images' => 'Görseller', 'unused' => 'Kullanılmayan dosyalar', 'missing-alt' => 'Alt metni eksik'];
$sekme    = (string) ($_GET['section'] ?? '');
$sekme    = isset($sekmeler[$sekme]) ? $sekme : 'images';
$aranan   = trim((string) ($_GET['q'] ?? ''));
$adres    = static fn(array $q = []): string => panel_url('media') . ($q ? '?' . http_build_query($q) : '');
$listeUrl = $adres(array_filter(['section' => $sekme !== 'images' ? $sekme : null, 'q' => $aranan !== '' ? $aranan : null]));
$ozetler  = medya_ozetleri();
$bul      = static function (string $yol) use ($ozetler): ?array {
    foreach ($ozetler as $o) {
        if ($o['yol'] === $yol) {
            return $o;
        }
    }
    return null;
};
$uygun = static fn(array $o, string $s): bool => match ($s) {
    'unused' => $o['kullanilmiyor'],
    'missing-alt'     => $o['alt_eksik'],
    default         => $o['tur'] === 'gorsel',
};
$hata     = null;
$altGirdi = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!oturum_jeton_gecerli(post_metin('jeton'))) {
        bildirim('olumsuz', 'Oturum süreniz dolduğu için işlem yapılmadı; lütfen tekrar deneyin.');
        panel_yonlendir($listeUrl);
    }
    $islem = post_metin('islem');
    try {
        if ($islem === 'yukle') {
            $altGirdi = trim(strip_tags(post_metin('alt')));
            $f        = $_FILES['dosya'] ?? null;
            if (!is_array($f) || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                throw new RuntimeException('Önce yüklenecek dosyayı seçin.');
            }
            if (mb_strlen($altGirdi) > 200) {
                throw new RuntimeException('Alt metin en fazla 200 karakter olabilir.');
            }
            if ($altGirdi === '') {
                throw new RuntimeException('Görselin ne gösterdiğini alt metin olarak yazın; arama motorları ve ekran okuyucular bu metni okur.');
            }
            $yol         = gorsel_yukle($f);
            $bilgi       = medya_bilgi();
            $bilgi[$yol] = ['alt' => $altGirdi];
            medya_bilgi_yaz($bilgi);
            bildirim('olumlu', basename($yol) . ' yüklendi. Görsel alanlarındaki “Medya seç” penceresinde de görünüyor.');
            panel_yonlendir($adres());
        }

        $d = $bul(post_metin('yol'));
        if (in_array($islem, ['alt', 'sil'], true) && $d === null) {
            throw new RuntimeException('Dosya bulunamadı; kaldırılmış olabilir.');
        }
        if ($islem === 'alt') {
            $alt = trim(strip_tags(post_metin('alt')));
            if (mb_strlen($alt) > 200) {
                throw new RuntimeException('Alt metin en fazla 200 karakter olabilir.');
            }
            $bilgi = medya_bilgi();
            if ($alt === '') {
                unset($bilgi[$d['yol']]);
            } else {
                $bilgi[$d['yol']] = ['alt' => $alt];
            }
            medya_bilgi_yaz($bilgi);
            $n = $alt !== '' && post_metin('yay') === '1' ? medya_alt_yay($d['yol'], $alt) : 0;
            bildirim('olumlu', 'Alt metin kaydedildi.' . ($n > 0 ? " Açıklaması boş $n kullanıma da yazıldı." : ''));
            panel_yonlendir($adres(['edit' => $d['yol']]));
        }
        if ($islem === 'sil') {
            if (!$d['silinebilir']) {
                throw new RuntimeException('Bu dosya sitenin kendi görseli; kütüphaneden kaldırılamaz.');
            }
            if (!$d['kullanilmiyor']) {
                throw new RuntimeException('Dosya sitede kullanılıyor; önce kullanıldığı alanlardan değiştirin.');
            }
            medya_cope_tasi($d);
            bildirim('olumlu', basename($d['yol']) . ' kütüphaneden kaldırıldı; 30 gün Site Ayarları › Çöp Kutusu’ndan geri alınabilir.');
            panel_yonlendir($listeUrl);
        }
    } catch (RuntimeException $h) {
        $hata = $h->getMessage();
    }
}

$onizleme = static fn(array $o, string $sinif): string =>
    '<span class="' . $sinif . '"><img src="' . e(gorsel_onizleme($o['yol'], $sinif === 'pmk-kart__gorsel' ? 480 : 960)) . '" alt="" loading="lazy"></span>';
$kullanim = static fn(array $o): string => $o['sayi'] > 0
    ? $o['sayi'] . ' yerde kullanılıyor'
    : ($o['kodda'] ? 'Sitenin tasarımında kullanılıyor' : 'Kullanılmıyor');
$jeton = '<input type="hidden" name="jeton" value="' . e(oturum_jeton()) . '">';
$silForm = static function (array $o) use ($jeton): string {
    if (!$o['silinebilir'] || !$o['kullanilmiyor']) {
        return '';
    }
    return '<form method="post">' . $jeton . '<input type="hidden" name="islem" value="sil"><input type="hidden" name="yol" value="' . e($o['yol']) . '">'
        . '<button type="submit" class="pbtn pbtn--tehlike pbtn--kucuk" data-iki-asamali="Emin misiniz?">' . ikon_html('fi-trash') . '<span>Sil</span></button></form>';
};

/* ── Tek dosya: alt metin ve kullanım yerleri ──────────────────────────── */
if (isset($_GET['edit'])) {
    $o = $bul((string) $_GET['edit']);
    if ($o === null) {
        bildirim('olumsuz', 'Dosya bulunamadı; kaldırılmış olabilir.');
        panel_yonlendir($adres());
    }
    $pBaslik = basename($o['yol']);
    $pAlt    = 'Alt metni, dosyanın bilgilerini ve sitede nerede kullanıldığını görün.';
    $pGeri   = ['ad' => 'Medya Kütüphanesi', 'url' => $adres()];
    ?>
    <?php if ($hata !== null): ?>
      <div class="phatalar" role="alert"><strong>Kaydedilmedi:</strong> <?= e($hata) ?></div>
    <?php endif; ?>
    <div class="pmk-detay">
      <section class="pkart">
        <div class="pkart__govde">
          <?= $onizleme($o, 'pmk-detay__gorsel') ?>
          <dl class="pdurum">
            <div><dt>Dosya</dt><dd><a href="<?= e(gorsel_onizleme($o['yol'], 2000)) ?>" target="_blank" rel="noopener"><?= e($o['yol']) ?></a></dd></div>
            <div><dt>Boyut</dt><dd><?= e(number_format($o['boyut'] / 1024, 0, ',', '.')) ?> KB (<?= count(gorsel_dosyalari($o['yol'])) ?> boy)</dd></div>
            <div><dt>Eklenme</dt><dd><?= e(tr_date(date('Y-m-d', $o['zaman']))) ?></dd></div>
          </dl>
        </div>
      </section>
      <div class="pduzen__icerik">
        <?php if ($o['tur'] === 'gorsel'): ?>
          <section class="pkart">
            <?php kutu_basligi('pkart', 'Alt metin', 'Görselde ne olduğunu kısaca yazın; görme engelli ziyaretçiler ve Google bu metni okur.', 'fi-edit'); ?>
            <form method="post" class="pkart__govde pkul__form">
              <?= $jeton ?>
              <input type="hidden" name="islem" value="alt">
              <input type="hidden" name="yol" value="<?= e($o['yol']) ?>">
              <div class="pf">
                <label class="pf__etiket" for="mk-alt">Alt metin</label>
                <input class="pf__girdi" id="mk-alt" name="alt" maxlength="200" value="<?= e($hata !== null ? post_metin('alt') : $o['alt']) ?>">
              </div>
              <label class="ponay"><input type="checkbox" name="yay" value="1" checked><span class="ponay__kutu" aria-hidden="true"><?= ikon_html('fi-check') ?></span><span>Açıklaması boş kullanımlara da yaz</span></label>
              <div class="pkul__butonlar"><button type="submit" class="pbtn pbtn--birincil pbtn--kucuk">Kaydet</button></div>
            </form>
          </section>
        <?php endif; ?>
        <section class="pkart">
          <?php kutu_basligi('pkart', 'Kullanıldığı yerler', $kullanim($o), 'fi-marker'); ?>
          <div class="pkart__govde">
            <ul class="pmk-yerler">
              <?php foreach ($o['yerler'] as $dosya => $n): ?>
                <li><?= e(MEDYA_YER_ADLARI[$dosya] ?? $dosya) ?><?= $n > 1 ? ' (' . $n . ')' : '' ?></li>
              <?php endforeach; ?>
              <?php if ($o['kodda']): ?><li>Sitenin tasarımı (şablon ya da stil dosyası)</li><?php endif; ?>
              <?php if ($o['kullanilmiyor']): ?><li>Hiçbir yerde kullanılmıyor.</li><?php endif; ?>
            </ul>
            <?php if ($o['silinebilir'] && $o['kullanilmiyor']): ?>
              <div class="pdurum__araclar"><?= $silForm($o) ?></div>
            <?php elseif (!$o['silinebilir']): ?>
              <p class="pf__ipucu" style="margin-top: var(--p-sp-3)">Sitenin kendi görseli; kütüphaneden kaldırılamaz.</p>
            <?php endif; ?>
          </div>
        </section>
      </div>
    </div>
    <?php
    return;
}

/* ── Liste ─────────────────────────────────────────────────────────────── */
$gorunen = array_values(array_filter($ozetler, static fn(array $o): bool => $uygun($o, $sekme)
    && ($aranan === '' || str_contains(mb_strtolower(basename($o['yol']) . ' ' . $o['alt']), mb_strtolower($aranan)))));
$pAlt = 'Sitedeki görseller. Yüklenen görsel sitenin dört boyuna küçültülür ve üstverisi temizlenir; alt metin arama motorları ve ekran okuyucular içindir.';
?>
<nav class="pcipler" aria-label="Dosya türü">
  <?php foreach ($sekmeler as $s => $ad): ?>
    <a class="pcip<?= $s === $sekme ? ' pcip--aktif' : '' ?>" href="<?= e($adres($s !== 'images' ? ['section' => $s] : [])) ?>"<?= $s === $sekme ? ' aria-current="page"' : '' ?>>
      <?= e($ad) ?> <span class="pcip__sayi"><?= count(array_filter($ozetler, static fn(array $o): bool => $uygun($o, $s))) ?></span>
    </a>
  <?php endforeach; ?>
</nav>

<?php if ($hata !== null): ?>
  <div class="phatalar" role="alert"><strong>Yüklenmedi:</strong> <?= e($hata) ?></div>
<?php endif; ?>

<section class="pkart">
  <?php kutu_basligi('pkart', 'Yeni görsel yükle', 'JPG, PNG, WEBP (8 MB). Görsel sitenin kullandığı 480–2000 piksel boylarına küçültülür' . (webp_destegi() ? ' ve hızlı açılsın diye WebP’ye çevrilir' : '') . '; SVG güvenlik nedeniyle yüklenmez.', 'fi-cloud-upload-alt'); ?>
  <form method="post" enctype="multipart/form-data" class="pkart__govde">
    <?= $jeton ?>
    <input type="hidden" name="islem" value="yukle">
    <label class="pmk-birak" data-birak>
      <input type="file" name="dosya" accept="image/jpeg,image/png,image/webp" required>
      <span class="pmk-birak__ikon" aria-hidden="true"><?= ikon_html('fi-cloud-upload-alt') ?></span>
      <span><strong>Dosyayı buraya sürükleyin</strong><br>ya da <em>seçmek için tıklayın</em><span class="pmk-birak__ad" data-birak-ad></span></span>
    </label>
    <div class="pmk-yukle">
      <div class="pf">
        <label class="pf__etiket" for="mk-yeni-alt">Alt metin <span class="pf__zorunlu" title="Görsellerde zorunlu">*</span></label>
        <input class="pf__girdi" id="mk-yeni-alt" name="alt" maxlength="200" placeholder="Görselin ne gösterdiğini yazın" value="<?= e($altGirdi) ?>">
      </div>
      <button type="submit" class="pbtn pbtn--birincil">Yükle</button>
    </div>
  </form>
</section>

<form class="pmk-arama" method="get" role="search">
  <?php if ($sekme !== 'images'): ?><input type="hidden" name="section" value="<?= e($sekme) ?>"><?php endif; ?>
  <div class="pbul"><?= ikon_html('fi-search') ?><input type="search" class="pf__girdi" name="q" value="<?= e($aranan) ?>" placeholder="Dosya adı veya alt metinde ara…" aria-label="Dosya adı veya alt metinde ara"></div>
  <button type="submit" class="pbtn pbtn--ikincil"><?= ikon_html('fi-search') ?><span>Ara</span></button>
</form>

<?php if ($gorunen === []): ?>
  <div class="pbos">
    <span class="pbos__ikon" aria-hidden="true"><?= ikon_html($aranan !== '' ? 'fi-search' : 'fi-check') ?></span>
    <p class="pbos__baslik"><?= $aranan !== '' ? '“' . e($aranan) . '” ile eşleşen dosya yok' : 'Bu grupta dosya yok' ?></p>
    <?php if ($aranan !== ''): ?><p style="margin-top: var(--p-sp-4)"><a class="pbtn pbtn--ikincil pbtn--kucuk" href="<?= e($adres($sekme !== 'images' ? ['section' => $sekme] : [])) ?>">Aramayı temizle</a></p><?php endif; ?>
  </div>
<?php else: ?>
  <div class="pmk-izgara">
    <?php foreach ($gorunen as $o):
        $duzenle = $adres(['edit' => $o['yol']]);
        ?>
      <article class="pmk-kart">
        <a href="<?= e($duzenle) ?>" aria-label="<?= e(basename($o['yol'])) ?> — düzenle"><?= $onizleme($o, 'pmk-kart__gorsel') ?></a>
        <div class="pmk-kart__govde">
          <span class="pmk-kart__ad" title="<?= e(basename($o['yol'])) ?>"><?= e(basename($o['yol'])) ?></span>
          <span class="pmk-kart__alt<?= $o['alt_eksik'] ? ' is-eksik' : '' ?>" title="<?= e($o['alt']) ?>"><?= e($o['alt'] !== '' ? $o['alt'] : ($o['alt_eksik'] ? 'Alt metin yok' : '—')) ?></span>
          <span class="pmk-kart__kullanim"><?= e($kullanim($o)) ?></span>
          <div class="pmk-kart__araclar">
            <a class="pbtn pbtn--ikincil pbtn--kucuk" href="<?= e($duzenle) ?>">Düzenle</a>
            <?= $silForm($o) ?>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
