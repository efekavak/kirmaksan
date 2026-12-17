<?php
declare(strict_types=1);

/**
 * Site Ayarları › İşlem Kaydı — panelde kim, ne zaman, neyi değiştirdi (admin/cekirdek/islem.php).
 * Salt okunur: kayıt panelden silinemez ya da düzenlenemez. Kişiye göre süzülür, aranır, 50'şer sayfalanır.
 */
$tumu    = islem_oku();
$kisiler = [];
foreach ($tumu as $s) {
    if ($s['kullanici'] !== '' && $s['ad'] !== '') {
        $kisiler[$s['kullanici']] = $s['ad'];
    }
}
$kisi   = isset($kisiler[(string) ($_GET['user'] ?? '')]) ? (string) $_GET['user'] : '';
$aranan = trim((string) ($_GET['q'] ?? ''));
$liste  = array_values(array_filter($tumu, static fn(array $s): bool => ($kisi === '' || $s['kullanici'] === $kisi)
    && ($aranan === '' || str_contains(mb_strtolower($s['ozet'] . ' ' . $s['ekran'] . ' ' . implode(' ', $s['alanlar'] ?? []), 'UTF-8'), mb_strtolower($aranan, 'UTF-8')))));

$sayfaBoyu = 50;
$toplam    = count($liste);
$sayfaNo   = max(1, min((int) ($_GET['page'] ?? 1), max(1, (int) ceil($toplam / $sayfaBoyu))));
$gorunen   = array_slice($liste, ($sayfaNo - 1) * $sayfaBoyu, $sayfaBoyu);
$adres     = static function (array $ek) use ($kisi, $aranan): string {
    $q = array_filter(['section' => 'activity', 'user' => $kisi ?: null, 'q' => $aranan ?: null] + $ek, static fn($v) => $v !== null && $v !== '');
    return panel_url('settings') . '?' . http_build_query($q);
};

$pAlt = 'Panelde yapılan her kayıt, silme ve giriş: kim, ne zaman, hangi alanları değiştirdi.';
?>

<div class="parac">
  <?php if (count($kisiler) > 1): ?>
    <nav class="pcipler" aria-label="Kişi">
      <a class="pcip<?= $kisi === '' ? ' pcip--aktif' : '' ?>" href="<?= e($adres(['user' => null])) ?>">Herkes</a>
      <?php foreach ($kisiler as $k => $ad): ?>
        <a class="pcip<?= $kisi === $k ? ' pcip--aktif' : '' ?>" href="<?= e(panel_url('settings') . '?' . http_build_query(['section' => 'activity', 'user' => $k])) ?>"><?= e($ad) ?></a>
      <?php endforeach; ?>
    </nav>
  <?php endif; ?>
  <form class="pbul" method="get" role="search">
    <input type="hidden" name="section" value="activity">
    <?php if ($kisi !== ''): ?><input type="hidden" name="user" value="<?= e($kisi) ?>"><?php endif; ?>
    <?= ikon_html('fi-search') ?>
    <input type="search" class="pf__girdi" name="q" value="<?= e($aranan) ?>" placeholder="İşlem, ekran ya da alan adı…" aria-label="İşlem kaydında ara">
  </form>
</div>

<?php if ($tumu === []): ?>
  <?php panel_parca('bos', [
      'bosIkon'   => 'fi-clock',
      'bosBaslik' => 'Henüz kayıt yok',
      'bosMetin'  => 'Panelde bir şey kaydedildiğinde, silindiğinde ya da biri giriş yaptığında burada kim ve ne zaman olduğuyla listelenir.',
  ]); ?>
<?php elseif ($gorunen === []): ?>
  <div class="pbos">
    <span class="pbos__ikon" aria-hidden="true"><?= ikon_html('fi-search') ?></span>
    <p class="pbos__baslik">Bu süzgece uyan işlem yok</p>
    <p style="margin-top: var(--p-sp-4)"><a class="pbtn pbtn--ikincil pbtn--kucuk" href="<?= e(panel_url('settings') . '?section=activity') ?>">Tüm işlemler</a></p>
  </div>
<?php else: ?>
  <div class="psatirlar">
    <?php foreach ($gorunen as $s):
        $zaman = strtotime((string) $s['zaman']) ?: 0;
        $alanlar = $s['alanlar'] ?? [];
    ?>
      <div class="psatir pislem">
        <span class="pislem__zaman" title="<?= e($zaman ? tr_date(date('Y-m-d', $zaman)) . ' ' . date('H:i:s', $zaman) : '') ?>">
          <?= e($zaman ? goreli_zaman($zaman) : '') ?>
        </span>
        <span class="psatir__govde">
          <span class="pislem__ozet"><strong><?= e($s['ad'] ?: ($s['kullanici'] !== '' ? $s['kullanici'] : 'Bilinmeyen')) ?></strong> · <?= e((string) $s['ozet']) ?></span>
          <span class="psatir__alt"><?= e((string) $s['ekran']) ?><?php if ($alanlar !== []): ?> · Değişen: <?= e(implode(', ', array_slice($alanlar, 0, 6)) . (count($alanlar) > 6 ? ' ve ' . (count($alanlar) - 6) . ' alan daha' : '')) ?><?php endif; ?></span>
        </span>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if ($toplam > $sayfaBoyu): ?>
    <nav class="psayfalama" aria-label="Sayfalar">
      <span><?= $toplam ?> işlemden <?= ($sayfaNo - 1) * $sayfaBoyu + 1 ?>–<?= min($toplam, $sayfaNo * $sayfaBoyu) ?> arası</span>
      <span class="parac__sag">
        <?php if ($sayfaNo > 1): ?><a class="pbtn pbtn--ikincil pbtn--kucuk" href="<?= e($adres(['page' => $sayfaNo - 1])) ?>">Önceki</a><?php endif; ?>
        <?php if ($sayfaNo * $sayfaBoyu < $toplam): ?><a class="pbtn pbtn--ikincil pbtn--kucuk" href="<?= e($adres(['page' => $sayfaNo + 1])) ?>">Sonraki</a><?php endif; ?>
      </span>
    </nav>
  <?php endif; ?>
<?php endif; ?>
