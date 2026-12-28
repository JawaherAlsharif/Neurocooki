// "loading" state for buttons, so nobody sends the same form twice
// buttons with data-busy="…" swap their text, the rest just get a spinner
export function busy(btn, on = true) {
  if (!btn) return;
  if (on) {
    btn.dataset.label ??= btn.innerHTML;
    const text = btn.dataset.busy ?? btn.dataset.label;
    btn.innerHTML = `<span class="spin" aria-hidden="true"></span>${btn.textContent.trim() ? text : ''}`;
    btn.setAttribute('aria-busy', 'true');
    btn.disabled = true;
  } else if (btn.dataset.label !== undefined) {
    btn.innerHTML = btn.dataset.label;
    delete btn.dataset.label;
    btn.removeAttribute('aria-busy');
    btn.disabled = false;
  }
}

// normal forms: lock the button once the form really goes out
document.addEventListener('submit', (e) => {
  const form = e.target;
  if (form.method !== 'post' || form.target) return;
  const btn =
    e.submitter?.form === form ? e.submitter : form.querySelector('[type=submit],button:not([type])');
  // wait a tick: another handler may cancel the submit (a confirm, or a form sent with fetch)
  setTimeout(() => e.defaultPrevented || busy(btn));
});

// coming back with the browser's back button: unlock everything
addEventListener(
  'pageshow',
  (e) => e.persisted && document.querySelectorAll('[aria-busy=true]').forEach((b) => busy(b, false)),
);
