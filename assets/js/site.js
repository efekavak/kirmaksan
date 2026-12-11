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
    ust.querySelectorAll('[data-mega-kapat-uzerine], .ust-logo, .ust-tel, .ust-teklif').forEach((a) => {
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

  /* ---------- Rakam halkaları: bölüm görününce dolar (hareket azaltmada hemen dolu) ---------- */
  const rkBolum = document.querySelector('.rakamlar');
  if (rkBolum) {
    if (azHareket || !('IntersectionObserver' in window)) rkBolum.classList.add('acik');
    else new IntersectionObserver((g, o) => { if (g[0].isIntersecting) { rkBolum.classList.add('acik'); o.disconnect(); } }, { threshold: 0.4 }).observe(rkBolum);
  }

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
