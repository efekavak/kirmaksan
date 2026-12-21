/* Çim Dünyası — header, mega menü, mobil menü, dikey hero slider */
(() => {
  'use strict';

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  /* ---------- Header: kaydırınca beyaz zemin + renkli logo ---------- */
  const header = document.querySelector('[data-header]');
  if (header) {
    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 24);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ---------- Mega menü ---------- */
  const megaItem = document.querySelector('[data-mega]');
  const megaPanel = document.querySelector('[data-mega-panel]');
  if (megaItem && megaPanel && header) {
    const btn = megaItem.querySelector('button');
    let closeTimer;
    let openedAt = 0;
    const open = () => {
      clearTimeout(closeTimer);
      if (megaPanel.hidden) openedAt = Date.now();
      megaPanel.hidden = false;
      btn.setAttribute('aria-expanded', 'true');
      header.classList.add('is-mega-open');
    };
    const close = () => {
      megaPanel.hidden = true;
      btn.setAttribute('aria-expanded', 'false');
      header.classList.remove('is-mega-open');
    };
    // Hover ile yeni açıldıysa aynı hareketteki tıklama menüyü kapatmasın
    btn.addEventListener('click', () => {
      if (megaPanel.hidden) open();
      else if (Date.now() - openedAt > 400) close();
    });
    if (finePointer) {
      [megaItem, megaPanel].forEach((el) => {
        el.addEventListener('mouseenter', open);
        el.addEventListener('mouseleave', () => { closeTimer = setTimeout(close, 180); });
      });
    }
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !megaPanel.hidden) { close(); btn.focus(); } });
    document.addEventListener('click', (e) => { if (!header.contains(e.target)) close(); });

    // Önizleme: üzerine gelinen hizmetin görseli, adı, açıklaması ve kullanım alanları
    const pv = megaPanel.querySelector('[data-mm-preview]');
    if (pv) {
      const img = pv.querySelector('[data-mm-img]');
      const set = (sel, v) => { const el = pv.querySelector(sel); if (el) el.textContent = v; };
      const items = megaPanel.querySelectorAll('[data-mm-item]');
      items.forEach((a) => {
        const show = () => {
          items.forEach((x) => (x === a ? x.setAttribute('aria-current', 'true') : x.removeAttribute('aria-current')));
          if (img.getAttribute('src') !== a.dataset.img) {
            img.style.opacity = '0';
            setTimeout(() => { img.src = a.dataset.img; img.onload = () => { img.style.opacity = '1'; }; }, 110);
          }
          set('[data-mm-name]', a.dataset.name);
          set('[data-mm-desc]', a.dataset.desc);
          set('[data-mm-group]', a.dataset.group);
          const uses = pv.querySelector('[data-mm-uses]');
          if (uses) uses.innerHTML = a.dataset.uses.split('|').filter(Boolean).map((u) => `<span>${u}</span>`).join('');
          pv.href = a.href;
        };
        a.addEventListener('mouseenter', show);
        a.addEventListener('focus', show);
      });
    }
  }

  /* ---------- Kurumsal açılır menü ---------- */
  document.querySelectorAll('[data-drop]').forEach((item) => {
    const btn = item.querySelector('button');
    const panel = item.querySelector('[data-drop-panel]');
    let t;
    const set = (state) => {
      clearTimeout(t);
      panel.hidden = !state;
      btn.setAttribute('aria-expanded', String(state));
    };
    btn.addEventListener('click', () => set(panel.hidden));
    if (finePointer) {
      item.addEventListener('mouseenter', () => set(true));
      item.addEventListener('mouseleave', () => { t = setTimeout(() => set(false), 160); });
    }
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !panel.hidden) { set(false); btn.focus(); } });
    document.addEventListener('click', (e) => { if (!item.contains(e.target)) set(false); });
    megaItem?.addEventListener('mouseenter', () => set(false));
  });

  /* ---------- Arama paneli ---------- */
  const searchBtn = document.querySelector('[data-search-toggle]');
  const searchPanel = document.querySelector('[data-search-panel]');
  if (searchBtn && searchPanel && header) {
    const setSearch = (state) => {
      searchPanel.hidden = !state;
      searchBtn.setAttribute('aria-expanded', String(state));
      if (state) {
        if (megaPanel && !megaPanel.hidden) {      // mega menü açıksa kapat
          megaPanel.hidden = true;
          megaItem.querySelector('button').setAttribute('aria-expanded', 'false');
          header.classList.remove('is-mega-open');
        }
        searchPanel.querySelector('input').focus();
      }
    };
    searchBtn.addEventListener('click', () => setSearch(searchPanel.hidden));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !searchPanel.hidden) { setSearch(false); searchBtn.focus(); } });
    document.addEventListener('click', (e) => { if (!header.contains(e.target)) setSearch(false); });
    megaItem?.addEventListener('mouseenter', () => setSearch(false));
  }

  /* ---------- Mobil menü ---------- */
  const menu = document.querySelector('[data-mobile-menu]');
  const toggle = document.querySelector('[data-menu-toggle]');
  if (menu && toggle) {
    const setOpen = (state) => {
      menu.hidden = !state;
      toggle.setAttribute('aria-expanded', String(state));
      document.documentElement.style.overflow = state ? 'hidden' : '';
      if (state) menu.querySelector('button[data-menu-close]').focus(); else toggle.focus();
    };
    toggle.addEventListener('click', () => setOpen(true));
    menu.querySelectorAll('[data-menu-close]').forEach((el) => el.addEventListener('click', () => setOpen(false)));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !menu.hidden) setOpen(false); });
  }

  /* ---------- Hero: video sahnesi + hizmet sekmeleri ---------- */
  const hero = document.querySelector('[data-hero]');
  if (!hero) return;

  const slides = [...hero.querySelectorAll('[data-hero-slide]')];
  const tabs = [...hero.querySelectorAll('[data-hero-tab]')];
  const frame = hero.querySelector('[data-hero-frame]');
  const n = slides.length;
  const IMAGE_MS = 7000;

  let index = 0;
  let raf = 0;
  let started = 0;
  const userPaused = reduceMotion; // hareket azaltma tercihinde otomatik oynatma yok
  let offscreen = false;    // sahne ekranda değil / sekme gizli

  const videoOf = (i) => slides[i].querySelector('video');
  const barOf = (i) => tabs[i]?.querySelector('.hero__tab-bar i');
  const isPaused = () => userPaused || offscreen;

  // Slayt görseli/posteri sırası gelince yüklenir; sıradaki yalnız sayfa yüklendikten sonra hazırlanır (ilk görünümle yarışmasın)
  const poster = (i) => {
    const v = videoOf(i);
    if (v?.dataset.poster && !v.poster) v.poster = v.dataset.poster;
    const im = slides[i].querySelector('img[data-src]');
    if (im) { if (im.dataset.srcset) im.srcset = im.dataset.srcset; im.src = im.dataset.src; im.removeAttribute('data-src'); }
  };
  const render = () => {
    poster(index);
    if (ready) poster((index + 1) % n);   // geçişte boş kare görünmesin
    slides.forEach((s, i) => {
      const on = i === index;
      s.classList.toggle('is-active', on);
      s.toggleAttribute('aria-hidden', !on);
    });
    tabs.forEach((t, i) => {
      const on = i === index;
      t.classList.toggle('is-active', on);
      t.classList.toggle('is-done', i < index);
      t.setAttribute('aria-selected', String(on));
      t.tabIndex = on ? 0 : -1;
      barOf(i).style.transform = i < index ? 'scaleX(1)' : 'scaleX(0)';
    });

    // Mobilde aktif sekmeyi görünür tut
    const t = tabs[index];
    const row = t?.parentElement;
    if (row && row.scrollWidth > row.clientWidth) {
      row.scrollTo({ left: t.offsetLeft - row.firstElementChild.offsetLeft, behavior: reduceMotion ? 'auto' : 'smooth' });
    }
  };

  // Videolar sayfa tamamen yüklendikten sonra iner ve oynar: ilk görünümü (başlık, poster) yavaşlatmasın.
  // Sıradaki video, yalnız oynayan bitmek üzereyken ve veri tasarrufu kapalıyken önceden yüklenir.
  let ready = document.readyState === 'complete';
  const saveData = navigator.connection?.saveData === true;
  const playActive = () => {
    if (!ready) return;
    slides.forEach((_, i) => {
      const v = videoOf(i);
      if (!v) return;
      if (i === index) {
        v.preload = 'auto';
        v.currentTime = 0;
        if (!isPaused()) v.play().catch(() => {});
      } else {
        v.pause();
      }
    });
  };
  const prefetchNext = () => {
    const next = videoOf((index + 1) % n);
    if (next && next.preload !== 'auto' && !saveData) next.preload = 'auto';
  };

  const progress = (t) => {
    const v = videoOf(index);
    if (v && v.duration > 0) return v.currentTime / v.duration;
    return (t - started) / IMAGE_MS;
  };

  const tick = (t) => {
    if (!started) started = t;
    const p = Math.min(progress(t), 1);
    barOf(index).style.transform = `scaleX(${p})`;
    if (p > 0.6) prefetchNext();
    if (p >= 1) { go(index + 1); return; }
    raf = requestAnimationFrame(tick);
  };

  const run = () => {
    cancelAnimationFrame(raf);
    if (!isPaused() && !reduceMotion) raf = requestAnimationFrame(tick);
  };

  const go = (i) => {
    index = (i + n) % n;
    started = 0;
    render();
    playActive();
    run();
  };

  const syncPlayback = () => {
    const v = videoOf(index);
    if (isPaused()) {
      cancelAnimationFrame(raf);
      v?.pause();
    } else {
      if (ready) v?.play().catch(() => {});
      // Görsel slaytta kalan süreden devam et
      if (!v) {
        const done = parseFloat((barOf(index).style.transform.match(/scaleX\(([\d.]+)\)/) || [0, 0])[1]) || 0;
        started = performance.now() - done * IMAGE_MS;
      }
      run();
    }
  };

  // Sekmeler: tıklama + ok tuşları (WAI-ARIA tabs)
  tabs.forEach((t, i) => t.addEventListener('click', () => go(i)));
  hero.querySelector('[role="tablist"]')?.addEventListener('keydown', (e) => {
    const map = { ArrowRight: 1, ArrowLeft: -1 };
    if (e.key in map) { e.preventDefault(); go(index + map[e.key]); tabs[index].focus(); }
    if (e.key === 'Home') { e.preventDefault(); go(0); tabs[0].focus(); }
    if (e.key === 'End') { e.preventDefault(); go(n - 1); tabs[n - 1].focus(); }
  });

  // Mobil: hero üzerinde kaydırma
  let x0 = null;
  hero.addEventListener('touchstart', (e) => { x0 = e.touches[0].clientX; }, { passive: true });
  hero.addEventListener('touchend', (e) => {
    if (x0 === null) return;
    const dx = e.changedTouches[0].clientX - x0;
    if (Math.abs(dx) > 50) go(index + (dx < 0 ? 1 : -1));
    x0 = null;
  });

  // Ekranda değilken durdur (pil ve performans)
  new IntersectionObserver(([en]) => { offscreen = !en.isIntersecting; syncPlayback(); }, { threshold: 0.15 }).observe(frame || hero);
  document.addEventListener('visibilitychange', () => { offscreen = document.hidden; syncPlayback(); });

  go(0);
  if (!ready) window.addEventListener('load', () => { setTimeout(() => { ready = true; poster((index + 1) % n); playActive(); }, 300); }, { once: true });
})();

