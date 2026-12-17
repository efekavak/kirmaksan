<?php
declare(strict_types=1);

/**
 * SEO — sitenin tüm sayfalarının Google görünümü ve puanı tek listede, yönlendirmeler
 * ikinci, bulunamayan adresler (404 kaydı) üçüncü sekmede. Her sayfanın SEO bölümü kendi düzenleme ekranının altında da durur;
 * ikisi aynı veriyi düzenler. ?edit=<id> yalnız o sayfanın SEO bölümünü açar.
 * Puan kuralları: admin/cekirdek/seo.php → seo_puani().
 */
$bulunamayan = bulunamadilar();
/* Giriş ekranı Sayfa İçerikleri gibi kutu ızgarası; her kutu kendi ekranında açılır (sekme şeridi yok). */
$sekmeler = [
    'pages'     => ['ad' => 'Sayfalar', 'ikon' => 'fi-browser', 'alt' => 'Her sayfanın Google görünümü ve SEO puanı.'],
    'redirects' => ['ad' => 'Yönlendirmeler', 'ikon' => 'fi-arrow-small-right', 'alt' => 'Eski adresleri yenisine taşıyan 301 yönlendirmeleri.'],
    'not-found' => ['ad' => 'Bulunamayan Adresler', 'ikon' => 'fi-triangle-warning',
                    'alt' => ($bulunamayan !== [] ? count($bulunamayan) . ' adres kayıtlı' : 'Kayıt yok') . ' · Ziyaretçinin açamadığı adresler.'],
    'tracking'  => ['ad' => 'Ölçüm ve Doğrulama', 'ikon' => 'fi-chart-line-up', 'alt' => 'Search Console, Analytics, Tag Manager, Pixel, Clarity, çerez bandı.'],
];
$sekme    = isset($sekmeler[$_GET['section'] ?? '']) ? (string) $_GET['section'] : (isset($_GET['status']) ? 'pages' : '');
$durumAd  = ['iyi' => 'İyi', 'orta' => 'Geliştirilebilir', 'kotu' => 'Zayıf'];
$durumUrl = ['iyi' => 'good', 'orta' => 'fair', 'kotu' => 'poor'];   // ?status= değeri İngilizce (URL sınırı)

/* ── Tek sayfanın SEO'su ───────────────────────────────────────────────── */
if (isset($_GET['edit'])) {
    $kayit = null;
    foreach (seo_sayfalari() as $o) {
        if ($o['id'] === (string) $_GET['edit']) {
            $kayit = $o;
        }
    }
    if ($kayit === null) {
        bildirim('olumsuz', 'Sayfa bulunamadı; adresi değişmiş ya da kaldırılmış olabilir.');
        panel_yonlendir(panel_url('seo'));
    }
    if ($kayit['sema'] === null) {           // blog yazısı: SEO kutusu yazının kendi ekranında
        header('Location: ' . $kayit['url'], true, 302);
        exit;
    }

    $tam   = $kayit['sema'];
    $bol   = sema_seo_bolumu($tam);
    $bolum = $tam['bolumler'][$bol];
    $tamEkran = (string) preg_replace('/#.*$/', '', $kayit['url']);
    $bolum['alanlar'][] = ['tip' => 'bilgi', 'metin' => 'Puan sayfanın metnine göre hesaplanır; metni sayfanın kendi ekranından değiştirebilirsiniz.',
                                              'baglanti' => ['etiket' => 'Sayfanın tamamını düzenle', 'url' => $tamEkran]];
    $girdi = $kayit['girdi'];
    unset($girdi['diger'], $girdi['adlar']);
    $sema = [
        'dosya'     => $tam['dosya'],
        'site'      => str_contains($kayit['tur'], 'taslak') ? null : ($tam['site'] ?? null),
        'bolumler'  => [$bol => $bolum],
        'seo_girdi' => $girdi,
    ];

    $sonuc   = duzenleyici_isle($sema);
    $pBaslik = $kayit['ad'] . ' — SEO';
    $pAlt    = 'Bu sayfanın Google’da görünen başlığı, açıklaması ve odak kelimesi.';
    $pGeri   = ['ad' => 'SEO', 'url' => panel_url('seo')];
    duzenleyici_ciz($sema, $sonuc);
    return;
}

