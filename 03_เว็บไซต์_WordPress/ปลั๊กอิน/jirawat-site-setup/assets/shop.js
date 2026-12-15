/* รถเข็น: เก็บใน localStorage ของเบราว์เซอร์ลูกค้า ไม่ส่งข้อมูลขึ้นเซิร์ฟเวอร์ */
(function () {
  const S = window.JW_SHOP;
  if (!S) return;
  const t = S.t, KEY = 'jw_cart_v2';
  const fmt = n => n.toLocaleString('en-US');
  const el = (tag, props, ...kids) => {
    const e = Object.assign(document.createElement(tag), props || {});
    e.append(...kids);
    return e;
  };
  let cart = [];
  const load = () => {
    try {
      const c = JSON.parse(localStorage.getItem(KEY) || '[]');
      cart = (Array.isArray(c) ? c : []).filter(i => i && S.names[i.id] && i.qty > 0 && Number.isInteger(i.o))
        .map(i => ({ ...i, o: S.opts[i.id][i.o] ? i.o : 0 }));
    } catch (e) { cart = []; }
  };
  const save = () => { try { localStorage.setItem(KEY, JSON.stringify(cart)); } catch (e) { /* โหมดส่วนตัว */ } };
  const count = () => cart.reduce((a, i) => a + i.qty, 0);
  /* i.o = ลำดับตัวเลือกราคา เก็บแค่ลำดับ ราคาและภาษาจึงตรงกับข้อมูลล่าสุดเสมอ */
  const opt = i => S.opts[i.id][i.o];
  const money = (min, max, up) => [up && t.from, fmt(min) + (max > min ? '–' + fmt(max) : ''), t.baht].filter(Boolean).join(' ') + (up ? t.up : '');
  const price = i => (opt(i) ? money(opt(i).min, opt(i).max, opt(i).up) : t.ask);
  const label = i => (opt(i) && opt(i).l ? opt(i).l + ': ' : '') + price(i);
  const total = () => {
    const c = cart.filter(opt), sum = k => c.reduce((a, i) => a + i.qty * opt(i)[k], 0);
    return money(sum('min'), sum('max'), c.some(i => opt(i).up));
  };

  /* ปุ่มลอย + แผงรถเข็น */
  const badge = el('span', { className: 'jw-cart-n' });
  const open = el('button', { type: 'button', className: 'jw-cart-open' });
  open.innerHTML = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9.5" cy="20" r="1.3"/><circle cx="17.5" cy="20" r="1.3"/><path d="M2.5 3.5h3l2.6 11.5h10l2.4-8.5H6.3"/></svg>';
  open.append(el('span', { className: 'jw-cart-label', textContent: t.cart }), badge);
  const dlg = el('dialog', { className: 'jw-cart' });
  dlg.setAttribute('aria-label', t.cart);
  const list = el('ul', { className: 'jw-cart-list' });
  const foot = el('div', { className: 'jw-cart-foot' });
  const status = el('p', { className: 'jw-cart-status' });
  status.setAttribute('role', 'status');
  const raw = el('textarea', { className: 'jw-cart-raw', readOnly: true, hidden: true, rows: 6 });
  raw.setAttribute('aria-label', t.copy);
  const close = el('button', { type: 'button', className: 'jw-cart-x', textContent: '×', onclick: () => dlg.close() });
  close.setAttribute('aria-label', t.close);
  dlg.append(el('div', { className: 'jw-cart-head' }, el('h2', { textContent: t.cart }), close), list, foot, status, raw);
  dlg.addEventListener('click', e => { if (e.target === dlg) dlg.close(); });
  open.onclick = () => { load(); draw(); clearMsg(); dlg.showModal(); };
  document.body.append(open, dlg);

  function clearMsg() { status.textContent = ''; raw.hidden = true; }
  const text = () => {
    const l = [t.hello, ''];
    cart.forEach((i, n) => l.push((n + 1) + '. ' + S.names[i.id] + ' (' + label(i) + ') x ' + i.qty));
    l.push('', t.total + ': ' + total());
    if (cart.some(i => !opt(i))) l.push('(' + t.plusAsk + ')');
    return l.join('\n');
  };
  async function copy() {
    const s = text();
    let ok = false;
    try { await navigator.clipboard.writeText(s); ok = true; } catch (e) { /* ใช้วิธีสำรองด้านล่าง */ }
    raw.value = s;
    if (!ok) {
      raw.hidden = false;
      raw.select();
      try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
    }
    raw.hidden = ok;
    status.textContent = ok ? t.copied : t.copyFail;
  }
  function change(i, d) {
    i.qty = Math.min(999, i.qty + d);
    if (i.qty < 1) cart = cart.filter(x => x !== i);
    save();
    draw();
    clearMsg();
  }
  function draw() {
    const n = count();
    badge.textContent = n;
    badge.hidden = !n;
    open.setAttribute('aria-label', t.cart + ' (' + n + ')');
    list.replaceChildren(...cart.map(i => {
      const b = (txt, lab, d) => {
        const x = el('button', { type: 'button', textContent: txt, onclick: () => change(i, d) });
        x.setAttribute('aria-label', lab + ' ' + S.names[i.id]);
        return x;
      };
      const rm = b(t.remove, t.remove, -i.qty);
      rm.className = 'jw-cart-rm';
      return el('li', {},
        el('div', { className: 'jw-cart-name' }, el('strong', { textContent: S.names[i.id] }), el('span', { textContent: label(i) })),
        el('div', { className: 'jw-cart-qty' }, b('−', t.less, -1), el('span', { textContent: i.qty }), b('+', t.more, 1), rm));
    }));
    if (!cart.length) {
      foot.replaceChildren(el('p', { textContent: t.empty }), el('a', { className: 'jw-cart-main', href: S.shop, textContent: t.browse, onclick: () => dlg.close() }));
      return;
    }
    const kids = [el('p', { className: 'jw-cart-total' }, el('span', { textContent: t.total }), el('strong', { textContent: total() }))];
    if (cart.some(i => !opt(i))) kids.push(el('p', { className: 'jw-cart-small', textContent: t.plusAsk }));
    kids.push(
      el('a', { className: 'jw-cart-main is-line', href: S.line, target: '_blank', rel: 'noreferrer noopener', textContent: t.send, onclick: copy }),
      el('div', { className: 'jw-cart-more' },
        el('button', { type: 'button', textContent: t.copy, onclick: copy }),
        el('a', { href: 'tel:' + S.phone.replace(/-/g, ''), textContent: t.call }),
        el('button', { type: 'button', textContent: t.clear, onclick: () => { cart = []; save(); draw(); clearMsg(); } })),
      el('p', { className: 'jw-cart-small', textContent: t.how }));
    foot.replaceChildren(...kids);
  }

  /* หน้าสินค้า */
  document.querySelectorAll('.jw-item').forEach(c => {
    const sel = c.querySelector('select'), btn = c.querySelector('.jw-add'), old = btn.textContent;
    let timer;
    btn.onclick = () => {
      load();
      const id = +c.dataset.id, o = sel ? +sel.value : 0;
      const hit = cart.find(i => i.id === id && i.o === o);
      if (hit) hit.qty = Math.min(999, hit.qty + 1);
      else cart.push({ id, o, qty: 1 });
      save();
      draw();
      btn.textContent = t.added;
      btn.classList.add('is-added');
      clearTimeout(timer);
      timer = setTimeout(() => { btn.textContent = old; btn.classList.remove('is-added'); }, 1400);
    };
  });
  const chips = [...document.querySelectorAll('.jw-chip')], cats = [...document.querySelectorAll('.jw-shop-cat')];
  const show = slug => {
    chips.forEach(c => c.setAttribute('aria-pressed', String(c.dataset.cat === slug)));
    cats.forEach(c => { c.hidden = !!slug && c.dataset.cat !== slug; });
  };
  chips.forEach(c => { c.onclick = () => show(c.dataset.cat); });
  const fromHash = () => cats.find(x => '#' + x.id === decodeURIComponent(location.hash));
  if (cats.length) { // เปิดหน้ามาแสดงทีละหมวด: หมวดจากลิงก์เมนู หรือหมวดแรก
    const c = fromHash();
    show((c || cats[0]).dataset.cat);
    if (c) c.scrollIntoView();
  }
  addEventListener('hashchange', () => { // เมนูย่อยชี้มาที่หมวดซึ่งอาจถูกซ่อนอยู่
    const c = fromHash();
    if (c) { show(c.dataset.cat); c.scrollIntoView(); }
  });
  addEventListener('storage', e => { if (e.key === KEY) { load(); draw(); } });
  load();
  draw();
})();
