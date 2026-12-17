<?php
declare(strict_types=1);

/**
 * Site Ayarları › Çöp Kutusu — silinen blog yazıları, ürünler ve medya dosyaları.
 * Silinen her şey 30 gün burada durur (COP_OMRU), sonra kendiliğinden kalıcı silinir. Geri yüklenen
 * yazı blog listesine (aynı durumuyla), dosya kütüphaneye döner (alt metni yeniden yazılır).
 */
$geri = panel_url('settings') . '?section=trash';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!oturum_jeton_gecerli(is_string($_POST['jeton'] ?? null) ? $_POST['jeton'] : null)) {
        bildirim('olumsuz', 'Oturum süreniz dolduğu için işlem yapılmadı; lütfen tekrar deneyin.');
        panel_yonlendir($geri);
    }
    $tur  = (string) ($_POST['tur'] ?? '');
    $id   = (string) ($_POST['id'] ?? '');
    $geriAl = ($_POST['islem'] ?? '') === 'geri';
    try {
        if ($tur === 'blog') {
            if ($geriAl) {
                bildirim('olumlu', blog_geri_yukleme_iletisi(blog_copten_geri_yukle($id)));
            } else {
                $k = cop_bul('blog', $id) ?? throw new RuntimeException('Yazı çöp kutusunda bulunamadı.');
                cop_cikar('blog', $id);
                bildirim('olumlu', '“' . $k['ad'] . '” kalıcı olarak silindi.');
            }
        } elseif ($tur === 'urun') {
            $k = cop_bul('urun', $id) ?? throw new RuntimeException('Ürün çöp kutusunda bulunamadı.');
            if ($geriAl) {
                $u      = $k['veri'];
                $ceviri = is_array($u['_ceviri'] ?? null) ? $u['_ceviri'] : [];
                unset($u['_ceviri']);
                $veri  = icerik_oku('urunler');
                $liste = array_values($veri['urunler'] ?? []);
                if (in_array($u['key'], array_column($liste, 'key'), true)) {   // adres bu arada başka ürüne verildiyse
                    for ($n = 2; in_array($u['key'] . "-$n", array_column($liste, 'key'), true); $n++);
                    $u['key'] .= "-$n";
                }
                $u['durum'] = 'taslak';
                $liste[] = $u;
                $veri['urunler'] = $liste;
                icerik_yaz('urunler', 'tr', $veri);
                foreach (CEVIRI_DILLERI as $dil) {   // çevirisi TR'deki yeni sırasına
                    if (!empty($ceviri[$dil])) {
                        $c = icerik_oku('urunler', $dil);
                        $c['urunler'] = array_pad(array_values($c['urunler'] ?? []), count($liste) - 1, []);
                        $c['urunler'][count($liste) - 1] = $ceviri[$dil];
                        icerik_yaz('urunler', $dil, $c);
                    }
                }
                cop_cikar('urun', $id);
                bildirim('olumlu', '“' . $k['ad'] . '” ürünlere taslak olarak geri döndü; kontrol edip Durum’u Yayında yapın.');
            } else {
                cop_cikar('urun', $id);
                bildirim('olumlu', '“' . $k['ad'] . '” kalıcı olarak silindi.');
            }
        } elseif ($tur === 'medya') {
            $ad = medya_copten_cikar($id, $geriAl) ?? throw new RuntimeException('Dosya çöp kutusunda bulunamadı.');
            bildirim('olumlu', $geriAl ? "$ad kütüphaneye geri döndü; alt metnini yeniden yazın." : "$ad kalıcı olarak silindi.");
        }
    } catch (RuntimeException $h) {
        bildirim('olumsuz', $h->getMessage());
    }
    panel_yonlendir($geri);
}

$bolumler = [
    'blog' => ['Blog yazıları', 'fi-blog-text', array_map(static fn(array $k): array => [
        'id' => $k['id'], 'ad' => $k['ad'], 'silindi' => (int) $k['silindi'], 'alt' => '/blog/' . ($k['veri']['slug'] ?? ''), 'gorsel' => '',
    ], cop_oku('blog'))],
    'urun' => ['Ürünler', 'fi-layers', array_map(static fn(array $k): array => [
        'id' => $k['id'], 'ad' => $k['ad'], 'silindi' => (int) $k['silindi'], 'alt' => '/urunler/' . ($k['veri']['key'] ?? ''), 'gorsel' => '',
    ], cop_oku('urun'))],
    'medya' => ['Medya dosyaları', 'fi-picture', array_map(static fn(array $d): array => [
        'id' => $d['id'], 'ad' => $d['ad'], 'silindi' => $d['silindi'], 'alt' => round($d['boyut'] / 1024) . ' KB', 'gorsel' => '',
    ], medya_cop_oku())],
];
$toplam = array_sum(array_map(static fn(array $b): int => count($b[2]), $bolumler));
$pAlt   = 'Silinen blog yazıları, ürünler ve medya dosyaları 30 gün burada durur; sonra kendiliğinden kalıcı silinir.';
?>
<?php if ($toplam === 0): ?>
  <?php panel_parca('bos', ['bosIkon' => 'fi-trash', 'bosBaslik' => 'Çöp kutusu boş',
                            'bosMetin' => 'Sildiğiniz blog yazıları, ürünler ve medya dosyaları 30 gün boyunca burada durur ve geri yüklenebilir.']); ?>
<?php endif; ?>

<?php foreach ($bolumler as $tur => [$baslik, $ikon, $satirlar]): if ($satirlar === []) continue; ?>
  <section class="pkart">
    <?php kutu_basligi('pkart', $baslik . ' (' . count($satirlar) . ')', '', $ikon); ?>
    <div class="psatirlar pcop">
      <?php foreach ($satirlar as $c):
          $kalan = $c['silindi'] ? max(1, (int) ceil(($c['silindi'] + COP_OMRU - time()) / 86400)) : null; ?>
        <div class="psatir">
          <span class="psatir__govde">
            <span class="psatir__baslik"><?= e($c['ad']) ?></span>
            <span class="psatir__alt"><?= e(implode(' · ', array_filter([
                $c['silindi'] ? 'Silindi: ' . goreli_zaman($c['silindi']) : 'Silinme tarihi bilinmiyor',
                $c['alt'],
                $kalan !== null ? $kalan . ' gün sonra kalıcı silinir' : '',
            ]))) ?></span>
          </span>
          <span class="psatir__aksiyon">
            <?php foreach (['geri' => 'Geri yükle', 'sil' => 'Kalıcı sil'] as $islem => $etiket): ?>
              <form method="post">
                <input type="hidden" name="jeton" value="<?= e(oturum_jeton()) ?>">
                <input type="hidden" name="tur" value="<?= e($tur) ?>">
                <input type="hidden" name="id" value="<?= e($c['id']) ?>">
                <input type="hidden" name="islem" value="<?= $islem ?>">
                <?php if ($islem === 'geri'): ?>
                  <button type="submit" class="pbtn pbtn--ikincil pbtn--kucuk"><span><?= $etiket ?></span></button>
                <?php else: ?>
                  <button type="submit" class="pbtn pbtn--tehlike pbtn--kucuk" data-iki-asamali="Kalıcı silinsin mi? Tekrar tıklayın"><?= ikon_html('fi-trash') ?><span><?= $etiket ?></span></button>
                <?php endif; ?>
              </form>
            <?php endforeach; ?>
          </span>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
<?php endforeach; ?>
