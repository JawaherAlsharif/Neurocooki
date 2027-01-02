import { busy } from './busy.js';
import { shrinkImage } from './shrink.js';

{
  const __ = (s) => NC.tr[s] ?? s;
  const esc = (v) =>
    String(v ?? '').replace(
      /[&<>"']/g,
      (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c],
    );
  const $ = (s) => document.querySelector(s),
    $$ = (s) => [...document.querySelectorAll(s)];
  const ar = (n) => (NC.locale === 'ar' ? String(n).replace(/\d/g, (d) => '٠١٢٣٤٥٦٧٨٩'[d]) : String(n));
  const RM = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const toast = (t) => {
    const e = $('#toast');
    e.textContent = t;
    e.classList.add('on');
    clearTimeout(e._t);
    e._t = setTimeout(() => e.classList.remove('on'), 1900);
  };

  // menu data comes from the server (window.NC)
  const P = NC.products,
    X = NC.extras;
  // a product's sizes, or null when it has one price
  const sizeOf = (x, k) => (x.sizes || []).find((s) => s.k === k);
  const lowest = (x) => (x.sizes ? Math.min(...x.sizes.map((s) => s.p)) : x.p);
  const fromPrice = (c) => {
    const prices = P.filter((x) => x.c === c).map(lowest);
    if (!prices.length) return '';
    const min = Math.min(...prices);
    const varied = P.some((x) => x.c === c && x.sizes) || new Set(prices).size > 1;
    return `${varied ? __('من') + ' ' : ''}${ar(min)} ${__('ر.س')}`;
  };
  const KEY = {
    classic: [__('كلاسيك'), fromPrice('classic'), '#E7A35A'],
    signature: [__('المميزة'), fromPrice('signature'), '#5A3153'],
    cake: [__('الكيك'), fromPrice('cake'), '#B94A48'],
  };
  const byId = (id) => {
    // a cake with its add-ons is one line: "nt+x1+x3", "#2" when the writing differs
    if (id.includes('+')) {
      const [main, ...rest] = id.split('#')[0].split('+');
      const base = byId(main);
      const ex = rest.map((e) => X.find((y) => y.id === e));
      if (!base || ex.some((e) => !e)) return null;
      return { ...base, key: id, bp: base.p, ex, p: base.p + ex.reduce((a, e) => a + e.p, 0) };
    }
    const [b, z] = id.split('~');
    const x = P.find((y) => y.id === b) || X.find((y) => y.id === b);
    if (!x) return x;
    const s = z && sizeOf(x, z);
    if (s) return { ...x, key: id, sz: z, n: x.n + ' · ' + s.n, p: s.p };
    if (z && x.sizes) return null; // a size that no longer exists
    return { ...x, key: id, p: x.p != null ? x.p : lowest(x) || 0 };
  };
  const inBox = (id) =>
    Object.entries(cart).reduce((a, [k, v]) => a + (k === id || k.startsWith(id + '~') || k.startsWith(id + '+') ? v : 0), 0);
  const priceTxt = (x) => (x.sizes ? `${__('من')} ${ar(lowest(x))} ${__('ر.س')}` : `${ar(x.p)} ${__('ر.س')}`);
  // start the microscope on the middle size (regular when there are two)
  const defaultSize = (x) => (x.sizes ? x.sizes[Math.floor(x.sizes.length / 2)].k : null);
  const code = (x) => 'NC-' + String(P.findIndex((y) => y.id === x.id) + 1).padStart(2, '0');
  const cart = (() => {
    try {
      return JSON.parse(localStorage.getItem('nc_cart')) || {};
    } catch (e) {
      return {};
    }
  })();
  // words to write for add-ons like sugar lettering, by cart key
  const notes = (() => {
    try {
      return JSON.parse(localStorage.getItem('nc_notes')) || {};
    } catch (e) {
      return {};
    }
  })();
  const TXT_MAX = 25;
  let filt = null;
  // drop items that are no longer on the menu
  for (const k in cart) if (!byId(k)) delete cart[k];
  const save = () => {
    try {
      localStorage.setItem('nc_cart', JSON.stringify(cart));
      for (const k in notes) if (!cart[k]) delete notes[k];
      localStorage.setItem('nc_notes', JSON.stringify(notes));
    } catch (e) {}
  };
  const chips = [
    [-0.45, -0.2, 0.16],
    [0.15, -0.35, 0.13],
    [0.5, 0.05, 0.15],
    [-0.1, 0.25, 0.14],
    [-0.55, 0.3, 0.1],
    [0.3, 0.42, 0.1],
  ];
  const ck = (x, cut) =>
    x.img
      ? `<img class="ckImg" src="${x.img}" alt="" loading="lazy">`
      : `<svg viewBox="0 0 100 100" aria-hidden="true"><circle cx="50" cy="51" r="42" fill="${x.d}" stroke="#6B3C2F" stroke-width="3.5"/>${chips.map(([a, b, r]) => `<ellipse cx="${50 + a * 40}" cy="${51 + b * 40}" rx="${r * 40}" ry="${r * 36}" fill="${x.k}"/>`).join('')}${cut && x.f ? `<path d="M50 9 A42 42 0 0 1 50 93Z" fill="${x.f}" stroke="#6B3C2F" stroke-width="3"/><path d="M50 9 A42 42 0 0 1 50 93" fill="none" stroke="${x.d}" stroke-width="9"/>` : ''}</svg>`;
  const drawKey = () => {
    $('#key').innerHTML =
      `<button type="button" data-k="all" aria-pressed="${!filt}"><i style="background:linear-gradient(135deg,#E7A35A 33%,#5A3153 33% 66%,#B94A48 66%)"></i>${__('الكل')}</button>` +
      Object.entries(KEY)
        .map(
          ([k, [n, p, c]]) =>
            `<button type="button" data-k="${k}" aria-pressed="${filt === k}"><i style="background:${c}"></i>${n}${p ? ` <small>${p}</small>` : ''}</button>`,
        )
        .join('');
  };
  $('#key').onclick = (e) => {
    const b = e.target.closest('[data-k]');
    if (!b) return;
    filt = b.dataset.k === 'all' ? null : b.dataset.k;
    drawKey();
    drawSlides();
  };
  const drawSlides = () => {
    $('#slides').innerHTML = P.filter((x) => !filt || x.c === filt)
      .map(
        (x) =>
          `<button class="slide" type="button" data-s="${x.id}" aria-label="${x.n}${__('، افتحها تحت المجهر')}">${inBox(x.id) ? `<span class="inBox">${__('في البوكس')} ×${ar(inBox(x.id))}</span>` : ''}<span class="glassS"><span class="lbl" style="background:${KEY[x.c][2]}">${code(x)}<i>NEURO</i></span><span class="cov">${ck(x)}</span></span><span class="nm"><b>${x.n}</b><span>${priceTxt(x)}</span></span><span class="ln">${x.l}</span></button>`,
      )
      .join('');
  };
  $('#slides').onclick = (e) => {
    const b = e.target.closest('[data-s]');
    if (b) openScope(b.dataset.s);
  };
  // microscope
  let cur = null,
    q = 1,
    mg = 40,
    last = null,
    sz = null,
    picked = new Set(), // add-ons chosen for a cake
    words = ''; // what to write on it
  const ZM = { 10: 0.42, 40: 1, 100: 2.7 };
  const openScope = (id) => {
    cur = P.find((y) => y.id === id);
    sz = defaultSize(cur);
    picked = new Set();
    words = '';
    q = 1;
    mg = 40;
    last = document.activeElement;
    drawScope();
    $('#scope').classList.add('on');
    $('#scope .x').focus();
  };
  const withExtras = (x) => x.c === 'cake' && X.length;
  const unitPrice = () =>
    (cur.sizes ? sizeOf(cur, sz).p : cur.p) + [...picked].reduce((a, id) => a + (X.find((e) => e.id === id)?.p || 0), 0);
  const drawScope = () => {
    const x = cur,
      up = unitPrice();
    $('#scopeCard').innerHTML = `<button class="x" type="button" aria-label="${__('إغلاق')}">✕</button>
 <div class="lensW"><div class="lens"><div class="zm" id="zm" style="--z:${ZM[mg]};--zo:${mg === 100 && !x.img ? '68% 50%' : '50% 50%'}">${ck(x, mg === 100)}</div><span class="scaleBar"><i style="width:${mg === 10 ? 18 : mg === 40 ? 42 : 80}%"></i><b>${mg === 10 ? '1 cm' : mg === 40 ? '2 mm' : '500 µm'}</b></span></div><div class="mag" role="group" aria-label="${__('التكبير')}">${[10, 40, 100].map((m) => `<button type="button" data-m="${m}" aria-pressed="${m === mg}">×${m}</button>`).join('')}</div><p class="small" style="text-align:center;margin:8px 0 0">${mg === 100 ? '×100: ' + __('القوام من قريب') : mg === 10 ? '×10: ' + __('الحبة كاملة') : '×40: ' + __('التفاصيل')}</p></div>
 <div><span class="hudS">${code(x)} · SPECIMEN · ×${mg}</span><h3 id="sT">${x.n}</h3><p class="hand" style="font-size:16px;color:var(--brown);margin:4px 0 0">${x.l}</p>
 <table class="spec"><tr><td>${__('التصنيف')}</td><td>${KEY[x.c][0]}</td></tr>${x.sizes ? '' : `<tr><td>${__('السعر')}</td><td>${ar(x.p)} ${__('ر.س، تشمل التزيين')}</td></tr>`}<tr><td>${__('مسببات الحساسية')}</td><td><a href="#/allergens">${__('شوف صفحة الحساسية')}</a></td></tr></table>
 ${
   x.sizes
     ? `<div class="sz" role="group" aria-label="${__('الحجم')}">${x.sizes
         .map(
           (s) =>
             `<button type="button" data-sz="${esc(s.k)}" aria-pressed="${s.k === sz}">${esc(s.n)} <small>${ar(s.p)} ${__('ر.س')}</small></button>`,
         )
         .join('')}</div>`
     : ''
 }
 ${
   withExtras(x)
     ? `<p class="exT">${__('الإضافات')}</p><div class="sz ex" role="group" aria-label="${__('الإضافات')}">${X.map(
         (e) =>
           `<button type="button" data-ex="${esc(e.id)}" aria-pressed="${picked.has(e.id)}">${esc(e.n)} <small>+${ar(e.p)} ${__('ر.س')}</small></button>`,
       ).join('')}</div>${X.filter((e) => e.txt)
         .map(
           (e) =>
             `<label class="exTxt" data-for="${esc(e.id)}" ${picked.has(e.id) ? '' : 'hidden'}><span>${__('وش نكتب على الكيكة؟')}</span><input type="text" id="exW" maxlength="${TXT_MAX}" value="${esc(words)}" placeholder="${__('مثلاً: Happy Birthday')}" autocomplete="off"><small><b id="exN">${ar(words.length)}</b>/${ar(TXT_MAX)}</small></label>`,
         )
         .join('')}`
     : ''
 }
 <div class="row"><div class="qty"><button type="button" id="qm" aria-label="${__('أقل')}">−</button><span id="qv">${ar(q)}</span><button type="button" id="qp" aria-label="${__('أكثر')}">+</button></div><b style="font-size:22px" id="qt">${ar(up * q)} ${__('ر.س')}</b></div>
 <button class="btn" type="button" id="addS" style="width:100%;margin-top:12px">${__('حطها في البوكس')}</button></div>`;
  };
  const closeScope = () => {
    $('#scope').classList.remove('on');
    last && last.focus();
  };
  $('#scope').onclick = (e) => {
    if (e.target.id === 'scope' || e.target.closest('.x')) return closeScope();
    const b = e.target.closest('button');
    if (!b) return;
    if (b.dataset.m) {
      const from = ZM[mg];
      mg = +b.dataset.m;
      drawScope();
      const z = $('#zm');
      z.animate(
        [
          { transform: `scale(${from})`, filter: 'blur(6px)' },
          { transform: `scale(${ZM[mg]})`, filter: 'blur(0)' },
        ],
        { duration: 650, easing: 'cubic-bezier(.2,.8,.2,1)' },
      );
      return;
    }
    if (b.dataset.sz) {
      sz = b.dataset.sz;
      drawScope();
      return;
    }
    if (b.dataset.ex) {
      picked.has(b.dataset.ex) ? picked.delete(b.dataset.ex) : picked.add(b.dataset.ex);
      b.setAttribute('aria-pressed', picked.has(b.dataset.ex));
      const box = $(`.exTxt[data-for="${b.dataset.ex}"]`);
      if (box) {
        box.hidden = !picked.has(b.dataset.ex);
        if (!box.hidden) $('#exW').focus();
      }
      $('#qt').textContent = ar(unitPrice() * q) + (' ' + __('ر.س'));
      return;
    }
    if (b.id === 'qp' || b.id === 'qm') {
      q = Math.max(1, q + (b.id === 'qp' ? 1 : -1));
      $('#qv').textContent = ar(q);
      $('#qt').textContent = ar(unitPrice() * q) + (' ' + __('ر.س'));
      return;
    }
    if (b.id === 'addS') {
      const wants = X.find((e) => e.txt && picked.has(e.id));
      if (wants && !words.trim()) {
        toast(__('اكتب الكلام اللي تبيه على الكيكة'));
        $('#exW').focus();
        return;
      }
      // the cake and its add-ons go in as one line
      const base = (cur.sizes ? cur.id + '~' + sz : cur.id) + [...picked].sort().map((id) => '+' + id).join('');
      let key = base;
      if (wants) {
        const w = words.trim();
        for (let n = 2; cart[key] && notes[key] !== w; n++) key = base + '#' + n;
        notes[key] = w;
      }
      add(key, q);
      closeScope();
    }
  };

  $('#scope').addEventListener('input', (e) => {
    if (e.target.id !== 'exW') return;
    words = e.target.value.slice(0, TXT_MAX);
    $('#exN').textContent = ar(words.length);
  });

  // periodic table of events
  const EL = NC.events;
  // the table reads right-to-left in arabic
  const gc = (c) => (NC.locale === 'ar' ? 9 - c : c);
  // empty cells around the notch (cols 3-6, rows 1-3) invite new events
  const ghosts = [];
  for (let r = 1; r <= 4; r++)
    for (let c = 1; c <= 8; c++) {
      if (r <= 3 && c > 2 && c < 7) continue;
      if (!EL.some((e) => e.pos[0] === c && e.pos[1] === r)) ghosts.push([c, r]);
    }
  let selEl = EL[0];
  const cellEl = (e) =>
    `<button class="cell ${e.g} ${e === selEl ? 'on' : ''}" type="button" data-z="${e.z}" style="grid-column:${gc(e.pos[0])};grid-row:${e.pos[1]}" aria-label="${e.n}" title="${e.n}"><span class="z">${e.z}</span><span class="sym">${e.s}</span><span class="nm">${e.n}</span></button>`;
  const notch = () => {
    const e = selEl;
    return `<div class="notch" aria-live="polite"><div class="ph" style="background:${e.img ? '#3B241C' : e.c}">${e.img ? `<img src="${e.img}" alt="${__('من مشاركتنا في')} ${e.n}">` : `<span class="big en">${String(e.z).padStart(2, '0')} · ${e.s}</span><span class="sym">${e.s}</span>`}</div><div class="inf"><span class="k">ELEMENT ${String(e.z).padStart(2, '0')}</span><h3>${e.n}</h3><table>${e.host && e.host !== e.n ? `<tr><td>${__('الجهة')}</td><td>${e.host}</td></tr>` : ''}${e.place ? `<tr><td>${__('المكان')}</td><td>${e.place}</td></tr>` : ''}${e.served ? `<tr><td>${__('وش قدّمنا')}</td><td>${e.served}</td></tr>` : ''}</table></div></div>`;
  };
  const drawPT = () => {
    $('#pt').innerHTML =
      EL.map(cellEl).join('') +
      notch() +
      ghosts
        .map(
          ([c, r], i) =>
            `<a class="cell ghost ${r === 4 && c > 2 && c < 7 ? 'pad' : ''}" href="#sponsor" style="grid-column:${gc(c)};grid-row:${r}" aria-label="${__('عنصر جديد، فعاليتك القادمة')}"><span class="z">${EL.length + i + 1}</span><span class="sym">?</span><span class="nm">${__('فعاليتك؟')}</span></a>`,
        )
        .join('');
  };
  $('#pt').onclick = (e) => {
    const b = e.target.closest('button.cell');
    if (!b) return;
    selEl = EL.find((x) => x.z === +b.dataset.z);
    drawPT();
    if (innerWidth < 820) $('.notch').scrollIntoView({ behavior: RM ? 'auto' : 'smooth', block: 'center' });
  };

  // sponsorship calculator, rules come from the packages in the admin
  const PKS = NC.packages;
  const pkgLine = (p) =>
    `<b>${p.name}</b>: ${__('الكلاسيك')} ${ar(p.classic)} ${__('ر.س')} · ${__('الحشوات')} ${ar(p.filled)} ${__('ر.س')}${p.bonus ? ' · ' + esc(p.bonus) : ''}`;
  const calc = () => {
    const d = Math.max(1, +$('#days').value || 1),
      n = Math.max(0, +$('#perDay').value || 0),
      t = d * n;
    // the arrow points to the result: left in arabic, right in english
    const head = `${ar(d)} × ${ar(n)} = <b>${ar(t)} ${__('كوكيز')}</b> ${document.documentElement.dir === 'ltr' ? '→' : '←'} `;
    const hit = PKS.find((p) => t >= p.min && t <= p.max);
    let r;
    if (!PKS.length || t < PKS[0].min) r = __('أقل من الحد الأدنى، يُحتسب كطلب عادي بأسعار المتجر.');
    else if (hit) r = pkgLine(hit);
    else if (t > Math.max(...PKS.map((p) => p.max))) r = __('أكبر من الباقات، تواصلوا معنا لعرض سعر خاص.');
    else r = __('بين الباقتين، نحددها معكم في عرض السعر.');
    $('#calcRes').innerHTML =
      head +
      r +
      '<br><span class="small">' +
      __('التوصيل يُحسب منفصل، والعربون :p٪ لتأكيد الطلب.').replace(':p', ar(NC.settings.deposit)) +
      '</span>';
  };
  if ($('#days')) {
    $('#days').oninput = calc;
    $('#perDay').oninput = calc;
    calc();
  }

  // package details, terms and the quote form
  const PK = {
    t: `<span class="small en">TERMS &amp; CONDITIONS</span><h3 id="mdlT">${__('الشروط والأحكام')}</h3>${NC.terms
      .map(
        ([h, t], i) =>
          `<details ${i ? '' : 'open'}><summary><span class="n">${ar(i + 1)}</span>${esc(h)}</summary><p>${esc(t)}</p></details>`,
      )
      .join('')}`,
  };
  PKS.forEach((p) => {
    const row = (label, value) => (value ? `<dt>${label}</dt><dd>${esc(value)}</dd>` : '');
    PK[p.id] =
      `<span class="small en">${esc(p.eyebrow)}</span><h3 id="mdlT">${esc(p.name)} · ${ar(p.min)}–${ar(p.max)} ${__('كوكيز')}</h3><dl>
      <dt>${__('الأسعار')}</dt><dd>${__('الكوكيز الكلاسيك')} ${ar(p.classic)} ${__('ر.س')} · ${__('الكوكيز بالحشوات')} ${ar(p.filled)} ${__('ر.س')}</dd>
      ${row(__('تنوّع النكهات'), p.flavors)}${row(__('طريقة التقديم'), p.serving)}${row(__('ميزة إضافية'), p.bonus)}
      ${p.requirements.length ? `<dt>${__('متطلبات الرعاية')}</dt><dd><ul>${p.requirements.map((r) => `<li>${esc(r)}</li>`).join('')}</ul></dd>` : ''}</dl>`;
  });
  let mLast = null;
  const quoteForm = () => {
    const d = Math.max(1, +$('#days').value || 1),
      n = Math.max(10, +$('#perDay').value || 100),
      today = new Date().toISOString().slice(0, 10);
    return `<span class="small en">QUOTE REQUEST</span><h3 id="mdlT">${__('اطلب عرض سعر')}</h3><p class="small" style="margin:4px 0 0">${__('عبّوا البيانات ونتواصل معكم بعرض سعر يناسب فعاليتكم.')}</p>
 <form class="qf" id="qForm" novalidate>
  <label class="fld"><span>${__('اسم الجهة أو الفعالية')}</span><input name="organization" required maxlength="120"></label>
  <div class="two"><label class="fld"><span>${__('اسم المسؤول')}</span><input name="contact_name" autocomplete="name" required maxlength="80"></label>
  <label class="fld"><span>${__('رقم الجوال')}</span><input name="phone" type="tel" dir="ltr" inputmode="tel" placeholder="05xxxxxxxx" required></label></div>
  <div class="two"><label class="fld"><span>${__('تاريخ الفعالية')}</span><input name="event_date" type="date" min="${today}" required></label>
  <label class="fld"><span>${__('عدد الأيام')}</span><input name="days" type="number" min="1" max="7" value="${d}" required></label></div>
  <label class="fld"><span>${__('حبة يومياً')}</span><input name="per_day" type="number" min="10" step="10" value="${n}" required></label>
  <label class="fld"><span>${__('ملاحظات (اختياري)')}</span><textarea name="notes" rows="2" maxlength="500"></textarea></label>
  <button class="btn" type="submit" data-busy="${__('جاري الإرسال…')}">${__('أرسل الطلب')}</button>
 </form>`;
  };
  PK.q = '';
  const openM = (k) => {
    mLast = document.activeElement;
    const body = k === 'q' ? quoteForm() : PK[k];
    $('#mdlC').innerHTML =
      `<button class="x" type="button" aria-label="${__('إغلاق')}">✕</button>${body}${k === 'q' ? '' : `<div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:18px"><button class="btn" type="button" data-pkg="q">${__('اطلب عرض سعر')}</button>${k !== 't' ? '<button class="btn alt" type="button" data-pkg="t">' + __('الشروط والأحكام') + '</button>' : ''}</div>`}`;
    $('#mdl').classList.add('on');
    $('#mdlC .x').focus();
  };
  document.addEventListener('submit', async (e) => {
    if (e.target.id !== 'qForm') return;
    e.preventDefault();
    const f = e.target,
      btn = f.querySelector('[type=submit]');
    f.querySelectorAll('.fld').forEach((x) => x.classList.remove('err'));
    busy(btn);
    try {
      const r = await fetch(NC.routes.sponsor, {
        method: 'POST',
        body: new FormData(f),
        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': NC.csrf },
      });
      const d = await r.json();
      if (!r.ok) {
        const errs = d.errors || {};
        Object.keys(errs).forEach((k) => {
          const i = f.querySelector(`[name="${k}"]`);
          i && i.closest('.fld').classList.add('err');
        });
        toast(errs[Object.keys(errs)[0]]?.[0] || d.message);
        return;
      }
      $('#mdlC').innerHTML =
        `<button class="x" type="button" aria-label="${__('إغلاق')}">✕</button><div style="text-align:center;padding:10px 0"><img src="/images/brand/m-cheer.png" alt="" width="130"><h3 id="mdlT">${d.message}</h3><p class="small">${__('رقمكم وصلنا، والرد يكون على الجوال أو الواتساب.')}</p></div>`;
    } catch (err) {
      toast(__('صار خطأ في الاتصال، جربي مرة ثانية'));
    } finally {
      busy(btn, false);
    }
  });
  const closeM = () => {
    $('#mdl').classList.remove('on');
    mLast && mLast.focus();
  };
  document.addEventListener('click', (e) => {
    const b = e.target.closest('[data-pkg]');
    if (b) {
      openM(b.dataset.pkg);
      return;
    }
  });
  $('#mdl').addEventListener('click', (e) => {
    if (e.target.id === 'mdl' || e.target.closest('.x')) closeM();
  });
  addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeM();
  });
  // cart
  const total = () => Object.entries(cart).reduce((a, [k, v]) => a + byId(k).p * v, 0);
  const bag = () => {
    save();
    const n = Object.values(cart).reduce((a, v) => a + v, 0);
    $('#cnt').textContent = n;
    const b = $('#cartBtn');
    b.classList.remove('bump');
    void b.offsetWidth;
    b.classList.add('bump');
    drawSlides();
    lines();
  };
  const add = (id, n, quiet) => {
    cart[id] = (cart[id] || 0) + n;
    bag();
    if (!quiet) toast(byId(id).n + (' ' + __('انحطت في البوكس')));
  };
  // add-ons listed under their cake
  const subs = (x, k) =>
    x.ex
      ? `<div class="small">${ar(x.bp)} ${__('ر.س')}</div><ul class="subs">${x.ex
          .map((e) => `<li>+ ${esc(e.n)}${e.txt && notes[k] ? ` <span class="note">«${esc(notes[k])}»</span>` : ''} <small>${ar(e.p)} ${__('ر.س')}</small></li>`)
          .join('')}</ul>`
      : notes[k]
        ? `<div class="small note">«${esc(notes[k])}»</div>`
        : '';
  const lines = () => {
    const ks = Object.keys(cart);
    $('#lines').innerHTML = ks.length
      ? ks
          .map((k) => {
            const x = byId(k);
            return `<div class="li">${x.img || x.d ? ck(x) : '<span style="text-align:center">✦</span>'}<div><b>${x.n}</b>${subs(x, k)}<div class="small">${ar(cart[k])} × ${ar(x.p)} ${__('ر.س')}</div></div><div class="qty"><button type="button" data-dec="${k}" aria-label="${__('أقل')}">−</button><span>${ar(cart[k])}</span><button type="button" data-inc="${k}" aria-label="${__('أكثر')}">+</button></div></div>`;
          })
          .join('')
      : `<div style="text-align:center;padding:20px 0"><img src="/images/brand/m-wave.png" alt="" width="120"><p class="hand" style="font-size:18px;margin:6px 0">${__('البوكس فاضي… الشرائح تنتظرك.')}</p></div>`;
    $('#sum').textContent = ar(total()) + (' ' + __('ر.س'));
  };
  $('#lines').onclick = (e) => {
    const b = e.target.closest('button');
    if (!b) return;
    const d = b.dataset;
    if (d.inc) {
      cart[d.inc]++;
      bag();
    }
    if (d.dec) {
      cart[d.dec]--;
      if (cart[d.dec] <= 0) delete cart[d.dec];
      bag();
    }
  };
  const openD = (o) => {
    $('#drawer').classList.toggle('on', o);
    $('#scrim').classList.toggle('on', o);
    if (o) $('#closeD').focus();
  };
  $('#cartBtn').onclick = () => openD(true);
  $('#closeD').onclick = () => openD(false);
  $('#scrim').onclick = () => openD(false);
  $('#checkout').onclick = () => {
    if (!Object.keys(cart).length) {
      toast(__('البوكس فاضي… اختار عيّنة أول'));
      return;
    }
    if (!NC.settings.accepting) {
      toast(__('استقبال الطلبات متوقف مؤقتاً، تابعونا لمعرفة موعد الفتح'));
      return;
    }
    openD(false);
    if (!NC.user || !NC.user.verified) {
      location.href = NC.routes.checkout;
      return;
    }
    location.hash = '#/checkout';
  };
  addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeScope();
      openD(false);
    }
  });

  // checkout steps
  let step = 0;
  const me = NC.user || { addresses: [] };
  const firstAddr = me.addresses.find((a) => a.is_default) || me.addresses[0] || {};
  const info = {
    date: '',
    name: me.name || '',
    tel: me.phone || '',
    hood: firstAddr.district || '',
    addr: firstAddr.address || '',
    note: '',
    pay: 'transfer',
    save: false,
  };
  let ordNo = '';
  let ordUrl = '';
  const noticeText = () => {
    const n = NC.settings.noticeDays;
    const span = n === 1 ? __('يوم واحد') : n === 2 ? __('يومين') : `${ar(n)} ${__('أيام')}`;
    return __('يُرجى الطلب قبل :d على الأقل.').replace(':d', span);
  };
  // orders up to three months ahead
  const maxDate = () => {
    const d = new Date();
    d.setMonth(d.getMonth() + 3);
    return d.toISOString().slice(0, 10);
  };
  const minDate = () => {
    const d = new Date();
    d.setDate(d.getDate() + NC.settings.noticeDays);
    return d.toISOString().slice(0, 10);
  };
  const sumHTML = () => {
    const ks = Object.keys(cart);
    return `<h3>${__('ملخص الطلب')}</h3>${ks
      .map((k) => {
        const x = byId(k);
        return `<div class="sumL">${x.img || x.d ? ck(x) : '<span style="width:42px;text-align:center">✦</span>'}<div><b>${x.n}</b>${subs(x, k)}<div class="small">${ar(cart[k])} × ${ar(x.p)} ${__('ر.س')}</div></div><b>${ar(cart[k] * x.p)}</b></div>`;
      })
      .join(
        '',
      )}<div class="tot" style="margin-top:10px"><span>${__('المجموع')}</span><span>${ar(total())} ${__('ر.س')}</span></div><p class="small" style="margin:6px 0 0">+ ${__('رسوم التوصيل حسب الحي')}</p>`;
  };
  let sentItems = '';
  const waMsg = () => {
    const items = sentItems;
    return encodeURIComponent(
      `${__('طلب جديد من موقع نيروكوكي')} (${ordNo})\n1. ${__('تاريخ الحجز')}: ${info.date}\n2. ${__('الاسم')}: ${info.name}\n3. ${__('الجوال')}: ${info.tel}\n4. ${__('الاختيارات')}: ${items}\n5. ${__('موقع التوصيل')}: ${info.hood} - ${info.addr}${info.note ? '\n' + __('ملاحظات') + ': ' + info.note : ''}`,
    );
  };
  const renderCO = () => {
    const st = $$('#stepper span');
    st.forEach((e, i) => {
      e.classList.toggle('on', i === step);
      e.classList.toggle('done', i < step);
    });
    $('#coSum').innerHTML = sumHTML();
    $('#coSum').style.display = step === 3 ? 'none' : '';
    document.querySelector('#pg-checkout .co').classList.toggle('solo', step === 3);
    const M = $('#coMain');
    if (step === 0) {
      M.innerHTML = `<div class="card"><h3>${__('بوكسك')}</h3><div id="coLines">${
        Object.keys(cart)
          .map((k) => {
            const x = byId(k);
            return `<div class="li">${x.img || x.d ? ck(x) : '<span style="text-align:center">✦</span>'}<div><b>${x.n}</b>${x.ex ? subs(x, k) : `<div class="small">${ar(x.p)} ${__('ر.س للحبة')}</div>`}</div><div class="qty"><button type="button" data-cdec="${k}" aria-label="${__('أقل')}">−</button><span>${ar(cart[k])}</span><button type="button" data-cinc="${k}" aria-label="${__('أكثر')}">+</button></div></div>`;
          })
          .join('') || '<p>' + __('البوكس فاضي.') + '</p>'
      }</div></div><div class="navBtns"><a class="btn alt" href="#shop">${__('أضف عيّنات')}</a><button class="btn" type="button" data-go="1" ${Object.keys(cart).length ? '' : 'disabled'}>${__('التالي: بيانات الطلب')}</button></div>`;
    }
    if (step === 1) {
      M.innerHTML = `<div class="card"><h3>${__('بيانات الطلب')}</h3>
  <label class="fld"><span>${__('١ · تاريخ الحجز')}</span><input type="date" id="fDate" min="${minDate()}" max="${maxDate()}" value="${info.date}"><small>${noticeText()}</small></label>
  <label class="fld"><span>${__('٢ · الاسم')}</span><input id="fName" autocomplete="name" value="${esc(info.name)}"></label>
  <label class="fld"><span>${__('٣ · رقم الجوال')}</span><input id="fTel" type="tel" dir="ltr" inputmode="tel" autocomplete="tel" placeholder="05xxxxxxxx" value="${esc(info.tel)}"></label>
  ${
    me.addresses.length
      ? `<div class="fld"><span>${__('عناوينك المحفوظة')}</span><div class="coAddr">${me.addresses
          .map(
            (a) =>
              `<button type="button" data-addr="${a.id}" class="${a.district === info.hood && a.address === info.addr ? 'on' : ''}">${esc(a.label)}<small>${esc(a.district)}</small></button>`,
          )
          .join('')}</div></div>`
      : ''
  }
  <label class="fld"><span>${__('٥ · موقع التوصيل: الحي (داخل جدة)')}</span><input id="fHood" autocomplete="address-level3" value="${esc(info.hood)}"></label>
  <label class="fld"><span>${__('العنوان أو رابط الموقع')}</span><input id="fAddr" autocomplete="street-address" value="${esc(info.addr)}"></label>
  <label class="acCheck" style="margin-top:12px"><input type="checkbox" id="fSave" ${info.save ? 'checked' : ''}> ${__('احفظ العنوان في حسابي')}</label>
  <label class="fld"><span>${__('ملاحظات (اختياري)')}</span><textarea id="fNote" rows="2">${esc(info.note)}</textarea></label>
  <p class="small" style="margin:12px 0 0">${esc(NC.settings.deliveryNote)}</p></div>
  <div class="navBtns"><button class="btn alt" type="button" data-go="0">${__('رجوع')}</button><button class="btn" type="button" data-go="2">${__('التالي: الدفع')}</button></div>`;
    }
    if (step === 2) {
      M.innerHTML = `<div class="card"><h3>${__('طريقة الدفع')}</h3><div class="pm">
  <label><input type="radio" name="pm" value="transfer" checked><div><b>${__('تحويل بنكي')}</b><small>${__('حوّلي المبلغ على حساب نيروكوكي وارفعي الإيصال تحت. يتم اعتماد الطلب بعد التأكد من التحويل.')}</small></div></label>
  <label class="dis"><input type="radio" name="pm" value="online" disabled><div><b>${__('مدى · Apple Pay · بطاقة')}</b><small>${__('قريباً')}</small></div></label></div>
  <div class="bankBox"><b>${__('حساب التحويل')}</b>${
    NC.settings.bank.iban
      ? `<span>${esc(NC.settings.bank.name)} · ${esc(NC.settings.bank.holder)}</span><span dir="ltr" class="iban">${esc(NC.settings.bank.iban)}</span>`
      : `<span>${__('بيانات حساب نيروكوكي البنكي تظهر هنا في الموقع الفعلي')}</span>`
  }</div>
  <label class="fld"><span>${__('إيصال التحويل')} *</span><input id="fRcpt" type="file" accept="image/*,application/pdf"><small>${__('صورة أو PDF للإيصال، لازم قبل إرسال الطلب.')}</small></label></div>
  <div class="navBtns"><button class="btn alt" type="button" data-go="1">${__('رجوع')}</button><button class="btn" type="button" data-go="3">${__('أرسل الطلب')}</button></div>`;
    }
    if (step === 3) {
      const dd = (info.date || '').split('-').reverse().join('/');
      M.innerHTML = `<div class="card done"><div class="dance"><span class="hrt" style="--x:-70px;--d:0s">♥</span><span class="hrt" style="--x:60px;--d:.7s">♥</span><span class="hrt" style="--x:-20px;--d:1.4s">♥</span><span class="hrt" style="--x:85px;--d:2s">♥</span><img src="/images/brand/m-cheer.png" alt="${__('نيروكوكي يرقص من الفرحة')}"></div>
  <h2 style="font-size:30px">${__('وصلنا طلبك! 🎉')}</h2>
  <p style="margin:6px 0 4px">${__('بنراجع طلبك ونتواصل معك قريب لتأكيد التفاصيل.')}</p>
  <div class="ordMeta"><div><small>${__('رقم الطلب')}</small><b class="ordNo">${ordNo}</b></div><div><small>${__('تاريخ التوصيل المطلوب')}</small><b>${dd}</b></div></div>
  <p class="small">${__('انحفظ طلبك عندنا، وتقدر ترسل لنا رقم الطلب على واتساب عشان نأكده أسرع.')}</p>
  <div class="navBtns" style="justify-content:center"><a class="btn" href="https://wa.me/${NC.settings.wa}?text=${waMsg()}" target="_blank" rel="noopener">${__('أرسل الطلب على واتساب')}</a><a class="btn alt" href="${ordUrl}">${__('تتبع طلبك')}</a><a class="btn alt" href="#top" id="newOrder">${__('رجوع للمتجر')}</a></div></div>`;
      $('#newOrder').onclick = () => {
        step = 0;
      };
    }
  };
  window.NC_checkout = () => {
    if (step === 3) step = 0;
    renderCO();
  };
  document.addEventListener('click', (e) => {
    if (!e.target.closest('#pg-checkout')) return;
    const b = e.target.closest('button');
    if (!b) return;
    const d = b.dataset;
    if (d.addr) {
      const a = me.addresses.find((x) => x.id == d.addr);
      $('#fHood').value = info.hood = a.district;
      $('#fAddr').value = info.addr = a.address;
      $$('.coAddr button').forEach((x) => x.classList.toggle('on', x === b));
      return;
    }
    if (d.cinc) {
      cart[d.cinc]++;
      bag();
      renderCO();
      return;
    }
    if (d.cdec) {
      cart[d.cdec]--;
      if (cart[d.cdec] <= 0) delete cart[d.cdec];
      bag();
      renderCO();
      return;
    }
    if (d.go) {
      const to = +d.go;
      if (step === 1 && to === 2) {
        info.date = $('#fDate').value;
        info.name = $('#fName').value.trim();
        info.tel = $('#fTel').value.trim();
        info.hood = $('#fHood').value.trim();
        info.addr = $('#fAddr').value.trim();
        info.note = $('#fNote').value.trim();
        info.save = $('#fSave').checked;
        const bad = [];
        if (!info.date || info.date < minDate() || info.date > maxDate()) bad.push('#fDate');
        if (!info.name) bad.push('#fName');
        if (!/^05\d{8}$/.test(info.tel)) bad.push('#fTel');
        if (!info.hood) bad.push('#fHood');
        if (!info.addr) bad.push('#fAddr');
        $$('#coMain .fld').forEach((f) => f.classList.remove('err'));
        bad.forEach((id) => $(id).closest('.fld').classList.add('err'));
        if (bad.length) {
          toast(__('كمّل البيانات المطلوبة'));
          $(bad[0]).focus();
          return;
        }
      }
      if (step === 1 && to === 0) {
        info.date = $('#fDate').value;
        info.name = $('#fName').value;
        info.tel = $('#fTel').value;
        info.hood = $('#fHood').value;
        info.addr = $('#fAddr').value;
        info.note = $('#fNote').value;
      }
      if (step === 2 && to === 3) {
        const f = $('#fRcpt');
        f.closest('.fld').classList.remove('err');
        if (!f.files.length) {
          f.closest('.fld').classList.add('err');
          toast(__('ارفعي إيصال التحويل أول'));
          return;
        }
        sendOrder(f.files[0], b);
        return;
      }
      step = to;
      renderCO();
      $('#pg-checkout').scrollTop = 0;
    }
  });
  const sendOrder = async (file, btn) => {
    const fd = new FormData();
    fd.append('delivery_date', info.date);
    fd.append('name', info.name);
    fd.append('phone', info.tel);
    fd.append('district', info.hood);
    fd.append('address', info.addr);
    fd.append('notes', info.note);
    fd.append('save_address', info.save ? 1 : 0);
    let g = 0;
    const items = Object.entries(cart).flatMap(([k, v]) => {
      const x = byId(k);
      if (!x.ex) return [{ key: k, qty: v, ...(notes[k] ? { note: notes[k] } : {}) }];
      g++;
      return [
        { key: k.split('#')[0].split('+')[0], qty: v, g },
        ...x.ex.map((e) => ({ key: e.id, qty: v, g, ...(e.txt && notes[k] ? { note: notes[k] } : {}) })),
      ];
    });
    fd.append('items', JSON.stringify(items));
    btn.dataset.busy = __('جاري إرسال الطلب…');
    busy(btn);
    fd.append('receipt', await shrinkImage(file));
    try {
      const r = await fetch(NC.routes.order, {
        method: 'POST',
        body: fd,
        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': NC.csrf },
      });
      const d = await r.json();
      if (!r.ok) {
        const m = d.errors ? Object.values(d.errors)[0][0] : d.message;
        toast(m || __('صار خطأ، جربي مرة ثانية'));
        return;
      }
      ordNo = d.code;
      ordUrl = d.url;
      sentItems = Object.keys(cart)
        .map((k) => {
          const x = byId(k);
          return `${x.n}${x.ex ? ' (' + x.ex.map((e) => e.n + (e.txt && notes[k] ? ' «' + notes[k] + '»' : '')).join(' + ') + ')' : ''} × ${cart[k]}`;
        })
        .join(__('،') + ' ');
      for (const k in cart) delete cart[k];
      bag();
      step = 3;
      renderCO();
      $('#pg-checkout').scrollTop = 0;
    } catch (e) {
      toast(__('صار خطأ في الاتصال، جربي مرة ثانية'));
    } finally {
      busy(btn, false);
    }
  };
  addEventListener('hashchange', () => {
    closeScope();
    openD(false);
    $('#mdl') && $('#mdl').classList.remove('on');
  });
  drawKey();
  drawSlides();
  drawPT();
  lines();
  $('#cnt').textContent = Object.values(cart).reduce((a, v) => a + v, 0);
}

