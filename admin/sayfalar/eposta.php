<?php
declare(strict_types=1);

/**
 * Site Ayarları › E-posta — "Şifremi unuttum" bağlantıları için SMTP gönderim ayarları
 * (app/eposta.php). Ayarlar storage/eposta.json'a yazılır (depo dışı; içerik dosyasına girmez).
 * Şifre alanı boş bırakılırsa kayıtlı şifre korunur; şifre ekrana hiç geri basılmaz.
 */
$geri  = panel_url('settings') . '?section=email';
$hata  = null;
$ayar  = eposta_ayarlari();
$metin = static fn(string $ad): string => trim(str_replace(["\r", "\n"], '', (string) ($_POST[$ad] ?? '')));

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!oturum_jeton_gecerli(is_string($_POST['jeton'] ?? null) ? $_POST['jeton'] : null)) {
        bildirim('olumsuz', 'Oturum süreniz dolduğu için işlem yapılmadı; lütfen tekrar deneyin.');
        panel_yonlendir($geri);
    }
    if (($_POST['islem'] ?? '') === 'test') {
        $alici = eposta_adresleri((string) $ayar['alicilar'])[0] ?? '';
        try {
            eposta_gonder([$alici], 'Test e-postası — ' . pcfg('baslik'),
                "Bu bir deneme e-postasıdır.\n\nPanelin e-posta ayarları çalışıyor: şifre sıfırlama bağlantıları bu yoldan gönderilecek.\n\n" . MK_ORIGIN);
            bildirim('olumlu', "Test e-postası $alici adresine gönderildi. Gelen kutunuzu (ve istenmeyen klasörünü) kontrol edin.");
        } catch (RuntimeException $h) {
            bildirim('olumsuz', 'Test e-postası gönderilemedi: ' . $h->getMessage());
        }
        panel_yonlendir($geri);
    }

    $yeni = [
        'acik'        => !empty($_POST['acik']),
        'sunucu'      => $metin('sunucu'),
        'port'        => (int) $metin('port'),
        'guvenlik'    => in_array($_POST['guvenlik'] ?? '', ['tls', 'ssl', 'yok'], true) ? (string) $_POST['guvenlik'] : 'tls',
        'kullanici'   => $metin('kullanici'),
        'sifre'       => (string) ($_POST['sifre'] ?? '') !== '' ? (string) $_POST['sifre'] : (string) $ayar['sifre'],
        'gonderen'    => $metin('gonderen'),
        'gonderen_ad' => mb_substr($metin('gonderen_ad'), 0, 80),
        'alicilar'    => implode(', ', eposta_adresleri($metin('alicilar'))),
    ];
    if (!empty($_POST['sifre_sil'])) {
        $yeni['sifre'] = '';
    }
    try {
        if ($yeni['sunucu'] !== '' && !preg_match('/^([a-z0-9-]+\.)*[a-z0-9-]+$/i', $yeni['sunucu'])) {   // alan adı, localhost ya da IP
            throw new RuntimeException('Sunucu adı geçerli değil (örn. smtp.yandex.com.tr).');
        }
        if ($yeni['port'] < 1 || $yeni['port'] > 65535) {
            throw new RuntimeException('Port 1–65535 arasında olmalı (genelde 587 ya da 465).');
        }
        if ($yeni['gonderen'] !== '' && !filter_var($yeni['gonderen'], FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Gönderen adresi geçerli bir e-posta olmalı.');
        }
        if ($metin('alicilar') !== '' && $yeni['alicilar'] === '') {
            throw new RuntimeException('Bildirim adreslerinden hiçbiri geçerli bir e-posta değil.');
        }
        if ($yeni['acik'] && !eposta_hazir($yeni)) {
            throw new RuntimeException('Gönderimi açmak için en az sunucu ve gönderen adresi yazılmalı.');
        }
        $json = json_encode($yeni, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json === false || @file_put_contents(EPOSTA_AYAR, $json . "\n", LOCK_EX) === false) {
            throw new RuntimeException('Ayarlar kaydedilemedi: storage/ klasörünün yazma izni olmalı.');
        }
        @chmod(EPOSTA_AYAR, 0600);   // SMTP şifresi: yalnız sunucu kullanıcısı okur
        bildirim('olumlu', $yeni === $ayar ? 'Değişiklik yapılmadığı için ayarlar olduğu gibi kaldı.'
            : 'E-posta ayarları kaydedildi.' . ($yeni['acik'] ? ' Çalıştığını görmek için “Test e-postası gönder”e basın.' : ' Gönderim kapalı.'));
        panel_yonlendir($geri);
    } catch (RuntimeException $h) {
        $hata = $h->getMessage();
        $ayar = ['sifre' => $ayar['sifre']] + $yeni;
    }
}

