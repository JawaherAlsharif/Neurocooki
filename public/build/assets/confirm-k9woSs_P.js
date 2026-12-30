var e;document.addEventListener(`submit`,async t=>{let n=t.target,r=n.dataset?.confirm;if(!r)return;if(n.dataset.confirmed){delete n.dataset.confirmed;return}t.preventDefault(),t.stopImmediatePropagation();let i=t.submitter;await function(t,n){e||function(){let t=document.createElement(`style`);t.textContent=`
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
.ncAsk button:focus-visible{outline:3px solid #e7a35a;outline-offset:2px}`,document.head.append(t),e=document.createElement(`dialog`),e.className=`ncAsk`,e.innerHTML=`<form method="dialog" class="box">
    <div class="ic" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v6M14 11v6"/></svg></div>
    <p></p>
    <div class="row"><button value="ok" class="ok"></button><button value="no" class="no"></button></div>
  </form>`,document.body.append(e)}();let r=document.documentElement.lang!==`en`;return e.querySelector(`p`).textContent=t,e.querySelector(`.ok`).textContent=n||(r?`نعم، حذف`:`Yes, delete`),e.querySelector(`.no`).textContent=r?`تراجع`:`Cancel`,e.returnValue=``,e.showModal(),e.querySelector(`.no`).focus(),new Promise(t=>e.addEventListener(`close`,()=>t(e.returnValue===`ok`),{once:!0}))}(r,n.dataset.confirmOk)&&(n.dataset.confirmed=`1`,n.requestSubmit(i?.form===n?i:void 0))},!0);