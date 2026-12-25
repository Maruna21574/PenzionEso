/* Penzión Eso – vanilla JS (bez závislostí) */
const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;

/* Hlavička: stav pri scrolle, podmenu a mobilné menu */
(() => {
  const header = $('.site-header');
  const toggle = $('.nav-toggle');
  if (!header) return;
  const onScroll = () => header.classList.toggle('is-scrolled', scrollY > 40);
  onScroll();
  addEventListener('scroll', onScroll, { passive: true });

  const items = $$('.nav__item.has-sub');
  const set = (item, open) => {
    item.classList.toggle('is-open', open);
    $('.nav__more', item).setAttribute('aria-expanded', String(open));
  };
  const closeSubs = except => items.forEach(i => i !== except && set(i, false));
  // myšou sa podmenu otvorí prejdením, dotykom a klávesnicou šípkou
  const hover = matchMedia('(hover: hover) and (min-width: 1081px)');
  items.forEach(item => {
    let timer;
    item.addEventListener('pointerenter', () => { if (!hover.matches) return; clearTimeout(timer); closeSubs(item); set(item, true); });
    item.addEventListener('pointerleave', () => { if (hover.matches) timer = setTimeout(() => set(item, false), 150); });
    item.addEventListener('focusout', e => { if (hover.matches && !item.contains(e.relatedTarget)) set(item, false); });
    $('.nav__more', item).addEventListener('click', () => {
      const open = !item.classList.contains('is-open');
      closeSubs(item);
      set(item, open);
    });
  });

  const close = () => { header.classList.remove('nav-open'); document.body.classList.remove('nav-lock'); toggle?.setAttribute('aria-expanded', 'false'); closeSubs(); };
  toggle?.addEventListener('click', () => {
    if (header.classList.contains('nav-open')) return close();
    header.classList.add('nav-open');
    document.body.classList.add('nav-lock');
    toggle.setAttribute('aria-expanded', 'true');
  });
  $$('.nav a').forEach(a => a.addEventListener('click', close));
  header.addEventListener('click', e => e.target === header && close());
  document.addEventListener('pointerdown', e => { if (!header.contains(e.target)) closeSubs(); });
  addEventListener('keydown', e => e.key === 'Escape' && close());
  matchMedia('(min-width: 1081px)').addEventListener('change', close);
})();

/* Odhalenie prvkov pri scrolle */
(() => {
  const els = $$('[data-reveal]');
  if (!els.length) return;
  if (reduceMotion || !('IntersectionObserver' in window)) { els.forEach(e => e.classList.add('is-visible')); return; }
  const io = new IntersectionObserver((entries) => {
    entries.forEach(en => {
      if (!en.isIntersecting) return;
      const siblings = [...en.target.parentElement.children].filter(c => c.hasAttribute('data-reveal'));
      en.target.style.transitionDelay = Math.min(siblings.indexOf(en.target), 5) * 90 + 'ms';
      en.target.classList.add('is-visible');
      io.unobserve(en.target);
    });
  }, { threshold: .12, rootMargin: '0px 0px -6% 0px' });
  els.forEach(e => io.observe(e));
})();

/* Počítadlá */
(() => {
  const els = $$('[data-count]');
  if (!els.length) return;
  const run = (el) => {
    const to = parseFloat(el.dataset.count), dec = +(el.dataset.decimals || 0);
    const fmt = v => v.toFixed(dec).replace('.', ',');
    if (reduceMotion) { el.textContent = fmt(to); return; }
    const t0 = performance.now(), dur = 1600;
    const step = (t) => { const p = Math.min((t - t0) / dur, 1); el.textContent = fmt(to * (1 - Math.pow(1 - p, 3))); p < 1 && requestAnimationFrame(step); };
    requestAnimationFrame(step);
  };
  const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { run(e.target); io.unobserve(e.target); } }), { threshold: .5 });
  els.forEach(e => { e.textContent = (0).toFixed(+(e.dataset.decimals || 0)); io.observe(e); });
})();

/* Dátumy príchod/odchod */
(() => {
  const iso = d => { const z = new Date(d.getTime() - d.getTimezoneOffset() * 6e4); return z.toISOString().slice(0, 10); };
  $$('form').forEach(f => {
    const from = $('[data-date-from]', f), to = $('[data-date-to]', f);
    if (!from || !to) return;
    const today = new Date(); from.min = iso(today);
    const sync = () => {
      if (!from.value) { to.min = iso(new Date(today.getTime() + 864e5)); return; }
      const next = new Date(from.value); next.setDate(next.getDate() + 1);
      to.min = iso(next);
      if (!to.value || to.value <= from.value) to.value = iso(next);
      to.dispatchEvent(new Event('change', { bubbles: true }));
    };
    from.addEventListener('change', sync);
    sync();
  });
})();