/* ── Giriş: kutu ızgarası ─────────────────────────────────────────────── */
if ($sekme === '') {
    sekme_kutulari_ciz($sekmeler);
    return;
}
$pBaslik = $sekmeler[$sekme]['ad'];
$pAlt    = $sekme === 'not-found' ? 'Ziyaretçinin açamadığı adresler. Yönlendirme ekleyerek doğru sayfaya taşıyın.' : $sekmeler[$sekme]['alt'];
$pGeri   = ['ad' => 'SEO', 'url' => panel_url('seo')];

/* ── Ölçüm ve doğrulama: servis servis kutular, her servis kendi ekranında (admin/semalar/olcum.php).
   'bolum' şemadaki bölüm, 'yol' o bölümden alınacak alanlar (null: bölümdeki bilgi notu; yoksa bölümün tamamı). */
if ($sekme === 'tracking') {
    $olcumSite = icerik_oku('site');
    $bagli = static function (string $yol) use ($olcumSite): string {
        return trim((string) yol_al($olcumSite, $yol, '')) !== '' ? 'Bağlı' : 'Bağlı değil';
    };
    $servisler = [
        'search-console' => ['ad' => 'Google Search Console', 'grup' => 'Arama motoru doğrulama', 'ikon' => 'fi-search', 'bolum' => 'dogrulama', 'yol' => ['olcum.search_console'],
                             'alt' => $bagli('olcum.search_console') . ' · Google’a site sahipliğini doğrular.'],
        'meta'           => ['ad' => 'Meta alan adı doğrulaması', 'grup' => 'Arama motoru doğrulama', 'ikon' => 'fi-globe', 'bolum' => 'dogrulama', 'yol' => ['olcum.facebook'],
                             'alt' => $bagli('olcum.facebook') . ' · Facebook ve Instagram reklamları için.'],
        'analytics'      => ['ad' => 'Google Analytics ve Tag Manager', 'grup' => 'Ölçüm', 'ikon' => 'fi-chart-line-up', 'bolum' => 'olcum', 'yol' => ['olcum.ga4', 'olcum.gtm', null],
                             'alt' => 'Analytics: ' . mb_strtolower($bagli('olcum.ga4')) . ', Tag Manager: ' . mb_strtolower($bagli('olcum.gtm')) . ' · Ziyaretçi istatistikleri.'],
        'pixel'          => ['ad' => 'Meta Pixel', 'grup' => 'Ölçüm', 'ikon' => 'fi-chart-line-up', 'bolum' => 'olcum', 'yol' => ['olcum.pixel', null],
                             'alt' => $bagli('olcum.pixel') . ' · Facebook ve Instagram reklam ölçümü.'],
        'clarity'        => ['ad' => 'Microsoft Clarity', 'grup' => 'Ölçüm', 'ikon' => 'fi-eye', 'bolum' => 'olcum', 'yol' => ['olcum.clarity'],
                             'alt' => $bagli('olcum.clarity') . ' · Isı haritası ve oturum kaydı.'],
        'cookies'        => ['ad' => 'Çerez onay bandı', 'grup' => 'Diğer', 'ikon' => 'fi-info', 'bolum' => 'cerez',
                             'alt' => 'Ölçüm kodu bağlıysa sitenin altında çıkan onay bandının yazıları.'],
        'custom-code'    => ['ad' => 'Sayfaya eklenen kod', 'grup' => 'Diğer', 'ikon' => 'fi-edit', 'bolum' => 'ozel-kod',
                             'alt' => 'Chat, canlı destek, randevu widget’ı gibi kodlar.'],
    ];
    $servis = (string) ($_GET['service'] ?? '');
    if (!isset($servisler[$servis])) {
        $pAlt = 'Her servisi kendi ekranından bağlayın. Ölçüm kodları yalnız ziyaretçi çerez bandında “Kabul et” derse çalışır.';
        $kutular = [];
        foreach ($servisler as $k => $sv) {
            $kutular[$k] = $sv + ['url' => panel_url('seo') . '?section=tracking&service=' . $k];
        }
        sekme_kutulari_ciz($kutular);
        return;
    }
    $sv   = $servisler[$servis];
    $sema = sema_yukle('olcum', ['bolum' => $sv['bolum']]);
    $b    = $sema['bolumler'][$sv['bolum']];
    if (isset($sv['yol'])) {   // yalnız bu servisin alanı (null: bölümdeki bilgi notu)
        $b['alanlar'] = array_values(array_filter($b['alanlar'], static fn(array $a): bool =>
            in_array($a['yol'] ?? null, $sv['yol'], true)));
        $b['alanlar'] = array_map(static function (array $a): array { unset($a['yarim']); return $a; }, $b['alanlar']);
        $b['baslik']  = $sv['ad'];
    }
    $sema['bolumler'] = [$sv['bolum'] => $b];
    $pBaslik = $sv['ad'];
    $pGeri   = ['ad' => 'Ölçüm ve Doğrulama', 'url' => panel_url('seo') . '?section=tracking'];
    $sonuc   = duzenleyici_isle($sema);
    $pAlt    = isset($sv['yol']) ? explode(' · ', $sv['alt'], 2)[1] : (string) ($b['nerede'] ?? '');
    duzenleyici_ciz($sema, $sonuc);
    return;
}

