/* Visor de la web en un solo archivo: descomprime las páginas y enseña cada una en un marco a pantalla completa,
   con sus estilos, scripts, fuentes e imágenes. Los enlaces internos cambian de página sin salir del archivo. */
(function () {
  'use strict';
  var d = document, w = window;
  var datos = null, rutas = {}, bin = {}, binDocs = false, urls = {}, cssListo = {};
  var marco = null, nuevo = null, seq = 0, primera = true;
  var estado = { tema: '', ck: '', galletas: {} };
  try { estado.tema = localStorage.getItem('soliss_theme') || ''; } catch (e) {}
  try { estado.ck = localStorage.getItem('soliss_ck') || ''; } catch (e) {}
  try { estado.galletas = JSON.parse(localStorage.getItem('soliss_galletas') || '{}') || {}; } catch (e) {}

  /* ---------- datos ---------- */
  function bloque(id) { var e = d.getElementById(id); return e ? e.textContent : ''; }
  function indexa(txt) {
    var l = txt.split('\n');
    for (var i = 0; i < l.length; i++) {
      var s = l[i], a = s.indexOf(' '), b = s.indexOf(' ', a + 1);
      if (a > 0 && b > a) bin[s.slice(0, a)] = [s.slice(a + 1, b), s.slice(b + 1).trim()];
    }
  }
  function indexaDocs() { if (!binDocs) { binDocs = true; indexa(bloque('b-docs')); } }
  function bytes(b64) {
    var s = atob(b64), n = s.length, u = new Uint8Array(n);
    for (var i = 0; i < n; i++) u[i] = s.charCodeAt(i);
    return u;
  }
  function descomprime(b64) {
    var u = bytes(b64);
    if (w.DecompressionStream && w.Blob && Blob.prototype.stream && w.Response) {
      return new Response(new Blob([u]).stream().pipeThrough(new DecompressionStream('gzip'))).text();
    }
    return Promise.resolve(new TextDecoder('utf-8').decode(gunzip(u)));
  }

  /* DEFLATE para navegadores sin DecompressionStream (basado en «puff» de Mark Adler) */
  function gunzip(u) {
    var p = 10, f = u[3];
    if (f & 4) p += 2 + (u[p] | (u[p + 1] << 8));
    if (f & 8) while (u[p++]);
    if (f & 16) while (u[p++]);
    if (f & 2) p += 2;
    var n = u.length, tam = (u[n - 4] | (u[n - 3] << 8) | (u[n - 2] << 16) | (u[n - 1] << 24)) >>> 0;
    return inflate(u.subarray(p), tam);
  }
  function inflate(src, tam) {
    var out = new Uint8Array(tam || src.length * 6), op = 0, ip = 0, bb = 0, bc = 0;
    function crece(k) { if (op + k > out.length) { var o = new Uint8Array(Math.max(out.length * 2, op + k)); o.set(out); out = o; } }
    function bits(k) { while (bc < k) { bb |= src[ip++] << bc; bc += 8; } var v = bb & ((1 << k) - 1); bb >>>= k; bc -= k; return v; }
    function tabla(len, desde, n) {
      var cnt = new Uint16Array(16), sym = new Uint16Array(n), off = new Uint16Array(16), i;
      for (i = 0; i < n; i++) cnt[len[desde + i]]++;
      cnt[0] = 0;
      for (i = 1; i < 16; i++) off[i] = off[i - 1] + cnt[i - 1];
      for (i = 0; i < n; i++) if (len[desde + i]) sym[off[len[desde + i]]++] = i;
      return { c: cnt, s: sym };
    }
    function dec(h) {
      var code = 0, first = 0, index = 0;
      for (var l = 1; l < 16; l++) {
        code |= bits(1);
        var c = h.c[l];
        if (code - c < first) return h.s[index + (code - first)];
        index += c; first += c; first <<= 1; code <<= 1;
      }
      throw new Error('inflate');
    }
    var LB = [3, 4, 5, 6, 7, 8, 9, 10, 11, 13, 15, 17, 19, 23, 27, 31, 35, 43, 51, 59, 67, 83, 99, 115, 131, 163, 195, 227, 258];
    var LE = [0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 1, 1, 2, 2, 2, 2, 3, 3, 3, 3, 4, 4, 4, 4, 5, 5, 5, 5, 0];
    var DB = [1, 2, 3, 4, 5, 7, 9, 13, 17, 25, 33, 49, 65, 97, 129, 193, 257, 385, 513, 769, 1025, 1537, 2049, 3073, 4097, 6145, 8193, 12289, 16385, 24577];
    var DE = [0, 0, 0, 0, 1, 1, 2, 2, 3, 3, 4, 4, 5, 5, 6, 6, 7, 7, 8, 8, 9, 9, 10, 10, 11, 11, 12, 12, 13, 13];
    var ORD = [16, 17, 18, 0, 8, 7, 9, 6, 10, 5, 11, 4, 12, 3, 13, 2, 14, 1, 15];
    var fijaL = null, fijaD = null, ultimo, tipo, i;
    function bloqueCod(hl, hd) {
      for (;;) {
        var s = dec(hl);
        if (s < 256) { crece(1); out[op++] = s; }
        else if (s === 256) return;
        else {
          s -= 257;
          var len = LB[s] + bits(LE[s]), ds = dec(hd), dist = DB[ds] + bits(DE[ds]);
          crece(len);
          for (var k = 0; k < len; k++) { out[op] = out[op - dist]; op++; }
        }
      }
    }
    do {
      ultimo = bits(1); tipo = bits(2);
      if (tipo === 0) {
        bb = 0; bc = 0;
        var n = src[ip] | (src[ip + 1] << 8); ip += 4;
        crece(n); out.set(src.subarray(ip, ip + n), op); op += n; ip += n;
      } else if (tipo === 1) {
        if (!fijaL) {
          var l = new Uint8Array(288);
          for (i = 0; i < 144; i++) l[i] = 8;
          for (; i < 256; i++) l[i] = 9;
          for (; i < 280; i++) l[i] = 7;
          for (; i < 288; i++) l[i] = 8;
          fijaL = tabla(l, 0, 288);
          var dl = new Uint8Array(30);
          for (i = 0; i < 30; i++) dl[i] = 5;
          fijaD = tabla(dl, 0, 30);
        }
        bloqueCod(fijaL, fijaD);
      } else if (tipo === 2) {
        var nl = bits(5) + 257, nd = bits(5) + 1, nc = bits(4) + 4, lens = new Uint8Array(320);
        for (i = 0; i < 19; i++) lens[ORD[i]] = i < nc ? bits(3) : 0;
        var hc = tabla(lens, 0, 19);
        var todo = new Uint8Array(nl + nd);
        for (i = 0; i < nl + nd;) {
          var sy = dec(hc);
          if (sy < 16) todo[i++] = sy;
          else {
            var rep, val = 0;
            if (sy === 16) { val = todo[i - 1]; rep = 3 + bits(2); }
            else if (sy === 17) rep = 3 + bits(3);
            else rep = 11 + bits(7);
            while (rep--) todo[i++] = val;
          }
        }
        bloqueCod(tabla(todo, 0, nl), tabla(todo, nl, nd));
      } else throw new Error('inflate');
    } while (!ultimo);
    return out.subarray(0, op);
  }

  /* ---------- direcciones de imágenes, fuentes y documentos ---------- */
  function url(t, id) {
    var k = t + id;
    if (urls[k]) return urls[k];
    var blob;
    if (datos.svg[id] != null) blob = new Blob([datos.svg[id]], { type: 'image/svg+xml' });
    else { var x = bin[id]; if (!x) return 'data:,'; blob = new Blob([bytes(x[1])], { type: x[0] }); }
    return (urls[k] = URL.createObjectURL(blob));
  }
  function pon(s) {
    return s.replace(/§([if]):([\w-]+)§/g, function (m, t, id) { return url(t, id); })
      .replace(/§d:([\w-]+)§/g, function (m, id) { return '#~' + id; });
  }
  function doc(id) {
    var info = datos.docs[id];
    if (!info) return null;
    var k = 'd' + id;
    if (!urls[k]) {
      var blob;
      if (info.t != null) blob = new Blob([info.t], { type: info.m });
      else { indexaDocs(); var x = bin[id]; if (!x) return null; blob = new Blob([bytes(x[1])], { type: info.m }); }
      urls[k] = URL.createObjectURL(blob);
    }
    return { u: urls[k], n: info.n, m: info.m };
  }
  function css(n) {
    if (cssListo[n] == null) cssListo[n] = pon(datos.css[n][0]);
    return cssListo[n];
  }
  function seguro(o) { return JSON.stringify(o).replace(/</g, '\\u003c'); }

  /* ---------- lo que se añade a cada página ---------- */
  function pegaCab(V) {
    window.__V = V;
    try { if (V.tema) { document.documentElement.setAttribute('data-theme', V.tema); localStorage.setItem('soliss_theme', V.tema); } } catch (e) {}
    try { if (V.ck) sessionStorage.setItem('soliss_ck', V.ck); } catch (e) {}
    /* Cookies: un archivo abierto desde el disco no las guarda, así que las del aviso de Complianz las guarda el visor.
       Se le piden al abrir la página y se le dan al cambiar, sin esperar: Complianz recarga la página al retirar
       el consentimiento y la página recargada tiene que verlas ya. Si no se puede hablar con el visor, por mensaje. */
    var tarro = V.galletas || {};
    try { tarro = JSON.parse(window.parent.__soliss.galletas()) || tarro; } catch (e) {}
    try {
      Object.defineProperty(document, 'cookie', {
        configurable: true,
        get: function () { var o = []; for (var k in tarro) if (Object.prototype.hasOwnProperty.call(tarro, k)) o.push(k + '=' + tarro[k]); return o.join('; '); },
        set: function (s) {
          var p = String(s).split(';'), i = p[0].indexOf('='), fuera = false;
          if (i < 1) return;
          var k = p[0].slice(0, i).trim();
          for (var j = 1; j < p.length; j++) {
            var a = p[j].trim(), b = a.toLowerCase();
            if (b.indexOf('expires=') === 0 && Date.parse(a.slice(8)) <= Date.now()) fuera = true;
            if (b.indexOf('max-age=') === 0 && parseFloat(a.slice(8)) <= 0) fuera = true;
          }
          if (fuera) delete tarro[k]; else tarro[k] = p[0].slice(i + 1).trim();
          try { window.parent.__soliss.galletas(JSON.stringify(tarro)); } catch (e) { try { window.parent.postMessage({ soliss: 1, galletas: tarro }, '*'); } catch (e2) {} }
        }
      });
    } catch (e) {}
    /* La API de Complianz necesita el servidor. Los ajustes de la política de cookies los da el visor; el resto se contesta vacío. */
    var X = window.XMLHttpRequest && window.XMLHttpRequest.prototype;
    if (X) {
      var abre0 = X.open, cab0 = X.setRequestHeader, manda0 = X.send;
      X.open = function (m, u) { this.__api = /wp-json\/complianz\//.test(String(u)) ? String(u) : ''; if (!this.__api) return abre0.apply(this, arguments); };
      X.setRequestHeader = function () { if (!this.__api) return cab0.apply(this, arguments); };
      X.send = function () {
        if (!this.__api) return manda0.apply(this, arguments);
        var x = this, r = /manage_consent_html/.test(x.__api) && V.cmplz ? V.cmplz : '""';
        setTimeout(function () {
          var v = { readyState: 4, status: 200, statusText: 'OK', responseText: r, response: r };
          for (var k in v) Object.defineProperty(x, k, { value: v[k], configurable: true });
          ['readystatechange', 'load', 'loadend'].forEach(function (t) { try { x.dispatchEvent(new Event(t)); } catch (e) {} });
        }, 0);
      };
    }
    var f0 = window.fetch;
    window.fetch = function (u, o) {
      var s = String((u && u.url) || u || '');
      if (/admin-ajax|wc-ajax|^#/.test(s) || !s) {
        var r = { success: false }, m = /[?&]action=soliss_prov&state=([^&]*)/.exec(s), k = m ? decodeURIComponent(m[1]) : '';
        if (m && V.prov && V.prov[k] != null) r = { success: true, data: { html: V.prov[k] } };
        return Promise.resolve(new Response(JSON.stringify(r), { headers: { 'Content-Type': 'application/json' } }));
      }
      return f0 ? f0.apply(this, arguments) : Promise.reject(new Error('fetch'));
    };
  }
  function pegaPie(V) {
    var P = window.parent, EN = (document.documentElement.lang || '').indexOf('en') === 0, S = window.SOLISS || {};
    var di = function (m) { m.soliss = 1; try { P.postMessage(m, '*'); } catch (e) {} };
    var tienda = function (el) { return !!(el && el.closest && el.closest('form.cart,.variations_form,.woocommerce-cart-form,.add_to_cart_button,.single_add_to_cart_button,.checkout,.cart')); };
    var aviso = function (deTienda) {
      var t = deTienda ? (EN ? 'Online shopping will open very soon. In the meantime you can browse the whole catalogue.' : 'La compra online se abrirá muy pronto. Mientras tanto puedes ver todo el catálogo.')
        : ((S.tx && S.tx['Estamos preparando este enlace. Escríbenos a %s y te ayudamos.']) || 'Estamos preparando este enlace. Escríbenos a %s y te ayudamos.').replace('%s', S.email || '');
      if (typeof window.toast === 'function' && document.getElementById('ts')) window.toast(t); else alert(t);
    };
    var abre = function (u, nueva) { var v = window.open(u, '_blank', nueva ? '' : 'noopener'); return v !== null; };
    var documento = function (id) {
      var x = null;
      try { x = P.__soliss.doc(id); } catch (e) {}
      if (!x) { di({ doc: id }); return; }
      if (x.m === 'application/pdf' && abre(x.u)) return;
      var a = document.createElement('a'); a.href = x.u; a.download = x.n; document.body.appendChild(a); a.click(); a.remove();
    };
    document.addEventListener('click', function (e) {
      if (e.defaultPrevented || e.button > 0) return;
      var a = e.target.closest ? e.target.closest('a[href]') : null;
      if (!a) return;
      var h = a.getAttribute('href') || '';
      if (h.indexOf('#/') === 0) {
        e.preventDefault();
        if (e.ctrlKey || e.metaKey || e.shiftKey) abre(V.base + h, true); else di({ ir: h.slice(1), y: window.pageYOffset });
      } else if (h.indexOf('#!') === 0) { e.preventDefault(); aviso(tienda(a) || /add-to-cart|carrito|cart|checkout|finalizar|mi-cuenta|account/.test(h)); }
      else if (h.indexOf('#~') === 0) { e.preventDefault(); documento(h.slice(2)); }
      else if (/^https?:/i.test(h)) { e.preventDefault(); abre(a.href); }
    });
    /* Copiar enlace y compartir: en este archivo no hay dirección que compartir */
    document.addEventListener('click', function (e) {
      var b = e.target.closest ? e.target.closest('[data-copiar],[data-compartir]') : null;
      if (!b) return;
      e.preventDefault(); e.stopImmediatePropagation(); aviso(false);
    }, true);
    document.addEventListener('auxclick', function (e) {
      var a = e.target.closest ? e.target.closest('a[href^="#/"]') : null;
      if (a && e.button === 1) { e.preventDefault(); abre(V.base + a.getAttribute('href'), true); }
    });
    document.addEventListener('submit', function (e) {
      var f = e.target, q = f.querySelector('input[name="s"]');
      e.preventDefault();
      if (q) { if (q.value.trim()) di({ busca: q.value.trim(), en: EN }); return; }
      aviso(tienda(f));
    }, true);
    if (typeof window.th === 'function') { var th0 = window.th; window.th = function () { th0.apply(this, arguments); di({ tema: document.documentElement.getAttribute('data-theme') }); }; }
    if (typeof window.ckSet === 'function') { var ck0 = window.ckSet; window.ckSet = function (v) { ck0.apply(this, arguments); di({ ck: v }); }; }
    var hecho = false;
    var listo = function () {
      if (hecho) return;
      hecho = true;
      if (V.ancla) { var t = document.getElementById(V.ancla); if (t) t.scrollIntoView(); } else if (V.y) window.scrollTo(0, V.y);
      var mc = document.querySelector('meta[name="theme-color"]');
      di({ lista: V.id, titulo: document.title, lang: document.documentElement.lang, color: mc ? mc.content : '' });
    };
    if (document.fonts && document.fonts.ready) { document.fonts.ready.then(listo); setTimeout(listo, 450); } else listo();
  }

  /* ---------- montar y enseñar páginas ---------- */
  function nr(r) {
    try { r = decodeURI(r); } catch (e) {}
    return encodeURI(r).replace(/%[0-9A-F]{2}/g, function (x) { return x.toLowerCase(); }).replace(/%25/g, '%');
  }
  function construye(n, V) {
    var h = datos.pags[n];
    h = h.replace(/<!--§c:(\d+)-->/g, function (m, i) { var c = datos.css[i]; return '<style' + (c[1] ? ' media="' + c[1] + '"' : '') + '>' + css(i) + '</style>'; });
    h = h.replace(/<!--§j:(\d+)-->/g, function (m, i) { return '<script>' + datos.js[i] + '<\/script>'; });
    h = pon(h);
    var cab = '<script>(' + pegaCab + ')(' + seguro(V) + ');<\/script>';
    h = h.replace(/<head\b[^>]*>/i, function (m) { return m + cab; });
    var pie = '<script>(' + pegaPie + ')(' + seguro(V) + ');<\/script>', i = h.lastIndexOf('</body>');
    return i < 0 ? h + pie : h.slice(0, i) + pie + h.slice(i);
  }
  function carga(html) {
    if (nuevo) nuevo.parentNode.removeChild(nuevo);
    nuevo = d.createElement('iframe');
    nuevo.className = 'pag oculto';
    nuevo.setAttribute('title', 'Soliss BM Pozuelo');
    nuevo.srcdoc = html;
    d.body.appendChild(nuevo);
  }
  function muestra(m) {
    var viejo = marco;
    marco = nuevo; nuevo = null;
    marco.className = 'pag';
    if (viejo) viejo.parentNode.removeChild(viejo);
    d.title = m.titulo || 'Soliss BM Pozuelo';
    d.documentElement.lang = m.lang || 'es';
    var mc = d.querySelector('meta[name="theme-color"]');
    if (mc && m.color) mc.content = m.color;
    var a = d.getElementById('arranque');
    if (a) a.parentNode.removeChild(a);
    try { marco.contentWindow.focus(); } catch (e) {}
  }
  function pinta() {
    var h = location.hash.slice(1) || '/', i = h.indexOf('#', 1);
    var ancla = i > 0 ? h.slice(i + 1) : '', r = i > 0 ? h.slice(0, i) : h;
    if (r.charAt(0) !== '/') r = '/' + r;
    var k = nr(r), V = { id: ++seq, y: (history.state && history.state.y) || 0, ancla: ancla, tema: estado.tema, ck: estado.ck, galletas: estado.galletas, base: location.href.split('#')[0] };
    var b = /^\/(en\/)?(?:page\/(\d+)\/)?\?(.*)$/.exec(k), n, s = null;
    if (b) b[3].split('&').forEach(function (x) { if (x.indexOf('s=') === 0) { try { s = decodeURIComponent(x.slice(2).replace(/\+/g, ' ')); } catch (e) { s = x.slice(2); } } });
    if (s !== null && s.trim()) n = busca(b[1] ? 'en' : 'es', s, +b[2] || 1);
    else {
      if (b && !datos.redir[k] && rutas[k] == null) k = k.split('?')[0];   // p. ej. /tienda/?orderby=price → /tienda/
      if (datos.redir[k]) k = datos.redir[k];
      n = rutas[k];
      if (n == null) n = datos.e404[k.indexOf('/en/') === 0 ? 'en' : 'es'];
    }
    if (typeof n === 'number') {
      if (datos.prov && datos.pags[n].indexOf('provres') > -1) V.prov = datos.prov[k.indexOf('/en/') === 0 ? 'en' : 'es'];
      if (datos.cmplz && datos.pags[n].indexOf('cmplz-manage-consent-container') > -1) V.cmplz = datos.cmplz[k.indexOf('/en/') === 0 ? 'en' : 'es'];
      carga(construye(n, V));
    } else carga(construyeHtml(n, V));
  }
  function construyeHtml(h, V) { var t = datos.pags.length; datos.pags[t] = h; var r = construye(t, V); datos.pags.length = t; return r; }
  function ve(ruta, y) {
    try { history.replaceState({ y: y || 0 }, ''); } catch (e) {}
    var h = '#' + ruta;
    if (location.hash === h) pinta(); else location.hash = h;
  }

  /* ---------- buscador: igual que el de la web (soliss_search() del tema y, para noticias y productos, la búsqueda de WordPress) ---------- */
  function norm(s) { return String(s || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/ß/g, 'ss').replace(/æ/g, 'ae').replace(/œ/g, 'oe').replace(/ø/g, 'o'); }
  function esc(s) { return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[c]; }); }
  /* Trozos de la búsqueda como los separa WordPress: frases entre comillas o palabras separadas por espacio, coma o «+» */
  function trozos(s) {
    var o = [], i = 0, n = s.length, sep = '\t ",+', j;
    while (i < n) {
      if (s.charAt(i) === '"') { j = s.indexOf('"', i + 1); if (j < 0) j = n - 1; o.push(s.slice(i, j + 1)); i = j + 1; }
      else if (sep.indexOf(s.charAt(i)) > -1) i++;
      else { j = i; while (j < n && sep.indexOf(s.charAt(j)) < 0) j++; o.push(s.slice(i, j)); i = j; }
    }
    return o;
  }
  function terminos(tr, stop) {
    var ts = [];
    tr.forEach(function (t) {
      t = /^".+"$/.test(t) ? t.replace(/^["']+|["']+$/g, '') : t.replace(/^["' ]+|["' ]+$/g, '');
      if (!t || (t.length === 1 && /^[a-z\-]$/i.test(t)) || stop.indexOf(t.toLowerCase()) > -1) return;
      ts.push(t);
    });
    return ts;
  }
  /* Empates de fecha: en la búsqueda MySQL deja primero el ID menor; en las consultas sin búsqueda (índice por fecha), el mayor */
  function porFecha(a, b) { return (a.f < b.f ? 1 : a.f > b.f ? -1 : 0) || a.id - b.id; }
  function porFechaInd(a, b) { return (a.f < b.f ? 1 : a.f > b.f ? -1 : 0) || b.id - a.id; }
  /* Inglés: TranslatePress busca primero en las frases traducidas de cada noticia y, si encuentra algo, las ordena por fecha */
  function tpBusca(lista, q, stop) {
    var s = q.replace(/[\r\n]/g, ''), tr = trozos(s), ts = terminos(tr, stop), n = tr.length || 1;
    if (!tr.length) ts = [s];
    else if (!ts.length || ts.length > 9) { ts = [s]; n = 1; }
    ts = ts.map(norm);
    return lista.filter(function (p) {
      if (n === 1) return p.tr.some(function (x) { return x.indexOf(ts[0]) > -1; });
      var c = p.tr.filter(function (x) { return ts.some(function (t) { return x.indexOf(t) > -1; }); }).join(' ');
      return ts.every(function (t) { return c.indexOf(t) > -1; });
    }).sort(porFechaInd);
  }
  /* Búsqueda de WordPress: todas las palabras en el título, el extracto o el contenido; primero lo que coincide en el título */
  function wpBusca(lista, q, stop) {
    var s = q.replace(/[\r\n]/g, ''), tr = trozos(s), ts = terminos(tr, stop);
    if (!ts.length || ts.length > 9) ts = [s];
    var tit = [], conds = ts.map(function (t) {
      var ex = t.charAt(0) === '-';
      if (ex) t = t.slice(1);
      if (!ex) tit.push(norm(t));
      return { n: norm(t), ex: ex };
    });
    var frase = /(?:\s|^)-/.test(s) ? '' : norm(s), res = [];
    lista.forEach(function (p) {
      for (var i = 0; i < conds.length; i++) {
        var c = conds[i], hay = p.ct.indexOf(c.n) > -1 || p.ce.indexOf(c.n) > -1 || p.cc.indexOf(c.n) > -1;
        if (c.ex ? hay : !hay) return;
      }
      var enT = function (t) { return p.ct.indexOf(t) > -1; }, o;
      if (tr.length > 1) {
        if (frase && enT(frase)) o = 1;
        else if (tit.length && tit.length < 7 && tit.every(enT)) o = 2;
        else if (tit.length > 1 && tit.length < 7 && tit.some(enT)) o = 3;
        else if (frase && p.ce.indexOf(frase) > -1) o = 4;
        else if (frase && p.cc.indexOf(frase) > -1) o = 5;
        else o = 6;
      } else o = tit.length && enT(tit[0]) ? 0 : 1;
      res.push({ p: p, o: o });
    });
    res.sort(function (a, b) { return a.o - b.o || porFecha(a.p, b.p); });
    return res.map(function (x) { return x.p; });
  }
  function busca(lang, q, pg) {
    var B = datos.busca, en = lang === 'en', G = B.grupos[lang], qn = norm(q.trim()), grupos = {}, orden = [];
    var mete = function (g, t, r, x) { if (!grupos[g]) { grupos[g] = []; orden.push(g); } grupos[g].push({ t: t, r: r, x: x }); };
    if (qn) B.items[lang].forEach(function (it) { if (it.h.indexOf(qn) > -1) mete(it.g, it.t, it.r, it.x); });
    if (qn) {
      if (en) B.prod.slice().sort(porFechaInd).forEach(function (p) { if (p.he.indexOf(qn) > -1) mete('Tienda', p.te, p.re, ''); });
      else wpBusca(B.prod, q, B.stop.es).slice(0, 8).forEach(function (p) { mete('Tienda', p.t, p.r, ''); });
    }
    var html = '';
    if (orden.length) html += '<div class="sres">' + orden.map(function (g) {
      return '<div><h3>' + esc(G[g] || g) + '</h3>' + grupos[g].slice(0, 12).map(function (x) {
        return '<a class="cd hv tile" href="#' + esc(x.r) + '"><div><b>' + esc(x.t) + '</b>' + (x.x && g !== 'Secciones' ? '<small>' + esc(x.x) + '</small>' : '') + '</div></a>';
      }).join('') + '</div>';
    }).join('') + '</div>';
    /* Noticias: 10 por página, como la web */
    var nots = en ? tpBusca(B.nots, q, B.stop.en) : [];
    if (!nots.length) nots = wpBusca(B.nots, q, B.stop[lang]);
    var total = Math.ceil(nots.length / 10);
    if (pg > total) nots = []; else nots = nots.slice((pg - 1) * 10, pg * 10);
    if (nots.length) {
      html += '<h3 style="margin:34px 0 14px;font-size:1.1rem">' + esc(G.Noticias) + '</h3>\n<div class="gr" style="grid-template-columns:repeat(auto-fit,minmax(300px,1fr))">'
        + nots.map(function (p) { return B.tarj[lang][en ? p.re : p.r] || ''; }).join('') + '</div>';
      if (total > 1) {
        var u = function (k) { return '#' + (en ? '/en' : '') + (k > 1 ? '/page/' + k : '') + '/?s=' + encodeURIComponent(q).replace(/%20/g, '+'); }, l = [];
        if (pg > 1) l.push('<a class="prev page-numbers" href="' + u(pg - 1) + '">←</a>');
        for (var k = 1; k <= total; k++) l.push(k === pg ? '<span aria-current="page" class="page-numbers current">' + k + '</span>' : '<a class="page-numbers" href="' + u(k) + '">' + k + '</a>');
        if (pg < total) l.push('<a class="next page-numbers" href="' + u(pg + 1) + '">→</a>');
        html += '<div class="pag">' + l.join('') + '</div>';
      }
    }
    var pag = B.plantilla[lang].replace(/zzzzqq/g, esc(q));
    if (html) pag = pag.replace(/<!--§sin-->[\s\S]*?<!--§\/sin-->/, html);
    return pag;
  }

  /* ---------- arranque ---------- */
  function galletas(j) {
    if (j == null) return JSON.stringify(estado.galletas);
    try { estado.galletas = JSON.parse(j) || {}; } catch (e) {}
    try { localStorage.setItem('soliss_galletas', j); } catch (e) {}
  }
  w.__soliss = { doc: doc, galletas: galletas };
  w.addEventListener('message', function (e) {
    var m = e.data;
    if (!m || m.soliss !== 1) return;
    if (m.lista != null) { if (nuevo && e.source === nuevo.contentWindow) muestra(m); return; }
    if (m.galletas) {
      /* también de la página que se está abriendo: Complianz puede guardar algo antes de que se vea */
      if ((marco && e.source === marco.contentWindow) || (nuevo && e.source === nuevo.contentWindow)) {
        estado.galletas = m.galletas;
        try { localStorage.setItem('soliss_galletas', JSON.stringify(m.galletas)); } catch (er) {}
      }
      return;
    }
    if (!marco || e.source !== marco.contentWindow) return;
    if (m.ir != null) ve(m.ir, m.y);
    else if (m.busca != null) ve((m.en ? '/en/' : '/') + '?s=' + encodeURIComponent(m.busca), 0);
    else if (m.tema) { estado.tema = m.tema; try { localStorage.setItem('soliss_theme', m.tema); } catch (er) {} }
    else if (m.ck) { estado.ck = m.ck; try { localStorage.setItem('soliss_ck', m.ck); } catch (er) {} }
    else if (m.doc) { var x = doc(m.doc); if (x) { var a = d.createElement('a'); a.href = x.u; a.download = x.n; d.body.appendChild(a); a.click(); a.parentNode.removeChild(a); } }
  });
  w.addEventListener('hashchange', pinta);
  indexa(bloque('b-bin'));
  descomprime(bloque('b-texto')).then(function (t) {
    datos = JSON.parse(t);
    for (var r in datos.rutas) rutas[nr(r)] = datos.rutas[r];
    var rd = {};
    for (var r2 in datos.redir) rd[nr(r2)] = nr(datos.redir[r2]);
    datos.redir = rd;
    pinta();
  }).catch(function (e) {
    var a = d.getElementById('arranque');
    if (a) a.innerHTML = '<p style="max-width:22em;text-align:center;line-height:1.5">Este navegador no puede abrir la web. Prueba con Chrome, Safari, Edge o Firefox actualizados.</p>';
    if (w.console) console.error(e);
  });
})();
