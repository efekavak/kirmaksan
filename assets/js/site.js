/* Kırmaksan — header (mega menü, açılır liste, çekmece), hero videosu, sayaç. */
(() => {
  const azHareket = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const masaustu = matchMedia('(min-width: 1024px)');

  /* ---------- Header: Ürünler mega menüsü, Kurumsal açılır listesi, mobil çekmece ---------- */
  const ust = document.querySelector('[data-ust]');
  if (ust) {
    const perde = document.querySelector('[data-mega-perde]');
    const megaLink = ust.querySelector('[data-mega-ac]');
    const acilirlar = [...ust.querySelectorAll('[data-acilir]')];
    let megaZaman = null;

    /* Mega menü: üzerine gelince/odakta açılır, header'dan çıkınca 140ms sonra kapanır. */
    const megaAc = () => {
      clearTimeout(megaZaman);
      acilirKapat();
      ust.classList.add('mega-acik');
      perde && perde.classList.add('acik');
      megaLink && megaLink.setAttribute('aria-expanded', 'true');
    };
    const megaKapat = () => {
      clearTimeout(megaZaman);
      ust.classList.remove('mega-acik');
      perde && perde.classList.remove('acik');
      megaLink && megaLink.setAttribute('aria-expanded', 'false');
    };
    if (megaLink) {
      megaLink.addEventListener('mouseenter', () => { if (masaustu.matches) megaAc(); });
      megaLink.addEventListener('focus', () => { if (masaustu.matches) megaAc(); });
    }
    ust.addEventListener('mouseenter', () => clearTimeout(megaZaman));
    ust.addEventListener('mouseleave', () => { megaZaman = setTimeout(megaKapat, 140); });
    ust.querySelectorAll('[data-mega-kapat-uzerine], .ust-logo, .ust-teklif').forEach((a) => {
      a.addEventListener('mouseenter', megaKapat);
      a.addEventListener('focus', megaKapat);
    });
    perde && perde.addEventListener('click', megaKapat);

    /* Kurumsal açılır listesi: üzerine gelince/odakta açılır. */
    const acilirKapat = () => acilirlar.forEach((li) => {
      li.classList.remove('acik');
      li.firstElementChild.setAttribute('aria-expanded', 'false');
    });
    acilirlar.forEach((li) => {
      let z = null;
      const ac = () => { clearTimeout(z); megaKapat(); li.classList.add('acik'); li.firstElementChild.setAttribute('aria-expanded', 'true'); };
      li.addEventListener('mouseenter', ac);
      li.addEventListener('mouseleave', () => { z = setTimeout(acilirKapat, 140); });
      li.addEventListener('focusin', ac);
      li.addEventListener('focusout', (e) => { if (!li.contains(e.relatedTarget)) acilirKapat(); });
    });

    document.addEventListener('keydown', (e) => {
      if (e.key !== 'Escape') return;
      if (ust.classList.contains('mega-acik')) { megaKapat(); megaLink && megaLink.focus(); }
      acilirKapat();
      cekmeceKapat();
    });

    /* Mobil çekmece */
    const cekmece = document.querySelector('[data-cekmece]');
    const cekBtn = ust.querySelector('[data-cekmece-ac]');
    const cekmeceKapat = () => {
      if (!cekmece || !cekmece.classList.contains('acik')) return;
      cekmece.classList.remove('acik');
      cekBtn.setAttribute('aria-expanded', 'false');
      document.body.classList.remove('menu-acik');
      cekBtn.focus();
    };
    if (cekmece && cekBtn) {
      cekBtn.addEventListener('click', () => {
        cekmece.classList.add('acik');
        cekBtn.setAttribute('aria-expanded', 'true');
        document.body.classList.add('menu-acik');
      });
      cekmece.querySelectorAll('[data-cekmece-kapat]').forEach((b) => b.addEventListener('click', cekmeceKapat));
      const ogeler = [...cekmece.querySelectorAll('[data-akordeon]')];
      ogeler.forEach((o) => {
        const b = o.querySelector('.cek-baslik');
        b.addEventListener('click', () => {
          const acilacak = !o.classList.contains('acik');
          ogeler.forEach((x) => { x.classList.remove('acik'); x.querySelector('.cek-baslik').setAttribute('aria-expanded', 'false'); });
          if (acilacak) { o.classList.add('acik'); b.setAttribute('aria-expanded', 'true'); }
        });
      });
    }
    masaustu.addEventListener('change', () => { megaKapat(); acilirKapat(); cekmeceKapat(); });

    /* Kayınca .kaydi — iki eşik (histerezis): eklenir > 60px, kalkar < 8px. */
    let kaydi = false;
    const kaydirma = () => {
      const y = window.scrollY;
      if (!kaydi && y > 60) { kaydi = true; ust.classList.add('kaydi'); }
      else if (kaydi && y < 8) { kaydi = false; ust.classList.remove('kaydi'); }
    };
    addEventListener('scroll', kaydirma, { passive: true });
    kaydirma();
  }

  /* ---------- Hero videosu: hareket azaltma açıksa durur (poster kalır) ---------- */
  if (azHareket) document.querySelectorAll('.hero video').forEach((v) => { v.removeAttribute('autoplay'); v.pause(); });

  /* ---------- Sayaç (tr-TR) ---------- */
  const sayilar = document.querySelectorAll('[data-sayac]');
  if (sayilar.length && 'IntersectionObserver' in window && !azHareket) {
    const fmt = new Intl.NumberFormat('tr-TR');
    const io = new IntersectionObserver((girdiler) => {
      girdiler.forEach((g) => {
        if (!g.isIntersecting) return;
        io.unobserve(g.target);
        const hedef = +g.target.dataset.sayac;
        const bas = performance.now();
        const sure = 1400;
        const adim = (t) => {
          const p = Math.min(1, (t - bas) / sure);
          g.target.textContent = fmt.format(Math.round(hedef * (1 - Math.pow(1 - p, 4))));
          if (p < 1) requestAnimationFrame(adim);
        };
        requestAnimationFrame(adim);
      });
    }, { threshold: 0.6 });
    sayilar.forEach((s) => io.observe(s));
  }
})();

