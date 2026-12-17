<?php
/* Header (Efe, 2026-12-17): üstte gri bilgi çubuğu (solda fabrika, sağda telefon + e-posta + dil);
   altta beyaz şerit — solda logo, ortada menü, sağda kırmızı Teklif Al. Ürünler → sade mega menü.
   Mobilde bilgi çubuğu gizlenir, menü düğmesi soldan çekmece açar. */
$tesisler  = URUN_GRUPLARI['tesisler'];
$makineler = URUN_GRUPLARI['makineler'];
$dilSimdi  = array_values(array_filter(DILLER, fn($d) => $d['dil'] === DIL))[0];
?>
<header class="ust" data-ust>
  <div class="ust-bilgi">
    <div class="ust-bilgi-ic">
      <p>Fabrika: <?= e(SITE['fabrika']) ?></p>
      <div class="ust-bilgi-sag">
        <a href="tel:<?= SITE['tel_href'] ?>"><?= ikon('telefon') ?><?= e(SITE['tel']) ?></a>
        <a href="mailto:<?= e(SITE['eposta']) ?>"><?= ikon('posta') ?><?= e(SITE['eposta']) ?></a>
        <?php if (count(DILLER) > 1): ?>
        <div class="dil menu-acilir" data-acilir>
          <button type="button" aria-haspopup="true" aria-expanded="false" aria-label="<?= e($dilSimdi['ad']) ?>"><?= e($dilSimdi['kod']) ?><?= ikon('asagi', 'ikon menu-ok') ?></button>
          <ul class="acilir dil-liste">
            <?php foreach (DILLER as $d): ?>
              <li><a href="<?= dil_url($d['dil']) ?>" lang="<?= $d['lang'] ?>" hreflang="<?= $d['lang'] ?>"<?= $d['dil'] === DIL ? ' aria-current="true"' : '' ?>><?= e($d['ad']) ?><span><?= e($d['kod']) ?></span></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="ust-serit">
    <div class="ust-serit-ic">
      <button class="ust-menu-btn" type="button" aria-expanded="false" aria-controls="cekmece" data-cekmece-ac>
        <span class="ust-menu-cizgi" aria-hidden="true"></span>
        <span class="gizli">Menüyü aç</span>
      </button>

      <nav class="ust-menu" aria-label="Ana menü">
        <ul>
          <?php foreach (MENU as $m): ?>
            <?php if ($m['tur'] === 'mega'): ?>
              <li><a href="<?= url($m['yol']) ?>" data-mega-ac aria-haspopup="true" aria-expanded="false"><?= e($m['ad']) ?><?= ikon('asagi', 'ikon menu-ok') ?></a></li>
            <?php elseif ($m['tur'] === 'acilir'): ?>
              <li class="menu-acilir" data-acilir>
                <a href="<?= url($m['yol']) ?>" aria-haspopup="true" aria-expanded="false"><?= e($m['ad']) ?><?= ikon('asagi', 'ikon menu-ok') ?></a>
                <ul class="acilir">
                  <?php foreach ($m['alt'] as $a): ?>
                    <li><a href="<?= url($a['yol']) ?>"><?= e($a['ad']) ?><?= ikon('sag') ?></a></li>
                  <?php endforeach; ?>
                </ul>
              </li>
            <?php else: ?>
              <li><a href="<?= url($m['yol']) ?>" data-mega-kapat-uzerine><?= e($m['ad']) ?></a></li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
      </nav>

      <a class="ust-logo" href="<?= url() ?>" aria-label="Kırmaksan ana sayfa">
        <img src="<?= asset('assets/logo/kirmaksan.png') ?>" alt="Kırmaksan" width="188" height="91">
      </a>

      <div class="ust-sag">
        <a class="btn btn-kirmizi ust-teklif" href="<?= url('iletisim') ?>">Teklif Al</a>
      </div>
    </div>
  </div>

  <?php /* ---------- Ürünler mega menüsü (masaüstü): iki liste + üzerine gelinen ürünün önizlemesi (Efe, 2026-12-14) ---------- */ ?>
  <div class="mega" id="mega" data-mega>
    <div class="kap mega-kutu" data-mega-onizle>
      <?php $n = 0; foreach ([$tesisler, $makineler] as $g): ?>
        <div class="mega-kolon">
          <p class="mega-etiket"><?= e($g['ad']) ?></p>
          <ul>
            <?php foreach ($g['urunler'] as $u): ?>
              <li><a href="<?= url($u['yol']) ?>" data-mega-i="<?= $n++ ?>"><span><?= e($u['ad']) ?></span><small><?= e($u['ozellik']) ?></small></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
      <div class="mega-onizleme">
        <?php $n = 0; foreach ([$tesisler, $makineler] as $g): foreach ($g['urunler'] as $u): ?>
          <div class="mega-oge"<?= $n++ === 0 ? '' : ' hidden' ?>>
            <span class="mega-gorsel"><img src="<?= asset($u['gorsel']) ?>" alt="" loading="lazy"></span>
            <strong><?= e($u['ad']) ?></strong>
            <p><?= e($u['kisa']) ?></p>
          </div>
        <?php endforeach; endforeach; ?>
        <a class="mega-tumu" href="<?= url('urunler') ?>">Tüm ürünler<?= ikon('sag') ?></a>
      </div>
    </div>
  </div>
