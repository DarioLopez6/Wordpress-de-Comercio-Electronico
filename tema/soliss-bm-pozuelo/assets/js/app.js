/* Soliss BM Pozuelo · interacciones de la web (los datos los pinta WordPress en el servidor) */
const S = window.SOLISS || {};
const EN = S.lang === 'en';
const tx = (s) => (S.tx && S.tx[s]) || s;
const _id = (i) => document.getElementById(i);
const _qa = (s) => [...document.querySelectorAll(s)];
const esc = (s) => String(s == null ? '' : s).replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));

function toast(m) {
  const t = _id('ts');
  if (!t) return;
  t.textContent = m;
  t.classList.add('on');
  clearTimeout(toast.t);
  toast.t = setTimeout(() => t.classList.remove('on'), 3200);
}
/* Copia un texto y lo avisa; sin portapapeles moderno (web sin https), con el método antiguo */
function copia(texto, aviso) {
  const ok = () => toast(tx(aviso));
  const viejo = () => {
    const t = document.createElement('textarea');
    t.value = texto;
    t.style.cssText = 'position:fixed;opacity:0';
    document.body.appendChild(t);
    t.select();
    try { if (document.execCommand('copy')) ok(); } catch (e) {}
    t.remove();
  };
  if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(texto).then(ok).catch(viejo);
  else viejo();
}
function th() {
  const r = document.documentElement;
  r.dataset.theme = r.dataset.theme == 'dark' ? 'light' : 'dark';
  try { localStorage.setItem('soliss_theme', r.dataset.theme); } catch (e) {}
}
function menu() {
  const n = _id('nv'), b = _id('bg');
  const on = n.classList.toggle('open');
  b.setAttribute('aria-expanded', on);
  b.textContent = on ? '✕' : '☰';
  document.documentElement.classList.toggle('menu-on', on);
  const tb = document.querySelector('.tb-mas');
  if (tb) tb.setAttribute('aria-expanded', on);
}
/* ---------- Buscador en la cabecera (se abre en el propio menú) ---------- */
function toggleSearch() {
  const f = _id('hs'), q = _id('sq');
  if (!f || !q) return;
  if (!f.classList.contains('open')) {
    f.classList.add('open');
    q.focus();
    return;
  }
  if (q.value.trim()) {
    f.requestSubmit ? f.requestSubmit() : f.submit();
    return;
  }
  f.classList.remove('open');
}
_qa('form[role=search]').forEach((f) => f.addEventListener('submit', (e) => {
  const q = f.querySelector('input[name=s]');
  if (!q || !q.value.trim()) {
    e.preventDefault();
    return;
  }
  f.classList.add('busy');
}));
window.addEventListener('pageshow', () => _qa('form.busy').forEach((f) => f.classList.remove('busy')));
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && _id('hs')) _id('hs').classList.remove('open');
});

/* ---------- Cluber (socios, entradas y asistencia) ---------- */
function cl(k, ctx) {
  const url = (S.cluber || {})[k];
  if (url) {
    window.open(url, '_blank', 'noopener');
    return;
  }
  toast(tx('Estamos preparando este enlace. Escríbenos a %s y te ayudamos.').replace('%s', S.email || ''));
}

/* ---------- Plantilla: filtro por posición y ficha ---------- */
function filtrar(b) {
  _qa('#fl .btn').forEach((x) => (x.className = 'btn sm ' + (x == b ? 'p' : 's')));
  const f = b.dataset.f;
  _qa('#pl .pc').forEach((c) => (c.style.display = f == 'todas' || c.dataset.g == f ? '' : 'none'));
}
const foto2 = (el) => {
  const i = el.querySelector('img.f2[data-src]');
  if (!i) return;
  i.src = i.dataset.src;
  i.removeAttribute('data-src');
};
_qa('.pc.ab').forEach((c) => c.addEventListener('pointerenter', () => foto2(c), { once: true }));
function ficha(el) {
  foto2(el);
  const on = !el.classList.contains('open');
  _qa('.pc.ab.open').forEach((x) => {
    x.classList.remove('open');
    x.setAttribute('aria-expanded', 'false');
  });
  el.classList.toggle('open', on);
  el.setAttribute('aria-expanded', on);
}
/* ---------- Guías de talla ---------- */
function openGuia(id) {
  const d = _id('guia-' + id);
  if (d) d.open = true;
}