/* SSS: name özelliğini desteklemeyen tarayıcılarda da tek soru açık kalsın */
document.querySelectorAll('details[name="sss"]').forEach((d, _, hepsi) => {
  d.addEventListener('toggle', () => { if (d.open) hepsi.forEach((o) => { if (o !== d) o.open = false; }); });
});


/* Mega menü: üzerine gelinen ürünün önizlemesi */
document.querySelectorAll('[data-mega-onizle]').forEach((kutu) => {
  const ogeler = kutu.querySelectorAll('.mega-oge');
  kutu.querySelectorAll('[data-mega-i]').forEach((a) => {
    const goster = () => ogeler.forEach((o, n) => { o.hidden = n !== Number(a.dataset.megaI); });
    a.addEventListener('mouseenter', goster);
    a.addEventListener('focus', goster);
  });
});

/* Blog akışı: oklar ve sürükleme, tam kart durakları */
document.querySelectorAll('[data-bl-akis]').forEach((kutu) => {
  const ray = kutu.querySelector('[data-bl-ray]');
  const geri = kutu.querySelector('[data-bl-geri]');
  const ileri = kutu.querySelector('[data-bl-ileri]');
  const kartlar = [...ray.children];
  const yon = getComputedStyle(ray).direction === 'rtl' ? 1 : -1; // sağdan sola dilde ray ters kayar
  let i = 0;
  const adim = () => kartlar[0].getBoundingClientRect().width + parseFloat(getComputedStyle(ray).columnGap || 16);
  const enCok = () => Math.max(0, kartlar.length - parseInt(getComputedStyle(ray).getPropertyValue('--gorunen'), 10));
  const git = (n) => {
    i = Math.min(enCok(), Math.max(0, n));
    ray.style.transform = 'translateX(' + (yon * i * adim()) + 'px)';
    geri.disabled = i === 0;
    ileri.disabled = i === enCok();
  };
  geri.addEventListener('click', () => git(i - 1));
  ileri.addEventListener('click', () => git(i + 1));
  addEventListener('resize', () => git(i));
  let bas = null, fark = 0, suruklendi = false;
  ray.addEventListener('pointerdown', (o) => { bas = o.clientX; fark = 0; suruklendi = false; });
  addEventListener('pointermove', (o) => {
    if (bas === null) return;
    fark = o.clientX - bas;
    if (Math.abs(fark) > 6) { suruklendi = true; ray.classList.add('surukle'); ray.style.transform = 'translateX(' + (yon * i * adim() + fark) + 'px)'; }
  });
  addEventListener('pointerup', () => {
    if (bas === null) return;
    bas = null; ray.classList.remove('surukle');
    git(Math.abs(fark) > 50 ? i + (fark * yon > 0 ? 1 : -1) : i);
  });
  ray.addEventListener('click', (o) => { if (suruklendi) { o.preventDefault(); suruklendi = false; } });
  git(0);
});

/* Kaydırma (sekizlounge.com referansı, Efe 2026-12-15): fare/izleme dörtgeninde yumuşak kaydırma + bölümlerin aşağıdan belirmesi.
   Dokunmatikte ve hareket azaltmada tarayıcının kendi kaydırması; JS çalışmazsa içerik zaten görünür. */
