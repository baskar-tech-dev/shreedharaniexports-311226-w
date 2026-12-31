(() => {
  'use strict';

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Interactive Horizontal Navy Division Accordion (desktop hover + click/keyboard)
  const accPanels = Array.from(document.querySelectorAll('[data-acc-panel]'));
  if (accPanels.length) {
    const activatePanel = (target) => {
      accPanels.forEach((p) => {
        const active = p === target;
        p.classList.toggle('is-active', active);
        p.setAttribute('aria-expanded', String(active));
      });
    };
    const isFinePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    accPanels.forEach((panel) => {
      panel.addEventListener('click', (e) => {
        if (e.target.closest('a')) return;
        activatePanel(panel);
      });
      panel.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          activatePanel(panel);
        }
      });
      if (isFinePointer) {
        panel.addEventListener('mouseenter', () => activatePanel(panel));
      }
    });
  }

  // Lookbook view mode toggle (Editorial Bento ↔ Uniform Index Grid)
  const lookbookGrid = document.getElementById('lookbookGrid');
  const lookbookBtns = document.querySelectorAll('[data-lookbook-view]');
  if (lookbookGrid && lookbookBtns.length) {
    lookbookBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const mode = btn.dataset.lookbookView;
        lookbookGrid.classList.toggle('is-editorial', mode === 'editorial');
        lookbookBtns.forEach((b) => {
          const active = b === btn;
          b.classList.toggle('is-active', active);
          b.setAttribute('aria-pressed', String(active));
        });
      });
    });
  }

  // Header scroll state
  const header = document.getElementById('siteHeader');
  if (header) {
    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 24);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // Dropdown click toggle (touch & keyboard)
  document.querySelectorAll('.nav-dropdown-btn').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const parent = btn.closest('.has-dropdown');
      const open = parent.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', String(open));
    });
  });
  document.addEventListener('click', () => {
    document.querySelectorAll('.has-dropdown.is-open').forEach((el) => {
      el.classList.remove('is-open');
      const b = el.querySelector('.nav-dropdown-btn');
      if (b) b.setAttribute('aria-expanded', 'false');
    });
  });

  // Mobile drawer
  const menuToggle = document.getElementById('menuToggle');
  const drawer = document.getElementById('mobileDrawer');
  const drawerClose = document.getElementById('drawerClose');
  const backdrop = document.getElementById('drawerBackdrop');

  const setDrawer = (open) => {
    if (!drawer) return;
    drawer.classList.toggle('is-open', open);
    drawer.setAttribute('aria-hidden', String(!open));
    if (backdrop) backdrop.classList.toggle('is-open', open);
    if (menuToggle) menuToggle.setAttribute('aria-expanded', String(open));
    document.body.style.overflow = open ? 'hidden' : '';
  };

  if (menuToggle) menuToggle.addEventListener('click', () => setDrawer(true));
  if (drawerClose) drawerClose.addEventListener('click', () => setDrawer(false));
  if (backdrop) backdrop.addEventListener('click', () => setDrawer(false));
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      setDrawer(false);
      closeLightbox();
      document.querySelectorAll('.has-dropdown.is-open').forEach((el) => {
        el.classList.remove('is-open');
        const b = el.querySelector('.nav-dropdown-btn');
        if (b) b.setAttribute('aria-expanded', 'false');
      });
    }
  });

  // Reveal on scroll (progressive enhancement — never leaves below-fold cards stuck invisible)
  const reveals = document.querySelectorAll('.reveal');
  if (!reduceMotion && 'IntersectionObserver' in window && reveals.length) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting || entry.boundingClientRect.top < window.innerHeight * 1.1) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.01, rootMargin: '0px 0px 80px 0px' });
    reveals.forEach((el) => {
      const rect = el.getBoundingClientRect();
      if (rect.top < window.innerHeight * 1.05) {
        el.classList.add('is-visible');
      } else {
        el.classList.add('will-animate');
        io.observe(el);
      }
    });
    // Hard safety net: never leave any element invisible after scrolling near it
    let revealTimer;
    window.addEventListener('scroll', () => {
      clearTimeout(revealTimer);
      revealTimer = setTimeout(() => {
        document.querySelectorAll('.reveal.will-animate:not(.is-visible)').forEach((el) => {
          if (el.getBoundingClientRect().top < window.innerHeight + 200) {
            el.classList.add('is-visible');
            io.unobserve(el);
          }
        });
      }, 120);
    }, { passive: true });
  }

  // Full-bleed Industrial Manufacturing Hero Slideshow
  const mfgSlides = Array.from(document.querySelectorAll('.mfg-slide'));
  const mfgDots = Array.from(document.querySelectorAll('.mfg-dot'));
  if (mfgSlides.length && mfgDots.length) {
    let mfgIdx = 0;
    let mfgTimer;
    const goMfg = (idx) => {
      mfgIdx = (idx + mfgSlides.length) % mfgSlides.length;
      mfgSlides.forEach((s, i) => s.classList.toggle('is-active', i === mfgIdx));
      mfgDots.forEach((d, i) => d.classList.toggle('is-active', i === mfgIdx));
    };
    const startMfg = () => {
      clearInterval(mfgTimer);
      if (!reduceMotion) mfgTimer = setInterval(() => goMfg(mfgIdx + 1), 5000);
    };
    mfgDots.forEach((btn, i) => {
      btn.addEventListener('click', () => { goMfg(i); startMfg(); });
      btn.addEventListener('pointerenter', () => { goMfg(i); startMfg(); });
    });
    startMfg();
  }

  // B2B Hero Facility Preview Card switcher (auto-cycles + hover/click)
  const efcTabs = Array.from(document.querySelectorAll('.efc-tab'));
  const efcImg = document.getElementById('efcImg');
  const efcTag = document.getElementById('efcTag');
  const efcTitle = document.getElementById('efcTitle');
  if (efcTabs.length && efcImg) {
    efcTabs.forEach((t) => { const p = new Image(); p.src = t.dataset.efcSrc; });
    let efcIdx = 0;
    let efcTimer;
    const showEfc = (idx) => {
      efcIdx = (idx + efcTabs.length) % efcTabs.length;
      const t = efcTabs[efcIdx];
      efcTabs.forEach((b, i) => b.classList.toggle('is-active', i === efcIdx));
      efcImg.style.opacity = '0.35';
      setTimeout(() => {
        efcImg.src = t.dataset.efcSrc;
        efcImg.alt = t.dataset.efcTitle || '';
        efcImg.style.opacity = '1';
      }, 150);
      if (efcTag) efcTag.textContent = t.dataset.efcTag || '';
      if (efcTitle) efcTitle.textContent = t.dataset.efcTitle || '';
    };
    const startAuto = () => {
      clearInterval(efcTimer);
      if (!reduceMotion) efcTimer = setInterval(() => showEfc(efcIdx + 1), 4500);
    };
    efcTabs.forEach((btn, i) => {
      btn.addEventListener('pointerenter', () => { showEfc(i); startAuto(); });
      btn.addEventListener('click', () => { showEfc(i); startAuto(); });
    });
    const card = document.querySelector('.export-facility-card');
    if (card) {
      card.addEventListener('pointerenter', () => clearInterval(efcTimer));
      card.addEventListener('pointerleave', startAuto);
    }
    startAuto();
  }

  // Animated counters
  const counters = document.querySelectorAll('[data-counter]');
  if (counters.length) {
    const runCounter = (el) => {
      const target = Number(el.dataset.counter || 0);
      const suffix = el.dataset.suffix || '';
      if (reduceMotion || !target) {
        el.textContent = target.toLocaleString() + suffix;
        return;
      }
      const start = performance.now();
      const dur = 1100;
      const tick = (now) => {
        const p = Math.min((now - start) / dur, 1);
        const eased = 1 - Math.pow(1 - p, 3);
        el.textContent = Math.round(target * eased).toLocaleString() + suffix;
        if (p < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    };

    if ('IntersectionObserver' in window) {
      const cio = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            runCounter(entry.target);
            cio.unobserve(entry.target);
          }
        });
      }, { threshold: 0.35 });
      counters.forEach((c) => cio.observe(c));
    } else {
      counters.forEach(runCounter);
    }
  }

  // Capability Explorer (Homepage Section 04)
  const capButtons = document.querySelectorAll('[data-cap-btn]');
  const capDataEl = document.getElementById('capabilitiesData');
  if (capButtons.length && capDataEl) {
    const caps = JSON.parse(capDataEl.textContent);
    const titleEl = document.getElementById('capTitle');
    const descEl = document.getElementById('capDesc');
    const listEl = document.getElementById('capList');
    const imgEl = document.getElementById('capImg');
    const badgeEl = document.getElementById('capBadge');

    capButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const item = caps[btn.dataset.capBtn];
        if (!item) return;
        capButtons.forEach((b) => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        if (titleEl) titleEl.textContent = item.title;
        if (descEl) descEl.textContent = item.desc;
        if (badgeEl) badgeEl.textContent = item.badge;
        if (imgEl) {
          imgEl.src = item.image;
          imgEl.alt = item.title;
        }
        if (listEl) {
          listEl.innerHTML = item.points.map((pt) => `<li>${pt}</li>`).join('');
        }
      });
    });
  }

  // Manufacturing Journey (Homepage Section 05) — Horizontal Pipeline + Hover Crossfade
  const journeySteps = Array.from(document.querySelectorAll('[data-journey-img]'));
  const jImgA = document.getElementById('journeyImgA');
  const jImgB = document.getElementById('journeyImgB');
  const journeyCapTitle = document.getElementById('journeyCapTitle');
  const journeyCapText = document.getElementById('journeyCapText');
  const journeyCounter = document.getElementById('journeyCounter');
  const pipelineFill = document.getElementById('pipelineLineFill');
  const journeyPrevBtn = document.getElementById('journeyPrevBtn');
  const journeyNextBtn = document.getElementById('journeyNextBtn');
  const journeyNextLabel = document.getElementById('journeyNextLabel');

  if (journeySteps.length && jImgA && jImgB) {
    journeySteps.forEach((s) => { const pre = new Image(); pre.src = s.dataset.journeyImg; });

    let jIdx = 0;
    let frontA = true;
    const activateIdx = (idx) => {
      const next = (idx + journeySteps.length) % journeySteps.length;
      if (next === jIdx && jImgA.dataset.init === '1') return;
      jIdx = next;
      jImgA.dataset.init = '1';
      const step = journeySteps[jIdx];

      journeySteps.forEach((s, i) => {
        s.classList.toggle('is-active', i === jIdx);
        s.classList.toggle('is-done', i < jIdx);
        s.setAttribute('aria-selected', String(i === jIdx));
      });

      if (pipelineFill) {
        pipelineFill.style.width = `${(jIdx / Math.max(1, journeySteps.length - 1)) * 100}%`;
      }
      if (journeyCounter) {
        const num = step.dataset.journeyNum || String(jIdx + 1).padStart(2, '0');
        journeyCounter.innerHTML = `${num} <span>/ ${String(journeySteps.length).padStart(2, '0')}</span>`;
      }
      if (journeyNextLabel) {
        const nxtStep = journeySteps[(jIdx + 1) % journeySteps.length];
        journeyNextLabel.textContent = nxtStep.dataset.journeyTitle || '';
      }

      const incoming = frontA ? jImgB : jImgA;
      const outgoing = frontA ? jImgA : jImgB;
      incoming.src = step.dataset.journeyImg;
      incoming.alt = step.dataset.journeyTitle || '';
      incoming.setAttribute('aria-hidden', 'false');
      outgoing.setAttribute('aria-hidden', 'true');
      requestAnimationFrame(() => {
        incoming.classList.add('is-front');
        outgoing.classList.remove('is-front');
      });
      frontA = !frontA;

      if (journeyCapTitle) journeyCapTitle.textContent = step.dataset.journeyTitle || '';
      if (journeyCapText) journeyCapText.textContent = step.dataset.journeyText || '';
      document.dispatchEvent(new CustomEvent('md:journey-change', { detail: { index: jIdx, step } }));
    };

    journeySteps.forEach((step, i) => {
      step.addEventListener('pointerenter', () => activateIdx(i));
      step.addEventListener('focus', () => activateIdx(i));
      step.addEventListener('click', () => activateIdx(i));
    });
    if (journeyPrevBtn) journeyPrevBtn.addEventListener('click', () => activateIdx(jIdx - 1));
    if (journeyNextBtn) journeyNextBtn.addEventListener('click', () => activateIdx(jIdx + 1));
  }

  // 9-Department Factory Explorer (Homepage Section 06)
  const deptButtons = Array.from(document.querySelectorAll('[data-dept-index]'));
  const deptDataEl = document.getElementById('departmentsData');
  if (deptButtons.length && deptDataEl) {
    const depts = JSON.parse(deptDataEl.textContent);
    const dImg = document.getElementById('deptImg');
    const dBadge = document.getElementById('deptBadge');
    const dTitle = document.getElementById('deptTitle');
    const dSummary = document.getElementById('deptSummary');
    const dMachines = document.getElementById('deptMachines');
    const dHighlights = document.getElementById('deptHighlights');
    const dNote = document.getElementById('deptNote');
    const dCta = document.getElementById('deptCta');
    const dCounter = document.getElementById('expCounter');
    const dFill = document.getElementById('expProgressFill');
    const prevBtn = document.getElementById('expPrevBtn');
    const nextBtn = document.getElementById('expNextBtn');
    let currentIdx = 0;

    const selectDept = (idx, source = 'manual') => {
      const next = (idx + depts.length) % depts.length;
      if (source === 'scroll' && next === currentIdx) return;
      currentIdx = next;
      const d = depts[currentIdx];
      if (!d) return;
      deptButtons.forEach((b, i) => b.classList.toggle('is-active', i === currentIdx));
      if (dImg) { dImg.src = d.image; dImg.alt = d.name + ' department at Sree Dharani Exports'; }
      if (dBadge) dBadge.textContent = `Department ${d.num} — ${d.short}`;
      if (dTitle) dTitle.textContent = d.name;
      if (dSummary) dSummary.textContent = d.summary;
      if (dMachines) dMachines.innerHTML = d.machines.map((m) => `<li>${m}</li>`).join('');
      if (dHighlights) dHighlights.innerHTML = d.highlights.map((h) => `<li>${h}</li>`).join('');
      if (dNote) dNote.textContent = d.note;
      const contactPage = window.location.pathname.endsWith('.php') ? 'contact.php' : 'contact.html';
      if (dCta) dCta.href = `${contactPage}?dept=${encodeURIComponent(d.slug)}#rfq`;
      if (dCounter) dCounter.textContent = `${String(currentIdx + 1).padStart(2, '0')} / ${String(depts.length).padStart(2, '0')}`;
      if (dFill) dFill.style.width = `${((currentIdx + 1) / depts.length) * 100}%`;
      document.dispatchEvent(new CustomEvent('md:dept-change', { detail: { index: currentIdx, dept: d, source } }));
    };

    window.__mdSelectDept = selectDept;
    window.__mdDeptCount = depts.length;

    deptButtons.forEach((btn) => {
      btn.addEventListener('click', () => selectDept(Number(btn.dataset.deptIndex)));
    });
    if (prevBtn) prevBtn.addEventListener('click', () => selectDept(currentIdx - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => selectDept(currentIdx + 1));
  }

  // Interactive Global Markets Map
  const marketsDataEl = document.getElementById('marketsData');
  if (marketsDataEl) {
    const markets = JSON.parse(marketsDataEl.textContent);
    const flagEl = document.getElementById('marketFlag');
    const nameEl = document.getElementById('marketName');
    const regionEl = document.getElementById('marketRegion');
    const noteEl = document.getElementById('marketNote');

    const selectMarket = (code) => {
      const m = markets.find((x) => x.code === code);
      if (!m) return;
      document.querySelectorAll('[data-market-code]').forEach((el) => {
        el.classList.toggle('is-active', el.dataset.marketCode === code);
      });
      if (flagEl) { flagEl.src = m.flag; flagEl.alt = m.name + ' flag'; }
      if (nameEl) nameEl.textContent = m.name;
      if (regionEl) regionEl.textContent = m.region;
      if (noteEl) noteEl.textContent = m.note;
    };

    document.querySelectorAll('[data-market-code]').forEach((el) => {
      el.addEventListener('click', () => selectMarket(el.dataset.marketCode));
      el.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          selectMarket(el.dataset.marketCode);
        }
      });
    });
  }

  // Compacting Before/After Slider
  const compareRange = document.getElementById('compareRange');
  const compareAfter = document.getElementById('compareAfter');
  const compareHandle = document.getElementById('compareHandle');
  if (compareRange && compareAfter && compareHandle) {
    const update = () => {
      const val = compareRange.value;
      compareAfter.style.clipPath = `inset(0 ${100 - val}% 0 0)`;
      compareHandle.style.left = `${val}%`;
    };
    compareRange.addEventListener('input', update);
    update();
  }

  // Lightbox Gallery
  const lightbox = document.getElementById('lightbox');
  const lbImg = document.getElementById('lightboxImg');
  const lbCap = document.getElementById('lightboxCaption');
  const lbItems = Array.from(document.querySelectorAll('[data-lightbox-src]'));
  let lbIndex = 0;

  function showLightbox(idx) {
    if (!lightbox || !lbItems.length) return;
    lbIndex = (idx + lbItems.length) % lbItems.length;
    const item = lbItems[lbIndex];
    lbImg.src = item.dataset.lightboxSrc;
    lbImg.alt = item.dataset.lightboxCaption || '';
    lbCap.textContent = item.dataset.lightboxCaption || '';
    lightbox.classList.add('is-open');
    lightbox.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }

  function closeLightbox() {
    if (!lightbox) return;
    lightbox.classList.remove('is-open');
    lightbox.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  lbItems.forEach((item, idx) => {
    item.addEventListener('click', () => showLightbox(idx));
  });
  const watchFactoryBtn = document.getElementById('watchFactoryBtn');
  if (watchFactoryBtn) {
    const factoryReel = [
      { src: 'assets/images/banner/home-ban1.jpg', cap: 'Sree Dharani Exports — Tiruppur Factory Exterior' },
      { src: 'assets/images/banner/home-ban3.jpg', cap: 'Sewing Unit — 200 Modern Machines (Published)' },
      { src: 'assets/images/knitting.jpg', cap: 'Department 01 — Circular Knitting (100–400 GSM)' },
      { src: 'assets/images/dyeing.jpg', cap: 'Department 02 — Softflow & HTHP Dyeing' },
      { src: 'assets/images/printing.jpg', cap: 'Department 04 — Stormac, Hebbecker & MHM Printing' },
      { src: 'assets/images/embroidery.jpg', cap: 'Department 05 — Barudan Computerized Embroidery' },
    ];
    let reelIdx = 0;
    watchFactoryBtn.addEventListener('click', () => {
      reelIdx = 0;
      lbImg.src = factoryReel[reelIdx].src;
      lbImg.alt = factoryReel[reelIdx].cap;
      lbCap.textContent = factoryReel[reelIdx].cap;
      lightbox.classList.add('is-open');
      lightbox.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      const stepReel = (dir) => {
        reelIdx = (reelIdx + dir + factoryReel.length) % factoryReel.length;
        lbImg.src = factoryReel[reelIdx].src;
        lbImg.alt = factoryReel[reelIdx].cap;
        lbCap.textContent = factoryReel[reelIdx].cap;
      };
      if (lbPrev) lbPrev.onclick = () => stepReel(-1);
      if (lbNext) lbNext.onclick = () => stepReel(1);
    });
  }
  const lbClose = document.getElementById('lightboxClose');
  const lbPrev = document.getElementById('lightboxPrev');
  const lbNext = document.getElementById('lightboxNext');
  if (lbClose) lbClose.addEventListener('click', closeLightbox);
  if (lbPrev) lbPrev.addEventListener('click', () => showLightbox(lbIndex - 1));
  if (lbNext) lbNext.addEventListener('click', () => showLightbox(lbIndex + 1));
  if (lightbox) {
    lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox) closeLightbox();
    });
  }

  // Multi-Step RFQ Form Wizard
  const rfqForm = document.getElementById('rfqForm');
  if (rfqForm) {
    const panels = Array.from(rfqForm.querySelectorAll('.rfq-step-panel'));
    const dots = Array.from(rfqForm.querySelectorAll('.rfq-step-dot'));
    let current = 0;

    const showStep = (idx) => {
      current = Math.max(0, Math.min(idx, panels.length - 1));
      panels.forEach((p, i) => p.classList.toggle('is-active', i === current));
      dots.forEach((d, i) => {
        d.classList.toggle('is-active', i === current);
        d.classList.toggle('is-done', i < current);
      });
    };

    const validateCurrent = () => {
      const reqs = panels[current].querySelectorAll('[required]');
      for (const el of reqs) {
        if (!el.checkValidity()) {
          el.reportValidity();
          return false;
        }
      }
      return true;
    };

    rfqForm.querySelectorAll('[data-rfq-next]').forEach((btn) => {
      btn.addEventListener('click', () => {
        if (validateCurrent()) showStep(current + 1);
      });
    });
    rfqForm.querySelectorAll('[data-rfq-prev]').forEach((btn) => {
      btn.addEventListener('click', () => showStep(current - 1));
    });

    const fileInput = document.getElementById('rfqFiles');
    const fileList = document.getElementById('rfqFileList');
    if (fileInput && fileList) {
      fileInput.addEventListener('change', () => {
        const files = Array.from(fileInput.files || []);
        fileList.textContent = files.length
          ? files.map((f) => `${f.name} (${Math.round(f.size / 1024)} KB)`).join(' • ')
          : 'No files selected.';
      });
    }

    // Apply URL query presets when running as a static page (GitHub Pages)
    const isStaticMode = rfqForm.dataset.static === 'true';
    if (isStaticMode) {
      const params = new URLSearchParams(window.location.search);
      const presetCategory = params.get('category') || '';
      const presetDept = params.get('dept') || '';
      const presetType = params.get('type') || '';
      const categoryEl = document.getElementById('category');
      if (categoryEl) {
        const categoryMap = {
          mens: "Men's Wear",
          womens: "Women's Wear",
          kids: 'Kids Wear',
          children: "Children's Wear",
        };
        if (presetType === 'visit') {
          categoryEl.value = 'Factory Visit Inquiry';
        } else if (categoryMap[presetCategory]) {
          categoryEl.value = categoryMap[presetCategory];
        }
      }
      const customizationEl = document.getElementById('customization');
      if (customizationEl && presetDept && !customizationEl.value) {
        customizationEl.value = `Department inquiry: ${presetDept}`;
      }

      rfqForm.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!validateCurrent()) return;

        const honeypot = rfqForm.querySelector('[name="website_url"]');
        if (honeypot && honeypot.value.trim() !== '') return;

        const data = new FormData(rfqForm);
        const now = new Date();
        const dateStamp = [
          now.getFullYear(),
          String(now.getMonth() + 1).padStart(2, '0'),
          String(now.getDate()).padStart(2, '0'),
        ].join('');
        const rand = Math.random().toString(16).slice(2, 6).toUpperCase();
        const ref = `MDE-${dateStamp}-${rand}`;

        const company = String(data.get('company') || '').trim();
        const contactName = String(data.get('contact_name') || '').trim();
        const email = String(data.get('email') || '').trim();
        const country = String(data.get('country') || '').trim();
        const category = String(data.get('category') || '').trim();
        const quantity = String(data.get('quantity') || '').trim();
        const description = String(data.get('description') || '').trim();

        const subject = encodeURIComponent(`[Sree Dharani Exports RFQ] ${ref} — ${company}`);
        const body = encodeURIComponent(
          `Reference: ${ref}\nCompany: ${company}\nContact: ${contactName}\nEmail: ${email}\nCountry: ${country}\nCategory: ${category}\nQuantity: ${quantity}\n\nDescription:\n${description}\n`
        );
        const mailtoHref = `mailto:info@shreedharaniexports.com?subject=${subject}&body=${body}`;

        let notice = document.getElementById('rfqStaticNotice');
        if (!notice) {
          notice = document.createElement('div');
          notice.id = 'rfqStaticNotice';
          notice.className = 'alert-success';
          rfqForm.parentNode.insertBefore(notice, rfqForm);
        }
        notice.innerHTML = '';
        const heading = document.createElement('h2');
        heading.className = 'display-md';
        heading.style.marginBottom = '0.4rem';
        heading.textContent = `Inquiry Prepared — ${ref}`;
        const p1 = document.createElement('p');
        p1.style.margin = '0 0 0.75rem';
        p1.textContent = 'This site is running on static GitHub Pages, so please send your prepared inquiry directly via email (attach any tech packs in your email client).';
        const link = document.createElement('a');
        link.href = mailtoHref;
        link.className = 'btn btn-orange btn-sm';
        link.textContent = 'Send Inquiry via Email →';
        notice.append(heading, p1, link);
        notice.scrollIntoView({ behavior: 'smooth', block: 'center' });
      });
    }

    showStep(0);
  }
})();