/* Odhad ceny v rezervácii */
(() => {
  const f = $('[data-reservation]');
  if (!f) return;
  const from = $('[name=from]', f), to = $('[name=to]', f), est = $('[name=estimate]', f);
  const S = k => $(`[data-s-${k}]`);
  const fmtDate = v => v ? new Date(v).toLocaleDateString('sk-SK', { day: 'numeric', month: 'numeric', year: 'numeric' }) : '';
  const eur = n => new Intl.NumberFormat('sk-SK', { style: 'currency', currency: 'EUR', maximumFractionDigits: 0 }).format(n);
  const update = () => {
    const opt = $('[name=room]:checked', f), price = +opt.dataset.price;
    const nights = from.value && to.value ? Math.round((new Date(to.value) - new Date(from.value)) / 864e5) : 0;
    S('room').textContent = opt.dataset.label;
    const photo = S('img');
    if (photo && photo.getAttribute('src') !== opt.dataset.img) photo.src = opt.dataset.img;
    S('price').textContent = eur(price);
    S('dates').textContent = nights > 0 ? `${fmtDate(from.value)} – ${fmtDate(to.value)}` : 'Vyberte dátumy';
    S('nights').textContent = nights > 0 ? nights : '–';
    const total = nights > 0 ? nights * price : 0;
    S('total').textContent = eur(total);
    est.value = total ? eur(total) : '';
  };
  ['change', 'input'].forEach(ev => f.addEventListener(ev, update));
  update();
})();

/* Ochrana proti robotom: prehliadač pred odoslaním vyrieši malú výpočtovú úlohu */
const sha256 = (() => {
  const primes = [];
  for (let n = 2; primes.length < 64; n++) if (primes.every(p => n % p)) primes.push(n);
  const frac = x => ((x - Math.floor(x)) * 4294967296) | 0;
  const K = primes.map(p => frac(Math.cbrt(p))), H0 = primes.slice(0, 8).map(p => frac(Math.sqrt(p)));
  const r = (x, n) => (x >>> n) | (x << (32 - n));
  // vstup je krátky ASCII text, výsledok je prvé slovo odtlačku
  return text => {
    const len = text.length, words = new Array((((len + 8) >> 6) + 1) * 16).fill(0), h = H0.slice(), w = [];
    for (let i = 0; i < len; i++) words[i >> 2] |= text.charCodeAt(i) << (24 - (i % 4) * 8);
    words[len >> 2] |= 0x80 << (24 - (len % 4) * 8);
    words[words.length - 1] = len * 8;
    for (let o = 0; o < words.length; o += 16) {
      let [a, b, c, d, e, f, g, k] = h;
      for (let i = 0; i < 64; i++) {
        w[i] = i < 16 ? words[o + i] : (w[i - 16] + (r(w[i - 15], 7) ^ r(w[i - 15], 18) ^ (w[i - 15] >>> 3)) + w[i - 7] + (r(w[i - 2], 17) ^ r(w[i - 2], 19) ^ (w[i - 2] >>> 10))) | 0;
        const t1 = (k + (r(e, 6) ^ r(e, 11) ^ r(e, 25)) + ((e & f) ^ (~e & g)) + K[i] + w[i]) | 0;
        const t2 = ((r(a, 2) ^ r(a, 13) ^ r(a, 22)) + ((a & b) ^ (a & c) ^ (b & c))) | 0;
        k = g; g = f; f = e; e = (d + t1) | 0; d = c; c = b; b = a; a = (t1 + t2) | 0;
      }
      [a, b, c, d, e, f, g, k].forEach((v, i) => { h[i] = (h[i] + v) | 0; });
    }
    return h[0] >>> 0;
  };
})();
const solve = token => new Promise(done => {
  let n = 0;
  const step = () => {
    for (const end = n + 4000; n < end; n++) if (sha256(token + ':' + n) >>> 16 === 0) return done(n);
    setTimeout(step);
  };
  step();
});

/* Formuláre cez fetch */
(() => {
  $$('form[data-ajax-form]').forEach(form => {
    const status = $('.form-status', form);
    // úloha sa začne riešiť hneď, ako sa návštevník dotkne formulára
    let job = null;
    const proof = () => job ??= solve(form.elements.token.value);
    form.addEventListener('focusin', proof, { once: true });
    const say = (msg, ok) => { status.textContent = msg; status.className = 'form-status ' + (ok ? 'is-ok' : 'is-err'); status.scrollIntoView({ block: 'nearest', behavior: reduceMotion ? 'auto' : 'smooth' }); };
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      $$('.has-error', form).forEach(x => x.classList.remove('has-error'));
      if (!form.checkValidity()) {
        const bad = $$(':invalid', form);
        bad.forEach(b => b.closest('.field')?.classList.add('has-error'));
        bad[0]?.focus();
        return say('Vyplňte prosím všetky povinné polia označené hviezdičkou.', false);
      }
      form.classList.add('is-sending');
      status.className = 'form-status'; status.textContent = 'Odosielam…';
      try {
        const body = new FormData(form);
        body.set('pow', await proof());
        const res = await fetch(form.action, { method: 'POST', body, headers: { Accept: 'application/json' } });
        const data = await res.json();
        say(data.message, data.ok);
        if (data.ok) {
          form.reset();
          if (data.token) { form.elements.token.value = data.token; job = null; }
          form.dispatchEvent(new Event('change'));
        }
      } catch (err) {
        say('Odoslanie zlyhalo. Skúste to znova alebo nám zavolajte.', false);
      } finally { form.classList.remove('is-sending'); }
    });
  });
})();

/* Filter a hľadanie v menu pizze */
(() => {
  const grid = $('[data-menu-grid]');
  if (!grid) return;
  const cards = $$('.pizza-card', grid), empty = $('.menu-empty');
  const search = $('[data-menu-search]');
  let cat = 'all';
  const apply = () => {
    const q = (search?.value || '').trim().toLowerCase();
    let n = 0;
    cards.forEach(c => {
      const ok = (cat === 'all' || c.dataset.cats.split(' ').includes(cat)) && (!q || c.dataset.text.includes(q));
      c.hidden = !ok; if (ok) n++;
    });
    empty.hidden = n > 0;
  };
  $$('[data-filter]').forEach(b => b.addEventListener('click', () => {
    $$('[data-filter]').forEach(x => x.classList.toggle('is-active', x === b));
    cat = b.dataset.filter; apply();
  }));
  search?.addEventListener('input', apply);
})();

