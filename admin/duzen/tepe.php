<?php
declare(strict_types=1);

/**
 * Üst çubuk — solda yol (Panel / Modül / Sayfa), sağda "Siteyi Gör", ayar araması ve bildirim zili.
 * Sayfanın başlığı ve açıklaması çubukta değil, içeriğin başında (kabuk.php › psayfa-bas).
 * Zil listesi Özet'teki "Aksiyon gerekli" ile aynı kaynaktan (aksiyon.php).
 *
 * @var array $pYol  [['ad' => …, 'url' => …|null], …]
 */
$aksiyonlar = panel_aksiyonlar();
$zilSayi    = panel_aksiyon_sayisi();
?>
<header class="ptepe">
  <button type="button" class="ptepe__menu" data-kenar-ac aria-label="Menüyü aç" aria-expanded="false">
    <?php partial('ikon', ['ad' => 'fi-menu-burger']); ?>
  </button>

  <nav class="ptepe__yol" aria-label="Bulunduğunuz yer">
    <?php foreach ($pYol as $i => $y): ?>
      <?php if ($i > 0): ?><span class="ptepe__ayrac" aria-hidden="true">/</span><?php endif; ?>
      <?php if (!empty($y['url'])): ?>
        <a href="<?= e($y['url']) ?>"><?= e($y['ad']) ?></a>
      <?php else: ?>
        <span aria-current="page"><?= e($y['ad']) ?></span>
      <?php endif; ?>
    <?php endforeach; ?>
  </nav>

  <div class="ptepe__arac">
    <a class="pbtn pbtn--ikincil pbtn--kucuk ptepe__site" href="<?= e(url('/')) ?>" target="_blank" rel="noopener" title="Siteyi yeni sekmede açar">
      <?php partial('ikon', ['ad' => 'fi-arrow-up-right-from-square']); ?><span>Siteyi Gör</span>
    </a>

    <?php /* Ayar ara: her ekranın bölüm ve alan adlarında arar, doğrudan o alana götürür.
             Dizin ilk odakta bir kez çekilir (admin/ara). "/" tuşu kutuya odaklar. */ ?>
    <div class="para" data-ara data-ara-url="<?= e(panel_url('search')) ?>">
      <span class="para__ikon" aria-hidden="true"><?php partial('ikon', ['ad' => 'fi-search']); ?></span>
      <input type="search" class="para__girdi" data-ara-girdi placeholder="Ayar veya içerik ara…"
             aria-label="Ayar veya içerik ara" autocomplete="off" spellcheck="false">
      <span class="para__kisayol" aria-hidden="true">/</span>
      <div class="para__sonuc" data-ara-sonuc hidden></div>
    </div>

    <a class="pzil__dugme ptepe__yardim" href="<?= e(panel_url('help')) ?>" aria-label="Yardım: panel kullanım kılavuzu" title="Yardım">
      <?php partial('ikon', ['ad' => 'fi-interrogation']); ?>
    </a>

    <div class="pzil" data-zil>
      <button type="button" class="pzil__dugme" data-zil-dugme aria-expanded="false" aria-haspopup="true"
              aria-label="Bekleyen işler<?= $zilSayi > 0 ? ': ' . $zilSayi : '' ?>">
        <?php partial('ikon', ['ad' => 'fi-bell']); ?>
        <?php if ($zilSayi > 0): ?><span class="pzil__sayi tabular"><?= $zilSayi > 99 ? '99+' : $zilSayi ?></span><?php endif; ?>
      </button>
      <div class="pzil__kutu" data-zil-kutu hidden>
        <p class="pzil__baslik">Bekleyen işler</p>
        <?php if ($aksiyonlar === []): ?>
          <p class="pzil__bos"><?php partial('ikon', ['ad' => 'fi-check']); ?>Bekleyen iş yok, her şey yolunda.</p>
        <?php else: ?>
          <div class="pzil__liste"><?php foreach ($aksiyonlar as $a) { aksiyon_satiri_ciz($a); } ?></div>
        <?php endif; ?>
        <a class="pzil__alt" href="<?= e(panel_url()) ?>">Özete git<?php partial('ikon', ['ad' => 'fi-arrow-small-right']); ?></a>
      </div>
    </div>
  </div>
</header>