/* ---------- Calendario mensual: partidos de la RFEBM y eventos del club ---------- */
const CAL = S.cal || { types: {}, events: [] };
let calM = new Date();
calM.setDate(1);
const calHide = {};
const calOurs = (x) => /pozuelo|soliss|limobel/i.test(x);
const calRival = (e) => (calOurs(e.l) ? e.v : e.l);
const calYMD = (y, m, d) => y + '-' + String(m + 1).padStart(2, '0') + '-' + String(d).padStart(2, '0');
const calCol = (ty) => ((CAL.types[ty] || {}).c) || '#b5121b';
function calLabel(e) {
  return e.t ? e.t : calRival(e);
}
(function () {
  const hoy = new Date();
  const hoyS = calYMD(hoy.getFullYear(), hoy.getMonth(), hoy.getDate());
  const nx = (CAL.events || []).find((e) => e.d >= hoyS);
  if (nx) {
    calM = new Date(+nx.d.slice(0, 4), +nx.d.slice(5, 7) - 1, 1);
  }
})();
function calMove(d) {
  calM.setMonth(calM.getMonth() + d);
  calRender();
}
function calHoy() {
  const h = new Date();
  calM = new Date(h.getFullYear(), h.getMonth(), 1);
  calRender();
  calSel(calYMD(h.getFullYear(), h.getMonth(), h.getDate()));
}
function calTog(ty) {
  calHide[ty] = !calHide[ty];
  calRender();
}
function calRender() {
  const g = _id('cal-g');
  if (!g) return;
  const y = calM.getFullYear(), m = calM.getMonth();
  _id('cal-t').textContent = new Intl.DateTimeFormat(EN ? 'en-GB' : 'es-ES', { month: 'long', year: 'numeric' }).format(calM).replace(/^./, (c) => c.toUpperCase());
  _id('cal-leg').innerHTML = Object.keys(CAL.types).map((k) => `<button type="button" class="lg-i${calHide[k] ? ' off' : ''}" onclick="calTog('${k}')"><i style="background:${CAL.types[k].c}"></i>${esc(CAL.types[k].l)}</button>`).join('');
  const evs = (CAL.events || []).filter((e) => !calHide[e.ty]);
  let h = (EN ? ['M', 'T', 'W', 'T', 'F', 'S', 'S'] : ['L', 'M', 'X', 'J', 'V', 'S', 'D']).map((d) => `<div class="wd">${d}</div>`).join('');
  const o = (new Date(y, m, 1).getDay() + 6) % 7, n = new Date(y, m + 1, 0).getDate();
  const hoy = new Date();
  const hoyS = calYMD(hoy.getFullYear(), hoy.getMonth(), hoy.getDate());
  for (let i = 0; i < o; i++) h += '<div class="cd-e"></div>';
  for (let d = 1; d <= n; d++) {
    const ds = calYMD(y, m, d);
    const de = evs.filter((e) => e.d == ds);
    h += `<div class="cd-d${ds == hoyS ? ' hoy' : ''}${de.length ? ' tiene' : ''}" ${de.length ? `onclick="calSel('${ds}')"` : ''}><b>${d}</b>` +
      de.slice(0, 3).map((e) => `<button type="button" class="ce" style="--c:${calCol(e.ty)}" onclick="event.stopPropagation();calSel('${ds}')" title="${esc(e.t || e.l + ' – ' + e.v)}">${esc((e.h ? e.h + ' ' : '') + calLabel(e))}</button>`).join('') +
      (de.length > 3 ? `<button type="button" class="ce mas" onclick="event.stopPropagation();calSel('${ds}')">+${de.length - 3} ${tx('más')}</button>` : '') + '</div>';
  }
  g.innerHTML = h;
  const mes = evs.filter((e) => e.d.slice(0, 7) == y + '-' + String(m + 1).padStart(2, '0'));
  _id('cal-ag').innerHTML = mes.length
    ? mes.map((e) => `<button type="button" class="cag" onclick="calSel('${e.d}')"><i style="background:${calCol(e.ty)}"></i><b>${+e.d.slice(8)}</b><span>${esc(e.h || '')}</span><em>${esc(e.t ? e.t : e.l + ' – ' + e.v)}</em><small>${esc(e.comp || '')}</small></button>`).join('')
    : '<p class="mu">' + tx('No hay eventos este mes.') + '</p>';
  const p = _id('cal-d');
  if (p) p.hidden = true;
}
function calSel(ds) {
  const p = _id('cal-d');
  if (!p) return;
  const evs = (CAL.events || []).filter((e) => e.d == ds && !calHide[e.ty]);
  if (!evs.length) {
    p.hidden = true;
    return;
  }
  const fecha = new Date(+ds.slice(0, 4), +ds.slice(5, 7) - 1, +ds.slice(8)).toLocaleDateString(EN ? 'en-GB' : 'es-ES', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
  p.innerHTML = `<h4>${esc(fecha.replace(/^./, (c) => c.toUpperCase()))}</h4>` + evs.map((e) => {
    const c = calCol(e.ty);
    if (e.t) {
      return `<div class="cdp" style="--c:${c}"><span class="bd">${esc(e.comp || tx('Evento'))}</span><h5>${e.url ? `<a class="lk" href="${esc(e.url)}">${esc(e.t)}</a>` : esc(e.t)}</h5><p class="mu">${e.h ? esc(e.h) + (EN ? '' : ' h') : tx('Todo el día')}${e.lugar ? ' · ' + esc(e.lugar) : ''}</p></div>`;
    }
    const ics = !e.done && e.ic ? `<a class="btn s sm" href="${esc(e.ic)}">${tx('Guardar en mi calendario')}</a>` : '';
    const entr = e.home && !e.done && e.ty == 'liga' && (S.cluber || {}).entradas ? `<a class="btn p sm" href="${esc(S.cluber.entradas)}" target="_blank" rel="noopener">${tx('Entradas')}</a>` : '';
    return `<div class="cdp" style="--c:${c}"><span class="bd">${esc(e.comp)} · ${tx('Jornada')} ${e.j}</span><div class="cdp-m"><div class="cdp-t">${e.cl}<b>${esc(e.l)}</b></div><strong>${e.done ? esc(e.res) : (e.h || 'VS')}</strong><div class="cdp-t">${e.cv}<b>${esc(e.v)}</b></div></div><p class="mu">${e.h ? esc(e.h) + (EN ? '' : ' h') : tx('Hora por confirmar')} · ${esc(e.lugar)} · ${tx(e.home ? 'En casa' : 'Fuera')}</p><div class="row">${entr}${ics}</div></div>`;
  }).join('');
  p.hidden = false;
  p.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

/* ---------- Tienda: tallas en botones y aviso debajo del botón de compra (sin ventana emergente) ---------- */
(function () {
  const form = document.querySelector('form.variations_form');
  const quita = () => _qa('.sizemsg').forEach((e) => e.remove());
  if (form) {
    form.querySelectorAll('.variations select').forEach((sel) => {
      const box = document.createElement('div');
      box.className = 'pills';
      box.setAttribute('role', 'group');
      box.setAttribute('aria-label', tx('Talla'));
      const pinta = () => box.querySelectorAll('button').forEach((b) => b.setAttribute('aria-pressed', b.dataset.v === sel.value));
      [...sel.options].filter((o) => o.value).forEach((o) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.dataset.v = o.value;
        b.textContent = o.textContent;
        b.addEventListener('click', () => {
          sel.value = sel.value === b.dataset.v ? '' : b.dataset.v;
          if (window.jQuery) window.jQuery(sel).trigger('change');
          else sel.dispatchEvent(new Event('change', { bubbles: true }));
        });
        box.appendChild(b);
      });
      sel.classList.add('sel-oculto');
      sel.tabIndex = -1;
      sel.insertAdjacentElement('afterend', box);
      sel.addEventListener('change', pinta);
      if (window.jQuery) window.jQuery(sel).on('change', pinta);
      pinta();
    });
    form.addEventListener('change', quita);
    if (window.jQuery) window.jQuery(form).on('change', '.variations select', quita);
  }
  const al = window.alert;
  window.alert = function (m) {
    if (form && /talla|opci|selecci|choose|select/i.test(String(m))) {
      quita();
      const e = document.createElement('p');
      e.className = 'sizemsg';
      e.setAttribute('role', 'alert');
      e.textContent = tx('Elige primero tu talla.');
      (form.querySelector('.woocommerce-variation-add-to-cart') || form).insertAdjacentElement('afterend', e);
      return;
    }
    al.call(window, m);
  };
})();

/* ---------- Ficha de producto: galería y vista previa del nombre y el número ---------- */
(function () {
  const m = document.querySelector('.pgal-m');
  if (!m) return;
  const t = _qa('.pgal-t button');
  const marca = () => {
    const i = Math.round(m.scrollLeft / Math.max(1, m.clientWidth));
    t.forEach((b) => (+b.dataset.i === i ? b.setAttribute('aria-current', 'true') : b.removeAttribute('aria-current')));
  };
  const ve = (i) => m.scrollTo({ left: i * m.clientWidth, behavior: Math.abs(i * m.clientWidth - m.scrollLeft) > m.clientWidth * 1.5 ? 'auto' : 'smooth' });
  t.forEach((b) => b.addEventListener('click', () => ve(+b.dataset.i)));
  let r;
  m.addEventListener('scroll', () => { cancelAnimationFrame(r); r = requestAnimationFrame(marca); }, { passive: true });

  const D = {
    0: 'M22 10H38L50 22V78L38 90H22L10 78V22Z', 1: 'M16 22L32 10V100', 2: 'M10 34V22L22 10H38L50 22V40L10 80V90H60', 3: 'M10 32V22L22 10H38L50 22V36L38 48H24H38L50 60V78L38 90H22L10 78V68',
    4: 'M42 100V10L10 64V72H60', 5: 'M54 10H12V46H38L50 58V78L38 90H22L10 78V68', 6: 'M50 32V22L38 10H22L10 22V78L22 90H38L50 78V58L38 46H10', 7: 'M4 10H50V26L26 100',
    8: 'M22 48L10 36V22L22 10H38L50 22V36L38 48H22L10 60V78L22 90H38L50 78V60L38 48', 9: 'M10 68V78L22 90H38L50 78V22L38 10H22L10 22V42L22 54H50',
  };
  const n = _id('pre-n'), d = _id('pre-d');
  const c = document.querySelector('input[name=soliss_perso]');
  const fn = document.querySelector('input[name=soliss_perso_nombre]'), fd = document.querySelector('input[name=soliss_perso_num]');
  if (!n || !d) return;
  const pinta = () => {
    const nom = ((fn && fn.value) || (EN ? 'NAME' : 'NOMBRE')).toLocaleUpperCase('es').slice(0, 14);
    n.textContent = nom;
    n.removeAttribute('textLength');
    const max = 410;
    if (n.getComputedTextLength && n.getComputedTextLength() > max) {
      n.setAttribute('textLength', max);
      n.setAttribute('lengthAdjust', 'spacingAndGlyphs');
    }
    const num = (((fd && fd.value) || '').replace(/\D/g, '') || '00').slice(0, 2);
    const k = +d.dataset.h / 100, ancho = num.length * 60 + (num.length - 1) * 9;
    d.setAttribute('transform', `translate(${+d.dataset.cx - (ancho * k) / 2} ${d.dataset.y}) scale(${k})`);
    d.innerHTML = [...num].map((x, i) => `<path transform="translate(${i * 69} 0)" d="${D[x]}"/>`).join('');
  };
  [fn, fd].forEach((i) => i && i.addEventListener('input', () => { pinta(); ve(t.length - 1); }));
  if (c) c.addEventListener('change', () => ve(c.checked ? t.length - 1 : 0));
  pinta();
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(pinta);
})();

/* ---------- «Me gusta» y compartir ---------- */
(function () {
  const K = 'soliss_likes';
  const lee = () => { try { return JSON.parse(localStorage.getItem(K) || '[]'); } catch (e) { return []; } };
  const guarda = (l) => { try { localStorage.setItem(K, JSON.stringify(l.slice(-300))); } catch (e) {} };
  const pon = (b, on, num) => {
    b.setAttribute('aria-pressed', on);
    const c = b.querySelector('.lkb-n');
    if (num !== undefined) {
      c.textContent = num;
      c.hidden = num < 1;
    }
  };
  _qa('[data-like]').forEach((b) => {
    const id = +b.dataset.like;
    pon(b, lee().includes(id));
    b.addEventListener('click', () => {
      const on = b.getAttribute('aria-pressed') !== 'true';
      const l = lee().filter((x) => x !== id);
      if (on) l.push(id);
      guarda(l);
      pon(b, on, Math.max(0, (+b.querySelector('.lkb-n').textContent || 0) + (on ? 1 : -1)));
      b.classList.remove('pum');
      void b.offsetWidth;
      if (on) b.classList.add('pum');
      fetch(S.ajax || '', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=soliss_like&id=' + id + '&on=' + (on ? 1 : 0),
      }).then((r) => r.json()).then((j) => { if (j && j.success) pon(b, on, j.data.n); }).catch(() => {});
    });
  });
  _qa('.shr').forEach((s) => {
    const url = s.dataset.url;
    const c = s.querySelector('[data-copiar]'), n = s.querySelector('[data-compartir]');
    if (c) c.addEventListener('click', () => copia(url, 'Enlace copiado.'));
    if (n && navigator.share) {
      n.hidden = false;
      n.addEventListener('click', () => navigator.share({ title: s.dataset.tit, url }).catch(() => {}));
    }
  });
  /* Modelo de formulario de desistimiento: copiar su texto */
  _qa('.dsf [data-texto]').forEach((b) => b.addEventListener('click', () => copia(b.dataset.texto, 'Texto copiado.')));
})();

