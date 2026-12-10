/* Kırmaksan — etkileşimler. JS yoksa her içerik görünür kalır (fail-safe). Kütüphane yok. */
(() => {
  const azHareket = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* Header gölgesi — boy değişmez, tek eşik yeterli (titreme dersi: boy değişseydi histerezis gerekirdi) */
  const hdr = document.querySelector('[data-hdr]');
  const hdrGuncelle = () => hdr && hdr.classList.toggle('is-kaydi', window.scrollY > 8);
  hdrGuncelle();
  window.addEventListener('scroll', hdrGuncelle, { passive: true });

  /* Mega menü: tetikleyici bağlantı JS ile açılır düğme olur. Hover-intent (çıkışta 120ms), tıklama, Esc, dışarı tıklama. */
  const megalar = [...document.querySelectorAll('[data-mega]')];
  megalar.forEach((li) => {
    const tetik = li.querySelector('[data-mega-ac]');
    const panel = li.querySelector('.mega');
    let zaman, acilis = 0;
    tetik.setAttribute('role', 'button');
    tetik.setAttribute('aria-expanded', 'false');
    const ac = () => {
      clearTimeout(zaman);
      megalar.forEach((diger) => { if (diger !== li) diger.kapat?.(true); });
      if (!panel.hidden) return;
      panel.hidden = false;
      acilis = performance.now();
      requestAnimationFrame(() => panel.classList.add('is-acik'));
      tetik.setAttribute('aria-expanded', 'true');
    };
    const kapat = (hemen) => {
      clearTimeout(zaman);
      const yap = () => {
        panel.classList.remove('is-acik');
        tetik.setAttribute('aria-expanded', 'false');
        setTimeout(() => { if (!panel.classList.contains('is-acik')) panel.hidden = true; }, 220);
      };
      hemen ? yap() : (zaman = setTimeout(yap, 120));
    };
    li.kapat = kapat;
    if (window.matchMedia('(hover: hover)').matches) {
      li.addEventListener('mouseenter', ac);
      li.addEventListener('mouseleave', () => kapat(false));
    }
    /* Üzerine gelince açılan paneli hemen ardından gelen tıklama kapatmasın */
    tetik.addEventListener('click', (e) => { e.preventDefault(); if (panel.hidden) ac(); else if (performance.now() - acilis > 400) kapat(true); });
    tetik.addEventListener('keydown', (e) => { if (e.key === ' ') { e.preventDefault(); panel.hidden ? ac() : kapat(true); } });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !panel.hidden) { kapat(true); tetik.focus(); } });
    document.addEventListener('click', (e) => { if (!li.contains(e.target) && !panel.hidden) kapat(true); });
  });

  /* Mobil çekmece — soldan, tam genişlik */
  const cekmece = document.querySelector('[data-cekmece]');
  const acDugme = document.querySelector('[data-cekmece-ac]');
  if (cekmece && acDugme) {
    const ac = () => {
      cekmece.hidden = false;
      requestAnimationFrame(() => cekmece.classList.add('is-acik'));
      acDugme.setAttribute('aria-expanded', 'true');
      document.body.style.overflow = 'hidden';
      cekmece.querySelector('[data-cekmece-kapat]').focus();
    };
    const kapat = () => {
      cekmece.classList.remove('is-acik');
      acDugme.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
      setTimeout(() => { cekmece.hidden = true; }, azHareket ? 0 : 400);
      acDugme.focus();
    };
    acDugme.addEventListener('click', ac);
    cekmece.querySelectorAll('[data-cekmece-kapat]').forEach((b) => b.addEventListener('click', kapat));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !cekmece.hidden) kapat(); });
    window.matchMedia('(min-width: 1101px)').addEventListener('change', (m) => { if (m.matches && !cekmece.hidden) kapat(); });
  }

  /* Sahne seçici: çip → görsel (çapraz geçiş) + alt satır */
  document.querySelectorAll('[data-secici]').forEach((secici) => {
    const cipler = secici.querySelectorAll('.secici__cip');
    const resimler = secici.querySelectorAll('.secici__resim');
    const altlar = secici.querySelectorAll('[data-alt]');
    cipler.forEach((cip) => cip.addEventListener('click', () => {
      const i = Number(cip.dataset.i);
      cipler.forEach((c) => c.setAttribute('aria-pressed', String(c === cip)));
      resimler.forEach((r, j) => r.classList.toggle('is-secili', j === i));
      altlar.forEach((a, j) => { a.hidden = j !== i; });
    }));
  });

  /* Slider: çapraz geçiş, 6 sn'de bir otomatik; üzerine gelince/odakta durur. Hareket azaltmada otomatik geçiş yok. */
  document.querySelectorAll('[data-kaydirici]').forEach((kok) => {
    const slaytlar = [...kok.querySelectorAll('.kaydirici__slayt')];
    const cizgiler = [...kok.querySelectorAll('.kaydirici__cizgiler span')];
    const SURE = 6000;
    let sira = 0, zaman, kalan = SURE, baslangic;
    const goster = (yeni) => {
      sira = (yeni + slaytlar.length) % slaytlar.length;
      slaytlar.forEach((sl, i) => {
        const secili = i === sira;
        sl.classList.toggle('is-secili', secili);
        sl.toggleAttribute('aria-hidden', !secili);
        sl.querySelector('a')?.setAttribute('tabindex', secili ? '0' : '-1');
      });
      cizgiler.forEach((c, i) => {
        c.classList.remove('is-secili');
        c.classList.toggle('is-gecti', i < sira);
      });
      void kok.offsetWidth;   // dolum animasyonu baştan başlasın
      cizgiler[sira]?.classList.add('is-secili');
      kalan = SURE;
      if (!kok.classList.contains('is-durdu')) kur();   // fare üstündeyken okla geçişte sayaç yeniden başlamaz
    };
    const kur = () => { clearTimeout(zaman); baslangic = performance.now(); zaman = setTimeout(() => goster(sira + 1), kalan); };
    const durdur = () => { if (azHareket || kok.classList.contains('is-durdu')) return; clearTimeout(zaman); kalan -= performance.now() - baslangic; kok.classList.add('is-durdu'); };
    const devam = () => { if (azHareket || !kok.classList.contains('is-durdu')) return; kok.classList.remove('is-durdu'); kur(); };
    kok.querySelector('[data-onceki]').addEventListener('click', () => goster(sira - 1));
    kok.querySelector('[data-sonraki]').addEventListener('click', () => goster(sira + 1));
    kok.addEventListener('mouseenter', durdur);
    kok.addEventListener('mouseleave', devam);
    kok.addEventListener('focusin', durdur);
    kok.addEventListener('focusout', (e) => { if (!kok.contains(e.relatedTarget)) devam(); });
    if (azHareket) kok.classList.add('is-durdu'); else kur();
  });

  /* Sayaç: ekrana girince 0'dan hedefe. HTML'de son değer yazılı; hareket azaltmada animasyon yok. */
  const sayaclar = document.querySelectorAll('[data-sayac]');
  if (sayaclar.length && !azHareket && 'IntersectionObserver' in window) {
    const bicim = new Intl.NumberFormat('tr-TR', { useGrouping: false });
    const say = (el) => {
      const hedef = Number(el.dataset.sayac), sure = 1400, bas = performance.now();
      const adim = (an) => {
        const t = Math.min(1, (an - bas) / sure);
        el.textContent = bicim.format(Math.round(hedef * (1 - Math.pow(1 - t, 3))));
        if (t < 1) requestAnimationFrame(adim);
      };
      el.textContent = '0';
      requestAnimationFrame(adim);
      setTimeout(() => { el.textContent = bicim.format(hedef); }, sure + 150);   // arka plan sekmesinde kareler durursa
    };
    const gozcu = new IntersectionObserver((girdiler) => girdiler.forEach((g) => {
      if (g.isIntersecting) { say(g.target); gozcu.unobserve(g.target); }
    }), { threshold: 0.3 });
    sayaclar.forEach((el) => gozcu.observe(el));
  }

  /* Reveal — tek sözleşme: opacity + 24px, bir kez */
  const revealler = document.querySelectorAll('.reveal');
  if (azHareket || !('IntersectionObserver' in window)) {
    revealler.forEach((el) => el.classList.add('is-gorundu'));
  } else {
    const io = new IntersectionObserver((girdiler) => girdiler.forEach((g) => {
      if (g.isIntersecting) { g.target.classList.add('is-gorundu'); io.unobserve(g.target); }
    }), { rootMargin: '0px 0px -10% 0px' });
    revealler.forEach((el) => io.observe(el));
  }

  /* SSS: aynı anda tek madde (details[name] desteği olmayan tarayıcılar için yedek) */
  document.querySelectorAll('details[name]').forEach((d) => {
    d.addEventListener('toggle', () => {
      if (!d.open) return;
      document.querySelectorAll(`details[name="${d.name}"]`).forEach((o) => { if (o !== d) o.open = false; });
    });
  });
})();
