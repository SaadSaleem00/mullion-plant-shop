// Makes the web copy: reads every page of the local WordPress site and saves it as plain files.
// The arguments are the local address, the folder of the WordPress site, and the public address.
import fs from 'node:fs';
import path from 'node:path';

const [from, site, live = ''] = process.argv.slice(2);
const here = path.dirname(new URL(import.meta.url).pathname.replace(/^\/(\w:)/, '$1'));
const out = path.join(here, '..', 'web');
const files = new Set();
const get = async (url) => { const r = await fetch(from + (url === '/checkout/' ? '/account/' : url)); // An empty checkout sends you away, so its frame comes from another shop page.
  return [await r.text(), r.status]; };
const save = (file, text) => { const to = path.join(out, file); fs.mkdirSync(path.dirname(to), { recursive: true }); fs.writeFileSync(to, text); };

fs.rmSync(out, { recursive: true, force: true });

// WooCommerce draws its checkout on the server, so the copy has a plain one with the same steps.
const field = (id, label, more = '') => `<p><label for="${id}">${label}</label><input id="${id}" name="${id}" required maxlength="120" ${more}></p>`;
const ownPages = {
  '/checkout/': `<div class="page-head"><h1>Checkout</h1></div><div class="shop-body">
<div class="pay-empty" hidden><p>Your basket is empty.</p><a class="button" href="/plants/">See all plants</a></div>
<div class="pay" hidden><form class="contact-form pay-form">
<h2>Contact</h2>${field('email', 'Email', 'type="email" autocomplete="email"').replace('<p>', '<p class="wide">')}
<h2>Delivery address</h2>${field('first', 'First name', 'autocomplete="given-name"')}${field('last', 'Last name', 'autocomplete="family-name"')}${field('address', 'Address', 'autocomplete="street-address"').replace('<p>', '<p class="wide">')}${field('city', 'Town or city', 'autocomplete="address-level2"')}${field('postcode', 'Postcode', 'autocomplete="postal-code" pattern="\\s*[A-Za-z]{1,2}[0-9][A-Za-z0-9]?\\s*[0-9][A-Za-z]{2}\\s*" title="A UK postcode, like LS1 4AP"')}
<h2>Delivery</h2><p class="wide pay-line"><span>Tracked, 2 to 3 days, anywhere in the UK</span><strong class="pay-delivery"></strong></p>
<h2>Payment</h2><p class="wide pay-line"><span><strong>Payment link by email.</strong> We check your plants first, then email you a secure payment link. Nothing is charged today.</span></p>
<p class="wide"><button class="button" type="submit">Place order</button></p><p class="wide small">By ordering you agree to our <a href="/terms/">terms</a> and <a href="/privacy/">privacy policy</a>.</p></form>
<div class="pay-sum"><h2>Your plants</h2><ul class="pay-lines"></ul><p><span>Plants</span><span class="pay-goods"></span></p><p><span>Delivery</span><span class="pay-delivery"></span></p><p class="pay-big"><span>Total</span><strong class="pay-total"></strong></p><p class="small"><a href="#" class="cart-open">Change your basket</a></p></div></div>
<div class="pay-done" tabindex="-1" hidden><h2>Thank you, <span class="pay-name"></span>.</h2><p>Order <strong class="pay-number"></strong>, <strong class="pay-paid"></strong>. We check your plants first. Nothing has been charged.</p><a class="button" href="/care/">Read about plant care</a></div></div>`,
};
const ownStyle = `<style>.pay{display:grid;grid-template-columns:1.3fr 1fr;gap:var(--pad);align-items:start}.pay h2{font-size:1.6rem;grid-column:1/-1;margin:.8rem 0 0}.pay-form h2:first-child,.pay-sum h2{margin-top:0}.pay-line{display:flex;justify-content:space-between;gap:1rem;padding:1rem;border:1px solid #7b8a83}.pay-lines{list-style:none;padding:0;margin:1rem 0}.pay-lines li{display:grid;grid-template-columns:64px 1fr auto;gap:1rem;align-items:center;padding:.7rem 0;border-top:1px solid #bccac6}.pay-lines img{width:64px;height:80px;object-fit:cover}.pay-sum{background:var(--panel);padding:1.5rem;position:sticky;top:5.5rem}.pay-sum p{display:flex;justify-content:space-between;margin:.6rem 0}.pay-big{font-size:1.4rem}@media(max-width:800px){.pay{grid-template-columns:1fr}.pay-sum{order:-1;position:static;margin-inline:-1rem;padding:1.2rem 1rem}}</style>`;

