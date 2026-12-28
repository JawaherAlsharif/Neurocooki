// Store-styled "are you sure?" box, used instead of the browser's confirm().
// Any form with data-confirm="question" asks first; data-confirm-ok sets the button text.
const css = `
.ncAsk{border:0;padding:0;background:transparent;max-width:min(92vw,400px);width:100%;margin:auto}
.ncAsk::backdrop{background:rgba(59,36,28,.45);backdrop-filter:blur(2px)}
.ncAsk[open]{animation:ncAskIn .18s ease-out}
@keyframes ncAskIn{from{opacity:0;transform:translateY(8px) scale(.97)}}
.ncAsk .box{background:#fffaf4;border:2px solid #844f3f;border-radius:20px;padding:24px 22px 20px;text-align:center;
  box-shadow:0 6px 0 #5a2e22;color:#3b241c;font-family:'IBM Plex Sans Arabic',system-ui,sans-serif}
.ncAsk .ic{width:52px;height:52px;margin:0 auto 12px;border-radius:50%;display:grid;place-items:center;background:#fde8e6;color:#b94a48}
.ncAsk p{margin:0 0 20px;font-size:16px;font-weight:700;line-height:1.7}
.ncAsk .row{display:flex;gap:10px;justify-content:center}
.ncAsk button{flex:1;max-width:160px;border-radius:14px;padding:10px 14px;font:inherit;font-weight:700;font-size:15px;cursor:pointer;
  border:2px solid #5a2e22;transition:transform .1s}
.ncAsk button:active{transform:translateY(2px)}
.ncAsk .ok{background:#b94a48;border-color:#8e3533;color:#fff;box-shadow:0 3px 0 #8e3533}
.ncAsk .no{background:#fffaf4;color:#5a2e22;box-shadow:0 3px 0 #5a2e22}
.ncAsk button:focus-visible{outline:3px solid #e7a35a;outline-offset:2px}`;

let dialog;
function build() {
  const style = document.createElement('style');
  style.textContent = css;
  document.head.append(style);
  dialog = document.createElement('dialog');
  dialog.className = 'ncAsk';
  dialog.innerHTML = `<form method="dialog" class="box">
    <div class="ic" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v6M14 11v6"/></svg></div>
    <p></p>
    <div class="row"><button value="ok" class="ok"></button><button value="no" class="no"></button></div>
  </form>`;
  document.body.append(dialog);
}

export function ask(question, okText) {
  if (!dialog) build();
  const ar = document.documentElement.lang !== 'en';
  dialog.querySelector('p').textContent = question;
  dialog.querySelector('.ok').textContent = okText || (ar ? 'نعم، حذف' : 'Yes, delete');
  dialog.querySelector('.no').textContent = ar ? 'تراجع' : 'Cancel';
  dialog.returnValue = '';
  dialog.showModal();
  dialog.querySelector('.no').focus();
  return new Promise((done) => dialog.addEventListener('close', () => done(dialog.returnValue === 'ok'), { once: true }));
}

// runs before the "loading button" handler, so a cancelled delete never locks the button
document.addEventListener(
  'submit',
  async (e) => {
    const form = e.target;
    const question = form.dataset?.confirm;
    if (!question) return;
    if (form.dataset.confirmed) {
      delete form.dataset.confirmed;
      return;
    }
    e.preventDefault();
    e.stopImmediatePropagation();
    const submitter = e.submitter;
    if (await ask(question, form.dataset.confirmOk)) {
      form.dataset.confirmed = '1';
      form.requestSubmit(submitter?.form === form ? submitter : undefined);
    }
  },
  true,
);
