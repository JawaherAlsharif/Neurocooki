import './busy.js';
import './confirm.js';

// "order again": put the old order back in the cart, then open checkout
document.addEventListener('click', async (e) => {
  const btn = e.target.closest('[data-reorder]');
  if (!btn) return;

  btn.disabled = true;
  try {
    const res = await fetch(btn.dataset.reorder, { headers: { Accept: 'application/json' } });
    const { items } = await res.json();

    let cart = {};
    try {
      cart = JSON.parse(localStorage.getItem('nc_cart')) || {};
    } catch (err) {}
    let notes = {};
    try {
      notes = JSON.parse(localStorage.getItem('nc_notes')) || {};
    } catch (err) {}
    const put = (key, qty, note) => {
      let k = key;
      for (let n = 2; cart[k] && (notes[k] || '') !== (note || ''); n++) k = key + '#' + n;
      cart[k] = (cart[k] || 0) + qty;
      if (note) notes[k] = note; // e.g. what was written on the cake
    };
    // a cake and its add-ons come back as one line
    const groups = {};
    items.forEach((it) => (it.g ? (groups[it.g] ||= []).push(it) : put(it.key, it.qty, it.note)));
    Object.values(groups).forEach(([main, ...ex]) =>
      put(main.key + ex.map((e) => '+' + e.key).sort().join(''), main.qty, ex.find((e) => e.note)?.note),
    );
    localStorage.setItem('nc_cart', JSON.stringify(cart));
    localStorage.setItem('nc_notes', JSON.stringify(notes));

    location.href = btn.dataset.checkout;
  } catch (err) {
    btn.disabled = false;
  }
});