/* Galéria – filter + lightbox */
(() => {
  const items = $$('[data-lightbox]');
  if (!items.length) return;
  $$('[data-gfilter]').forEach(b => b.addEventListener('click', () => {
    $$('[data-gfilter]').forEach(x => x.classList.toggle('is-active', x === b));
    items.forEach(i => i.hidden = b.dataset.gfilter !== 'all' && i.dataset.cat !== b.dataset.gfilter);
  }));

  const dlg = document.createElement('dialog');
  dlg.className = 'lightbox';
  dlg.setAttribute('aria-label', 'Zväčšená fotografia');
  dlg.innerHTML = `<div class="lightbox__stage"><img alt=""></div><p class="lightbox__cap"></p>
    <button class="lightbox__close" aria-label="Zavrieť"><svg class="icon"><use href="#i-x"/></svg></button>
    <button class="lightbox__prev" aria-label="Predchádzajúca"><svg class="icon"><use href="#i-arrow"/></svg></button>
    <button class="lightbox__next" aria-label="Ďalšia"><svg class="icon"><use href="#i-arrow"/></svg></button>`;
  document.body.append(dlg);
  const img = $('img', dlg), cap = $('.lightbox__cap', dlg);
  let group = [], idx = 0;
  const show = (i) => {
    idx = (i + group.length) % group.length;
    const a = group[idx];
    img.src = a.href; img.alt = a.dataset.caption || '';
    cap.textContent = `${a.dataset.caption || ''}  ·  ${idx + 1} / ${group.length}`;
  };
  items.forEach(a => a.addEventListener('click', e => {
    e.preventDefault();
    group = items.filter(x => x.dataset.lightbox === a.dataset.lightbox && !x.closest('[hidden]'));
    show(group.indexOf(a));
    dlg.showModal(); document.body.classList.add('nav-lock');
  }));
  $('.lightbox__close', dlg).onclick = () => dlg.close();
  $('.lightbox__prev', dlg).onclick = () => show(idx - 1);
  $('.lightbox__next', dlg).onclick = () => show(idx + 1);
  dlg.addEventListener('click', e => { if (e.target === dlg || e.target.classList.contains('lightbox__stage')) dlg.close(); });
  dlg.addEventListener('close', () => document.body.classList.remove('nav-lock'));
  dlg.addEventListener('keydown', e => { if (e.key === 'ArrowLeft') show(idx - 1); if (e.key === 'ArrowRight') show(idx + 1); });
})();

/* Odznak „Teraz otvorené" */
(() => {
  $$('[data-open-badge]').forEach(el => {
    const hours = JSON.parse(el.dataset.openBadge);
    const parts = new Intl.DateTimeFormat('en-GB', { timeZone: 'Europe/Bratislava', weekday: 'short', hour: '2-digit', minute: '2-digit', hour12: false }).formatToParts(new Date());
    const get = t => parts.find(p => p.type === t).value;
    const dayNo = { Mon: 1, Tue: 2, Wed: 3, Thu: 4, Fri: 5, Sat: 6, Sun: 7 }[get('weekday')];
    const now = +get('hour') * 60 + +get('minute');
    const toMin = s => { const [h, m] = s.split(':'); return +h * 60 + +m; };
    const today = hours[dayNo];
    const label = $('b', el);
    let open = false;
    if (today && now >= toMin(today[0]) && now < toMin(today[1])) { open = true; label.textContent = `Teraz otvorené do ${today[1]}`; }
    else {
      let next = null;
      if (today && now < toMin(today[0])) next = `dnes od ${today[0]}`;
      else for (let i = 1; i <= 7 && !next; i++) { const d = ((dayNo - 1 + i) % 7) + 1; if (hours[d]) next = (i === 1 ? 'zajtra' : ['', '', 'v utorok', 'v stredu', 'vo štvrtok', 'v piatok', 'v sobotu', 'v nedeľu'][d] || '') + ` od ${hours[d][0]}`; }
      label.textContent = `Teraz zatvorené · otvárame ${next}`;
    }
    el.classList.toggle('is-closed', !open);
    el.hidden = false;
  });
})();

/* Kalkulačka pobytu */
(() => {
  const form = $('[data-calc]');
  if (!form) return;
  const guests = form.elements.hostia, nights = form.elements.noci;
  const out = (k, v) => { $(`[data-out="${k}"]`, form).textContent = v; };
  const update = () => {
    const room = $('input[name=izba]:checked', form);
    guests.max = +room.dataset.max || 2;
    [guests, nights].forEach(i => {
      i.value = Math.min(+i.max, Math.max(1, Math.round(+i.value) || 1));
      const [less, more] = $$('[data-step]', i.parentElement);
      less.disabled = +i.value <= 1;
      more.disabled = +i.value >= +i.max;
    });
    const price = +guests.value === 1 ? +room.dataset.p1 : +room.dataset.p2;
    out('izba', room.dataset.name);
    out('cena', `${price} €`);
    out('hostia', guests.value);
    out('noci', nights.value);
    out('spolu', `${price * nights.value} €`);
    $$('[data-nights]', form).forEach(b => b.setAttribute('aria-pressed', String(b.dataset.nights === nights.value)));
  };
  form.addEventListener('click', e => {
    const step = e.target.closest('[data-step]'), quick = e.target.closest('[data-nights]');
    if (step) { const i = $('input', step.parentElement); i.value = +i.value + +step.dataset.step; }
    if (quick) nights.value = quick.dataset.nights;
    if (step || quick) update();
  });
  form.addEventListener('change', update);
  update();
})();