/* ---------- Pago: «Lo recojo en el club» o «Envío agrupado» ---------- */
(function () {
  const rad = _qa('input[name=soliss_entrega]');
  const st = _id('billing_state');
  if (!rad.length || !st) return;
  const $ = window.jQuery;
  const aviso = document.querySelector('.ent-cr');
  const filas = ['address_1', 'postcode', 'city', 'state'].map((k) => _id('billing_' + k + '_field')).filter(Boolean);
  const pon = (v) => {
    if (st.value === v) return;
    st.value = v;
    if ($) $(st).trigger('change');
  };
  function aplica(primera) {
    const envio = (rad.find((r) => r.checked) || {}).value === 'envio';
    filas.forEach((f) => {
      f.hidden = !envio;
      f.classList.toggle('validate-required', envio);
      const l = f.querySelector('label');
      if (l) {
        l.querySelectorAll('.optional,.required').forEach((x) => x.remove());
        if (envio) l.insertAdjacentHTML('beforeend', (/\s$/.test(l.textContent) ? '' : ' ') + '<span class="required" aria-hidden="true">*</span>');
      }
    });
    if (!envio) pon('CR');
    else if (!primera && st.value === 'CR') pon('');
    if (aviso) aviso.hidden = !(envio && st.value === 'CR');
    if (!primera && $) $(document.body).trigger('update_checkout');
  }
  rad.forEach((r) => r.addEventListener('change', () => aplica(false)));
  const mira = () => {
    const envio = (rad.find((r) => r.checked) || {}).value === 'envio';
    if (aviso) aviso.hidden = !(envio && st.value === 'CR');
    if (envio && st.value) $(document.body).trigger('update_checkout');
  };
  if ($) {
    $(st).on('change', mira);
    $(document.body).on('country_to_state_changed updated_checkout', () => aplica(true));
  }
  aplica(true);
})();
/* ---------- Tienda: envío agrupado por provincia ---------- */
function provCheck(sel) {
  const o = _id('provres');
  if (!o) return;
  if (!sel.value) {
    o.innerHTML = '';
    return;
  }
  o.innerHTML = '<p class="mu">' + tx('Calculando…') + '</p>';
  fetch((S.ajax || '') + '?action=soliss_prov&state=' + encodeURIComponent(sel.value), { credentials: 'same-origin' })
    .then((r) => r.json())
    .then((j) => { o.innerHTML = j && j.success ? j.data.html : ''; })
    .catch(() => { o.innerHTML = ''; });
}

