/* Pabili Po homepage interactions
   - header state, hero parallax, scroll reveals
   - pinned "How it works" phone + hand animation driven by scroll progress
   All animation is transform/opacity only and batched in requestAnimationFrame. */
(() => {
  'use strict';

  const mq = window.matchMedia('(prefers-reduced-motion: reduce)');
  let reduced = mq.matches;
  const onMq = (e) => { reduced = e.matches; requestUpdate(); };
  if (mq.addEventListener) mq.addEventListener('change', onMq); else mq.addListener(onMq);

  const clamp = (v, a = 0, b = 1) => Math.min(b, Math.max(a, v));
  const ease = (t) => (t < .5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);

  /* ---------- year ---------- */
  document.querySelectorAll('[data-year]').forEach((el) => { el.textContent = new Date().getFullYear(); });

  /* ---------- reveal on scroll ---------- */
  const reveals = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => {
        if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px -10% 0px', threshold: .12 });
    reveals.forEach((el) => io.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add('is-visible'));
  }

  /* ---------- elements ---------- */
  const header = document.querySelector('[data-header]');
  /* ---------- hero: scroll-driven delivery ride ---------- */
  const ride = document.querySelector('[data-ride]');
  const rideCtl = ride ? (() => {
    const sticky = ride.querySelector('.ride-sticky');
    const view = ride.querySelector('[data-ride-view]');
    const stage = ride.querySelector('[data-ride-stage]');
    const bike = ride.querySelector('[data-ride-bike]');
    const flip = ride.querySelector('[data-ride-flip]');
    const route = ride.querySelector('[data-route]');
    const hint = ride.querySelector('[data-ride-hint]');
    const eta = ride.querySelector('[data-eta]');
    const chips = {};
    ride.querySelectorAll('[data-chip]').forEach((el) => { chips[el.dataset.chip] = el; });
    if (route) route.setAttribute('pathLength', '1');

    // scene geometry in the 1000 x 455 design space
    const SCENE_W = 1000, BIKE_X = 280, BIKE_W = 210;
    const TRAVEL_X = 256, TRAVEL_Y = -30, END_SCALE = .78; // rides into the street, slightly away from us
    const depthLayers = [...ride.querySelectorAll('[data-depth]')];
    let target = 0, shown = 0, lean = 0, face = 'left', running = false;

    function readTarget() {
      if (reduced) return 0;
      const top = parseFloat(getComputedStyle(sticky).top) || 0;
      const rideTop = window.scrollY + ride.getBoundingClientRect().top;
      const unpinAt = rideTop + ride.offsetHeight - sticky.offsetHeight - top;
      // start once the scene is well into view (immediately on desktop, later on tall phone layouts)
      const startAt = Math.max(0, rideTop - top - window.innerHeight * .1);
      return clamp((window.scrollY - startAt) / Math.max(1, unpinAt - startAt));
    }

    function render(p, vel) {
      const sw = stage.offsetWidth, s = sw / SCENE_W;
      const dx = p * TRAVEL_X * s, dy = p * TRAVEL_Y * s, sc = 1 - (1 - END_SCALE) * p;
      const moving = Math.abs(vel) > .0006;
      if (vel > .0006) face = 'right';
      else if (vel < -.0006) face = 'left';
      if (p < .002) face = 'left';
      if (p > .998) face = 'right';
      lean += ((moving ? clamp(-vel * 900, -2.5, 2.5) : 0) - lean) * .2;
      const bob = moving ? Math.sin(p * 140) * 1.3 : 0;
      bike.style.transform = `translate3d(${dx.toFixed(1)}px, ${(dy + bob).toFixed(2)}px, 0) rotate(${lean.toFixed(2)}deg) scale(${sc.toFixed(4)})`;
      flip.classList.toggle('face-left', face === 'left'); // artwork faces right
      depthLayers.forEach((el) => {
        // SVG groups move in viewBox units (1000 wide); HTML layers in screen px
        const unit = el instanceof SVGElement ? SCENE_W : sw;
        el.style.transform = `translate(${(-p * Number(el.dataset.depth) * unit).toFixed(1)}px, 0)`;
      });
      bike.classList.toggle('is-moving', moving);
      if (route) route.style.strokeDashoffset = (1 - p).toFixed(4);

      chips.store && chips.store.classList.toggle('is-on', p < .06);
      chips.picked && chips.picked.classList.toggle('is-on', p > .2);
      chips.moving && chips.moving.classList.toggle('is-on', p > .08 && p < .92);
      chips.done && chips.done.classList.toggle('is-on', p > .95);
      if (eta) eta.textContent = `${Math.max(1, Math.ceil(4 * (1 - p)))} min`;
      if (hint) hint.classList.toggle('is-hidden', p > .03);

      // phones: the street is wider than the screen, so the camera follows the bike
      const vw = view.clientWidth;
      if (sw > vw + 1) {
        // look slightly ahead of the bike so the customer is in frame on arrival
        // frame the tindera + rider at the start, the rider + customer on arrival
        const centre = (310 + p * 350) * s;
        const cam = clamp(vw / 2 - centre, vw - sw, 0);
        stage.style.transform = `translate3d(${cam.toFixed(1)}px, 0, 0)`;
      } else {
        stage.style.transform = `translate3d(${((vw - sw) / 2).toFixed(1)}px, 0, 0)`;
      }
    }

    function tick() {
      const prev = shown;
      shown += (target - shown) * (reduced ? 1 : .14);
      if (Math.abs(target - shown) < .0004) shown = target;
      render(shown, shown - prev);
      if (shown !== target || Math.abs(lean) > .02) requestAnimationFrame(tick);
      else { render(shown, 0); running = false; }
    }

    return {
      update() {
        target = readTarget();
        if (!running) { running = true; requestAnimationFrame(tick); }
      },
    };
  })() : null;

  const hero = document.querySelector('.hero');

  /* ---------- what we offer: pinned 3D product tour ---------- */
  const tour = document.querySelector('[data-tour]');
  const tourCtl = tour ? (() => {
    const items = [...tour.querySelectorAll('.tour-item')];
    const btns = [...tour.querySelectorAll('[data-tour-go]')];
    const objs = [...tour.querySelectorAll('[data-obj]')];
    const stageEl = tour.querySelector('[data-tour-stage]');
    const scene = tour.querySelector('[data-tour-scene]');
    const big = tour.querySelector('[data-tour-big]');
    const hint = tour.querySelector('[data-tour-hint]');
    const N = objs.length;
    const W = .42; // width of each hand-over, in steps
    const sm = (t) => t * t * (3 - 2 * t);

    // give flat devices real thickness: stacked layers behind the face
    document.querySelectorAll('[data-extrude]').forEach((el) => {
      const [n, step] = el.dataset.extrude.split(',').map(Number);
      const frag = document.createDocumentFragment();
      for (let k = n; k >= 1; k--) {
        const ex = document.createElement('i');
        ex.className = k === n ? 'ex ex-back' : 'ex';
        ex.style.transform = `translateZ(${(-k * step).toFixed(1)}px)`;
        frag.appendChild(ex);
      }
      el.prepend(frag);
    });

    let target = 0, shown = 0, pick = 0, running = false, lastIdx = -1;
    const tilt = { x: 0, y: 0 }, tiltT = { x: 0, y: 0 };

    function fit() {
      const r = stageEl.getBoundingClientRect();
      scene.style.setProperty('--s', Math.max(.4, Math.min(r.width / 620, r.height / 600)).toFixed(4));
    }

    function readTarget() {
      if (reduced) return (pick + .5) / N;
      const r = tour.getBoundingClientRect();
      const total = tour.offsetHeight - window.innerHeight;
      return total > 0 ? clamp(-r.top / total) : 0;
    }

    function render(p) {
      const f = p * N;
      const idx = Math.min(N - 1, Math.floor(f));
      const t = clamp(f - idx);

      objs.forEach((o, i) => {
        const uin = i === 0 ? 1 : sm(clamp((f - i + W / 2) / W));
        const uout = i === N - 1 ? 0 : sm(clamp((f - i - 1 + W / 2) / W));
        const vis = uin * (1 - uout);
        if (vis < .004) { o.style.visibility = 'hidden'; return; }
        o.style.visibility = '';
        const k = i === 0 ? clamp(.45 + f / .4) : clamp((f - i + W / 2) / .6);
        const dwell = clamp(f - i);
        // turntable: swing in from the right, slow turn while held, swing out to the left
        const ry = -20 + 80 * (1 - uin) - 80 * uout + (dwell - .5) * 14 + tilt.x * 12;
        const rx = 5 - tilt.y * 8;
        const x = 170 * (1 - uin) - 170 * uout;
        const z = -240 * (1 - vis);
        const y = 24 * (1 - vis);
        o.style.transform = `translate3d(${x.toFixed(1)}px, ${y.toFixed(1)}px, ${z.toFixed(1)}px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg)`;
        o.style.setProperty('--o', vis.toFixed(3));
        o.style.setProperty('--k', k.toFixed(3));
      });

      items.forEach((li, i) => {
        li.classList.toggle('is-active', i === idx);
        li.style.setProperty('--fill', (i < idx ? 1 : i === idx ? (reduced ? 1 : t) : 0).toFixed(3));
        if (i === idx) btns[i].setAttribute('aria-current', 'step'); else btns[i].removeAttribute('aria-current');
      });
      if (idx !== lastIdx) {
        stageEl.dataset.state = idx;
        if (big) { big.textContent = String(idx + 1).padStart(2, '0'); big.classList.remove('is-swap'); void big.offsetWidth; big.classList.add('is-swap'); }
        lastIdx = idx;
      }
      if (hint) hint.classList.toggle('is-hidden', p > .9);
    }

    let lastT = 0;
    function tick(now) {
      // time-based smoothing so slow or dropped frames don't make the tour lag behind the scroll
      const dt = lastT ? Math.min(250, now - lastT) : 16.7;
      lastT = now;
      const a = reduced ? 1 : 1 - Math.pow(1 - .12, dt / 16.7);
      const b = 1 - Math.pow(1 - .08, dt / 16.7);
      shown += (target - shown) * a;
      if (Math.abs(target - shown) < .0003) shown = target;
      tilt.x += (tiltT.x - tilt.x) * b;
      tilt.y += (tiltT.y - tilt.y) * b;
      const settled = shown === target && Math.abs(tiltT.x - tilt.x) < .002 && Math.abs(tiltT.y - tilt.y) < .002;
      render(shown);
      if (!settled) requestAnimationFrame(tick); else { running = false; lastT = 0; }
    }
    const kick = () => { if (!running) { running = true; requestAnimationFrame(tick); } };

    // gentle tilt toward the pointer (mouse only)
    stageEl.addEventListener('pointermove', (e) => {
      if (e.pointerType !== 'mouse' || reduced) return;
      const r = stageEl.getBoundingClientRect();
      tiltT.x = (e.clientX - r.left) / r.width - .5;
      tiltT.y = (e.clientY - r.top) / r.height - .5;
      kick();
    });
    stageEl.addEventListener('pointerleave', () => { tiltT.x = 0; tiltT.y = 0; kick(); });

    btns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const i = Number(btn.dataset.tourGo);
        if (reduced) { pick = i; target = readTarget(); kick(); return; }
        const total = tour.offsetHeight - window.innerHeight;
        const top = tour.getBoundingClientRect().top + window.scrollY + total * ((i + .5) / N);
        window.scrollTo({ top, behavior: 'smooth' });
      });
    });

    fit();
    return {
      fit,
      update() {
        const r = tour.getBoundingClientRect();
        if (r.bottom < -200 || r.top > window.innerHeight + 200) return;
        target = readTarget();
        kick();
      },
    };
  })() : null;

  /* ---------- for local businesses: cards flip from "today" to "with Pabili Po" as they scroll up ---------- */
  const biz = document.querySelector('[data-biz]');
  const bizCards = biz ? [...biz.querySelectorAll('.jc')] : [];
  function renderBiz() {
    if (!biz) return;
    const vh = window.innerHeight;
    const br = biz.getBoundingClientRect();
    if (br.bottom < -100 || br.top > vh + 100) return;
    if (reduced) { bizCards.forEach((c) => c.style.removeProperty('--f')); biz.classList.remove('is-after'); return; }
    let sum = 0;
    bizCards.forEach((c) => {
      const r = c.getBoundingClientRect();
      const col = Math.round((r.left - br.left) / Math.max(1, r.width));
      const raw = clamp((vh * .66 - r.top - col * vh * .045) / (vh * .24));
      const f = raw * raw * (3 - 2 * raw);
      c.style.setProperty('--f', f.toFixed(3));
      sum += f;
    });
    biz.classList.toggle('is-after', sum / bizCards.length > .5);
  }

  /* ---------- why we built Pabili Po: subtle drifting particles ---------- */
  document.querySelectorAll('[data-particles]').forEach((fx) => {
    if (!fx.getContext) return;
    const ink = fx.dataset.particles === 'ink';
    const ctx = fx.getContext('2d');
    let W = 0, H = 0, parts = [], on = false, raf = 0;
    const mk = (anyY) => ({
      x: Math.random() * W,
      y: anyY ? Math.random() * H : H + 10,
      r: .7 + Math.random() * 2,
      vx: (Math.random() - .5) * .12,
      vy: -(.06 + Math.random() * .22),
      a: .14 + Math.random() * .38,
      ph: Math.random() * 6.28,
      c: ink ? (Math.random() < .3 ? '240, 165, 0' : '63, 94, 227') : (Math.random() < .22 ? '255, 214, 102' : '255, 255, 255'),
    });
    const size = () => {
      const r = fx.getBoundingClientRect();
      const dpr = Math.min(2, window.devicePixelRatio || 1);
      W = r.width; H = r.height;
      fx.width = Math.round(W * dpr); fx.height = Math.round(H * dpr);
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      const n = Math.round(Math.min(70, (W * H) / 20000) * (ink ? .55 : 1));
      parts = Array.from({ length: n }, () => mk(true));
    };
    const draw = (t) => {
      ctx.clearRect(0, 0, W, H);
      for (const p of parts) {
        if (on) {
          p.x += p.vx + Math.sin(t / 2400 + p.ph) * .06;
          p.y += p.vy;
          if (p.y < -12 || p.x < -12 || p.x > W + 12) Object.assign(p, mk(false));
        }
        const a = p.a * (.6 + .4 * Math.sin(t / 1100 + p.ph));
        if (p.r > 2.2) { // a few soft bokeh dots
          ctx.fillStyle = `rgba(${p.c}, ${(a * .18).toFixed(3)})`;
          ctx.beginPath(); ctx.arc(p.x, p.y, p.r * 3.2, 0, 6.283); ctx.fill();
        }
        ctx.fillStyle = `rgba(${p.c}, ${a.toFixed(3)})`;
        ctx.beginPath(); ctx.arc(p.x, p.y, p.r, 0, 6.283); ctx.fill();
      }
    };
    const loop = (t) => { draw(t); if (on) raf = requestAnimationFrame(loop); };
    const setOn = (v) => {
      v = v && !reduced;
      if (v === on) return;
      on = v;
      if (on) raf = requestAnimationFrame(loop); else cancelAnimationFrame(raf);
    };
    size(); draw(0);
    window.addEventListener('resize', () => { size(); draw(performance.now()); });
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(([en]) => setOn(en.isIntersecting)).observe(fx);
    }
  });

  /* ---------- how Pabili Po works: tiles rise and turn as they scroll in ---------- */
  const wkCards = [...document.querySelectorAll('[data-wk]')];
  function renderWorks() {
    if (!wkCards.length) return;
    const vh = window.innerHeight;
    wkCards.forEach((c, i) => {
      if (reduced) { c.style.removeProperty('--f'); return; }
      const r = c.getBoundingClientRect();
      if (r.top > vh + 200 || r.bottom < -200) return;
      const raw = clamp((vh * .98 - r.top - (i % 4) * vh * .035) / (vh * .34));
      c.style.setProperty('--f', (raw * raw * (3 - 2 * raw)).toFixed(3));
    });
  }

  /* ---------- for merchants: banner expands, laptop opens, dashboard walks through the tools ---------- */
  const merch = document.querySelector('[data-merch]');
  const merchCtl = merch ? (() => {
    const mqSmall = window.matchMedia('(max-width: 860px)');
    const stageEl = merch.querySelector('[data-mc-stage]');
    const scene = merch.querySelector('[data-mc-scene]');
    const lap = merch.querySelector('[data-lap]');
    const lid = merch.querySelector('[data-lid]');
    const db = merch.querySelector('.db');
    const panels = [...merch.querySelectorAll('.db-p')];
    const tiles = [...merch.querySelectorAll('.mt')];
    const counts = [...merch.querySelectorAll('[data-count]')].map((el) => ({ el, v: Number(el.dataset.count), pre: el.dataset.pre || '' }));
    const sm = (t) => t * t * (3 - 2 * t);
    let target = 0, shown = 0, running = false, lastT = 0, lastIdx = -2, lastG = -1;

    function fit() {
      const r = stageEl.getBoundingClientRect();
      scene.style.setProperty('--s', Math.max(.35, Math.min(r.width / 680, r.height / 520)).toFixed(4));
    }

    const isStatic = () => reduced || mqSmall.matches;

    function readTarget() {
      const vh = window.innerHeight;
      if (isStatic()) {
        // not pinned: open the laptop as it scrolls into view
        if (reduced) return 1;
        const r = stageEl.getBoundingClientRect();
        return clamp((vh * .95 - r.top) / (vh * .55));
      }
      const r = merch.getBoundingClientRect();
      const total = merch.offsetHeight - vh;
      return total > 0 ? clamp(-r.top / total) : 0;
    }

    function render(p) {
      const stat = isStatic();
      const e = stat ? 1 : sm(clamp(p / .2));
      const lidP = stat ? sm(p) : sm(clamp((p - .17) / .25));
      const q = stat ? -1 : clamp((p - .46) / .5);
      const idx = stat ? -1 : (p < .44 ? -1 : Math.min(3, Math.floor(q * 4)));

      merch.style.setProperty('--e', e.toFixed(4));
      merch.classList.toggle('is-open', e > .85);

      const ry = -20 + (1 - lidP) * -8 + (q < 0 ? 0 : q) * 16;
      const sc = .82 + .18 * (stat ? 1 : sm(clamp((p - .08) / .25)));
      lap.style.transform = `rotateX(-17deg) rotateY(${ry.toFixed(2)}deg) scale(${sc.toFixed(3)})`;
      lid.style.transform = `rotateX(${(-90 + lidP * 102).toFixed(2)}deg)`;

      const g = sm(clamp((lidP - .55) / .45));
      if (Math.abs(g - lastG) > .002) {
        db.style.setProperty('--g', g.toFixed(3));
        counts.forEach(({ el, v, pre }) => { el.textContent = pre + Math.round(v * g).toLocaleString('en-PH'); });
        lastG = g;
      }

      if (idx !== lastIdx) {
        db.classList.toggle('has-focus', idx >= 0);
        panels.forEach((el) => el.classList.toggle('is-focus', Number(el.dataset.p) === idx));
        tiles.forEach((el, i) => el.classList.toggle('is-on', stat ? true : i === idx));
        lastIdx = idx;
      }
    }

    function tick(now) {
      const dt = lastT ? Math.min(250, now - lastT) : 16.7;
      lastT = now;
      const a = reduced ? 1 : 1 - Math.pow(1 - .12, dt / 16.7);
      shown += (target - shown) * a;
      if (Math.abs(target - shown) < .0003) shown = target;
      render(shown);
      if (shown !== target) requestAnimationFrame(tick); else { running = false; lastT = 0; }
    }

    fit();
    return {
      fit,
      update() {
        const vh = window.innerHeight;
        const r = merch.getBoundingClientRect();
        if (r.bottom < -200 || r.top > vh + 200) return;
        target = readTarget();
        if (!running) { running = true; requestAnimationFrame(tick); }
      },
    };
  })() : null;

  /* ---------- for shoppers: essentials carousel turns with the scroll ---------- */
  const car = document.querySelector('[data-car]');
  const ring = car && car.querySelector('[data-ring]');
  const ringCards = ring ? [...ring.children] : [];
  let lastRing = null;
  function renderCar() {
    if (!ring || reduced) return;
    const vh = window.innerHeight;
    const r = car.getBoundingClientRect();
    if (r.bottom < -100 || r.top > vh + 100) return;
    const p = clamp((vh - r.top) / (vh + r.height));
    const ang = 50 - p * 330;
    if (lastRing !== null && Math.abs(ang - lastRing) < .05) return;
    lastRing = ang;
    ring.style.transform = `rotateY(${ang.toFixed(2)}deg)`;
    ringCards.forEach((c, i) => {
      const cos = Math.cos(((ang + i * 45) * Math.PI) / 180);
      c.style.visibility = cos < -.08 ? 'hidden' : '';
      c.style.opacity = (.3 + .7 * Math.max(0, cos)).toFixed(3);
      c.classList.toggle('is-front', cos > .93);
    });
  }

  /* ---------- 3 easy steps: phone + hand walk through Hanap, Pabili Po, Dito Lang ---------- */
  const ez = document.querySelector('[data-ez]');
  const ezCtl = ez ? (() => {
    const q = (s) => ez.querySelector(s);
    const items = [...ez.querySelectorAll('.tour-item')];
    const btns = [...ez.querySelectorAll('[data-ez-go]')];
    const screensEz = [...ez.querySelectorAll('.ezs')];
    const stageEl = q('[data-ez-stage]');
    const phoneEl = q('[data-ez-phone]');
    const handEl = q('[data-ez-hand]');
    const touchEl = q('[data-ez-touch]');
    const search = q('[data-tgt="search"]');
    const typed = q('[data-typed]');
    const list = q('.ez-list');
    const store = q('[data-tgt="store"]');
    const plus = q('[data-tgt="plus"]');
    const qty = q('[data-qty]');
    const line = q('[data-line]');
    const sub = q('[data-sub]');
    const tot = q('[data-tot]');
    const gcash = q('[data-pm="gcash"]');
    const cod = q('[data-pm="cod"]');
    const place = q('[data-tgt="place"]');
    const toast = q('.ez-toast');
    const mpFill = q('[data-mp]');
    const rider = q('[data-mp-rider]');
    const sts = [...ez.querySelectorAll('.st')];
    const stepsBar = q('.ez-steps');
    const etaEl = q('[data-ez-eta]');
    const riderCard = q('.ez-rider');
    const mpLen = mpFill ? mpFill.getTotalLength() : 0;
    const N = 3;
    let pick = 0;
    const peso = (n) => '₱' + n.toLocaleString('en-PH');

    // hand keyframes per step: [t, point, press]
    const KEYS = [
      [[0, 'rest', 0], [.12, 'searchH', 0], [.18, 'search', 1], [.24, 'search', 0], [.5, 'searchH', 0], [.6, 'storeH', 0], [.66, 'store', 1], [.72, 'store', 0], [.86, 'rest', 0], [1, 'rest', 0]],
      [[0, 'rest', 0], [.1, 'plusH', 0], [.16, 'plus', 1], [.22, 'plus', 0], [.36, 'gcashH', 0], [.42, 'gcash', 1], [.48, 'gcash', 0], [.6, 'placeH', 0], [.67, 'place', 1], [.73, 'place', 0], [.88, 'rest', 0], [1, 'rest', 0]],
      [[0, 'rest', 0], [.3, 'away', 0], [1, 'away', 0]],
    ];

    function points() {
      const sr = stageEl.getBoundingClientRect();
      const pr = phoneEl.getBoundingClientRect();
      const px = (fx) => pr.left - sr.left + fx * pr.width;
      const py = (fy) => pr.top - sr.top + fy * pr.height;
      const at = (el, fx = .5) => {
        const b = el.getBoundingClientRect();
        return { x: b.left - sr.left + b.width * fx, y: b.top - sr.top + b.height / 2 };
      };
      const hov = (pt) => ({ x: pt.x + 12, y: pt.y + 20 });
      const P = { rest: { x: px(.96), y: py(1.0) }, away: { x: px(1.25), y: py(1.08) } };
      const add = (k, el, fx) => { if (el && el.offsetParent !== null) { P[k] = at(el, fx); P[k + 'H'] = hov(P[k]); } else { P[k] = P.rest; P[k + 'H'] = P.rest; } };
      add('search', search, .45); add('store', store, .55); add('plus', plus); add('gcash', gcash); add('place', place);
      return P;
    }

    function handAt(keys, t, P) {
      let i = 0;
      while (i < keys.length - 2 && t > keys[i + 1][0]) i++;
      const [t0, k0, p0] = keys[i];
      const [t1, k1, p1] = keys[i + 1];
      const u = ease(clamp((t - t0) / (t1 - t0 || 1)));
      const a = P[k0] || P.rest, b = P[k1] || P.rest;
      return { x: a.x + (b.x - a.x) * u, y: a.y + (b.y - a.y) * u, press: p0 + (p1 - p0) * u };
    }

    function progress() {
      if (reduced) return (pick + .999) / N;
      const r = ez.getBoundingClientRect();
      const total = ez.offsetHeight - window.innerHeight;
      return total > 0 ? clamp(-r.top / total) : 0;
    }

    function render() {
      const p = progress();
      const f = p * N;
      let idx = Math.min(N - 1, Math.floor(f));
      let t = f - idx;
      if (p >= 1) { idx = N - 1; t = 1; }
      const T = (i) => (i < idx ? 1 : i === idx ? t : 0);

      items.forEach((li, i) => {
        li.classList.toggle('is-active', i === idx);
        li.style.setProperty('--fill', T(i).toFixed(3));
        if (i === idx) btns[i].setAttribute('aria-current', 'step'); else btns[i].removeAttribute('aria-current');
      });
      screensEz.forEach((s, i) => { s.classList.toggle('is-active', i === idx); s.classList.toggle('is-past', i < idx); });
      stageEl.dataset.state = idx;

      // step 1 · Hanap
      const t0 = T(0);
      const word = 'water';
      const n = Math.round(clamp((t0 - .24) / .22) * word.length);
      typed.textContent = word.slice(0, n);
      search.classList.toggle('has-text', n > 0);
      search.classList.toggle('is-focus', t0 > .18 && t0 < .56);
      list.classList.toggle('is-filtered', t0 > .5);
      store.classList.toggle('is-hit', t0 > .66);

      // step 2 · Pabili Po
      const t1 = T(1);
      const two = t1 > .18;
      qty.textContent = two ? '2' : '1';
      line.textContent = peso(two ? 70 : 35);
      sub.textContent = peso(two ? 1240 : 1205);
      tot.textContent = peso(two ? 1289 : 1254);
      plus.classList.toggle('is-tap', t1 > .15 && t1 < .23);
      const gOn = t1 > .43;
      gcash.classList.toggle('is-sel', gOn); cod.classList.toggle('is-sel', !gOn);
      gcash.classList.toggle('is-tap', t1 > .41 && t1 < .49);
      place.classList.toggle('is-tap', t1 > .66 && t1 < .74);
      toast.classList.toggle('is-show', t1 > .72 && idx === 1);

      // step 3 · Dito Lang
      const t2 = T(2);
      const ride = clamp((t2 - .08) / .75);
      if (mpFill) {
        mpFill.style.strokeDashoffset = (1 - ride).toFixed(4);
        const pt = mpFill.getPointAtLength(mpLen * ride);
        rider.setAttribute('transform', `translate(${pt.x.toFixed(1)} ${pt.y.toFixed(1)})`);
      }
      const done = ride >= 1;
      sts.forEach((s, i) => {
        s.classList.toggle('is-done', i < 2 || (done && i === 3) || (done && i === 2));
        s.classList.toggle('is-now', !done && i === 2);
      });
      stepsBar.style.setProperty('--sp', (done ? 1 : (1 / 3) + ride * (1 / 3)).toFixed(3));
      etaEl.textContent = done ? 'Delivered! Salamat po.' : `Arriving in ${Math.max(1, Math.round(12 * (1 - ride)))} mins`;
      riderCard.classList.toggle('is-done', done);

      // hand
      if (!reduced && handEl) {
        const P = points();
        const h = handAt(KEYS[idx], t, P);
        const ox = handEl.offsetWidth * (79 / 220);
        const oy = handEl.offsetHeight * (12 / 360);
        handEl.style.transformOrigin = `${ox}px ${oy}px`;
        handEl.style.transform = `translate3d(${(h.x - ox).toFixed(1)}px, ${(h.y - oy).toFixed(1)}px, 0) rotate(-14deg) scale(${(1 - .07 * h.press).toFixed(3)})`;
        touchEl.style.transform = `translate3d(${h.x.toFixed(1)}px, ${h.y.toFixed(1)}px, 0) scale(${(.6 + .4 * h.press).toFixed(2)})`;
        touchEl.style.opacity = h.press.toFixed(2);
        handEl.style.opacity = idx === 2 ? (1 - clamp((t - .04) / .22)).toFixed(3) : '1';
      }
    }

    btns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const i = Number(btn.dataset.ezGo);
        if (reduced) { pick = i; render(); return; }
        const total = ez.offsetHeight - window.innerHeight;
        const top = ez.getBoundingClientRect().top + window.scrollY + total * ((i + .02) / N);
        window.scrollTo({ top, behavior: 'smooth' });
      });
    });

    return {
      update() {
        const r = ez.getBoundingClientRect();
        if (r.bottom < -200 || r.top > window.innerHeight + 200) return;
        render();
      },
    };
  })() : null;

  /* ---------- community: endless review rows that also drift with the scroll ---------- */
  const mqEl = document.querySelector('[data-mq]');
  const mqShifts = mqEl ? [...mqEl.querySelectorAll('[data-mq-shift]')] : [];
  if (mqEl) {
    mqEl.querySelectorAll('.mq-track').forEach((tr) => {
      [...tr.children].forEach((li) => {
        const c = li.cloneNode(true);
        c.setAttribute('aria-hidden', 'true');
        tr.appendChild(c);
      });
    });
  }
  function renderMq() {
    if (!mqEl || reduced) return;
    const vh = window.innerHeight;
    const r = mqEl.getBoundingClientRect();
    if (r.bottom < -100 || r.top > vh + 100) return;
    const p = clamp((vh - r.top) / (vh + r.height));
    mqShifts.forEach((el) => el.style.setProperty('--sx', ((p - .5) * 160 * Number(el.dataset.mqShift)).toFixed(1)));
  }

  /* ---------- mobile nav ---------- */
  const navToggle = document.querySelector('[data-nav-toggle]');
  const nav = document.getElementById('main-nav');
  if (navToggle && nav) {
    const setNav = (open) => { navToggle.setAttribute('aria-expanded', String(open)); nav.classList.toggle('is-open', open); };
    navToggle.addEventListener('click', () => setNav(navToggle.getAttribute('aria-expanded') !== 'true'));
    nav.addEventListener('click', (e) => { if (e.target.closest('a')) setNav(false); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && nav.classList.contains('is-open')) { setNav(false); navToggle.focus(); } });
  }

