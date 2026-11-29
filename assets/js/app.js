(function () {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const fmt = n => new Intl.NumberFormat('tr-TR').format(Math.round(n)) + ' ₺';
  const store = {
    get(k) { try { return localStorage.getItem(k); } catch (e) { return null; } },
    set(k, v) { try { localStorage.setItem(k, v); } catch (e) {} }
  };

  function toast(html) {
    const t = $('[data-toast]'); if (!t) return;
    t.innerHTML = html; t.hidden = false;
    clearTimeout(t._h); t._h = setTimeout(() => { t.hidden = true; }, 3500);
  }
  function setBadge(sel, n) { const b = $(sel); if (!b) return; b.textContent = n; b.hidden = !n; }
  function post(url, data) {
    const fd = new FormData();
    Object.entries(data).forEach(([k, v]) => fd.append(k, v));
    fd.append('_csrf', window.CSRF);
    return fetch(url, { method: 'POST', body: fd, headers: { Accept: 'application/json' }, credentials: 'same-origin' }).then(r => r.json());
  }

  // mobile nav
  const burger = $('[data-toggle-nav]');
  if (burger) burger.addEventListener('click', () => {
    const nav = $('[data-nav]'); const open = nav.classList.toggle('open');
    burger.setAttribute('aria-expanded', open ? 'true' : 'false');
  });

  // filters drawer
  const filters = $('[data-filters]');
  $$('[data-open-filters]').forEach(b => b.addEventListener('click', () => filters && filters.classList.add('open')));
  $$('[data-close-filters]').forEach(b => b.addEventListener('click', () => filters && filters.classList.remove('open')));
  if (filters && window.matchMedia('(min-width: 901px)').matches) {
    $$('input[type=checkbox], input[type=radio]', filters).forEach(i => i.addEventListener('change', () => filters.submit()));
  }

  // gallery
  const g = $('[data-gallery]');
  if (g) {
    const main = $('[data-main]', g); const zoom = $('[data-zoom]', g);
    $$('.thumbs button', g).forEach(b => b.addEventListener('click', () => {
      main.src = b.dataset.src; $$('.thumbs button', g).forEach(x => x.classList.remove('on')); b.classList.add('on');
      zoom.classList.remove('zoom');
    }));
    zoom.addEventListener('click', e => {
      zoom.classList.toggle('zoom');
      if (zoom.classList.contains('zoom')) move(e);
    });
    const move = e => {
      if (!zoom.classList.contains('zoom')) return;
      const r = zoom.getBoundingClientRect();
      const x = ((e.clientX - r.left) / r.width) * 100, y = ((e.clientY - r.top) / r.height) * 100;
      main.style.transformOrigin = x + '% ' + y + '%';
    };
    zoom.addEventListener('mousemove', move);
  }

  // favourites
  document.addEventListener('click', e => {
    const b = e.target.closest('[data-fav]'); if (!b) return;
    e.preventDefault();
    post('/favori', { id: b.dataset.fav }).then(r => {
      $$('[data-fav="' + b.dataset.fav + '"]').forEach(x => {
        x.classList.toggle('on', r.fav); x.setAttribute('aria-pressed', r.fav ? 'true' : 'false');
        if (x.hasAttribute('data-fav-text')) x.textContent = r.fav ? '♥ Favorilerde' : '♡ Favorilere ekle';
      });
      setBadge('[data-fav-count]', r.count);
      toast(r.fav ? 'Favorilere eklendi <a href="/favoriler">Favorilerim</a>' : 'Favorilerden çıkarıldı');
    }).catch(() => {});
  });

  // add to cart (ajax for "Sepete ekle", normal submit for "Hemen satın al")
  $$('[data-add-cart]').forEach(f => f.addEventListener('submit', e => {
    const sub = e.submitter;
    if (sub && sub.name === 'buy_now') return;
    e.preventDefault();
    post('/sepet/ekle', { id: f.querySelector('[name=id]').value, qty: 1 }).then(r => {
      setBadge('[data-cart-count]', r.count);
      toast(r.message + (r.ok ? ' <a href="/sepet">Sepete git</a>' : ''));
    }).catch(() => f.submit());
  }));

  // cookie notice
  const ck = $('[data-cookie]');
  if (ck && !store.get('ih_cookie_ok')) ck.hidden = false;
  $$('[data-cookie-ok]').forEach(b => b.addEventListener('click', () => { store.set('ih_cookie_ok', '1'); ck.hidden = true; }));

  // checkout: invoice type
  const invs = $$('[data-inv]');
  if (invs.length) {
    const sync = () => {
      const v = (invs.find(i => i.checked) || {}).value;
      $('[data-inv-bireysel]').hidden = v === 'kurumsal';
      $('[data-inv-kurumsal]').hidden = v !== 'kurumsal';
    };
    invs.forEach(i => i.addEventListener('change', sync)); sync();
  }

  // copy
  $$('[data-copy]').forEach(b => b.addEventListener('click', () => {
    navigator.clipboard && navigator.clipboard.writeText(b.dataset.copy).then(() => toast('IBAN kopyalandı'));
  }));

  // custom size calculator
  const calc = $('[data-calc]');
  if (calc) {
    const shape = $('#shape', calc), lenField = $('[data-length-field]', calc), wlabel = $('[data-wlabel]', calc);
    let timer;
    const run = () => {
      const round = shape.value === 'Yuvarlak';
      lenField.hidden = round; wlabel.textContent = round ? 'Çap (cm) *' : 'En (cm) *';
      const width = $('#width', calc).value, length = round ? width : $('#length', calc).value;
      clearTimeout(timer);
      timer = setTimeout(() => {
        post('/api/ozel-olcu-fiyat', { quality: $('#quality', calc).value, width, length, shape: shape.value, design: $('#design', calc).value }).then(r => {
          const set = (k, v) => { const el = $('[data-est-' + k + ']'); if (el) el.textContent = v; };
          if (!r.ok) { set('total', '—'); set('area', 'Geçerli ölçü girin (40–1000 cm)'); return; }
          set('total', r.total_text); set('quality', r.quality);
          set('area', String(r.area).replace('.', ',') + ' m²' + (r.billable !== r.area ? ' (hesaplanan ' + String(r.billable).replace('.', ',') + ' m²)' : ''));
          set('m2', r.per_m2_text); set('extra', (r.shape_pct + r.design_pct) ? '+%' + (r.shape_pct + r.design_pct) : 'Yok');
          set('days', r.days + ' gün');
        });
      }, 200);
    };
    $$('[data-c]', calc).forEach(i => i.addEventListener('input', run));
    run();
  }

  // design: address only for on-site
  const pk = $$('[data-pkg]');
  if (pk.length) {
    const a = $('[data-address]');
    const sync = () => { const v = (pk.find(i => i.checked) || {}).value; if (a) a.hidden = v !== 'yerinde' && v !== 'proje'; };
    pk.forEach(i => i.addEventListener('change', sync)); sync();
  }

  // photo uploads with previews
  $$('[data-drop]').forEach(drop => {
    const input = $('input[type=file]', drop); const prev = drop.parentElement.querySelector('[data-previews]');
    const max = parseInt(input.dataset.max || '8', 10);
    let files = [];
    const sync = () => {
      const dt = new DataTransfer(); files.forEach(f => dt.items.add(f)); input.files = dt.files;
      prev.innerHTML = '';
      files.forEach((f, i) => {
        const fig = document.createElement('figure');
        if (f.type.startsWith('image/') && !/hei[cf]/i.test(f.type)) { const img = document.createElement('img'); img.src = URL.createObjectURL(f); img.alt = f.name; fig.appendChild(img); }
        else fig.textContent = f.name;
        const x = document.createElement('button'); x.type = 'button'; x.textContent = '×'; x.setAttribute('aria-label', 'Kaldır');
        x.addEventListener('click', ev => { ev.preventDefault(); files.splice(i, 1); sync(); });
        fig.appendChild(x); prev.appendChild(fig);
      });
    };
    const add = list => {
      Array.from(list).forEach(f => {
        if (files.length >= max) { toast('En fazla ' + max + ' dosya yükleyebilirsiniz.'); return; }
        if (f.size > 15 * 1024 * 1024) { toast(f.name + ' 15 MB sınırını aşıyor.'); return; }
        files.push(f);
      });
      sync();
    };
    input.addEventListener('change', () => { const l = Array.from(input.files); files = files.filter(() => true); add(l.filter(f => !files.includes(f))); });
    ['dragenter', 'dragover'].forEach(ev => drop.addEventListener(ev, e => { e.preventDefault(); drop.classList.add('over'); }));
    ['dragleave', 'drop'].forEach(ev => drop.addEventListener(ev, e => { e.preventDefault(); drop.classList.remove('over'); }));
    drop.addEventListener('drop', e => add(e.dataTransfer.files));
  });

  // card form formatting
  const cc = $('[data-cc-in]');
  if (cc) {
    cc.addEventListener('input', () => {
      const d = cc.value.replace(/\D/g, '').slice(0, 19);
      cc.value = d.replace(/(.{4})/g, '$1 ').trim();
      $('[data-cc-num]').textContent = (cc.value || '•••• •••• •••• ••••');
    });
    const nm = $('[data-cc-name-in]');
    nm && nm.addEventListener('input', () => { $('[data-cc-name]').textContent = nm.value.toUpperCase() || 'AD SOYAD'; });
    const ex = $('[data-exp-in]');
    ex && ex.addEventListener('input', () => { let d = ex.value.replace(/\D/g, '').slice(0, 4); if (d.length > 2) d = d.slice(0, 2) + '/' + d.slice(2); ex.value = d; });
  }
})();
