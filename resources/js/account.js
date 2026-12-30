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
    items.forEach(({ key, qty, note }) => {
      cart[key] = (cart[key] || 0) + qty;
      if (note) notes[key] = note; // e.g. what was written on the cake
    });
    localStorage.setItem('nc_cart', JSON.stringify(cart));
    localStorage.setItem('nc_notes', JSON.stringify(notes));

    location.href = btn.dataset.checkout;
  } catch (err) {
    btn.disabled = false;
  }
});