$durum = eposta_durum();
$hazir = eposta_hazir($ayar);
$pAlt  = '“Şifremi unuttum” bağlantıları bu hesaptan gönderilir.';
$alan  = static function (string $ad, string $etiket, string $deger, string $tip = 'text', string $ipucu = '', string $ek = ''): void {
    echo '<div class="pf' . (str_contains($ek, 'yarim') ? ' pf--yarim' : '') . '"><label class="pf__etiket" for="e-' . e($ad) . '">' . e($etiket) . '</label>'
        . '<input class="pf__girdi" type="' . e($tip) . '" id="e-' . e($ad) . '" name="' . e($ad) . '" value="' . e($deger) . '" autocomplete="off" spellcheck="false"'
        . (str_contains($ek, 'yer:') ? ' placeholder="' . e(substr($ek, strpos($ek, 'yer:') + 4)) . '"' : '') . '>'
        . ($ipucu !== '' ? '<p class="pf__ipucu">' . e($ipucu) . '</p>' : '') . '</div>';
};
?>
<?php if ($hata !== null): ?>
  <div class="phatalar" role="alert" tabindex="-1" data-hata-ozeti><strong>Kaydedilmedi:</strong> <?= e($hata) ?></div>
<?php endif; ?>

<section class="pkart">
  <?php kutu_basligi('pkart', 'Gönderim durumu', 'Son gönderimin sonucu. Bir hata olursa zil simgesindeki bekleyen işlere de düşer.', 'fi-envelope'); ?>
  <div class="pkart__govde">
    <dl class="pdurum">
      <div><dt>Gönderim</dt><dd><span class="prozet <?= $hazir ? 'prozet--ok' : 'prozet--yeni' ?>"><?= $hazir ? 'Açık' : (!empty($ayar['acik']) ? 'Eksik ayar' : 'Kapalı') ?></span></dd></div>
      <div><dt>Son başarılı gönderim</dt><dd><?= !empty($durum['son_basari']) ? e(goreli_zaman((int) $durum['son_basari']['zaman']) . ' · ' . $durum['son_basari']['not']) : 'Henüz yok' ?></dd></div>
      <?php if (($durum['son_sonuc'] ?? '') === 'hata'): ?>
        <div><dt>Son hata</dt><dd class="pdurum__hata"><?= e(goreli_zaman((int) $durum['son_hata']['zaman']) . ' · ' . $durum['son_hata']['not']) ?></dd></div>
      <?php endif; ?>
    </dl>
    <form method="post" class="pduzen__alt" style="justify-content: flex-start; margin-top: var(--p-sp-4)">
      <input type="hidden" name="jeton" value="<?= e(oturum_jeton()) ?>">
      <input type="hidden" name="islem" value="test">
      <button type="submit" class="pbtn pbtn--ikincil pbtn--kucuk"<?= $hazir ? '' : ' disabled' ?>><?= ikon_html('fi-envelope') ?><span>Test e-postası gönder</span></button>
      <span class="pf__ipucu"><?= $hazir ? 'İlk bildirim adresine (' . e(eposta_adresleri((string) $ayar['alicilar'])[0] ?? '—') . ') bir deneme e-postası gider.' : 'Ayarları kaydedip gönderimi açınca kullanılabilir.' ?></span>
    </form>
  </div>
