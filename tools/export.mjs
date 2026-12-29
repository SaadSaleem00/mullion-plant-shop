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

const demoPages = {
  '/checkout/': `<div class="page-head"><h1>Checkout</h1><p>This is the web copy of a WordPress shop. The whole checkout works, but it stays in your browser: nothing is sent, and no money is taken.</p></div>
<div class="shop-body demo-shop"><p class="note is-bad demo-note" role="alert" tabindex="-1" hidden></p>
<div class="demo-empty" hidden><p>Your basket is empty.</p><a class="button" href="/plants/">See all plants</a></div>
<div class="demo-checkout" hidden><form class="demo-form"><fieldset><legend>What should the bank answer?</legend>
<label><input type="radio" name="bank" value="approve" checked> Approve the payment</label><label><input type="radio" name="bank" value="decline"> Decline the payment</label></fieldset>
<button class="button" type="submit">Place the demo order</button></form>
<div class="demo-sum"><h2>Your plants</h2><ul class="demo-lines"></ul><p><span>Tracked delivery, 2 to 3 days</span><strong class="demo-delivery"></strong></p><p class="demo-big"><span>Total</span><strong class="demo-total"></strong></p></div></div>
<div class="demo-done" tabindex="-1" hidden><h2>Thank you. Your plants are imaginary, but on their way.</h2><p>In the WordPress version, this order would now be in the shop admin, the stock would go down, and two emails would be on their way.</p><a class="button" href="/plants/">Back to the plants</a></div></div>`,
  '/account/': `<div class="page-head"><h1>Your account</h1><p>In the WordPress version, customers can register, sign in and see their orders. This web copy has no database, so there is nothing to sign in to.</p><a class="button" href="/plants/">See all plants</a></div>`,
};
const demoStyle = `<style>.demo-checkout{display:grid;grid-template-columns:1fr 1fr;gap:3rem;margin-top:1rem}.demo-form fieldset{border:0;padding:0;margin:0 0 1.5rem}.demo-form legend{font-weight:600;font-size:1.6rem;letter-spacing:-.03em;padding:0}.demo-form label{display:flex;gap:.7rem;align-items:center;padding:.5rem 0;cursor:pointer}.demo-form input{width:1.2rem;height:1.2rem;accent-color:#14231d}.demo-lines{list-style:none;padding:0;margin:0}.demo-lines li{display:grid;grid-template-columns:72px 1fr auto;gap:1rem;align-items:center;padding:.7rem 0;border-top:1px solid var(--line)}.demo-lines img{width:72px;height:90px;object-fit:cover}.demo-sum{background:var(--panel);padding:1.5rem}.demo-sum p{display:flex;justify-content:space-between;margin:.6rem 0}.demo-big{font-size:1.4rem}@media(max-width:799px){.demo-checkout{grid-template-columns:1fr}}</style>`;

function clean(html, page) {
  // The shop's own scripts and WordPress service links have no server to talk to here.
  html = html.replace(/<script\b([^>]*)>[\s\S]*?<\/script>\s*/g, (all, a) => (/mullion-js-module|script-module-data-mullion|ld\+json/.test(a) ? all : ''));
  html = html.replace(/<link\b[^>]*(?:rel=["'](?:alternate|EditURI|shortlink|https:\/\/api\.w\.org\/|modulepreload)["'])[^>]*>\s*/g, '');
  html = html.replace(/<meta name=["']generator["'][^>]*>\s*/g, '').replace(/<input[^>]*name=["'](?:mullion_nonce|_wp_http_referer|action|woocommerce-[^"']*)["'][^>]*>/g, '');
  html = html.replace(/<form class="search"[\s\S]*?<\/form>/g, '').replace(/action="[^"]*admin-post\.php"/g, 'action="/contact/"');
  html = html.replace(/"nonce":"[^"]*"/g, '"nonce":""');
  if (demoPages[page]) html = html.replace(/<main id="main">[\s\S]*<\/main>/, () => `<main id="main">${demoPages[page]}</main>`).replace('</head>', `${demoStyle}</head>`);
  if (page.startsWith('/contact/sent/')) html = html.replace('Your message is saved.', 'This is where your message would be saved.').replace(/We answer within one working day\.[^<]*/, 'This is the web copy, so your message stayed in your browser and nothing was sent.');
  const base = from.replace(/\//g, '\\/');
  html = html.replace(/(<link rel="canonical" href="|<meta property="og:image" content=")[^"]*/g, (all, a) => a + (live + all.slice(a.length).replace(from, '')));
  html = html.replace(/<script type="application\/ld\+json">[\s\S]*?<\/script>/g, (all) => all.replaceAll(from, live).replaceAll(base, live.replace(/\//g, '\\/')));
  html = html.replaceAll(from, '').replaceAll(base, '').replaceAll(encodeURIComponent(from), '');
  html = html.replace(/href=""/g, 'href="/"').replace(/<head>/, '<head>\n<script src="/demo.js"></script>');
  for (const m of html.matchAll(/\/wp-(?:content|includes)\/[^"'\s)<>?&\\]+/g)) files.add(m[0]);
  return html;
}

// Follow every link inside the site, starting at the front page.
const queue = ['/', '/basket/', '/checkout/', '/account/'];
const seen = new Set(queue);
const pages = [];
while (queue.length) {
  const batch = queue.splice(0, 4);
  for (const [url, [raw, status]] of await Promise.all(batch.map(async (u) => [u, await get(u)]))) {
    if (status !== 200) { console.log('skipped', status, url); continue; }
    for (const m of raw.matchAll(/href=["']([^"'#?]+)[^"']*["']/g)) {
      const to = m[1].startsWith(from) ? m[1].slice(from.length) : m[1].startsWith('/') && !m[1].startsWith('//') ? m[1] : '';
      if (/^\/(?!wp-)[\w/-]*\/$/.test(to) && !/feed|author|lost-password/.test(to) && !seen.has(to)) { seen.add(to); queue.push(to); }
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
const demo = {};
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
  demo[id] = { name: item.name, price: Number(item.prices.price), permalink: local(item.permalink), variation: item.variation, quantity_limits: { maximum: item.quantity_limits.maximum }, images: item.images.slice(0, 1).map((i) => ({ thumbnail: local(i.thumbnail) })), totals: { currency_code, currency_minor_unit, currency_prefix, currency_suffix } };
}
save('demo-products.json', JSON.stringify(demo));
fs.copyFileSync(path.join(here, 'demo.js'), path.join(out, 'demo.js'));

for (const dir of ['fonts', 'img']) for (const f of fs.readdirSync(path.join(site, 'wp-content/themes/mullion/assets', dir))) files.add(`/wp-content/themes/mullion/assets/${dir}/${f}`);
let missing = 0;
for (const f of files) {
  const source = path.join(site, decodeURIComponent(f));
  if (!fs.existsSync(source) || !fs.statSync(source).isFile()) { missing++; console.log('missing', f); continue; }
  const to = path.join(out, f);
  fs.mkdirSync(path.dirname(to), { recursive: true });
  fs.copyFileSync(source, to);
}
console.log(pages.length, 'pages,', Object.keys(demo).length, 'plants in all sizes,', files.size - missing, 'files');