/* ---------- Carrito: contador de la cabecera ---------- */
if (window.jQuery) {
  window.jQuery(document.body).on('updated_wc_div wc_cart_emptied', () => {
    const c = _id('cc');
    if (c) c.textContent = _qa('.woocommerce-cart-form input[name^="cart["][name$="[qty]"]').reduce((a, i) => a + (+i.value || 0), 0);
  });
}

/* ---------- Cookies: la elección la guarda el servidor (cookie HttpOnly) ---------- */
/* sessionStorage solo hace de puente por si se cambia de página antes de que el servidor guarde la elección */
const ckPaso = (v) => {
  try {
    if (v === undefined) return sessionStorage.getItem('soliss_ck') || '';
    sessionStorage.setItem('soliss_ck', v);
  } catch (e) {}
  return '';
};
let ckState = S.cmplz ? '' : (ckPaso() || S.ck || '');
/* Con Complianz, la elección es suya: «Terceros y medición» (su categoría «marketing») equivale a «todas» */
function ckCmplz() {
  if (typeof window.cmplz_has_consent !== 'function') return;
  const antes = ckState;
  ckState = window.cmplz_has_consent('marketing') ? 'all' : 'necessary';
  try {
    if (window.wc_order_attribution && window.wc_order_attribution.setOrderTracking) window.wc_order_attribution.setOrderTracking(ckState === 'all');
  } catch (e) {}
  if (ckState === 'all' && antes !== 'all') ckApply();
}
function ckSet(v) {
  if (S.cmplz) {
    /* «Aceptar cookies y ver» (RFEBM, vídeos): la elección se guarda en Complianz, que avisa con «cmplz_status_change» */
    if (typeof window.cmplz_set_consent === 'function') {
      window.cmplz_set_consent('marketing', v === 'all' ? 'allow' : 'deny');
      if (typeof window.cmplz_set_banner_status === 'function') window.cmplz_set_banner_status('dismissed');
      ckCmplz();
    } else if (v === 'all') {
      ckState = 'all'; /* sin su script, al menos se ve lo que se ha pedido, solo en esta página */
      ckApply();
    }
    return;
  }
  ckState = v;
  ckPaso(v);
  const b = _id('ck');
  if (b) b.hidden = true;
  fetch(S.ajax || '', {
    method: 'POST',
    credentials: 'same-origin',
    keepalive: true,
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'action=soliss_ck&v=' + encodeURIComponent(v),
  }).catch(() => {});
  try {
    if (window.wc_order_attribution && window.wc_order_attribution.setOrderTracking) window.wc_order_attribution.setOrderTracking(v === 'all');
  } catch (e) {}
  ckApply();
}
function ckOpen() {
  if (S.cmplz) {
    if (typeof window.cmplz_set_banner_status === 'function') window.cmplz_set_banner_status('show');
    return;
  }
  const b = _id('ck');
  if (b) b.hidden = false;
}
function ckApply() {
  if (ckState !== 'all') return;
  _qa('.rfe[data-src]').forEach((d) => {
    const f = document.createElement('iframe');
    f.src = d.dataset.src;
    f.title = d.dataset.title || tx('Contenido externo');
    f.loading = 'lazy';
    f.setAttribute('allowfullscreen', '');
    f.style.cssText = d.dataset.ratio ? 'width:100%;aspect-ratio:' + d.dataset.ratio + ';border:0;border-radius:14px;background:#000' : 'width:100%;height:900px;border:0;border-radius:14px;background:#fff';
    d.innerHTML = '';
    d.appendChild(f);
    d.removeAttribute('data-src');
  });
}