</header>
<div class="mega-perde" data-mega-perde></div>


<?php /* ---------- Mobil çekmece ---------- */ ?>
<div class="cekmece" id="cekmece" data-cekmece aria-label="Site menüsü">
  <div class="cekmece-ust">
    <a class="ust-logo" href="<?= url() ?>" aria-label="Kırmaksan ana sayfa">
      <img src="<?= asset('assets/logo/kirmaksan.png') ?>" alt="Kırmaksan" width="188" height="91">
    </a>
    <button class="cekmece-kapat" type="button" data-cekmece-kapat><?= ikon('kapat') ?><span class="gizli">Menüyü kapat</span></button>
  </div>
  <nav aria-label="Mobil menü">
    <?php foreach (MENU as $m): ?>
      <?php if ($m['tur'] === 'link'): ?>
        <a class="cek-baslik" href="<?= url($m['yol']) ?>"><?= e($m['ad']) ?></a>
      <?php else: ?>
        <div class="cek-oge" data-akordeon>
          <button class="cek-baslik" type="button" aria-expanded="false"><?= e($m['ad']) ?><?= ikon('asagi', 'ikon cek-ok') ?></button>
          <div class="cek-liste"><div>
            <?php if ($m['tur'] === 'mega'): ?>
              <?php foreach ([$tesisler, $makineler] as $g): ?>
                <p class="mega-etiket"><?= e($g['ad']) ?></p>
                <ul>
                  <?php foreach ($g['urunler'] as $u): ?>
                    <li><a href="<?= url($u['yol']) ?>"><span><?= e($u['ad']) ?></span><small><?= e($u['ozellik']) ?></small></a></li>
                  <?php endforeach; ?>
                </ul>
              <?php endforeach; ?>
            <?php else: ?>
              <ul>
                <?php foreach ($m['alt'] as $a): ?>
                  <li><a href="<?= url($a['yol']) ?>"><span><?= e($a['ad']) ?></span></a></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </div></div>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  </nav>
  <div class="cekmece-alt">
    <?php if (count(DILLER) > 1): ?><div class="cek-dil"><?php foreach (DILLER as $d): ?><a href="<?= dil_url($d['dil']) ?>" lang="<?= $d['lang'] ?>" hreflang="<?= $d['lang'] ?>"<?= $d['dil'] === DIL ? ' aria-current="true"' : '' ?>><?= e($d['kod']) ?></a><?php endforeach; ?></div><?php endif; ?>
    <a class="cek-tel" href="tel:<?= SITE['tel_href'] ?>"><?= ikon('telefon') ?><?= e(SITE['tel']) ?></a>
    <div class="mega-alt-eylem">
      <a class="btn btn-cizgili mega-wa" href="https://wa.me/<?= SITE['wa_href'] ?>" target="_blank" rel="noopener"><?= ikon('whatsapp') ?>WhatsApp</a>
      <a class="btn btn-kirmizi" href="<?= url('iletisim') ?>">Teklif Al<?= ikon('sag') ?></a>
    </div>
  </div>
</div>
