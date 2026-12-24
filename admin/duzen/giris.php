<?php
declare(strict_types=1);

/**
 * Panel giriş ekranı — iki bölmeli.
 *
 * Sol bölme fotoğraf değil, markanın kendi kompozisyonu: koyu zemin,
 * beyaz logo, ince turuncu kural ve slogan. Dekoratif efekt (glow, grain,
 * animasyon) yok — hiyerarşi tipografi ve boşlukla kuruluyor.
 * 900px altında sol bölme kalkıyor, yerine kartın üstünde küçük logo beliriyor.
 *
 * @var string|null $hata  Gösterilecek hata (yanlış giriş, süresi dolmuş oturum)
 * @var string      $mod   giris | sifre-iste | sifre-gonderildi | sifre-yeni | sifre-gecersiz (cekirdek/sifre.php) | kurulum (cekirdek/kurulum.php)
 */
$mod   = $mod ?? 'giris';
$bilgi = $bilgi ?? null;
if ($mod === 'giris' && isset($_SESSION['giris_bilgi'])) {   // şifre yenilendikten sonra tek seferlik
    $bilgi = (string) $_SESSION['giris_bilgi'];
    unset($_SESSION['giris_bilgi']);
}
$basliklar = [
    'giris'            => ['Hoş Geldiniz', pcfg('baslik') . ' paneline giriş yapın.'],
    'sifre-iste'       => ['Şifremi unuttum', 'Kullanıcı adınızı ya da hesabınıza kayıtlı e-postayı yazın; şifre sıfırlama bağlantısı gönderelim.'],
    'sifre-gonderildi' => ['E-postanızı kontrol edin', ''],
    'sifre-yeni'       => ['Yeni şifre belirleyin', 'En az 10 karakter; en az bir harf ve bir rakam.'],
    'kurulum'          => ['Panel şifrenizi belirleyin', 'Şifre belirlenmeden panele giriş yapılamaz. En az 10 karakter; en az bir harf ve bir rakam.'],
    'sifre-gecersiz'   => ['Bağlantı geçersiz', 'Bu bağlantının süresi dolmuş ya da daha önce kullanılmış. Yeni bir bağlantı isteyin.'],
];
$site  = Content::load('site');
$marka = ['name' => 'Kırmaksan'];
$hatirlanan = hatirlanan_kullanici();
?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($basliklar[$mod][0]) ?> — <?= e(pcfg('baslik')) ?> | <?= e($marka['name']) ?></title>
<link rel="icon" href="<?= e(asset('favicon.ico')) ?>" sizes="any">
<link rel="apple-touch-icon" href="<?= e(asset('assets/img/brand/apple-touch-icon.png')) ?>">
<link rel="preload" as="font" type="font/woff2" href="<?= e(asset('assets/fonts/manrope-latin.woff2')) ?>" crossorigin>
<link rel="stylesheet" href="<?= e(asset('assets/css/panel.css')) ?>">
</head>
<body class="pgiris-govde">