/* ── Yönlendirme ekle / kaldır ─────────────────────────────────────────── */
$hata = null;
if ($sekme === 'redirects' && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $geri = panel_url('seo') . '?section=redirects';
    if (!oturum_jeton_gecerli($_POST['jeton'] ?? null)) {
        bildirim('olumsuz', 'Oturum süreniz dolduğu için işlem yapılmadı; lütfen tekrar deneyin.');
        panel_yonlendir($geri);
    }
    try {
        if (($_POST['islem'] ?? '') === 'sil') {
            $kaynak  = (string) ($_POST['kaynak'] ?? '');
            $silindi = yonlendirme_sil($kaynak);
            bildirim($silindi ? 'olumlu' : 'olumsuz', $silindi ? "$kaynak yönlendirmesi kaldırıldı." : 'Yönlendirme bulunamadı; zaten kaldırılmış olabilir.');
            panel_yonlendir($geri);
        }
        if (($_POST['islem'] ?? '') === 'ekle') {
            $kaynak = adres_normalle((string) ($_POST['kaynak'] ?? ''));
            $hedef  = adres_normalle((string) ($_POST['hedef'] ?? ''));
            $dis    = (bool) preg_match('~^https?://~i', $hedef);
            foreach (array_filter([$kaynak, $hedef]) as $adres) {
                adres_dogrula($adres);
            }
            if ($kaynak !== '' && adres_canli_mi($kaynak)) {
                throw new RuntimeException("$kaynak adresinde yayında bir sayfa var; yönlendirme eklenirse o sayfa açılmaz. Önce sayfanın adresini değiştirin.");
            }
            if ($hedef !== '' && !$dis && !adres_canli_mi($hedef)) {
                throw new RuntimeException("$hedef adresinde bir sayfa bulunamadı. Yeni adres sitede açılan bir sayfa olmalı.");
            }
            yonlendirme_ekle($kaynak, $hedef, (int) ($_POST['tip'] ?? 301));
            bildirim('olumlu', "Eklendi: $kaynak adresine gelen ziyaretçi $hedef adresine yönlendiriliyor.");
            panel_yonlendir($geri);
        }
    } catch (RuntimeException $h) {
        $hata = $h->getMessage();
    }
}