/* ---------- Ampliar carteles, fotos y vídeos sin salir de la página ---------- */
(function () {
  let d, G = [], i = 0;
  const crea = () => {
    d = document.createElement('dialog');
    d.className = 'zm';
    d.setAttribute('data-no-translation', '');
    d.innerHTML = '<button type="button" class="zm-x">✕</button><button type="button" class="zm-a">‹</button><figure></figure><button type="button" class="zm-s">›</button>';
    const [x, a, s] = d.querySelectorAll('button');
    x.setAttribute('aria-label', tx('Cerrar'));
    a.setAttribute('aria-label', tx('Anterior'));
    s.setAttribute('aria-label', tx('Siguiente'));
    const cierra = () => {
      d.querySelector('figure').innerHTML = '';
      if (d.open) d.close();
    };
    x.onclick = cierra;
    a.onclick = () => pasa(-1);
    s.onclick = () => pasa(1);
    d.addEventListener('click', (e) => { if (e.target === d || e.target.tagName === 'FIGURE') cierra(); });
    d.addEventListener('keydown', (e) => { if (e.key === 'ArrowLeft') pasa(-1); if (e.key === 'ArrowRight') pasa(1); });
    d.addEventListener('close', () => { if (!d.open) cierra(); });
    let x0 = null;
    d.addEventListener('touchstart', (e) => { x0 = e.touches[0].clientX; }, { passive: true });
    d.addEventListener('touchend', (e) => {
      const dx = e.changedTouches[0].clientX - (x0 || 0);
      if (x0 !== null && Math.abs(dx) > 50) pasa(dx < 0 ? 1 : -1);
      x0 = null;
    });
    document.body.appendChild(d);
  };
  const pinta = () => {
    const a = G[i];
    const f = d.querySelector('figure');
    f.innerHTML = '<img alt=""><figcaption></figcaption>';
    const t = a.dataset.zoom || (a.querySelector('img') || {}).alt || '';
    f.firstChild.src = a.href;
    f.firstChild.alt = t;
    f.lastChild.textContent = t;
    d.querySelectorAll('.zm-a,.zm-s').forEach((b) => { b.hidden = G.length < 2; });
  };
  const pasa = (n) => {
    if (G.length < 2) return;
    i = (i + n + G.length) % G.length;
    pinta();
  };
  document.addEventListener('click', (e) => {
    if (e.ctrlKey || e.metaKey || e.shiftKey || !window.HTMLDialogElement) return;
    const z = e.target.closest('a[data-zoom]');
    const v = e.target.closest('a[data-yt]');
    if (!z && !(v && ckState === 'all')) return;
    e.preventDefault();
    if (!d) crea();
    if (z) {
      G = [...(z.closest('[data-zoom-g]') || z.parentNode).querySelectorAll('a[data-zoom]')];
      i = Math.max(0, G.indexOf(z));
      pinta();
    } else {
      G = [];
      const f = document.createElement('iframe');
      f.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(v.dataset.yt) + '?autoplay=1&rel=0';
      f.title = v.textContent.trim();
      f.allow = 'autoplay; fullscreen; picture-in-picture';
      f.setAttribute('allowfullscreen', '');
      d.querySelector('figure').replaceChildren(f);
      d.querySelectorAll('.zm-a,.zm-s').forEach((b) => { b.hidden = true; });
    }
    d.showModal();
  });
})();

/* ---------- Formularios: el enlace de la política de privacidad apunta siempre a la página correcta ---------- */
_qa('.fluentform a, .frm-fluent-form a').forEach((a) => {
  if (/privacidad|privacy/i.test(a.textContent) && (S.routes || {}).privacidad) {
    a.href = S.routes.privacidad;
    a.target = '_blank';
    a.rel = 'noopener';
  }
});

/* ---------- Inicio ---------- */
const PGK = S.page || 'home';
_qa('nav>ul>li>a').forEach((a) => a.classList.toggle('act', a.dataset.p == PGK || (a.dataset.g || '').split(',').includes(PGK)));
calRender();
if (S.cmplz) {
  ['cmplz_fire_categories', 'cmplz_enable_category', 'cmplz_status_change'].forEach((ev) => document.addEventListener(ev, ckCmplz));
  ckCmplz();
} else if (!ckState) ckOpen();
else ckApply();