<div class="pgiris">

  <!-- Sol: marka kompozisyonu -->
  <aside class="pgiris__marka" aria-hidden="true">
    <div class="pgiris__cizgiler"></div>
    <div class="pgiris__marka-ic">
      <img class="pgiris__logo" src="<?= e(asset('assets/logo/kirmaksan-acik.png')) ?>" alt="Kırmaksan" width="188" height="91">
      <span class="pgiris__kural"></span>
      <p class="pgiris__slogan"><?= e((string) (Content::load('site')['slogan'] ?? '')) ?></p>
    </div>
    <p class="pgiris__konum"><?= e((string) (Content::load('site')['fabrika'] ?? '')) ?></p>
  </aside>

  <!-- Sağ: giriş formu -->
  <main class="pgiris__panel" id="main">
    <div class="pgiris__panel-ic">
      <img class="pgiris__logo-kucuk" src="<?= e(asset('assets/logo/kirmaksan.png')) ?>" alt="Kırmaksan" width="188" height="91">

      <div class="pgiris__kart">
        <header class="pgiris__kart-bas">
          <h1><?= e($basliklar[$mod][0]) ?></h1>
          <?php if ($basliklar[$mod][1] !== ''): ?><p><?= e($basliklar[$mod][1]) ?></p><?php endif; ?>
        </header>

        <?php if ($bilgi !== null): ?>
          <p class="pgiris__hata pgiris__bilgi" role="status">
            <?php partial('ikon', ['ad' => 'fi-check']); ?>
            <span><?= e($bilgi) ?></span>
          </p>
        <?php endif; ?>

        <?php if ($hata !== null): ?>
          <p class="pgiris__hata" role="alert">
            <?php partial('ikon', ['ad' => 'fi-triangle-warning']); ?>
            <span><?= e($hata) ?></span>
          </p>
        <?php endif; ?>

        <?php if ($mod === 'sifre-iste'): ?>
          <form class="pgiris__form" method="post" action="<?= e(panel_url('password')) ?>" novalidate data-giris-form>
            <input type="hidden" name="jeton" value="<?= e(oturum_jeton()) ?>">
            <div class="palan">
              <input class="palan__girdi" type="text" id="kullanici" name="kullanici" required autocomplete="username"
                     spellcheck="false" autocapitalize="none" placeholder=" " autofocus>
              <label class="palan__etiket" for="kullanici">E-posta veya kullanıcı adı</label>
            </div>
            <button type="submit" class="pgiris__buton" data-bekle="Gönderiliyor…">Bağlantı gönder</button>
          </form>
        <?php elseif ($mod === 'sifre-yeni'): ?>
          <form class="pgiris__form" method="post" action="<?= e(panel_url('password')) ?>" novalidate data-giris-form>
            <input type="hidden" name="jeton" value="<?= e(oturum_jeton()) ?>">
            <input type="hidden" name="t" value="<?= e($jeton) ?>">
            <div class="palan palan--sifre">
              <input class="palan__girdi" type="password" id="sifre" name="yeni" required autocomplete="new-password" placeholder=" " autofocus>
              <label class="palan__etiket" for="sifre">Yeni şifre</label>
              <button type="button" class="palan__goster" data-sifre-goster aria-controls="sifre" aria-pressed="false">Göster</button>
            </div>
            <div class="palan">
              <input class="palan__girdi" type="password" id="tekrar" name="tekrar" required autocomplete="new-password" placeholder=" ">
              <label class="palan__etiket" for="tekrar">Yeni şifre (tekrar)</label>
            </div>
            <button type="submit" class="pgiris__buton" data-bekle="Kaydediliyor…">Şifreyi kaydet</button>
          </form>
        <?php elseif ($mod === 'kurulum'): ?>
          <form class="pgiris__form" method="post" novalidate data-giris-form>
            <input type="hidden" name="jeton" value="<?= e(oturum_jeton()) ?>">
            <div class="palan">
              <input class="palan__girdi" type="text" id="kullanici" name="kullanici" value="<?= e($hesapAdi) ?>" readonly
                     autocomplete="username" placeholder=" ">
              <label class="palan__etiket" for="kullanici">Kullanıcı adı</label>
            </div>
            <div class="palan palan--sifre">
              <input class="palan__girdi" type="password" id="sifre" name="yeni" required autocomplete="new-password" placeholder=" " autofocus>
              <label class="palan__etiket" for="sifre">Şifre</label>
              <button type="button" class="palan__goster" data-sifre-goster aria-controls="sifre" aria-pressed="false">Göster</button>
            </div>
            <div class="palan">
              <input class="palan__girdi" type="password" id="tekrar" name="tekrar" required autocomplete="new-password" placeholder=" ">
              <label class="palan__etiket" for="tekrar">Şifre (tekrar)</label>
            </div>
            <?php /* Yayındaki sitede ilk şifreyi yalnız sunucuya erişen kişi koyabilsin: anahtar storage/ içinde, web'den kapalı. */ ?>
            <div class="palan">
              <input class="palan__girdi" type="text" id="anahtar" name="anahtar" required autocomplete="off" spellcheck="false" autocapitalize="none" placeholder=" ">
              <label class="palan__etiket" for="anahtar">Kurulum anahtarı</label>
            </div>
            <p class="pgiris__alt-bag">Anahtar sunucuda: <code>storage/panel-kurulum-anahtari.txt</code> (cPanel › Dosya Yöneticisi). Şifre kaydedilince dosya silinir.</p>
            <button type="submit" class="pgiris__buton" data-bekle="Kaydediliyor…">Kaydet</button>
          </form>
        <?php elseif ($mod !== 'giris'): ?>
          <p class="pgiris__alt-bag"><a href="<?= e(panel_url('password')) ?>">Yeni bağlantı iste</a></p>
        <?php else: ?>
        <?php /* novalidate: zorunlu alan uyarısını tarayıcının baloncuğu değil
                 kendi sade satırımız veriyor (bkz. panel.js). */ ?>
        <form class="pgiris__form" method="post" novalidate data-giris-form>
          <input type="hidden" name="jeton" value="<?= e(oturum_jeton()) ?>">

          <?php /* Hatırlanan ad doluysa odak şifreye geçiyor: kullanıcı adı
                   zaten yazılı, imleci oraya koymak fazladan bir tuş. */ ?>
          <div class="palan">
            <input class="palan__girdi" type="text" id="kullanici" name="kullanici"<?= panel_yerel() ? '' : ' required' ?>
                   autocomplete="username" spellcheck="false" autocapitalize="none"
                   value="<?= e($hatirlanan) ?>" placeholder=" "
                   <?= $hatirlanan === '' ? 'autofocus' : '' ?>>
            <label class="palan__etiket" for="kullanici">E-posta veya kullanıcı adı</label>
          </div>

          <div class="palan palan--sifre">
            <input class="palan__girdi" type="password" id="sifre" name="sifre"<?= panel_yerel() ? '' : ' required' ?>
                   autocomplete="current-password" placeholder=" "
                   <?= $hatirlanan !== '' ? 'autofocus' : '' ?>>
            <label class="palan__etiket" for="sifre">Şifre</label>
            <button type="button" class="palan__goster" data-sifre-goster
                    aria-controls="sifre" aria-pressed="false">Göster</button>
          </div>

          <?php /* İşaretliyken YALNIZCA kullanıcı adı 30 gün hatırlanıyor.
                   Parola hiçbir yere yazılmıyor. */ ?>
          <label class="pgiris__hatirla">
            <input type="checkbox" name="hatirla" value="1" <?= $hatirlanan !== '' ? 'checked' : '' ?>>
            <span class="pgiris__kutu" aria-hidden="true"><?php partial('ikon', ['ad' => 'fi-check']); ?></span>
            <span>Beni Hatırla</span>
          </label>

          <button type="submit" class="pgiris__buton">Giriş Yap</button>
          <p class="pgiris__alt-bag"><a href="<?= e(panel_url('password')) ?>">Şifremi unuttum</a></p>
        </form>
        <?php endif; ?>
      </div>
      <?php if ($mod !== 'giris' && $mod !== 'kurulum'): ?>
        <a class="pgiris__geri" href="<?= e(panel_url()) ?>"><?php partial('ikon', ['ad' => 'fi-arrow-small-left']); ?> Girişe dön</a>
      <?php endif; ?>

      <a class="pgiris__geri" href="<?= e(url('/')) ?>">
        <?php partial('ikon', ['ad' => 'fi-arrow-small-left']); ?> Siteye Dön
      </a>
    </div>
  </main>

</div>

<script src="<?= e(asset('assets/js/panel.js')) ?>" defer></script>
</body>
</html>
