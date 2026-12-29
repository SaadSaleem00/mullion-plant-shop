// The live address has no server behind it, so this keeps the basket in the browser.
(() => {
  const KEY = 'mullion-basket';
  const read = () => { try { return JSON.parse(localStorage.getItem(KEY)) || {}; } catch { return {}; } };
  const write = (cart) => { try { localStorage.setItem(KEY, JSON.stringify(cart)); } catch { /* private window */ } };
  let list;
  const products = () => (list ??= realFetch('/plants.json').then((r) => r.json()));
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

  // The postcode box: the plugin asks both APIs on the server. Here the browser asks them, with the same rules.
  async function travel(postcode) {
    const none = { message: 'We cannot find this postcode. Use a full UK postcode, like LS1 4AP.' };
    if (!/^[a-z]{1,2}\d[a-z\d]?\s*\d[a-z]{2}$/i.test(postcode.trim())) return answer(none, 404);
    const found = await realFetch(`https://api.postcodes.io/postcodes/${encodeURIComponent(postcode.trim())}`);
    if (found.status === 404) return answer(none, 404);
    const { result: place } = await found.json();
    const { daily } = await (await realFetch(`https://api.open-meteo.com/v1/forecast?latitude=${place.latitude.toFixed(1)}&longitude=${place.longitude.toFixed(1)}&daily=temperature_2m_min,temperature_2m_max&timezone=Europe%2FLondon&forecast_days=14`)).json();
    const hour = Number(new Date().toLocaleString('en-GB', { timeZone: 'Europe/London', hour: '2-digit', hour12: false }));
    let first = null;
    for (let i = hour < 12 ? 0 : 1; i + 3 < daily.time.length; i++) {
      const day = new Date(`${daily.time[i]}T12:00:00Z`).getUTCDay();
      if (day < 1 || day > 3) continue; // Plants leave on Monday, Tuesday and Wednesday.
      const min = Math.min(...daily.temperature_2m_min.slice(i, i + 4));
      const max = Math.max(...daily.temperature_2m_max.slice(i, i + 4));
      first ??= { min, max };
      if (max <= 28) return answer({ town: place.admin_district, send_on: daily.time[i], ...(first.max > 28 ? { plan: 'wait', ...first } : { plan: min < 3 ? 'heat_pack' : 'normal', min, max }) });
    }
    return answer({ town: place.admin_district, send_on: '', plan: 'wait', ...first });
  }

  window.fetch = async (url, options = {}) => {
    if (String(url).includes('/mullion/v1/travel')) return travel(new URL(url, location.href).searchParams.get('postcode') || '');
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
    const show = (name, value) => document.querySelectorAll(`.pay-${name}`).forEach((n) => { n.textContent = value; });
    let total = 0;
    const draw = async () => {
      const cart = await view();
      const goods = Number(cart.totals.total_items);
      const delivery = goods >= 5000 ? 0 : 495; // Pence.
      total = goods + delivery;
      document.querySelector('.pay').hidden = !cart.items_count;
      document.querySelector('.pay-empty').hidden = !!cart.items_count;
      document.querySelector('.pay-lines').replaceChildren(...cart.items.map((i) => el('li', {}, el('img', { src: i.images[0]?.thumbnail || '', alt: '', width: 64, height: 80 }), el('span', { textContent: `${[i.name, ...i.variation.map((v) => v.value)].join(', ')}, ${i.quantity} ×` }), el('strong', { textContent: money(i.price * i.quantity) }))));
      show('goods', money(goods));
      show('delivery', delivery ? money(delivery) : 'Free');
      show('total', money(total));
    };
    await draw();
    document.querySelector('.cart-drawer').addEventListener('close', draw);
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      show('name', form.elements.first.value.trim());
      show('number', String(Date.now()).slice(-6));
      show('paid', money(total));
      write({});
      document.querySelectorAll('.cart-count').forEach((n) => { n.hidden = true; });
      document.querySelector('.pay').hidden = true;
      const done = document.querySelector('.pay-done');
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
    const pay = document.querySelector('.pay-form');
    if (pay) checkout(pay);
    const letter = document.querySelector('#form .contact-form');
    if (letter) contact(letter);
  });
})();