/* Rezervačný panel na úvode: vlastný výber izby, termínu a hostí.
   Pôvodné polia ostávajú vo formulári a nesú hodnoty; bez JavaScriptu fungujú samy. */
(() => {
  const form = $('[data-booking]') || $('[data-reservation]');
  if (!form) return;
  const full = form.matches('[data-reservation]');   // stránka rezervácie: izby sú karty, hodnoty môžu byť predvyplnené
  const els = form.elements;
  const room = els.izba, from = els.od || els.from, to = els.do || els.to, guests = els.hostia || els.guests;
  const changed = () => { if (full) form.dispatchEvent(new Event('change')); };
  const MONTHS = ['Január', 'Február', 'Marec', 'Apríl', 'Máj', 'Jún', 'Júl', 'August', 'September', 'Október', 'November', 'December'];
  const DAYS = ['ne', 'po', 'ut', 'st', 'št', 'pi', 'so'];
  const plural = (n, one, few, many) => `${n} ${n === 1 ? one : n > 1 && n < 5 ? few : many}`;
  const iso = d => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
  const parse = v => { const [y, m, d] = v.split('-').map(Number); return new Date(y, m - 1, d); };
  const nice = v => { const d = parse(v); return `${DAYS[d.getDay()]} ${d.getDate()}. ${d.getMonth() + 1}. ${d.getFullYear()}`; };
  const el = (tag, cls, text) => { const n = document.createElement(tag); if (cls) n.className = cls; if (text !== undefined) n.textContent = text; if (tag === 'button') n.type = 'button'; return n; };
  let open = null;

  function close(focus) {
    if (!open) return;
    open.panel.hidden = true;
    open.trigger.setAttribute('aria-expanded', 'false');
    open.field.classList.remove('is-open');
    if (focus) open.trigger.focus();
    open = null;
  }
  // ponuka sa otvorí tam, kde je na ňu miesto
  function show(item) {
    close();
    open = item;
    const { panel, trigger, field } = item;
    panel.hidden = false;
    panel.classList.remove('is-up');
    panel.style.top = panel.style.bottom = '';
    const box = field.getBoundingClientRect(), h = panel.offsetHeight + 16;
    const up = innerHeight - box.bottom < h && box.top - 90 > h;
    panel.classList.toggle('is-up', up);
    if (panel.parentNode === form) {
      if (up) { panel.style.top = 'auto'; panel.style.bottom = `${form.offsetHeight - field.offsetTop + 10}px`; }
      else panel.style.top = `${field.offsetTop + field.offsetHeight + 10}px`;
    }
    trigger.setAttribute('aria-expanded', 'true');
    field.classList.add('is-open');
    if (!up) panel.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
  }

  // tlačidlo, ktoré v paneli nahradí natívne pole
  function control(input, placeholder, panel, host, beforeShow) {
    const field = input.closest('.booking__field, .field'), label = $('label', field);
    field.classList.add('has-pick');
    const trigger = el('button', 'pick'), value = el('span', 'pick__value is-empty', placeholder);
    label.id = `${input.id}-label`;
    value.id = `${input.id}-value`;
    trigger.setAttribute('aria-labelledby', `${label.id} ${value.id}`);
    trigger.setAttribute('aria-expanded', 'false');
    trigger.append(value);
    trigger.insertAdjacentHTML('beforeend', '<svg class="pick__arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>');
    input.required = false;
    input.hidden = true;
    field.append(trigger);
    panel.hidden = true;
    (host || field).append(panel);
    const item = { field, trigger, panel, set(text) { value.textContent = text || placeholder; value.classList.toggle('is-empty', !text); } };
    trigger.addEventListener('click', () => {
      if (open === item) return close();
      beforeShow?.();
      show(item);
    });
    label.addEventListener('click', e => { e.preventDefault(); trigger.click(); });
    return item;
  }

  /* typ izby */
  if (room && room.options) {
    const list = el('div', 'pop pop--list');
    list.setAttribute('role', 'listbox');
    const roomPick = control(room, 'Vyberte typ', list);
    [...room.options].filter(o => o.value).forEach(o => {
      const b = el('button', 'pop__option');
      b.setAttribute('role', 'option');
      b.setAttribute('aria-selected', 'false');
      b.append(el('b', '', o.dataset.name), el('small', '', o.dataset.note));
      b.addEventListener('click', () => {
        room.value = o.value;
        roomPick.set(o.dataset.name);
        $$('.pop__option', list).forEach(x => x.setAttribute('aria-selected', String(x === b)));
        close(true);
      });
      list.append(b);
    });
  }

  /* počet hostí – na stránke rezervácie ostáva obyčajný výber zo zoznamu */
  if (!full) {
    const stepper = el('div', 'pop pop--guests');
    const less = el('button', 'pop__step', '−'), more = el('button', 'pop__step', '+'), count = el('output', 'pop__count');
    less.setAttribute('aria-label', 'Menej hostí');
    more.setAttribute('aria-label', 'Viac hostí');
    count.setAttribute('aria-live', 'polite');
    let people = 0;
    const setPeople = n => {
      people = Math.min(6, Math.max(1, n));
      guests.value = String(people);
      count.textContent = people;
      guestPick.set(plural(people, 'hosť', 'hostia', 'hostí'));
      less.disabled = people === 1;
      more.disabled = people === 6;
      changed();
    };
    const guestPick = control(guests, 'Vyberte počet', stepper, null, () => { if (!people) setPeople(2); });
    less.addEventListener('click', () => setPeople(people - 1));
    more.addEventListener('click', () => setPeople(people + 1));
    const done = el('button', 'btn pop__done', 'Hotovo');
    done.addEventListener('click', () => close(true));
    const row = el('div', 'pop__row');
    row.append(less, count, more);
    stepper.append(el('b', '', 'Hostia'), row, done);
  }

  /* kalendár pre príchod a odchod */
  const cal = el('div', 'pop pop--calendar');
  cal.setAttribute('role', 'dialog');
  cal.setAttribute('aria-label', 'Výber termínu');
  const now = new Date(), today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
  let month = new Date(today.getFullYear(), today.getMonth(), 1), picking = 'from', start = '', end = '';
  const beginAt = which => () => {
    picking = which === 'to' && start ? 'to' : 'from';
    const base = start ? parse(start) : today;
    month = new Date(base.getFullYear(), base.getMonth(), 1);
    render();
  };
  const fromPick = control(from, 'Vyberte dátum', cal, form, beginAt('from'));
  const toPick = control(to, 'Vyberte dátum', cal, form, beginAt('to'));

  function choose(day) {
    if (picking === 'from' || day <= start) {
      start = day;
      if (end && end <= start) end = '';
      picking = 'to';
    } else {
      end = day;
      picking = 'from';
    }
    from.value = start;
    to.value = end;
    fromPick.set(start && nice(start));
    toPick.set(end && nice(end));
    changed();
    if (day === end) return close(true);
    render();
    $(`[data-day="${day}"]`, cal)?.focus();
  }
  function monthGrid(first) {
    const box = el('div', 'cal__month'), grid = el('div', 'cal__grid');
    box.append(el('b', 'cal__title', `${MONTHS[first.getMonth()]} ${first.getFullYear()}`));
    [1, 2, 3, 4, 5, 6, 0].forEach(i => grid.append(el('span', 'cal__dow', DAYS[i])));
    for (let i = (first.getDay() + 6) % 7; i > 0; i--) grid.append(el('span'));
    const last = new Date(first.getFullYear(), first.getMonth() + 1, 0).getDate();
    for (let d = 1; d <= last; d++) {
      const date = new Date(first.getFullYear(), first.getMonth(), d), key = iso(date);
      const b = el('button', 'cal__day', d);
      b.dataset.day = key;
      b.setAttribute('aria-label', nice(key));
      b.disabled = date < today;
      if (key === start) b.classList.add('is-start');
      if (key === end) b.classList.add('is-end');
      if (start && end && key > start && key < end) b.classList.add('is-between');
      if (start && end && (key === start || key === end)) b.classList.add('has-range');
      if (key === iso(today)) b.classList.add('is-today');
      b.addEventListener('click', () => choose(key));
      grid.append(b);
    }
    box.append(grid);
    return box;
  }
  function nav(step, label, path) {
    const b = el('button', `cal__nav cal__nav--${step < 0 ? 'prev' : 'next'}`);
    b.setAttribute('aria-label', label);
    b.innerHTML = `<svg viewBox="0 0 24 24" aria-hidden="true"><path d="${path}"/></svg>`;
    b.disabled = step < 0 && month <= today;
    b.addEventListener('click', () => {
      month = new Date(month.getFullYear(), month.getMonth() + step, 1);
      render();
      $(`.cal__nav--${step < 0 ? 'prev' : 'next'}`, cal).focus();
    });
    return b;
  }
  function render() {
    const months = el('div', 'cal__months');
    months.append(monthGrid(month), monthGrid(new Date(month.getFullYear(), month.getMonth() + 1, 1)));
    const nights = start && end ? Math.round((parse(end) - parse(start)) / 864e5) : 0;
    const info = el('p', 'cal__info', nights ? plural(nights, 'noc', 'noci', 'nocí') : picking === 'to' ? 'Teraz vyberte deň odchodu' : 'Vyberte deň príchodu');
    info.setAttribute('aria-live', 'polite');
    cal.replaceChildren(nav(-1, 'Predchádzajúci mesiac', 'm15 6-6 6 6 6'), nav(1, 'Ďalší mesiac', 'm9 6 6 6-6 6'), months, info);
  }
  // šípkami sa dá chodiť po dňoch
  cal.addEventListener('keydown', e => {
    const step = { ArrowLeft: -1, ArrowRight: 1, ArrowUp: -7, ArrowDown: 7 }[e.key];
    if (!step || !e.target.dataset.day) return;
    e.preventDefault();
    const d = parse(e.target.dataset.day);
    d.setDate(d.getDate() + step);
    if (d < today) return;
    if (!$(`[data-day="${iso(d)}"]`, cal)?.offsetParent) { month = new Date(d.getFullYear(), d.getMonth(), 1); render(); }
    $(`[data-day="${iso(d)}"]`, cal)?.focus();
  });

  document.addEventListener('pointerdown', e => {
    if (open && !open.panel.contains(e.target) && !open.field.contains(e.target)) close();
  });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') close(true); });
  form.addEventListener('focusout', e => {
    if (open && e.relatedTarget && !open.panel.contains(e.relatedTarget) && !open.field.contains(e.relatedTarget)) close();
  });
  // predvyplnené hodnoty z adresy a stav po vymazaní formulára
  const restore = () => {
    start = from.value >= iso(today) ? from.value : '';
    end = start && to.value > start ? to.value : '';
    from.value = start;
    to.value = end;
    fromPick.set(start && nice(start));
    toPick.set(end && nice(end));
  };
  if (full) {
    restore();
    changed();
    form.addEventListener('reset', () => setTimeout(() => { restore(); changed(); }));
  }
  // bez termínu sa otvorí kalendár namiesto odoslania
  form.addEventListener('submit', e => {
    if (start && end) return;
    e.preventDefault();
    e.stopImmediatePropagation();
    (start ? toPick : fromPick).trigger.click();
  }, { capture: true });
})();