/* ── Bulunamayan adres: yok say / listeyi temizle ──────────────────────── */
if ($sekme === 'not-found' && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $geri = panel_url('seo') . '?section=not-found';
    if (!oturum_jeton_gecerli($_POST['jeton'] ?? null)) {
        bildirim('olumsuz', 'Oturum süreniz dolduğu için işlem yapılmadı; lütfen tekrar deneyin.');
        panel_yonlendir($geri);
    }
    try {
        $hepsi = ($_POST['islem'] ?? '') === 'temizle';
        bulunamadi_sil($hepsi ? null : (string) ($_POST['yol'] ?? ''));
        bildirim('olumlu', $hepsi ? 'Bulunamayan adresler listesi temizlendi.' : (string) ($_POST['yol'] ?? '') . ' listeden kaldırıldı.');
    } catch (RuntimeException $h) {
        bildirim('olumsuz', $h->getMessage());
    }
    panel_yonlendir($geri);
}

/* ── Sayfalar ──────────────────────────────────────────────────────────── */
if ($sekme === 'pages'):
    $liste  = seo_sayfalari();
    $sayi   = array_count_values(array_map(static fn(array $o): string => $o['sonuc']['durum'], $liste)) + ['iyi' => 0, 'orta' => 0, 'kotu' => 0];
    $ort    = $liste ? (int) round(array_sum(array_map(static fn(array $o): int => $o['sonuc']['puan'], $liste)) / count($liste)) : 0;
    $filtre = (string) (array_search((string) ($_GET['status'] ?? ''), $durumUrl, true) ?: 'tumu');
    $gorunen = $filtre === 'tumu' ? $liste : array_values(array_filter($liste, static fn(array $o): bool => $o['sonuc']['durum'] === $filtre));
    $filtreUrl = static fn(string $d): string => panel_url('seo') . '?section=pages' . ($d === 'tumu' ? '' : '&status=' . $durumUrl[$d]);
    ?>
    <div class="parac">
      <nav class="pcipler" aria-label="Puana göre süz">
        <a class="pcip<?= $filtre === 'tumu' ? ' pcip--aktif' : '' ?>" href="<?= e($filtreUrl('tumu')) ?>">Tümü <span class="pcip__sayi"><?= count($liste) ?></span></a>
        <?php foreach (['kotu', 'orta', 'iyi'] as $d): ?>
          <a class="pcip<?= $filtre === $d ? ' pcip--aktif' : '' ?>" href="<?= e($filtreUrl($d)) ?>"><?= e($durumAd[$d]) ?> <span class="pcip__sayi"><?= $sayi[$d] ?></span></a>
        <?php endforeach; ?>
      </nav>
      <p class="pseo-ort">Ortalama puan <span class="pseo__puan pseo__puan--kucuk pseo__puan--<?= $ort >= 80 ? 'iyi' : ($ort >= 50 ? 'orta' : 'kotu') ?>"><?= $ort ?></span></p>
    </div>

    <?php if ($gorunen === []): ?>
      <div class="pbos">
        <span class="pbos__ikon" aria-hidden="true"><?= ikon_html('fi-check') ?></span>
        <p class="pbos__baslik">Bu grupta sayfa yok</p>
        <p style="margin-top: var(--p-sp-4)"><a class="pbtn pbtn--ikincil pbtn--kucuk" href="<?= e($filtreUrl('tumu')) ?>">Tüm sayfaları göster</a></p>
      </div>
    <?php else: ?>
      <div class="psatirlar">
        <?php foreach ($gorunen as $o):
            $duzenle = $o['sema'] === null ? $o['url'] : panel_url('seo') . '?edit=' . rawurlencode($o['id']);
            $odak    = trim((string) $o['girdi']['odak']);
            ?>
          <div class="psatir">
            <span class="pseo__puan pseo__puan--kucuk pseo__puan--<?= e($o['sonuc']['durum']) ?>" title="<?= e($durumAd[$o['sonuc']['durum']]) ?>"><?= $o['sonuc']['puan'] ?></span>
            <span class="psatir__govde">
              <a class="psatir__baslik" href="<?= e($duzenle) ?>"><?= e(duz($o['ad'])) ?></a>
              <span class="psatir__alt"><?= e($o['tur']) ?> · <?= e($o['girdi']['adres']) ?> · <?= $odak !== '' ? 'Odak: ' . e($odak) : 'Odak kelime yok' ?></span>
            </span>
            <span class="psatir__aksiyon">
              <a class="pbtn pbtn--ikincil pbtn--kucuk" href="<?= e($duzenle) ?>"><?= ikon_html('fi-edit') ?><span>SEO’yu düzenle</span></a>
              <?php if (!str_contains($o['tur'], 'taslak')): ?>
                <a class="pbtn pbtn--metin pbtn--kucuk" href="<?= e(url($o['girdi']['adres'], 'tr')) ?>" target="_blank" rel="noopener" aria-label="Sitede görüntüle"><?= ikon_html('fi-eye') ?></a>
              <?php endif; ?>
            </span>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

