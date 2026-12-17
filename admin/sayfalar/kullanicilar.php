<?php
declare(strict_types=1);

/**
 * Site Ayarları › Kullanıcılar — panele giriş yapabilen hesaplar (admin/cekirdek/kullanicilar.php).
 * Hesap silinmez, pasifleştirilir. Kendi hesabınızı pasifleştiremezsiniz; en az bir aktif hesap
 * kalır. Şifre değişince ya da "Oturumları kapat" denince o hesabın açık oturumları düşer.
 */
$ben    = oturum_kullanici() ?? [];
$benAdi = (string) ($ben['kullanici'] ?? '');
$geri   = panel_url('settings') . '?section=users';
$hata   = null;
$yeni   = ['ad' => '', 'kullanici' => '', 'eposta' => '', 'aktif' => true];
$acikId = '';
$metin  = static fn(string $ad): string => trim(strip_tags((string) ($_POST[$ad] ?? '')));

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!oturum_jeton_gecerli($_POST['jeton'] ?? null)) {
        bildirim('olumsuz', 'Oturum süreniz dolduğu için işlem yapılmadı; lütfen tekrar deneyin.');
        panel_yonlendir($geri);
    }
    $liste   = kullanicilar();
    $islem   = (string) ($_POST['islem'] ?? '');
    $benSira = kullanici_sirasi($liste, $benAdi);
    $i       = null;
    foreach ($liste as $n => $k) {
        if ($k['id'] === (string) ($_POST['id'] ?? '')) {
            $i = $n;
        }
    }
    try {
        if (!yonetici_mi() && $islem !== 'sifre') {   // editör yalnız kendi şifresini değiştirir
            throw new RuntimeException('Bu işlem yalnız yönetici hesabıyla yapılabilir.');
        }
        $rol = isset(KULLANICI_ROLLERI[$_POST['rol'] ?? '']) ? (string) $_POST['rol'] : 'editor';
        if ($islem === 'ekle') {
            $yeni = ['ad' => $metin('ad'), 'kullanici' => $metin('kullanici'), 'eposta' => $metin('eposta'), 'aktif' => !empty($_POST['aktif'])];
            kullanici_bilgi_denetle($yeni['ad'], $yeni['eposta']);
            if (!preg_match('/^[A-Za-z0-9._-]{3,32}$/', $yeni['kullanici'])) {
                throw new RuntimeException('Kullanıcı adı 3–32 karakter olmalı; yalnız harf, rakam, nokta, tire ve alt çizgi.');
            }
            if (kullanici_sirasi($liste, $yeni['kullanici']) !== null) {
                throw new RuntimeException('Bu kullanıcı adı zaten kullanılıyor.');
            }
            $sifre = (string) ($_POST['sifre'] ?? '');
            if (($e = kullanici_sifre_hatasi($sifre)) !== null) {
                throw new RuntimeException($e);
            }
            $liste[] = $yeni + ['id' => 'k' . bin2hex(random_bytes(6)), 'hash' => password_hash($sifre, PASSWORD_DEFAULT), 'son_giris' => 0, 'surum' => 1, 'rol' => $rol];
            kullanicilari_yaz($liste);
            bildirim('olumlu', $yeni['ad'] . ' eklendi. ' . ($yeni['aktif'] ? '“' . $yeni['kullanici'] . '” kullanıcı adıyla giriş yapabilir.' : 'Hesap pasif olduğu için giriş yapamaz.'));
            panel_yonlendir($geri);
        }

        if (in_array($islem, ['duzenle', 'oturum_kapat'], true) && $i === null) {
            throw new RuntimeException('Hesap bulunamadı; sayfayı yenileyin.');
        }

        if ($islem === 'duzenle') {
            $acikId  = (string) $liste[$i]['id'];
            $kendisi = $i === $benSira;
            $ad      = $metin('ad');
            $eposta  = $metin('eposta');
            kullanici_bilgi_denetle($ad, $eposta);
            $aktif = $kendisi || !empty($_POST['aktif']);
            $digerAktif = count(array_filter($liste, static fn(array $k): bool => !empty($k['aktif']) && $k['id'] !== $liste[$i]['id']));
            if (!$aktif && $digerAktif === 0) {
                throw new RuntimeException('En az bir aktif hesap kalmalı.');
            }
            if ($kendisi) {
                $rol = kullanici_rolu($liste[$i]);   // kendi rolünü düşüremez
            }
            $digerYonetici = count(array_filter($liste, static fn(array $k): bool => !empty($k['aktif']) && kullanici_rolu($k) === 'yonetici' && $k['id'] !== $liste[$i]['id']));
            if (($rol !== 'yonetici' || !$aktif) && $digerYonetici === 0) {
                throw new RuntimeException('En az bir aktif yönetici hesabı kalmalı.');
            }
            $sifre = (string) ($_POST['sifre'] ?? '');
            $dus   = (!$aktif && !empty($liste[$i]['aktif'])) || $rol !== kullanici_rolu($liste[$i]);
            if ($sifre !== '') {
                if (($e = kullanici_sifre_hatasi($sifre)) !== null) {
                    throw new RuntimeException($e);
                }
                $liste[$i]['hash'] = password_hash($sifre, PASSWORD_DEFAULT);
                $dus = true;
            }
            $liste[$i]['ad']     = $ad;
            $liste[$i]['eposta'] = $eposta;
            $liste[$i]['aktif']  = $aktif;
            $liste[$i]['rol']    = $rol;
            if ($dus) {
                $liste[$i]['surum'] = (int) ($liste[$i]['surum'] ?? 1) + 1;
            }
            kullanicilari_yaz($liste);
            if ($kendisi) {
                $_SESSION['panel_kullanici']['ad']    = $ad;
                $_SESSION['panel_kullanici']['surum'] = (int) $liste[$i]['surum'];
            }
            bildirim('olumlu', $ad . ' kaydedildi.' . ($sifre !== '' ? ' Şifre değişti; hesabın diğer açık oturumları kapatıldı.' : ''));
            panel_yonlendir($geri);
        }

        if ($islem === 'oturum_kapat') {
            $liste[$i]['surum'] = (int) ($liste[$i]['surum'] ?? 1) + 1;
            kullanicilari_yaz($liste);
            if ($i === $benSira) {
                $_SESSION['panel_kullanici']['surum'] = (int) $liste[$i]['surum'];   // bu oturum açık kalır
                bildirim('olumlu', 'Diğer cihazlardaki oturumlarınız kapatıldı; bu oturum açık kaldı.');
            } else {
                bildirim('olumlu', $liste[$i]['ad'] . ' hesabının açık oturumları kapatıldı.');
            }
            panel_yonlendir($geri);
        }

        if ($islem === 'sifre') {
            if ($benSira === null) {
                throw new RuntimeException('Hesabınız bulunamadı; çıkış yapıp yeniden girin.');
            }
            if (($kalan = panel_kilit_kalan()) > 0) {
                throw new RuntimeException('Çok fazla hatalı deneme yapıldı. ' . ceil($kalan / 60) . ' dakika sonra tekrar deneyin.');
            }
            if (!password_verify((string) ($_POST['mevcut'] ?? ''), (string) $liste[$benSira]['hash'])) {
                panel_kilit_arttir();
                throw new RuntimeException('Mevcut şifre hatalı.');
            }
            $sifre = (string) ($_POST['yeni'] ?? '');
            if (($e = kullanici_sifre_hatasi($sifre)) !== null) {
                throw new RuntimeException($e);
            }
            if ($sifre !== (string) ($_POST['tekrar'] ?? '')) {
                throw new RuntimeException('Yeni şifre ile tekrarı aynı değil.');
            }
            $liste[$benSira]['hash']  = password_hash($sifre, PASSWORD_DEFAULT);
            $liste[$benSira]['surum'] = (int) ($liste[$benSira]['surum'] ?? 1) + 1;
            kullanicilari_yaz($liste);
            $_SESSION['panel_kullanici']['surum'] = (int) $liste[$benSira]['surum'];
            panel_kilit_sifirla();
            bildirim('olumlu', 'Şifreniz değişti; diğer cihazlardaki oturumlarınız kapatıldı.');
            panel_yonlendir($geri);
        }
    } catch (RuntimeException $h) {
        $hata = $h->getMessage();
    }
}

