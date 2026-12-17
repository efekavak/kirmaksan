<?php
declare(strict_types=1);

/**
 * Ürünler — liste (2026-12-17, A düzeni: tablo satırları, üstte yeni ürün satırı): grup grup ürünler, sürükleyerek sıralama (Kaydet ile), yeni ürün, çöpe taşıma.
 * Ürünün kendisi ?section=<kimlik> ile ortak düzenleme ekranında açılır (admin/semalar/urun.php).
 * AR/GR çevirileri content/ar|gr/urunler.json › urunler'de TR ile AYNI SIRADA durur: sıralama ve silme
 * çevirileri de aynı biçimde taşır. Silinen ürün çevirileriyle 30 gün Çöp Kutusu'nda durur.
 */

/** Çeviri listeleri TR sırasının yeni dizilişine göre: $yeniSira = eski indekslerin yeni sırası. */
function urun_cevirileri_diz(array $yeniSira): void
{
    foreach (CEVIRI_DILLERI as $dil) {
        $c = icerik_oku('urunler', $dil);
        if (!is_array($c['urunler'] ?? null)) {
            continue;
        }
        $eski = array_values($c['urunler']);
        $c['urunler'] = array_map(static fn(?int $i): array => $i !== null && is_array($eski[$i] ?? null) ? $eski[$i] : [], $yeniSira);
        icerik_yaz('urunler', $dil, $c);
    }
}

$geri = panel_url('products');
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!oturum_jeton_gecerli(is_string($_POST['jeton'] ?? null) ? $_POST['jeton'] : null)) {
        bildirim('olumsuz', 'Oturum süreniz dolduğu için işlem yapılmadı; lütfen tekrar deneyin.');
        panel_yonlendir($geri);
    }
    $veri   = icerik_oku('urunler');
    $liste  = array_values($veri['urunler'] ?? []);
    $anahtar = array_column($liste, 'key');
    $islem  = (string) ($_POST['islem'] ?? '');
    try {
        if ($islem === 'sira') {
            $gelen = array_values(array_filter((array) ($_POST['sira'] ?? []), 'is_string'));
            sort($anahtar);
            $kontrol = $gelen;
            sort($kontrol);
            if ($kontrol !== $anahtar) {
                throw new RuntimeException('Ürün listesi bu arada değişmiş; sayfayı yenileyip tekrar sıralayın.');
            }
            $indeks = array_flip(array_column($liste, 'key'));
            $yeniSira = array_map(static fn(string $k): int => $indeks[$k], $gelen);
            if ($yeniSira === array_keys($liste)) {
                bildirim('olumlu', 'Sıra değişmediği için olduğu gibi kaldı.');
                panel_yonlendir($geri);
            }
            $veri['urunler'] = array_map(static fn(int $i): array => $liste[$i], $yeniSira);
            icerik_yaz('urunler', 'tr', $veri);
            urun_cevirileri_diz($yeniSira);
            islem_alanlar(['Sıra']);
            bildirim('olumlu', 'Sıra kaydedildi. Menüde, ürün listesinde ve ana sayfada bu sırayla görünür.');
        } elseif ($islem === 'ekle') {
            $ad   = trim((string) ($_POST['ad'] ?? ''));
            $grup = (string) ($_POST['grup'] ?? '');
            if ($ad === '' || mb_strlen($ad) > 60) {
                throw new RuntimeException('Ürünün adını yazın (en fazla 60 karakter).');
            }
            if (!in_array($grup, array_column($veri['gruplar'] ?? [], 'key'), true)) {
                throw new RuntimeException('Ürünün grubunu seçin.');
            }
            $taban = slug_uret($ad) ?: 'urun';
            $key   = $taban;
            for ($n = 2; in_array($key, $anahtar, true); $n++) {
                $key = "$taban-$n";
            }
            $liste[] = [
                'key' => $key, 'grup' => $grup, 'durum' => 'taslak', 'ad' => $ad, 'ozellik' => '', 'kisa' => '',
                'menu_gorsel' => '', 'hakkinda' => $ad . ' Hakkında', 'ozet' => '', 'gorsel' => '', 'beyaz' => false,
                'giris' => [], 'secenek' => ['baslik' => '', 'liste' => []], 'ozellikler' => [], 'modeller' => [],
                'detay' => [], 'parcalar' => [], 'tablolar' => [], 'galeri' => [], 'seo' => ['baslik' => '', 'aciklama' => ''],
            ];
            $veri['urunler'] = $liste;
            icerik_yaz('urunler', 'tr', $veri);
            islem_alanlar(['Yeni ürün']);
            bildirim('olumlu', "“$ad” taslak olarak eklendi. Bilgilerini ve görsellerini girip Durum’u Yayında yapın.");
            panel_yonlendir($geri . '?section=' . rawurlencode($key));
        } elseif ($islem === 'sil') {
            $i = array_search((string) ($_POST['urun'] ?? ''), $anahtar, true);
            if ($i === false) {
                throw new RuntimeException('Ürün bulunamadı; daha önce silinmiş olabilir.');
            }
            $u = $liste[$i];
            $ceviri = [];
            foreach (CEVIRI_DILLERI as $dil) {
                $ceviri[$dil] = icerik_oku('urunler', $dil)['urunler'][$i] ?? [];
            }
            cop_ekle('urun', (string) $u['ad'], $u + ['_ceviri' => $ceviri]);
            $yeniSira = array_values(array_diff(array_keys($liste), [$i]));
            array_splice($liste, $i, 1);
            $veri['urunler'] = $liste;
            icerik_yaz('urunler', 'tr', $veri);
            urun_cevirileri_diz($yeniSira);
            islem_alanlar(['Ürün silindi']);
            bildirim('olumlu', '“' . $u['ad'] . '” çöp kutusuna taşındı; sayfası artık açılmıyor. 30 gün Site Ayarları › Çöp Kutusu’ndan geri alınabilir.');
        }
    } catch (RuntimeException $h) {
        bildirim('olumsuz', $h->getMessage());
    }
    panel_yonlendir($geri);
}

