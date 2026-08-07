const { chromium } = require('playwright');
const { BASE, USER, PASS, login } = require('./helpers');

(async () => {
  const browser = await chromium.launch({ headless: true });
  const context = await browser.newContext();
  const page = await context.newPage();
  await login(page);

  await page.goto(`${BASE}/journal-h`, { waitUntil: 'networkidle' });
  const token = await page.evaluate(() => {
    const el = document.querySelector('input[name="_token"]');
    return el ? el.value : null;
  });

  const asOf = '2026-07-08';
  const cat = '5c390643-a566-11e5-bc7a-3860778b3b67';

  // STEP 1: GET (fresh create of rows)
  await page.goto(`${BASE}/beginning-inventory?as_of=${asOf}&item_category_id=${cat}`, { waitUntil: 'networkidle' });
  const rows = await page.evaluate(() => {
    const out = [];
    document.querySelectorAll('tbody tr').forEach((tr) => {
      const t = tr.textContent || '';
      if (t.includes('batteryaaa')) {
        const input = tr.querySelector('input[name^="bal_"]');
        out.push({ name: input ? input.name : null, value: input ? input.value : null });
      }
    });
    return out;
  });
  console.log('rows:', JSON.stringify(rows));

  const name = rows[0].name;

  // STEP 2: POST with only this bal_ key (like the workflow)
  const r = await page.evaluate(async ({ name, asOf, cat, token }) => {
    const fd = new FormData();
    fd.append('as_of', asOf);
    fd.append('item_category_id', cat);
    fd.append(name, '100');
    const res = await fetch('/beginning-inventory', {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' },
      redirect: 'follow',
      body: fd,
    });
    const txt = await res.text();
    const hasErr = /alert|error|The .* field/.test(txt);
    return { status: res.status, url: res.url, hasErr, snippet: txt.match(/alert[^>]*>[\s\S]{0,160}/)?.[0]?.slice(0,200) || txt.slice(0,120) };
  }, { name, asOf, cat, token });
  console.log('POST:', JSON.stringify(r, null, 2));

  await browser.close();
})();
