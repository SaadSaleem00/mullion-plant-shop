// The postcode box on the plant page.
document.querySelectorAll('.travel').forEach((form) => {
  const box = form.querySelector('.travel-answer');
  const button = form.querySelector('button');
  const degrees = (n) => `${Math.round(n)} °C`;
  const day = (d) => new Date(`${d}T12:00:00`).toLocaleDateString('en-GB', { weekday: 'long', day: 'numeric', month: 'long' });
  const say = (kind, head, text) => {
    box.className = `travel-answer is-${kind}`;
    box.replaceChildren(Object.assign(document.createElement('strong'), { textContent: head }), ` ${text}`);
    box.hidden = false;
  };
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const postcode = form.elements.postcode.value.trim();
    if (!postcode) { say('bad', 'Type your postcode first.', 'For example LS1 4AP.'); return; }
    button.disabled = true;
    try {
      const url = form.dataset.url;
      const r = await fetch(`${url}${url.includes('?') ? '&' : '?'}postcode=${encodeURIComponent(postcode)}`);
      const a = await r.json();
      if (!r.ok) { say('bad', 'Not found.', a.message); if (r.status !== 404) box.firstChild.textContent = 'Sorry.'; return; }
      const range = `${a.town} will be ${degrees(a.min)} to ${degrees(a.max)} on the way.`;
      if (a.plan === 'normal') say('normal', 'Yes, good weather for it.', `${range} We can send it on ${day(a.send_on)}.`);
      if (a.plan === 'heat_pack') say('cold', 'Yes, with a heat pack.', `${range} We add a heat pack and thicker paper, at no extra cost. We can send it on ${day(a.send_on)}.`);
      if (a.plan === 'wait') say('hot', 'Better to wait.', `${range} That is too hot for a plant in a van. ${a.send_on ? `The first cooler day is ${day(a.send_on)}.` : 'We send it on the first cooler day and email you.'}`);
    } catch {
      say('bad', 'Sorry.', 'We cannot see the weather right now. You can still order: we check it before we pack.');
    } finally { button.disabled = false; }
  });
});