/* ---------- About Us submenu ---------- */
  document.querySelectorAll('[data-submenu]').forEach((li) => {
    const btn = li.querySelector('.sub-btn');
    if (!btn) return;
    const set = (open) => { li.classList.toggle('is-open', open); btn.setAttribute('aria-expanded', String(open)); };
    btn.addEventListener('click', () => set(!li.classList.contains('is-open')));
    li.addEventListener('mouseleave', () => { if (window.matchMedia('(hover: hover) and (min-width: 1201px)').matches) set(false); });
    li.addEventListener('focusout', (e) => { if (!li.contains(e.relatedTarget)) set(false); });
    li.addEventListener('click', (e) => { if (e.target.closest('.sub a')) set(false); });
    document.addEventListener('click', (e) => { if (!li.contains(e.target)) set(false); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && li.classList.contains('is-open')) { set(false); btn.focus(); } });
  });

  const track = document.querySelector('[data-how]');
  const stepEls = track ? [...track.querySelectorAll('.step')] : [];
  const stepBtns = track ? [...track.querySelectorAll('[data-step-go]')] : [];
  const screens = track ? [...track.querySelectorAll('.screen')] : [];
  const caps = track ? [...track.querySelectorAll('.cap')] : [];
  const stage = track && track.querySelector('.phone-stage');
  const phone = stage && stage.querySelector('.phone');
  const hand = stage && stage.querySelector('[data-hand]');
  const touch = stage && stage.querySelector('[data-touch]');
  const N = screens.length;

  const bodies = screens.map((s) => s.querySelector('.screen-body'));
  const views = screens.map((s) => s.querySelector('.screen-view'));
  const tapBtns = screens.map((s) => s.querySelector('[data-tap]'));
  const route = track && track.querySelector('#route');
  const rider = track && track.querySelector('[data-rider]');
  const eta = track && track.querySelector('[data-eta]');
  const deliverBar = track && track.querySelector('.deliver-bar');
  const routeLen = route ? route.getTotalLength() : 0;

  let maxScroll = [];
  function measure() {
    maxScroll = bodies.map((b, i) => Math.max(0, b.scrollHeight - views[i].clientHeight + 8));
  }

  /* how far through the pinned track are we (0..1) */
  function trackProgress() {
    const r = track.getBoundingClientRect();
    const total = track.offsetHeight - window.innerHeight;
    return total > 0 ? clamp(-r.top / total) : 0;
  }

  /* Hand keyframes per step: [t, pointKey, press]. Points resolve to stage pixels each frame. */
  const KEYS = [
    [0.00, 'rest', 0],
    [0.12, 'swipeA', 0],
    [0.17, 'swipeA', 1],
    [0.47, 'swipeB', 1],
    [0.53, 'swipeB2', 0],
    [0.67, 'tapHover', 0],
    [0.74, 'tap', 1],
    [0.81, 'tap', 0],
    [0.90, 'tapHover', 0],
    [1.00, 'rest', 0],
  ];

  function resolvePoints(idx) {
    const sr = stage.getBoundingClientRect();
    const pr = phone.getBoundingClientRect();
    const px = (fx) => pr.left - sr.left + fx * pr.width;
    const py = (fy) => pr.top - sr.top + fy * pr.height;
    let tx = px(.75), ty = py(.86);
    const btn = tapBtns[idx];
    if (btn) {
      const br = btn.getBoundingClientRect();
      tx = br.left - sr.left + br.width / 2;
      ty = br.top - sr.top + br.height / 2;
    }
    return {
      rest: { x: px(.98), y: py(1.02) },
      swipeA: { x: px(.62), y: py(.70) },
      swipeB: { x: px(.58), y: py(.34) },
      swipeB2: { x: px(.62), y: py(.36) },
      tapHover: { x: tx + 10, y: ty + 16 },
      tap: { x: tx, y: ty },
    };
  }

  function handAt(t, pts) {
    let i = 0;
    while (i < KEYS.length - 2 && t > KEYS[i + 1][0]) i++;
    const [t0, k0, p0] = KEYS[i];
    const [t1, k1, p1] = KEYS[i + 1];
    const u = ease(clamp((t - t0) / (t1 - t0 || 1)));
    return {
      x: pts[k0].x + (pts[k1].x - pts[k0].x) * u,
      y: pts[k0].y + (pts[k1].y - pts[k0].y) * u,
      press: p0 + (p1 - p0) * u,
    };
  }

  function renderHow() {
    const p = trackProgress();
    const f = p * N;
    let idx = Math.min(N - 1, Math.floor(f));
    let t = f - idx;
    if (p >= 1) { idx = N - 1; t = 1; }

    stepEls.forEach((li, i) => {
      const fill = i < idx ? 1 : i === idx ? t : 0;
      li.style.setProperty('--fill', fill.toFixed(3));
      li.classList.toggle('is-active', i === idx);
      li.classList.toggle('is-done', i < idx);
      if (i === idx) stepBtns[i].setAttribute('aria-current', 'step');
      else stepBtns[i].removeAttribute('aria-current');
    });
    caps.forEach((c, i) => c.classList.toggle('is-active', i === idx));

    screens.forEach((s, i) => {
      s.classList.toggle('is-active', i === idx);
      s.classList.toggle('is-past', i < idx);
      s.classList.toggle('is-done', i < idx || (i === idx && t > .8));
      // simulated in-app scrolling, synced with the swipe gesture
      const sp = i < idx ? 1 : i === idx ? ease(clamp((t - .17) / .30)) : 0;
      bodies[i].style.transform = reduced ? '' : `translate3d(0, ${(-maxScroll[i] * sp).toFixed(1)}px, 0)`;
      if (tapBtns[i]) tapBtns[i].classList.toggle('is-tapped', !reduced && i === idx && t > .72 && t < .84);
    });

    // step 3: preparation progress
    const prep = idx > 2 ? 1 : idx === 2 ? clamp((t - .1) / .55) : 0;
    if (screens[2]) screens[2].style.setProperty('--prep', prep.toFixed(3));

    // step 4: rider moves along the route
    const ride = idx === 3 ? clamp(t / .7) : 0;
    if (route && rider) {
      const pt = route.getPointAtLength(routeLen * ride);
      rider.setAttribute('transform', `translate(${pt.x.toFixed(1)} ${pt.y.toFixed(1)})`);
    }
    if (deliverBar) deliverBar.style.setProperty('--ride', ride.toFixed(3));
    if (eta) eta.textContent = ride >= 1 ? 'Arrived' : `${Math.max(1, Math.round(6 * (1 - ride)))} min`;

    // hand
    if (!reduced && hand) {
      const pts = resolvePoints(idx);
      const h = handAt(t, pts);
      const ox = hand.offsetWidth * (79 / 220);
      const oy = hand.offsetHeight * (12 / 360);
      const s = 1 - .07 * h.press;
      hand.style.transformOrigin = `${ox}px ${oy}px`;
      hand.style.transform = `translate3d(${(h.x - ox).toFixed(1)}px, ${(h.y - oy).toFixed(1)}px, 0) rotate(-14deg) scale(${s.toFixed(3)})`;
      touch.style.transform = `translate3d(${h.x.toFixed(1)}px, ${h.y.toFixed(1)}px, 0) scale(${(.6 + .4 * h.press).toFixed(2)})`;
      touch.style.opacity = h.press.toFixed(2);
    }
  }

  // clicking a step jumps to it
  stepBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const i = Number(btn.dataset.stepGo);
      const total = track.offsetHeight - window.innerHeight;
      const top = track.getBoundingClientRect().top + window.scrollY + total * ((i + .02) / N);
      window.scrollTo({ top, behavior: reduced ? 'auto' : 'smooth' });
    });
  });

  /* ---------- ecosystem loop: packet runs the ring, nodes light up, hub floods into the mission ---------- */
  const eco = document.querySelector('[data-eco]');
  const ecoCtl = eco ? (() => {
    const q = (s) => eco.querySelector(s);
    const sticky = q('.eco-sticky');
    const ringEl = q('[data-eco-ring]');
    const nodes = [...eco.querySelectorAll('.eco-node')];
    const arc = q('[data-eco-arc]');
    const pkt = q('[data-eco-pkt]');
    const hub = q('[data-eco-hub]');
    const mission = q('[data-eco-mission]');
    const now = q('[data-eco-now]');
    const nowNum = q('[data-now-num]');
    const nowT = q('[data-now-t]');
    const nowD = q('[data-now-d]');
    const N = nodes.length;
    const info = nodes.map((n) => ({ t: n.querySelector('b').textContent, d: n.dataset.d, c: getComputedStyle(n).getPropertyValue('--c').trim() }));
    const FULL = { t: 'A stronger business ecosystem', d: 'And the loop starts again, bigger every time. Ganyan umaasenso ang buong komunidad.', c: '#052755' };
    let shown = -2;

    function setNow(i) {
      if (i === shown) return;
      shown = i;
      const it = i >= N ? FULL : info[i];
      nowNum.textContent = i >= N ? '∞' : String(i + 1).padStart(2, '0');
      nowT.textContent = it.t;
      nowD.textContent = it.d;
      now.style.setProperty('--nc', it.c);
      now.classList.remove('is-swap'); void now.offsetWidth; now.classList.add('is-swap');
    }

    function progress() {
      const r = eco.getBoundingClientRect();
      const total = eco.offsetHeight - window.innerHeight;
      return total > 0 ? clamp(-r.top / total) : 0;
    }

    function render() {
      const p = reduced ? .79 : progress();
      const fill = clamp((p - .06) / .66);
      const tilt = 56 - 26 * ease(clamp(p / .3));
      const spin = -10 + 22 * p;
      ringEl.style.setProperty('--tilt', tilt.toFixed(2) + 'deg');
      ringEl.style.setProperty('--spin', spin.toFixed(2) + 'deg');
      arc.style.strokeDashoffset = (1 - fill).toFixed(4);
      pkt.style.setProperty('--a', (fill * 360).toFixed(2) + 'deg');
      pkt.style.setProperty('--po', fill > 0 && fill < 1 ? '1' : '0');

      let lit = 0;
      nodes.forEach((n, i) => {
        const on = fill >= i / N + .004;
        if (on) lit = i + 1;
        n.classList.toggle('is-lit', on);
      });
      const full = fill >= 1;
      nodes.forEach((n, i) => n.classList.toggle('is-cur', !full && i === lit - 1));
      eco.classList.toggle('is-full', full);
      setNow(full ? N : Math.max(0, lit - 1));
      now.style.setProperty('--fill', fill.toFixed(3));
      hub.style.setProperty('--hs', (.86 + .14 * fill).toFixed(3));

      // flood: the hub's circle grows until it covers the whole pinned view
      const f = reduced ? 1 : ease(clamp((p - .8) / .12));
      mission.classList.toggle('is-open', f > 0);
      mission.classList.toggle('is-in', reduced || p > .87);
      if (!reduced && f > 0) {
        const sr = sticky.getBoundingClientRect();
        const hr = hub.getBoundingClientRect();
        const cx = hr.left + hr.width / 2 - sr.left;
        const cy = hr.top + hr.height / 2 - sr.top;
        const r0 = hr.width / 2;
        const rMax = Math.hypot(Math.max(cx, sr.width - cx), Math.max(cy, sr.height - cy)) + 4;
        mission.style.clipPath = `circle(${(r0 + (rMax - r0) * f).toFixed(1)}px at ${cx.toFixed(1)}px ${cy.toFixed(1)}px)`;
      }
    }

    return {
      update() {
        const r = eco.getBoundingClientRect();
        if (!reduced && (r.bottom < -200 || r.top > window.innerHeight + 200)) return;
        render();
      },
    };
  })() : null;

  /* ---------- final CTA: 3D tokens fly in and drift with the scroll ---------- */
  const cta = document.querySelector('[data-cta]');
  function renderCta() {
    if (!cta || reduced) return;
    const vh = window.innerHeight;
    const r = cta.getBoundingClientRect();
    if (r.bottom < -100 || r.top > vh + 100) return;
    const p = clamp((vh - r.top) / (vh * .85));
    cta.style.setProperty('--ce', (1 - Math.pow(1 - p, 3)).toFixed(3));
    cta.style.setProperty('--cd', ((vh / 2 - (r.top + r.height / 2)) / vh).toFixed(3));
  }

  /* ---------- frame loop ---------- */
  let ticking = false;
  function update() {
    ticking = false;
    const y = window.scrollY;
    if (header) header.classList.toggle('is-scrolled', y > 40);
    if (rideCtl && hero && y < hero.offsetHeight + window.innerHeight) rideCtl.update();
    if (tourCtl) tourCtl.update();
    if (track) renderHow();
    renderBiz();
    renderWorks();
    if (merchCtl) merchCtl.update();
    renderCar();
    if (ezCtl) ezCtl.update();
    renderMq();
    if (ecoCtl) ecoCtl.update();
    renderCta();
  }
  function requestUpdate() {
    if (!ticking) { ticking = true; requestAnimationFrame(update); }
  }

  window.addEventListener('scroll', requestUpdate, { passive: true });
  window.addEventListener('resize', () => { if (track) measure(); if (tourCtl) tourCtl.fit(); if (merchCtl) merchCtl.fit(); requestUpdate(); });
  window.addEventListener('load', () => { if (track) measure(); requestUpdate(); });
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(() => { if (track) measure(); requestUpdate(); });
  if (track) measure();
  update();
})();