</section>

<form method="post" class="pkart" autocomplete="off">
  <?php kutu_basligi('pkart', 'SMTP ayarları', 'E-posta sağlayıcınızın (Yandex, Gmail, hosting firması…) verdiği giden posta bilgileri.', 'fi-settings'); ?>
  <div class="pkart__govde pizgara">
    <input type="hidden" name="jeton" value="<?= e(oturum_jeton()) ?>">
    <label class="ponay"><input type="checkbox" name="acik" value="1"<?= !empty($ayar['acik']) ? ' checked' : '' ?>>
      <span class="ponay__kutu" aria-hidden="true"><?= ikon_html('fi-check') ?></span><span>E-posta gönderimi açık</span></label>
    <?php $alan('sunucu', 'SMTP sunucusu', (string) $ayar['sunucu'], 'text', '', 'yarim yer:smtp.alanadiniz.com'); ?>
    <div class="pf pf--yarim"><label class="pf__etiket" for="e-guvenlik">Güvenlik ve port</label>
      <div class="pepost__satir">
        <select class="pf__girdi" id="e-guvenlik" name="guvenlik">
          <?php foreach (['tls' => 'STARTTLS (genelde 587)', 'ssl' => 'SSL/TLS (genelde 465)', 'yok' => 'Yok (önerilmez)'] as $d => $ad): ?>
            <option value="<?= $d ?>"<?= $ayar['guvenlik'] === $d ? ' selected' : '' ?>><?= e($ad) ?></option>
          <?php endforeach; ?>
        </select>
        <input class="pf__girdi pepost__port" type="number" name="port" min="1" max="65535" value="<?= (int) $ayar['port'] ?>" aria-label="Port">
      </div>
    </div>
    <?php $alan('kullanici', 'Kullanıcı adı', (string) $ayar['kullanici'], 'text', 'Genelde e-posta adresinin tamamı.', 'yarim'); ?>
    <div class="pf pf--yarim"><label class="pf__etiket" for="e-sifre">Şifre</label>
      <input class="pf__girdi" type="password" id="e-sifre" name="sifre" value="" autocomplete="new-password"
             placeholder="<?= $ayar['sifre'] !== '' ? 'Kayıtlı — değiştirmek için yazın' : 'Uygulama şifresi' ?>">
      <p class="pf__ipucu">Gmail/Yandex’te hesabınızın “uygulama şifresi”ni kullanın. Kayıtlı şifre ekranda gösterilmez.</p>
      <?php if ($ayar['sifre'] !== ''): ?>
        <label class="ponay"><input type="checkbox" name="sifre_sil" value="1"><span class="ponay__kutu" aria-hidden="true"><?= ikon_html('fi-check') ?></span><span>Kayıtlı şifreyi sil</span></label>
      <?php endif; ?>
    </div>
    <?php $alan('gonderen', 'Gönderen adresi', (string) $ayar['gonderen'], 'email', 'E-postalar bu adresten gider; çoğu sağlayıcıda kullanıcı adıyla aynı olmalı.', 'yarim yer:bildirim@alanadiniz.com'); ?>
    <?php $alan('gonderen_ad', 'Gönderen adı', (string) $ayar['gonderen_ad'], 'text', '', 'yarim'); ?>
    <?php $alan('alicilar', 'Teklif bildirimlerinin gideceği adresler', (string) $ayar['alicilar'], 'text', 'Birden fazlaysa virgülle ayırın. Test e-postası ilk adrese gider.'); ?>
  </div>
  <div class="pkart__govde pduzen__alt" style="border-top: 1px solid var(--p-cizgi-yumusak)">
    <button type="submit" class="pbtn pbtn--birincil">Kaydet</button>
  </div>
</form>
