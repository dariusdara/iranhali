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