$pAlt    = 'Panele giriş yapabilen hesaplar.';
$liste   = kullanicilar();
$benSira = kullanici_sirasi($liste, $benAdi);

$alan = static function (string $ad, string $id, string $etiket, string $deger = '', string $tip = 'text', string $ipucu = '', string $oto = 'off'): void {
    echo '<div class="pf"><label class="pf__etiket" for="' . e($id) . '">' . e($etiket) . '</label>'
        . '<input class="pf__girdi" type="' . e($tip) . '" id="' . e($id) . '" name="' . e($ad) . '" value="' . e($deger) . '" autocomplete="' . e($oto) . '" spellcheck="false">'
        . ($ipucu !== '' ? '<p class="pf__ipucu">' . e($ipucu) . '</p>' : '') . '</div>';
};
$onay = static function (string $etiket, bool $secili, bool $kilitli = false): void {
    echo '<label class="ponay"><input type="checkbox" name="aktif" value="1"' . ($secili ? ' checked' : '') . ($kilitli ? ' disabled' : '') . '>'
        . '<span class="ponay__kutu" aria-hidden="true">' . ikon_html('fi-check') . '</span><span>' . e($etiket) . '</span></label>';
};
$jeton = '<input type="hidden" name="jeton" value="' . e(oturum_jeton()) . '">';
$rolSec = static function (string $id, string $secili, bool $kilitli = false): void {
    echo '<div class="pf"><label class="pf__etiket" for="' . e($id) . '">Rol</label><select class="pf__girdi" id="' . e($id) . '" name="rol"' . ($kilitli ? ' disabled' : '') . '>';
    foreach (KULLANICI_ROLLERI as $k => $ad) {
        echo '<option value="' . $k . '"' . ($k === $secili ? ' selected' : '') . '>' . e($ad) . '</option>';
    }
    echo '</select><p class="pf__ipucu">' . ($kilitli ? 'Kendi rolünüzü değiştiremezsiniz.' : 'Editör içerik düzenler; silme, site ayarları ve hesaplar kapalıdır.') . '</p></div>';
};
$yonetici = yonetici_mi();
?>
<div class="pduzen">
  <div class="pduzen__icerik">
    <?php if ($hata !== null): ?>
      <div class="phatalar" role="alert"><strong>Kaydedilmedi:</strong> <?= e($hata) ?></div>
    <?php endif; ?>
    <?php if ($yonetici): ?>
    <section class="pkart">
      <?php kutu_basligi('pkart', 'Panel hesapları', 'Birden fazla kişi kullanacaksa şifre paylaşmak yerine herkese ayrı hesap açın. Hesap silinmez; pasif hesap giriş yapamaz.', 'fi-users'); ?>
      <div class="pkul">
        <div class="pkul__bas" aria-hidden="true"><span>Kullanıcı</span><span>Son giriş</span><span>Durum</span><span></span></div>
        <?php foreach ($liste as $n => $k):
            $kendisi = $n === $benSira;
            $id      = (string) $k['id'];
            ?>
          <details class="pkul__oge"<?= $acikId === $id ? ' open' : '' ?>>
            <summary class="pkul__satir">
              <span><strong><?= e((string) $k['ad']) ?><?= $kendisi ? ' (siz)' : '' ?></strong><small><?= e((string) $k['kullanici']) ?><?= ($k['eposta'] ?? '') !== '' ? ' · ' . e((string) $k['eposta']) : '' ?></small></span>
              <span><?= !empty($k['son_giris']) ? e(goreli_zaman((int) $k['son_giris'])) : 'Henüz giriş yok' ?><small><?= e(KULLANICI_ROLLERI[kullanici_rolu($k)]) ?></small></span>
              <span><span class="prozet<?= !empty($k['aktif']) ? ' prozet--ok' : '' ?>"><?= !empty($k['aktif']) ? 'Aktif' : 'Pasif' ?></span></span>
              <span class="pbtn pbtn--ikincil pbtn--kucuk">Düzenle</span>
            </summary>
            <div class="pkul__govde">
              <form method="post" class="pkul__form">
                <?= $jeton ?>
                <input type="hidden" name="islem" value="duzenle">
                <input type="hidden" name="id" value="<?= e($id) ?>">
                <?php $alan('ad', "k-$id-ad", 'Ad Soyad', (string) $k['ad'], 'text', '', 'name'); ?>
                <?php $alan('eposta', "k-$id-eposta", 'E-posta', (string) ($k['eposta'] ?? ''), 'email', '“Şifremi unuttum” bağlantısı bu adrese gönderilir.', 'email'); ?>
                <?php $rolSec("k-$id-rol", kullanici_rolu($k), $kendisi); ?>
                <?php $alan('sifre', "k-$id-sifre", 'Yeni şifre', '', 'password', 'Değiştirmeyecekseniz boş bırakın. En az 10 karakter, bir harf ve bir rakam.', 'new-password'); ?>
                <?php $onay('Hesap aktif (giriş yapabilir)', !empty($k['aktif']), $kendisi); ?>
                <?php if ($kendisi): ?><p class="pf__ipucu">Kendi hesabınızı pasifleştiremezsiniz.</p><?php endif; ?>
                <div class="pkul__butonlar"><button type="submit" class="pbtn pbtn--birincil pbtn--kucuk">Kaydet</button></div>
              </form>
              <form method="post" class="pkul__oturum">
                <?= $jeton ?>
                <input type="hidden" name="islem" value="oturum_kapat">
                <input type="hidden" name="id" value="<?= e($id) ?>">
                <button type="submit" class="pbtn pbtn--ikincil pbtn--kucuk" data-iki-asamali="Emin misiniz? Tekrar tıklayın"><span><?= $kendisi ? 'Diğer oturumlarımı kapat' : 'Oturumları kapat' ?></span></button>
                <p class="pf__ipucu"><?= $kendisi ? 'Başka cihazlarda açık kalan oturumlarınız kapanır; bu oturum açık kalır.' : 'Bu hesabın açık oturumları kapanır; yeniden giriş yapması gerekir.' ?></p>
              </form>
            </div>
          </details>
        <?php endforeach; ?>
      </div>
    </section>
    <?php else: ?>
      <div class="pnot"><?= ikon_html('fi-info') ?><p>Hesapları yönetici açar ve düzenler. Buradan yalnız kendi şifrenizi değiştirebilirsiniz.</p></div>
    <?php endif; ?>
  </div>

  <aside class="pduzen__yan">
    <?php if ($yonetici): ?>
    <section class="pyan-kutu">
      <?php kutu_basligi('pyan-kutu', 'Yeni kullanıcı', '', 'fi-plus'); ?>
      <form method="post" class="pyan-kutu__govde pkul__form">
        <?= $jeton ?>
        <input type="hidden" name="islem" value="ekle">
        <?php $alan('ad', 'y-ad', 'Ad Soyad', $yeni['ad'], 'text', '', 'off'); ?>
        <?php $alan('kullanici', 'y-kullanici', 'Kullanıcı adı', $yeni['kullanici'], 'text', 'Girişte kullanılır. Harf, rakam, nokta ve tire.', 'off'); ?>
        <?php $alan('eposta', 'y-eposta', 'E-posta', $yeni['eposta'], 'email', '“Şifremi unuttum” bağlantısı bu adrese gönderilir.', 'off'); ?>
        <?php $alan('sifre', 'y-sifre', 'Şifre', '', 'password', 'En az 10 karakter, bir harf ve bir rakam.', 'new-password'); ?>
        <?php $rolSec('y-rol', 'editor'); ?>
        <?php $onay('Hesap aktif (giriş yapabilir)', $yeni['aktif']); ?>
        <button type="submit" class="pbtn pbtn--birincil pbtn--tam">Kullanıcı oluştur</button>
      </form>
    </section>
    <?php endif; ?>
    <?php if ($benSira !== null): ?>
      <section class="pyan-kutu">
        <?php kutu_basligi('pyan-kutu', 'Kendi şifreniz', '', 'fi-lock'); ?>
        <form method="post" class="pyan-kutu__govde pkul__form">
          <?= $jeton ?>
          <input type="hidden" name="islem" value="sifre">
          <?php $alan('mevcut', 's-mevcut', 'Mevcut şifre', '', 'password', '', 'current-password'); ?>
          <?php $alan('yeni', 's-yeni', 'Yeni şifre', '', 'password', 'En az 10 karakter, bir harf ve bir rakam.', 'new-password'); ?>
          <?php $alan('tekrar', 's-tekrar', 'Yeni şifre (tekrar)', '', 'password', '', 'new-password'); ?>
          <button type="submit" class="pbtn pbtn--ikincil pbtn--tam">Şifreyi değiştir</button>
          <p class="pf__ipucu">Şifreniz değişince diğer cihazlardaki oturumlarınız kapanır.</p>
        </form>
      </section>
    <?php endif; ?>
  </aside>
</div>