/* ==========================================================================
   Ana sayfa bölümleri: görünme animasyonu, manifesto, hizmetler, Çim Bulucu,
   süreç çizgisi, dikey videolar, parallax, hesaplayıcı, arama
   ========================================================================== */
(() => {
  'use strict';
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const trLower = (s) => s.toLocaleLowerCase('tr-TR');

  /* ---------- Görünme animasyonu ---------- */
  const revealIO = new IntersectionObserver((entries) => {
    entries.forEach((en) => {
      if (!en.isIntersecting) return;
      en.target.classList.add('is-in');
      revealIO.unobserve(en.target);
    });
  }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
  $$('[data-reveal]').forEach((el) => revealIO.observe(el));

  /* ---------- Kaydırmaya bağlı efektler (tek rAF döngüsü) ---------- */
  const scrollFx = [];
  let ticking = false;
  const onScroll = () => {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(() => { scrollFx.forEach((fn) => fn()); ticking = false; });
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll, { passive: true });
  /* ---------- Süreç: sabitlenen yatay şerit ---------- */
  const proc = $('[data-proc]');
  const procTrack = proc && $('[data-proc-track]', proc);
  if (procTrack) {
    const steps = $$('[data-proc-step]', proc);
    const nums = $$('[data-proc-num]', proc);
    const n = steps.length;
    let cur = -1;
    const setStep = (i) => {
      if (i === cur) return;
      cur = i;
      steps.forEach((st, k) => { st.classList.toggle('is-on', k === i); st.classList.toggle('is-past', k < i); });
      nums.forEach((el) => { el.textContent = String(i + 1).padStart(2, '0'); });
    };
    // Mobilde (≤960px) sabitleme yok: kartlar parmakla tek tek kayan carousel; etkin kart ortadaki kart
    const mobile = window.matchMedia('(max-width: 960px)');
    const onTrack = () => {
      if (!mobile.matches) return;
      const tr = procTrack.getBoundingClientRect();
      const mid = tr.left + tr.width / 2;
      let best = 0, bd = Infinity;
      steps.forEach((st, k) => { const r = st.getBoundingClientRect(); const d = Math.abs(r.left + r.width / 2 - mid); if (d < bd) { bd = d; best = k; } });
      const max = procTrack.scrollWidth - procTrack.clientWidth;
      proc.style.setProperty('--p', max > 0 ? (procTrack.scrollLeft / max).toFixed(4) : '0');
      setStep(best);
    };
    procTrack.addEventListener('scroll', onTrack, { passive: true });
    mobile.addEventListener('change', () => { procTrack.style.transform = ''; procTrack.scrollLeft = 0; onTrack(); });
    scrollFx.push(() => {
      if (mobile.matches) return;
      const r = proc.getBoundingClientRect();
      // Kaydırmaya bağlı (kendiliğinden oynamaz), bu yüzden azaltılmış harekette de çalışır
      const p = Math.min(Math.max(-r.top / Math.max(r.height - window.innerHeight, 1), 0), 1);
      proc.style.setProperty('--p', p.toFixed(4));
      const max = procTrack.scrollWidth - window.innerWidth;
      procTrack.style.transform = `translate3d(${(-p * Math.max(max, 0)).toFixed(1)}px, 0, 0)`;
      setStep(Math.min(n - 1, Math.floor(p * n * 0.9999)));
    });
    setStep(0);
  }

  /* ---------- Kayan kart şeridi [data-glide]: görünür olunca yavaşça kayar, ~14 sn sonra (ya da sona varınca) durur.
     Dokunma, sürükleme, tekerlek ya da klavye hareketi kaymayı hemen ve kalıcı olarak durdurur. Hareket azaltmada hiç kaymaz. ---------- */
  $$('[data-glide]').forEach((strip) => {
    if (reduceMotion) return;
    const speed = 26;          // piksel / saniye
    const limit = 14000;       // toplam kayma süresi (ms)
    let pos = 0, last = 0, ran = 0, raf = 0, stopped = false, visible = false;
    const stop = () => { stopped = true; cancelAnimationFrame(raf); raf = 0; strip.classList.remove('is-gliding'); };
    const step = (t) => {
      if (stopped || !visible || document.hidden) { raf = 0; last = 0; return; }
      if (last) {
        const dt = Math.min(t - last, 64);
        ran += dt;
        pos += speed * dt / 1000;
        strip.scrollLeft = pos;
        if (ran >= limit || strip.scrollLeft >= strip.scrollWidth - strip.clientWidth - 1) { stop(); return; }
      }
      last = t;
      raf = requestAnimationFrame(step);
    };
    const go = () => {
      if (stopped || raf || !visible || strip.scrollWidth <= strip.clientWidth + 2) return;
      pos = strip.scrollLeft; strip.classList.add('is-gliding'); raf = requestAnimationFrame(step);
    };
    ['touchstart', 'pointerdown', 'wheel', 'keydown'].forEach((ev) => strip.addEventListener(ev, stop, { passive: true }));
    new IntersectionObserver(([en]) => { visible = en.isIntersecting; if (visible) setTimeout(go, 900); }, { threshold: 0.6 }).observe(strip);
    document.addEventListener('visibilitychange', () => { if (!document.hidden) go(); });
  });

  /* Parallax görseller */
  if (!reduceMotion) {
    $$('[data-parallax]').forEach((img) => {
      const k = parseFloat(img.dataset.parallax) || 0.1;
      const box = img.parentElement;
      scrollFx.push(() => {
        const r = box.getBoundingClientRect();
        const vh = window.innerHeight;
        if (r.bottom < 0 || r.top > vh) return;
        const c = (r.top + r.height / 2 - vh / 2) / vh;   // -1..1
        img.style.transform = `translate3d(0, ${(-c * k * 100).toFixed(2)}%, 0)`;
      });
    });
  }
  onScroll();

  /* ---------- Hizmetler: sekmeler (menüden #hizmet-... ile gelince o sekme açılır) ---------- */
  const tabsBox = $('[data-tabs]');
  if (tabsBox) {
    const tabs = $$('[data-tab]', tabsBox);
    const panels = $$('[data-tab-panel]', tabsBox);
    const ink = $('[data-tabs-ink]', tabsBox);
    const moveInk = () => {
      const t = tabs.find((x) => x.classList.contains('is-on'));
      if (!ink || !t) return;
      ink.style.width = `${t.offsetWidth}px`;
      ink.style.transform = `translateX(${t.offsetLeft}px)`;
    };
    const act = (i, focus) => {
      tabs.forEach((t, k) => {
        const on = k === i;
        t.classList.toggle('is-on', on);
        t.setAttribute('aria-selected', on);
        t.tabIndex = on ? 0 : -1;
      });
      panels.forEach((p, k) => { p.hidden = k !== i; });
      if (focus) tabs[i].focus();
      const list = tabs[i].parentElement;
      if (list.scrollWidth > list.clientWidth) list.scrollTo({ left: tabs[i].offsetLeft - (list.clientWidth - tabs[i].offsetWidth) / 2, behavior: 'smooth' });
      moveInk();
    };
    tabs.forEach((t, i) => {
      t.addEventListener('click', () => act(i));
      t.addEventListener('keydown', (e) => {
        const d = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[e.key];
        if (d) { e.preventDefault(); act((i + d + tabs.length) % tabs.length, true); }
        if (e.key === 'Home') { e.preventDefault(); act(0, true); }
        if (e.key === 'End') { e.preventDefault(); act(tabs.length - 1, true); }
      });
    });
    const fromHash = () => {
      const k = panels.findIndex((p) => `#${p.id}` === location.hash);
      if (k > -1) { act(k); tabsBox.scrollIntoView({ block: 'start' }); }
    };
    window.addEventListener('hashchange', fromHash);
    window.addEventListener('resize', moveInk);
    if (document.fonts) document.fonts.ready.then(moveInk);
    moveInk();
    fromHash();
  }

  /* ---------- Sayaçlar (bento) ---------- */
  const countIO = new IntersectionObserver((entries) => entries.forEach((en) => {
    if (!en.isIntersecting) return;
    const el = en.target; const to = parseInt(el.dataset.count, 10) || 0;
    countIO.unobserve(el);
    if (reduceMotion) return;
    const t0 = performance.now(); const dur = 1400;
    const step = (t) => {
      const k = Math.min((t - t0) / dur, 1);
      el.textContent = Math.round(to * (1 - Math.pow(1 - k, 3)));
      if (k < 1) requestAnimationFrame(step);
    };
    el.textContent = '0';
    requestAnimationFrame(step);
  }), { threshold: 0.6 });
  $$('[data-count]').forEach((el) => countIO.observe(el));

  /* ---------- Galeri: büyütme (lightbox) ---------- */
  const gal = $('[data-gallery]');
  const lb = $('[data-lightbox]');
  if (gal && lb && typeof lb.showModal === 'function') {
    // Yalnız görünen kareler gezilir (galeri sayfasında hizmet süzgeci gizlediklerini atlar)
    let items = [];
    const lbImg = $('[data-lb-img]', lb);
    const lbCap = $('[data-lb-cap]', lb);
    let cur = 0;
    const show = (i) => {
      cur = (i + items.length) % items.length;
      lbImg.src = items[cur].dataset.full;
      lbImg.alt = items[cur].dataset.cap + ' uygulaması';
      lbCap.textContent = `${items[cur].dataset.cap} · ${cur + 1} / ${items.length}`;
    };
    // data-group taşıyan kare (ör. bir projenin kapağı) yalnız kendi grubunda gezinir; gizli grup kareleri de dahil
    $$('[data-full]', gal).forEach((b) => b.addEventListener('click', () => {
      const g = b.dataset.group;
      items = g ? $$(`[data-full][data-group="${CSS.escape(g)}"]`, gal) : $$('[data-full]', gal).filter((x) => !x.closest('[hidden]') && !x.dataset.group);
      show(items.indexOf(b)); lb.showModal();
    }));
    $('[data-lb-close]', lb).addEventListener('click', () => lb.close());
    $('[data-lb-prev]', lb).addEventListener('click', () => show(cur - 1));
    $('[data-lb-next]', lb).addEventListener('click', () => show(cur + 1));
    lb.addEventListener('click', (e) => { if (e.target === lb) lb.close(); });
    lb.addEventListener('keydown', (e) => { if (e.key === 'ArrowRight') show(cur + 1); if (e.key === 'ArrowLeft') show(cur - 1); });
  }

  /* ---------- Sekmeli süzgeç (galeri: ?hizmet=, SSS: ?konu=) — tüm öğeler HTML'de; yalnız görünürlük değişir ---------- */
  const galTabs = $('[data-gal-tabs]');
  if (galTabs) {
    const root = galTabs.closest('section[id]');
    const param = galTabs.dataset.param || 'hizmet';
    const galItems = $$('.gal__item', root);
    const infos = $$('[data-gal-info]', root);
    const setSvc = (svc, scroll) => {
      $$('[data-svc]', galTabs).forEach((b) => { const on = b.dataset.svc === svc; b.classList.toggle('is-on', on); b.setAttribute('aria-pressed', on); });
      galItems.forEach((it) => {
        const show = !svc || it.dataset.svc === svc;
        if (show && it.hidden) { it.style.animation = 'none'; void it.offsetWidth; it.style.animation = ''; }
        it.hidden = !show;
      });
      infos.forEach((i) => { i.hidden = i.dataset.galInfo !== svc; });
      const u = new URL(location.href);
      if (svc) u.searchParams.set(param, svc); else u.searchParams.delete(param);
      history.replaceState(null, '', u);
      const btn = $(`[data-svc="${CSS.escape(svc)}"]`, galTabs);
      if (btn) galTabs.scrollTo({ left: btn.offsetLeft - (galTabs.clientWidth - btn.offsetWidth) / 2, behavior: scroll ? 'smooth' : 'auto' });
      if (scroll) {
        const top = root.getBoundingClientRect().top + window.scrollY - 8;
        if (window.scrollY > top) window.scrollTo({ top, behavior: reduceMotion ? 'auto' : 'smooth' });
      }
      root.dispatchEvent(new CustomEvent('tabchange', { detail: svc }));
    };
    root.setTab = setSvc;
    galTabs.addEventListener('click', (e) => { const b = e.target.closest('[data-svc]'); if (b) setSvc(b.dataset.svc, true); });
    // Sekmeler sığmıyorsa kenarlarda solma: kaydırılabilir olduğu belli olsun
    const edge = () => {
      const over = galTabs.scrollWidth > galTabs.clientWidth + 2, x = galTabs.scrollLeft, max = galTabs.scrollWidth - galTabs.clientWidth;
      galTabs.classList.toggle('is-over', over);
      galTabs.classList.toggle('is-end', over && x >= max - 2);
      galTabs.classList.toggle('is-mid', over && x > 2 && x < max - 2);
    };
    galTabs.addEventListener('scroll', edge, { passive: true });
    window.addEventListener('resize', edge);
    edge();
    const start = new URLSearchParams(location.search).get(param);
    if (start && $(`[data-svc="${CSS.escape(start)}"]`, galTabs)) setSvc(start, false);
  }

  /* ---------- SSS: konu kartı (seçili sekmeye göre) + soru arama ---------- */
  const fq = $('[data-faq]');
  if (fq) {
    const topic = $('[data-fq-topic]', fq);
    const setTopic = (svc) => {
      const m = svc ? $(`[data-fq-meta="${CSS.escape(svc)}"]`, fq) : null;
      const t = $('[data-fq-title]', topic), d = $('[data-fq-desc]', topic);
      if (!t.dataset.def) { t.dataset.def = t.textContent; d.dataset.def = d.textContent; }
      t.textContent = m ? m.dataset.title : t.dataset.def;
      d.textContent = m ? m.dataset.desc : d.dataset.def;
      $('[data-fq-ico]', topic).innerHTML = (m || $('[data-fq-default]', fq)).innerHTML;
    };
    const search = $('[data-faq-search]');
    const norm = (t) => t.toLocaleLowerCase('tr').normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/ı/g, 'i');
    const qas = $$('[data-fqa]', fq);
    qas.forEach((q) => { q.dataset.text = norm(q.textContent); });
    const empty = $('[data-fq-empty]', fq);
    let searching = false;
    const runSearch = () => {
      const words = norm(search.value).split(/\s+/).filter(Boolean);
      if (words.length && !searching) { searching = true; fq.setTab?.('', false); }
      if (!words.length) searching = false;
      let n = 0;
      // Önce tüm kelimeler; hiç sonuç yoksa herhangi biri (ör. "bakım süresi" → bakımla ilgili sorular)
      const all = qas.some((q) => words.every((w) => q.dataset.text.includes(w)));
      qas.forEach((q) => {
        const show = all ? words.every((w) => q.dataset.text.includes(w)) : words.some((w) => w.length > 2 && q.dataset.text.includes(w));
        q.hidden = !show;
        if (show) n++;
        if (words.length && show && n <= 3) q.open = true;
      });
      $$('.fq__group', fq).forEach((g) => { if (!g.hidden || words.length) g.classList.toggle('is-empty', !$$('[data-fqa]:not([hidden])', g).length); });
      empty.hidden = n > 0;
      if (words.length && fq.getBoundingClientRect().top > innerHeight * .6) fq.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth' });
    };
    fq.addEventListener('tabchange', (e) => {
      setTopic(e.detail);
      if (e.detail && search && search.value) { search.value = ''; searching = false; qas.forEach((q) => { q.hidden = false; }); $$('.fq__group', fq).forEach((g) => g.classList.remove('is-empty')); empty.hidden = true; }
    });
    let st;
    search?.addEventListener('input', () => { clearTimeout(st); st = setTimeout(runSearch, 120); });
    search?.addEventListener('keydown', (e) => { if (e.key === 'Enter') { e.preventDefault(); runSearch(); fq.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth' }); } });
    const cur = new URLSearchParams(location.search).get('konu');
    if (cur) setTopic(cur);
    // Header aramasından gelindiyse (?q=) kutu dolu açılır ve süzülür
    const q0 = new URLSearchParams(location.search).get('q');
    if (q0 && search) { search.value = q0; runSearch(); }
  }

  /* ---------- Blog: kategori süzgeci + (varsa) arama — tüm yazılar HTML'de; yalnız görünürlük değişir ---------- */
  const bf = $('[data-blog-filter]');
  if (bf) {
    const items = $$('[data-blog] [data-cat]').filter((el) => !el.closest('[data-blog-filter]'));
    const empty = $('[data-blog-empty]');
    const search = $('[data-blog-search]');
    const norm = (t) => t.toLocaleLowerCase('tr').normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/ı/g, 'i');
    items.forEach((it) => { it.dataset.text = norm(it.textContent); });
    let cat = '', q = '';
    const apply = () => {
      $$('[data-cat]', bf).forEach((b) => { const on = b.dataset.cat === cat; b.classList.toggle('is-on', on); b.setAttribute('aria-pressed', on); });
      const words = norm(q).split(/\s+/).filter(Boolean);
      let n = 0;
      items.forEach((it) => {
        const show = (!cat || it.dataset.cat === cat) && words.every((w) => it.dataset.text.includes(w));
        it.hidden = !show;
        if (show) { n++; it.classList.add('is-in'); }
      });
      if (empty) empty.hidden = n > 0;
      const u = new URL(location.href);
      if (cat) u.searchParams.set('kategori', cat); else u.searchParams.delete('kategori');
      history.replaceState(null, '', u);
    };
    bf.addEventListener('click', (e) => { const b = e.target.closest('[data-cat]'); if (b) { cat = b.dataset.cat; apply(); } });
    search?.addEventListener('input', () => { q = search.value; apply(); });
    const start = new URLSearchParams(location.search).get('kategori');
    const startBtn = start && $(`[data-cat="${CSS.escape(start)}"]`, bf);
    if (startBtn) {
      cat = start;
      apply();
      // Mobilde çip şeridi yatay kayar: bağlantıyla gelinen kategori görünür olsun
      bf.scrollLeft = startBtn.offsetLeft - (bf.clientWidth - startBtn.offsetWidth) / 2;
    }
  }

  /* ---------- Blog yazısı: okuma çubuğu, içindekiler (etkin bölüm), bağlantı kopyala ---------- */
  const readBar = $('[data-read-bar]');
  const postBody = $('.post__body');
  if (readBar && postBody) {
    scrollFx.push(() => {
      const r = postBody.getBoundingClientRect();
      const p = Math.min(Math.max((window.innerHeight * 0.35 - r.top) / Math.max(r.height, 1), 0), 1);
      readBar.style.transform = `scaleX(${p.toFixed(4)})`;
    });
  }
  const tocLinks = $$('[data-toc-link]');
  if (tocLinks.length) {
    const toc = $('[data-toc]');
    if (toc && window.matchMedia('(max-width: 960px)').matches) toc.open = false;   // mobilde kapalı başlar
    if (toc && !window.matchMedia('(max-width: 960px)').matches) toc.querySelector('summary').addEventListener('click', (e) => e.preventDefault()); // masaüstünde hep açık
    const heads = tocLinks.map((a) => document.getElementById(a.hash.slice(1))).filter(Boolean);
    scrollFx.push(() => {
      const line = window.innerHeight * 0.3;
      let cur = 0;
      heads.forEach((h, i) => { if (h.getBoundingClientRect().top < line) cur = i; });
      tocLinks.forEach((a, i) => a.classList.toggle('is-on', i === cur));
    });
    scrollFx[scrollFx.length - 1]();
    tocLinks.forEach((a) => a.addEventListener('click', () => { if (toc && window.matchMedia('(max-width: 960px)').matches) toc.open = false; }));
  }
  const copyBtn = $('[data-copy-link]');
  if (copyBtn) {
    copyBtn.addEventListener('click', async () => {
      try { await navigator.clipboard.writeText(copyBtn.dataset.copyLink); } catch (e) { return; }
      const msg = $('[data-copied]');
      if (msg) { msg.hidden = false; setTimeout(() => { msg.hidden = true; }, 2200); }
    });
  }

  /* ---------- Çim Bulucu (görselli quiz, tek soru, otomatik ilerler) ---------- */
  const fp = $('[data-finder]');
  if (fp) {
    const svc = JSON.parse(fp.dataset.services);
    const steps = $$('[data-step]', fp);
    const names = steps.map((st) => $('input', st).name);
    const back = $('[data-finder-back]', fp);
    const form = $('[data-finder-form]', fp);
    const result = $('[data-finder-result]', fp);
    const nav = $('[data-finder-nav]', fp);
    const prog = $('[data-f-progress]', fp);
    const progText = $('[data-f-progress-text]', fp);
    const n = steps.length;
    const labels = {};
    let step = 0;
    const set = (sel, fn) => $$(sel, fp).forEach(fn);

    const paint = () => {
      prog.style.setProperty('--fp', (step / n).toFixed(3));
      progText.textContent = `Soru ${step + 1} / ${n}`;
    };
    const show = (i) => {
      step = i;
      steps.forEach((st, k) => { st.hidden = k !== i; });
      result.hidden = true; form.hidden = false; nav.hidden = false;
      back.disabled = i === 0;
      paint();
    };

    const recommend = (a) => {
      const why = [];
      let main, alt;
      if (a.alan === 'spor') {
        main = 'hali-saha-yapimi'; alt = 'kaucuk-karo-zemin-kaplama';
        why.push('Spor sahası için yoğun kullanıma dayanıklı spor çimi ve drenajlı altyapı gerekir.');
        if (a.bakim === 'yok') why.push('Sentetik saha zemini sulama ve biçme istemez.');
      } else if (a.alan === 'oyun') {
        main = 'kaucuk-karo-zemin-kaplama'; alt = 'sentetik-cim';
        why.push('Oyun ekipmanlarının çevresinde düşme etkisini azaltan kauçuk zemin önerilir.');
        why.push('Ekipman dışındaki alanlar sentetik çimle tamamlanabilir.');
      } else if (a.alan === 'teras') {
        main = 'suni-cim-hali'; alt = 'sentetik-cim';
        why.push('Balkon ve teraslarda toprak olmadığı için serilebilen suni çim halı en pratik çözümdür.');
        if (a.gunes === 'tam') why.push('UV dayanımlı ürünler tam güneşte rengini korur.');
      } else {
        const zor = a.gunes === 'golge' || a.bakim === 'yok' || a.kullanim === 'yogun';
        if (zor) {
          main = 'sentetik-cim'; alt = a.alan === 'site' ? 'peyzaj-duzenleme' : 'canli-rulo-cim';
          if (a.gunes === 'golge') why.push('Gölgede canlı çim zor tutunur; sentetik çim ışıktan bağımsız yeşil kalır.');
          if (a.bakim === 'yok') why.push('Sulama, biçme ve gübre gerektirmez.');
          if (a.kullanim === 'yogun') why.push('Yoğun kullanımda yıpranma ve çamurlaşma yapmaz.');
        } else {
          main = 'canli-rulo-cim'; alt = 'cim-tohumu';
          why.push(a.gunes === 'tam' ? 'Tam güneş canlı çim için en iyi koşuldur.' : 'Yarı gölgede de uygun çim türüyle canlı çim iyi gelişir.');
          why.push('Düzenli bakım yapabildiğiniz için en doğal sonucu canlı çim verir.');
          if (a.alan === 'site') why.push('Geniş alanlarda peyzaj düzenlemesiyle birlikte planlanabilir.');
        }
      }
      return { main, alt, why };
    };

    const finish = () => {
      const a = Object.fromEntries(new FormData(form));
      const r = recommend(a);
      const m = svc[r.main], al = svc[r.alt];
      set('[data-r-img]', (el) => { el.src = m.img; el.alt = `${m.name} uygulaması`; });
      set('[data-r-name]', (el) => { el.textContent = m.name; });
      set('[data-r-desc]', (el) => { el.textContent = m.desc; });
      set('[data-r-why]', (el) => { el.innerHTML = r.why.map((w) => `<li>${w}</li>`).join(''); });
      set('[data-r-alt]', (el) => { el.href = al.url || `#hizmet-${r.alt}`; });
      set('[data-r-alt-img]', (el) => { el.src = al.img; el.alt = `${al.name} uygulaması`; });
      set('[data-r-alt-name]', (el) => { el.textContent = al.name; });
      set('[data-r-answers]', (el) => { el.innerHTML = names.map((nm) => `<span>${labels[nm]}</span>`).join(''); });
      const msg = `Merhaba, Çim Bulucu ile ${m.name} önerisi aldım. Alan: ${labels.alan}, Güneş: ${labels.gunes}, Kullanım: ${labels.kullanim}, Bakım: ${labels.bakim}. Ücretsiz keşif istiyorum.`;
      set('[data-r-cta]', (el) => { el.href = `https://wa.me/905342955049?text=${encodeURIComponent(msg)}`; });
      set('[data-r-calc]', (el) => { el.dataset.product = m.calc; });
      form.hidden = true; nav.hidden = true; result.hidden = false;
      step = n;
    };

    // click: aynı cevap yeniden seçildiğinde de (Değiştir sonrası) ilerlesin; ok tuşları da click üretir
    form.addEventListener('click', (e) => {
      const input = e.target;
      if (input.type !== 'radio' || !input.dataset.label) return;
      labels[input.name] = input.dataset.label;
      if (steps.indexOf(input.closest('[data-step]')) !== step) return;
      // Geri dönüp bir cevabı değiştirdiyse ve sonrakiler doluysa doğrudan sonuca geç
      const next = names.findIndex((nm, k) => k > step && !labels[nm]);
      setTimeout(() => (next > -1 ? show(next) : finish()), reduceMotion ? 0 : 260);
    });
    back.addEventListener('click', () => step > 0 && show(step - 1));
    set('[data-finder-reset]', (btn) => btn.addEventListener('click', () => {
      form.reset();
      Object.keys(labels).forEach((k) => delete labels[k]);
      show(0);
      $('input', steps[0]).focus({ preventScroll: true });
      fp.scrollIntoView({ block: 'start' });
    }));
    // Hesaplayıcıya ürünü seçili geç
    set('[data-r-calc]', (btn) => btn.addEventListener('click', () => {
      const prod = btn.dataset.product;
      const radio = prod && $(`[data-calc] input[name="urun"][value="${prod}"]`);
      if (radio) { radio.checked = true; radio.dispatchEvent(new Event('change', { bubbles: true })); }
    }));
    show(0);
  }

  /* ---------- Projeler: sürüklenebilir carousel ---------- */
  const car = $('[data-car-track]');
  if (car) {
    const bar = $('[data-car-bar]');
    const prev = $('[data-car-prev]');
    const next = $('[data-car-next]');
    const upd = () => {
      const max = car.scrollWidth - car.clientWidth;
      const vis = car.clientWidth / car.scrollWidth;
      bar.style.width = `${vis * 100}%`;
      bar.style.transform = `translateX(${max > 0 ? (car.scrollLeft / max) * (1 / vis - 1) * 100 : 0}%)`;
      if (prev) prev.disabled = car.scrollLeft < 4;
      if (next) next.disabled = car.scrollLeft > max - 4;
    };
    const stepW = () => Math.max(car.clientWidth * 0.6, 280);
    prev?.addEventListener('click', () => car.scrollBy({ left: -stepW(), behavior: 'smooth' }));
    next?.addEventListener('click', () => car.scrollBy({ left: stepW(), behavior: 'smooth' }));
    car.addEventListener('scroll', upd, { passive: true });
    window.addEventListener('resize', upd);
    car.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowRight') { e.preventDefault(); car.scrollBy({ left: stepW(), behavior: 'smooth' }); }
      if (e.key === 'ArrowLeft') { e.preventDefault(); car.scrollBy({ left: -stepW(), behavior: 'smooth' }); }
    });
    // Fareyle sürükleme (dokunmatikte tarayıcının kendi kaydırması kullanılır)
    let down = false, moved = false, x0 = 0, s0 = 0;
    car.addEventListener('pointerdown', (e) => {
      if (e.pointerType !== 'mouse' || e.button !== 0) return;
      down = true; moved = false; x0 = e.clientX; s0 = car.scrollLeft;
    });
    window.addEventListener('pointermove', (e) => {
      if (!down) return;
      const dx = e.clientX - x0;
      if (!moved && Math.abs(dx) > 5) { moved = true; car.classList.add('is-drag'); }
      if (moved) car.scrollLeft = s0 - dx;
    });
    window.addEventListener('pointerup', () => {
      if (!down) return;
      down = false;
      car.classList.remove('is-drag');
    });
    // Sürükleme bittiğinde görsel büyütme açılmasın
    car.addEventListener('click', (e) => { if (moved) { e.preventDefault(); e.stopImmediatePropagation(); moved = false; } }, true);
    upd();
  }

  /* ---------- Instagram şablonu: sekme filtresi + üzerine gelince video ---------- */
  const ig = $('[data-ig]');
  if (ig) {
    const posts = $$('.ig__post', ig);
    $$('[data-ig-tab]', ig).forEach((tab, _, tabs) => tab.addEventListener('click', () => {
      tabs.forEach((t) => { const on = t === tab; t.classList.toggle('is-on', on); t.setAttribute('aria-selected', on); });
      const f = tab.dataset.igTab;
      posts.forEach((p) => { p.hidden = f !== 'all' && p.dataset.type !== f; });
    }));
    if (!reduceMotion && window.matchMedia('(hover: hover)').matches) {
      posts.forEach((p) => {
        const v = $('video', p);
        if (!v) return;
        const a = $('a', p);
        a.addEventListener('mouseenter', () => {
          if (!v.src) v.src = v.dataset.src;
          v.play().then(() => p.classList.add('is-playing')).catch(() => {});
        });
        a.addEventListener('mouseleave', () => { v.pause(); p.classList.remove('is-playing'); });
      });
    }
  }

  /* ---------- Hesaplayıcı ---------- */
  const calc = $('[data-calc]');
  if (calc) {
    const fmt = (n, d = 0) => n.toLocaleString('tr-TR', { maximumFractionDigits: d, minimumFractionDigits: 0 });
    const update = () => {
      const en = parseFloat(calc.en.value) || 0;
      const boy = parseFloat(calc.boy.value) || 0;
      const p = calc.querySelector('input[name="urun"]:checked');
      const area = en * boy;
      const per = parseFloat(p.dataset.per);
      const waste = parseFloat(p.dataset.waste);
      let need = area * per * (1 + waste);
      const unit = p.dataset.unit;
      need = unit === 'kg' ? Math.ceil(need * 10) / 10 : Math.ceil(need);
      $('[data-calc-area]', calc).textContent = fmt(area, 1);
      $('[data-calc-need]', calc).textContent = fmt(need, unit === 'kg' ? 1 : 0);
      $('[data-calc-unit]', calc).textContent = unit;
      $('[data-calc-hint]', calc).textContent = p.dataset.hint;
      const msg = `Merhaba, ${p.dataset.label} için teklif almak istiyorum. Alan: ${fmt(en, 1)} m × ${fmt(boy, 1)} m = ${fmt(area, 1)} m² (yaklaşık ${fmt(need, 1)} ${unit}).`;
      $('[data-calc-cta]', calc).href = `https://wa.me/905342955049?text=${encodeURIComponent(msg)}`;
    };
    calc.addEventListener('input', update);
    calc.addEventListener('change', update);
    update();
  }

  /* ---------- SSS: aynı anda tek soru açık (name="sss" desteklemeyen tarayıcılar için) ---------- */
  $$('details.qa').forEach((d) => d.addEventListener('toggle', () => {
    if (d.open) $$('details.qa[open]').forEach((o) => { if (o !== d) o.open = false; });
  }));

  /* Header araması sunucuda yönlenir: /arama/?q= → en uygun sayfa (pages/search.php) */
})();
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
