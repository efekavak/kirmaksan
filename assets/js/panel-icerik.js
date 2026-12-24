/* ==========================================================================
   Panel düzenleme ekranları — kütüphane yok.
   1. Kaydedilmemiş değişiklik çubuğu + sayfadan çıkış uyarısı + Ctrl/Cmd+S
   2. Tekrarlanan öğeler: ekle, kaldır (iki aşamalı), yukarı/aşağı taşı
   3. Görsel alanları: kütüphane penceresi, seç, yükle, kaldır
   4. Karakter sayacı (Google başlık/açıklama)
   5. Aramadan gelen alana git (#adres → kapalı öğeyi aç, vurgula)
   6. Menüdeki "Ayar ara" kutusu
   7. Talep açılınca okundu işaretle, iki aşamalı onay düğmeleri
   8. SEO puanı (yazdıkça güncellenir)
   9. Sayfa adresi (slug) biçimi
   ========================================================================== */
(function () {
  'use strict';

  var $ = function (s, k) { return (k || document).querySelector(s); };
  var $$ = function (s, k) { return Array.prototype.slice.call((k || document).querySelectorAll(s)); };

  /* İki aşamalı onay: ilk tık kurar (kırmızı + "Emin misiniz?"), 3.5 sn içinde
     ikinci tık işlemi yapar. Tarayıcının confirm() penceresi kullanılmıyor. */
  function ikiAsamali(b, metin) {
    if (b.classList.contains('is-kurulu')) {
      clearTimeout(b._onay);
      b.classList.remove('is-kurulu');
      return true;
    }
    var yazi = b.querySelector('span');
    var eskiYazi = yazi ? yazi.textContent : null;
    var eskiEtiket = b.getAttribute('aria-label');
    b.classList.add('is-kurulu');
    if (yazi) yazi.textContent = metin;
    b.setAttribute('aria-label', metin);
    b.setAttribute('title', metin);
    b._onay = setTimeout(function () {
      b.classList.remove('is-kurulu');
      if (yazi) yazi.textContent = eskiYazi;
      if (eskiEtiket) { b.setAttribute('aria-label', eskiEtiket); b.setAttribute('title', eskiEtiket); }
    }, 3500);
    return false;
  }

  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-iki-asamali]');
    if (b && !ikiAsamali(b, b.getAttribute('data-iki-asamali') || 'Emin misiniz? Tekrar tıklayın')) e.preventDefault();
  });

  /* ── 1. Kirli form takibi ─────────────────────────────────────────────── */
  var form = $('[data-kirli-takip]');
  var cubuk = $('[data-kaydet-cubugu]');
  var kirli = false;
  var gonderiliyor = false;

  function kirlet() {
    if (kirli || !form) return;
    kirli = true;
    if (cubuk) cubuk.hidden = false;
  }

  if (form) {
    // Tarayıcının otomatik doldurması "değişti" sayılmasın diye dinleyici iki kare sonra bağlanır.
    requestAnimationFrame(function () {
      requestAnimationFrame(function () {
        form.addEventListener('input', kirlet);
        form.addEventListener('change', kirlet);
      });
    });
    window.addEventListener('beforeunload', function (e) {
      if (kirli && !gonderiliyor) { e.preventDefault(); e.returnValue = ''; }
    });
    document.addEventListener('keydown', function (e) {
      if ((e.ctrlKey || e.metaKey) && (e.key === 's' || e.key === 'S')) {
        e.preventDefault();
        if (form.requestSubmit) form.requestSubmit(); else form.submit();
      }
    });
  }

  document.addEventListener('submit', function (e) {
    // "Önizle" yeni sekmede açılır; bu sayfa kaydedilmemiş hâliyle yerinde kalır
    if (e.submitter && e.submitter.getAttribute('formtarget') === '_blank') return;
    gonderiliyor = true;
    if (e.target === form) {
      // Birden çok düğmeli Yayınla kutusunda (Taslak olarak kaydet / Yayınla) yalnız basılan düğme yazı değiştirir
      var basilan = e.submitter && e.submitter.textContent ? [e.submitter] : $$('[data-kaydet-dugme]:not([name]), .pkaydet .pbtn--birincil');
      basilan.forEach(function (b) { b.textContent = 'Kaydediliyor…'; });
    }
  });

  var vazgec = $('[data-kaydet-vazgec]');
  if (vazgec) {
    vazgec.addEventListener('click', function () {
      if (!ikiAsamali(vazgec, 'Değişiklikler silinsin mi?')) return;
      kirli = false;
      location.reload();
    });
  }

  var hataOzeti = $('[data-hata-ozeti]');
  if (hataOzeti) {
    kirli = true;                     // gönderilen ama kaydedilmeyen değerler formda duruyor
    if (cubuk) cubuk.hidden = false;
    hataOzeti.focus();
  }
  if (form && form.hasAttribute('data-kirli-baslat')) {   // otomatik saklanan hâl geri yüklendi: henüz kaydedilmedi
    kirli = true;
    if (cubuk) cubuk.hidden = false;
  }

  /* Otomatik taslak: kirli form, yazma durduktan 8 sn sonra sessizce sunucuya saklanır
     (admin/cekirdek/otokayit.php). Siteye yazılmaz; ekran yeniden açılınca geri yükleme sorulur. */
  if (form && form.hasAttribute('data-otokayit') && window.fetch && window.FormData) {
    var otoSayac = null;
    var otoDurum = $('[data-otokayit-durum]');
    var otoSakla = function () {
      if (!kirli || gonderiliyor) return;
      var veri = new FormData(form);
      veri.set('yayin', 'otokayit');
      fetch(location.pathname + location.search, { method: 'POST', body: veri, credentials: 'same-origin' })
        .then(function (r) { return r.ok ? r.json() : null; })
        .then(function (j) {
          if (j && j.ok && otoDurum) { otoDurum.textContent = ' · otomatik saklandı ' + j.saat; otoDurum.hidden = false; }
        })
        .catch(function () {});
    };
    var otoPlanla = function () { clearTimeout(otoSayac); otoSayac = setTimeout(otoSakla, 8000); };
    form.addEventListener('input', otoPlanla);
    form.addEventListener('change', otoPlanla);
  }

  /* ── 2. Tekrarlanan öğeler ────────────────────────────────────────────── */
  var sayac = 0;

  function satirlar(liste) {
    var kap = liste.querySelector(':scope > [data-liste-ogeler]');
    return kap ? Array.prototype.slice.call(kap.children).filter(function (c) { return c.hasAttribute('data-satir'); }) : [];
  }

  function araclar(satir) {
    return satir.tagName === 'DETAILS' ? satir.querySelector(':scope > summary') : satir.querySelector(':scope > .pliste__araclar');
  }

  function listeGuncelle(liste) {
    var ogeler = satirlar(liste);
    var min = parseInt(liste.getAttribute('data-min'), 10) || 0;
    var max = parseInt(liste.getAttribute('data-max'), 10) || 99;
    ogeler.forEach(function (s, i) {
      var a = araclar(s);
      if (!a) return;
      var no = a.querySelector('[data-satir-no]');
      if (no) no.textContent = i + 1;
      var yk = a.querySelector('[data-satir-yukari]');
      var as = a.querySelector('[data-satir-asagi]');
      var sl = a.querySelector('[data-satir-sil]');
      if (yk) yk.disabled = i === 0;
      if (as) as.disabled = i === ogeler.length - 1;
      if (sl) sl.disabled = ogeler.length <= min;
    });
    var ekle = liste.querySelector(':scope > [data-liste-ekle]');
    if (ekle) ekle.disabled = ogeler.length >= max;
    var adet = liste.querySelector(':scope > .pliste__bas-satir [data-liste-sayi]');
    if (adet) adet.textContent = ogeler.length + ' ' + (liste.getAttribute('data-oge') || '').toLocaleLowerCase('tr');
  }

  $$('[data-liste]').forEach(listeGuncelle);

  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-liste-ekle],[data-satir-yukari],[data-satir-asagi],[data-satir-sil]');
    if (!b || b.disabled) return;
    e.preventDefault();
    e.stopPropagation();              // özetin (summary) aç/kapa davranışı tetiklenmesin

    var liste = b.closest('[data-liste]');
    if (b.hasAttribute('data-liste-ekle')) {
      var sablon = liste.querySelector(':scope > template[data-liste-sablon]');
      var yer = sablon.getAttribute('data-yer');
      var anahtar = 'n' + Date.now().toString(36) + (sayac++);
      var kap = liste.querySelector(':scope > [data-liste-ogeler]');
      kap.insertAdjacentHTML('beforeend', sablon.innerHTML.split(yer).join(anahtar));
      var yeni = kap.lastElementChild;
      $$('[data-liste]', yeni).forEach(listeGuncelle);
      $$('[data-sayac]', yeni).forEach(sayacBagla);
      listeGuncelle(liste);
      var ilk = yeni.querySelector('input:not([type=hidden]):not([type=radio]), textarea');
      if (ilk) ilk.focus();
      kirlet();
      return;
    }

    var satir = b.closest('[data-satir]');
    if (b.hasAttribute('data-satir-yukari') && satir.previousElementSibling) {
      satir.parentNode.insertBefore(satir, satir.previousElementSibling);
    } else if (b.hasAttribute('data-satir-asagi') && satir.nextElementSibling) {
      satir.parentNode.insertBefore(satir.nextElementSibling, satir);
    } else if (b.hasAttribute('data-satir-sil')) {
      if (!ikiAsamali(b, 'Kaldırmak için tekrar tıklayın')) return;
      satir.remove();
    }
    listeGuncelle(liste);
    if (document.activeElement === document.body && b.isConnected) b.focus();
    kirlet();
  }, true);

  /* Sürükle-bırak: satırın solundaki tutamaçtan tutulur, aynı listenin içinde bırakılır.
     Fare, dokunmatik ve kalem için pointer olayları; satır sürüklerken canlı yer değiştirir.
     Klavye kullanıcısı için ↑↓ düğmeleri yerinde kalır. Kayıt sırası formdaki sıradır. */
  var surukle = null;
  document.addEventListener('pointerdown', function (e) {
    var tut = e.target.closest && e.target.closest('[data-satir-tut]');
    if (!tut || (e.pointerType === 'mouse' && e.button !== 0)) return;
    var satir = tut.closest('[data-satir]');
    if (!satir) return;
    e.preventDefault();
    surukle = { satir: satir, kap: satir.parentNode, liste: satir.closest('[data-liste]'), tut: tut, id: e.pointerId, oynadi: false };
    try { tut.setPointerCapture(e.pointerId); } catch (err) {}
    satir.classList.add('is-surukleniyor');
    document.body.classList.add('is-surukleme');
  });
  document.addEventListener('pointermove', function (e) {
    if (!surukle || e.pointerId !== surukle.id) return;
    e.preventDefault();
    if (e.clientY < 80) window.scrollBy(0, -14);
    else if (e.clientY > window.innerHeight - 80) window.scrollBy(0, 14);
    var altta = document.elementFromPoint(e.clientX, e.clientY);
    var hedef = altta && altta.closest('[data-satir]');
    while (hedef && hedef.parentNode !== surukle.kap) hedef = hedef.parentNode.closest('[data-satir]');
    if (!hedef || hedef === surukle.satir || hedef.hidden) return;
    var r = hedef.getBoundingClientRect();
    var sonra = e.clientY > r.top + r.height / 2;
    surukle.kap.insertBefore(surukle.satir, sonra ? hedef.nextSibling : hedef);
    surukle.oynadi = true;
  });
  var surukleBitir = function (e) {
    if (!surukle || e.pointerId !== surukle.id) return;
    surukle.satir.classList.remove('is-surukleniyor');
    document.body.classList.remove('is-surukleme');
    if (surukle.oynadi) {
      listeGuncelle(surukle.liste);
      kirlet();
    }
    surukle = null;
  };
  document.addEventListener('pointerup', surukleBitir);
  document.addEventListener('pointercancel', surukleBitir);
  /* Göster/gizle (SSS sorusu): özetteki göz, satırın "sitede gizle" onayını değiştirir; ikisi hep eş */
  var gorunurlukYaz = function (satir) {
    var kutu = satir.querySelector('[data-satir-gizli]');
    var goz = satir.querySelector(':scope > summary [data-satir-gorunurluk]');
    if (!kutu || !goz) return;
    satir.classList.toggle('pliste__oge--gizli', kutu.checked);
    goz.setAttribute('aria-pressed', kutu.checked ? 'true' : 'false');
    goz.setAttribute('aria-label', kutu.checked ? 'Sitede göster' : 'Sitede gizle');
    goz.title = goz.getAttribute('aria-label');
  };
  document.addEventListener('click', function (e) {
    var goz = e.target.closest && e.target.closest('[data-satir-gorunurluk]');
    if (!goz) return;
    e.preventDefault();
    e.stopPropagation();
    var satir = goz.closest('[data-satir]');
    var kutu = satir && satir.querySelector('[data-satir-gizli]');
    if (!kutu) return;
    kutu.checked = !kutu.checked;
    gorunurlukYaz(satir);
    kirlet();
  }, true);
  document.addEventListener('change', function (e) {
    if (e.target.hasAttribute && e.target.hasAttribute('data-satir-gizli')) gorunurlukYaz(e.target.closest('[data-satir]'));
  });

  // Klavyeyle sıralama: tutamağa odaklanıp yukarı/aşağı (ızgarada sol/sağ) ok tuşlarıyla taşınır
  document.addEventListener('keydown', function (e) {
    var tut = e.target.closest && e.target.closest('[data-satir-tut]');
    if (!tut) return;
    var geri = e.key === 'ArrowUp' || e.key === 'ArrowLeft', ileri = e.key === 'ArrowDown' || e.key === 'ArrowRight';
    if (!geri && !ileri) return;
    e.preventDefault();
    var satir = tut.closest('[data-satir]');
    var komsu = geri ? satir.previousElementSibling : satir.nextElementSibling;
    if (!komsu || !komsu.hasAttribute('data-satir')) return;
    satir.parentNode.insertBefore(geri ? satir : komsu, geri ? komsu : satir);
    listeGuncelle(satir.closest('[data-liste]'));
    tut.focus();
    kirlet();
  });

  /* Dil seçimi: sayfa başlığının altındaki Türkçe · İngilizce · Arapça · Yunanca seçimi bütün alanları o dile geçirir.
     Öbür dillerin kutuları gizlenir ama formda kalır; kaydet hepsini birlikte gönderir. Seçim kayıttan
     sonra da kalır (sessionStorage); listeye yeni eklenen satır da seçili dilde açılır. */
  var etkinDil = 'tr';
  function dilUygula() {
    $$('[data-dil-kutu]').forEach(function (k) { k.hidden = k.getAttribute('data-dil-kutu') !== etkinDil; });
  }
  function dilSec(dil) {
    if (!$('[data-dil-genel="' + dil + '"]')) dil = 'tr';
    etkinDil = dil;
    $$('[data-dil-genel]').forEach(function (d) { d.setAttribute('aria-pressed', d.getAttribute('data-dil-genel') === dil ? 'true' : 'false'); });
    dilUygula();
    try { sessionStorage.setItem('mk-panel-dil', dil); } catch (err) {}
  }
  if ($('[data-dil-genel]')) {
    var kayitli = null;
    try { kayitli = sessionStorage.getItem('mk-panel-dil'); } catch (err) {}
    if (kayitli && kayitli !== 'tr') dilSec(kayitli);
    document.addEventListener('click', function (e) {
      var b = e.target.closest && e.target.closest('[data-dil-genel]');
      if (b) { e.preventDefault(); dilSec(b.getAttribute('data-dil-genel')); return; }
      if (etkinDil !== 'tr' && e.target.closest && e.target.closest('[data-liste-ekle]')) setTimeout(dilUygula, 0);
    });
  }

  // Tutamaca tıklamak satırı açıp kapatmasın
  document.addEventListener('click', function (e) {
    if (e.target.closest && e.target.closest('[data-satir-tut]')) e.preventDefault();
  }, true);

  // Öğe başlığı ilk metin alanından canlı güncellenir — kapalıyken de ne olduğu okunur.
  document.addEventListener('input', function (e) {
    var govde = e.target.closest('.pliste__govde');
    if (!govde) return;
    var satir = govde.parentNode;
    var ilk = govde.querySelector(':scope > .pf--metin input, :scope > .pf--uzun textarea');
    if (e.target !== ilk) return;
    var baslik = satir.querySelector(':scope > summary [data-satir-baslik]');
    if (baslik) baslik.textContent = e.target.value.replace(/\*/g, '').trim() || baslik.getAttribute('data-varsayim');
  });

  /* ── 3. Görsel alanları ───────────────────────────────────────────────── */
  var modal = $('#medya-modal');
  var hedef = null;
  var gorselGeriCagri = null;   // yazı alanı görsel eklerken seçimi kendisi karşılar (bölüm 10)

  function gorselAyarla(alan, yol, url) {
    alan.querySelector('[data-gorsel-deger]').value = yol;
    var on = alan.querySelector('[data-gorsel-onizleme]');
    on.textContent = '';
    if (yol) {
      var img = document.createElement('img');
      img.alt = '';
      img.src = url;
      on.appendChild(img);
    } else {
      var bos = document.createElement('span');
      bos.className = 'pgorsel__bos';
      bos.textContent = 'Görsel seçilmedi';
      on.appendChild(bos);
    }
    alan.querySelector('[data-gorsel-ad]').textContent = yol ? yol.split('/').pop() : 'Görsel seçilmedi';
    var kaldir = alan.querySelector('[data-gorsel-kaldir]');
    if (kaldir) kaldir.hidden = !yol;

    // Görsel bir liste öğesindeyse kapalı satırdaki küçük önizleme de güncellenir.
    var govde = alan.closest('.pliste__govde');
    var kucuk = govde ? govde.parentNode.querySelector(':scope > summary [data-satir-kucuk]') : null;
    if (kucuk) {
      kucuk.textContent = '';
      if (yol) {
        var k = document.createElement('img');
        k.alt = '';
        k.src = url;
        kucuk.appendChild(k);
      }
    }
    kirlet();
  }

  document.addEventListener('click', function (e) {
    var sec = e.target.closest('[data-gorsel-sec]');
    if (sec && modal) {
      hedef = sec.closest('[data-gorsel]');
      gorselGeriCagri = null;
      var mevcut = hedef.querySelector('[data-gorsel-deger]').value;
      $$('.pmedya', modal).forEach(function (m) { m.classList.toggle('is-secili', m.getAttribute('data-medya-yol') === mevcut); });
      $('[data-yukle-durum]', modal).textContent = '';
      modal.showModal();
      return;
    }
    var kaldir = e.target.closest('[data-gorsel-kaldir]');
    if (kaldir) {
      if (ikiAsamali(kaldir, 'Emin misiniz?')) gorselAyarla(kaldir.closest('[data-gorsel]'), '', '');
      return;
    }
    var m = e.target.closest('[data-medya-yol]');
    if (m && gorselGeriCagri) {
      var geri = gorselGeriCagri;
      gorselGeriCagri = null;
      modal.close();
      geri(m.getAttribute('data-medya-yol'), m.getAttribute('data-medya-url'));
      return;
    }
    if (m && hedef) {
      gorselAyarla(hedef, m.getAttribute('data-medya-yol'), m.getAttribute('data-medya-url'));
      modal.close();
      return;
    }
    if (e.target.closest('[data-modal-kapat]') || e.target === modal) modal.close();
  });

  var dosya = modal ? $('[data-yukle-dosya]', modal) : null;
  if (dosya) {
    dosya.addEventListener('change', function () {
      var f = dosya.files[0];
      var durum = $('[data-yukle-durum]', modal);
      if (!f) return;
      durum.classList.remove('is-hata');
      if (f.size > 8 * 1024 * 1024) {
        durum.textContent = 'Dosya 8 MB’tan büyük. Daha küçük bir görsel seçin.';
        durum.classList.add('is-hata');
        dosya.value = '';
        return;
      }
      durum.textContent = 'Yükleniyor…';
      var veri = new FormData();
      veri.append('jeton', modal.getAttribute('data-jeton'));
      veri.append('dosya', f);
      fetch(modal.getAttribute('data-yukle-url'), { method: 'POST', body: veri, credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (j) {
          if (!j.ok) throw new Error(j.mesaj || 'Görsel yüklenemedi.');
          var b = document.createElement('button');
          b.type = 'button';
          b.className = 'pmedya';
          b.setAttribute('data-medya-yol', j.yol);
          b.setAttribute('data-medya-url', j.url);
          b.title = j.ad;
          var img = document.createElement('img');
          img.alt = '';
          img.src = j.url;
          var ad = document.createElement('span');
          ad.textContent = j.ad;
          b.appendChild(img);
          b.appendChild(ad);
          $('[data-medya-izgara]', modal).prepend(b);
          durum.textContent = 'Yüklendi.';
          if (gorselGeriCagri) { var geri2 = gorselGeriCagri; gorselGeriCagri = null; modal.close(); geri2(j.yol, j.url); }
          else if (hedef) { gorselAyarla(hedef, j.yol, j.url); modal.close(); }
        })
        .catch(function (h) {
          durum.textContent = h.message || 'Görsel yüklenemedi.';
          durum.classList.add('is-hata');
        })
        .then(function () { dosya.value = ''; });
    });
  }

  /* ── 4. Karakter sayacı ───────────────────────────────────────────────── */
  function sayacBagla(g) {
    if (g._sayac) return;
    var s = document.createElement('span');
    s.className = 'pf__sayac';
    s.setAttribute('aria-live', 'polite');
    g.parentNode.insertBefore(s, g.nextSibling);
    var sinir = parseInt(g.getAttribute('data-sayac'), 10);
    var guncelle = function () {
      var n = g.value.length;
      s.textContent = n + ' / ' + sinir + (n > sinir ? ' — Google fazlasını kısaltır' : '');
      s.classList.toggle('is-asti', n > sinir);
    };
    g.addEventListener('input', guncelle);
    g._sayac = s;
    guncelle();
  }
  $$('[data-sayac]').forEach(sayacBagla);

  /* ── 5. Adresteki alana git ───────────────────────────────────────────── */
  function hedefeGit() {
    if (!location.hash || location.hash.length < 2) return;
    var el = document.getElementById(decodeURIComponent(location.hash.slice(1)));
    if (!el) return;
    for (var d = el.closest('details'); d; d = d.parentElement.closest('details')) d.open = true;
    el.scrollIntoView({ block: el.classList.contains('pkart') ? 'start' : 'center' });
    el.classList.remove('is-vurgu');
    void el.offsetWidth;
    el.classList.add('is-vurgu');
    var g = el.classList.contains('pkart') ? null : el.querySelector('input:not([type=hidden]), textarea, select');
    if (g) g.focus({ preventScroll: true });
  }
  if (!hataOzeti) hedefeGit();
  window.addEventListener('hashchange', hedefeGit);

  /* Alan hataları: hatalı alan ekran okuyucuya da hatalı bildirilir, altındaki ileti bağlanır.
     Özetteki satır aynı alana ikinci kez tıklansa da gider (hash değişmediğinde de). Alan
     düzeltilmeye başlanınca kırmızı işaret kalkar. */
  $$('[data-alan-hata]').forEach(function (kap) {
    var g = kap.querySelector('input:not([type=hidden]), textarea:not([hidden]), select, [contenteditable]');
    if (!g) return;
    g.setAttribute('aria-invalid', 'true');
    g.setAttribute('aria-describedby', kap.getAttribute('data-alan-hata'));
    kap.addEventListener('input', function () {
      kap.classList.remove('pf--hata');
      g.removeAttribute('aria-invalid');
    }, { once: true });
  });
  if (hataOzeti) {
    hataOzeti.addEventListener('click', function (e) {
      var a = e.target.closest('a[href^="#"]');
      if (a && a.getAttribute('href') === location.hash) { e.preventDefault(); hedefeGit(); }
    });
  }

  /* ── 6. Ayar ara ──────────────────────────────────────────────────────── */
  var ara = $('[data-ara]');
  if (ara) {
    var girdi = $('[data-ara-girdi]', ara);
    var sonuc = $('[data-ara-sonuc]', ara);
    var dizin = null;
    var istek = null;
    var secili = -1;

    var sadelestir = function (s) {
      return String(s).toLocaleLowerCase('tr')
        .replace(/ı/g, 'i').replace(/ş/g, 's').replace(/ğ/g, 'g').replace(/ü/g, 'u').replace(/ö/g, 'o').replace(/ç/g, 'c')
        .replace(/\*/g, '');
    };

    var yukle = function () {
      if (!istek) {
        istek = fetch(ara.getAttribute('data-ara-url'), { credentials: 'same-origin' })
          .then(function (r) { return r.json(); })
          .then(function (d) {
            dizin = d.map(function (o) { o._n = sadelestir(o.e + ' ' + o.y + ' ' + (o.k || '')); return o; });
            return dizin;
          })
          .catch(function () { dizin = []; return dizin; });
      }
      return istek;
    };

    var ciz = function (liste, soru) {
      sonuc.textContent = '';
      secili = -1;
      if (!liste.length) {
        var bos = document.createElement('p');
        bos.className = 'para__bos';
        bos.textContent = '“' + soru + '” için sonuç yok. Farklı bir kelime deneyin.';
        sonuc.appendChild(bos);
      }
      liste.forEach(function (o) {
        var a = document.createElement('a');
        a.className = 'para__oge';
        a.href = o.u;
        var s = document.createElement('strong');
        s.textContent = o.e.replace(/\*/g, '');
        var y = document.createElement('span');
        y.textContent = o.y;
        a.appendChild(s);
        a.appendChild(y);
        sonuc.appendChild(a);
      });
      sonuc.hidden = false;
    };

    girdi.addEventListener('focus', yukle);
    girdi.addEventListener('input', function () {
      var soru = girdi.value.trim();
      if (soru.length < 2) { sonuc.hidden = true; return; }
      yukle().then(function (d) {
        var kelimeler = sadelestir(soru).split(/\s+/);
        var bulunan = d.filter(function (o) {
          return kelimeler.every(function (k) { return o._n.indexOf(k) !== -1; });
        }).slice(0, 14);
        ciz(bulunan, soru);
      });
    });
    girdi.addEventListener('keydown', function (e) {
      var ogeler = $$('.para__oge', sonuc);
      if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
        if (!ogeler.length) return;
        e.preventDefault();
        secili = (secili + (e.key === 'ArrowDown' ? 1 : -1) + ogeler.length) % ogeler.length;
        ogeler.forEach(function (o, i) { o.classList.toggle('is-secili', i === secili); });
        ogeler[secili].scrollIntoView({ block: 'nearest' });
      } else if (e.key === 'Enter') {
        var hedefOge = ogeler[secili] || ogeler[0];
        if (hedefOge) { e.preventDefault(); location.href = hedefOge.href; }
      } else if (e.key === 'Escape') {
        girdi.value = '';
        sonuc.hidden = true;
        girdi.blur();
      }
    });
    document.addEventListener('click', function (e) { if (!ara.contains(e.target)) sonuc.hidden = true; });
    document.addEventListener('keydown', function (e) {
      var yazi = /^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement.tagName) || document.activeElement.isContentEditable;
      if (e.key === '/' && !yazi) {
        e.preventDefault();
        var panel = $('[data-panel]');
        if (window.innerWidth <= 1024 && panel && !panel.hasAttribute('data-kenar-acik')) {
          var ac = $('[data-kenar-ac]');
          if (ac) ac.click();
        }
        girdi.focus();
      }
    });
  }

  /* ── 7. Talep açılınca okundu işaretle ────────────────────────────────── */
  $$('details[data-talep]').forEach(function (d) {
    d.addEventListener('toggle', function () {
      if (!d.open || !d.hasAttribute('data-okunmadi')) return;
      d.removeAttribute('data-okunmadi');
      d.classList.remove('is-yeni');
      var veri = new FormData();
      veri.append('jeton', d.getAttribute('data-jeton'));
      veri.append('islem', 'okundu');
      veri.append('id', d.getAttribute('data-talep'));
      fetch(location.pathname, { method: 'POST', body: veri, credentials: 'same-origin', headers: { 'X-Istek': 'arka-plan' } });
      var rozet = $('[data-talep-rozet]');
      if (rozet) {
        var n = parseInt(rozet.textContent, 10) - 1;
        if (n > 0) rozet.textContent = n; else rozet.remove();
      }
    });
  });

  /* ── 10. Yazı alanı (WordPress klasik editörü gibi) ───────────────────────
     Araç çubuğu + akan metin. Formla gizli alan gönderilir; sunucu HTML'i izinli
     etiketlere indirger (helpers.php → zengin_temizle). Yapıştırılan metin de süzülür. */
  var ZENGIN_ES = { P: 'p', DIV: 'p', H1: 'h2', H2: 'h2', H3: 'h3', H4: 'h3', H5: 'h3', H6: 'h3', STRONG: 'strong', B: 'strong', EM: 'em', I: 'em', U: 'u', UL: 'ul', OL: 'ol', LI: 'li', A: 'a', BR: 'br', DL: 'dl', DT: 'dt', DD: 'dd',
    TABLE: 'table', THEAD: 'thead', TBODY: 'tbody', TFOOT: 'tbody', TR: 'tr', TH: 'th', TD: 'td' };
  var ZENGIN_AT = /^(SCRIPT|STYLE|IFRAME|OBJECT|EMBED|NOSCRIPT|TEMPLATE|SVG|MATH|HEAD|TITLE|META|LINK|IMG|VIDEO|AUDIO)$/;
  // helpers.php ile aynı sınıf listesi: renk (ZENGIN_RENKLER, düğmelerden okunur) ve hizalama
  var renkSinifi = function (el) {
    var adlar = $$('[data-hex]').map(function (b) { return b.getAttribute('data-renk'); });
    var m = (el.getAttribute('class') || '').match(/(?:^|\s)renk-([a-z]+)(?:\s|$)/);
    return m && adlar.indexOf(m[1]) > -1 ? 'renk-' + m[1] : '';
  };
  var hizaSinifi = function (el) {
    var m = (el.getAttribute('class') || '').match(/(?:^|\s)(hiza-(?:orta|sag|iki))(?:\s|$)/);
    return m ? m[1] : '';
  };
  var kacir = function (s) { return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'); };
  // Yapıştırılan metni ve HTML kod görünümünden dönen metni izinli etiketlere indirger.
  // kod: true iken yazının görselleri (figure) de korunur; asıl süzgeç sunucuda.
  var zenginSuz = function (html, kod) {
    var yaz = function (n) {
      return Array.prototype.map.call(n.childNodes, function (c) {
        if (c.nodeType === 3) return kacir(c.data);
        if (c.nodeType !== 1) return '';
        if (kod && c.nodeName === 'FIGURE') {   // yalnız sitenin görsel klasöründen (sunucu dosyanın varlığına da bakar)
          var img = c.querySelector('img'), fc = c.querySelector('figcaption');
          return img && /^assets\/img\/[\w\/.-]+$/.test(img.getAttribute('src') || '') ? '<figure><img src="' + kacir(img.getAttribute('src') || '') + '" alt="' + kacir(img.getAttribute('alt') || '') + '">'
            + (fc ? '<figcaption>' + kacir(fc.textContent) + '</figcaption>' : '') + '</figure>' : '';
        }
        if (ZENGIN_AT.test(c.nodeName)) return '';
        var ad = ZENGIN_ES[c.nodeName], ic = yaz(c);
        if (c.nodeName === 'SPAN') {
          var renk = renkSinifi(c);
          return renk ? '<span class="' + renk + '">' + ic + '</span>' : ic;
        }
        if (!ad) return ic;
        if (ad === 'br') return '<br>';
        if (ad === 'a') {
          var h = (c.getAttribute('href') || '').trim();
          return /^(https?:\/\/|mailto:|tel:|\/(?!\/))/i.test(h) ? '<a href="' + kacir(h) + '">' + ic + '</a>' : ic;
        }
        var hiza = /^(p|h2|h3)$/.test(ad) ? hizaSinifi(c) : '';
        return '<' + ad + (hiza ? ' class="' + hiza + '"' : '') + '>' + ic + '</' + ad + '>';
      }).join('');
    };
    return yaz(new DOMParser().parseFromString(html, 'text/html').body);
  };
  // PHP yazi_metni / yazi_ozet ile aynı: etiketsiz tek boşluklu metin, kelime sınırında kesilen özet
  var htmlMetni = function (html) {
    var d = new DOMParser().parseFromString(String(html).replace(/</g, ' <'), 'text/html');
    return (d.body.textContent || '').replace(/\s+/g, ' ').trim();
  };
  var yaziOzet = function (metin, limit) {
    if (metin.length <= limit) return metin;
    var kesit = metin.slice(0, limit), bosluk = kesit.lastIndexOf(' ');
    if (bosluk >= Math.floor(limit * 0.6)) kesit = kesit.slice(0, bosluk);
    return kesit.replace(/[ ,;:.!?-]+$/, '') + '…';
  };

  /* SSS kutusu: kayıtta <dl><dt>soru</dt><dd>yanıt</dd></dl>; editörde soru/yanıt alanlı düzenlenemez ada.
     Alanların adı yok, formla gönderilmez — metin gizli alana eşitlenirken kutu yeniden <dl>'e çevrilir. */
  var sssSatir = function (q, a) {
    var s = document.createElement('div');
    s.className = 'pzengin-sss__satir';
    s.setAttribute('data-sss-satir', '');
    s.innerHTML = '<input type="text" class="pf__girdi" placeholder="Soru" aria-label="Soru" data-sss-q>'
      + '<textarea class="pf__girdi" rows="2" placeholder="Yanıt" aria-label="Yanıt" data-sss-a></textarea>'
      + '<button type="button" class="pbtn pbtn--metin pbtn--kucuk pzengin-sss__sil" data-sss-sil><span>Soruyu sil</span></button>';
    s.querySelector('[data-sss-q]').value = q;
    s.querySelector('[data-sss-a]').value = a;
    return s;
  };
  // Görsel kutusu: kayıtta <figure><img src alt><figcaption>; editörde önizleme + açıklama/alt yazı alanları
  var gorselKutu = function (yol, url, alt, yazi) {
    var k = document.createElement('div');
    k.className = 'pzengin-gorsel';
    k.contentEditable = 'false';
    k.setAttribute('data-gorsel-kutu', '');
    k.setAttribute('data-yol', yol);
    k.innerHTML = '<img alt="">'
      + '<div class="pzengin-gorsel__alanlar">'
      + '<input type="text" class="pf__girdi" placeholder="Görsel açıklaması (zorunlu): görselde ne var?" aria-label="Görsel açıklaması" data-gorsel-alt>'
      + '<input type="text" class="pf__girdi" placeholder="Alt yazı (isteğe bağlı, görselin altında görünür)" aria-label="Alt yazı" data-gorsel-yazi>'
      + '<div class="pzengin-gorsel__butonlar"><button type="button" class="pbtn pbtn--ikincil pbtn--kucuk" data-gorsel-degistir><span>Değiştir</span></button>'
      + '<button type="button" class="pbtn pbtn--metin pbtn--kucuk" data-gorsel-kutu-kaldir><span>Görseli kaldır</span></button></div></div>';
    k.querySelector('img').src = url;
    k.querySelector('[data-gorsel-alt]').value = alt;
    k.querySelector('[data-gorsel-yazi]').value = yazi;
    return k;
  };
  var medyaAc = function (geriCagri) {
    if (!modal) return;
    hedef = null;
    gorselGeriCagri = geriCagri;
    $$('.pmedya', modal).forEach(function (m) { m.classList.remove('is-secili'); });
    $('[data-yukle-durum]', modal).textContent = '';
    modal.showModal();
  };
  // Metin gizli alana çevrilirken yeni öğeler bu belgede kurulur: görsel adresleri istek atmaz
  var cevrimBelgesi = document.implementation.createHTMLDocument('');

  var sssKutu = function (ciftler) {
    var k = document.createElement('div');
    k.className = 'pzengin-sss';
    k.contentEditable = 'false';
    k.setAttribute('data-sss-kutu', '');
    k.innerHTML = '<div class="pzengin-sss__bas"><strong>Sıkça Sorulan Sorular</strong>'
      + '<button type="button" class="pbtn pbtn--metin pbtn--kucuk" data-sss-kaldir><span>Kutuyu kaldır</span></button></div>'
      + '<div class="pzengin-sss__satirlar" data-sss-satirlar></div>'
      + '<button type="button" class="pbtn pbtn--ikincil pbtn--kucuk" data-sss-ekle><span>+ Soru ekle</span></button>';
    var yer = k.querySelector('[data-sss-satirlar]');
    ciftler.forEach(function (c) { yer.appendChild(sssSatir(c[0], c[1])); });
    return k;
  };

  // Renk adı ↔ boyama: düzenlerken renk <font color> olarak durur (tarayıcı iç içe rengi kendisi böler),
  // gizli alana yazılırken span.renk-* sınıfına çevrilir. Varsayılan renk işareti: rengi kaldır.
  var RENK_YOK = '#010203';
  var rgb = function (v) { var s = document.createElement('span'); s.style.color = v; return s.style.color; };
  var renkHex = function (ad) { var b = $('[data-hex][data-renk="' + ad + '"]'); return b ? b.getAttribute('data-hex') : ''; };
  var renkAdi = function (v) {
    var hedefRgb = rgb(v), ad = '';
    $$('[data-hex]').forEach(function (b) { if (rgb(b.getAttribute('data-hex')) === hedefRgb) ad = b.getAttribute('data-renk'); });
    return ad;
  };
  var HIZA = { center: 'hiza-orta', right: 'hiza-sag', justify: 'hiza-iki' };
  var kabukAt = function (el) { while (el.firstChild) el.parentNode.insertBefore(el.firstChild, el); el.remove(); };

  $$('[data-zengin]').forEach(function (kap) {
    var alan = $('.pzengin__alan', kap);
    var kaynak = $('[data-zengin-kaynak]', kap);
    var kodAlani = $('[data-zengin-kod]', kap);
    var taban = kap.getAttribute('data-taban') || '';
    // Kayıtlı metni editöre kurar: görsel ve SSS kutuları düzenlenebilir kutuya, renk sınıfı boyamaya çevrilir
    var kur = function () {
      $$('figure', alan).forEach(function (f) {
        var img = f.querySelector('img');
        if (!img) { f.remove(); return; }
        var src = img.getAttribute('src') || '';
        var yol = src.indexOf(taban + '/') === 0 ? src.slice(taban.length + 1) : src;
        var yazi = f.querySelector('figcaption');
        f.replaceWith(gorselKutu(yol, src.indexOf('assets/') === 0 ? taban + '/' + src : src, img.getAttribute('alt') || '', yazi ? yazi.textContent : ''));
      });
      // Kayıtlı SSS kutuları düzenlenebilir kutuya çevrilir (gizli alan olduğu gibi kalır: dokunmadan kaydet dosyayı değiştirmez)
      $$('dl', alan).forEach(function (dl) {
        var ciftler = [], soru = null;
        Array.prototype.forEach.call(dl.children, function (c) {
          if (c.tagName === 'DT') soru = c.textContent;
          else if (c.tagName === 'DD' && soru !== null) { ciftler.push([soru, c.textContent]); soru = null; }
        });
        dl.replaceWith(sssKutu(ciftler.length ? ciftler : [['', '']]));
      });
      $$('span[class]', alan).forEach(function (s) {
        var ad = renkSinifi(s).slice(6);
        if (!ad) return;
        var f = document.createElement('font');
        f.setAttribute('color', renkHex(ad));
        while (s.firstChild) f.appendChild(s.firstChild);
        s.replaceWith(f);
      });
    };
    kur();
    var esitle = function () {
      // Kutunun arkasına yazı eklendiyse kutu yine en alta
      var sonSss = $('[data-sss-kutu]', alan);
      if (sonSss && sonSss !== alan.lastElementChild) alan.appendChild(sonSss);
      var gercek = $$('[data-sss-kutu]', alan);
      var kopya = cevrimBelgesi.importNode(alan, true);
      $$('[data-sss-kutu]', kopya).forEach(function (k, i) {
        var dl = cevrimBelgesi.createElement('dl');
        $$('[data-sss-satir]', gercek[i]).forEach(function (s) {
          var q = $('[data-sss-q]', s).value.trim(), a = $('[data-sss-a]', s).value.trim();
          if (!q || !a) return;   // yarım soru kaydedilmez
          var dt = cevrimBelgesi.createElement('dt'), dd = cevrimBelgesi.createElement('dd');
          dt.textContent = q;
          dd.textContent = a;
          dl.appendChild(dt);
          dl.appendChild(dd);
        });
        k.replaceWith(dl);
      });
      var gorseller = $$('[data-gorsel-kutu]', alan);
      $$('[data-gorsel-kutu]', kopya).forEach(function (k, i) {
        var g = gorseller[i];
        var fig = cevrimBelgesi.createElement('figure');
        var img = cevrimBelgesi.createElement('img');
        img.setAttribute('src', g.getAttribute('data-yol'));
        img.setAttribute('alt', $('[data-gorsel-alt]', g).value.trim());
        fig.appendChild(img);
        var yazi = $('[data-gorsel-yazi]', g).value.trim();
        if (yazi) {
          var fc = cevrimBelgesi.createElement('figcaption');
          fc.textContent = yazi;
          fig.appendChild(fc);
        }
        k.replaceWith(fig);
      });
      // Boyama → renk sınıfı; tarayıcının yazdığı text-align → hizalama sınıfı
      $$('font[color], span[style]', kopya).forEach(function (f) {
        var ad = renkAdi(f.getAttribute('color') || f.style.color);
        if (!ad) { kabukAt(f); return; }
        var s = cevrimBelgesi.createElement('span');
        s.className = 'renk-' + ad;
        while (f.firstChild) s.appendChild(f.firstChild);
        f.replaceWith(s);
      });
      $$('[style]', kopya).forEach(function (el) {
        var h = el.style.textAlign;
        if (h) {
          el.classList.remove('hiza-orta', 'hiza-sag', 'hiza-iki');
          if (HIZA[h]) el.classList.add(HIZA[h]);
        }
        el.removeAttribute('style');
        if (!el.getAttribute('class')) el.removeAttribute('class');
      });
      kaynak.value = kopya.innerHTML;
    };
    var degisti = function () { esitle(); alan.dispatchEvent(new Event('input', { bubbles: true })); };
    var imlecBlogu = function () {
      var secim = window.getSelection(), blok = null;
      if (secim.rangeCount && alan.contains(secim.anchorNode)) {
        blok = secim.anchorNode;
        while (blok && blok.parentNode !== alan) blok = blok.parentNode;
      }
      return blok;
    };
    var imlecHucresi = function () {
      var secim = window.getSelection(), n = secim.rangeCount ? secim.anchorNode : null;
      if (!n || !alan.contains(n)) return null;
      var el = n.nodeType === 1 ? n : n.parentElement;
      return el.closest('td, th');
    };
    // Kutu imlecin olduğu paragrafın altına; sonrasında yazmaya devam edilebilsin diye boş paragraf
    var kutuYerlestir = function (kutu, blok) {
      if (blok && blok.isConnected) blok.after(kutu); else alan.appendChild(kutu);
      if (!kutu.nextElementSibling) {
        var p = document.createElement('p');
        p.innerHTML = '<br>';
        kutu.after(p);
      }
      degisti();
      var ilk = $('input', kutu);
      if (ilk) ilk.focus();
    };
    var durum = function () {
      $$('[data-komut]', kap).forEach(function (b) {
        var k = b.getAttribute('data-komut'), acik = false;
        if (!/^(p|h2|h3|bold|italic|underline|insertUnorderedList|insertOrderedList|justify(Left|Center|Right|Full))$/.test(k)) return;
        try {
          acik = /^(p|h2|h3)$/.test(k) ? String(document.queryCommandValue('formatBlock')).toLowerCase() === k : document.queryCommandState(k);
        } catch (e) { acik = false; }
        b.setAttribute('aria-pressed', acik ? 'true' : 'false');
      });
    };

    /* Açılır menüler (metin biçimi, renk, hizalama, tablo) */
    var menuKapat = function () {
      $$('[data-menu]', kap).forEach(function (m) { m.hidden = true; m.style.left = ''; m.style.right = ''; });
      $$('[data-acilir]', kap).forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
    };
    var menuAc = function (b) {
      var m = $('[data-menu="' + b.getAttribute('data-acilir') + '"]', kap);
      var acikti = !m.hidden;
      menuKapat();
      if (acikti) return;
      if (m.hasAttribute('data-menu') && m.getAttribute('data-menu') === 'tablo') {
        $('[data-tablo-islem]', m).hidden = !imlecHucresi();
      }
      m.hidden = false;
      b.setAttribute('aria-expanded', 'true');
      if (m.getBoundingClientRect().right > document.documentElement.clientWidth - 8) { m.style.left = 'auto'; m.style.right = '0'; }
    };
    document.addEventListener('mousedown', function (e) { if (!kap.contains(e.target)) menuKapat(); });

    // Tablo seçici: 8 × 8 ızgara, üzerine gelinen boyut altta yazılır
    var tabloSec = $('[data-tablo-sec]', kap);
    if (tabloSec) {
      var izgara = '';
      for (var r = 1; r <= 8; r++) for (var c = 1; c <= 8; c++) {
        izgara += '<button type="button" class="pzengin__hucre" data-komut="tabloEkle" data-satir="' + r + '" data-sutun="' + c + '" aria-label="' + r + ' satır, ' + c + ' sütunluk tablo"></button>';
      }
      tabloSec.innerHTML = '<div class="pzengin__izgara">' + izgara + '</div><p class="pzengin__boyut" data-tablo-boyut>Tablo ekle</p>';
      var boya = function (e) {
        var h = e.target.closest('.pzengin__hucre');
        if (!h) return;
        var rs = +h.getAttribute('data-satir'), cs = +h.getAttribute('data-sutun');
        $$('.pzengin__hucre', tabloSec).forEach(function (x) {
          x.classList.toggle('is-secili', +x.getAttribute('data-satir') <= rs && +x.getAttribute('data-sutun') <= cs);
        });
        $('[data-tablo-boyut]', tabloSec).textContent = rs + ' satır, ' + cs + ' sütun';
      };
      tabloSec.addEventListener('mouseover', boya);
      tabloSec.addEventListener('focusin', boya);
    }
    var tabloEkle = function (satir, sutun) {
      var blok = imlecBlogu();
      var t = document.createElement('table'), govde = document.createElement('tbody');
      for (var r = 0; r < satir; r++) {
        var tr = document.createElement('tr');
        for (var c = 0; c < sutun; c++) {
          var h = document.createElement(r === 0 && satir > 1 ? 'th' : 'td');   // ilk satır başlık
          h.innerHTML = '<br>';
          tr.appendChild(h);
        }
        govde.appendChild(tr);
      }
      t.appendChild(govde);
      if (blok && blok.isConnected && blok.textContent.trim() === '' && blok.tagName === 'P') blok.replaceWith(t);
      else if (blok && blok.isConnected) blok.after(t);
      else alan.appendChild(t);
      if (!t.nextElementSibling) { var p = document.createElement('p'); p.innerHTML = '<br>'; t.after(p); }
      var ilk = t.querySelector('th, td'), aralik = document.createRange();
      aralik.setStart(ilk, 0);
      aralik.collapse(true);
      window.getSelection().removeAllRanges();
      window.getSelection().addRange(aralik);
    };
    var tabloIslem = function (islem, b) {
      var hucre = imlecHucresi();
      if (!hucre) return false;
      var tr = hucre.parentElement, tablo = hucre.closest('table'), sira = Array.prototype.indexOf.call(tr.children, hucre);
      var satirlar = $$('tr', tablo);
      if (islem === 'satir') {
        var yeni = document.createElement('tr');
        Array.prototype.forEach.call(tr.children, function () { var h = document.createElement('td'); h.innerHTML = '<br>'; yeni.appendChild(h); });
        if (tr.parentElement.tagName === 'THEAD') { var g = tablo.tBodies[0] || tablo.appendChild(document.createElement('tbody')); g.insertBefore(yeni, g.firstChild); }
        else tr.after(yeni);
      } else if (islem === 'sutun') {
        satirlar.forEach(function (s) {
          var ref = s.children[Math.min(sira, s.children.length - 1)];
          var h = document.createElement(ref && ref.tagName === 'TH' ? 'th' : 'td');
          h.innerHTML = '<br>';
          if (ref) ref.after(h); else s.appendChild(h);
        });
      } else if (islem === 'satir-sil') {
        tr.remove();
      } else if (islem === 'sutun-sil') {
        satirlar.forEach(function (s) { if (s.children[sira]) s.children[sira].remove(); if (!s.children.length) s.remove(); });
      } else if (islem === 'sil') {
        if (!ikiAsamali(b, 'Tablo silinsin mi? Tekrar tıklayın')) return true;
        tablo.remove();
      }
      if (tablo.isConnected && !$('td, th', tablo)) tablo.remove();
      menuKapat();
      return false;
    };

    /* HTML kod görünümü: gizli alan metni düz yazı olarak düzenlenir, dönüşte izinli etiketlere indirgenir */
    var kodAcik = false;
    var kodBoyu = function () { kodAlani.style.height = 'auto'; kodAlani.style.height = kodAlani.scrollHeight + 2 + 'px'; };
    var kodGorunumu = function (b) {
      kodAcik = !kodAcik;
      if (kodAcik) {
        esitle();
        kodAlani.value = kaynak.value.replace(/(<\/(p|h2|h3|ul|ol|dl|figure|table)>)(?!\n)/g, '$1\n');
      } else {
        alan.innerHTML = zenginSuz(kodAlani.value, true) || '<p><br></p>';
        kur();
        esitle();
      }
      alan.hidden = kodAcik;
      kodAlani.hidden = !kodAcik;
      b.setAttribute('aria-pressed', kodAcik ? 'true' : 'false');
      $$('.pzengin__dugme', kap).forEach(function (d) {
        if (!/^(kod|tamEkran)$/.test(d.getAttribute('data-komut'))) d.disabled = kodAcik;
      });
      if (kodAcik) { kodBoyu(); kodAlani.focus(); } else alan.focus();
    };
    kodAlani.addEventListener('input', function () { kaynak.value = kodAlani.value; kodBoyu(); });   // form ve SEO puanı gizli alandan okur

    var tamEkran = function (b) {
      var acik = kap.classList.toggle('pzengin--tam');
      document.documentElement.classList.toggle('pzengin-tam-acik', acik);
      b.setAttribute('aria-pressed', acik ? 'true' : 'false');
      b.setAttribute('aria-label', acik ? 'Tam ekrandan çık' : 'Tam ekran');
      b.setAttribute('title', acik ? 'Tam ekrandan çık' : 'Tam ekran');
      (kodAcik ? kodAlani : alan).focus();
    };
    kap.addEventListener('keydown', function (e) {
      if (e.key !== 'Escape') return;
      if ($$('[data-menu]', kap).some(function (m) { return !m.hidden; })) { menuKapat(); e.preventDefault(); return; }
      if (kap.classList.contains('pzengin--tam')) { tamEkran($('[data-komut="tamEkran"]', kap)); e.preventDefault(); }
    });

    alan.addEventListener('input', esitle);
    alan.addEventListener('keyup', durum);
    alan.addEventListener('mouseup', durum);
    alan.addEventListener('focus', function () {
      document.execCommand('defaultParagraphSeparator', false, 'p');
      document.execCommand('styleWithCSS', false, false);   // renk <font color> olarak yazılsın
      if (alan.innerHTML.trim() === '') alan.innerHTML = '<p><br></p>';
    });
    // Düğmeye basınca metindeki seçim kaybolmasın
    kap.addEventListener('mousedown', function (e) { if (e.target.closest('[data-komut],[data-acilir]')) e.preventDefault(); });
    kap.addEventListener('click', function (e) {
      var gb = e.target.closest('[data-gorsel-degistir],[data-gorsel-kutu-kaldir]');
      if (gb) {
        var gk = gb.closest('[data-gorsel-kutu]');
        if (gb.hasAttribute('data-gorsel-kutu-kaldir')) {
          if (!ikiAsamali(gb, 'Görsel kaldırılsın mı? Tekrar tıklayın')) return;
          gk.remove();
          degisti();
        } else {
          medyaAc(function (yol, url) {
            gk.setAttribute('data-yol', yol);
            gk.querySelector('img').src = url;
            degisti();
          });
        }
        return;
      }
      var sb = e.target.closest('[data-sss-ekle],[data-sss-sil],[data-sss-kaldir]');
      if (sb) {
        var kutu = sb.closest('[data-sss-kutu]');
        if (sb.hasAttribute('data-sss-ekle')) {
          var yeniSatir = sssSatir('', '');
          $('[data-sss-satirlar]', kutu).appendChild(yeniSatir);
          $('[data-sss-q]', yeniSatir).focus();
        } else if (sb.hasAttribute('data-sss-sil')) {
          var satir = sb.closest('[data-sss-satir]');
          if ($$('[data-sss-satir]', kutu).length > 1) satir.remove();
          else { $('[data-sss-q]', satir).value = ''; $('[data-sss-a]', satir).value = ''; }
        } else {
          if (!ikiAsamali(sb, 'Kutu silinsin mi? Tekrar tıklayın')) return;
          kutu.remove();
        }
        degisti();
        return;
      }
      var ab = e.target.closest('[data-acilir]');
      if (ab) { menuAc(ab); return; }
      var b = e.target.closest('[data-komut]');
      if (!b) return;
      var k = b.getAttribute('data-komut');
      if (k === 'kod') { menuKapat(); kodGorunumu(b); return; }
      if (k === 'tamEkran') { menuKapat(); tamEkran(b); return; }
      if (k === 'sss') {   // SSS yazının sonunda tek kutu: varsa ona götürür
        var sssVar = $('[data-sss-kutu]', alan);
        if (sssVar) {
          sssVar.scrollIntoView({ block: 'center' });
          $('[data-sss-q]', sssVar).focus();
          return;
        }
        var sssYeni = sssKutu([['', '']]);
        alan.appendChild(sssYeni);
        degisti();
        $('[data-sss-q]', sssYeni).focus();
        return;
      }
      if (k === 'gorsel') {   // imlecin yeri önce alınır: medya penceresi odağı alır
        var gorselBlogu = imlecBlogu();
        medyaAc(function (yol, url) { kutuYerlestir(gorselKutu(yol, url, '', ''), gorselBlogu); });
        return;
      }
      if (k === 'tablo') {
        if (tabloIslem(b.getAttribute('data-tablo'), b)) return;
        degisti();
        alan.focus();
        return;
      }
      menuKapat();
      alan.focus();
      if (k === 'p' || k === 'h2' || k === 'h3') {
        document.execCommand('formatBlock', false, '<' + k + '>');
      } else if (k === 'tabloEkle') {
        tabloEkle(+b.getAttribute('data-satir'), +b.getAttribute('data-sutun'));
      } else if (k === 'renk') {
        var ad = b.getAttribute('data-renk');
        document.execCommand('styleWithCSS', false, false);
        document.execCommand('foreColor', false, ad ? renkHex(ad) : RENK_YOK);
        if (!ad) $$('font', alan).forEach(function (f) { if (rgb(f.getAttribute('color')) === rgb(RENK_YOK)) kabukAt(f); });
      } else if (k === 'createLink') {
        var secim = window.getSelection();
        var aralik = secim.rangeCount ? secim.getRangeAt(0).cloneRange() : null;
        var adres = window.prompt('Bağlantı adresi (ör. https://… ya da /iletisim)', 'https://');
        alan.focus();
        if (aralik) { secim.removeAllRanges(); secim.addRange(aralik); }
        if (!adres || adres.trim() === 'https://') return;
        document.execCommand('createLink', false, adres.trim());
      } else {
        document.execCommand(k, false, null);
      }
      alan.dispatchEvent(new Event('input', { bubbles: true }));   // kaydedilmemiş değişiklik + SEO puanı
      durum();
    });
    alan.addEventListener('paste', function (e) {
      var veri = e.clipboardData;
      if (!veri || e.target.closest('[data-sss-kutu],[data-gorsel-kutu]')) return;   // soru/yanıt alanına düz yapıştırma
      e.preventDefault();
      var html = veri.getData('text/html');
      document.execCommand('insertHTML', false, html ? zenginSuz(html)
        : veri.getData('text/plain').split(/\n\s*\n/).map(function (p) { return '<p>' + kacir(p.trim()).replace(/\n/g, '<br>') + '</p>'; }).join(''));
    });
  });

  /* ── 11. SSS konuları ──────────────────────────────────────────────────────
     Konu listesi üstte sekmelere dönüşür: + yeni konu ekler, seçili konunun adı/ikonu
     altında düzenlenir, "Konuyu sil" konuyu ve sorularını kaldırır. Soru listesinde
     yalnız seçili konunun soruları görünür; eklenen soru o konuya girer. */
  var konuListe = $('[data-liste-kimlik="sss-konular"]');
  var soruListe = $('[data-liste-kimlik="sss-sorular"]');
  if (konuListe && soruListe) {
    var konuAlan = konuListe.closest('.pf') || konuListe;
    var soruKap = soruListe.querySelector(':scope > [data-liste-ogeler]');
    var aktifKonu = null;
    var konular = function () { return satirlar(konuListe); };
    var sorular = function () { return satirlar(soruListe); };
    var anahtarOf = function (s) { return $('[data-konu-anahtar]', s).value; };
    var adOf = function (s) { var g = $('.pf--metin input', s); return (g && g.value.trim()) || 'Yeni konu'; };
    var konusu = function (s) { var g = $('[data-sss-grup]', s); return g ? g.value : ''; };
    konuListe.classList.add('psss-konular');
    soruListe.classList.add('psss-sorular');

    var sekmeler = document.createElement('div');
    sekmeler.className = 'psekmeler psss-sekmeler';
    sekmeler.setAttribute('role', 'tablist');
    sekmeler.setAttribute('aria-label', 'SSS konuları');
    konuAlan.parentNode.insertBefore(sekmeler, konuAlan);

    var konuArac = document.createElement('div');
    konuArac.className = 'psss-konu-arac';
    konuArac.innerHTML = '<button type="button" class="pbtn pbtn--ikincil pbtn--kucuk"><span>Konuyu sil</span></button>';
    var silDugme = konuArac.firstChild;
    konuAlan.parentNode.insertBefore(konuArac, konuAlan.nextSibling);

    var bosNot = document.createElement('p');
    bosNot.className = 'pf__ipucu';
    bosNot.textContent = 'Bu konuda henüz soru yok. “Soru ekle” ile ilk soruyu yazın.';
    soruKap.parentNode.insertBefore(bosNot, soruKap);

    // İngilizce ekranda liste kilitli (ekle düğmesi çizilmez): konu ekleme/silme Türkçe ekrandan
    var kilitli = !konuListe.querySelector(':scope > [data-liste-ekle]');
    if (kilitli) konuArac.hidden = true;

    // Soruların "Konu" seçimleri güncel konu listesinden kurulur (yeni/yeniden adlandırılan konu dahil)
    var secenekler = function () {
      var liste = konular();
      $$('[data-sss-grup]', soruKap).forEach(function (sel) {
        var deger = sel.value;
        sel.innerHTML = '';
        liste.forEach(function (s) {
          var o = document.createElement('option');
          o.value = anahtarOf(s);
          o.textContent = adOf(s);
          sel.appendChild(o);
        });
        sel.value = deger;
      });
    };

    var ciz = function () {
      var liste = konular();
      if (!liste.some(function (s) { return anahtarOf(s) === aktifKonu; })) aktifKonu = liste.length ? anahtarOf(liste[0]) : null;
      sekmeler.innerHTML = '';
      liste.forEach(function (s) {
        var k = anahtarOf(s);
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'psekme' + (k === aktifKonu ? ' psekme--aktif' : '');
        b.setAttribute('role', 'tab');
        b.setAttribute('aria-selected', k === aktifKonu ? 'true' : 'false');
        b.setAttribute('data-konu', k);
        b.innerHTML = '<span></span><span class="prozet"></span>';
        b.firstChild.textContent = adOf(s);
        b.lastChild.textContent = sorular().filter(function (q) { return konusu(q) === k; }).length;
        sekmeler.appendChild(b);
        s.hidden = k !== aktifKonu;
      });
      if (!kilitli) {
        var ekle = document.createElement('button');
        ekle.type = 'button';
        ekle.className = 'psekme psss-ekle';
        ekle.setAttribute('aria-label', 'Konu ekle');
        ekle.title = 'Konu ekle';
        ekle.textContent = '+';
        ekle.disabled = liste.length >= (parseInt(konuListe.getAttribute('data-max'), 10) || 12);
        sekmeler.appendChild(ekle);
      }

      var gorunen = sorular().filter(function (q) { q.hidden = konusu(q) !== aktifKonu; return !q.hidden; });
      gorunen.forEach(function (q, i) {
        var yk = $('[data-satir-yukari]', q), as = $('[data-satir-asagi]', q);
        if (yk) yk.disabled = i === 0;
        if (as) as.disabled = i === gorunen.length - 1;
      });
      bosNot.hidden = gorunen.length > 0;
      silDugme.disabled = liste.length <= 1;
    };

    sekmeler.addEventListener('click', function (e) {
      var b = e.target.closest('button');
      if (!b || b.disabled) return;
      if (b.classList.contains('psss-ekle')) {
        konuListe.querySelector(':scope > [data-liste-ekle]').click();
        var yeni = konular().pop();
        $('[data-konu-anahtar]', yeni).value = 'yeni-' + Date.now().toString(36);
        aktifKonu = anahtarOf(yeni);
        secenekler();
        ciz();
        var ad = $('.pf--metin input', yeni);
        if (ad) ad.focus();
        return;
      }
      aktifKonu = b.getAttribute('data-konu');
      ciz();
      var akt = sekmeler.querySelector('.psekme--aktif');
      if (akt) akt.focus();
    });

    silDugme.addEventListener('click', function () {
      if (silDugme.disabled) return;
      var adet = sorular().filter(function (q) { return konusu(q) === aktifKonu; }).length;
      if (!ikiAsamali(silDugme, adet ? 'Konu ve ' + adet + ' soru silinecek, tekrar tıklayın' : 'Silmek için tekrar tıklayın')) return;
      var silinen = aktifKonu;
      sorular().forEach(function (q) { if (konusu(q) === silinen) q.remove(); });
      konular().forEach(function (s) { if (anahtarOf(s) === silinen) s.remove(); });
      aktifKonu = null;
      listeGuncelle(konuListe);
      listeGuncelle(soruListe);
      secenekler();
      ciz();
      kirlet();
    });

    // Konu adı yazıldıkça sekme ve seçimler güncellenir; soru başka konuya taşınınca listeden çıkar
    konuListe.addEventListener('input', function () { secenekler(); ciz(); });
    soruListe.addEventListener('change', function (e) { if (e.target.hasAttribute('data-sss-grup')) ciz(); });

    // Yukarı/aşağı yalnız seçili konunun görünen soruları arasında (genel liste kodundan önce yakalanır)
    window.addEventListener('click', function (e) {
      var b = e.target.closest && e.target.closest('[data-satir-yukari],[data-satir-asagi]');
      if (!b || b.disabled || !soruKap.contains(b)) return;
      var satir = b.closest('[data-satir]');
      if (satir.parentNode !== soruKap) return;
      e.preventDefault();
      e.stopPropagation();
      var gorunen = sorular().filter(function (q) { return !q.hidden; });
      var i = gorunen.indexOf(satir);
      if (b.hasAttribute('data-satir-yukari') && i > 0) soruKap.insertBefore(satir, gorunen[i - 1]);
      else if (b.hasAttribute('data-satir-asagi') && i < gorunen.length - 1) soruKap.insertBefore(satir, gorunen[i + 1].nextSibling);
      kirlet();
      b.focus();
    }, true);

    // Eklenen soru seçili konuya girer; her ekleme/silme/taşımada görünüm yenilenir
    new MutationObserver(function (kayitlar) {
      kayitlar.forEach(function (k) {
        Array.prototype.forEach.call(k.addedNodes, function (n) {
          if (n.nodeType !== 1 || !n.hasAttribute('data-satir') || n.hasAttribute('data-konu-atandi')) return;
          n.setAttribute('data-konu-atandi', '');
          if ($('[data-konu-anahtar]', n)) return;
          secenekler();
          var sel = $('[data-sss-grup]', n);
          if (sel && aktifKonu && $('input[name$="[__k]"]', n).value === '') sel.value = aktifKonu;
        });
      });
      ciz();
    }).observe(soruKap, { childList: true });

    ciz();
  }

  /* ── 12. Tarih seçici ────────────────────────────────────────────────────
     Tarayıcının takvimi yerine panel dilinde açılır takvim; değer gizli alanda YYYY-AA-GG. */
  var AYLAR = ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
  var GUN_ADLARI = ['Pzt', 'Sal', 'Çar', 'Per', 'Cum', 'Cmt', 'Paz'];
  var ikiHane = function (n) { return (n < 10 ? '0' : '') + n; };
  var isoYap = function (d) { return d.getFullYear() + '-' + ikiHane(d.getMonth() + 1) + '-' + ikiHane(d.getDate()); };
  var isoOku = function (s) {
    var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(s || '');
    return m ? new Date(+m[1], +m[2] - 1, +m[3]) : null;
  };

  $$('[data-tarih]').forEach(function (kap) {
    var deger = $('[data-tarih-deger]', kap);
    var dugme = $('[data-tarih-dugme]', kap);
    var yazi = $('[data-tarih-yazi]', kap);
    var panel = $('[data-tarih-panel]', kap);
    var gorunen = new Date();

    var yaz = function () {
      var d = isoOku(deger.value);
      yazi.textContent = d ? d.getDate() + ' ' + AYLAR[d.getMonth()] + ' ' + d.getFullYear() : 'Tarih seçin';
    };
    var ciz = function () {
      var secili = deger.value, bugun = isoYap(new Date());
      var yil = gorunen.getFullYear(), ay = gorunen.getMonth();
      var bosluk = (new Date(yil, ay, 1).getDay() + 6) % 7, gunSayisi = new Date(yil, ay + 1, 0).getDate();
      var h = '<div class="ptarih__bas">'
        + '<button type="button" class="ptarih__ok" data-ay="-12" aria-label="Önceki yıl">«</button>'
        + '<button type="button" class="ptarih__ok" data-ay="-1" aria-label="Önceki ay">‹</button>'
        + '<strong aria-live="polite">' + AYLAR[ay] + ' ' + yil + '</strong>'
        + '<button type="button" class="ptarih__ok" data-ay="1" aria-label="Sonraki ay">›</button>'
        + '<button type="button" class="ptarih__ok" data-ay="12" aria-label="Sonraki yıl">»</button></div>'
        + '<div class="ptarih__izgara">';
      GUN_ADLARI.forEach(function (g) { h += '<span class="ptarih__gun-adi">' + g + '</span>'; });
      for (var i = 0; i < bosluk; i++) h += '<span></span>';
      for (var g = 1; g <= gunSayisi; g++) {
        var iso = yil + '-' + ikiHane(ay + 1) + '-' + ikiHane(g);
        h += '<button type="button" class="ptarih__gun' + (iso === secili ? ' is-secili' : '') + (iso === bugun ? ' is-bugun' : '') + '"'
          + ' data-gun="' + iso + '" aria-label="' + g + ' ' + AYLAR[ay] + ' ' + yil + '"' + (iso === secili ? ' aria-pressed="true"' : '') + '>' + g + '</button>';
      }
      h += '</div><div class="ptarih__alt"><button type="button" class="pbtn pbtn--metin pbtn--kucuk" data-gun="' + bugun + '">Bugün</button></div>';
      panel.innerHTML = h;
    };
    var kapat = function () {
      panel.hidden = true;
      dugme.setAttribute('aria-expanded', 'false');
    };

    dugme.addEventListener('click', function () {
      if (!panel.hidden) { kapat(); return; }
      gorunen = isoOku(deger.value) || new Date();
      gorunen.setDate(1);
      ciz();
      panel.hidden = false;
      dugme.setAttribute('aria-expanded', 'true');
      var odak = $('.is-secili', panel) || $('.is-bugun', panel) || $('.ptarih__gun', panel);
      if (odak) odak.focus();
    });
    panel.addEventListener('click', function (e) {
      var b = e.target.closest('button');
      if (!b) return;
      if (b.hasAttribute('data-ay')) {
        var adim = b.getAttribute('data-ay');
        gorunen.setMonth(gorunen.getMonth() + parseInt(adim, 10));
        ciz();
        $('[data-ay="' + adim + '"]', panel).focus();
        return;
      }
      deger.value = b.getAttribute('data-gun');
      deger.dispatchEvent(new Event('change', { bubbles: true }));
      yaz();
      kapat();
      dugme.focus();
      kirlet();
    });
    document.addEventListener('click', function (e) { if (!panel.hidden && !kap.contains(e.target)) kapat(); });
    kap.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !panel.hidden) { e.preventDefault(); kapat(); dugme.focus(); }
    });
    yaz();
  });

  // İleri tarihli yazıda yayın düğmesi "Zamanla" olur (blog: tarih o gün gelince yazı kendiliğinden yayına girer)
  var zamanlaDugmeleri = $$('[data-zamanla]');
  var yayinTarihi = form && $('[data-tarih-deger]', form);
  if (zamanlaDugmeleri.length && yayinTarihi) {
    var zamanlaYaz = function () {
      var ileri = yayinTarihi.value > isoYap(new Date());
      zamanlaDugmeleri.forEach(function (b) { b.textContent = b.getAttribute(ileri ? 'data-zamanla' : 'data-etiket'); });
    };
    yayinTarihi.addEventListener('change', zamanlaYaz);
    zamanlaYaz();
  }

  /* ── 8. SEO puanı — yazdıkça güncellenir ──────────────────────────────────
     KURALLAR admin/cekirdek/seo.php → seo_puani() ile BİREBİR AYNI; biri değişirse
     ikisi birlikte değişir. Sayfa metni formdaki [data-seo-metin] alanlarından,
     görsel açıklamaları [data-seo-alt] alanlarından okunur. */
  var seoSade = function (s) {
    return String(s || '').replace(/\*/g, '').toLocaleLowerCase('tr')
      .replace(/ı/g, 'i').replace(/ş/g, 's').replace(/ğ/g, 'g').replace(/ü/g, 'u').replace(/ö/g, 'o').replace(/ç/g, 'c')
      .replace(/â/g, 'a').replace(/î/g, 'i').replace(/û/g, 'u');
  };
  var seoSlug = function (s) { return seoSade(s).replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, ''); };

  function seoPuani(g) {
    var odak = seoSade(g.odak).trim();
    var baslik = String(g.baslik || '').trim();
    var aciklama = String(g.aciklama || '').trim();
    var metin = String(g.metin || '');
    var b = baslik.length;
    var a = aciklama.length;
    var k = [];

    k.push(odak === ''
      ? ['kotu', 'Odak anahtar kelime girilmedi. Sayfanın Google’da hangi aramada çıkmasını istediğinizi yazın.']
      : ['iyi', 'Odak anahtar kelime belirlendi.']);
    k.push(b === 0 ? ['kotu', 'Google başlığı boş.']
      : b < 30 ? ['orta', 'Google başlığı kısa (' + b + ' karakter); 50–60 karakter idealdir.']
      : b <= 60 ? ['iyi', 'Google başlığının uzunluğu uygun (' + b + ' karakter).']
      : b <= 70 ? ['orta', 'Google başlığı biraz uzun (' + b + ' karakter); sonu kesilebilir.']
      : ['kotu', 'Google başlığı çok uzun (' + b + ' karakter); Google kısaltarak gösterir.']);
    k.push(a === 0 ? ['kotu', 'Google açıklaması boş.']
      : a < 70 ? ['kotu', 'Google açıklaması çok kısa (' + a + ' karakter); 120–155 karakter idealdir.']
      : a < 120 ? ['orta', 'Google açıklaması kısa (' + a + ' karakter); 120–155 karakter idealdir.']
      : a <= 155 ? ['iyi', 'Google açıklamasının uzunluğu uygun (' + a + ' karakter).']
      : a <= 175 ? ['orta', 'Google açıklaması biraz uzun (' + a + ' karakter); sonu kesilebilir.']
      : ['kotu', 'Google açıklaması çok uzun (' + a + ' karakter).']);

    if (odak !== '') {
      k.push(seoSade(baslik).indexOf(odak) !== -1
        ? ['iyi', 'Odak kelime Google başlığında geçiyor.'] : ['kotu', 'Odak kelime Google başlığında geçmiyor.']);
      k.push(seoSade(aciklama).indexOf(odak) !== -1
        ? ['iyi', 'Odak kelime Google açıklamasında geçiyor.'] : ['orta', 'Odak kelime Google açıklamasında geçmiyor.']);
      var adres = String(g.adres || '').replace(/^\/+|\/+$/g, '');
      if (adres !== '') {
        k.push(seoSade(adres).indexOf(seoSlug(odak)) !== -1
          ? ['iyi', 'Odak kelime sayfa adresinde geçiyor.'] : ['orta', 'Odak kelime sayfa adresinde geçmiyor.']);
      }
      if (String(g.h1 || '').trim() !== '') {
        k.push(seoSade(g.h1).indexOf(odak) !== -1
          ? ['iyi', 'Odak kelime sayfanın ana başlığında geçiyor.'] : ['orta', 'Odak kelime sayfanın ana başlığında geçmiyor.']);
      }
      var n = seoSade(metin).split(odak).length - 1;
      k.push(n >= 2 ? ['iyi', 'Odak kelime sayfa metninde ' + n + ' kez geçiyor.']
        : n === 1 ? ['orta', 'Odak kelime sayfa metninde yalnız bir kez geçiyor.']
        : ['kotu', 'Odak kelime sayfa metninde hiç geçmiyor.']);
    }

    var kelime = metin.replace(/\*/g, '').trim().split(/\s+/).filter(Boolean).length;
    k.push(kelime >= 300 ? ['iyi', 'Sayfada ' + kelime + ' kelime metin var.']
      : kelime >= 150 ? ['orta', 'Sayfa metni kısa (' + kelime + ' kelime); 300 kelime ve üzeri Google için daha güçlüdür.']
      : ['kotu', 'Sayfa metni çok kısa (' + kelime + ' kelime).']);

    if (g.alt_toplam > 0) {
      k.push(g.alt_bos === 0 ? ['iyi', 'Tüm görsellerin açıklaması yazılmış.'] : ['orta', g.alt_bos + ' görselin açıklaması boş.']);
    }
    if (baslik !== '') {
      var bs = seoSade(baslik).trim();
      var ayni = (g.diger || []).some(function (t) { return seoSade(t).trim() === bs; });
      k.push(ayni ? ['kotu', 'Bu Google başlığı başka bir sayfada da kullanılıyor.'] : ['iyi', 'Google başlığı sitede tek.']);
    }

    var deger = { iyi: 1, orta: 0.5, kotu: 0 };
    var puan = Math.round(k.reduce(function (t, x) { return t + deger[x[0]]; }, 0) / k.length * 100);
    return {
      puan: puan,
      durum: puan >= 80 ? 'iyi' : (puan >= 50 ? 'orta' : 'kotu'),
      kontroller: k.map(function (x) { return { durum: x[0], metin: x[1] }; })
    };
  }

  var seoKutu = $('[data-seo]');
  if (seoKutu && form) {
    var seoAyar = JSON.parse(seoKutu.getAttribute('data-seo'));
    var DURUM_AD = { iyi: 'İyi', orta: 'Geliştirilebilir', kotu: 'Zayıf' };
    var SIRA = { kotu: 0, orta: 1, iyi: 2 };
    var disarida = function (el) { return !el.closest('[data-seo-disi]'); };
    var alanDegeri = function (ad, yedek) {
      var el = ad ? form.elements.namedItem(ad) : null;
      if (el && el.hasAttribute && el.hasAttribute('data-zengin-kaynak')) return yaziOzet(htmlMetni(el.value), 155);   // blog: metnin ilk cümleleri
      return el && 'value' in el ? el.value : yedek;
    };

    var seoGuncelle = function () {
      var g0 = seoAyar.girdi;
      var ad = seoAyar.adlar || {};
      var g = {};
      Object.keys(g0).forEach(function (x) { g[x] = g0[x]; });
      ['odak', 'baslik', 'aciklama', 'h1', 'baslik_yedek', 'aciklama_yedek'].forEach(function (r) { g[r] = alanDegeri(ad[r], g0[r]); });
      if (ad.h1_2) g.h1 = (String(g.h1) + ' ' + alanDegeri(ad.h1_2, '')).trim();   // iki tonlu başlık (seo.php ile aynı)
      // Sitede görünen hâli (seo.php → sema_seo_girdisi ile aynı): başlık şablonla, boş açıklama varsayılanla
      if (ad.baslik) {
        var ham = String(g.baslik).trim() || String(g.baslik_yedek || '').trim(), sablon = seoAyar.sablon || '%s';
        g.baslik = ham === '' ? (seoAyar.marka || '') : (sablon.indexOf('%s') !== -1 ? sablon.split('%s').join(ham) : ham);
      }
      if (ad.aciklama && String(g.aciklama).trim() === '') g.aciklama = String(g.aciklama_yedek || '').trim() || seoAyar.varsayilan || '';
      if (ad.adres) g.adres = '/' + seoSlug(alanDegeri(ad.adres, ''));
      if (!g0.sabit_metin) {
        g.metin = $$('[data-seo-metin]', form).filter(disarida).map(function (el) { return el.hasAttribute('data-zengin-kaynak') ? htmlMetni(el.value) : el.value; }).join(' ');
        // seo.php › sema_seo_girdisi ile aynı: sayfada basılan ilgili içerik (hizmet satırları, sorular…)
        if (g0.ek_metin) g.metin = (g.metin + ' ' + g0.ek_metin).trim();
        var altlar = $$('[data-seo-alt]', form).filter(disarida);
        g.alt_toplam = altlar.length;
        g.alt_bos = altlar.filter(function (el) { return el.value.trim() === ''; }).length;
      }

      var s = seoPuani(g);
      var puanEl = $('[data-seo-puan]');
      puanEl.textContent = s.puan;
      puanEl.className = 'pseo__puan pseo__puan--' + s.durum;
      $('[data-seo-durum]').textContent = 'SEO puanı: ' + DURUM_AD[s.durum];
      var yol = String(g.adres || '').replace(/^\/+|\/+$/g, '');
      $('[data-seo-url]', seoKutu).textContent = seoAyar.alan + '/' + yol;
      $('[data-seo-baslik]', seoKutu).textContent = String(g.baslik).replace(/\*/g, '') || 'Başlık girilmedi';
      $('[data-seo-aciklama]', seoKutu).textContent = String(g.aciklama) || 'Açıklama girilmedi';
      var liste = $('[data-seo-liste]');
      liste.textContent = '';
      s.kontroller.sort(function (x, y) { return SIRA[x.durum] - SIRA[y.durum]; }).forEach(function (x) {
        var li = document.createElement('li');
        li.className = 'pseo__kontrol pseo__kontrol--' + x.durum;
        li.textContent = x.metin;
        liste.appendChild(li);
      });
    };

    var seoZaman = null;
    var seoTetik = function () { clearTimeout(seoZaman); seoZaman = setTimeout(seoGuncelle, 200); };
    form.addEventListener('input', seoTetik);
    form.addEventListener('change', seoTetik);
    // Liste satırı ekleme/kaldırma yakalama evresinde durduruluyor; aynı evrede dinlenir.
    document.addEventListener('click', function (e) {
      if (e.target.closest('[data-satir-sil],[data-liste-ekle]')) seoTetik();
    }, true);
  }

  /* ── 9. Sayfa adresi: yazılanı adres biçimine çevir ───────────────────── */
  document.addEventListener('change', function (e) {
    var g = e.target.closest('[data-slug-girdi]');
    if (g) g.value = seoSlug(g.value);
  });

  /* ── 11. Site Ayarları › Site Kimliği: Google önizlemesi yazdıkça güncellenir ── */
  var sOn = $('[data-site-onizleme]');
  if (sOn && form) {
    var sDeger = function (ad) { var el = form.elements.namedItem(ad); return el && 'value' in el ? el.value : ''; };
    form.addEventListener('input', function () {
      var sablon = sDeger('f[site][seo][baslik_sablonu]') || '%s';
      var ana = sOn.getAttribute('data-ana');
      $('[data-o-ad]', sOn).textContent = sDeger('f[site][brand][name]');
      $('[data-o-adres]', sOn).textContent = sDeger('f[site][seo][site_adresi]').trim().replace(/\/+$/, '') + '/';
      $('[data-o-baslik]', sOn).textContent = sablon.indexOf('%s') !== -1 ? sablon.split('%s').join(ana) : ana;
      $('[data-o-aciklama]', sOn).textContent = sOn.getAttribute('data-aciklama') || sDeger('f[site][seo][varsayilan_aciklama]');
    });
  }

  /* ── 12. Header ekranı: önizlemedeki yazılar yazdıkça güncellenir (boşsa üç nokta) ── */
  if (form && $('[data-canli]')) {
    form.addEventListener('input', function (e) {
      if (!e.target.name) return;
      $$('[data-canli]').forEach(function (s) {
        if (s.getAttribute('data-canli') === e.target.name) s.textContent = e.target.value.trim() || '…';
      });
    });
  }

  /* ── 10. Galeri: kategoriye göre süz, "Galeriye ekle" ──────────────────────
     Kategoriler dış listenin satırları, fotoğraflar her satırın kare ızgarası. Eklenen
     görsel seçilen kategorinin en başına yeni kare olarak girer; kayıt normal akışla. */
  $$('[data-galeri]').forEach(function (g) {
    var liste = g.closest('[data-liste]');
    var secim = $('[data-galeri-kategori]', g);
    var cipler = $('[data-galeri-cipler]', g);
    var durum = $('[data-galeri-durum]', g);
    var alan = $('[data-gorsel]', g);
    var filtre = -1;
    var ad = function (s, i) {
      var b = s.querySelector(':scope > summary [data-satir-baslik]');
      return (b && b.textContent.trim()) || 'Kategori ' + (i + 1);
    };
    var kareListesi = function (s) { return s.querySelector('.pliste--izgara'); };

    function ciz() {
      var gs = satirlar(liste);
      var onceki = secim.value;
      var toplam = 0;
      secim.textContent = '';
      cipler.textContent = '';
      if (filtre >= gs.length) filtre = -1;
      var cip = function (etiket, sayi, deger) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'pcip' + (filtre === deger ? ' pcip--aktif' : '');
        b.textContent = etiket + ' ';
        var n = document.createElement('span');
        n.className = 'pcip__sayi';
        n.textContent = sayi;
        b.appendChild(n);
        b.addEventListener('click', function () { filtre = deger; ciz(); });
        cipler.appendChild(b);
      };
      var sayilar = gs.map(function (s) { var l = kareListesi(s); return l ? satirlar(l).length : 0; });
      sayilar.forEach(function (n) { toplam += n; });
      cip('Tümü', toplam, -1);
      gs.forEach(function (s, i) {
        var o = document.createElement('option');
        o.value = i;
        o.textContent = ad(s, i);
        secim.appendChild(o);
        cip(ad(s, i), sayilar[i], i);
        s.hidden = filtre !== -1 && filtre !== i;
      });
      if (filtre !== -1) secim.value = filtre;
      else if (onceki !== '' && +onceki < gs.length) secim.value = onceki;
    }

    $('[data-galeri-ekle]', g).addEventListener('click', function () {
      var yol = $('[data-gorsel-deger]', alan).value;
      if (!yol) { durum.textContent = 'Önce “Görsel seç” ile bir görsel seçin ya da yükleyin.'; return; }
      var s = satirlar(liste)[+secim.value];
      var l = s ? kareListesi(s) : null;
      if (!l) return;
      var ekle = l.querySelector(':scope > [data-liste-ekle]');
      if (!ekle || ekle.disabled) { durum.textContent = 'Bu kategoride fotoğraf sınırına ulaşıldı.'; return; }
      ekle.click();
      var kap = l.querySelector(':scope > [data-liste-ogeler]');
      var yeni = kap.lastElementChild;
      kap.insertBefore(yeni, kap.firstElementChild);
      var img = $('[data-gorsel-onizleme] img', alan);
      gorselAyarla(yeni.querySelector('[data-gorsel]'), yol, img ? img.src : '');
      listeGuncelle(l);
      gorselAyarla(alan, '', '');
      s.open = true;
      ciz();
      durum.textContent = '“' + ad(s, +secim.value) + '” kategorisinin başına eklendi. Açıklamasını yazıp kaydedin.';
      yeni.scrollIntoView({ block: 'center' });
      var alt = yeni.querySelector('[data-seo-alt]');
      if (alt) alt.focus({ preventScroll: true });
    });

    // Kare/kategori eklenip kaldırılınca, kategori adı değişince çipler güncellenir.
    document.addEventListener('click', function (e) {
      if (liste.contains(e.target) && e.target.closest('[data-liste-ekle],[data-satir-sil],[data-satir-yukari],[data-satir-asagi]')) setTimeout(ciz, 0);
    }, true);
    liste.addEventListener('input', function (e) { if (!e.target.closest('.pliste--izgara')) ciz(); });
    ciz();
  });

  /* ── 12. Medya kütüphanesi: dosyayı sürükle-bırak alanı ─────────────────
     Dosya girdisi alanın tamamını kaplar; bırakma tarayıcının kendi davranışı. */
  $$('[data-birak]').forEach(function (alan) {
    var girdi = alan.querySelector('input[type=file]');
    var ad = alan.querySelector('[data-birak-ad]');
    ['dragenter', 'dragover'].forEach(function (t) { alan.addEventListener(t, function () { alan.classList.add('is-uzerinde'); }); });
    ['dragleave', 'drop'].forEach(function (t) { alan.addEventListener(t, function () { alan.classList.remove('is-uzerinde'); }); });
    girdi.addEventListener('change', function () { if (ad) ad.textContent = girdi.files[0] ? girdi.files[0].name : ''; });
  });

  /* ── 13. Proje galerisi: çoklu yükleme (Duygu Özlü, 2026-10-16) ─────────
     Seçilen her dosya sırayla görsel yükleme ucuna gider; dönen her görsel için listeye yeni kare
     eklenir ve görseli atanır. Kayıt yine tek Kaydet ile (kareler formda birikir). */
  $$('[data-coklu-yukle]').forEach(function (kutu) {
    var liste = kutu.closest('[data-liste]');
    var girdi = $('[data-coklu-dosya]', kutu);
    var durum = $('[data-coklu-durum]', kutu);
    if (!liste || !girdi || !modal) return;
    girdi.addEventListener('change', function () {
      var dosyalar = Array.prototype.slice.call(girdi.files);
      var tamam = 0;
      var hata = [];
      var sira = function (i) {
        if (i >= dosyalar.length) {
          durum.textContent = tamam + ' görsel eklendi' + (hata.length ? '; yüklenemeyen: ' + hata.join(', ') : '') + '. Kaydetmeyi unutmayın.';
          girdi.value = '';
          return;
        }
        var f = dosyalar[i];
        durum.textContent = (i + 1) + ' / ' + dosyalar.length + ' yükleniyor…';
        if (f.size > 8 * 1024 * 1024) { hata.push(f.name + ' (8 MB’tan büyük)'); sira(i + 1); return; }
        var veri = new FormData();
        veri.append('jeton', modal.getAttribute('data-jeton'));
        veri.append('dosya', f);
        fetch(modal.getAttribute('data-yukle-url'), { method: 'POST', body: veri, credentials: 'same-origin' })
          .then(function (r) { return r.json(); })
          .then(function (j) {
            if (!j.ok) throw new Error(j.mesaj || 'yüklenemedi');
            var ekle = liste.querySelector(':scope > [data-liste-ekle]');
            if (!ekle || ekle.disabled) throw new Error('galeri dolu');
            ekle.click();
            var kare = liste.querySelector(':scope > [data-liste-ogeler]').lastElementChild;
            gorselAyarla(kare.querySelector('[data-gorsel]'), j.yol, j.url);
            tamam++;
          })
          .catch(function (h) { hata.push(f.name + ' (' + h.message + ')'); })
          .then(function () { sira(i + 1); });
      };
      if (dosyalar.length) sira(0);
    });
  });
})();

