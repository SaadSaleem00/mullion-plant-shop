// Runs only in the web copy. It answers the shop's cart requests from the browser, because there is no server behind it.
(() => {
  const KEY = 'mullion-demo-basket';
  const read = () => { try { return JSON.parse(localStorage.getItem(KEY)) || {}; } catch { return {}; } };
  const write = (cart) => { try { localStorage.setItem(KEY, JSON.stringify(cart)); } catch { /* private window */ } };
  let list;
  const products = () => (list ??= realFetch('/demo-products.json').then((r) => r.json()));
  const realFetch = window.fetch.bind(window);

  async function view() {
    const all = await products();
    const items = Object.entries(read()).filter(([id]) => all[id]).map(([id, quantity]) => {
      const p = all[id];
      return { ...p, key: id, id: Number(id), quantity, totals: { ...p.totals, line_total: String(p.price * quantity) } };
    });
    const total = items.reduce((sum, i) => sum + i.price * i.quantity, 0);
    const money = Object.values(all)[0].totals;
    return { items, items_count: items.reduce((n, i) => n + i.quantity, 0), totals: { ...money, total_items: String(total) } };
  }
  const answer = (body, status = 200) => new Response(JSON.stringify(body), { status, headers: { 'Content-Type': 'application/json' } });

  window.fetch = async (url, options = {}) => {
    const path = String(url).split('/wc/store/v1')[1];
    if (!path) return realFetch(url, options);
    const all = await products();
    const sent = options.body ? JSON.parse(options.body) : {};
    const cart = read();
    const amount = Math.floor(Number(sent.quantity));
    if (path.startsWith('/cart/add-item')) {
      if (!all[sent.id] || !(amount > 0)) return answer({ message: 'This plant could not be added.' }, 400);
      cart[sent.id] = Math.min(all[sent.id].quantity_limits.maximum, (cart[sent.id] || 0) + amount);
    } else if (path.startsWith('/cart/update-item') && cart[sent.key] && amount > 0) cart[sent.key] = Math.min(all[sent.key].quantity_limits.maximum, amount);
    else if (path.startsWith('/cart/remove-item')) delete cart[sent.key];
    write(cart);
    return answer(await view());
  };

  const money = (n) => `£${(n / 100).toFixed(2)}`;
  const el = (tag, props = {}, ...kids) => { const n = Object.assign(document.createElement(tag), props); n.append(...kids); return n; };

  async function checkout(form) {
    const lines = document.querySelector('.demo-lines');
    const cart = await view();
    const goods = Number(cart.totals.total_items);
    document.querySelector('.demo-checkout').hidden = !cart.items_count;
    document.querySelector('.demo-empty').hidden = !!cart.items_count;
    lines.replaceChildren(...cart.items.map((i) => el('li', {}, el('img', { src: i.images[0]?.thumbnail || '', alt: '', width: 72, height: 72 }), el('span', { textContent: `${[i.name, ...i.variation.map((v) => v.value)].join(', ')}, ${i.quantity} ×` }), el('strong', { textContent: money(i.price * i.quantity) }))));
    const sum = () => {
      const delivery = goods >= 5000 ? 0 : 495; // Pence.
      document.querySelector('.demo-delivery').textContent = delivery ? money(delivery) : 'Free';
      document.querySelector('.demo-total').textContent = money(goods + delivery);
    };
    sum();
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const note = document.querySelector('.demo-note');
      if (form.elements.bank.value === 'decline') {
        note.textContent = 'The demo bank declined this payment. Choose "Approve the payment" and place the order again.';
        note.hidden = false;
        note.focus();
        return;
      }
      note.hidden = true;
      write({});
      document.querySelectorAll('.cart-count').forEach((n) => { n.hidden = true; });
      document.querySelector('.demo-checkout').hidden = true;
      const done = document.querySelector('.demo-done');
      done.hidden = false;
      done.focus();
      scrollTo({ top: 0 });
    });
  }

  function contact(form) {
    const topic = form.querySelector(`[name=m_topic][value="${CSS.escape(new URLSearchParams(location.search).get('topic') || '')}"]`);
    if (topic) topic.checked = true;
    form.addEventListener('submit', (e) => { e.preventDefault(); location.href = '/contact/sent/'; });
  }

  document.addEventListener('DOMContentLoaded', () => {
    const count = Object.values(read()).reduce((a, b) => a + b, 0);
    document.querySelectorAll('.cart-count').forEach((n) => { n.textContent = count; n.hidden = !count; });
    const pay = document.querySelector('.demo-form');
    if (pay) checkout(pay);
    const letter = document.querySelector('.contact-form');
    if (letter) contact(letter);
  });
})();