<?php
/* ── Bulunamayan adresler ──────────────────────────────────────────────── */
elseif ($sekme === 'not-found'): ?>
    <p class="pf__ipucu pgecmis__not">Sitede açılmayan (404) adreslere gelen ziyaretler burada sayılır: eski bir bağlantı, yanlış yazılmış adres ya da kaldırılmış bir sayfa.
      Sık gelen bir adresi <strong>Yönlendir</strong> ile doğru sayfaya bağlayın; yönlendirilen adres listeden kendiliğinden düşer. Ziyaretçi bilgisi tutulmaz.</p>
    <?php if ($bulunamayan === []): ?>
      <?php panel_parca('bos', ['bosIkon' => 'fi-check', 'bosBaslik' => 'Bulunamayan adres yok',
                                'bosMetin' => 'Sitede açılmayan bir adrese gelen olursa burada kaç kez ve en son ne zaman geldiğiyle listelenir.']); ?>
    <?php else: ?>
      <div class="psatirlar">
        <?php foreach ($bulunamayan as $yol => $b): $yol = (string) $yol; ?>
          <div class="psatir">
            <span class="psatir__govde">
              <span class="psatir__baslik pyon__yol"><?= e($yol) ?></span>
              <span class="psatir__alt"><?= (int) $b['sayi'] ?> kez · son: <?= e(goreli_zaman((int) $b['son'])) ?><?= ($b['kaynak'] ?? '') !== '' ? ' · gelinen yer: ' . e((string) $b['kaynak']) : '' ?></span>
            </span>
            <span class="psatir__aksiyon">
              <a class="pbtn pbtn--ikincil pbtn--kucuk" href="<?= e(panel_url('seo') . '?section=redirects&source=' . rawurlencode($yol)) ?>"><?= ikon_html('fi-arrow-small-right') ?><span>Yönlendir</span></a>
              <form method="post">
                <input type="hidden" name="jeton" value="<?= e(oturum_jeton()) ?>">
                <input type="hidden" name="yol" value="<?= e($yol) ?>">
                <button type="submit" class="pbtn pbtn--metin pbtn--kucuk">Yok say</button>
              </form>
            </span>
          </div>
        <?php endforeach; ?>
      </div>
      <form method="post" class="pduzen__alt" style="margin-top: var(--p-sp-4)">
        <input type="hidden" name="jeton" value="<?= e(oturum_jeton()) ?>">
        <input type="hidden" name="islem" value="temizle">
        <button type="submit" class="pbtn pbtn--metin pbtn--kucuk" data-iki-asamali="Tüm liste silinsin mi? Tekrar tıklayın">Listeyi temizle</button>
      </form>
    <?php endif; ?>

