document.addEventListener('click', e => {
  const f = e.target.closest('[data-f]'), o = e.target.closest('[data-open]');
  if (f) {
    document.querySelectorAll('[data-f]').forEach(b => b.classList.toggle('on', b === f));
    document.querySelectorAll('[data-type]').forEach(c => c.hidden = f.dataset.f !== '*' && c.dataset.type !== f.dataset.f);
  }
  if (o) document.getElementById(o.dataset.open).showModal();
  if (e.target.closest('#menu .nav-link')) document.getElementById('menu').classList.remove('show');
});