/* Úvod: prepínač Leto / Zima (bez JavaScriptu sú vidno obe) */
(() => {
  const root = $('[data-seasons]');
  if (!root) return;
  const buttons = $$('[data-season]', root), panels = $$('[data-season-panel]', root);
  const show = key => {
    buttons.forEach(b => b.setAttribute('aria-pressed', b.dataset.season === key));
    panels.forEach(p => { p.hidden = p.dataset.seasonPanel !== key; });
  };
  buttons.forEach(b => b.addEventListener('click', () => show(b.dataset.season)));
  $('.seasons__switch', root).hidden = false;
  show(buttons.find(b => b.getAttribute('aria-pressed') === 'true').dataset.season);
})();

/* Recenzie: pohyblivé pásy, filter podľa témy a formulár na novú recenziu */
(() => {
  const box = $('[data-marquee]'), pause = $('[data-marquee-pause]');
  pause?.addEventListener('click', () => {
    const on = box.classList.toggle('is-paused');
    pause.setAttribute('aria-pressed', on);
    pause.textContent = on ? 'Spustiť pohyb' : 'Zastaviť pohyb';
  });
  const wall = $('[data-rv-filter]');
  if (wall) {
    const STEP = 12, chips = $$('[data-topic]', wall), cards = $$('.review', wall), more = $('.rv-more button', wall);
    let topic = '', limit = STEP;
    const render = () => {
      const match = cards.filter(c => !topic || c.dataset.topics.split(' ').includes(topic));
      const shown = new Set(match.slice(0, limit));
      cards.forEach(c => { c.hidden = !shown.has(c); });
      more.hidden = match.length <= limit;
    };
    chips.forEach(b => b.addEventListener('click', () => {
      topic = b.dataset.topic; limit = STEP;
      chips.forEach(x => { x.classList.toggle('is-active', x === b); x.setAttribute('aria-pressed', x === b); });
      render();
    }));
    more.addEventListener('click', () => { limit += STEP; render(); });
    $('.chips-filter', wall).hidden = false;
    render();
  }
  const dialog = $('[data-review-dialog]');
  if (!dialog) return;
  $('[data-review-open]')?.addEventListener('click', () => dialog.showModal());
  $('[data-review-close]', dialog).addEventListener('click', () => dialog.close());
  dialog.addEventListener('click', e => { if (e.target === dialog) dialog.close(); });
})();