{
  const $ = (s) => document.querySelector(s);
  // hash routing for the checkout and policy pages
  const route = () => {
    const h = location.hash;
    const m = h.match(/^#\/(checkout|delivery|ordering|allergens|accounts)$/);
    if (m && m[1] === 'checkout' && !(NC.user && NC.user.verified)) {
      location.href = NC.routes.checkout;
      return;
    }
    document.querySelectorAll('.page').forEach((p) => p.classList.toggle('on', !!m && p.id === 'pg-' + m[1]));
    document.body.style.overflow = m ? 'hidden' : '';
    if (m) {
      const p = $('#pg-' + m[1]);
      p.scrollTop = 0;
      if (m[1] === 'checkout') window.NC_checkout && window.NC_checkout();
      setTimeout(() => p.querySelector('h1,b,a')?.focus?.(), 50);
    }
  };
  addEventListener('hashchange', route);
  route();
}

(function () {
  var h = document.querySelector('.hero'),
    g = h && h.querySelector('.glow');
  if (!h || !matchMedia('(hover:hover)').matches) return;
  var cols = ['#E7A35A', '#A9CCB4', '#5A3153', '#FFCEA2', '#B94A48', '#844F3F'],
    last = 0,
    lx = 0,
    ly = 0,
    raf = 0,
    tx = 0,
    ty = 0;
  h.addEventListener('pointerenter', function () {
    h.classList.add('lit');
  });
  h.addEventListener('pointerleave', function () {
    h.classList.remove('lit');
  });
  h.addEventListener('pointermove', function (e) {
    var r = h.getBoundingClientRect();
    tx = e.clientX - r.left;
    ty = e.clientY - r.top;
    if (!raf)
      raf = requestAnimationFrame(function () {
        g.style.transform = 'translate(' + tx + 'px,' + ty + 'px)';
        raf = 0;
      });
    var now = performance.now(),
      d = Math.hypot(tx - lx, ty - ly);
    if (now - last < 45 || d < 22) return;
    last = now;
    lx = tx;
    ly = ty;
    var el = document.createElement('i');
    el.className = 'spk' + (Math.random() < 0.5 ? ' r' : '');
    el.style.left = tx + 'px';
    el.style.top = ty + 'px';
    el.style.background = cols[(Math.random() * cols.length) | 0];
    el.style.setProperty('--dx', Math.random() * 40 - 20 + 'px');
    el.style.setProperty('--dy', 18 + Math.random() * 34 + 'px');
    h.appendChild(el);
    setTimeout(function () {
      el.remove();
    }, 1050);
  });
})();

(function () {
  var t = document.getElementById('toTop'),
    up = function (e) {
      if (e) e.preventDefault();
      if (location.hash && location.hash !== '#top')
        history.replaceState(null, '', location.pathname + location.search);
      window.scrollTo({ top: 0, behavior: 'smooth' });
    };
  t.onclick = function () {
    up();
  };
  document.getElementById('homeLogo').onclick = up;
  var on = false;
  addEventListener(
    'scroll',
    function () {
      var s = scrollY > window.innerHeight * 0.8;
      if (s !== on) {
        on = s;
        t.classList.toggle('show', s);
      }
    },
    { passive: true },
  );
})();

// lab intro: the scientist's routine
(function () {
  var svg = document.getElementById('bake');
  if (!svg || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var q = function (id) {
      return document.getElementById(id);
    },
    _b1 = q('sBody'),
    _b2 = q('sBodyArm'),
    body = {
      animate: function (k, o) {
        _b2.animate(k, o);
        return _b1.animate(k, o);
      },
      getAnimations: function () {
        return _b1.getAnimations().concat(_b2.getAnimations());
      },
    },
    arm = q('sArm'),
    jar = q('hJar'),
    ck = q('sCk'),
    spoon = q('vSpoon'),
    gap = { id: 'g' },
    tGap = { id: 't' },
    hCork = q('hCork'),
    bCork = q('bCork'),
    drops = [].slice.call(q('bStream').children),
    sh2 = q('L-sh2'),
    armCk = q('armCk'),
    armNo = q('armNo'),
    hOpen = q('hOpen'),
    hGrip = q('hGrip'),
    ckFill = q('ckFill');
  var SHELF = -327.5,
    POUR = 100,
    TRAY = 'translate(-148.8px,240.8px) scale(.75,.53)',
    T = [],
    cur = 0;
  function at(t, f) {
    T.push(setTimeout(f, t));
  }
  function op(el, v, d) {
    el.style.transition = d ? 'opacity ' + d + 'ms' : 'none';
    el.style.opacity = v;
  }
  function hand(m) {
    op(q('armCookie'), m === 'cookie' ? 1 : 0);
    op(armCk, m === 'cookie' ? 1 : 0);
    op(armNo, m === 'cookie' ? 0 : 1);
    op(hOpen, m === 'open' ? 1 : 0);
    op(hGrip, m === 'jar' ? 1 : 0);
    op(jar, m === 'jar' ? 1 : 0);
  }
  var curY = 0;
  function lean(x, y, dur) {
    var fx = cur,
      fy = curY;
    cur = x;
    curY = y;
    body.animate(
      [
        { transform: 'translate(' + fx + 'px,' + fy + 'px)' },
        { transform: 'translate(' + x + 'px,' + y + 'px)' },
      ],
      { duration: dur, easing: 'ease-in-out', fill: 'forwards' },
    );
  }
  function armTo(a, b, dur) {
    arm.animate([{ transform: 'rotate(' + a + 'deg)' }, { transform: 'rotate(' + b + 'deg)' }], {
      duration: dur,
      easing: 'ease-in-out',
      fill: 'forwards',
    });
  }
  function walk(to, dur) {
    var from = cur;
    cur = to;
    curY = 0;
    var k = [],
      n = 14,
      far = Math.abs(to - from) > 150;
    for (var i = 0; i <= n; i++) {
      var t = i / n,
        e = t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2,
        x = from + (to - from) * e,
        b = far ? -Math.abs(Math.sin(t * Math.PI * 4)) * 5 : 0,
        r = far ? Math.sin(t * Math.PI * 4) * 0.8 : 0;
      k.push({ transform: 'translate(' + x + 'px,' + b + 'px) rotate(' + r + 'deg)' });
    }
    body.animate(k, { duration: dur, fill: 'forwards' });
  }
  function reach(up) {
    arm.animate(
      [
        { transform: 'rotate(' + (up ? 0 : -25) + 'deg)' },
        { transform: 'rotate(' + (up ? -25 : 0) + 'deg)' },
      ],
      { duration: 450, easing: 'ease-in-out', fill: 'forwards' },
    );
  }
  function puff() {
    q('bPuff').animate(
      [
        { transform: 'translate(905px,530px) scale(.3)', opacity: 0 },
        { transform: 'translate(905px,522px) scale(1)', opacity: 0.9, offset: 0.3 },
        { transform: 'translate(905px,505px) scale(1.4)', opacity: 0 },
      ],
      { duration: 800 },
    );
  }
  var flObj = q('objFlask'),
    ck3 = q('objCk3'),
    _op = op;
  op = function (el, v, d) {
    if (el === gap) {
      _op(flObj, 1 - v, d);
      _op(q('shelfCork'), 1 - v, d);
      return;
    }
    if (el === tGap) {
      _op(ck3, 1 - v, d);
      return;
    }
    _op(el, v, d);
  };
  function stirring(on) {
    spoon.classList.toggle('idle', !on);
    q('vSpoonF').classList.toggle('idle', !on);
  }
  function cycle() {
    T.forEach(clearTimeout);
    T = [];
    [body, arm, jar, ck, bCork].forEach(function (e) {
      e.getAnimations().forEach(function (a) {
        a.cancel();
      });
    });
    cur = 0;
    curY = 0;
    hand('cookie');
    op(ck, 0);
    op(tGap, 1);
    op(gap, 0);
    op(hCork, 1);
    op(bCork, 0);
    stirring(true);
    at(300, function () {
      stirring(false);
      lean(-110, 28, 1300);
      armTo(0, -88, 1300);
    });
    at(1650, function () {
      hand('open');
      op(tGap, 0, 150);
    });
    at(1900, function () {
      armTo(-88, 0, 900);
      lean(-110, 0, 900);
    });
    at(2850, function () {
      walk(SHELF, 1400);
    });
    at(3300, function () {
      reach(true);
    });
    at(3750, function () {
      hand('jar');
      op(gap, 1);
      sh2 &&
        sh2.animate([{ translate: '0 0' }, { translate: '0 -3px' }, { translate: '0 0' }], { duration: 300 });
    });
    at(3950, function () {
      reach(false);
    });
    at(4450, function () {
      walk(POUR, 1800);
    });
    at(6350, function () {
      op(hCork, 0);
      op(bCork, 1);
      bCork.animate(
        [
          { transform: 'translate(868px,297px)' },
          { transform: 'translate(885px,258px) rotate(200deg)', offset: 0.45 },
          { transform: 'translate(985px,572px) rotate(360deg)' },
        ],
        { duration: 800, easing: 'ease-in', fill: 'forwards' },
      );
    });
    at(7000, function () {
      jar.animate([{ transform: 'rotate(0)' }, { transform: 'rotate(115deg)' }], {
        duration: 550,
        easing: 'ease-in-out',
        fill: 'forwards',
      });
    });
    at(7550, function () {
      drops.forEach(function (d, i) {
        d.animate(
          [
            { transform: 'translate(930px,404px)', opacity: 0 },
            { transform: 'translate(930px,408px)', opacity: 1, offset: 0.1 },
            { transform: 'translate(' + (912 + Math.random() * 12) + 'px,528px)', opacity: 1, offset: 0.9 },
            { transform: 'translate(914px,532px)', opacity: 0 },
          ],
          { duration: 520, delay: i * 80, iterations: 3 },
        );
      });
    });
    at(8100, puff);
    at(8800, puff);
    at(9200, function () {
      jar.animate([{ transform: 'rotate(115deg)' }, { transform: 'rotate(0)' }], {
        duration: 500,
        easing: 'ease-in-out',
        fill: 'forwards',
      });
    });
    at(9750, function () {
      bCork.animate(
        [
          { transform: 'translate(985px,572px) rotate(360deg)' },
          { transform: 'translate(930px,296px) rotate(180deg)', offset: 0.6 },
          { transform: 'translate(868px,297px) rotate(0)' },
        ],
        { duration: 650, easing: 'ease-in-out', fill: 'forwards' },
      );
    });
    at(10400, function () {
      op(bCork, 0);
      op(hCork, 1);
      walk(0, 650);
    });
    at(11050, function () {
      stirring(true);
    });
    at(13300, function () {
      stirring(false);
      walk(SHELF, 1700);
    });
    at(15000, function () {
      reach(true);
    });
    at(15450, function () {
      hand('open');
      op(gap, 0);
    });
    at(15650, function () {
      reach(false);
    });
    at(16150, function () {
      walk(0, 1700);
    });
    at(17850, function () {
      lean(-110, 28, 1300);
      armTo(0, -88, 1300);
    });
    at(19200, function () {
      op(tGap, 1, 150);
      hand('cookie');
    });
    at(19450, function () {
      armTo(-88, 0, 1200);
      lean(0, 0, 1200);
    });
    at(20700, function () {
      stirring(true);
    });
    return 22000;
  }
  var timer = null,
    run = function () {
      if (timer) return;
      cycle();
      timer = setInterval(cycle, 22000);
    },
    stop = function () {
      clearInterval(timer);
      timer = null;
      T.forEach(clearTimeout);
      T = [];
    };
  new IntersectionObserver(
    function (e) {
      e[0].isIntersecting ? run() : stop();
    },
    { threshold: 0.2 },
  ).observe(svg);
})();
