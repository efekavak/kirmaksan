<?php
declare(strict_types=1);

/**
 * SEO › Sayfalar listesi, üç görünümle (Sekiz panelinden, 2026-12-24):
 * Yapılacaklar (varsayılan) · Google görünümü · Tablo. Seçim ?view=todo|google|table.
 * seo.php'den çağrılır; değişkenler: $liste, $gorunen, $sayi, $ort, $filtre, $durumAd, $durumUrl, $bulunamayan
 */
$gorunumler = ['todo' => 'Yapılacaklar', 'google' => 'Google Görünümü', 'table' => 'Tablo'];
$dz       = isset($gorunumler[$_GET['view'] ?? '']) ? (string) $_GET['view'] : 'todo';
$site     = Content::load('site', 'tr');
$sablon   = (string) ($site['seo']['sablon'] ?? '%s') ?: '%s';
$varsayim = (string) ($site['seo']['aciklama'] ?? '');
$alan     = (string) preg_replace('~^https?://~', '', MK_ORIGIN);
$dzUrl    = static fn(string $d): string => panel_url('seo') . '?section=pages&view=' . $dz . ($d === 'tumu' ? '' : '&status=' . $durumUrl[$d]);
$duzenle  = static fn(array $o): string => $o['sema'] === null ? (string) $o['url'] : panel_url('seo') . '?edit=' . rawurlencode((string) $o['id']);
$gbaslik  = static fn(array $o): string => trim((string) $o['girdi']['baslik']) !== '' ? duz((string) $o['girdi']['baslik']) : sprintf($sablon, duz((string) $o['ad']));
$gaciklama = static fn(array $o): string => trim((string) $o['girdi']['aciklama']) !== '' ? (string) $o['girdi']['aciklama'] : $varsayim;
// Önce düzeltilmesi gerekenler: zayıf, sonra geliştirilebilir
$eksikler = static function (array $o): array {
    $l = array_values(array_filter($o['sonuc']['kontroller'], static fn(array $k): bool => $k['durum'] !== 'iyi'));
    usort($l, static fn(array $a, array $b): int => ($a['durum'] === 'kotu' ? 0 : 1) <=> ($b['durum'] === 'kotu' ? 0 : 1));
    return $l;
};
$cipler = static function () use ($filtre, $liste, $sayi, $durumAd, $dzUrl): void {
    echo '<nav class="pcipler" aria-label="Puana göre süz"><a class="pcip' . ($filtre === 'tumu' ? ' pcip--aktif' : '') . '" href="' . e($dzUrl('tumu')) . '">Tümü <span class="pcip__sayi">' . count($liste) . '</span></a>';
    foreach (['kotu', 'orta', 'iyi'] as $d) {
        echo '<a class="pcip' . ($filtre === $d ? ' pcip--aktif' : '') . '" href="' . e($dzUrl($d)) . '">' . e($durumAd[$d]) . ' <span class="pcip__sayi">' . $sayi[$d] . '</span></a>';
    }
    echo '</nav>';
};

echo '<nav class="pseo-gorunum" aria-label="Görünüm">';
foreach ($gorunumler as $k => $ad) {
    echo '<a href="' . e(panel_url('seo') . '?section=pages' . ($k === 'todo' ? '' : '&view=' . $k)) . '"' . ($k === $dz ? ' class="is-aktif" aria-current="page"' : '') . '>' . e($ad) . '</a>';
}
echo '</nav>';
$bos = static function () use ($dzUrl): void {
    echo '<div class="pbos"><span class="pbos__ikon" aria-hidden="true">' . ikon_html('fi-check') . '</span><p class="pbos__baslik">Bu grupta sayfa yok</p>'
       . '<p style="margin-top: var(--p-sp-4)"><a class="pbtn pbtn--ikincil pbtn--kucuk" href="' . e($dzUrl('tumu')) . '">Tüm sayfaları göster</a></p></div>';
};