function clean(html, page) {
  // The shop's own scripts and WordPress service links have no server to talk to here.
  html = html.replace(/<script\b([^>]*)>[\s\S]*?<\/script>\s*/g, (all, a) => (/mullion-js-module|mullion-delivery-js|script-module-data-mullion|ld\+json/.test(a) ? all : ''));
  html = html.replace(/<link\b[^>]*(?:rel=["'](?:alternate|EditURI|shortlink|https:\/\/api\.w\.org\/|modulepreload)["'])[^>]*>\s*/g, '');
  html = html.replace(/<meta name=["']generator["'][^>]*>\s*/g, '').replace(/<input[^>]*name=["'](?:mullion_nonce|_wp_http_referer|action|woocommerce-[^"']*)["'][^>]*>/g, '');
  html = html.replace(/<form class="search"[\s\S]*?<\/form>/g, '').replace(/action="[^"]*admin-post\.php"/g, 'action="/contact/"');
  html = html.replace(/"nonce":"[^"]*"/g, '"nonce":""');
  if (ownPages[page]) html = html.replace(/<main id="main">[\s\S]*<\/main>/, () => `<main id="main">${ownPages[page]}</main>`).replace('</head>', `${ownStyle}</head>`);
  html = html.replace(/<a class="tool-account"[\s\S]*?<\/a>/, ''); // Accounts need the server.
  if (page === '/contact/sent/') html = html.replace('Your message is saved.', 'Thank you for your message.');
  const base = from.replace(/\//g, '\\/');
  html = html.replace(/(<link rel="canonical" href="|<meta property="og:image" content=")[^"]*/g, (all, a) => a + (live + all.slice(a.length).replace(from, '')));
  html = html.replace(/<script type="application\/ld\+json">[\s\S]*?<\/script>/g, (all) => all.replaceAll(from, live).replaceAll(base, live.replace(/\//g, '\\/')));
  html = html.replaceAll(from, '').replaceAll(base, '').replaceAll(encodeURIComponent(from), '');
  html = html.replace(/href=""/g, 'href="/"').replace(/<head>/, '<head>\n<script src="/shop.js"></script>');
  for (const m of html.matchAll(/\/wp-(?:content|includes)\/[^"'\s)<>?&\\]+/g)) files.add(m[0]);
  return html;
}

// Follow every link inside the site, starting at the front page.
const queue = ['/', '/basket/', '/checkout/'];
const seen = new Set(queue);
const pages = [];
while (queue.length) {
  const batch = queue.splice(0, 4);
  for (const [url, [raw, status]] of await Promise.all(batch.map(async (u) => [u, await get(u)]))) {
    if (status !== 200) { console.log('skipped', status, url); continue; }
    for (const m of raw.matchAll(/href=["']([^"'#?]+)[^"']*["']/g)) {
      const to = m[1].startsWith(from) ? m[1].slice(from.length) : m[1].startsWith('/') && !m[1].startsWith('//') ? m[1] : '';
      if (/^\/(?!wp-)[\w/-]*\/$/.test(to) && !/feed|author|account/.test(to) && !seen.has(to)) { seen.add(to); queue.push(to); }
    }
    if (url === '/basket/') continue;
    save(`${url}index.html`, clean(raw, url));
    pages.push(url);
  }
}
save('contact/sent/index.html', clean((await get('/contact/?sent=yes'))[0], '/contact/sent/'));
save('basket/index.html', fs.readFileSync(path.join(out, 'checkout/index.html'), 'utf8'));
save('404.html', clean((await get('/no-such-page-here/'))[0], '/404'));

// Every size of every plant, exactly as the real shop describes it in the cart.
const api = `${from}/wp-json/wc/store/v1`;
const colours = await (await fetch(`${api}/products?type=variation&per_page=100`)).json();
colours.push(...await (await fetch(`${api}/products?type=simple&per_page=100`)).json());
const shop = {};
let token = '';
let nonce = '';
for (const { id } of colours) {
  const first = await fetch(`${api}/cart`, { headers: token ? { 'Cart-Token': token } : {} });
  token = first.headers.get('Cart-Token');
  nonce = first.headers.get('Nonce');
  await first.text();
  const cart = await (await fetch(`${api}/cart/add-item`, { method: 'POST', headers: { 'Content-Type': 'application/json', Nonce: nonce, 'Cart-Token': token }, body: JSON.stringify({ id, quantity: 1 }) })).json();
  const item = cart.items?.find((i) => i.id === id);
  if (!item) { console.log('no cart data for', id, cart.message); continue; }
  const { currency_code, currency_minor_unit, currency_prefix, currency_suffix } = item.totals;
  const local = (u) => { const p = new URL(u).pathname; if (p.startsWith('/wp-')) files.add(p); return p; };
  shop[id] = { name: item.name, price: Number(item.prices.price), permalink: local(item.permalink), variation: item.variation, quantity_limits: { maximum: item.quantity_limits.maximum }, images: item.images.slice(0, 1).map((i) => ({ thumbnail: local(i.thumbnail) })), totals: { currency_code, currency_minor_unit, currency_prefix, currency_suffix } };
}
save('plants.json', JSON.stringify(shop));
fs.copyFileSync(path.join(here, 'shop.js'), path.join(out, 'shop.js'));

for (const dir of ['fonts', 'img']) for (const f of fs.readdirSync(path.join(site, 'wp-content/themes/mullion/assets', dir))) files.add(`/wp-content/themes/mullion/assets/${dir}/${f}`);
let missing = 0;
for (const f of files) {
  const source = path.join(site, decodeURIComponent(f));
  if (!fs.existsSync(source) || !fs.statSync(source).isFile()) { missing++; console.log('missing', f); continue; }
  const to = path.join(out, f);
  fs.mkdirSync(path.dirname(to), { recursive: true });
  fs.copyFileSync(source, to);
}
console.log(pages.length, 'pages,', Object.keys(shop).length, 'plants in all sizes,', files.size - missing, 'files');