$veri    = icerik_oku('urunler');
$gruplar = $veri['gruplar'] ?? [];
$jeton   = '<input type="hidden" name="jeton" value="' . e(oturum_jeton()) . '">';
$pAlt    = 'Ürünler sitede gruplarına göre bu sırayla görünür. Tutamaçtan sürükleyip Kaydet’e basın; ürünü açmak için adına tıklayın.';
$adres   = static fn(string $k): string => $geri . '?section=' . rawurlencode($k);
$tutamac = '<span class="pliste__tut" data-satir-tut tabindex="0" role="button" aria-label="Sırasını değiştir (ok tuşlarıyla taşıyın)">' . ikon_html('fi-grip-dots-vertical') . '</span>';
?>
<form method="post" class="purn-yeni">
  <?= $jeton ?><input type="hidden" name="islem" value="ekle">
  <label class="purn-yeni__etiket" for="yu-ad"><?= ikon_html('fi-plus') ?>Yeni Ürün</label>
  <input class="pf__girdi" id="yu-ad" name="ad" maxlength="60" required autocomplete="off" placeholder="Ürünün adı, ör. Dekantör">
  <select class="pf__girdi" name="grup" aria-label="Grup"><?php foreach ($gruplar as $g): ?><option value="<?= e($g['key']) ?>"><?= e($g['ad']) ?></option><?php endforeach; ?></select>
  <button type="submit" class="pbtn pbtn--birincil">Ürünü ekle</button>
</form>

<form method="post" id="ana-form" data-kirli-takip>
  <?= $jeton ?>
  <input type="hidden" name="islem" value="sira">
  <?php foreach ($gruplar as $g):
      $urunler = array_values(array_filter($veri['urunler'] ?? [], static fn(array $u): bool => ($u['grup'] ?? '') === $g['key'])); ?>
    <section class="purn-grup">
      <h2 class="psecim-grup"><?= e($g['ad']) ?> <span><?= count($urunler) ?> ürün</span></h2>
      <div class="purn-a" data-liste data-oge="Ürün"><div data-liste-ogeler>
        <?php foreach ($urunler as $u): $key = (string) $u['key']; $yayinda = ($u['durum'] ?? 'yayinda') === 'yayinda'; ?>
          <div class="purn-a__satir" data-satir>
            <input type="hidden" name="sira[]" value="<?= e($key) ?>"><?= $tutamac ?>
            <a class="purn-a__ana" href="<?= e($adres($key)) ?>">
              <span class="purn-a__gorsel"><?php if (($kucuk = gorsel_onizleme((string) ($u['gorsel'] ?? ''), 480)) !== ''): ?><img src="<?= e($kucuk) ?>" alt="" loading="lazy"><?php endif; ?></span>
              <span class="purn-a__metin"><span class="purn-a__ad"><?= e((string) $u['ad']) ?></span><span class="purn-a__alt"><?= e((string) ($u['ozellik'] ?? '')) ?></span></span>
            </a>
            <span class="purn-a__adres">/urunler/<?= e($key) ?></span>
            <span><span class="pdurum-rozet<?= $yayinda ? ' pdurum-rozet--yayinda' : '' ?>"><?= $yayinda ? 'Yayında' : 'Taslak' ?></span></span>
            <span class="purn-eylem">
              <a class="pbtn pbtn--ikincil pbtn--kucuk" href="<?= e($adres($key)) ?>"><?= ikon_html('fi-edit') ?><span>Düzenle</span></a>
              <?php if ($yayinda): ?><a class="pbtn pbtn--metin pbtn--kucuk" href="<?= e(url('/urunler/' . $key, 'tr')) ?>" target="_blank" rel="noopener" aria-label="Sitede görüntüle"><?= ikon_html('fi-eye') ?></a><?php endif; ?>
              <button type="submit" form="sil-<?= e($key) ?>" class="pbtn pbtn--metin pbtn--kucuk" data-iki-asamali="Çöpe taşınsın mı? Tekrar tıklayın" aria-label="Çöpe taşı"><?= ikon_html('fi-trash') ?></button>
            </span>
          </div>
        <?php endforeach; ?>
      </div></div>
      <?php if ($urunler === []): ?><p class="pf__ipucu purun-bos">Bu grupta ürün yok. Yukarıdaki “Yeni Ürün” ile ekleyin.</p><?php endif; ?>
    </section>
  <?php endforeach; ?>
</form>
<?php foreach ($veri['urunler'] ?? [] as $u): ?>
  <form method="post" id="sil-<?= e((string) $u['key']) ?>" hidden><?= $jeton ?><input type="hidden" name="islem" value="sil"><input type="hidden" name="urun" value="<?= e((string) $u['key']) ?>"></form>
<?php endforeach; ?>

<div class="pkaydet" data-kaydet-cubugu hidden role="status" aria-live="polite">
  <span class="pkaydet__metin pkaydet__kirli"><?= ikon_html('fi-triangle-warning') ?>Sıra değişti, kaydedilmedi</span>
  <span class="pkaydet__metin pkaydet__temiz"><?= ikon_html('fi-check') ?>Değişiklik yok</span>
  <span class="pkaydet__butonlar">
    <button type="button" class="pbtn pbtn--ikincil pbtn--kucuk" data-kaydet-vazgec><span>Vazgeç</span></button>
    <button type="submit" class="pbtn pbtn--birincil pbtn--kucuk" form="ana-form">Kaydet</button>
  </span>
</div>
