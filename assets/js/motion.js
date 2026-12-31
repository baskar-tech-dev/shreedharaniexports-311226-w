(() => {
  'use strict';

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Pause marquees cleanly when off-screen (works even without GSAP)
  const marqueeBand = document.querySelector('.kinetic-marquee-band');
  if (marqueeBand && 'IntersectionObserver' in window) {
    const mio = new IntersectionObserver((entries) => {
      entries.forEach((e) => marqueeBand.classList.toggle('is-offscreen', !e.isIntersecting));
    }, { threshold: 0.05 });
    mio.observe(marqueeBand);
  }

  // Ultra-quick non-blocking page transition veil on internal links
  const veil = document.getElementById('pageVeil');
  if (veil && !reduceMotion) {
    document.addEventListener('click', (e) => {
      const a = e.target.closest('a[href]');
      if (!a) return;
      const href = a.getAttribute('href') || '';
      if (
        e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey ||
        a.target === '_blank' || href.startsWith('#') || href.startsWith('mailto:') ||
        href.startsWith('tel:') || href.startsWith('http') || (!href.includes('.php') && !href.includes('.html'))
      ) return;
      e.preventDefault();
      veil.classList.add('is-covering');
      setTimeout(() => { window.location.href = href; }, 190);
    });
    window.addEventListener('pageshow', () => veil.classList.remove('is-covering'));
  }

  // =========================================================
  // A0. MONOLITH EDITORIAL ATELIER HERO — LIVING CHAPTER STAGE
  // =========================================================
  const atelierHero = document.querySelector('.atelier-hero');
  if (atelierHero) {
    const slides = Array.from(atelierHero.querySelectorAll('.atelier-slide'));
    const tabs = Array.from(atelierHero.querySelectorAll('.atelier-chapter-btn'));
    const numEl = document.getElementById('atelierChapterNum');
    const badgeEl = document.getElementById('atelierChapterBadge');
    const titleEl = document.getElementById('atelierChapterTitle');
    const descEl = document.getElementById('atelierChapterDesc');

    let currentIdx = 0;
    let timerId = null;
    let isPaused = false;
    const INTERVAL = 5500;

    const activateSlide = (nextIdx) => {
      currentIdx = (nextIdx + slides.length) % slides.length;
      slides.forEach((s, i) => s.classList.toggle('is-active', i === currentIdx));
      tabs.forEach((t, i) => {
        const active = i === currentIdx;
        t.classList.remove('is-active');
        t.setAttribute('aria-selected', String(active));
        if (active) {
          // Force reflow so the CSS progress bar restarts cleanly from 0%
          void t.offsetWidth;
          t.classList.add('is-active');
          if (numEl) numEl.textContent = t.dataset.num || '';
          if (badgeEl) badgeEl.textContent = t.dataset.badge || '';
          if (titleEl) {
            titleEl.style.opacity = '0';
            setTimeout(() => {
              titleEl.textContent = t.dataset.title || '';
              titleEl.style.opacity = '1';
            }, 130);
          }
          if (descEl) {
            descEl.style.opacity = '0';
            setTimeout(() => {
              descEl.textContent = t.dataset.desc || '';
              descEl.style.opacity = '1';
            }, 150);
          }
        }
      });
    };

    const startAuto = () => {
      if (reduceMotion) return;
      clearInterval(timerId);
      timerId = setInterval(() => {
        if (!isPaused) activateSlide(currentIdx + 1);
      }, INTERVAL);
    };

    tabs.forEach((btn, i) => {
      btn.addEventListener('click', () => {
        activateSlide(i);
        startAuto();
      });
    });

    const prevBtn = document.getElementById('atelierPrevBtn');
    const nextBtn = document.getElementById('atelierNextBtn');
    if (prevBtn) prevBtn.addEventListener('click', () => { activateSlide(currentIdx - 1); startAuto(); });
    if (nextBtn) nextBtn.addEventListener('click', () => { activateSlide(currentIdx + 1); startAuto(); });

    atelierHero.addEventListener('mouseenter', () => {
      isPaused = true;
      atelierHero.classList.add('is-paused');
    });
    atelierHero.addEventListener('mouseleave', () => {
      isPaused = false;
      atelierHero.classList.remove('is-paused');
    });

    if (slides.length > 1) startAuto();
  }

  if (reduceMotion || !window.gsap) return;
  if (window.ScrollTrigger) gsap.registerPlugin(ScrollTrigger);

  // =========================================================
  // A. SIGNATURE EDITORIAL SPLIT HERO GSAP ENTRANCE
  // =========================================================
  if (atelierHero) {
    const atl = gsap.timeline({ defaults: { ease: 'power4.out' } });
    atl.from('.brand-group', { clipPath: 'inset(0 100% 0 0)', opacity: 0, duration: 0.55 }, 0);
    atl.from('.atelier-kicker', { y: 12, opacity: 0, duration: 0.5 }, 0.08);
    atl.from('.atelier-title .hw-inner', { yPercent: 108, duration: 0.78, stagger: 0.08 }, 0.14);
    atl.from('.atelier-subhead, .atelier-lead, .atelier-cta-row, .atelier-trust-grid', { y: 16, opacity: 0, duration: 0.55, stagger: 0.08 }, 0.3);
    atl.from('.atelier-frame', { scale: 0.96, opacity: 0, duration: 0.75, ease: 'power3.out', clearProps: 'transform,opacity' }, 0.2);
    atl.from('.atelier-thumbs', { y: 14, opacity: 0, duration: 0.55 }, 0.45);
  }

  // Legacy Solid Navy Hero hook (kept safe if used elsewhere)
  const mfgHero = document.querySelector('.mfg-hero');
  if (mfgHero) {
    const mtl = gsap.timeline({ defaults: { ease: 'power4.out' } });
    mtl.from('.brand-group', { clipPath: 'inset(0 100% 0 0)', opacity: 0, duration: 0.6 }, 0);
    mtl.from('.mfg-kicker', { y: 12, opacity: 0, duration: 0.5 }, 0.08);
    mtl.from('.mfg-title .hw-inner', { yPercent: 108, duration: 0.78, stagger: 0.09 }, 0.14);
    mtl.from('.mfg-lead, .mfg-trust-checks, .hero-cta-row', { y: 16, opacity: 0, duration: 0.55, stagger: 0.08 }, 0.34);
    mtl.from('.h3-shape', {
      scale: 0.86,
      opacity: 0,
      duration: 0.75,
      stagger: 0.12,
      ease: 'back.out(1.35)',
      clearProps: 'transform,opacity'
    }, 0.22);

    // Subtle desktop pointer parallax on the 3 collage shapes
    const mmHero = gsap.matchMedia();
    mmHero.add('(min-width: 1024px) and (pointer: fine)', () => {
      const shapes = gsap.utils.toArray('.h3-shape');
      const xs = shapes.map((el) => gsap.quickTo(el, 'x', { duration: 0.55, ease: 'power3' }));
      const ys = shapes.map((el) => gsap.quickTo(el, 'y', { duration: 0.55, ease: 'power3' }));
      const onMove = (e) => {
        const nx = (e.clientX / window.innerWidth - 0.5) * 2;
        const ny = (e.clientY / window.innerHeight - 0.5) * 2;
        xs.forEach((fn, i) => fn(nx * (i === 0 ? -8 : i === 1 ? 10 : 5)));
        ys.forEach((fn, i) => fn(ny * (i === 0 ? -6 : i === 1 ? 8 : -5)));
      };
      mfgHero.addEventListener('mousemove', onMove, { passive: true });
      return () => mfgHero.removeEventListener('mousemove', onMove);
    });
  }

  // Legacy export hero hook (kept safe if used elsewhere)
  const exportHero = document.querySelector('.export-hero');
  if (exportHero) {
    const etl = gsap.timeline({ defaults: { ease: 'power4.out' } });
    etl.from('.brand-group', { clipPath: 'inset(0 100% 0 0)', opacity: 0, duration: 0.6 }, 0);
    etl.from('.export-hero-bg img', { scale: 1.08, duration: 1.15, ease: 'power2.out' }, 0);
    etl.from('.export-kicker', { y: 14, opacity: 0, duration: 0.55 }, 0.1);
    etl.from('.export-title .hw-inner', { yPercent: 108, duration: 0.78, stagger: 0.09 }, 0.15);
    etl.from('.export-lead, .hero-cta-row, .export-trust-inline', { y: 18, opacity: 0, duration: 0.55, stagger: 0.08 }, 0.35);
    etl.from('.export-facility-card', { y: 20, scale: 0.97, opacity: 0, duration: 0.65, ease: 'power3.out', clearProps: 'transform,opacity' }, 0.2);

    if (window.ScrollTrigger) {
      gsap.to('.export-hero-bg img', {
        yPercent: 10,
        ease: 'none',
        scrollTrigger: { trigger: exportHero, start: 'top top', end: 'bottom top', scrub: 0.6 }
      });
    }
  }

  // Legacy campaign hero hook (kept safe if used elsewhere)
  const hero = document.querySelector('.campaign-hero');
  if (hero) {
    const tl = gsap.timeline({ defaults: { ease: 'power4.out' } });

    // Logo clipping reveal
    tl.from('.brand-group', {
      clipPath: 'inset(0 100% 0 0)',
      opacity: 0,
      duration: 0.65
    }, 0);

    // Diagonal slashes slide along angle
    tl.from('.hero-slash-white, .hero-slash-yellow, .hero-slash-lime', {
      x: 110,
      opacity: 0,
      duration: 0.85,
      stagger: 0.08
    }, 0.05);

    // Headline word/line staggered rise
    tl.from('.hero-headline .hw-inner', {
      yPercent: 108,
      duration: 0.8,
      stagger: 0.09
    }, 0.12);

    // Brush stroke self-draw under THE WORLD.
    const worldStroke = hero.querySelector('.hero-world svg path');
    if (worldStroke && worldStroke.getTotalLength) {
      const len = worldStroke.getTotalLength();
      gsap.set(worldStroke, { strokeDasharray: len, strokeDashoffset: len });
      tl.to(worldStroke, { strokeDashoffset: 0, duration: 0.7, ease: 'power2.out' }, 0.55);
    }

    // Lead copy + CTAs pop
    tl.from('.hero-micro, .hero-lead, .hero-cta-row', {
      y: 22,
      opacity: 0,
      duration: 0.6,
      stagger: 0.08
    }, 0.35);

    // Right portraits curtain clip-path reveal (seamless full-height)
    tl.from('.hero-portrait', {
      clipPath: 'inset(100% 0% 0% 0%)',
      scale: 1.05,
      duration: 0.85,
      stagger: 0.12
    }, 0.2);

    // Genuine factory diagonal window reveal
    tl.from('.hero-factory-window', {
      clipPath: 'inset(0% 0% 100% 0%)',
      duration: 0.85
    }, 0.28);

    // Script badge pop-in + yellow swoosh draw
    tl.from('.hero-script-badge', {
      scale: 0.82,
      opacity: 0,
      duration: 0.55,
      ease: 'back.out(1.45)'
    }, 0.58);

    const scriptStroke = hero.querySelector('.hero-script-badge svg path');
    if (scriptStroke && scriptStroke.getTotalLength) {
      const sLen = scriptStroke.getTotalLength();
      gsap.set(scriptStroke, { strokeDasharray: sLen, strokeDashoffset: sLen });
      tl.to(scriptStroke, { strokeDashoffset: 0, duration: 0.55, ease: 'power2.out' }, 0.75);
    }

    // Desktop-only subtle parallax + pointer interaction
    const mm = gsap.matchMedia();
    mm.add('(min-width: 1024px) and (pointer: fine)', () => {
      const portraits = gsap.utils.toArray('.hero-portrait');
      const scriptEl = document.querySelector('.hero-script-badge');
      const xP = portraits.map((el) => gsap.quickTo(el, 'x', { duration: 0.55, ease: 'power3' }));
      const yP = portraits.map((el) => gsap.quickTo(el, 'y', { duration: 0.55, ease: 'power3' }));
      const xS = scriptEl ? gsap.quickTo(scriptEl, 'x', { duration: 0.65, ease: 'power3' }) : null;
      const yS = scriptEl ? gsap.quickTo(scriptEl, 'y', { duration: 0.65, ease: 'power3' }) : null;

      const onMove = (e) => {
        const nx = (e.clientX / window.innerWidth - 0.5) * 2;
        const ny = (e.clientY / window.innerHeight - 0.5) * 2;
        xP.forEach((fn, i) => fn(nx * (i === 0 ? -9 : 11)));
        yP.forEach((fn, i) => fn(ny * (i === 0 ? -6 : 8)));
        if (xS && yS) { xS(nx * 6); yS(ny * 5); }
      };
      hero.addEventListener('mousemove', onMove, { passive: true });
      return () => hero.removeEventListener('mousemove', onMove);
    });

    // Scroll-scrubbed factory window parallax
    if (window.ScrollTrigger) {
      gsap.to('.hero-factory-window img', {
        yPercent: 12,
        ease: 'none',
        scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: 0.6 }
      });
    }
  }

  // =========================================================
  // B. SCROLL-TRIGGERED POP MOTION & STORYTELLING
  // =========================================================
  if (window.ScrollTrigger) {
    // Floating trust bar pop entrance (never stuck invisible on fast scroll)
    gsap.from('.trust-pill', {
      y: 22,
      scale: 0.94,
      opacity: 0,
      duration: 0.55,
      stagger: 0.1,
      ease: 'back.out(1.4)',
      immediateRender: false,
      clearProps: 'transform,opacity',
      scrollTrigger: { trigger: '.trust-bar-wrap', start: 'top 95%', once: true }
    });

    // Collection accordion entrance (never stuck invisible on fast scroll)
    if (document.querySelector('.b2b-accordion')) {
      gsap.from('.b2b-accordion', {
        y: 22,
        opacity: 0,
        duration: 0.65,
        ease: 'power3.out',
        clearProps: 'transform,opacity',
        scrollTrigger: { trigger: '.b2b-accordion', start: 'top 92%', once: true }
      });
    }

    // Orange fabric wave scroll drift
    if (document.querySelector('.fabric-wave')) {
      gsap.to('.fabric-wave', {
        y: -36,
        x: -18,
        ease: 'none',
        scrollTrigger: { trigger: '.cream-showcase', start: 'top bottom', end: 'bottom top', scrub: 0.8 }
      });
    }

    // 9-Stage Journey vertical progress spine scrub
    if (document.querySelector('.journey-spine-fill')) {
      gsap.to('.journey-spine-fill', {
        scaleY: 1,
        ease: 'none',
        scrollTrigger: {
          trigger: '.journey-steps-wrap',
          start: 'top 70%',
          end: 'bottom 55%',
          scrub: 0.5
        }
      });
    }

    // 4-Stage Quality horizontal connector line draw
    const qaLine = document.querySelector('.qa-connector-svg path');
    if (qaLine && qaLine.getTotalLength) {
      const qLen = qaLine.getTotalLength();
      gsap.set(qaLine, { strokeDasharray: qLen, strokeDashoffset: qLen });
      gsap.to(qaLine, {
        strokeDashoffset: 0,
        duration: 1.0,
        ease: 'power2.out',
        scrollTrigger: { trigger: '.qa-connector-wrap', start: 'top 80%', once: true }
      });
    }

    // Quality & Market flag cards staggered pop (single source of truth — removes .will-animate clash)
    document.querySelectorAll('.qa-grid').forEach((grid) => {
      Array.from(grid.children).forEach((child) => child.classList.add('is-visible'));
      gsap.from(grid.children, {
        y: 20,
        scale: 0.94,
        opacity: 0,
        duration: 0.48,
        stagger: 0.07,
        ease: 'back.out(1.35)',
        immediateRender: false,
        clearProps: 'transform,opacity',
        scrollTrigger: { trigger: grid, start: 'top 95%', once: true }
      });
    });

    // CSR Trio clip-path image reveal (never stuck invisible)
    document.querySelectorAll('.csr-pillar-img img').forEach((img) => {
      gsap.from(img, {
        clipPath: 'inset(12% 0% 0% 0%)',
        scale: 1.06,
        duration: 0.75,
        ease: 'power3.out',
        immediateRender: false,
        clearProps: 'clipPath,transform',
        scrollTrigger: { trigger: img, start: 'top 92%', once: true }
      });
    });

    // Animate SVG trade arcs drawing in when map scrolls into view
    const mapBoard = document.getElementById('realExportMap');
    if (mapBoard) {
      ScrollTrigger.create({
        trigger: mapBoard,
        start: 'top 82%',
        once: true,
        onEnter: () => {
          setTimeout(() => {
            const arcs = mapBoard.querySelectorAll('path.trade-arc');
            arcs.forEach((p, idx) => {
              if (!p.getTotalLength) return;
              const len = p.getTotalLength();
              gsap.fromTo(p, { strokeDashoffset: len }, { strokeDashoffset: 0, duration: 0.9, delay: idx * 0.07, ease: 'power2.out' });
            });
            const pins = mapBoard.querySelectorAll('g.geo-pin');
            gsap.from(pins, { scale: 0, transformOrigin: 'center center', duration: 0.45, stagger: 0.06, ease: 'back.out(1.7)' });
          }, 180);
        }
      });
    }
  }

  // =========================================================
  // C. FACTORY EXPLORER & JOURNEY TRANSITION HOOKS
  // =========================================================
  document.addEventListener('md:journey-change', () => {
    const jCap = document.querySelector('.journey-caption');
    if (jCap) {
      gsap.fromTo(jCap, { y: 8, opacity: 0.55 }, { y: 0, opacity: 1, duration: 0.34, ease: 'power3.out' });
    }
  });

  document.addEventListener('md:dept-change', (e) => {
    const idx = e?.detail?.index ?? 0;
    const frame = document.getElementById('deptShapeFrame');
    const img = document.getElementById('deptImg');
    const title = document.getElementById('deptTitle');
    const summary = document.getElementById('deptSummary');
    const specs = document.querySelector('.fw-inline-specs');

    if (frame) {
      for (let i = 0; i < 12; i++) frame.classList.remove(`shape-${i}`);
      frame.classList.add(`shape-${idx}`);
    }
    if (img) {
      gsap.fromTo(img,
        { xPercent: 18, scale: 1.06, opacity: 0.4 },
        { xPercent: 0, scale: 1, opacity: 1, duration: 0.55, ease: 'power3.out' }
      );
    }
    gsap.fromTo([title, summary, specs].filter(Boolean),
      { x: 26, opacity: 0 },
      { x: 0, opacity: 1, duration: 0.42, stagger: 0.06, ease: 'power3.out' }
    );
  });

  // Native CSS-sticky scroll progression for 9-Department Factory Explorer (zero pin overlap!)
  const fwTrack = document.getElementById('factory-scroll-track');
  if (window.ScrollTrigger && fwTrack) {
    const mmExp = gsap.matchMedia();
    mmExp.add('(min-width: 980px)', () => {
      const total = window.__mdDeptCount || 9;
      ScrollTrigger.create({
        trigger: fwTrack,
        start: 'top 78px',
        end: 'bottom bottom',
        scrub: true,
        onUpdate: (self) => {
          const idx = Math.min(total - 1, Math.floor(self.progress * total));
          if (typeof window.__mdSelectDept === 'function') {
            window.__mdSelectDept(idx, 'scroll');
          }
          const fill = document.getElementById('expProgressFill');
          if (fill) {
            fill.style.width = `${Math.max(11.11, self.progress * 100)}%`;
          }
        }
      });
    });
    window.addEventListener('load', () => ScrollTrigger.refresh());
  }
})();