/* ── Google görünümü: her sayfa Google'daki sonucu gibi ───────────────────────────── */
if ($dz === 'google'):
    ?>
    <div class="parac"><?php $cipler(); ?>
      <p class="pseo-ort">Ortalama puan <span class="pseo__puan pseo__puan--kucuk pseo__puan--<?= $ort >= 80 ? 'iyi' : ($ort >= 50 ? 'orta' : 'kotu') ?>"><?= $ort ?></span></p></div>
    <?php if ($gorunen === []): $bos(); else: ?>
    <div class="pseol-a">
      <?php foreach ($gorunen as $o): $ek = $eksikler($o); ?>
        <a class="pseol-a__satir" href="<?= e($duzenle($o)) ?>">
          <span class="pseo__puan pseo__puan--<?= e($o['sonuc']['durum']) ?>"><?= $o['sonuc']['puan'] ?></span>
          <span class="pseol-serp">
            <span class="pseol-serp__site"><?= e((string) ($site['ad'] ?? '')) ?></span>
            <span class="pseol-serp__url"><?= e($alan . ($o['girdi']['adres'] !== '/' ? $o['girdi']['adres'] : '')) ?></span>
            <span class="pseol-serp__baslik"><?= e($gbaslik($o)) ?></span>
            <span class="pseol-serp__aciklama"><?= e($gaciklama($o)) ?></span>
          </span>
          <span class="pseol-a__yan">
            <span class="pseol-a__tur"><?= e($o['tur']) ?><?= trim((string) $o['girdi']['odak']) !== '' ? ' · Odak: ' . e((string) $o['girdi']['odak']) : '' ?></span>
            <?php if ($ek === []): ?>
              <span class="pseol-madde pseol-madde--iyi">Eksik yok</span>
            <?php else: ?>
              <span class="pseol-madde pseol-madde--<?= e($ek[0]['durum']) ?>"><?= e($ek[0]['metin']) ?></span>
              <?php if (count($ek) > 1): ?><span class="pseol-a__daha">+<?= count($ek) - 1 ?> öneri daha</span><?php endif; ?>
            <?php endif; ?>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php

/* ── Tablo: üstte gösterge, altta karşılaştırma tablosu ─────────────────── */
elseif ($dz === 'table'):
    $oneri = array_sum(array_map(static fn(array $o): int => count($eksikler($o)), $liste));
    $uzunluk = static function (int $n, int $alt, int $ust, int $max): string {
        $d = $n === 0 ? 'kotu' : ($n >= $alt && $n <= $ust ? 'iyi' : 'orta');
        return '<span class="pseol-olcu pseol-olcu--' . $d . '"><span class="pseol-olcu__cubuk"><i style="width:' . min(100, (int) round($n / $max * 100)) . '%"></i></span><span>' . $n . '</span></span>';
    };
    ?>
    <div class="pseol-gosterge">
      <div class="pseol-kutu pseol-kutu--buyuk">
        <span class="pseol-kutu__etiket">Ortalama SEO puanı</span>
        <span class="pseol-kutu__sayi"><?= $ort ?><small>/100</small></span>
        <span class="pseol-dagilim" aria-label="Puan dağılımı">
          <?php foreach (['iyi', 'orta', 'kotu'] as $d): if ($sayi[$d] > 0): ?><i class="pseol-dagilim--<?= $d ?>" style="flex: <?= $sayi[$d] ?>"></i><?php endif; endforeach; ?>
        </span>
        <span class="pseol-kutu__alt"><?= $sayi['iyi'] ?> iyi · <?= $sayi['orta'] ?> geliştirilebilir · <?= $sayi['kotu'] ?> zayıf</span>
      </div>
      <div class="pseol-kutu"><span class="pseol-kutu__etiket">Sayfa</span><span class="pseol-kutu__sayi"><?= count($liste) ?></span><span class="pseol-kutu__alt">Google’a açık sayfa, ürün ve yazı</span></div>
      <div class="pseol-kutu"><span class="pseol-kutu__etiket">Öneri</span><span class="pseol-kutu__sayi"><?= $oneri ?></span><span class="pseol-kutu__alt">Puanı yükseltecek düzeltme</span></div>
      <a class="pseol-kutu" href="<?= e(panel_url('seo') . '?section=not-found') ?>"><span class="pseol-kutu__etiket">Bulunamayan adres</span><span class="pseol-kutu__sayi"><?= count($bulunamayan) ?></span><span class="pseol-kutu__alt">Yönlendirilmeyi bekliyor ›</span></a>
    </div>
    <div class="parac"><?php $cipler(); ?></div>
    <?php if ($gorunen === []): $bos(); else: ?>
    <div class="pseol-tablo">
      <table>
        <thead><tr><th>Sayfa</th><th>Puan</th><th>Google başlığı <small>50–60</small></th><th>Açıklama <small>120–155</small></th><th>Odak kelime</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($gorunen as $o): ?>
            <tr>
              <td><a class="pseol-tablo__ad" href="<?= e($duzenle($o)) ?>"><?= e(duz((string) $o['ad'])) ?></a><span class="pseol-tablo__adres"><?= e($o['girdi']['adres']) ?></span></td>
              <td><span class="pseo__puan pseo__puan--kucuk pseo__puan--<?= e($o['sonuc']['durum']) ?>"><?= $o['sonuc']['puan'] ?></span></td>
              <td><?= $uzunluk(mb_strlen($gbaslik($o)), 50, 60, 70) ?></td>
              <td><?= $uzunluk(mb_strlen(trim((string) $o['girdi']['aciklama'])), 120, 155, 175) ?></td>
              <td class="pseol-tablo__odak"><?= trim((string) $o['girdi']['odak']) !== '' ? e((string) $o['girdi']['odak']) : '<span class="pseol-madde pseol-madde--kotu">Yok</span>' ?></td>
              <td class="pseol-tablo__islem"><a class="pbtn pbtn--ikincil pbtn--kucuk" href="<?= e($duzenle($o)) ?>">Düzenle</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
    <?php

