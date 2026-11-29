(function () {
  const list = document.querySelector('[data-imglist]'); if (!list) return;
  const order = document.querySelector('[data-imgorder]');
  const sync = () => { order.value = Array.from(list.querySelectorAll('[data-img]')).map(f => f.dataset.img).join('\n'); };
  list.addEventListener('click', e => { const b = e.target.closest('[data-rm]'); if (b) { b.parentElement.remove(); sync(); } });
  let drag = null;
  list.addEventListener('dragstart', e => { drag = e.target.closest('figure'); });
  list.addEventListener('dragover', e => {
    e.preventDefault(); const t = e.target.closest('figure'); if (!t || t === drag) return;
    const r = t.getBoundingClientRect(); list.insertBefore(drag, (e.clientX - r.left) > r.width / 2 ? t.nextSibling : t);
  });
  list.addEventListener('drop', e => { e.preventDefault(); sync(); });
  list.addEventListener('dragend', sync);
})();

// mobile: label table cells so rows can render as cards
document.querySelectorAll('table.tbl').forEach(t => {
  const heads = [...t.querySelectorAll('thead th, tr:first-child th')].map(th => th.textContent.trim());
  t.querySelectorAll('tbody tr, tr').forEach(tr => {
    const tds = [...tr.children].filter(c => c.tagName === 'TD'); if (!tds.length) return;
    let main = false;
    tds.forEach((td, i) => {
      if (!main && td.querySelector('img.thumb') && !td.textContent.trim()) { td.classList.add('cell-thumb'); return; }
      if (!main) { td.classList.add('cell-main'); main = true; if (tds[i - 1] && tds[i - 1].classList.contains('cell-thumb')) td.classList.add('with-thumb'); return; }
      if (heads[i]) td.dataset.label = heads[i];
    });
  });
  t.classList.add('tbl-cards');
});

// ledger forms: show only the categories of the chosen kind
document.querySelectorAll('select[data-kind]').forEach(kindSel => {
  const form = kindSel.closest('form'); const cat = form && form.querySelector('select[data-cat]'); if (!cat) return;
  const all = [...cat.options].map(o => ({ k: o.dataset.k, v: o.value, t: o.textContent, s: o.selected }));
  const apply = (keep) => {
    const cur = keep ? cat.value : null; cat.innerHTML = '';
    all.filter(o => o.k === kindSel.value).forEach(o => { const op = new Option(o.t, o.v); if (o.v === cur) op.selected = true; cat.add(op); });
  };
  apply(true); kindSel.addEventListener('change', () => apply(false));
});
