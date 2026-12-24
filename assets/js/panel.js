/* Mai Kurumsal — yönetim paneli. Kütüphane yok. */
(function () {
  'use strict';

  /* --- Şifre göster / gizle ---------------------------------------------- */
  document.querySelectorAll('[data-sifre-goster]').forEach(function (dugme) {
    var alan = document.getElementById(dugme.getAttribute('aria-controls'));
    if (!alan) return;

    dugme.addEventListener('click', function () {
      var acik = alan.type === 'text';
      alan.type = acik ? 'password' : 'text';
      dugme.textContent = acik ? 'Göster' : 'Gizle';
      dugme.setAttribute('aria-pressed', acik ? 'false' : 'true');
      /* Odak alana dönüyor ve imleç sonda kalıyor: göster'e basmak
         yazmayı bölmemeli. */
      alan.focus();
      var son = alan.value.length;
      try { alan.setSelectionRange(son, son); } catch (e) { /* type=password kısıtı */ }
    });
  });

  /* --- Giriş formu: zorunlu alan uyarısı ---------------------------------
     novalidate açık, çünkü tarayıcının kendi baloncuğu panelin diline
     uymuyor. Uyarı alanın altında tek satır olarak duruyor. */
  var girisForm = document.querySelector('[data-giris-form]');
  if (girisForm) {
    var gonder = girisForm.querySelector('button[type="submit"]');

    function uyariBas(alan, metin) {
      var sarmal = alan.closest('.palan');
      if (!sarmal) return;
      sarmal.classList.add('is-hatali');
      var mevcut = sarmal.querySelector('.palan__uyari');
      if (!mevcut) {
        mevcut = document.createElement('span');
        mevcut.className = 'palan__uyari';
        mevcut.id = alan.id + '-uyari';
        sarmal.appendChild(mevcut);
      }
      mevcut.textContent = metin;
      alan.setAttribute('aria-invalid', 'true');
      alan.setAttribute('aria-describedby', mevcut.id);
    }

    function uyariSil(alan) {
      var sarmal = alan.closest('.palan');
      if (!sarmal) return;
      sarmal.classList.remove('is-hatali');
      var mevcut = sarmal.querySelector('.palan__uyari');
      if (mevcut) mevcut.remove();
      alan.removeAttribute('aria-invalid');
      alan.removeAttribute('aria-describedby');
    }

    var zorunlular = Array.prototype.slice.call(girisForm.querySelectorAll('[required]'));
    zorunlular.forEach(function (alan) {
      alan.addEventListener('input', function () { uyariSil(alan); });
    });

    girisForm.addEventListener('submit', function (e) {
      var ilkBos = null;
      zorunlular.forEach(function (alan) {
        if (alan.value.trim() === '') {
          uyariBas(alan, 'Bu alan zorunludur.');
          if (!ilkBos) ilkBos = alan;
        } else {
          uyariSil(alan);
        }
      });

      if (ilkBos) {
        e.preventDefault();
        ilkBos.focus();
        return;
      }

      /* Çift gönderim kilidi — yanıt gelene kadar buton pasif. */
      if (gonder) {
        gonder.disabled = true;
        gonder.textContent = gonder.getAttribute('data-bekle') || 'Giriş yapılıyor…';
      }
    });
  }

  /* --- Kabuk: sidebar aç/kapat ve daralt ---------------------------------- */
  var kabuk = document.querySelector('[data-panel]');
  if (!kabuk) return;

  var perde  = kabuk.querySelector('[data-perde]');
  var acDugme = kabuk.querySelector('[data-kenar-ac]');
  var kapatDugme = kabuk.querySelector('[data-kenar-kapat]');
  var daraltDugme = kabuk.querySelector('[data-kenar-daralt]');
  var kenar = kabuk.querySelector('[data-kenar]');
  var oncekiOdak = null;

  function mobilMi() { return window.matchMedia('(max-width: 1024px)').matches; }

  var govde = kabuk.querySelector('.pgovde');

  /* Kapalı çekmece mobilde inert olur: transform öğeyi görünürden çıkarıyor
     ama tab sırasından çıkarmıyordu — 14 kontrol ekran dışında Tab'lanıyordu.
     CSS'teki visibility:hidden asıl korumayı veriyor; inert eski tarayıcıda
     ve JS ile odak taşınması durumunda ikinci katman.
     Menü AÇIKKEN de arka plan (.pgovde) inert olur: perdenin ardındaki
     içerik Tab'la gezilemesin. */
  function inertUygula(acik) {
    if (!mobilMi()) {
      if (kenar) kenar.inert = false;
      if (govde) govde.inert = false;
      return;
    }
    if (kenar) kenar.inert = !acik;
    if (govde) govde.inert = acik;
  }

  function menuAc(acik) {
    /* Sıra önemli: odak taşımadan ÖNCE inert kaldırılmalı, aksi hâlde
       focus() inert bir öğeye gider ve sessizce başarısız olur. */
    kabuk.toggleAttribute('data-kenar-acik', acik);
    if (perde) perde.classList.toggle('pperde--acik', acik);
    if (acDugme) acDugme.setAttribute('aria-expanded', acik ? 'true' : 'false');
    document.body.style.overflow = acik ? 'hidden' : '';
    inertUygula(acik);

    if (acik) {
      oncekiOdak = document.activeElement;
      if (kapatDugme) kapatDugme.focus();
    } else if (acDugme) {
      /* Odak nerede olursa olsun geri veriliyor: eskiden yalnız odak
         çekmecenin İÇİNDEYSE iade ediliyordu, perdeye tıklayan klavye
         kullanıcısı sayfanın başına düşüyordu. */
      (oncekiOdak && document.contains(oncekiOdak) ? oncekiOdak : acDugme).focus();
      oncekiOdak = null;
    }
  }

  if (acDugme) acDugme.addEventListener('click', function () { menuAc(true); });
  if (kapatDugme) kapatDugme.addEventListener('click', function () { menuAc(false); });
  if (perde) perde.addEventListener('click', function () { menuAc(false); });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && kabuk.hasAttribute('data-kenar-acik')) menuAc(false);
  });

  /* Masaüstüne dönüldüğünde açık kalan mobil menü temizleniyor: aksi hâlde
     body overflow kilidi kalıyordu. */
  window.addEventListener('resize', function () {
    if (!mobilMi() && kabuk.hasAttribute('data-kenar-acik')) menuAc(false);
    /* Masaüstüne dönüldüğünde inert kalıntısı temizlenir */
    inertUygula(kabuk.hasAttribute('data-kenar-acik'));
  });

  inertUygula(false);

  /* Daraltma tercihi cihazda kalıyor. Depolama kapalıysa (gizli sekme,
     site verisi engeli) panel yine çalışsın diye her erişim korumalı. */
  var ANAHTAR = 'mk-panel-daralt';

  function daraltUygula(daralt) {
    kabuk.toggleAttribute('data-daralt', daralt);
    if (daraltDugme) {
      daraltDugme.setAttribute('aria-label', daralt ? 'Menüyü genişlet' : 'Menüyü daralt');
      daraltDugme.title = daraltDugme.getAttribute('aria-label');
    }
  }

  try {
    if (localStorage.getItem(ANAHTAR) === '1') daraltUygula(true);
  } catch (e) { /* depolama yok */ }

  if (daraltDugme) {
    daraltDugme.addEventListener('click', function () {
      var yeni = !kabuk.hasAttribute('data-daralt');
      daraltUygula(yeni);
      try { localStorage.setItem(ANAHTAR, yeni ? '1' : '0'); } catch (e) { /* depolama yok */ }
    });
  }

  /* --- Bildirim zili: bekleyen işler kutusu (üst çubuk) -------------------
     Tıkla aç/kapa; dışarı tıklama ve Escape kapatır, odak düğmeye döner. */
  var zil = kabuk.querySelector('[data-zil]');
  if (zil) {
    var zilDugme = zil.querySelector('[data-zil-dugme]');
    var zilKutu = zil.querySelector('[data-zil-kutu]');
    var zilAc = function (acik) {
      zilKutu.hidden = !acik;
      zilDugme.setAttribute('aria-expanded', acik ? 'true' : 'false');
    };
    zilDugme.addEventListener('click', function () { zilAc(zilKutu.hidden); });
    document.addEventListener('click', function (e) { if (!zilKutu.hidden && !zil.contains(e.target)) zilAc(false); });
    zil.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !zilKutu.hidden) { zilAc(false); zilDugme.focus(); }
    });
  }

  // Sağ sütun yapışkan (panel.css › .pduzen__yan): ekrandan uzunsa üst değeri eksiye iner, alt ucu ekranda durur
  var yan = document.querySelector('.pduzen__yan');
  if (yan && window.ResizeObserver) {
    var yanUst = function () {
      var tepe = parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--p-tepe-h')) || 64;
      yan.style.setProperty('--yan-ust', Math.min(tepe + 16, window.innerHeight - yan.offsetHeight - 88) + 'px');   // 88: alttaki "Kaydedilmemiş değişiklikler" çubuğu
    };
    yanUst();
    new ResizeObserver(yanUst).observe(yan);   // bölüm açılıp kapanınca yükseklik değişir
    window.addEventListener('resize', yanUst);
  }
})();