/* ── Yapılacaklar listesi + sayfa puanları ───────────────────────── */
else:
    $isler = [];
    foreach ($liste as $o) {
        foreach ($eksikler($o) as $k) {
            $isler[] = ['o' => $o, 'k' => $k];
        }
    }
    usort($isler, static fn(array $a, array $b): int => [($a['k']['durum'] === 'kotu' ? 0 : 1), $a['o']['sonuc']['puan']] <=> [($b['k']['durum'] === 'kotu' ? 0 : 1), $b['o']['sonuc']['puan']]);
    $sirali = $liste;
    usort($sirali, static fn(array $a, array $b): int => $a['sonuc']['puan'] <=> $b['sonuc']['puan']);
    ?>
    <div class="pseol-c">
      <section class="pseol-c__isler">
        <header class="pseol-c__bas">
          <h2>Önce Bunları Düzeltin</h2>
          <p><?= count($isler) ?> öneri · en çok puan kazandıranlar üstte</p>
        </header>
        <?php if ($isler === []): ?>
          <div class="pbos"><span class="pbos__ikon" aria-hidden="true"><?= ikon_html('fi-check') ?></span><p class="pbos__baslik">Bütün sayfalar tamam</p></div>
        <?php else: ?>
          <ol class="pseol-is">
            <?php foreach ($isler as $i): ?>
              <li>
                <a href="<?= e($duzenle($i['o'])) ?>">
                  <span class="pseol-is__nokta pseol-is__nokta--<?= e($i['k']['durum']) ?>" aria-label="<?= $i['k']['durum'] === 'kotu' ? 'Önemli' : 'İyileştirme' ?>"></span>
                  <span class="pseol-is__metin"><strong><?= e(duz((string) $i['o']['ad'])) ?></strong><span><?= e($i['k']['metin']) ?></span></span>
                  <span class="pseol-is__git">Düzelt <?= ikon_html('fi-angle-small-right') ?></span>
                </a>
              </li>
            <?php endforeach; ?>
          </ol>
        <?php endif; ?>
      </section>
      <aside class="pseol-c__yan">
        <div class="pseol-c__ort">
          <span class="pseo__puan pseo__puan--<?= $ort >= 80 ? 'iyi' : ($ort >= 50 ? 'orta' : 'kotu') ?>"><?= $ort ?></span>
          <span><strong>Ortalama puan</strong><small><?= count($liste) ?> sayfa · <?= $sayi['iyi'] ?> iyi</small></span>
        </div>
        <ul class="pseol-c__sayfalar">
          <?php foreach ($sirali as $o): ?>
            <li><a href="<?= e($duzenle($o)) ?>"><span class="pseol-c__puan pseol-c__puan--<?= e($o['sonuc']['durum']) ?>"><?= $o['sonuc']['puan'] ?></span><span><?= e(duz((string) $o['ad'])) ?></span></a></li>
          <?php endforeach; ?>
        </ul>
      </aside>
    </div>
    <?php
endif;