/* Kopírovanie údajov kliknutím */
(() => {
  $$('[data-copy]').forEach(b => {
    const text = b.textContent;
    let timer;
    b.addEventListener('click', async () => {
      try { await navigator.clipboard.writeText(b.dataset.copy); } catch { return; }
      clearTimeout(timer);
      b.textContent = 'Skopírované ✓';
      timer = setTimeout(() => { b.textContent = text; }, 1600);
    });
  });
})();

/* Cukráreň – skladanie vlastnej krabičky */
(() => {
  const root = $('[data-builder]');
  if (!root) return;
  const MAX = 300;
  const cakes = new Map($$('[data-cake]', root).map(c => [c.dataset.cake, c]));
  const tray = $('[data-tray]', root), form = $('#box-order'), dialog = $('[data-order-dialog]', root);
  const orderBtn = $('[data-order]', root), clearBtn = $('[data-clear]', root), float = $('[data-float]', root), side = $('.builder__side', root);
  const eur = n => n.toLocaleString('sk-SK', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €';
  const out = (k, v) => { $(`[data-out="${k}"]`, root).textContent = v; };
  let order = [], size = 6, sideVisible = false;

  const countOf = id => order.filter(x => x === id).length;
  const boxSize = () => Math.max(size, order.length > 12 ? 24 : order.length > 6 ? 12 : 6);

  function render(added = -1) {
    const s = boxSize(), n = order.length;
    // pri väčšej objednávke sa ukazuje posledná (rozbalená) krabička
    const first = n ? Math.floor((n - 1) / s) * s : 0;
    tray.dataset.cols = s === 6 ? 3 : s === 12 ? 4 : 6;
    tray.replaceChildren(...Array.from({ length: s }, (_, k) => {
      const id = order[first + k];
      const slot = document.createElement(id === undefined ? 'span' : 'button');
      slot.className = 'slot';
      if (id === undefined) return slot;
      const cake = cakes.get(id);
      slot.type = 'button';
      slot.classList.add('is-full');
      if (first + k === added) slot.classList.add('is-new');
      slot.title = `${cake.dataset.name} – kliknutím vyberiete`;
      slot.setAttribute('aria-label', `Vybrať z krabičky: ${cake.dataset.name}`);
      slot.append($('.cake__art', cake).firstElementChild.cloneNode(true));
      slot.addEventListener('click', () => { order.splice(first + k, 1); render(); });
      return slot;
    }));

    let total = 0;
    const list = [];
    cakes.forEach((cake, id) => {
      const q = countOf(id), price = +cake.dataset.price;
      total += q * price;
      $('input', cake).value = q;
      $('[data-less]', cake).disabled = !q;
      $('[data-more]', cake).disabled = q >= 99 || n >= MAX;
      cake.classList.toggle('is-in', q > 0);
      if (q) {
        const li = document.createElement('li'), name = document.createElement('span'), sum = document.createElement('b');
        name.textContent = `${q}× ${cake.dataset.name}`;
        sum.textContent = eur(q * price);
        li.append(name, sum);
        list.push(li);
      }
    });
    $('[data-summary-list]', root).replaceChildren(...list);
    out('count', n);
    out('total', eur(total));
    out('sum', eur(total));
    out('float', `${n} ks · ${eur(total)}`);
    out('hint', !n ? 'Krabička je prázdna, pridajte prvý zákusok.'
      : n > s ? `Zabalíme do ${Math.ceil(n / s)} krabičiek po ${s} ks.`
      : n === s ? 'Krabička je plná.'
      : `Zostáva ${s - n} ${s - n === 1 ? 'voľné miesto' : s - n < 5 ? 'voľné miesta' : 'voľných miest'}.`);
    orderBtn.disabled = !n;
    clearBtn.hidden = !n;
    float.hidden = !n || sideVisible;
    form.elements.box.value = s;
    $$('[data-size]', root).forEach(b => {
      b.setAttribute('aria-pressed', String(+b.dataset.size === s));
      b.disabled = +b.dataset.size < Math.min(n, 24);
    });
  }

  // zákusok „doletí“ z karty do krabičky, ak je krabička na obrazovke
  function fly(cake) {
    const target = $$('.slot.is-new', tray)[0];
    if (reduceMotion || !target || !sideVisible) return;
    const from = $('.cake__art', cake).getBoundingClientRect(), to = target.getBoundingClientRect();
    if (to.bottom < 0 || to.top > innerHeight) return;
    const ghost = $('.cake__art', cake).firstElementChild.cloneNode(true);
    ghost.classList.add('cake-fly');
    Object.assign(ghost.style, { left: `${from.left}px`, top: `${from.top}px`, width: `${from.width}px`, height: `${from.height}px` });
    document.body.append(ghost);
    target.classList.add('is-waiting');
    const dx = to.left - from.left, dy = to.top - from.top, scale = to.width / from.width;
    ghost.animate([
      { transform: 'none' },
      { transform: `translate(${dx / 2}px, ${dy / 2 - 90}px) scale(1.25) rotate(-12deg)`, offset: .5 },
      { transform: `translate(${dx}px, ${dy}px) scale(${scale})` },
    ], { duration: 620, easing: 'cubic-bezier(.4,.1,.3,1)' }).finished.finally(() => { ghost.remove(); target.classList.remove('is-waiting'); });
  }

  const info = $('[data-info-dialog]', root);
  let shown = null;
  root.addEventListener('click', e => {
    const open = e.target.closest('[data-info]');
    if (open) {
      shown = open.closest('[data-cake]');
      $('[data-info-art]', info).replaceChildren($('.cake__art', shown).firstElementChild.cloneNode(true));
      $('[data-info-name]', info).textContent = shown.dataset.name;
      $('[data-info-meta]', info).textContent = `${$('.cake__info small', shown).textContent} · ${eur(+shown.dataset.price)}`;
      $('[data-info-body]', info).replaceChildren($('[data-more-info]', shown).content.cloneNode(true));
      info.showModal();
      info.scrollTop = 0;
      return;
    }
    if (e.target === info || e.target.closest('[data-info-close]')) return info.close();
    if (e.target.closest('[data-info-add]')) { info.close(); $('[data-more]', shown).click(); return; }
    const more = e.target.closest('[data-more]'), less = e.target.closest('[data-less]'), sizeBtn = e.target.closest('[data-size]');
    if (more && order.length < MAX) {
      const cake = more.closest('[data-cake]');
      order.push(cake.dataset.cake);
      render(order.length - 1);
      fly(cake);
    }
    if (less) {
      const at = order.lastIndexOf(less.closest('[data-cake]').dataset.cake);
      if (at >= 0) { order.splice(at, 1); render(); }
    }
    if (sizeBtn) { size = +sizeBtn.dataset.size; render(); }
  });
  // najprv len prvých pár zákuskov, aby sa nemuselo dlho rolovať
  const allBtn = $('[data-cakes-all]', root), narrow = matchMedia('(max-width: 599px)');
  let filter = 'all', expanded = false;
  function view() {
    const limit = narrow.matches ? 9 : 12;
    let n = 0;
    cakes.forEach(c => {
      const match = filter === 'all' || c.dataset.group === filter;
      c.hidden = !match || (!expanded && n >= limit);
      if (match) n++;
    });
    allBtn.hidden = n <= limit;
    allBtn.textContent = expanded ? 'Zobraziť menej' : `Zobraziť všetkých ${n} zákuskov`;
  }
  $$('[data-cake-filter]', root).forEach(b => b.addEventListener('click', () => {
    $$('[data-cake-filter]', root).forEach(x => x.classList.toggle('is-active', x === b));
    filter = b.dataset.cakeFilter; expanded = false; view();
  }));
  allBtn.addEventListener('click', () => {
    expanded = !expanded; view();
    if (!expanded) root.scrollIntoView({ block: 'start' });
  });
  narrow.addEventListener('change', view);
  view();
  clearBtn.addEventListener('click', () => { order = []; size = 6; render(); });
  orderBtn.addEventListener('click', () => { $('.form-status', form).textContent = ''; $('.form-status', form).className = 'form-status'; dialog.showModal(); dialog.scrollTop = 0; });
  $('[data-order-close]', dialog).addEventListener('click', () => dialog.close());
  dialog.addEventListener('click', e => { if (e.target === dialog) dialog.close(); });
  float.addEventListener('click', () => side.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' }));
  // po úspešnom odoslaní sa krabička vyprázdni
  form.addEventListener('reset', () => setTimeout(() => { order = []; size = 6; render(); }));
  new IntersectionObserver(([en]) => { sideVisible = en.isIntersecting; float.hidden = !order.length || sideVisible; }, { threshold: .15 }).observe(side);
  // plávajúce tlačidlo len pri zozname zákuskov
  new IntersectionObserver(([en]) => { float.classList.toggle('is-away', !en.isIntersecting); }).observe(root);
  render();
})();

/* Jedálny lístok: na širokej obrazovke sú kategórie rozbalené, odkaz na skupinu ich otvorí */
(() => {
  const card = $('[data-mcard]');
  if (!card) return;
  if (matchMedia('(min-width: 900px)').matches) $$('.mcat', card).forEach(d => { d.open = true; });
  $$('.mcard__nav a', card).forEach(a => a.addEventListener('click', () => {
    const first = $(a.hash, card)?.nextElementSibling?.querySelector('.mcat');
    if (first) first.open = true;
  }));
})();

/* Úvod: fotka budovy sa posúva pomalšie ako text */
(() => {
  const top = $('.top'), photo = top && $('img', top);
  if (!photo || reduceMotion) return;
  let queued = false;
  const move = () => { queued = false; if (scrollY < top.offsetTop + top.offsetHeight) photo.style.transform = `translate3d(0, ${Math.round(scrollY * .3)}px, 0)`; };
  addEventListener('scroll', () => { if (!queued) { queued = true; requestAnimationFrame(move); } }, { passive: true });
  move();
})();

/* Karty ponuky: jemné naklonenie za myšou */
(() => {
  if (reduceMotion || !matchMedia('(hover: hover) and (pointer: fine)').matches) return;
  $$('.offer-card').forEach(card => {
    card.addEventListener('pointermove', e => {
      const r = card.getBoundingClientRect();
      card.style.transitionDelay = '0ms';
      card.style.setProperty('--ry', `${(((e.clientX - r.left) / r.width - .5) * 8).toFixed(2)}deg`);
      card.style.setProperty('--rx', `${((.5 - (e.clientY - r.top) / r.height) * 7).toFixed(2)}deg`);
    });
    card.addEventListener('pointerleave', () => { card.style.removeProperty('--rx'); card.style.removeProperty('--ry'); });
  });
})();

/* Výlety: veľká fotka, mapka, karty a filter */
(() => {
  const box = $('[data-trips]');
  if (!box) return;
  const slides = $$('[data-trip-slide]', box), pins = $$('.trips__pin', box), cards = $$('.trips__cards button', box);
  const stage = $('.trips__stage', box), line = $('[data-trip-line]', box);
  let current = '0';
  const select = i => {
    current = i;
    slides.forEach(s => {
      const on = s.dataset.tripSlide === i;
      s.classList.toggle('is-on', on);
      const late = on && $('img[data-src]', s);
      if (late) { late.srcset = late.dataset.srcset; late.src = late.dataset.src; delete late.dataset.src; }
    });
    pins.forEach(p => {
      const on = p.dataset.trip === i;
      p.classList.toggle('is-on', on);
      if (on) { line.setAttribute('x2', p.dataset.x); line.setAttribute('y2', p.dataset.y); }
    });
    cards.forEach(c => { const on = c.dataset.trip === i; c.classList.toggle('is-on', on); c.setAttribute('aria-pressed', String(on)); });
  };
  pins.forEach(p => p.addEventListener('click', () => select(p.dataset.trip)));
  // po kliknutí na kartu nech je veľká fotka na očiach
  cards.forEach(c => c.addEventListener('click', () => {
    select(c.dataset.trip);
    if (stage.getBoundingClientRect().top < 0) stage.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
  }));
  const filters = $$('[data-trip-filter]', box);
  filters.forEach(f => f.addEventListener('click', () => {
    const tag = f.dataset.tripFilter;
    const off = el => !!tag && !el.dataset.tags.split(' ').includes(tag);
    filters.forEach(x => x.setAttribute('aria-pressed', String(x === f)));
    pins.forEach(p => { p.hidden = off(p); });
    cards.forEach(c => { c.parentElement.hidden = off(c.parentElement); });
    const visible = cards.filter(c => !c.parentElement.hidden);
    $('.trips__cards', box).scrollLeft = 0;
    if (visible.length && !visible.some(c => c.dataset.trip === current)) select(visible[0].dataset.trip);
  }));
})();