(() => {
  const azHareket = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const kok = document.documentElement;

  /* ---------- İçerik belirmesi ---------- */
  const belirenler = document.querySelectorAll('.hk-oz li, .hkd-gorsel, .hk4-metin, .mk-liste li, .hizmetler .bolum-bas, .hz-liste li, .rk-sol, .rk-liste li, .bl-3-sol, .bl-3-pencere, .sss-bas, .sss-liste details, .dn-ic > *, .hh-gorsel, .hh-metin, .hi-kart, .hk-fuar h2, .hf-liste li, .uk-izgara > li, .up-ozellik li, .up-secenek li, .mv, .up-detay-satir');
  if (!azHareket && 'IntersectionObserver' in window && belirenler.length) {
    kok.classList.add('belir');
    belirenler.forEach((el) => {
      const kardes = [...el.parentElement.children].filter((k) => k.matches(':is(li, details)'));
      const sira = kardes.indexOf(el);
      if (sira > 0) el.style.transitionDelay = Math.min(sira, 5) * 90 + 'ms';
    });
    const gozcu = new IntersectionObserver((girdiler) => {
      girdiler.forEach((g) => {
        if (!g.isIntersecting) return;
        g.target.classList.add('gorundu');
        gozcu.unobserve(g.target);
        setTimeout(() => { g.target.style.transitionDelay = ''; }, 1600);
      });
    }, { rootMargin: '0px 0px -12% 0px' });
    belirenler.forEach((el) => gozcu.observe(el));
  }

  /* ---------- Yumuşak kaydırma: her karede kalan yolun %10'u; yeni teker hareketi hedefi değiştirir ---------- */
  if (azHareket || !matchMedia('(pointer: fine)').matches) return;
  let hedef = scrollY, konum = scrollY, akiyor = false;
  const enAlt = () => kok.scrollHeight - innerHeight;
  const akis = () => {
    konum += (hedef - konum) * 0.1;
    if (Math.abs(hedef - konum) < 0.5) { konum = hedef; akiyor = false; }
    scrollTo(0, konum);
    if (akiyor) requestAnimationFrame(akis);
  };
  const git = (y) => {
    hedef = Math.max(0, Math.min(enAlt(), y));
    if (!akiyor) { akiyor = true; konum = scrollY; requestAnimationFrame(akis); }
  };
  addEventListener('wheel', (o) => {
    if (o.ctrlKey || document.body.classList.contains('menu-acik')) return;
    o.preventDefault();
    const d = o.deltaMode === 1 ? o.deltaY * 40 : o.deltaMode === 2 ? o.deltaY * innerHeight : o.deltaY;
    git((akiyor ? hedef : scrollY) + d);
  }, { passive: false });
  addEventListener('scroll', () => { if (!akiyor) hedef = konum = scrollY; }, { passive: true });
  document.addEventListener('click', (o) => {
    const a = o.target.closest('a[href^="#"]');
    if (!a || a.getAttribute('href').length < 2) return;
    const yer = document.querySelector(a.getAttribute('href'));
    if (!yer) return;
    o.preventDefault();
    git(yer.getBoundingClientRect().top + scrollY - parseFloat(getComputedStyle(kok).scrollPaddingTop || 0));
    history.replaceState(null, '', a.getAttribute('href'));
  });
})();




/* Ürün sayfası modeller: sekmeler (tık + ok tuşları) */
document.querySelectorAll('[data-mv]').forEach((kutu) => {
  const sekmeler = [...kutu.querySelectorAll('[role="tab"]')];
  const sec = (b) => {
    sekmeler.forEach((d) => {
      const secili = d === b;
      d.setAttribute('aria-selected', secili);
      d.tabIndex = secili ? 0 : -1;
      const panel = document.getElementById(d.getAttribute('aria-controls'));
      panel.hidden = !secili;
    });
  };
  sekmeler.forEach((b, i) => {
    b.addEventListener('click', () => sec(b));
    b.addEventListener('keydown', (o) => {
      const yon = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[o.key];
      if (!yon) return;
      o.preventDefault();
      const yeni = sekmeler[(i + yon + sekmeler.length) % sekmeler.length];
      sec(yeni); yeni.focus();
    });
  });
});

/* Çerez onay bandı (includes/footer.php): karar yoksa açılır; Kabul / Ret Consent Mode v2 iznini günceller ve
   localStorage › mk_cerez'e yazılır. Footer'daki tercih bağlantısı bandı yeniden açar (onay geri alınabilir). */
(function () {
  var bant = document.querySelector('[data-cerez]');
  if (!bant) return;
  var oku = function () { try { return localStorage.getItem('mk_cerez'); } catch (e) { return null; } };
  var izin = function (v) { return { ad_storage: v, ad_user_data: v, ad_personalization: v, analytics_storage: v }; };
  if (!oku()) bant.hidden = false;
  bant.querySelectorAll('[data-cerez-sec]').forEach(function (d) {
    d.addEventListener('click', function () {
      var karar = d.getAttribute('data-cerez-sec');
      try { localStorage.setItem('mk_cerez', karar); } catch (e) { /* gizli sekme: yalnız bu sayfa için geçerli */ }
      if (typeof window.gtag === 'function') window.gtag('consent', 'update', izin(karar === 'kabul' ? 'granted' : 'denied'));
      if (typeof window.fbq === 'function') window.fbq('consent', karar === 'kabul' ? 'grant' : 'revoke');
      if (karar === 'kabul' && typeof window.mkClarity === 'function') window.mkClarity();
      bant.hidden = true;
    });
  });
  document.querySelectorAll('[data-cerez-ac]').forEach(function (d) {
    d.addEventListener('click', function () {
      bant.hidden = false;
      bant.querySelector('[data-cerez-sec="kabul"]').focus();
    });
  });
})();