<?php
/* ── Yönlendirmeler ────────────────────────────────────────────────────── */
else:
    $yonler = yonlendirmeler();
    ?>
    <?php if ($hata !== null): ?>
      <div class="phatalar" role="alert"><strong>Eklenmedi:</strong> <?= e($hata) ?></div>
    <?php endif; ?>

    <section class="pkart">
      <header class="pkart__bas">
        <h2 class="pkart__baslik">Yeni yönlendirme</h2>
        <p class="pkart__nerede"><span>Adresi değişen ya da kaldırılan bir sayfaya gelen ziyaretçiyi ve Google’ı yeni adrese gönderir. Hizmet adresi değiştiğinde buraya kendiliğinden eklenir.</span></p>
      </header>
      <form method="post" class="pkart__govde pyon-form">
        <input type="hidden" name="jeton" value="<?= e(oturum_jeton()) ?>">
        <input type="hidden" name="islem" value="ekle">
        <div class="pf">
          <label class="pf__etiket" for="yon-kaynak">Eski adres</label>
          <input class="pf__girdi" id="yon-kaynak" name="kaynak" required placeholder="/eski-sayfa" value="<?= e($hata !== null ? (string) ($_POST['kaynak'] ?? '') : (string) ($_GET['source'] ?? '')) ?>" spellcheck="false" autocomplete="off">
        </div>
        <div class="pf">
          <label class="pf__etiket" for="yon-hedef">Yeni adres</label>
          <input class="pf__girdi" id="yon-hedef" name="hedef" required placeholder="/yeni-sayfa" value="<?= e($hata !== null ? (string) ($_POST['hedef'] ?? '') : '') ?>" spellcheck="false" autocomplete="off"<?= isset($_GET['source']) ? ' autofocus' : '' ?>>
        </div>
        <div class="pf">
          <label class="pf__etiket" for="yon-tip">Tür</label>
          <select class="pf__girdi" id="yon-tip" name="tip">
            <option value="301">Kalıcı (301)</option>
            <option value="302"<?= $hata !== null && ($_POST['tip'] ?? '') === '302' ? ' selected' : '' ?>>Geçici (302)</option>
          </select>
        </div>
        <button type="submit" class="pbtn pbtn--birincil"><?= ikon_html('fi-plus') ?><span>Ekle</span></button>
        <p class="pf__ipucu pyon-form__not">Sitenin adresini yazmanız gerekmez: <strong>/eski-sayfa</strong> yeterli. Kalıcı (301) Google’a sayfanın taşındığını söyler; geçiciyi yalnız kısa süreli durumlarda kullanın.</p>
      </form>
    </section>

    <section class="pkart">
      <header class="pkart__bas">
        <h2 class="pkart__baslik">Yönlendirmeler</h2>
        <p class="pkart__nerede"><span><?= count($yonler) ?> kural. Eski adres açıldığında ziyaretçi hemen yeni adrese gider.</span></p>
      </header>
      <?php if ($yonler === []): ?>
        <div class="pkart__govde"><p class="pf__ipucu">Henüz yönlendirme yok.</p></div>
      <?php else: ?>
        <div>
          <?php foreach (array_reverse($yonler) as $y): ?>
            <div class="psatir">
              <span class="psatir__govde">
                <span class="psatir__baslik pyon__yol"><?= e($y['kaynak']) ?><span class="pyon__ok" aria-label="yönlendiriyor"><?= ikon_html('fi-arrow-small-right') ?></span><?= e($y['hedef']) ?></span>
                <span class="psatir__alt"><?= (int) $y['tip'] === 302 ? 'Geçici (302)' : 'Kalıcı (301)' ?><?= !empty($y['not']) ? ' · ' . e($y['not']) : '' ?><?= !empty($y['tarih']) ? ' · ' . e(tr_date((string) $y['tarih'])) : '' ?></span>
              </span>
              <span class="psatir__aksiyon">
                <a class="pbtn pbtn--metin pbtn--kucuk" href="<?= e(BASE_PATH . $y['kaynak']) ?>" target="_blank" rel="noopener"><?= ikon_html('fi-arrow-up-right-from-square') ?><span>Dene</span></a>
                <form method="post">
                  <input type="hidden" name="jeton" value="<?= e(oturum_jeton()) ?>">
                  <input type="hidden" name="islem" value="sil">
                  <input type="hidden" name="kaynak" value="<?= e($y['kaynak']) ?>">
                  <button type="submit" class="pbtn-ikon pbtn-ikon--tehlike" aria-label="Kaldır" title="Kaldır" data-iki-asamali="Kaldırmak için tekrar tıklayın"><?= ikon_html('fi-trash') ?></button>
                </form>
              </span>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
<?php endif; ?>