/* Satır içi listeler (alanlar.php › pliste--satir-ici) ve menü maketi (duzenleyici.php › onizleme_ciz) — Sekiz panelinden */
(function () {
  var form = document.getElementById('ana-form');
  if (!form) return;
  // Satır içi listede satırlar hep açık; özete tıklamak satırı kapatmaz
  var ac = function () {
    form.querySelectorAll('.pliste--satir-ici details[data-satir]').forEach(function (d) { d.open = true; });
  };
  ac();
  new MutationObserver(ac).observe(form, { childList: true, subtree: true });
  form.addEventListener('click', function (e) {
    var ozet = e.target.closest('.pliste--satir-ici details[data-satir] > summary');
    if (ozet && !e.target.closest('button, [data-satir-tut]')) e.preventDefault();
  });

  var sahne = document.querySelector('[data-onizle-menu]');
  if (!sahne) return;
  // Alanın seçili dildeki değeri; çevirisi boşsa sitedeki gibi Türkçesi
  var oku = function (kap, ad) {
    var dugme = document.querySelector('[data-dil-genel][aria-pressed="true"]');
    var dil = dugme ? dugme.getAttribute('data-dil-genel') : 'tr';
    var tr = kap.querySelector('input[name$="[' + ad + ']"]');
    var cv = dil === 'tr' ? null : kap.querySelector('input[name$="[' + ad + '__' + dil + ']"]');
    return (cv && cv.value.trim()) || (tr ? tr.value.trim() : '');
  };
  var liste = function () {
    var adlar = [];
    form.querySelectorAll('[data-liste-ogeler] > [data-satir]').forEach(function (s) {
      var gizli = s.querySelector('[data-satir-gizli]');
      var ad = oku(s, 'ad');
      if (ad !== '' && !(gizli && gizli.checked)) adlar.push(ad);
    });
    return adlar;
  };
  var el = function (sinif, metin, etiket) {
    var x = document.createElement(etiket || 'span');
    if (sinif) x.className = sinif;
    if (metin != null) x.textContent = metin;
    return x;
  };
  var ciz = function () {
    sahne.textContent = '';
    if (sahne.getAttribute('data-onizle-menu') === 'footer') {
      var f = el('ponizle-m-footer', null, 'div');
      for (var k = 0; k < 3; k++) {
        var kol = el('ponizle-m-kol' + (k === 2 ? ' is-duzenlenen' : ''), null, 'div');
        if (k === 2) {
          kol.appendChild(el('', oku(form, 'footer_ad'), 'strong'));
          liste().forEach(function (a) { kol.appendChild(el('', a)); });
        } else for (var i = 0; i < 4; i++) kol.appendChild(el('ponizle-m-yer', null, 'i'));
        f.appendChild(kol);
      }
      sahne.appendChild(f);
      return;
    }
    var hdr = el('ponizle-m-hdr', null, 'div');
    var logo = el('ponizle-m-logo', null, 'img');
    logo.src = sahne.getAttribute('data-logo'); logo.alt = '';
    hdr.appendChild(logo);
    hdr.appendChild(el('ponizle-m-dugme', oku(form, 'dugme')));
    var nav = el('ponizle-m-nav', null, 'div');
    ['anasayfa', 'kurumsal_ad', 'urunler', 'iletisim'].forEach(function (ad) {
      var a = el('ponizle-m-a' + (ad === 'kurumsal_ad' ? ' is-duzenlenen' : ''), oku(form, ad));
      if (ad === 'kurumsal_ad') {
        var acilir = el('ponizle-m-acilir', null, 'div');
        var adlar = liste();
        if (!adlar.length) acilir.appendChild(el('', 'Görünen bağlantı yok', 'em'));
        adlar.forEach(function (b) { acilir.appendChild(el('', b)); });
        a.appendChild(acilir);
      }
      nav.appendChild(a);
    });
    sahne.appendChild(hdr);
    sahne.appendChild(nav);
  };
  ciz();
  form.addEventListener('input', ciz);
  form.addEventListener('change', ciz);
  document.addEventListener('click', function () { setTimeout(ciz, 0); });   // dil seçimi, sırala / sil / göz düğmeleri
  form.querySelectorAll('[data-liste-ogeler]').forEach(function (l) { new MutationObserver(ciz).observe(l, { childList: true }); });
})();
